<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;

class FrontPage extends Composer
{
    protected static $views = ['front-page', 'home'];

    public function with(): array
    {
        return [
            'news'     => $this->latestNews(),
            'events'   => $this->featuredEvents(),
            'gallery'  => carbon_get_theme_option('home_gallery') ?: [],
            'partners' => $this->partners(),
        ];
    }

    private function latestNews(): array
    {
        return get_posts([
            'post_type'      => 'post',
            'posts_per_page' => 3,
            'post_status'    => 'publish',
        ]);
    }

    private function featuredEvents(): array
    {
        return get_posts([
            'post_type'      => ['event', 'workshop'],
            'posts_per_page' => 4,
            'post_status'    => 'publish',
            'meta_key'       => '_etonnes_event_start',
            'orderby'        => 'meta_value',
            'order'          => 'ASC',
        ]);
    }

    private function partners(): array
    {
        return get_posts([
            'post_type'      => 'partner',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
            'meta_key'       => '_etonnes_partner_order',
            'orderby'        => 'meta_value_num',
            'order'          => 'ASC',
        ]);
    }
}
