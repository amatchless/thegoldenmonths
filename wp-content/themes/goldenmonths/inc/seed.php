<?php
/**
 * One-click starter content: Appearance > Golden Months setup (or `wp gm setup`).
 * Creates the designed pages as editable sections, menus, product categories,
 * the 8 products with photos, a sample guide, and sensible WooCommerce settings.
 * It never overwrites a page, product or menu that already exists.
 *
 * @package goldenmonths
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'admin_menu',
	function () {
		add_theme_page( __( 'Golden Months setup', 'goldenmonths' ), __( 'Golden Months setup', 'goldenmonths' ), 'manage_options', 'gm-setup', 'gm_setup_screen' );
	}
);

/**
 * Admin screen.
 */
function gm_setup_screen() {
	$log = null;
	if ( isset( $_POST['gm_run_setup'] ) && check_admin_referer( 'gm_setup' ) ) {
		$log = gm_run_setup();
	}
	echo '<div class="wrap"><h1>' . esc_html__( 'Golden Months setup', 'goldenmonths' ) . '</h1>';
	echo '<p>' . esc_html__( 'Creates the pages from the approved design (each made of editable sections), the menus, product categories and the 8 products with their photos. Anything that already exists is left alone, so it is safe to run again.', 'goldenmonths' ) . '</p>';
	if ( $log ) {
		echo '<div class="notice notice-success"><ul>';
		foreach ( $log as $line ) {
			echo '<li>' . esc_html( $line ) . '</li>';
		}
		echo '</ul></div>';
	}
	echo '<form method="post">';
	wp_nonce_field( 'gm_setup' );
	submit_button( __( 'Create starter content', 'goldenmonths' ), 'primary', 'gm_run_setup' );
	echo '</form>';
	echo '<h2>' . esc_html__( 'Where to edit what', 'goldenmonths' ) . '</h2><ul style="list-style:disc;padding-left:20px">';
	echo '<li>' . esc_html__( 'Page sections (text, photos, buttons, order): Pages > edit a page. Click a section to change its fields in the right-hand panel; use + to add a section from "The Golden Months sections".', 'goldenmonths' ) . '</li>';
	echo '<li>' . esc_html__( 'Announcement bar, header, footer, contact details, product-page reassurance, gift option and Google Tag Manager: Appearance > Customize > The Golden Months.', 'goldenmonths' ) . '</li>';
	echo '<li>' . esc_html__( 'Menus: Appearance > Menus (Main menu, Footer column 1 and 2, Policy pages).', 'goldenmonths' ) . '</li>';
	echo '<li>' . esc_html__( 'Product pages: Products > edit a product > "Product page sections" box.', 'goldenmonths' ) . '</li>';
	echo '<li>' . esc_html__( 'Form sign-ups and messages: Leads.', 'goldenmonths' ) . '</li>';
	echo '</ul></div>';
}

/**
 * Serialize a section block.
 *
 * @param string $name  Section slug.
 * @param array  $attrs Attributes that differ from the defaults.
 * @return string
 */
function gm_seed_block( $name, $attrs = array() ) {
	return serialize_block(
		array(
			'blockName'    => 'gm/' . $name,
			'attrs'        => $attrs,
			'innerBlocks'  => array(),
			'innerHTML'    => '',
			'innerContent' => array(),
		)
	) . "\n\n";
}

/**
 * Default value of a block field (to change one row of a repeater).
 *
 * @param string $block Block slug.
 * @param string $field Field key.
 * @return mixed
 */
function gm_seed_default( $block, $field ) {
	return gm_block_definitions()[ $block ]['fields'][ $field ]['default'];
}

/**
 * Core blocks from simple markup (for policy pages and the sample guide).
 *
 * @param array $parts List of array( type, text ).
 * @return string
 */
function gm_seed_core( $parts ) {
	$out = '';
	foreach ( $parts as $p ) {
		list( $type, $text ) = $p;
		switch ( $type ) {
			case 'h2':
				$id   = sanitize_title( $text );
				$out .= '<!-- wp:heading {"anchor":"' . esc_attr( $id ) . '"} --><h2 class="wp-block-heading" id="' . esc_attr( $id ) . '">' . $text . '</h2><!-- /wp:heading -->' . "\n\n";
				break;
			case 'ul':
			case 'ol':
				$items = '';
				foreach ( $text as $li ) {
					$items .= '<!-- wp:list-item --><li>' . $li . '</li><!-- /wp:list-item -->';
				}
				$attrs = 'ol' === $type ? ' {"ordered":true}' : '';
				$out  .= '<!-- wp:list' . $attrs . ' --><' . $type . ' class="wp-block-list">' . $items . '</' . $type . '><!-- /wp:list -->' . "\n\n";
				break;
			case 'note':
				$out .= '<!-- wp:paragraph {"className":"small"} --><p class="small">' . $text . '</p><!-- /wp:paragraph -->' . "\n\n";
				break;
			case 'raw':
				$out .= $text . "\n\n";
				break;
			default:
				$out .= '<!-- wp:paragraph --><p>' . $text . '</p><!-- /wp:paragraph -->' . "\n\n";
		}
	}
	return $out;
}

/**
 * Create a page unless one with this slug exists.
 *
 * @param string $slug     Slug.
 * @param string $title    Title.
 * @param string $content  Content.
 * @param array  $log      Log.
 * @param array  $extra    Extra post fields / meta (template).
 * @return int Page id.
 */
function gm_seed_page( $slug, $title, $content, &$log, $extra = array() ) {
	$existing = get_page_by_path( $slug );
	if ( $existing ) {
		$log[] = sprintf( 'Kept existing page: %s', $title );
		return $existing->ID;
	}
	$id = wp_insert_post(
		array_merge(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_name'    => $slug,
				'post_title'   => $title,
				'post_content' => wp_slash( $content ),
			),
			array_diff_key( $extra, array( 'template' => 1 ) )
		)
	);
	if ( ! empty( $extra['template'] ) ) {
		update_post_meta( $id, '_wp_page_template', $extra['template'] );
	}
	$log[] = sprintf( 'Created page: %s', $title );
	return $id;
}

/**
 * Copy a theme image into the media library once.
 *
 * @param string $file File name in assets/img.
 * @param string $alt  Alt text.
 * @return int Attachment id.
 */
