<?php
/**
 * Search form.
 *
 * @package goldenmonths
 */

defined( 'ABSPATH' ) || exit;
$gm_sid = wp_unique_id( 'gm-search-' );
?>
<form class="search-row" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $gm_sid ); ?>"><?php esc_html_e( 'Search', 'goldenmonths' ); ?></label>
	<input class="input" id="<?php echo esc_attr( $gm_sid ); ?>" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search products and guides', 'goldenmonths' ); ?>">
	<button class="btn" type="submit"><?php esc_html_e( 'Search', 'goldenmonths' ); ?></button>
</form>
