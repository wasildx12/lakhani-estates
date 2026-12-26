<?php
/**
 * Elementor Widget: Why Choose Us / Development Values
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Lakhani_Widget_Why_Choose_Us extends \Elementor\Widget_Base {

	public function get_name() { return 'lakhani_why_choose_us'; }
	public function get_title() { return __( 'Why Choose Us Grid', 'lakhani-core' ); }
	public function get_icon() { return 'eicon-check-circle'; }
	public function get_categories() { return array( 'lakhani-estates' ); }

	protected function register_controls() {
		$this->start_controls_section( 'section_values', array( 'label' => __( 'Values Content', 'lakhani-core' ) ) );

		$this->add_control( 'kicker', array( 'label' => __( 'Kicker', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'THE LAKHANI STANDARD', 'lakhani-core' ) ) );
		$this->add_control( 'heading', array( 'label' => __( 'Heading', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Why Choose Us', 'lakhani-core' ) ) );
		$this->add_control( 'subheading', array( 'label' => __( 'Subheading', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => __( 'Every structure balances architectural proportion, lifestyle amenities, and functional space planning.', 'lakhani-core' ) ) );

		$rep = new \Elementor\Repeater();
		$rep->add_control( 'icon_char', array( 'label' => __( 'Symbol / Number', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '01' ) );
		$rep->add_control( 'title', array( 'label' => __( 'Title', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Quality-Driven Development' ) );
		$rep->add_control( 'desc', array( 'label' => __( 'Description', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => 'Disciplined structural engineering and vetted finishes built for enduring performance.' ) );

		$this->add_control(
			'items',
			array(
				'label'   => __( 'Value Cards', 'lakhani-core' ),
				'type'    => \Elementor\Controls_Manager::REPEATER,
				'fields'  => $rep->get_controls(),
				'default' => array(
					array( 'icon_char' => '01', 'title' => 'Quality-Driven Development', 'desc' => 'Focused structural engineering, dual water reserves, and durable architectural materials.' ),
					array( 'icon_char' => '02', 'title' => 'Thoughtful Design', 'desc' => 'Cross-ventilated 2, 3 & 4 bedroom suites with dedicated drawing, lounge, and balcony spaces.' ),
					array( 'icon_char' => '03', 'title' => 'Strategic Locations', 'desc' => 'Positioned along wide commercial boulevards with immediate retail and transit connectivity.' ),
					array( 'icon_char' => '04', 'title' => 'Modern Architecture', 'desc' => 'Contemporary twin-tower facades, rooftop pergolas, and triple-tier podium design.' ),
					array( 'icon_char' => '05', 'title' => 'Professional Execution', 'desc' => 'Clear floor-by-floor planning from basement parking to penthouse duplex terraces.' ),
					array( 'icon_char' => '06', 'title' => 'Long-Term Value', 'desc' => 'Balanced residential and flagship commercial retail mix designed for lasting utility.' ),
				),
				'title_field' => '{{{ icon_char }}} — {{{ title }}}',
			)
		);

		$this->end_controls_section();

		Lakhani_Widget_Style_Helper::add_section_style_controls(
			$this,
			array( 'card' => '{{WRAPPER}} .lk-value-card' )
		);
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		?>
		<section class="lk-section">
			<div class="lk-container">
				<div class="lk-center" style="margin-bottom:44px;">
					<span class="lk-kicker"><?php echo esc_html( $s['kicker'] ); ?></span>
					<h2 class="lk-section-heading"><?php echo esc_html( $s['heading'] ); ?></h2>
					<p class="lk-lead"><?php echo esc_html( $s['subheading'] ); ?></p>
				</div>
				<div class="lk-values-grid">
					<?php foreach ( (array) $s['items'] as $item ) : ?>
						<div class="lk-value-card" data-lk-reveal>
							<div class="lk-value-icon"><?php echo esc_html( $item['icon_char'] ); ?></div>
							<h3><?php echo esc_html( $item['title'] ); ?></h3>
							<p><?php echo esc_html( $item['desc'] ); ?></p>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
		<?php
	}
}
