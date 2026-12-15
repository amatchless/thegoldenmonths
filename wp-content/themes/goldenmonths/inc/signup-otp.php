<?php
/**
 * Email code (OTP) on Create an account. The shopper taps "Send code" next to
 * their email, we email a 6-digit code, and the account is only created when
 * that code is typed in. Codes last 15 minutes and allow 5 tries. Turn it off
 * in WooCommerce > Settings > Accounts and privacy.
 *
 * Google sign-ups skip this: Google has already verified the address.
 *
 * @package goldenmonths
 */

defined( 'ABSPATH' ) || exit;

/**
 * Is the email code required?
 *
 * @return bool
 */
function gm_otp_enabled() {
	return 'no' !== get_option( 'gm_signup_otp', 'yes' );
}

/**
 * Transient key for an email address.
 *
 * @param string $email Email.
 * @return string
 */
function gm_otp_key( $email ) {
	return 'gm_otp_' . md5( strtolower( trim( $email ) ) );
}

/**
 * Keyed hash of a code, so codes are never stored as typed.
 *
 * @param string $email Email.
 * @param string $code  Code.
 * @return string
 */
function gm_otp_hash( $email, $code ) {
	return hash_hmac( 'sha256', strtolower( trim( $email ) ) . '|' . $code, wp_salt( 'nonce' ) );
}

add_filter(
	'woocommerce_get_settings_account',
	function ( $settings ) {
		$settings[] = array( 'title' => __( 'Email code at sign-up', 'goldenmonths' ), 'type' => 'title', 'id' => 'gm_otp' );
		$settings[] = array(
			'title'   => __( 'Verify email', 'goldenmonths' ),
			'desc'    => __( 'Ask for a 6-digit code sent to the shopper’s email before creating an account (needs working email, see WP Mail SMTP)', 'goldenmonths' ),
			'id'      => 'gm_signup_otp',
			'type'    => 'checkbox',
			'default' => 'yes',
		);
		$settings[] = array( 'type' => 'sectionend', 'id' => 'gm_otp' );
		return $settings;
	}
);

/**
 * The code field, shown under the email on Create an account.
 */
function gm_otp_field() {
	if ( ! gm_otp_enabled() ) {
		return;
	}
	?>
	<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide otp-row">
		<label for="reg_otp"><?php esc_html_e( 'Email code', 'goldenmonths' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span><span class="screen-reader-text"><?php esc_html_e( 'Required', 'woocommerce' ); ?></span></label>
		<span class="otp-line">
			<input type="text" class="woocommerce-Input input-text" name="gm_otp" id="reg_otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" placeholder="<?php esc_attr_e( '6-digit code', 'goldenmonths' ); ?>" required aria-required="true" aria-describedby="otp-msg">
			<button type="button" class="btn2 otp-send" data-otp-send><?php esc_html_e( 'Send code', 'goldenmonths' ); ?></button>
		</span>
		<span class="small otp-msg" id="otp-msg" role="status" aria-live="polite"><?php esc_html_e( 'Tap Send code and we’ll email you a 6-digit code.', 'goldenmonths' ); ?></span>
	</p>
	<?php
}

// Send a code.
function gm_otp_send() {
	check_ajax_referer( 'gm_site', 'nonce' );
	$email = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
	if ( ! is_email( $email ) ) {
		wp_send_json_error( array( 'msg' => __( 'Please enter a valid email address first.', 'goldenmonths' ) ) );
	}
	if ( email_exists( $email ) ) {
		wp_send_json_error( array( 'msg' => __( 'There’s already an account with this email. Please sign in instead.', 'goldenmonths' ) ) );
	}
	// Limit: one code a minute per email, 10 an hour per visitor.
	$ip      = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$ip_key  = 'gm_otp_ip_' . md5( $ip );
	$ip_hits = (int) get_transient( $ip_key );
	$prev    = get_transient( gm_otp_key( $email ) );
	if ( $ip_hits >= 10 || ( is_array( $prev ) && time() - $prev['sent'] < 60 ) ) {
		wp_send_json_error( array( 'msg' => __( 'Please wait a minute before asking for another code.', 'goldenmonths' ) ) );
	}
	$code = str_pad( (string) random_int( 0, 999999 ), 6, '0', STR_PAD_LEFT );
	$name = get_bloginfo( 'name' );
	/* translators: 1: code, 2: shop name */
	$subject = sprintf( __( '%1$s is your %2$s code', 'goldenmonths' ), $code, $name );
	/* translators: 1: code */
	$body = sprintf( __( "Your code to create an account is %1\$s.\n\nIt works for 15 minutes. If you didn't ask for it, you can ignore this email.", 'goldenmonths' ), $code ) . "\n\n" . $name;
	if ( ! wp_mail( $email, $subject, $body ) ) {
		wp_send_json_error( array( 'msg' => __( 'We couldn’t send the email just now. Please try again, or message us on WhatsApp.', 'goldenmonths' ) ) );
	}
	set_transient( gm_otp_key( $email ), array( 'hash' => gm_otp_hash( $email, $code ), 'sent' => time(), 'tries' => 0 ), 15 * MINUTE_IN_SECONDS );
	set_transient( $ip_key, $ip_hits + 1, HOUR_IN_SECONDS );
	/* translators: %s: email */
	wp_send_json_success( array( 'msg' => sprintf( __( 'Code sent to %s. Check your inbox (and spam).', 'goldenmonths' ), $email ) ) );
}
add_action( 'wp_ajax_nopriv_gm_send_otp', 'gm_otp_send' );
add_action( 'wp_ajax_gm_send_otp', 'gm_otp_send' );

// Check the code before WooCommerce creates the account.
add_filter(
	'woocommerce_process_registration_errors',
	function ( $errors, $username, $password, $email ) {
		if ( ! gm_otp_enabled() || $errors->has_errors() ) {
			return $errors;
		}
		$code  = preg_replace( '/\D/', '', sanitize_text_field( wp_unslash( $_POST['gm_otp'] ?? '' ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
		$saved = get_transient( gm_otp_key( $email ) );
		if ( ! is_array( $saved ) ) {
			$errors->add( 'gm_otp', __( 'Please tap Send code and enter the 6-digit code we email you.', 'goldenmonths' ) );
			return $errors;
		}
		if ( $saved['tries'] >= 5 ) {
			delete_transient( gm_otp_key( $email ) );
			$errors->add( 'gm_otp', __( 'Too many wrong codes. Please ask for a new one.', 'goldenmonths' ) );
			return $errors;
		}
		if ( ! hash_equals( $saved['hash'], gm_otp_hash( $email, $code ) ) ) {
			++$saved['tries'];
			set_transient( gm_otp_key( $email ), $saved, 15 * MINUTE_IN_SECONDS );
			$errors->add( 'gm_otp', __( 'That code doesn’t match. Please check the email and try again.', 'goldenmonths' ) );
			return $errors;
		}
		delete_transient( gm_otp_key( $email ) );
		return $errors;
	},
	30,
	4
);
