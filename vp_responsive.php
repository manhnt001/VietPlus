<?php
/**
 * VIETPLUS – VP_RESPONSIVE  (page #49)
 * ------------------------------------------------------------------
 * CHI THEM cac key responsive (*_tablet / *_mobile) vao _elementor_data.
 * KHONG SUA bat ky gia tri desktop nao => layout ban keo tha giu nguyen 100%.
 *
 * Cach dung:
 *   1) Xem truoc (khong ghi gi):  http://localhost/VietPlus/vp_responsive.php
 *   2) Ap dung that:              http://localhost/VietPlus/vp_responsive.php?apply=1
 *   3) Hoan tac:                  http://localhost/VietPlus/vp_restore.php
 *
 * Breakpoint Elementor mac dinh: tablet <= 1024px, mobile <= 767px
 */

@ini_set( 'display_errors', '1' );
@ini_set( 'display_startup_errors', '1' );
error_reporting( E_ALL );

require_once __DIR__ . '/wp-load.php';

if ( ! is_user_logged_in() || ! current_user_can( 'manage_options' ) ) {
	wp_die( 'Ban can dang nhap wp-admin bang tai khoan Administrator truoc khi chay script nay.' );
}

header( 'Content-Type: text/plain; charset=utf-8' );

$POST_ID = isset( $_GET['post'] ) ? (int) $_GET['post'] : 49;
$APPLY   = isset( $_GET['apply'] ) && '1' === $_GET['apply'];

/* ---------------- helpers ---------------- */
function px( $n )               { return [ 'unit' => 'px', 'size' => $n, 'sizes' => [] ]; }
function pc( $n )               { return [ 'unit' => '%',  'size' => $n, 'sizes' => [] ]; }
function pad( $t, $r, $b, $l )  { return [ 'unit' => 'px', 'top' => (string) $t, 'right' => (string) $r, 'bottom' => (string) $b, 'left' => (string) $l, 'isLinked' => false ]; }
function gap( $n )              { return [ 'column' => (string) $n, 'row' => (string) $n, 'isLinked' => true, 'unit' => 'px', 'size' => $n ]; }
function fs( $size, $lh = null ) {
	$o = [ 'typography_font_size' => px( $size ) ];
	if ( null !== $lh ) { $o['typography_line_height'] = px( $lh ); }
	return $o;
}
/** Sinh cap key _tablet / _mobile tu mang goc */
function dev( $suffix, array $pairs ) {
	$out = [];
	foreach ( $pairs as $k => $v ) { $out[ $k . $suffix ] = $v; }
	return $out;
}
function T( array $p ) { return dev( '_tablet', $p ); }
function M( array $p ) { return dev( '_mobile', $p ); }

/* ------------------------------------------------------------------
 * BAN DO RESPONSIVE:  element-id  =>  cac setting can them
 * ------------------------------------------------------------------ */
$MAP = [];
$add = function ( $id, array $settings ) use ( &$MAP ) {
	$MAP[ $id ] = array_merge( $MAP[ $id ] ?? [], $settings );
};

/* ===== SECTION 0 – HERO ===== */
$add( 'aa5a00a', array_merge(                                  // wrapper hero (row)
	T( [ 'flex_direction' => 'column', 'padding' => pad( 24, 32, 24, 32 ), 'flex_gap' => gap( 40 ) ] ),
	M( [ 'flex_direction' => 'column', 'padding' => pad( 24, 20, 24, 20 ), 'flex_gap' => gap( 32 ) ] )
) );
$add( '5216549', array_merge(                                  // cot chu ben trai
	T( [ 'flex_gap' => gap( 40 ), 'width' => pc( 100 ) ] ),
	M( [ 'flex_gap' => gap( 28 ), 'width' => pc( 100 ) ] )
) );
$add( '0c4d6f9', array_merge(                                  // khung anh slideshow ben phai
	T( [ 'width' => pc( 100 ), 'min_height' => px( 420 ) ] ),
	M( [ 'width' => pc( 100 ), 'min_height' => px( 300 ) ] )
) );
$add( '6b28bcf', array_merge( T( fs( 34, 46 ) ), M( fs( 27, 36 ) ) ) );   // H1
$add( '65684f6', M( fs( 15, 23 ) ) );                                     // doan mo ta
$add( '7a21281', array_merge( T( [ 'flex_wrap' => 'wrap' ] ), M( [ 'flex_wrap' => 'wrap' ] ) ) ); // 2 nut
$add( 'c942767', array_merge( T( [ 'flex_wrap' => 'wrap' ] ), M( [ 'flex_wrap' => 'wrap' ] ) ) ); // 3 tick
$add( '22c82ae', M( [ 'width' => pc( 100 ) ] ) );
$add( '651607d', array_merge(                                  // thanh so lieu tren anh
	T( [ 'flex_wrap' => 'wrap' ] ),
	M( [ 'flex_wrap' => 'wrap', 'padding' => pad( 12, 8, 12, 8 ) ] )
) );
foreach ( [ 'c664e0b', '0dec420', '954bc67' ] as $id ) {
	$add( $id, M( [ 'width' => pc( 31 ) ] ) );
}
foreach ( [ '179b10a', '7f630f0', '1f730b5' ] as $id ) { $add( $id, M( fs( 18, 24 ) ) ); }
foreach ( [ 'e7a4edc', '6b9cf07', 'cf32f7b' ] as $id ) { $add( $id, M( fs( 11, 15 ) ) ); }

