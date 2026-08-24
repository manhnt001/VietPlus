<?php
/**
 * VIETPLUS – VP_HEADER
 * Dung lai header (#19) cho can doi + responsive day du.
 * Giu nguyen id cua tung phan tu => Elementor van keo tha binh thuong.
 *
 *   Xem truoc : http://localhost/VietPlus/vp_header.php
 *   Ap dung   : http://localhost/VietPlus/vp_header.php?apply=1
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

$APPLY   = defined( 'VP_RUNNER' ) ? true : ( isset( $_GET['apply'] ) && '1' === $_GET['apply'] );
$POST_ID = 19;

function h_px( $n ) { return [ 'unit' => 'px', 'size' => $n, 'sizes' => [] ]; }
function h_pad( $t, $r, $b, $l ) { return [ 'unit' => 'px', 'top' => (string) $t, 'right' => (string) $r, 'bottom' => (string) $b, 'left' => (string) $l, 'isLinked' => false ]; }
function h_gap( $n ) { return [ 'column' => (string) $n, 'row' => (string) $n, 'isLinked' => true, 'unit' => 'px', 'size' => $n ]; }

/* --- giu lai logo dang dung --- */
$old  = json_decode( get_post_meta( $POST_ID, '_elementor_data', true ), true );
$logo = [ 'url' => '', 'id' => '' ];
if ( is_array( $old ) ) {
	$find = function ( $els ) use ( &$find, &$logo ) {
		foreach ( $els as $e ) {
			if ( ( $e['widgetType'] ?? '' ) === 'image' && ! empty( $e['settings']['image']['url'] ) ) {
				$logo = $e['settings']['image'];
			}
			if ( ! empty( $e['elements'] ) ) { $find( $e['elements'] ); }
		}
	};
	$find( $old );
}
if ( empty( $logo['url'] ) ) {
	$logo = [ 'url' => wp_get_attachment_url( 21 ), 'id' => 21 ];
}

/* --- khoi ben phai: co + nut bao gia --- */
$actions_html = '<style>
.vp-head-actions{display:flex;align-items:center;gap:16px;line-height:1}
.vp-flag{display:inline-flex;align-items:center;line-height:0;flex:0 0 auto}
.vp-flag svg{display:block;border-radius:3px;box-shadow:0 1px 3px rgba(0,0,0,.18)}
.vp-quote{display:inline-flex;align-items:center;justify-content:center;
  background:#F09218;color:#fff;font-family:Inter,-apple-system,sans-serif;
  font-weight:600;font-size:14px;line-height:1;letter-spacing:.2px;
  padding:13px 24px;border-radius:8px;text-decoration:none;white-space:nowrap;
  box-shadow:0 2px 8px rgba(240,146,24,.28);transition:all .2s ease}
.vp-quote:hover{background:#dd830d;color:#fff;transform:translateY(-1px);
  box-shadow:0 4px 12px rgba(240,146,24,.35)}
@media (max-width:1024px){
  .vp-head-actions{gap:12px}
  .vp-quote{font-size:13px;padding:11px 18px}
}
@media (max-width:767px){
  .vp-head-actions{gap:10px}
  .vp-flag{display:none}
  .vp-quote{font-size:12px;padding:10px 14px}
}
</style>
<div class="vp-head-actions">
  <span class="vp-flag" title="English">
    <svg width="26" height="18" viewBox="0 0 60 30" aria-hidden="true">
      <clipPath id="vpflagA"><path d="M0,0 v30 h60 v-30 z"/></clipPath>
      <clipPath id="vpflagB"><path d="M30,15 h30 v15 z v-15 h-30 z h-30 v-15 z v15 h30 z"/></clipPath>
      <g clip-path="url(#vpflagA)">
        <path d="M0,0 v30 h60 v-30 z" fill="#012169"/>
        <path d="M0,0 L60,30 M60,0 L0,30" stroke="#fff" stroke-width="6"/>
        <path d="M0,0 L60,30 M60,0 L0,30" clip-path="url(#vpflagB)" stroke="#C8102E" stroke-width="4"/>
        <path d="M30,0 v30 M0,15 h60" stroke="#fff" stroke-width="10"/>
        <path d="M30,0 v30 M0,15 h60" stroke="#C8102E" stroke-width="6"/>
      </g>
    </svg>
  </span>
  <a class="vp-quote" href="' . esc_url( home_url( '/contact/' ) ) . '">Request a Quote</a>
