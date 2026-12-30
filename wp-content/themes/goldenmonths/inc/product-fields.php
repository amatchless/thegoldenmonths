<?php
/**
 * "Product page sections" box on the product edit screen. Everything the product
 * page shows beyond WooCommerce's own fields is edited here.
 *
 * @package goldenmonths
 */

defined( 'ABSPATH' ) || exit;

/**
 * Field list for the box.
 *
 * @return array
 */
function gm_product_fields() {
	return array(
		'_gm_badge'           => array( 'text', __( 'Badge on the photo (e.g. Best seller)', 'goldenmonths' ) ),
		'_gm_choices'         => array( 'products', __( '"Choose your kit" options: products to switch between (include this one)', 'goldenmonths' ) ),
		'_gm_choice_line'     => array( 'text', __( 'Line under this product in "Choose your kit" (e.g. 7 essentials)', 'goldenmonths' ) ),
		'_gm_bundle_with'     => array( 'products', __( '"Frequently bought together": up to 3 products offered with this one for the order discount (empty = Linked Products > Cross-sells; never shown on kits)', 'goldenmonths' ) ),
		'_gm_inside_list'     => array( 'textarea', __( '"What\'s inside" panel: one item per line', 'goldenmonths' ) ),
		'_gm_inside_note'     => array( 'text', __( '"What\'s inside" panel: small print (e.g. Box size 28 × 20 × 10 cm)', 'goldenmonths' ) ),
		'_gm_box_image'       => array( 'image', __( '"Inside the box": photo of the open box (leave empty to hide the section)', 'goldenmonths' ) ),
		'_gm_box_items'       => array( 'textarea', __( '"Inside the box": one item per line as Left % | Top % | Name | Details | Photo | Link. Click the photo preview to add a line at that spot. Photo is a media ID, an image URL, or a product ID (uses that product\'s photo and page). Link is optional. Leave Left and Top empty (or -) for an item without a dot: it is shown as a card under the photo.', 'goldenmonths' ) ),
		'_gm_box_eyebrow'     => array( 'text', __( '"Inside the box": small label', 'goldenmonths' ) ),
		'_gm_box_heading'     => array( 'text', __( '"Inside the box": heading', 'goldenmonths' ) ),
		'_gm_box_text'        => array( 'text', __( '"Inside the box": line under the heading', 'goldenmonths' ) ),
		'_gm_box_extra_heading' => array( 'text', __( '"Inside the box": heading over items without a dot', 'goldenmonths' ) ),
		'_gm_size_chart'      => array( 'image', __( '"Size chart" panel: image (for products with sizes)', 'goldenmonths' ) ),
		'_gm_how_to_use'      => array( 'textarea', __( '"How to use it" panel', 'goldenmonths' ) ),
		'_gm_disclaimer'      => array( 'textarea', __( 'Safety and allergies note, always shown under the panels (leave empty to use the shop-wide note in Appearance > Customize > The Golden Months > Product pages)', 'goldenmonths' ) ),
		'_gm_detail_eyebrow'  => array( 'text', __( 'Detail section: small label', 'goldenmonths' ) ),
		'_gm_detail_heading'  => array( 'text', __( 'Detail section: heading', 'goldenmonths' ) ),
		'_gm_detail_text'     => array( 'textarea', __( 'Detail section: text', 'goldenmonths' ) ),
		'_gm_detail_image'    => array( 'image', __( 'Detail section: photo', 'goldenmonths' ) ),
		'_gm_detail_items'    => array( 'textarea', __( 'Detail section: numbered list, one per line as Title | description (leave empty to hide the section)', 'goldenmonths' ) ),
		'_gm_related_eyebrow' => array( 'text', __( '"Often bought with": small label (products come from Linked Products > Upsells)', 'goldenmonths' ) ),
		'_gm_related_heading' => array( 'text', __( '"Often bought with": heading', 'goldenmonths' ) ),
		'_gm_faqs'            => array( 'textarea', __( 'Questions: one per line as Question | Answer (leave empty to hide)', 'goldenmonths' ) ),
	);
}

/**
 * Defaults shown on a product with nothing filled in.
 *
 * @param string $key Meta key.
 * @return string
 */
function gm_product_field_default( $key ) {
	$d = array(
		'_gm_detail_eyebrow'  => __( 'What’s inside', 'goldenmonths' ),
		'_gm_related_eyebrow' => __( 'Often bought with', 'goldenmonths' ),
		'_gm_box_eyebrow'     => __( 'Inside the box', 'goldenmonths' ),
		'_gm_box_heading'     => __( 'Meet everything in your kit', 'goldenmonths' ),
		'_gm_box_text'        => __( 'Point to an item, or tap it on your phone, to see what it is.', 'goldenmonths' ),
		'_gm_box_extra_heading' => __( 'Also in the box', 'goldenmonths' ),
		'_gm_related_heading' => __( 'Add these to your recovery', 'goldenmonths' ),
	);
	return $d[ $key ] ?? '';
}

/**
 * Read a product page field with its default.
 *
 * @param int    $id  Product id.
 * @param string $key Meta key.
 * @return mixed
 */
function gm_pmeta( $id, $key ) {
	$v = get_post_meta( $id, $key, true );
	return ( '' === $v || null === $v ) ? gm_product_field_default( $key ) : $v;
}

add_action(
	'add_meta_boxes_product',
	function () {
		add_meta_box( 'gm-product-sections', __( 'Product page sections', 'goldenmonths' ), 'gm_product_box', 'product', 'normal', 'high' );
	}
);

/**
 * Render the box.
 *
 * @param WP_Post $post Product post.
 */
