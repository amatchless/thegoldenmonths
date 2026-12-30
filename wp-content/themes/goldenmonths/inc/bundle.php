<?php
/**
 * "Frequently bought together" offer on single products (never on kits).
 * Adding the product with one or more of its suggestions gives a discount on the
 * whole order (Customizer > The Golden Months > Bought-together offer). The
 * suggestions are set per product in "Product page sections"; when empty, the
 * product's Cross-sells are used.
 *
 * @package goldenmonths
 */

defined( 'ABSPATH' ) || exit;

/**
 * Is this product a kit (kits never show the offer or count towards it)?
 *
 * @param WC_Product|int $product Product.
 * @return bool
 */
function gm_is_kit( $product ) {
	$id  = is_object( $product ) ? $product->get_id() : (int) $product;
	$par = wp_get_post_parent_id( $id );
	$cat = sanitize_title( gm_opt( 'bundle_kit_cat' ) );
	return $cat && has_term( $cat, 'product_cat', $par ? $par : $id );
}

/**
 * Discount percentage, 0 when the offer is off.
 *
 * @return float
 */
function gm_bundle_percent() {
	if ( ! gm_opt( 'bundle_enable' ) ) {
		return 0;
	}
	return max( 0, min( 90, (float) gm_opt( 'bundle_percent' ) ) );
}

/**
 * Suggested products shown with a product.
 *
 * @param WC_Product $product Product.
 * @return WC_Product[]
 */
function gm_bundle_products( $product ) {
	if ( ! gm_bundle_percent() || gm_is_kit( $product ) ) {
		return array();
	}
	$ids = (array) get_post_meta( $product->get_id(), '_gm_bundle_with', true );
	if ( ! array_filter( $ids ) ) {
		$ids = $product->get_cross_sell_ids();
	}
	$out = array();
	foreach ( array_unique( array_map( 'absint', $ids ) ) as $id ) {
		$p = wc_get_product( $id );
		if ( $p && $id !== $product->get_id() && $p->is_type( 'simple' ) && $p->is_purchasable() && $p->is_in_stock() && $p->is_visible() && ! gm_is_kit( $p ) ) {
			$out[] = $p;
		}
	}
	return array_slice( $out, 0, 3 );
}

