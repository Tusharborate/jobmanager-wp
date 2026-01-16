<?php

if (!defined('ABSPATH')) exit;

/**
 * Register the REST API Route for the React form
 */
add_action('rest_api_init', function () {
    register_rest_route('job-manager/v1', '/save', [
        'methods'  => 'POST',
        'callback' => 'jm_handle_save_job',
        'permission_callback' => function () {
            // Only allow logged-in admins to save data
            return current_user_can('manage_options');
        }
    ]);

    // New Route to GET all jobs
    register_rest_route('job-manager/v1', '/jobs', [
        'methods'  => 'GET',
        'callback' => 'jm_get_all_jobs',
        'permission_callback' => function () {
            return current_user_can('manage_options');
        }
    ]);

    register_rest_route('job-manager/v1', '/delete/(?P<id>\d+)', [
        'methods'  => 'DELETE',
        'callback' => 'jm_handle_delete_job',
        'permission_callback' => function () {
            return current_user_can('manage_options');
        }
    ]);

    register_rest_route('job-manager/v1', '/update/(?P<id>\d+)', [
        'methods'  => 'PUT',
        'callback' => 'jm_handle_update_job',
        'permission_callback' => function () {
            return current_user_can('manage_options');
        }
    ]);
});

/**
 * The callback function that handles the data insertion
 */
function jm_handle_save_job($request) {
    global $wpdb;
    $table_name = $wpdb->prefix . 'custom_jobs';

    // Get and sanitize parameters from the React apiFetch call
    $title       = sanitize_text_field($request->get_param('title'));
    $company     = sanitize_text_field($request->get_param('company'));
    $description = sanitize_textarea_field($request->get_param('description'));

    if (empty($title) || empty($company)) {
        return new WP_Error('missing_data', 'Title and Company are required', ['status' => 400]);
    }

    $result = $wpdb->insert(
        $table_name,
        [
            'title'       => $title,
            'company'     => $company,
            'description' => $description,
        ],
        ['%s', '%s', '%s']
    );

    if ($result === false) {
        return new WP_Error('db_error', 'Failed to save to database', ['status' => 500]);
    }

    return rest_ensure_response(['success' => true, 'id' => $wpdb->insert_id]);
}

function jm_get_all_jobs() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'custom_jobs';
    $results = $wpdb->get_results("SELECT * FROM $table_name ORDER BY created_at DESC");
    return rest_ensure_response($results);
}

// Callback function to delete the job
function jm_handle_delete_job($data) {
    global $wpdb;
    $table_name = $wpdb->prefix . 'custom_jobs';
    $id = $data['id'];

    $deleted = $wpdb->delete($table_name, ['id' => $id], ['%d']);

    if (!$deleted) {
        return new WP_Error('db_error', 'Could not delete from database', ['status' => 500]);
    }

    return rest_ensure_response(['success' => true]);
}

function jm_handle_update_job($request) {
    global $wpdb;
    $id = $request['id'];
    $table_name = $wpdb->prefix . 'custom_jobs';

    $updated = $wpdb->update(
        $table_name,
        [
            'title'       => sanitize_text_field($request->get_param('title')),
            'company'     => sanitize_text_field($request->get_param('company')),
            'description' => sanitize_textarea_field($request->get_param('description')),
        ],
        ['id' => $id],
        ['%s', '%s', '%s'],
        ['%d']
    );

    return rest_ensure_response(['success' => true]);
}