/* ===== SECTION 1 – 4 o so lieu ===== */
$add( '42fb102', array_merge( T( [ 'padding' => pad( 40, 32, 40, 32 ) ] ), M( [ 'padding' => pad( 32, 20, 32, 20 ) ] ) ) );
$add( '83ff267', array_merge( T( [ 'flex_wrap' => 'wrap' ] ), M( [ 'flex_direction' => 'column' ] ) ) );
foreach ( [ 'bc63d1e', '40020db', 'e3d1a9b', '970a304' ] as $id ) {
	$add( $id, array_merge( T( [ 'width' => pc( 47 ) ] ), M( [ 'width' => pc( 100 ) ] ) ) );
}
foreach ( [ 'ccbc1c0', '01aa6a4', '747c377', 'db5a9cc' ] as $id ) {
	$add( $id, array_merge( T( fs( 34, 44 ) ), M( fs( 30, 38 ) ) ) );
}

/* ===== SECTION 2 – About ===== */
$add( '88319f0', array_merge(
	T( [ 'flex_direction' => 'column', 'padding' => pad( 48, 32, 48, 32 ), 'flex_gap' => gap( 32 ) ] ),
	M( [ 'flex_direction' => 'column', 'padding' => pad( 40, 20, 40, 20 ), 'flex_gap' => gap( 24 ) ] )
) );
$add( 'c396b78', array_merge(
	T( [ 'width' => pc( 100 ), 'min_height' => px( 380 ) ] ),
	M( [ 'width' => pc( 100 ), 'min_height' => px( 240 ) ] )
) );
$add( '0c2fe5e', array_merge( T( [ 'width' => pc( 100 ) ] ), M( [ 'width' => pc( 100 ) ] ) ) );
$add( '170f32e', array_merge( T( fs( 28, 36 ) ), M( fs( 24, 32 ) ) ) );

/* ===== SECTION 3 – San pham (2 hang x 3 the) ===== */
$add( 'bd06568', array_merge( T( [ 'padding' => pad( 40, 32, 40, 32 ) ] ), M( [ 'padding' => pad( 32, 20, 32, 20 ) ] ) ) );
$add( '03d554a', array_merge( T( fs( 40, 48 ) ), M( fs( 30, 38 ) ) ) );
$add( 'e87662f', M( fs( 15, 23 ) ) );
foreach ( [ 'daf4035', '11623b5' ] as $id ) {                  // 2 hang the
	$add( $id, array_merge(
		T( [ 'width' => pc( 100 ), 'flex_wrap' => 'wrap' ] ),
		M( [ 'width' => pc( 100 ), 'flex_direction' => 'column' ] )
	) );
}
foreach ( [ '18f879d', 'bec1514', '8a23875', '61877fb', 'cc3ea90', 'f906509' ] as $id ) {  // 6 the san pham
	$add( $id, array_merge(
		T( [ 'width' => pc( 47.5 ), '_element_width' => 'initial' ] ),
		M( [ 'width' => pc( 100 ), '_element_width' => 'initial' ] )
	) );
}
foreach ( [ '5d5e0be', '1f56e62', 'c982a23', '999e6d2', '219e6d4', 'bcc06b1' ] as $id ) {  // 6 anh trong the
	$add( $id, array_merge(
		T( [ 'width' => pc( 100 ), 'space' => pc( 100 ) ] ),
		M( [ 'width' => pc( 100 ), 'space' => pc( 100 ) ] )
	) );
}

/* ===== SECTION 4 – Why Vietplus (4 the) ===== */
$add( '032c4eb', array_merge( T( [ 'padding' => pad( 40, 32, 40, 32 ) ] ), M( [ 'padding' => pad( 32, 20, 32, 20 ) ] ) ) );
$add( '7a71200', array_merge( T( fs( 40, 48 ) ), M( fs( 30, 38 ) ) ) );
$add( '6a6ffa9', array_merge( T( [ 'flex_wrap' => 'wrap' ] ), M( [ 'flex_direction' => 'column' ] ) ) );
foreach ( [ '1340ac7', '778efe0', 'c877d13', '0010252' ] as $id ) {
	$add( $id, array_merge(
		T( [ 'width' => pc( 47.5 ), '_element_width' => 'initial' ] ),
		M( [ 'width' => pc( 100 ), '_element_width' => 'initial', 'min_height' => px( 0 ) ] )
	) );
}

