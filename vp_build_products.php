<?php
/**
 * VIETPLUS – VP_BUILD_PRODUCTS
 * ------------------------------------------------------------------
 * Dung trang Product Listing + 6 trang Product Detail bang widget
 * Elementor THAT (container / heading / image / button / icon-list / form)
 * => mo Elementor la keo tha chinh sua duoc ngay.
 *
 * Form "Request a Quote" va "Download Catalogue" dung Elementor Forms
 * voi action "save-to-database" => du lieu luu vao DB, xem tai
 * wp-admin > Elementor > Submissions.
 *
 *   Xem truoc : http://localhost/VietPlus/vp_build_products.php
 *   Tao that  : http://localhost/VietPlus/vp_build_products.php?apply=1
 *   Hoan tac  : http://localhost/VietPlus/vp_restore.php
 */

@ini_set( 'display_errors', '1' );
@ini_set( 'display_startup_errors', '1' );
error_reporting( E_ALL );

require_once __DIR__ . '/wp-load.php';

if ( ! is_user_logged_in() || ! current_user_can( 'manage_options' ) ) {
	wp_die( 'Ban can dang nhap wp-admin bang tai khoan Administrator truoc khi chay script nay.' );
}

header( 'Content-Type: text/plain; charset=utf-8' );

$APPLY = isset( $_GET['apply'] ) && '1' === $_GET['apply'];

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
 * 5. DU LIEU 6 NHOM SAN PHAM
 *    (so lieu la MAU – ban vao Elementor sua lai cho dung thuc te)
 * ================================================================== */
