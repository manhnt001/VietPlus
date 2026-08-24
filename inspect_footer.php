<?php
require_once('wp-load.php');

$posts = get_posts([
    'post_type' => ['elementor_library', 'post', 'page'],
    'posts_per_page' => 20
]);

foreach ($posts as $post) {
    echo "ID: {$post->ID} | Title: {$post->post_title} | Type: {$post->post_type}\n";
}

$footer_post = get_post(31);
if ($footer_post) {
    echo "\n--- FOOTER POST 31 FOUND ---\n";
    echo "Title: " . $footer_post->post_title . "\n";
    echo "Status: " . $footer_post->post_status . "\n";
    $elementor_data = get_post_meta(31, '_elementor_data', true);
    echo "Elementor Data length: " . strlen($elementor_data) . "\n";
    file_put_contents('footer_31_data.json', $elementor_data);
} else {
    echo "\nPost 31 not found\n";
}
