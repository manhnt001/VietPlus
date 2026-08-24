<?php
/**
 * VIETPLUS – VP_ENGLISH
 * ------------------------------------------------------------------
 * Chuyen TOAN BO cho nao con tieng Viet sang tieng Anh:
 *   1. Ngon ngu WordPress  -> English (United States)
 *   2. Tieu de trang / bai / template
 *   3. Noi dung Elementor (_elementor_data)
 *   4. Ten menu + cac muc menu
 *   5. Ten site / mo ta site
 * Cuoi cung liet ke moi chuoi tieng Viet CON SOT LAI de xu ly tiep.
 *
 *   Xem truoc : http://localhost/VietPlus/vp_english.php
 *   Ap dung   : http://localhost/VietPlus/vp_english.php?apply=1
 */

@ini_set( 'display_errors', '1' );
@ini_set( 'display_startup_errors', '1' );
error_reporting( E_ALL );

require_once __DIR__ . '/wp-load.php';

if ( ! defined( 'VP_RUNNER' ) && ( ! is_user_logged_in() || ! current_user_can( 'manage_options' ) ) ) {
	wp_die( 'Ban can dang nhap wp-admin bang tai khoan Administrator truoc khi chay script nay.' );
}

if ( ! defined( 'VP_RUNNER' ) && ! headers_sent() ) { header( 'Content-Type: text/plain; charset=utf-8' ); }

$APPLY = defined( 'VP_RUNNER' ) ? true : ( isset( $_GET['apply'] ) && '1' === $_GET['apply'] );

/* ==================================================================
 * BANG DICH
 * ================================================================== */
$DICT = [

	/* --- header --- */
	'Yêu Cầu Báo Giá' => 'Request a Quote',

	/* --- trang Contact (#119) --- */
	'Chia sẻ nhu cầu của bạn — đội ngũ của chúng tôi sẽ phản hồi trong thời gian sớm nhất.'
		=> 'Tell us what you need — our team will get back to you as soon as possible.',
	'Công ty CP Thương mại và XNK Vietplus' => 'Vietplus Trading &amp; Import-Export JSC',
	'Số 2, Nguyễn Khiêm Ích, Xã Gia Lâm, TP Hà Nội, VN' => 'No. 2 Nguyen Khiem Ich, Gia Lam, Hanoi, Vietnam',
	'>company<' => '>Company<',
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

	/* --- tieu de trang / template --- */
	'Chính sách bảo mật'   => 'Privacy Policy',
	'Bộ công cụ mặc định'  => 'Default Kit',
	'Trang chủ'            => 'Home',
	'Giới thiệu'           => 'About Us',
	'Liên hệ'              => 'Contact',
	'Sản phẩm'             => 'Products',
	'Tin tức'              => 'News',
	'Điều khoản sử dụng'   => 'Terms of Use',
	'Bài viết mẫu'         => 'Sample Post',
	'Trang ví dụ'          => 'Sample Page',
	'Chưa phân loại'       => 'Uncategorized',
];

/* nhan dien chuoi con tieng Viet */
define( 'VP_VN_RE', '/[àáảãạăằắẳẵặâầấẩẫậèéẻẽẹêềếểễệìíỉĩịòóỏõọôồốổỗộơờớởỡợùúủũụưừứửữựỳýỷỹỵđÀÁẢÃẠĂẰẮẲẴẶÂẦẤẨẪẬÈÉẺẼẸÊỀẾỂỄỆÌÍỈĨỊÒÓỎÕỌÔỒỐỔỖỘƠỜỚỞỠỢÙÚỦŨỤƯỪỨỬỮỰỲÝỶỸỴĐ]/u' );

function vp_has_vn( $s ) { return is_string( $s ) && preg_match( VP_VN_RE, $s ); }

/** dich chuoi thuong */
function vp_tr( $s, $DICT, &$hits ) {
	foreach ( $DICT as $vi => $en ) {
		if ( false !== strpos( $s, $vi ) ) {
			$n = substr_count( $s, $vi );
			$s = str_replace( $vi, $en, $s );
			$hits[] = [ $n, $vi, $en ];
		}
	}
	return $s;
}