$PRODUCTS = [

	'juice' => [
		'name'  => 'Juice',
		'short_card' => 'Natural fruit juices and beverage solutions.',
		'image' => 66,
		'short' => 'Natural fruit juices, purees and concentrates made from Vietnamese tropical fruit — available as NFC juice, concentrate and aseptic puree for beverage manufacturers, retailers and private-label brands.',
		'facts' => [
			[ 'MOQ', '1 x 20ft container' ],
			[ 'Lead time', '25 - 35 days' ],
			[ 'Shelf life', '24 months' ],
		],
		'specs' => [
			[ 'Product form',   'NFC juice / Concentrate / Aseptic puree' ],
			[ 'Raw material',   'Pineapple, passion fruit, mango, lime, dragon fruit' ],
			[ 'Brix',           '11 - 14 Bx (NFC) / 60 - 65 Bx (concentrate)' ],
			[ 'Acidity',        '0.3 - 1.2 %' ],
			[ 'Additives',      'No preservative - aseptic filling' ],
			[ 'Shelf life',     '24 months from production date' ],
			[ 'Storage',        'Ambient 0 - 30 C, away from direct sunlight' ],
			[ 'HS code',        '2009' ],
			[ 'Origin',         'Vietnam' ],
			[ 'Documents',      'COA, MSDS, CO, Phytosanitary, Health Certificate' ],
		],
		'packaging' => [
			[ 'Aseptic bag in drum', '220 kg net per steel drum, aseptic inner bag.', 'About 80 drums / 20ft container' ],
			[ 'Retail carton',       '1 L carton pack, 12 packs per shipping carton.', 'Private label available' ],
			[ 'Can / bottle',        '330 ml can or bottle, 24 units per carton.', 'Custom artwork on request' ],
		],
	],

	'canned-fruits' => [
		'name'  => 'Canned Fruits',
		'short_card' => 'Selected Vietnamese fruits processed for consistent quality and long shelf life.',
		'image' => 69,
		'short' => 'Selected Vietnamese fruits processed and canned for consistent quality and long shelf life — pineapple, rambutan, lychee, longan and mixed tropical fruit in syrup or natural juice.',
		'facts' => [
			[ 'MOQ', '1 x 20ft container' ],
			[ 'Lead time', '30 - 40 days' ],
			[ 'Shelf life', '36 months' ],
		],
		'specs' => [
			[ 'Product form',    'Slices / chunks / tidbits / halves / whole' ],
			[ 'Raw material',    'Pineapple, rambutan, lychee, longan, mixed tropical fruit' ],
			[ 'Packing medium',  'Light syrup, heavy syrup, natural juice or water' ],
			[ 'Drained weight',  '50 - 60 % of net weight' ],
			[ 'Syrup Brix',      '14 - 18 Bx' ],
			[ 'Can material',    'Food grade tinplate, easy-open lid optional' ],
			[ 'Shelf life',      '36 months from production date' ],
			[ 'HS code',         '2008' ],
			[ 'Origin',          'Vietnam' ],
			[ 'Documents',       'COA, CO, Health Certificate, Halal on request' ],
		],
		'packaging' => [
			[ 'A2 can - 565 g',   'Net 565 g, drained 340 g, 24 cans per carton.', 'About 1,400 cartons / 20ft' ],
			[ 'A10 can - 3,050 g', 'Foodservice size, 6 cans per carton.', 'For HORECA and processors' ],
			[ 'Bulk drum',        'Aseptic drum 200 kg for further processing.', 'Ingredient grade' ],
		],
	],

	'canned-vegetables' => [
		'name'  => 'Canned Vegetables',
		'short_card' => 'Convenient and reliable vegetable products for global markets.',
		'image' => 68,
		'short' => 'Convenient and reliable canned vegetables for global markets — baby corn, straw mushroom, water chestnut, bamboo shoot and mixed vegetables in brine.',
		'facts' => [
			[ 'MOQ', '1 x 20ft container' ],
			[ 'Lead time', '30 - 40 days' ],
			[ 'Shelf life', '36 months' ],
		],
		'specs' => [
			[ 'Product form',   'Whole / cut / sliced / diced' ],
			[ 'Raw material',   'Baby corn, straw mushroom, water chestnut, bamboo shoot, mixed vegetables' ],
			[ 'Packing medium', 'Brine or water' ],
			[ 'Drained weight', '50 - 60 % of net weight' ],
			[ 'pH',             '3.8 - 4.5' ],
			[ 'Can material',   'Food grade tinplate, easy-open lid optional' ],
			[ 'Shelf life',     '36 months from production date' ],
			[ 'HS code',        '2005' ],
			[ 'Origin',         'Vietnam' ],
			[ 'Documents',      'COA, CO, Health Certificate, Halal on request' ],
		],
		'packaging' => [
			[ 'Can - 425 g',      'Net 425 g, drained 227 g, 24 cans per carton.', 'Retail format' ],
			[ 'A10 can - 2,950 g', 'Foodservice size, 6 cans per carton.', 'For HORECA' ],
			[ 'Retort pouch',     'Pouch 500 g, 20 pouches per carton.', 'Lightweight shipping' ],
		],
	],

	'iqf-frozen' => [
		'name'  => 'IQF Frozen',
		'short_card' => 'Frozen fruits and vegetables with quality-focused processing.',
		'image' => 72,
		'short' => 'Individually Quick Frozen fruits and vegetables with quality-focused processing — pineapple, mango, dragon fruit, passion fruit, okra and sweet corn for retail and industrial use.',
		'facts' => [
			[ 'MOQ', '1 x 40ft reefer' ],
			[ 'Lead time', '25 - 35 days' ],
			[ 'Shelf life', '24 months at -18 C' ],
		],
		'specs' => [
			[ 'Product form',    'IQF chunk / dice / slice / half / whole' ],
			[ 'Raw material',    'Pineapple, mango, dragon fruit, passion fruit, okra, sweet corn' ],
			[ 'Temperature',     'Core temperature -18 C or lower' ],
			[ 'Foreign matter',  'None' ],
			[ 'Microbiology',    'Meets EU and US import requirements' ],
			[ 'Shelf life',      '24 months at -18 C' ],
			[ 'Container load',  'About 20 - 24 MT per 40ft reefer' ],
			[ 'HS code',         '0811 / 0710' ],
			[ 'Origin',          'Vietnam' ],
			[ 'Documents',       'COA, CO, Health Certificate, Phytosanitary' ],
		],
		'packaging' => [
			[ 'Bulk PE bag',   '10 kg PE bag inside export carton.', 'Industrial format' ],
			[ 'Retail bag',    '500 g or 1 kg printed bag, 10 - 20 bags per carton.', 'Private label available' ],
			[ 'Carton - 20 kg', '2 x 10 kg inner bags per carton.', 'For further processing' ],
		],
	],

	'industrial-ingredients' => [
		'name'  => 'Industrial Ingredients',
		'short_card' => 'Ingredients and food solutions for manufacturers and food businesses.',
		'image' => 71,
		'short' => 'Ingredients and food solutions for manufacturers and foodservice — fruit puree, concentrate, dried fruit, pastes and bases supplied in bulk industrial formats to your specification.',
		'facts' => [
			[ 'MOQ', '1 pallet for trial' ],
			[ 'Lead time', '20 - 35 days' ],
			[ 'Shelf life', '18 - 24 months' ],
		],
		'specs' => [
			[ 'Product form',   'Puree / concentrate / dried / paste / base' ],
			[ 'Specification',  'Customised to your Brix, acidity, particle size and colour' ],
			[ 'Processing',     'Aseptic, hot fill or dehydration depending on product' ],
			[ 'Sampling',       'Trial sample 1 - 5 kg, 10 - 15 days' ],
			[ 'Shelf life',     '18 - 24 months depending on format' ],
			[ 'Storage',        'Ambient or chilled depending on format' ],
			[ 'HS code',        '2007 / 2008 / 0813' ],
			[ 'Origin',         'Vietnam' ],
			[ 'Documents',      'COA, MSDS, technical data sheet, HACCP certificate' ],
		],
		'packaging' => [
			[ 'Aseptic bag in drum', '220 kg net per drum with aseptic inner bag.', 'Longest shelf life' ],
			[ 'Bag in box',          '20 kg bag in box, food grade liner.', 'Easy handling' ],
			[ 'Carton - 10 kg',      'Dried and powder ingredients, 10 kg per carton.', 'Ambient storage' ],
		],
	],

	'oem-private-label' => [
		'name'  => 'OEM / Private Label',
		'short_card' => 'Flexible product and packaging solutions for international brands.',
		'image' => 78,
		'short' => 'Flexible product and packaging solutions for international brands — from recipe development and sampling through artwork, packaging, production and export documentation under your own label.',
		'facts' => [
			[ 'MOQ', 'From 1 x 20ft per SKU' ],
			[ 'Sample', '10 - 15 days' ],
			[ 'Production', '25 - 35 days' ],
		],
		'specs' => [
			[ 'Service scope',   'Recipe and product development, sampling, packaging, production, export documentation' ],
			[ 'Product range',   'Juice, canned fruit, canned vegetables, IQF, dried fruit, ingredients' ],
			[ 'Sampling',        'Free first sample, 10 - 15 days after brief confirmation' ],
			[ 'Artwork',         'You supply print-ready artwork, or our team supports adaptation' ],
			[ 'Packaging',       'Can, bottle, carton, pouch, drum - customised size and design' ],
			[ 'Certifications',  'HACCP, ISO 22000 and Halal available depending on facility' ],
			[ 'Production time', '25 - 35 days after artwork and PO confirmation' ],
			[ 'Incoterms',       'FOB, CIF, CFR - Hai Phong / Ho Chi Minh City port' ],
			[ 'Documents',       'CO, CQ, Phytosanitary, Health Certificate, Halal on request' ],
		],
		'packaging' => [
			[ 'Retail pack',   'Can, bottle, carton or pouch with your own brand artwork.', 'Full private label' ],
			[ 'Shipping carton', 'Custom carton size, printing and palletisation plan.', 'Optimised container load' ],
			[ 'Bulk format',   'Drum, bag in box or bulk carton for further processing.', 'Ingredient supply' ],
		],
	],
];

