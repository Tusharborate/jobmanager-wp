<?php

if (!defined('ABSPATH')) exit;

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
        $asset_file = include(JM_PATH . 'build/frontend.asset.php');
        
        wp_enqueue_script(
            'jm-frontend-js',
            JM_URL . 'build/frontend.js',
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