</div>';

/* ==================================================================
 * HEADER MOI
 * ================================================================== */
$header = [
	[
		'id'       => 'fc7d250',
		'elType'   => 'container',
		'isInner'  => false,
		'settings' => [
			'content_width'          => 'full',
			'flex_direction'         => 'row',
			'flex_align_items'       => 'center',
			'flex_justify_content'   => 'space-between',   /* key dung – ban cu dung "justify_content" nen khong an */
			'flex_wrap'              => 'nowrap',
			'flex_gap'               => h_gap( 32 ),
			'flex_gap_tablet'        => h_gap( 20 ),
			'flex_gap_mobile'        => h_gap( 12 ),
			'padding'                => h_pad( 14, 48, 14, 48 ),
			'padding_tablet'         => h_pad( 12, 24, 12, 24 ),
			'padding_mobile'         => h_pad( 10, 16, 10, 16 ),
			'background_background'  => 'classic',
			'background_color'       => '#FFFFFF',
			'box_shadow_box_shadow_type' => 'yes',
			'box_shadow_box_shadow'  => [ 'horizontal' => 0, 'vertical' => 2, 'blur' => 12, 'spread' => 0, 'color' => 'rgba(11,45,66,0.06)' ],
		],
		'elements' => [

			/* 1. LOGO */
			[
				'id'         => 'e3d50a4',
				'elType'     => 'widget',
				'widgetType' => 'image',
				'isInner'    => false,
				'elements'   => [],
				'settings'   => [
					'image'         => $logo,
					'image_size'    => 'full',
					'width'         => h_px( 92 ),
					'width_tablet'  => h_px( 80 ),
					'width_mobile'  => h_px( 70 ),
					'link_to'       => 'custom',
					'link'          => [ 'url' => home_url( '/' ), 'is_external' => '', 'nofollow' => '' ],
					'_margin'       => h_pad( 0, 0, 0, 0 ),
					'_padding'      => h_pad( 0, 0, 0, 0 ),
					'_flex_size'    => 'none',
				],
			],

			/* 2. MENU */
			[
				'id'         => '34c883d',
				'elType'     => 'widget',
				'widgetType' => 'nav-menu',
				'isInner'    => false,
				'elements'   => [],
				'settings'   => [
					'menu'        => 'menu',
					'menu_name'   => 'Menu',
					'layout'      => 'horizontal',
					'align_items' => 'center',
					'pointer'     => 'underline',
					'animation_line' => 'fade',

					'menu_typography_typography'  => 'custom',
					'menu_typography_font_family' => 'Inter',
					'menu_typography_font_size'   => h_px( 15 ),
					'menu_typography_font_size_tablet' => h_px( 14 ),
					'menu_typography_font_weight' => '600',

					'color_menu_item'        => '#0B2D42',
					'color_menu_item_hover'  => '#17805F',
					'pointer_color_menu_item_hover' => '#17805F',
					'color_menu_item_active' => '#17805F',

					/* khoang cach deu nhau giua cac muc */
					'padding_horizontal_menu_item' => h_px( 16 ),
					'padding_horizontal_menu_item_tablet' => h_px( 12 ),
					'padding_vertical_menu_item'   => h_px( 12 ),
					'menu_space_between'           => h_px( 2 ),

					/* menu con */
					'color_dropdown_item'            => '#0B2D42',
					'background_color_dropdown_item' => '#FFFFFF',
					'color_dropdown_item_hover'      => '#17805F',
					'background_color_dropdown_item_hover' => '#F3F7F5',
					'padding_horizontal_dropdown_item' => h_px( 18 ),
					'padding_vertical_dropdown_item'   => h_px( 12 ),

					/* tu chuyen thanh nut hamburger tu tablet tro xuong */
					'dropdown'     => 'tablet',
					'full_width'   => 'stretch',
					'text_align'   => 'aside',
					'toggle'       => 'burger',
					'toggle_align' => 'right',
					'toggle_size'  => h_px( 22 ),
					'toggle_color' => '#0B2D42',

					'_flex_size'   => 'none',
				],
			],

			/* 3. CO + NUT REQUEST A QUOTE */
			[
				'id'         => 'header_controls_widget',
				'elType'     => 'widget',
				'widgetType' => 'html',
				'isInner'    => false,
				'elements'   => [],
				'settings'   => [
					'html'       => $actions_html,
					'_flex_size' => 'none',
				],
			],
		],
	],
];