$CERTS = [
	[ 'HACCP',     'Hazard Analysis & Critical Control Points' ],
	[ 'ISO 22000', 'Food safety management system' ],
	[ 'HALAL',     'Halal certified options available' ],
	[ 'FDA',       'FDA registered facilities' ],
	[ 'BRC',       'British Retail Consortium standard' ],
];

/* ==================================================================
 * 6. DUNG TRANG CHI TIET SAN PHAM
 * ================================================================== */
function vp_build_detail( $slug, $p, $listing_url, $CERTS ) {
	$img = wp_get_attachment_url( $p['image'] );
	$out = [];

	/* --- 6.1 Breadcrumb --- */
	$out[] = vp_cont( 'bc' . $slug, [
		'background_background' => 'classic',
		'background_color'      => VP_BLUE,
		'padding'        => vp_pad( 16, 56, 16, 56 ),
		'padding_tablet' => vp_pad( 14, 32, 14, 32 ),
		'padding_mobile' => vp_pad( 12, 20, 12, 20 ),
	], [
		vp_w( 'bch' . $slug, 'heading', [
			'title' => '<a href="' . esc_url( home_url( '/' ) ) . '" style="color:#4B6274;text-decoration:none">Home</a>'
				. ' <span style="color:#9CB0BD">/</span> '
				. '<a href="' . esc_url( $listing_url ) . '" style="color:#4B6274;text-decoration:none">Products</a>'
				. ' <span style="color:#9CB0BD">/</span> '
				. '<span style="color:' . VP_NAVY . ';font-weight:600">' . esc_html( $p['name'] ) . '</span>',
			'header_size' => 'div',
			'typography_typography'  => 'custom',
			'typography_font_family' => VP_BODY_FONT,
			'typography_font_size'   => vp_px( 13 ),
			'typography_font_weight' => '500',
		] ),
	] );

	/* --- 6.2 Hero: anh ben trai, thong tin + CTA ben phai --- */
	$facts = [];
	foreach ( $p['facts'] as $f ) { $facts[] = vp_fact( 'fact' . $slug . $f[0], $f[0], $f[1] ); }

	$hero_left = vp_cont( 'hl' . $slug, [
		'content_width' => 'full',
		'width'         => vp_pc( 48 ),
		'width_tablet'  => vp_pc( 100 ),
		'width_mobile'  => vp_pc( 100 ),
		'_flex_size'    => 'none',
		'_element_width' => 'initial',
	], [
		vp_w( 'hi' . $slug, 'image', [
			'image' => [ 'url' => $img, 'id' => $p['image'], 'size' => '', 'alt' => $p['name'], 'source' => 'library' ],
			'image_size' => 'full',
			'width'  => vp_pc( 100 ),
			'space'  => vp_pc( 100 ),
			'height' => vp_px( 430 ),
			'height_tablet' => vp_px( 360 ),
			'height_mobile' => vp_px( 260 ),
			'object-fit' => 'cover',
			'image_border_radius' => vp_rad( 16 ),
		] ),
	] );

	$hero_right = vp_cont( 'hr' . $slug, [
		'content_width' => 'full',
		'width'         => vp_pc( 48 ),
		'width_tablet'  => vp_pc( 100 ),
		'width_mobile'  => vp_pc( 100 ),
		'flex_gap'      => vp_gap( 18 ),
		'flex_justify_content' => 'center',
		'_flex_size'    => 'none',
		'_element_width' => 'initial',
	], [
		vp_kicker( 'Product' ),
		vp_title( $p['name'], 44, 52, 'left', 'h1' ),
		vp_text( $p['short'], 16, 26 ),
		vp_cont( 'facts' . $slug, [
			'content_width'  => 'full',
			'flex_direction' => 'row',
			'flex_wrap'      => 'wrap',
			'flex_gap'       => vp_gap( 12 ),
		], $facts ),
		vp_cont( 'cta' . $slug, [
			'content_width'  => 'full',
			'flex_direction' => 'row',
			'flex_wrap'      => 'wrap',
			'flex_gap'       => vp_gap( 12 ),
			'padding'        => vp_pad( 8, 0, 0, 0 ),
		], [
			vp_btn( 'Request a Quote', '#request-a-quote', 'primary' ),
			vp_btn( 'Download Catalogue', trailingslashit( $listing_url ) . '#download-catalogue', 'outline' ),
		] ),
	] );

	$out[] = vp_section( 'hero' . $slug, [
		vp_cont( 'herorow' . $slug, [
			'content_width'   => 'full',
			'flex_direction'  => 'row',
			'flex_gap'        => vp_gap( 48 ),
			'flex_wrap'       => 'wrap',
			'flex_align_items' => 'stretch',
			'flex_direction_tablet' => 'column',
			'flex_direction_mobile' => 'column',
		], [ $hero_left, $hero_right ] ),
	], null, [ 64, 56 ] );

	/* --- 6.3 Product Specification --- */
	$out[] = vp_section( 'spec' . $slug, [
		vp_kicker( 'Specification' ),
		vp_title( 'Product Specification', 34, 42 ),
		vp_spec_table( 'sp' . $slug, $p['specs'] ),
	], VP_SOFT, [ 60, 56 ] );

	/* --- 6.4 Packaging Options + MOQ --- */
	$packs = [];
	foreach ( $p['packaging'] as $pk ) { $packs[] = vp_pack_card( 'pk' . $slug . $pk[0], $pk[0], $pk[1], $pk[2] ); }

	$moq_value = $p['facts'][0][1];
	$out[] = vp_section( 'pack' . $slug, [
		vp_kicker( 'Packaging' ),
		vp_title( 'Packaging Options', 34, 42 ),
		vp_row( 'packrow' . $slug, $packs, 31.2, 20 ),
		vp_cont( 'moq' . $slug, [
			'content_width'   => 'full',
			'flex_direction'  => 'row',
			'flex_wrap'       => 'wrap',
			'flex_align_items' => 'center',
			'flex_gap'        => vp_gap( 10 ),
			'padding'         => vp_pad( 18, 24, 18, 24 ),
			'background_background' => 'classic',
			'background_color' => VP_MINT,
			'border_radius'   => vp_rad( 12 ),
			'flex_direction_mobile' => 'column',
		], [
			vp_text( 'Minimum order quantity', 14, 22, VP_GREEN2, 'left', '700' ),
			vp_text( $moq_value . '  ·  Smaller trial orders can be discussed for new partners.', 15, 24, VP_NAVY, 'left', '600' ),
		] ),
	], null, [ 60, 56 ] );

	/* --- 6.5 Certificates --- */
	$certs = [];
	foreach ( $CERTS as $c ) { $certs[] = vp_cert_card( 'ct' . $slug . $c[0], $c[0], $c[1] ); }
	$out[] = vp_section( 'cert' . $slug, [
		vp_kicker( 'Quality & Compliance' ),
		vp_title( 'Certificates', 34, 42 ),
		vp_row( 'certrow' . $slug, $certs, 18.4, 16 ),
	], VP_SOFT, [ 60, 56 ] );

	/* --- 6.6 Request a Quote (form luu vao database) --- */
	$out[] = vp_section( 'quote' . $slug, [
		vp_cont( 'qrow' . $slug, [
			'content_width'  => 'full',
			'flex_direction' => 'row',
			'flex_gap'       => vp_gap( 48 ),
			'flex_wrap'      => 'wrap',
			'flex_direction_tablet' => 'column',
			'flex_direction_mobile' => 'column',
		], [
			vp_cont( 'ql' . $slug, [
				'content_width' => 'full',
				'width'         => vp_pc( 40 ),
				'width_tablet'  => vp_pc( 100 ),
				'width_mobile'  => vp_pc( 100 ),
				'flex_gap'      => vp_gap( 14 ),
				'_flex_size'    => 'none',
				'_element_width' => 'initial',
			], [
				vp_kicker( 'Get in touch' ),
				vp_title( 'Request a Quote', 34, 42 ),
				vp_text( 'Tell us your target specification, quantity and destination port. Our export team will reply with a quotation and, if needed, arrange a sample.', 15, 25 ),
				vp_text( 'Email: Vietplusvn.info@gmail.com', 14, 24, VP_NAVY, 'left', '600' ),
				vp_text( 'Hotline: 034 7380969', 14, 24, VP_NAVY, 'left', '600' ),
			] ),
			vp_cont( 'qr' . $slug, [
				'content_width' => 'full',
				'width'         => vp_pc( 56 ),
				'width_tablet'  => vp_pc( 100 ),
				'width_mobile'  => vp_pc( 100 ),
				'padding'       => vp_pad( 28, 28, 28, 28 ),
				'padding_mobile' => vp_pad( 20, 18, 20, 18 ),
				'background_background' => 'classic',
				'background_color' => '#FFFFFF',
				'border_border' => 'solid',
				'border_width'  => vp_pad( 1, 1, 1, 1 ),
				'border_color'  => VP_BORDER,
				'border_radius' => vp_rad( 14 ),
				'_flex_size'    => 'none',
				'_element_width' => 'initial',
			], [
				vp_quote_form( 'qf' . $slug, $p['name'] ),
			] ),
		] ),
	], VP_BLUE, [ 64, 56 ], [ '_element_id' => 'request-a-quote' ] );

	return $out;
}

