<?php
/**
 * Shop by need tiles.
 *
 * @package goldenmonths
 * @var array $a
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="sec <?php echo esc_attr( gm_bg_class( $a['background'] ) ); ?>">
	<div class="wrap stack-28">
		<?php echo gm_section_head_row( $a ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<div class="tile-grid">
			<?php foreach ( $a['items'] as $item ) : ?>
				<a class="need-tile<?php echo $item['dark'] ? ' is-dark' : ''; ?><?php echo ! empty( $item['image'] ) ? ' has-img' : ''; ?>" href="<?php echo esc_url( gm_url( $item['url'] ) ); ?>">
					<?php if ( ! empty( $item['image'] ) ) : ?><?php echo gm_img( $item['image'], 'gm-card-sm', array( 'class' => 'need-img', 'sizes' => '(max-width: 700px) 45vw, 200px' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php endif; ?>
					<span class="need-title"><?php echo esc_html( $item['title'] ); ?></span>
					<?php if ( $item['text'] ) : ?><span class="need-text"><?php echo esc_html( $item['text'] ); ?></span><?php endif; ?>
					<?php if ( $item['cta'] ) : ?><span class="need-cta"><?php echo esc_html( $item['cta'] ); ?></span><?php endif; ?>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