/* ==================================================================
 * GHI
 * ================================================================== */
$old_raw = get_post_meta( $POST_ID, '_elementor_data', true );

echo "=================================================================\n";
echo ' VP_HEADER – post #' . $POST_ID . ( $APPLY ? '   >>> AP DUNG THAT <<<' : '   (XEM TRUOC – chua ghi gi)' ) . "\n";
echo "=================================================================\n\n";
echo "Logo dang dung : " . ( $logo['url'] ?: '(khong tim thay)' ) . "\n";
echo "Kich thuoc cu  : " . strlen( $old_raw ) . " bytes\n";
echo "Kich thuoc moi : " . strlen( wp_json_encode( $header ) ) . " bytes\n\n";

echo "NHUNG GI DUOC SUA\n";
echo "  1. Sua key can le sai: \"justify_content\" -> \"flex_justify_content\"\n";
echo "     (key cu Elementor khong doc, nen logo/menu/nut khong duoc dan deu ra 2 ben)\n";
echo "  2. Khoang cach:  gap 50px -> 32px | tablet 20px | mobile 12px\n";
echo "  3. Le trong  :  14/48px | tablet 12/24px | mobile 10/16px\n";
echo "  4. Logo      :  64px -> 92px | tablet 80px | mobile 70px\n";
echo "  5. Menu      :  padding deu 16px, gach chan khi hover, mau #0B2D42 -> #17805F\n";
echo "  6. Menu con  :  do bong, nen trang, hover xanh (cho dropdown Products)\n";
echo "  7. Tablet & mobile: menu tu thu thanh nut hamburger, mo full width\n";
echo "  8. Nut CTA   :  \"Yeu Cau Bao Gia\" -> \"Request a Quote\", co hieu ung hover,\n";
echo "                  thu nho dan o tablet/mobile, an la co o mobile cho gon\n";

if ( $APPLY ) {
	$bdir = __DIR__ . '/vp_backup';
	if ( ! is_dir( $bdir ) ) { mkdir( $bdir, 0777, true ); }
	file_put_contents( sprintf( '%s/%d-%s.json', $bdir, $POST_ID, date( 'Ymd-His' ) ), $old_raw );

	update_post_meta( $POST_ID, '_elementor_data', wp_slash( wp_json_encode( $header ) ) );
	if ( class_exists( '\Elementor\Plugin' ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
	echo "\n=================================================================\n";
	echo " DA GHI XONG. Backup: vp_backup/{$POST_ID}-" . date( 'Ymd-His' ) . ".json\n";
	echo " Mo lai site va bam Ctrl+F5.\n";
	echo "=================================================================\n";
} else {
	echo "\n=================================================================\n";
	echo " Day moi la BAN XEM TRUOC – database chua thay doi gi.\n";
	echo " De ap dung that, mo: vp_header.php?apply=1\n";
	echo "=================================================================\n";
}
