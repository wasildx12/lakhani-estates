<?php
/**
 * Lakhani Estates Theme Functions and Definitions
 *
 * @package Lakhani_Estates
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'LAKHANI_THEME_VERSION', '1.0.0' );
define( 'LAKHANI_THEME_DIR', get_template_directory() );
define( 'LAKHANI_THEME_URI', get_template_directory_uri() );

/**
 * Set up theme defaults and register support for WordPress & Elementor features.
 */
function lakhani_estates_setup() {
	load_theme_textdomain( 'lakhani-estates', LAKHANI_THEME_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 360,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor-style.css' );

	// Architectural & Portfolio Image Sizes
	add_image_size( 'lakhani-hero', 1920, 1080, true );
	add_image_size( 'lakhani-card', 960, 680, true );
	add_image_size( 'lakhani-portrait', 840, 1050, true );
	add_image_size( 'lakhani-plan', 1400, 1000, false );

	// Navigation Menus
	register_nav_menus(
		array(
			'primary'            => esc_html__( 'Primary Header Navigation', 'lakhani-estates' ),
			'footer_quick'       => esc_html__( 'Footer Quick Links', 'lakhani-estates' ),
			'footer_residential' => esc_html__( 'Footer Residential Links', 'lakhani-estates' ),
			'footer_commercial'  => esc_html__( 'Footer Commercial Links', 'lakhani-estates' ),
		)
	);
}
add_action( 'after_setup_theme', 'lakhani_estates_setup' );

/**
 * Set content width for WordPress and Elementor embeds.
 */
function lakhani_estates_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'lakhani_estates_content_width', 1240 );
}
add_action( 'after_setup_theme', 'lakhani_estates_content_width', 0 );

/**
 * Enqueue Google Fonts, Stylesheets, and Interactive Scripts.
 */
