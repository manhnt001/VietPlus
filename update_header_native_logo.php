<?php
require_once('wp-load.php');

$post_id = 19;
$logo_attachment_id = 21;
$logo_url = wp_get_attachment_url($logo_attachment_id);

echo "Attachment 21 URL: " . $logo_url . "\n";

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
            // 1. Native Image Widget using Attachment ID 21 (Vietplus Logo Image)
            [
                'id' => 'e3d50a4',
                'elType' => 'widget',
                'isInner' => false,
                'isLocked' => false,
                'widgetType' => 'image',
                'settings' => [
                    'image' => [
                        'url' => $logo_url,
                        'id' => $logo_attachment_id
                    ],
                    'image_size' => 'full',
                    'width' => ['unit' => 'px', 'size' => 140],
                    'link_to' => 'custom',
                    'link' => [
                        'url' => home_url('/'),
                        'is_external' => '',
                        'nofollow' => ''
                    ]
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

// Set theme mod and site_logo
set_theme_mod('custom_logo', $logo_attachment_id);
update_option('site_logo', $logo_attachment_id);

// Clear Elementor CSS Cache
if (class_exists('\Elementor\Plugin')) {
    \Elementor\Plugin::$instance->files_manager->clear_cache();
}

echo "Successfully configured Header #19 with Attachment ID 21 (Vietplus uploaded logo)!";
