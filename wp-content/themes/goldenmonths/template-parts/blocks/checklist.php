<?php
/**
 * Tick-off checklist. Ticks are remembered in the visitor's browser.
 *
 * @package goldenmonths
 * @var array $a
 */

defined( 'ABSPATH' ) || exit;

$pdf    = $a['pdf'] ? $a['pdf'] : gm_opt( 'checklist_pdf' );
$groups = $a['groups'];
$first  = array_shift( $groups );
$render = function ( $g, $gi ) {
	$out = '<section class="card check-card"><h2 class="h3">' . esc_html( $g['title'] ) . '</h2><ul class="check-list">';
	foreach ( gm_lines( $g['items'] ) as $li => $line ) {
		list( $label, $tag ) = gm_pair( $line );
		$key                 = sanitize_title( $g['title'] . '-' . $label );
		$out                .= '<li><label class="check"><input type="checkbox" data-check="' . esc_attr( $key ) . '"><span>' . esc_html( $label ) . '</span>' . ( $tag ? '<span class="tag">' . esc_html( $tag ) . '</span>' : '' ) . '</label></li>';
	}
	return $out . '</ul></section>';
};
?>
<section class="sec <?php echo esc_attr( gm_bg_class( $a['background'] ) ); ?>">
	<div class="wrap stack-28" data-checklist>
		<div class="head-row">
			<h2 class="h2"><?php echo esc_html( $a['heading'] ); ?></h2>
			<?php if ( $a['pdf_label'] && $pdf ) : ?><a class="btn2" href="<?php echo esc_url( gm_url( $pdf ) ); ?>" download><?php echo gm_icon( 'download', 18 ) . esc_html( $a['pdf_label'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a><?php endif; ?>
		</div>
		<div class="check-grid">
			<?php
			if ( $first ) {
				echo $render( $first, 0 ); // phpcs:ignore WordPress.Security.EscapeOutput
			}
			if ( $groups ) {
				echo '<div class="stack-20">';
				foreach ( $groups as $gi => $g ) {
					echo $render( $g, $gi + 1 ); // phpcs:ignore WordPress.Security.EscapeOutput
				}
				echo '</div>';
			}
			?>
		</div>
		<?php if ( $a['note'] ) : ?><span class="small"><?php echo esc_html( $a['note'] ); ?></span><?php endif; ?>
	</div>
</section>
