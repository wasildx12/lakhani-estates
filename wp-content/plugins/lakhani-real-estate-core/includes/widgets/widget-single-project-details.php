<?php
/**
 * Elementor Widget: Dynamic Single Project Detail Template Renderer
 *
 * Allows toggling sections, editing all headings/kickers, and customizing colors/typography
 * inside Elementor Theme Builder or Free Elementor Single Project Library Templates.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Lakhani_Widget_Single_Project_Details extends \Elementor\Widget_Base {

	public function get_name() { return 'lakhani_single_project_details'; }
	public function get_title() { return __( 'Single Project Full Layout', 'lakhani-core' ); }
	public function get_icon() { return 'eicon-single-post'; }
	public function get_categories() { return array( 'lakhani-estates' ); }

	protected function register_controls() {
		$this->start_controls_section( 'section_single', array( 'label' => __( 'Project Source & Visibility', 'lakhani-core' ) ) );

		$projects = get_posts( array( 'post_type' => 'lakhani_project', 'posts_per_page' => 20 ) );
		$opts = array( 0 => __( 'Current Project (Dynamic)', 'lakhani-core' ) );
		foreach ( $projects as $p ) {
			$opts[ $p->ID ] = $p->post_title;
		}
		$this->add_control(
			'preview_project_id',
			array(
				'label'       => __( 'Preview / Override Project', 'lakhani-core' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 0,
				'options'     => $opts,
				'description' => __( 'Leave on Current Project for dynamic Single Project templates.', 'lakhani-core' ),
			)
		);

		$toggles = array(
			'show_hero'        => __( 'Show Project Hero', 'lakhani-core' ),
			'show_overview'    => __( 'Show Overview & Highlights', 'lakhani-core' ),
			'show_specs'       => __( 'Show Specifications Grid', 'lakhani-core' ),
			'show_plans'       => __( 'Show Interactive Floor Plans', 'lakhani-core' ),
			'show_amenities'   => __( 'Show Amenities', 'lakhani-core' ),
			'show_gallery'     => __( 'Show Gallery', 'lakhani-core' ),
			'show_map_inquiry' => __( 'Show Map & Inquiry Form', 'lakhani-core' ),
			'show_related'     => __( 'Show Related Projects', 'lakhani-core' ),
		);
		foreach ( $toggles as $key => $label ) {
			$this->add_control( $key, array( 'label' => $label, 'type' => \Elementor\Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ) );
		}

		$this->end_controls_section();

		$this->start_controls_section( 'section_headings', array( 'label' => __( 'Section Headings & Kickers', 'lakhani-core' ) ) );
		$headings = array(
			'overview_kicker'   => array( 'Overview Kicker', 'PROJECT OVERVIEW' ),
			'highlights_kicker' => array( 'Highlights Kicker', 'ARCHITECTURAL HIGHLIGHTS' ),
			'specs_kicker'      => array( 'Specs Kicker', 'SPECIFICATIONS' ),
			'specs_heading'     => array( 'Specs Heading', 'Structural & Space Metrics' ),
			'plans_kicker'      => array( 'Floor Plans Kicker', 'BOOKING FLOOR PLANS' ),
			'plans_heading'     => array( 'Floor Plans Heading', 'Levels, Residences & Showrooms' ),
			'amenities_kicker'  => array( 'Amenities Kicker', 'LIFESTYLE & INFRASTRUCTURE' ),
			'amenities_heading' => array( 'Amenities Heading', 'Available Amenities' ),
			'gallery_kicker'    => array( 'Gallery Kicker', 'ARCHITECTURAL GALLERY' ),
			'gallery_heading'   => array( 'Gallery Heading', 'Exteriors, Interiors & Amenities' ),
			'map_kicker'        => array( 'Map Kicker', 'LOCATION & SITE ACCESS' ),
			'map_heading'       => array( 'Map Heading', 'Site Map & Inquiry' ),
			'form_heading'      => array( 'Inquiry Card Heading', 'Request Floor Plans & Availability' ),
			'related_kicker'    => array( 'Related Kicker', 'MORE DEVELOPMENTS' ),
			'related_heading'   => array( 'Related Heading', 'Related Projects' ),
		);
		foreach ( $headings as $k => $v ) {
			$this->add_control( $k, array( 'label' => $v[0], 'type' => \Elementor\Controls_Manager::TEXT, 'default' => $v[1] ) );
		}
		$this->end_controls_section();

		Lakhani_Widget_Style_Helper::add_section_style_controls(
			$this,
			array(
				'section' => '{{WRAPPER}} .lk-section',
				'card'    => '{{WRAPPER}} .lk-spec-box, {{WRAPPER}} .lk-contact-card, {{WRAPPER}} .lk-amenity-pill',
			)
		);
	}

	protected function render() {
		$s       = $this->get_settings_for_display();
		$post_id = absint( $s['preview_project_id'] );
		if ( ! $post_id ) {
			$post_id = get_the_ID();
		}
		if ( ! $post_id || 'lakhani_project' !== get_post_type( $post_id ) ) {
			$latest = get_posts( array( 'post_type' => 'lakhani_project', 'posts_per_page' => 1, 'fields' => 'ids' ) );
			if ( ! empty( $latest ) ) {
				$post_id = $latest[0];
			}
		}

		if ( $post_id && function_exists( 'lakhani_render_single_project_markup' ) ) {
			lakhani_render_single_project_markup(
				$post_id,
				array(
					'show_hero'         => ( 'yes' === $s['show_hero'] ),
					'show_overview'     => ( 'yes' === $s['show_overview'] ),
					'show_specs'        => ( 'yes' === $s['show_specs'] ),
					'show_plans'        => ( 'yes' === $s['show_plans'] ),
					'show_amenities'    => ( 'yes' === $s['show_amenities'] ),
					'show_gallery'      => ( 'yes' === $s['show_gallery'] ),
					'show_map_inquiry'  => ( 'yes' === $s['show_map_inquiry'] ),
					'show_related'      => ( 'yes' === $s['show_related'] ),
					'overview_kicker'   => $s['overview_kicker'],
					'highlights_kicker' => $s['highlights_kicker'],
					'specs_kicker'      => $s['specs_kicker'],
					'specs_heading'     => $s['specs_heading'],
					'plans_kicker'      => $s['plans_kicker'],
					'plans_heading'     => $s['plans_heading'],
					'amenities_kicker'  => $s['amenities_kicker'],
					'amenities_heading' => $s['amenities_heading'],
					'gallery_kicker'    => $s['gallery_kicker'],
					'gallery_heading'   => $s['gallery_heading'],
					'map_kicker'        => $s['map_kicker'],
					'map_heading'       => $s['map_heading'],
					'form_heading'      => $s['form_heading'],
					'related_kicker'    => $s['related_kicker'],
					'related_heading'   => $s['related_heading'],
				)
			);
		} else {
			echo '<div class="lk-container" style="padding:80px 20px;"><p>' . esc_html__( 'Publish a project under Projects → Add New to preview dynamic single project details.', 'lakhani-core' ) . '</p></div>';
		}
	}
}
