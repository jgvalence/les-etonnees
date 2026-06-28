<?php

use Carbon_Fields\Container;
use Carbon_Fields\Field;

Container::make('post_meta', __('Détails de la cantine', 'etonnes'))
    ->where('post_type', '=', 'canteen')
    ->add_fields([
        Field::make('text', 'canteen_address', __('Adresse', 'etonnes')),
        Field::make('text', 'canteen_city', __('Ville', 'etonnes')),
        Field::make('text', 'canteen_phone', __('Téléphone', 'etonnes')),
        Field::make('text', 'canteen_email', __('Email', 'etonnes')),
        Field::make('textarea', 'canteen_hours', __('Horaires', 'etonnes'))
            ->set_help_text(__('Un créneau par ligne, ex: Lundi 12h-14h', 'etonnes')),
        Field::make('rich_text', 'canteen_menu', __('Menus', 'etonnes')),
        Field::make('textarea', 'canteen_solidarity', __('Actions solidaires', 'etonnes'))
            ->set_help_text(__('Description des actions CPTS et boutique liée', 'etonnes')),
        Field::make('text', 'canteen_map_url', __('Lien Google Maps', 'etonnes')),
    ]);
