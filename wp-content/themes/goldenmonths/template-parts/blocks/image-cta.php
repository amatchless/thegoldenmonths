<?php
/**
 * Photo with call to action (dark card).
 *
 * @package goldenmonths
 * @var array $a
 */

defined( 'ABSPATH' ) || exit;

$product = ( $a['product'] && function_exists( 'wc_get_product' ) ) ? wc_get_product( $a['product'] ) : null;
?>
<section class="sec">
	<div class="wrap">
		<div class="image-cta<?php echo $a['flip'] ? ' is-flipped' : ''; ?>">
			<?php echo gm_img( $a['image'], 'gm-wide', array( 'class' => 'image-cta-img' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<div class="image-cta-body stack-16">
				<?php if ( $a['label'] ) : ?><span class="eyebrow"><?php echo esc_html( $a['label'] ); ?></span><?php endif; ?>
				<span class="h3-lg"><?php echo esc_html( $a['heading'] ); ?></span>
				<?php if ( $a['text'] ) : ?><span class="intro"><?php echo esc_html( $a['text'] ); ?></span><?php endif; ?>
				<?php
				if ( $product ) {
					echo gm_add_to_cart_button( $product, 'btn self-start', $a['btn_label'] ); // phpcs:ignore WordPress.Security.EscapeOutput
				} elseif ( $a['btn_label'] && $a['btn_url'] ) {
					echo '<a class="btn self-start" href="' . esc_url( gm_url( $a['btn_url'] ) ) . '">' . esc_html( $a['btn_label'] ) . '</a>';
				}
				?>
			</div>
		</div>
	</div>
</section>
