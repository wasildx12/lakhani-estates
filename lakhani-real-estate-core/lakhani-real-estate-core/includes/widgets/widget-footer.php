<?php
/**
 * Elementor Widget: Editable Luxury Footer
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Lakhani_Widget_Footer extends \Elementor\Widget_Base {

	public function get_name() { return 'lakhani_footer'; }
	public function get_title() { return __( 'Lakhani Footer', 'lakhani-core' ); }
	public function get_icon() { return 'eicon-footer'; }
	public function get_categories() { return array( 'lakhani-estates' ); }

	protected function register_controls() {
		$this->start_controls_section( 'section_footer', array( 'label' => __( 'Footer Content', 'lakhani-core' ) ) );

		$this->add_control( 'brand_title', array( 'label' => __( 'Brand Name', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'GM LAKHANI' ) );
		$this->add_control( 'brand_subtitle', array( 'label' => __( 'Brand Subtitle', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'DIAMOND & ALI LAKHANI BUILDERS' ) );
		$this->add_control( 'description', array( 'label' => __( 'Short Company Description', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => __( 'Thoughtfully engineered residential and commercial developments designed around modern living and lasting architectural value.', 'lakhani-core' ) ) );
		$this->add_control( 'address', array( 'label' => __( 'Address (Placeholder)', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Sales & Experience Gallery — [Add Address]' ) );
		$this->add_control( 'phone', array( 'label' => __( 'Phone (Placeholder)', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '+92 (000) 000-0000' ) );
		$this->add_control( 'email', array( 'label' => __( 'Email (Placeholder)', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'inquiries@example-lakhani-estates.com' ) );
		$this->add_control( 'copyright', array( 'label' => __( 'Copyright Text', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '© ' . gmdate( 'Y' ) . ' GM Lakhani Developments (Sample Branding). All rights reserved.' ) );

		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		?>
		<footer id="lk-site-footer" class="lk-footer">
			<div class="lk-container">
				<div class="lk-footer-grid">
					<div class="lk-footer-brand">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="lk-brand-mark">
							<span class="lk-brand-text">
								<span class="lk-brand-name"><?php echo esc_html( $s['brand_title'] ); ?></span>
								<span class="lk-brand-sub"><?php echo esc_html( $s['brand_subtitle'] ); ?></span>
							</span>
						</a>
						<p class="lk-footer-desc"><?php echo esc_html( $s['description'] ); ?></p>
						<div class="lk-footer-socials">
							<a href="#" aria-label="Instagram">IG</a>
							<a href="#" aria-label="LinkedIn">IN</a>
							<a href="#" aria-label="Facebook">FB</a>
							<a href="#" aria-label="YouTube">YT</a>
						</div>
					</div>

					<div class="lk-footer-col">
						<h4><?php esc_html_e( 'Quick Links', 'lakhani-core' ); ?></h4>
						<ul class="lk-footer-links">
							<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'lakhani-core' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/projects/' ) ); ?>"><?php esc_html_e( 'Projects', 'lakhani-core' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>"><?php esc_html_e( 'About Us', 'lakhani-core' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/locations/' ) ); ?>"><?php esc_html_e( 'Locations', 'lakhani-core' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact', 'lakhani-core' ); ?></a></li>
						</ul>
					</div>

					<div class="lk-footer-col">
						<h4><?php esc_html_e( 'Developments', 'lakhani-core' ); ?></h4>
						<ul class="lk-footer-links">
							<li><a href="<?php echo esc_url( home_url( '/residential/' ) ); ?>"><?php esc_html_e( 'Residential', 'lakhani-core' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/commercial/' ) ); ?>"><?php esc_html_e( 'Commercial', 'lakhani-core' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/projects/gm-lakhani-towers/' ) ); ?>"><?php esc_html_e( 'GM Lakhani Towers', 'lakhani-core' ); ?></a></li>
						</ul>
					</div>

					<div class="lk-footer-col">
						<h4><?php esc_html_e( 'Contact', 'lakhani-core' ); ?></h4>
						<ul class="lk-footer-contact">
							<li><?php echo esc_html( $s['address'] ); ?></li>
							<li><?php echo esc_html( $s['phone'] ); ?></li>
							<li><?php echo esc_html( $s['email'] ); ?></li>
						</ul>
					</div>
				</div>

				<div class="lk-footer-bottom">
					<p class="lk-copyright"><?php echo esc_html( $s['copyright'] ); ?></p>
					<div class="lk-legal-links">
						<a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>"><?php esc_html_e( 'Privacy Policy', 'lakhani-core' ); ?></a>
						<a href="<?php echo esc_url( home_url( '/terms-conditions/' ) ); ?>"><?php esc_html_e( 'Terms & Conditions', 'lakhani-core' ); ?></a>
					</div>
				</div>
			</div>
		</footer>
		<?php
	}
}
