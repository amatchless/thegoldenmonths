<?php
/**
 * Wishlist without a plugin. Guests: a cookie. Signed-in customers: saved to their
 * account and merged with anything they saved before signing in.
 *
 * @package goldenmonths
 */

defined( 'ABSPATH' ) || exit;

const GM_WISH_COOKIE = 'gm_wishlist';

/**
 * Product ids on the visitor's wishlist.
 *
 * @return int[]
 */
function gm_wishlist_ids() {
	static $cache = null;
	if ( null !== $cache ) {
		return $cache;
	}
	$ids = array();
	if ( isset( $_COOKIE[ GM_WISH_COOKIE ] ) ) {
		$ids = array_map( 'absint', explode( ',', sanitize_text_field( wp_unslash( $_COOKIE[ GM_WISH_COOKIE ] ) ) ) );
	}
	if ( is_user_logged_in() ) {
		$saved = (array) get_user_meta( get_current_user_id(), '_gm_wishlist', true );
		$ids   = array_merge( array_map( 'absint', $saved ), $ids );
	}
	$cache = array_values( array_unique( array_filter( $ids ) ) );
	return $cache;
}

add_action(
	'wp_ajax_gm_wishlist',
	function () {
		check_ajax_referer( 'gm_site', 'nonce' );
		$ids = array_values( array_unique( array_filter( array_map( 'absint', explode( ',', sanitize_text_field( wp_unslash( $_POST['ids'] ?? '' ) ) ) ) ) ) );
		update_user_meta( get_current_user_id(), '_gm_wishlist', array_slice( $ids, 0, 100 ) );
		wp_send_json_success( array( 'ids' => $ids ) );
	}
);

// On sign-in, keep what the guest saved.
add_action(
	'wp_login',
	function ( $login, $user ) {
		if ( empty( $_COOKIE[ GM_WISH_COOKIE ] ) ) {
			return;
		}
		$guest = array_map( 'absint', explode( ',', sanitize_text_field( wp_unslash( $_COOKIE[ GM_WISH_COOKIE ] ) ) ) );
		$saved = array_map( 'absint', (array) get_user_meta( $user->ID, '_gm_wishlist', true ) );
		update_user_meta( $user->ID, '_gm_wishlist', array_values( array_unique( array_filter( array_merge( $saved, $guest ) ) ) ) );
	},
	10,
	2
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
