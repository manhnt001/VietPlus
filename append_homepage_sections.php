<?php
require_once('wp-load.php');

// Fetch latest data from Revision 61
$data61 = get_post_meta(61, '_elementor_data', true);
$json = json_decode($data61, true);

if (!$json) {
    die("Failed to decode Revision 61 JSON");
}

// 1. Add 5-step Pills and Orange Button to Section 5 (OEM Container eaf5433)
$oem_pills_html = '
<div style="margin-top: 24px; margin-bottom: 28px;">
  <div style="display: inline-flex; align-items: center; gap: 8px; flex-wrap: wrap;">
    <span style="background-color: #EEF6F0; color: #4F8A5B; font-weight: 600; font-size: 13px; padding: 6px 16px; border-radius: 999px;">Idea</span>
    <span style="color: #94A3B8; font-size: 14px;">&rarr;</span>
    <span style="background-color: #EEF6F0; color: #4F8A5B; font-weight: 600; font-size: 13px; padding: 6px 16px; border-radius: 999px;">Sample</span>
    <span style="color: #94A3B8; font-size: 14px;">&rarr;</span>
    <span style="background-color: #EEF6F0; color: #4F8A5B; font-weight: 600; font-size: 13px; padding: 6px 16px; border-radius: 999px;">Packaging</span>
    <span style="color: #94A3B8; font-size: 14px;">&rarr;</span>
    <span style="background-color: #EEF6F0; color: #4F8A5B; font-weight: 600; font-size: 13px; padding: 6px 16px; border-radius: 999px;">Production</span>
    <span style="color: #94A3B8; font-size: 14px;">&rarr;</span>
    <span style="background-color: #EEF6F0; color: #4F8A5B; font-weight: 600; font-size: 13px; padding: 6px 16px; border-radius: 999px;">Delivery</span>
  </div>
</div>
<div style="margin-top: 28px;">
  <a href="/contact?type=oem" style="display: inline-flex; align-items: center; justify-content: center; background-color: #F09218; color: #ffffff; font-family: \'Inter\', sans-serif; font-weight: 600; font-size: 15px; padding: 14px 28px; border-radius: 8px; text-decoration: none; box-shadow: 0 4px 12px rgba(240, 146, 24, 0.25); transition: all 0.2s;">Discuss Your OEM Project</a>
</div>
';

// Locate container eaf5433 in section 5
if (isset($json[5]['elements'][0]['elements'][1]['elements'])) {
    $json[5]['elements'][0]['elements'][1]['elements'][] = [
        'id' => 'oem_pills_cta_widget',
        'elType' => 'widget',
        'isInner' => false,
        'isLocked' => false,
        'widgetType' => 'html',
        'settings' => [
            'html' => $oem_pills_html
        ]
    ];
}

// 2. Append Section 7: QUALITY & COMPLIANCE
$quality_section_html = '
<section style="padding: 80px 0; background-color: #ffffff; font-family: \'Inter\', sans-serif;">
  <div style="max-width: 1240px; margin: 0 auto; padding: 0 20px; display: grid; grid-template-columns: 1.1fr 1.3fr; gap: 60px; align-items: center;">
    
    <!-- LEFT TEXT -->
    <div>
      <span style="color: #4F8A5B; font-weight: 700; font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 12px; display: block;">QUALITY & COMPLIANCE</span>
      <h2 style="font-family: \'Manrope\', sans-serif; font-size: 38px; font-weight: 800; color: #004568; margin-bottom: 20px; line-height: 1.2;">Quality You Can Trust</h2>
      <p style="font-size: 16px; color: #475467; line-height: 1.6;">
        As a Vietnam food export company, we maintain consistent quality and meet international market requirements. Products are sourced from certified facilities, undergo rigorous testing and comply with global food safety standards — including halal-certified options.
      </p>
    </div>

    <!-- RIGHT 6 CERTIFICATION CARDS GRID -->
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px;">
      
      <div style="background: #ffffff; border: 1.5px solid #E4E7EC; border-radius: 12px; padding: 24px 16px; text-align: center;">
        <h4 style="font-family: \'Manrope\', sans-serif; font-size: 20px; font-weight: 800; color: #004568; margin-bottom: 6px; margin-top: 0;">HACCP</h4>
        <p style="font-size: 12px; color: #64748B; margin: 0; line-height: 1.3;">Hazard Analysis & Critical Control Points</p>
      </div>

      <div style="background: #ffffff; border: 1.5px solid #E4E7EC; border-radius: 12px; padding: 24px 16px; text-align: center;">
        <h4 style="font-family: \'Manrope\', sans-serif; font-size: 20px; font-weight: 800; color: #004568; margin-bottom: 6px; margin-top: 0;">ISO</h4>
        <p style="font-size: 12px; color: #64748B; margin: 0; line-height: 1.3;">ISO 22000 Food Safety</p>
      </div>

      <div style="background: #ffffff; border: 1.5px solid #E4E7EC; border-radius: 12px; padding: 24px 16px; text-align: center;">
        <h4 style="font-family: \'Manrope\', sans-serif; font-size: 20px; font-weight: 800; color: #004568; margin-bottom: 6px; margin-top: 0;">HALAL</h4>
        <p style="font-size: 12px; color: #64748B; margin: 0; line-height: 1.3;">Halal Certified</p>
      </div>

      <div style="background: #ffffff; border: 1.5px solid #E4E7EC; border-radius: 12px; padding: 24px 16px; text-align: center;">
        <h4 style="font-family: \'Manrope\', sans-serif; font-size: 20px; font-weight: 800; color: #004568; margin-bottom: 6px; margin-top: 0;">FDA</h4>
        <p style="font-size: 12px; color: #64748B; margin: 0; line-height: 1.3;">FDA Registered</p>
      </div>

      <div style="background: #ffffff; border: 1.5px solid #E4E7EC; border-radius: 12px; padding: 24px 16px; text-align: center;">
        <h4 style="font-family: \'Manrope\', sans-serif; font-size: 20px; font-weight: 800; color: #004568; margin-bottom: 6px; margin-top: 0;">BRC</h4>
        <p style="font-size: 12px; color: #64748B; margin: 0; line-height: 1.3;">British Retail Consortium</p>
      </div>

      <div style="background: #ffffff; border: 1.5px solid #E4E7EC; border-radius: 12px; padding: 24px 16px; text-align: center;">
        <h4 style="font-family: \'Manrope\', sans-serif; font-size: 20px; font-weight: 800; color: #004568; margin-bottom: 6px; margin-top: 0;">+ More</h4>
        <p style="font-size: 12px; color: #64748B; margin: 0; line-height: 1.3;">Additional certifications available</p>
      </div>

    </div>

  </div>
