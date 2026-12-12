<?php
/**
 * Order summary rows (inside the summary card on the bag page).
 *
 * @package goldenmonths
 * @version 2.3.6
 */

defined( 'ABSPATH' ) || exit;

$gm_count   = WC()->cart->get_cart_contents_count();
$gm_items   = 0;
$gm_regular = 0;
foreach ( WC()->cart->get_cart() as $gm_item ) {
	$gm_items   += (float) wc_get_price_to_display( $gm_item['data'] ) * $gm_item['quantity'];
	$gm_regular += (float) wc_get_price_to_display( $gm_item['data'], array( 'price' => $gm_item['data']->get_regular_price() ) ) * $gm_item['quantity'];
}
?>
<div class="cart_totals <?php echo WC()->customer->has_calculated_shipping() ? 'calculated_shipping' : ''; ?>">
	<?php do_action( 'woocommerce_before_cart_totals' ); ?>
	<table class="summary-table" role="presentation">
		<tr class="cart-subtotal">
			<th><?php echo esc_html( sprintf( /* translators: %d: item count */ __( 'Items (%d)', 'goldenmonths' ), $gm_count ) ); ?></th>
			<td><?php wc_cart_totals_subtotal_html(); ?></td>
		</tr>
		<?php if ( $gm_regular > $gm_items ) : ?>
			<tr class="mrp-saving">
				<th><?php esc_html_e( 'You save on MRP', 'goldenmonths' ); ?></th>
				<td><?php echo wp_kses_post( wc_price( $gm_regular - $gm_items ) ); ?></td>
			</tr>
		<?php endif; ?>
		<?php foreach ( WC()->cart->get_coupons() as $code => $coupon ) : ?>
			<tr class="cart-discount coupon-<?php echo esc_attr( sanitize_title( $code ) ); ?>">
				<th><?php wc_cart_totals_coupon_label( $coupon ); ?></th>
				<td><?php wc_cart_totals_coupon_html( $coupon ); ?></td>
			</tr>
		<?php endforeach; ?>
		<?php foreach ( WC()->cart->get_fees() as $fee ) : ?>
			<tr class="fee">
				<th><?php echo esc_html( $fee->name ); ?></th>
				<td><?php wc_cart_totals_fee_html( $fee ); ?></td>
			</tr>
		<?php endforeach; ?>
		<?php if ( WC()->cart->needs_shipping() && WC()->cart->show_shipping() ) : ?>
			<?php do_action( 'woocommerce_cart_totals_before_shipping' ); ?>
			<?php wc_cart_totals_shipping_html(); ?>
			<?php do_action( 'woocommerce_cart_totals_after_shipping' ); ?>
		<?php else : ?>
			<tr class="shipping-note">
				<th><?php esc_html_e( 'Delivery', 'goldenmonths' ); ?></th>
				<td><?php esc_html_e( 'Calculated at checkout', 'goldenmonths' ); ?></td>
			</tr>
		<?php endif; ?>
		<?php if ( wc_tax_enabled() && ! WC()->cart->display_prices_including_tax() ) : ?>
			<?php foreach ( WC()->cart->get_tax_totals() as $gm_tax ) : ?>
				<tr class="tax-rate">
					<th><?php echo esc_html( $gm_tax->label . ' (' . gm_tax_percent() . ')' ); ?></th>
					<td><?php echo wp_kses_post( $gm_tax->formatted_amount ); ?></td>
				</tr>
			<?php endforeach; ?>
		<?php endif; ?>
		<?php do_action( 'woocommerce_cart_totals_before_order_total' ); ?>
		<tr class="order-total">
			<th><?php esc_html_e( 'Total', 'goldenmonths' ); ?></th>
			<td><?php wc_cart_totals_order_total_html(); ?></td>
		</tr>
		<?php do_action( 'woocommerce_cart_totals_after_order_total' ); ?>
	</table>
	<?php if ( gm_opt( 'tax_note' ) && ! ( wc_tax_enabled() && ! WC()->cart->display_prices_including_tax() ) ) : ?><p class="small summary-note"><?php echo esc_html( gm_opt( 'tax_note' ) ); ?></p><?php endif; ?>
	<div class="wc-proceed-to-checkout">
		<?php do_action( 'woocommerce_proceed_to_checkout' ); ?>
	</div>
	<?php if ( gm_opt( 'bag_pay_note' ) ) : ?><p class="small summary-pay"><?php echo esc_html( gm_opt( 'bag_pay_note' ) ); ?></p><?php endif; ?>
	<?php do_action( 'woocommerce_after_cart_totals' ); ?>
</div>
