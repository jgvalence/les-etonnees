<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;

// Data available on every page
class App extends Composer
{
    protected static $views = ['*'];

    public function with(): array
    {
        $flash = get_posts(['post_type' => 'flash-info', 'posts_per_page' => 1]);
        $activeFlash = null;

        if ($flash) {
            $post = $flash[0];
            if (carbon_get_post_meta($post->ID, 'flash_active')) {
                $activeFlash = [
                    'text'       => $post->post_title,
                    'content'    => apply_filters('the_content', $post->post_content),
                    'bg'         => carbon_get_post_meta($post->ID, 'flash_bg_color') ?: '#f59e0b',
                    'color'      => carbon_get_post_meta($post->ID, 'flash_text_color') ?: '#1a1a1a',
                    'link_label' => carbon_get_post_meta($post->ID, 'flash_link_label'),
                    'link_url'   => carbon_get_post_meta($post->ID, 'flash_link_url'),
                ];
            }
        }

        return [
            'flash'        => $activeFlash,
            'helloasso'    => carbon_get_theme_option('helloasso_url'),
            'instagram'    => carbon_get_theme_option('instagram_url'),
            'contact_phone'=> carbon_get_theme_option('contact_phone'),
            'contact_email'=> carbon_get_theme_option('contact_email'),
            'contact_addr' => carbon_get_theme_option('contact_address'),
        ];
    }
}
