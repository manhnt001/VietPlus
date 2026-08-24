<?php
/**
 * VIETPLUS – VP_EXPORT
 * Xuat toan bo du lieu Elementor HIEN TAI trong DB ra thu muc /vp_dump
 * => Vua la BAN BACKUP, vua la du lieu de phan tich truoc khi chuyen doi.
 *
 * Cach dung: dang nhap wp-admin, roi mo
 *   http://localhost/VietPlus/vp_export.php
 *
 * Script nay CHI DOC, khong ghi gi vao database.
 */

@ini_set( 'display_errors', '1' );
@ini_set( 'display_startup_errors', '1' );
error_reporting( E_ALL );

require_once __DIR__ . '/wp-load.php';

if ( ! is_user_logged_in() || ! current_user_can( 'manage_options' ) ) {
	wp_die( 'Ban can dang nhap wp-admin bang tai khoan Administrator truoc khi chay script nay.' );
}

header( 'Content-Type: text/plain; charset=utf-8' );

global $wpdb;

$dir = __DIR__ . '/vp_dump';
if ( ! is_dir( $dir ) ) {
	mkdir( $dir, 0777, true );
}

$rows = $wpdb->get_results(
	"SELECT p.ID, p.post_title, p.post_type, p.post_status, p.post_name, p.post_parent, p.post_modified
	 FROM {$wpdb->posts} p
	 INNER JOIN {$wpdb->postmeta} m ON m.post_id = p.ID AND m.meta_key = '_elementor_data'
	 WHERE m.meta_value <> '' AND m.meta_value <> '[]'
	 ORDER BY p.post_type, p.ID"
);

$report   = [];
$report[] = "VIETPLUS – ELEMENTOR DUMP – " . date( 'Y-m-d H:i:s' );
$report[] = "Site URL   : " . home_url();
$report[] = "Theme      : " . get_stylesheet() . " (template: " . get_template() . ")";
$report[] = "Elementor  : " . ( defined( 'ELEMENTOR_VERSION' ) ? ELEMENTOR_VERSION : 'n/a' )
			. " | Pro: " . ( defined( 'ELEMENTOR_PRO_VERSION' ) ? ELEMENTOR_PRO_VERSION : 'n/a' );
$report[] = "Breakpoints: " . wp_json_encode( get_option( 'elementor_viewport_lg' ) ) . " / " . wp_json_encode( get_option( 'elementor_viewport_md' ) );
$report[] = str_repeat( '=', 78 );
$report[] = '';

$html_widgets = [];

function vp_walk( $elements, $post_id, $path, &$lines, &$html_widgets, $depth = 0 ) {
	foreach ( (array) $elements as $i => $el ) {
		$id      = $el['id'] ?? '';
		$type    = $el['elType'] ?? '';
		$widget  = $el['widgetType'] ?? '';
		$cur     = $path . '/' . $i;
		$label   = '';

		foreach ( [ 'title', 'editor', 'text', 'html' ] as $k ) {
			if ( isset( $el['settings'][ $k ] ) && is_string( $el['settings'][ $k ] ) ) {
				$label = trim( preg_replace( '/\s+/', ' ', strip_tags( $el['settings'][ $k ] ) ) );
				$label = mb_substr( $label, 0, 70 );
				break;
			}
		}

		$lines[] = str_repeat( '  ', $depth ) . "{$cur} [{$type}] {$widget} ({$id}) :: {$label}";

		if ( 'widget' === $type && 'html' === $widget ) {
			$html_widgets[] = [
				'post_id' => $post_id,
				'path'    => $cur,
				'id'      => $id,
				'html'    => $el['settings']['html'] ?? '',
			];
		}

		if ( ! empty( $el['elements'] ) ) {
			vp_walk( $el['elements'], $post_id, $cur, $lines, $html_widgets, $depth + 1 );
		}
	}
}

echo "Tim thay " . count( $rows ) . " ban ghi co _elementor_data\n\n";