/** dich chuoi JSON cua Elementor (unicode bi escape \uXXXX, dau / thanh \/) */
function vp_tr_json( $s, $DICT, &$hits ) {
	foreach ( $DICT as $vi => $en ) {
		$vij = str_replace( '/', '\\/', trim( wp_json_encode( $vi ), '"' ) );
		$enj = str_replace( '/', '\\/', trim( wp_json_encode( $en ), '"' ) );
		if ( false !== strpos( $s, $vij ) ) {
			$n = substr_count( $s, $vij );
			$s = str_replace( $vij, $enj, $s );
			$hits[] = [ $n, $vi, $en ];
		}
	}
	return $s;
}

global $wpdb;
$leftover = [];
$changes  = 0;

echo "=================================================================\n";
echo ' VP_ENGLISH' . ( $APPLY ? '   >>> CHE DO AP DUNG THAT <<<' : '   (CHE DO XEM TRUOC – chua ghi gi)' ) . "\n";
echo "=================================================================\n\n";

/* ==================================================================
 * 1. NGON NGU WORDPRESS
 * ================================================================== */
echo "[1] NGON NGU WORDPRESS\n";
$cur_lang = get_option( 'WPLANG' );
echo '    Hien tai : ' . ( $cur_lang ?: 'en_US (mac dinh)' ) . "\n";
echo "    Se doi   : English (United States)\n";
if ( $APPLY ) {
	update_option( 'WPLANG', '' );
	if ( function_exists( 'switch_to_locale' ) ) { switch_to_locale( 'en_US' ); }
}

/* ==================================================================
 * 2. TEN SITE / MO TA
 * ================================================================== */
echo "\n[2] TEN SITE\n";
foreach ( [ 'blogname' => 'Site title', 'blogdescription' => 'Tagline' ] as $opt => $label ) {
	$v = get_option( $opt );
	if ( vp_has_vn( $v ) ) {
		$hits = [];
		$new  = vp_tr( $v, $DICT, $hits );
		printf( "    %-12s \"%s\" -> \"%s\"%s\n", $label, $v, $new, ( $new === $v ? '   (chua co ban dich)' : '' ) );
		if ( $new === $v ) { $leftover[] = [ 'option ' . $opt, $v ]; }
		elseif ( $APPLY ) { update_option( $opt, $new ); $changes++; }
	} else {
		printf( "    %-12s \"%s\"  (da la tieng Anh)\n", $label, $v );
	}
}

/* ==================================================================
 * 3. TIEU DE BAI / TRANG / TEMPLATE
 * ================================================================== */
echo "\n[3] TIEU DE TRANG / TEMPLATE\n";
$posts = $wpdb->get_results(
	"SELECT ID, post_title, post_type, post_status FROM {$wpdb->posts}
	 WHERE post_type NOT IN ('revision','nav_menu_item') AND post_title <> ''"
);
foreach ( $posts as $p ) {
	if ( ! vp_has_vn( $p->post_title ) ) { continue; }
	$hits = [];
	$new  = vp_tr( $p->post_title, $DICT, $hits );
	printf( "    #%-4d %-16s \"%s\" -> \"%s\"%s\n", $p->ID, $p->post_type, $p->post_title, $new, ( $new === $p->post_title ? '   (chua co ban dich)' : '' ) );
	if ( $new === $p->post_title ) { $leftover[] = [ 'post title #' . $p->ID, $p->post_title ]; continue; }
	if ( $APPLY ) {
		wp_update_post( [ 'ID' => $p->ID, 'post_title' => $new, 'post_name' => sanitize_title( $new ) ] );
		$changes++;
	}
}

/* ==================================================================
 * 4. NOI DUNG ELEMENTOR
 * ================================================================== */
echo "\n[4] NOI DUNG ELEMENTOR\n";
$rows = $wpdb->get_results(
	"SELECT p.ID, p.post_title, p.post_type FROM {$wpdb->posts} p
	 INNER JOIN {$wpdb->postmeta} m ON m.post_id = p.ID AND m.meta_key = '_elementor_data'
	 WHERE p.post_type <> 'revision' AND m.meta_value <> '' AND m.meta_value <> '[]'"
);
$bdir = __DIR__ . '/vp_backup';
if ( ! is_dir( $bdir ) ) { mkdir( $bdir, 0777, true ); }

