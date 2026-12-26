<?php
/**
 * Elementor Widget: Our Development Process Timeline (5 Steps)
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Lakhani_Widget_Process_Timeline extends \Elementor\Widget_Base {

	public function get_name() { return 'lakhani_process_timeline'; }
	public function get_title() { return __( 'Our Process Timeline', 'lakhani-core' ); }
	public function get_icon() { return 'eicon-time-line'; }
	public function get_categories() { return array( 'lakhani-estates' ); }

	protected function register_controls() {
		$this->start_controls_section( 'section_process', array( 'label' => __( 'Development Process', 'lakhani-core' ) ) );

		$this->add_control( 'kicker', array( 'label' => __( 'Kicker', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'OUR APPROACH', 'lakhani-core' ) ) );
		$this->add_control( 'heading', array( 'label' => __( 'Heading', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'From Blueprint to Handover', 'lakhani-core' ) ) );

		$rep = new \Elementor\Repeater();
		$rep->add_control( 'step_num', array( 'label' => __( 'Step Number', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '1' ) );
		$rep->add_control( 'title', array( 'label' => __( 'Step Title', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Planning & Research' ) );
		$rep->add_control( 'desc', array( 'label' => __( 'Description', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => 'Site feasibility, urban accessibility, and traffic flow analysis.' ) );

		$this->add_control(
			'steps',
			array(
				'label'   => __( 'Process Steps', 'lakhani-core' ),
				'type'    => \Elementor\Controls_Manager::REPEATER,
				'fields'  => $rep->get_controls(),
				'default' => array(
					array( 'step_num' => '01', 'title' => 'Planning & Research', 'desc' => 'Site evaluation, urban zoning alignment, and commercial-residential mix feasibility.' ),
					array( 'step_num' => '02', 'title' => 'Design & Architecture', 'desc' => 'Efficient floor plates, daylight orientation, podium parking, and amenity integration.' ),
					array( 'step_num' => '03', 'title' => 'Development & Construction', 'desc' => 'Disciplined structural execution overseen by experienced engineering teams.' ),
					array( 'step_num' => '04', 'title' => 'Quality Review', 'desc' => 'Multi-stage inspections across MEP systems, finishes, and vertical transit.' ),
					array( 'step_num' => '05', 'title' => 'Project Delivery', 'desc' => 'Transparent booking documentation, handover orientation, and community readiness.' ),
				),
				'title_field' => '{{{ step_num }}} — {{{ title }}}',
			)
		);

		$this->end_controls_section();

		Lakhani_Widget_Style_Helper::add_section_style_controls(
			$this,
			array( 'card' => '{{WRAPPER}} .lk-process-step' )
		);
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		?>
		<section class="lk-section lk-section-soft">
			<div class="lk-container">
				<div class="lk-center" style="margin-bottom:44px;">
					<span class="lk-kicker"><?php echo esc_html( $s['kicker'] ); ?></span>
					<h2 class="lk-section-heading"><?php echo esc_html( $s['heading'] ); ?></h2>
				</div>
				<div class="lk-process-timeline">
					<?php foreach ( (array) $s['steps'] as $step ) : ?>
						<div class="lk-process-step" data-lk-reveal>
							<div class="lk-step-num"><?php echo esc_html( $step['step_num'] ); ?></div>
							<h3><?php echo esc_html( $step['title'] ); ?></h3>
							<p><?php echo esc_html( $step['desc'] ); ?></p>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
		<?php
	}
}
