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
    ]);
