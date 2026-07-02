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

        Field::make('separator', 'canteen_sep_calendar', __('Calendrier', 'etonnes')),
        Field::make('checkbox', 'canteen_is_recurring', __('Afficher les dates dans le calendrier', 'etonnes')),
        Field::make('select', 'canteen_recurrence_pattern', __('Fréquence', 'etonnes'))
            ->set_options([
                'weekly'   => __('Hebdomadaire', 'etonnes'),
                'biweekly' => __('Toutes les 2 semaines', 'etonnes'),
            ]),
        Field::make('select', 'canteen_recurrence_weekday', __('Jour', 'etonnes'))
            ->set_options([
                '0' => __('Dimanche', 'etonnes'),
                '1' => __('Lundi', 'etonnes'),
                '2' => __('Mardi', 'etonnes'),
                '3' => __('Mercredi', 'etonnes'),
                '4' => __('Jeudi', 'etonnes'),
                '5' => __('Vendredi', 'etonnes'),
                '6' => __('Samedi', 'etonnes'),
            ]),
        Field::make('date', 'canteen_recurrence_from', __('Du', 'etonnes'))
            ->set_storage_format('Y-m-d'),
        Field::make('date', 'canteen_recurrence_to', __('Au', 'etonnes'))
            ->set_storage_format('Y-m-d'),
        Field::make('time', 'canteen_recurrence_time_start', __('Heure de début', 'etonnes'))
            ->set_storage_format('H:i'),
        Field::make('time', 'canteen_recurrence_time_end', __('Heure de fin', 'etonnes'))
            ->set_storage_format('H:i'),
    ]);
