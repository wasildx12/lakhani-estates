<?php
/**
 * Theme Header Template
 *
 * Bright, professional architectural header with optional top utility strip,
 * dedicated page navigation links, search overlay, mobile drawer, and Contact CTA.
 *
 * @package Lakhani_Estates
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#lk-main-content"><?php esc_html_e( 'Skip to content', 'lakhani-estates' ); ?></a>

<?php if ( ! lakhani_render_elementor_location( 'header' ) ) : ?>
<header id="lk-site-header" class="lk-header" data-sticky="true">
	<?php if ( get_theme_mod( 'lakhani_header_show_topbar', true ) ) : ?>
	<div class="lk-topbar">
		<div class="lk-container lk-topbar-inner">
			<div class="lk-topbar-left">
				<span class="lk-topbar-badge"><?php esc_html_e( 'Flagship Project', 'lakhani-estates' ); ?></span>
				<span><?php esc_html_e( 'GM Lakhani Towers — Diamond Builders & Ali Lakhani Builders', 'lakhani-estates' ); ?></span>
			</div>
			<div class="lk-topbar-right">
				<span><?php echo esc_html( get_theme_mod( 'lakhani_contact_phone', '+92 (000) 000-0000' ) ); ?></span>
				<a href="<?php echo esc_url( home_url( '/projects/gm-lakhani-towers/' ) ); ?>"><?php esc_html_e( 'Booking Floor Plans', 'lakhani-estates' ); ?></a>
			</div>
		</div>
	</div>
	<?php endif; ?>

	<div class="lk-header-main">
		<div class="lk-container lk-header-inner">
			<div class="lk-header-left">
				<?php lakhani_site_brand_html(); ?>
			</div>

			<nav class="lk-nav-desktop" aria-label="<?php esc_attr_e( 'Primary Navigation', 'lakhani-estates' ); ?>">
				<?php
				if ( has_nav_menu( 'primary' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'menu_class'     => 'lk-nav-list',
							'container'      => false,
							'depth'          => 2,
						)
					);
				} else {
					?>
					<ul class="lk-nav-list">
						<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'lakhani-estates' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/projects/' ) ); ?>"><?php esc_html_e( 'Projects', 'lakhani-estates' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/residential/' ) ); ?>"><?php esc_html_e( 'Residential', 'lakhani-estates' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/commercial/' ) ); ?>"><?php esc_html_e( 'Commercial', 'lakhani-estates' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>"><?php esc_html_e( 'About Us', 'lakhani-estates' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/locations/' ) ); ?>"><?php esc_html_e( 'Locations', 'lakhani-estates' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact', 'lakhani-estates' ); ?></a></li>
					</ul>
					<?php
				}
				?>
			</nav>

			<div class="lk-header-actions">
				<?php if ( get_theme_mod( 'lakhani_header_show_search', true ) ) : ?>
				<button type="button" class="lk-icon-btn lk-search-trigger" aria-label="<?php esc_attr_e( 'Open Search', 'lakhani-estates' ); ?>" aria-expanded="false">
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
				</button>
				<?php endif; ?>

				<a href="<?php echo esc_url( get_theme_mod( 'lakhani_header_cta_url', home_url( '/contact/' ) ) ); ?>" class="lk-btn lk-btn-primary lk-header-cta">
					<?php echo esc_html( get_theme_mod( 'lakhani_header_cta_text', __( 'Enquire Now', 'lakhani-estates' ) ) ); ?> &rarr;
				</a>

				<button type="button" class="lk-mobile-toggle" aria-label="<?php esc_attr_e( 'Toggle Menu', 'lakhani-estates' ); ?>" aria-expanded="false" aria-controls="lk-mobile-drawer">
					<span></span><span></span><span></span>
				</button>
			</div>
		</div>
	</div>

	<div id="lk-search-overlay" class="lk-search-overlay" hidden>
		<div class="lk-container lk-search-overlay-inner">
			<?php get_search_form(); ?>
			<button type="button" class="lk-search-close" aria-label="<?php esc_attr_e( 'Close Search', 'lakhani-estates' ); ?>">&times;</button>
		</div>
	</div>

	<div id="lk-mobile-drawer" class="lk-mobile-drawer" hidden>
		<nav aria-label="<?php esc_attr_e( 'Mobile Navigation', 'lakhani-estates' ); ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'menu_class'     => 'lk-mobile-nav-list',
						'container'      => false,
					)
				);
			} else {
				?>
				<ul class="lk-mobile-nav-list">
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'lakhani-estates' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/projects/' ) ); ?>"><?php esc_html_e( 'Projects', 'lakhani-estates' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/residential/' ) ); ?>"><?php esc_html_e( 'Residential', 'lakhani-estates' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/commercial/' ) ); ?>"><?php esc_html_e( 'Commercial', 'lakhani-estates' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>"><?php esc_html_e( 'About Us', 'lakhani-estates' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/locations/' ) ); ?>"><?php esc_html_e( 'Locations', 'lakhani-estates' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact', 'lakhani-estates' ); ?></a></li>
				</ul>
				<?php
			}
			?>
			<a href="<?php echo esc_url( get_theme_mod( 'lakhani_header_cta_url', home_url( '/contact/' ) ) ); ?>" class="lk-btn lk-btn-primary lk-mobile-cta">
				<?php echo esc_html( get_theme_mod( 'lakhani_header_cta_text', __( 'Enquire Now', 'lakhani-estates' ) ) ); ?> &rarr;
			</a>
		</nav>
	</div>
</header>
<?php endif; ?>

<main id="lk-main-content" class="lk-site-main">
