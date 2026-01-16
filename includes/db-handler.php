<?php

if (!defined('ABSPATH')) exit;

function jm_create_db_table() {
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

function jm_activate_plugin() {
    // Check if WPGraphQL is active
    if ( ! class_exists( 'WPGraphQL' ) ) {
        // Deactivate this plugin immediately
        deactivate_plugins( plugin_basename( __FILE__ ) );
        
        // Kill execution and show an error message
        wp_die( 
            'This plugin requires <strong>WPGraphQL</strong> to be installed and activated. <br><br><a href="' . admin_url( 'plugins.php' ) . '">&laquo; Return to Plugins</a>' 
        );
    }

    // Otherwise, proceed with table creation...
    jm_create_db_table();
}

register_activation_hook(__FILE__, 'jm_activate_plugin');