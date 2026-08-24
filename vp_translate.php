<?php
/**
 * VIETPLUS – VP_TRANSLATE
 * Doi toan bo chuoi tieng Viet con sot lai trong Elementor sang tieng Anh.
 *
 *   Xem truoc : http://localhost/VietPlus/vp_translate.php
 *   Ap dung   : http://localhost/VietPlus/vp_translate.php?apply=1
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

/* ------------------------------------------------------------------
 * BANG DICH  (tim => thay)  – so khop chinh xac tung chuoi
 * ------------------------------------------------------------------ */
$DICT = [

	/* --- HEADER #19 --- */
	'Yêu Cầu Báo Giá' => 'Request a Quote',

	/* --- PAGE #119 : CONTACT – cot trai --- */
	'Chia sẻ nhu cầu của bạn — đội ngũ của chúng tôi sẽ phản hồi trong thời gian sớm nhất.'
		=> 'Tell us what you need — our team will get back to you as soon as possible.',
	'Công ty CP Thương mại và XNK Vietplus'
		=> 'Vietplus Trading &amp; Import-Export JSC',
	'Số 2, Nguyễn Khiêm Ích, Xã Gia Lâm, TP Hà Nội, VN'
		=> 'No. 2 Nguyen Khiem Ich, Gia Lam, Hanoi, Vietnam',
	'>company<' => '>Company<',

	/* --- PAGE #119 : CONTACT – form --- */
	'Gửi yêu cầu' => 'Send a Request',
	'Điền thông tin bên dưới, chúng tôi sẽ liên hệ lại sớm nhất có thể.'
		=> 'Fill in the details below and we will get back to you shortly.',
	'placeholder="Nguyễn Văn A"' => 'placeholder="John Smith"',
	'placeholder="Tên công ty"'  => 'placeholder="Company name"',
	'Chọn quốc gia'              => 'Select a country',
	'<option>Việt Nam</option>'  => '<option>Vietnam</option>',
	'Chọn sản phẩm'              => 'Select a product',
	'<option>Sản phẩm A</option>' => '<option>Product A</option>',
	'<option>Sản phẩm B</option>' => '<option>Product B</option>',
	'<option>Sản phẩm C</option>' => '<option>Product C</option>',
	'<option>Khác</option>'       => '<option>Other</option>',
	'placeholder="Nội dung yêu cầu của bạn..."' => 'placeholder="Tell us about your requirement..."',
	'Bằng việc gửi form, bạn đồng ý để chúng tôi liên hệ lại với bạn.'
		=> 'By submitting this form, you agree that we may contact you.',
	'Cảm ơn bạn! Yêu cầu đã được gửi.' => 'Thank you! Your request has been sent.',
];

/* ------------------------------------------------------------------ */
global $wpdb;

$rows = $wpdb->get_results(
	"SELECT p.ID, p.post_title, p.post_type
	 FROM {$wpdb->posts} p
	 INNER JOIN {$wpdb->postmeta} m ON m.post_id = p.ID AND m.meta_key = '_elementor_data'
	 WHERE p.post_type <> 'revision' AND m.meta_value <> '' AND m.meta_value <> '[]'
	 ORDER BY p.ID"
);

$bdir = __DIR__ . '/vp_backup';
if ( ! is_dir( $bdir ) ) { mkdir( $bdir, 0777, true ); }

echo "=================================================================\n";
echo ' VP_TRANSLATE' . ( $APPLY ? '   >>> CHE DO AP DUNG THAT <<<' : '   (CHE DO XEM TRUOC – chua ghi gi)' ) . "\n";
echo "=================================================================\n\n";

$grand = 0;

foreach ( $rows as $r ) {
	$data  = get_post_meta( $r->ID, '_elementor_data', true );
	$found = [];
	$new   = $data;

	foreach ( $DICT as $vi => $en ) {
		/* du lieu luu dang JSON nen dau " trong chuoi bi escape thanh \" */
		$vi_j = trim( wp_json_encode( $vi ), '"' );
		$en_j = trim( wp_json_encode( $en ), '"' );

		$n = substr_count( $new, $vi_j );
		if ( $n > 0 ) {
			$new = str_replace( $vi_j, $en_j, $new );
			$found[] = [ $n, $vi, $en ];
		}
	}

	if ( ! $found ) { continue; }

	echo "--- #{$r->ID} {$r->post_title} ({$r->post_type}) ---\n";
	foreach ( $found as $f ) {
		printf( "   x%d  %s\n        -> %s\n", $f[0], $f[1], $f[2] );
		$grand += $f[0];
	}
	echo "\n";

	if ( $APPLY ) {
		if ( ! is_array( json_decode( $new, true ) ) ) {
			echo "   !! BO QUA post #{$r->ID}: ket qua khong con la JSON hop le.\n\n";
			continue;
		}
		file_put_contents( sprintf( '%s/%d-%s.json', $bdir, $r->ID, date( 'Ymd-His' ) ), $data );
		update_post_meta( $r->ID, '_elementor_data', wp_slash( $new ) );
	}
}

if ( $APPLY && class_exists( '\Elementor\Plugin' ) ) {
	\Elementor\Plugin::$instance->files_manager->clear_cache();
}

echo "=================================================================\n";
echo " Tong cong {$grand} chuoi tieng Viet.\n";
if ( $APPLY ) {
	echo " DA GHI XONG + da backup vao /vp_backup + da xoa cache CSS.\n";
	echo " Mo lai trang va bam Ctrl+F5.\n";
} else {
	echo " Database CHUA thay doi. De ap dung that: vp_translate.php?apply=1\n";
}
echo "=================================================================\n";
