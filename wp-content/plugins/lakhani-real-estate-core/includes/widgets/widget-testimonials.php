<?php
/**
 * Elementor Widget: Sample Client Testimonials (Clearly Marked Editable Placeholders)
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Lakhani_Widget_Testimonials extends \Elementor\Widget_Base {

	public function get_name() { return 'lakhani_testimonials'; }
	public function get_title() { return __( 'Client Testimonials', 'lakhani-core' ); }
	public function get_icon() { return 'eicon-testimonial-carousel'; }
	public function get_categories() { return array( 'lakhani-estates' ); }

	protected function register_controls() {
		$this->start_controls_section( 'section_testimonials', array( 'label' => __( 'Testimonials', 'lakhani-core' ) ) );

		$this->add_control( 'kicker', array( 'label' => __( 'Kicker', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'CLIENT PERSPECTIVES (SAMPLE PLACEHOLDERS)', 'lakhani-core' ) ) );
		$this->add_control( 'heading', array( 'label' => __( 'Heading', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Trusted by Homeowners & Brands', 'lakhani-core' ) ) );

		$rep = new \Elementor\Repeater();
		$rep->add_control( 'badge', array( 'label' => __( 'Tag', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Sample Testimonial Placeholder' ) );
		$rep->add_control( 'quote', array( 'label' => __( 'Testimonial Quote', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => 'Replace this sample quote in Elementor with verified buyer feedback once available.' ) );
		$rep->add_control( 'author_name', array( 'label' => __( 'Client Name (Placeholder)', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '[Client Name Placeholder]' ) );
		$rep->add_control( 'author_role', array( 'label' => __( 'Designation (Placeholder)', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '[Residential Unit Buyer — Sample]' ) );
		$rep->add_control( 'avatar', array( 'label' => __( 'Optional Profile Image', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::MEDIA ) );

		$this->add_control(
			'items',
			array(
				'label'   => __( 'Testimonials List', 'lakhani-core' ),
				'type'    => \Elementor\Controls_Manager::REPEATER,
				'fields'  => $rep->get_controls(),
				'default' => array(
					array(
						'badge'       => 'Sample Placeholder · Residential',
						'quote'       => '“The separation between podium parking, the 3rd-floor family amenity deck, and the residential suites stood out immediately when reviewing the floor plans.”',
						'author_name' => 'A. Khan [Sample Client Name]',
						'author_role' => 'Prospective 4-Bed Resident [Placeholder]',
					),
					array(
						'badge'       => 'Sample Placeholder · Commercial',
						'quote'       => '“Having a contiguous 12,154 sq. ft. ground-floor showroom footprint with dedicated wide driveways gives retail brands rare visibility and access.”',
						'author_name' => 'S. Siddiqui [Sample Client Name]',
						'author_role' => 'Retail Brand Director [Placeholder]',
					),
					array(
						'badge'       => 'Sample Placeholder · Architecture',
						'quote'       => '“The duplex penthouse floor plates with private terraces and plunge pools reflect thoughtful spatial planning across every level.”',
						'author_name' => 'M. Raza [Sample Client Name]',
						'author_role' => 'Private Investor [Placeholder]',
					),
				),
				'title_field' => '{{{ author_name }}}',
			)
		);

		$this->end_controls_section();

		Lakhani_Widget_Style_Helper::add_section_style_controls(
			$this,
			array(
				'card' => '{{WRAPPER}} .lk-testimonial-card',
				'body' => '{{WRAPPER}} .lk-testimonial-quote',
			)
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
				</div>
				<div class="lk-testimonials-grid">
					<?php foreach ( (array) $s['items'] as $item ) :
						$initials = strtoupper( substr( preg_replace( '/[^A-Za-z]/', '', $item['author_name'] ), 0, 2 ) ?: 'CL' );
						$av_url   = $item['avatar']['url'] ?? '';
						?>
						<article class="lk-testimonial-card" data-lk-reveal>
							<div>
								<div class="lk-testimonial-badge"><?php echo esc_html( $item['badge'] ); ?></div>
								<blockquote class="lk-testimonial-quote"><?php echo esc_html( $item['quote'] ); ?></blockquote>
							</div>
							<div class="lk-testimonial-author">
								<div class="lk-testimonial-avatar">
									<?php if ( $av_url ) : ?>
										<img src="<?php echo esc_url( $av_url ); ?>" alt="<?php echo esc_attr( $item['author_name'] ); ?>">
									<?php else : ?>
										<?php echo esc_html( $initials ); ?>
									<?php endif; ?>
								</div>
								<div>
									<strong><?php echo esc_html( $item['author_name'] ); ?></strong>
									<span><?php echo esc_html( $item['author_role'] ); ?></span>
								</div>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
		<?php
	}
}
