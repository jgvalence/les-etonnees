<?php

add_action('init', function () {
    // Single-instance CPT used as a banner toggle on the home page.
    // Only one post should ever be created.
    register_post_type('flash-info', [
        'labels' => [
            'name'          => __('Flash Info', 'etonnes'),
            'singular_name' => __('Flash Info', 'etonnes'),
            'add_new_item'  => __('Ajouter un flash info', 'etonnes'),
            'edit_item'     => __('Modifier le flash info', 'etonnes'),
        ],
        'public'       => false,
        'show_ui'      => true,
        'show_in_rest' => true,
        'menu_icon'    => 'dashicons-megaphone',
        'supports'     => ['title', 'editor'],
        'rewrite'      => false,
    ]);
});
