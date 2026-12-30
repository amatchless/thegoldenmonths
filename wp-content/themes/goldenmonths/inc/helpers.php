<?php
/**
 * Small helpers used across templates.
 *
 * @package goldenmonths
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default values for every Customizer setting. Templates read options through gm_opt()
 * so a fresh install shows the approved design copy until someone edits it.
 */
function gm_option_defaults() {
	return array(
		'announcement'        => 'Free delivery over ₹999 · Cash on delivery · 7-day easy returns',
		'announcement_url'    => '',
		'brand_name'          => 'The Golden Months',
		'brand_tagline'       => 'Mother needs the mothering too',
		'seo_home_title'      => 'Postpartum recovery kits for new mothers | The Golden Months',
		'seo_home_desc'       => 'Care for every mother: pregnancy, hospital bag and postpartum recovery kits, belts, teas and bath care, gift-boxed and delivered across India.',
		'seo_default_desc'    => 'Postpartum recovery care from The Golden Months: kits and essentials for the first six weeks after birth, delivered across India.',
		'footer_blurb'        => 'For a mother, by a mother. Because mother needs the mothering too.',
		'footer_col_title_1'  => 'Shop',
		'footer_col_title_2'  => 'Help',
		'footer_contact_title' => 'Talk to us',
		'footer_legal'        => 'Secure payments by Razorpay · Shipping by Shiprocket',
		'copyright'           => '© {year} The Golden Months™',
		'whatsapp'            => '+91 98702 54391',
		'whatsapp_message'    => 'Hi, I have a question about The Golden Months.',
		'phone'               => '+91 12931 60239',
		'email'               => '',
		'hours'               => 'Mon–Sat, 10 AM to 7 PM',
		'address'             => 'Prop. No. 55, Second Floor, Saidulajaib, New Delhi 110030',
		'address_short'       => 'New Delhi 110030',
		'instagram'           => 'https://www.instagram.com/thegoldenmonths_official/',
		'facebook'            => '',
		'youtube'             => '',
		'gtm_id'              => '',
		'trust_points'        => "Cash on delivery\n7-day returns or exchange\nGift-boxed with a note\nSecure payment by Razorpay",
		'tax_note'            => 'Plus 18% GST, added at checkout',
		'safety_title'        => 'Safety and allergies',
		'safety_text'         => 'Please read the label and ingredient list on the pack before use. Some people are allergic or sensitive to natural ingredients, fragrances or fabrics. If you are pregnant, breastfeeding, have stitches or a wound, take medication or have a medical condition, ask your doctor first. Stop using it and seek medical advice if you notice redness, itching, a rash, swelling or difficulty breathing. Our products support self-care and are not a substitute for medical advice or treatment.',
		'delivery_title'      => 'Delivery, COD and returns',
		'delivery_text'       => 'Free delivery on orders over ₹999. Cash on delivery available on most pincodes. Return or exchange unopened items within 7 days.',
		'pincode_title'       => 'Check delivery to your pincode',
		'pincode_ok'          => 'Delivers to {pincode} in 3 to 6 days · COD available',
		'pincode_eta'         => 'Delivers to {pincode} by {date}',
		'pincode_cod'         => 'Cash on delivery available',
		'pincode_no'          => 'Sorry, we don’t deliver to {pincode} yet. Message us on WhatsApp and we’ll try to help.',
		'pincode_bad'         => 'Please enter a valid 6-digit pincode.',
		'pincode_blocked'     => '',
		'gift_enable'         => 1,
		'gift_label'          => 'This is a gift',
		'gift_help'           => 'We leave the invoice and prices out of the box.',
		'gift_note_label'     => 'Your note (we print it and tuck it inside the lid)',
		'thanks_next'         => "We pack your order|Usually within one working day.\nYou get tracking on WhatsApp|As soon as the courier picks it up.\nIt arrives at the door|Cash on delivery orders are paid here.",
		'lead_email'          => '',
		'whatsapp_list_note'  => 'We’ll message you twice, then stop. Reply STOP any time.',
		'checklist_pdf'       => '',
		'free_ship_min'       => 999,
		'ship_label'          => 'Standard delivery',
		'bag_free_note'       => 'Your order ships free.',
		'bag_progress_note'   => 'Add {amount} more for free delivery.',
		'bag_pay_note'        => 'UPI, cards, netbanking, wallets or cash on delivery',
		'bag_suggest_title'   => 'Add to your order',
		'bundle_enable'       => 1,
		'bundle_percent'      => '5',
		'bundle_heading'      => 'Frequently bought together',
		'bundle_note'         => 'Add one or more and get {percent}% off your whole order.',
		'bundle_button'       => 'Add selected to bag',
		'bundle_label'        => 'Bought-together offer',
		'bundle_kit_cat'      => 'recovery-kits',
		'popup_enable'        => 1,
		'popup_delay'         => '12',
		'popup_eyebrow'       => 'For mothers-to-be',
		'popup_heading'       => 'Delivering your baby soon?',
		'popup_text'          => 'Tell us your delivery date and spin the wheel for a gift for your recovery.',
		'popup_button'        => 'Spin the wheel',
		'popup_note'          => 'We’ll send your gift code and the hospital bag list on WhatsApp. No spam.',
		'popup_prizes'        => "5% off|TGM5|40\n10% off|TGM10|30\n₹250 off kits|TGM250|20\n15% off|TGM15|10",
		'popup_won'           => 'You won {prize}!',
		'wish_login_note'     => 'Sign in or create an account to save products to your wishlist. We’ll bring you straight back.',
		'popup_won_text'      => 'Use code {code} in your bag. We’ve filled it in for you, so just tap Apply.',
	);
}

