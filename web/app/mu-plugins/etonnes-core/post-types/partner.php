<?php

add_action('init', function () {
    register_post_type('partner', [
        'labels' => [
            'name'          => __('Partenaires', 'etonnes'),
            'singular_name' => __('Partenaire', 'etonnes'),
            'add_new_item'  => __('Ajouter un partenaire', 'etonnes'),
            'edit_item'     => __('Modifier le partenaire', 'etonnes'),
            'not_found'     => __('Aucun partenaire trouvé', 'etonnes'),
        ],
        'public'              => false,
        'show_ui'             => true,
        'show_in_rest'        => true,
        'menu_icon'           => 'dashicons-groups',
        'supports'            => ['title', 'thumbnail'],
        'show_in_nav_menus'   => false,
        'rewrite'             => false,
    ]);
});
