<?php
/**
 * Elementor Widget: Editorial Masonry Gallery with Lightbox
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Lakhani_Widget_Masonry_Gallery extends \Elementor\Widget_Base {

	public function get_name() { return 'lakhani_masonry_gallery'; }
	public function get_title() { return __( 'Architectural Masonry Gallery', 'lakhani-core' ); }
	public function get_icon() { return 'eicon-gallery-masonry'; }
	public function get_categories() { return array( 'lakhani-estates' ); }

	protected function register_controls() {
		$this->start_controls_section( 'section_gallery', array( 'label' => __( 'Gallery Images', 'lakhani-core' ) ) );

		$this->add_control( 'kicker', array( 'label' => __( 'Kicker', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'PROJECT GALLERY', 'lakhani-core' ) ) );
		$this->add_control( 'heading', array( 'label' => __( 'Heading', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Architecture, Interiors & Amenities', 'lakhani-core' ) ) );

		$img = function( $f ) {
			return array( 'url' => function_exists( 'lakhani_asset_image_url' ) ? lakhani_asset_image_url( $f ) : '' );
		};

		$rep = new \Elementor\Repeater();
		$rep->add_control( 'image', array( 'label' => __( 'Image', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::MEDIA ) );
		$rep->add_control( 'caption', array( 'label' => __( 'Caption', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'GM Lakhani Towers' ) );

		$this->add_control(
			'items',
			array(
				'label'   => __( 'Gallery Items', 'lakhani-core' ),
				'type'    => \Elementor\Controls_Manager::REPEATER,
				'fields'  => $rep->get_controls(),
				'default' => array(
					array( 'image' => $img( 'hero-twilight-towers.jpg' ), 'caption' => 'Twilight Facade — GM Lakhani Towers' ),
					array( 'image' => $img( 'interior-master-bedroom.jpg' ), 'caption' => 'Master Bedroom & Walk-In Closet' ),
					array( 'image' => $img( 'amenity-penthouse-pool.jpg' ), 'caption' => 'Penthouse Sunset Pool & Deck' ),
					array( 'image' => $img( 'interior-dining-suite.jpg' ), 'caption' => 'Open-Plan Dining & Lounge' ),
					array( 'image' => $img( 'commercial-retail-showroom.jpg' ), 'caption' => 'Ground Floor Flagship Showroom' ),
					array( 'image' => $img( 'amenity-podium-courtyard.jpg' ), 'caption' => '3rd Floor Landscaped Podium Pool' ),
					array( 'image' => $img( 'interior-duplex-staircase.jpg' ), 'caption' => 'Duplex Floating Marble Staircase' ),
					array( 'image' => $img( 'amenity-fitness-center.jpg' ), 'caption' => 'Male & Female Fitness Center' ),
					array( 'image' => $img( 'amenity-prayer-hall.jpg' ), 'caption' => 'Dedicated Prayer Hall / Masjid' ),
				),
				'title_field' => '{{{ caption }}}',
			)
		);

		$this->end_controls_section();

		Lakhani_Widget_Style_Helper::add_section_style_controls(
			$this,
			array( 'card' => '{{WRAPPER}} .lk-masonry-item' )
		);
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		?>
		<section class="lk-section">
			<div class="lk-container">
				<span class="lk-kicker"><?php echo esc_html( $s['kicker'] ); ?></span>
				<h2 class="lk-section-heading" style="margin-bottom:34px;"><?php echo esc_html( $s['heading'] ); ?></h2>
				<div class="lk-masonry-grid">
					<?php foreach ( (array) $s['items'] as $item ) :
						$url = $item['image']['url'] ?? '';
						if ( ! $url ) continue;
						?>
						<div class="lk-masonry-item" data-lk-lightbox="<?php echo esc_url( $url ); ?>" data-lk-caption="<?php echo esc_attr( $item['caption'] ); ?>" data-lk-reveal>
							<img src="<?php echo esc_url( $url ); ?>" alt="<?php echo esc_attr( $item['caption'] ); ?>" loading="lazy">
							<?php if ( ! empty( $item['caption'] ) ) : ?>
								<div class="lk-masonry-caption"><?php echo esc_html( $item['caption'] ); ?></div>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
		<?php
	}
}
