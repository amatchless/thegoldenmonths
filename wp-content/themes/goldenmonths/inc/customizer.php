<?php
/**
 * Appearance > Customize: site-wide content (announcement bar, header, footer,
 * contact details, product-page defaults, checkout gift options, tracking).
 *
 * @package goldenmonths
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'customize_register',
	function ( WP_Customize_Manager $wp ) {
		$d = gm_option_defaults();

		$wp->add_panel( 'gm_panel', array( 'title' => __( 'The Golden Months', 'goldenmonths' ), 'priority' => 20 ) );

		$sections = array(
			'gm_header'   => array( __( 'Header and announcement bar', 'goldenmonths' ), array(
				'announcement'     => array( 'text', __( 'Announcement bar text (leave empty to hide)', 'goldenmonths' ) ),
				'announcement_url' => array( 'url', __( 'Announcement bar link (optional)', 'goldenmonths' ) ),
				'brand_name'       => array( 'text', __( 'Brand name (shown when no logo is set)', 'goldenmonths' ) ),
				'brand_tagline'    => array( 'text', __( 'Line under the brand name', 'goldenmonths' ) ),
			) ),
			'gm_contact'  => array( __( 'Contact details', 'goldenmonths' ), array(
				'whatsapp'         => array( 'text', __( 'WhatsApp number', 'goldenmonths' ) ),
				'whatsapp_message' => array( 'text', __( 'Prefilled WhatsApp message', 'goldenmonths' ) ),
				'phone'            => array( 'text', __( 'Phone number', 'goldenmonths' ) ),
				'email'            => array( 'text', __( 'Email address (optional)', 'goldenmonths' ) ),
				'hours'            => array( 'text', __( 'Opening hours', 'goldenmonths' ) ),
				'address'          => array( 'textarea', __( 'Full address (Help page)', 'goldenmonths' ) ),
				'address_short'    => array( 'text', __( 'Short address (footer)', 'goldenmonths' ) ),
				'instagram'        => array( 'url', __( 'Instagram URL', 'goldenmonths' ) ),
				'facebook'         => array( 'url', __( 'Facebook URL', 'goldenmonths' ) ),
				'youtube'          => array( 'url', __( 'YouTube URL', 'goldenmonths' ) ),
			) ),
			'gm_footer'   => array( __( 'Footer', 'goldenmonths' ), array(
				'footer_blurb'         => array( 'textarea', __( 'Line under the brand name', 'goldenmonths' ) ),
				'footer_col_title_1'   => array( 'text', __( 'Column 1 heading (links: Appearance > Menus > Footer column 1)', 'goldenmonths' ) ),
				'footer_col_title_2'   => array( 'text', __( 'Column 2 heading (links: Footer column 2)', 'goldenmonths' ) ),
				'footer_contact_title' => array( 'text', __( 'Contact column heading', 'goldenmonths' ) ),
				'copyright'            => array( 'text', __( 'Copyright line ({year} becomes the current year)', 'goldenmonths' ) ),
				'footer_legal'         => array( 'text', __( 'Right-hand footer line', 'goldenmonths' ) ),
			) ),
			'gm_product'  => array( __( 'Product pages', 'goldenmonths' ), array(
				'trust_points'    => array( 'textarea', __( 'Reassurance points under Add to bag (one per line)', 'goldenmonths' ) ),
				'tax_note'        => array( 'text', __( 'Line under the price', 'goldenmonths' ) ),
				'delivery_title'  => array( 'text', __( 'Delivery panel heading', 'goldenmonths' ) ),
				'delivery_text'   => array( 'textarea', __( 'Delivery panel text (same on every product)', 'goldenmonths' ) ),
				'pincode_title'   => array( 'text', __( 'Pincode checker label (leave empty to hide)', 'goldenmonths' ) ),
				'pincode_ok'      => array( 'text', __( 'Pincode message when we deliver ({pincode} is replaced)', 'goldenmonths' ) ),
				'pincode_bad'     => array( 'text', __( 'Message for an invalid pincode', 'goldenmonths' ) ),
				'pincode_blocked' => array( 'textarea', __( 'Pincodes or prefixes you cannot deliver to (one per line, e.g. 7441)', 'goldenmonths' ) ),
			) ),
			'gm_checkout' => array( __( 'Checkout and order confirmation', 'goldenmonths' ), array(
				'gift_enable'     => array( 'checkbox', __( 'Show the gift option at checkout', 'goldenmonths' ) ),
				'gift_label'      => array( 'text', __( 'Gift checkbox label', 'goldenmonths' ) ),
				'gift_help'       => array( 'text', __( 'Gift checkbox hint', 'goldenmonths' ) ),
				'gift_note_label' => array( 'text', __( 'Gift note label', 'goldenmonths' ) ),
				'thanks_next'     => array( 'textarea', __( '"What happens next" steps on the thank-you page (Title | text, one per line)', 'goldenmonths' ) ),
			) ),
			'gm_leads'    => array( __( 'Forms and WhatsApp list', 'goldenmonths' ), array(
				'lead_email'         => array( 'text', __( 'Send form messages to (default: the admin email)', 'goldenmonths' ) ),
				'whatsapp_list_note' => array( 'text', __( 'Small print under the WhatsApp checklist form', 'goldenmonths' ) ),
				'checklist_pdf'      => array( 'url', __( 'Hospital bag checklist PDF link (sent after sign-up)', 'goldenmonths' ) ),
			) ),
			'gm_tracking' => array( __( 'Analytics and ads', 'goldenmonths' ), array(
				'gtm_id' => array( 'text', __( 'Google Tag Manager container ID (GTM-XXXXXXX). Set up GA4, Meta Pixel and Google Ads tags inside GTM.', 'goldenmonths' ) ),
			) ),
		);

		$priority = 10;
		foreach ( $sections as $section_id => $section ) {
			$wp->add_section( $section_id, array( 'title' => $section[0], 'panel' => 'gm_panel', 'priority' => $priority += 10 ) );
			foreach ( $section[1] as $key => $control ) {
				list( $type, $label ) = $control;
				$sanitize             = array(
					'text'     => 'sanitize_text_field',
					'textarea' => 'sanitize_textarea_field',
					'url'      => 'gm_sanitize_link',
					'checkbox' => 'absint',
				)[ $type ];
				$wp->add_setting(
					'gm_' . $key,
					array(
						'default'           => $d[ $key ] ?? '',
						'sanitize_callback' => $sanitize,
						'transport'         => 'refresh',
					)
				);
				$wp->add_control(
					'gm_' . $key,
					array(
						'label'   => $label,
						'section' => $section_id,
						'type'    => 'url' === $type ? 'text' : $type,
					)
				);
			}
		}
	}
);

/**
 * Allow full URLs and site-relative paths like /shop/.
 *
 * @param string $value Value.
 * @return string
 */
function gm_sanitize_link( $value ) {
	$value = trim( (string) $value );
	if ( '' === $value ) {
		return '';
	}
	if ( '/' === $value[0] || '#' === $value[0] ) {
		return sanitize_text_field( $value );
	}
	return esc_url_raw( $value );
}
