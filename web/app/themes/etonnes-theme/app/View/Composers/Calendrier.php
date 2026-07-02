<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;

class Calendrier extends Composer
{
    protected static $views = ['page-calendrier'];

    public function with(): array
    {
        return [
            'calendarEvents' => $this->buildEvents(),
        ];
    }

    private function buildEvents(): string
    {
        $events = [];

        array_push($events, ...$this->collectEvents());
        array_push($events, ...$this->collectCanteens());
        array_push($events, ...$this->collectWorkshops());

        return wp_json_encode(array_values($events)) ?: '[]';
    }

    private function collectEvents(): array
    {
        $events = [];

        $posts = get_posts([
            'post_type'      => 'event',
            'posts_per_page' => 300,
            'post_status'    => 'publish',
        ]);

        foreach ($posts as $post) {
            $start       = carbon_get_post_meta($post->ID, 'event_start');
            $end         = carbon_get_post_meta($post->ID, 'event_end');
            $isRecurring = (bool) carbon_get_post_meta($post->ID, 'event_is_recurring');

            if (! $start) {
                continue;
            }

            $title = html_entity_decode(get_the_title($post), ENT_QUOTES);
            $url   = get_permalink($post);

            if ($isRecurring) {
                $pattern = carbon_get_post_meta($post->ID, 'event_recurrence_pattern') ?: 'weekly';
                $recTo   = carbon_get_post_meta($post->ID, 'event_recurrence_to');

                if ($recTo) {
                    $dt      = new \DateTime($start);
                    $endDt   = $end ? new \DateTime($end) : null;
                    array_push($events, ...$this->generateRecurring(
                        $title,
                        $url,
                        $pattern,
                        (int) $dt->format('w'),
                        $dt->format('Y-m-d'),
                        $recTo,
                        $dt->format('H:i'),
                        $endDt ? $endDt->format('H:i') : ''
                    ));
                    continue;
                }
            }

            // Single occurrence
            $entry = [
                'title' => $title,
                'start' => str_replace(' ', 'T', $start),
                'url'   => $url,
            ];
            if ($end) {
                $entry['end'] = str_replace(' ', 'T', $end);
            }
            $events[] = $entry;
        }

        return $events;
    }

    private function collectCanteens(): array
    {
        $events = [];

        $posts = get_posts([
            'post_type'      => 'canteen',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
        ]);

        foreach ($posts as $post) {
            if (! carbon_get_post_meta($post->ID, 'canteen_is_recurring')) {
                continue;
            }

            $pattern   = carbon_get_post_meta($post->ID, 'canteen_recurrence_pattern') ?: 'weekly';
            $weekday   = (int) carbon_get_post_meta($post->ID, 'canteen_recurrence_weekday');
            $from      = carbon_get_post_meta($post->ID, 'canteen_recurrence_from');
            $to        = carbon_get_post_meta($post->ID, 'canteen_recurrence_to');
            $timeStart = carbon_get_post_meta($post->ID, 'canteen_recurrence_time_start') ?: '12:00:00';
            $timeEnd   = carbon_get_post_meta($post->ID, 'canteen_recurrence_time_end');

            if (! $from || ! $to) {
                continue;
            }

            array_push($events, ...$this->generateRecurring(
                html_entity_decode(get_the_title($post), ENT_QUOTES),
                get_permalink($post),
                $pattern,
                $weekday,
                $from,
                $to,
                $timeStart,
                $timeEnd
            ));
        }

        return $events;
    }

    private function collectWorkshops(): array
    {
        $events = [];

        $posts = get_posts([
            'post_type'      => 'workshop',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
        ]);

        foreach ($posts as $post) {
            if (! carbon_get_post_meta($post->ID, 'workshop_is_recurring')) {
                continue;
            }

            $frequency = carbon_get_post_meta($post->ID, 'workshop_frequency') ?: 'weekly';
            $pattern   = $frequency === 'biweekly' ? 'biweekly' : 'weekly';
            $weekday   = (int) carbon_get_post_meta($post->ID, 'workshop_recurrence_weekday');
            $from      = carbon_get_post_meta($post->ID, 'workshop_recurrence_from');
            $to        = carbon_get_post_meta($post->ID, 'workshop_recurrence_to');
            $timeStart = carbon_get_post_meta($post->ID, 'workshop_recurrence_time_start') ?: '10:00:00';
            $timeEnd   = carbon_get_post_meta($post->ID, 'workshop_recurrence_time_end');

            if (! $from || ! $to) {
                continue;
            }

            array_push($events, ...$this->generateRecurring(
                html_entity_decode(get_the_title($post), ENT_QUOTES),
                get_permalink($post),
                $pattern,
                $weekday,
                $from,
                $to,
                $timeStart,
                $timeEnd
            ));
        }

        return $events;
    }

    /**
     * Generates individual occurrences from a recurrence rule.
     * Supports weekly and biweekly patterns, anchored to a specific weekday.
     *
     * @param int $weekday  PHP date('w') — 0=Sunday, 6=Saturday
     */
    private function generateRecurring(
        string $title,
        string $url,
        string $pattern,
        int    $weekday,
        string $from,
        string $to,
        string $timeStart,
        string $timeEnd
    ): array {
        $cursor = $this->parseDate($from);
        $limit  = $this->parseDate($to);

        if (! $cursor || ! $limit) {
            return [];
        }

        // Advance to the first occurrence of $weekday on or after $from
        while ((int) $cursor->format('w') !== $weekday) {
            $cursor->modify('+1 day');
        }

        [$sh, $sm] = $this->parseTime($timeStart);
        $cursor->setTime($sh, $sm, 0);

        $step   = $pattern === 'biweekly' ? '+2 weeks' : '+1 week';
        $max    = 200; // safety cap against misconfigured ranges
        $events = [];

        while ($cursor->format('Y-m-d') <= $limit->format('Y-m-d') && $max-- > 0) {
            $entry = [
                'title' => $title,
                'start' => $cursor->format('Y-m-d\TH:i:s'),
                'url'   => $url,
            ];

            if ($timeEnd) {
                [$eh, $em] = $this->parseTime($timeEnd);
                $endCursor = clone $cursor;
                $endCursor->setTime($eh, $em, 0);
                $entry['end'] = $endCursor->format('Y-m-d\TH:i:s');
            }

            $events[] = $entry;
            $cursor->modify($step);
        }

        return $events;
    }

    private function parseDate(string $value): ?\DateTime
    {
        $value = trim($value);
        foreach (['Y-m-d', 'd/m/Y', 'm/d/Y', 'd M Y', 'Y/m/d'] as $fmt) {
            $dt = \DateTime::createFromFormat($fmt, $value);
            if ($dt !== false) {
                $dt->setTime(0, 0, 0);
                return $dt;
            }
        }
        $ts = strtotime($value);
        return $ts !== false ? (new \DateTime())->setTimestamp($ts) : null;
    }

    /** Returns [hours, minutes] from any time string (12h or 24h). */
    private function parseTime(string $value): array
    {
        $value = trim($value);
        // 12-hour with AM/PM: "12:00:00 PM", "1:30 PM"
        foreach (['h:i:s A', 'g:i:s A', 'h:i A', 'g:i A'] as $fmt) {
            $dt = \DateTime::createFromFormat($fmt, $value);
            if ($dt !== false) {
                return [(int) $dt->format('H'), (int) $dt->format('i')];
            }
        }
        // 24-hour: "14:00:00", "14:00"
        $parts = explode(':', $value);
        return [(int) ($parts[0] ?? 0), (int) ($parts[1] ?? 0)];
    }
}