</section>
';

$json[] = [
    'id' => 'quality_compliance_container',
    'elType' => 'container',
    'isInner' => false,
    'isLocked' => false,
    'settings' => [
        'content_width' => 'full'
    ],
    'elements' => [
        [
            'id' => 'quality_compliance_widget',
            'elType' => 'widget',
            'isInner' => false,
            'isLocked' => false,
            'widgetType' => 'html',
            'settings' => [
                'html' => $quality_section_html
            ]
        ]
    ]
];

// 3. Append Section 8: GET IN TOUCH (TRUST & CTA)
$get_in_touch_html = '
<section style="padding: 90px 0; background-color: #EBF3F7; font-family: \'Inter\', sans-serif; text-align: center;">
  <div style="max-width: 900px; margin: 0 auto; padding: 0 20px;">
    <span style="color: #4F8A5B; font-weight: 700; font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 14px; display: block;">GET IN TOUCH</span>
    <h2 style="font-family: \'Manrope\', sans-serif; font-size: 42px; font-weight: 800; color: #004568; margin-bottom: 16px; line-height: 1.2;">Looking for a Reliable Vietnamese Food Supplier?</h2>
    <p style="font-size: 18px; color: #475467; max-width: 680px; margin: 0 auto 36px;">
      Let\'s explore how Vietplus can support your product, sourcing and OEM needs.
    </p>

    <div style="display: flex; gap: 20px; justify-content: center; align-items: center; flex-wrap: wrap;">
      <a href="/contact" style="display: inline-flex; align-items: center; gap: 8px; background-color: #ffffff; border: 1.5px solid #004568; color: #004568; font-weight: 600; font-size: 16px; padding: 14px 32px; border-radius: 999px; text-decoration: none; transition: all 0.2s;">
        Request a Quote &rarr;
      </a>
      <a href="/contact?type=sample" style="display: inline-flex; align-items: center; gap: 8px; color: #004568; font-weight: 600; font-size: 16px; text-decoration: none; padding: 14px 20px;">
        Request a Sample &rarr;
      </a>
    </div>
  </div>
</section>
';

$json[] = [
    'id' => 'get_in_touch_container',
    'elType' => 'container',
    'isInner' => false,
    'isLocked' => false,
    'settings' => [
        'content_width' => 'full'
    ],
    'elements' => [
        [
            'id' => 'get_in_touch_widget',
            'elType' => 'widget',
            'isInner' => false,
            'isLocked' => false,
            'widgetType' => 'html',
            'settings' => [
                'html' => $get_in_touch_html
            ]
        ]
    ]
];

// Encode updated data to JSON string
$updated_json_str = wp_json_encode($json);

// Save to Page 49
update_post_meta(49, '_elementor_data', wp_slash($updated_json_str));

// Clear Elementor CSS cache
if (class_exists('\Elementor\Plugin')) {
    \Elementor\Plugin::$instance->files_manager->clear_cache();
}

echo "Successfully updated Page #49 with OEM Pills, Orange CTA Button, Quality & Compliance section, and Get In Touch CTA banner!\n";
