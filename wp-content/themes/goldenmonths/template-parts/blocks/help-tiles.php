<?php
/**
 * Help page heading with tiles.
 *
 * @package goldenmonths
 * @var array $a
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="sec sec-pagehero">
	<div class="wrap stack-32">
		<div class="stack-16 head-narrow">
			<h1 class="h1p"><?php echo esc_html( $a['heading'] ); ?></h1>
			<?php if ( $a['text'] ) : ?><p class="lede"><?php echo esc_html( $a['text'] ); ?></p><?php endif; ?>
		</div>
		<div class="help-tiles">
			<?php foreach ( $a['tiles'] as $t ) : ?>
				<a class="card tile" href="<?php echo esc_url( gm_url( $t['url'] ) ); ?>">
					<span class="tile-icon"><?php echo gm_icon( $t['icon'], 24 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
					<b><?php echo esc_html( $t['title'] ); ?></b>
					<?php if ( $t['text'] ) : ?><span class="small"><?php echo esc_html( $t['text'] ); ?></span><?php endif; ?>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
