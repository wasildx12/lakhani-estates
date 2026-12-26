<?php
/**
 * Elementor Widget: Cabin-Tour Inspired Hero Showcase
 *
 * Full-bleed twilight architectural exterior with scroll/toggle transition into interior lounge,
 * split sans + italic serif headline, frosted glass spec card, hotspot, and dual CTAs.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Lakhani_Widget_Hero_Showcase extends \Elementor\Widget_Base {

	public function get_name() {
		return 'lakhani_hero_showcase';
	}

	public function get_title() {
		return __( 'Hero Architectural Showcase', 'lakhani-core' );
	}

	public function get_icon() {
		return 'eicon-slider-full-screen';
	}

	public function get_categories() {
		return array( 'lakhani-estates' );
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_hero_content',
			array( 'label' => __( 'Hero Content', 'lakhani-core' ) )
		);

		$this->add_control(
			'location_badge',
			array(
				'label'   => __( 'Location / Flagship Badge', 'lakhani-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'GM LAKHANI TOWERS · FLAGSHIP DEVELOPMENT', 'lakhani-core' ),
			)
		);

		$this->add_control(
			'headline_sans',
			array(
				'label'   => __( 'Headline Line 1 (Bold Sans)', 'lakhani-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'BUILDING SPACES.', 'lakhani-core' ),
			)
		);

		$this->add_control(
			'headline_serif',
			array(
				'label'   => __( 'Headline Line 2 (Editorial Italic)', 'lakhani-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Creating Futures.', 'lakhani-core' ),
			)
		);

		$this->add_control(
			'description',
			array(
				'label'   => __( 'Supporting Description', 'lakhani-core' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'default' => __( 'Discover thoughtfully designed residential and commercial developments built around modern living, lasting value and exceptional experiences.', 'lakhani-core' ),
			)
		);

		$this->add_control(
			'primary_btn_text',
			array(
				'label'   => __( 'Primary CTA Text', 'lakhani-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Explore Our Projects', 'lakhani-core' ),
			)
		);

		$this->add_control(
			'primary_btn_url',
			array(
				'label'   => __( 'Primary CTA Link', 'lakhani-core' ),
				'type'    => \Elementor\Controls_Manager::URL,
				'default' => array( 'url' => '/projects/' ),
			)
		);

		$this->add_control(
			'secondary_btn_text',
			array(
				'label'   => __( 'Secondary CTA Text', 'lakhani-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Enquire Now', 'lakhani-core' ),
			)
		);

		$this->add_control(
			'secondary_btn_url',
			array(
				'label'   => __( 'Secondary CTA Link', 'lakhani-core' ),
				'type'    => \Elementor\Controls_Manager::URL,
				'default' => array( 'url' => '/contact/' ),
			)
		);

		$this->add_control(
			'hotspot_label',
			array(
				'label'   => __( 'Interactive Hotspot Label', 'lakhani-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'THE INTERIORS', 'lakhani-core' ),
			)
		);

		$this->add_control(
			'scroll_cue_text',
			array(
				'label'   => __( 'Scroll Cue Text', 'lakhani-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Scroll to step inside', 'lakhani-core' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_hero_media',
			array( 'label' => __( 'Exterior & Interior Photography', 'lakhani-core' ) )
		);

		$default_ext = function_exists( 'lakhani_asset_image_url' ) ? lakhani_asset_image_url( 'exterior-daytime-towers.jpg' ) : '';
		$default_int = function_exists( 'lakhani_asset_image_url' ) ? lakhani_asset_image_url( 'interior-living-lounge.jpg' ) : '';

		$this->add_control(
			'exterior_image',
			array(
				'label'   => __( 'Exterior Hero Image', 'lakhani-core' ),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'default' => array( 'url' => $default_ext ),
			)
		);

		$this->add_control(
			'interior_image',
			array(
				'label'   => __( 'Interior Transition Image (Scroll / Step Inside)', 'lakhani-core' ),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'default' => array( 'url' => $default_int ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_hero_specs',
			array( 'label' => __( 'Glass Property Spec Card', 'lakhani-core' ) )
		);

		$this->add_control(
			'spec_card_heading',
			array(
				'label'   => __( 'Spec Card Title', 'lakhani-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'FLAGSHIP SNAPSHOT', 'lakhani-core' ),
			)
		);

		$repeater = new \Elementor\Repeater();
		$repeater->add_control(
			'spec_label',
			array(
				'label'   => __( 'Label', 'lakhani-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Structure', 'lakhani-core' ),
			)
		);
		$repeater->add_control(
			'spec_value',
			array(
				'label'   => __( 'Value', 'lakhani-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Basement + Ground + 13 Floors', 'lakhani-core' ),
			)
		);

		$this->add_control(
			'specs_list',
			array(
				'label'   => __( 'Snapshot Specifications', 'lakhani-core' ),
				'type'    => \Elementor\Controls_Manager::REPEATER,
				'fields'  => $repeater->get_controls(),
				'default' => array(
					array( 'spec_label' => 'Project', 'spec_value' => 'GM Lakhani Towers' ),
					array( 'spec_label' => 'Builders', 'spec_value' => 'Diamond & Ali Lakhani Builders' ),
					array( 'spec_label' => 'Levels', 'spec_value' => 'Basement + G + 13 Floors' ),
					array( 'spec_label' => 'Residences', 'spec_value' => '2, 3 & 4 Bed + Penthouses' ),
					array( 'spec_label' => 'Showroom', 'spec_value' => '12,154 sq. ft. Ground Floor' ),
				),
				'title_field' => '{{{ spec_label }}}: {{{ spec_value }}}',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_hero_style',
			array(
				'label' => __( 'Typography & Colors', 'lakhani-core' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'title_color',
			array(
				'label'     => __( 'Headline Color', 'lakhani-core' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .lk-hero-title' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'accent_color',
			array(
				'label'     => __( 'Italic Accent Color', 'lakhani-core' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .lk-hero-title-italic, {{WRAPPER}} .lk-hero-location-pill' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'headline_typo',
				'selector' => '{{WRAPPER}} .lk-hero-title',
			)
		);

		$this->add_control(
			'desc_color',
			array(
				'label'     => __( 'Description Color', 'lakhani-core' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .lk-hero-desc' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'spec_card_bg',
			array(
				'label'     => __( 'Glass Spec Card Background', 'lakhani-core' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .lk-hero-spec-card' => 'background-color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'scrim_color',
			array(
				'label'     => __( 'Overlay Scrim Tint', 'lakhani-core' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .lk-hero-scrim' => 'background: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'primary_btn_bg',
			array(
				'label'     => __( 'Primary CTA Background', 'lakhani-core' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .lk-hero-actions .lk-btn-primary' => 'background-color: {{VALUE}}; border-color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'primary_btn_text_color',
			array(
				'label'     => __( 'Primary CTA Text Color', 'lakhani-core' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .lk-hero-actions .lk-btn-primary' => 'color: {{VALUE}};' ),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$s       = $this->get_settings_for_display();
		$ext_url = ! empty( $s['exterior_image']['url'] ) ? $s['exterior_image']['url'] : '';
		$int_url = ! empty( $s['interior_image']['url'] ) ? $s['interior_image']['url'] : $ext_url;
		?>
		<section class="lk-hero-showcase">
			<div class="lk-hero-stage" aria-hidden="true">
				<div class="lk-hero-layer lk-hero-layer-exterior" style="background-image:url('<?php echo esc_url( $ext_url ); ?>');"></div>
				<div class="lk-hero-layer lk-hero-layer-interior" style="background-image:url('<?php echo esc_url( $int_url ); ?>');"></div>
			</div>
			<div class="lk-hero-scrim" aria-hidden="true"></div>

			<?php if ( ! empty( $s['hotspot_label'] ) ) : ?>
				<button type="button" class="lk-hero-hotspot">
					<?php echo esc_html( $s['hotspot_label'] ); ?>
				</button>
			<?php endif; ?>

			<div class="lk-container lk-hero-grid">
				<div>
					<?php if ( ! empty( $s['location_badge'] ) ) : ?>
						<div class="lk-hero-location-pill"><?php echo esc_html( $s['location_badge'] ); ?></div>
					<?php endif; ?>

					<h1 class="lk-hero-title">
						<?php echo esc_html( $s['headline_sans'] ); ?>
						<?php if ( ! empty( $s['headline_serif'] ) ) : ?>
							<span class="lk-hero-title-italic"><?php echo esc_html( $s['headline_serif'] ); ?></span>
						<?php endif; ?>
					</h1>

					<?php if ( ! empty( $s['description'] ) ) : ?>
						<p class="lk-hero-desc"><?php echo esc_html( $s['description'] ); ?></p>
					<?php endif; ?>

					<div class="lk-hero-actions">
						<?php if ( ! empty( $s['primary_btn_text'] ) ) : ?>
							<a href="<?php echo esc_url( $s['primary_btn_url']['url'] ?? '/projects/' ); ?>" class="lk-btn lk-btn-primary">
								<?php echo esc_html( $s['primary_btn_text'] ); ?>
							</a>
						<?php endif; ?>
						<?php if ( ! empty( $s['secondary_btn_text'] ) ) : ?>
							<a href="<?php echo esc_url( $s['secondary_btn_url']['url'] ?? '/contact/' ); ?>" class="lk-btn lk-btn-glass">
								<?php echo esc_html( $s['secondary_btn_text'] ); ?>
							</a>
						<?php endif; ?>
					</div>
				</div>

				<?php if ( ! empty( $s['specs_list'] ) ) : ?>
					<aside class="lk-hero-spec-card">
						<div class="lk-hero-spec-head">
							<span class="lk-hero-spec-label"><?php echo esc_html( $s['spec_card_heading'] ); ?></span>
							<button type="button" class="lk-hero-view-toggle"><?php esc_html_e( 'Step Inside', 'lakhani-core' ); ?></button>
						</div>
						<ul class="lk-hero-spec-list">
							<?php foreach ( $s['specs_list'] as $item ) : ?>
								<li>
									<span><?php echo esc_html( $item['spec_label'] ); ?></span>
									<strong><?php echo esc_html( $item['spec_value'] ); ?></strong>
								</li>
							<?php endforeach; ?>
						</ul>
					</aside>
				<?php endif; ?>
			</div>

			<?php if ( ! empty( $s['scroll_cue_text'] ) ) : ?>
				<div class="lk-scroll-cue" aria-hidden="true">
					<span>&darr;</span>
					<span><?php echo esc_html( $s['scroll_cue_text'] ); ?></span>
				</div>
			<?php endif; ?>
		</section>
		<?php
	}
}
