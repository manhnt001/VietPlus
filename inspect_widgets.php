<?php
$data = file_get_contents('footer_31_data.json');
$json = json_decode($data, true);

function inspect_details($elements) {
    foreach ($elements as $el) {
        $id = $el['id'] ?? '';
        $elType = $el['elType'] ?? '';
        $widgetType = $el['widgetType'] ?? '';
        $settings = $el['settings'] ?? [];
        
        if ($elType === 'widget') {
            echo "WIDGET [$widgetType] ($id):\n";
            foreach ($settings as $k => $v) {
                if (is_string($v) && strlen($v) > 0 && strlen($v) < 200) {
                    echo "  $k: $v\n";
                }
            }
        }
        if (isset($el['elements']) && is_array($el['elements'])) {
            inspect_details($el['elements']);
        }
    }
}

inspect_details($json);
