<?php
/**
 * Wishlist.
 *
 * @package goldenmonths
 * @var array $a
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'wc_get_product' ) ) {
	return;
}
$ids      = gm_wishlist_ids();
$products = array_filter( array_map( 'wc_get_product', $ids ) );
?>
<section class="sec sec-pagehero">
	<div class="wrap stack-32">
		<div class="stack-16 head-narrow">
			<h1 class="h1p"><?php echo esc_html( $a['heading'] ); ?></h1>
			<?php if ( $a['text'] && $products ) : ?><p class="lede"><?php echo esc_html( $a['text'] ); ?></p><?php endif; ?>
		</div>
		<?php if ( ! is_user_logged_in() ) : ?>
			<div class="banner banner-blush"><p class="body"><?php echo esc_html( gm_opt( 'wish_login_note' ) ); ?></p><a class="btn" href="<?php echo esc_url( gm_wishlist_login_url() ); ?>"><?php esc_html_e( 'Sign in', 'goldenmonths' ); ?></a></div>
		<?php elseif ( $products ) : ?>
			<div class="product-grid product-grid-fill" data-wishlist-grid>
				<?php
				foreach ( $products as $product ) {
					echo gm_product_card( $product, array( 'link_title' => true ) ); // phpcs:ignore WordPress.Security.EscapeOutput
				}
				?>
			</div>
		<?php else : ?>
			<div class="banner banner-blush"><p class="body"><?php echo esc_html( $a['empty'] ); ?></p><a class="btn" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Shop by need', 'goldenmonths' ); ?></a></div>
		<?php endif; ?>
	</div>
</section>
<?php
if ( $a['recs'] ) :
	$recs = wc_get_products( array( 'status' => 'publish', 'limit' => 4, 'orderby' => 'total_sales', 'order' => 'DESC', 'exclude' => $ids, 'visibility' => 'catalog' ) );
	if ( $recs ) :
		?>
		<section class="sec bg-blush">
			<div class="wrap stack-28">
				<h2 class="h2"><?php echo esc_html( $a['recs'] ); ?></h2>
				<div class="product-grid">
					<?php
					foreach ( $recs as $product ) {
						echo gm_product_card( $product, array( 'link_title' => true ) ); // phpcs:ignore WordPress.Security.EscapeOutput
					}
					?>
				</div>
			</div>
		</section>
		<?php
	endif;
endif;
