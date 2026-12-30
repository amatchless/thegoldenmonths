<?php
/**
 * Home hero.
 *
 * @package goldenmonths
 * @var array $a
 */

defined( 'ABSPATH' ) || exit;

$card_title = $a['card_title'];
$card_price = gm_price_pair( $a['card_price'], $a['card_mrp'] );
$card_url   = '';
if ( $a['card_product'] && function_exists( 'wc_get_product' ) && ( $p = wc_get_product( $a['card_product'] ) ) ) {
	$card_title = $card_title ? $card_title : $p->get_name();
	$card_price = gm_product_price_html( $p );
	$card_url   = $p->get_permalink();
}
?>
<section class="sec sec-hero <?php echo esc_attr( gm_bg_class( '' ) ); ?>">
	<div class="wrap split">
		<div class="split-text stack-24">
			<?php if ( $a['eyebrow'] ) : ?><p class="eyebrow"><?php echo esc_html( $a['eyebrow'] ); ?></p><?php endif; ?>
			<h1 class="h1"><?php echo esc_html( $a['heading'] ); ?></h1>
			<?php if ( $a['text'] ) : ?><p class="lede"><?php echo esc_html( $a['text'] ); ?></p><?php endif; ?>
			<?php echo gm_buttons( $a ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</div>
		<div class="split-media hero-media">
			<?php echo gm_img( $a['image'], 'gm-wide', array( 'class' => 'heroimg shape-arch', 'loading' => 'eager', 'fetchpriority' => 'high' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<?php if ( $a['card_show'] && ( $card_title || $card_price ) ) : ?>
				<<?php echo $card_url ? 'a href="' . esc_url( $card_url ) . '"' : 'div'; ?> class="herocard">
					<?php if ( $a['card_label'] ) : ?><span class="small"><?php echo esc_html( $a['card_label'] ); ?></span><?php endif; ?>
					<span class="herocard-title"><?php echo esc_html( $card_title ); ?></span>
					<span class="price"><?php echo $card_price; // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
					<?php if ( $a['card_note'] ) : ?><span class="small"><?php echo esc_html( $a['card_note'] ); ?></span><?php endif; ?>
				</<?php echo $card_url ? 'a' : 'div'; ?>>
			<?php endif; ?>
		</div>
	</div>
</section>