foreach ( $rows as $r ) {
	$data = get_post_meta( $r->ID, '_elementor_data', true );
	$hits = [];
	$new  = vp_tr_json( $data, $DICT, $hits );

	if ( $hits ) {
		echo "    --- #{$r->ID} {$r->post_title} ---\n";
		foreach ( $hits as $h ) {
			printf( "        x%d  %s\n             -> %s\n", $h[0], $h[1], $h[2] );
			$changes += $h[0];
		}
		if ( $APPLY ) {
			if ( is_array( json_decode( $new, true ) ) ) {
				file_put_contents( sprintf( '%s/%d-%s.json', $bdir, $r->ID, date( 'Ymd-His' ) ), $data );
				update_post_meta( $r->ID, '_elementor_data', wp_slash( $new ) );
			} else {
				echo "        !! bo qua: ket qua khong con la JSON hop le\n";
				$new = $data;
			}
		}
	}

	/* con sot lai? */
	$decoded = json_decode( $new, true );
	if ( is_array( $decoded ) ) {
		$flat = wp_json_encode( $decoded, JSON_UNESCAPED_UNICODE );
		if ( preg_match_all( '/[^"<>{}\\\\]{0,60}' . substr( VP_VN_RE, 1, -2 ) . '[^"<>{}\\\\]{0,60}/u', $flat, $m ) ) {
			foreach ( array_slice( array_unique( $m[0] ), 0, 12 ) as $frag ) {
				$leftover[] = [ 'elementor #' . $r->ID, trim( $frag ) ];
			}
		}
	}
}

/* ==================================================================
 * 5. MENU
 * ================================================================== */
echo "\n[5] MENU\n";
foreach ( (array) wp_get_nav_menus() as $menu ) {
	if ( vp_has_vn( $menu->name ) ) {
		echo '    Ten menu "' . $menu->name . "\" con tieng Viet\n";
		$leftover[] = [ 'menu name', $menu->name ];
	}
	foreach ( (array) wp_get_nav_menu_items( $menu->term_id ) as $it ) {
		if ( ! vp_has_vn( $it->title ) ) { continue; }
		$hits = [];
		$new  = vp_tr( $it->title, $DICT, $hits );
		printf( "    \"%s\" -> \"%s\"%s\n", $it->title, $new, ( $new === $it->title ? '   (chua co ban dich)' : '' ) );
		if ( $new === $it->title ) { $leftover[] = [ 'menu item', $it->title ]; continue; }
		if ( $APPLY ) {
			wp_update_nav_menu_item( $menu->term_id, $it->ID, [
				'menu-item-title'  => $new,
				'menu-item-url'    => $it->url,
				'menu-item-status' => 'publish',
			] );
			$changes++;
		}
	}
}

/* ==================================================================
 * 6. CON SOT LAI
 * ================================================================== */
echo "\n=================================================================\n";
if ( $leftover ) {
	echo " CON SOT LAI " . count( $leftover ) . " cho co tieng Viet (chua co ban dich):\n\n";
	foreach ( $leftover as $l ) {
		printf( "   [%s]\n     %s\n", $l[0], $l[1] );
	}
	echo "\n   >> Gui danh sach nay cho Claude de bo sung ban dich roi chay lai.\n";
} else {
	echo " KHONG CON cho nao tieng Viet.\n";
}

if ( $APPLY && class_exists( '\Elementor\Plugin' ) ) {
	\Elementor\Plugin::$instance->files_manager->clear_cache();
}

echo "\n-----------------------------------------------------------------\n";
if ( $APPLY ) {
	echo " DA AP DUNG {$changes} thay doi. Backup nam trong /vp_backup.\n";
	echo " Mo lai site va bam Ctrl+F5.\n";
} else {
	echo " Day moi la BAN XEM TRUOC – database chua thay doi gi ({$changes} thay doi se duoc ap dung).\n";
	echo " De ap dung that, mo: vp_english.php?apply=1\n";
}
echo "=================================================================\n";
