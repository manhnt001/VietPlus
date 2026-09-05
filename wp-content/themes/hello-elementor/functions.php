<?php
/**
 * Theme functions and definitions
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

define( 'HELLO_ELEMENTOR_VERSION', '3.5.1' );
define( 'EHP_THEME_SLUG', 'hello-elementor' );

define( 'HELLO_THEME_PATH', get_template_directory() );
define( 'HELLO_THEME_URL', get_template_directory_uri() );
define( 'HELLO_THEME_ASSETS_PATH', HELLO_THEME_PATH . '/assets/' );
define( 'HELLO_THEME_ASSETS_URL', HELLO_THEME_URL . '/assets/' );
define( 'HELLO_THEME_SCRIPTS_PATH', HELLO_THEME_ASSETS_PATH . 'js/' );
define( 'HELLO_THEME_SCRIPTS_URL', HELLO_THEME_ASSETS_URL . 'js/' );
define( 'HELLO_THEME_STYLE_PATH', HELLO_THEME_ASSETS_PATH . 'css/' );
define( 'HELLO_THEME_STYLE_URL', HELLO_THEME_ASSETS_URL . 'css/' );
define( 'HELLO_THEME_IMAGES_PATH', HELLO_THEME_ASSETS_PATH . 'images/' );
define( 'HELLO_THEME_IMAGES_URL', HELLO_THEME_ASSETS_URL . 'images/' );

if ( ! isset( $content_width ) ) {
	$content_width = 800; // Pixels.
}

if ( ! function_exists( 'hello_elementor_setup' ) ) {
	/**
	 * Set up theme support.
	 *
	 * @return void
	 */
	function hello_elementor_setup() {
		if ( is_admin() ) {
			hello_maybe_update_theme_version_in_db();
		}

		if ( apply_filters( 'hello_elementor_register_menus', true ) ) {
			register_nav_menus( [ 'menu-1' => esc_html__( 'Header', 'hello-elementor' ) ] );
			register_nav_menus( [ 'menu-2' => esc_html__( 'Footer', 'hello-elementor' ) ] );
		}

		if ( apply_filters( 'hello_elementor_post_type_support', true ) ) {
			add_post_type_support( 'page', 'excerpt' );
		}

		if ( apply_filters( 'hello_elementor_add_theme_support', true ) ) {
			add_theme_support( 'post-thumbnails' );
			add_theme_support( 'automatic-feed-links' );
			add_theme_support( 'title-tag' );
			add_theme_support(
				'html5',
				[
					'search-form',
					'comment-form',
					'comment-list',
					'gallery',
					'caption',
					'script',
					'style',
					'navigation-widgets',
				]
			);
			add_theme_support(
				'custom-logo',
				[
					'height'      => 100,
					'width'       => 350,
					'flex-height' => true,
					'flex-width'  => true,
				]
			);
			add_theme_support( 'align-wide' );
			add_theme_support( 'responsive-embeds' );

			/*
			 * Editor Styles
			 */
			add_theme_support( 'editor-styles' );
			add_editor_style( 'assets/css/editor-styles.css' );

			/*
			 * WooCommerce.
			 */
			if ( apply_filters( 'hello_elementor_add_woocommerce_support', true ) ) {
				// WooCommerce in general.
				add_theme_support( 'woocommerce' );
				// Enabling WooCommerce product gallery features (are off by default since WC 3.0.0).
				// zoom.
				add_theme_support( 'wc-product-gallery-zoom' );
				// lightbox.
				add_theme_support( 'wc-product-gallery-lightbox' );
				// swipe.
				add_theme_support( 'wc-product-gallery-slider' );
			}
		}
	}
}
add_action( 'after_setup_theme', 'hello_elementor_setup' );

function hello_maybe_update_theme_version_in_db() {
	$theme_version_option_name = 'hello_theme_version';
	// The theme version saved in the database.
	$hello_theme_db_version = get_option( $theme_version_option_name );

	// If the 'hello_theme_version' option does not exist in the DB, or the version needs to be updated, do the update.
	if ( ! $hello_theme_db_version || version_compare( $hello_theme_db_version, HELLO_ELEMENTOR_VERSION, '<' ) ) {
		update_option( $theme_version_option_name, HELLO_ELEMENTOR_VERSION );
	}
}

if ( ! function_exists( 'hello_elementor_display_header_footer' ) ) {
	/**
	 * Check whether to display header footer.
	 *
	 * @return bool
	 */
	function hello_elementor_display_header_footer() {
		$hello_elementor_header_footer = true;

		return apply_filters( 'hello_elementor_header_footer', $hello_elementor_header_footer );
	}
}

