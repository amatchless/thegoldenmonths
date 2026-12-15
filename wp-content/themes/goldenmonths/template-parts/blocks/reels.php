<?php
/**
 * Videos and reels.
 *
 * @package goldenmonths
 * @var array $a
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="sec bg-dark">
	<div class="wrap stack-32">
		<?php echo gm_section_head_row( $a ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<div class="reel-grid">
			<?php
			foreach ( $a['items'] as $item ) :
				$tag  = $item['tag'];
				$href = $item['link'];
				if ( $item['product'] && function_exists( 'wc_get_product' ) && ( $p = wc_get_product( $item['product'] ) ) ) {
					$tag = $p->get_name() . ' · ' . wp_strip_all_tags( wc_price( (float) $p->get_price(), array( 'decimals' => 0 ) ) );
				}
				$video = gm_url( $item['video'] );
				$tagname = $video ? 'button type="button" data-reel="' . esc_url( $video ) . '"' : ( $href ? 'a href="' . esc_url( gm_url( $href ) ) . '" target="_blank" rel="noopener"' : 'div' );
				$close   = strtok( $tagname, ' ' );
				?>
				<<?php echo $tagname; // phpcs:ignore WordPress.Security.EscapeOutput ?> class="reel" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: video title */ __( 'Play video: %s', 'goldenmonths' ), $item['title'] ) ); ?>">
					<?php echo gm_img( $item['image'], 'gm-card', array( 'class' => 'reel-img', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<span class="reel-shade" aria-hidden="true"></span>
					<span class="reel-inner">
						<span class="reel-play" aria-hidden="true"><?php echo gm_icon( 'play', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
						<span class="reel-meta">
							<span class="reel-title"><?php echo esc_html( $item['title'] ); ?></span>
							<?php if ( $tag ) : ?><span class="reel-tag"><?php echo esc_html( $tag ); ?></span><?php endif; ?>
						</span>
					</span>
				</<?php echo esc_html( $close ); ?>>
			<?php endforeach; ?>
		</div>
	</div>
</section>
