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
        $cfReady = function_exists('carbon_get_post_meta');

        if ($flash && $cfReady) {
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

        $cfTheme = $cfReady && function_exists('carbon_get_theme_option');

        return [
            'flash'         => $activeFlash,
            'helloasso'     => $cfTheme ? carbon_get_theme_option('helloasso_url') : '',
            'mailchimp'     => $cfTheme ? carbon_get_theme_option('mailchimp_form_url') : '',
            'instagram'     => $cfTheme ? carbon_get_theme_option('instagram_url') : '',
            'contact_phone' => $cfTheme ? carbon_get_theme_option('contact_phone') : '',
            'contact_email' => $cfTheme ? carbon_get_theme_option('contact_email') : '',
            'contact_addr'  => $cfTheme ? carbon_get_theme_option('contact_address') : '',
        ];
    }
}
