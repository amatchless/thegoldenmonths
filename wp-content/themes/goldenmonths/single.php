<?php
/**
 * A guide (blog post).
 *
 * @package goldenmonths
 */

defined( 'ABSPATH' ) || exit;

get_header();
while ( have_posts() ) :
	the_post();
	list( $gm_content, $gm_toc ) = gm_toc( apply_filters( 'the_content', get_the_content() ) ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals
	$gm_cats     = get_the_category();
	$gm_guides   = gm_page_url( 'guides' );
	$gm_trail    = array( array( __( 'Guides', 'goldenmonths' ), $gm_guides ? $gm_guides : home_url( '/' ) ) );
	if ( $gm_cats ) {
		$gm_trail[] = array( $gm_cats[0]->name, $gm_guides ? add_query_arg( 'topic', $gm_cats[0]->slug, $gm_guides ) : get_category_link( $gm_cats[0] ) );
	}
	$gm_trail[]  = array( get_the_title(), '' );
	$gm_reviewer = get_post_meta( get_the_ID(), '_gm_reviewer', true );
	$gm_byline   = get_post_meta( get_the_ID(), '_gm_byline', true );
	$gm_side     = (int) get_post_meta( get_the_ID(), '_gm_side_product', true );
	$gm_product  = ( $gm_side && function_exists( 'wc_get_product' ) ) ? wc_get_product( $gm_side ) : null;
	?>
	<article class="guide">
		<header class="sec sec-pagehero">
			<div class="wrap narrow-wide stack-20">
				<?php echo gm_breadcrumbs( $gm_trail ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<h1 class="h1p"><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?><p class="lede"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
				<div class="byline small">
					<span><?php echo esc_html( $gm_byline ? $gm_byline : __( 'By The Golden Months team', 'goldenmonths' ) ); ?></span>
					<?php if ( $gm_reviewer ) : ?><span aria-hidden="true">·</span><span><?php echo esc_html( sprintf( /* translators: %s: reviewer */ __( 'Reviewed by %s', 'goldenmonths' ), $gm_reviewer ) ); ?></span><?php endif; ?>
					<span aria-hidden="true">·</span><span><?php echo esc_html( sprintf( /* translators: %d: minutes */ __( '%d min read', 'goldenmonths' ), gm_read_time() ) ); ?></span>
					<span aria-hidden="true">·</span><span><?php echo esc_html( sprintf( /* translators: %s: date */ __( 'Updated %s', 'goldenmonths' ), get_the_modified_date( 'j M Y' ) ) ); ?></span>
				</div>
			</div>
		</header>
		<?php if ( has_post_thumbnail() ) : ?>
			<?php
			$gm_meta  = wp_get_attachment_metadata( get_post_thumbnail_id() );
			$gm_ratio = ( $gm_meta && ! empty( $gm_meta['height'] ) ) ? $gm_meta['width'] / $gm_meta['height'] : 1.6;
			// Wide photos fill the frame; squarer ones (like product shots) are shown whole.
			$gm_fit = $gm_ratio >= 1.6 ? 'is-wide' : 'is-whole';
			?>
			<div class="wrap guide-wrap"><div class="guide-hero-frame <?php echo esc_attr( $gm_fit ); ?>"><?php the_post_thumbnail( 'gm-wide', array( 'class' => 'guide-hero', 'alt' => '' ) ); ?></div></div>
		<?php endif; ?>
		<div class="sec sec-tight">
			<div class="wrap guide-wrap with-side guide-body">
				<aside class="side stack-20 guide-side">
					<?php if ( count( $gm_toc ) > 1 ) : ?>
						<nav class="toc" aria-label="<?php esc_attr_e( 'In this guide', 'goldenmonths' ); ?>">
							<b><?php esc_html_e( 'In this guide', 'goldenmonths' ); ?></b>
							<ol>
								<?php foreach ( $gm_toc as $gm_t ) : ?><li><a href="#<?php echo esc_attr( $gm_t[0] ); ?>"><?php echo esc_html( $gm_t[1] ); ?></a></li><?php endforeach; ?>
							</ol>
						</nav>
					<?php endif; ?>
					<?php if ( $gm_product ) : ?>
						<div class="card side-product hide-xs stack-12">
							<?php echo $gm_product->get_image( 'gm-card', array( 'class' => 'side-product-img', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
							<b><a href="<?php echo esc_url( $gm_product->get_permalink() ); ?>"><?php echo esc_html( $gm_product->get_name() ); ?></a></b>
							<span class="price"><?php echo wp_kses_post( gm_product_price_html( $gm_product ) ); ?></span>
							<?php echo gm_add_to_cart_button( $gm_product, 'btn2 btn-sm' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						</div>
					<?php endif; ?>
				</aside>
				<div class="main prose"><?php echo $gm_content; // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			</div>
		</div>
	</article>
	<?php
	$gm_more = new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => 3, 'post__not_in' => array( get_the_ID() ), 'ignore_sticky_posts' => true, 'no_found_rows' => true ) );
	if ( $gm_more->have_posts() ) :
		?>
		<section class="sec bg-blush">
			<div class="wrap stack-28">
				<div class="head-row"><h2 class="h2"><?php esc_html_e( 'Keep reading', 'goldenmonths' ); ?></h2><?php if ( $gm_guides ) : ?><a class="head-link" href="<?php echo esc_url( $gm_guides ); ?>"><?php esc_html_e( 'All guides', 'goldenmonths' ); ?></a><?php endif; ?></div>
				<div class="guide-grid">
					<?php
					while ( $gm_more->have_posts() ) {
						$gm_more->the_post();
						echo gm_guide_card( get_post() ); // phpcs:ignore WordPress.Security.EscapeOutput
					}
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
		<?php
	endif;
endwhile;
get_footer();
