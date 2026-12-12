<?php
/**
 * "Continue with Google" on the sign-in and create-account forms, without a plugin.
 *
 * Standard OAuth 2.0 authorisation-code flow. The client ID and secret are
 * entered in WooCommerce > Settings > Accounts and privacy (or defined as
 * GM_GOOGLE_CLIENT_ID / GM_GOOGLE_CLIENT_SECRET in wp-config.php). The button
 * only shows once both are set. Google's redirect URL is gm_google_redirect_uri().
 *
 * Google gives no phone number, so customers who don't have one yet are asked
 * for their mobile on My account (and checkout always asks for it).
 *
 * @package goldenmonths
 */

defined( 'ABSPATH' ) || exit;

const GM_GOOGLE_STATE = 'gm_g_state';

/**
 * Client ID and secret.
 *
 * @return array{0:string,1:string}
 */
function gm_google_keys() {
	$id     = defined( 'GM_GOOGLE_CLIENT_ID' ) ? GM_GOOGLE_CLIENT_ID : get_option( 'gm_google_client_id', '' );
	$secret = defined( 'GM_GOOGLE_CLIENT_SECRET' ) ? GM_GOOGLE_CLIENT_SECRET : get_option( 'gm_google_client_secret', '' );
	return array( trim( (string) $id ), trim( (string) $secret ) );
}

/**
 * Is Google sign-in set up?
 *
 * @return bool
 */
function gm_google_enabled() {
	list( $id, $secret ) = gm_google_keys();
	return '' !== $id && '' !== $secret;
}

/**
 * The redirect URL to register in Google Cloud.
 *
 * @return string
 */
function gm_google_redirect_uri() {
	return rest_url( 'gm/v1/google' );
}

/**
 * Where the shopper ends up after signing in.
 *
 * @return string
 */
function gm_google_done_url() {
	$url = wc_get_page_permalink( 'myaccount' );
	return function_exists( 'gm_wishlist_back' ) ? gm_wishlist_back( $url ) : $url;
}

/**
 * Error messages shown on My account after a failed Google sign-in.
 *
 * @return string[]
 */
function gm_google_errors() {
	return array(
		'cancelled' => __( 'Google sign-in was cancelled.', 'goldenmonths' ),
		'expired'   => __( 'Google sign-in timed out. Please try again.', 'goldenmonths' ),
		'failed'    => __( 'We couldn’t sign you in with Google. Please try again or use your email.', 'goldenmonths' ),
		'unverified' => __( 'Your Google account needs a verified email address.', 'goldenmonths' ),
		'staff'     => __( 'Please sign in to this account with your password.', 'goldenmonths' ),
	);
}

/**
 * Leave with an error shown on My account.
 *
 * @param string $code Key of gm_google_errors().
 */
function gm_google_fail( $code ) {
	wp_safe_redirect( add_query_arg( 'gm_google', $code, wc_get_page_permalink( 'myaccount' ) ) );
	exit;
}

