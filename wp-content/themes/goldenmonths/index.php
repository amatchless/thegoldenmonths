<?php
/**
 * Fallback listing: guide archives, topic pages, search results.
 *
 * @package goldenmonths
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<section class="sec sec-pagehero">
	<div class="wrap stack-16">
		<h1 class="h1p">
			<?php
			if ( is_search() ) {
				/* translators: %s: search terms */
				printf( esc_html__( 'Results for “%s”', 'goldenmonths' ), esc_html( get_search_query() ) );
			} elseif ( is_archive() ) {
				echo esc_html( wp_strip_all_tags( get_the_archive_title() ) );
			} else {
				esc_html_e( 'Guides', 'goldenmonths' );
			}
			?>
		</h1>
		<?php if ( is_archive() && get_the_archive_description() ) : ?><div class="lede"><?php the_archive_description(); ?></div><?php endif; ?>
	</div>
</section>
<section class="sec sec-tight">
	<div class="wrap stack-28">
		<?php
		if ( is_search() && class_exists( 'WooCommerce' ) ) {
			$gm_found = wc_get_products( array( 'status' => 'publish', 's' => get_search_query(), 'limit' => 8, 'visibility' => 'search' ) );
			if ( $gm_found ) {
				echo '<h2 class="h3">' . esc_html__( 'Products', 'goldenmonths' ) . '</h2><div class="product-grid product-grid-fill">';
				foreach ( $gm_found as $gm_p ) {
					echo gm_product_card( $gm_p, array( 'link_title' => true ) ); // phpcs:ignore WordPress.Security.EscapeOutput
				}
				echo '</div>';
			}
		}
		if ( have_posts() ) :
			if ( is_search() ) {
				echo '<h2 class="h3">' . esc_html__( 'Guides and pages', 'goldenmonths' ) . '</h2>';
			}
			echo '<div class="guide-grid guide-grid-3">';
			while ( have_posts() ) {
				the_post();
				echo gm_guide_card( get_post() ); // phpcs:ignore WordPress.Security.EscapeOutput
			}
			echo '</div>';
			the_posts_pagination( array( 'class' => 'pager' ) );
		elseif ( empty( $gm_found ) ) :
			echo '<p class="body">' . esc_html__( 'Nothing found. Try another word, or message us on WhatsApp.', 'goldenmonths' ) . '</p>';
		endif;
		?>
	</div>
</section>
<?php
get_footer();
