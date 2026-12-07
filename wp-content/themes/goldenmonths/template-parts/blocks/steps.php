<?php
/**
 * Numbered steps.
 *
 * @package goldenmonths
 * @var array $a
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="sec <?php echo esc_attr( gm_bg_class( $a['background'] ) ); ?>"<?php echo gm_anchor( $a['anchor'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<div class="wrap stack-32">
		<?php if ( $a['heading'] ) : ?><h2 class="h2"><?php echo esc_html( $a['heading'] ); ?></h2><?php endif; ?>
		<ol class="steps">
			<?php foreach ( $a['items'] as $i => $item ) : ?>
				<li class="step">
					<span class="step-num" aria-hidden="true"><?php echo (int) $i + 1; ?></span>
					<h3 class="h3"><?php echo esc_html( $item['title'] ); ?></h3>
					<?php if ( $item['text'] ) : ?><p class="body"><?php echo esc_html( $item['text'] ); ?></p><?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
