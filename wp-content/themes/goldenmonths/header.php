<?php
/**
 * Site header: announcement bar, logo, main menu, search, account, wishlist, bag.
 *
 * @package goldenmonths
 */

defined( 'ABSPATH' ) || exit;
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#FDF6F3">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'goldenmonths' ); ?></a>

<?php
$gm_announce = gm_opt( 'announcement' );
if ( $gm_announce ) :
	$gm_announce_url = gm_opt( 'announcement_url' );
	?>
	<div class="announce">
		<?php if ( $gm_announce_url ) : ?>
			<a href="<?php echo esc_url( gm_url( $gm_announce_url ) ); ?>"><?php echo esc_html( $gm_announce ); ?></a>
		<?php else : ?>
			<?php echo esc_html( $gm_announce ); ?>
		<?php endif; ?>
	</div>
<?php endif; ?>

<header class="site-header">
	<div class="wrap header-row">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<?php if ( has_custom_logo() ) : ?>
				<?php echo wp_get_attachment_image( get_theme_mod( 'custom_logo' ), 'medium', false, array( 'class' => 'brand-logo', 'alt' => get_bloginfo( 'name' ) ) ); ?>
			<?php else : ?>
				<?php echo gm_wordmark(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<?php if ( gm_opt( 'brand_tagline' ) ) : ?><span class="logo-tag"><?php echo esc_html( gm_opt( 'brand_tagline' ) ); ?></span><?php endif; ?>
			<?php endif; ?>
		</a>
		<nav class="mainnav" aria-label="<?php esc_attr_e( 'Main', 'goldenmonths' ); ?>">
			<?php
			if ( ! gm_menu_links( 'primary', 'navlink' ) && current_user_can( 'edit_theme_options' ) ) {
				gm_menu_fallback();
			}
			?>
		</nav>
		<div class="header-icons">
			<button type="button" class="icon-btn" data-open="search" aria-label="<?php esc_attr_e( 'Search', 'goldenmonths' ); ?>" aria-controls="gm-search" aria-expanded="false"><?php echo gm_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
			<?php if ( class_exists( 'WooCommerce' ) ) : ?>
				<a class="icon-btn hide-sm" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" aria-label="<?php echo esc_attr( is_user_logged_in() ? __( 'My account', 'goldenmonths' ) : __( 'Sign in', 'goldenmonths' ) ); ?>"><?php echo gm_icon( 'account' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
				<?php if ( gm_page_url( 'wishlist' ) ) : ?>
					<a class="icon-btn hide-sm wish-link" href="<?php echo esc_url( gm_page_url( 'wishlist' ) ); ?>" aria-label="<?php esc_attr_e( 'Wishlist', 'goldenmonths' ); ?>"><?php echo gm_icon( 'heart' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php $gm_wn = count( gm_wishlist_ids() ); ?><span class="bag-count wish-count" data-wish-count<?php echo $gm_wn ? '' : ' hidden'; ?>><?php echo (int) $gm_wn; ?></span></a>
				<?php endif; ?>
				<?php echo gm_bag_link(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<?php endif; ?>
			<button type="button" class="icon-btn menu-btn" data-open="menu" aria-label="<?php esc_attr_e( 'Menu', 'goldenmonths' ); ?>" aria-controls="gm-menu" aria-expanded="false"><?php echo gm_icon( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
		</div>
	</div>
	<div class="search-panel" id="gm-search" hidden>
		<form class="wrap search-row" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="screen-reader-text" for="gm-s"><?php esc_html_e( 'Search', 'goldenmonths' ); ?></label>
			<input class="input" id="gm-s" type="search" name="s" placeholder="<?php esc_attr_e( 'Search products and guides', 'goldenmonths' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>">
			<button class="btn" type="submit"><?php esc_html_e( 'Search', 'goldenmonths' ); ?></button>
		</form>
	</div>
</header>

<div class="drawer" id="gm-menu" hidden>
	<div class="drawer-panel" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Menu', 'goldenmonths' ); ?>">
		<div class="drawer-head">
			<?php echo gm_wordmark( 'wm-sm' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<button type="button" class="icon-btn" data-close aria-label="<?php esc_attr_e( 'Close menu', 'goldenmonths' ); ?>"><?php echo gm_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
		</div>
		<nav class="drawer-nav" aria-label="<?php esc_attr_e( 'Main', 'goldenmonths' ); ?>">
			<?php gm_menu_links( 'primary', 'drawer-link' ); ?>
			<?php if ( class_exists( 'WooCommerce' ) ) : ?>
				<a class="drawer-link" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php echo esc_html( is_user_logged_in() ? __( 'My account', 'goldenmonths' ) : __( 'Sign in', 'goldenmonths' ) ); ?></a>
				<?php if ( gm_page_url( 'wishlist' ) ) : ?><a class="drawer-link" href="<?php echo esc_url( gm_page_url( 'wishlist' ) ); ?>"><?php esc_html_e( 'Wishlist', 'goldenmonths' ); ?></a><?php endif; ?>
			<?php endif; ?>
		</nav>
		<?php if ( gm_whatsapp_url() ) : ?>
			<a class="btn" href="<?php echo esc_url( gm_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php echo gm_icon( 'chat', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php esc_html_e( 'Chat on WhatsApp', 'goldenmonths' ); ?></a>
		<?php endif; ?>
	</div>
</div>

<main id="main" class="site-main">
