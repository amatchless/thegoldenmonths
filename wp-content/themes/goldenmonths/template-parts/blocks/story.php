<?php
/**
 * Story text with pull quote.
 *
 * @package goldenmonths
 * @var array $a
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="sec <?php echo esc_attr( gm_bg_class( $a['background'] ) ); ?>">
	<div class="wrap narrow stack-20">
		<?php if ( $a['heading'] ) : ?><h2 class="h2"><?php echo esc_html( $a['heading'] ); ?></h2><?php endif; ?>
		<div class="prose"><?php echo wp_kses_post( wpautop( gm_relative_links( $a['body'] ) ) ); ?></div>
		<?php if ( $a['quote'] ) : ?>
			<figure class="pull">
				<blockquote class="quote-lg"><?php echo esc_html( $a['quote'] ); ?></blockquote>
				<?php if ( $a['cite'] ) : ?><figcaption class="strong"><?php echo esc_html( $a['cite'] ); ?></figcaption><?php endif; ?>
			</figure>
		<?php endif; ?>
	</div>
</section>