/**
 * Read a theme option (Customizer) with the design default as fallback.
 *
 * @param string $key Option key.
 * @return mixed
 */
function gm_opt( $key ) {
	$defaults = gm_option_defaults();
	$value    = get_theme_mod( 'gm_' . $key, $defaults[ $key ] ?? '' );
	if ( is_string( $value ) ) {
		$value = str_replace( '{year}', gmdate( 'Y' ), $value );
	}
	return $value;
}

/**
 * Turn a stored link into a full URL. Paths that start with "/" are site-relative,
 * so the same content works on the staging folder and on the live domain.
 *
 * @param string $url Stored URL.
 * @return string
 */
function gm_url( $url ) {
	$url = trim( (string) $url );
	if ( '' === $url ) {
		return '';
	}
	if ( '#' === $url[0] ) {
		return $url;
	}
	if ( '/' === $url[0] && ( ! isset( $url[1] ) || '/' !== $url[1] ) ) {
		$base = rtrim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
		if ( $base && ( $url === $base || 0 === strpos( $url, $base . '/' ) ) ) {
			return $url;
		}
		return home_url( $url );
	}
	return $url;
}

/**
 * Resolve an image value from a block or option to a URL.
 *
 * @param array|string $img  Image value: array( id, url, alt ) or a URL string.
 * @param string       $size Registered size.
 * @return string
 */
function gm_img_url( $img, $size = 'large' ) {
	if ( is_array( $img ) && ! empty( $img['id'] ) ) {
		$src = wp_get_attachment_image_url( (int) $img['id'], $size );
		if ( $src ) {
			return $src;
		}
	}
	$url = is_array( $img ) ? ( $img['url'] ?? '' ) : (string) $img;
	if ( 0 === strpos( $url, 'theme:' ) ) {
		$file = substr( $url, 6 );
		// Theme photos that were withdrawn: saved content that still names them shows the replacement.
		$gone = array( 'gift-box.jpg' => 'kit-gift-note.jpg' );
		$file = $gone[ $file ] ?? $file;
		// A smaller WebP copy sits next to each theme photo.
		$webp = preg_replace( '/\.(jpe?g|png)$/i', '.webp', $file );
		if ( $webp !== $file && file_exists( GM_DIR . '/assets/img/' . $webp ) ) {
			$file = $webp;
		}
		return GM_URI . '/assets/img/' . $file;
	}
	return $url;
}

/**
 * Print an <img>. Uses the media library (srcset, lazy loading) when the image has an id.
 *
 * @param array|string $img   Image value.
 * @param string       $size  Size.
 * @param array        $attrs Extra attributes (class, style, alt, loading).
 * @return string
 */
