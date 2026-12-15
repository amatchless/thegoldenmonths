<?php
/**
 * Kits side by side.
 *
 * @package goldenmonths
 * @var array $a
 */

defined( 'ABSPATH' ) || exit;
$compact = 'compact' === $a['layout'];
?>
<section class="sec <?php echo esc_attr( gm_bg_class( $a['background'] ) ); ?>"<?php echo gm_anchor( $a['anchor'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<div class="wrap stack-32">
		<?php echo gm_section_head( $a, 'h2', 'head' . ( 'center' === $a['align'] ? ' head-center' : '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<div class="kit-row">
			<?php
			foreach ( $a['items'] as $item ) :
				$product = ( $item['product'] && function_exists( 'wc_get_product' ) ) ? wc_get_product( $item['product'] ) : null;
				$title   = $item['title'] ? $item['title'] : ( $product ? $product->get_name() : '' );
				$price   = $product ? gm_product_price_html( $product ) : gm_price_pair( $item['price'], $item['mrp'] );
				$image   = ! empty( $item['image']['url'] ) || ! empty( $item['image']['id'] ) ? $item['image'] : ( $product ? array( 'id' => $product->get_image_id() ) : array() );
				?>
				<article class="kit-card<?php echo $item['dark'] ? ' is-dark' : ''; ?><?php echo $compact ? ' is-compact' : ''; ?>">
					<?php echo gm_img( $image, 'gm-card', array( 'class' => 'kit-img', 'alt' => $image['alt'] ?? $title ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<div class="kit-body">
						<?php if ( $item['badge'] ) : ?><span class="kit-badge"><?php echo esc_html( $item['badge'] ); ?></span><?php endif; ?>
						<h3 class="kit-title"><?php echo $product ? '<a href="' . esc_url( $product->get_permalink() ) . '">' . esc_html( $title ) . '</a>' : esc_html( $title ); ?></h3>
						<?php if ( $item['text'] ) : ?><p class="kit-text"><?php echo esc_html( $item['text'] ); ?></p><?php endif; ?>
						<?php if ( ! $compact && $item['list'] ) : ?>
							<ul class="kit-list">
								<?php foreach ( gm_lines( $item['list'] ) as $line ) : ?><li><?php echo esc_html( $line ); ?></li><?php endforeach; ?>
							</ul>
						<?php endif; ?>
						<div class="kit-foot">
							<span class="price price-lg"><?php echo $price; // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
							<?php
							if ( $product ) {
								echo gm_add_to_cart_button( $product, 'btn', $item['button'] ); // phpcs:ignore WordPress.Security.EscapeOutput
							} elseif ( $item['url'] ) {
								echo '<a class="btn" href="' . esc_url( gm_url( $item['url'] ) ) . '">' . esc_html( $item['button'] ) . '</a>';
							}
							?>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
