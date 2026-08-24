<?php
/**
 * VIETPLUS – VP_FIX_COLUMNS
 * Sua loi hang 3 cot bi vo thanh 2+1 tren cac trang san pham.
 *
 * Nguyen nhan: 3 x 32% + 2 khe 24px = 1035px > 1028px khung noi dung
 * Cach sua   : 32% -> 31.2%  va  khe 24px -> 20px
 *              (3 x 31.2% = 961px + 40px khe = 1001px, vua thoai mai)
 *
 *   Xem truoc : http://localhost/VietPlus/vp_fix_columns.php
 *   Ap dung   : http://localhost/VietPlus/vp_fix_columns.php?apply=1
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

$SLUGS = [ 'products', 'juice', 'canned-fruits', 'canned-vegetables', 'iqf-frozen', 'industrial-ingredients', 'oem-private-label' ];

$OLD_W = 32;     /* % cu  */
$NEW_W = 31.2;   /* % moi */
$OLD_G = 24;     /* khe cu  */
$NEW_G = 20;     /* khe moi */

echo "=================================================================\n";
echo ' VP_FIX_COLUMNS' . ( $APPLY ? '   >>> AP DUNG THAT <<<' : '   (XEM TRUOC – chua ghi gi)' ) . "\n";
echo "=================================================================\n";
echo " 32%  -> 31.2%   |   khe 24px -> 20px\n\n";

$bdir = __DIR__ . '/vp_backup';
if ( ! is_dir( $bdir ) ) { mkdir( $bdir, 0777, true ); }

$total = 0;

foreach ( $SLUGS as $slug ) {
	$q = get_posts( [ 'post_type' => 'page', 'name' => $slug, 'post_status' => 'any', 'posts_per_page' => 1 ] );
	if ( ! $q ) { echo "  [bo qua] khong tim thay trang \"{$slug}\"\n"; continue; }
	$pid  = $q[0]->ID;
	$raw  = get_post_meta( $pid, '_elementor_data', true );
	$json = json_decode( $raw, true );
	if ( ! is_array( $json ) ) { echo "  [bo qua] #{$pid} du lieu khong hop le\n"; continue; }

	$n_w = 0; $n_g = 0;

	$walk = function ( &$els ) use ( &$walk, &$n_w, &$n_g, $OLD_W, $NEW_W, $OLD_G, $NEW_G ) {
		foreach ( $els as &$el ) {
			$s = &$el['settings'];

			/* the con dang 32% -> 31.2% */
			if ( isset( $s['width']['unit'], $s['width']['size'] )
				&& '%' === $s['width']['unit']
				&& abs( (float) $s['width']['size'] - $OLD_W ) < 0.01 ) {
				$s['width']['size'] = $NEW_W;
				$n_w++;
			}

			/* hang chua the -> thu khe lai */
			$is_row = ( ( $s['flex_direction'] ?? '' ) === 'row' );
			if ( $is_row && isset( $s['flex_gap']['size'] ) && (int) $s['flex_gap']['size'] === $OLD_G ) {
				$has32 = false;
				foreach ( $el['elements'] ?? [] as $c ) {
					$w = $c['settings']['width'] ?? null;
					if ( is_array( $w ) && '%' === ( $w['unit'] ?? '' ) && abs( (float) ( $w['size'] ?? 0 ) - $NEW_W ) < 0.01 ) { $has32 = true; break; }
				}
				if ( $has32 ) {
					$s['flex_gap'] = [ 'column' => (string) $NEW_G, 'row' => (string) $NEW_G, 'isLinked' => true, 'unit' => 'px', 'size' => $NEW_G ];
					$n_g++;
				}
			}

			unset( $s );
			if ( ! empty( $el['elements'] ) ) { $walk( $el['elements'] ); }
		}
	};
	$walk( $json );

	printf( "  #%-4d %-24s  %d the sua width, %d hang sua khe\n", $pid, $slug, $n_w, $n_g );
	$total += $n_w;

	if ( $APPLY && ( $n_w || $n_g ) ) {
		file_put_contents( sprintf( '%s/%d-%s.json', $bdir, $pid, date( 'Ymd-His' ) ), $raw );
		update_post_meta( $pid, '_elementor_data', wp_slash( wp_json_encode( $json ) ) );
	}
}

if ( $APPLY && class_exists( '\Elementor\Plugin' ) ) {
	\Elementor\Plugin::$instance->files_manager->clear_cache();
}

echo "\n=================================================================\n";
if ( $APPLY ) {
	echo " DA SUA {$total} the. Backup nam trong /vp_backup.\n";
	echo " Mo lai trang va bam Ctrl+F5 – cac hang se dung 3 cot.\n";
} else {
	echo " Day moi la BAN XEM TRUOC – chua thay doi gi ({$total} the se duoc sua).\n";
	echo " De ap dung that: vp_fix_columns.php?apply=1\n";
}
echo "=================================================================\n";
