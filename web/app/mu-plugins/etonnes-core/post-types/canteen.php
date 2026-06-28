<?php

add_action('init', function () {
    register_post_type('canteen', [
        'labels' => [
            'name'               => __('Cantines', 'etonnes'),
            'singular_name'      => __('Cantine', 'etonnes'),
            'add_new_item'       => __('Ajouter une cantine', 'etonnes'),
            'edit_item'          => __('Modifier la cantine', 'etonnes'),
            'new_item'           => __('Nouvelle cantine', 'etonnes'),
            'view_item'          => __('Voir la cantine', 'etonnes'),
            'search_items'       => __('Rechercher une cantine', 'etonnes'),
            'not_found'          => __('Aucune cantine trouvée', 'etonnes'),
        ],
        'public'       => true,
        'show_in_rest' => true,
        'has_archive'  => true,
        'menu_icon'    => 'dashicons-food',
        'supports'     => ['title', 'editor', 'thumbnail', 'excerpt'],
        'rewrite'      => ['slug' => 'cantines'],
    ]);
});