/* ==================================================================
 * 7. DUNG TRANG PRODUCT LISTING
 * ================================================================== */
function vp_build_listing( $PRODUCTS, $urls ) {
	$out = [];

	/* 7.1 Hero */
	$out[] = vp_section( 'lhero', [
		vp_kicker( 'Our Products', 'center' ),
		vp_title( 'Quality Products from Vietnam', 48, 56, 'center' ),
		vp_cont( 'lherotxt', [ 'content_width' => 'full', 'width' => vp_pc( 70 ), 'width_mobile' => vp_pc( 100 ), '_flex_size' => 'none', '_element_width' => 'initial', '_flex_align_self' => 'center' ], [
			vp_text( 'Six product groups for importers, distributors, retailers and OEM partners. Select a group to see specification, packaging options and minimum order quantity.', 16, 26, VP_MUTED, 'center' ),
		] ),
	], VP_BLUE, [ 64, 56 ], [ 'flex_align_items' => 'center' ] );

	/* 7.2 Luoi 6 the san pham */
	$cards = [];
	foreach ( $PRODUCTS as $slug => $p ) {
		$cards[] = vp_product_card( 'card' . $slug, $p['name'], $p['short_card'] ?? $p['short'], $p['image'], $urls[ $slug ] );
	}
	$out[] = vp_section( 'lgrid', [
		vp_row( 'lrow1', array_slice( $cards, 0, 3 ), 31.2, 20 ),
		vp_row( 'lrow2', array_slice( $cards, 3, 3 ), 31.2, 20 ),
	], null, [ 60, 56 ] );

	/* 7.3 Download Catalogue (form luu vao database) */
	$out[] = vp_section( 'lcat', [
		vp_cont( 'lcatrow', [
			'content_width'  => 'full',
			'flex_direction' => 'row',
			'flex_gap'       => vp_gap( 48 ),
			'flex_wrap'      => 'wrap',
			'flex_direction_tablet' => 'column',
			'flex_direction_mobile' => 'column',
		], [
			vp_cont( 'lcatl', [
				'content_width' => 'full',
				'width'         => vp_pc( 44 ),
				'width_tablet'  => vp_pc( 100 ),
				'width_mobile'  => vp_pc( 100 ),
				'flex_gap'      => vp_gap( 14 ),
				'flex_justify_content' => 'center',
				'_flex_size'    => 'none',
				'_element_width' => 'initial',
			], [
				vp_kicker( 'Catalogue' ),
				vp_title( 'Download the Vietplus Product Catalogue', 34, 42 ),
				vp_text( 'Full product list, specification and packaging options in one PDF. Leave your details and we will send it to your inbox.', 15, 25 ),
			] ),
			vp_cont( 'lcatr', [
				'content_width' => 'full',
				'width'         => vp_pc( 52 ),
				'width_tablet'  => vp_pc( 100 ),
				'width_mobile'  => vp_pc( 100 ),
				'padding'       => vp_pad( 28, 28, 28, 28 ),
				'padding_mobile' => vp_pad( 20, 18, 20, 18 ),
				'background_background' => 'classic',
				'background_color' => '#FFFFFF',
				'border_border' => 'solid',
				'border_width'  => vp_pad( 1, 1, 1, 1 ),
				'border_color'  => VP_BORDER,
				'border_radius' => vp_rad( 14 ),
				'_flex_size'    => 'none',
				'_element_width' => 'initial',
			], [
				vp_catalogue_form( 'catform' ),
			] ),
		] ),
	], VP_SOFT, [ 64, 56 ], [ '_element_id' => 'download-catalogue' ] );

	return $out;
}