/**
 * The box on the product page.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function gm_bundle_box( $product ) {
	$extras = gm_bundle_products( $product );
	if ( ! $extras || ! $product->is_type( 'simple' ) || ! $product->is_purchasable() || ! $product->is_in_stock() ) {
		return '';
	}
	$pct  = gm_bundle_percent();
	$all  = array_merge( array( $product ), $extras );
	$note = str_replace( '{percent}', wc_format_localized_decimal( $pct ), gm_opt( 'bundle_note' ) );
	ob_start();
	?>
	<form class="bundle card" method="post" action="<?php echo esc_url( $product->get_permalink() ); ?>" data-bundle data-percent="<?php echo esc_attr( $pct ); ?>">
		<?php wp_nonce_field( 'gm_bundle', 'gm_bundle_nonce' ); ?>
		<input type="hidden" name="gm_bundle_main" value="<?php echo (int) $product->get_id(); ?>">
		<div class="stack-4">
			<h2 class="bundle-title"><?php echo esc_html( gm_opt( 'bundle_heading' ) ); ?></h2>
			<?php if ( $note ) : ?><p class="small bundle-offer"><?php echo esc_html( $note ); ?></p><?php endif; ?>
		</div>
		<ul class="bundle-list">
			<?php foreach ( $all as $i => $p ) : $main = 0 === $i; ?>
				<li class="bundle-item">
					<label class="bundle-row">
						<input type="checkbox" name="gm_bundle_ids[]" value="<?php echo (int) $p->get_id(); ?>" data-price="<?php echo esc_attr( wc_get_price_to_display( $p ) ); ?>" data-gm-item="<?php echo esc_attr( gm_item_json( $p ) ); ?>"<?php echo $main ? ' checked disabled' : ''; ?>>
						<?php echo $p->get_image( 'thumbnail', array( 'class' => 'bundle-img', 'alt' => '', 'sizes' => '72px' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<span class="bundle-name">
							<?php echo $main ? '<span class="small">' . esc_html__( 'This item:', 'goldenmonths' ) . '</span> ' : ''; ?><?php echo esc_html( $p->get_name() ); ?>
							<span class="price"><?php echo wp_kses_post( gm_product_price_html( $p ) ); ?></span>
						</span>
					</label>
					<?php if ( ! $main ) : ?><a class="small bundle-link" href="<?php echo esc_url( $p->get_permalink() ); ?>"><?php esc_html_e( 'View', 'goldenmonths' ); ?><span class="screen-reader-text"> <?php echo esc_html( $p->get_name() ); ?></span></a><?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
		<div class="bundle-foot">
			<p class="bundle-total" aria-live="polite">
				<span class="small" data-bundle-count></span>
				<span><b data-bundle-total><?php echo wp_kses_post( wc_price( wc_get_price_to_display( $product ) ) ); ?></b> <s class="small" data-bundle-was hidden></s></span>
			</p>
			<button type="submit" class="btn" name="gm_bundle_add" value="1" data-bundle-btn disabled><?php echo esc_html( gm_opt( 'bundle_button' ) ); ?></button>
		</div>
	</form>
	<?php
	return ob_get_clean();
}

// Add the product and the ticked suggestions, all marked as one bundle.
add_action(
	'wp_loaded',
	function () {
		if ( empty( $_POST['gm_bundle_add'] ) || ! function_exists( 'WC' ) || ! WC()->cart ) {
			return;
		}
		if ( ! isset( $_POST['gm_bundle_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['gm_bundle_nonce'] ), 'gm_bundle' ) ) {
			wc_add_notice( __( 'Sorry, that didn’t go through. Please try again.', 'goldenmonths' ), 'error' );
			return;
		}
		$main    = wc_get_product( absint( $_POST['gm_bundle_main'] ?? 0 ) );
		$allowed = $main ? array_map( fn( $p ) => $p->get_id(), gm_bundle_products( $main ) ) : array();
		$picked  = array_values( array_intersect( $allowed, array_map( 'absint', (array) wp_unslash( $_POST['gm_bundle_ids'] ?? array() ) ) ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		if ( ! $main || ! $picked ) {
			wc_add_notice( __( 'Tick at least one more product to get the offer.', 'goldenmonths' ), 'error' );
			return;
		}
		$token = $main->get_id();
		$added = array();
		foreach ( array_merge( array( $main->get_id() ), $picked ) as $id ) {
			if ( WC()->cart->add_to_cart( $id, 1, 0, array(), array( 'gm_bundle' => $token ) ) ) {
				$added[ $id ] = 1;
			}
		}
		if ( $added ) {
			wc_add_to_cart_message( $added, true );
		}
		wp_safe_redirect( wc_get_cart_url() );
		exit;
	},
	25
);

/**
 * Does the cart hold a complete bundle (the product plus one or more of its suggestions)?
 *
 * @param WC_Cart $cart Cart.
 * @return bool
 */
function gm_cart_has_bundle( $cart ) {
	$groups = array();
	foreach ( $cart->get_cart() as $item ) {
		if ( ! empty( $item['gm_bundle'] ) && ! gm_is_kit( $item['product_id'] ) ) {
			$groups[ (int) $item['gm_bundle'] ][ (int) $item['product_id'] ] = true;
		}
	}
	foreach ( $groups as $main => $ids ) {
		if ( isset( $ids[ $main ] ) && count( $ids ) > 1 ) {
			return true;
		}
	}
	return false;
}

// The discount: a percentage of the whole order (after any coupon).
add_action(
	'woocommerce_cart_calculate_fees',
	function ( $cart ) {
		$pct = gm_bundle_percent();
		if ( ! $pct || ! gm_cart_has_bundle( $cart ) ) {
			return;
		}
		$base = (float) $cart->get_subtotal() + (float) $cart->get_subtotal_tax() - (float) $cart->get_discount_total() - (float) $cart->get_discount_tax();
		$off  = round( $base * $pct / 100, wc_get_price_decimals() );
		if ( $off > 0 ) {
			$cart->add_fee( sprintf( '%s (%s%%)', gm_opt( 'bundle_label' ), wc_format_localized_decimal( $pct ) ), -$off, false );
		}
	}
);

// Show which bag lines are part of the offer.
add_filter(
	'woocommerce_get_item_data',
	function ( $data, $item ) {
		if ( ! empty( $item['gm_bundle'] ) && gm_cart_has_bundle( WC()->cart ) ) {
			$data[] = array( 'key' => __( 'Offer', 'goldenmonths' ), 'value' => gm_opt( 'bundle_label' ) );
		}
		return $data;
	},
	10,
	2
);
