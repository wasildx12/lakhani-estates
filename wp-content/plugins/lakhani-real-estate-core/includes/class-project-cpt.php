<?php
/**
 * Projects Custom Post Type & Taxonomies
 *
 * @package Lakhani_Real_Estate_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Lakhani_Project_CPT {

	public static function init() {
		add_action( 'init', array( __CLASS__, 'register_post_type_and_taxonomies' ) );
		add_action( 'init', array( __CLASS__, 'enable_elementor_support' ), 20 );
		add_filter( 'manage_lakhani_project_posts_columns', array( __CLASS__, 'admin_columns' ) );
		add_action( 'manage_lakhani_project_posts_custom_column', array( __CLASS__, 'admin_column_content' ), 10, 2 );
	}

	public static function register_post_type_and_taxonomies() {
		$labels = array(
			'name'               => _x( 'Projects', 'post type general name', 'lakhani-core' ),
			'singular_name'      => _x( 'Project', 'post type singular name', 'lakhani-core' ),
			'menu_name'          => _x( 'Projects', 'admin menu', 'lakhani-core' ),
			'add_new'            => _x( 'Add New Project', 'project', 'lakhani-core' ),
			'add_new_item'       => __( 'Add New Project', 'lakhani-core' ),
			'edit_item'          => __( 'Edit Project', 'lakhani-core' ),
			'new_item'           => __( 'New Project', 'lakhani-core' ),
			'view_item'          => __( 'View Project', 'lakhani-core' ),
			'search_items'       => __( 'Search Projects', 'lakhani-core' ),
			'not_found'          => __( 'No projects found.', 'lakhani-core' ),
			'not_found_in_trash' => __( 'No projects found in Trash.', 'lakhani-core' ),
		);

		register_post_type(
			'lakhani_project',
			array(
				'labels'             => $labels,
				'public'             => true,
				'has_archive'        => true,
				'rewrite'            => array( 'slug' => 'projects', 'with_front' => false ),
				'menu_icon'          => 'dashicons-building',
				'menu_position'      => 5,
				'show_in_rest'       => true,
				'supports'           => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'elementor' ),
			)
		);

		register_taxonomy(
			'project_category',
			'lakhani_project',
			array(
				'labels'            => array(
					'name'          => __( 'Project Categories', 'lakhani-core' ),
					'singular_name' => __( 'Project Category', 'lakhani-core' ),
				),
				'hierarchical'      => true,
				'public'            => true,
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'rewrite'           => array( 'slug' => 'project-category' ),
			)
		);

		register_taxonomy(
			'project_status',
			'lakhani_project',
			array(
				'labels'            => array(
					'name'          => __( 'Project Statuses', 'lakhani-core' ),
					'singular_name' => __( 'Project Status', 'lakhani-core' ),
				),
				'hierarchical'      => true,
				'public'            => true,
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'rewrite'           => array( 'slug' => 'project-status' ),
			)
		);

		register_taxonomy(
			'project_location',
			'lakhani_project',
			array(
				'labels'            => array(
					'name'          => __( 'Locations', 'lakhani-core' ),
					'singular_name' => __( 'Location', 'lakhani-core' ),
				),
				'hierarchical'      => true,
				'public'            => true,
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'rewrite'           => array( 'slug' => 'project-location' ),
			)
		);
	}

	public static function enable_elementor_support() {
		add_post_type_support( 'lakhani_project', 'elementor' );
	}

	public static function seed_default_terms() {
		$categories = array( 'Residential', 'Commercial', 'Mixed-Use', 'Luxury Developments' );
		foreach ( $categories as $cat ) {
			if ( ! term_exists( $cat, 'project_category' ) ) {
				wp_insert_term( $cat, 'project_category' );
			}
		}

		$statuses = array( 'Completed', 'Ongoing', 'Upcoming' );
		foreach ( $statuses as $st ) {
			if ( ! term_exists( $st, 'project_status' ) ) {
				wp_insert_term( $st, 'project_status' );
			}
		}

		$locations = array(
			'Main Boulevard Corridor (Sample)',
			'Central Business District (Sample)',
			'Residential Enclave North (Sample)',
		);
		foreach ( $locations as $loc ) {
			if ( ! term_exists( $loc, 'project_location' ) ) {
				wp_insert_term( $loc, 'project_location' );
			}
		}
	}

	public static function admin_columns( $columns ) {
		$new = array();
		foreach ( $columns as $key => $label ) {
			if ( 'title' === $key ) {
				$new['lk_thumb'] = __( 'Image', 'lakhani-core' );
			}
			$new[ $key ] = $label;
			if ( 'title' === $key ) {
				$new['lk_scale'] = __( 'Scale / Area', 'lakhani-core' );
			}
		}
		return $new;
	}

	public static function admin_column_content( $column, $post_id ) {
		if ( 'lk_thumb' === $column ) {
			if ( has_post_thumbnail( $post_id ) ) {
				echo get_the_post_thumbnail( $post_id, array( 64, 48 ), array( 'style' => 'border-radius:6px;object-fit:cover;' ) );
			} else {
				echo '—';
			}
		} elseif ( 'lk_scale' === $column ) {
			echo esc_html( get_post_meta( $post_id, '_lk_area_range', true ) ?: '—' );
		}
	}
}
