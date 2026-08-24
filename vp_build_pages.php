<?php
/**
 * VIETPLUS – VP_BUILD_PAGES
 * Dung lai trang About Us (#126) va Contact (#119) bang widget Elementor that.
 * Toan bo tieng Anh. Form Contact luu vao DATABASE (Elementor > Submissions).
 *
 *   Xem truoc : http://localhost/VietPlus/vp_build_pages.php
 *   Ap dung   : http://localhost/VietPlus/vp_build_pages.php?apply=1
 *   Hoan tac  : http://localhost/VietPlus/vp_restore.php
 */

@ini_set( 'display_errors', '1' );
@ini_set( 'display_startup_errors', '1' );
error_reporting( E_ALL );

require_once __DIR__ . '/wp-load.php';

if ( ! defined( 'VP_RUNNER' ) && ( ! is_user_logged_in() || ! current_user_can( 'manage_options' ) ) ) {
	wp_die( 'Ban can dang nhap wp-admin bang tai khoan Administrator.' );
}

if ( ! defined( 'VP_RUNNER' ) && ! headers_sent() ) { header( 'Content-Type: text/plain; charset=utf-8' ); }

$APPLY = defined( 'VP_RUNNER' ) ? true : ( isset( $_GET['apply'] ) && '1' === $_GET['apply'] );

/* ==================================================================
 * 1. DESIGN TOKEN – lay dung mau/font ban dang dung o trang chu
 * ================================================================== */
define( 'VP_NAVY',   '#0B2D42' );
define( 'VP_GREEN',  '#1B6B3C' );
define( 'VP_GREEN2', '#17805F' );
define( 'VP_ORANGE', '#F09218' );
define( 'VP_MUTED',  '#475467' );
define( 'VP_TEXT',   '#090909' );
define( 'VP_BORDER', '#E4E7EC' );
define( 'VP_SOFT',   '#F5F8F9' );
define( 'VP_BLUE',   '#EAF2F7' );
define( 'VP_MINT',   '#EFF6F2' );
define( 'VP_HEAD_FONT', 'Manrope' );
define( 'VP_BODY_FONT', 'Inter' );

/* ==================================================================
 * 2. HELPER
 * ================================================================== */
$GLOBALS['vp_seq'] = 0;
function vp_id( $seed ) {
	$GLOBALS['vp_seq']++;
	return substr( md5( $seed . '|' . $GLOBALS['vp_seq'] ), 0, 7 );
}
function vp_px( $n )  { return [ 'unit' => 'px', 'size' => $n, 'sizes' => [] ]; }
function vp_pc( $n )  { return [ 'unit' => '%',  'size' => $n, 'sizes' => [] ]; }
function vp_pad( $t, $r, $b, $l ) { return [ 'unit' => 'px', 'top' => (string) $t, 'right' => (string) $r, 'bottom' => (string) $b, 'left' => (string) $l, 'isLinked' => false ]; }
function vp_gap( $n ) { return [ 'column' => (string) $n, 'row' => (string) $n, 'isLinked' => true, 'unit' => 'px', 'size' => $n ]; }
function vp_rad( $n ) { return [ 'unit' => 'px', 'top' => (string) $n, 'right' => (string) $n, 'bottom' => (string) $n, 'left' => (string) $n, 'isLinked' => true ]; }

function vp_cont( $seed, $settings = [], $children = [] ) {
	return [
		'id'       => vp_id( $seed ),
		'elType'   => 'container',
		'settings' => $settings,
		'elements' => $children,
		'isInner'  => false,
	];
}
function vp_w( $seed, $type, $settings = [] ) {
	return [
		'id'         => vp_id( $seed ),
		'elType'     => 'widget',
		'settings'   => $settings,
		'elements'   => [],
		'widgetType' => $type,
		'isInner'    => false,
	];
}

/* --- khoi chu dung lai nhieu lan --- */
function vp_kicker( $text, $align = 'left' ) {
	return vp_w( 'kicker' . $text, 'heading', [
		'title' => $text, 'header_size' => 'div', 'align' => $align,
		'typography_typography'  => 'custom',
		'typography_font_family' => VP_BODY_FONT,
		'typography_font_size'   => vp_px( 14 ),
		'typography_font_weight' => '600',
		'typography_letter_spacing' => vp_px( 0.6 ),
		'title_color' => VP_GREEN,
	] );
}
function vp_title( $text, $size = 40, $lh = 48, $align = 'left', $tag = 'h2' ) {
	return vp_w( 'title' . $text, 'heading', [
		'title' => $text, 'header_size' => $tag, 'align' => $align,
		'typography_typography'  => 'custom',
		'typography_font_family' => VP_HEAD_FONT,
		'typography_font_size'   => vp_px( $size ),
		'typography_font_weight' => '800',
		'typography_line_height' => vp_px( $lh ),
		'title_color' => VP_NAVY,
		'typography_font_size_tablet' => vp_px( max( 24, (int) round( $size * 0.8 ) ) ),
		'typography_line_height_tablet' => vp_px( max( 32, (int) round( $lh * 0.82 ) ) ),
		'typography_font_size_mobile' => vp_px( max( 22, (int) round( $size * 0.62 ) ) ),
		'typography_line_height_mobile' => vp_px( max( 30, (int) round( $lh * 0.68 ) ) ),
		'_margin' => vp_pad( 0, 0, 0, 0 ),
	] );
}
function vp_text( $text, $size = 16, $lh = 26, $color = VP_MUTED, $align = 'left', $weight = '400' ) {
	return vp_w( 'text' . substr( $text, 0, 25 ), 'heading', [
		'title' => $text, 'header_size' => 'div', 'align' => $align,
		'typography_typography'  => 'custom',
		'typography_font_family' => VP_BODY_FONT,
		'typography_font_size'   => vp_px( $size ),
		'typography_font_weight' => $weight,
		'typography_line_height' => vp_px( $lh ),
		'title_color' => $color,
	] );
}
function vp_btn( $text, $link, $style = 'primary' ) {
	$s = [
		'text' => $text,
		'link' => [ 'url' => $link, 'is_external' => '', 'nofollow' => '' ],
		'border_radius' => vp_rad( 12 ),
		'typography_typography'  => 'custom',
		'typography_font_family' => VP_BODY_FONT,
		'typography_font_size'   => vp_px( 15 ),
		'typography_font_weight' => '600',
		'text_padding' => vp_pad( 15, 28, 15, 28 ),
	];
	if ( 'primary' === $style ) {
		$s['background_color'] = VP_ORANGE;
		$s['button_text_color'] = '#FFFFFF';
	} else {
		$s['background_color'] = '#FFFFFF';
		$s['button_text_color'] = VP_NAVY;
		$s['border_border'] = 'solid';
		$s['border_width']  = vp_pad( 1, 1, 1, 1 );
		$s['border_color']  = VP_NAVY;
	}
	return vp_w( 'btn' . $text . $link, 'button', $s );
}

