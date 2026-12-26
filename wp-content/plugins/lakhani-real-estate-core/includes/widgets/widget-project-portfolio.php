<?php
/**
 * Elementor Widget: Dynamic Project Portfolio Grid (with Category Filtering)
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Lakhani_Widget_Project_Portfolio extends \Elementor\Widget_Base {

	public function get_name() {
		return 'lakhani_project_portfolio';
	}

	public function get_title() {
		return __( 'Project Portfolio Grid', 'lakhani-core' );
	}

	public function get_icon() {
		return 'eicon-posts-grid';
	}

	public function get_categories() {
		return array( 'lakhani-estates' );
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_query',
			array( 'label' => __( 'Portfolio Header & Query', 'lakhani-core' ) )
		);

		$this->add_control(
			'kicker',
			array(
				'label'   => __( 'Section Kicker', 'lakhani-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'DEVELOPMENT PORTFOLIO', 'lakhani-core' ),
			)
		);

		$this->add_control(
			'heading',
			array(
				'label'   => __( 'Section Heading', 'lakhani-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Signature Developments', 'lakhani-core' ),
			)
		);

		$this->add_control(
			'subheading',
			array(
				'label'   => __( 'Supporting Text', 'lakhani-core' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'default' => __( 'Explore our flagship GM Lakhani Towers alongside clearly marked sample residential, commercial, and mixed-use developments.', 'lakhani-core' ),
			)
		);

		$this->add_control(
			'category_filter',
			array(
				'label'   => __( 'Filter to Category (Optional)', 'lakhani-core' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => '',
				'options' => array(
					''                    => __( 'All Categories', 'lakhani-core' ),
					'residential'         => __( 'Residential', 'lakhani-core' ),
					'commercial'          => __( 'Commercial', 'lakhani-core' ),
					'mixed-use'           => __( 'Mixed-Use', 'lakhani-core' ),
					'luxury-developments' => __( 'Luxury Developments', 'lakhani-core' ),
				),
			)
		);

		$this->add_control(
			'columns',
			array(
				'label'   => __( 'Grid Columns', 'lakhani-core' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => '3',
				'options' => array(
					'2' => __( '2 Columns', 'lakhani-core' ),
					'3' => __( '3 Columns', 'lakhani-core' ),
				),
			)
		);

		$this->add_control(
			'posts_per_page',
			array(
				'label'   => __( 'Max Projects to Show', 'lakhani-core' ),
				'type'    => \Elementor\Controls_Manager::NUMBER,
				'default' => 6,
				'min'     => 1,
				'max'     => 24,
			)
		);

		$this->add_control(
			'show_filters',
			array(
				'label'        => __( 'Show Interactive Filter Pills', 'lakhani-core' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'button_text',
			array(
				'label'   => __( 'Card Button Label', 'lakhani-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'View Details', 'lakhani-core' ),
			)
		);

		$this->end_controls_section();

		Lakhani_Widget_Style_Helper::add_section_style_controls(
			$this,
			array(
				'card'   => '{{WRAPPER}} .lk-project-card',
				'button' => '{{WRAPPER}} .lk-filter-pill.is-active',
			)
		);
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		?>
		<section class="lk-section" id="portfolio-section">
			<div class="lk-container">
				<?php if ( ! empty( $s['kicker'] ) ) : ?>
					<span class="lk-kicker"><?php echo esc_html( $s['kicker'] ); ?></span>
				<?php endif; ?>
				<?php if ( ! empty( $s['heading'] ) ) : ?>
					<h2 class="lk-section-heading"><?php echo esc_html( $s['heading'] ); ?></h2>
				<?php endif; ?>
				<?php if ( ! empty( $s['subheading'] ) ) : ?>
					<p class="lk-lead" style="margin-bottom:32px;"><?php echo esc_html( $s['subheading'] ); ?></p>
				<?php endif; ?>

				<?php
				if ( function_exists( 'lakhani_render_portfolio_grid_markup' ) ) {
					lakhani_render_portfolio_grid_markup(
						array(
							'category'       => $s['category_filter'],
							'columns'        => intval( $s['columns'] ),
							'posts_per_page' => intval( $s['posts_per_page'] ),
							'show_filters'   => ( 'yes' === $s['show_filters'] ),
							'button_text'    => $s['button_text'],
						)
					);
				}
				?>
			</div>
		</section>
		<?php
	}
}