/* ==================================================================
 * 8. TAO / CAP NHAT TRANG
 * ================================================================== */
function vp_ensure_page( $title, $slug, $parent = 0, $apply = false ) {
	$existing = get_page_by_path( $parent ? get_post_field( 'post_name', $parent ) . '/' . $slug : $slug, OBJECT, 'page' );
	if ( ! $existing ) {
		$q = get_posts( [ 'post_type' => 'page', 'name' => $slug, 'post_status' => 'any', 'posts_per_page' => 1 ] );
		$existing = $q ? $q[0] : null;
	}
	if ( $existing ) { return [ (int) $existing->ID, false ]; }
	if ( ! $apply )  { return [ 0, true ]; }

	$id = wp_insert_post( [
		'post_title'  => $title,
		'post_name'   => $slug,
		'post_type'   => 'page',
		'post_status' => 'publish',
		'post_parent' => $parent,
		'post_content' => '',
	] );
	return [ (int) $id, true ];
}

function vp_save_page( $id, $elements, $apply, &$log ) {
	$old = get_post_meta( $id, '_elementor_data', true );
	if ( $old && $apply ) {
		$bdir = __DIR__ . '/vp_backup';
		if ( ! is_dir( $bdir ) ) { mkdir( $bdir, 0777, true ); }
		file_put_contents( sprintf( '%s/%d-%s.json', $bdir, $id, date( 'Ymd-His' ) ), $old );
		$log[] = '      (da backup _elementor_data cu, ' . strlen( $old ) . ' bytes)';
	}
	if ( ! $apply ) { return; }

	update_post_meta( $id, '_elementor_data', wp_slash( wp_json_encode( $elements ) ) );
	update_post_meta( $id, '_elementor_edit_mode', 'builder' );
	update_post_meta( $id, '_elementor_template_type', 'wp-page' );
	if ( defined( 'ELEMENTOR_VERSION' ) ) {
		update_post_meta( $id, '_elementor_version', ELEMENTOR_VERSION );
	}
	update_post_meta( $id, '_wp_page_template', 'elementor_header_footer' );
}