function gm_product_box( $post ) {
	wp_nonce_field( 'gm_product_box', 'gm_product_nonce' );
	wp_enqueue_media();
	echo '<p class="description">' . esc_html__( 'The product name, price, photos (Product image and Product gallery), short description and stock are in the standard WooCommerce boxes. Reassurance points, delivery text and the pincode checker are shared by every product: Appearance > Customize > The Golden Months > Product pages.', 'goldenmonths' ) . '</p>';
	echo '<table class="form-table gm-fields" role="presentation"><tbody>';
	foreach ( gm_product_fields() as $key => $field ) {
		list( $type, $label ) = $field;
		$value                = get_post_meta( $post->ID, $key, true );
		$id                   = 'gm' . $key;
		echo '<tr><th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $label ) . '</label></th><td>';
		switch ( $type ) {
			case 'textarea':
				echo '<textarea class="large-text" rows="5" id="' . esc_attr( $id ) . '" name="' . esc_attr( $key ) . '" placeholder="' . esc_attr( gm_product_field_default( $key ) ) . '">' . esc_textarea( $value ) . '</textarea>';
				break;
			case 'image':
				$src = $value ? wp_get_attachment_image_url( (int) $value, '_gm_box_image' === $key ? 'large' : 'thumbnail' ) : '';
				echo '<div class="gm-image-field"><img src="' . esc_url( $src ) . '" alt="" style="max-width:120px;display:' . ( $src ? 'block' : 'none' ) . ';margin-bottom:8px;border-radius:8px">';
				echo '<input type="hidden" id="' . esc_attr( $id ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '">';
				echo '<button type="button" class="button gm-pick">' . esc_html__( 'Choose photo', 'goldenmonths' ) . '</button> <button type="button" class="button-link gm-clear">' . esc_html__( 'Remove', 'goldenmonths' ) . '</button></div>';
				break;
			case 'products':
				$ids = array_filter( array_map( 'intval', (array) $value ) );
				echo '<select class="wc-product-search" multiple="multiple" style="width:100%" id="' . esc_attr( $id ) . '" name="' . esc_attr( $key ) . '[]" data-placeholder="' . esc_attr__( 'Search for a product…', 'goldenmonths' ) . '" data-action="woocommerce_json_search_products">';
				foreach ( $ids as $pid ) {
					$p = wc_get_product( $pid );
					if ( $p ) {
						echo '<option value="' . (int) $pid . '" selected>' . esc_html( wp_strip_all_tags( $p->get_formatted_name() ) ) . '</option>';
					}
				}
				echo '</select>';
				break;
			default:
				echo '<input class="large-text" type="text" id="' . esc_attr( $id ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '" placeholder="' . esc_attr( gm_product_field_default( $key ) ) . '">';
		}
		echo '</td></tr>';
	}
	echo '</tbody></table>';
	?>
	<script>
	document.querySelectorAll('#gm-product-sections .gm-image-field').forEach(function (box) {
		var input = box.querySelector('input'), img = box.querySelector('img');
		box.querySelector('.gm-pick').addEventListener('click', function () {
			var frame = wp.media({ title: 'Choose photo', library: { type: 'image' }, multiple: false });
			frame.on('select', function () {
				var a = frame.state().get('selection').first().toJSON();
				input.value = a.id; var sz = input.id === 'gm_gm_box_image' ? 'large' : 'thumbnail'; img.src = (a.sizes && a.sizes[sz] ? a.sizes[sz].url : a.url); img.style.display = 'block';
			});
			frame.open();
		});
		box.querySelector('.gm-clear').addEventListener('click', function () { input.value = ''; img.style.display = 'none'; });
	});
	(function () {
		var pic = document.querySelector('#gm-product-sections #gm_gm_box_image'), list = document.getElementById('gm_gm_box_items');
		if (!pic || !list) { return; }
		var img = pic.parentNode.querySelector('img');
		img.style.maxWidth = '520px'; img.style.width = '100%'; img.style.cursor = 'crosshair';
		img.title = 'Click an item to add a line for it';
		img.addEventListener('click', function (e) {
			var r = img.getBoundingClientRect();
			var x = Math.round((e.clientX - r.left) / r.width * 1000) / 10, y = Math.round((e.clientY - r.top) / r.height * 1000) / 10;
			list.value = (list.value.replace(/\s+$/, '') + (list.value.trim() ? '\n' : '') + x + ' | ' + y + ' | Name | Details | Photo ID | ').trim();
			list.focus();
		});
	})();
	</script>
	<?php
}

add_action(
	'save_post_product',
	function ( $post_id ) {
		if ( ! isset( $_POST['gm_product_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['gm_product_nonce'] ), 'gm_product_box' ) ) {
			return;
		}
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( ! current_user_can( 'edit_product', $post_id ) ) {
			return;
		}
		foreach ( gm_product_fields() as $key => $field ) {
			$raw = wp_unslash( $_POST[ $key ] ?? '' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			switch ( $field[0] ) {
				case 'textarea':
					$val = sanitize_textarea_field( $raw );
					break;
				case 'image':
					$val = absint( $raw );
					break;
				case 'products':
					$val = array_values( array_filter( array_map( 'absint', (array) $raw ) ) );
					break;
				default:
					$val = sanitize_text_field( $raw );
			}
			if ( empty( $val ) ) {
				delete_post_meta( $post_id, $key );
			} else {
				update_post_meta( $post_id, $key, $val );
			}
		}
	}
);

// Category description is used as the line under each need on the Shop page; say so.
add_action(
	'product_cat_edit_form_fields',
	function () {
		echo '<tr class="form-field"><th></th><td><p class="description">' . esc_html__( 'Tip: the Description is shown under this need on the Shop by need page. Keep it to one sentence.', 'goldenmonths' ) . '</p></td></tr>';
	}
);
