<?php
/**
 * Google Tag Manager plus GA4-style ecommerce events in the dataLayer.
 * Add GA4, Meta Pixel and Google Ads tags inside GTM; they can all read these events:
 * view_item, add_to_cart (assets/js/site.js), view_cart, begin_checkout, purchase.
 *
 * @package goldenmonths
 */

defined( 'ABSPATH' ) || exit;

/**
 * GTM container id, if set and valid.
 *
 * @return string
 */
function gm_gtm_id() {
	$id = strtoupper( trim( (string) gm_opt( 'gtm_id' ) ) );
	return preg_match( '/^GTM-[A-Z0-9]+$/', $id ) ? $id : '';
}

add_action(
	'wp_head',
	function () {
		echo "<script>window.dataLayer=window.dataLayer||[];</script>\n";
		$id = gm_gtm_id();
		if ( ! $id ) {
			return;
		}
		?>
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','<?php echo esc_js( $id ); ?>');</script>
		<?php
	},
	2
);

add_action(
	'wp_body_open',
	function () {
		$id = gm_gtm_id();
		if ( $id ) {
			echo '<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=' . esc_attr( $id ) . '" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>';
		}
	}
);

/**
 * Push an event to the dataLayer.
 *
 * @param string $event Event name.
 * @param array  $data  Ecommerce data.
 */
function gm_datalayer_push( $event, $data ) {
	printf(
		"<script>window.dataLayer.push({ecommerce:null});window.dataLayer.push(%s);</script>\n",
		wp_json_encode( array( 'event' => $event, 'ecommerce' => $data ) )
	);
}

/**
 * Item list for a set of cart/order lines.
 *
 * @param array $lines Array of array( product, qty, price ).
 * @return array
 */
function gm_items_from_lines( $lines ) {
	$items = array();
	foreach ( $lines as $l ) {
		if ( ! $l[0] ) {
			continue;
		}
		$item             = json_decode( gm_item_json( $l[0] ), true );
		$item['quantity'] = (int) $l[1];
		$item['price']    = (float) $l[2];
		$items[]          = $item;
	}
	return $items;
}

add_action(
	'wp_footer',
	function () {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return;
		}
		$currency = get_woocommerce_currency();
		if ( is_product() ) {
			$product = wc_get_product( get_queried_object_id() );
			if ( $product ) {
				$item = json_decode( gm_item_json( $product ), true );
				gm_datalayer_push( 'view_item', array( 'currency' => $currency, 'value' => $item['price'], 'items' => array( $item ) ) );
			}
			return;
		}
		if ( ( is_cart() || ( is_checkout() && ! is_order_received_page() ) ) && WC()->cart ) {
			$lines = array();
			foreach ( WC()->cart->get_cart() as $line ) {
				$lines[] = array( $line['data'], $line['quantity'], $line['line_total'] / max( 1, $line['quantity'] ) );
			}
			gm_datalayer_push( is_cart() ? 'view_cart' : 'begin_checkout', array( 'currency' => $currency, 'value' => (float) WC()->cart->get_total( 'edit' ), 'items' => gm_items_from_lines( $lines ) ) );
			return;
		}
		if ( is_order_received_page() ) {
			$order_id = absint( get_query_var( 'order-received' ) );
			$order    = $order_id ? wc_get_order( $order_id ) : null;
			$key      = isset( $_GET['key'] ) ? wc_clean( wp_unslash( $_GET['key'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
			if ( ! $order || ! hash_equals( $order->get_order_key(), $key ) || $order->get_meta( '_gm_tracked' ) ) {
				return;
			}
			$lines = array();
			foreach ( $order->get_items() as $item ) {
				$lines[] = array( $item->get_product(), $item->get_quantity(), $order->get_item_total( $item, true ) );
			}
			gm_datalayer_push(
				'purchase',
				array(
					'transaction_id' => $order->get_order_number(),
					'currency'       => $order->get_currency(),
					'value'          => (float) $order->get_total(),
					'tax'            => (float) $order->get_total_tax(),
					'shipping'       => (float) $order->get_shipping_total(),
					'coupon'         => implode( ',', $order->get_coupon_codes() ),
					'items'          => gm_items_from_lines( $lines ),
				)
			);
			$order->update_meta_data( '_gm_tracked', 1 );
			$order->save();
		}
	},
	20
);
