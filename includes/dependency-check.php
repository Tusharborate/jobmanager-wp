<?php

if (!defined('ABSPATH')) exit;

add_action( 'admin_notices', function() {
    if ( ! class_exists( 'WPGraphQL' ) ) {
        ?>
        <div class="notice notice-warning is-dismissible">
            <p>
                <strong>Job Manager Plugin:</strong> We noticed <strong>WPGraphQL</strong> is not active. 
                The frontend job board will not function correctly without it.
            </p>
            <p>
                <a href="<?php echo esc_url( network_admin_url( 'plugin-install.php?tab=search&s=wp-graphql' ) ); ?>" class="button button-primary">
                    Install WPGraphQL
                </a>
            </p>
        </div>
        <?php
    }
} );