add_action(
	'woocommerce_before_customer_login_form',
	function () {
		$code = isset( $_GET['gm_google'] ) ? sanitize_key( $_GET['gm_google'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		$all  = gm_google_errors();
		if ( isset( $all[ $code ] ) ) {
			echo '<ul class="woocommerce-error" role="alert"><li>' . esc_html( $all[ $code ] ) . '</li></ul>';
		}
	},
	5
);

// Settings: WooCommerce > Settings > Accounts and privacy.
add_filter(
	'woocommerce_get_settings_account',
	function ( $settings ) {
		$settings[] = array(
			'title' => __( 'Sign in with Google', 'goldenmonths' ),
			'type'  => 'title',
			'desc'  => sprintf(
				/* translators: %s: redirect URL */
				__( 'Create an OAuth client (type "Web application") in Google Cloud and add this as an authorised redirect URI: %s', 'goldenmonths' ),
				'<code>' . esc_html( gm_google_redirect_uri() ) . '</code>'
			),
			'id'    => 'gm_google',
		);
		$settings[] = array(
			'title' => __( 'Google client ID', 'goldenmonths' ),
			'id'    => 'gm_google_client_id',
			'type'  => 'text',
			'css'   => 'min-width:420px;',
		);
		$settings[] = array(
			'title' => __( 'Google client secret', 'goldenmonths' ),
			'id'    => 'gm_google_client_secret',
			'type'  => 'password',
			'css'   => 'min-width:420px;',
		);
		$settings[] = array( 'type' => 'sectionend', 'id' => 'gm_google' );
		return $settings;
	}
);

// Never autoload the secret on every page.
add_action(
	'update_option_gm_google_client_secret',
	function () {
		if ( function_exists( 'wp_set_option_autoload' ) ) {
			wp_set_option_autoload( 'gm_google_client_secret', false );
		}
	}
);

// The button.
function gm_google_button() {
	if ( ! gm_google_enabled() ) {
		return;
	}
	$url = add_query_arg( 'start', '1', gm_google_redirect_uri() );
	echo '<a class="btn-google" href="' . esc_url( $url ) . '" rel="nofollow">'
		. '<svg width="18" height="18" viewBox="0 0 48 48" aria-hidden="true"><path fill="#FFC107" d="M43.6 20.5H42V20H24v8h11.3C33.7 32.7 29.2 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.8 1.2 7.9 3.1l5.7-5.7C34 6.1 29.3 4 24 4 12.9 4 4 12.9 4 24s8.9 20 20 20 20-8.9 20-20c0-1.3-.1-2.4-.4-3.5z"/><path fill="#FF3D00" d="M6.3 14.7l6.6 4.8C14.7 15.1 19 12 24 12c3.1 0 5.8 1.2 7.9 3.1l5.7-5.7C34 6.1 29.3 4 24 4 16.3 4 9.7 8.3 6.3 14.7z"/><path fill="#4CAF50" d="M24 44c5.2 0 9.9-2 13.4-5.2l-6.2-5.2C29.2 35.1 26.7 36 24 36c-5.2 0-9.6-3.3-11.3-8l-6.5 5C9.5 39.6 16.2 44 24 44z"/><path fill="#1976D2" d="M43.6 20.5H42V20H24v8h11.3c-.8 2.2-2.2 4.2-4.1 5.6l6.2 5.2C37 39.2 44 34 44 24c0-1.3-.1-2.4-.4-3.5z"/></svg>'
		. '<span>' . esc_html__( 'Continue with Google', 'goldenmonths' ) . '</span></a>'
		. '<p class="or-line"><span>' . esc_html__( 'or', 'goldenmonths' ) . '</span></p>';
}
add_action( 'woocommerce_login_form_start', 'gm_google_button' );
add_action( 'woocommerce_register_form_start', 'gm_google_button' );

// Start and finish the Google round trip.
add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'gm/v1',
			'/google',
			array(
				'methods'             => 'GET',
				'permission_callback' => '__return_true',
				'callback'            => 'gm_google_route',
			)
		);
	}
);

/**
 * Handle /wp-json/gm/v1/google.
 *
 * @param WP_REST_Request $req Request.
 */
