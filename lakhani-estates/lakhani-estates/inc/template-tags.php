<?php
/**
 * Helper template tags for Lakhani Estates.
 *
 * @package Lakhani_Estates
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Display the site logo (GM Lakhani PNG logo on pure white header) or stylized wordmark.
 */
function lakhani_site_brand_html() {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	$logo_url = lakhani_asset_image_url( 'gm-lakhani-logo.png' );
	?>
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="lk-brand-mark" rel="home">
		<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ?: 'GM Lakhani Towers' ); ?>" class="lk-header-logo-img">
	</a>
	<?php
}

/**
 * Get a theme asset image URL cleanly.
 *
 * @param string $filename Filename inside assets/images/gm-lakhani/.
 * @return string
 */
function lakhani_asset_image_url( $filename ) {
	return trailingslashit( LAKHANI_THEME_URI ) . 'assets/images/gm-lakhani/' . ltrim( $filename, '/' );
}
