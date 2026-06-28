<?php

use Carbon_Fields\Container;
use Carbon_Fields\Field;

// Options page for the home page gallery
Container::make('theme_options', __('Réglages accueil', 'etonnes'))
    ->set_page_menu_title(__('Réglages accueil', 'etonnes'))
    ->set_icon('dashicons-admin-home')
    ->add_fields([
        Field::make('complex', 'home_gallery', __('Galerie photo (carousel)', 'etonnes'))
            ->set_layout('tabbed-vertical')
            ->add_fields([
                Field::make('image', 'gallery_image', __('Image', 'etonnes')),
                Field::make('text', 'gallery_caption', __('Légende', 'etonnes')),
                Field::make('text', 'gallery_alt', __('Texte alternatif (accessibilité)', 'etonnes')),
            ]),
        Field::make('text', 'helloasso_url', __('URL HelloAsso (dons)', 'etonnes')),
        Field::make('text', 'mailchimp_form_url', __('URL formulaire MailChimp', 'etonnes')),
        Field::make('text', 'instagram_url', __('Lien Instagram', 'etonnes')),
        Field::make('text', 'contact_phone', __('Téléphone de contact', 'etonnes')),
        Field::make('text', 'contact_email', __('Email de contact', 'etonnes')),
        Field::make('text', 'contact_address', __('Adresse', 'etonnes')),
    ]);
