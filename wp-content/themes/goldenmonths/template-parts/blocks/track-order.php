<?php
/**
 * Track my order: WooCommerce's order lookup inside the designed layout.
 * The Shiprocket plugin adds courier tracking to the order details it shows.
 *
 * @package goldenmonths
 * @var array $a
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="sec sec-pagehero">
	<div class="wrap with-side">
		<div class="side stack-20">
			<?php echo gm_page_breadcrumbs(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<h1 class="h1p"><?php echo esc_html( $a['heading'] ); ?></h1>
			<?php if ( $a['text'] ) : ?><p class="lede"><?php echo esc_html( $a['text'] ); ?></p><?php endif; ?>
		</div>
		<div class="main track-box">
			<?php
			if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
				echo '<div class="card small">' . esc_html__( 'The order lookup form shows here on the live page.', 'goldenmonths' ) . '</div>';
			} elseif ( class_exists( 'WooCommerce' ) ) {
				echo do_shortcode( '[woocommerce_order_tracking]' );
			}
			?>
		</div>
	</div>
</section>
