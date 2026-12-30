<?php
/**
 * WooCommerce integration: product cards, add to bag, shop layout, gift option at
 * checkout, Buy now, bag count, thank-you page.
 *
 * @package goldenmonths
 */

defined( 'ABSPATH' ) || exit;

/* -------------------------------------------------------------------------
 * Layout wrappers
 * ---------------------------------------------------------------------- */

remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
remove_action( 'woocommerce_cart_collaterals', 'woocommerce_cross_sell_display' );

/**
 * "Add to your order" on the bag page: cross-sells of what's in the bag, as rows.
 */
function gm_bag_suggestions() {
	$in   = array();
	$ids  = array();
	foreach ( WC()->cart->get_cart() as $item ) {
		$in[] = (int) $item['product_id'];
		$p    = wc_get_product( $item['product_id'] );
		if ( $p ) {
			$ids = array_merge( $ids, $p->get_cross_sell_ids(), (array) get_post_meta( $p->get_id(), '_gm_bundle_with', true ) );
		}
	}
	$ids = array_diff( array_unique( array_map( 'absint', array_filter( $ids ) ) ), $in );
	$out = array();
	foreach ( $ids as $id ) {
		$p = wc_get_product( $id );
		if ( $p && $p->is_visible() && $p->is_purchasable() && $p->is_in_stock() ) {
			$out[] = $p;
		}
	}
	$out = array_slice( $out, 0, 3 );
	if ( ! $out ) {
		return;
	}
	echo '<section class="bag-suggest stack-16"><h2 class="h3">' . esc_html( gm_opt( 'bag_suggest_title' ) ) . '</h2><ul class="bag-suggest-list">';
	foreach ( $out as $p ) {
		echo '<li class="card bag-suggest-item">';
		echo '<a class="bag-suggest-img" href="' . esc_url( $p->get_permalink() ) . '" tabindex="-1" aria-hidden="true">' . $p->get_image( 'thumbnail', array( 'sizes' => '80px' ) ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput
		echo '<span class="stack-4 bag-suggest-text"><a class="bag-name" href="' . esc_url( $p->get_permalink() ) . '">' . esc_html( $p->get_name() ) . '</a>';
		$line = wp_strip_all_tags( $p->get_short_description() );
		if ( $line ) {
			echo '<span class="small">' . esc_html( wp_trim_words( $line, 10 ) ) . '</span>';
		}
		echo '<span class="price">' . wp_kses_post( gm_product_price_html( $p ) ) . '</span></span>';
		echo gm_add_to_cart_button( $p, 'btn2 btn-sm', __( 'Add', 'goldenmonths' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
		echo '</li>';
	}
	echo '</ul></section>';
}

add_filter( 'woocommerce_cross_sells_columns', fn() => 4 );
add_filter( 'woocommerce_cross_sells_total', fn() => 4 );

// Product summary: our template prints these itself; the hook stays for plugins and structured data.
foreach ( array(
	array( 'woocommerce_template_single_title', 5 ),
	array( 'woocommerce_template_single_rating', 10 ),
	array( 'woocommerce_template_single_price', 10 ),
	array( 'woocommerce_template_single_excerpt', 20 ),
	array( 'woocommerce_template_single_add_to_cart', 30 ),
	array( 'woocommerce_template_single_meta', 40 ),
	array( 'woocommerce_template_single_sharing', 50 ),
) as $gm_hook ) {
	remove_action( 'woocommerce_single_product_summary', $gm_hook[0], $gm_hook[1] );
}
remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10 );
remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15 );
remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 );
remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_sale_flash', 10 );
remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_images', 20 );

/* -------------------------------------------------------------------------
 * Product helpers
 * ---------------------------------------------------------------------- */

/**
 * Price markup in the design style (₹2,999 ₹3,499 struck).
 *
 * @param WC_Product $product Product.
 * @return string
 */
function gm_product_price_html( $product ) {
	if ( $product->is_type( 'variable' ) ) {
		$min = $product->get_variation_price( 'min', true );
		$max = $product->get_variation_price( 'max', true );
		$reg = $product->get_variation_regular_price( 'min', true );
		$out = gm_price_pair( gm_money( $min ), ( $product->is_on_sale() && $reg > $min ) ? gm_money( $reg ) : '' );
		if ( $min !== $max ) {
			$out = '<span class="small">' . esc_html__( 'From', 'goldenmonths' ) . '</span> ' . $out;
		}
		return $out;
	}
	$price   = wc_get_price_to_display( $product );
	$regular = wc_get_price_to_display( $product, array( 'price' => $product->get_regular_price() ) );
	if ( '' === $product->get_price() ) {
		return '';
	}
	return gm_price_pair( gm_money( $price ), ( $product->is_on_sale() && $regular > $price ) ? gm_money( $regular ) : '' );
}

