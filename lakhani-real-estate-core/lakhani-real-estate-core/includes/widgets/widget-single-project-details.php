<?php
/**
 * Elementor Widget: Dynamic Single Project Detail Template Renderer
 *
 * Allows editing and placing the dynamic Single Project layout inside Elementor Theme Builder
 * or Free Elementor Single Project Library Templates.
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
		$this->start_controls_section( 'section_single', array( 'label' => __( 'Preview Project', 'lakhani-core' ) ) );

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

		$this->end_controls_section();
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
			lakhani_render_single_project_markup( $post_id );
		} else {
			echo '<div class="lk-container" style="padding:80px 20px;"><p>' . esc_html__( 'Publish a project under Projects → Add New to preview dynamic single project details.', 'lakhani-core' ) . '</p></div>';
		}
	}
}
