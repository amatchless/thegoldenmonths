<?php
/**
 * Bag page in the design's layout: items on the left, order summary (with the
 * coupon box) on the right, "Add to your order" suggestions under the items.
 * Keeps WooCommerce's form, classes and hooks so its bag script still works.
 *
 * @package goldenmonths
 * @version 11.3.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_cart' );

// Free delivery progress: items after discounts, before GST.
$gm_free_min  = (float) gm_opt( 'free_ship_min' );
$gm_order_sum = (float) WC()->cart->get_subtotal() - (float) WC()->cart->get_discount_total();
$gm_to_free   = max( 0, $gm_free_min - $gm_order_sum );
?>
<form class="woocommerce-cart-form bag" action="<?php echo esc_url( wc_get_cart_url() ); ?>" method="post">
	<div class="bag-main">
		<div class="bag-top">
			<?php if ( $gm_free_min > 0 && $gm_to_free <= 0 && gm_opt( 'bag_free_note' ) ) : ?>
				<p class="bag-banner"><?php echo gm_icon( 'truck', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( gm_opt( 'bag_free_note' ) ); ?></span></p>
			<?php elseif ( $gm_free_min > 0 && $gm_to_free > 0 && gm_opt( 'bag_progress_note' ) ) : ?>
				<div class="bag-banner bag-progress">
					<?php echo gm_icon( 'truck', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<span class="stack-8">
						<span><?php echo wp_kses_post( str_replace( '{amount}', '<b>' . wc_price( $gm_to_free ) . '</b>', esc_html( gm_opt( 'bag_progress_note' ) ) ) ); ?></span>
						<span class="progress" role="progressbar" aria-label="<?php esc_attr_e( 'Progress to free delivery', 'goldenmonths' ); ?>" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?php echo (int) round( 100 * $gm_order_sum / $gm_free_min ); ?>"><span style="width:<?php echo (int) round( 100 * $gm_order_sum / $gm_free_min ); ?>%"></span></span>
					</span>
				</div>
			<?php endif; ?>
			<a class="link bag-keep" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Keep shopping', 'goldenmonths' ); ?></a>
		</div>

		<?php do_action( 'woocommerce_before_cart_table' ); ?>

		<ul class="bag-items woocommerce-cart-form__contents">
			<?php do_action( 'woocommerce_before_cart_contents' ); ?>
			<?php
			foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
				$_product   = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
				$product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );
				if ( ! $_product || ! $_product->exists() || $cart_item['quantity'] <= 0 || ! apply_filters( 'woocommerce_cart_item_visible', true, $cart_item, $cart_item_key ) ) {
					continue;
				}
				$product_name      = apply_filters( 'woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key );
				$product_permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
				$thumbnail         = apply_filters( 'woocommerce_cart_item_thumbnail', $_product->get_image( 'woocommerce_thumbnail' ), $cart_item, $cart_item_key );
				$parent            = wc_get_product( $product_id );
				$line              = $parent && $_product->is_type( 'variation' ) ? implode( ' · ', array_filter( array_map( 'wc_clean', $_product->get_variation_attributes( false ) ) ) ) : '';
				if ( ! $line && $parent ) {
					$line = (string) get_post_meta( $product_id, '_gm_choice_line', true );
				}
				if ( ! $line && $parent && function_exists( 'gm_product_need_label' ) ) {
					$line = gm_product_need_label( $parent );
				}
				$unit    = (float) wc_get_price_to_display( $_product );
				$regular = (float) wc_get_price_to_display( $_product, array( 'price' => $_product->get_regular_price() ) );
				$qty     = (int) $cart_item['quantity'];
				?>
				<li class="bag-item woocommerce-cart-form__cart-item <?php echo esc_attr( apply_filters( 'woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key ) ); ?>">
					<div class="bag-thumb">
						<?php echo $product_permalink ? '<a href="' . esc_url( $product_permalink ) . '" tabindex="-1" aria-hidden="true">' . $thumbnail . '</a>' : $thumbnail; // phpcs:ignore WordPress.Security.EscapeOutput ?>
					</div>
					<div class="bag-info">
						<div class="bag-head">
							<div class="stack-4">
								<h2 class="bag-name"><?php echo $product_permalink ? '<a href="' . esc_url( $product_permalink ) . '">' . wp_kses_post( $product_name ) . '</a>' : wp_kses_post( $product_name ); ?></h2>
								<?php if ( $line ) : ?><p class="small"><?php echo esc_html( $line ); ?></p><?php endif; ?>
								<?php echo wc_get_formatted_cart_item_data( $cart_item ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
								<?php do_action( 'woocommerce_after_cart_item_name', $cart_item, $cart_item_key ); ?>
							</div>
							<p class="bag-price product-subtotal">
								<?php echo apply_filters( 'woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal( $_product, $qty ), $cart_item, $cart_item_key ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
								<?php if ( $regular > $unit ) : ?><s class="small"><?php echo wp_kses_post( wc_price( $regular * $qty ) ); ?></s><?php endif; ?>
							</p>
						</div>
						<div class="bag-actions">
							<div class="product-quantity">
								<?php
								$qty_html = woocommerce_quantity_input(
									array(
										'input_name'   => "cart[{$cart_item_key}][qty]",
										'input_value'  => $qty,
										'max_value'    => $_product->is_sold_individually() ? 1 : $_product->get_max_purchase_quantity(),
										'min_value'    => $_product->is_sold_individually() ? 1 : 0,
										'product_name' => $product_name,
									),
									$_product,
									false
								);
								echo apply_filters( 'woocommerce_cart_item_quantity', $qty_html, $cart_item_key, $cart_item ); // phpcs:ignore WordPress.Security.EscapeOutput
								?>
							</div>
							<span class="product-remove">
								<?php
								echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput
									'woocommerce_cart_item_remove_link',
									sprintf(
										'<a role="button" href="%s" class="bag-link" aria-label="%s" data-product_id="%s" data-product_sku="%s">%s</a>',
										esc_url( wc_get_cart_remove_url( $cart_item_key ) ),
										/* translators: %s: product name */
										esc_attr( sprintf( __( 'Remove %s from your bag', 'goldenmonths' ), wp_strip_all_tags( $product_name ) ) ),
										esc_attr( $product_id ),
										esc_attr( $_product->get_sku() ),
										esc_html__( 'Remove', 'goldenmonths' )
									),
									$cart_item_key
								);
								?>
							</span>
							<?php if ( function_exists( 'gm_wishlist_button' ) ) : ?>
								<?php $gm_on = function_exists( 'gm_wishlist_ids' ) && in_array( (int) $product_id, array_map( 'intval', gm_wishlist_ids() ), true ); ?>
								<button type="button" class="bag-link wish-text<?php echo $gm_on ? ' on' : ''; ?>" data-wish="<?php echo (int) $product_id; ?>" aria-pressed="<?php echo $gm_on ? 'true' : 'false'; ?>"><?php esc_html_e( 'Save to wishlist', 'goldenmonths' ); ?></button>
							<?php endif; ?>
						</div>
					</div>
				</li>
				<?php
			}
			do_action( 'woocommerce_cart_contents' );
			?>
		</ul>
		<div class="bag-update">
			<button type="submit" class="btn2 btn-sm" name="update_cart" value="<?php esc_attr_e( 'Update bag', 'goldenmonths' ); ?>"><?php esc_html_e( 'Update bag', 'goldenmonths' ); ?></button>
			<?php do_action( 'woocommerce_cart_actions' ); ?>
			<?php wp_nonce_field( 'woocommerce-cart', 'woocommerce-cart-nonce' ); ?>
		</div>
		<?php do_action( 'woocommerce_after_cart_contents' ); ?>
		<?php do_action( 'woocommerce_after_cart_table' ); ?>
		<?php gm_bag_suggestions(); ?>
	</div>

	<aside class="bag-side">
		<div class="card bag-summary">
			<h2 class="bag-summary-title"><?php esc_html_e( 'Order summary', 'goldenmonths' ); ?></h2>
			<?php if ( wc_coupons_enabled() ) : ?>
				<div class="coupon">
					<label for="coupon_code" class="field"><?php esc_html_e( 'Coupon code', 'goldenmonths' ); ?></label>
					<div class="coupon-row">
						<?php $gm_won = function_exists( 'gm_popup_won_code' ) ? gm_popup_won_code() : ''; ?>
						<input type="text" name="coupon_code" class="input" id="coupon_code" value="<?php echo esc_attr( strtoupper( $gm_won ) ); ?>" placeholder="<?php esc_attr_e( 'Enter code', 'goldenmonths' ); ?>" autocomplete="off">
						<button type="submit" class="btn2" name="apply_coupon" value="<?php esc_attr_e( 'Apply', 'goldenmonths' ); ?>"><?php esc_html_e( 'Apply', 'goldenmonths' ); ?></button>
					</div>
					<?php if ( $gm_won ) : ?>
						<p class="small muted coupon-won"><?php esc_html_e( 'Your prize code is filled in. Tap Apply to use it.', 'goldenmonths' ); ?></p>
					<?php endif; ?>
					<?php do_action( 'woocommerce_cart_coupon' ); ?>
				</div>
			<?php endif; ?>
			<?php woocommerce_cart_totals(); ?>
		</div>
		<?php echo gm_bag_review(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<ul class="bag-trust">
			<li><?php echo gm_icon( 'return', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php esc_html_e( '7-day returns or exchange on unopened items', 'goldenmonths' ); ?></span></li>
			<?php if ( gm_opt( 'whatsapp' ) ) : ?>
				<li><?php echo gm_icon( 'chat', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php esc_html_e( 'Questions?', 'goldenmonths' ); ?> <a class="link" href="<?php echo esc_url( gm_whatsapp_url() ); ?>"><?php esc_html_e( 'WhatsApp us', 'goldenmonths' ); ?></a></span></li>
			<?php endif; ?>
		</ul>
	</aside>
</form>

<?php do_action( 'woocommerce_before_cart_collaterals' ); ?>
<?php do_action( 'woocommerce_after_cart' ); ?>