/** Container top-level cua 1 section */
function vp_section( $seed, $children, $bg = null, $padDesktop = [ 64, 56 ], $extra = [] ) {
	$s = [
		'padding'        => vp_pad( $padDesktop[0], $padDesktop[1], $padDesktop[0], $padDesktop[1] ),
		'padding_tablet' => vp_pad( (int) round( $padDesktop[0] * 0.8 ), 32, (int) round( $padDesktop[0] * 0.8 ), 32 ),
		'padding_mobile' => vp_pad( (int) round( $padDesktop[0] * 0.62 ), 20, (int) round( $padDesktop[0] * 0.62 ), 20 ),
		'flex_gap'       => vp_gap( 24 ),
	];
	if ( $bg ) {
		$s['background_background'] = 'classic';
		$s['background_color']      = $bg;
	}
	return vp_cont( $seed, array_merge( $s, $extra ), $children );
}

/** Hang ngang chia cot deu, tu dong xuong dong o tablet/mobile */
function vp_row( $seed, $children, $colPercent, $gapPx = 24 ) {
	$wrapped = [];
	foreach ( $children as $c ) {
		$c['settings'] = array_merge( [
			'content_width' => 'full',
			'width'         => vp_pc( $colPercent ),
			'width_tablet'  => vp_pc( 47.5 ),
			'width_mobile'  => vp_pc( 100 ),
			'_flex_size'    => 'none',
			'_element_width' => 'initial',
		], $c['settings'] );
		$wrapped[] = $c;
	}
	return vp_cont( $seed, [
		'content_width'        => 'full',
		'flex_direction'       => 'row',
		'flex_gap'             => vp_gap( $gapPx ),
		'flex_wrap'            => 'wrap',
		'flex_wrap_tablet'     => 'wrap',
		'flex_direction_mobile' => 'column',
		'flex_align_items'     => 'stretch',
	], $wrapped );
}

/* ==================================================================
 * 3. CAC KHOI NOI DUNG
 * ================================================================== */

/** Bang thong so ky thuat: mang [ [nhan, gia tri], ... ] */
function vp_spec_table( $seed, array $rows ) {
	$items = [];
	$i = 0;
	foreach ( $rows as $r ) {
		$i++;
		$bg = ( $i % 2 === 1 ) ? '#FFFFFF' : '#FAFCFB';
		$items[] = vp_cont( $seed . 'row' . $i, [
			'content_width'   => 'full',
			'flex_direction'  => 'row',
			'flex_align_items' => 'flex-start',
			'flex_gap'        => vp_gap( 16 ),
			'padding'         => vp_pad( 14, 22, 14, 22 ),
			'padding_mobile'  => vp_pad( 12, 16, 12, 16 ),
			'background_background' => 'classic',
			'background_color'      => $bg,
			'border_border' => 'solid',
			'border_width'  => [ 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => ( $i === count( $rows ) ? '0' : '1' ), 'left' => '0', 'isLinked' => false ],
			'border_color'  => VP_BORDER,
			'flex_direction_mobile' => 'column',
		], [
			array_merge( vp_text( $r[0], 14, 22, VP_GREEN2, 'left', '700' ), [] ),
			vp_text( $r[1], 14, 22, VP_NAVY ),
		] );
		/* chia cot 38 / 62 */
		$items[ count( $items ) - 1 ]['elements'][0]['settings']['_element_width'] = 'initial';
		$items[ count( $items ) - 1 ]['elements'][0]['settings']['_element_custom_width'] = vp_pc( 34 );
		$items[ count( $items ) - 1 ]['elements'][0]['settings']['_element_custom_width_mobile'] = vp_pc( 100 );
		$items[ count( $items ) - 1 ]['elements'][1]['settings']['_element_width'] = 'initial';
		$items[ count( $items ) - 1 ]['elements'][1]['settings']['_element_custom_width'] = vp_pc( 62 );
		$items[ count( $items ) - 1 ]['elements'][1]['settings']['_element_custom_width_mobile'] = vp_pc( 100 );
	}

	return vp_cont( $seed . 'tbl', [
		'content_width' => 'full',
		'flex_gap'      => vp_gap( 0 ),
		'border_border' => 'solid',
		'border_width'  => vp_pad( 1, 1, 1, 1 ),
		'border_color'  => VP_BORDER,
		'border_radius' => vp_rad( 12 ),
		'overflow'      => 'hidden',
	], $items );
}

