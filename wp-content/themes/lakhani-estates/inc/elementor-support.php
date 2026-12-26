<?php
/**
 * Elementor & Elementor Pro Theme Builder Compatibility Layer
 *
 * Supports both:
 * 1) Elementor Pro Theme Builder locations (header, footer, single, archive).
 * 2) Free Elementor Library Templates assigned via Customizer (no Pro license required).
 *
 * @package Lakhani_Estates
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Elementor Pro Theme Builder Locations.
 *
 * @param \ElementorPro\Modules\ThemeBuilder\Classes\Locations_Manager $elementor_theme_manager Manager instance.
 */
function lakhani_register_elementor_locations( $elementor_theme_manager ) {
	$elementor_theme_manager->register_all_core_location();
}
add_action( 'elementor/theme/register_locations', 'lakhani_register_elementor_locations' );

/**
 * Render an Elementor Library template if assigned in Customizer (Free Elementor compatible),
 * or delegate to Elementor Pro Theme Builder if active and configured.
 *
 * @param string $location One of 'header', 'footer', 'single_project', 'archive_project'.
 * @return bool True if Elementor rendered the location, false to fall back to theme markup.
 */
function lakhani_render_elementor_location( $location ) {
	// 1. Check Elementor Pro Theme Builder first.
	if ( function_exists( 'elementor_theme_do_location' ) ) {
		$pro_location = $location;
		if ( 'single_project' === $location ) {
			$pro_location = 'single';
		} elseif ( 'archive_project' === $location ) {
			$pro_location = 'archive';
		}
		if ( elementor_theme_do_location( $pro_location ) ) {
			return true;
		}
	}

	// 2. Fallback to Free Elementor Library template selected in Customizer / One-Click Setup.
	if ( did_action( 'elementor/loaded' ) && class_exists( '\Elementor\Plugin' ) ) {
		$mod_map = array(
			'header'          => 'lakhani_elementor_header_id',
			'footer'          => 'lakhani_elementor_footer_id',
			'single_project'  => 'lakhani_elementor_single_project_id',
			'archive_project' => 'lakhani_elementor_archive_project_id',
		);

		if ( isset( $mod_map[ $location ] ) ) {
			$template_id = absint( get_theme_mod( $mod_map[ $location ], 0 ) );
			if ( $template_id && 'publish' === get_post_status( $template_id ) ) {
				echo \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $template_id, true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				return true;
			}
		}
	}

	return false;
}

/**
 * Helper to fetch published Elementor Library templates for Customizer dropdowns.
 *
 * @return array
 */
function lakhani_get_elementor_templates_choices() {
	$choices = array( 0 => esc_html__( '— Use Default Theme Layout —', 'lakhani-estates' ) );

	$templates = get_posts(
		array(
			'post_type'      => 'elementor_library',
			'post_status'    => 'publish',
			'posts_per_page' => 100,
			'orderby'        => 'title',
			'order'          => 'ASC',
		)
	);

	if ( ! empty( $templates ) ) {
		foreach ( $templates as $tpl ) {
			$choices[ $tpl->ID ] = $tpl->post_title . ' (#' . $tpl->ID . ')';
		}
	}

	return $choices;
}
