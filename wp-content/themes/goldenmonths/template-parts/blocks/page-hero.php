<?php
/**
 * Inner page heading.
 *
 * @package goldenmonths
 * @var array $a
 */

defined( 'ABSPATH' ) || exit;

$has_img = ! empty( $a['image']['id'] ) || ! empty( $a['image']['url'] );
$h_class = 'medium' === $a['size'] ? 'h1p' : 'h1';
?>
<section class="sec sec-pagehero <?php echo esc_attr( gm_bg_class( $a['background'] ) ); ?>">
	<div class="wrap <?php echo $has_img ? 'split' : 'stack-20'; ?>">
		<div class="<?php echo $has_img ? 'split-text ' : ''; ?>stack-24">
			<?php
			if ( $a['breadcrumbs'] ) {
				echo gm_page_breadcrumbs(); // phpcs:ignore WordPress.Security.EscapeOutput
			}
			?>
			<?php if ( $a['eyebrow'] ) : ?><p class="eyebrow"><?php echo esc_html( $a['eyebrow'] ); ?></p><?php endif; ?>
			<h1 class="<?php echo esc_attr( $h_class ); ?>"><?php echo esc_html( $a['heading'] ); ?></h1>
			<?php if ( $a['text'] ) : ?><p class="lede"><?php echo esc_html( $a['text'] ); ?></p><?php endif; ?>
			<?php echo gm_buttons( $a ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<?php if ( $a['form'] ) : ?>
				<?php echo gm_whatsapp_form( array( 'button' => $a['form_button'], 'date' => $a['form_date'], 'class' => 'wa-card card', 'source' => 'hospital-bag' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<?php if ( gm_opt( 'whatsapp_list_note' ) ) : ?><span class="small"><?php echo esc_html( gm_opt( 'whatsapp_list_note' ) ); ?></span><?php endif; ?>
			<?php endif; ?>
		</div>
		<?php if ( $has_img ) : ?>
			<div class="split-media">
				<?php echo gm_img( $a['image'], 'gm-wide', array( 'class' => 'pagehero-img shape-' . $a['shape'] . ( 'whole' === ( $a['fit'] ?? 'fill' ) ? ' fit-whole' : '' ), 'loading' => 'eager' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</div>
		<?php endif; ?>
	</div>
</section>