/**
 * Analytics item data for a product (GA4 format), used by assets/js/site.js.
 *
 * @param WC_Product $product Product.
 * @return string JSON.
 */
function gm_item_json( $product ) {
	$cats = wc_get_product_category_list( $product->get_id(), '|' );
	return wp_json_encode(
		array(
			'item_id'       => $product->get_sku() ? $product->get_sku() : (string) $product->get_id(),
			'item_name'     => $product->get_name(),
			'item_category' => $cats ? wp_strip_all_tags( explode( '|', $cats )[0] ) : '',
			'price'         => (float) wc_get_price_to_display( $product ),
		)
	);
}

/**
 * Add to bag button that works with WooCommerce's AJAX add to cart.
 *
 * @param WC_Product $product Product.
 * @param string     $class   Button class.
 * @param string     $label   Button text.
 * @return string
 */
function gm_add_to_cart_button( $product, $class = 'btn2', $label = '' ) {
	$label = $label ? $label : __( 'Add to bag', 'goldenmonths' );
	if ( ! $product->is_in_stock() ) {
		return '<span class="' . esc_attr( $class ) . ' is-disabled" aria-disabled="true">' . esc_html__( 'Sold out', 'goldenmonths' ) . '</span>';
	}
	if ( ! $product->is_type( 'simple' ) || ! $product->is_purchasable() ) {
		return '<a class="' . esc_attr( $class ) . '" href="' . esc_url( $product->get_permalink() ) . '">' . ( $product->is_type( 'variable' ) ? esc_html__( 'Choose size', 'goldenmonths' ) : esc_html__( 'Choose options', 'goldenmonths' ) ) . '</a>';
	}
	return sprintf(
		'<a href="%1$s" data-quantity="1" data-product_id="%2$d" data-product_sku="%3$s" data-gm-item="%4$s" class="%5$s add_to_cart_button ajax_add_to_cart" aria-label="%6$s" rel="nofollow">%7$s</a>',
		esc_url( $product->add_to_cart_url() ),
		$product->get_id(),
		esc_attr( $product->get_sku() ),
		esc_attr( gm_item_json( $product ) ),
		esc_attr( $class ),
		esc_attr( sprintf( /* translators: %s: product name */ __( 'Add %s to your bag', 'goldenmonths' ), $product->get_name() ) ),
		esc_html( $label )
	);
}

/**
 * Wishlist heart button.
 *
 * @param int    $product_id Product id.
 * @param string $class      Extra class.
 * @return string
 */
function gm_wishlist_button( $product_id, $class = 'wish-btn' ) {
	$on = in_array( (int) $product_id, gm_wishlist_ids(), true );
	return '<button type="button" class="' . esc_attr( $class ) . ( $on ? ' on' : '' ) . '" data-wish="' . (int) $product_id . '" aria-pressed="' . ( $on ? 'true' : 'false' ) . '" aria-label="' . esc_attr( $on ? __( 'Remove from wishlist', 'goldenmonths' ) : __( 'Add to wishlist', 'goldenmonths' ) ) . '">' . gm_icon( 'heart', 18 ) . '</button>';
}

/**
 * The first category name that is not "Recovery kits" (used as the need label on cards).
 *
 * @param WC_Product $product Product.
 * @return string
 */
function gm_product_need_label( $product ) {
	$terms = get_the_terms( $product->get_id(), 'product_cat' );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return '';
	}
	foreach ( $terms as $t ) {
		if ( 'uncategorized' !== $t->slug ) {
			return $t->name;
		}
	}
	return '';
}

/**
 * Product card used in every grid.
 *
 * @param WC_Product $product Product.
 * @param array      $args    category (label), link_title.
 * @return string
 */