function gm_img( $img, $size = 'large', $attrs = array() ) {
	$alt = $attrs['alt'] ?? ( is_array( $img ) ? ( $img['alt'] ?? '' ) : '' );
	if ( is_array( $img ) && ! empty( $img['id'] ) && wp_attachment_is_image( (int) $img['id'] ) ) {
		$attrs['alt'] = '' !== $alt ? $alt : get_post_meta( (int) $img['id'], '_wp_attachment_image_alt', true );
		return wp_get_attachment_image( (int) $img['id'], $size, false, $attrs );
	}
	$src = gm_img_url( $img, $size );
	if ( ! $src ) {
		return '';
	}
	$html = '<img src="' . esc_url( $src ) . '" alt="' . esc_attr( $alt ) . '"';
	// Theme photos: give the browser the size up front so the page doesn't jump.
	if ( 0 === strpos( $src, GM_URI . '/assets/img/' ) && ! isset( $attrs['width'] ) ) {
		$size_px = @getimagesize( GM_DIR . '/assets/img/' . substr( $src, strlen( GM_URI . '/assets/img/' ) ) ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
		if ( $size_px ) {
			$html .= ' width="' . (int) $size_px[0] . '" height="' . (int) $size_px[1] . '"';
		}
	}
	if ( ! isset( $attrs['loading'] ) ) {
		$attrs['loading'] = 'lazy';
	}
	unset( $attrs['alt'] );
	foreach ( $attrs as $k => $v ) {
		$html .= ' ' . esc_attr( $k ) . '="' . esc_attr( $v ) . '"';
	}
	return $html . ' decoding="async">';
}

/**
 * Split a textarea into trimmed, non-empty lines.
 *
 * @param string $text Text.
 * @return string[]
 */
function gm_lines( $text ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $text ) ), 'strlen' ) );
}

/**
 * Split "Left | Right" into two trimmed parts.
 *
 * @param string $line Line.
 * @return array{0:string,1:string}
 */
function gm_pair( $line ) {
	$parts = array_map( 'trim', explode( '|', $line, 2 ) );
	return array( $parts[0], $parts[1] ?? '' );
}

/**
 * Inline SVG icons (stroke style from the design).
 *
 * @param string $name Icon name.
 * @param int    $size Pixel size.
 * @return string
 */
function gm_icon( $name, $size = 22 ) {
	$paths = array(
		'search'   => '<circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/>',
		'account'  => '<circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-4 4.5-6 8-6s6.5 2 8 6"/>',
		'heart'    => '<path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10z"/>',
		'bag'      => '<path d="M5 8h14l-1 12H6L5 8z"/><path d="M9 8a3 3 0 0 1 6 0"/>',
		'menu'     => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'close'    => '<path d="M6 6l12 12M18 6L6 18"/>',
		'minus'    => '<path d="M6 12h12"/>',
		'plus'     => '<path d="M12 6v12M6 12h12"/>',
		'check'    => '<path d="M5 12l5 5L20 7"/>',
		'truck'    => '<path d="M3 7h11v9H3zM14 10h4l3 3v3h-7z"/><circle cx="7" cy="18" r="1.6"/><circle cx="17" cy="18" r="1.6"/>',
		'return'   => '<path d="M9 14l-5-5 5-5"/><path d="M4 9h10a6 6 0 0 1 0 12h-3"/>',
		'gift'     => '<path d="M4 11h16v9H4zM3 7h18v4H3zM12 7v13"/><path d="M12 7c-2-3-6-3-6 0M12 7c2-3 6-3 6 0"/>',
		'lock'     => '<rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/>',
		'cash'     => '<rect x="3" y="6" width="18" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/>',
		'chat'     => '<path d="M4 20l1.5-4A8 8 0 1 1 9 19.5z"/>',
		'phone'    => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/>',
		'clock'    => '<circle cx="12" cy="12" r="8"/><path d="M12 8v4l3 2"/>',
		'pin'      => '<path d="M12 21s-7-6-7-11a7 7 0 0 1 14 0c0 5-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/>',
		'play'     => '',
		'arrow'    => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'download' => '<path d="M12 4v11M7 10l5 5 5-5M5 20h14"/>',
		'star'     => '<path d="M12 4l2.5 5 5.5.8-4 3.9.9 5.5L12 16.6 7.1 19.2 8 13.7 4 9.8 9.5 9z"/>',
	);
	if ( 'play' === $name ) {
		return '<svg width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>';
	}
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}
	return '<svg width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $paths[ $name ] . '</svg>';
}

