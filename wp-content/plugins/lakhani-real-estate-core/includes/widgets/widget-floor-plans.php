<?php
/**
 * Elementor Widget: Interactive Floor Plans & Unit Types (GM Lakhani Structure)
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Lakhani_Widget_Floor_Plans extends \Elementor\Widget_Base {

	public function get_name() {
		return 'lakhani_floor_plans';
	}

	public function get_title() {
		return __( 'Floor Plans & Unit Types', 'lakhani-core' );
	}

	public function get_icon() {
		return 'eicon-tabs';
	}

	public function get_categories() {
		return array( 'lakhani-estates' );
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_plans',
			array( 'label' => __( 'Floor Plans & Residences', 'lakhani-core' ) )
		);

		$this->add_control(
			'kicker',
			array(
				'label'   => __( 'Section Kicker', 'lakhani-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'ARCHITECTURAL FLOOR PLANS', 'lakhani-core' ),
			)
		);

		$this->add_control(
			'heading',
			array(
				'label'   => __( 'Section Heading', 'lakhani-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Inside GM Lakhani Towers', 'lakhani-core' ),
			)
		);

		$this->add_control(
			'subheading',
			array(
				'label'   => __( 'Supporting Text', 'lakhani-core' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'default' => __( 'Inspect every level from the Basement and 12,154 sq. ft. Ground Floor Showroom to the 3rd Floor Amenities Podium, Typical Residential Suites (Type-A, Type-B, Type-C), and Duplex Penthouses.', 'lakhani-core' ),
			)
		);

		$this->add_control(
			'soft_surface',
			array(
				'label'        => __( 'Soft Pearl Background Surface', 'lakhani-core' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'cta_btn_text',
			array(
				'label'   => __( 'Floor Plan CTA Button Text', 'lakhani-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Enquire About This Layout', 'lakhani-core' ),
			)
		);

		$this->add_control(
			'cta_btn_url',
			array(
				'label'   => __( 'Floor Plan CTA Link', 'lakhani-core' ),
				'type'    => \Elementor\Controls_Manager::URL,
				'default' => array( 'url' => '#contact-inquiry' ),
			)
		);

		$rep = new \Elementor\Repeater();
		$rep->add_control( 'title', array( 'label' => __( 'Tab Title', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Type-A · 4 Bedrooms' ) );
		$rep->add_control( 'group', array( 'label' => __( 'Classification', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Residential Unit Type' ) );
		$rep->add_control( 'area', array( 'label' => __( 'Area / Footprint', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '2,460 sq. ft.' ) );
		$rep->add_control( 'image', array( 'label' => __( 'Floor Plan Image', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::MEDIA ) );
		$rep->add_control( 'details', array( 'label' => __( 'Dimensions / Specs (Label: Value per line)', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => "Bedrooms: 4 En-Suite Bedrooms\nDrawing Room: 15'-0\" x 12'-9\"\nLounge: 12'-6\" x 19'-0\"\nKitchen: 13'-0\" x 9'-0\"" ) );

		$img = function( $f ) {
			return array( 'url' => function_exists( 'lakhani_asset_image_url' ) ? lakhani_asset_image_url( $f ) : '' );
		};

		$this->add_control(
			'plans',
			array(
				'label'   => __( 'Floor Plans List', 'lakhani-core' ),
				'type'    => \Elementor\Controls_Manager::REPEATER,
				'fields'  => $rep->get_controls(),
				'default' => array(
					array(
						'title'   => 'Type-A (4 Bed)',
						'group'   => 'Residential Unit Type',
						'area'    => '2,460 sq. ft.',
						'image'   => $img( 'plan-type-a-4bed-2460sqft.jpg' ),
						'details' => "Layout: 4 Bedrooms, Drawing & Lounge\nLounge: 12'-6\" x 19'-0\"\nDrawing: 15'-0\" x 12'-9\"\nKitchen: 13'-0\" x 9'-0\"\nBalcony & Powder Room: Included",
					),
					array(
						'title'   => 'Type-B (3 Bed)',
						'group'   => 'Residential Unit Type',
						'area'    => '1,580 sq. ft.',
						'image'   => $img( 'plan-type-b-3bed-1580sqft.jpg' ),
						'details' => "Layout: 3 Bedrooms, Drawing & Lounge\nLounge: 12'-0\" x 16'-0\"\nDrawing: 16'-0\" x 11'-6\"\nKitchen: 7'-0\" x 11'-6\"\nBalcony: 6'-5\" Wide",
					),
					array(
						'title'   => 'Type-C (2 Bed)',
						'group'   => 'Residential Unit Type',
						'area'    => '1,220 sq. ft.',
						'image'   => $img( 'plan-type-c-2bed-1220sqft.jpg' ),
						'details' => "Layout: 2 Bedrooms, Drawing & Lounge\nLounge: 12'-0\" x 16'-0\"\nDrawing: 14'-0\" x 11'-0\"\nKitchen: 10'-3\" x 6'-0\"\nBalcony: 6'-5\" Wide",
					),
					array(
						'title'   => 'Ground Floor Showroom',
						'group'   => 'Commercial & Access',
						'area'    => '12,154.00 sq. ft.',
						'image'   => $img( 'plan-ground-floor-showroom.jpg' ),
						'details' => "Flagship Showroom: 142'-0\" x 89'-6\" (Avg.)\nDriveways: 11'-0\" to 18'-0\" Wide\nParking: Covered Car & Bike Bays\nSub-Station: Dedicated 27'-0\" x 13'-6\"",
					),
					array(
						'title'   => '3rd Floor Amenities',
						'group'   => 'Recreation & Residences',
						'area'    => 'Podium Level',
						'image'   => $img( 'plan-3rd-floor-amenities.jpg' ),
						'details' => "Swimming Pool: 43'-0\" x 17'-9\" + Deck\nFitness Center: Male & Female (26'-9\" x 14'-0\")\nChildren's Play Area: 29'-0\" x 42'-9\"\nLandscaped Sitting Areas: Central Courtyard",
					),
					array(
						'title'   => '4th–11th Typical',
						'group'   => 'Residential Tower Levels',
						'area'    => '8 Residential Floors',
						'image'   => $img( 'plan-4th-11th-typical.jpg' ),
						'details' => "Configuration: Twin Symmetrical Wings\nUnit Mix: Type-A, Type-B & Type-C\nCorridors: 9'-6\" & 6'-0\" Wide Passages\nVertical Core: Passenger + Cargo Lifts",
					),
					array(
						'title'   => '12th–13th Penthouses',
						'group'   => 'Luxury Duplex Levels',
						'area'    => 'DUP-A, A1, B & C',
						'image'   => $img( 'plan-12th-penthouse-1.jpg' ),
						'details' => "Levels: 12th (Level-1) & 13th (Level-2)\nOutdoor Living: Private Landscaped Terraces\nWater Feature: Private Plunge Pools\nAccess: Double-Height Duplex Staircases",
					),
					array(
						'title'   => 'Basement & Parking',
						'group'   => 'Substructure & Podiums',
						'area'    => 'Basement + 1st & 2nd Floors',
						'image'   => $img( 'plan-basement-floor.jpg' ),
						'details' => "Driveways: 18'-0\" Two-Way Ramps\nUtilities: Dual Underground Water Tanks\nLifts: High-Speed Passenger + Cargo Lifts\n1st & 2nd Floor: Multi-Level Podium Parking",
					),
				),
				'title_field' => '{{{ title }}} ({{{ area }}})',
			)
		);

		$this->end_controls_section();

		Lakhani_Widget_Style_Helper::add_section_style_controls(
			$this,
			array(
				'card'   => '{{WRAPPER}} .lk-plan-panel',
				'button' => '{{WRAPPER}} .lk-plan-specs .lk-btn',
			)
		);
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		$plans_formatted = array();
		foreach ( (array) $s['plans'] as $p ) {
			$plans_formatted[] = array(
				'title'     => $p['title'],
				'group'     => $p['group'],
				'area'      => $p['area'],
				'details'   => $p['details'],
				'image_id'  => $p['image']['id'] ?? 0,
				'image_url' => $p['image']['url'] ?? '',
			);
		}
		$sec_cls = ( 'yes' === ( $s['soft_surface'] ?? 'yes' ) ) ? 'lk-section lk-section-soft' : 'lk-section';
		?>
		<section class="<?php echo esc_attr( $sec_cls ); ?>" id="floor-plans-section">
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
				if ( function_exists( 'lakhani_render_floor_plans_markup' ) ) {
					lakhani_render_floor_plans_markup(
						$plans_formatted,
						$s['cta_btn_url']['url'] ?? '#contact-inquiry',
						$s['cta_btn_text'] ?? __( 'Enquire About This Layout', 'lakhani-core' )
					);
				}
				?>
			</div>
		</section>
		<?php
	}
}
