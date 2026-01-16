<?php

if (!defined('ABSPATH')) exit;

add_action('admin_menu', function() {
    add_menu_page('Job Manager', 'Job Manager', 'manage_options', 'job-manager', 'jm_render_admin_page');
});

function jm_render_admin_page() {
    echo '<div id="job-manager-app"></div>';
}

add_action('admin_enqueue_scripts', function($hook) {
    if ($hook !== 'toplevel_page_job-manager') return;
    
    $asset_file_path = JM_PATH . 'build/index.asset.php';

    if (file_exists($asset_file_path)) {
        $asset_file = include($asset_file_path);
        
        wp_enqueue_script(
            'jm-script', 
            JM_URL . 'build/index.js', // Use JM_URL constant for the URL
            $asset_file['dependencies'], 
            $asset_file['version'],
            true
        );
        
        wp_enqueue_style('wp-components');
    }
});