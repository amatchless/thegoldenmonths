<?php
/**
 * Template Name: Policy page
 *
 * Shipping, returns, privacy, terms: heading, policy menu on the side, text.
 *
 * @package goldenmonths
 */

defined( 'ABSPATH' ) || exit;

get_header();
while ( have_posts() ) :
	the_post();
	?>
	<section class="sec">
		<div class="wrap stack-40">
			<div class="stack-16">
				<?php
				$gm_help = get_page_by_path( 'help' );
				$gm_trail = array( array( __( 'Home', 'goldenmonths' ), home_url( '/' ) ) );
				if ( $gm_help ) {
					$gm_trail[] = array( get_the_title( $gm_help ), get_permalink( $gm_help ) );
				}
				$gm_trail[] = array( get_the_title(), '' );
				echo gm_breadcrumbs( $gm_trail ); // phpcs:ignore WordPress.Security.EscapeOutput
				?>
				<h1 class="h1p"><?php the_title(); ?></h1>
				<span class="small">
					<?php
					/* translators: %s: date */
					printf( esc_html__( 'Last updated %s', 'goldenmonths' ), esc_html( get_the_modified_date() ) );
					?>
				</span>
			</div>
			<div class="with-side">
				<nav class="side subnav" aria-label="<?php esc_attr_e( 'Policies', 'goldenmonths' ); ?>">
					<div class="subnav-row"><?php gm_menu_links( 'policies', 'subnav-link' ); ?></div>
				</nav>
				<div class="main prose policy"><?php the_content(); ?></div>
			</div>
		</div>
	</section>
	<?php
endwhile;
get_footer();
