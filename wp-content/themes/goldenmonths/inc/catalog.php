<?php
/**
 * Full catalogue import from the client's current store (inc/seed/catalog.json):
 * `wp gm import-catalog`. Creates products that are missing, and brings prices,
 * product details, sizes and photos in line with the current store. Kits keep the
 * photos chosen for the design. Safe to run again: photos already imported are reused.
 *
 * @package goldenmonths
 */

defined( 'ABSPATH' ) || exit;

/**
 * Sideload a photo once (remembered by its source URL).
 *
 * @param string $url     Image URL.
 * @param int    $post_id Product id.
 * @param string $alt     Alt text.
 * @param string $base    Optional replacement for the CDN folder (testing).
 * @return int Attachment id or 0.
 */
function gm_catalog_image( $url, $post_id, $alt, $base = '' ) {
	$found = get_posts(
		array(
			'post_type'   => 'attachment',
			'post_status' => 'inherit',
			'numberposts' => 1,
			'fields'      => 'ids',
			'meta_key'    => '_gm_source_url', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'  => $url, // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	if ( $found ) {
		return (int) $found[0];
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$fetch = $base ? $base . basename( wp_parse_url( $url, PHP_URL_PATH ) ) : $url;
	$tmp   = download_url( $fetch, 60 );
	if ( is_wp_error( $tmp ) ) {
		return 0;
	}
	$name = sanitize_file_name( get_post_field( 'post_name', $post_id ) . '-' . substr( md5( $url ), 0, 6 ) . '.' . pathinfo( wp_parse_url( $url, PHP_URL_PATH ), PATHINFO_EXTENSION ) );
	$id   = media_handle_sideload( array( 'name' => $name, 'tmp_name' => $tmp ), $post_id, $alt );
	if ( is_wp_error( $id ) ) {
		wp_delete_file( $tmp );
		return 0;
	}
	update_post_meta( $id, '_gm_source_url', $url );
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	return (int) $id;
}

/**
 * Run the import.
 *
 * @param array $args Options: images (bool), base (string).
 * @return string[] Log.
 */
function gm_import_catalog( $args = array() ) {
	$args = wp_parse_args( $args, array( 'images' => true, 'base' => '' ) );
	$data = json_decode( file_get_contents( GM_DIR . '/inc/seed/catalog.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	$log  = array();
	foreach ( $data['products'] as $p ) {
		$post = get_page_by_path( $p['slug'], OBJECT, 'product' );

		// New product.
		if ( ! $post ) {
			if ( empty( $p['new'] ) ) {
				$log[] = 'Skipped (not found on this site): ' . $p['slug'];
				continue;
			}
			$product = new WC_Product_Simple();
			$product->set_name( $p['name'] );
			$product->set_slug( $p['slug'] );
			$product->set_status( 'publish' );
			$product->set_short_description( $p['short'] );
			$product->set_description( $p['desc'] );
			$cats = array();
			foreach ( $p['cats'] as $slug ) {
				$term = get_term_by( 'slug', $slug, 'product_cat' );
				if ( $term ) {
					$cats[] = $term->term_id;
				}
			}
			$product->set_category_ids( $cats );
			$product->set_manage_stock( false );
			$product->set_stock_status( 'instock' );
			$product->set_reviews_allowed( true );
			$product->save();
			update_post_meta( $product->get_id(), 'total_sales', (int) ( $p['sales'] ?? 0 ) );
			$post  = get_post( $product->get_id() );
			$log[] = 'Created product: ' . $p['name'];
		}
		$id = $post->ID;

		// Sizes: make it a variable product with one variation per size.
		if ( ! empty( $p['sizes'] ) && ! wc_get_product( $id )->is_type( 'variable' ) ) {
			wp_set_object_terms( $id, 'variable', 'product_type' );
			wc_delete_product_transients( $id );
			$log[] = 'Made sizes selectable: ' . get_the_title( $id );
		}
		$product = ! empty( $p['sizes'] ) ? new WC_Product_Variable( $id ) : wc_get_product( $id );

		// Product details (shown in the "Product details" panel).
		$attrs = array();
		$pos   = 0;
		if ( ! empty( $p['sizes'] ) ) {
			$a = new WC_Product_Attribute();
			$a->set_name( 'Size' );
			$a->set_options( $p['sizes'] );
			$a->set_visible( true );
			$a->set_variation( true );
			$a->set_position( $pos++ );
			$attrs[] = $a;
		}
		foreach ( $p['attrs'] as $label => $value ) {
			$a = new WC_Product_Attribute();
			$a->set_name( $label );
			$a->set_options( array( $value ) );
			$a->set_visible( true );
			$a->set_variation( false );
			$a->set_position( $pos++ );
			$attrs[] = $a;
		}
		$product->set_attributes( $attrs );

		// Prices.
		if ( $product->is_type( 'variable' ) ) {
			$product->save();
			$have = array();
			foreach ( $product->get_children() as $vid ) {
				$v = wc_get_product( $vid );
				if ( $v ) {
					$have[ $v->get_attribute( 'size' ) ] = $v;
				}
			}
			foreach ( $p['sizes'] as $i => $size ) {
				$v = $have[ $size ] ?? new WC_Product_Variation();
				$v->set_parent_id( $id );
				$v->set_attributes( array( 'size' => $size ) );
				$v->set_regular_price( (string) $p['mrp'] );
				$v->set_sale_price( $p['price'] < $p['mrp'] ? (string) $p['price'] : '' );
				$v->set_stock_status( 'instock' );
				$v->set_menu_order( $i );
				$v->save();
			}
			WC_Product_Variable::sync( $id );
		} else {
			$product->set_regular_price( (string) $p['mrp'] );
			$product->set_sale_price( $p['price'] < $p['mrp'] ? (string) $p['price'] : '' );
		}

		// Photos (kits keep the design's photos).
		if ( $args['images'] && ! empty( $p['images'] ) ) {
			$ids = array();
			foreach ( $p['images'] as $url ) {
				$mid = gm_catalog_image( $url, $id, $product->get_name(), $args['base'] );
				if ( $mid ) {
					$ids[] = $mid;
				}
			}
			if ( $ids ) {
				$product->set_image_id( array_shift( $ids ) );
				$product->set_gallery_image_ids( $ids );
				$log[] = sprintf( 'Photos for %s: %d', $product->get_name(), count( $ids ) + 1 );
			} else {
				$log[] = 'Could not download photos for ' . $product->get_name();
			}
		}
		if ( ! empty( $p['size_chart'] ) && $args['images'] && ! get_post_meta( $id, '_gm_size_chart', true ) ) {
			$chart = gm_catalog_image( $p['size_chart'], $id, $product->get_name() . ' size chart', $args['base'] );
			if ( $chart ) {
				update_post_meta( $id, '_gm_size_chart', $chart );
			}
		}
		$product->save();

		if ( ! empty( $p['bundle'] ) && ! get_post_meta( $id, '_gm_bundle_with', true ) ) {
			$with = array_values( array_filter( array_map( fn( $s ) => ( $q = get_page_by_path( $s, OBJECT, 'product' ) ) ? $q->ID : 0, $p['bundle'] ) ) );
			update_post_meta( $id, '_gm_bundle_with', $with );
		}
		$log[] = 'Updated: ' . $product->get_name();
	}
	wc_delete_product_transients();
	return $log;
}

/**
 * Copies the current store's customer reviews (inc/seed/reviews.json) into
 * WooCommerce product reviews, with the customer's photo. Safe to run again.
 *
 * @param array $args images (bool), base (alternative image folder URL).
 * @return string[] Log lines.
 */
function gm_import_reviews( $args = array() ) {
	$args = wp_parse_args( $args, array( 'images' => true, 'base' => '' ) );
	$data = json_decode( file_get_contents( GM_DIR . '/inc/seed/reviews.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	$log  = array();
	update_option( 'woocommerce_enable_reviews', 'yes' );
	update_option( 'woocommerce_enable_review_rating', 'yes' );
	foreach ( $data['reviews'] as $r ) {
		$post = get_page_by_path( $r['product'], OBJECT, 'product' );
		if ( ! $post ) {
			$log[] = 'Skipped (product not found): ' . $r['product'];
			continue;
		}
		$key   = md5( $r['name'] . '|' . $r['product'] );
		$found = get_comments( array( 'post_id' => $post->ID, 'meta_key' => '_gm_import_key', 'meta_value' => $key, 'count' => true ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		if ( $found ) {
			$log[] = 'Already there: ' . $r['name'];
			continue;
		}
		$id = wp_insert_comment(
			array(
				'comment_post_ID'  => $post->ID,
				'comment_author'   => $r['name'],
				'comment_content'  => $r['text'],
				'comment_type'     => 'review',
				'comment_approved' => 1,
				'comment_date'     => $r['date'] . ' 10:00:00',
				'comment_date_gmt' => $r['date'] . ' 04:30:00',
			)
		);
		if ( ! $id ) {
			continue;
		}
		update_comment_meta( $id, 'rating', (int) $r['rating'] );
		update_comment_meta( $id, 'verified', 0 );
		update_comment_meta( $id, '_gm_import_key', $key );
		if ( $args['images'] && ! empty( $r['photo'] ) ) {
			$img = gm_catalog_image( $r['photo'], $post->ID, sprintf( 'Photo from %s', $r['name'] ), $args['base'] );
			if ( $img ) {
				update_comment_meta( $id, '_gm_photo', $img );
			}
		}
		$log[] = 'Added review by ' . $r['name'] . ' on ' . $post->post_title;
	}
	foreach ( $data['reviews'] as $r ) {
		$post = get_page_by_path( $r['product'], OBJECT, 'product' );
		if ( $post ) {
			WC_Comments::clear_transients( $post->ID );
		}
	}
	return $log;
}

/**
 * Photo attached to a review, as an <img> (or empty).
 *
 * @param int    $comment_id Review id.
 * @param string $size       Image size.
 */
function gm_review_photo( $comment_id, $size = 'medium' ) {
	$img = (int) get_comment_meta( $comment_id, '_gm_photo', true );
	return $img ? wp_get_attachment_image( $img, $size, false, array( 'class' => 'review-photo', 'loading' => 'lazy' ) ) : '';
}

/**
 * Copies the current store's policy texts (inc/seed/policies.json) into the
 * policy pages. Overwrites those pages' text, so run it only to (re)apply them.
 *
 * @return string[] Log lines.
 */
function gm_import_policies() {
	$data = json_decode( file_get_contents( GM_DIR . '/inc/seed/policies.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	$log  = array();
	foreach ( $data['pages'] as $p ) {
		$page = get_page_by_path( $p['slug'] );
		$args = array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $p['title'],
			'post_name'    => $p['slug'],
			'post_content' => '<!-- wp:html -->' . "\n" . $p['html'] . "\n" . '<!-- /wp:html -->',
		);
		if ( $page ) {
			$args['ID'] = $page->ID;
			$id         = wp_update_post( $args );
		} else {
			$id = wp_insert_post( $args );
		}
		if ( ! $id || is_wp_error( $id ) ) {
			$log[] = 'Could not save: ' . $p['slug'];
			continue;
		}
		update_post_meta( $id, '_wp_page_template', 'page-policy.php' );
		if ( 'privacy-policy' === $p['slug'] ) {
			update_option( 'wp_page_for_privacy_policy', $id );
		}
		if ( 'terms' === $p['slug'] ) {
			update_option( 'woocommerce_terms_page_id', $id );
		}
		// Menu links that used the old page names follow the new ones.
		$old   = array( 'Returns and exchanges', 'Terms of service', 'Shipping and delivery', 'Privacy policy' );
		$items = get_posts( array( 'post_type' => 'nav_menu_item', 'numberposts' => -1 ) );
		foreach ( $items as $item ) {
			$url = (string) get_post_meta( $item->ID, '_menu_item_url', true );
			$obj = (int) get_post_meta( $item->ID, '_menu_item_object_id', true );
			$hit = ( $obj === (int) $id ) || ( $url && untrailingslashit( wp_parse_url( $url, PHP_URL_PATH ) ) === untrailingslashit( wp_parse_url( home_url( '/' . $p['slug'] . '/' ), PHP_URL_PATH ) ) );
			if ( $hit && in_array( $item->post_title, $old, true ) && $item->post_title !== $p['title'] ) {
				wp_update_post( array( 'ID' => $item->ID, 'post_title' => $p['title'] ) );
			}
		}
		$log[] = 'Updated ' . $p['title'];
	}
	return $log;
}

/**
 * Fills the "Safety and allergies" note of each product from inc/seed/disclaimers.json.
 * A note already written in wp-admin is kept unless $overwrite is true.
 *
 * @param bool $overwrite Replace notes that are already filled in.
 * @return string[] Log lines.
 */
function gm_import_disclaimers( $overwrite = false ) {
	$data = json_decode( file_get_contents( GM_DIR . '/inc/seed/disclaimers.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	$log  = array();
	foreach ( (array) $data as $slug => $text ) {
		$post = get_page_by_path( $slug, OBJECT, 'product' );
		if ( ! $post ) {
			$log[] = 'No product with the address ' . $slug;
			continue;
		}
		if ( ! $overwrite && '' !== trim( (string) get_post_meta( $post->ID, '_gm_disclaimer', true ) ) ) {
			$log[] = 'Kept the note already on ' . $post->post_title;
			continue;
		}
		update_post_meta( $post->ID, '_gm_disclaimer', $text );
		$log[] = 'Added the safety note to ' . $post->post_title;
	}
	return $log;
}

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'gm import-disclaimers',
		function ( $pos, $assoc ) {
			foreach ( gm_import_disclaimers( ! empty( $assoc['overwrite'] ) ) as $line ) {
				WP_CLI::log( $line );
			}
			WP_CLI::success( 'Safety notes imported.' );
		}
	);
	WP_CLI::add_command(
		'gm import-catalog',
		function ( $pos, $assoc ) {
			$log = gm_import_catalog(
				array(
					'images' => empty( $assoc['skip-images'] ),
					'base'   => $assoc['image-base'] ?? '',
				)
			);
			foreach ( $log as $line ) {
				WP_CLI::log( $line );
			}
			WP_CLI::success( 'Catalogue imported.' );
		}
	);
	WP_CLI::add_command(
		'gm import-reviews',
		function ( $pos, $assoc ) {
			$log = gm_import_reviews(
				array(
					'images' => empty( $assoc['skip-images'] ),
					'base'   => $assoc['image-base'] ?? '',
				)
			);
			foreach ( $log as $line ) {
				WP_CLI::log( $line );
			}
			WP_CLI::success( 'Reviews imported.' );
		}
	);
	WP_CLI::add_command(
		'gm import-policies',
		function () {
			foreach ( gm_import_policies() as $line ) {
				WP_CLI::log( $line );
			}
			WP_CLI::success( 'Policies imported.' );
		}
	);
}
