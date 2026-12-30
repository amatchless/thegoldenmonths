<?php
/**
 * Reviews.
 *
 * @package goldenmonths
 * @var array $a
 */

defined( 'ABSPATH' ) || exit;

$count   = max( 1, (int) $a['count'] );
$reviews = array();
if ( 'auto' === $a['source'] && class_exists( 'WooCommerce' ) ) {
	$comments = get_comments(
		array(
			'post_type'  => 'product',
			'status'     => 'approve',
			'type'       => 'review',
			'number'     => $count,
			'meta_query' => array( array( 'key' => 'rating', 'value' => 4, 'compare' => '>=', 'type' => 'NUMERIC' ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	foreach ( $comments as $c ) {
		$reviews[] = array(
			'rating'   => (int) get_comment_meta( $c->comment_ID, 'rating', true ),
			'text'     => $c->comment_content,
			'name'     => $c->comment_author,
			'product'  => get_the_title( $c->comment_post_ID ),
			'verified' => (bool) get_comment_meta( $c->comment_ID, 'verified', true ),
			'url'      => get_permalink( $c->comment_post_ID ),
			'photo'    => function_exists( 'gm_review_photo' ) ? gm_review_photo( $c->comment_ID ) : '',
		);
	}
}
if ( ! $reviews ) {
	$reviews = array_slice( $a['items'], 0, $count );
}
if ( ! $reviews ) {
	return;
}
?>
<section class="sec <?php echo esc_attr( gm_bg_class( $a['background'] ) ); ?>">
	<div class="wrap stack-28">
		<?php echo gm_section_head( $a ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<div class="review-grid">
			<?php foreach ( $reviews as $r ) : ?>
				<figure class="review-card<?php echo empty( $r['photo'] ) ? '' : ' has-photo'; ?>">
					<?php if ( ! empty( $r['photo'] ) ) : ?><div class="review-media"><?php echo $r['photo']; // phpcs:ignore WordPress.Security.EscapeOutput ?></div><?php endif; ?>
					<div class="review-body">
						<?php echo gm_stars( (int) $r['rating'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<blockquote><?php echo esc_html( $r['text'] ); ?></blockquote>
						<figcaption class="small">
							<?php echo esc_html( implode( ' · ', array_filter( array( $r['name'], ( isset( $r['verified'] ) && $r['verified'] ) ? __( 'Verified buyer', 'goldenmonths' ) : '' ) ) ) ); ?>
							<?php if ( ! empty( $r['product'] ) ) : ?>
								<br><?php if ( ! empty( $r['url'] ) ) : ?><a class="link" href="<?php echo esc_url( $r['url'] ); ?>"><?php echo esc_html( $r['product'] ); ?></a><?php else : ?><?php echo esc_html( $r['product'] ); ?><?php endif; ?>
							<?php endif; ?>
						</figcaption>
					</div>
				</figure>
			<?php endforeach; ?>
		</div>
	</div>
</section>