/* ---------------- chay ---------------- */
$log = [];
echo "=================================================================\n";
echo ' VP_BUILD_PRODUCTS' . ( $APPLY ? '   >>> CHE DO TAO THAT <<<' : '   (CHE DO XEM TRUOC – chua ghi gi)' ) . "\n";
echo "=================================================================\n\n";

/* 1. trang listing */
list( $listing_id, $listing_new ) = vp_ensure_page( 'Products', 'products', 0, $APPLY );
echo ( $listing_new ? '[TAO MOI] ' : '[DA CO]   ' ) . "Products  -> ID " . ( $listing_id ?: '(se tao)' ) . "\n";

/* 2. 6 trang chi tiet */
$ids = [];
foreach ( $PRODUCTS as $slug => $p ) {
	list( $pid, $new ) = vp_ensure_page( $p['name'], $slug, $listing_id, $APPLY );
	$ids[ $slug ] = $pid;
	echo ( $new ? '[TAO MOI] ' : '[DA CO]   ' ) . str_pad( $p['name'], 22 ) . '-> ID ' . ( $pid ?: '(se tao)' ) . "\n";
}

/* 3. duong dan */
$listing_url = $listing_id ? get_permalink( $listing_id ) : home_url( '/products/' );
$urls = [];
foreach ( $PRODUCTS as $slug => $p ) {
	$urls[ $slug ] = $ids[ $slug ] ? get_permalink( $ids[ $slug ] ) : trailingslashit( $listing_url ) . $slug . '/';
}

