<?php
$data = file_get_contents('page_49_data.json');
$json = json_decode($data, true);

function inspect_all($elements, $depth = 0) {
    foreach ($elements as $el) {
        $id = $el['id'] ?? '';
        $elType = $el['elType'] ?? '';
        $widgetType = $el['widgetType'] ?? '';
        $title = '';
        if (isset($el['settings']['title'])) {
            $title = is_string($el['settings']['title']) ? substr(strip_tags($el['settings']['title']), 0, 40) : '';
        }
        if (isset($el['settings']['editor'])) {
            $title = substr(strip_tags($el['settings']['editor']), 0, 40);
        }
        
        echo str_repeat("  ", $depth) . "[$elType] $widgetType ($id) - $title\n";
        
        if (isset($el['elements']) && is_array($el['elements'])) {
            inspect_all($el['elements'], $depth + 1);
        }
    }
}

inspect_all($json);
