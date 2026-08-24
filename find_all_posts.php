<?php
require_once('wp-load.php');

global $wpdb;

$results = $wpdb->get_results("SELECT ID, post_title, post_type, post_status FROM {$wpdb->posts} WHERE post_type IN ('page', 'post', 'elementor_library', 'revision')");

foreach ($results as $row) {
    $meta_len = strlen(get_post_meta($row->ID, '_elementor_data', true));
    echo "ID: {$row->ID} | Title: {$row->post_title} | Type: {$row->post_type} | Status: {$row->post_status} | Meta Length: $meta_len\n";
}
