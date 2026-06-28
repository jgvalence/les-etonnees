<?php

use Carbon_Fields\Container;
use Carbon_Fields\Field;

Container::make('post_meta', __('Paramètres du flash info', 'etonnes'))
    ->where('post_type', '=', 'flash-info')
    ->add_fields([
        // The post title is used as the banner text, so we just need enable/disable
        Field::make('checkbox', 'flash_active', __('Activer le bandeau', 'etonnes')),
        Field::make('color', 'flash_bg_color', __('Couleur de fond', 'etonnes'))
            ->set_default_value('#f59e0b'),
        Field::make('color', 'flash_text_color', __('Couleur du texte', 'etonnes'))
            ->set_default_value('#1a1a1a'),
        Field::make('text', 'flash_link_label', __('Libellé du lien (optionnel)', 'etonnes')),
        Field::make('text', 'flash_link_url', __('URL du lien (optionnel)', 'etonnes')),
    ]);
