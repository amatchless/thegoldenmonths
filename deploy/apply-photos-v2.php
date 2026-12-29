<?php
/**
 * One-off: put the client's product photo set v2 (design/incoming-2026-12-29)
 * on the products, and fill the kits' "Inside the box" pop-ups.
 *
 * Run from the WordPress root:  wp eval-file <repo>/deploy/apply-photos-v2.php <repo>
 * Pass "dry" as a second argument to print the plan without changing anything.
 * Old photos stay in the media library; the previous image ids are written to
 * ~/tgm-backups/photos-v2-undo-<time>.json so they can be put back.
 */

$repo = rtrim( $args[0] ?? '', '/' );
$dry  = ( $args[1] ?? '' ) === 'dry';
if ( ! $repo || ! is_dir( "$repo/design/incoming-2026-12-29" ) ) {
	WP_CLI::error( 'Pass the extracted repo folder as the first argument.' );
}
$in  = "$repo/design/incoming-2026-12-29/";
$kit = "$repo/design/kit-box/";

require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

$galleries = array(
	'basic-maternity-kit'           => array( '01-basic-maternity-kit-1-main.jpg', '03-basic-maternity-kit-3-box-front.jpg', '02-basic-maternity-kit-2-whats-inside.jpg' ),
	'premium-maternity-kit'         => array( '04-premium-maternity-kit-1-main.jpg', '05-premium-maternity-kit-2-open-box.jpg', '07-premium-maternity-kit-4-top-view.jpg', '06-premium-maternity-kit-3-open-box-lid-message.jpg', '08-premium-maternity-kit-5-products.jpg' ),
	'abdominal-pelvis-support-belt' => array( '09-postpartum-belt-1-main.jpg', '10-postpartum-belt-2-box.jpg', '11-postpartum-belt-3-shoot.jpg', '12-postpartum-belt-4-size-guide.jpg', '13-postpartum-belt-5-how-to-wear.jpg', '14-postpartum-belt-label-1-box-back.jpg', '15-postpartum-belt-label-2-box-side.jpg' ),
	'golden-brew-recovery-tea'      => array( '16-golden-brew-tea-1-main.jpg', '17-golden-brew-tea-2-shoot.jpg', '18-golden-brew-tea-3-shoot-two-tins.jpg', '19-golden-brew-tea-4-how-to-brew.jpg', '20-golden-brew-tea-label-1-front.jpg', '21-golden-brew-tea-label-2-back.jpg' ),
	'sitz-bath-salt'                => array( '22-sitz-bath-salt-1-main.jpg', '23-sitz-bath-salt-2-scene.jpg', '24-sitz-bath-salt-3-three-ways-to-use.jpg', '25-sitz-bath-salt-label-1-front.jpg', '26-sitz-bath-salt-label-2-details-and-directions.jpg' ),
	'epsom-bath-salt'               => array( '27-epsom-bath-salt-1-main.jpg', '28-epsom-bath-salt-2-shoot.jpg', '29-epsom-bath-salt-3-salt-and-petals.jpg', '30-epsom-bath-salt-4-pouring-out.jpg', '31-epsom-bath-salt-label-front.jpg' ),
	'cramp-relief-roll-on'          => array( '32-cramp-relief-roll-on-1-main.jpg', '33-cramp-relief-roll-on-2-shoot.jpg', '34-cramp-relief-roll-on-3-shoot-two-bottles.jpg', '35-cramp-relief-roll-on-4-how-to-use.jpg', '36-cramp-relief-roll-on-label-1-front.jpg', '37-cramp-relief-roll-on-label-2-back.jpg' ),
	'hand-facial-wipes'             => array( '38-hand-facial-wipes-1-main.jpg', '39-hand-facial-wipes-2-shoot.jpg', '40-hand-facial-wipes-3-shoot-front.jpg', '41-hand-facial-wipes-label-front.jpg' ),
	'heating-belt'                  => array( '60-heating-belt-1-main.jpg', '61-heating-belt-2-scene.jpg', '62-heating-belt-3-in-box.jpg' ),
);

// Kit pop-ups. Photo: in:<file>, kit:<file>, product:<slug>, or ''.
$boxes = array(
	'basic-maternity-kit'   => array(
		'image' => 'in:02-basic-maternity-kit-2-whats-inside.jpg',
		'meta'  => array(),
		'items' => array(
			array( 9.4, 72, 'Peri bottle, 500 ml', 'A squeeze bottle with an angled nozzle, for gentle cleaning with warm water after every bathroom visit.', 'in:55-peri-wash-bottle-1-main.jpg' ),
			array( 79, 72, 'Bikini razor', 'For easy grooming before and after delivery.', 'in:48-bikini-razor-1-main.jpg' ),
			array( 32.4, 25, 'Nua maternity pads', 'A pack of 8 extra long pads (400 mm) for postpartum bleeding.', 'kit:nua-pads.jpg' ),
			array( 66.4, 27.5, 'Nua disposable panties', 'A pack of 5 soft disposable panties. Wear, use and throw away, with no laundry.', 'kit:nua-panties.jpg' ),
			array( 64, 78, 'Cramp Relief Roll-On, 10 ml', 'A small roll-on of natural oils for cramps and an aching back.', 'kit:roll-on-10ml.jpg' ),
			array( 44, 75, 'Sanitization wipes', '10 wipes (15 × 20 cm) to freshen your hands and face wherever you are.', 'product:hand-facial-wipes' ),
			array( 23.8, 72, 'Toilet seat sanitiser spray, 100 ml', 'Spray it on the seat before you sit, for extra hygiene at home or away.', 'in:58-toilet-sanitizer-spray-1-main.jpg' ),
		),
	),
	'premium-maternity-kit' => array(
		'image' => 'in:07-premium-maternity-kit-4-top-view.jpg',
		'meta'  => array(
			'_gm_box_heading' => 'A look inside the box',
			'_gm_box_text'    => 'Point to an item, or tap it on your phone, to see what it is. All 12 products are listed under What’s inside.',
		),
		'items' => array(
			array( 37.5, 30, 'Nua disposable panties', 'A pack of 5 soft disposable panties. Wear, use and throw away, with no laundry.', 'kit:nua-panties.jpg' ),
			array( 74.4, 28.3, 'Nua maternity pads', 'A pack of 8 extra long pads (400 mm) for postpartum bleeding.', 'kit:nua-pads.jpg' ),
			array( 14.4, 41.7, 'Perineal hot and cold therapy pack', 'Chill it or warm it, then hold it in place to soothe soreness and swelling.', 'in:57-perineal-hot-cold-pack-1-main-label.jpg' ),
			array( 27.5, 66.7, 'Nua nursing pads', '18 soft, leak-proof pads to keep you dry while you feed.', 'kit:nua-nursing-pads.jpg' ),
			array( 66.9, 57.5, 'The Golden Brew herbal tea, 100 g', 'A caffeine-free postpartum herbal tea for recovery and calm.', 'product:golden-brew-recovery-tea' ),
			array( 43.1, 61.7, 'Toilet seat sanitiser spray, 100 ml', 'Spray it on the seat before you sit, for extra hygiene at home or away.', 'in:58-toilet-sanitizer-spray-1-main.jpg' ),
			array( 43.1, 75.8, 'Cramp Relief Roll-On, 40 ml', 'A roll-on of natural oils for cramps and an aching back.', 'product:cramp-relief-roll-on' ),
		),
	),
);