function lakhani_estates_scripts() {
	// Premium Editorial & Architectural Typography
	wp_enqueue_style(
		'lakhani-google-fonts',
		'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,400;1,600&family=DM+Sans:wght@400;500;600;700&family=DM+Serif+Display:ital@0;1&family=Inter:wght@300;400;500;600;700&family=Manrope:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,400..700;1,400..600&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'lakhani-main-style',
		LAKHANI_THEME_URI . '/assets/css/main.css',
		array( 'lakhani-google-fonts' ),
		LAKHANI_THEME_VERSION
	);

	// Dynamic CSS Variables from Customizer + Elementor Active Kit Sync (GM Lakhani Logo Color Combo)
	$primary_ink    = sanitize_hex_color( get_theme_mod( 'lakhani_color_ink', '#002060' ) );
	$surface_soft   = sanitize_hex_color( get_theme_mod( 'lakhani_color_surface_soft', '#F7F8FB' ) );
	$charcoal       = sanitize_hex_color( get_theme_mod( 'lakhani_color_charcoal', '#2B3038' ) );
	$canvas_white   = sanitize_hex_color( get_theme_mod( 'lakhani_color_canvas', '#FFFFFF' ) );
	$accent_maroon  = sanitize_hex_color( get_theme_mod( 'lakhani_color_accent', '#600040' ) );
	$surface_alt    = sanitize_hex_color( get_theme_mod( 'lakhani_color_surface_alt', '#FAF6F8' ) );
	$font_display   = sanitize_text_field( get_theme_mod( 'lakhani_font_display', 'DM Serif Display' ) );
	$font_body      = sanitize_text_field( get_theme_mod( 'lakhani_font_body', 'Inter' ) );

	// Allow Elementor Site Settings Global Colors / Fonts to override smoothly if customized
	$kit_id = absint( get_option( 'elementor_active_kit', 0 ) );
	if ( $kit_id ) {
		$kit_settings = get_post_meta( $kit_id, '_elementor_page_settings', true );
		if ( is_array( $kit_settings ) ) {
			foreach ( array_merge( $kit_settings['system_colors'] ?? array(), $kit_settings['custom_colors'] ?? array() ) as $kc ) {
				if ( empty( $kc['_id'] ) || empty( $kc['color'] ) ) {
					continue;
				}
				$hex = sanitize_hex_color( $kc['color'] );
				if ( ! $hex ) {
					continue;
				}
				if ( 'primary' === $kc['_id'] ) {
					$primary_ink = $hex;
				} elseif ( 'secondary' === $kc['_id'] ) {
					$charcoal = $hex;
				} elseif ( 'accent' === $kc['_id'] ) {
					$accent_maroon = $hex;
				} elseif ( 'lk_canvas' === $kc['_id'] || 'lk_warm_white' === $kc['_id'] ) {
					$canvas_white = $hex;
				} elseif ( 'lk_surface_alt' === $kc['_id'] || 'lk_light_grey' === $kc['_id'] ) {
					$surface_alt = $hex;
				} elseif ( 'lk_surface_soft' === $kc['_id'] ) {
					$surface_soft = $hex;
				}
			}
			foreach ( ( $kit_settings['system_typography'] ?? array() ) as $kt ) {
				if ( ! empty( $kt['_id'] ) && ! empty( $kt['typography_font_family'] ) ) {
					if ( 'primary' === $kt['_id'] ) {
						$font_display = sanitize_text_field( $kt['typography_font_family'] );
					} elseif ( 'text' === $kt['_id'] ) {
						$font_body = sanitize_text_field( $kt['typography_font_family'] );
					}
				}
			}
		}
	}

	$inline_css = ":root{
		--lk-ink: {$primary_ink};
		--lk-surface-soft: {$surface_soft};
		--lk-charcoal: {$charcoal};
		--lk-canvas: {$canvas_white};
		--lk-accent: {$accent_maroon};
		--lk-surface-alt: {$surface_alt};
		--lk-font-display: \"{$font_display}\", Georgia, serif;
		--lk-font-sans: \"{$font_body}\", -apple-system, BlinkMacSystemFont, \"Segoe UI\", Roboto, sans-serif;
	}";
	wp_add_inline_style( 'lakhani-main-style', $inline_css );

	wp_enqueue_script(
		'lakhani-main-js',
		LAKHANI_THEME_URI . '/assets/js/main.js',
		array(),
		LAKHANI_THEME_VERSION,
		true
	);

	wp_localize_script(
		'lakhani-main-js',
		'lakhaniConfig',
		array(
			'ajaxUrl'      => admin_url( 'admin-ajax.php' ),
			'inquiryNonce' => wp_create_nonce( 'lakhani_inquiry_nonce' ),
			'homeUrl'      => esc_url( home_url( '/' ) ),
			'i18n'         => array(
				'sending' => esc_html__( 'Sending Inquiry...', 'lakhani-estates' ),
				'error'   => esc_html__( 'Please verify all required fields and try again.', 'lakhani-estates' ),
			),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'lakhani_estates_scripts' );

/**
 * Add body classes for transparent hero header & Elementor page states.
 */
function lakhani_estates_body_classes( $classes ) {
	if ( is_front_page() || is_singular( 'lakhani_project' ) ) {
		$classes[] = 'lk-transparent-header-page';
	}
	if ( defined( 'ELEMENTOR_VERSION' ) ) {
		$classes[] = 'lk-elementor-active';
	}
	return $classes;
}
add_filter( 'body_class', 'lakhani_estates_body_classes' );

/**
 * Load Theme Includes.
 */
require_once LAKHANI_THEME_DIR . '/inc/elementor-support.php';
require_once LAKHANI_THEME_DIR . '/inc/customizer.php';
require_once LAKHANI_THEME_DIR . '/inc/template-tags.php';

/**
 * Admin notice if Elementor or Lakhani Real Estate Core is not yet active.
 */
function lakhani_estates_admin_notices() {
	if ( ! current_user_can( 'install_plugins' ) ) {
		return;
	}
	$missing = array();
	if ( ! did_action( 'elementor/loaded' ) ) {
		$missing[] = '<strong>Elementor</strong> (Free Page Builder — required for visual drag-and-drop editing)';
	}
	if ( ! defined( 'LAKHANI_CORE_VERSION' ) ) {
		$missing[] = '<strong>Lakhani Real Estate Core</strong> (Included companion plugin for Projects CPT, Elementor widgets, Forms & One-Click Demo Setup)';
	}

	if ( ! empty( $missing ) ) {
		echo '<div class="notice notice-warning is-dismissible"><p>';
		echo esc_html__( 'Lakhani Estates Theme Setup: Please install and activate: ', 'lakhani-estates' );
		echo wp_kses_post( implode( ' &bull; ', $missing ) );
		echo '</p></div>';
	}
}
add_action( 'admin_notices', 'lakhani_estates_admin_notices' );
