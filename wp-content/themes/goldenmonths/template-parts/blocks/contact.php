<?php
/**
 * Contact us: ways to reach us beside a message form. Phone, WhatsApp, email,
 * hours and address come from Customize > The Golden Months > Contact details.
 *
 * @package goldenmonths
 * @var array $a
 */

defined( 'ABSPATH' ) || exit;

$wa = gm_whatsapp_url();
?>
<section class="sec sec-pagehero">
	<div class="wrap stack-40">
		<div class="stack-16 head-narrow">
			<?php if ( $a['eyebrow'] ) : ?><p class="eyebrow"><?php echo esc_html( $a['eyebrow'] ); ?></p><?php endif; ?>
			<h1 class="h1p"><?php echo esc_html( $a['heading'] ); ?></h1>
			<?php if ( $a['text'] ) : ?><p class="lede"><?php echo esc_html( $a['text'] ); ?></p><?php endif; ?>
		</div>
		<div class="contact-grid">
			<div class="panel panel-dark stack-16">
				<span class="h3"><?php echo esc_html( $a['contact_title'] ); ?></span>
				<?php if ( $wa ) : ?><a class="btn" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener"><?php echo gm_icon( 'chat', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( sprintf( /* translators: %s: number */ __( 'WhatsApp %s', 'goldenmonths' ), gm_opt( 'whatsapp' ) ) ); ?></a><?php endif; ?>
				<ul class="contact-list">
					<?php if ( gm_opt( 'phone' ) ) : ?><li><?php echo gm_icon( 'phone', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', gm_opt( 'phone' ) ) ); ?>"><?php echo esc_html( sprintf( /* translators: %s: number */ __( 'Call %s', 'goldenmonths' ), gm_opt( 'phone' ) ) ); ?></a></li><?php endif; ?>
					<?php if ( gm_opt( 'email' ) ) : ?><li><?php echo gm_icon( 'chat', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><a href="mailto:<?php echo esc_attr( antispambot( gm_opt( 'email' ) ) ); ?>"><?php echo esc_html( antispambot( gm_opt( 'email' ) ) ); ?></a></li><?php endif; ?>
					<?php if ( gm_opt( 'hours' ) ) : ?><li><?php echo gm_icon( 'clock', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( gm_opt( 'hours' ) ); ?></span></li><?php endif; ?>
					<?php if ( gm_opt( 'address' ) ) : ?><li><?php echo gm_icon( 'pin', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( gm_opt( 'address' ) ); ?></span></li><?php endif; ?>
				</ul>
				<?php if ( $a['note'] ) : ?><p class="small contact-note"><?php echo esc_html( $a['note'] ); ?></p><?php endif; ?>
			</div>
			<form class="card stack-16" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-gm-form>
				<h2 class="h3"><?php echo esc_html( $a['form_title'] ); ?></h2>
				<input type="hidden" name="action" value="gm_contact">
				<?php wp_nonce_field( 'gm_contact', 'gm_nonce' ); ?>
				<p class="hp" aria-hidden="true"><label>Leave empty<input type="text" name="website" tabindex="-1" autocomplete="off"></label></p>
				<label class="field"><?php esc_html_e( 'Name', 'goldenmonths' ); ?><input class="input" name="name" autocomplete="name" required></label>
				<label class="field"><?php esc_html_e( 'Phone or email', 'goldenmonths' ); ?><input class="input" name="contact" required></label>
				<label class="field"><?php esc_html_e( 'Order number (if you have one)', 'goldenmonths' ); ?><input class="input" name="order"></label>
				<label class="field"><?php esc_html_e( 'Message', 'goldenmonths' ); ?><textarea class="input" name="message" required></textarea></label>
				<button type="submit" class="btn"><?php esc_html_e( 'Send message', 'goldenmonths' ); ?></button>
				<p class="form-msg" role="status" aria-live="polite"></p>
				<?php if ( $a['form_note'] ) : ?><span class="small"><?php echo esc_html( $a['form_note'] ); ?></span><?php endif; ?>
			</form>
		</div>
	</div>
</section>