/** The dong goi */
function vp_pack_card( $seed, $name, $detail, $note ) {
	return vp_cont( $seed, [
		'content_width' => 'full',
		'flex_gap'      => vp_gap( 8 ),
		'padding'       => vp_pad( 24, 24, 24, 24 ),
		'background_background' => 'classic',
		'background_color'      => '#FFFFFF',
		'border_border' => 'solid',
		'border_width'  => vp_pad( 1, 1, 1, 1 ),
		'border_color'  => VP_BORDER,
		'border_radius' => vp_rad( 12 ),
	], [
		vp_w( $seed . 'n', 'heading', [
			'title' => $name, 'header_size' => 'h5',
			'typography_typography' => 'custom',
			'typography_font_family' => VP_HEAD_FONT,
			'typography_font_size' => vp_px( 18 ),
			'typography_font_weight' => '700',
			'title_color' => VP_NAVY,
		] ),
		vp_text( $detail, 14, 22, VP_MUTED ),
		vp_text( $note, 13, 20, VP_GREEN2, 'left', '600' ),
	] );
}

/** The chung nhan */
function vp_cert_card( $seed, $code, $desc ) {
	return vp_cont( $seed, [
		'content_width'    => 'full',
		'flex_gap'         => vp_gap( 6 ),
		'flex_align_items' => 'center',
		'flex_justify_content' => 'center',
		'padding'          => vp_pad( 22, 12, 22, 12 ),
		'background_background' => 'classic',
		'background_color' => '#FFFFFF',
		'border_border'    => 'solid',
		'border_width'     => vp_pad( 1, 1, 1, 1 ),
		'border_color'     => VP_BORDER,
		'border_radius'    => vp_rad( 12 ),
	], [
		vp_w( $seed . 'c', 'heading', [
			'title' => $code, 'header_size' => 'h5', 'align' => 'center',
			'typography_typography' => 'custom',
			'typography_font_family' => VP_HEAD_FONT,
			'typography_font_size' => vp_px( 19 ),
			'typography_font_weight' => '800',
			'title_color' => '#12384E',
		] ),
		vp_text( $desc, 11, 16, '#64748B', 'center' ),
	] );
}

/** Pill thong tin nhanh o hero (MOQ / Packaging / Lead time) */
function vp_fact( $seed, $label, $value ) {
	return vp_cont( $seed, [
		'content_width' => 'full',
		'flex_gap'      => vp_gap( 2 ),
		'padding'       => vp_pad( 12, 16, 12, 16 ),
		'background_background' => 'classic',
		'background_color' => VP_MINT,
		'border_radius' => vp_rad( 10 ),
	], [
		vp_text( strtoupper( $label ), 11, 16, VP_GREEN2, 'left', '700' ),
		vp_text( $value, 14, 20, VP_NAVY, 'left', '700' ),
	] );
}

/** The san pham dung o trang Listing */
function vp_product_card( $seed, $name, $desc, $img_id, $link ) {
	$url = wp_get_attachment_url( $img_id );
	return vp_cont( $seed, [
		'content_width' => 'full',
		'flex_gap'      => vp_gap( 0 ),
		'padding'       => vp_pad( 0, 0, 0, 0 ),
		'border_border' => 'solid',
		'border_width'  => vp_pad( 1, 1, 1, 1 ),
		'border_color'  => VP_BORDER,
		'border_radius' => vp_rad( 16 ),
		'overflow'      => 'hidden',
		'background_background' => 'classic',
		'background_color' => '#FFFFFF',
	], [
		vp_w( $seed . 'img', 'image', [
			'image' => [ 'url' => $url, 'id' => $img_id, 'size' => '', 'alt' => $name, 'source' => 'library' ],
			'image_size' => 'full',
			'width'  => vp_pc( 100 ),
			'space'  => vp_pc( 100 ),
			'height' => vp_px( 200 ),
			'object-fit' => 'cover',
			'link_to' => 'custom',
			'link'    => [ 'url' => $link, 'is_external' => '', 'nofollow' => '' ],
			'_margin' => vp_pad( 0, 0, 0, 0 ),
		] ),
		vp_cont( $seed . 'body', [
			'content_width' => 'full',
			'flex_gap'      => vp_gap( 10 ),
			'padding'       => vp_pad( 22, 22, 24, 22 ),
		], [
			vp_w( $seed . 'h', 'heading', [
				'title' => '<a href="' . esc_url( $link ) . '" style="color:inherit;text-decoration:none">' . esc_html( $name ) . '</a>',
				'header_size' => 'h5',
				'typography_typography' => 'custom',
				'typography_font_family' => VP_HEAD_FONT,
				'typography_font_size' => vp_px( 20 ),
				'typography_font_weight' => '700',
				'title_color' => VP_NAVY,
			] ),
			vp_text( $desc, 14, 21, VP_TEXT ),
			vp_w( $seed . 'lnk', 'heading', [
				'title' => '<a href="' . esc_url( $link ) . '" style="color:#237A57;text-decoration:none">Explore Product &rarr;</a>',
				'header_size' => 'div',
				'typography_typography' => 'custom',
				'typography_font_family' => VP_BODY_FONT,
				'typography_font_size' => vp_px( 15 ),
				'typography_font_weight' => '600',
				'title_color' => '#237A57',
			] ),
		] ),
	] );
}

