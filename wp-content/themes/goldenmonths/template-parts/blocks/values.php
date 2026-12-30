<?php
/**
 * Heading with points.
 *
 * @package goldenmonths
 * @var array $a
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="sec <?php echo esc_attr( gm_bg_class( $a['background'] ) ); ?>">
	<div class="wrap split split-top">
		<?php echo gm_section_head( $a, 'h2', 'head split-text' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<div class="split-media value-list">
			<?php foreach ( $a['items'] as $item ) : ?>
				<div class="value">
					<h3 class="h3"><?php echo esc_html( $item['title'] ); ?></h3>
					<?php if ( $item['text'] ) : ?><p class="body"><?php echo esc_html( $item['text'] ); ?></p><?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
