<?php
/**
 * Plugin Name: Job Manager React + GraphQL
 * Description: Manage jobs with a React UI and GraphQL API.
 */

if (!defined('ABSPATH')) exit;

function jm_activate_plugin() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'custom_jobs';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        title varchar(255) NOT NULL,
        company varchar(255) NOT NULL,
        description text NOT NULL,
        created_at datetime DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY  (id)
    ) $charset_collate;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}
register_activation_hook(__FILE__, 'jm_activate_plugin');



add_action('admin_menu', function() {
    add_menu_page('Job Manager', 'Job Manager', 'manage_options', 'job-manager', 'jm_render_admin_page');
});

function jm_render_admin_page() {
    echo '<div id="job-manager-app"></div>';
}

add_action('admin_enqueue_scripts', function($hook) {
    if ($hook !== 'toplevel_page_job-manager') return;
    
    $asset_file = include(plugin_dir_path(__FILE__) . 'build/index.asset.php');
    wp_enqueue_script('jm-script', plugins_url('build/index.js', __FILE__), $asset_file['dependencies'], $asset_file['version']);
    wp_enqueue_style('wp-components'); // Optional: uses WP UI styles
});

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

add_action('graphql_register_types', function() {
    register_graphql_object_type('Job', [
        'fields' => [
            'id' => ['type' => 'Int'],
            'title' => ['type' => 'String'],
            'company' => ['type' => 'String'],
            'description' => ['type' => 'String'], // <--- ADD THIS LINE
        ],
    ]);

    register_graphql_field('RootQuery', 'allJobs', [
        'type' => ['list_of' => 'Job'],
        'resolve' => function() {
            global $wpdb;
            return $wpdb->get_results("SELECT * FROM {$wpdb->prefix}custom_jobs");
        }
    ]);
});

add_shortcode('display_jobs', function() {
    global $wpdb;
    $jobs = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}custom_jobs");
    
    $output = '<ul class="job-list">';
    foreach ($jobs as $job) {
        $output .= "<li><strong>{$job->title}</strong> at {$job->company}</li>";
    }
    return $output . '</ul>';
});


add_shortcode('job_board_react', function() {
    // This is where React will render on your page
    return '<div id="job-board-frontend"></div>';
});

add_action('wp_enqueue_scripts', function() {
    if (has_shortcode(get_post()->post_content, 'job_board_react')) {
        $asset_file = include(plugin_dir_path(__FILE__) . 'build/frontend.asset.php');
        
        wp_enqueue_script(
            'jm-frontend-js',
            plugins_url('build/frontend.js', __FILE__),
            $asset_file['dependencies'],
            $asset_file['version'],
            true
        );

        // This is important: load the WP components CSS on the frontend!
        wp_enqueue_style('wp-components');

        wp_localize_script('jm-frontend-js', 'appData', [
            'graphqlUrl' => home_url('/graphql')
        ]);
    }
});