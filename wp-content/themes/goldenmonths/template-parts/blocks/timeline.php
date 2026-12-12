<?php
/**
 * Week-by-week timeline.
 *
 * @package goldenmonths
 * @var array $a
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="sec <?php echo esc_attr( gm_bg_class( $a['background'] ) ); ?>">
	<div class="wrap stack-40">
		<?php echo gm_section_head( $a, 'h2', 'head head-narrow' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<ol class="timeline">
			<?php foreach ( $a['items'] as $item ) : ?>
				<li class="tl-step">
					<span class="tl-dot" aria-hidden="true"></span>
					<span class="tl-label"><?php echo esc_html( $item['label'] ); ?></span>
					<span class="tl-title"><?php echo esc_html( $item['title'] ); ?></span>
					<?php if ( $item['text'] ) : ?><span class="tl-text"><?php echo esc_html( $item['text'] ); ?></span><?php endif; ?>
					<?php
					$img = gm_img( $item['image'], 'gm-card', array( 'class' => 'tl-img' ) );
					if ( $img ) {
						echo $item['url'] ? '<a href="' . esc_url( gm_url( $item['url'] ) ) . '">' . $img . '</a>' : $img; // phpcs:ignore WordPress.Security.EscapeOutput
					}
					?>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
