<?php
/**
 * Plugin Name: Job Manager React + GraphQL
 * Description: Manage jobs with a React UI and GraphQL API.
 * Version: 1.0.0
 * Requires Plugins: wp-graphql
 */

if (!defined('ABSPATH')) exit;

// Define plugin constants for easier path management
define('JM_PATH', plugin_dir_path(__FILE__));
define('JM_URL', plugin_dir_url(__FILE__));

// 1. Database & Activation
require_once JM_PATH . 'includes/db-handler.php';
register_activation_hook(__FILE__, 'jm_activate_plugin');

// 2. Admin Interface
require_once JM_PATH . 'includes/admin-ui.php';

// 3. REST API Endpoints
require_once JM_PATH . 'includes/rest-api.php';

// 4. GraphQL Integration
require_once JM_PATH . 'includes/graphql-handler.php';

// 5. Shortcodes
require_once JM_PATH . 'includes/shortcode.php';

require_once JM_PATH . 'includes/dependency-check.php'; 