/* ==================================================================
 * 4. FORM (Elementor Forms – luu vao DATABASE)
 * ================================================================== */
function vp_field( $id, $type, $label, $placeholder = '', $required = false, $width = '100', $options = '', $value = '' ) {
	$f = [
		'_id'         => vp_id( 'fld' . $id . $label ),
		'custom_id'   => $id,
		'field_type'  => $type,
		'field_label' => $label,
		'width'       => $width,
	];
	if ( '' !== $placeholder ) { $f['placeholder'] = $placeholder; }
	if ( $required )           { $f['required'] = 'true'; }
	if ( '' !== $options )     { $f['field_options'] = $options; }
	if ( '' !== $value )       { $f['field_value'] = $value; }
	return $f;
}

function vp_form( $seed, $form_name, array $fields, $button_text, $success ) {
	return vp_w( $seed, 'form', [
		'form_name'   => $form_name,
		'form_fields' => $fields,
		'button_text' => $button_text,
		/* >>> day la cho khien du lieu duoc LUU VAO DATABASE <<< */
		'submit_actions'  => [ 'save-to-database' ],
		'success_message' => $success,
		'error_message'   => 'Something went wrong. Please try again or email us directly.',
		'input_size'      => 'md',
		'button_size'     => 'md',
		'button_width'    => '100',
		'mark_required'   => 'yes',
		'label_position'  => 'above',
		'button_background_color' => VP_ORANGE,
		'button_text_color'       => '#FFFFFF',
		'button_border_radius'    => vp_rad( 10 ),
		'field_border_radius'     => vp_rad( 8 ),
		'row_gap'   => vp_px( 14 ),
		'label_color'   => VP_NAVY,
		'label_typography_typography'  => 'custom',
		'label_typography_font_family' => VP_BODY_FONT,
		'label_typography_font_size'   => vp_px( 13 ),
		'label_typography_font_weight' => '600',
		'button_typography_typography'  => 'custom',
		'button_typography_font_family' => VP_BODY_FONT,
		'button_typography_font_size'   => vp_px( 15 ),
		'button_typography_font_weight' => '600',
	] );
}

define( 'VP_COUNTRIES', "Vietnam\nUnited States\nCanada\nUnited Kingdom\nGermany\nNetherlands\nFrance\nItaly\nSpain\nPoland\nRussia\nTurkey\nUnited Arab Emirates\nSaudi Arabia\nIsrael\nIndia\nChina\nJapan\nSouth Korea\nTaiwan\nThailand\nMalaysia\nSingapore\nIndonesia\nPhilippines\nAustralia\nNew Zealand\nOther" );

function vp_quote_form( $seed, $product_name ) {
	return vp_form(
		$seed,
		'Request a Quote' . ( $product_name ? ' - ' . $product_name : '' ),
		[
			vp_field( 'name',     'text',     'Full name',   'John Smith',            true,  '50' ),
			vp_field( 'company',  'text',     'Company',     'Your company',          true,  '50' ),
			vp_field( 'email',    'email',    'Email',       'you@company.com',       true,  '50' ),
			vp_field( 'country',  'select',   'Country',     '',                      true,  '50', VP_COUNTRIES ),
			vp_field( 'quantity', 'text',     'Estimated quantity', 'e.g. 1 x 20ft container / 18 MT', false, '100' ),
			vp_field( 'message',  'textarea', 'Message',     'Tell us about your requirement, target specification and destination port.', false, '100' ),
			vp_field( 'product',  'hidden',   'Product',     '',                      false, '100', '', $product_name ),
		],
		'Send Request',
		'Thank you! Your request has been received. Our export team will get back to you shortly.'
	);
}

function vp_catalogue_form( $seed ) {
	return vp_form(
		$seed,
		'Download Catalogue',
		[
			vp_field( 'name',    'text',   'Full name', 'John Smith',      true, '50' ),
			vp_field( 'company', 'text',   'Company',   'Your company',    true, '50' ),
			vp_field( 'email',   'email',  'Email',     'you@company.com', true, '50' ),
			vp_field( 'country', 'select', 'Country',   '',                true, '50', VP_COUNTRIES ),
		],
		'Download Catalogue',
		'Thank you! We have received your details and will send the Vietplus catalogue to your email shortly.'
	);
}


/* ==================================================================
 * KHOI DUNG RIENG CHO 2 TRANG NAY
 * ================================================================== */

/** The so lieu: 55+ / Export markets served */
function vp_stat( $seed, $num, $label ) {
	return vp_cont( $seed, [
		'content_width' => 'full',
		'flex_gap'      => vp_gap( 4 ),
		'padding'       => vp_pad( 22, 20, 22, 20 ),
		'background_background' => 'classic',
		'background_color' => '#FFFFFF',
		'border_border' => 'solid',
		'border_width'  => vp_pad( 1, 1, 1, 1 ),
		'border_color'  => VP_BORDER,
		'border_radius' => vp_rad( 12 ),
	], [
		vp_w( $seed . 'n', 'heading', [
			'title' => $num, 'header_size' => 'div',
			'typography_typography'  => 'custom',
			'typography_font_family' => VP_HEAD_FONT,
			'typography_font_size'   => vp_px( 30 ),
			'typography_font_size_mobile' => vp_px( 26 ),
			'typography_font_weight' => '800',
			'typography_line_height' => vp_px( 36 ),
			'title_color' => VP_NAVY,
		] ),
		vp_text( $label, 13, 19, VP_MUTED ),
	] );
}

