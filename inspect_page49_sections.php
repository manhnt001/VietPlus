<?php
$data = file_get_contents('page_49_data.json');
$json = json_decode($data, true);

$sections = $json[0]['elements'] ?? [];
echo "Total sections inside root container: " . count($sections) . "\n";

foreach ($sections as $i => $sec) {
    $secId = $sec['id'] ?? '';
    $elType = $sec['elType'] ?? '';
    $widgetType = $sec['widgetType'] ?? '';
    echo "\n--- Section #$i (id: $secId, type: $elType $widgetType) ---\n";
    
    // Find text inside
    $text_found = [];
    array_walk_recursive($sec, function($val, $key) use (&$text_found) {
        if (($key === 'title' || $key === 'editor') && is_string($val) && strlen(trim($val)) > 0) {
            $text_found[] = substr(strip_tags(trim($val)), 0, 50);
        }
    });
    
    echo "Texts inside: " . implode(" | ", array_slice($text_found, 0, 6)) . "\n";
}
