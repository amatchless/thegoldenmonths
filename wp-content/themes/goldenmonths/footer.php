<?php
/**
 * Site footer.
 *
 * @package goldenmonths
 */

defined( 'ABSPATH' ) || exit;
?>
</main>

<footer class="site-footer">
	<div class="wrap stack-40">
		<div class="footer-grid">
			<div class="stack-12">
				<?php echo gm_wordmark( 'footer-brand' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<?php if ( gm_opt( 'footer_blurb' ) ) : ?><span><?php echo esc_html( gm_opt( 'footer_blurb' ) ); ?></span><?php endif; ?>
				<div class="social">
					<?php
					foreach ( array( 'instagram' => 'Instagram', 'facebook' => 'Facebook', 'youtube' => 'YouTube' ) as $gm_key => $gm_label ) {
						if ( gm_opt( $gm_key ) ) {
							echo '<a href="' . esc_url( gm_opt( $gm_key ) ) . '" target="_blank" rel="noopener">' . esc_html( $gm_label ) . '</a>';
						}
					}
					?>
				</div>
			</div>
			<?php foreach ( array( 'footer_shop' => 'footer_col_title_1', 'footer_help' => 'footer_col_title_2' ) as $gm_loc => $gm_title ) : ?>
				<div class="footer-col">
					<?php if ( gm_opt( $gm_title ) ) : ?><b><?php echo esc_html( gm_opt( $gm_title ) ); ?></b><?php endif; ?>
					<?php gm_menu_links( $gm_loc ); ?>
				</div>
			<?php endforeach; ?>
			<div class="footer-col">
				<?php if ( gm_opt( 'footer_contact_title' ) ) : ?><b><?php echo esc_html( gm_opt( 'footer_contact_title' ) ); ?></b><?php endif; ?>
				<?php if ( gm_opt( 'whatsapp' ) ) : ?><a href="<?php echo esc_url( gm_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php echo esc_html( sprintf( /* translators: %s: number */ __( 'WhatsApp %s', 'goldenmonths' ), gm_opt( 'whatsapp' ) ) ); ?></a><?php endif; ?>
				<?php if ( gm_opt( 'email' ) ) : ?><a href="mailto:<?php echo esc_attr( antispambot( gm_opt( 'email' ) ) ); ?>"><?php echo esc_html( antispambot( gm_opt( 'email' ) ) ); ?></a><?php endif; ?>
				<?php if ( gm_opt( 'hours' ) ) : ?><span><?php echo esc_html( gm_opt( 'hours' ) ); ?></span><?php endif; ?>
				<?php if ( gm_opt( 'address_short' ) ) : ?><span><?php echo esc_html( gm_opt( 'address_short' ) ); ?></span><?php endif; ?>
			</div>
		</div>
		<div class="footer-base">
			<span><?php echo esc_html( gm_opt( 'copyright' ) ); ?></span>
			<?php
			$gm_locations = get_nav_menu_locations();
			if ( ! empty( $gm_locations['policies'] ) ) {
				echo '<nav class="footer-policies" aria-label="' . esc_attr__( 'Policies', 'goldenmonths' ) . '">';
				gm_menu_links( 'policies' );
				echo '</nav>';
			}
			?>
			<?php if ( gm_opt( 'footer_legal' ) ) : ?><span><?php echo esc_html( gm_opt( 'footer_legal' ) ); ?></span><?php endif; ?>
		</div>
	</div>
</footer>

<dialog class="reel-dialog" id="gm-reel">
	<button type="button" class="icon-btn reel-close" data-close-reel aria-label="<?php esc_attr_e( 'Close video', 'goldenmonths' ); ?>"><?php echo gm_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
	<video controls playsinline preload="none"></video>
</dialog>
<div class="toast" role="status" aria-live="polite" hidden></div>

<?php wp_footer(); ?>
</body>
</html>