/** The khu vuc thi truong */
function vp_region( $seed, $name, $note ) {
	return vp_cont( $seed, [
		'content_width'    => 'full',
		'flex_gap'         => vp_gap( 4 ),
		'flex_align_items' => 'center',
		'padding'          => vp_pad( 22, 16, 22, 16 ),
		'background_background' => 'classic',
		'background_color' => '#FFFFFF',
		'border_border'    => 'solid',
		'border_width'     => vp_pad( 1, 1, 1, 1 ),
		'border_color'     => VP_BORDER,
		'border_radius'    => vp_rad( 12 ),
	], [
		vp_w( $seed . 'n', 'heading', [
			'title' => $name, 'header_size' => 'h5', 'align' => 'center',
			'typography_typography'  => 'custom',
			'typography_font_family' => VP_HEAD_FONT,
			'typography_font_size'   => vp_px( 19 ),
			'typography_font_weight' => '700',
			'title_color' => VP_NAVY,
		] ),
		vp_text( $note, 12, 18, '#64748B', 'center' ),
	] );
}

/** Vision / Mission */
function vp_vm( $seed, $icon, $title, $body ) {
	return vp_cont( $seed, [
		'content_width'  => 'full',
		'flex_direction' => 'row',
		'flex_gap'       => vp_gap( 14 ),
		'flex_align_items' => 'flex-start',
		'padding'        => vp_pad( 18, 20, 18, 20 ),
		'background_background' => 'classic',
		'background_color' => '#FFFFFF',
		'border_border'  => 'solid',
		'border_width'   => vp_pad( 1, 1, 1, 1 ),
		'border_color'   => VP_BORDER,
		'border_radius'  => vp_rad( 12 ),
	], [
		vp_w( $seed . 'i', 'icon', [
			'selected_icon' => [ 'value' => $icon, 'library' => 'fa-solid' ],
			'view'          => 'stacked',
			'shape'         => 'circle',
			'primary_color' => VP_GREEN2,
			'secondary_color' => VP_MINT,
			'size'          => vp_px( 15 ),
			'_flex_size'    => 'none',
		] ),
		vp_cont( $seed . 'tx', [ 'content_width' => 'full', 'flex_gap' => vp_gap( 4 ) ], [
			vp_w( $seed . 'h', 'heading', [
				'title' => $title, 'header_size' => 'h5',
				'typography_typography'  => 'custom',
				'typography_font_family' => VP_HEAD_FONT,
				'typography_font_size'   => vp_px( 17 ),
				'typography_font_weight' => '700',
				'title_color' => VP_NAVY,
			] ),
			vp_text( $body, 14, 22, VP_MUTED ),
		] ),
	] );
}

/** Huy hieu chung nhan nho */
function vp_badge( $seed, $code ) {
	return vp_cont( $seed, [
		'content_width'        => 'full',
		'flex_align_items'     => 'center',
		'flex_justify_content' => 'center',
		'padding'              => vp_pad( 14, 10, 14, 10 ),
		'background_background' => 'classic',
		'background_color'     => '#FFFFFF',
		'border_border'        => 'solid',
		'border_width'         => vp_pad( 1, 1, 1, 1 ),
		'border_color'         => VP_BORDER,
		'border_radius'        => vp_rad( 999 ),
	], [
		vp_w( $seed . 'c', 'heading', [
			'title' => $code, 'header_size' => 'div', 'align' => 'center',
			'typography_typography'  => 'custom',
			'typography_font_family' => VP_HEAD_FONT,
			'typography_font_size'   => vp_px( 15 ),
			'typography_font_weight' => '800',
			'typography_letter_spacing' => vp_px( 0.5 ),
			'title_color' => '#12384E',
		] ),
	] );
}

/* ==================================================================
 * TRANG: ABOUT US
 * ================================================================== */
