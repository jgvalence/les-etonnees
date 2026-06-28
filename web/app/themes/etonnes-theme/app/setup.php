<?php

namespace App;

use Roots\Acorn\Application;

// Theme supports
add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['caption', 'comment-form', 'comment-list', 'gallery', 'search-form', 'script', 'style']);
    add_theme_support('align-wide');
    add_theme_support('responsive-embeds');

    // Custom image sizes
    add_image_size('card', 640, 400, true);
    add_image_size('hero', 1920, 800, true);
    add_image_size('gallery', 800, 600, true);
    add_image_size('partner-logo', 300, 150, false);

    // Nav menus
    register_nav_menus([
        'primary'  => __('Navigation principale', 'etonnes'),
        'footer'   => __('Pied de page', 'etonnes'),
        'sitemap'  => __('Plan du site (footer)', 'etonnes'),
    ]);
});

// Enqueue assets built by Bud
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('etonnes', get_template_directory_uri() . '/public/app.css', [], null);
    wp_enqueue_script('etonnes', get_template_directory_uri() . '/public/app.js', [], null, true);
});

// Remove the default Gutenberg styles we're not using
add_action('wp_enqueue_scripts', function () {
    wp_dequeue_style('wp-block-library');
    wp_dequeue_style('wp-block-library-theme');
    wp_dequeue_style('global-styles');
}, 100);
