<?php
/**
 * Checkout button on the bag page.
 *
 * @package goldenmonths
 * @version 7.0.1
 */

defined( 'ABSPATH' ) || exit;
?>
<a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="checkout-button btn btn-block wc-forward"><?php echo gm_icon( 'lock', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php esc_html_e( 'Checkout securely', 'goldenmonths' ); ?></span></a>