echo "\n--- DUONG DAN ---\n";
echo '  Listing : ' . $listing_url . "\n";
foreach ( $urls as $slug => $u ) { echo '  ' . str_pad( $slug, 20 ) . $u . "\n"; }

/* 4. dung noi dung */
echo "\n--- NOI DUNG ---\n";
$total = 0;
foreach ( $PRODUCTS as $slug => $p ) {
	$GLOBALS['vp_seq'] = 0;
	$els = vp_build_detail( $slug, $p, $listing_url, $CERTS );
	$json = wp_json_encode( $els );
	$total += strlen( $json );
	echo '  ' . str_pad( $p['name'], 22 ) . count( $els ) . ' section, ' . strlen( $json ) . " bytes\n";
	if ( $ids[ $slug ] ) { vp_save_page( $ids[ $slug ], $els, $APPLY, $log ); }
	foreach ( $log as $l ) { echo $l . "\n"; }
	$log = [];
}

$GLOBALS['vp_seq'] = 0;
$lels = vp_build_listing( $PRODUCTS, $urls );
$ljson = wp_json_encode( $lels );
echo '  ' . str_pad( 'Products (listing)', 22 ) . count( $lels ) . ' section, ' . strlen( $ljson ) . " bytes\n";
if ( $listing_id ) { vp_save_page( $listing_id, $lels, $APPLY, $log ); }
foreach ( $log as $l ) { echo $l . "\n"; }

/* 4b. Tro link "Explorer Product" o TRANG CHU (#49) ve dung trang chi tiet.
       CHI sua key "link" cua icon-list, khong dung toi bat cu setting nao khac. */
$HOME_LINKS = [
	'f28151c' => 'juice',
	'6c7f5e1' => 'canned-fruits',
	'9b2af31' => 'canned-vegetables',
	'c95d154' => 'iqf-frozen',
	'1215367' => 'industrial-ingredients',
	'36992e4' => 'oem-private-label',
];
$home_post = 49;
$hdata = get_post_meta( $home_post, '_elementor_data', true );
$hjson = json_decode( $hdata, true );
if ( is_array( $hjson ) ) {
	$changed = [];
	$walker = function ( &$els ) use ( &$walker, $HOME_LINKS, $urls, &$changed ) {
		foreach ( $els as &$el ) {
			$id = $el['id'] ?? '';
			if ( isset( $HOME_LINKS[ $id ] ) && ! empty( $el['settings']['icon_list'] ) && isset( $urls[ $HOME_LINKS[ $id ] ] ) ) {
				$u = $urls[ $HOME_LINKS[ $id ] ];
				foreach ( $el['settings']['icon_list'] as &$item ) {
					$item['link'] = [ 'url' => $u, 'is_external' => '', 'nofollow' => '' ];
				}
				unset( $item );
				$changed[] = str_pad( $id, 10 ) . ' -> ' . $u;
			}
			if ( ! empty( $el['elements'] ) ) { $walker( $el['elements'] ); }
		}
	};
	$walker( $hjson );

	echo "\n--- LINK \"Explorer Product\" TREN TRANG CHU ---\n";
	foreach ( $changed as $c ) { echo '  ' . $c . "\n"; }
	if ( ! $changed ) { echo "  (khong tim thay widget icon-list nao - co the ban da doi id)\n"; }

	if ( $APPLY && $changed ) {
		$bdir = __DIR__ . '/vp_backup';
		if ( ! is_dir( $bdir ) ) { mkdir( $bdir, 0777, true ); }
		file_put_contents( sprintf( '%s/%d-%s.json', $bdir, $home_post, date( 'Ymd-His' ) ), $hdata );
		update_post_meta( $home_post, '_elementor_data', wp_slash( wp_json_encode( $hjson ) ) );
		echo "  (da backup va cap nhat trang chu #49)\n";
	}
}

/* ==================================================================
 * 5. HOAN THIEN CAC TRANG CON + DUNG LAI MENU TREN HEADER
 * ================================================================== */

/* 5.1 Chuan hoa cac trang da co (dang la ban nhap / ten mac dinh) */
$PAGE_FIX = [
	126 => [ 'title' => 'About Us',         'slug' => 'about-us' ],
	124 => [ 'title' => 'Our Capabilities', 'slug' => 'our-capabilities' ],
	119 => [ 'title' => 'Contact',          'slug' => 'contact' ],
	49  => [ 'title' => 'Home',             'slug' => 'home' ],
];
echo "\n--- CHUAN HOA TRANG ---\n";
$page_ids = [];
foreach ( $PAGE_FIX as $pid => $fix ) {
	$post = get_post( $pid );
	if ( ! $post ) { echo '  #' . $pid . " khong ton tai - bo qua\n"; continue; }
	$page_ids[ $fix['slug'] ] = $pid;
	printf( "  #%d  %-22s -> title \"%s\", slug \"%s\", status publish\n", $pid, $post->post_title, $fix['title'], $fix['slug'] );
	if ( $APPLY ) {
		wp_update_post( [
			'ID'          => $pid,
			'post_title'  => $fix['title'],
			'post_name'   => $fix['slug'],
			'post_status' => 'publish',
		] );
	}
}

