<?php
require_once('wp-load.php');

$menus = wp_get_nav_menus();
echo "Total Menus: " . count($menus) . "\n";

foreach ($menus as $m) {
    echo "Menu ID: {$m->term_id} | Name: {$m->name} | Slug: {$m->slug}\n";
    $items = wp_get_nav_menu_items($m->term_id);
    if ($items) {
        foreach ($items as $it) {
            echo "  - Item: {$it->title} (URL: {$it->url}, Parent: {$it->menu_item_parent})\n";
        }
    }
}
