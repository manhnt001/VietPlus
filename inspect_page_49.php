<?php
require_once('wp-load.php');

$post = get_post(49);
if ($post) {
    echo "ID: {$post->ID} | Title: {$post->post_title} | Type: {$post->post_type}\n";
    $elementor_data = get_post_meta(49, '_elementor_data', true);
    echo "Elementor Data length: " . strlen($elementor_data) . "\n";
    file_put_contents('page_49_data.json', $elementor_data);
} else {
    echo "Post 49 not found\n";
}