/* 5.2 Dat trang chu tinh = page 49 */
echo "\n--- TRANG CHU ---\n";
echo "  Settings > Reading: Your homepage displays = A static page -> \"Home\" (#49)\n";
if ( $APPLY && get_post( 49 ) ) {
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', 49 );
}

/* 5.3 Dung lai toan bo menu tren header */
$menu_obj = wp_get_nav_menu_object( 'menu' );
if ( ! $menu_obj ) {
	$all = wp_get_nav_menus();
	$menu_obj = $all ? $all[0] : null;
}

echo "\n--- MENU HEADER ---\n";
if ( ! $menu_obj ) {
	echo "  !! Khong tim thay menu nao. Vao Appearance > Menus tao 1 menu roi chay lai.\n";
} else {
	echo '  Menu: "' . $menu_obj->name . '" (id ' . $menu_obj->term_id . ")\n";

	/* cau truc menu mong muon */
	$plan = [
		[ 'title' => 'Home',             'url' => home_url( '/' ) ],
		[ 'title' => 'About Us',         'url' => isset( $page_ids['about-us'] ) ? get_permalink( $page_ids['about-us'] ) : home_url( '/about-us/' ) ],
		[ 'title' => 'Products',         'url' => $listing_url, 'children' => [] ],
		[ 'title' => 'Our Capabilities', 'url' => isset( $page_ids['our-capabilities'] ) ? get_permalink( $page_ids['our-capabilities'] ) : home_url( '/our-capabilities/' ) ],
		[ 'title' => 'Contact',          'url' => isset( $page_ids['contact'] ) ? get_permalink( $page_ids['contact'] ) : home_url( '/contact/' ) ],
	];
	foreach ( $PRODUCTS as $slug => $p ) {
		$plan[2]['children'][] = [ 'title' => $p['name'], 'url' => $urls[ $slug ] ];
	}

	foreach ( $plan as $item ) {
		echo '    - ' . str_pad( $item['title'], 20 ) . $item['url'] . "\n";
		foreach ( $item['children'] ?? [] as $c ) {
			echo '        + ' . str_pad( $c['title'], 22 ) . $c['url'] . "\n";
		}
	}

	if ( $APPLY ) {
		/* xoa het muc cu (tat ca dang tro '#') roi tao lai theo dung thu tu */
		foreach ( (array) wp_get_nav_menu_items( $menu_obj->term_id ) as $old ) {
			wp_delete_post( $old->ID, true );
		}
		$pos = 0;
		foreach ( $plan as $item ) {
			$pos++;
			$parent_id = wp_update_nav_menu_item( $menu_obj->term_id, 0, [
				'menu-item-title'     => $item['title'],
				'menu-item-url'       => $item['url'],
				'menu-item-type'      => 'custom',
				'menu-item-status'    => 'publish',
				'menu-item-position'  => $pos,
			] );
			foreach ( $item['children'] ?? [] as $c ) {
				$pos++;
				wp_update_nav_menu_item( $menu_obj->term_id, 0, [
					'menu-item-title'      => $c['title'],
					'menu-item-url'        => $c['url'],
					'menu-item-type'       => 'custom',
					'menu-item-status'     => 'publish',
					'menu-item-parent-id'  => $parent_id,
					'menu-item-position'   => $pos,
				] );
			}
		}
		echo "  => Da dung lai menu (5 muc chinh + 6 muc con duoi Products).\n";
	}
}

if ( $APPLY && class_exists( '\Elementor\Plugin' ) ) {
	\Elementor\Plugin::$instance->files_manager->clear_cache();
}

echo "\n=================================================================\n";
if ( $APPLY ) {
	echo " DA TAO XONG 1 trang Listing + 6 trang Detail (tong " . ( $total + strlen( $ljson ) ) . " bytes).\n";
	echo " Form luu vao DB – xem tai: wp-admin > Elementor > Submissions\n";
	echo " Mo Elementor de keo tha chinh sua binh thuong.\n";
	echo " Hoan tac: vp_restore.php (chi phuc hoi noi dung, trang moi thi xoa tay trong Pages)\n";
} else {
	echo " Day moi la BAN XEM TRUOC – chua tao trang nao, chua ghi gi vao DB.\n";
	echo " De tao that, mo: vp_build_products.php?apply=1\n";
}
echo "=================================================================\n";
