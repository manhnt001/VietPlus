<?php
/**
 * VIETPLUS – VP_RESTORE
 * Hoan tac: phuc hoi _elementor_data tu file backup trong /vp_backup
 *
 *   http://localhost/VietPlus/vp_restore.php              -> liet ke backup
 *   http://localhost/VietPlus/vp_restore.php?file=xxx.json -> phuc hoi file do
 */

@ini_set( 'display_errors', '1' );
@ini_set( 'display_startup_errors', '1' );
error_reporting( E_ALL );

require_once __DIR__ . '/wp-load.php';

if ( ! is_user_logged_in() || ! current_user_can( 'manage_options' ) ) {
	wp_die( 'Ban can dang nhap wp-admin bang tai khoan Administrator.' );
}

header( 'Content-Type: text/plain; charset=utf-8' );

$bdir  = __DIR__ . '/vp_backup';
$files = is_dir( $bdir ) ? array_values( array_diff( scandir( $bdir, SCANDIR_SORT_DESCENDING ), [ '.', '..' ] ) ) : [];

if ( empty( $_GET['file'] ) ) {
	echo "CAC BAN BACKUP HIEN CO (moi nhat truoc):\n\n";
	foreach ( $files as $f ) {
		printf( "  %-30s %8d bytes   -> vp_restore.php?file=%s\n", $f, filesize( "$bdir/$f" ), rawurlencode( $f ) );
	}
	echo "\nNgoai ra /vp_dump cung chua ban chup truoc khi sua.\n";
	exit;
}

$file = basename( $_GET['file'] );
$path = $bdir . '/' . $file;

if ( ! in_array( $file, $files, true ) || ! is_file( $path ) ) {
	wp_die( 'Khong tim thay file backup: ' . esc_html( $file ) );
}

if ( ! preg_match( '/^(\d+)-/', $file, $m ) ) {
	wp_die( 'Ten file backup khong hop le (thieu post id).' );
}
$post_id = (int) $m[1];
$data    = file_get_contents( $path );

if ( ! is_array( json_decode( $data, true ) ) ) {
	wp_die( 'File backup khong phai JSON hop le.' );
}

update_post_meta( $post_id, '_elementor_data', wp_slash( $data ) );

if ( class_exists( '\Elementor\Plugin' ) ) {
	\Elementor\Plugin::$instance->files_manager->clear_cache();
}

echo "Da phuc hoi post #{$post_id} tu {$file} (" . strlen( $data ) . " bytes) va xoa cache CSS.\n";
echo "Mo lai trang va bam Ctrl+F5.\n";
