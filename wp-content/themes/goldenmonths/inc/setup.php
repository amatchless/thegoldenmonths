<?php
/**
 * Theme supports, menus and assets.
 *
 * @package goldenmonths
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	function () {
		load_theme_textdomain( 'goldenmonths', GM_DIR . '/languages' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'editor-styles' );
		add_theme_support( 'custom-logo', array( 'height' => 80, 'width' => 320, 'flex-width' => true, 'flex-height' => true ) );
		add_theme_support( 'woocommerce', array( 'thumbnail_image_width' => 600, 'single_image_width' => 1000 ) );
		add_theme_support( 'wc-product-gallery-lightbox' );
		remove_theme_support( 'core-block-patterns' );

		add_theme_support(
			'editor-color-palette',
			array(
				array( 'name' => 'Page', 'slug' => 'page', 'color' => '#FDF6F3' ),
				array( 'name' => 'Blush', 'slug' => 'blush', 'color' => '#F6DFDF' ),
				array( 'name' => 'Cocoa', 'slug' => 'cocoa', 'color' => '#4B3030' ),
				array( 'name' => 'Cocoa soft', 'slug' => 'cocoa-soft', 'color' => '#6E5050' ),
				array( 'name' => 'Gold', 'slug' => 'gold', 'color' => '#C9A04E' ),
				array( 'name' => 'Gold ink', 'slug' => 'gold-ink', 'color' => '#7F6020' ),
			)
		);
		add_theme_support( 'disable-custom-colors' );
		add_theme_support( 'disable-custom-font-sizes' );

		register_nav_menus(
			array(
				'primary'     => __( 'Main menu (header)', 'goldenmonths' ),
				'footer_shop' => __( 'Footer column 1', 'goldenmonths' ),
				'footer_help' => __( 'Footer column 2', 'goldenmonths' ),
				'policies'    => __( 'Policy pages (side menu on policy pages)', 'goldenmonths' ),
			)
		);

		add_image_size( 'gm-card', 600, 750, true );
		add_image_size( 'gm-card-sm', 320, 400, true ); // Smaller copy for card srcset on phones.
		add_image_size( 'gm-wide', 1400, 0, false );
	}
);

/**
 * Fonts: Cormorant Garamond for headings (matches the printed booklet), Figtree for text.
 * Served from the theme (assets/fonts) so pages don't wait on Google's servers.
 */
function gm_fonts_url() {
	return GM_URI . '/assets/css/fonts.css?ver=' . gm_asset_version( 'assets/css/fonts.css' );
}

