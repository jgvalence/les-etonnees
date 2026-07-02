<?php

use Carbon_Fields\Container;
use Carbon_Fields\Field;

Container::make('post_meta', __('Détails du partenaire', 'etonnes'))
    ->where('post_type', '=', 'partner')
    ->add_fields([
        Field::make('text', 'partner_url', __('Site web', 'etonnes')),
        Field::make('select', 'partner_type', __('Catégorie', 'etonnes'))
            ->set_options([
                'partner'    => __('Partenaire', 'etonnes'),
                'funder'     => __('Subventionneur', 'etonnes'),
                'trust'      => __('Ils nous font confiance', 'etonnes'),
            ]),
        Field::make('checkbox', 'partner_show_home', __('Afficher sur l\'accueil', 'etonnes')),
        Field::make('text', 'partner_order', __('Ordre d\'affichage', 'etonnes'))
            ->set_attribute('type', 'number')
            ->set_attribute('min', '0'),
    ]);
