<?php
$data = file_get_contents('page_49_data.json');
$json = json_decode($data, true);

echo "Total top-level containers: " . count($json) . "\n";
foreach ($json as $i => $c) {
    echo "Top Container #$i (id: " . ($c['id'] ?? '') . ")\n";
}
