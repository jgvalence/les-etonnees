<?php

namespace App;

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');
    add_theme_support('html5', ['caption', 'comment-form', 'comment-list', 'gallery', 'search-form', 'script', 'style']);

    remove_theme_support('block-templates');
    remove_theme_support('core-block-patterns');

    add_image_size('card', 640, 400, true);
    add_image_size('hero', 1920, 800, true);
    add_image_size('gallery', 800, 600, true);
    add_image_size('partner-logo', 300, 150, false);

    register_nav_menus([
        'primary' => __('Navigation principale', 'etonnes'),
        'footer'  => __('Pied de page', 'etonnes'),
    ]);
}, 20);

// Strip default Gutenberg styles
add_action('wp_enqueue_scripts', function () {
    wp_dequeue_style('wp-block-library');
    wp_dequeue_style('wp-block-library-theme');
    wp_dequeue_style('global-styles');
}, 100);
