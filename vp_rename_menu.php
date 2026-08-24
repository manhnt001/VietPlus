<?php
/**
 * VIETPLUS – VP_RENAME_MENU
 * ------------------------------------------------------------------
 * CHI doi ten / slug / trang thai cua trang, dat trang chu tinh
 * va dung lai menu tren header.
 * KHONG dung toi _elementor_data => moi thu ban keo tha giu nguyen 100%.
 *
 *   Xem truoc : http://localhost/VietPlus/vp_rename_menu.php
 *   Ap dung   : http://localhost/VietPlus/vp_rename_menu.php?apply=1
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

echo "=================================================================\n";
echo ' VP_RENAME_MENU' . ( $APPLY ? '   >>> CHE DO AP DUNG THAT <<<' : '   (CHE DO XEM TRUOC – chua ghi gi)' ) . "\n";
echo "=================================================================\n";
echo " Script nay KHONG dung toi noi dung Elementor cua bat ky trang nao.\n\n";

/* ------------------------------------------------------------------
 * 1. Doi ten / slug / trang thai
 * ------------------------------------------------------------------ */
$PAGE_FIX = [
	49  => [ 'title' => 'Home',             'slug' => 'home' ],
	126 => [ 'title' => 'About Us',         'slug' => 'about-us' ],
	124 => [ 'title' => 'Our Capabilities', 'slug' => 'our-capabilities' ],
	119 => [ 'title' => 'Contact',          'slug' => 'contact' ],
];

echo "--- DOI TEN TRANG ---\n";
foreach ( $PAGE_FIX as $pid => $fix ) {
	$post = get_post( $pid );
	if ( ! $post || 'page' !== $post->post_type ) {
		echo '  #' . $pid . "  khong tim thay (bo qua)\n";
		continue;
	}
	printf(
		"  #%-4d %-24s -> %-18s | slug: %-20s -> %-18s | %s -> publish\n",
		$pid, $post->post_title, $fix['title'], $post->post_name, $fix['slug'], $post->post_status
	);
	if ( $APPLY ) {
		wp_update_post( [
			'ID'          => $pid,
			'post_title'  => $fix['title'],
			'post_name'   => $fix['slug'],
			'post_status' => 'publish',
		] );
	}
}

/* ------------------------------------------------------------------
 * 2. Trang chu tinh = #49
 * ------------------------------------------------------------------ */
echo "\n--- TRANG CHU ---\n";
$cur_front = get_option( 'page_on_front' );
echo '  Hien tai : show_on_front=' . get_option( 'show_on_front' ) . ', page_on_front=' . ( $cur_front ?: '(chua dat)' ) . "\n";
echo "  Se dat   : trang tinh \"Home\" (#49)\n";
if ( $APPLY && get_post( 49 ) ) {
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', 49 );
}

/* ------------------------------------------------------------------
 * 3. Dung lai menu header
 * ------------------------------------------------------------------ */
$PRODUCT_SLUGS = [
	'juice'                  => 'Juice',
	'canned-fruits'          => 'Canned Fruits',
	'canned-vegetables'      => 'Canned Vegetables',
	'iqf-frozen'             => 'IQF Frozen',
	'industrial-ingredients' => 'Industrial Ingredients',
	'oem-private-label'      => 'OEM / Private Label',
];

/** Tim trang theo slug o bat ky cap nao */
function vp_find( $slug ) {
	$q = get_posts( [ 'post_type' => 'page', 'name' => $slug, 'post_status' => 'any', 'posts_per_page' => 1 ] );
	return $q ? $q[0] : null;
}

$listing = vp_find( 'products' );
$listing_url = $listing ? get_permalink( $listing->ID ) : '';

$children = [];
foreach ( $PRODUCT_SLUGS as $slug => $label ) {
	$p = vp_find( $slug );
	if ( $p ) { $children[] = [ 'title' => $label, 'url' => get_permalink( $p->ID ) ]; }
	else      { echo "\n  !! Chua co trang \"" . $slug . "\" – bo qua trong menu\n"; }
}

$plan = [ [ 'title' => 'Home', 'url' => home_url( '/' ) ] ];
foreach ( [ 'about-us' => 'About Us' ] as $slug => $label ) {
	$p = vp_find( $slug );
	$plan[] = [ 'title' => $label, 'url' => $p ? get_permalink( $p->ID ) : home_url( '/' . $slug . '/' ) ];
}
if ( $listing_url ) {
	$plan[] = [ 'title' => 'Products', 'url' => $listing_url, 'children' => $children ];
}
foreach ( [ 'our-capabilities' => 'Our Capabilities', 'contact' => 'Contact' ] as $slug => $label ) {
	$p = vp_find( $slug );
	$plan[] = [ 'title' => $label, 'url' => $p ? get_permalink( $p->ID ) : home_url( '/' . $slug . '/' ) ];
}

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
	echo "  Cac muc hien tai:\n";
	foreach ( (array) wp_get_nav_menu_items( $menu_obj->term_id ) as $old ) {
		echo '    - ' . str_pad( $old->title, 22 ) . $old->url . "\n";
	}
	echo "  Se thay bang:\n";
	foreach ( $plan as $item ) {
		echo '    - ' . str_pad( $item['title'], 22 ) . $item['url'] . "\n";
		foreach ( $item['children'] ?? [] as $c ) {
			echo '        + ' . str_pad( $c['title'], 24 ) . $c['url'] . "\n";
		}
	}

	if ( $APPLY ) {
		foreach ( (array) wp_get_nav_menu_items( $menu_obj->term_id ) as $old ) {
			wp_delete_post( $old->ID, true );
		}
		$pos = 0;
		foreach ( $plan as $item ) {
			$pos++;
			$parent_id = wp_update_nav_menu_item( $menu_obj->term_id, 0, [
				'menu-item-title'    => $item['title'],
				'menu-item-url'      => $item['url'],
				'menu-item-type'     => 'custom',
				'menu-item-status'   => 'publish',
				'menu-item-position' => $pos,
			] );
			foreach ( $item['children'] ?? [] as $c ) {
				$pos++;
				wp_update_nav_menu_item( $menu_obj->term_id, 0, [
					'menu-item-title'     => $c['title'],
					'menu-item-url'       => $c['url'],
					'menu-item-type'      => 'custom',
					'menu-item-status'    => 'publish',
					'menu-item-parent-id' => $parent_id,
					'menu-item-position'  => $pos,
				] );
			}
		}
		echo "  => Da dung lai menu.\n";
	}
}

if ( $APPLY ) {
	flush_rewrite_rules();
	if ( class_exists( '\Elementor\Plugin' ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
}

echo "\n=================================================================\n";
if ( $APPLY ) {
	echo " XONG. Da doi ten trang, dat trang chu va dung lai menu header.\n";
	echo " Mo lai site va bam Ctrl+F5.\n";
	echo " Neu link bao 404: vao Settings > Permalinks, chon \"Post name\", bam Save.\n";
} else {
	echo " Day moi la BAN XEM TRUOC – chua thay doi gi.\n";
	echo " De ap dung that, mo: vp_rename_menu.php?apply=1\n";
}
echo "=================================================================\n";
