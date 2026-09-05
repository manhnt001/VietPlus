<?php
require 'wp-load.php';
$pages = get_posts(array('post_type' => 'page', 'post_status' => 'publish', 'posts_per_page' => 1));
if(empty($pages)) die('No pages');
$url = get_permalink($pages[0]->ID);
echo 'URL: ' . $url . "\n";
$response = wp_remote_get($url, array('timeout' => 30, 'sslverify' => false));
if (is_wp_error($response)) {
    die('Error: ' . $response->get_error_message());
}
$html = wp_remote_retrieve_body($response);
echo 'HTML size: ' . strlen($html) . "\n";

$dom = new DOMDocument();
@$dom->loadHTML('<?xml encoding="utf-8" ?>' . $html, LIBXML_NOERROR | LIBXML_NOWARNING);
$xpath = new DOMXPath($dom);
$query = '//text()[not(ancestor::script) and not(ancestor::style) and not(ancestor::header) and not(ancestor::footer) and not(ancestor::*[contains(@class, "elementor-location-header")]) and not(ancestor::*[contains(@class, "elementor-location-footer")])]';
$nodes = $xpath->query($query);
if ($nodes === false) {
    die('XPath failed');
}
$texts = array();
foreach ($nodes as $node) {
    $text = trim($node->nodeValue);
    if (strlen($text) > 2 && preg_match('/[a-zA-Z]/', $text)) {
        $text = preg_replace('/\s+/', ' ', $text);
        $texts[$text] = true;
    }
}
print_r(array_slice(array_keys($texts), 0, 20));
