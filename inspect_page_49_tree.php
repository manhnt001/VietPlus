<?php
$data = file_get_contents('page_49_data.json');
$json = json_decode($data, true);

if ($json) {
    foreach ($json as $index => $container) {
        $id = $container['id'] ?? '';
        echo "Top Container #$index (id: $id):\n";
        if (isset($container['elements'])) {
            foreach ($container['elements'] as $sub) {
                $subId = $sub['id'] ?? '';
                $elType = $sub['elType'] ?? '';
                $widgetType = $sub['widgetType'] ?? '';
                echo "  - [$elType] $widgetType (id: $subId)\n";
                if (isset($sub['elements'])) {
                    foreach ($sub['elements'] as $subsub) {
                        $subsubId = $subsub['id'] ?? '';
                        $subsubWidget = $subsub['widgetType'] ?? '';
                        $subsubType = $subsub['elType'] ?? '';
                        echo "    -- [$subsubType] $subsubWidget (id: $subsubId)\n";
                    }
                }
            }
        }
    }
}
