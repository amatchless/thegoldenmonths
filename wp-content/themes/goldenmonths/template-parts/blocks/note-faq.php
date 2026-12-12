<?php
/**
 * Text with list + questions.
 *
 * @package goldenmonths
 * @var array $a
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="sec <?php echo esc_attr( gm_bg_class( $a['background'] ) ); ?>">
	<div class="wrap split split-top">
		<div class="split-text stack-16">
			<h2 class="h2"><?php echo esc_html( $a['heading'] ); ?></h2>
			<?php if ( $a['text'] ) : ?><p class="body"><?php echo esc_html( $a['text'] ); ?></p><?php endif; ?>
			<?php if ( $a['list'] ) : ?>
				<ul class="quote-list">
					<?php foreach ( gm_lines( $a['list'] ) as $line ) : ?><li><?php echo esc_html( $line ); ?></li><?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
		<div class="split-media"><?php echo gm_faq_list( $a['faqs'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
	</div>
</section>