function vp_page_about() {
	$out = [];

	/* 1. HERO */
	$out[] = vp_section( 'ab-hero', [
		vp_kicker( 'About Vietplus', 'center' ),
		vp_title( 'Connecting Vietnamese quality to the world', 46, 54, 'center', 'h1' ),
		vp_cont( 'ab-herotxt', [
			'content_width' => 'full', 'width' => vp_pc( 74 ), 'width_mobile' => vp_pc( 100 ),
			'_flex_size' => 'none', '_element_width' => 'initial', '_flex_align_self' => 'center',
		], [
			vp_text( 'Vietplus is a Vietnamese food trading and distribution company, sourcing and exporting high-quality juice, canned fruit, canned vegetables, IQF frozen and industrial ingredients for international buyers.', 16, 27, VP_MUTED, 'center' ),
		] ),
	], VP_BLUE, [ 72, 56 ], [ 'flex_align_items' => 'center' ] );

	/* 2. WHO WE ARE */
	$stats = [
		vp_stat( 'ab-s1', '55+',    'Export markets served' ),
		vp_stat( 'ab-s2', '6',      'Product categories' ),
		vp_stat( 'ab-s3', 'DOVECO', 'Strategic manufacturing partner' ),
		vp_stat( 'ab-s4', 'Global', 'Sourcing &amp; distribution network' ),
	];
	$out[] = vp_section( 'ab-who', [
		vp_cont( 'ab-whorow', [
			'content_width'  => 'full',
			'flex_direction' => 'row',
			'flex_gap'       => vp_gap( 48 ),
			'flex_wrap'      => 'wrap',
			'flex_align_items' => 'center',
			'flex_direction_tablet' => 'column',
			'flex_direction_mobile' => 'column',
		], [
			vp_cont( 'ab-whol', [
				'content_width' => 'full', 'width' => vp_pc( 52 ),
				'width_tablet' => vp_pc( 100 ), 'width_mobile' => vp_pc( 100 ),
				'flex_gap' => vp_gap( 16 ), '_flex_size' => 'none', '_element_width' => 'initial',
			], [
				vp_kicker( 'Who we are' ),
				vp_title( 'A trading and export partner, not a factory', 34, 42 ),
				vp_text( 'Vietplus specializes in sourcing and exporting Vietnamese food products to importers, distributors, retailers and OEM partners around the world. We are the official strategic distributor for DOVECO, one of Vietnam&rsquo;s leading fruit and vegetable processors, giving our partners direct access to consistent, export-grade supply.', 15, 25 ),
				vp_text( 'Rather than operating our own factories, Vietplus builds and manages a vetted network of manufacturing partners &mdash; controlling quality, documentation and logistics from source to shipment, so international buyers can trust every order.', 15, 25 ),
			] ),
			vp_cont( 'ab-whor', [
				'content_width' => 'full', 'width' => vp_pc( 44 ),
				'width_tablet' => vp_pc( 100 ), 'width_mobile' => vp_pc( 100 ),
				'_flex_size' => 'none', '_element_width' => 'initial',
			], [
				vp_row( 'ab-strow1', array_slice( $stats, 0, 2 ), 48, 16 ),
				vp_row( 'ab-strow2', array_slice( $stats, 2, 2 ), 48, 16 ),
			] ),
		] ),
	], null, [ 68, 56 ] );

	/* 3. OUR STORY + VISION & MISSION */
	$out[] = vp_section( 'ab-story', [
		vp_cont( 'ab-storyrow', [
			'content_width'  => 'full',
			'flex_direction' => 'row',
			'flex_gap'       => vp_gap( 48 ),
			'flex_wrap'      => 'wrap',
			'flex_direction_tablet' => 'column',
			'flex_direction_mobile' => 'column',
		], [
			vp_cont( 'ab-storyl', [
				'content_width' => 'full', 'width' => vp_pc( 52 ),
				'width_tablet' => vp_pc( 100 ), 'width_mobile' => vp_pc( 100 ),
				'flex_gap' => vp_gap( 14 ), '_flex_size' => 'none', '_element_width' => 'initial',
			], [
				vp_kicker( 'Our story' ),
				vp_title( 'Built on a trusted partnership', 30, 38 ),
				vp_text( 'Vietplus was founded to bridge Vietnam&rsquo;s rich agricultural regions with international markets seeking reliable, high-quality food supply. Through our strategic partnership with DOVECO, we combine deep processing expertise with a dedicated focus on export service &mdash; helping global buyers source with confidence.', 15, 25 ),
				vp_text( 'Today, our network spans multiple product categories and export destinations, and continues to grow alongside the partners we serve.', 15, 25 ),
			] ),
			vp_cont( 'ab-storyr', [
				'content_width' => 'full', 'width' => vp_pc( 44 ),
				'width_tablet' => vp_pc( 100 ), 'width_mobile' => vp_pc( 100 ),
				'flex_gap' => vp_gap( 14 ), '_flex_size' => 'none', '_element_width' => 'initial',
			], [
				vp_kicker( 'Vision &amp; mission' ),
				vp_vm( 'ab-vm1', 'fas fa-eye', 'Vision', 'To be the most trusted gateway for Vietnamese food products entering global markets.' ),
				vp_vm( 'ab-vm2', 'fas fa-bullseye', 'Mission', 'To deliver consistent quality, transparent sourcing and dependable service to every partner we work with.' ),
			] ),
		] ),
	], VP_SOFT, [ 68, 56 ] );

	/* 4. OUR MARKETS */
	$regions = [
		vp_region( 'ab-r1', 'Asia',        'Core export region' ),
		vp_region( 'ab-r2', 'Europe',      'Growing partner base' ),
		vp_region( 'ab-r3', 'Middle East', 'Halal-certified supply' ),
		vp_region( 'ab-r4', 'Americas',    'Expanding presence' ),
	];
	$out[] = vp_section( 'ab-mkt', [
		vp_kicker( 'Our markets', 'center' ),
		vp_title( 'Serving buyers across the globe', 36, 44, 'center' ),
		vp_cont( 'ab-mkttxt', [
			'content_width' => 'full', 'width' => vp_pc( 74 ), 'width_mobile' => vp_pc( 100 ),
			'_flex_size' => 'none', '_element_width' => 'initial', '_flex_align_self' => 'center',
		], [
			vp_text( 'Vietplus products reach importers, distributors and retailers across Asia, Europe, the Middle East and the Americas &mdash; backed by export documentation and logistics support for every shipment.', 15, 25, VP_MUTED, 'center' ),
		] ),
		vp_row( 'ab-mktrow', $regions, 23.5, 18 ),
	], null, [ 68, 56 ], [ 'flex_align_items' => 'center' ] );

	/* 5. QUALITY + CTA */
	$badges = [];
	foreach ( [ 'HACCP', 'ISO 22000', 'HALAL', 'FDA', 'BRC' ] as $i => $b ) {
		$badges[] = vp_badge( 'ab-b' . $i, $b );
	}
	$out[] = vp_section( 'ab-cta', [
		vp_kicker( 'Quality &amp; certifications', 'center' ),
		vp_title( 'Trusted quality. Global standards.', 38, 46, 'center' ),
		vp_cont( 'ab-ctatxt', [
			'content_width' => 'full', 'width' => vp_pc( 70 ), 'width_mobile' => vp_pc( 100 ),
			'_flex_size' => 'none', '_element_width' => 'initial', '_flex_align_self' => 'center',
		], [
			vp_text( 'Every partner facility in our network is vetted against international food safety standards, giving buyers confidence at every stage of the supply chain.', 15, 25, VP_MUTED, 'center' ),
		] ),
		vp_row( 'ab-badges', $badges, 18.4, 14 ),
		vp_cont( 'ab-ctabtn', [
			'content_width' => 'full', 'flex_align_items' => 'center', 'padding' => vp_pad( 8, 0, 0, 0 ),
		], [
			vp_btn( 'Talk to Vietplus', home_url( '/contact/' ), 'primary' ),
			vp_text( 'Looking for a reliable Vietnamese food supplier? Get in touch with our team.', 14, 22, '#64748B', 'center' ),
		] ),
	], VP_BLUE, [ 72, 56 ], [ 'flex_align_items' => 'center' ] );

	return $out;
}

