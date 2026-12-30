<?php
/**
 * Shop by need: categories with their products.
 *
 * @package goldenmonths
 * @var array $a
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'wc_get_products' ) ) {
	return;
}

$kits_cat = get_term_by( 'slug', 'recovery-kits', 'product_cat' );
$needs    = array();
if ( $a['needs'] ) {
	foreach ( $a['needs'] as $n ) {
		$term = $n['category'] ? get_term( (int) $n['category'], 'product_cat' ) : null;
		if ( $term && ! is_wp_error( $term ) ) {
			$needs[] = array( 'term' => $term, 'text' => $n['text'] ? $n['text'] : $term->description );
		}
	}
} else {
	$terms = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => true, 'parent' => 0, 'orderby' => 'meta_value_num', 'meta_key' => 'order' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	foreach ( (array) $terms as $term ) {
		if ( 'uncategorized' === $term->slug || ( $a['hide_kits'] && $kits_cat && $term->term_id === $kits_cat->term_id ) ) {
			continue;
		}
		$needs[] = array( 'term' => $term, 'text' => $term->description );
	}
}
$current = isset( $_GET['need'] ) ? sanitize_title( wp_unslash( $_GET['need'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$orderby = isset( $_GET['orderby'] ) ? sanitize_key( wp_unslash( $_GET['orderby'] ) ) : 'popularity'; // phpcs:ignore WordPress.Security.NonceVerification
$sorts   = array(
	'popularity' => __( 'Best sellers', 'goldenmonths' ),
	'price'      => __( 'Price, low to high', 'goldenmonths' ),
	'price-desc' => __( 'Price, high to low', 'goldenmonths' ),
);
$base    = is_shop() ? wc_get_page_permalink( 'shop' ) : get_permalink();
$sort_q  = array(
	'popularity' => array( 'orderby' => 'popularity', 'order' => 'DESC' ),
	'price'      => array( 'orderby' => 'price', 'order' => 'ASC' ),
	'price-desc' => array( 'orderby' => 'price', 'order' => 'DESC' ),
)[ $orderby ] ?? array( 'orderby' => 'popularity', 'order' => 'DESC' );
// WooCommerce ignores orderby=price in wc_get_products, so sort after loading.
$gm_sort = function ( $list ) use ( $sort_q ) {
	if ( 'popularity' === $sort_q['orderby'] ) {
		return gm_sort_by_sales( $list );
	}
	$dir = 'DESC' === $sort_q['order'] ? -1 : 1;
	usort( $list, fn( $x, $y ) => $dir * ( (float) $x->get_price() <=> (float) $y->get_price() ) );
	return $list;
};
?>
<section class="sec sec-pagehero">
	<div class="wrap stack-20">
		<?php echo gm_breadcrumbs( array( array( __( 'Home', 'goldenmonths' ), home_url( '/' ) ), array( $a['heading'], '' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<div class="head-row head-row-end">
			<div class="stack-16 head-narrow">
				<h1 class="h1p"><?php echo esc_html( $a['heading'] ); ?></h1>
				<?php if ( $a['text'] ) : ?><p class="lede"><?php echo esc_html( $a['text'] ); ?></p><?php endif; ?>
			</div>
			<?php if ( $a['btn_label'] && $a['btn_url'] ) : ?><a class="btn2" href="<?php echo esc_url( gm_url( $a['btn_url'] ) ); ?>"><?php echo esc_html( $a['btn_label'] ); ?></a><?php endif; ?>
		</div>
	</div>
</section>

<?php if ( $a['filters'] ) : ?>
	<div class="filter-bar">
		<form class="wrap filter-row" method="get" action="<?php echo esc_url( $base ); ?>">
			<nav class="pill-row" aria-label="<?php esc_attr_e( 'Filter by need', 'goldenmonths' ); ?>">
				<a class="pill<?php echo $current ? '' : ' on'; ?>" href="<?php echo esc_url( $base ); ?>"<?php echo $current ? '' : ' aria-current="true"'; ?>><?php esc_html_e( 'All products', 'goldenmonths' ); ?></a>
				<?php if ( $kits_cat && $a['hide_kits'] ) : ?>
					<a class="pill" href="<?php echo esc_url( get_term_link( $kits_cat ) ); ?>"><?php echo esc_html( $kits_cat->name ); ?></a>
				<?php endif; ?>
				<?php foreach ( $needs as $n ) : ?>
					<a class="pill<?php echo $current === $n['term']->slug ? ' on' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'need', $n['term']->slug, $base ) ); ?>"<?php echo $current === $n['term']->slug ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $n['term']->name ); ?></a>
				<?php endforeach; ?>
			</nav>
			<?php if ( $current ) : ?><input type="hidden" name="need" value="<?php echo esc_attr( $current ); ?>"><?php endif; ?>
			<label class="sort hide-xs"><?php esc_html_e( 'Sort by', 'goldenmonths' ); ?>
				<select class="input" name="orderby" data-autosubmit>
					<?php foreach ( $sorts as $k => $label ) : ?><option value="<?php echo esc_attr( $k ); ?>"<?php selected( $orderby, $k ); ?>><?php echo esc_html( $label ); ?></option><?php endforeach; ?>
				</select>
			</label>
		</form>
	</div>
<?php endif; ?>

<section class="sec sec-shop">
	<div class="wrap stack-56">
<?php
$gm_kit_banner = $a['kit_show'] && ! $current;
$gm_kit_first  = 'before' === ( $a['kit_pos'] ?? 'after' );
$gm_all_grid   = ! $current && ! empty( $a['all_grid'] );
if ( $gm_kit_first ) :
?>
		<?php if ( $gm_kit_banner ) : ?>
			<a class="kit-banner" href="<?php echo esc_url( gm_url( $a['kit_url'] ) ); ?>">
				<?php echo gm_img( $a['kit_image'], 'gm-wide', array( 'class' => 'kit-banner-img' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<span class="kit-banner-body stack-16">
					<span class="eyebrow"><?php echo esc_html( $a['kit_label'] ); ?></span>
					<span class="h3-lg"><?php echo esc_html( $a['kit_heading'] ); ?></span>
					<span class="intro"><?php echo esc_html( $a['kit_text'] ); ?></span>
					<?php if ( $a['kit_btn'] ) : ?><span class="btn self-start"><?php echo esc_html( $a['kit_btn'] ); ?></span><?php endif; ?>
				</span>
			</a>
		<?php endif; ?>
<?php endif; ?>

		<?php if ( $gm_all_grid ) : ?>
			<?php
			$gm_all = wc_get_products(
				array(
					'status'     => 'publish',
					'limit'      => 100,
					'orderby'    => 'popularity' === $sort_q['orderby'] ? 'total_sales' : 'price',
					'order'      => $sort_q['order'],
					'visibility' => 'catalog',
				)
			);
			$gm_all = $gm_sort( $gm_all );
			?>
			<?php if ( $gm_all ) : ?>
				<section class="need-section stack-24" id="all-products">
					<?php if ( $a['all_heading'] ) : ?>
						<div class="head-row head-row-line">
							<h2 class="h3"><?php echo esc_html( $a['all_heading'] ); ?></h2>
							<span class="body"><?php echo esc_html( sprintf( /* translators: %d: count */ _n( '%d product', '%d products', count( $gm_all ), 'goldenmonths' ), count( $gm_all ) ) ); ?></span>
						</div>
					<?php endif; ?>
					<div class="product-grid product-grid-fill">
						<?php
						foreach ( $gm_all as $product ) {
							$gm_cat = '';
							foreach ( (array) $product->get_category_ids() as $gm_cid ) {
								$gm_t = get_term( $gm_cid, 'product_cat' );
								if ( $gm_t && ! is_wp_error( $gm_t ) && 'uncategorized' !== $gm_t->slug ) {
									$gm_cat = $gm_t->name;
									break;
								}
							}
							echo gm_product_card( $product, array( 'category' => $gm_cat, 'link_title' => true ) ); // phpcs:ignore WordPress.Security.EscapeOutput
						}
						?>
					</div>
				</section>
			<?php endif; ?>
		<?php else : ?>

		<?php
		foreach ( $needs as $n ) :
			if ( $current && $current !== $n['term']->slug ) {
				continue;
			}
			$products = wc_get_products(
				array(
					'status'   => 'publish',
					'limit'    => 24,
					'category' => array( $n['term']->slug ),
					'orderby'  => 'popularity' === $sort_q['orderby'] ? 'total_sales' : 'price',
					'order'    => $sort_q['order'],
					'visibility' => 'catalog',
				)
			);
			$products = $gm_sort( $products );
			if ( ! $products ) {
				continue;
			}
			$count = count( $products );
			?>
			<section class="need-section stack-24" id="need-<?php echo esc_attr( $n['term']->slug ); ?>">
				<div class="head-row head-row-line">
					<div class="stack-8">
						<h2 class="h3"><?php echo esc_html( $n['term']->name ); ?></h2>
						<?php if ( $n['text'] ) : ?><p class="body"><?php echo esc_html( wp_strip_all_tags( $n['text'] ) ); ?></p><?php endif; ?>
					</div>
					<a class="head-link" href="<?php echo esc_url( get_term_link( $n['term'] ) ); ?>"><?php echo esc_html( sprintf( /* translators: %d: count */ _n( 'See %d product', 'See %d products', $count, 'goldenmonths' ), $count ) ); ?></a>
				</div>
				<div class="product-grid product-grid-fill">
					<?php
					foreach ( $products as $product ) {
						echo gm_product_card( $product, array( 'category' => $n['term']->name, 'link_title' => true ) ); // phpcs:ignore WordPress.Security.EscapeOutput
					}
					?>
				</div>
			</section>
		<?php endforeach; ?>
		<?php endif; ?>

<?php if ( ! $gm_kit_first ) : ?>
		<?php if ( $gm_kit_banner ) : ?>
			<a class="kit-banner" href="<?php echo esc_url( gm_url( $a['kit_url'] ) ); ?>">
				<?php echo gm_img( $a['kit_image'], 'gm-wide', array( 'class' => 'kit-banner-img' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<span class="kit-banner-body stack-16">
					<span class="eyebrow"><?php echo esc_html( $a['kit_label'] ); ?></span>
					<span class="h3-lg"><?php echo esc_html( $a['kit_heading'] ); ?></span>
					<span class="intro"><?php echo esc_html( $a['kit_text'] ); ?></span>
					<?php if ( $a['kit_btn'] ) : ?><span class="btn self-start"><?php echo esc_html( $a['kit_btn'] ); ?></span><?php endif; ?>
				</span>
			</a>
		<?php endif; ?>
<?php endif; ?>
	</div>
</section>
