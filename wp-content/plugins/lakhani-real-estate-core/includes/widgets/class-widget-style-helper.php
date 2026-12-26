<?php
/**
 * Shared Elementor Style Controls Helper
 *
 * Adds consistent Section Background, Padding, Typography, Color, Card, and Button
 * styling controls to all GM Lakhani Elementor widgets without code duplication.
 *
 * @package Lakhani_Real_Estate_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Lakhani_Widget_Style_Helper {

	/**
	 * Register standard Section & Typography style controls on a widget.
	 *
	 * @param \Elementor\Widget_Base $widget Widget instance.
	 * @param array                  $opts   Optional selector overrides.
	 */
	public static function add_section_style_controls( $widget, $opts = array() ) {
		$sec_sel  = $opts['section'] ?? '{{WRAPPER}} > section, {{WRAPPER}} > header, {{WRAPPER}} > footer';
		$head_sel = $opts['heading'] ?? '{{WRAPPER}} .lk-section-heading, {{WRAPPER}} h1, {{WRAPPER}} h2';
		$kick_sel = $opts['kicker'] ?? '{{WRAPPER}} .lk-kicker';
		$body_sel = $opts['body'] ?? '{{WRAPPER}} .lk-lead, {{WRAPPER}} p';
		$card_sel = $opts['card'] ?? '';
		$btn_sel  = $opts['button'] ?? '{{WRAPPER}} .lk-btn';

		$widget->start_controls_section(
			'lk_style_section_layout',
			array(
				'label' => __( 'Section Background & Spacing', 'lakhani-core' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$widget->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			array(
				'name'     => 'lk_sec_background',
				'types'    => array( 'classic', 'gradient' ),
				'selector' => $sec_sel,
			)
		);

		$widget->add_responsive_control(
			'lk_sec_padding',
			array(
				'label'      => __( 'Section Padding', 'lakhani-core' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					$sec_sel => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$widget->end_controls_section();

		$widget->start_controls_section(
			'lk_style_typography',
			array(
				'label' => __( 'Colors & Typography', 'lakhani-core' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$widget->add_control(
			'lk_kicker_color',
			array(
				'label'     => __( 'Kicker / Accent Color', 'lakhani-core' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					$kick_sel => 'color: {{VALUE}};',
				),
			)
		);

		$widget->add_control(
			'lk_heading_color',
			array(
				'label'     => __( 'Heading Color', 'lakhani-core' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					$head_sel => 'color: {{VALUE}};',
				),
			)
		);

		$widget->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'lk_heading_typography',
				'label'    => __( 'Heading Typography', 'lakhani-core' ),
				'selector' => $head_sel,
			)
		);

		$widget->add_control(
			'lk_body_color',
			array(
				'label'     => __( 'Body Text Color', 'lakhani-core' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					$body_sel => 'color: {{VALUE}};',
				),
			)
		);

		$widget->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'lk_body_typography',
				'label'    => __( 'Body Typography', 'lakhani-core' ),
				'selector' => $body_sel,
			)
		);

		$widget->end_controls_section();

		if ( ! empty( $card_sel ) ) {
			$widget->start_controls_section(
				'lk_style_cards',
				array(
					'label' => __( 'Cards & Containers', 'lakhani-core' ),
					'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
				)
			);

			$widget->add_control(
				'lk_card_bg',
				array(
					'label'     => __( 'Card Background Color', 'lakhani-core' ),
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => array( $card_sel => 'background-color: {{VALUE}};' ),
				)
			);

			$widget->add_control(
				'lk_card_border_color',
				array(
					'label'     => __( 'Card Border Color', 'lakhani-core' ),
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => array( $card_sel => 'border-color: {{VALUE}};' ),
				)
			);

			$widget->add_control(
				'lk_card_radius',
				array(
					'label'      => __( 'Card Border Radius', 'lakhani-core' ),
					'type'       => \Elementor\Controls_Manager::SLIDER,
					'size_units' => array( 'px' ),
					'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
					'selectors'  => array( $card_sel => 'border-radius: {{SIZE}}{{UNIT}};' ),
				)
			);

			$widget->end_controls_section();
		}

		$widget->start_controls_section(
			'lk_style_buttons',
			array(
				'label' => __( 'Buttons', 'lakhani-core' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$widget->add_control(
			'lk_btn_bg',
			array(
				'label'     => __( 'Button Background Color', 'lakhani-core' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array( $btn_sel => 'background-color: {{VALUE}}; border-color: {{VALUE}};' ),
			)
		);

		$widget->add_control(
			'lk_btn_text',
			array(
				'label'     => __( 'Button Text Color', 'lakhani-core' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array( $btn_sel => 'color: {{VALUE}};' ),
			)
		);

		$widget->add_control(
			'lk_btn_bg_hover',
			array(
				'label'     => __( 'Button Hover Background', 'lakhani-core' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array( $btn_sel . ':hover' => 'background-color: {{VALUE}}; border-color: {{VALUE}};' ),
			)
		);

		$widget->add_control(
			'lk_btn_text_hover',
			array(
				'label'     => __( 'Button Hover Text', 'lakhani-core' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array( $btn_sel . ':hover' => 'color: {{VALUE}};' ),
			)
		);

		$widget->add_control(
			'lk_btn_bg_active',
			array(
				'label'     => __( 'Button Click / Active Secondary Color', 'lakhani-core' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					$btn_sel . ':active, ' . $btn_sel . '.is-clicked' => 'background-color: {{VALUE}}; border-color: {{VALUE}};',
				),
			)
		);

		$widget->add_control(
			'lk_btn_text_active',
			array(
				'label'     => __( 'Button Click / Active Text Color', 'lakhani-core' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					$btn_sel . ':active, ' . $btn_sel . '.is-clicked' => 'color: {{VALUE}};',
				),
			)
		);

		$widget->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'lk_btn_typography',
				'label'    => __( 'Button Typography', 'lakhani-core' ),
				'selector' => $btn_sel,
			)
		);

		$widget->end_controls_section();
	}
}
