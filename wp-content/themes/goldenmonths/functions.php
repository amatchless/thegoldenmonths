<?php
/**
 * The Golden Months theme bootstrap.
 *
 * @package goldenmonths
 */

defined( 'ABSPATH' ) || exit;

define( 'GM_VERSION', '1.0.0' );
define( 'GM_DIR', get_template_directory() );
define( 'GM_URI', get_template_directory_uri() );

require GM_DIR . '/inc/helpers.php';
require GM_DIR . '/inc/setup.php';
require GM_DIR . '/inc/customizer.php';
require GM_DIR . '/inc/blocks.php';
require GM_DIR . '/inc/forms.php';
require GM_DIR . '/inc/wishlist.php';
require GM_DIR . '/inc/tracking.php';
require GM_DIR . '/inc/guides.php';
require GM_DIR . '/inc/seed.php';
require GM_DIR . '/inc/popup.php';
require GM_DIR . '/inc/seo.php';

if ( class_exists( 'WooCommerce' ) ) {
	require GM_DIR . '/inc/woocommerce.php';
	require GM_DIR . '/inc/product-fields.php';
	require GM_DIR . '/inc/bundle.php';
	require GM_DIR . '/inc/catalog.php';
	require GM_DIR . '/inc/google-login.php';
	require GM_DIR . '/inc/signup-otp.php';
	require GM_DIR . '/inc/pincode.php';
	require GM_DIR . '/inc/kit-box.php';
}
