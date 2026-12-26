<?php
/**
 * Elementor Widget: Full-Width Call To Action Banner
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Lakhani_Widget_CTA_Banner extends \Elementor\Widget_Base {

	public function get_name() { return 'lakhani_cta_banner'; }
	public function get_title() { return __( 'Full-Width CTA Banner', 'lakhani-core' ); }
	public function get_icon() { return 'eicon-call-to-action'; }
	public function get_categories() { return array( 'lakhani-estates' ); }

	protected function register_controls() {
		$this->start_controls_section( 'section_cta', array( 'label' => __( 'CTA Banner Content', 'lakhani-core' ) ) );

		$this->add_control( 'heading', array( 'label' => __( 'Heading', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( "LET'S BUILD SOMETHING EXTRAORDINARY.", 'lakhani-core' ) ) );
		$this->add_control( 'subheading', array( 'label' => __( 'Supporting Text', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => __( 'Explore our developments and discover opportunities designed for the future.', 'lakhani-core' ) ) );
		$default_bg = function_exists( 'lakhani_asset_image_url' ) ? lakhani_asset_image_url( 'exterior-night-tower.jpg' ) : '';
		$this->add_control( 'bg_image', array( 'label' => __( 'Background Image', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::MEDIA, 'default' => array( 'url' => $default_bg ) ) );
		$this->add_control( 'btn1_text', array( 'label' => __( 'Primary Button Text', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Explore Projects', 'lakhani-core' ) ) );
		$this->add_control( 'btn1_url', array( 'label' => __( 'Primary Button Link', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::URL, 'default' => array( 'url' => '/projects/' ) ) );
		$this->add_control( 'btn2_text', array( 'label' => __( 'Secondary Button Text', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Contact Our Team', 'lakhani-core' ) ) );
		$this->add_control( 'btn2_url', array( 'label' => __( 'Secondary Button Link', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::URL, 'default' => array( 'url' => '/contact/' ) ) );

		$this->end_controls_section();

		Lakhani_Widget_Style_Helper::add_section_style_controls(
			$this,
			array(
				'section' => '{{WRAPPER}} .lk-cta-banner',
				'heading' => '{{WRAPPER}} .lk-cta-banner h2',
			)
		);
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		$bg = $s['bg_image']['url'] ?? '';
		?>
		<section class="lk-cta-banner" style="background-image:url('<?php echo esc_url( $bg ); ?>');">
			<div class="lk-container" data-lk-reveal>
				<h2><?php echo esc_html( $s['heading'] ); ?></h2>
				<p class="lk-lead" style="margin:0 auto 30px;color:rgba(247,246,242,0.85);"><?php echo esc_html( $s['subheading'] ); ?></p>
				<div class="lk-hero-actions" style="justify-content:center;">
					<?php if ( ! empty( $s['btn1_text'] ) ) : ?>
						<a href="<?php echo esc_url( $s['btn1_url']['url'] ?? '/projects/' ); ?>" class="lk-btn lk-btn-primary"><?php echo esc_html( $s['btn1_text'] ); ?></a>
					<?php endif; ?>
					<?php if ( ! empty( $s['btn2_text'] ) ) : ?>
						<a href="<?php echo esc_url( $s['btn2_url']['url'] ?? '/contact/' ); ?>" class="lk-btn lk-btn-glass"><?php echo esc_html( $s['btn2_text'] ); ?></a>
					<?php endif; ?>
				</div>
			</div>
		</section>
		<?php
	}
}
