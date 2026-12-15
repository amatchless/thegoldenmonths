<?php
/**
 * Founder quote.
 *
 * @package goldenmonths
 * @var array $a
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="sec <?php echo esc_attr( gm_bg_class( $a['background'] ) ); ?>">
	<div class="wrap split split-founder">
		<?php echo gm_img( $a['image'], 'gm-wide', array( 'class' => 'founder-img' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<div class="split-text stack-20">
			<?php if ( $a['eyebrow'] ) : ?><p class="eyebrow"><?php echo esc_html( $a['eyebrow'] ); ?></p><?php endif; ?>
			<blockquote class="quote-lg"><?php echo esc_html( $a['quote'] ); ?></blockquote>
			<?php if ( $a['text'] ) : ?><p class="body-lg"><?php echo esc_html( $a['text'] ); ?></p><?php endif; ?>
			<?php if ( $a['name'] ) : ?><span class="strong"><?php echo esc_html( $a['name'] ); ?></span><?php endif; ?>
			<?php if ( $a['link_label'] && $a['link_url'] ) : ?><a class="strong" href="<?php echo esc_url( gm_url( $a['link_url'] ) ); ?>"><?php echo esc_html( $a['link_label'] ); ?></a><?php endif; ?>
		</div>
	</div>
</section>
