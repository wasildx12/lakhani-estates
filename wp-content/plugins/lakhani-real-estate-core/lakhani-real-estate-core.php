<?php
/**
 * Plugin Name: Lakhani Real Estate Core
 * Plugin URI: https://example.com/lakhani-estates
 * Description: Core architecture for Lakhani Estates: Projects CPT, Taxonomies, Floor Plans & Gallery Meta Boxes, Secure AJAX Inquiry Forms, 14 Custom Elementor Widgets, and One-Click GM Lakhani Towers Demo Setup.
 * Version: 1.0.0
 * Author: Lakhani Digital Architecture
 * Text Domain: lakhani-core
 * Requires at least: 6.2
 * Requires PHP: 7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'LAKHANI_CORE_VERSION', '1.0.0' );
define( 'LAKHANI_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'LAKHANI_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once LAKHANI_CORE_DIR . 'includes/class-project-cpt.php';
require_once LAKHANI_CORE_DIR . 'includes/class-project-metaboxes.php';
require_once LAKHANI_CORE_DIR . 'includes/class-inquiry-handler.php';
require_once LAKHANI_CORE_DIR . 'includes/render-helpers.php';
require_once LAKHANI_CORE_DIR . 'includes/class-elementor-widgets.php';
require_once LAKHANI_CORE_DIR . 'includes/class-demo-importer.php';

/**
 * Initialize plugin modules.
 */
function lakhani_core_init() {
	Lakhani_Project_CPT::init();
	Lakhani_Project_Metaboxes::init();
	Lakhani_Inquiry_Handler::init();
	Lakhani_Elementor_Widgets::init();
	Lakhani_Demo_Importer::init();
}
add_action( 'plugins_loaded', 'lakhani_core_init' );

/**
 * Enqueue admin scripts & styles for media uploaders and repeaters.
 */
function lakhani_core_admin_assets( $hook ) {
	global $post_type;
	if ( in_array( $hook, array( 'post.php', 'post-new.php' ), true ) && 'lakhani_project' === $post_type ) {
		wp_enqueue_media();
		wp_enqueue_style( 'lakhani-core-admin', LAKHANI_CORE_URL . 'assets/css/admin.css', array(), LAKHANI_CORE_VERSION );
		wp_enqueue_script( 'lakhani-core-admin', LAKHANI_CORE_URL . 'assets/js/admin.js', array( 'jquery' ), LAKHANI_CORE_VERSION, true );
	}
	if ( 'appearance_page_lakhani-demo-setup' === $hook || 'toplevel_page_lakhani-demo-setup' === $hook ) {
		wp_enqueue_style( 'lakhani-core-admin', LAKHANI_CORE_URL . 'assets/css/admin.css', array(), LAKHANI_CORE_VERSION );
	}
}
add_action( 'admin_enqueue_scripts', 'lakhani_core_admin_assets' );

/**
 * Activation hook: register CPTs/taxonomies and flush rewrite rules.
 */
function lakhani_core_activate() {
	Lakhani_Project_CPT::register_post_type_and_taxonomies();
	Lakhani_Project_CPT::seed_default_terms();
	Lakhani_Inquiry_Handler::register_inquiry_cpt();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'lakhani_core_activate' );

/**
 * Deactivation hook: flush rewrite rules.
 */
function lakhani_core_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'lakhani_core_deactivate' );
