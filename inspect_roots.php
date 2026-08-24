<?php
$data = file_get_contents('page_49_data.json');
$json = json_decode($data, true);

echo "Number of root elements in json: " . count($json) . "\n";

foreach ($json as $idx => $el) {
    echo "Root [$idx] ID: {$el['id']} | Type: {$el['elType']}\n";
    if (isset($el['elements'])) {
        foreach ($el['elements'] as $subIdx => $sub) {
            $subTitle = '';
            array_walk_recursive($sub, function($v, $k) use (&$subTitle) {
                if (($k === 'title' || $k === 'editor') && is_string($v) && !empty(trim($v)) && empty($subTitle)) {
                    $subTitle = substr(strip_tags(trim($v)), 0, 60);
                }
            });
            echo "  Sub [$subIdx] ID: {$sub['id']} | Type: {$sub['elType']} | Text: $subTitle\n";
        }
    }
}
