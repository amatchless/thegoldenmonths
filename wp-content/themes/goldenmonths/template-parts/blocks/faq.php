<?php
/**
 * Questions.
 *
 * @package goldenmonths
 * @var array $a
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="sec <?php echo esc_attr( gm_bg_class( $a['background'] ) ); ?>">
	<div class="wrap split split-top">
		<?php echo gm_section_head( $a, 'h2', 'head split-text' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<div class="split-media"><?php echo gm_faq_list( $a['faqs'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
	</div>
</section>
