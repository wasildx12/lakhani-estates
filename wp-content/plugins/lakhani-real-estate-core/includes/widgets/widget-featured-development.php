<?php
/**
 * Elementor Widget: Featured Development Spotlight
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Lakhani_Widget_Featured_Development extends \Elementor\Widget_Base {

	public function get_name() {
		return 'lakhani_featured_development';
	}

	public function get_title() {
		return __( 'Featured Development Spotlight', 'lakhani-core' );
	}

	public function get_icon() {
		return 'eicon-featured-image';
	}

	public function get_categories() {
		return array( 'lakhani-estates' );
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_content',
			array( 'label' => __( 'Featured Project Content', 'lakhani-core' ) )
		);

		$this->add_control(
			'kicker',
			array(
				'label'   => __( 'Section Kicker', 'lakhani-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'FLAGSHIP DEVELOPMENT', 'lakhani-core' ),
			)
		);

		$this->add_control(
			'project_name',
			array(
				'label'   => __( 'Project Name', 'lakhani-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'GM Lakhani Towers', 'lakhani-core' ),
			)
		);

		$this->add_control(
			'project_location',
			array(
				'label'   => __( 'Location Badge', 'lakhani-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Prime Boulevard Corridor [Editable Address]', 'lakhani-core' ),
			)
		);

		$this->add_control(
			'project_category',
			array(
				'label'   => __( 'Category & Status Tag', 'lakhani-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Mixed-Use · Residential & Commercial · Ongoing', 'lakhani-core' ),
			)
		);

		$this->add_control(
			'description',
			array(
				'label'   => __( 'Editorial Description', 'lakhani-core' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'default' => __( 'A landmark twin-tower architectural address by Diamond Builders & Ali Lakhani Builders. Rising across Basement, Ground Floor Showroom (12,154 sq. ft.), two podium parking levels, a dedicated 3rd-floor recreational amenities deck, eight residential floors of Type-A, Type-B & Type-C apartments, and double-level luxury penthouse duplexes.', 'lakhani-core' ),
			)
		);

		$default_img = function_exists( 'lakhani_asset_image_url' ) ? lakhani_asset_image_url( 'exterior-daytime-towers.jpg' ) : '';
		$this->add_control(
			'image',
			array(
				'label'   => __( 'Project Photograph', 'lakhani-core' ),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'default' => array( 'url' => $default_img ),
			)
		);

		$rep = new \Elementor\Repeater();
		$rep->add_control( 'stat_value', array( 'label' => __( 'Metric / Headline', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '13 Floors' ) );
		$rep->add_control( 'stat_label', array( 'label' => __( 'Caption', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Plus Basement & Podium' ) );

		$this->add_control(
			'highlights',
			array(
				'label'   => __( 'Project Highlights', 'lakhani-core' ),
				'type'    => \Elementor\Controls_Manager::REPEATER,
				'fields'  => $rep->get_controls(),
				'default' => array(
					array( 'stat_value' => '12,154 sq.ft.', 'stat_label' => 'Ground Floor Flagship Showroom' ),
					array( 'stat_value' => '1,220–2,460', 'stat_label' => 'Sq.Ft. 2, 3 & 4 Bed Apartments' ),
					array( 'stat_value' => '3rd Floor Deck', 'stat_label' => 'Pool, Gym & Kids Play Area' ),
					array( 'stat_value' => '12th–13th Floor', 'stat_label' => 'Duplex Penthouses w/ Plunge Pools' ),
				),
				'title_field' => '{{{ stat_value }}} — {{{ stat_label }}}',
			)
		);

		$this->add_control(
			'cta_text',
			array(
				'label'   => __( 'Explore Button Text', 'lakhani-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Explore Project', 'lakhani-core' ),
			)
		);

		$this->add_control(
			'cta_url',
			array(
				'label'   => __( 'Explore Button URL', 'lakhani-core' ),
				'type'    => \Elementor\Controls_Manager::URL,
				'default' => array( 'url' => '/projects/gm-lakhani-towers/' ),
			)
		);

		$this->end_controls_section();

		Lakhani_Widget_Style_Helper::add_section_style_controls(
			$this,
			array( 'card' => '{{WRAPPER}} .lk-highlight-item' )
		);
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		?>
		<section class="lk-section">
			<div class="lk-container lk-featured-split">
				<div class="lk-featured-media" data-lk-reveal>
					<?php if ( ! empty( $s['image']['url'] ) ) : ?>
						<img src="<?php echo esc_url( $s['image']['url'] ); ?>" alt="<?php echo esc_attr( $s['project_name'] ); ?>" loading="lazy">
					<?php endif; ?>
					<div class="lk-featured-badge-bar">
						<?php if ( ! empty( $s['project_category'] ) ) : ?>
							<span class="lk-glass-tag"><?php echo esc_html( $s['project_category'] ); ?></span>
						<?php endif; ?>
						<?php if ( ! empty( $s['project_location'] ) ) : ?>
							<span class="lk-glass-tag"><?php echo esc_html( $s['project_location'] ); ?></span>
						<?php endif; ?>
					</div>
				</div>

				<div data-lk-reveal>
					<?php if ( ! empty( $s['kicker'] ) ) : ?>
						<span class="lk-kicker"><?php echo esc_html( $s['kicker'] ); ?></span>
					<?php endif; ?>
					<h2 class="lk-section-heading"><?php echo esc_html( $s['project_name'] ); ?></h2>
					<p class="lk-lead"><?php echo esc_html( $s['description'] ); ?></p>

					<?php if ( ! empty( $s['highlights'] ) ) : ?>
						<div class="lk-highlights-grid">
							<?php foreach ( $s['highlights'] as $hl ) : ?>
								<div class="lk-highlight-item">
									<strong><?php echo esc_html( $hl['stat_value'] ); ?></strong>
									<span><?php echo esc_html( $hl['stat_label'] ); ?></span>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

					<?php if ( ! empty( $s['cta_text'] ) ) : ?>
						<a href="<?php echo esc_url( $s['cta_url']['url'] ?? '#' ); ?>" class="lk-btn lk-btn-primary">
							<?php echo esc_html( $s['cta_text'] ); ?> &rarr;
						</a>
					<?php endif; ?>
				</div>
			</div>
		</section>
		<?php
	}
}
