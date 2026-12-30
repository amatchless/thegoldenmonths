<?php
/**
 * One-off (2026-12-30): take the old ribbon gift-box photo off the site.
 *
 * Run from the WordPress root:  wp eval-file <repo>/deploy/remove-gift-box-photo.php [dry]
 * - Page content naming theme:gift-box.jpg now names theme:kit-gift-note.jpg (open kit, note in the lid).
 * - Media library copies (file name gift-box*) are taken out of product photos, galleries,
 *   kit pop-ups, page content and theme settings. The files stay in the media library.
 * - Undo data goes to ~/tgm-backups/gift-box-undo-<time>.json.
 */

global $wpdb;
$dry  = ( $args[0] ?? '' ) === 'dry';
$undo = array( 'posts' => array(), 'meta' => array(), 'mods' => array() );

// Media library copies of the photo.
$ids = array_map( 'intval', $wpdb->get_col( "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_wp_attached_file' AND meta_value LIKE '%gift-box%'" ) );
WP_CLI::log( 'Media library copies: ' . ( $ids ? implode( ', ', $ids ) : 'none' ) );

// 1. Content.
$new_img = 'theme:kit-gift-note.jpg';
$rows    = $wpdb->get_results( "SELECT ID, post_type, post_name, post_content FROM {$wpdb->posts} WHERE post_status <> 'inherit' AND post_content LIKE '%gift-box%'" );
foreach ( $rows as $r ) {
	$c = str_replace(
		array( '"url":"theme:gift-box.jpg","alt":"The Golden Months gift box tied with a ribbon"', 'theme:gift-box.jpg' ),
		array( '"url":"' . $new_img . '","alt":"An open Golden Months kit with the note inside the lid"', $new_img ),
		$r->post_content
	);
	foreach ( $ids as $id ) {
		// Block image values saved with this attachment id: point them at the theme photo instead.
		$c = preg_replace( '/\{"id":' . $id . ',"url":"[^"]*","alt":"[^"]*"\}/', '{"id":0,"url":"' . $new_img . '","alt":"An open Golden Months kit with the note inside the lid"}', $c );
		$c = preg_replace( '/<img[^>]*wp-image-' . $id . '[^>]*>/', '', $c );
	}
	if ( $c !== $r->post_content ) {
		WP_CLI::log( "Content: {$r->post_type} {$r->ID} {$r->post_name}" );
		$undo['posts'][ $r->ID ] = $r->post_content;
		if ( ! $dry ) {
			$wpdb->update( $wpdb->posts, array( 'post_content' => $c ), array( 'ID' => $r->ID ) );
			clean_post_cache( $r->ID );
		}
	} else {
		WP_CLI::log( "Mentions gift-box but nothing to change (text only?): {$r->post_type} {$r->ID} {$r->post_name}" );
	}
}

// 2. Product photos, galleries, kit pop-up photo, featured images.
if ( $ids ) {
	$in   = implode( ',', $ids );
	$meta = $wpdb->get_results( "SELECT meta_id, post_id, meta_key, meta_value FROM {$wpdb->postmeta} WHERE (meta_key IN ('_thumbnail_id','_gm_box_image') AND meta_value IN ($in)) OR meta_key = '_product_image_gallery' OR meta_key = '_gm_box_items'" );
	foreach ( $meta as $m ) {
		$val = $m->meta_value;
		if ( '_product_image_gallery' === $m->meta_key ) {
			$keep = array_diff( array_map( 'intval', array_filter( explode( ',', $val ) ) ), $ids );
			$val  = implode( ',', $keep );
		} elseif ( '_gm_box_items' === $m->meta_key ) {
			$lines = explode( "\n", $val );
			foreach ( $lines as &$l ) {
				$p = array_map( 'trim', explode( '|', $l ) );
				if ( isset( $p[4] ) && in_array( (int) $p[4], $ids, true ) && (string) (int) $p[4] === $p[4] ) {
					$p[4] = '';
					$l    = implode( ' | ', $p );
				}
			}
			unset( $l );
			$val = implode( "\n", $lines );
		} else {
			$val = '';
		}
		if ( $val === $m->meta_value ) {
			continue;
		}
		WP_CLI::log( "Meta: post {$m->post_id} {$m->meta_key}: {$m->meta_value} -> " . ( '' === $val ? '(removed)' : $val ) );
		$undo['meta'][] = array( 'post_id' => (int) $m->post_id, 'key' => $m->meta_key, 'value' => $m->meta_value );
		if ( ! $dry ) {
			if ( '' === $val && '_product_image_gallery' !== $m->meta_key ) {
				delete_metadata_by_mid( 'post', $m->meta_id );
			} else {
				update_metadata_by_mid( 'post', $m->meta_id, $val );
			}
		}
	}
}

// 3. Theme settings (share image, logos and so on).
foreach ( (array) get_theme_mods() as $k => $v ) {
	$hit = ( is_string( $v ) && false !== strpos( $v, 'gift-box' ) ) || ( is_numeric( $v ) && in_array( (int) $v, $ids, true ) ) || ( is_array( $v ) && false !== strpos( wp_json_encode( $v ), 'gift-box' ) );
	if ( $hit ) {
		WP_CLI::log( "Theme setting $k uses it: " . wp_json_encode( $v ) . ' (cleared)' );
		$undo['mods'][ $k ] = $v;
		if ( ! $dry ) {
			remove_theme_mod( $k );
		}
	}
}

if ( $dry ) {
	WP_CLI::success( 'Dry run, nothing changed.' );
	return;
}
$dir = getenv( 'HOME' ) . '/tgm-backups';
wp_mkdir_p( $dir );
$file = $dir . '/gift-box-undo-' . gmdate( 'Ymd-His' ) . '.json';
file_put_contents( $file, wp_json_encode( $undo, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE ) );
if ( function_exists( 'wc_delete_product_transients' ) ) {
	wc_delete_product_transients();
}
WP_CLI::success( "Done. Undo saved to $file" );
