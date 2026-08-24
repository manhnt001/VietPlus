<?php
require_once('wp-load.php');

$post_id = 31;
$data = file_get_contents('footer_31_data.json');
$json = json_decode($data, true);

if (!$json) {
    die("Failed to decode JSON");
}

// 1. Update Column 2 Title to uppercase "COMPANY"
foreach ($json[0]['elements'][1]['elements'] as &$widget) {
    if ($widget['id'] === '6b08b45') {
        $widget['settings']['title'] = 'COMPANY';
        $widget['settings']['title_color'] = '#FFFFFF';
        $widget['settings']['typography_font_weight'] = '700';
    }
}
unset($widget);

// 2. Update Column 3 Title to uppercase "PRODUCTS"
foreach ($json[0]['elements'][2]['elements'] as &$widget) {
    if ($widget['id'] === '6a756cf') {
        $widget['settings']['title'] = 'PRODUCTS';
        $widget['settings']['title_color'] = '#FFFFFF';
        $widget['settings']['typography_font_weight'] = '700';
    }
}
unset($widget);

// 3. Update Column 4 (Contact Column)
// Replace container 4af4d1d elements with Contact title + HTML widget for contact items & social icons
$column4_html = '
<div class="footer-contact-block" style="color: #ffffff; font-size: 14px;">
  <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px; color: rgba(255, 255, 255, 0.85);">
    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 002-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
    <a href="mailto:info@vietplus.com.vn" style="color: rgba(255, 255, 255, 0.85); text-decoration: none;">info@vietplus.com.vn</a>
  </div>
  <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px; color: rgba(255, 255, 255, 0.85);">
    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
    <a href="tel:+84283xxxxxxx" style="color: rgba(255, 255, 255, 0.85); text-decoration: none;">+84 28 3xxx xxxx</a>
  </div>
  <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 20px; color: rgba(255, 255, 255, 0.85);">
    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
    <span>Ho Chi Minh City, Vietnam</span>
  </div>
  <div style="display: flex; gap: 12px;">
    <a href="#" style="width: 36px; height: 36px; background-color: rgba(255, 255, 255, 0.15); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; color: #ffffff; text-decoration: none;">
      <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
    </a>
    <a href="#" style="width: 36px; height: 36px; background-color: rgba(255, 255, 255, 0.15); border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; color: #ffffff; text-decoration: none;">
      <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
    </a>
  </div>
</div>';

$json[0]['elements'][3]['elements'] = [
    [
        'id' => '757f82a',
        'elType' => 'widget',
        'isInner' => false,
        'isLocked' => false,
        'widgetType' => 'heading',
        'settings' => [
            'title' => 'CONTACT',
            'header_size' => 'div',
            'title_color' => '#FFFFFF',
            'typography_typography' => 'custom',
            'typography_font_family' => 'Roboto',
            'typography_font_weight' => '700',
            'typography_letter_spacing' => [
                'unit' => 'px',
                'size' => 0.8
            ]
        ]
    ],
    [
        'id' => 'contact_html_widget',
        'elType' => 'widget',
        'isInner' => false,
        'isLocked' => false,
        'widgetType' => 'html',
        'settings' => [
            'html' => $column4_html
        ]
    ]
];

// 4. Update Bottom Bar (Container c9ebb7b)
// Update Right Column 3a6c98e to contain Privacy Policy, Terms of Use, EN|VN switcher
foreach ($json[2]['elements'][1]['elements'] as &$widget) {
    if ($widget['id'] === 'ad7b908') {
        $widget['settings']['title'] = 'Privacy Policy';
        $widget['settings']['title_color'] = '#FFFFFF99';
    }
    if ($widget['id'] === '86e087f') {
        $widget['settings']['title'] = 'Terms of Use';
        $widget['settings']['title_color'] = '#FFFFFF99';
    }
    if ($widget['id'] === '7ae8aaf') {
        $widget['settings']['title'] = '<span style="display: inline-flex; align-items: center; background: rgba(0, 0, 0, 0.15); border-radius: 6px; padding: 2px 6px; gap: 4px; font-size: 12px; font-weight: 600;"><span style="background: rgba(255, 255, 255, 0.25); color: #ffffff; padding: 2px 6px; border-radius: 4px;">EN</span><span style="color: rgba(255, 255, 255, 0.6); padding: 2px 4px;">VN</span></span>';
    }
}
unset($widget);

// Encode back to JSON string
$new_json_str = wp_json_encode($json);

// Update database
update_post_meta($post_id, '_elementor_data', wp_slash($new_json_str));

// Clear Elementor CSS cache
if (class_exists('\Elementor\Plugin')) {
    \Elementor\Plugin::$instance->files_manager->clear_cache();
}

echo "Successfully updated Elementor Footer Post #31 in WordPress database!\n";
