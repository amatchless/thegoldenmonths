<?php
/**
 * Product page pincode check, answered by Shiprocket.
 *
 * The Shiprocket plugin prints its own unstyled box low on the product page and
 * calls Shiprocket from the visitor's browser. The theme hides that box and asks
 * Shiprocket from the server instead, so the one styled box beside the photos
 * shows the real delivery date and cash on delivery for that pincode.
 *
 * @package goldenmonths
 */

defined( 'ABSPATH' ) || exit;

// Hide the plugin's own box (it is added when the plugin loads).
add_action(
	'wp',
	function () {
		remove_action( 'woocommerce_single_product_summary', 'shiprocket_show_check_pincode', 20 );
	}
);

/**
 * Shiprocket's integration id, when the plugin is connected.
 *
 * @return string
 */
function gm_shiprocket_id() {
	$s = get_option( 'woocommerce_shiprocket_woocommerce_shipping_settings', array() );
	return is_array( $s ) && ! empty( $s['integration_id'] ) ? (string) $s['integration_id'] : '';
}

/**
 * Ask Shiprocket whether a pincode is served, for a parcel of this weight.
 *
 * @param string $pin    Six-digit pincode.
 * @param float  $weight Weight in kg.
 * @return array|null Null when Shiprocket can't be asked; else serviceable, date, cod.
 */
function gm_shiprocket_check( $pin, $weight ) {
	$id = gm_shiprocket_id();
	if ( '' === $id ) {
		return null;
	}
	$weight = max( 0.1, round( (float) $weight, 2 ) );
	$key    = 'gm_pin_' . md5( $pin . '|' . $weight );
	$hit    = get_transient( $key );
	if ( is_array( $hit ) ) {
		return $hit;
	}
	$url = add_query_arg(
		array(
			'weight'            => $weight,
			'cod'               => 1,
			'delivery_postcode' => $pin,
			'store_url'         => home_url(),
			'merchant_id'       => $id,
			'unit'              => 'kg',
		),
		'https://apiv2.shiprocket.in/v1/external/woocommerce/courier/serviceability'
	);
	// The same public header the Shiprocket plugin sends from the browser.
	$res = wp_remote_get( $url, array( 'timeout' => 8, 'headers' => array( 'authorization' => 'ACCESS_TOKEN:source_wc_app_2022' ) ) );
	if ( is_wp_error( $res ) || 200 !== wp_remote_retrieve_response_code( $res ) ) {
		return null;
	}
	$body = json_decode( wp_remote_retrieve_body( $res ), true );
	$list = $body['data']['available_courier_companies'] ?? array();
	$out  = array( 'serviceable' => false, 'date' => '', 'cod' => false );
	if ( $list ) {
		$best = null;
		foreach ( $list as $c ) {
			$t = strtotime( (string) ( $c['etd'] ?? '' ) );
			if ( $t && ( null === $best || $t < $best ) ) {
				$best = $t;
			}
			if ( ! empty( $c['cod'] ) ) {
				$out['cod'] = true;
			}
		}
		$out['serviceable'] = true;
		$out['date']        = $best ? wp_date( 'j M', $best ) : '';
	} elseif ( ! in_array( (int) ( $body['status'] ?? 0 ), array( 200, 404 ), true ) ) {
		// Not a clear "no couriers" answer: don't tell the shopper we can't deliver.
		return null;
	}
	set_transient( $key, $out, 6 * HOUR_IN_SECONDS );
	return $out;
}

/**
 * AJAX: pincode check for a product.
 */
function gm_ajax_pincode() {
	check_ajax_referer( 'gm_site', 'nonce' );
	$pin = preg_replace( '/\D/', '', (string) wp_unslash( $_POST['pin'] ?? '' ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	$pid = absint( $_POST['product'] ?? 0 );
	if ( ! preg_match( '/^[1-9]\d{5}$/', $pin ) ) {
		wp_send_json_error( array( 'msg' => gm_opt( 'pincode_bad' ) ) );
	}
	$product = $pid ? wc_get_product( $pid ) : null;
	$weight  = $product && $product->get_weight() ? wc_get_weight( (float) $product->get_weight(), 'kg' ) : 0.5;
	$r       = gm_shiprocket_check( $pin, $weight );
	if ( null === $r ) {
		wp_send_json_success( array( 'live' => false ) );
	}
	if ( ! $r['serviceable'] ) {
		wp_send_json_success( array( 'live' => true, 'ok' => false, 'msg' => str_replace( '{pincode}', $pin, gm_opt( 'pincode_no' ) ) ) );
	}
	$msg = $r['date'] ? gm_opt( 'pincode_eta' ) : gm_opt( 'pincode_ok' );
	$msg = str_replace( array( '{pincode}', '{date}' ), array( $pin, $r['date'] ), $msg );
	if ( $r['cod'] && gm_opt( 'pincode_cod' ) ) {
		$msg .= ' · ' . gm_opt( 'pincode_cod' );
	}
	wp_send_json_success( array( 'live' => true, 'ok' => true, 'msg' => $msg ) );
}
add_action( 'wp_ajax_gm_pincode', 'gm_ajax_pincode' );
add_action( 'wp_ajax_nopriv_gm_pincode', 'gm_ajax_pincode' );
