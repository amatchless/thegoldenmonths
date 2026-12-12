<?php
/**
 * Wishlist without a plugin. Customers must be signed in: the list is saved to
 * their account. A guest who taps a heart is sent to sign in (or create an
 * account) and comes back to the same page with that product saved.
 *
 * @package goldenmonths
 */

defined( 'ABSPATH' ) || exit;

const GM_WISH_COOKIE  = 'gm_wishlist';     // Old guest list, merged once on sign-in.
const GM_WISH_PENDING = 'gm_wish_pending'; // Product a guest tapped before signing in.
const GM_WISH_BACK    = 'gm_wish_back';    // Page to return to after signing in.

/**
 * Product ids on the signed-in customer's wishlist (empty for guests).
 *
 * @param bool $fresh Skip the per-request cache.
 * @return int[]
 */
function gm_wishlist_ids( $fresh = false ) {
	static $cache = null;
	if ( null !== $cache && ! $fresh ) {
		return $cache;
	}
	$ids = array();
	if ( is_user_logged_in() ) {
		$ids = array_map( 'absint', (array) get_user_meta( get_current_user_id(), '_gm_wishlist', true ) );
	}
	$cache = array_values( array_unique( array_filter( $ids ) ) );
	return $cache;
}

/**
 * Save a list for a user.
 *
 * @param int   $user_id User.
 * @param int[] $ids     Product ids.
 * @return int[]
 */
function gm_wishlist_save( $user_id, $ids ) {
	$ids = array_slice( array_values( array_unique( array_filter( array_map( 'absint', $ids ) ) ) ), 0, 100 );
	update_user_meta( $user_id, '_gm_wishlist', $ids );
	return $ids;
}

/**
 * The sign-in page.
 *
 * @return string
 */
function gm_wishlist_login_url() {
	return function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : wp_login_url();
}

/**
 * Add or remove one product. Guests are told to sign in.
 */
function gm_wishlist_ajax() {
	check_ajax_referer( 'gm_site', 'nonce' );
	if ( ! is_user_logged_in() ) {
		wp_send_json_error( array( 'login' => gm_wishlist_login_url() ), 401 );
	}
	$id  = absint( $_POST['id'] ?? 0 );
	$on  = ! empty( $_POST['on'] );
	$ids = gm_wishlist_ids( true );
	if ( $id && 'product' === get_post_type( $id ) ) {
		$ids = $on ? array_merge( $ids, array( $id ) ) : array_diff( $ids, array( $id ) );
	}
	$ids = gm_wishlist_save( get_current_user_id(), $ids );
	wp_send_json_success( array( 'ids' => $ids, 'count' => count( $ids ) ) );
}
add_action( 'wp_ajax_gm_wishlist', 'gm_wishlist_ajax' );
add_action( 'wp_ajax_nopriv_gm_wishlist', 'gm_wishlist_ajax' );

/**
 * After sign-in or sign-up: save the product the guest tapped (and any old
 * guest list), then forget the cookies.
 *
 * @param int $user_id User.
 */
function gm_wishlist_claim( $user_id ) {
	$add = array();
	foreach ( array( GM_WISH_PENDING, GM_WISH_COOKIE ) as $name ) {
		if ( ! empty( $_COOKIE[ $name ] ) ) {
			$add = array_merge( $add, array_map( 'absint', explode( ',', sanitize_text_field( wp_unslash( $_COOKIE[ $name ] ) ) ) ) );
			if ( ! headers_sent() ) {
				setcookie( $name, '', time() - 3600, '/' );
			}
		}
	}
	$add = array_filter( $add, fn( $id ) => $id && 'product' === get_post_type( $id ) );
	if ( $add ) {
		$saved = array_map( 'absint', (array) get_user_meta( $user_id, '_gm_wishlist', true ) );
		gm_wishlist_save( $user_id, array_merge( $saved, $add ) );
	}
}
add_action( 'wp_login', fn( $login, $user ) => gm_wishlist_claim( $user->ID ), 10, 2 );
add_action( 'woocommerce_created_customer', 'gm_wishlist_claim' );

/**
 * Send the shopper back to the page where they tapped the heart.
 *
 * @param string $redirect Default.
 * @return string
 */
function gm_wishlist_back( $redirect ) {
	if ( empty( $_COOKIE[ GM_WISH_BACK ] ) ) {
		return $redirect;
	}
	$back = wp_validate_redirect( esc_url_raw( wp_unslash( $_COOKIE[ GM_WISH_BACK ] ) ), '' );
	if ( ! headers_sent() ) {
		setcookie( GM_WISH_BACK, '', time() - 3600, '/' );
	}
	return $back ? $back : $redirect;
}
add_filter( 'woocommerce_login_redirect', 'gm_wishlist_back', 20 );
add_filter( 'woocommerce_registration_redirect', 'gm_wishlist_back', 20 );

// Tell the guest why they're on the sign-in page.
add_action(
	'woocommerce_before_customer_login_form',
	function () {
		if ( ! empty( $_COOKIE[ GM_WISH_PENDING ] ) ) {
			echo '<div class="banner banner-blush wish-login-note"><p class="body">' . esc_html( gm_opt( 'wish_login_note' ) ) . '</p></div>';
		}
	}
);

// The page should show the visitor's own list, never a cached copy.
add_action(
	'template_redirect',
	function () {
		if ( is_page( 'wishlist' ) ) {
			nocache_headers();
		}
	}
);