if ( ! function_exists( 'hello_elementor_scripts_styles' ) ) {
	/**
	 * Theme Scripts & Styles.
	 *
	 * @return void
	 */
	function hello_elementor_scripts_styles() {
		if ( apply_filters( 'hello_elementor_enqueue_style', true ) ) {
			wp_enqueue_style(
				'hello-elementor',
				HELLO_THEME_STYLE_URL . 'reset.css',
				[],
				HELLO_ELEMENTOR_VERSION
			);
		}

		if ( apply_filters( 'hello_elementor_enqueue_theme_style', true ) ) {
			wp_enqueue_style(
				'hello-elementor-theme-style',
				HELLO_THEME_STYLE_URL . 'theme.css',
				[],
				HELLO_ELEMENTOR_VERSION
			);
		}

		if ( hello_elementor_display_header_footer() ) {
			wp_enqueue_style(
				'hello-elementor-header-footer',
				HELLO_THEME_STYLE_URL . 'header-footer.css',
				[],
				HELLO_ELEMENTOR_VERSION
			);
		}
	}
}
add_action( 'wp_enqueue_scripts', 'hello_elementor_scripts_styles' );

if ( ! function_exists( 'hello_elementor_register_elementor_locations' ) ) {
	/**
	 * Register Elementor Locations.
	 *
	 * @param ElementorPro\Modules\ThemeBuilder\Classes\Locations_Manager $elementor_theme_manager theme manager.
	 *
	 * @return void
	 */
	function hello_elementor_register_elementor_locations( $elementor_theme_manager ) {
		if ( apply_filters( 'hello_elementor_register_elementor_locations', true ) ) {
			$elementor_theme_manager->register_all_core_location();
		}
	}
}
add_action( 'elementor/theme/register_locations', 'hello_elementor_register_elementor_locations' );

if ( ! function_exists( 'hello_elementor_content_width' ) ) {
	/**
	 * Set default content width.
	 *
	 * @return void
	 */
	function hello_elementor_content_width() {
		$GLOBALS['content_width'] = apply_filters( 'hello_elementor_content_width', 800 );
	}
}
add_action( 'after_setup_theme', 'hello_elementor_content_width', 0 );