function gm_product_card( $product, $args = array() ) {
	$label = $args['category'] ?? gm_product_need_label( $product );
	$url   = $product->get_permalink();
	$img   = $product->get_image_id()
		? wp_get_attachment_image( $product->get_image_id(), 'gm-card', false, array( 'class' => 'card-img', 'alt' => $product->get_name(), 'sizes' => '(max-width: 700px) 50vw, 300px' ) )
		: '<span class="card-img ph">' . esc_html__( 'Photo coming soon', 'goldenmonths' ) . '</span>';
	$badge = get_post_meta( $product->get_id(), '_gm_badge', true );
	$count = $product->get_review_count();

	$out  = '<article class="product-card">';
	$out .= '<div class="card-media"><a href="' . esc_url( $url ) . '" tabindex="-1" aria-hidden="true">' . $img . '</a>';
	if ( $badge ) {
		$out .= '<span class="tag card-badge">' . esc_html( $badge ) . '</span>';
	}
	$out .= gm_wishlist_button( $product->get_id() ) . '</div>';
	if ( $label ) {
		$out .= '<span class="small card-cat">' . esc_html( $label ) . '</span>';
	}
	$out .= '<h3 class="card-title"><a href="' . esc_url( $url ) . '">' . esc_html( $product->get_name() ) . '</a></h3>';
	if ( $count ) {
		$out .= '<span class="small card-rating">' . gm_stars( $product->get_average_rating() ) . ' ' . esc_html( sprintf( /* translators: %d: count */ _n( '%d review', '%d reviews', $count, 'goldenmonths' ), $count ) ) . '</span>';
	}
	$out .= '<span class="price">' . gm_product_price_html( $product ) . '</span>';
	$out .= gm_add_to_cart_button( $product, 'btn2 btn-sm card-btn' );
	return $out . '</article>';
}

/**
 * Sort products by total sales, highest first.
 *
 * @param WC_Product[] $products Products.
 * @return WC_Product[]
 */
function gm_sort_by_sales( $products ) {
	usort( $products, fn( $a, $b ) => (int) $b->get_total_sales() <=> (int) $a->get_total_sales() );
	return $products;
}

/**
 * Products for the Product grid section.
 *
 * @param array $a Block attributes.
 * @return WC_Product[]
 */
function gm_query_products( $a ) {
	$limit = max( 1, min( 24, (int) $a['count'] ) );
	$args  = array( 'status' => 'publish', 'limit' => $limit, 'visibility' => 'catalog' );
	$kits  = get_term_by( 'slug', 'recovery-kits', 'product_cat' );
	switch ( $a['source'] ) {
		case 'manual':
			$ids = array_map( 'intval', (array) $a['ids'] );
			if ( ! $ids ) {
				return array();
			}
			$args['include'] = $ids;
			$args['orderby'] = 'include';
			$args['limit']   = count( $ids );
			return wc_get_products( $args );
		case 'featured':
			$args['featured'] = true;
			break;
		case 'on_sale':
			$args['include'] = wc_get_product_ids_on_sale() ? wc_get_product_ids_on_sale() : array( 0 );
			break;
		case 'latest':
			$args['orderby'] = 'date';
			$args['order']   = 'DESC';
			break;
		case 'category':
			$term = get_term( (int) $a['category'], 'product_cat' );
			if ( ! $term || is_wp_error( $term ) ) {
				return array();
			}
			$args['category'] = array( $term->slug );
			break;
		default:
			$args['orderby'] = 'popularity';
	}
	if ( ! empty( $a['exclude_kits'] ) && $kits && 'category' !== $a['source'] ) {
		$args['limit'] = 50;
		$products      = wc_get_products( $args );
		$products      = array_filter( $products, fn( $p ) => ! has_term( $kits->term_id, 'product_cat', $p->get_id() ) );
		$products      = 'popularity' === ( $args['orderby'] ?? '' ) || 'best_selling' === $a['source'] ? gm_sort_by_sales( $products ) : array_values( $products );
		return array_slice( $products, 0, $limit );
	}
	$products = wc_get_products( $args );
	return 'best_selling' === $a['source'] ? gm_sort_by_sales( $products ) : $products;
}

// WooCommerce's "popularity" orderby for wc_get_products.
add_filter(
	'woocommerce_product_data_store_cpt_get_products_query',
	function ( $query, $query_vars ) {
		if ( isset( $query_vars['orderby'] ) && 'popularity' === $query_vars['orderby'] ) {
			$query['orderby']  = 'meta_value_num';
			$query['meta_key'] = 'total_sales'; // phpcs:ignore WordPress.DB.SlowDBQuery
			$query['order']    = 'DESC';
		}
		return $query;
	},
	10,
	2
);

/* -------------------------------------------------------------------------
 * Header bag count (updates after AJAX add to bag)
 * ---------------------------------------------------------------------- */

/**
 * Bag link with count.
 *
 * @return string
 */
function gm_bag_link() {
	$count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
	return '<a class="icon-btn bag-link" href="' . esc_url( wc_get_cart_url() ) . '" aria-label="' . esc_attr( sprintf( /* translators: %d: count */ _n( 'Bag, %d item', 'Bag, %d items', $count, 'goldenmonths' ), $count ) ) . '">' . gm_icon( 'bag' ) . ( $count ? '<span class="bag-count">' . (int) $count . '</span>' : '' ) . '</a>';
}

add_filter(
	'woocommerce_add_to_cart_fragments',
	function ( $fragments ) {
		$fragments['a.bag-link'] = gm_bag_link();
		return $fragments;
	}
);

