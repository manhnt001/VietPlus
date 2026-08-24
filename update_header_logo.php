<?php
require_once('wp-load.php');

$post_id = 19;

$logo_html = '
<a href="/" style="display: inline-flex; align-items: center; gap: 10px; text-decoration: none;">
  <svg width="38" height="38" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
    <!-- Star at top right -->
    <polygon points="72,12 75.5,22 86,22 77.5,28 80.5,38 72,32 63.5,38 66.5,28 58,22 68.5,22" fill="#004568"/>
    <!-- V wing swooshes -->
    <path d="M15 32 C 28 55, 42 75, 52 88 C 56 75, 70 48, 80 32 C 68 54, 55 72, 50 78 C 42 62, 30 46, 20 35 Z" fill="#004568"/>
    <path d="M28 35 C 38 52, 45 65, 50 78 C 58 58, 68 45, 75 38" stroke="#4F8A5B" stroke-width="4" fill="none" stroke-linecap="round"/>
  </svg>
  <div style="display: flex; flex-direction: column; justify-content: center;">
    <span style="font-family: \'Manrope\', sans-serif; font-size: 22px; font-weight: 800; color: #004568; letter-spacing: -0.5px; line-height: 1;">VIETPLUS</span>
    <span style="font-size: 8px; font-weight: 700; color: #4F8A5B; letter-spacing: 0.5px; margin-top: 3px; text-transform: uppercase;">Vietnamese Food Exporter</span>
  </div>
</a>
';

$header_right_html = '
<div style="display: flex; align-items: center; gap: 16px;">
  <!-- UK Flag Icon -->
  <span style="display: inline-flex; align-items: center; cursor: pointer;" title="English (UK)">
    <svg width="26" height="18" viewBox="0 0 60 30" style="border-radius: 3px; box-shadow: 0 1px 3px rgba(0,0,0,0.2);">
      <clipPath id="s"><path d="M0,0 v30 h60 v-30 z"/></clipPath>
      <clipPath id="t"><path d="M30,15 h30 v15 z v-15 h-30 z h-30 v-15 z v15 h30 z"/></clipPath>
      <g clip-path="url(#s)">
        <path d="M0,0 v30 h60 v-30 z" fill="#012169"/>
        <path d="M0,0 L60,30 M60,0 L0,30" stroke="#fff" stroke-width="6"/>
        <path d="M0,0 L60,30 M60,0 L0,30" clip-path="url(#t)" stroke="#C8102E" stroke-width="4"/>
        <path d="M30,0 v30 M0,15 h60" stroke="#fff" stroke-width="10"/>
        <path d="M30,0 v30 M0,15 h60" stroke="#C8102E" stroke-width="6"/>
      </g>
    </svg>
  </span>
  
  <!-- Yêu Cầu Báo Giá Orange Button -->
  <a href="/contact" style="display: inline-flex; align-items: center; justify-content: center; background-color: #F09218; color: #ffffff; font-family: \'Inter\', sans-serif; font-weight: 600; font-size: 14px; padding: 10px 20px; border-radius: 8px; text-decoration: none; transition: all 0.2s; white-space: nowrap; box-shadow: 0 2px 6px rgba(240, 146, 24, 0.25);">
    Yêu Cầu Báo Giá
  </a>
</div>
';

$header_json = [
    [
        'id' => 'fc7d250',
        'elType' => 'container',
        'isInner' => false,
        'isLocked' => false,
        'settings' => [
            'flex_direction' => 'row',
            'flex_align_items' => 'center',
            'justify_content' => 'space-between',
            'background_background' => 'classic',
            'background_color' => '#ffffff',
            'box_shadow_box_shadow_type' => 'yes',
            'box_shadow_box_shadow' => [
                'horizontal' => 0,
                'vertical' => 2,
                'blur' => 10,
                'spread' => 0,
                'color' => 'rgba(0, 0, 0, 0.04)'
            ],
            'padding' => [
                'unit' => 'px',
                'top' => '12',
                'right' => '40',
                'bottom' => '12',
                'left' => '40',
                'isLinked' => false
            ]
        ],
        'elements' => [
            // 1. Logo HTML Widget (Replaces theme-site-logo to guarantee immediate display)
            [
                'id' => 'header_logo_widget',
                'elType' => 'widget',
                'isInner' => false,
                'isLocked' => false,
                'widgetType' => 'html',
                'settings' => [
                    'html' => $logo_html
                ]
            ],
            // 2. Nav Menu Widget
            [
                'id' => '34c883d',
                'elType' => 'widget',
                'isInner' => false,
                'isLocked' => false,
                'widgetType' => 'nav-menu',
                'settings' => [
                    'menu' => 'menu',
                    'color_menu_item' => '#004568',
                    'color_menu_item_hover' => '#4F8A5B',
                    'menu_typography_typography' => 'custom',
                    'menu_typography_font_family' => 'Inter',
                    'menu_typography_font_size' => ['unit' => 'px', 'size' => 15],
                    'menu_typography_font_weight' => '600',
                    'padding_horizontal_menu_item' => ['unit' => 'px', 'size' => 14],
                    'padding_vertical_menu_item' => ['unit' => 'px', 'size' => 10]
                ]
            ],
            // 3. Right side controls: Flag & Yêu Cầu Báo Giá Button
            [
                'id' => 'header_controls_widget',
                'elType' => 'widget',
                'isInner' => false,
                'isLocked' => false,
                'widgetType' => 'html',
                'settings' => [
                    'html' => $header_right_html
                ]
            ]
        ]
    ]
];

$updated_header_str = wp_json_encode($header_json);

// Save to DB
update_post_meta($post_id, '_elementor_data', wp_slash($updated_header_str));

// Clear Elementor CSS Cache
if (class_exists('\Elementor\Plugin')) {
    \Elementor\Plugin::$instance->files_manager->clear_cache();
}

echo "Successfully replaced Site Logo widget with inline Vietplus vector logo in Header Post #19!\n";
