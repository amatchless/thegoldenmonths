<?php
/**
 * Grouped questions with a contact panel.
 *
 * @package goldenmonths
 * @var array $a
 */

defined( 'ABSPATH' ) || exit;

$wa = gm_whatsapp_url();
?>
<section class="sec sec-tight">
	<div class="wrap with-side">
		<div class="main stack-48">
			<?php foreach ( $a['groups'] as $g ) : ?>
				<section class="stack-12">
					<h2 class="h3"><?php echo esc_html( $g['title'] ); ?></h2>
					<?php echo gm_faq_list( $g['faqs'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</section>
			<?php endforeach; ?>
		</div>
		<aside id="contact" class="side stack-20">
			<div class="panel panel-dark stack-16">
				<span class="h3"><?php echo esc_html( $a['contact_title'] ); ?></span>
				<?php if ( $wa ) : ?><a class="btn" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener"><?php echo gm_icon( 'chat', 18 ); ?><?php echo esc_html( sprintf( /* translators: %s: number */ __( 'WhatsApp %s', 'goldenmonths' ), gm_opt( 'whatsapp' ) ) ); ?></a><?php endif; ?>
				<ul class="contact-list">
					<?php if ( gm_opt( 'phone' ) ) : ?><li><?php echo gm_icon( 'phone', 18 ); ?><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', gm_opt( 'phone' ) ) ); ?>"><?php echo esc_html( sprintf( /* translators: %s: number */ __( 'Call %s', 'goldenmonths' ), gm_opt( 'phone' ) ) ); ?></a></li><?php endif; ?>
					<?php if ( gm_opt( 'email' ) ) : ?><li><?php echo gm_icon( 'chat', 18 ); ?><a href="mailto:<?php echo esc_attr( antispambot( gm_opt( 'email' ) ) ); ?>"><?php echo esc_html( antispambot( gm_opt( 'email' ) ) ); ?></a></li><?php endif; ?>
					<?php if ( gm_opt( 'hours' ) ) : ?><li><?php echo gm_icon( 'clock', 18 ); ?><span><?php echo esc_html( gm_opt( 'hours' ) ); ?></span></li><?php endif; ?>
					<?php if ( gm_opt( 'address' ) ) : ?><li><?php echo gm_icon( 'pin', 18 ); ?><span><?php echo esc_html( gm_opt( 'address' ) ); ?></span></li><?php endif; ?>
				</ul>
			</div>
			<?php if ( $a['form'] ) : ?>
				<form class="card stack-16" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-gm-form>
					<h2 class="h3"><?php echo esc_html( $a['form_title'] ); ?></h2>
					<input type="hidden" name="action" value="gm_contact">
					<?php wp_nonce_field( 'gm_contact', 'gm_nonce' ); ?>
					<p class="hp" aria-hidden="true"><label>Leave empty<input type="text" name="website" tabindex="-1" autocomplete="off"></label></p>
					<label class="field"><?php esc_html_e( 'Name', 'goldenmonths' ); ?><input class="input" name="name" autocomplete="name" required></label>
					<label class="field"><?php esc_html_e( 'Phone or email', 'goldenmonths' ); ?><input class="input" name="contact" required></label>
					<label class="field"><?php esc_html_e( 'Order number (if you have one)', 'goldenmonths' ); ?><input class="input" name="order"></label>
					<label class="field"><?php esc_html_e( 'Message', 'goldenmonths' ); ?><textarea class="input" name="message" required></textarea></label>
					<button type="submit" class="btn2"><?php esc_html_e( 'Send message', 'goldenmonths' ); ?></button>
					<p class="form-msg" role="status" aria-live="polite"></p>
					<?php if ( $a['form_note'] ) : ?><span class="small"><?php echo esc_html( $a['form_note'] ); ?></span><?php endif; ?>
				</form>
			<?php endif; ?>
		</aside>
	</div>
</section>
