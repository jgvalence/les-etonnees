<?php

use Carbon_Fields\Container;
use Carbon_Fields\Field;

Container::make('post_meta', __('Détails de l\'atelier', 'etonnes'))
    ->where('post_type', '=', 'workshop')
    ->add_fields([
        Field::make('select', 'workshop_frequency', __('Fréquence', 'etonnes'))
            ->set_options([
                'weekly'    => __('Hebdomadaire', 'etonnes'),
                'biweekly'  => __('Bi-mensuel', 'etonnes'),
                'monthly'   => __('Mensuel', 'etonnes'),
                'punctual'  => __('Ponctuel', 'etonnes'),
            ]),
        Field::make('text', 'workshop_schedule', __('Créneau', 'etonnes'))
            ->set_help_text(__('Ex: Tous les mardis de 14h à 16h', 'etonnes')),
        Field::make('text', 'workshop_location', __('Lieu', 'etonnes')),
        Field::make('text', 'workshop_price', __('Tarif', 'etonnes')),
        Field::make('text', 'workshop_contact', __('Contact', 'etonnes')),
        Field::make('checkbox', 'workshop_registration_required', __('Inscription obligatoire', 'etonnes')),
        Field::make('text', 'workshop_booking_url', __('Lien d\'inscription', 'etonnes')),

        Field::make('separator', 'workshop_sep_calendar', __('Calendrier', 'etonnes')),
        Field::make('checkbox', 'workshop_is_recurring', __('Afficher les dates dans le calendrier', 'etonnes')),
        Field::make('select', 'workshop_recurrence_weekday', __('Jour', 'etonnes'))
            ->set_options([
                '0' => __('Dimanche', 'etonnes'),
                '1' => __('Lundi', 'etonnes'),
                '2' => __('Mardi', 'etonnes'),
                '3' => __('Mercredi', 'etonnes'),
                '4' => __('Jeudi', 'etonnes'),
                '5' => __('Vendredi', 'etonnes'),
                '6' => __('Samedi', 'etonnes'),
            ]),
        Field::make('date', 'workshop_recurrence_from', __('Du', 'etonnes'))
            ->set_storage_format('Y-m-d'),
        Field::make('date', 'workshop_recurrence_to', __('Au', 'etonnes'))
            ->set_storage_format('Y-m-d'),
        Field::make('time', 'workshop_recurrence_time_start', __('Heure de début', 'etonnes'))
            ->set_storage_format('H:i'),
        Field::make('time', 'workshop_recurrence_time_end', __('Heure de fin (optionnel)', 'etonnes'))
            ->set_storage_format('H:i'),
    ]);
