<?php
require_once('wp-load.php');

$data61 = get_post_meta(61, '_elementor_data', true);
$json61 = json_decode($data61, true);

echo "Revision 61 top elements count: " . count($json61) . "\n";
foreach ($json61 as $idx => $el) {
    $title = '';
    array_walk_recursive($el, function($v, $k) use (&$title) {
        if (($k === 'title' || $k === 'editor') && is_string($v) && !empty(trim($v)) && empty($title)) {
            $title = substr(strip_tags(trim($v)), 0, 50);
        }
    });
    echo "Root [$idx] ID: {$el['id']} | Title: $title\n";
}
