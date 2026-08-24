<?php
require_once('wp-load.php');

$data61 = get_post_meta(61, '_elementor_data', true);
$json61 = json_decode($data61, true);

$sec5 = $json61[5] ?? null;

function print_sec($el, $depth = 0) {
    $id = $el['id'] ?? '';
    $type = $el['elType'] ?? '';
    $widget = $el['widgetType'] ?? '';
    $title = '';
    if (isset($el['settings']['title']) && is_string($el['settings']['title'])) {
        $title = substr(strip_tags($el['settings']['title']), 0, 40);
    }
    if (isset($el['settings']['editor']) && is_string($el['settings']['editor'])) {
        $title = substr(strip_tags($el['settings']['editor']), 0, 40);
    }
    echo str_repeat("  ", $depth) . "[$type] $widget ($id) - $title\n";
    if (isset($el['elements']) && is_array($el['elements'])) {
        foreach ($el['elements'] as $child) {
            print_sec($child, $depth + 1);
        }
    }
}

if ($sec5) {
    print_sec($sec5);
}
