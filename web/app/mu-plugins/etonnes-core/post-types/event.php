<?php

add_action('init', function () {
    // Taxonomy shared by events and workshops
    register_taxonomy('event_type', ['event', 'workshop'], [
        'labels' => [
            'name'          => __('Types', 'etonnes'),
            'singular_name' => __('Type', 'etonnes'),
        ],
        'public'       => true,
        'show_in_rest' => true,
        'hierarchical' => true,
        'rewrite'      => ['slug' => 'type-evenement'],
    ]);

    register_post_type('event', [
        'labels' => [
            'name'          => __('Événements', 'etonnes'),
            'singular_name' => __('Événement', 'etonnes'),
            'add_new_item'  => __('Ajouter un événement', 'etonnes'),
            'edit_item'     => __('Modifier l\'événement', 'etonnes'),
            'not_found'     => __('Aucun événement trouvé', 'etonnes'),
        ],
        'public'       => true,
        'show_in_rest' => true,
        'has_archive'  => 'evenements',
        'menu_icon'    => 'dashicons-calendar-alt',
        'supports'     => ['title', 'editor', 'thumbnail', 'excerpt'],
        'taxonomies'   => ['event_type'],
        'rewrite'      => ['slug' => 'evenement'],
    ]);
});
