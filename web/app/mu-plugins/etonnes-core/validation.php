<?php

/**
 * Server-side validation for CPT meta fields.
 * If required fields are missing on publish, the post is reverted to draft
 * and an admin notice explains what's wrong.
 */

add_action('save_post', function (int $postId, \WP_Post $post) {
    static $running = false;
    if ($running) {
        return;
    }

    if (wp_is_post_autosave($postId) || wp_is_post_revision($postId)) {
        return;
    }
    if (! in_array($post->post_type, ['event', 'workshop', 'canteen'], true)) {
        return;
    }
    if ($post->post_status !== 'publish') {
        return;
    }

    $errors = etonnes_validate_post($postId, $post->post_type);
    if (empty($errors)) {
        return;
    }

    $running = true;
    wp_update_post(['ID' => $postId, 'post_status' => 'draft']);
    $running = false;

    set_transient('etonnes_validation_' . $postId, $errors, 60);
}, 20, 2);


add_action('admin_notices', function () {
    $screen = get_current_screen();
    if (! $screen || $screen->base !== 'post') {
        return;
    }

    $postId = isset($_GET['post']) ? (int) $_GET['post'] : 0;
    if (! $postId) {
        return;
    }

    $errors = get_transient('etonnes_validation_' . $postId);
    if (empty($errors)) {
        return;
    }

    delete_transient('etonnes_validation_' . $postId);

    echo '<div class="notice notice-error"><p><strong>'
        . esc_html__('Publication impossible — champs obligatoires manquants :', 'etonnes')
        . '</strong></p><ul style="list-style:disc;margin-left:1.5em">';
    foreach ($errors as $error) {
        echo '<li>' . esc_html($error) . '</li>';
    }
    echo '</ul></div>';
});


function etonnes_validate_post(int $postId, string $postType): array
{
    $errors = [];

    if ($postType === 'event') {
        if (! carbon_get_post_meta($postId, 'event_start')) {
            $errors[] = __('La date et heure de début sont obligatoires.', 'etonnes');
        }

        if (carbon_get_post_meta($postId, 'event_is_recurring')) {
            if (! carbon_get_post_meta($postId, 'event_recurrence_to')) {
                $errors[] = __('Récurrence : la date de fin de répétition est obligatoire.', 'etonnes');
            }
        }
    }

    if ($postType === 'workshop') {
        if (carbon_get_post_meta($postId, 'workshop_is_recurring')) {
            if (! carbon_get_post_meta($postId, 'workshop_recurrence_from')) {
                $errors[] = __('Calendrier : la date de début est obligatoire.', 'etonnes');
            }
            if (! carbon_get_post_meta($postId, 'workshop_recurrence_to')) {
                $errors[] = __('Calendrier : la date de fin est obligatoire.', 'etonnes');
            }
            if (! carbon_get_post_meta($postId, 'workshop_recurrence_time_start')) {
                $errors[] = __('Calendrier : l\'heure de début est obligatoire.', 'etonnes');
            }
        }
    }

    if ($postType === 'canteen') {
        if (carbon_get_post_meta($postId, 'canteen_is_recurring')) {
            if (! carbon_get_post_meta($postId, 'canteen_recurrence_from')) {
                $errors[] = __('Calendrier : la date de début est obligatoire.', 'etonnes');
            }
            if (! carbon_get_post_meta($postId, 'canteen_recurrence_to')) {
                $errors[] = __('Calendrier : la date de fin est obligatoire.', 'etonnes');
            }
            if (! carbon_get_post_meta($postId, 'canteen_recurrence_time_start')) {
                $errors[] = __('Calendrier : l\'heure de début est obligatoire.', 'etonnes');
            }
        }
    }

    return $errors;
}
