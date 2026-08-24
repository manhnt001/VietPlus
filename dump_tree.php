<?php
$data = file_get_contents('page_49_data.json');
$json = json_decode($data, true);

function dump_tree($item, $path = "") {
    $id = $item['id'] ?? 'no-id';
    $type = $item['elType'] ?? 'no-type';
    $widget = $item['widgetType'] ?? '';
    
    $title = '';
    if (isset($item['settings']['title']) && is_string($item['settings']['title'])) {
        $title = substr(strip_tags($item['settings']['title']), 0, 40);
    }
    
    echo "$path [$type] $widget ($id) - $title\n";
    
    if (isset($item['elements']) && is_array($item['elements'])) {
        foreach ($item['elements'] as $idx => $child) {
            dump_tree($child, $path . "/$idx");
        }
    }
}

foreach ($json as $i => $root) {
    dump_tree($root, "root-$i");
}
