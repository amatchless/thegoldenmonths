<?php
/**
 * Product callout inside an article.
 *
 * @package goldenmonths
 * @var array $a
 */

defined( 'ABSPATH' ) || exit;

$product = ( $a['product'] && function_exists( 'wc_get_product' ) ) ? wc_get_product( $a['product'] ) : null;
if ( ! $product ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="small">' . esc_html__( 'Pick a product in the panel on the right.', 'goldenmonths' ) . '</p>';
	}
	return;
}
$title = $a['title'] ? $a['title'] : $product->get_name();
$text  = $a['text'] ? $a['text'] : wp_strip_all_tags( $product->get_short_description() );
?>
<aside class="callout">
	<?php echo $product->get_image( 'thumbnail', array( 'class' => 'callout-img', 'alt' => '', 'sizes' => '72px' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
	<span class="callout-body">
		<b><a href="<?php echo esc_url( $product->get_permalink() ); ?>"><?php echo esc_html( $title ); ?></a></b>
		<span class="small"><?php echo esc_html( $text ); ?> <?php echo wp_kses_post( gm_product_price_html( $product ) ); ?></span>
	</span>
	<?php echo gm_add_to_cart_button( $product, 'btn btn-sm' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
</aside>
