<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;

class PageCantines extends Composer
{
    protected static $views = ['page-nos-cantines'];

    public function with(): array
    {
        return [
            'cantines' => get_posts([
                'post_type'      => 'canteen',
                'posts_per_page' => -1,
                'post_status'    => 'publish',
                'orderby'        => 'menu_order title',
                'order'          => 'ASC',
            ]),
        ];
    }
}
