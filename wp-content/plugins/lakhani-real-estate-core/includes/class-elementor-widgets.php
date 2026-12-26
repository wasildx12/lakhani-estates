<?php
/**
 * Elementor Widget Category & Registration
 *
 * @package Lakhani_Real_Estate_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Lakhani_Elementor_Widgets {

	public static function init() {
		add_action( 'elementor/elements/categories_registered', array( __CLASS__, 'register_category' ) );
		add_action( 'elementor/widgets/register', array( __CLASS__, 'register_widgets' ) );
	}

	public static function register_category( $elements_manager ) {
		$elements_manager->add_category(
			'lakhani-estates',
			array(
				'title' => __( 'GM Lakhani Real Estate', 'lakhani-core' ),
				'icon'  => 'eicon-building',
			)
		);
	}

	public static function register_widgets( $widgets_manager ) {
		require_once LAKHANI_CORE_DIR . 'includes/widgets/class-widget-style-helper.php';

		$files = array(
			'widget-hero-showcase.php'         => 'Lakhani_Widget_Hero_Showcase',
			'widget-featured-development.php'  => 'Lakhani_Widget_Featured_Development',
			'widget-project-portfolio.php'     => 'Lakhani_Widget_Project_Portfolio',
			'widget-floor-plans.php'           => 'Lakhani_Widget_Floor_Plans',
			'widget-about-story.php'           => 'Lakhani_Widget_About_Story',
			'widget-why-choose-us.php'         => 'Lakhani_Widget_Why_Choose_Us',
			'widget-process-timeline.php'      => 'Lakhani_Widget_Process_Timeline',
			'widget-masonry-gallery.php'       => 'Lakhani_Widget_Masonry_Gallery',
			'widget-testimonials.php'          => 'Lakhani_Widget_Testimonials',
			'widget-cta-banner.php'            => 'Lakhani_Widget_CTA_Banner',
			'widget-inquiry-form.php'          => 'Lakhani_Widget_Inquiry_Form',
			'widget-header-nav.php'            => 'Lakhani_Widget_Header_Nav',
			'widget-footer.php'                => 'Lakhani_Widget_Footer',
			'widget-single-project-details.php'=> 'Lakhani_Widget_Single_Project_Details',
		);

		foreach ( $files as $file => $class ) {
			$path = LAKHANI_CORE_DIR . 'includes/widgets/' . $file;
			if ( file_exists( $path ) ) {
				require_once $path;
				if ( class_exists( $class ) ) {
					$widgets_manager->register( new $class() );
				}
			}
		}
	}
}