function gm_google_route( WP_REST_Request $req ) {
	nocache_headers();
	if ( ! gm_google_enabled() ) {
		wp_safe_redirect( wc_get_page_permalink( 'myaccount' ) );
		exit;
	}
	list( $client_id, $secret ) = gm_google_keys();
	$cookie_args = array( 'path' => COOKIEPATH ? COOKIEPATH : '/', 'secure' => is_ssl(), 'httponly' => true, 'samesite' => 'Lax' );

	// Step 1: send the shopper to Google.
	if ( $req->get_param( 'start' ) ) {
		if ( is_user_logged_in() ) {
			wp_safe_redirect( wc_get_page_permalink( 'myaccount' ) );
			exit;
		}
		$state = wp_generate_password( 32, false );
		setcookie( GM_GOOGLE_STATE, $state, array( 'expires' => time() + 600 ) + $cookie_args );
		$auth = add_query_arg(
			array(
				'client_id'     => rawurlencode( $client_id ),
				'redirect_uri'  => rawurlencode( gm_google_redirect_uri() ),
				'response_type' => 'code',
				'scope'         => rawurlencode( 'openid email profile' ),
				'state'         => $state,
				'prompt'        => 'select_account',
			),
			'https://accounts.google.com/o/oauth2/v2/auth'
		);
		wp_redirect( $auth ); // phpcs:ignore WordPress.Security.SafeRedirect -- Google's own sign-in page.
		exit;
	}

	// Step 2: Google sends them back with a code.
	$state = (string) $req->get_param( 'state' );
	$saved = isset( $_COOKIE[ GM_GOOGLE_STATE ] ) ? sanitize_text_field( wp_unslash( $_COOKIE[ GM_GOOGLE_STATE ] ) ) : '';
	setcookie( GM_GOOGLE_STATE, '', array( 'expires' => time() - 3600 ) + $cookie_args );
	// WordPress drops ?error= from the request, so read Google's error from the raw query string.
	parse_str( (string) ( $_SERVER['QUERY_STRING'] ?? '' ), $gm_q ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	if ( ! empty( $gm_q['error'] ) ) {
		gm_google_fail( 'cancelled' );
	}
	if ( '' === $saved || ! hash_equals( $saved, $state ) || ! $req->get_param( 'code' ) ) {
		gm_google_fail( 'expired' );
	}

	$token = wp_remote_post(
		'https://oauth2.googleapis.com/token',
		array(
			'timeout' => 15,
			'body'    => array(
				'code'          => (string) $req->get_param( 'code' ),
				'client_id'     => $client_id,
				'client_secret' => $secret,
				'redirect_uri'  => gm_google_redirect_uri(),
				'grant_type'    => 'authorization_code',
			),
		)
	);
	$token = json_decode( wp_remote_retrieve_body( $token ), true );
	if ( empty( $token['access_token'] ) ) {
		gm_google_fail( 'failed' );
	}
	$info = wp_remote_get( 'https://openidconnect.googleapis.com/v1/userinfo', array( 'timeout' => 15, 'headers' => array( 'Authorization' => 'Bearer ' . $token['access_token'] ) ) );
	$info = json_decode( wp_remote_retrieve_body( $info ), true );
	if ( empty( $info['sub'] ) || empty( $info['email'] ) || empty( $info['email_verified'] ) ) {
		gm_google_fail( 'unverified' );
	}

	$user_id = gm_google_find_or_create( $info );
	if ( is_wp_error( $user_id ) ) {
		gm_google_fail( 'failed' );
	}
	$user = get_user_by( 'id', $user_id );
	if ( user_can( $user, 'edit_posts' ) ) {
		// Staff accounts keep their password sign-in.
		gm_google_fail( 'staff' );
	}
	wp_set_current_user( $user_id );
	wp_set_auth_cookie( $user_id, true, is_ssl() );
	do_action( 'wp_login', $user->user_login, $user ); // Saves any wishlist product they tapped.
	wp_safe_redirect( gm_google_done_url() );
	exit;
}

/**
 * Match the Google account to a customer, or create one.
 *
 * @param array $info Google profile.
 * @return int|WP_Error
 */
function gm_google_find_or_create( $info ) {
	$sub   = sanitize_text_field( $info['sub'] );
	$email = sanitize_email( $info['email'] );
	$found = get_users( array( 'meta_key' => '_gm_google_sub', 'meta_value' => $sub, 'number' => 1, 'fields' => 'ID' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	if ( $found ) {
		return (int) $found[0];
	}
	$user = get_user_by( 'email', $email );
	if ( $user ) {
		update_user_meta( $user->ID, '_gm_google_sub', $sub );
		return (int) $user->ID;
	}
	$first   = sanitize_text_field( $info['given_name'] ?? '' );
	$last    = sanitize_text_field( $info['family_name'] ?? '' );
	$user_id = wc_create_new_customer( $email, '', wp_generate_password( 24 ), array( 'first_name' => $first, 'last_name' => $last ) );
	if ( is_wp_error( $user_id ) ) {
		return $user_id;
	}
	update_user_meta( $user_id, '_gm_google_sub', $sub );
	$customer = new WC_Customer( $user_id );
	$customer->set_first_name( $first );
	$customer->set_last_name( $last );
	$customer->set_display_name( trim( $first . ' ' . $last ) );
	$customer->set_billing_first_name( $first );
	$customer->set_billing_last_name( $last );
	$customer->set_shipping_first_name( $first );
	$customer->set_shipping_last_name( $last );
	$customer->set_billing_email( $email );
	$customer->save();
	return (int) $user_id;
}

// Ask customers without a mobile number for one on My account.
add_action(
	'woocommerce_account_content',
	function () {
		$phone = get_user_meta( get_current_user_id(), 'billing_phone', true );
		if ( $phone ) {
			return;
		}
		?>
		<form class="card mobile-ask" method="post">
			<label class="field" for="gm_mobile"><?php esc_html_e( 'Add your mobile number for delivery updates', 'goldenmonths' ); ?></label>
			<div class="coupon-row">
				<input class="input" type="tel" id="gm_mobile" name="gm_mobile" inputmode="numeric" autocomplete="tel" placeholder="<?php esc_attr_e( '10-digit mobile number', 'goldenmonths' ); ?>" required>
				<button class="btn2" type="submit"><?php esc_html_e( 'Save', 'goldenmonths' ); ?></button>
			</div>
			<?php wp_nonce_field( 'gm_mobile', 'gm_mobile_nonce' ); ?>
		</form>
		<?php
	},
	5
);

add_action(
	'template_redirect',
	function () {
		if ( empty( $_POST['gm_mobile_nonce'] ) || ! is_user_logged_in() ) {
			return;
		}
		if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['gm_mobile_nonce'] ) ), 'gm_mobile' ) ) {
			return;
		}
		$phone = gm_clean_mobile( sanitize_text_field( wp_unslash( $_POST['gm_mobile'] ?? '' ) ) );
		if ( '' === $phone ) {
			wc_add_notice( __( 'Please enter a valid 10-digit mobile number.', 'goldenmonths' ), 'error' );
			return;
		}
		$customer = new WC_Customer( get_current_user_id() );
		$customer->set_billing_phone( $phone );
		$customer->set_shipping_phone( $phone );
		$customer->save();
		wc_add_notice( __( 'Mobile number saved.', 'goldenmonths' ) );
		wp_safe_redirect( wc_get_page_permalink( 'myaccount' ) );
		exit;
	}
);
