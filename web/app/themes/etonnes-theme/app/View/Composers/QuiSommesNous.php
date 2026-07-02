<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;

class QuiSommesNous extends Composer
{
    protected static $views = ['page-qui-sommes-nous'];

    public function with(): array
    {
        $all = get_posts([
            'post_type'      => 'partner',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
            'orderby'        => 'title',
            'order'          => 'ASC',
        ]);

        $partners = [];
        $funders  = [];

        foreach ($all as $post) {
            $type = carbon_get_post_meta($post->ID, 'partner_type');
            if ($type === 'funder') {
                $funders[] = $post;
            } elseif ($type === 'partner') {
                $partners[] = $post;
            }
        }

        return compact('partners', 'funders');
    }
}
