<?php
/**
 * Shop page and product categories.
 * The main Shop page shows the sections edited on the Shop page (Pages > Shop by need).
 * Category pages show the category name, description and its products.
 *
 * @package goldenmonths
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );
do_action( 'woocommerce_before_main_content' );

$gm_shop_id = wc_get_page_id( 'shop' );
if ( is_shop() && ! is_search() && $gm_shop_id > 0 && has_blocks( get_post_field( 'post_content', $gm_shop_id ) ) ) {
	echo apply_filters( 'the_content', get_post_field( 'post_content', $gm_shop_id ) ); // phpcs:ignore WordPress.Security.EscapeOutput
} else {
	$gm_term  = get_queried_object();
	$gm_trail = array( array( __( 'Home', 'goldenmonths' ), home_url( '/' ) ), array( get_the_title( $gm_shop_id ), wc_get_page_permalink( 'shop' ) ) );
	if ( $gm_term instanceof WP_Term ) {
		foreach ( array_reverse( get_ancestors( $gm_term->term_id, 'product_cat' ) ) as $gm_anc ) {
			$gm_a       = get_term( $gm_anc, 'product_cat' );
			$gm_trail[] = array( $gm_a->name, get_term_link( $gm_a ) );
		}
	}
	$gm_trail[] = array( woocommerce_page_title( false ), '' );
	?>
	<section class="sec sec-pagehero">
		<div class="wrap stack-20">
			<?php echo gm_breadcrumbs( $gm_trail ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<div class="stack-16 head-narrow">
				<h1 class="h1p"><?php woocommerce_page_title(); ?></h1>
				<?php if ( $gm_term instanceof WP_Term && $gm_term->description ) : ?><div class="lede"><?php echo wp_kses_post( wpautop( $gm_term->description ) ); ?></div><?php endif; ?>
			</div>
		</div>
	</section>
	<?php
	$gm_cats = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => true, 'parent' => 0, 'exclude' => array( (int) get_option( 'default_product_cat' ) ), 'orderby' => 'meta_value_num', 'meta_key' => 'order' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	if ( $gm_cats && ! is_wp_error( $gm_cats ) ) :
		?>
		<div class="filter-bar">
			<div class="wrap filter-row">
				<nav class="pill-row" aria-label="<?php esc_attr_e( 'Filter by need', 'goldenmonths' ); ?>">
					<a class="pill" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'All products', 'goldenmonths' ); ?></a>
					<?php foreach ( $gm_cats as $gm_c ) : $gm_on = $gm_term instanceof WP_Term && $gm_term->term_id === $gm_c->term_id; ?>
						<a class="pill<?php echo $gm_on ? ' on' : ''; ?>" href="<?php echo esc_url( get_term_link( $gm_c ) ); ?>"<?php echo $gm_on ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $gm_c->name ); ?></a>
					<?php endforeach; ?>
				</nav>
			</div>
		</div>
	<?php endif; ?>
	<section class="sec sec-shop">
		<div class="wrap stack-28">
			<?php
			if ( woocommerce_product_loop() ) {
				echo '<div class="woo-notices">';
				woocommerce_output_all_notices();
				echo '</div><div class="product-grid product-grid-fill">';
				while ( have_posts() ) {
					the_post();
					$gm_p = wc_get_product( get_the_ID() );
					if ( $gm_p ) {
						echo gm_product_card( $gm_p, array( 'link_title' => true ) ); // phpcs:ignore WordPress.Security.EscapeOutput
					}
				}
				echo '</div>';
				woocommerce_pagination();
			} else {
				echo '<p class="body">' . esc_html__( 'No products here yet.', 'goldenmonths' ) . '</p>';
			}
			?>
		</div>
	</section>
	<?php
}

do_action( 'woocommerce_after_main_content' );
get_footer( 'shop' );
