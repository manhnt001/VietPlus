<?php
require_once('wp-load.php');

global $wpdb;

$attachments = $wpdb->get_results("SELECT ID, post_title, guid, post_mime_type FROM {$wpdb->posts} WHERE post_type = 'attachment'");

echo "Total attachments found: " . count($attachments) . "\n";
foreach ($attachments as $att) {
    echo "ID: {$att->ID} | Title: {$att->post_title} | MIME: {$att->post_mime_type} | GUID: {$att->guid}\n";
}

$current_theme = get_stylesheet();
echo "\nCurrent Theme: " . $current_theme . "\n";
echo "Current custom_logo theme mod: " . get_theme_mod('custom_logo') . "\n";
echo "Current site_logo option: " . get_option('site_logo') . "\n";
