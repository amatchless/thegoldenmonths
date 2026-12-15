<?php
/**
 * Guides (posts). "row" for a strip of cards, "archive" for the full Guides page.
 *
 * @package goldenmonths
 * @var array $a
 */

defined( 'ABSPATH' ) || exit;

if ( 'archive' === $a['mode'] ) :
	$topic   = isset( $_GET['topic'] ) ? sanitize_title( wp_unslash( $_GET['topic'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$paged   = max( 1, (int) ( $_GET['pg'] ?? 1 ) ); // phpcs:ignore WordPress.Security.NonceVerification
	$base    = get_permalink();
	$topics  = get_categories( array( 'hide_empty' => true, 'exclude' => array( (int) get_option( 'default_category' ) ) ) );
	$args    = array( 'post_type' => 'post', 'posts_per_page' => 13, 'paged' => $paged, 'ignore_sticky_posts' => false );
	if ( $topic ) {
		$args['category_name'] = $topic;
	} elseif ( $a['category'] ) {
		$args['cat'] = (int) $a['category'];
	}
	$q = new WP_Query( $args );
	?>
	<section class="sec sec-tight">
		<div class="wrap stack-24">
			<?php if ( $topics ) : ?>
				<nav class="pill-row" aria-label="<?php esc_attr_e( 'Guide topics', 'goldenmonths' ); ?>">
					<a class="pill<?php echo $topic ? '' : ' on'; ?>" href="<?php echo esc_url( $base ); ?>"<?php echo $topic ? '' : ' aria-current="true"'; ?>><?php esc_html_e( 'All guides', 'goldenmonths' ); ?></a>
					<?php foreach ( $topics as $t ) : ?>
						<a class="pill<?php echo $topic === $t->slug ? ' on' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'topic', $t->slug, $base ) ); ?>"<?php echo $topic === $t->slug ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $t->name ); ?></a>
					<?php endforeach; ?>
				</nav>
			<?php endif; ?>
			<?php
			if ( $q->have_posts() ) {
				$i = 0;
				echo '<div class="stack-48">';
				while ( $q->have_posts() ) :
					$q->the_post();
					if ( 0 === $i && 1 === $paged ) {
						echo gm_guide_card( get_post(), 'featured' ); // phpcs:ignore WordPress.Security.EscapeOutput
						echo '<div class="guide-grid guide-grid-3">';
					} else {
						if ( 0 === $i ) {
							echo '<div class="guide-grid guide-grid-3">';
						}
						echo gm_guide_card( get_post() ); // phpcs:ignore WordPress.Security.EscapeOutput
					}
					++$i;
				endwhile;
				echo '</div></div>';
				wp_reset_postdata();
				if ( $q->max_num_pages > 1 ) {
					echo '<nav class="pager" aria-label="' . esc_attr__( 'More guides', 'goldenmonths' ) . '">';
					if ( $paged > 1 ) {
						echo '<a class="btn2" href="' . esc_url( add_query_arg( array( 'pg' => $paged - 1, 'topic' => $topic ?: null ), $base ) ) . '">' . esc_html__( 'Newer guides', 'goldenmonths' ) . '</a>';
					}
					if ( $paged < $q->max_num_pages ) {
						echo '<a class="btn2" href="' . esc_url( add_query_arg( array( 'pg' => $paged + 1, 'topic' => $topic ?: null ), $base ) ) . '">' . esc_html__( 'Older guides', 'goldenmonths' ) . '</a>';
					}
					echo '</nav>';
				}
			} else {
				echo '<p class="body">' . esc_html__( 'No guides here yet.', 'goldenmonths' ) . '</p>';
			}
			?>
		</div>
	</section>
	<?php
	return;
endif;

$args = array( 'post_type' => 'post', 'posts_per_page' => max( 1, (int) $a['count'] ), 'ignore_sticky_posts' => true, 'no_found_rows' => true );
if ( $a['category'] ) {
	$args['cat'] = (int) $a['category'];
}
if ( is_singular( 'post' ) ) {
	$args['post__not_in'] = array( get_the_ID() );
}
$q = new WP_Query( $args );
if ( ! $q->have_posts() ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="wrap small">' . esc_html__( 'No guides yet. Add one under Guides > Add New.', 'goldenmonths' ) . '</p>';
	}
	return;
}
?>
<section class="sec <?php echo esc_attr( gm_bg_class( $a['background'] ) ); ?>">
	<div class="wrap stack-28">
		<?php echo gm_section_head_row( $a ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<div class="guide-grid">
			<?php
			while ( $q->have_posts() ) {
				$q->the_post();
				echo gm_guide_card( get_post() ); // phpcs:ignore WordPress.Security.EscapeOutput
			}
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>