// Start downloading the fonts used above the fold straight away.
add_action(
	'wp_head',
	function () {
		foreach ( array( 'figtree-latin', 'cormorant-garamond-latin', 'playfair-display-latin' ) as $f ) {
			echo '<link rel="preload" href="' . esc_url( GM_URI . '/assets/fonts/' . $f . '.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
		}
	},
	1
);

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'gm-fonts', gm_fonts_url(), array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
		wp_enqueue_style( 'gm-site', GM_URI . '/assets/css/site.css', array(), gm_asset_version( 'assets/css/site.css' ) );
		if ( class_exists( 'WooCommerce' ) ) {
			wp_enqueue_style( 'gm-shop', GM_URI . '/assets/css/shop.css', array( 'gm-site' ), gm_asset_version( 'assets/css/shop.css' ) );
		}
		wp_enqueue_script( 'gm-site', GM_URI . '/assets/js/site.js', array(), gm_asset_version( 'assets/js/site.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
		wp_localize_script(
			'gm-site',
			'gmSite',
			array(
				'ajax'      => admin_url( 'admin-ajax.php' ),
				'nonce'     => wp_create_nonce( 'gm_site' ),
				'currency'  => function_exists( 'get_woocommerce_currency' ) ? get_woocommerce_currency() : 'INR',
				'currencySymbol' => function_exists( 'get_woocommerce_currency_symbol' ) ? html_entity_decode( get_woocommerce_currency_symbol() ) : '₹',
				'loggedIn'  => is_user_logged_in(),
				'loginUrl'  => function_exists( 'gm_wishlist_login_url' ) ? gm_wishlist_login_url() : '',
				'cartUrl'   => function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '',
				'pincode'   => array(
					'ok'      => gm_opt( 'pincode_ok' ),
					'bad'     => gm_opt( 'pincode_bad' ),
					'blocked' => gm_lines( gm_opt( 'pincode_blocked' ) ),
					'no'      => gm_opt( 'pincode_no' ),
					'wait'    => __( 'Checking…', 'goldenmonths' ),
				),
				'i18n'      => array(
					'added'      => __( 'Added to your bag', 'goldenmonths' ),
					'wishlist'   => __( 'Wishlist', 'goldenmonths' ),
					'resend'     => __( 'Send again', 'goldenmonths' ),
					'wishAdd'    => __( 'Add to wishlist', 'goldenmonths' ),
					'wishRemove' => __( 'Remove from wishlist', 'goldenmonths' ),
				),
			)
		);
		if ( is_singular() && comments_open() && get_option( 'thread_comments' ) && ! is_singular( 'product' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
	}
);

/**
 * Cache-busting version from file modification time.
 *
 * @param string $rel Path relative to the theme.
 * @return string
 */
function gm_asset_version( $rel ) {
	$file = GM_DIR . '/' . $rel;
	return file_exists( $file ) ? GM_VERSION . '.' . filemtime( $file ) : GM_VERSION;
}

// The block editor shows the real front-end styles so section previews match the site.
add_action(
	'enqueue_block_assets',
	function () {
		if ( ! is_admin() ) {
			return;
		}
		wp_enqueue_style( 'gm-fonts', gm_fonts_url(), array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
		wp_enqueue_style( 'gm-site', GM_URI . '/assets/css/site.css', array(), gm_asset_version( 'assets/css/site.css' ) );
		if ( class_exists( 'WooCommerce' ) ) {
			wp_enqueue_style( 'gm-shop', GM_URI . '/assets/css/shop.css', array( 'gm-site' ), gm_asset_version( 'assets/css/shop.css' ) );
		}
	}
);

// Trim what a shop does not need.
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );

// Speed: jQuery Migrate only helps very old plugins; nothing here needs it.
add_action(
	'wp_default_scripts',
	function ( $scripts ) {
		if ( ! is_admin() && isset( $scripts->registered['jquery'] ) ) {
			$scripts->registered['jquery']->deps = array_diff( $scripts->registered['jquery']->deps, array( 'jquery-migrate' ) );
		}
	}
);

// Speed: WooCommerce's own stylesheets are only needed on shop pages. The theme
// styles product cards everywhere else itself.
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( ! function_exists( 'is_woocommerce' ) ) {
			return;
		}
		if ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() ) {
			return;
		}
		foreach ( array( 'woocommerce-general', 'woocommerce-layout', 'woocommerce-smallscreen', 'wc-blocks-style' ) as $h ) {
			wp_dequeue_style( $h );
		}
	},
	99
);

add_filter(
	'body_class',
	function ( $classes ) {
		if ( is_page() && has_blocks() ) {
			$classes[] = 'has-sections';
		}
		return $classes;
	}
);

// Guides are blog posts: label them that way in the admin menu.
add_action(
	'admin_menu',
	function () {
		global $menu, $submenu;
		foreach ( (array) $menu as $i => $item ) {
			if ( isset( $item[2] ) && 'edit.php' === $item[2] ) {
				$menu[ $i ][0] = __( 'Guides', 'goldenmonths' ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
			}
		}
	}
);

/**
 * Menu fallback so the header is never empty before menus are set up.
 */
function gm_menu_fallback() {
	echo '<a class="navlink" href="' . esc_url( admin_url( 'nav-menus.php' ) ) . '">' . esc_html__( 'Set up the menu', 'goldenmonths' ) . '</a>';
}

/**
 * Print a menu as plain links (no ul), as the design uses.
 *
 * @param string $location Menu location.
 * @param string $class    Link class.
 */
function gm_menu_links( $location, $class = '' ) {
	$locations = get_nav_menu_locations();
	if ( empty( $locations[ $location ] ) ) {
		return false;
	}
	$items = wp_get_nav_menu_items( $locations[ $location ] );
	if ( ! $items ) {
		return false;
	}
	_wp_menu_item_classes_by_context( $items );
	foreach ( $items as $item ) {
		if ( $item->menu_item_parent ) {
			continue;
		}
		$current = in_array( 'current-menu-item', (array) $item->classes, true ) || in_array( 'current-menu-parent', (array) $item->classes, true );
		printf(
			'<a class="%1$s%2$s" href="%3$s"%4$s>%5$s</a>',
			esc_attr( $class ),
			$current ? ' on' : '',
			esc_url( $item->url ),
			$current ? ' aria-current="page"' : '',
			esc_html( $item->title )
		);
	}
	return true;
}

// While the site is hidden from search engines (Settings > Reading), also send a
// noindex header, so it holds even if an SEO plugin changes the robots meta tag.
add_action(
	'send_headers',
	function () {
		if ( '0' === (string) get_option( 'blog_public' ) && ! headers_sent() ) {
			header( 'X-Robots-Tag: noindex, nofollow', true );
		}
	}
);
