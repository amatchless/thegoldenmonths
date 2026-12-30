<?php
/**
 * Banner strip.
 *
 * @package goldenmonths
 * @var array $a
 */

defined( 'ABSPATH' ) || exit;

$url = $a['whatsapp'] ? gm_whatsapp_url() : gm_url( $a['btn_url'] );
?>
<section class="sec sec-banner">
	<div class="wrap">
		<div class="banner banner-<?php echo esc_attr( $a['style'] ); ?>">
			<div class="stack-8 head-narrow">
				<h2 class="h3"><?php echo esc_html( $a['heading'] ); ?></h2>
				<?php if ( $a['text'] ) : ?><p class="body"><?php echo esc_html( $a['text'] ); ?></p><?php endif; ?>
			</div>
			<?php if ( $a['btn_label'] && $url ) : ?>
				<a class="<?php echo 'blush' === $a['style'] || 'dark' === $a['style'] ? 'btn' : 'btn2'; ?>" href="<?php echo esc_url( $url ); ?>"<?php echo $a['whatsapp'] ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo $a['whatsapp'] ? gm_icon( 'chat', 18 ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( $a['btn_label'] ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</section>
