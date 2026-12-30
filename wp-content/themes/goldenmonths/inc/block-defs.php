<?php
/**
 * Section definitions. Each entry becomes an editable block in the page editor:
 * the fields appear in the right-hand panel and the section previews live.
 * Defaults are the approved design copy, so a new section starts filled in.
 *
 * Field types: text, textarea, html, url, image, video, select, toggle, number,
 * product, products, product_cat, post_cat, repeater (with nested fields).
 *
 * @package goldenmonths
 */

defined( 'ABSPATH' ) || exit;

/**
 * Image default helper.
 *
 * @param string $file Theme image file name.
 * @param string $alt  Alt text.
 * @return array
 */
function gm_def_img( $file, $alt = '' ) {
	return array( 'id' => 0, 'url' => 'theme:' . $file, 'alt' => $alt );
}

/**
 * Shared field sets.
 */
function gm_fields_heading( $eyebrow = '', $heading = '', $text = null ) {
	$f = array(
		'eyebrow' => array( 'type' => 'text', 'label' => 'Small label above the heading', 'default' => $eyebrow ),
		'heading' => array( 'type' => 'text', 'label' => 'Heading', 'default' => $heading ),
	);
	if ( null !== $text ) {
		$f['text'] = array( 'type' => 'textarea', 'label' => 'Intro text', 'default' => $text );
	}
	return $f;
}

function gm_fields_link( $prefix, $label_default, $url_default, $label = 'Link' ) {
	return array(
		$prefix . '_label' => array( 'type' => 'text', 'label' => $label . ' text', 'default' => $label_default ),
		$prefix . '_url'   => array( 'type' => 'url', 'label' => $label . ' URL', 'default' => $url_default ),
	);
}

function gm_field_bg( $default = '' ) {
	return array(
		'background' => array(
			'type'    => 'select',
			'label'   => 'Background',
			'default' => $default,
			'options' => array(
				''      => 'Page (light)',
				'blush' => 'Blush pink',
				'lines' => 'Light with lines above and below',
				'dark'  => 'Cocoa (dark)',
			),
		),
	);
}

function gm_field_anchor( $default = '' ) {
	return array( 'anchor' => array( 'type' => 'text', 'label' => 'Section ID for links (e.g. kits, then link to #kits)', 'default' => $default ) );
}

function gm_faq_fields() {
	return array(
		'q'    => array( 'type' => 'text', 'label' => 'Question', 'default' => '' ),
		'a'    => array( 'type' => 'html', 'label' => 'Answer', 'default' => '' ),
		'open' => array( 'type' => 'toggle', 'label' => 'Open by default', 'default' => false ),
	);
}

/**
 * All sections.
 *
 * @return array
 */