$undo     = array();
$imported = array();

/**
 * Import a file once and return its attachment id.
 */
$import = function ( $path, $parent, $title ) use ( &$imported, $dry ) {
	if ( isset( $imported[ $path ] ) ) {
		return $imported[ $path ];
	}
	if ( ! is_file( $path ) ) {
		WP_CLI::error( "Missing file $path" );
	}
	if ( $dry ) {
		return $imported[ $path ] = 'NEW:' . basename( $path );
	}
	$tmp = wp_tempnam( basename( $path ) );
	copy( $path, $tmp );
	$id = media_handle_sideload( array( 'name' => basename( $path ), 'tmp_name' => $tmp ), $parent, $title );
	if ( is_wp_error( $id ) ) {
		WP_CLI::error( $id->get_error_message() );
	}
	update_post_meta( $id, '_wp_attachment_image_alt', $title );
	return $imported[ $path ] = $id;
};

$pid = function ( $slug ) {
	$p = get_page_by_path( $slug, OBJECT, 'product' );
	if ( ! $p ) {
		WP_CLI::error( "No product $slug" );
	}
	return $p->ID;
};

foreach ( $galleries as $slug => $files ) {
	$id   = $pid( $slug );
	$name = get_the_title( $id );
	$undo[ $slug ] = array(
		'id'      => $id,
		'thumb'   => get_post_meta( $id, '_thumbnail_id', true ),
		'gallery' => get_post_meta( $id, '_product_image_gallery', true ),
	);
	$ids = array();
	foreach ( $files as $n => $f ) {
		$ids[] = $import( $in . $f, $id, $name . ' ' . ( $n + 1 ) );
	}
	WP_CLI::log( "$slug: main " . $undo[ $slug ]['thumb'] . ' -> ' . $ids[0] . '; gallery [' . $undo[ $slug ]['gallery'] . '] -> [' . implode( ',', array_slice( $ids, 1 ) ) . ']' );
	if ( ! $dry ) {
		update_post_meta( $id, '_thumbnail_id', $ids[0] );
		update_post_meta( $id, '_product_image_gallery', implode( ',', array_slice( $ids, 1 ) ) );
	}
}

foreach ( $boxes as $slug => $box ) {
	$id  = $pid( $slug );
	$src = function ( $ref ) use ( $in, $kit, $id, $import, $pid ) {
		if ( '' === $ref ) {
			return '';
		}
		list( $kind, $val ) = explode( ':', $ref, 2 );
		if ( 'product' === $kind ) {
			return $pid( $val );
		}
		$file = ( 'in' === $kind ? $in : $kit ) . $val;
		return $import( $file, $id, preg_replace( '/^\d+-|\.jpg$/', '', $val ) );
	};
	$undo[ $slug ]['box_image'] = get_post_meta( $id, '_gm_box_image', true );
	$undo[ $slug ]['box_items'] = get_post_meta( $id, '_gm_box_items', true );
	$lines = array();
	foreach ( $box['items'] as $it ) {
		$lines[] = implode( ' | ', array( $it[0], $it[1], $it[2], $it[3], $src( $it[4] ) ) );
	}
	$image = $src( $box['image'] );
	WP_CLI::log( "$slug box image $image\n  " . implode( "\n  ", $lines ) );
	if ( ! $dry ) {
		update_post_meta( $id, '_gm_box_image', $image );
		update_post_meta( $id, '_gm_box_items', implode( "\n", $lines ) );
		foreach ( $box['meta'] as $k => $v ) {
			$undo[ $slug ][ $k ] = get_post_meta( $id, $k, true );
			update_post_meta( $id, $k, $v );
		}
	}
}

if ( ! $dry ) {
	$file = getenv( 'HOME' ) . '/tgm-backups/photos-v2-undo-' . gmdate( 'Ymd-Hi' ) . '.json';
	file_put_contents( $file, wp_json_encode( $undo, JSON_PRETTY_PRINT ) );
	WP_CLI::success( "Done. Undo data: $file" );
} else {
	WP_CLI::success( 'Dry run only.' );
}