/* ==================================================================
 * TRANG: CONTACT
 * ================================================================== */
function vp_page_contact() {
	$out = [];

	/* 1. HERO */
	$out[] = vp_section( 'ct-hero', [
		vp_kicker( 'Get in touch', 'center' ),
		vp_title( 'Let us work together', 46, 54, 'center', 'h1' ),
		vp_cont( 'ct-herotxt', [
			'content_width' => 'full', 'width' => vp_pc( 68 ), 'width_mobile' => vp_pc( 100 ),
			'_flex_size' => 'none', '_element_width' => 'initial', '_flex_align_self' => 'center',
		], [
			vp_text( 'Tell us what you need &mdash; product, specification, quantity and destination market. Our export team will get back to you as soon as possible.', 16, 27, VP_MUTED, 'center' ),
		] ),
	], VP_BLUE, [ 72, 56 ], [ 'flex_align_items' => 'center' ] );

	/* 2. THONG TIN + FORM */
	$info = vp_w( 'ct-info', 'icon-list', [
		'icon_list' => [
			[
				'_id'  => 'ctli1',
				'text' => 'Vietplus Trading &amp; Import-Export JSC',
				'selected_icon' => [ 'value' => 'fas fa-building', 'library' => 'fa-solid' ],
			],
			[
				'_id'  => 'ctli2',
				'text' => 'Vietplusvn.info@gmail.com',
				'link' => [ 'url' => 'mailto:Vietplusvn.info@gmail.com', 'is_external' => '', 'nofollow' => '' ],
				'selected_icon' => [ 'value' => 'fas fa-envelope', 'library' => 'fa-solid' ],
			],
			[
				'_id'  => 'ctli3',
				'text' => '034 7380969',
				'link' => [ 'url' => 'tel:+84347380969', 'is_external' => '', 'nofollow' => '' ],
				'selected_icon' => [ 'value' => 'fas fa-phone', 'library' => 'fa-solid' ],
			],
			[
				'_id'  => 'ctli4',
				'text' => 'No. 2 Nguyen Khiem Ich, Gia Lam, Hanoi, Vietnam',
				'selected_icon' => [ 'value' => 'fas fa-location-dot', 'library' => 'fa-solid' ],
			],
			[
				'_id'  => 'ctli5',
				'text' => 'vietplus.com.vn',
				'link' => [ 'url' => 'http://vietplus.com.vn', 'is_external' => 'on', 'nofollow' => '' ],
				'selected_icon' => [ 'value' => 'fas fa-globe', 'library' => 'fa-solid' ],
			],
		],
		'space_between'   => vp_px( 18 ),
		'icon_color'      => VP_GREEN2,
		'icon_size'       => vp_px( 16 ),
		'text_color'      => VP_NAVY,
		'text_indent'     => vp_px( 12 ),
		'icon_typography_typography'  => 'custom',
		'icon_typography_font_family' => VP_BODY_FONT,
		'icon_typography_font_size'   => vp_px( 15 ),
		'icon_typography_font_weight' => '500',
	] );

	$form = vp_form(
		'ct-form',
		'Contact - Vietplus',
		[
			vp_field( 'name',    'text',     'Full name', 'John Smith',      true, '50' ),
			vp_field( 'company', 'text',     'Company',   'Your company',    true, '50' ),
			vp_field( 'email',   'email',    'Email',     'you@company.com', true, '50' ),
			vp_field( 'country', 'select',   'Country',   '',                true, '50', VP_COUNTRIES ),
			vp_field( 'product', 'select',   'Product of interest', '',      true, '100',
				"Juice\nCanned Fruits\nCanned Vegetables\nIQF Frozen\nIndustrial Ingredients\nOEM / Private Label\nOther" ),
			vp_field( 'message', 'textarea', 'Message',   'Target specification, quantity and destination port.', false, '100' ),
		],
		'Send Request',
		'Thank you! Your message has been received. Our export team will get back to you shortly.'
	);

	$out[] = vp_section( 'ct-main', [
		vp_cont( 'ct-row', [
			'content_width'  => 'full',
			'flex_direction' => 'row',
			'flex_gap'       => vp_gap( 48 ),
			'flex_wrap'      => 'wrap',
			'flex_direction_tablet' => 'column',
			'flex_direction_mobile' => 'column',
		], [
			vp_cont( 'ct-left', [
				'content_width' => 'full', 'width' => vp_pc( 40 ),
				'width_tablet' => vp_pc( 100 ), 'width_mobile' => vp_pc( 100 ),
				'flex_gap' => vp_gap( 18 ), '_flex_size' => 'none', '_element_width' => 'initial',
			], [
				vp_kicker( 'Contact details' ),
				vp_title( 'Talk to our export team', 30, 38 ),
				vp_text( 'We reply to every enquiry from importers, distributors, retailers and OEM partners. Samples can be arranged for serious buyers.', 15, 25 ),
				$info,
			] ),
			vp_cont( 'ct-right', [
				'content_width' => 'full', 'width' => vp_pc( 56 ),
				'width_tablet' => vp_pc( 100 ), 'width_mobile' => vp_pc( 100 ),
				'padding' => vp_pad( 30, 30, 30, 30 ),
				'padding_mobile' => vp_pad( 20, 18, 20, 18 ),
				'background_background' => 'classic',
				'background_color' => '#FFFFFF',
				'border_border' => 'solid',
				'border_width'  => vp_pad( 1, 1, 1, 1 ),
				'border_color'  => VP_BORDER,
				'border_radius' => vp_rad( 14 ),
				'flex_gap'      => vp_gap( 16 ),
				'_flex_size'    => 'none', '_element_width' => 'initial',
			], [
				vp_w( 'ct-fh', 'heading', [
					'title' => 'Send a Request', 'header_size' => 'h3',
					'typography_typography'  => 'custom',
					'typography_font_family' => VP_HEAD_FONT,
					'typography_font_size'   => vp_px( 24 ),
					'typography_font_weight' => '700',
					'title_color' => VP_NAVY,
				] ),
				vp_text( 'Fill in the details below and we will get back to you shortly.', 14, 22, VP_MUTED ),
				$form,
				vp_text( 'By submitting this form, you agree that we may contact you about your enquiry.', 12, 18, '#94A3B8' ),
			] ),
		] ),
	], null, [ 68, 56 ] );

	return $out;
}

