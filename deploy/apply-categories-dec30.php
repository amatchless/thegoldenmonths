<?php
/**
 * One-off (2026-12-30): shop categories become Recovery kits, Pain and support, Soak and soothe.
 *
 * Run from the WordPress root:  wp eval-file <repo>/deploy/apply-categories-dec30.php [dry]
 * - Renames "Cramps and back pain" to "Pain and support" and "Bathroom visits" to "Soak and soothe"
 *   (same term ids, new slugs), and moves products between them.
 * - Leaves "Belly and core" and "Rest and healing" in place but empty, so they drop out of the tabs.
 * - Saves old slug => new slug in the option gm_cat_moves, so old links redirect (theme inc/woocommerce.php).
 * - Writes the previous names, slugs, descriptions, order and product categories to
 *   ~/tgm-backups/categories-undo-<time>.json.
 */

$dry = ( $args[0] ?? '' ) === 'dry';

$find = function ( $slugs ) {
	foreach ( (array) $slugs as $s ) {
		$t = get_term_by( 'slug', $s, 'product_cat' );
		if ( $t ) {
			return $t;
		}
	}
	return null;
};

$kits  = $find( 'recovery-kits' );
$pain  = $find( array( 'cramps-back-pain', 'cramps-and-back-pain', 'pain-and-support' ) );
$soak  = $find( array( 'bathroom-visits', 'soak-and-soothe' ) );
$belly = $find( array( 'belly-core', 'belly-and-core' ) );
$rest  = $find( array( 'rest-healing', 'rest-and-healing' ) );
if ( ! $kits || ! $pain || ! $soak ) {
	WP_CLI::error( 'Could not find the recovery kits, cramps or bathroom visits category.' );
}

$plan = array(
	$kits->term_id => array( 'name' => 'Recovery kits', 'slug' => 'recovery-kits', 'description' => 'Everything for your recovery, packed in one gift box.', 'order' => 1 ),
	$pain->term_id => array( 'name' => 'Pain and support', 'slug' => 'pain-and-support', 'description' => 'Warmth, a roll-on and gentle support for cramps, a sore back and a tired core.', 'order' => 2 ),
	$soak->term_id => array( 'name' => 'Soak and soothe', 'slug' => 'soak-and-soothe', 'description' => 'Warm soaks and a daily cup of tea for sore, tender days.', 'order' => 3 ),
);
$products = array(
	'basic-maternity-kit'           => $kits->term_id,
	'premium-maternity-kit'         => $kits->term_id,
	'heating-belt'                  => $pain->term_id,
	'cramp-relief-roll-on'          => $pain->term_id,
	'abdominal-pelvis-support-belt' => $pain->term_id,
	'sitz-bath-salt'                => $soak->term_id,
	'epsom-bath-salt'               => $soak->term_id,
	'golden-brew-recovery-tea'      => $soak->term_id,
);

// Old slug => new slug, for redirects.
$moves = array();
foreach ( array( $pain, $soak ) as $t ) {
	if ( $t->slug !== $plan[ $t->term_id ]['slug'] ) {
		$moves[ $t->slug ] = $plan[ $t->term_id ]['slug'];
	}
}
if ( $belly ) {
	$moves[ $belly->slug ] = 'pain-and-support';
}
if ( $rest ) {
	$moves[ $rest->slug ] = 'soak-and-soothe';
}
$moves = array_merge( (array) get_option( 'gm_cat_moves', array() ), $moves );

// Undo record.
$undo = array( 'terms' => array(), 'products' => array(), 'gm_cat_moves' => get_option( 'gm_cat_moves', null ) );
foreach ( array_filter( array( $kits, $pain, $soak, $belly, $rest ) ) as $t ) {
	$undo['terms'][ $t->term_id ] = array( 'name' => $t->name, 'slug' => $t->slug, 'description' => $t->description, 'order' => get_term_meta( $t->term_id, 'order', true ) );
}

foreach ( $plan as $id => $p ) {
	WP_CLI::log( "Category $id -> {$p['name']} ({$p['slug']}), order {$p['order']}" );
}
foreach ( $products as $slug => $term_id ) {
	$post = get_page_by_path( $slug, OBJECT, 'product' );
	if ( ! $post ) {
		WP_CLI::warning( "No product $slug, skipped." );
		continue;
	}
	$old                       = wp_get_object_terms( $post->ID, 'product_cat', array( 'fields' => 'ids' ) );
	$undo['products'][ $post->ID ] = $old;
	WP_CLI::log( "Product {$post->post_title}: [" . implode( ',', $old ) . "] -> [$term_id]" );
	if ( ! $dry ) {
		wp_set_object_terms( $post->ID, array( $term_id ), 'product_cat' );
	}
}
WP_CLI::log( 'Redirects: ' . wp_json_encode( $moves ) );

if ( $dry ) {
	WP_CLI::success( 'Dry run, nothing changed.' );
	return;
}

$dir = getenv( 'HOME' ) . '/tgm-backups';
wp_mkdir_p( $dir );
$file = $dir . '/categories-undo-' . gmdate( 'Ymd-His' ) . '.json';
file_put_contents( $file, wp_json_encode( $undo, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE ) );
WP_CLI::log( "Undo saved to $file" );

foreach ( $plan as $id => $p ) {
	$r = wp_update_term( $id, 'product_cat', array( 'name' => $p['name'], 'slug' => $p['slug'], 'description' => $p['description'] ) );
	if ( is_wp_error( $r ) ) {
		WP_CLI::error( $r->get_error_message() );
	}
	update_term_meta( $id, 'order', $p['order'] );
}
foreach ( array_filter( array( $belly, $rest ) ) as $t ) {
	update_term_meta( $t->term_id, 'order', 9 );
}
update_option( 'gm_cat_moves', $moves, false );
foreach ( array_keys( $plan ) as $id ) {
	wp_update_term_count_now( array( $id ), 'product_cat' );
}
if ( $belly || $rest ) {
	wp_update_term_count_now( array_filter( array( $belly ? $belly->term_id : 0, $rest ? $rest->term_id : 0 ) ), 'product_cat' );
}
if ( function_exists( 'wc_delete_product_transients' ) ) {
	wc_delete_product_transients();
}
WP_CLI::success( 'Categories updated.' );
