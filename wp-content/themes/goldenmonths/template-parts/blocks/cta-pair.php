<?php
/**
 * WhatsApp checklist sign-up + gift card.
 *
 * @package goldenmonths
 * @var array $a
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="sec">
	<div class="wrap cta-pair">
		<div class="panel panel-dark stack-16">
			<?php if ( $a['left_eyebrow'] ) : ?><p class="eyebrow"><?php echo esc_html( $a['left_eyebrow'] ); ?></p><?php endif; ?>
			<h2 class="h2"><?php echo esc_html( $a['left_heading'] ); ?></h2>
			<?php if ( $a['left_text'] ) : ?><p class="intro"><?php echo esc_html( $a['left_text'] ); ?></p><?php endif; ?>
			<?php echo gm_whatsapp_form( array( 'button' => $a['form_button'], 'label' => $a['form_label'], 'class' => 'wa-inline', 'source' => 'home' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</div>
		<?php if ( $a['right_show'] ) : ?>
			<div class="panel panel-outline stack-16">
				<?php if ( $a['right_eyebrow'] ) : ?><p class="eyebrow"><?php echo esc_html( $a['right_eyebrow'] ); ?></p><?php endif; ?>
				<h2 class="h2 h2-sm"><?php echo esc_html( $a['right_heading'] ); ?></h2>
				<?php if ( $a['right_text'] ) : ?><p class="intro"><?php echo esc_html( $a['right_text'] ); ?></p><?php endif; ?>
				<?php if ( $a['right_btn_label'] && $a['right_btn_url'] ) : ?><a class="btn2 self-start" href="<?php echo esc_url( gm_url( $a['right_btn_url'] ) ); ?>"><?php echo esc_html( $a['right_btn_label'] ); ?></a><?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
