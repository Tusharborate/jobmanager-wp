<?php

if (!defined('ABSPATH')) exit;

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