/**
 * WhatsApp click-to-chat link from the Customizer number.
 *
 * @param string $text Prefilled message.
 * @return string
 */
function gm_whatsapp_url( $text = '' ) {
	$num = preg_replace( '/\D+/', '', (string) gm_opt( 'whatsapp' ) );
	if ( '' === $num ) {
		return '';
	}
	$text = '' !== $text ? $text : gm_opt( 'whatsapp_message' );
	return 'https://wa.me/' . $num . ( $text ? '?text=' . rawurlencode( $text ) : '' );
}

/**
 * Estimated reading time for a post, in minutes.
 *
 * @param int|WP_Post $post Post.
 * @return int
 */
function gm_read_time( $post = null ) {
	$post  = get_post( $post );
	$words = str_word_count( wp_strip_all_tags( (string) $post->post_content ) );
	return max( 1, (int) ceil( $words / 200 ) );
}

/**
 * Breadcrumb trail.
 *
 * @param array $trail List of array( label, url ). The last item is the current page.
 * @return string
 */
function gm_breadcrumbs( $trail ) {
	if ( function_exists( 'gm_seo_collect' ) ) {
		gm_seo_collect( 'breadcrumbs', $trail );
	}
	$out  = '<nav aria-label="' . esc_attr__( 'Breadcrumb', 'goldenmonths' ) . '"><ol class="crumbs">';
	$last = count( $trail ) - 1;
	foreach ( $trail as $i => $item ) {
		if ( $i === $last ) {
			$out .= '<li aria-current="page">' . esc_html( $item[0] ) . '</li>';
		} else {
			$out .= '<li><a href="' . esc_url( $item[1] ) . '">' . esc_html( $item[0] ) . '</a></li><li aria-hidden="true">/</li>';
		}
	}
	return $out . '</ol></nav>';
}

/**
 * Breadcrumbs for the current page: Home / parent pages / this page.
 *
 * @return string
 */
function gm_page_breadcrumbs() {
	$trail = array( array( __( 'Home', 'goldenmonths' ), home_url( '/' ) ) );
	$post  = get_post();
	if ( $post ) {
		foreach ( array_reverse( get_post_ancestors( $post ) ) as $ancestor ) {
			$trail[] = array( get_the_title( $ancestor ), get_permalink( $ancestor ) );
		}
		$trail[] = array( get_the_title( $post ), get_permalink( $post ) );
	}
	return gm_breadcrumbs( $trail );
}

/**
 * Optional section background class.
 *
 * @param string $bg Background key.
 * @return string
 */
function gm_bg_class( $bg ) {
	$map = array(
		'blush' => 'bg-blush',
		'dark'  => 'bg-dark',
		'lines' => 'bg-lines',
	);
	return $map[ $bg ] ?? '';
}

/**
 * Section anchor attribute.
 *
 * @param string $anchor Anchor id.
 * @return string
 */
function gm_anchor( $anchor ) {
	$anchor = sanitize_title( (string) $anchor );
	return $anchor ? ' id="' . esc_attr( $anchor ) . '"' : '';
}

/**
 * Format a plain rupee amount like the design (₹2,999).
 *
 * @param float|string $amount Amount.
 * @return string
 */
function gm_money( $amount ) {
	if ( '' === $amount || null === $amount ) {
		return '';
	}
	if ( ! is_numeric( $amount ) ) {
		return (string) $amount;
	}
	if ( function_exists( 'wc_price' ) ) {
		return wp_strip_all_tags( wc_price( (float) $amount, array( 'decimals' => 0 ) ) );
	}
	return '₹' . number_format_i18n( (float) $amount );
}

/**
 * Price markup: current price in bold, MRP struck through.
 *
 * @param string $price Current price text.
 * @param string $mrp   Regular price text.
 * @return string
 */
