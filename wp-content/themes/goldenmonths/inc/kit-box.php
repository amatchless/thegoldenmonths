<?php
/**
 * "Inside the box": a photo of the open kit with a dot on each item. Hovering
 * (or tapping, on phones) a dot opens a card with that item's photo and details.
 *
 * Edited per product in "Product page sections": the open-box photo and one line
 * per item. Clicking the photo preview in the editor adds a line with that spot.
 *
 * @package goldenmonths
 */

defined( 'ABSPATH' ) || exit;

/**
 * Parse the item lines.
 *
 * Each line: Left % | Top % | Name | Details | Photo | Link
 * Leave Left and Top empty (or put -) for an item that can't be pointed to in the photo:
 * it is listed and shown as a card under the photo instead of getting a dot.
 * Photo is a media library ID, an image URL, or a product ID (then the
 * product's photo, name and page are used when those columns are empty).
 *
 * @param int $id Product id.
 * @return array[]
 */
function gm_box_items( $id ) {
	$out = array();
	foreach ( gm_lines( get_post_meta( $id, '_gm_box_items', true ) ) as $line ) {
		$c = array_map( 'trim', explode( '|', $line ) );
		if ( count( $c ) < 3 || '' === $c[2] && empty( $c[4] ) ) {
			continue;
		}
		$spot = is_numeric( $c[0] ) && is_numeric( $c[1] );
		if ( ! $spot && ! in_array( $c[0], array( '', '-' ), true ) ) {
			continue;
		}
		$item = array(
			'spot' => $spot,
			'x'    => $spot ? max( 0, min( 100, (float) $c[0] ) ) : 0,
			'y'    => $spot ? max( 0, min( 100, (float) $c[1] ) ) : 0,
			'name' => $c[2],
			'text' => $c[3] ?? '',
			'img'  => '',
			'link' => $c[5] ?? '',
		);
		$photo = $c[4] ?? '';
		if ( ctype_digit( $photo ) ) {
			$post = get_post( (int) $photo );
			if ( $post && 'product' === $post->post_type ) {
				$p = wc_get_product( $post->ID );
				if ( $p ) {
					$item['img']  = wp_get_attachment_image_url( $p->get_image_id(), 'woocommerce_thumbnail' );
					$item['link'] = $item['link'] ? $item['link'] : $p->get_permalink();
					$item['name'] = $item['name'] ? $item['name'] : $p->get_name();
				}
			} elseif ( $post && 'attachment' === $post->post_type ) {
				$item['img'] = wp_get_attachment_image_url( $post->ID, 'woocommerce_thumbnail' );
			}
		} elseif ( $photo && wp_http_validate_url( $photo ) ) {
			$item['img'] = $photo;
		}
		$out[] = $item;
	}
	return $out;
}

/**
 * Render the section.
 *
 * @param int $id Product id.
 * @return string
 */
function gm_kit_box( $id ) {
	$img   = (int) get_post_meta( $id, '_gm_box_image', true );
	$all   = gm_box_items( $id );
	$items = array_values( array_filter( $all, fn( $it ) => $it['spot'] ) );
	$extra = array_values( array_filter( $all, fn( $it ) => ! $it['spot'] ) );
	if ( ! $img || ! $items ) {
		return '';
	}
	$out  = '<section class="sec kit-box-sec"><div class="wrap stack-28">';
	$out .= gm_section_head(
		array(
			'eyebrow' => gm_pmeta( $id, '_gm_box_eyebrow' ),
			'heading' => gm_pmeta( $id, '_gm_box_heading' ),
			'text'    => gm_pmeta( $id, '_gm_box_text' ),
		)
	);
	$out .= '<div class="kit-box" data-kit-box><div class="kit-box-photo">';
	$out .= wp_get_attachment_image( $img, 'gm-wide', false, array( 'class' => 'kit-box-img', 'loading' => 'lazy', 'alt' => get_the_title( $id ) ) );
	foreach ( $items as $i => $it ) {
		$n    = $i + 1;
		$side = $it['x'] > 60 ? ' at-left' : ( $it['x'] < 30 ? ' at-right' : '' );
		$side .= $it['y'] > 55 ? ' at-top' : '';
		$out .= '<div class="kit-spot' . $side . '" style="left:' . esc_attr( $it['x'] ) . '%;top:' . esc_attr( $it['y'] ) . '%">';
		$out .= '<button type="button" class="kit-dot" aria-expanded="false" aria-controls="kit-card-' . $n . '" aria-label="' . esc_attr( $it['name'] ) . '">' . $n . '</button>';
		$out .= '<div class="kit-card" id="kit-card-' . $n . '" role="dialog" aria-label="' . esc_attr( $it['name'] ) . '">';
		if ( $it['img'] ) {
			$out .= '<img class="kit-card-img" src="' . esc_url( $it['img'] ) . '" alt="" loading="lazy">';
		}
		$out .= '<div class="kit-card-body"><b>' . esc_html( $it['name'] ) . '</b>';
		if ( $it['text'] ) {
			$out .= '<span class="small">' . esc_html( $it['text'] ) . '</span>';
		}
		if ( $it['link'] ) {
			$out .= '<a class="small kit-card-link" href="' . esc_url( $it['link'] ) . '">' . esc_html__( 'See this product', 'goldenmonths' ) . '</a>';
		}
		$out .= '</div></div></div>';
	}
	$out .= '</div><ol class="kit-box-list">';
	foreach ( $items as $i => $it ) {
		$out .= '<li><button type="button" class="kit-list-btn" data-kit-item="' . (int) $i . '"><span class="kit-num">' . ( $i + 1 ) . '</span>' . esc_html( $it['name'] ) . '</button></li>';
	}
	$base = count( $items );
	foreach ( $extra as $i => $it ) {
		$n    = $base + $i + 1;
		$out .= '<li><a class="kit-list-btn" href="#kit-extra-' . $n . '"><span class="kit-num">' . $n . '</span>' . esc_html( $it['name'] ) . '</a></li>';
	}
	$out .= '</ol></div>';
	if ( $extra ) {
		$out .= '<div class="stack-16"><h3 class="h4">' . esc_html( gm_pmeta( $id, '_gm_box_extra_heading' ) ) . '</h3><div class="kit-extra-grid">';
		foreach ( $extra as $i => $it ) {
			$n    = $base + $i + 1;
			$out .= '<div class="kit-extra" id="kit-extra-' . $n . '">';
			if ( $it['img'] ) {
				$out .= '<img class="kit-card-img" src="' . esc_url( $it['img'] ) . '" alt="" loading="lazy">';
			}
			$out .= '<div class="kit-card-body"><b><span class="kit-num">' . $n . '</span> ' . esc_html( $it['name'] ) . '</b>';
			if ( $it['text'] ) {
				$out .= '<span class="small">' . esc_html( $it['text'] ) . '</span>';
			}
			if ( $it['link'] ) {
				$out .= '<a class="small kit-card-link" href="' . esc_url( $it['link'] ) . '">' . esc_html__( 'See this product', 'goldenmonths' ) . '</a>';
			}
			$out .= '</div></div>';
		}
		$out .= '</div></div>';
	}
	$out .= '</div></section>';
	return $out;
}
