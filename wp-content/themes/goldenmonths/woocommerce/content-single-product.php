<?php
/**
 * Product page layout from the approved design.
 * Content comes from WooCommerce (name, price, photos, short description, reviews,
 * upsells) and the "Product page sections" box; shared text from the Customizer.
 *
 * @package goldenmonths
 */

defined( 'ABSPATH' ) || exit;

global $product;

do_action( 'woocommerce_before_single_product' );
if ( post_password_required() ) {
	echo get_the_password_form(); // phpcs:ignore WordPress.Security.EscapeOutput
	return;
}

$gm_id      = $product->get_id();
$gm_images  = array_filter( array_merge( array( $product->get_image_id() ), $product->get_gallery_image_ids() ) );
$gm_badge   = get_post_meta( $gm_id, '_gm_badge', true );
$gm_choices = array_filter( array_map( 'wc_get_product', (array) get_post_meta( $gm_id, '_gm_choices', true ) ) );
$gm_inside  = gm_lines( get_post_meta( $gm_id, '_gm_inside_list', true ) );
$gm_note    = get_post_meta( $gm_id, '_gm_inside_note', true );
$gm_howto   = get_post_meta( $gm_id, '_gm_how_to_use', true );
$gm_items   = gm_lines( get_post_meta( $gm_id, '_gm_detail_items', true ) );
$gm_faqs    = gm_lines( get_post_meta( $gm_id, '_gm_faqs', true ) );
$gm_count   = $product->get_review_count();
$gm_cats    = get_the_terms( $gm_id, 'product_cat' );
$gm_trail   = array( array( __( 'Home', 'goldenmonths' ), home_url( '/' ) ) );
if ( $gm_cats && ! is_wp_error( $gm_cats ) ) {
	$gm_trail[] = array( $gm_cats[0]->name, get_term_link( $gm_cats[0] ) );
}
$gm_trail[] = array( $product->get_name(), '' );
$gm_regular = (float) wc_get_price_to_display( $product, array( 'price' => $product->get_regular_price() ) );
$gm_price   = (float) wc_get_price_to_display( $product );
?>
<div id="product-<?php the_ID(); ?>" <?php wc_product_class( 'product-page', $product ); ?>>
	<section class="sec sec-product">
		<div class="wrap stack-24">
			<?php echo gm_breadcrumbs( $gm_trail ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<div class="product-top">
				<div class="gallery" data-gallery>
					<div class="gallery-main">
						<?php
						if ( $gm_images ) {
							echo wp_get_attachment_image( reset( $gm_images ), 'woocommerce_single', false, array( 'class' => 'gallery-img', 'alt' => $product->get_name(), 'loading' => 'eager', 'fetchpriority' => 'high', 'data-zoom' => wp_get_attachment_image_url( reset( $gm_images ), 'full' ) ) );
							echo '<button type="button" class="zoom-btn" data-zoom-open aria-label="' . esc_attr__( 'Open a larger photo', 'goldenmonths' ) . '"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4M11 8v6M8 11h6"/></svg></button>';
						} else {
							echo '<span class="gallery-img ph">' . esc_html__( 'Photo coming soon', 'goldenmonths' ) . '</span>';
						}
						?>
						<?php if ( $gm_badge ) : ?><span class="tag tag-light gallery-badge"><?php echo esc_html( $gm_badge ); ?></span><?php endif; ?>
					</div>
					<?php if ( $gm_images ) : ?>
						<dialog class="zoom-dlg" data-zoom-dlg aria-label="<?php echo esc_attr( $product->get_name() ); ?>">
							<div class="zoom-stage" data-zoom-stage><img class="zoom-img" alt="<?php echo esc_attr( $product->get_name() ); ?>" data-zoom-img></div>
							<button type="button" class="zoom-x" data-zoom-close aria-label="<?php esc_attr_e( 'Close', 'goldenmonths' ); ?>">&times;</button>
							<?php if ( count( $gm_images ) > 1 ) : ?>
								<button type="button" class="zoom-nav prev" data-zoom-step="-1" aria-label="<?php esc_attr_e( 'Previous photo', 'goldenmonths' ); ?>">&#8249;</button>
								<button type="button" class="zoom-nav next" data-zoom-step="1" aria-label="<?php esc_attr_e( 'Next photo', 'goldenmonths' ); ?>">&#8250;</button>
							<?php endif; ?>
							<p class="zoom-hint small"><?php esc_html_e( 'Tap the photo to zoom in, then drag or scroll to move around', 'goldenmonths' ); ?></p>
						</dialog>
					<?php endif; ?>
					<?php if ( count( $gm_images ) > 1 ) : ?>
						<div class="thumbs">
							<?php foreach ( array_values( $gm_images ) as $gm_i => $gm_img ) : ?>
								<button type="button" class="thumb<?php echo 0 === $gm_i ? ' on' : ''; ?>" data-full="<?php echo esc_url( wp_get_attachment_image_url( $gm_img, 'woocommerce_single' ) ); ?>" data-zoom="<?php echo esc_url( wp_get_attachment_image_url( $gm_img, 'full' ) ); ?>" data-srcset="<?php echo esc_attr( (string) wp_get_attachment_image_srcset( $gm_img, 'woocommerce_single' ) ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %d: number */ __( 'Show photo %d', 'goldenmonths' ), $gm_i + 1 ) ); ?>"<?php echo 0 === $gm_i ? ' aria-current="true"' : ''; ?>>
									<?php echo wp_get_attachment_image( $gm_img, 'thumbnail', false, array( 'alt' => '' ) ); ?>
								</button>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>

				<div class="summary stack-20">
					<div class="stack-12">
						<h1 class="h1p h1-product"><?php the_title(); ?></h1>
						<?php if ( $gm_count ) : ?>
							<a class="small rating-link" href="#reviews"><?php echo gm_stars( $product->get_average_rating() ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php echo esc_html( sprintf( /* translators: %d: count */ _n( '%d review', '%d reviews', $gm_count, 'goldenmonths' ), $gm_count ) ); ?></a>
						<?php endif; ?>
						<?php if ( $product->get_short_description() ) : ?>
							<div class="body body-lg"><?php echo wp_kses_post( apply_filters( 'woocommerce_short_description', $product->get_short_description() ) ); ?></div>
						<?php endif; ?>
					</div>

					<div class="stack-4">
						<div class="price-row">
							<span class="price-big"><?php echo wp_kses_post( gm_product_price_html( $product ) ); ?></span>
							<?php if ( $product->is_on_sale() && $gm_regular > $gm_price && ! $product->is_type( 'variable' ) ) : ?>
								<span class="tag"><?php echo esc_html( sprintf( /* translators: %s: amount */ __( 'You save %s', 'goldenmonths' ), gm_money( $gm_regular - $gm_price ) ) ); ?></span>
							<?php endif; ?>
						</div>
						<?php if ( gm_opt( 'tax_note' ) ) : ?><span class="small"><?php echo esc_html( gm_opt( 'tax_note' ) ); ?></span><?php endif; ?>
					</div>

					<?php if ( count( $gm_choices ) > 1 ) : ?>
						<fieldset class="choice">
							<legend><?php esc_html_e( 'Choose your kit', 'goldenmonths' ); ?></legend>
							<div class="choice-grid">
								<?php foreach ( $gm_choices as $gm_c ) : $gm_on = $gm_c->get_id() === $gm_id; ?>
									<a class="opt<?php echo $gm_on ? ' on' : ''; ?>" href="<?php echo esc_url( $gm_c->get_permalink() ); ?>"<?php echo $gm_on ? ' aria-current="page"' : ''; ?>>
										<b><?php echo esc_html( preg_replace( '/^The Golden Months\s+/i', '', $gm_c->get_name() ) ); ?></b>
										<span class="small"><?php echo esc_html( implode( ' · ', array_filter( array( get_post_meta( $gm_c->get_id(), '_gm_choice_line', true ), gm_money( wc_get_price_to_display( $gm_c ) ) ) ) ) ); ?></span>
									</a>
								<?php endforeach; ?>
							</div>
						</fieldset>
					<?php endif; ?>

					<div class="buy-box" data-gm-item="<?php echo esc_attr( gm_item_json( $product ) ); ?>">
						<?php woocommerce_template_single_add_to_cart(); ?>
						<?php echo gm_wishlist_button( $gm_id, 'icon-btn wish-round' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					</div>

					<?php if ( gm_opt( 'pincode_title' ) ) : ?>
						<form class="card pincode" data-pincode data-product="<?php echo (int) $gm_id; ?>" novalidate>
							<label class="field" for="gm-pin"><?php echo esc_html( gm_opt( 'pincode_title' ) ); ?></label>
							<div class="pin-row">
								<input id="gm-pin" class="input" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="postal-code" placeholder="<?php esc_attr_e( '6-digit pincode', 'goldenmonths' ); ?>">
								<button class="btn2" type="submit"><?php esc_html_e( 'Check', 'goldenmonths' ); ?></button>
							</div>
							<p class="pin-msg small" role="status" aria-live="polite"></p>
						</form>
					<?php endif; ?>

					<?php echo function_exists( 'gm_bundle_box' ) ? gm_bundle_box( $product ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput ?>

					<?php $gm_points = gm_lines( gm_opt( 'trust_points' ) ); ?>
					<?php if ( $gm_points ) : ?>
						<ul class="trust">
							<?php
							$gm_icons = array( 'cash', 'return', 'gift', 'lock', 'truck', 'check' );
							foreach ( $gm_points as $gm_i => $gm_pt ) :
								?>
								<li><span class="trust-icon"><?php echo gm_icon( $gm_icons[ $gm_i % count( $gm_icons ) ], 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span><?php echo esc_html( $gm_pt ); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>

					<div class="acc-list">
						<?php if ( $gm_inside ) : ?>
							<details class="acc" open><summary><?php esc_html_e( 'What’s inside', 'goldenmonths' ); ?></summary><div class="acc-body"><ul><?php foreach ( $gm_inside as $gm_line ) : ?><li><?php echo esc_html( $gm_line ); ?></li><?php endforeach; ?></ul><?php if ( $gm_note ) : ?><p><?php echo esc_html( $gm_note ); ?></p><?php endif; ?></div></details>
						<?php endif; ?>
						<?php if ( $product->get_description() ) : ?>
							<details class="acc"<?php echo $gm_inside ? '' : ' open'; ?>><summary><?php esc_html_e( 'About this product', 'goldenmonths' ); ?></summary><div class="acc-body"><?php the_content(); ?></div></details>
						<?php endif; ?>
						<?php
						$gm_details = array_filter( $product->get_attributes(), fn( $a ) => $a->get_visible() && ! $a->get_variation() );
						if ( $gm_details ) :
							?>
							<details class="acc"><summary><?php esc_html_e( 'Product details', 'goldenmonths' ); ?></summary><div class="acc-body"><dl class="spec">
								<?php foreach ( $gm_details as $gm_a ) : ?>
									<div><dt><?php echo esc_html( wc_attribute_label( $gm_a->get_name() ) ); ?></dt><dd><?php echo esc_html( implode( ', ', $gm_a->get_options() ) ); ?></dd></div>
								<?php endforeach; ?>
							</dl></div></details>
						<?php endif; ?>
						<?php $gm_chart = (int) get_post_meta( $gm_id, '_gm_size_chart', true ); ?>
						<?php if ( $gm_chart ) : ?>
							<details class="acc"><summary><?php esc_html_e( 'Size chart', 'goldenmonths' ); ?></summary><div class="acc-body"><?php echo wp_get_attachment_image( $gm_chart, 'large', false, array( 'class' => 'size-chart', 'loading' => 'lazy' ) ); ?></div></details>
						<?php endif; ?>
						<?php if ( $gm_howto ) : ?>
							<details class="acc"><summary><?php esc_html_e( 'How to use it', 'goldenmonths' ); ?></summary><div class="acc-body"><?php echo wp_kses_post( wpautop( $gm_howto ) ); ?></div></details>
						<?php endif; ?>
						<?php if ( gm_opt( 'delivery_text' ) ) : ?>
							<details class="acc"><summary><?php echo esc_html( gm_opt( 'delivery_title' ) ); ?></summary><div class="acc-body"><?php echo wp_kses_post( wpautop( gm_opt( 'delivery_text' ) ) ); ?></div></details>
						<?php endif; ?>
					</div>
					<?php
					$gm_safety = trim( (string) get_post_meta( $gm_id, '_gm_disclaimer', true ) );
					$gm_safety = '' !== $gm_safety ? $gm_safety : trim( (string) gm_opt( 'safety_text' ) );
					if ( '' !== $gm_safety ) :
						?>
						<aside class="safety-note" aria-labelledby="gm-safety-title">
							<p class="safety-title" id="gm-safety-title"><?php echo esc_html( gm_opt( 'safety_title' ) ); ?></p>
							<?php echo wp_kses_post( wpautop( esc_html( $gm_safety ) ) ); ?>
						</aside>
					<?php endif; ?>
					<?php do_action( 'woocommerce_single_product_summary' ); ?>
				</div>
			</div>
		</div>
	</section>

	<?php echo gm_kit_box( $gm_id ); // phpcs:ignore WordPress.Security.EscapeOutput ?>

	<?php if ( $gm_items ) : ?>
		<section class="sec bg-blush">
			<div class="wrap split split-top">
				<div class="split-text stack-16">
					<?php if ( gm_pmeta( $gm_id, '_gm_detail_eyebrow' ) ) : ?><p class="eyebrow"><?php echo esc_html( gm_pmeta( $gm_id, '_gm_detail_eyebrow' ) ); ?></p><?php endif; ?>
					<?php if ( gm_pmeta( $gm_id, '_gm_detail_heading' ) ) : ?><h2 class="h2"><?php echo esc_html( gm_pmeta( $gm_id, '_gm_detail_heading' ) ); ?></h2><?php endif; ?>
					<?php if ( gm_pmeta( $gm_id, '_gm_detail_text' ) ) : ?><p class="body"><?php echo esc_html( gm_pmeta( $gm_id, '_gm_detail_text' ) ); ?></p><?php endif; ?>
					<?php
					$gm_dimg = (int) get_post_meta( $gm_id, '_gm_detail_image', true );
					if ( $gm_dimg ) {
						echo wp_get_attachment_image( $gm_dimg, 'gm-wide', false, array( 'class' => 'detail-img' ) );
					}
					?>
				</div>
				<ol class="split-media numbered">
					<?php foreach ( $gm_items as $gm_i => $gm_line ) : list( $gm_t, $gm_d ) = gm_pair( $gm_line ); ?>
						<li><span class="num"><?php echo (int) $gm_i + 1; ?></span><span class="stack-4"><b><?php echo esc_html( $gm_t ); ?></b><?php if ( $gm_d ) : ?><span class="body"><?php echo esc_html( $gm_d ); ?></span><?php endif; ?></span></li>
					<?php endforeach; ?>
				</ol>
			</div>
		</section>
	<?php endif; ?>

	<?php
	$gm_up = array_filter( array_map( 'wc_get_product', $product->get_upsell_ids() ) );
	if ( ! $gm_up ) {
		$gm_up = array_filter( array_map( 'wc_get_product', wc_get_related_products( $gm_id, 4 ) ) );
	}
	$gm_up = array_filter( $gm_up, fn( $p ) => $p->is_visible() );
	if ( $gm_up ) :
		?>
		<section class="sec">
			<div class="wrap stack-28">
				<?php echo gm_section_head( array( 'eyebrow' => gm_pmeta( $gm_id, '_gm_related_eyebrow' ), 'heading' => gm_pmeta( $gm_id, '_gm_related_heading' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<div class="product-grid product-grid-fill">
					<?php
					foreach ( array_slice( $gm_up, 0, 4 ) as $gm_p ) {
						echo gm_product_card( $gm_p, array( 'link_title' => true ) ); // phpcs:ignore WordPress.Security.EscapeOutput
					}
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( comments_open() || $gm_count ) : ?>
		<section class="sec bg-blush" id="reviews">
			<div class="wrap stack-28">
				<?php echo gm_section_head( array( 'eyebrow' => __( 'Reviews', 'goldenmonths' ), 'heading' => __( 'What mothers say', 'goldenmonths' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<?php comments_template(); ?>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $gm_faqs ) : ?>
		<section class="sec">
			<div class="wrap split split-top">
				<?php echo gm_section_head( array( 'eyebrow' => __( 'Questions', 'goldenmonths' ), 'heading' => __( 'Before you order', 'goldenmonths' ) ), 'h2', 'head split-text' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<div class="split-media">
					<?php
					$gm_rows = array();
					foreach ( $gm_faqs as $gm_i => $gm_line ) {
						list( $gm_q, $gm_a ) = gm_pair( $gm_line );
						$gm_rows[]           = array( 'q' => $gm_q, 'a' => esc_html( $gm_a ), 'open' => 0 === $gm_i );
					}
					echo gm_faq_list( $gm_rows ); // phpcs:ignore WordPress.Security.EscapeOutput
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $product->is_purchasable() && $product->is_in_stock() ) : ?>
		<div class="sticky-buy" data-sticky-buy hidden>
			<span class="stack-4"><b><?php echo esc_html( $product->get_name() ); ?></b><span class="price"><?php echo wp_kses_post( gm_product_price_html( $product ) ); ?></span></span>
			<button type="button" class="btn" data-sticky-add><?php esc_html_e( 'Add to bag', 'goldenmonths' ); ?></button>
		</div>
	<?php endif; ?>
</div>
<?php
do_action( 'woocommerce_after_single_product' );
