<?php
/**
 * Plugin Name: VietPlus B2B ACF Fields & UI
 * Description: Shortcodes and styling for B2B WooCommerce products (Elementor Compatible).
 * Author: Antigravity
 * Version: 3.0.0
 */

// =====================================================================
// 1. Inject Custom CSS for Shortcodes
// =====================================================================
add_action( 'wp_head', 'vietplus_inject_shortcode_css' );
function vietplus_inject_shortcode_css() {
    ?>
    <style>
        :root {
            --vp-green-dark: #0f362b;
            --vp-green-light: #f0f7f4;
            --vp-green-text: #198754;
            --vp-gray-bg: #f9fafb;
            --vp-gray-border: #e5e7eb;
            --vp-text: #4b5563;
            --vp-orange: #f59e0b;
        }

        /* Top Meta Boxes */
        .vp-meta-boxes { display: flex; flex-direction: column; gap: 0.75rem; }
        .vp-meta-box { background: var(--vp-green-light); padding: 1rem 1.5rem; border-radius: 8px; }
        .vp-meta-box span.vp-label { display: block; font-size: 0.75rem; text-transform: uppercase; color: var(--vp-green-text); font-weight: 700; margin-bottom: 0.25rem; }
        .vp-meta-box span.vp-value { display: block; font-size: 14px; color: var(--vp-green-dark); font-weight: 700; }

        /* Specification Table */
        .vp-spec-table-wrapper { border: 1px solid var(--vp-gray-border); border-radius: 8px; overflow: hidden; background: #fff;}
        .vp-spec-table { width: 100% !important; border-collapse: collapse !important; border: none !important; margin: 0 !important; }
        .vp-spec-table tr:nth-child(odd) th, .vp-spec-table tr:nth-child(odd) td { background-color: #ffffff !important; }
        .vp-spec-table tr:nth-child(even) th, .vp-spec-table tr:nth-child(even) td { background-color: #FAFCFB !important; }
        .vp-spec-table th, .vp-spec-table td { padding: 1rem 1.5rem !important; border: none !important; border-bottom: 1px solid var(--vp-gray-border) !important; text-align: left !important; vertical-align: middle !important; }
        .vp-spec-table th { width: 34% !important; font-weight: 700 !important; color: #17805F !important; font-size: 0.9rem !important; }
        .vp-spec-table td { color: #0B2D42 !important; font-size: 0.9rem !important; font-weight: 400 !important; }
        .vp-spec-table tr:last-child th, .vp-spec-table tr:last-child td { border-bottom: none !important; }

        /* Packaging Options */
        .vp-pack-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 1rem; }
        .vp-pack-card { background: #fff; border: 1px solid var(--vp-gray-border); border-radius: 8px; padding: 1.5rem; }
        .vp-pack-card h4 { margin: 0 0 0.5rem 0; color: var(--vp-green-dark); font-size: 1.1rem; font-weight: 700; }
        .vp-pack-card p { margin: 0 0 1rem 0; color: var(--vp-text); font-size: 0.9rem; line-height: 1.5; }
        .vp-pack-card span.vp-notice { font-size: 0.8rem; color: var(--vp-green-text); font-weight: 600;}

        .vp-moq-notice { background: var(--vp-green-light); padding: 1.25rem 1.5rem; border-radius: 8px; color: var(--vp-green-dark); font-weight: 600; font-size: 0.95rem;}
        .vp-moq-notice span { color: var(--vp-green-text); }

        /* Certificates */
        .vp-cert-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1.5rem;}
        .vp-cert-card { background: #fff; border: 1px solid var(--vp-gray-border); border-radius: 8px; padding: 1.5rem; text-align: center; }
        .vp-cert-card h4 { margin: 0 0 0.5rem 0; color: var(--vp-green-dark); font-size: 1.1rem; font-weight: 700;}
        .vp-cert-card p { margin: 0; color: var(--vp-text); font-size: 0.8rem; line-height: 1.4; }
        /* Tablet Responsive */
        @media (max-width: 1024px) {
            .vp-spec-table th, .vp-spec-table td { padding: 0.85rem 1rem !important; }
            .vp-spec-table th { width: 40% !important; }
        }
        
        /* Mobile Responsive */
        @media (max-width: 767px) {
            .vp-spec-table th, .vp-spec-table td { display: block !important; width: 100% !important; }
            .vp-spec-table th { padding-top: 1rem !important; padding-bottom: 0.25rem !important; border-bottom: none !important; }
            .vp-spec-table td { padding-top: 0 !important; padding-bottom: 1rem !important; border-bottom: 1px solid var(--vp-gray-border) !important; }
            .vp-spec-table tr:last-child td { border-bottom: none !important; }
            
            .vp-pack-grid { grid-template-columns: 1fr; gap: 1rem; }
            .vp-cert-grid { grid-template-columns: repeat(2, 1fr); gap: 1rem; }
            .vp-meta-boxes { gap: 0.5rem; }
        }
    </style>
    <?php
}

// =====================================================================
// 2. Elementor Compatible Shortcodes
// =====================================================================

// 0. Top Meta Boxes: [vietplus_meta_boxes]
add_shortcode( 'vietplus_meta_boxes', 'vietplus_render_meta_boxes' );
function vietplus_render_meta_boxes() {
    if ( ! function_exists( 'get_field' ) ) return '';
    $moq_lead = get_field('moq_lead_time');
    $shelf = get_field('shelf_life');
    ob_start();
    ?>
    <div class="vp-meta-boxes">
        <?php if($moq_lead): ?>
        <div class="vp-meta-box">
            <span class="vp-label">MOQ</span>
            <span class="vp-value"><?php echo esc_html($moq_lead); ?></span>
        </div>
        <div class="vp-meta-box">
            <span class="vp-label">Lead Time</span>
            <span class="vp-value">15 - 20 days</span>
        </div>
        <?php endif; ?>
        <?php if($shelf): ?>
        <div class="vp-meta-box">
            <span class="vp-label">Shelf Life</span>
            <span class="vp-value"><?php echo esc_html($shelf); ?></span>
        </div>
        <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();
}


// 1. Specification Table: [vietplus_spec_table]
add_shortcode( 'vietplus_spec_table', 'vietplus_render_spec_table_free' );
function vietplus_render_spec_table_free() {
    if ( ! function_exists( 'get_field' ) ) return '';
    $specs = array();
    
    // Check if ACF Pro Repeater is being used
    if ( have_rows('spec_table') ) {
        while ( have_rows('spec_table') ) {
            the_row();
            $label = get_sub_field('spec_label');
            $value = get_sub_field('spec_value');
            if ( ! empty($label) || ! empty($value) ) {
                $specs[] = array( 'label' => $label, 'value' => $value );
            }
        }
    } else {
        // Fallback to old fixed fields
        for ( $i = 1; $i <= 5; $i++ ) {
            $label = get_field( "spec_{$i}_label" );
            $value = get_field( "spec_{$i}_value" );
            if ( ! empty($label) || ! empty($value) ) {
                $specs[] = array( 'label' => $label, 'value' => $value );
            }
        }
    }
    
    if ( empty( $specs ) ) return '';
    ob_start();
    ?>
    <div class="vp-spec-table-wrapper">
        <table class="vp-spec-table">
            <tbody>
                <?php foreach ( $specs as $row ) : ?>
                <tr>
                    <th><?php echo esc_html($row['label']); ?></th>
                    <td><?php echo esc_html($row['value']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php
    return ob_get_clean();
}

// 2. Packaging Options: [vietplus_packaging_options]
add_shortcode( 'vietplus_packaging_options', 'vietplus_render_packaging_options_free' );
function vietplus_render_packaging_options_free() {
    if ( ! function_exists( 'get_field' ) ) return '';
    $packages = array();
    
    // Check if ACF Pro Repeater is being used
    if ( have_rows('packaging_options_repeater') ) {
        while ( have_rows('packaging_options_repeater') ) {
            the_row();
            $title = get_sub_field('pack_title');
            $desc = get_sub_field('pack_desc');
            if ( ! empty($title) || ! empty($desc) ) {
                $packages[] = array( 'title' => $title, 'desc' => $desc );
            }
        }
    } else {
        // Fallback to old fixed fields
        for ( $i = 1; $i <= 3; $i++ ) {
            $title = get_field( "pack_{$i}_title" );
            $desc = get_field( "pack_{$i}_desc" );
            if ( ! empty($title) || ! empty($desc) ) {
                $packages[] = array( 'title' => $title, 'desc' => $desc );
            }
        }
    }
    
    if ( empty( $packages ) ) return '';
    ob_start();
    ?>
    <div class="vp-pack-grid">
        <?php foreach ( $packages as $pkg ) : ?>
        <div class="vp-pack-card">
            <h4><?php echo esc_html($pkg['title']); ?></h4>
            <p><?php echo esc_html($pkg['desc']); ?></p>
            <span class="vp-notice">Custom artwork on request</span>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="vp-moq-notice">
        <span>Minimum order quantity</span> 1 x 20ft container &middot; Smaller trial orders can be discussed for new partners.
    </div>
    <?php
    return ob_get_clean();
}

// 3. Certifications: [vietplus_certifications]
add_shortcode( 'vietplus_certifications', 'vietplus_render_certifications' );
function vietplus_render_certifications() {
    if ( ! function_exists( 'get_field' ) ) return '';
    $certs_list = array();
    
    // Check if new ACF Pro Repeater is used
    if ( have_rows('certifications_repeater') ) {
        while ( have_rows('certifications_repeater') ) {
            the_row();
            $cert_name = get_sub_field('cert_name');
            if ( !empty($cert_name) ) {
                $certs_list[] = $cert_name;
            }
        }
    } else {
        // Fallback to old field
        $old_certs = get_field('certifications');
        if ( is_array($old_certs) ) {
            $certs_list = $old_certs;
        }
    }
    
    if( empty($certs_list) ) return '';

    // These are not all the same kind of thing: SMETA is an ethical audit of a
    // site and FDA is a registration, so neither reads as a "compliance
    // standard". Anything unmapped falls back to the generic wording.
    $cert_notes = array(
        'HACCP'      => 'Food safety management system',
        'ISO 22000'  => 'Food safety management system',
        'FSSC 22000' => 'GFSI-recognised food safety certification',
        'BRC'        => 'GFSI-recognised global food safety standard',
        'BRCGS'      => 'GFSI-recognised global food safety standard',
        'HALAL'      => 'Halal certification for export markets',
        'KOSHER'     => 'Kosher certification for export markets',
        'FDA'        => 'US FDA facility registration',
        'SGF'        => 'Juice industry voluntary control system',
        'SMETA'      => 'Sedex ethical trade audit',
    );

    ob_start();
    ?>
    <div class="vp-cert-grid">
        <?php foreach ( $certs_list as $cert ) : ?>
        <div class="vp-cert-card">
            <h4><?php echo esc_html($cert); ?></h4>
            <p><?php echo esc_html( isset($cert_notes[ strtoupper(trim($cert)) ]) ? $cert_notes[ strtoupper(trim($cert)) ] : 'International compliance standard' ); ?></p>
        </div>
        <?php endforeach; ?>
    </div>
    <?php
    return ob_get_clean();
}

// =====================================================================
// 4. Global Elementor Form Email Template
// =====================================================================

add_filter( 'elementor_pro/forms/wp_mail_message', 'vietplus_custom_elementor_email_template', 10, 1 );
function vietplus_custom_elementor_email_template( $message ) {
    // Prevent double wrapping if the user already pasted the HTML manually
    if ( strpos( $message, 'vietplus-email-wrapper' ) !== false ) {
        return $message;
    }

    // Replace Elementor's raw '---' separator with an elegant full-width dashed line
    $message = str_replace( '---', '<hr style="border: none; border-top: 1px dashed #c1d5ce; margin: 25px -20px; border-bottom: 0;">', $message );

    // Get the form name robustly from the Elementor execution call stack
    $form_title = 'Yêu Cầu Liên Hệ Mới';
    $trace = debug_backtrace( DEBUG_BACKTRACE_PROVIDE_OBJECT, 6 );
    foreach ( $trace as $t ) {
        if ( isset($t['function']) && $t['function'] === 'run' && isset($t['args'][0]) ) {
            $record = $t['args'][0];
            if ( is_object($record) && method_exists($record, 'get_form_settings') ) {
                $name = $record->get_form_settings('form_name');
                if ( !empty($name) ) {
                    $form_title = esc_html( $name );
                }
                break;
            }
        }
    }

    $is_catalogue = ( stripos( $form_title, 'catalogue' ) !== false || stripos( $form_title, 'catalog' ) !== false );
    $is_email_2 = false;
    
    // Check if this is Email 2 (sent to customer) by inspecting the trace object
    foreach ( $trace as $t ) {
        if ( isset($t['object']) && is_object($t['object']) ) {
            $obj_class = get_class($t['object']);
            if ( stripos($obj_class, 'email2') !== false ) {
                $is_email_2 = true;
                break;
            }
        }
    }

    if ( $is_email_2 ) {
        $greeting_text = 'Xin chào! Cảm ơn bạn đã quan tâm đến sản phẩm của VietPlus:';
        $footer_text = 'Chúng tôi sẽ sớm liên hệ lại với bạn. Xin cảm ơn!';
    } else {
        $greeting_text = $is_catalogue 
            ? 'Xin chào! Có một khách hàng vừa đăng ký tải Catalogue từ Website:' 
            : 'Xin chào! Có một khách hàng vừa gửi liên hệ từ Website:';
        
        $footer_text = $is_catalogue
            ? 'Khách hàng này đã nhận được link tải Catalogue. Vui lòng lưu trữ thông tin để chăm sóc sau này!'
            : 'Vui lòng phản hồi khách hàng trong thời gian sớm nhất để tăng tỷ lệ chốt đơn!';
    }

    $header = '<div class="vietplus-email-wrapper" style="font-family: Arial, Helvetica, sans-serif; background-color: #f0f7f4; padding: 40px 20px; margin: 0;">
    <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 10px; overflow: hidden; border: 1px solid #e5e7eb; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
        
        <div style="background-color: #0f362b; padding: 25px 20px; text-align: center; border-bottom: 5px solid #f59e0b;">
            <h1 style="color: #ffffff; margin: 0; font-size: 24px; font-weight: bold; text-transform: uppercase; letter-spacing: 1px;">' . $form_title . '</h1>
            <p style="color: #a7d0c2; margin: 5px 0 0 0; font-size: 14px;">Hệ thống xuất khẩu VietPlus B2B</p>
        </div>
        
        <div style="padding: 30px 25px; color: #0B2D42; line-height: 1.6;">
            <p style="font-size: 16px; margin-top: 0; margin-bottom: 20px; font-weight: bold; color: #17805F;">
                ' . $greeting_text . '
            </p>
            
            <div style="background-color: #FAFCFB; padding: 20px; border-radius: 8px; border: 1px dashed #c1d5ce; font-size: 15px;">';

    $footer = '</div>
            <p style="margin-top: 25px; font-size: 14px; color: #666;">
                ' . $footer_text . '
            </p>
        </div>
        
        <div style="background-color: #f9fafb; padding: 15px; text-align: center; font-size: 12px; color: #888; border-top: 1px solid #e5e7eb;">
            Email này được gửi tự động từ hệ thống bảo mật của <strong>VietPlus</strong>.
        </div>
    </div>
</div>';

    return $header . $message . $footer;
}
