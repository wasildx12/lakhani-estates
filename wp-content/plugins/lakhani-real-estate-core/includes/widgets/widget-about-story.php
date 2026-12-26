<?php
/**
 * Elementor Widget: About Company / Editorial Story Split
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Lakhani_Widget_About_Story extends \Elementor\Widget_Base {

	public function get_name() { return 'lakhani_about_story'; }
	public function get_title() { return __( 'About Company & Vision', 'lakhani-core' ); }
	public function get_icon() { return 'eicon-info-box'; }
	public function get_categories() { return array( 'lakhani-estates' ); }

	protected function register_controls() {
		$this->start_controls_section( 'section_about', array( 'label' => __( 'Company Story', 'lakhani-core' ) ) );

		$this->add_control( 'kicker', array( 'label' => __( 'Kicker', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'ABOUT THE DEVELOPER', 'lakhani-core' ) ) );
		$this->add_control( 'heading', array( 'label' => __( 'Heading', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Architecture Anchored in Integrity & Purpose', 'lakhani-core' ) ) );
		$this->add_control( 'intro', array( 'label' => __( 'Company Introduction', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => __( 'Diamond Builders & Ali Lakhani Builders unite structural engineering discipline with thoughtful residential and commercial planning. Every development is conceived around generous daylight, logical circulation, and long-term architectural durability. [Replace with official company history and credentials.]', 'lakhani-core' ) ) );
		$this->add_control( 'vision', array( 'label' => __( 'Vision', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => __( 'To shape urban skylines with self-contained residential and commercial landmarks that elevate everyday life.', 'lakhani-core' ) ) );
		$this->add_control( 'mission', array( 'label' => __( 'Mission', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => __( 'Deliver transparent project execution, functional floor plans, and integrated lifestyle amenities without compromise.', 'lakhani-core' ) ) );
		$this->add_control( 'reverse_layout', array( 'label' => __( 'Image on Right', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ) );

		$default_img = function_exists( 'lakhani_asset_image_url' ) ? lakhani_asset_image_url( 'aerial-masterplan-view.jpg' ) : '';
		$this->add_control( 'image', array( 'label' => __( 'Editorial Image', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::MEDIA, 'default' => array( 'url' => $default_img ) ) );
		$this->add_control( 'cta_text', array( 'label' => __( 'CTA Button Text', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Discover Our Story', 'lakhani-core' ) ) );
		$this->add_control( 'cta_url', array( 'label' => __( 'CTA Link', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::URL, 'default' => array( 'url' => '/about-us/' ) ) );

		$this->end_controls_section();

		Lakhani_Widget_Style_Helper::add_section_style_controls(
			$this,
			array( 'card' => '{{WRAPPER}} .lk-highlight-item' )
		);
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		$is_rev = ( 'yes' === $s['reverse_layout'] );
		?>
		<section class="lk-section">
			<div class="lk-container lk-featured-split">
				<?php if ( ! $is_rev ) : ?>
					<div class="lk-featured-media" data-lk-reveal>
						<img src="<?php echo esc_url( $s['image']['url'] ?? '' ); ?>" alt="<?php echo esc_attr( $s['heading'] ); ?>" loading="lazy">
					</div>
				<?php endif; ?>

				<div data-lk-reveal>
					<?php if ( ! empty( $s['kicker'] ) ) : ?>
						<span class="lk-kicker"><?php echo esc_html( $s['kicker'] ); ?></span>
					<?php endif; ?>
					<h2 class="lk-section-heading"><?php echo esc_html( $s['heading'] ); ?></h2>
					<p class="lk-lead"><?php echo esc_html( $s['intro'] ); ?></p>

					<div class="lk-highlights-grid">
						<div class="lk-highlight-item">
							<strong><?php esc_html_e( 'Our Vision', 'lakhani-core' ); ?></strong>
							<span><?php echo esc_html( $s['vision'] ); ?></span>
						</div>
						<div class="lk-highlight-item">
							<strong><?php esc_html_e( 'Our Mission', 'lakhani-core' ); ?></strong>
							<span><?php echo esc_html( $s['mission'] ); ?></span>
						</div>
					</div>

					<?php if ( ! empty( $s['cta_text'] ) ) : ?>
						<a href="<?php echo esc_url( $s['cta_url']['url'] ?? '#' ); ?>" class="lk-btn lk-btn-outline">
							<?php echo esc_html( $s['cta_text'] ); ?> &rarr;
						</a>
					<?php endif; ?>
				</div>

				<?php if ( $is_rev ) : ?>
					<div class="lk-featured-media" data-lk-reveal>
						<img src="<?php echo esc_url( $s['image']['url'] ?? '' ); ?>" alt="<?php echo esc_attr( $s['heading'] ); ?>" loading="lazy">
					</div>
				<?php endif; ?>
			</div>
		</section>
		<?php
	}
}