if ( ! function_exists( 'hello_elementor_add_description_meta_tag' ) ) {
	/**
	 * Add description meta tag with excerpt text.
	 *
	 * @return void
	 */
	function hello_elementor_add_description_meta_tag() {
		if ( ! apply_filters( 'hello_elementor_description_meta_tag', true ) ) {
			return;
		}

		if ( ! is_singular() ) {
			return;
		}

		$post = get_queried_object();
		if ( empty( $post->post_excerpt ) ) {
			return;
		}

		echo '<meta name="description" content="' . esc_attr( wp_strip_all_tags( $post->post_excerpt ) ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'hello_elementor_add_description_meta_tag' );

// Settings page
require get_template_directory() . '/includes/settings-functions.php';

// Header & footer styling option, inside Elementor
require get_template_directory() . '/includes/elementor-functions.php';

if ( ! function_exists( 'hello_elementor_customizer' ) ) {
	// Customizer controls
	function hello_elementor_customizer() {
		if ( ! is_customize_preview() ) {
			return;
		}

		if ( ! hello_elementor_display_header_footer() ) {
			return;
		}

		require get_template_directory() . '/includes/customizer-functions.php';
	}
}
add_action( 'init', 'hello_elementor_customizer' );

if ( ! function_exists( 'hello_elementor_check_hide_title' ) ) {
	/**
	 * Check whether to display the page title.
	 *
	 * @param bool $val default value.
	 *
	 * @return bool
	 */
	function hello_elementor_check_hide_title( $val ) {
		if ( defined( 'ELEMENTOR_VERSION' ) ) {
			$current_doc = Elementor\Plugin::instance()->documents->get( get_the_ID() );
			if ( $current_doc && 'yes' === $current_doc->get_settings( 'hide_title' ) ) {
				$val = false;
			}
		}
		return $val;
	}
}
add_filter( 'hello_elementor_page_title', 'hello_elementor_check_hide_title' );

/**
 * BC:
 * In v2.7.0 the theme removed the `hello_elementor_body_open()` from `header.php` replacing it with `wp_body_open()`.
 * The following code prevents fatal errors in child themes that still use this function.
 */
if ( ! function_exists( 'hello_elementor_body_open' ) ) {
	function hello_elementor_body_open() {
		wp_body_open();
	}
}

require HELLO_THEME_PATH . '/theme.php';

HelloTheme\Theme::instance();

/* product description */
add_action('woocommerce_after_shop_loop_item_title', 'maia_product_description', 11);

function maia_product_description() {
    global $product;

    if (!$product) {
        return;
    }

    $description = $product->get_description();

    if (empty($description)) {
        return;
    }

    echo '<div class="maia-product-description">';
    echo wp_kses_post($description);
    echo '</div>';
}
/* end product description */

/* add button */
add_filter( 'woocommerce_product_add_to_cart_text', function( $text ) {
    return 'Explore Product →';
} );

add_filter( 'woocommerce_loop_add_to_cart_link', function( $html ) {
    return str_replace( 'Read more', 'Explore Product →', $html );
}, 10 );

/* custom pagination list product */
add_filter('woocommerce_pagination_args', function ($args) {
    $args['end_size'] = 1;
    $args['mid_size'] = 0;
    return $args;
});
/* end pagination */

/* custom css for single post headings */
add_action('wp_head', function() {
    echo '<style>
        .elementor-widget-theme-post-content h1, .elementor-widget-theme-post-content h1 * { font-size: 32px !important; line-height: 1.3 !important; margin-bottom: 20px !important; }
        .elementor-widget-theme-post-content h2, .elementor-widget-theme-post-content h2 * { font-size: 26px !important; line-height: 1.35 !important; margin-top: 30px !important; margin-bottom: 15px !important; }
        .elementor-widget-theme-post-content h3, .elementor-widget-theme-post-content h3 * { font-size: 22px !important; line-height: 1.4 !important; margin-top: 25px !important; margin-bottom: 12px !important; }
        .elementor-widget-theme-post-content h4, .elementor-widget-theme-post-content h4 * { font-size: 18px !important; line-height: 1.4 !important; margin-top: 20px !important; margin-bottom: 10px !important; }
        
        /* Blog Archive Custom Styles */
        .elementor-posts-container .elementor-post__card {
            border-radius: 12px;
            border: none;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            background: #fff;
            overflow: hidden;
        }
        .elementor-posts-container .elementor-post__card:hover {
            box-shadow: 0 10px 25px rgba(0,0,0,0.12);
        }
        .elementor-posts-container .elementor-post__title a {
            color: #333333;
            transition: color 0.3s ease;
            font-weight: 700;
        }
        .elementor-posts-container .elementor-post__title a:hover {
            color: #F09218;
        }
        .elementor-posts-container .elementor-post__read-more {
            color: #F09218;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 1px;
            display: inline-block;
            margin-top: 10px;
        }
        .elementor-posts-container .elementor-post__meta-data {
            color: #888;
            font-size: 13px;
            margin-bottom: 10px;
        }
        .elementor-posts-container .elementor-post__excerpt {
            color: #555;
            margin-bottom: 15px;
            line-height: 1.6;
        }
        
        /* Fix Elementor Swiper Loop Clone AOS Issue */
        .swiper-slide-duplicate [data-aos], 
        .swiper-slide-duplicate.swiper-slide [data-aos] {
            opacity: 1 !important;
            transform: none !important;
            visibility: visible !important;
        }
    </style>';
}, 999);

/* fix lỗi slide bản sao bị dính aos */
add_action('wp_footer', function () {
    ?>
    <script>
    jQuery(window).on('elementor/frontend/init', function () {

        elementorFrontend.hooks.addAction(
            'frontend/element_ready/loop-carousel.default',
            function ($scope) {

                setTimeout(function () {

                    $scope.find('.swiper').each(function () {

                        if (this.swiper) {
                            var swiperInstance = this.swiper;

                            var fixClonedSlides = function() {
                                // Tìm tất cả các slide bản sao
                                $scope.find('.swiper-slide-duplicate').each(function() {
                                    var $clone = jQuery(this);
                                    
                                    // Gỡ bỏ hoàn toàn AOS animation trên các slide copy 
                                    // để tránh việc AOS set opacity: 0 làm ẩn phần tử
                                    $clone.find('[data-aos]').removeAttr('data-aos').removeClass('aos-init aos-animate');
                                    
                                    // Gỡ lazy load nếu có
                                    $clone.find('img').each(function() {
                                        var realSrc = jQuery(this).attr('data-src') || jQuery(this).attr('data-lazy-src');
                                        if (realSrc) {
                                            jQuery(this).attr('src', realSrc);
                                        }
                                        jQuery(this).removeAttr('loading').removeClass('lazyload lazyloaded');
                                    });
                                });
                            };

                            // Chạy hàm sửa lỗi
                            fixClonedSlides();

                            // Lắng nghe sự kiện để cập nhật liên tục mỗi khi cuộn
                            swiperInstance.on('slideChangeTransitionEnd', function() {
                                fixClonedSlides();
                            });
                            
                            swiperInstance.on('loopFix', function() {
                                fixClonedSlides();
                            });

                            // Cập nhật lại Carousel
                            swiperInstance.update();
                        }

                    });

                }, 500); 

            }
        );

    });
    </script>
    <?php
});

