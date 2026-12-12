<?php
/**
 * Form handling: WhatsApp checklist sign-ups and Help page messages.
 * Every submission is saved under "Leads" in the admin and emailed to the shop.
 *
 * @package goldenmonths
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		register_post_type(
			'gm_lead',
			array(
				'labels'              => array(
					'name'          => __( 'Leads and messages', 'goldenmonths' ),
					'singular_name' => __( 'Lead', 'goldenmonths' ),
					'menu_name'     => __( 'Leads', 'goldenmonths' ),
				),
				'public'              => false,
				'show_ui'             => true,
				'show_in_menu'        => true,
				'menu_icon'           => 'dashicons-email-alt',
				'menu_position'       => 58,
				'supports'            => array( 'title', 'editor' ),
				'capability_type'     => 'post',
				'capabilities'        => array( 'create_posts' => 'do_not_allow' ),
				'map_meta_cap'        => true,
				'exclude_from_search' => true,
			)
		);
	}
);

add_filter(
	'manage_gm_lead_posts_columns',
	function ( $cols ) {
		return array(
			'cb'        => $cols['cb'],
			'title'     => __( 'From', 'goldenmonths' ),
			'gm_source' => __( 'Form', 'goldenmonths' ),
			'date'      => $cols['date'],
		);
	}
);
add_action(
	'manage_gm_lead_posts_custom_column',
	function ( $col, $id ) {
		if ( 'gm_source' === $col ) {
			echo esc_html( get_post_meta( $id, '_gm_source', true ) );
		}
	},
	10,
	2
);

/**
 * Store a lead and email it.
 *
 * @param string $title   Title.
 * @param array  $fields  Label => value.
 * @param string $source  Form name.
 * @param array  $meta    Extra post meta.
 */
function gm_store_lead( $title, $fields, $source, $meta = array() ) {
	$body = '';
	foreach ( $fields as $label => $value ) {
		if ( '' !== $value ) {
			$body .= $label . ': ' . $value . "\n";
		}
	}
	$id = wp_insert_post(
		array(
			'post_type'    => 'gm_lead',
			'post_status'  => 'private',
			'post_title'   => $title,
			'post_content' => $body,
		)
	);
	if ( $id && ! is_wp_error( $id ) ) {
		update_post_meta( $id, '_gm_source', $source );
		foreach ( $meta as $k => $v ) {
			if ( '' !== $v ) {
				update_post_meta( $id, $k, $v );
			}
		}
	}
	$to = gm_opt( 'lead_email' ) ? gm_opt( 'lead_email' ) : get_option( 'admin_email' );
	wp_mail( $to, sprintf( '[%s] %s', get_bloginfo( 'name' ), $title ), $body );
	do_action( 'gm_lead_stored', $id, $fields, $source );
}

/**
 * Finish a form request: JSON for the site script, redirect otherwise.
 *
 * @param bool   $ok      Success.
 * @param string $message Message.
 * @param array  $extra   More data for the site script.
 */
function gm_form_done( $ok, $message, $extra = array() ) {
	if ( wp_doing_ajax() || ( isset( $_SERVER['HTTP_ACCEPT'] ) && false !== strpos( sanitize_text_field( wp_unslash( $_SERVER['HTTP_ACCEPT'] ) ), 'application/json' ) ) ) {
		wp_send_json( array_merge( $extra, array( 'ok' => $ok, 'message' => $message ) ), $ok ? 200 : 400 );
	}
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	wp_safe_redirect( add_query_arg( 'gm_form', $ok ? 'sent' : 'error', $back ) );
	exit;
}

/**
 * Basic spam checks: nonce, honeypot, rate limit per IP.
 *
 * @param string $action Nonce action.
 * @return bool
 */
