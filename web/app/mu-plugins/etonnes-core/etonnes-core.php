<?php
/**
 * Plugin Name: Les Étonné.e.s — Core
 * Description: Custom post types, taxonomies, and Carbon Fields for the association site.
 * Version: 1.0.0
 */

if (! defined('ABSPATH')) {
    exit;
}

// Carbon Fields bootstrap — CF lives in the theme vendor, available after functions.php loads
add_action('after_setup_theme', function () {
    if (class_exists('\Carbon_Fields\Carbon_Fields')) {
        \Carbon_Fields\Carbon_Fields::boot();
    }
});

// Publish-time validation (required fields, conditional recurrence checks)
require_once __DIR__ . '/validation.php';

// Load post types
require_once __DIR__ . '/post-types/canteen.php';
require_once __DIR__ . '/post-types/event.php';
require_once __DIR__ . '/post-types/workshop.php';
require_once __DIR__ . '/post-types/partner.php';
require_once __DIR__ . '/post-types/flash-info.php';

// Load Carbon Fields definitions (after CF boots)
add_action('carbon_fields_register_fields', function () {
    require_once __DIR__ . '/carbon-fields/canteen-fields.php';
    require_once __DIR__ . '/carbon-fields/event-fields.php';
    require_once __DIR__ . '/carbon-fields/workshop-fields.php';
    require_once __DIR__ . '/carbon-fields/partner-fields.php';
    require_once __DIR__ . '/carbon-fields/flash-info-fields.php';
    require_once __DIR__ . '/carbon-fields/home-fields.php';
});
