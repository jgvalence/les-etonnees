<?php

use Carbon_Fields\Container;
use Carbon_Fields\Field;

Container::make('post_meta', __('Détails de l\'événement', 'etonnes'))
    ->where('post_type', '=', 'event')
    ->add_fields([
        Field::make('date_time', 'event_start', __('Date et heure de début', 'etonnes')),
        Field::make('date_time', 'event_end', __('Date et heure de fin', 'etonnes')),
        Field::make('text', 'event_location', __('Lieu', 'etonnes')),
        Field::make('text', 'event_address', __('Adresse', 'etonnes')),
        Field::make('text', 'event_price', __('Tarif', 'etonnes'))
            ->set_help_text(__('Ex: Gratuit, 5€, Sur inscription', 'etonnes')),
        Field::make('text', 'event_booking_url', __('Lien de réservation / HelloAsso', 'etonnes')),
        Field::make('checkbox', 'event_featured', __('Mettre en avant sur l\'accueil', 'etonnes')),
    ]);
