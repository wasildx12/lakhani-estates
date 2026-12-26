<?php
/**
 * Lakhani Estates Theme Customizer
 *
 * Provides easy visual controls for Colors, Header CTA, Contact Placeholders,
 * and Elementor Library template assignments (Header, Footer, Single Project, Archive).
 *
 * @package Lakhani_Estates
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Customizer panels, sections, and settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer object.
 */
function lakhani_estates_customize_register( $wp_customize ) {
	// Panel: Lakhani Estates Options
	$wp_customize->add_panel(
		'lakhani_theme_panel',
		array(
			'title'       => esc_html__( 'Lakhani Estates Settings', 'lakhani-estates' ),
			'description' => esc_html__( 'Global colors, Header/Footer Elementor template assignments, and fallback branding.', 'lakhani-estates' ),
			'priority'    => 30,
		)
	);

	// Section: Brand Colors
	$wp_customize->add_section(
		'lakhani_colors_section',
		array(
			'title' => esc_html__( 'Brand Color Palette', 'lakhani-estates' ),
			'panel' => 'lakhani_theme_panel',
		)
	);

	$colors = array(
		'lakhani_color_canvas'       => array( 'Pure White Canvas', '#FFFFFF' ),
		'lakhani_color_surface_soft' => array( 'Soft Pearl Surface', '#F7F8FB' ),
		'lakhani_color_surface_alt'  => array( 'Blush Alabaster Band', '#FAF6F8' ),
		'lakhani_color_accent'       => array( 'GM Lakhani Maroon (Accent)', '#600040' ),
		'lakhani_color_ink'          => array( 'GM Lakhani Royal Ink (Headings)', '#002060' ),
		'lakhani_color_charcoal'     => array( 'Body Graphite Text', '#2B3038' ),
	);

	foreach ( $colors as $id => $meta ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $meta[1],
				'sanitize_callback' => 'sanitize_hex_color',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				$id,
				array(
					'label'   => esc_html( $meta[0] ),
					'section' => 'lakhani_colors_section',
				)
			)
		);
	}

	// Global Typography Choices in Customizer
	$wp_customize->add_setting(
		'lakhani_font_display',
		array(
			'default'           => 'DM Serif Display',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'lakhani_font_display',
		array(
			'label'   => esc_html__( 'Display / Headings Font Family', 'lakhani-estates' ),
			'section' => 'lakhani_colors_section',
			'type'    => 'select',
			'choices' => array(
				'DM Serif Display'   => 'DM Serif Display',
				'Cormorant Garamond' => 'Cormorant Garamond',
				'Playfair Display'   => 'Playfair Display',
			),
		)
	);

	$wp_customize->add_setting(
		'lakhani_font_body',
		array(
			'default'           => 'Inter',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'lakhani_font_body',
		array(
			'label'   => esc_html__( 'Body / UI Font Family', 'lakhani-estates' ),
			'section' => 'lakhani_colors_section',
			'type'    => 'select',
			'choices' => array(
				'Inter'   => 'Inter',
				'DM Sans' => 'DM Sans',
				'Manrope' => 'Manrope',
			),
		)
	);

	// Section: Elementor Templates (Works with Free Elementor!)
	$wp_customize->add_section(
		'lakhani_elementor_templates_section',
		array(
			'title'       => esc_html__( 'Elementor Global Templates', 'lakhani-estates' ),
			'description' => esc_html__( 'Assign Elementor templates for Header, Footer, and Project pages. Works with Free Elementor (no Pro required) and automatically defers to Elementor Pro Theme Builder if configured.', 'lakhani-estates' ),
			'panel'       => 'lakhani_theme_panel',
		)
	);

	$template_slots = array(
		'lakhani_elementor_header_id'          => esc_html__( 'Header Elementor Template', 'lakhani-estates' ),
		'lakhani_elementor_footer_id'          => esc_html__( 'Footer Elementor Template', 'lakhani-estates' ),
		'lakhani_elementor_single_project_id'  => esc_html__( 'Single Project Elementor Template', 'lakhani-estates' ),
		'lakhani_elementor_archive_project_id' => esc_html__( 'Projects Archive Elementor Template', 'lakhani-estates' ),
	);

	foreach ( $template_slots as $setting_id => $label ) {
		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => 0,
				'sanitize_callback' => 'absint',
			)
		);
		$wp_customize->add_control(
			$setting_id,
			array(
				'label'   => $label,
				'section' => 'lakhani_elementor_templates_section',
				'type'    => 'select',
				'choices' => lakhani_get_elementor_templates_choices(),
			)
		);
	}

	// Section: Header & CTA Controls
	$wp_customize->add_section(
		'lakhani_header_section',
		array(
			'title' => esc_html__( 'Header & Navigation Options', 'lakhani-estates' ),
			'panel' => 'lakhani_theme_panel',
		)
	);

	$wp_customize->add_setting(
		'lakhani_header_cta_text',
		array(
			'default'           => esc_html__( 'Enquire Now', 'lakhani-estates' ),
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'lakhani_header_cta_text',
		array(
			'label'   => esc_html__( 'Header CTA Button Text', 'lakhani-estates' ),
			'section' => 'lakhani_header_section',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'lakhani_header_cta_url',
		array(
			'default'           => home_url( '/contact/' ),
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'lakhani_header_cta_url',
		array(
			'label'   => esc_html__( 'Header CTA Button Link', 'lakhani-estates' ),
			'section' => 'lakhani_header_section',
			'type'    => 'url',
		)
	);

	$wp_customize->add_setting(
		'lakhani_header_show_topbar',
		array(
			'default'           => true,
			'sanitize_callback' => 'wp_validate_boolean',
		)
	);
	$wp_customize->add_control(
		'lakhani_header_show_topbar',
		array(
			'label'   => esc_html__( 'Show Professional Top Info Bar', 'lakhani-estates' ),
			'section' => 'lakhani_header_section',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'lakhani_header_show_search',
		array(
			'default'           => true,
			'sanitize_callback' => 'wp_validate_boolean',
		)
	);
	$wp_customize->add_control(
		'lakhani_header_show_search',
		array(
			'label'   => esc_html__( 'Show Search Icon in Header', 'lakhani-estates' ),
			'section' => 'lakhani_header_section',
			'type'    => 'checkbox',
		)
	);

	// Section: Contact & Footer Placeholders
	$wp_customize->add_section(
		'lakhani_contact_section',
		array(
			'title' => esc_html__( 'Company Contact Placeholders', 'lakhani-estates' ),
			'panel' => 'lakhani_theme_panel',
		)
	);

	$contact_fields = array(
		'lakhani_company_tagline' => array( 'Footer Short Description', 'Thoughtfully engineered residential and commercial developments built for enduring architectural value.' ),
		'lakhani_contact_phone'   => array( 'Phone (Placeholder)', '+92 (000) 000-0000 [Placeholder — Update in Customizer]' ),
		'lakhani_contact_email'   => array( 'Email (Placeholder)', 'inquiries@example-lakhani-estates.com' ),
		'lakhani_contact_address' => array( 'Office Address (Placeholder)', 'Sales & Experience Gallery — [Add Official Address]' ),
		'lakhani_footer_copyright'=> array( 'Footer Copyright Text', '© ' . gmdate( 'Y' ) . ' GM Lakhani Developments (Sample Branding). All rights reserved.' ),
	);

	foreach ( $contact_fields as $key => $cfg ) {
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => $cfg[1],
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			$key,
			array(
				'label'   => esc_html( $cfg[0] ),
				'section' => 'lakhani_contact_section',
				'type'    => 'text',
			)
		);
	}
}
add_action( 'customize_register', 'lakhani_estates_customize_register' );