function gm_form_ok( $action ) {
	if ( ! isset( $_POST['gm_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['gm_nonce'] ), $action ) ) {
		return false;
	}
	if ( ! empty( $_POST['website'] ) ) {
		return false;
	}
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'gm_rl_' . md5( $ip );
	$n   = (int) get_transient( $key );
	if ( $n > 8 ) {
		return false;
	}
	set_transient( $key, $n + 1, HOUR_IN_SECONDS );
	return true;
}

$gm_lead_handler = function () {
	if ( ! gm_form_ok( 'gm_lead' ) ) {
		gm_form_done( false, __( 'Sorry, that didn’t go through. Please try again.', 'goldenmonths' ) );
	}
	$phone = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) ); // phpcs:ignore WordPress.Security.NonceVerification
	if ( strlen( preg_replace( '/\D/', '', $phone ) ) < 10 ) {
		gm_form_done( false, __( 'Please enter a 10-digit mobile number.', 'goldenmonths' ) );
	}
	// phpcs:disable WordPress.Security.NonceVerification -- checked in gm_form_ok().
	$due    = sanitize_text_field( wp_unslash( $_POST['due_date'] ?? '' ) );
	$name   = sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) );
	$source = sanitize_key( wp_unslash( $_POST['source'] ?? 'checklist' ) );
	// phpcs:enable
	$prize = null;
	if ( 'popup' === $source ) {
		if ( ! $name || ! $due ) {
			gm_form_done( false, __( 'Please fill in your name and delivery date.', 'goldenmonths' ) );
		}
		$prize = gm_popup_prize_for( $phone );
	}
	gm_store_lead(
		$prize
			? sprintf( /* translators: 1: name, 2: phone */ __( 'Prize wheel: %1$s, %2$s', 'goldenmonths' ), $name, $phone )
			: sprintf( /* translators: %s: phone */ __( 'Checklist request from %s', 'goldenmonths' ), trim( $name . ' ' . $phone ) ),
		array(
			__( 'Name', 'goldenmonths' )     => $name,
			__( 'WhatsApp', 'goldenmonths' ) => $phone,
			__( 'Due date', 'goldenmonths' ) => $due,
			__( 'Prize', 'goldenmonths' )    => $prize ? $prize['label'] . ' (' . $prize['code'] . ')' : '',
			__( 'Page', 'goldenmonths' )     => wp_get_referer(),
		),
		$source,
		array( '_gm_phone' => gm_phone_key( $phone ), '_gm_prize' => $prize ? $prize['index'] : '' )
	);
	if ( $prize ) {
		gm_popup_remember_code( $prize['code'] );
		gm_form_done( true, __( 'Thank you.', 'goldenmonths' ), array( 'prize' => $prize ) );
	}
	gm_form_done( true, __( 'Thank you. We’ll send the list on WhatsApp shortly.', 'goldenmonths' ) );
};
add_action( 'admin_post_gm_lead', $gm_lead_handler );
add_action( 'admin_post_nopriv_gm_lead', $gm_lead_handler );

$gm_contact_handler = function () {
	if ( ! gm_form_ok( 'gm_contact' ) ) {
		gm_form_done( false, __( 'Sorry, that didn’t go through. Please try again.', 'goldenmonths' ) );
	}
	// phpcs:disable WordPress.Security.NonceVerification -- checked in gm_form_ok().
	$name    = sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) );
	$contact = sanitize_text_field( wp_unslash( $_POST['contact'] ?? '' ) );
	$order   = sanitize_text_field( wp_unslash( $_POST['order'] ?? '' ) );
	$message = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );
	// phpcs:enable
	if ( ! $name || ! $contact || ! $message ) {
		gm_form_done( false, __( 'Please fill in your name, phone or email, and a message.', 'goldenmonths' ) );
	}
	gm_store_lead(
		sprintf( /* translators: %s: name */ __( 'Message from %s', 'goldenmonths' ), $name ),
		array(
			__( 'Name', 'goldenmonths' )           => $name,
			__( 'Phone or email', 'goldenmonths' ) => $contact,
			__( 'Order number', 'goldenmonths' )   => $order,
			__( 'Message', 'goldenmonths' )        => $message,
		),
		'help'
	);
	gm_form_done( true, __( 'Thank you. We’ll reply within one working day.', 'goldenmonths' ) );
};
add_action( 'admin_post_gm_contact', $gm_contact_handler );
add_action( 'admin_post_nopriv_gm_contact', $gm_contact_handler );