foreach ( $rows as $r ) {
	$data = get_post_meta( $r->ID, '_elementor_data', true );
	$json = json_decode( $data, true );

	$fname = sprintf( '%s/%d-%s-%s.json', $dir, $r->ID, $r->post_type, sanitize_title( $r->post_title ?: $r->post_name ?: 'untitled' ) );
	file_put_contents( $fname, $data );

	$report[] = sprintf(
		"#%d | %s | type=%s | status=%s | modified=%s | bytes=%d",
		$r->ID, $r->post_title, $r->post_type, $r->post_status, $r->post_modified, strlen( $data )
	);

	if ( is_array( $json ) ) {
		$lines = [];
		vp_walk( $json, $r->ID, 'root', $lines, $html_widgets );
		$report = array_merge( $report, $lines );
	} else {
		$report[] = '  !! JSON khong decode duoc';
	}
	$report[] = '';

	echo "OK  #{$r->ID} {$r->post_type} – {$r->post_title} (" . strlen( $data ) . " bytes)\n";
}

/* ---- Cac thong tin phu tro ---- */
$report[] = str_repeat( '=', 78 );
$report[] = 'ELEMENTOR KIT / GLOBAL SETTINGS';
$kit_id   = get_option( 'elementor_active_kit' );
$report[] = 'active kit id: ' . $kit_id;
$report[] = 'kit settings : ' . wp_json_encode( get_post_meta( $kit_id, '_elementor_page_settings', true ) );

$report[] = '';
$report[] = 'MENUS';
foreach ( (array) wp_get_nav_menus() as $m ) {
	$report[] = "  [{$m->term_id}] {$m->name} (slug: {$m->slug})";
	foreach ( (array) wp_get_nav_menu_items( $m->term_id ) as $it ) {
		$report[] = "      - {$it->title} -> {$it->url}";
	}
}

$report[] = '';
$report[] = 'THEME BUILDER (elementor_library / e-landing-page)';
foreach ( (array) get_posts( [ 'post_type' => [ 'elementor_library' ], 'posts_per_page' => -1, 'post_status' => 'any' ] ) as $p ) {
	$doc_type = get_post_meta( $p->ID, '_elementor_template_type', true );
	$report[] = "  #{$p->ID} {$p->post_title} | template_type={$doc_type} | status={$p->post_status}";
}

$report[] = '';
$report[] = 'ATTACHMENTS';
foreach ( (array) get_posts( [ 'post_type' => 'attachment', 'posts_per_page' => -1, 'post_status' => 'any' ] ) as $a ) {
	$report[] = "  #{$a->ID} {$a->post_title} | {$a->post_mime_type} | " . wp_get_attachment_url( $a->ID );
}
$report[] = '  custom_logo theme_mod: ' . get_theme_mod( 'custom_logo' );
$report[] = '  site_logo option    : ' . get_option( 'site_logo' );

/* ---- Danh sach HTML widget can chuyen doi ---- */
$report[] = '';
$report[] = str_repeat( '=', 78 );
$report[] = 'CAC WIDGET "HTML" CAN CHUYEN SANG WIDGET KEO-THA (' . count( $html_widgets ) . ')';
foreach ( $html_widgets as $n => $w ) {
	$report[] = '';
	$report[] = sprintf( '--- [%d] post #%d | path %s | id %s ---', $n, $w['post_id'], $w['path'], $w['id'] );
	$report[] = $w['html'];
}

file_put_contents( $dir . '/_report.txt', implode( "\n", $report ) );
file_put_contents( $dir . '/_html_widgets.json', wp_json_encode( $html_widgets, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) );

echo "\nDa ghi xong vao thu muc: /vp_dump\n";
echo "  - <id>-<type>-<slug>.json  : ban sao _elementor_data hien tai (BACKUP)\n";
echo "  - _report.txt              : cay cau truc + danh sach widget HTML\n";
echo "  - _html_widgets.json       : chi tiet cac widget HTML\n";
echo "\nTim thay " . count( $html_widgets ) . " widget HTML can chuyen doi.\n";
