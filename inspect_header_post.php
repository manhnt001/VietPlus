<?php
require_once('wp-load.php');

$header_post = get_post(19);
if ($header_post) {
    echo "ID: {$header_post->ID} | Title: {$header_post->post_title} | Type: {$header_post->post_type}\n";
    $elementor_data = get_post_meta(19, '_elementor_data', true);
    echo "Elementor Data length: " . strlen($elementor_data) . "\n";
    file_put_contents('header_19_data.json', $elementor_data);
} else {
    echo "Post 19 not found\n";
}
