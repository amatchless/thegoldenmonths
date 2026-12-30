<?php
/**
 * Product grid.
 *
 * @package goldenmonths
 * @var array $a
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'wc_get_products' ) ) {
	return;
}
$products = gm_query_products( $a );
if ( ! $products ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="wrap small">' . esc_html__( 'No products match yet. Add products in WooCommerce, or change "Which products".', 'goldenmonths' ) . '</p>';
	}
	return;
}
?>
<section class="sec <?php echo esc_attr( gm_bg_class( $a['background'] ) ); ?>">
	<div class="wrap stack-28">
		<?php echo gm_section_head_row( $a ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<div class="product-grid">
			<?php
			foreach ( $products as $product ) {
				echo gm_product_card( $product ); // phpcs:ignore WordPress.Security.EscapeOutput
			}
			?>
		</div>
	</div>
</section>