/* -------------------------------------------------------------------------
 * Buy now (add to bag and go straight to checkout)
 * ---------------------------------------------------------------------- */

add_filter(
	'woocommerce_add_to_cart_redirect',
	function ( $url ) {
		if ( ! empty( $_REQUEST['gm_buy_now'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			wc_clear_notices();
			return wc_get_checkout_url();
		}
		return $url;
	}
);

/* -------------------------------------------------------------------------
 * Gift option at checkout
 * ---------------------------------------------------------------------- */

add_action(
	'woocommerce_after_order_notes',
	function ( $checkout ) {
		if ( ! gm_opt( 'gift_enable' ) ) {
			return;
		}
		echo '<div class="gift-fields card">';
		woocommerce_form_field(
			'gm_is_gift',
			array(
				'type'        => 'checkbox',
				'class'       => array( 'form-row-wide', 'gm-gift-toggle' ),
				'label'       => esc_html( gm_opt( 'gift_label' ) ),
				'description' => esc_html( gm_opt( 'gift_help' ) ),
			),
			$checkout->get_value( 'gm_is_gift' )
		);
		woocommerce_form_field(
			'gm_gift_note',
			array(
				'type'              => 'textarea',
				'class'             => array( 'form-row-wide', 'gm-gift-note' ),
				'label'             => esc_html( gm_opt( 'gift_note_label' ) ),
				'custom_attributes' => array( 'maxlength' => 300 ),
			),
			$checkout->get_value( 'gm_gift_note' )
		);
		echo '</div>';
	}
);

add_action(
	'woocommerce_checkout_create_order',
	function ( $order, $data ) {
		// phpcs:disable WordPress.Security.NonceVerification -- WooCommerce verifies the checkout nonce.
		if ( ! empty( $_POST['gm_is_gift'] ) ) {
			$order->update_meta_data( '_gm_is_gift', 'yes' );
			$order->update_meta_data( '_gm_gift_note', sanitize_textarea_field( wp_unslash( $_POST['gm_gift_note'] ?? '' ) ) );
		}
		// phpcs:enable
	},
	10,
	2
);

add_action(
	'woocommerce_admin_order_data_after_shipping_address',
	function ( $order ) {
		if ( 'yes' !== $order->get_meta( '_gm_is_gift' ) ) {
			return;
		}
		echo '<p><strong>' . esc_html__( 'Gift order: leave prices and invoice out of the box.', 'goldenmonths' ) . '</strong></p>';
		$note = $order->get_meta( '_gm_gift_note' );
		if ( $note ) {
			echo '<p><strong>' . esc_html__( 'Gift note:', 'goldenmonths' ) . '</strong><br>' . nl2br( esc_html( $note ) ) . '</p>';
		}
	}
);

add_filter(
	'woocommerce_email_order_meta_fields',
	function ( $fields, $sent_to_admin, $order ) {
		if ( 'yes' === $order->get_meta( '_gm_is_gift' ) ) {
			$fields['gm_gift'] = array( 'label' => __( 'Gift', 'goldenmonths' ), 'value' => __( 'Yes, no prices in the box', 'goldenmonths' ) );
			if ( $order->get_meta( '_gm_gift_note' ) ) {
				$fields['gm_gift_note'] = array( 'label' => __( 'Gift note', 'goldenmonths' ), 'value' => $order->get_meta( '_gm_gift_note' ) );
			}
		}
		return $fields;
	},
	10,
	3
);

/* -------------------------------------------------------------------------
 * Thank-you page
 * ---------------------------------------------------------------------- */

add_filter(
	'woocommerce_thankyou_order_received_text',
	function ( $text, $order ) {
		if ( ! $order ) {
			return $text;
		}
		$name = $order->get_billing_first_name();
		return $name
			? sprintf( /* translators: %s: first name */ esc_html__( 'Thank you, %s. Your order is in.', 'goldenmonths' ), esc_html( $name ) )
			: esc_html__( 'Thank you. Your order is in.', 'goldenmonths' );
	},
	10,
	2
);

add_action(
	'woocommerce_thankyou',
	function () {
		$steps = gm_lines( gm_opt( 'thanks_next' ) );
		if ( ! $steps ) {
			return;
		}
		echo '<section class="card next-steps"><h2 class="h3">' . esc_html__( 'What happens next', 'goldenmonths' ) . '</h2><ol class="next-list">';
		foreach ( $steps as $i => $line ) {
			list( $title, $text ) = gm_pair( $line );
			echo '<li><span class="step-num">' . (int) ( $i + 1 ) . '</span><span><b>' . esc_html( $title ) . '</b>' . ( $text ? '<span class="small">' . esc_html( $text ) . '</span>' : '' ) . '</span></li>';
		}
		echo '</ol></section>';
	},
	5
);

/* -------------------------------------------------------------------------
 * My account: add Wishlist and Track order links
 * ---------------------------------------------------------------------- */

add_filter(
	'woocommerce_account_menu_items',
	function ( $items ) {
		$new = array();
		foreach ( $items as $key => $label ) {
			$new[ $key ] = $label;
			if ( 'orders' === $key ) {
				if ( gm_page_url( 'wishlist' ) ) {
					$new['gm-wishlist'] = __( 'Wishlist', 'goldenmonths' );
				}
				if ( gm_page_url( 'track-order' ) ) {
					$new['gm-track'] = __( 'Track an order', 'goldenmonths' );
				}
			}
		}
		return $new;
	}
);

add_filter(
	'woocommerce_get_endpoint_url',
	function ( $url, $endpoint ) {
		if ( 'gm-wishlist' === $endpoint ) {
			return gm_page_url( 'wishlist' );
		}
		if ( 'gm-track' === $endpoint ) {
			return gm_page_url( 'track-order' );
		}
		return $url;
	},
	10,
	2
);

/**
 * Permalink of a page by slug, or empty.
 *
 * @param string $slug Page slug.
 * @return string
 */
function gm_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	return $page ? get_permalink( $page ) : '';
}

// Fewer, clearer checkout fields for India.
add_filter(
	'woocommerce_checkout_fields',
	function ( $fields ) {
		unset( $fields['billing']['billing_company'], $fields['shipping']['shipping_company'] );
		if ( isset( $fields['billing']['billing_phone'] ) ) {
			$fields['billing']['billing_phone']['label']    = __( 'Mobile number (for delivery updates)', 'goldenmonths' );
			$fields['billing']['billing_phone']['required'] = true;
			$fields['billing']['billing_phone']['priority'] = 25;
		}
		if ( isset( $fields['billing']['billing_postcode'] ) ) {
			$fields['billing']['billing_postcode']['label'] = __( 'Pincode', 'goldenmonths' );
		}
		if ( isset( $fields['shipping']['shipping_postcode'] ) ) {
			$fields['shipping']['shipping_postcode']['label'] = __( 'Pincode', 'goldenmonths' );
		}
		if ( isset( $fields['order']['order_comments'] ) ) {
			$fields['order']['order_comments']['label']       = __( 'Delivery instructions', 'goldenmonths' );
			$fields['order']['order_comments']['placeholder'] = __( 'E.g. hospital ward and room, or a landmark', 'goldenmonths' );
		}
		return $fields;
	}
);

// Phone is required and comes right after the name. WooCommerce's address
// script re-applies the default address fields, so set it there too.
add_filter( 'pre_option_woocommerce_checkout_phone_field', fn() => 'required' );
add_filter(
	'woocommerce_default_address_fields',
	function ( $fields ) {
		if ( isset( $fields['phone'] ) ) {
			$fields['phone']['label']    = __( 'Mobile number (for delivery updates)', 'goldenmonths' );
			$fields['phone']['required'] = true;
			$fields['phone']['priority'] = 25;
		}
		if ( isset( $fields['postcode'] ) ) {
			$fields['postcode']['label'] = __( 'Pincode', 'goldenmonths' );
		}
		return $fields;
	}
);
add_filter(
	'woocommerce_get_country_locale',
	function ( $locale ) {
		$locale['IN']['postcode']['label'] = __( 'Pincode', 'goldenmonths' );
		return $locale;
	}
);

// Checkout: payment sits in the left column as step 3, the summary stays on the right.
remove_action( 'woocommerce_checkout_order_review', 'woocommerce_checkout_payment', 20 );
add_action(
	'woocommerce_checkout_after_customer_details',
	function () {
		echo '<div class="checkout-step checkout-pay"><h3>' . esc_html__( 'Payment', 'goldenmonths' ) . '</h3>';
		woocommerce_checkout_payment();
		echo '</div>';
	}
);
add_action(
	'woocommerce_checkout_order_review',
	function () {
		echo '<ul class="bag-trust checkout-trust">';
		echo '<li>' . gm_icon( 'lock', 20 ) . '<span>' . esc_html__( 'Payments are processed by Razorpay. We never see your card details.', 'goldenmonths' ) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
		echo '<li>' . gm_icon( 'chat', 20 ) . '<span>' . esc_html__( 'Stuck?', 'goldenmonths' ) . ' <a class="link" href="' . esc_url( gm_whatsapp_url() ) . '">' . esc_html__( 'WhatsApp us', 'goldenmonths' ) . '</a></span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
		echo '</ul>';
	},
	30
);
// Small photo beside each item in the checkout summary.
add_filter(
	'woocommerce_cart_item_name',
	function ( $name, $item ) {
		if ( ! is_checkout() || empty( $item['data'] ) ) {
			return $name;
		}
		return '<span class="co-item"><span class="co-thumb">' . $item['data']->get_image( 'thumbnail', array( 'sizes' => '56px' ) ) . '<span class="co-qty">' . (int) $item['quantity'] . '</span></span><span class="co-name">' . $name . '</span></span>';
	},
	10,
	2
);
add_filter( 'woocommerce_order_button_text', fn() => __( 'Place order securely', 'goldenmonths' ) );

add_filter( 'woocommerce_product_description_heading', '__return_empty_string' );
add_filter( 'woocommerce_show_page_title', '__return_false' );

/* -------------------------------------------------------------------------
 * Product page buttons: "Add to bag" and "Buy now"
 * ---------------------------------------------------------------------- */

add_filter( 'woocommerce_product_single_add_to_cart_text', fn() => __( 'Add to bag', 'goldenmonths' ) );
add_filter(
	'woocommerce_product_add_to_cart_text',
	function ( $text, $product ) {
		return $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock() ? __( 'Add to bag', 'goldenmonths' ) : $text;
	},
	10,
	2
);

add_action(
	'woocommerce_before_add_to_cart_button',
	function () {
		global $product;
		if ( $product && $product->is_type( 'simple' ) ) {
			// Lets "Buy now" submit the product id too.
			echo '<input type="hidden" name="add-to-cart" value="' . (int) $product->get_id() . '">';
		}
	}
);

add_action(
	'woocommerce_after_add_to_cart_button',
	function () {
		echo '<button type="submit" name="gm_buy_now" value="1" class="btn2 buy-now">' . esc_html__( 'Buy now', 'goldenmonths' ) . '</button>';
	}
);

add_filter( 'woocommerce_add_to_cart_message_html', function ( $message, $products ) {
	$names = array();
	foreach ( (array) $products as $id => $qty ) {
		$names[] = get_the_title( $id );
	}
	return sprintf(
		'<span>%s</span> <a class="btn btn-sm" href="%s">%s</a>',
		esc_html( sprintf( /* translators: %s: product names */ __( 'Added to your bag: %s', 'goldenmonths' ), implode( ', ', $names ) ) ),
		esc_url( wc_get_checkout_url() ),
		esc_html__( 'Checkout', 'goldenmonths' )
	);
}, 10, 2 );

add_filter( 'woocommerce_cart_item_removed_title', fn( $t ) => $t );
add_filter( 'gettext', function ( $translated, $text, $domain ) {
	if ( 'woocommerce' !== $domain ) {
		return $translated;
	}
	$map = array(
		'Cart'                   => __( 'Bag', 'goldenmonths' ),
		'Cart totals'            => __( 'Order summary', 'goldenmonths' ),
		'Proceed to checkout'    => __( 'Checkout securely', 'goldenmonths' ),
		'Update cart'            => __( 'Update bag', 'goldenmonths' ),
		'Your cart is currently empty.' => __( 'Your bag is empty.', 'goldenmonths' ),
		'You may be interested in&hellip;' => __( 'Add to your order', 'goldenmonths' ),
		'View cart'              => __( 'View bag', 'goldenmonths' ),
		'Postcode / ZIP'         => __( 'Pincode', 'goldenmonths' ),
		'PIN Code'               => __( 'Pincode', 'goldenmonths' ),
		'Shipment'               => __( 'Delivery', 'goldenmonths' ),
		'Shipping'               => __( 'Delivery', 'goldenmonths' ),
		'Billing details'        => __( 'Delivery address', 'goldenmonths' ),
		'Billing &amp; Shipping' => __( 'Delivery address', 'goldenmonths' ),
		'Additional information' => __( 'Delivery notes', 'goldenmonths' ),
		'Your order'             => __( 'Your order', 'goldenmonths' ),
	);
	return $map[ $text ] ?? $translated;
}, 10, 3 );

/**
 * The standard GST rate as text, e.g. "18%".
 */
function gm_tax_percent() {
	$rates = class_exists( 'WC_Tax' ) ? WC_Tax::get_rates_for_tax_class( '' ) : array();
	foreach ( $rates as $rate ) {
		return rtrim( rtrim( number_format( (float) $rate->tax_rate, 2 ), '0' ), '.' ) . '%';
	}
	return '';
}

// Customer photo under a product review.
add_action(
	'woocommerce_review_after_comment_text',
	function ( $comment ) {
		$img = gm_review_photo( $comment->comment_ID );
		if ( $img ) {
			echo '<div class="review-media">' . $img . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
	}
);

/**
 * Shows one delivery option: the cheapest courier, named "Standard delivery"
 * (Customizer), with the courier's delivery date when Shiprocket gives one.
 *
 * @param WC_Shipping_Rate[] $rates Rates below the free-delivery amount.
 * @return WC_Shipping_Rate[]
 */
function gm_cheapest_rate( $rates ) {
	if ( ! $rates ) {
		return $rates;
	}
	$keep = null;
	foreach ( $rates as $id => $rate ) {
		if ( null === $keep || (float) $rate->get_cost() < (float) $rates[ $keep ]->get_cost() ) {
			$keep = $id;
		}
	}
	$rate  = $rates[ $keep ];
	$name  = trim( (string) gm_opt( 'ship_label' ) );
	$label = '' !== $name ? $name : __( 'Delivery', 'goldenmonths' );
	// Shiprocket labels read like "Delhivery Surface ( Delivery By Dec 23, 2026)".
	if ( preg_match( '/Delivery By\s+([A-Za-z]{3,9})\s+(\d{1,2})/i', $rate->get_label(), $m ) ) {
		$label = sprintf( /* translators: 1: option name, 2: day, 3: month */ __( '%1$s, by %2$s %3$s', 'goldenmonths' ), $label, $m[2], ucfirst( strtolower( substr( $m[1], 0, 3 ) ) ) );
	} elseif ( 0 === strpos( $rate->get_label(), $label ) ) {
		// Already renamed by the earlier pass of gm_free_delivery_rates: keep its date.
		$label = $rate->get_label();
	}
	$rate->set_label( $label );
	return array( $keep => $rate );
}

/**
 * One short customer review for the bag, preferring products already in it.
 */
function gm_bag_review() {
	if ( ! WC()->cart ) {
		return '';
	}
	$ids = array();
	foreach ( WC()->cart->get_cart() as $item ) {
		$ids[] = (int) $item['product_id'];
	}
	$args = array(
		'post_type'  => 'product',
		'status'     => 'approve',
		'type'       => 'review',
		'number'     => 1,
		'meta_query' => array( array( 'key' => 'rating', 'value' => 5, 'compare' => '>=', 'type' => 'NUMERIC' ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
	);
	$found = $ids ? get_comments( $args + array( 'post__in' => $ids ) ) : array();
	if ( ! $found ) {
		$found = get_comments( $args );
	}
	if ( ! $found ) {
		return '';
	}
	$c = $found[0];
	return '<figure class="bag-quote">' . gm_stars( 5 ) . '<blockquote>' . esc_html( wp_trim_words( $c->comment_content, 22 ) ) . '</blockquote><figcaption class="small">' . esc_html( $c->comment_author . ' · ' . get_the_title( $c->comment_post_ID ) ) . '</figcaption></figure>';
}
add_filter( 'woocommerce_price_trim_zeros', '__return_true' );

// Speed: new uploads and their resized copies are saved as WebP (about half the size of JPEG).
add_filter(
	'image_editor_output_format',
	function ( $formats ) {
		$formats['image/jpeg'] = 'image/webp';
		$formats['image/png']  = 'image/webp';
		return $formats;
	}
);

// When the order qualifies for free delivery, show only that option.
// Runs twice: before shipping plugins such as Shiprocket (which drop every
// rate but their own) and again last, adding a free rate if one was removed.
function gm_free_delivery_rates( $rates ) {
	$min = (float) gm_opt( 'free_ship_min' );
	if ( $min <= 0 || ! WC()->cart ) {
		return $rates;
	}
	$sum = (float) WC()->cart->get_subtotal() - (float) WC()->cart->get_discount_total();
	if ( $sum < $min ) {
		return gm_cheapest_rate( array_filter( $rates, fn( $r ) => 'free_shipping' !== $r->method_id ) );
	}
	$free = array_filter( $rates, fn( $r ) => 'free_shipping' === $r->method_id );
	if ( ! $free ) {
		$rate = new WC_Shipping_Rate( 'free_shipping:gm', __( 'Free delivery', 'goldenmonths' ), 0, array(), 'free_shipping' );
		$free = array( $rate->get_id() => $rate );
	}
	return $free;
}
add_filter( 'woocommerce_package_rates', 'gm_free_delivery_rates', 9 );
add_filter( 'woocommerce_package_rates', 'gm_free_delivery_rates', PHP_INT_MAX );

// The bag doesn't need WooCommerce's "calculate shipping" form: delivery is
// worked out from the address at checkout.
add_filter( 'pre_option_woocommerce_enable_shipping_calc', fn() => 'no' );
add_filter( 'woocommerce_shipping_may_be_available_html', '__return_empty_string' );
add_filter( 'woocommerce_shipping_estimate_html', '__return_empty_string' );
add_filter(
	'gettext_with_context',
	function ( $translated, $text, $context, $domain ) {
		return ( 'woocommerce' === $domain && 'Shipment' === $text ) ? __( 'Delivery', 'goldenmonths' ) : $translated;
	},
	10,
	4
);

/*
 * Create an account: full name, email, mobile, password and confirm password.
 * Customers choose their own password (the form always shows it).
 */
add_filter( 'pre_option_woocommerce_registration_generate_password', fn() => 'no' );

/**
 * A 10-digit Indian mobile number from what was typed (accepts +91 or a 0 in front).
 *
 * @param string $raw Typed value.
 * @return string Ten digits, or '' when it isn't a valid mobile.
 */
function gm_clean_mobile( $raw ) {
	$d = preg_replace( '/\D/', '', (string) $raw );
	if ( 12 === strlen( $d ) && 0 === strpos( $d, '91' ) ) {
		$d = substr( $d, 2 );
	} elseif ( 11 === strlen( $d ) && '0' === $d[0] ) {
		$d = substr( $d, 1 );
	}
	return preg_match( '/^[6-9]\d{9}$/', $d ) ? $d : '';
}

add_filter(
	'woocommerce_process_registration_errors',
	function ( $errors ) {
		// phpcs:disable WordPress.Security.NonceVerification.Missing -- WooCommerce checked the nonce.
		$name  = trim( sanitize_text_field( wp_unslash( $_POST['gm_name'] ?? '' ) ) );
		$phone = sanitize_text_field( wp_unslash( $_POST['gm_phone'] ?? '' ) );
		$pass  = (string) wp_unslash( $_POST['password'] ?? '' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		$pass2 = (string) wp_unslash( $_POST['gm_password2'] ?? '' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		// phpcs:enable
		if ( '' === $name ) {
			$errors->add( 'gm_name', __( 'Please enter your full name.', 'goldenmonths' ) );
		}
		if ( '' === gm_clean_mobile( $phone ) ) {
			$errors->add( 'gm_phone', __( 'Please enter a valid 10-digit mobile number.', 'goldenmonths' ) );
		}
		if ( strlen( $pass ) < 8 ) {
			$errors->add( 'gm_password', __( 'Please choose a password of at least 8 characters.', 'goldenmonths' ) );
		} elseif ( $pass !== $pass2 ) {
			$errors->add( 'gm_password2', __( 'The two passwords don’t match.', 'goldenmonths' ) );
		}
		return $errors;
	}
);

add_action(
	'woocommerce_created_customer',
	function ( $customer_id ) {
		// phpcs:disable WordPress.Security.NonceVerification.Missing
		$name  = trim( sanitize_text_field( wp_unslash( $_POST['gm_name'] ?? '' ) ) );
		$phone = gm_clean_mobile( sanitize_text_field( wp_unslash( $_POST['gm_phone'] ?? '' ) ) );
		// phpcs:enable
		$parts = preg_split( '/\s+/', $name, 2 );
		$first = $parts[0] ?? '';
		$last  = $parts[1] ?? '';
		$customer = new WC_Customer( $customer_id );
		$customer->set_first_name( $first );
		$customer->set_last_name( $last );
		$customer->set_display_name( $name );
		$customer->set_billing_first_name( $first );
		$customer->set_billing_last_name( $last );
		$customer->set_shipping_first_name( $first );
		$customer->set_shipping_last_name( $last );
		if ( $phone ) {
			$customer->set_billing_phone( $phone );
			$customer->set_shipping_phone( $phone );
		}
		$customer->save();
	},
	5
);

/**
 * Old category links keep working after categories are merged or renamed.
 * The map (old slug => new slug) is the option gm_cat_moves, set by the deploy script.
 * Handles /product-category/<old>/ and the Shop page's ?need=<old>.
 */
add_action(
	'template_redirect',
	function () {
		$moves = (array) get_option( 'gm_cat_moves', array() );
		if ( ! $moves ) {
			return;
		}
		$need = isset( $_GET['need'] ) ? sanitize_title( wp_unslash( $_GET['need'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		if ( $need && isset( $moves[ $need ] ) ) {
			wp_safe_redirect( add_query_arg( 'need', $moves[ $need ] ), 301 );
			exit;
		}
		$path = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ), '/' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		if ( preg_match( '#(?:^|/)product-category/([^/]+)/?$#', $path, $m ) ) {
			$old = sanitize_title( $m[1] );
			if ( isset( $moves[ $old ] ) ) {
				$term = get_term_by( 'slug', $moves[ $old ], 'product_cat' );
				if ( $term ) {
					wp_safe_redirect( get_term_link( $term ), 301 );
					exit;
				}
			}
		}
	},
	1
);