/* ==================================================================
 * GHI VAO DATABASE
 * ================================================================== */
function vp_find_page( $slug, $fallback_id = 0 ) {
	$q = get_posts( [ 'post_type' => 'page', 'name' => $slug, 'post_status' => 'any', 'posts_per_page' => 1 ] );
	if ( $q ) { return (int) $q[0]->ID; }
	return $fallback_id && get_post( $fallback_id ) ? (int) $fallback_id : 0;
}

echo "=================================================================\n";
echo ' VP_BUILD_PAGES' . ( $APPLY ? '   >>> AP DUNG THAT <<<' : '   (XEM TRUOC – chua ghi gi)' ) . "\n";
echo "=================================================================\n\n";

$targets = [
	[ 'slug' => 'about-us', 'fallback' => 126, 'label' => 'About Us', 'builder' => 'vp_page_about' ],
	[ 'slug' => 'contact',  'fallback' => 119, 'label' => 'Contact',  'builder' => 'vp_page_contact' ],
];

$bdir = __DIR__ . '/vp_backup';
if ( ! is_dir( $bdir ) ) { mkdir( $bdir, 0777, true ); }

foreach ( $targets as $t ) {
	$pid = vp_find_page( $t['slug'], $t['fallback'] );
	if ( ! $pid ) {
		echo "  [bo qua] khong tim thay trang \"{$t['slug']}\"\n";
		continue;
	}

	$GLOBALS['vp_seq'] = 0;
	$els  = call_user_func( $t['builder'] );
	$json = wp_json_encode( $els );
	$old  = get_post_meta( $pid, '_elementor_data', true );

	printf( "  #%-4d %-10s  cu: %6d bytes  ->  moi: %6d bytes  (%d section, widget that)\n",
		$pid, $t['label'], strlen( $old ), strlen( $json ), count( $els ) );

	if ( $APPLY ) {
		if ( $old ) {
			file_put_contents( sprintf( '%s/%d-%s.json', $bdir, $pid, date( 'Ymd-His' ) ), $old );
		}
		update_post_meta( $pid, '_elementor_data', wp_slash( $json ) );
		update_post_meta( $pid, '_elementor_edit_mode', 'builder' );
		update_post_meta( $pid, '_elementor_template_type', 'wp-page' );
		if ( defined( 'ELEMENTOR_VERSION' ) ) {
			update_post_meta( $pid, '_elementor_version', ELEMENTOR_VERSION );
		}
		update_post_meta( $pid, '_wp_page_template', 'elementor_header_footer' );
	}
}

if ( $APPLY && class_exists( '\Elementor\Plugin' ) ) {
	\Elementor\Plugin::$instance->files_manager->clear_cache();
}

echo "\n=================================================================\n";
if ( $APPLY ) {
	echo " DA DUNG XONG 2 trang bang widget Elementor that (100% tieng Anh).\n";
	echo " Form Contact luu vao DB: wp-admin > Elementor > Submissions\n";
	echo " Backup ban cu nam trong /vp_backup.\n";
} else {
	echo " Day moi la BAN XEM TRUOC – database chua thay doi gi.\n";
	echo " De ap dung that: vp_build_pages.php?apply=1\n";
}
echo "=================================================================\n";
