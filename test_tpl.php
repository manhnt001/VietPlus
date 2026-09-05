<?php
require 'wp-load.php';
$posts = get_posts(array('post_type' => 'elementor_library', 'posts_per_page' => 1));
if(empty($posts)) die('No templates');
$post_id = $posts[0]->ID;
echo "Post ID: $post_id\n";
if (class_exists('\Elementor\Plugin')) {
    $html = \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $post_id );
    echo 'HTML size: ' . strlen($html) . "\n";
    echo substr(strip_tags($html), 0, 500);
} else {
    echo "Elementor not active\n";
}