function gm_block_definitions() {
	$kit_list = "Maternity pads\nDisposable panties\nPeri wash bottle\nToilet seat sanitiser\nSanitising wipes\n[Items 6 and 7: confirm with client]";

	return array(

		'hero' => array(
			'title'       => 'Home hero',
			'icon'        => 'cover-image',
			'description' => 'Big opening section with heading, buttons, arched photo and a product card.',
			'fields'      => gm_fields_heading( 'For a mother, by a mother', 'Because mother needs the mothering too' ) + array(
				'text'        => array( 'type' => 'textarea', 'label' => 'Intro text', 'default' => 'Recovery kits, belts, teas and bath care for every mother: pregnant, about to deliver, or recovering after birth. Picked by a mother, so you spend less time figuring out what to buy and more time being looked after.' ),
			) + gm_fields_link( 'btn1', 'Shop recovery kits from ₹2,999', '/product-category/recovery-kits/', 'Main button' )
			+ gm_fields_link( 'btn2', 'Which kit is right for me?', '/#kits', 'Second button' ) + array(
				'image'        => array( 'type' => 'image', 'label' => 'Photo', 'default' => gm_def_img( 'hero-products.jpg', 'The Golden Months sitz bath salt, bath salt, recovery tea and heating belt' ) ),
				'card_show'    => array( 'type' => 'toggle', 'label' => 'Show the product card on the photo', 'default' => true ),
				'card_product' => array( 'type' => 'product', 'label' => 'Card product (price and link come from the product)', 'default' => 0 ),
				'card_label'   => array( 'type' => 'text', 'label' => 'Card label', 'default' => 'Best seller' ),
				'card_title'   => array( 'type' => 'text', 'label' => 'Card title (leave empty to use the product name)', 'default' => 'Basic Maternity Kit' ),
				'card_price'   => array( 'type' => 'text', 'label' => 'Card price (used when no product is picked)', 'default' => '₹2,999' ),
				'card_mrp'     => array( 'type' => 'text', 'label' => 'Card original price, struck through (used when no product is picked)', 'default' => '₹3,499' ),
				'card_note'    => array( 'type' => 'text', 'label' => 'Card small print (e.g. rating)', 'default' => '' ),
			),
		),

		'need-grid' => array(
			'title'       => 'Shop by need tiles',
			'icon'        => 'grid-view',
			'description' => 'A row of tiles linking to each need.',
			'fields'      => gm_fields_heading( 'Shop by need', 'What does your body need help with?' )
				+ gm_fields_link( 'link', 'See everything', '/shop/' ) + gm_field_bg( 'blush' ) + array(
					'items' => array(
						'type'    => 'repeater',
						'label'   => 'Tiles',
						'item'    => 'Tile',
						'fields'  => array(
							'title' => array( 'type' => 'text', 'label' => 'Title', 'default' => '' ),
							'text'  => array( 'type' => 'text', 'label' => 'Line under the title', 'default' => '' ),
							'cta'   => array( 'type' => 'text', 'label' => 'Link text', 'default' => '' ),
							'url'   => array( 'type' => 'url', 'label' => 'Link', 'default' => '' ),
							'dark'  => array( 'type' => 'toggle', 'label' => 'Dark tile', 'default' => false ),
							'image' => array( 'type' => 'image', 'label' => 'Photo (optional)', 'default' => array() ),
						),
						'default' => array(
							array( 'title' => 'Bathroom visits', 'text' => 'Sitz bath salt for sore, tender days', 'cta' => '1 product →', 'url' => '/product-category/bathroom-visits/', 'dark' => false, 'image' => gm_def_img( 'sitz-bath-salt.jpg', 'Sitz bath salt jar' ) ),
							array( 'title' => 'Bleeding and pads', 'text' => 'Maternity pads, disposable panties', 'cta' => 'In every kit →', 'url' => '/product-category/recovery-kits/', 'dark' => false, 'image' => gm_def_img( 'mother-rest.jpg', 'A mother resting in bed' ) ),
							array( 'title' => 'Cramps and back pain', 'text' => 'Heating belt, cramp relief roll-on, Epsom bath salt', 'cta' => '3 products →', 'url' => '/product-category/cramps-back-pain/', 'dark' => false, 'image' => gm_def_img( 'heating-belt.jpg', 'The Golden Months heating belt' ) ),
							array( 'title' => 'Belly and core', 'text' => 'Postpartum belt', 'cta' => '1 product →', 'url' => '/product-category/belly-core/', 'dark' => false, 'image' => gm_def_img( 'mother-belt.jpg', 'A mother wearing the postpartum belt' ) ),
							array( 'title' => 'Rest and healing', 'text' => 'The Golden Brew recovery tea', 'cta' => '1 product →', 'url' => '/product-category/rest-healing/', 'dark' => false, 'image' => gm_def_img( 'golden-brew-tea.jpg', 'The Golden Brew recovery tea' ) ),
							array( 'title' => 'Not sure? Start with a kit', 'text' => 'Everything above, packed for you', 'cta' => 'Compare kits →', 'url' => '/#kits', 'dark' => true, 'image' => gm_def_img( 'gift-box.jpg', 'A Golden Months kit, gift-boxed' ) ),
						),
					),
				),
		),

		'kits' => array(
			'title'       => 'Kits side by side',
			'icon'        => 'products',
			'description' => 'Two (or more) kit cards with photo, contents and Add to bag.',
			'fields'      => gm_field_anchor( 'kits' ) + gm_fields_heading( 'Recovery kits', 'Two kits. Pick the one that fits', 'Both arrive gift-boxed with a handwritten-style note: “You just did something Godly!”' ) + array(
				'align'  => array( 'type' => 'select', 'label' => 'Heading position', 'default' => 'center', 'options' => array( 'center' => 'Centred', 'left' => 'Left' ) ),
				'layout' => array( 'type' => 'select', 'label' => 'Card style', 'default' => 'full', 'options' => array( 'full' => 'Full (with contents list)', 'compact' => 'Compact (title, line and price)' ) ),
				'items'  => array(
					'type'    => 'repeater',
					'label'   => 'Kits',
					'item'    => 'Kit',
					'fields'  => array(
						'product' => array( 'type' => 'product', 'label' => 'Product (price and Add to bag come from it)', 'default' => 0 ),
						'badge'   => array( 'type' => 'text', 'label' => 'Small label (optional)', 'default' => '' ),
						'title'   => array( 'type' => 'text', 'label' => 'Title', 'default' => '' ),
						'text'    => array( 'type' => 'text', 'label' => 'Line under the title', 'default' => '' ),
						'list'    => array( 'type' => 'textarea', 'label' => 'Contents (one per line)', 'default' => '' ),
						'image'   => array( 'type' => 'image', 'label' => 'Photo (leave empty to use the product photo)', 'default' => array() ),
						'price'   => array( 'type' => 'text', 'label' => 'Price (only if no product is picked)', 'default' => '' ),
						'mrp'     => array( 'type' => 'text', 'label' => 'Original price, struck through (only if no product is picked)', 'default' => '' ),
						'button'  => array( 'type' => 'text', 'label' => 'Button text', 'default' => 'Add to bag' ),
						'url'     => array( 'type' => 'url', 'label' => 'Button link (only if no product is picked)', 'default' => '' ),
						'dark'    => array( 'type' => 'toggle', 'label' => 'Dark card', 'default' => false ),
					),
					'default' => array(
						array( 'product' => 0, 'badge' => '', 'title' => 'Basic Kit', 'text' => 'The 7 essentials for the hospital bag and home', 'list' => $kit_list, 'image' => gm_def_img( 'basic-kit.jpg', 'Basic Maternity Kit, open gift box' ), 'price' => '₹2,999', 'mrp' => '₹3,499', 'button' => 'Add to bag', 'url' => '/product-category/recovery-kits/', 'dark' => false ),
						array( 'product' => 0, 'badge' => 'Most complete', 'title' => 'Premium Kit', 'text' => 'Everything in Basic, plus comfort and healing extras', 'list' => "All Basic Kit items\n[Premium extras: confirm list with client]\nSuits a hospital stay or a gift", 'image' => gm_def_img( 'premium-kit.jpg', 'Premium Maternity Kit, open gift box' ), 'price' => '₹4,499', 'mrp' => '₹5,100', 'button' => 'Add to bag', 'url' => '/product-category/recovery-kits/', 'dark' => true ),
					),
				),
			) + gm_field_bg( '' ),
		),

		'timeline' => array(
			'title'       => 'Stage-by-stage timeline',
			'icon'        => 'calendar-alt',
			'description' => 'Gold line with one column per stage, each ending in a photo.',
			'fields'      => gm_fields_heading( 'Care for every stage', 'What helps, from pregnancy to postpartum', 'Plain answers to what to expect, and what helps, with the products for each stage.' ) + gm_field_bg( 'lines' ) + array(
				'items' => array(
					'type'    => 'repeater',
					'label'   => 'Stages',
					'item'    => 'Stage',
					'fields'  => array(
						'label' => array( 'type' => 'text', 'label' => 'Stage (e.g. Before birth)', 'default' => '' ),
						'title' => array( 'type' => 'text', 'label' => 'What happens', 'default' => '' ),
						'text'  => array( 'type' => 'text', 'label' => 'What helps', 'default' => '' ),
						'url'   => array( 'type' => 'url', 'label' => 'Link (optional)', 'default' => '' ),
						'image' => array( 'type' => 'image', 'label' => 'Photo', 'default' => array() ),
					),
					'default' => array(
						array( 'label' => 'Pregnant · Packing the hospital bag', 'title' => 'Getting ready for the big day', 'text' => 'Pads, panties, peri bottle, seat sanitiser',  'url' => '', 'image' => gm_def_img( 'basic-kit.jpg', 'Basic Maternity Kit open, with pads and peri bottle' ) ),
						array( 'label' => 'After birth · Healing', 'title' => 'Cramps and a sore perineum', 'text' => 'Sitz bath salt, heating belt', 'url' => '', 'image' => gm_def_img( 'sitz-bath-salt.jpg', 'Epsom salt and rose petal sitz bath jar' ) ),
						array( 'label' => 'Postpartum · Moving again', 'title' => 'Moving more, core feels unsupported', 'text' => 'Postpartum belt', 'url' => '', 'image' => gm_def_img( 'support-belt.jpg', '2-in-1 abdominal and pelvis support belt' ) ),
						array( 'label' => 'Every day · Looking after you', 'title' => 'Rebuilding energy, finding a routine', 'text' => 'The Golden Brew tea, Epsom rose bath', 'url' => '', 'image' => gm_def_img( 'golden-brew-tea.jpg', 'The Golden Brew postpartum recovery tea' ) ),
					),
				),
			),
		),

		'products' => array(
			'title'       => 'Product grid',
			'icon'        => 'cart',
			'description' => 'Products from WooCommerce: best sellers, a category, or ones you pick.',
			'fields'      => gm_fields_heading( 'Best sellers', 'What mothers buy most' ) + gm_fields_link( 'link', 'Shop all products', '/shop/' ) + array(
				'source'   => array(
					'type'    => 'select',
					'label'   => 'Which products',
					'default' => 'best_selling',
					'options' => array(
						'best_selling' => 'Best sellers',
						'featured'     => 'Featured (starred in Products)',
						'on_sale'      => 'On sale',
						'latest'       => 'Newest',
						'category'     => 'From a category',
						'manual'       => 'Ones I pick',
					),
				),
				'category' => array( 'type' => 'product_cat', 'label' => 'Category (when "From a category")', 'default' => 0 ),
				'ids'      => array( 'type' => 'products', 'label' => 'Products (when "Ones I pick")', 'default' => array() ),
				'count'    => array( 'type' => 'number', 'label' => 'How many', 'default' => 4 ),
				'exclude_kits' => array( 'type' => 'toggle', 'label' => 'Leave out recovery kits', 'default' => true ),
			) + gm_field_bg( '' ),
		),

		'reels' => array(
			'title'       => 'Videos and reels',
			'icon'        => 'video-alt3',
			'description' => 'Tall video cards. Upload short MP4s or link Instagram reels.',
			'fields'      => gm_fields_heading( 'Watch', 'See the products in use' ) + gm_fields_link( 'link', 'Follow @thegoldenmonths_official', 'https://www.instagram.com/thegoldenmonths_official/' ) + array(
				'items' => array(
					'type'    => 'repeater',
					'label'   => 'Videos',
					'item'    => 'Video',
					'fields'  => array(
						'video' => array( 'type' => 'video', 'label' => 'Video file (MP4, under 10 MB)', 'default' => '' ),
						'link'  => array( 'type' => 'url', 'label' => 'Or a link (Instagram reel, YouTube short)', 'default' => '' ),
						'image' => array( 'type' => 'image', 'label' => 'Cover photo', 'default' => array() ),
						'title' => array( 'type' => 'text', 'label' => 'Title', 'default' => '' ),
						'product' => array( 'type' => 'product', 'label' => 'Product shown (adds a price tag)', 'default' => 0 ),
						'tag'   => array( 'type' => 'text', 'label' => 'Tag text (when no product is picked)', 'default' => '' ),
					),
					'default' => array(
						array( 'video' => '', 'link' => '', 'image' => gm_def_img( 'kit-open.jpg' ), 'title' => 'What’s inside the Basic Kit', 'product' => 0, 'tag' => 'Basic Kit · ₹2,999' ),
						array( 'video' => '', 'link' => '', 'image' => gm_def_img( 'mother-rest.jpg' ), 'title' => 'How to take a sitz bath', 'product' => 0, 'tag' => 'Sitz Bath Salt · ₹410' ),
						array( 'video' => '', 'link' => '', 'image' => gm_def_img( 'mother-belt.jpg' ), 'title' => 'Creator review', 'product' => 0, 'tag' => 'Postpartum Belt · ₹1,499' ),
						array( 'video' => '', 'link' => '', 'image' => gm_def_img( 'gift-box.jpg' ), 'title' => 'Packing the hospital bag', 'product' => 0, 'tag' => 'Premium Kit · ₹4,499' ),
					),
				),
			),
		),

		'founder' => array(
			'title'       => 'Founder quote',
			'icon'        => 'format-quote',
			'description' => 'Photo with a large quote and a short story.',
			'fields'      => array(
				'image'   => array( 'type' => 'image', 'label' => 'Photo', 'default' => gm_def_img( 'founder-namita.jpg', 'Namita, founder of The Golden Months, with her two children' ) ),
				'eyebrow' => array( 'type' => 'text', 'label' => 'Small label', 'default' => 'Our founder story' ),
				'quote'   => array( 'type' => 'textarea', 'label' => 'Quote', 'default' => '“The mother needs the mothering. And nobody was doing it.”' ),
				'text'    => array( 'type' => 'textarea', 'label' => 'Story', 'default' => 'Nobody prepared Namita for what came after birth: the first bathroom visit, the cramps when the nerve block wore off, a core that felt completely unsupported. Every product in our kits exists because she needed it and didn’t have it.' ),
				'name'    => array( 'type' => 'text', 'label' => 'Name line', 'default' => 'Namita, founder · mother of two' ),
			) + gm_fields_link( 'link', 'Read her story', '/our-story/' ) + gm_field_bg( '' ),
		),

		'reviews' => array(
			'title'       => 'Reviews',
			'icon'        => 'star-filled',
			'description' => 'Customer reviews: the latest product reviews, or ones you type in.',
			'fields'      => gm_fields_heading( 'Reviews', 'In mothers’ own words' ) + gm_field_bg( 'blush' ) + array(
				'source' => array( 'type' => 'select', 'label' => 'Reviews to show', 'default' => 'auto', 'options' => array( 'auto' => 'Latest 4 and 5 star product reviews (falls back to the ones below)', 'manual' => 'Only the ones below' ) ),
				'count'  => array( 'type' => 'number', 'label' => 'How many', 'default' => 3 ),
				'items'  => array(
					'type'    => 'repeater',
					'label'   => 'Reviews',
					'item'    => 'Review',
					'fields'  => array(
						'rating'  => array( 'type' => 'number', 'label' => 'Stars (1 to 5)', 'default' => 5 ),
						'text'    => array( 'type' => 'textarea', 'label' => 'Review', 'default' => '' ),
						'name'    => array( 'type' => 'text', 'label' => 'Name', 'default' => '' ),
						'product' => array( 'type' => 'text', 'label' => 'Product', 'default' => '' ),
					),
					'default' => array(
						array( 'rating' => 5, 'text' => '[Real buyer review, pulled from product reviews]', 'name' => '[Name]', 'product' => 'Basic Kit' ),
						array( 'rating' => 5, 'text' => '[Real buyer review, pulled from product reviews]', 'name' => '[Name]', 'product' => 'Postpartum belt' ),
						array( 'rating' => 5, 'text' => '[Real buyer review, pulled from product reviews]', 'name' => '[Name]', 'product' => 'Premium Kit' ),
					),
				),
			),
		),

		'cta-pair' => array(
			'title'       => 'Checklist sign-up and gift card',
			'icon'        => 'columns',
			'description' => 'Dark WhatsApp sign-up panel next to an outlined promo card.',
			'fields'      => array(
				'left_eyebrow'  => array( 'type' => 'text', 'label' => 'Left: small label', 'default' => 'Free download' ),
				'left_heading'  => array( 'type' => 'text', 'label' => 'Left: heading', 'default' => 'The hospital bag checklist, on WhatsApp' ),
				'left_text'     => array( 'type' => 'textarea', 'label' => 'Left: text', 'default' => 'Everything to pack for you and baby, plus a gentle reminder before your due date.' ),
				'form_label'    => array( 'type' => 'text', 'label' => 'Left: field label', 'default' => 'WhatsApp number' ),
				'form_button'   => array( 'type' => 'text', 'label' => 'Left: button text', 'default' => 'Send me the list' ),
				'right_show'    => array( 'type' => 'toggle', 'label' => 'Show the right-hand card', 'default' => true ),
				'right_eyebrow' => array( 'type' => 'text', 'label' => 'Right: small label', 'default' => 'Gift a mother' ),
				'right_heading' => array( 'type' => 'text', 'label' => 'Right: heading', 'default' => 'For baby showers and new-mum visits' ),
				'right_text'    => array( 'type' => 'textarea', 'label' => 'Right: text', 'default' => 'Every kit comes gift-boxed with your note inside, delivered to her door.' ),
			) + gm_fields_link( 'right_btn', 'Shop gifts', '/gift-a-mother/', 'Right: button' ),
		),

		'guides' => array(
			'title'       => 'Guides',
			'icon'        => 'welcome-learn-more',
			'description' => 'Guide articles (Posts). Use "Full list" on the Guides page.',
			'fields'      => gm_fields_heading( 'Guides', 'Honest answers, before you need them' ) + gm_fields_link( 'link', 'All guides', '/guides/' ) + array(
				'mode'     => array( 'type' => 'select', 'label' => 'Layout', 'default' => 'row', 'options' => array( 'row' => 'One row of cards', 'archive' => 'Full list with topic filters and a featured guide' ) ),
				'category' => array( 'type' => 'post_cat', 'label' => 'Only this topic (optional)', 'default' => 0 ),
				'count'    => array( 'type' => 'number', 'label' => 'How many (one row)', 'default' => 3 ),
			) + gm_field_bg( '' ),
		),

		'page-hero' => array(
			'title'       => 'Page heading',
			'icon'        => 'heading',
			'description' => 'Top of an inner page: heading, intro, buttons and an optional photo or form.',
			'fields'      => array(
				'breadcrumbs' => array( 'type' => 'toggle', 'label' => 'Show breadcrumbs', 'default' => false ),
				'size'        => array( 'type' => 'select', 'label' => 'Heading size', 'default' => 'large', 'options' => array( 'large' => 'Large', 'medium' => 'Medium' ) ),
			) + gm_fields_heading( '', 'Page heading' ) + array(
				'text'        => array( 'type' => 'textarea', 'label' => 'Intro text', 'default' => '' ),
			) + gm_fields_link( 'btn1', '', '', 'Main button' ) + gm_fields_link( 'btn2', '', '', 'Second button' ) + array(
				'image'       => array( 'type' => 'image', 'label' => 'Photo (optional)', 'default' => array() ),
				'shape'       => array( 'type' => 'select', 'label' => 'Photo shape', 'default' => 'arch', 'options' => array( 'arch' => 'Arch', 'leaf' => 'Leaf (one round corner)', 'rounded' => 'Rounded' ) ),
				'fit'         => array( 'type' => 'select', 'label' => 'Photo fit', 'default' => 'fill', 'options' => array( 'fill' => 'Fill the frame (may crop)', 'whole' => 'Show the whole photo' ) ),
				'form'        => array( 'type' => 'toggle', 'label' => 'Show the WhatsApp checklist form', 'default' => false ),
				'form_button' => array( 'type' => 'text', 'label' => 'Form button text', 'default' => 'Send me the list' ),
				'form_date'   => array( 'type' => 'toggle', 'label' => 'Ask for the due date', 'default' => true ),
			) + gm_field_bg( '' ),
		),

		'steps' => array(
			'title'       => 'Numbered steps',
			'icon'        => 'editor-ol',
			'description' => 'Three (or more) numbered steps in a row.',
			'fields'      => gm_field_anchor( 'how' ) + array(
				'heading' => array( 'type' => 'text', 'label' => 'Heading', 'default' => 'How gifting works' ),
			) + gm_field_bg( 'blush' ) + array(
				'items' => array(
					'type'    => 'repeater',
					'label'   => 'Steps',
					'item'    => 'Step',
					'fields'  => array(
						'title' => array( 'type' => 'text', 'label' => 'Title', 'default' => '' ),
						'text'  => array( 'type' => 'textarea', 'label' => 'Text', 'default' => '' ),
					),
					'default' => array(
						array( 'title' => 'Pick a kit', 'text' => 'Basic for the essentials, Premium for the full set.' ),
						array( 'title' => 'Write your note', 'text' => 'We print it and tuck it inside the lid.' ),
						array( 'title' => 'We deliver to her door', 'text' => 'Gift-boxed, with no prices or invoice inside.' ),
					),
				),
			),
		),

		'note-faq' => array(
			'title'       => 'Text with list and questions',
			'icon'        => 'editor-help',
			'description' => 'Heading, text and a short list on the left; questions on the right.',
			'fields'      => array(
				'heading' => array( 'type' => 'text', 'label' => 'Heading', 'default' => 'Your note, in her box' ),
				'text'    => array( 'type' => 'textarea', 'label' => 'Text', 'default' => 'Write it at checkout. Not sure what to say? Something short is perfect.' ),
				'list'    => array( 'type' => 'textarea', 'label' => 'List (one per line)', 'default' => "“Rest. We’ve got the rest.”\n“For the mama. So proud of you.”\n“You did it. Now let someone look after you.”" ),
				'faqs'    => array(
					'type'    => 'repeater',
					'label'   => 'Questions',
					'item'    => 'Question',
					'fields'  => gm_faq_fields(),
					'default' => array(
						array( 'q' => 'Can it go straight to the hospital?', 'a' => 'Yes. Add the hospital address and her phone number at checkout so the courier can reach her.', 'open' => true ),
						array( 'q' => 'Will she see the price?', 'a' => 'No. Tick “This is a gift” and we leave the invoice and prices out of the box.', 'open' => false ),
						array( 'q' => 'Can I pick a delivery date?', 'a' => '[Client to confirm whether a preferred date can be offered with Shiprocket.]', 'open' => false ),
						array( 'q' => 'Can she exchange it?', 'a' => 'Yes, unopened kits can be exchanged within 7 days of delivery.', 'open' => false ),
					),
				),
			) + gm_field_bg( '' ),
		),

		'story' => array(
			'title'       => 'Story text with quote',
			'icon'        => 'text',
			'description' => 'A narrow column of story text, ending in a pull quote.',
			'fields'      => array(
				'heading' => array( 'type' => 'text', 'label' => 'Heading', 'default' => 'What nobody told her' ),
				'body'    => array( 'type' => 'html', 'label' => 'Story (separate paragraphs with a blank line)', 'default' => "Nobody prepared Namita for what came after birth. The first bathroom visit. The cramps when the nerve block wore off. A core that felt completely unsupported. She was sent home with a baby and a list of things to buy for him, and nothing for herself.\n\n[Client to supply: two or three paragraphs in Namita’s own words, from the story page on the old site. Keep it first person if she prefers.]" ),
				'quote'   => array( 'type' => 'textarea', 'label' => 'Pull quote', 'default' => '“Every product in our kits exists because I needed it and didn’t have it.”' ),
				'cite'    => array( 'type' => 'text', 'label' => 'Quote by', 'default' => 'Namita, founder · mother of two' ),
			) + gm_field_bg( 'blush' ),
		),

		'values' => array(
			'title'       => 'Heading with three points',
			'icon'        => 'screenoptions',
			'description' => 'Intro on the left, short points on the right.',
			'fields'      => gm_fields_heading( 'Why “golden months”', 'Mother needs the mothering too', 'Across India, families have long looked after a mother before and after a birth. We named the brand after that care, and made it for every mother: pregnant, about to deliver, or recovering.' ) + gm_field_bg( '' ) + array(
				'items' => array(
					'type'    => 'repeater',
					'label'   => 'Points',
					'item'    => 'Point',
					'fields'  => array(
						'title' => array( 'type' => 'text', 'label' => 'Title', 'default' => '' ),
						'text'  => array( 'type' => 'textarea', 'label' => 'Text', 'default' => '' ),
					),
					'default' => array(
						array( 'title' => 'Picked by a mother', 'text' => 'Each item is here because Namita needed it as a mother.' ),
						array( 'title' => 'Plain answers', 'text' => 'Postpartum can feel like a list of things nobody says out loud. Our guides say them.' ),
						array( 'title' => 'Made in India', 'text' => 'Curated by The Golden Months and made in India. [Confirm for every item.]' ),
					),
				),
			),
		),

		'image-cta' => array(
			'title'       => 'Photo with call to action',
			'icon'        => 'align-pull-left',
			'description' => 'Dark card: photo on one side, message and button on the other.',
			'fields'      => array(
				'image'     => array( 'type' => 'image', 'label' => 'Photo', 'default' => gm_def_img( 'kit-open.jpg', 'The note inside every kit: You just did something Godly!' ) ),
				'label'     => array( 'type' => 'text', 'label' => 'Small label', 'default' => 'Inside every lid' ),
				'heading'   => array( 'type' => 'text', 'label' => 'Heading', 'default' => '“You just did something Godly!”' ),
				'text'      => array( 'type' => 'textarea', 'label' => 'Text', 'default' => '“This box is not for the baby. It is for you. Rest. Heal. Let us mother you now.”' ),
				'product'   => array( 'type' => 'product', 'label' => 'Button adds this product to the bag (optional)', 'default' => 0 ),
			) + gm_fields_link( 'btn', 'See the kits', '/product-category/recovery-kits/', 'Button' ) + array(
				'flip'      => array( 'type' => 'toggle', 'label' => 'Photo on the right', 'default' => false ),
			),
		),

		'checklist' => array(
			'title'       => 'Tick-off checklist',
			'icon'        => 'yes-alt',
			'description' => 'Checklist cards visitors can tick (remembered on their phone).',
			'fields'      => array(
				'heading'   => array( 'type' => 'text', 'label' => 'Heading', 'default' => 'The list' ),
				'pdf_label' => array( 'type' => 'text', 'label' => 'Download button text (leave empty to hide)', 'default' => 'Download as PDF' ),
				'pdf'       => array( 'type' => 'url', 'label' => 'PDF link (upload in Media, paste the link)', 'default' => '' ),
				'note'      => array( 'type' => 'text', 'label' => 'Small print under the list', 'default' => '[Client to review the list. Items marked “In the Basic Kit” must match the final kit contents.]' ),
				'groups'    => array(
					'type'    => 'repeater',
					'label'   => 'Lists',
					'item'    => 'List',
					'fields'  => array(
						'title' => array( 'type' => 'text', 'label' => 'Title', 'default' => '' ),
						'items' => array( 'type' => 'textarea', 'label' => 'Items, one per line. Add a tag after a bar: Wipes | In the Basic Kit', 'default' => '' ),
					),
					'default' => array(
						array( 'title' => 'For you', 'items' => "Maternity pads, extra-long | In the Basic Kit\nDisposable panties | In the Basic Kit\nPeri wash bottle | In the Basic Kit\nToilet seat sanitiser | In the Basic Kit\nWipes | In the Basic Kit\nLoose, front-opening nightwear\nNursing bras\nSlippers and warm socks\nToothbrush, lip balm, hair ties\nPhone charger with a long cable" ),
						array( 'title' => 'For baby', 'items' => "Newborn onesies, 3 to 4\nSwaddle or soft blanket\nCap, mittens and socks\nNewborn diapers\nOutfit for going home" ),
						array( 'title' => 'Papers', 'items' => "Hospital file and ID\nInsurance papers\nYour doctor’s and hospital’s numbers" ),
					),
				),
			) + gm_field_bg( 'blush' ),
		),

		'help-tiles' => array(
			'title'       => 'Help page heading with tiles',
			'icon'        => 'sos',
			'description' => 'Heading with quick-link tiles (track order, shipping, returns, contact).',
			'fields'      => array(
				'heading' => array( 'type' => 'text', 'label' => 'Heading', 'default' => 'How can we help?' ),
				'text'    => array( 'type' => 'textarea', 'label' => 'Intro', 'default' => 'Most answers are below. For anything else, a real person replies on WhatsApp.' ),
				'tiles'   => array(
					'type'    => 'repeater',
					'label'   => 'Tiles',
					'item'    => 'Tile',
					'fields'  => array(
						'icon'  => array( 'type' => 'select', 'label' => 'Icon', 'default' => 'truck', 'options' => array( 'truck' => 'Delivery van', 'bag' => 'Bag', 'return' => 'Return arrow', 'chat' => 'Chat', 'gift' => 'Gift', 'phone' => 'Phone', 'cash' => 'Cash', 'lock' => 'Lock' ) ),
						'title' => array( 'type' => 'text', 'label' => 'Title', 'default' => '' ),
						'text'  => array( 'type' => 'text', 'label' => 'Line under the title', 'default' => '' ),
						'url'   => array( 'type' => 'url', 'label' => 'Link', 'default' => '' ),
					),
					'default' => array(
						array( 'icon' => 'bag', 'title' => 'Track my order', 'text' => 'Live status from the courier', 'url' => '/track-order/' ),
						array( 'icon' => 'truck', 'title' => 'Shipping', 'text' => 'Free over ₹999 · [3–6 days: confirm]', 'url' => '/shipping-delivery/' ),
						array( 'icon' => 'return', 'title' => 'Returns and refunds', 'text' => 'Within 7 days of delivery', 'url' => '/returns-exchanges/' ),
						array( 'icon' => 'chat', 'title' => 'Talk to us', 'text' => 'WhatsApp, Mon–Sat, 10 AM to 7 PM', 'url' => '#contact' ),
					),
				),
			),
		),

		'faq-contact' => array(
			'title'       => 'Questions with contact panel',
			'icon'        => 'editor-help',
			'description' => 'Grouped questions, with WhatsApp, phone, address and a message form beside them.',
			'fields'      => array(
				'groups'       => array(
					'type'    => 'repeater',
					'label'   => 'Question groups',
					'item'    => 'Group',
					'fields'  => array(
						'title' => array( 'type' => 'text', 'label' => 'Group title', 'default' => '' ),
						'faqs'  => array( 'type' => 'repeater', 'label' => 'Questions', 'item' => 'Question', 'fields' => gm_faq_fields(), 'default' => array() ),
					),
					'default' => array(
						array( 'title' => 'Orders and delivery', 'faqs' => array(
							array( 'q' => 'How long does delivery take?', 'a' => '[Confirm: the old site says 3 to 6 days.] You’ll see the date for your pincode on the product page and at checkout.', 'open' => true ),
							array( 'q' => 'Is cash on delivery available?', 'a' => 'Yes, on most pincodes. Check yours on any product page.', 'open' => false ),
							array( 'q' => 'Can I send a kit straight to the hospital?', 'a' => 'Yes. Add the hospital address and the mother’s phone number at checkout so the courier can reach her.', 'open' => false ),
							array( 'q' => 'How do I track my order?', 'a' => 'We send tracking on WhatsApp once it ships, or use <a href="/track-order/">Track my order</a>.', 'open' => false ),
						) ),
						array( 'title' => 'Kits and products', 'faqs' => array(
							array( 'q' => 'What’s the difference between Basic and Premium?', 'a' => 'Premium has everything in Basic plus comfort and healing extras. [Premium list: confirm with client.]', 'open' => true ),
							array( 'q' => 'Are the products safe for sensitive skin?', 'a' => '[Client to confirm the safety and testing wording for each product.]', 'open' => false ),
							array( 'q' => 'Can I buy items on their own?', 'a' => 'Yes, everything except pads and panties. See <a href="/shop/">Shop by need</a>.', 'open' => false ),
						) ),
						array( 'title' => 'Returns and payments', 'faqs' => array(
							array( 'q' => 'What’s your return policy?', 'a' => 'Return or exchange unopened items within 7 days of delivery. For hygiene reasons, opened pads, panties and wipes can’t be returned. [Confirm wording.]', 'open' => true ),
							array( 'q' => 'Which payment methods do you take?', 'a' => 'UPI, cards, netbanking and wallets through Razorpay, plus cash on delivery.', 'open' => false ),
							array( 'q' => 'Do you have coupon codes?', 'a' => 'Add any code at checkout. Codes we share on Instagram and WhatsApp work there too.', 'open' => false ),
						) ),
					),
				),
				'contact_title' => array( 'type' => 'text', 'label' => 'Contact panel title (details come from Customize > Contact details)', 'default' => 'Talk to us' ),
				'form'          => array( 'type' => 'toggle', 'label' => 'Show the message form', 'default' => true ),
				'form_title'    => array( 'type' => 'text', 'label' => 'Form title', 'default' => 'Or send a message' ),
				'form_note'     => array( 'type' => 'text', 'label' => 'Form small print', 'default' => 'We reply within one working day.' ),
			),
		),

		'contact' => array(
			'title'       => 'Contact us',
			'icon'        => 'email',
			'description' => 'Page heading, then WhatsApp, phone, email, hours and address beside a message form.',
			'fields'      => gm_fields_heading( 'Contact us', 'We’d love to hear from you' ) + array(
				'text'          => array( 'type' => 'textarea', 'label' => 'Intro text', 'default' => 'Questions about an order, a product or what to pack? Message us on WhatsApp for the quickest reply, or send a note below.' ),
				'contact_title' => array( 'type' => 'text', 'label' => 'Contact panel title (details come from Customize > Contact details)', 'default' => 'Talk to us' ),
				'note'          => array( 'type' => 'text', 'label' => 'Line under the contact details', 'default' => 'A real person replies, Monday to Saturday.' ),
				'form_title'    => array( 'type' => 'text', 'label' => 'Form title', 'default' => 'Send a message' ),
				'form_note'     => array( 'type' => 'text', 'label' => 'Form small print', 'default' => 'We reply within one working day.' ),
			),
		),

		'faq' => array(
			'title'       => 'Questions',
			'icon'        => 'editor-help',
			'description' => 'A heading with open-and-close questions.',
			'fields'      => gm_fields_heading( 'Questions', 'Before you order' ) + gm_field_bg( '' ) + array(
				'faqs' => array(
					'type'    => 'repeater',
					'label'   => 'Questions',
					'item'    => 'Question',
					'fields'  => gm_faq_fields(),
					'default' => array(
						array( 'q' => 'Is cash on delivery available?', 'a' => 'Yes, on most pincodes.', 'open' => true ),
					),
				),
			),
		),

		'banner' => array(
			'title'       => 'Banner',
			'icon'        => 'megaphone',
			'description' => 'A short message with a button, as a blush, outlined or dark strip.',
			'fields'      => array(
				'style'    => array( 'type' => 'select', 'label' => 'Style', 'default' => 'outline', 'options' => array( 'blush' => 'Blush', 'outline' => 'Outlined', 'dark' => 'Dark' ) ),
				'heading'  => array( 'type' => 'text', 'label' => 'Heading', 'default' => 'Still not sure what you need?' ),
				'text'     => array( 'type' => 'textarea', 'label' => 'Text', 'default' => 'Message us on WhatsApp. A real person, Monday to Saturday, 10 AM to 7 PM.' ),
				'whatsapp' => array( 'type' => 'toggle', 'label' => 'Button opens WhatsApp', 'default' => true ),
			) + gm_fields_link( 'btn', 'Chat on WhatsApp', '', 'Button' ),
		),

		'shop-by-need' => array(
			'title'       => 'Shop by need (product list)',
			'icon'        => 'store',
			'description' => 'Product categories, each with its products. Used on the Shop page.',
			'fields'      => array(
				'heading'     => array( 'type' => 'text', 'label' => 'Page heading', 'default' => 'Shop by need' ),
				'text'        => array( 'type' => 'textarea', 'label' => 'Intro', 'default' => 'Pick what’s bothering you and we’ll show what helps. Everything here is also in one of our two kits.' ),
			) + gm_fields_link( 'btn', 'Compare the two kits', '/#kits', 'Button' ) + array(
				'filters'     => array( 'type' => 'toggle', 'label' => 'Show the need filter bar', 'default' => true ),
				'all_grid'    => array( 'type' => 'toggle', 'label' => '"All products" shows one grid of every product (off: grouped by need)', 'default' => true ),
				'all_heading' => array( 'type' => 'text', 'label' => '"All products" grid heading (leave empty to hide)', 'default' => 'All products' ),
				'kit_show'    => array( 'type' => 'toggle', 'label' => 'Show the kit banner', 'default' => true ),
				'kit_pos'     => array( 'type' => 'select', 'label' => 'Kit banner position', 'default' => 'after', 'options' => array( 'after' => 'Below the products', 'before' => 'Above the products' ) ),
				'kit_image'   => array( 'type' => 'image', 'label' => 'Kit banner photo', 'default' => gm_def_img( 'kit-open.jpg', 'Basic Kit open, with the gift note inside the lid' ) ),
				'kit_label'   => array( 'type' => 'text', 'label' => 'Kit banner label', 'default' => 'Not sure where to start?' ),
				'kit_heading' => array( 'type' => 'text', 'label' => 'Kit banner heading', 'default' => 'Get a kit. It covers every need on this page.' ),
				'kit_text'    => array( 'type' => 'text', 'label' => 'Kit banner text', 'default' => 'Basic Kit from ₹2,999 · Premium Kit ₹4,499 · both gift-boxed' ),
				'kit_btn'     => array( 'type' => 'text', 'label' => 'Kit banner button', 'default' => 'Compare kits' ),
				'kit_url'     => array( 'type' => 'url', 'label' => 'Kit banner link', 'default' => '/product-category/recovery-kits/' ),
				'needs'       => array(
					'type'    => 'repeater',
					'label'   => 'Needs (leave empty to list every category)',
					'item'    => 'Need',
					'fields'  => array(
						'category' => array( 'type' => 'product_cat', 'label' => 'Category', 'default' => 0 ),
						'text'     => array( 'type' => 'text', 'label' => 'Line under the name (default: the category description)', 'default' => '' ),
					),
					'default' => array(),
				),
				'hide_kits'   => array( 'type' => 'toggle', 'label' => 'Leave the Recovery kits category out of the list', 'default' => true ),
			),
		),

		'wishlist' => array(
			'title'       => 'Wishlist',
			'icon'        => 'heart',
			'description' => 'The visitor’s saved products, with suggestions.',
			'fields'      => array(
				'heading'     => array( 'type' => 'text', 'label' => 'Heading', 'default' => 'Your wishlist' ),
				'text'        => array( 'type' => 'textarea', 'label' => 'Intro', 'default' => 'Saved for later. Tap the heart on any product to add it here.' ),
				'empty'       => array( 'type' => 'textarea', 'label' => 'Text when empty', 'default' => 'Nothing saved yet. Tap the heart on any product to keep it here.' ),
				'recs'        => array( 'type' => 'text', 'label' => 'Suggestions heading (leave empty to hide)', 'default' => 'You might also need' ),
			),
		),

		'track-order' => array(
			'title'       => 'Track my order',
			'icon'        => 'location',
			'description' => 'Order lookup by order number and email. Courier updates come from Shiprocket.',
			'fields'      => array(
				'heading' => array( 'type' => 'text', 'label' => 'Heading', 'default' => 'Track my order' ),
				'text'    => array( 'type' => 'textarea', 'label' => 'Intro', 'default' => 'Enter your order number and the email you ordered with. No account needed.' ),
			),
		),

		'product-callout' => array(
			'title'       => 'Product callout',
			'icon'        => 'products',
			'description' => 'A product inside an article, with photo, line and Add to bag.',
			'fields'      => array(
				'product' => array( 'type' => 'product', 'label' => 'Product', 'default' => 0 ),
				'title'   => array( 'type' => 'text', 'label' => 'Title (default: “Our” + product name)', 'default' => '' ),
				'text'    => array( 'type' => 'text', 'label' => 'Line under the title (default: short description)', 'default' => '' ),
			),
		),
	);
}