function gm_price_pair( $price, $mrp = '' ) {
	if ( '' === $price ) {
		return '';
	}
	$out = '<b class="price-now">' . esc_html( $price ) . '</b>';
	if ( $mrp && $mrp !== $price ) {
		$out .= ' <s class="price-was">' . esc_html( $mrp ) . '</s>';
	}
	return $out;
}

/**
 * Star rating, readable by screen readers.
 *
 * @param float $rating Rating out of 5.
 * @return string
 */
function gm_stars( $rating ) {
	$rating = max( 0, min( 5, (float) $rating ) );
	if ( ! $rating ) {
		return '';
	}
	$out = '<span class="stars" role="img" aria-label="' . esc_attr( sprintf( /* translators: %s: rating */ __( 'Rated %s out of 5', 'goldenmonths' ), $rating ) ) . '">';
	for ( $i = 1; $i <= 5; $i++ ) {
		$out .= '<span class="star' . ( $i <= round( $rating ) ? ' on' : '' ) . '" aria-hidden="true">★</span>';
	}
	return $out . '</span>';
}

/**
 * Guide (post) card.
 *
 * @param WP_Post $post  Post.
 * @param string  $style "card" or "featured".
 * @return string
 */
function gm_guide_card( $post, $style = 'card' ) {
	$cats  = get_the_category( $post->ID );
	$topic = $cats ? $cats[0]->name : '';
	$meta  = array_filter( array( is_sticky( $post->ID ) && 'featured' === $style ? __( 'Start here', 'goldenmonths' ) : '', $topic, sprintf( /* translators: %d: minutes */ __( '%d min read', 'goldenmonths' ), gm_read_time( $post ) ) ) );
	$meta_i = has_post_thumbnail( $post ) ? wp_get_attachment_metadata( get_post_thumbnail_id( $post ) ) : array();
	// Squarish photos (product shots) are shown whole instead of being cropped.
	$whole = ( $meta_i && ! empty( $meta_i['height'] ) && $meta_i['width'] / $meta_i['height'] < 1.45 ) ? ' fit-whole' : '';
	$img   = has_post_thumbnail( $post ) ? get_the_post_thumbnail( $post, 'featured' === $style ? 'gm-wide' : 'gm-card', array( 'class' => 'guide-img' . $whole, 'alt' => '' ) ) : '<span class="guide-img ph" aria-hidden="true"></span>';
	if ( 'featured' === $style ) {
		return '<a class="guide-featured" href="' . esc_url( get_permalink( $post ) ) . '">' . $img . '<span class="guide-featured-body stack-16"><span class="small">' . esc_html( implode( ' · ', $meta ) ) . '</span><span class="h2">' . esc_html( get_the_title( $post ) ) . '</span><span class="body">' . esc_html( wp_trim_words( get_the_excerpt( $post ), 32 ) ) . '</span><span class="strong gold">' . esc_html__( 'Read the guide →', 'goldenmonths' ) . '</span></span></a>';
	}
	return '<a class="guide-card" href="' . esc_url( get_permalink( $post ) ) . '">' . $img . '<span class="small">' . esc_html( implode( ' · ', array_slice( $meta, -2 ) ) ) . '</span><span class="guide-title">' . esc_html( get_the_title( $post ) ) . '</span></a>';
}

/**
 * The brand name set like the logo: a small "THE", a large first word and a
 * spaced last word (THE / GOLDEN / MONTHS). Other names are shown as one line.
 *
 * @param string $class Extra class.
 * @return string
 */
function gm_wordmark( $class = '' ) {
	$name  = trim( (string) gm_opt( 'brand_name' ) );
	$words = preg_split( '/\s+/', $name );
	$out   = '<span class="wordmark ' . esc_attr( $class ) . '" aria-label="' . esc_attr( $name ) . '">';
	if ( 3 === count( $words ) && 'the' === strtolower( $words[0] ) ) {
		$out .= '<span class="wm-the" aria-hidden="true">' . esc_html( $words[0] ) . '</span>'
			. '<span class="wm-main" aria-hidden="true">' . esc_html( $words[1] ) . '</span>'
			. '<span class="wm-last" aria-hidden="true">' . esc_html( $words[2] ) . '</span>';
	} else {
		$out .= '<span class="wm-main" aria-hidden="true">' . esc_html( $name ) . '</span>';
	}
	return $out . '</span>';
}
