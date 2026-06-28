<?php

add_action('init', function () {
    register_post_type('workshop', [
        'labels' => [
            'name'          => __('Ateliers', 'etonnes'),
            'singular_name' => __('Atelier', 'etonnes'),
            'add_new_item'  => __('Ajouter un atelier', 'etonnes'),
            'edit_item'     => __('Modifier l\'atelier', 'etonnes'),
            'not_found'     => __('Aucun atelier trouvé', 'etonnes'),
        ],
        'public'       => true,
        'show_in_rest' => true,
        'has_archive'  => 'ateliers',
        'menu_icon'    => 'dashicons-hammer',
        'supports'     => ['title', 'editor', 'thumbnail', 'excerpt'],
        'taxonomies'   => ['event_type'],
        'rewrite'      => ['slug' => 'atelier'],
    ]);
});
