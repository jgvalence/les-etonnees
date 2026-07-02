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
            'gallery'  => function_exists('carbon_get_theme_option') ? (carbon_get_theme_option('home_gallery') ?: []) : [],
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
            'post_type'      => 'event',
            'posts_per_page' => 4,
            'post_status'    => 'publish',
            'orderby'        => 'meta_value',
            'meta_key'       => '_event_start',
            'order'          => 'ASC',
            'meta_query'     => [[
                'key'     => '_event_start',
                'value'   => date('Y-m-d H:i:s'),
                'compare' => '>=',
                'type'    => 'DATETIME',
            ]],
        ]);
    }

    private function partners(): array
    {
        return get_posts([
            'post_type'      => 'partner',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
            'orderby'        => 'title',
            'order'          => 'ASC',
        ]);
    }
}
