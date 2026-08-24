<?php
require_once('wp-load.php');

$data = file_get_contents('footer_31_data.json');
$json = json_decode($data, true);

function print_structure($elements, $indent = 0) {
    foreach ($elements as $el) {
        $type = isset($el['elType']) ? $el['elType'] : 'unknown';
        $widgetType = isset($el['widgetType']) ? $el['widgetType'] : '';
        $id = isset($el['id']) ? $el['id'] : '';
        echo str_repeat('  ', $indent) . "- [$type] $widgetType (id: $id)\n";
        if (isset($el['elements']) && is_array($el['elements'])) {
            print_structure($el['elements'], $indent + 1);
        }
    }
}

if ($json) {
    print_structure($json);
} else {
    echo "Failed to decode JSON\n";
}
