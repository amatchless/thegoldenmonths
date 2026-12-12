<?php
/**
 * "Delivering your baby soon?" popup with a prize wheel.
 * It uses the same WhatsApp form as the Hospital bag list page (name, number and
 * delivery date are saved under Leads). The prize is picked on the server, one per
 * phone number, and its coupon is applied to the bag as soon as it has something in it.
 * Edit it in Appearance > Customize > The Golden Months > Prize wheel popup.
 *
 * @package goldenmonths
 */

defined( 'ABSPATH' ) || exit;

const GM_PRIZE_COOKIE = 'gm_prize';

/**
 * Last 10 digits of a phone number, to spot repeat entries.
 *
 * @param string $phone Phone.
 * @return string
 */
function gm_phone_key( $phone ) {
	return substr( preg_replace( '/\D/', '', (string) $phone ), -10 );
}

/**
 * Prizes from the Customizer: Label | code | chance.
 *
 * @return array[]
 */
function gm_popup_prizes() {
	$out = array();
	foreach ( gm_lines( gm_opt( 'popup_prizes' ) ) as $line ) {
		$parts = array_map( 'trim', explode( '|', $line ) );
		if ( '' === $parts[0] ) {
			continue;
		}
		$out[] = array(
			'index'  => count( $out ),
			'label'  => $parts[0],
			'code'   => strtoupper( $parts[1] ?? '' ),
			'weight' => max( 0, (int) ( $parts[2] ?? 1 ) ),
		);
	}
	return array_slice( $out, 0, 8 );
}

/**
 * Pick a prize for this number (the same one again if they already played).
 *
 * @param string $phone Phone.
 * @return array|null
 */
function gm_popup_prize_for( $phone ) {
	$prizes = gm_popup_prizes();
	if ( ! $prizes ) {
		return null;
	}
	$before = get_posts(
		array(
			'post_type'      => 'gm_lead',
			'post_status'    => 'private',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array( 'key' => '_gm_phone', 'value' => gm_phone_key( $phone ) ),
				array( 'key' => '_gm_prize', 'compare' => 'EXISTS' ),
			),
		)
	);
	if ( $before ) {
		$i = (int) get_post_meta( $before[0], '_gm_prize', true );
		if ( isset( $prizes[ $i ] ) ) {
			return $prizes[ $i ] + array( 'repeat' => true );
		}
	}
	$total = array_sum( wp_list_pluck( $prizes, 'weight' ) );
	if ( $total < 1 ) {
		return $prizes[0];
	}
	$roll = random_int( 1, $total );
	foreach ( $prizes as $p ) {
		$roll -= $p['weight'];
		if ( $roll <= 0 ) {
			return $p;
		}
	}
	return $prizes[0];
}

/**
 * Keep the won code so it applies once the bag has something in it.
 *
 * @param string $code Coupon code.
 */
function gm_popup_remember_code( $code ) {
	if ( $code && ! headers_sent() ) {
		setcookie( GM_PRIZE_COOKIE, $code, array( 'expires' => time() + 30 * DAY_IN_SECONDS, 'path' => COOKIEPATH ? COOKIEPATH : '/', 'secure' => is_ssl(), 'httponly' => true, 'samesite' => 'Lax' ) );
	}
}

// Apply the won code to the bag.
add_action(
	'wp_loaded',
	function () {
		if ( empty( $_COOKIE[ GM_PRIZE_COOKIE ] ) || ! function_exists( 'WC' ) || ! WC()->cart || wp_doing_ajax() ) {
			return;
		}
		$code = wc_format_coupon_code( sanitize_text_field( wp_unslash( $_COOKIE[ GM_PRIZE_COOKIE ] ) ) );
		if ( WC()->cart->is_empty() ) {
			return;
		}
		if ( wc_get_coupon_id_by_code( $code ) && ! WC()->cart->has_discount( $code ) ) {
			WC()->cart->apply_coupon( $code );
		}
		setcookie( GM_PRIZE_COOKIE, '', time() - 3600, COOKIEPATH ? COOKIEPATH : '/' );
	},
	30
);

/**
 * Should the popup be on this page?
 *
 * @return bool
 */
function gm_popup_active() {
	if ( ! gm_opt( 'popup_enable' ) || is_admin() ) {
		return false;
	}
	if ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() ) ) {
		return false;
	}
	return count( gm_popup_prizes() ) > 1;
}

/**
 * The wheel as SVG.
 *
 * @param array[] $prizes Prizes.
 * @return string
 */