/* ===== SECTION 5 – OEM ===== */
$add( '0a0930f', array_merge(
	T( [ 'flex_direction' => 'column', 'padding' => pad( 40, 32, 0, 32 ), 'flex_gap' => gap( 32 ) ] ),
	M( [ 'flex_direction' => 'column', 'padding' => pad( 32, 20, 0, 20 ), 'flex_gap' => gap( 24 ) ] )
) );
$add( '5b77ed3', array_merge(
	T( [ 'width' => pc( 100 ), 'space' => pc( 100 ) ] ),
	M( [ 'width' => pc( 100 ), 'space' => pc( 100 ) ] )
) );
$add( 'eaf5433', array_merge(
	T( [ 'width' => pc( 100 ), 'min_height' => px( 0 ) ] ),
	M( [ 'width' => pc( 100 ), 'min_height' => px( 0 ) ] )
) );
$add( '116d88c', array_merge( T( fs( 36, 44 ) ), M( fs( 28, 36 ) ) ) );
$add( '3cb6825', M( fs( 15, 24 ) ) );

/* ------------------------------------------------------------------
 * AP DUNG
 * ------------------------------------------------------------------ */
$data = get_post_meta( $POST_ID, '_elementor_data', true );
$json = json_decode( $data, true );

if ( ! is_array( $json ) ) {
	wp_die( "Khong doc duoc _elementor_data cua post #{$POST_ID}" );
}

/* Backup truoc khi lam bat cu dieu gi */
$bdir = __DIR__ . '/vp_backup';
if ( ! is_dir( $bdir ) ) { mkdir( $bdir, 0777, true ); }
$bfile = sprintf( '%s/%d-%s.json', $bdir, $POST_ID, date( 'Ymd-His' ) );
file_put_contents( $bfile, $data );

$log     = [];
$touched = [];

function vp_apply( &$elements, $MAP, &$log, &$touched, $APPLY ) {
	foreach ( $elements as &$el ) {
		$id = $el['id'] ?? '';
		if ( $id && isset( $MAP[ $id ] ) ) {
			$touched[] = $id;
			$name = ( $el['elType'] ?? '' ) . ( isset( $el['widgetType'] ) ? '/' . $el['widgetType'] : '' );
			$log[] = "  #{$id} [{$name}]";
			foreach ( $MAP[ $id ] as $k => $v ) {
				/* CHOT AN TOAN: chi cho phep ghi key ket thuc bang _tablet / _mobile */
				if ( ! preg_match( '/_(tablet|mobile)$/', $k ) ) {
					$log[] = "      BO QUA (khong phai key responsive): {$k}";
					continue;
				}
				$old   = $el['settings'][ $k ] ?? null;
				$log[] = sprintf( '      %-34s %s  ->  %s',
					$k,
					null === $old ? '(chua co)' : wp_json_encode( $old ),
					wp_json_encode( $v )
				);
				if ( $APPLY ) { $el['settings'][ $k ] = $v; }
			}
		}
		if ( ! empty( $el['elements'] ) ) {
			vp_apply( $el['elements'], $MAP, $log, $touched, $APPLY );
		}
	}
}

vp_apply( $json, $MAP, $log, $touched, $APPLY );

echo "=================================================================\n";
echo ' VP_RESPONSIVE – post #' . $POST_ID . ( $APPLY ? '   >>> CHE DO AP DUNG THAT <<<' : '   (CHE DO XEM TRUOC – chua ghi gi)' ) . "\n";
echo "=================================================================\n";
echo 'Backup da luu: vp_backup/' . basename( $bfile ) . "\n";
echo 'Breakpoint   : tablet <= 1024px, mobile <= 767px' . "\n\n";
echo 'Tim thay ' . count( array_unique( $touched ) ) . '/' . count( $MAP ) . " element trong ban do.\n";

$missing = array_diff( array_keys( $MAP ), $touched );
if ( $missing ) {
	echo "\n!! Khong tim thay cac id sau (co the ban da xoa/doi trong editor):\n   " . implode( ', ', $missing ) . "\n";
}

echo "\n--- CHI TIET ---\n" . implode( "\n", $log ) . "\n";

if ( $APPLY ) {
	update_post_meta( $POST_ID, '_elementor_data', wp_slash( wp_json_encode( $json ) ) );

	if ( class_exists( '\Elementor\Plugin' ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}

	echo "\n=================================================================\n";
	echo " DA GHI XONG vao post #{$POST_ID} va xoa cache CSS cua Elementor.\n";
	echo " Mo lai trang / editor va bam Ctrl+F5 de xem ket qua.\n";
	echo " Muon hoan tac: mo vp_restore.php\n";
	echo "=================================================================\n";
} else {
	echo "\n=================================================================\n";
	echo " Day moi la BAN XEM TRUOC – database chua thay doi gi.\n";
	echo " De ap dung that, mo: vp_responsive.php?apply=1\n";
	echo "=================================================================\n";
}
