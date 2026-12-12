<?php
/**
 * Guides (blog posts): "Reviewed by" line and the product shown beside the article.
 *
 * @package goldenmonths
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'add_meta_boxes_post',
	function () {
		add_meta_box( 'gm-guide', __( 'Guide details', 'goldenmonths' ), 'gm_guide_box', 'post', 'side', 'default' );
	}
);

/**
 * Meta box.
 *
 * @param WP_Post $post Post.
 */
function gm_guide_box( $post ) {
	wp_nonce_field( 'gm_guide', 'gm_guide_nonce' );
	$reviewer = get_post_meta( $post->ID, '_gm_reviewer', true );
	$author   = get_post_meta( $post->ID, '_gm_byline', true );
	$product  = (int) get_post_meta( $post->ID, '_gm_side_product', true );
	echo '<p><label for="gm_byline"><b>' . esc_html__( 'By line', 'goldenmonths' ) . '</b></label><br><input class="widefat" id="gm_byline" name="gm_byline" value="' . esc_attr( $author ) . '" placeholder="' . esc_attr__( 'By The Golden Months team', 'goldenmonths' ) . '"></p>';
	echo '<p><label for="gm_reviewer"><b>' . esc_html__( 'Medically reviewed by', 'goldenmonths' ) . '</b></label><br><input class="widefat" id="gm_reviewer" name="gm_reviewer" value="' . esc_attr( $reviewer ) . '" placeholder="Dr Name, MBBS, MD (OBG)"></p>';
	if ( function_exists( 'wc_get_products' ) ) {
		echo '<p><label for="gm_side_product"><b>' . esc_html__( 'Product beside the article', 'goldenmonths' ) . '</b></label><br><select class="widefat" id="gm_side_product" name="gm_side_product"><option value="0">' . esc_html__( 'None', 'goldenmonths' ) . '</option>';
		foreach ( wc_get_products( array( 'status' => 'publish', 'limit' => 200, 'orderby' => 'title', 'order' => 'ASC' ) ) as $p ) {
			echo '<option value="' . (int) $p->get_id() . '"' . selected( $product, $p->get_id(), false ) . '>' . esc_html( $p->get_name() ) . '</option>';
		}
		echo '</select></p>';
	}
	echo '<p class="description">' . esc_html__( 'The excerpt is used as the intro under the title. The featured image is the large photo.', 'goldenmonths' ) . '</p>';
}

add_action(
	'save_post_post',
	function ( $post_id ) {
		if ( ! isset( $_POST['gm_guide_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['gm_guide_nonce'] ), 'gm_guide' ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		update_post_meta( $post_id, '_gm_byline', sanitize_text_field( wp_unslash( $_POST['gm_byline'] ?? '' ) ) );
		update_post_meta( $post_id, '_gm_reviewer', sanitize_text_field( wp_unslash( $_POST['gm_reviewer'] ?? '' ) ) );
		update_post_meta( $post_id, '_gm_side_product', absint( $_POST['gm_side_product'] ?? 0 ) );
	}
);

/**
 * Table of contents from the h2 headings of a post, adding ids where missing.
 *
 * @param string $content Rendered content.
 * @return array{0:string,1:array} Content with ids, list of array( id, text ).
 */
function gm_toc( $content ) {
	$toc     = array();
	$content = preg_replace_callback(
		'#<h2([^>]*)>(.*?)</h2>#s',
		function ( $m ) use ( &$toc ) {
			$text = wp_strip_all_tags( $m[2] );
			if ( preg_match( '#id="([^"]+)"#', $m[1], $idm ) ) {
				$id = $idm[1];
				$h  = $m[0];
			} else {
				$id = sanitize_title( $text );
				$h  = '<h2' . $m[1] . ' id="' . esc_attr( $id ) . '">' . $m[2] . '</h2>';
			}
			$toc[] = array( $id, $text );
			return $h;
		},
		$content
	);
	return array( $content, $toc );
}