function gm_popup_wheel( $prizes ) {
	$n      = count( $prizes );
	$seg    = 360 / $n;
	$colors = 0 === $n % 2 ? array( '#F6DFDF', '#D9B76A' ) : array( '#F6DFDF', '#D9B76A', '#FDF6F3' );
	$svg    = '<svg viewBox="-100 -100 200 200" class="wheel-svg" aria-hidden="true"><g class="wheel-rot" data-wheel>';
	foreach ( $prizes as $i => $p ) {
		$a0   = deg2rad( $i * $seg - 90 );
		$a1   = deg2rad( ( $i + 1 ) * $seg - 90 );
		$fill = $colors[ $i % count( $colors ) ];
		$svg .= sprintf( '<path d="M0 0 L%.2f %.2f A96 96 0 %d 1 %.2f %.2f Z" fill="%s" stroke="#FFFFFF" stroke-width="1.5"/>', 96 * cos( $a0 ), 96 * sin( $a0 ), $seg > 180 ? 1 : 0, 96 * cos( $a1 ), 96 * sin( $a1 ), $fill );
		$mid  = $i * $seg + $seg / 2;
		$flip = $mid > 180 ? 90 : -90; // keep labels upright on both halves
		$svg .= sprintf( '<text transform="rotate(%.2f) translate(0 -60) rotate(%d)" text-anchor="middle" dominant-baseline="middle" class="wheel-label">%s</text>', $mid, $flip, esc_html( $p['label'] ) );
	}
	$svg .= '</g><circle r="96" fill="none" stroke="#C9A04E" stroke-width="3"/><circle r="14" fill="#4B3030"/><path d="M-9 -104 L9 -104 L0 -86 Z" fill="#4B3030"/></svg>';
	return $svg;
}

add_action(
	'wp_footer',
	function () {
		if ( ! gm_popup_active() ) {
			return;
		}
		$prizes = gm_popup_prizes();
		?>
		<dialog class="prize-dialog" id="gm-prize" aria-labelledby="gm-prize-title" data-delay="<?php echo (int) gm_opt( 'popup_delay' ); ?>" data-prizes="<?php echo esc_attr( (string) count( $prizes ) ); ?>">
			<button type="button" class="icon-btn prize-close" data-close-prize aria-label="<?php esc_attr_e( 'Close', 'goldenmonths' ); ?>"><?php echo gm_icon( 'close', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
			<div class="prize-grid">
				<div class="wheel"><?php echo gm_popup_wheel( $prizes ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
				<div class="prize-steps">
				<div class="prize-body stack-16" data-prize-step="form">
					<div class="stack-8">
						<?php if ( gm_opt( 'popup_eyebrow' ) ) : ?><p class="eyebrow"><?php echo esc_html( gm_opt( 'popup_eyebrow' ) ); ?></p><?php endif; ?>
						<h2 class="h3 h3-lg" id="gm-prize-title" tabindex="-1" autofocus><?php echo esc_html( gm_opt( 'popup_heading' ) ); ?></h2>
						<?php if ( gm_opt( 'popup_text' ) ) : ?><p class="body"><?php echo esc_html( gm_opt( 'popup_text' ) ); ?></p><?php endif; ?>
					</div>
					<?php echo gm_whatsapp_form( array( 'button' => gm_opt( 'popup_button' ), 'date' => 'required', 'name' => true, 'source' => 'popup', 'class' => 'prize-form stack-12' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<?php if ( gm_opt( 'popup_note' ) ) : ?><p class="small"><?php echo esc_html( gm_opt( 'popup_note' ) ); ?></p><?php endif; ?>
				</div>
				<div class="prize-body stack-16" data-prize-step="won" hidden>
					<h2 class="h3 h3-lg" data-won-title tabindex="-1" data-template="<?php echo esc_attr( gm_opt( 'popup_won' ) ); ?>"></h2>
					<p class="body" data-won-text data-template="<?php echo esc_attr( gm_opt( 'popup_won_text' ) ); ?>"></p>
					<p class="prize-code"><b data-won-code></b> <button type="button" class="btn2 btn-sm" data-copy-code><?php esc_html_e( 'Copy code', 'goldenmonths' ); ?></button></p>
					<a class="btn" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) ); ?>"><?php esc_html_e( 'Start shopping', 'goldenmonths' ); ?></a>
				</div>
				</div>
			</div>
		</dialog>
		<?php
	},
	5
);
