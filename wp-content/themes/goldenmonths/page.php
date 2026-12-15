<?php
/**
 * Pages. Pages built from sections print them full width; pages written with
 * ordinary paragraphs get a readable column with a heading.
 *
 * @package goldenmonths
 */

defined( 'ABSPATH' ) || exit;

get_header();
while ( have_posts() ) :
	the_post();
	$gm_content = get_the_content();
	$gm_wc_page = function_exists( 'is_woocommerce' ) && ( is_cart() || is_checkout() || is_account_page() );
	if ( has_block( 'gm/', get_the_ID() ) || false !== strpos( $gm_content, '<!-- wp:gm/' ) ) :
		the_content();
	elseif ( $gm_wc_page ) :
		?>
		<section class="sec sec-woo">
			<div class="wrap stack-28">
				<?php if ( ! ( is_checkout() && is_order_received_page() ) ) : ?>
					<h1 class="h1p"><?php the_title(); ?></h1>
				<?php endif; ?>
				<div class="woo-page"><?php the_content(); ?></div>
			</div>
		</section>
		<?php
	else :
		?>
		<section class="sec sec-pagehero">
			<div class="wrap narrow stack-20">
				<?php echo gm_page_breadcrumbs(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<h1 class="h1p"><?php the_title(); ?></h1>
			</div>
		</section>
		<section class="sec sec-tight">
			<div class="wrap narrow prose"><?php the_content(); ?></div>
		</section>
		<?php
	endif;
endwhile;
get_footer();
