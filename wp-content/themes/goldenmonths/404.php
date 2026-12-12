<?php
/**
 * Not found.
 *
 * @package goldenmonths
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<section class="sec">
	<div class="wrap narrow stack-24">
		<h1 class="h1p"><?php esc_html_e( 'We couldn’t find that page', 'goldenmonths' ); ?></h1>
		<p class="lede"><?php esc_html_e( 'It may have moved. Try the shop, or search below.', 'goldenmonths' ); ?></p>
		<?php get_search_form(); ?>
		<div class="btn-row">
			<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?><a class="btn" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Shop by need', 'goldenmonths' ); ?></a><?php endif; ?>
			<a class="btn2" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Go to the homepage', 'goldenmonths' ); ?></a>
		</div>
	</div>
</section>
<?php
get_footer();