function gm_seed_media( $file, $alt = '' ) {
	$map = (array) get_option( 'gm_seed_media', array() );
	if ( ! empty( $map[ $file ] ) && get_post( $map[ $file ] ) ) {
		return (int) $map[ $file ];
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$src = GM_DIR . '/assets/img/' . $file;
	if ( ! file_exists( $src ) ) {
		return 0;
	}
	$tmp = wp_tempnam( $file );
	copy( $src, $tmp );
	$id = media_handle_sideload( array( 'name' => $file, 'tmp_name' => $tmp ), 0 );
	if ( is_wp_error( $id ) ) {
		wp_delete_file( $tmp );
		return 0;
	}
	if ( $alt ) {
		update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	}
	$map[ $file ] = $id;
	update_option( 'gm_seed_media', $map, false );
	return (int) $id;
}

/**
 * Menu with links, unless it exists.
 *
 * @param string $name     Menu name.
 * @param string $location Location.
 * @param array  $links    List of array( title, url ).
 * @param array  $log      Log.
 */
function gm_seed_menu( $name, $location, $links, &$log ) {
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	if ( ! empty( $locations[ $location ] ) && wp_get_nav_menu_object( $locations[ $location ] ) ) {
		$log[] = sprintf( 'Kept existing menu: %s', $name );
		return;
	}
	$menu = wp_get_nav_menu_object( $name );
	$id   = $menu ? $menu->term_id : wp_create_nav_menu( $name );
	if ( ! $menu ) {
		foreach ( $links as $l ) {
			wp_update_nav_menu_item(
				$id,
				0,
				array(
					'menu-item-title'  => $l[0],
					'menu-item-url'    => $l[1],
					'menu-item-status' => 'publish',
					'menu-item-type'   => 'custom',
				)
			);
		}
	}
	$locations[ $location ] = $id;
	set_theme_mod( 'nav_menu_locations', $locations );
	$log[] = sprintf( 'Created menu: %s', $name );
}

/**
 * Run the whole setup.
 *
 * @return string[] Log lines.
 */
function gm_run_setup() {
	$log = array();
	if ( function_exists( 'set_time_limit' ) ) {
		set_time_limit( 300 ); // phpcs:ignore Squiz.PHP.DiscouragedFunctions.Discouraged
	}

	// Permalinks: plain words in URLs.
	if ( ! get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
		$log[] = 'Set permalinks to post name';
	}

	$ids  = array();
	$shop = class_exists( 'WooCommerce' );

	if ( $shop ) {
		// WooCommerce basics for India.
		update_option( 'woocommerce_currency', 'INR' );
		update_option( 'woocommerce_price_num_decimals', 0 );
		update_option( 'woocommerce_currency_pos', 'left' );
		update_option( 'woocommerce_price_thousand_sep', ',' );
		update_option( 'woocommerce_default_country', get_option( 'woocommerce_default_country' ) ? get_option( 'woocommerce_default_country' ) : 'IN:DL' );
		update_option( 'woocommerce_allowed_countries', 'specific' );
		update_option( 'woocommerce_specific_allowed_countries', array( 'IN' ) );
		update_option( 'woocommerce_ship_to_countries', '' );
		update_option( 'woocommerce_enable_ajax_add_to_cart', 'yes' );
		update_option( 'woocommerce_cart_redirect_after_add', 'no' );
		update_option( 'woocommerce_enable_guest_checkout', 'yes' );
		update_option( 'woocommerce_enable_checkout_login_reminder', 'yes' );
		update_option( 'woocommerce_enable_signup_and_login_from_checkout', 'yes' );
		update_option( 'woocommerce_enable_myaccount_registration', 'yes' );
		update_option( 'woocommerce_registration_generate_password', 'yes' );
		update_option( 'woocommerce_enable_reviews', 'yes' );
		update_option( 'woocommerce_review_rating_verification_label', 'yes' );
		update_option( 'woocommerce_enable_review_rating', 'yes' );
		update_option( 'woocommerce_review_rating_required', 'yes' );
		$log[] = 'WooCommerce set to Indian rupees, India-only shipping, guest checkout and add to bag without leaving the page';

		// Categories.
		$data = json_decode( file_get_contents( GM_DIR . '/inc/seed/products.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		$cats = array();
		foreach ( $data['categories'] as $c ) {
			$term = get_term_by( 'slug', $c['slug'], 'product_cat' );
			if ( ! $term ) {
				$res  = wp_insert_term( $c['name'], 'product_cat', array( 'slug' => $c['slug'], 'description' => $c['desc'] ) );
				$tid  = is_wp_error( $res ) ? 0 : $res['term_id'];
				$log[] = 'Created category: ' . $c['name'];
			} else {
				$tid = $term->term_id;
			}
			if ( $tid ) {
				update_term_meta( $tid, 'order', $c['order'] );
				$cats[ $c['slug'] ] = $tid;
			}
		}

		// Products.
		foreach ( $data['products'] as $p ) {
			$existing = get_page_by_path( $p['slug'], OBJECT, 'product' );
			if ( $existing ) {
				$ids[ $p['key'] ] = $existing->ID;
				continue;
			}
			$product = new WC_Product_Simple();
			$product->set_name( $p['name'] );
			$product->set_slug( $p['slug'] );
			$product->set_status( 'publish' );
			$product->set_regular_price( (string) $p['mrp'] );
			if ( $p['price'] < $p['mrp'] ) {
				$product->set_sale_price( (string) $p['price'] );
			}
			$product->set_short_description( $p['short'] );
			$product->set_description( $p['desc'] );
			$product->set_category_ids( array_values( array_intersect_key( $cats, array_flip( $p['cats'] ) ) ) );
			$product->set_featured( ! empty( $p['featured'] ) );
			$product->set_manage_stock( false );
			$product->set_stock_status( 'instock' );
			$product->set_reviews_allowed( true );
			$images = array();
			foreach ( $p['images'] as $file ) {
				$mid = gm_seed_media( $file, $p['name'] );
				if ( $mid ) {
					$images[] = $mid;
				}
			}
			if ( $images ) {
				$product->set_image_id( array_shift( $images ) );
				$product->set_gallery_image_ids( $images );
			}
			$pid = $product->save();
			update_post_meta( $pid, 'total_sales', (int) $p['sales'] );
			foreach ( $p['meta'] as $k => $v ) {
				if ( '_gm_detail_image' === $k ) {
					$v = gm_seed_media( $v, $p['name'] );
				}
				update_post_meta( $pid, $k, $v );
			}
			$ids[ $p['key'] ] = $pid;
			$log[]            = 'Created product: ' . $p['name'];
		}
		// Kit switcher and upsells.
		if ( isset( $ids['basic'], $ids['premium'] ) ) {
			foreach ( array( 'basic', 'premium' ) as $k ) {
				if ( ! get_post_meta( $ids[ $k ], '_gm_choices', true ) ) {
					update_post_meta( $ids[ $k ], '_gm_choices', array( $ids['basic'], $ids['premium'] ) );
				}
			}
			$basic = wc_get_product( $ids['basic'] );
			if ( $basic && ! $basic->get_upsell_ids() ) {
				$basic->set_upsell_ids( array_values( array_filter( array( $ids['heat'] ?? 0, $ids['tea'] ?? 0, $ids['belt'] ?? 0, $ids['sitz'] ?? 0 ) ) ) );
				$basic->set_cross_sell_ids( array_values( array_filter( array( $ids['heat'] ?? 0, $ids['tea'] ?? 0, $ids['belt'] ?? 0, $ids['sitz'] ?? 0 ) ) ) );
				$basic->save();
			}
		}
	}

	$basic_url = isset( $ids['basic'] ) ? wp_make_link_relative( get_permalink( $ids['basic'] ) ) : '/product-category/recovery-kits/';

	// Kits with real products attached.
	$kits = gm_seed_default( 'kits', 'items' );
	if ( isset( $ids['basic'], $ids['premium'] ) ) {
		$kits[0]['product'] = $ids['basic'];
		$kits[1]['product'] = $ids['premium'];
	}

	// Pages.
	$home = gm_seed_page(
		'home',
		'Home',
		gm_seed_block( 'hero', array( 'card_product' => $ids['basic'] ?? 0 ) )
		. gm_seed_block( 'need-grid' )
		. gm_seed_block( 'kits', array( 'items' => $kits ) )
		. gm_seed_block( 'timeline' )
		. gm_seed_block( 'products' )
		. gm_seed_block( 'reels' )
		. gm_seed_block( 'founder' )
		. gm_seed_block( 'reviews' )
		. gm_seed_block( 'cta-pair' )
		. gm_seed_block( 'guides' ),
		$log
	);
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $home );

	if ( $shop ) {
		$shop_content = gm_seed_block( 'shop-by-need' )
			. gm_seed_block( 'banner', array( 'style' => 'blush', 'heading' => 'Bleeding and pads', 'text' => 'Maternity pads and disposable panties come in every kit. We don’t sell them on their own yet.', 'whatsapp' => false, 'btn_label' => 'See what’s in the Basic Kit', 'btn_url' => $basic_url ) )
			. gm_seed_block( 'banner' );
		$shop_id = (int) wc_get_page_id( 'shop' );
		if ( $shop_id > 0 && get_post( $shop_id ) ) {
			if ( ! has_blocks( get_post_field( 'post_content', $shop_id ) ) ) {
				wp_update_post( array( 'ID' => $shop_id, 'post_title' => 'Shop by need', 'post_content' => wp_slash( $shop_content ) ) );
				$log[] = 'Filled the Shop page with the Shop by need sections';
			}
		} else {
			$shop_id = gm_seed_page( 'shop', 'Shop by need', $shop_content, $log );
			update_option( 'woocommerce_shop_page_id', $shop_id );
		}

		// Classic cart, checkout and account pages (styled by the theme).
		foreach ( array( 'cart' => '[woocommerce_cart]', 'checkout' => '[woocommerce_checkout]', 'myaccount' => '[woocommerce_my_account]' ) as $page => $code ) {
			$pid = (int) wc_get_page_id( $page );
			$content = '<!-- wp:shortcode -->' . $code . '<!-- /wp:shortcode -->';
			if ( $pid > 0 && get_post( $pid ) ) {
				if ( false === strpos( get_post_field( 'post_content', $pid ), $code ) ) {
					wp_update_post( array( 'ID' => $pid, 'post_content' => $content ) );
					$log[] = 'Switched the ' . $page . ' page to the theme-styled layout';
				}
			} else {
				$titles = array( 'cart' => 'Your bag', 'checkout' => 'Checkout', 'myaccount' => 'My account' );
				$slugs  = array( 'cart' => 'bag', 'checkout' => 'checkout', 'myaccount' => 'my-account' );
				$pid    = gm_seed_page( $slugs[ $page ], $titles[ $page ], $content, $log );
				update_option( 'woocommerce_' . $page . '_page_id', $pid );
			}
		}
		$cart_id = (int) wc_get_page_id( 'cart' );
		if ( 'Cart' === get_the_title( $cart_id ) ) {
			wp_update_post( array( 'ID' => $cart_id, 'post_title' => 'Your bag' ) );
		}
	}

	$kits_gift = $kits;
	foreach ( $kits_gift as $i => $k ) {
		$kits_gift[ $i ]['button'] = 'Send as a gift';
		$kits_gift[ $i ]['dark']   = false;
		$kits_gift[ $i ]['badge']  = '';
	}
	$kits_gift[0]['image'] = gm_def_img( 'kit-open.jpg', 'Basic Kit open with the gift note in the lid' );
	$kits_gift[0]['text']  = 'The 7 essentials for her hospital bag and home';

	gm_seed_page(
		'gift-a-mother',
		'Gift a mother',
		gm_seed_block( 'page-hero', array( 'eyebrow' => 'Gift a mother', 'heading' => 'The baby gets plenty of gifts. This one is for her.', 'text' => 'A recovery kit, gift-boxed with your note inside. For baby showers, hospital visits, or the week she gets home.', 'btn1_label' => 'Choose a gift kit', 'btn1_url' => '#kits', 'btn2_label' => 'How gifting works', 'btn2_url' => '#how', 'image' => gm_def_img( 'kit-gift-note.jpg', 'An open Golden Months kit with the note inside the lid' ), 'shape' => 'arch' ) )
		. gm_seed_block( 'steps' )
		. gm_seed_block( 'kits', array( 'eyebrow' => '', 'heading' => 'Two kits to choose from', 'text' => 'Both come in the blush and gold box with “You just did something Godly!” inside the lid.', 'align' => 'left', 'layout' => 'compact', 'items' => $kits_gift ) )
		. gm_seed_block( 'note-faq' ),
		$log
	);

	gm_seed_page(
		'our-story',
		'Our story',
		gm_seed_block( 'page-hero', array( 'eyebrow' => 'Our story', 'heading' => 'The mother needs the mothering', 'text' => 'The Golden Months started with one question Namita kept asking after her first baby: why does everyone prepare for the baby, and nobody prepares for the mother?', 'image' => gm_def_img( 'founder-namita.jpg', 'Namita, founder of The Golden Months, with her two children' ), 'shape' => 'leaf' ) )
		. gm_seed_block( 'story' )
		. gm_seed_block( 'values' )
		. gm_seed_block( 'image-cta' ),
		$log
	);

	gm_seed_page(
		'hospital-bag-list',
		'Hospital bag list',
		gm_seed_block( 'page-hero', array( 'eyebrow' => 'Free checklist', 'heading' => 'The hospital bag list, sorted', 'text' => 'What to pack for you, for baby, and the papers you’ll be asked for. Tick it off here, or get it on WhatsApp with a reminder before your due date.', 'form' => true, 'image' => gm_def_img( 'founder-mother.jpg', 'An expecting mother resting in bed, with care products on the bedside table' ), 'shape' => 'arch' ) )
		. gm_seed_block( 'checklist' )
		. gm_seed_block( 'image-cta', array( 'image' => gm_def_img( 'basic-kit.jpg', 'Basic Maternity Kit, open gift box' ), 'label' => 'Pack half the list in one go', 'heading' => 'The Basic Kit covers everything for you marked above', 'text' => '₹2,999 · free delivery · cash on delivery', 'btn_label' => 'Add the Basic Kit', 'btn_url' => $basic_url, 'product' => $ids['basic'] ?? 0 ) ),
		$log
	);

	gm_seed_page(
		'guides',
		'Guides',
		gm_seed_block( 'page-hero', array( 'size' => 'medium', 'heading' => 'Guides', 'text' => 'Honest answers about recovery after birth, before you need them.' ) )
		. gm_seed_block( 'guides', array( 'mode' => 'archive', 'eyebrow' => '', 'heading' => '', 'link_label' => '' ) )
		. gm_seed_block( 'cta-pair', array( 'right_show' => false ) ),
		$log
	);

	$help = gm_seed_page( 'help', 'Help', gm_seed_block( 'help-tiles' ) . gm_seed_block( 'faq-contact' ), $log );
	gm_seed_extra_pages( $log );
	gm_seed_page( 'track-order', 'Track my order', gm_seed_block( 'track-order' ), $log );
	gm_seed_page( 'wishlist', 'Wishlist', gm_seed_block( 'wishlist' ), $log );

	// Policy pages (Help > policy), sharing the Policy layout.
	$wa      = gm_opt( 'whatsapp' );
	$summary = '<!-- wp:html --><div class="policy-facts"><span><b>Free</b><span class="small">delivery on kits</span></span><span><b>[3–6 days]</b><span class="small">across India [confirm]</span></span><span><b>COD</b><span class="small">on most pincodes</span></span></div><!-- /wp:html -->';
	$policies = array(
		'shipping-delivery' => array( 'Shipping policy', gm_seed_core( array(
			array( 'raw', $summary ),
			array( 'h2', 'Where we deliver' ),
			array( 'p', 'We ship across India through Shiprocket and its courier partners. Check your pincode on any product page to see the delivery date and whether cash on delivery is available.' ),
			array( 'h2', 'Delivery charges' ),
			array( 'p', 'Kits ship free. [Client to confirm charges for single items and any free-delivery threshold.]' ),
			array( 'h2', 'When your order ships' ),
			array( 'p', '[Client to confirm dispatch time, e.g. within 1 working day.] Once it ships, we send the tracking link on WhatsApp and email. You can also use <a href="/track-order/">Track my order</a>.' ),
			array( 'h2', 'Delays and damaged parcels' ),
			array( 'p', 'If your parcel is late or arrives damaged, message us on WhatsApp at ' . esc_html( $wa ) . ' with your order number and a photo. [Client to confirm resolution steps.]' ),
			array( 'note', '[Legal text to be supplied or approved by the client.]' ),
		) ) ),
		'returns-exchanges' => array( 'Returns and refunds', gm_seed_core( array(
			array( 'h2', 'What you can return' ),
			array( 'p', 'Return or exchange unopened items within 7 days of delivery. For hygiene reasons, opened pads, panties and wipes can’t be returned. [Confirm wording.]' ),
			array( 'h2', 'How to start a return' ),
			array( 'p', 'Message us on WhatsApp at ' . esc_html( $wa ) . ' with your order number. [Client to confirm pickup and refund steps.]' ),
			array( 'note', '[Legal text to be supplied or approved by the client.]' ),
		) ) ),
		'privacy-policy'    => array( 'Privacy policy', gm_seed_core( array( array( 'p', '[Privacy policy text to be supplied or approved by the client.]' ) ) ) ),
		'terms'             => array( 'Terms and conditions', gm_seed_core( array( array( 'p', '[Terms of service to be supplied or approved by the client.]' ) ) ) ),
	);
	$policy_ids = array();
	foreach ( $policies as $slug => $p ) {
		$existing = get_page_by_path( $slug );
		if ( 'privacy-policy' === $slug && ! $existing ) {
			$draft = get_page_by_path( 'privacy-policy', OBJECT, 'page' );
			$existing = $draft;
		}
		$policy_ids[ $slug ] = gm_seed_page( $slug, $p[0], $p[1], $log, array( 'template' => 'page-policy.php' ) );
		if ( 'privacy-policy' === $slug ) {
			update_option( 'wp_page_for_privacy_policy', $policy_ids[ $slug ] );
			if ( 'publish' !== get_post_status( $policy_ids[ $slug ] ) ) {
				wp_update_post( array( 'ID' => $policy_ids[ $slug ], 'post_status' => 'publish' ) );
			}
			update_post_meta( $policy_ids[ $slug ], '_wp_page_template', 'page-policy.php' );
		}
	}
	if ( $shop ) {
		update_option( 'woocommerce_terms_page_id', $policy_ids['terms'] );
	}

	// Guide topics and a sample guide.
	$topics = array();
	foreach ( array( 'Recovery', 'Products', 'Hospital bag', 'Gifting' ) as $t ) {
		$term       = get_term_by( 'name', $t, 'category' );
		$topics[ $t ] = $term ? $term->term_id : (int) ( wp_insert_term( $t, 'category' )['term_id'] ?? 0 );
	}
	if ( ! get_page_by_path( 'how-to-take-a-sitz-bath', OBJECT, 'post' ) ) {
		$product_block = isset( $ids['sitz'] ) ? '<!-- wp:gm/product-callout {"product":' . (int) $ids['sitz'] . '} /-->' : '';
		$guide         = wp_insert_post(
			array(
				'post_type'    => 'post',
				'post_status'  => 'publish',
				'post_name'    => 'how-to-take-a-sitz-bath',
				'post_title'   => 'How to take a sitz bath after delivery',
				'post_excerpt' => 'A short, warm soak that eases soreness and keeps stitches clean. Here’s how to do it at home, how often, and what to watch for.',
				'post_category' => array_filter( array( $topics['Recovery'] ?? 0 ) ),
				'post_content' => wp_slash( gm_seed_core(
					array(
						array( 'h2', 'What a sitz bath is' ),
						array( 'p', 'A sitz bath is a shallow soak in warm water that covers only your hips and bottom. After a vaginal delivery, it soothes the perineum, eases swelling, and helps keep the area clean while stitches heal.' ),
						array( 'p', 'You can use a clean bathtub with a few inches of water, or a sitz basin that fits over the toilet seat.' ),
						array( 'h2', 'What you need' ),
						array( 'ul', array( 'A clean tub or sitz basin', 'Warm water', 'Sitz bath salt (optional, but soothing)', 'A soft, clean towel and a fresh pad' ) ),
						array( 'raw', $product_block ),
						array( 'h2', 'How to do it, step by step' ),
						array( 'ol', array( '<strong>Clean the tub or sitz basin.</strong> Rinse it with hot water. If you use a basin, it sits on the toilet seat.', '<strong>Fill it with warm water.</strong> Warm, not hot. Test with your wrist: it should feel comfortable, like a baby’s bath.', '<strong>Add the sitz bath salt.</strong> Stir in [amount: confirm with client] until it dissolves.', '<strong>Sit for 10 to 15 minutes.</strong> Let the water cover the perineal area. Breathe, rest, and don’t rush.', '<strong>Pat dry gently.</strong> Use a clean, soft towel and pat, don’t rub. Then put on a fresh pad.' ) ),
						array( 'h2', 'How often, and for how long' ),
						array( 'p', '[Medical reviewer to confirm.] Many doctors suggest two or three soaks a day, especially after a bowel movement, for the first one to two weeks.' ),
						array( 'h2', 'When to call your doctor' ),
						array( 'p', 'Stop and call your doctor if you notice:' ),
						array( 'ul', array( 'Pain that gets worse instead of better', 'Fever, chills, or a bad smell', 'Redness, pus, or stitches that look open' ) ),
						array( 'note', 'This guide is general information, not medical advice. [Final wording from the medical reviewer.]' ),
					)
				) ),
			)
		);
		$thumb = gm_seed_media( 'sitz-bath-salt.jpg', 'Sitz bath salt jar' );
		if ( $guide && $thumb ) {
			set_post_thumbnail( $guide, $thumb );
			update_post_meta( $guide, '_gm_reviewer', '[Doctor’s name, qualification: needed before publishing]' );
		}
		$log[] = 'Created sample guide: How to take a sitz bath after delivery';
	}
	// Remove WordPress's "Hello world!" post if untouched.
	$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
	if ( $hello && 'Hello world!' === $hello->post_title ) {
		wp_delete_post( $hello->ID, true );
	}

	// Menus.
	gm_seed_menu(
		'Main menu',
		'primary',
		array(
			array( 'Shop by need', '/shop/' ),
			array( 'Recovery kits', '/product-category/recovery-kits/' ),
			array( 'Gift a mother', '/gift-a-mother/' ),
			array( 'Hospital bag list', '/hospital-bag-list/' ),
			array( 'Guides', '/guides/' ),
			array( 'Mom’s Community', '/community/' ),
			array( 'Contact us', '/contact/' ),
		),
		$log
	);
	gm_seed_menu( 'Footer: Shop', 'footer_shop', array( array( 'Recovery kits', '/product-category/recovery-kits/' ), array( 'Shop by need', '/shop/' ), array( 'Gifts', '/gift-a-mother/' ), array( 'Our story', '/our-story/' ) ), $log );
	gm_seed_menu( 'Footer: Help', 'footer_help', array( array( 'Track my order', '/track-order/' ), array( 'Shipping and returns', '/shipping-delivery/' ), array( 'FAQs', '/help/' ) ), $log );
	gm_seed_menu( 'Policies', 'policies', array( array( 'Shipping policy', '/shipping-delivery/' ), array( 'Returns and refunds', '/returns-exchanges/' ), array( 'Privacy policy', '/privacy-policy/' ), array( 'Terms and conditions', '/terms/' ) ), $log );

	// Menu links are site-relative; make them absolute for this install.
	foreach ( array( 'primary', 'footer_shop', 'footer_help', 'policies' ) as $loc ) {
		$locations = get_nav_menu_locations();
		if ( empty( $locations[ $loc ] ) ) {
			continue;
		}
		foreach ( (array) wp_get_nav_menu_items( $locations[ $loc ] ) as $item ) {
			if ( 'custom' === $item->type && 0 === strpos( $item->url, '/' ) ) {
				update_post_meta( $item->ID, '_menu_item_url', esc_url_raw( home_url( $item->url ) ) );
			}
		}
	}

	$log = array_merge( $log, gm_run_upgrade() );

	flush_rewrite_rules();
	$log[] = 'Done.';
	return $log;
}

/**
 * Changes since the first release, safe to run any number of times
 * (also runs at the end of setup, and as `wp gm upgrade`).
 *
 * @return string[] Log.
 */
/**
 * Contact us and Moms community pages (added in feedback round 3).
 *
 * @param string[] $log Log lines.
 */
function gm_seed_extra_pages( &$log ) {
	gm_seed_page( 'contact', 'Contact us', gm_seed_block( 'contact' ), $log );
	gm_seed_page( 'community', 'Mom’s Community', gm_community_content(), $log );
}

/**
 * Moms community page, with the wording from the live site's community page.
 *
 * @return string
 */
function gm_community_content() {
	$join = 'https://chat.whatsapp.com/LSMVdCv8oiEC6Dx0JO8DYC';
	return gm_seed_block(
		'page-hero',
		array(
			'eyebrow'    => 'Mom’s community',
			'heading'    => 'This is your space, mama.',
			'text'       => 'A free community for mothers — where we talk about ourselves. Not our babies. Not our husbands. Ourselves.',
			'btn1_label' => 'Join our WhatsApp community — it’s free',
			'btn1_url'   => $join,
			'image'      => gm_def_img( 'community.jpg', 'Mothers smiling as they chat in the Golden Months WhatsApp community' ),
			'shape'      => 'rounded',
			'fit'        => 'whole',
		)
	)
	. gm_seed_block(
		'story',
		array(
			'heading' => 'Golden Months Community is different.',
			'body'    => "Most mom groups talk about babies. Sleep schedules. Feeding charts. Milestone trackers.\n\nHere we talk about <strong>you</strong> — your healing, your identity, your feelings, your wins, your hard days.\n\nNo judgement. No advice unless asked. Just women who get it.",
			'quote'      => '“This is women’s talk. Not women’s talk about everyone else.”',
			'cite'       => '',
			'background' => '',
		)
	)
	. gm_seed_block(
		'banner',
		array(
			'style'     => 'blush',
			'heading'   => 'Join our WhatsApp community. It’s free.',
			'text'      => 'Free to join. Private and safe. Only for mothers.',
			'whatsapp'  => false,
			'btn_label' => 'Join on WhatsApp',
			'btn_url'   => $join,
		)
	);
}

/**
 * Add a link to a menu (by theme location) once.
 *
 * @param string $location Menu location.
 * @param string $title    Link text.
 * @param string $url      Site-relative URL.
 * @param string[] $log    Log lines.
 */
function gm_menu_add_once( $location, $title, $url, &$log ) {
	$locations = get_nav_menu_locations();
	if ( empty( $locations[ $location ] ) ) {
		return;
	}
	foreach ( (array) wp_get_nav_menu_items( $locations[ $location ] ) as $item ) {
		if ( untrailingslashit( wp_make_link_relative( $item->url ) ) === untrailingslashit( wp_make_link_relative( home_url( $url ) ) ) ) {
			return;
		}
	}
	wp_update_nav_menu_item( $locations[ $location ], 0, array( 'menu-item-title' => $title, 'menu-item-url' => home_url( $url ), 'menu-item-status' => 'publish', 'menu-item-type' => 'custom' ) );
	$log[] = sprintf( 'Added "%s" to the %s menu', $title, $location );
}

function gm_run_upgrade() {
	$log = array();

	// 1. Client asked for "and" instead of "&" in names and titles.
	$fix = fn( $t ) => str_replace( array( ' &amp; ', ' & ', ' \u0026 ', ' &#038; ' ), ' and ', $t );
	if ( taxonomy_exists( 'product_cat' ) ) {
		foreach ( get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false ) ) as $term ) {
			if ( $fix( $term->name ) !== $term->name ) {
				wp_update_term( $term->term_id, 'product_cat', array( 'name' => $fix( html_entity_decode( $term->name ) ) ) );
				$log[] = 'Renamed category: ' . $fix( html_entity_decode( $term->name ) );
			}
		}
	}
	global $wpdb;
	$rows = $wpdb->get_results( "SELECT ID, post_title, post_content FROM {$wpdb->posts} WHERE post_type IN ('page','product','nav_menu_item','post') AND post_status IN ('publish','private','draft') AND ( post_title LIKE '% & %' OR post_title LIKE '% &amp; %' OR post_content LIKE '% & %' OR post_content LIKE '% &amp; %' OR post_content LIKE '% \\\\u0026 %' )" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	foreach ( $rows as $row ) {
		$title   = $fix( $row->post_title );
		$content = $fix( $row->post_content );
		if ( $title !== $row->post_title || $content !== $row->post_content ) {
			$wpdb->update( $wpdb->posts, array( 'post_title' => $title, 'post_content' => $content ), array( 'ID' => $row->ID ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			clean_post_cache( $row->ID );
			$log[] = 'Changed "&" to "and" in: ' . $title;
		}
	}

	// 2. Sharper photos: replace media copies made from older, smaller theme images.
	$map = (array) get_option( 'gm_seed_media', array() );
	foreach ( array( 'kit-open.jpg', 'basic-kit.jpg' ) as $file ) {
		$id  = (int) ( $map[ $file ] ?? 0 );
		$src = GM_DIR . '/assets/img/' . $file;
		$dst = $id ? get_attached_file( $id ) : '';
		$meta = $id ? wp_get_attachment_metadata( $id ) : array();
		$size = file_exists( $src ) ? wp_getimagesize( $src ) : false;
		if ( $dst && $size && ! empty( $meta['width'] ) && (int) $meta['width'] < (int) $size[0] ) {
			require_once ABSPATH . 'wp-admin/includes/image.php';
			copy( $src, $dst );
			wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $dst ) );
			$log[] = 'Replaced photo with a sharper copy: ' . $file;
		}
	}

	if ( ! class_exists( 'WooCommerce' ) ) {
		return $log;
	}

	// 3. "Frequently bought together" suggestions for the single products.
	$pairs = array(
		'abdominal-pelvis-support-belt' => array( 'heating-belt', 'golden-brew-recovery-tea' ),
		'golden-brew-recovery-tea'      => array( 'sitz-bath-salt', 'heating-belt' ),
		'heating-belt'                  => array( 'epsom-bath-salt', 'golden-brew-recovery-tea' ),
		'sitz-bath-salt'                => array( 'hand-facial-wipes', 'golden-brew-recovery-tea' ),
		'epsom-bath-salt'               => array( 'heating-belt', 'sitz-bath-salt' ),
		'hand-facial-wipes'             => array( 'sitz-bath-salt', 'golden-brew-recovery-tea' ),
	);
	foreach ( $pairs as $slug => $with ) {
		$p = get_page_by_path( $slug, OBJECT, 'product' );
		if ( ! $p || get_post_meta( $p->ID, '_gm_bundle_with', true ) ) {
			continue;
		}
		$ids = array_values( array_filter( array_map( fn( $s ) => ( $q = get_page_by_path( $s, OBJECT, 'product' ) ) ? $q->ID : 0, $with ) ) );
		if ( $ids ) {
			update_post_meta( $p->ID, '_gm_bundle_with', $ids );
			$log[] = 'Set "Frequently bought together" for: ' . get_the_title( $p );
		}
	}

	// 4. Coupons for the prize wheel, and a draft for the booklet code.
	$kits = get_term_by( 'slug', sanitize_title( gm_opt( 'bundle_kit_cat' ) ), 'product_cat' );
	$coupons = array(
		'TGM5'   => array( 'percent', 5, 'Prize wheel: 5% off', 'publish' ),
		'TGM10'  => array( 'percent', 10, 'Prize wheel: 10% off', 'publish' ),
		'TGM15'  => array( 'percent', 15, 'Prize wheel: 15% off', 'publish' ),
		'TGM250' => array( 'fixed_cart', 250, 'Prize wheel: ₹250 off kits', 'publish' ),
		'BOOKLET' => array( 'percent', 10, 'Code printed in the kit booklet. Change the code and amount to match the booklet, then Publish.', 'draft' ),
	);
	foreach ( $coupons as $code => $c ) {
		if ( $wpdb->get_var( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'shop_coupon' AND post_status <> 'trash' AND post_title = %s", $code ) ) ) { // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			continue;
		}
		$coupon = new WC_Coupon();
		$coupon->set_code( $code );
		$coupon->set_discount_type( $c[0] );
		$coupon->set_amount( $c[1] );
		$coupon->set_description( $c[2] );
		$coupon->set_usage_limit_per_user( 1 );
		if ( 'TGM250' === $code && $kits ) {
			$coupon->set_product_categories( array( $kits->term_id ) );
		}
		$coupon->save();
		if ( 'draft' === $c[3] ) {
			wp_update_post( array( 'ID' => $coupon->get_id(), 'post_status' => 'draft' ) );
		}
		$log[] = 'Created coupon: ' . $code . ( 'draft' === $c[3] ? ' (draft)' : '' );
	}

	// 5. GST: 18% added on top of the shown prices, as its own line in the bag and at checkout.
	if ( class_exists( 'WC_Tax' ) ) {
		update_option( 'woocommerce_calc_taxes', 'yes' );
		update_option( 'woocommerce_prices_include_tax', 'no' );
		update_option( 'woocommerce_tax_display_shop', 'excl' );
		update_option( 'woocommerce_tax_display_cart', 'excl' );
		update_option( 'woocommerce_tax_total_display', 'itemized' );
		update_option( 'woocommerce_tax_based_on', 'base' );
		if ( ! WC_Tax::get_rates_for_tax_class( '' ) ) {
			WC_Tax::_insert_tax_rate(
				array(
					'tax_rate_country'  => '',
					'tax_rate_state'    => '',
					'tax_rate'          => '18.0000',
					'tax_rate_name'     => 'GST',
					'tax_rate_priority' => 1,
					'tax_rate_compound' => 0,
					'tax_rate_shipping' => 0,
					'tax_rate_order'    => 0,
					'tax_rate_class'    => '',
				)
			);
			$log[] = 'Added the 18% GST rate';
		}
		// No GST on the delivery fee (client's decision, 2026-12-12).
		global $wpdb;
		$wpdb->query( "UPDATE {$wpdb->prefix}woocommerce_tax_rates SET tax_rate_shipping = 0 WHERE tax_rate_class = ''" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		WC_Cache_Helper::invalidate_cache_group( 'taxes' );
		if ( 'Inclusive of all taxes' === get_theme_mod( 'gm_tax_note' ) ) {
			remove_theme_mod( 'gm_tax_note' );
		}
	}

	// 6. Payment order: Razorpay first to encourage prepaid orders, then cash on delivery.
	$order = (array) get_option( 'woocommerce_gateway_order', array() );
	if ( 0 !== ( $order['razorpay'] ?? null ) || 1 !== ( $order['cod'] ?? null ) ) {
		$order['razorpay'] = 0;
		$order['cod']      = 1;
		update_option( 'woocommerce_gateway_order', $order );
		$log[] = 'Razorpay listed before cash on delivery';
	}

	// 7. Cash on delivery.
	$cod = (array) get_option( 'woocommerce_cod_settings', array() );
	if ( 'yes' !== ( $cod['enabled'] ?? '' ) ) {
		$cod = array_merge(
			array(
				'title'              => 'Cash on delivery',
				'description'        => 'Pay the courier in cash or UPI when your order arrives.',
				'instructions'       => 'Please keep the amount ready in cash or UPI when the courier arrives.',
				'enable_for_methods' => array(),
				'enable_for_virtual' => 'yes',
			),
			$cod
		);
		$cod['enabled'] = 'yes';
		update_option( 'woocommerce_cod_settings', $cod );
		$log[] = 'Turned on cash on delivery';
	}

	// 8. Descriptions for Google on the main pages (only where none is set yet).
	$descs = array(
		'shop'              => 'Shop postpartum care by need: bathroom visits, bleeding and pads, cramps and back pain, belly and core, rest and healing. Delivered across India.',
		'gift-a-mother'     => 'Gift a new mother what she really needs: postpartum recovery kits, gift-boxed with a handwritten note and delivered across India.',
		'our-story'         => 'Why Namita started The Golden Months: postpartum care made by a mother of two, because the mother needs the mothering too.',
		'hospital-bag-list' => 'The complete hospital bag checklist for delivery: what to pack for you and your baby, sent free on WhatsApp.',
		'guides'            => 'Simple, honest guides to recovery after birth: sitz baths, bleeding, belly support, rest and what to expect week by week.',
		'help'              => 'Answers on orders, delivery, cash on delivery, returns and our postpartum kits. Talk to us on WhatsApp, Monday to Saturday.',
		'track-order'       => 'Track your Golden Months order with your order number and email address.',
		'shipping-delivery' => 'How and when The Golden Months ships across India, and how delivery charges are worked out.',
		'returns-exchanges' => 'Our 7-day return and refund policy for postpartum care products, including hygiene rules and how to raise a request.',
		'privacy-policy'    => 'How The Golden Months collects, uses and protects your personal information.',
		'terms'             => 'The terms and conditions for using and buying from The Golden Months website.',
	);
	foreach ( $descs as $slug => $desc ) {
		$page = get_page_by_path( $slug );
		if ( $page && ! get_post_meta( $page->ID, '_gm_seo_desc', true ) ) {
			update_post_meta( $page->ID, '_gm_seo_desc', $desc );
			$log[] = 'Added a Google description to ' . $page->post_title;
		}
	}

	// 9. Free delivery on orders of ₹999 and up (client, 2026-12-12); ₹40 below.
	if ( class_exists( 'WC_Shipping_Zones' ) ) {
		$min   = (float) gm_opt( 'free_ship_min' );
		$zones = WC_Shipping_Zones::get_zones();
		$ids   = $zones ? wp_list_pluck( $zones, 'zone_id' ) : array( 0 );
		foreach ( $ids as $zid ) {
			$zone = new WC_Shipping_Zone( $zid );
			$has  = false;
			foreach ( $zone->get_shipping_methods() as $m ) {
				if ( 'free_shipping' === $m->id ) {
					$has = true;
				}
			}
			if ( ! $has ) {
				$iid = $zone->add_shipping_method( 'free_shipping' );
				update_option(
					'woocommerce_free_shipping_' . $iid . '_settings',
					array(
						'title'            => 'Free delivery',
						'requires'         => 'min_amount',
						'min_amount'       => wc_format_decimal( $min ),
						'ignore_discounts' => 'no',
					)
				);
				$log[] = 'Added free delivery from ₹' . $min . ' to shipping zone "' . $zone->get_zone_name() . '"';
			}
		}
	}
	$old = array(
		'gm_announcement' => 'Free delivery on kits · Cash on delivery · 7-day easy returns',
		'gm_delivery_text' => 'Free delivery on kits. Cash on delivery available on most pincodes. Return or exchange unopened items within 7 days.',
		// 10. Prize codes are no longer applied automatically (2026-12-12).
		'gm_popup_won_text' => 'Use code {code} at checkout. We’ve saved it to your bag, so it applies as soon as you add something.',
	);
	foreach ( $old as $mod => $text ) {
		if ( get_theme_mod( $mod ) === $text ) {
			remove_theme_mod( $mod );
		}
	}
	$wpdb->query( $wpdb->prepare( "UPDATE {$wpdb->posts} SET post_content = REPLACE( post_content, %s, %s ) WHERE post_content LIKE %s", 'Free on kits', 'Free over ₹999', '%Free on kits%' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery

	// 11. Client feedback round 3 (2026-12-15): tagline, copy for every mother,
	// postpartum belt name, Contact us and Moms community pages.
	foreach ( array( 'gm_brand_tagline' => 'Postpartum care, sorted', 'gm_footer_blurb' => 'Postpartum recovery kits made for mothers, by a mother.' ) as $mod => $text ) {
		if ( get_theme_mod( $mod ) === $text ) {
			remove_theme_mod( $mod );
		}
	}
	$swaps = array(
		'The 7 essentials for the first weeks home'     => 'The 7 essentials for the hospital bag and home',
		'The 7 essentials for her first weeks home'     => 'The 7 essentials for her hospital bag and home',
		'A recovery kit for the first six weeks, gift-boxed' => 'A recovery kit, gift-boxed',
		'2-in-1 abdominal and pelvis belt'              => 'Postpartum belt',
	);
	foreach ( $swaps as $from => $to ) {
		$wpdb->query( $wpdb->prepare( "UPDATE {$wpdb->posts} SET post_content = REPLACE( post_content, %s, %s ) WHERE post_type = 'page' AND post_content LIKE %s", wp_slash( $from ), wp_slash( $to ), '%' . $wpdb->esc_like( wp_slash( $from ) ) . '%' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	}
	$belt = get_page_by_path( 'abdominal-pelvis-support-belt', OBJECT, 'product' );
	if ( $belt && '2-in-1 Abdominal and Pelvis Support Belt' === $belt->post_title ) {
		wp_update_post( array( 'ID' => $belt->ID, 'post_title' => 'Postpartum Belt, 2-in-1 Abdominal and Pelvis Support' ) );
		$log[] = 'Renamed the support belt to Postpartum Belt';
	}
	gm_seed_extra_pages( $log );
	gm_menu_add_once( 'footer_help', 'Contact us', '/contact/', $log );
	// 12. The community page uses the live site's wording; both pages go in the main menu.
	$community = get_page_by_path( 'community' );
	if ( $community && false !== strpos( $community->post_content, 'Most mom groups talk about babies' ) && false !== strpos( $community->post_content, 'wp:gm/values' ) ) {
		wp_update_post( array( 'ID' => $community->ID, 'post_content' => wp_slash( gm_community_content() ) ) );
		$log[] = 'Updated the Moms community page';
	}
	gm_menu_add_once( 'primary', 'Mom’s Community', '/community/', $log );
	gm_menu_add_once( 'primary', 'Contact us', '/contact/', $log );
	gm_menu_add_once( 'footer_shop', 'Mom’s Community', '/community/', $log );
	// 13. Menu label and page title: "Mom’s Community" (2026-12-15).
	foreach ( get_nav_menu_locations() as $menu_id ) {
		foreach ( (array) wp_get_nav_menu_items( $menu_id ) as $item ) {
			if ( 'Moms community' === $item->title ) {
				wp_update_post( array( 'ID' => $item->ID, 'post_title' => 'Mom’s Community' ) );
				$log[] = 'Renamed a menu link to Mom’s Community';
			}
		}
	}
	$community = get_page_by_path( 'community' );
	if ( $community && 'Moms community' === $community->post_title ) {
		wp_update_post( array( 'ID' => $community->ID, 'post_title' => 'Mom’s Community' ) );
	}
	foreach ( array( 'contact' => 'Contact The Golden Months on WhatsApp, phone or email, Monday to Saturday, or send us a message.', 'community' => 'A free WhatsApp community for mothers to talk about themselves: healing, identity, feelings, wins and hard days. Private and safe.' ) as $slug => $desc ) {
		$page = get_page_by_path( $slug );
		if ( $page && ! get_post_meta( $page->ID, '_gm_seo_desc', true ) ) {
			update_post_meta( $page->ID, '_gm_seo_desc', $desc );
		}
	}
	// 14. A safety and allergies note on every product (2026-12-29); notes edited in wp-admin are kept.
	foreach ( gm_import_disclaimers() as $line ) {
		if ( 0 === strpos( $line, 'Added' ) ) {
			$log[] = $line;
		}
	}

	return $log;
}

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'gm setup',
		function () {
			foreach ( gm_run_setup() as $line ) {
				WP_CLI::log( $line );
			}
			WP_CLI::success( 'Starter content ready.' );
		}
	);
	WP_CLI::add_command(
		'gm upgrade',
		function () {
			foreach ( gm_run_upgrade() as $line ) {
				WP_CLI::log( $line );
			}
			WP_CLI::success( 'Up to date.' );
		}
	);
}
