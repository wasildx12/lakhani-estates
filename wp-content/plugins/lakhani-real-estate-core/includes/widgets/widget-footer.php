<?php
/**
 * Elementor Widget: Fully Editable Luxury Footer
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
		$this->start_controls_section( 'section_footer_brand', array( 'label' => __( 'Brand & Contact', 'lakhani-core' ) ) );

		$default_logo = function_exists( 'lakhani_asset_image_url' ) ? lakhani_asset_image_url( 'gm-lakhani-logo.png' ) : '';
		$this->add_control( 'logo', array( 'label' => __( 'Footer Logo (Optional)', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::MEDIA, 'default' => array( 'url' => $default_logo ) ) );
		$this->add_control( 'brand_title', array( 'label' => __( 'Brand Name', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'GM LAKHANI' ) );
		$this->add_control( 'brand_subtitle', array( 'label' => __( 'Brand Subtitle', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'DIAMOND & ALI LAKHANI BUILDERS' ) );
		$this->add_control( 'description', array( 'label' => __( 'Short Company Description', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => __( 'Thoughtfully engineered residential and commercial developments designed around modern living and lasting architectural value.', 'lakhani-core' ) ) );
		$this->add_control( 'col3_heading', array( 'label' => __( 'Contact Column Title', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Contact (Placeholder)', 'lakhani-core' ) ) );
		$this->add_control( 'address', array( 'label' => __( 'Address (Placeholder)', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Sales & Experience Gallery — [Add Address]' ) );
		$this->add_control( 'phone', array( 'label' => __( 'Phone (Placeholder)', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '+92 (000) 000-0000' ) );
		$this->add_control( 'email', array( 'label' => __( 'Email (Placeholder)', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'inquiries@example-lakhani-estates.com' ) );
		$this->add_control( 'copyright', array( 'label' => __( 'Copyright Text', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '© ' . gmdate( 'Y' ) . ' GM Lakhani Developments (Sample Branding). All rights reserved.' ) );

		$this->end_controls_section();

		$this->start_controls_section( 'section_footer_links', array( 'label' => __( 'Navigation & Social Links', 'lakhani-core' ) ) );

		$this->add_control( 'col1_heading', array( 'label' => __( 'Column 1 Title', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Quick Links', 'lakhani-core' ) ) );
		$rep1 = new \Elementor\Repeater();
		$rep1->add_control( 'label', array( 'label' => __( 'Link Text', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Home' ) );
		$rep1->add_control( 'url', array( 'label' => __( 'URL', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::URL, 'default' => array( 'url' => '/' ) ) );
		$this->add_control(
			'quick_links',
			array(
				'label'   => __( 'Quick Links', 'lakhani-core' ),
				'type'    => \Elementor\Controls_Manager::REPEATER,
				'fields'  => $rep1->get_controls(),
				'default' => array(
					array( 'label' => 'Home', 'url' => array( 'url' => '/' ) ),
					array( 'label' => 'Projects', 'url' => array( 'url' => '/projects/' ) ),
					array( 'label' => 'About Us', 'url' => array( 'url' => '/about-us/' ) ),
					array( 'label' => 'Locations', 'url' => array( 'url' => '/locations/' ) ),
					array( 'label' => 'Contact', 'url' => array( 'url' => '/contact/' ) ),
				),
				'title_field' => '{{{ label }}}',
			)
		);

		$this->add_control( 'col2_heading', array( 'label' => __( 'Column 2 Title', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Developments', 'lakhani-core' ) ) );
		$this->add_control(
			'dev_links',
			array(
				'label'   => __( 'Development Links', 'lakhani-core' ),
				'type'    => \Elementor\Controls_Manager::REPEATER,
				'fields'  => $rep1->get_controls(),
				'default' => array(
					array( 'label' => 'Residential', 'url' => array( 'url' => '/residential/' ) ),
					array( 'label' => 'Commercial', 'url' => array( 'url' => '/commercial/' ) ),
					array( 'label' => 'GM Lakhani Towers', 'url' => array( 'url' => '/projects/gm-lakhani-towers/' ) ),
				),
				'title_field' => '{{{ label }}}',
			)
		);

		$this->add_control(
			'social_links',
			array(
				'label'   => __( 'Social Media Links', 'lakhani-core' ),
				'type'    => \Elementor\Controls_Manager::REPEATER,
				'fields'  => $rep1->get_controls(),
				'default' => array(
					array( 'label' => 'IG', 'url' => array( 'url' => '#' ) ),
					array( 'label' => 'IN', 'url' => array( 'url' => '#' ) ),
					array( 'label' => 'FB', 'url' => array( 'url' => '#' ) ),
					array( 'label' => 'YT', 'url' => array( 'url' => '#' ) ),
				),
				'title_field' => '{{{ label }}}',
			)
		);

		$this->add_control(
			'legal_links',
			array(
				'label'   => __( 'Legal Links', 'lakhani-core' ),
				'type'    => \Elementor\Controls_Manager::REPEATER,
				'fields'  => $rep1->get_controls(),
				'default' => array(
					array( 'label' => 'Privacy Policy', 'url' => array( 'url' => '/privacy-policy/' ) ),
					array( 'label' => 'Terms & Conditions', 'url' => array( 'url' => '/terms-conditions/' ) ),
				),
				'title_field' => '{{{ label }}}',
			)
		);

		$this->end_controls_section();

		Lakhani_Widget_Style_Helper::add_section_style_controls(
			$this,
			array(
				'section' => '{{WRAPPER}} .lk-footer',
				'heading' => '{{WRAPPER}} .lk-footer-col h4, {{WRAPPER}} .lk-brand-name',
				'kicker'  => '{{WRAPPER}} .lk-brand-sub',
				'body'    => '{{WRAPPER}} .lk-footer, {{WRAPPER}} .lk-footer-desc, {{WRAPPER}} .lk-footer-links a',
				'button'  => '{{WRAPPER}} .lk-footer-socials a',
			)
		);
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		$logo_url = $s['logo']['url'] ?? '';
		?>
		<footer id="lk-site-footer" class="lk-footer">
			<div class="lk-container">
				<div class="lk-footer-grid">
					<div class="lk-footer-brand">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="lk-brand-mark">
							<?php if ( $logo_url ) : ?>
								<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( $s['brand_title'] ); ?>" style="max-height:46px;width:auto;">
							<?php else : ?>
								<span class="lk-brand-text">
									<span class="lk-brand-name"><?php echo esc_html( $s['brand_title'] ); ?></span>
									<span class="lk-brand-sub"><?php echo esc_html( $s['brand_subtitle'] ); ?></span>
								</span>
							<?php endif; ?>
						</a>
						<p class="lk-footer-desc"><?php echo esc_html( $s['description'] ); ?></p>
						<div class="lk-footer-socials">
							<?php foreach ( (array) $s['social_links'] as $soc ) : ?>
								<a href="<?php echo esc_url( $soc['url']['url'] ?? '#' ); ?>"><?php echo esc_html( $soc['label'] ); ?></a>
							<?php endforeach; ?>
						</div>
					</div>

					<div class="lk-footer-col">
						<h4><?php echo esc_html( $s['col1_heading'] ); ?></h4>
						<ul class="lk-footer-links">
							<?php foreach ( (array) $s['quick_links'] as $ql ) : ?>
								<li><a href="<?php echo esc_url( $ql['url']['url'] ?? '#' ); ?>"><?php echo esc_html( $ql['label'] ); ?></a></li>
							<?php endforeach; ?>
						</ul>
					</div>

					<div class="lk-footer-col">
						<h4><?php echo esc_html( $s['col2_heading'] ); ?></h4>
						<ul class="lk-footer-links">
							<?php foreach ( (array) $s['dev_links'] as $dl ) : ?>
								<li><a href="<?php echo esc_url( $dl['url']['url'] ?? '#' ); ?>"><?php echo esc_html( $dl['label'] ); ?></a></li>
							<?php endforeach; ?>
						</ul>
					</div>

					<div class="lk-footer-col">
						<h4><?php echo esc_html( $s['col3_heading'] ); ?></h4>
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
						<?php foreach ( (array) $s['legal_links'] as $ll ) : ?>
							<a href="<?php echo esc_url( $ll['url']['url'] ?? '#' ); ?>"><?php echo esc_html( $ll['label'] ); ?></a>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</footer>
		<?php
	}
}
