<?php
/**
 * One-Click GM Lakhani Towers Demo Setup & Elementor Page Builder Populator
 *
 * Imports extracted PDF images into WordPress Media Library, configures Elementor
 * Global Kit colors/typography, creates Header/Footer/Single Project templates,
 * seeds GM Lakhani Towers + sample projects, builds all 9 Elementor pages, and wires menus.
 *
 * @package Lakhani_Real_Estate_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Lakhani_Demo_Importer {

	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'register_admin_page' ) );
		add_action( 'admin_post_lakhani_run_demo_import', array( __CLASS__, 'handle_import_request' ) );
	}

	public static function register_admin_page() {
		add_theme_page(
			__( 'GM Lakhani Setup', 'lakhani-core' ),
			__( 'GM Lakhani Setup', 'lakhani-core' ),
			'manage_options',
			'lakhani-demo-setup',
			array( __CLASS__, 'render_admin_page' )
		);
	}

	public static function render_admin_page() {
		$imported = get_option( 'lakhani_demo_imported_at', '' );
		$status   = isset( $_GET['lk_status'] ) ? sanitize_text_field( wp_unslash( $_GET['lk_status'] ) ) : '';
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'GM Lakhani Estates — One-Click Website Setup', 'lakhani-core' ); ?></h1>

			<?php if ( 'success' === $status ) : ?>
				<div class="notice notice-success is-dismissible">
					<p><strong><?php esc_html_e( 'Setup complete!', 'lakhani-core' ); ?></strong> <?php esc_html_e( 'All 29 GM Lakhani Towers images, Projects, 9 Elementor-editable Pages, Global Kit Colors/Fonts, Header/Footer Templates, and Navigation Menus have been installed.', 'lakhani-core' ); ?></p>
				</div>
			<?php endif; ?>

			<div style="background:#fff;border:1px solid #dcdcde;border-radius:10px;padding:24px;max-width:860px;margin-top:20px;">
				<h2 style="margin-top:0;"><?php esc_html_e( 'What This Installer Sets Up Automatically', 'lakhani-core' ); ?></h2>
				<ul style="list-style:disc;padding-left:20px;line-height:1.7;">
					<li><strong><?php esc_html_e( 'Media Library:', 'lakhani-core' ); ?></strong> <?php esc_html_e( 'Imports all 29 architectural renders, interior shots, amenity visuals, and floor plans extracted from the GM Lakhani Towers PDFs.', 'lakhani-core' ); ?></li>
					<li><strong><?php esc_html_e( 'Elementor Global Kit:', 'lakhani-core' ); ?></strong> <?php esc_html_e( 'Configures the GM Lakhani Logo Color Combo: Pure White (#FFFFFF), Soft Pearl (#F7F8FB), Blush Alabaster (#FAF6F8), GM Lakhani Maroon (#600040), GM Lakhani Royal Ink (#002060), DM Serif Display & Inter.', 'lakhani-core' ); ?></li>
					<li><strong><?php esc_html_e( 'Flagship & Sample Projects:', 'lakhani-core' ); ?></strong> <?php esc_html_e( 'Creates GM Lakhani Towers (with all 11 floor plans, specs, amenities & gallery) plus clearly labeled sample projects.', 'lakhani-core' ); ?></li>
					<li><strong><?php esc_html_e( '9 Full Elementor Pages:', 'lakhani-core' ); ?></strong> <?php esc_html_e( 'Home (13 sections), Projects, Residential, Commercial, About Us, Locations, Contact, Privacy Policy, and Terms & Conditions.', 'lakhani-core' ); ?></li>
					<li><strong><?php esc_html_e( 'Header, Footer & Single Project Templates:', 'lakhani-core' ); ?></strong> <?php esc_html_e( 'Created inside Elementor → Templates and assigned automatically (works with Free Elementor!).', 'lakhani-core' ); ?></li>
				</ul>

				<?php if ( ! did_action( 'elementor/loaded' ) ) : ?>
					<div class="notice notice-warning inline">
						<p><?php esc_html_e( 'Note: Install & activate the free Elementor plugin first so you can visually edit every page right away.', 'lakhani-core' ); ?></p>
					</div>
				<?php endif; ?>

				<?php if ( $imported ) : ?>
					<p><em><?php printf( esc_html__( 'Last imported: %s', 'lakhani-core' ), esc_html( $imported ) ); ?></em></p>
				<?php endif; ?>

				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin-top:20px;">
					<?php wp_nonce_field( 'lakhani_demo_import_action', 'lakhani_demo_nonce' ); ?>
					<input type="hidden" name="action" value="lakhani_run_demo_import">
					<button type="submit" class="button button-primary button-hero">
						<?php echo $imported ? esc_html__( 'Re-Run Demo Setup (Safe Idempotent Update)', 'lakhani-core' ) : esc_html__( 'Install GM Lakhani Website & Elementor Content', 'lakhani-core' ); ?>
					</button>
				</form>
			</div>
		</div>
		<?php
	}

	public static function handle_import_request() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Unauthorized', 'lakhani-core' ) );
		}
		check_admin_referer( 'lakhani_demo_import_action', 'lakhani_demo_nonce' );

		self::run_full_import();

		wp_safe_redirect( admin_url( 'themes.php?page=lakhani-demo-setup&lk_status=success' ) );
		exit;
	}

	public static function run_full_import() {
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';

		// Ensure taxonomies & terms exist
		Lakhani_Project_CPT::register_post_type_and_taxonomies();
		Lakhani_Project_CPT::seed_default_terms();

		// 1. Import images from theme assets/images/gm-lakhani/
		$media = self::import_theme_images();

		// 2. Configure Elementor Global Kit
		self::configure_elementor_kit();

		// 3. Create Flagship & Sample Projects
		$project_ids = self::create_sample_projects( $media );

		// 4. Create Elementor Library Templates (Header, Footer, Single Project)
		self::create_elementor_templates();

		// 5. Create 9 Elementor Pages
		$page_ids = self::create_elementor_pages( $media );

		// 6. Set Static Homepage & Permalinks
		if ( ! empty( $page_ids['home'] ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $page_ids['home'] );
		}

		// 7. Create & Assign Navigation Menus
		self::create_navigation_menus( $page_ids );

		update_option( 'lakhani_demo_imported_at', current_time( 'mysql' ) );
		flush_rewrite_rules();
	}

	private static function import_theme_images() {
		$dir = trailingslashit( get_template_directory() ) . 'assets/images/gm-lakhani/';
		$map = array();
		if ( ! is_dir( $dir ) ) {
			return $map;
		}

		$files = glob( $dir . '*.{jpg,png}', GLOB_BRACE );
		if ( ! $files ) {
			return $map;
		}

		foreach ( $files as $file_path ) {
			$basename = basename( $file_path );
			$slug     = pathinfo( $basename, PATHINFO_FILENAME );

			// Check if already imported
			$existing = get_posts(
				array(
					'post_type'      => 'attachment',
					'meta_key'       => '_lk_asset_slug',
					'meta_value'     => $slug,
					'posts_per_page' => 1,
					'fields'         => 'ids',
				)
			);

			if ( ! empty( $existing ) ) {
				$att_id = $existing[0];
			} else {
				$upload = wp_upload_bits( $basename, null, file_get_contents( $file_path ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
				if ( ! empty( $upload['error'] ) ) {
					continue;
				}
				$wp_filetype = wp_check_filetype( $basename, null );
				$title       = ucwords( str_replace( '-', ' ', $slug ) );
				$attachment  = array(
					'post_mime_type' => $wp_filetype['type'],
					'post_title'     => $title,
					'post_content'   => '',
					'post_status'    => 'inherit',
				);
				$att_id = wp_insert_attachment( $attachment, $upload['file'] );
				if ( ! is_wp_error( $att_id ) ) {
					$attach_data = wp_generate_attachment_metadata( $att_id, $upload['file'] );
					wp_update_attachment_metadata( $att_id, $attach_data );
					update_post_meta( $att_id, '_lk_asset_slug', $slug );
					update_post_meta( $att_id, '_wp_attachment_image_alt', $title );
				}
			}

			if ( $att_id && ! is_wp_error( $att_id ) ) {
				$map[ $basename ] = array(
					'id'  => $att_id,
					'url' => wp_get_attachment_url( $att_id ),
				);
			}
		}

		return $map;
	}

	private static function configure_elementor_kit() {
		$kit_id = absint( get_option( 'elementor_active_kit', 0 ) );
		if ( ! $kit_id ) {
			$kit_id = wp_insert_post(
				array(
					'post_type'   => 'elementor_library',
					'post_status' => 'publish',
					'post_title'  => 'Lakhani Default Kit',
				)
			);
			update_post_meta( $kit_id, '_elementor_template_type', 'kit' );
			update_option( 'elementor_active_kit', $kit_id );
		}

		$kit_settings = array(
			'system_colors' => array(
				array( '_id' => 'primary', 'title' => 'GM Lakhani Royal Ink', 'color' => '#002060' ),
				array( '_id' => 'secondary', 'title' => 'Graphite Body', 'color' => '#2B3038' ),
				array( '_id' => 'text', 'title' => 'Body Text', 'color' => '#2B3038' ),
				array( '_id' => 'accent', 'title' => 'GM Lakhani Maroon', 'color' => '#600040' ),
			),
			'custom_colors' => array(
				array( '_id' => 'lk_canvas', 'title' => 'Pure White Canvas', 'color' => '#FFFFFF' ),
				array( '_id' => 'lk_surface_soft', 'title' => 'Soft Pearl Surface', 'color' => '#F7F8FB' ),
				array( '_id' => 'lk_surface_alt', 'title' => 'Blush Alabaster Band', 'color' => '#FAF6F8' ),
			),
			'system_typography' => array(
				array( '_id' => 'primary', 'title' => 'Display Serif', 'typography_typography' => 'custom', 'typography_font_family' => 'DM Serif Display', 'typography_font_weight' => '400' ),
				array( '_id' => 'secondary', 'title' => 'Editorial Serif', 'typography_typography' => 'custom', 'typography_font_family' => 'Cormorant Garamond', 'typography_font_weight' => '600' ),
				array( '_id' => 'text', 'title' => 'Body Sans', 'typography_typography' => 'custom', 'typography_font_family' => 'Inter', 'typography_font_weight' => '400' ),
				array( '_id' => 'accent', 'title' => 'UI Accent', 'typography_typography' => 'custom', 'typography_font_family' => 'Inter', 'typography_font_weight' => '600' ),
			),
			'container_width' => array( 'unit' => 'px', 'size' => 1280 ),
		);
		update_post_meta( $kit_id, '_elementor_page_settings', $kit_settings );
	}

	private static function upsert_post_by_slug( $slug, $args ) {
		$existing = get_page_by_path( $slug, OBJECT, $args['post_type'] );
		if ( $existing ) {
			$args['ID'] = $existing->ID;
			return wp_update_post( $args );
		}
		$args['post_name'] = $slug;
		return wp_insert_post( $args );
	}

	private static function create_sample_projects( $media ) {
		$img_id  = function( $fn ) use ( $media ) { return $media[ $fn ]['id'] ?? 0; };

		// 1. Flagship Project: GM Lakhani Towers (Exact PDF Structure)
		$gm_id = self::upsert_post_by_slug(
			'gm-lakhani-towers',
			array(
				'post_type'    => 'lakhani_project',
				'post_status'  => 'publish',
				'post_title'   => 'GM Lakhani Towers',
				'post_excerpt' => 'Flagship twin-tower residential & commercial development by Diamond Builders & Ali Lakhani Builders featuring a 12,154 sq. ft. showroom, 3rd-floor recreation deck, 2–4 bed apartments, and duplex penthouses.',
				'post_content' => '<p><strong>GM Lakhani Towers</strong> is a flagship mixed-use twin-tower development presented by <strong>Diamond Builders</strong> and <strong>Ali Lakhani Builders</strong>. Designed to separate public retail convenience from private residential serenity, the architectural layout spans a Basement, Ground Floor Flagship Showroom (12,154.00 sq. ft.), two dedicated Podium Parking Levels (1st & 2nd Floors), an expansive 3rd Floor Lifestyle Amenities Podium, eight typical residential floors (4th to 11th), and two crowning Penthouse Duplex levels (12th & 13th Floors).</p><p><em>Note: Address, pricing, and completion timelines are editable placeholders inside WordPress Admin → Projects → GM Lakhani Towers.</em></p>',
				'menu_order'   => 1,
			)
		);

		if ( $gm_id ) {
			if ( $img_id( 'hero-twilight-towers.jpg' ) ) {
				set_post_thumbnail( $gm_id, $img_id( 'hero-twilight-towers.jpg' ) );
			}
			wp_set_object_terms( $gm_id, array( 'Mixed-Use', 'Residential', 'Luxury Developments' ), 'project_category' );
			wp_set_object_terms( $gm_id, array( 'Ongoing' ), 'project_status' );
			wp_set_object_terms( $gm_id, array( 'Main Boulevard Corridor (Sample)' ), 'project_location' );

			update_post_meta( $gm_id, '_lk_subtitle', 'Twin-Tower Mixed-Use Residential & Flagship Commercial Landmark' );
			update_post_meta( $gm_id, '_lk_builder', 'Diamond Builders & Ali Lakhani Builders' );
			update_post_meta( $gm_id, '_lk_location_label', 'Main Boulevard Corridor — [Insert Official Address]' );
			update_post_meta( $gm_id, '_lk_floors_label', 'Basement + Ground + 13 Floors' );
			update_post_meta( $gm_id, '_lk_area_range', '1,220 – 2,460 sq. ft. + Duplex Penthouses' );
			update_post_meta( $gm_id, '_lk_commercial_info', '12,154.00 sq. ft. Ground Floor Flagship Showroom' );
			update_post_meta( $gm_id, '_lk_is_placeholder', '0' );

			update_post_meta(
				$gm_id,
				'_lk_highlights',
				array(
					'Ground Floor Showroom: 142\'-0" x 89\'-6" (Avg.) — 12,154.00 SFT',
					'3rd Floor Podium Pool (43\'-0" x 17\'-9"), Gym & Kids Play Area',
					'Type-A (4 Bed · 2,460 sq. ft.), Type-B (3 Bed · 1,580 sq. ft.), Type-C (2 Bed · 1,220 sq. ft.)',
					'12th & 13th Floor Duplex Penthouses (DUP-A, A1, B, C) with Private Plunge Pools & Terraces',
					'Multi-Level Parking across Basement, Ground, 1st & 2nd Floors with 18\'-0" Driveways',
					'Dedicated Prayer Hall (Masjid), Passenger & Cargo Lifts, and Sub-Station Infrastructure',
				)
			);

			update_post_meta(
				$gm_id,
				'_lk_specs',
				array(
					array( 'label' => 'Developers', 'value' => 'Diamond Builders & Ali Lakhani Builders' ),
					array( 'label' => 'Tower Configuration', 'value' => 'Basement + Ground + 13 Floors (Twin Towers)' ),
					array( 'label' => 'Ground Floor Showroom', 'value' => '12,154.00 sq. ft. (142\'-0" x 89\'-6" Avg.)' ),
					array( 'label' => 'Type-A Residence', 'value' => '4 Bedrooms, Drawing & Lounge — 2,460 sq. ft.' ),
					array( 'label' => 'Type-B Residence', 'value' => '3 Bedrooms, Drawing & Lounge — 1,580 sq. ft.' ),
					array( 'label' => 'Type-C Residence', 'value' => '2 Bedrooms, Drawing & Lounge — 1,220 sq. ft.' ),
					array( 'label' => 'Penthouse Levels', 'value' => '12th & 13th Floors (DUP-A, DUP-A1, DUP-B, DUP-C)' ),
					array( 'label' => '3rd Floor Pool & Gym', 'value' => 'Pool 43\'-0" x 17\'-9" | Gym 26\'-9" x 14\'-0"' ),
				)
			);

			update_post_meta(
				$gm_id,
				'_lk_amenities',
				array(
					'3rd Floor Swimming Pool & Sun Deck',
					'Male & Female Fitness Center',
					'Landscaped Podium Courtyard & Sitting Areas',
					'Indoor & Outdoor Children\'s Play Area',
					'Dedicated Prayer Hall / Masjid',
					'Basement & 2-Level Podium Parking with Driver\'s Sitting Room',
					'High-Speed Passenger & Cargo Elevators',
					'Dual Underground Water Tanks & Sub-Station',
				)
			);

			$plans = array(
				array( 'title' => 'Type-A (4 Bed)', 'group' => 'Apartment Unit Type', 'area' => '2,460 sq. ft.', 'image_id' => $img_id( 'plan-type-a-4bed-2460sqft.jpg' ), 'details' => "Bedrooms: 4 Bedrooms w/ Attached Baths\nLounge: 12'-6\" x 19'-0\"\nDrawing Room: 15'-0\" x 12'-9\"\nKitchen: 13'-0\" x 9'-0\"\nPassage & Balcony: 5'-6\" Passage + 4'-0\" Balcony + Powder Room" ),
				array( 'title' => 'Type-B (3 Bed)', 'group' => 'Apartment Unit Type', 'area' => '1,580 sq. ft.', 'image_id' => $img_id( 'plan-type-b-3bed-1580sqft.jpg' ), 'details' => "Bedrooms: 3 Bedrooms w/ Baths\nLounge: 12'-0\" x 16'-0\"\nDrawing Room: 16'-0\" x 11'-6\"\nKitchen: 7'-0\" x 11'-6\"\nBalcony: 6'-5\" Wide + Powder Room" ),
				array( 'title' => 'Type-C (2 Bed)', 'group' => 'Apartment Unit Type', 'area' => '1,220 sq. ft.', 'image_id' => $img_id( 'plan-type-c-2bed-1220sqft.jpg' ), 'details' => "Bedrooms: 2 Bedrooms w/ Baths\nLounge: 12'-0\" x 16'-0\"\nDrawing Room: 14'-0\" x 11'-0\"\nKitchen: 10'-3\" x 6'-0\"\nBalcony: 6'-5\" Wide + Powder Room" ),
				array( 'title' => 'Ground Floor Showroom', 'group' => 'Commercial & Access', 'area' => '12,154.00 SFT', 'image_id' => $img_id( 'plan-ground-floor-showroom.jpg' ), 'details' => "Showroom Dimensions: 142'-0\" x 89'-6\" (Avg.)\nDriveways: 11'-0\", 11'-6\" & 18'-0\" Wide\nSub-Station: 27'-0\" x 13'-6\"\nParking: Covered Car & Bike Bays" ),
				array( 'title' => 'Basement Floor', 'group' => 'Parking & Utilities', 'area' => 'Substructure Level', 'image_id' => $img_id( 'plan-basement-floor.jpg' ), 'details' => "Driveways: 18'-0\" Wide Two-Way Circulation\nUtilities: Dual Large Water Tanks\nVertical Core: Passenger + Cargo Lifts" ),
				array( 'title' => '1st Floor Parking', 'group' => 'Podium Parking', 'area' => 'Level 1 Podium', 'image_id' => $img_id( 'plan-1st-floor-parking.jpg' ), 'details' => "Access: Dual Vehicular Ramps\nFacilities: Lift Lobbies & Garbage Collection Rooms" ),
				array( 'title' => '2nd Floor Parking', 'group' => 'Podium Parking', 'area' => 'Level 2 Podium', 'image_id' => $img_id( 'plan-2nd-floor-parking.jpg' ), 'details' => "Driveways: 18'-0\" Wide\nStaff Amenity: Dedicated Driver's Sitting Area" ),
				array( 'title' => '3rd Floor Amenities', 'group' => 'Amenities Deck + Units', 'area' => 'Podium Courtyard', 'image_id' => $img_id( 'plan-3rd-floor-amenities.jpg' ), 'details' => "Swimming Pool: 43'-0\" x 17'-9\"\nChildren's Play Area: 29'-0\" x 42'-9\"\nFitness Center (M & F): 26'-9\" x 14'-0\"\nResidences: Type-A, B & C Units" ),
				array( 'title' => '4th–11th Typical Floors', 'group' => 'Residential Floors', 'area' => '8 Typical Floors', 'image_id' => $img_id( 'plan-4th-11th-typical.jpg' ), 'details' => "Wings: Symmetrical Twin Tower Plates\nPassages: 9'-6\" & 6'-0\" Wide Corridors\nUnit Mix: Type-A, Type-B & Type-C" ),
				array( 'title' => '12th Floor Penthouse L1', 'group' => 'Duplex Level 1', 'area' => 'DUP-A, A1, B & C', 'image_id' => $img_id( 'plan-12th-penthouse-1.jpg' ), 'details' => "Features: Private Terraces & Private Plunge Pools\nUnits: DUP-A, DUP-A1, DUP-B, DUP-C" ),
				array( 'title' => '13th Floor Penthouse L2', 'group' => 'Duplex Level 2', 'area' => 'Upper Penthouse', 'image_id' => $img_id( 'plan-13th-penthouse-2.jpg' ), 'details' => "Configuration: Upper Bedrooms, Lounges Below & Terrace Overlooks" ),
			);
			update_post_meta( $gm_id, '_lk_floor_plans', $plans );

			$gallery_files = array(
				'hero-twilight-towers.jpg',
				'exterior-night-tower.jpg',
				'exterior-daytime-towers.jpg',
				'aerial-masterplan-view.jpg',
				'interior-master-bedroom.jpg',
				'interior-living-lounge.jpg',
				'interior-dining-suite.jpg',
				'interior-duplex-staircase.jpg',
				'interior-modern-kitchen.jpg',
				'interior-designer-bath.jpg',
				'amenity-penthouse-pool.jpg',
				'amenity-podium-courtyard.jpg',
				'commercial-retail-showroom.jpg',
				'amenity-elevator-lobby.jpg',
				'amenity-fitness-center.jpg',
				'amenity-kids-play-area.jpg',
				'amenity-parking-garage.jpg',
				'amenity-prayer-hall.jpg',
			);
			$gal_ids = array_values( array_filter( array_map( $img_id, $gallery_files ) ) );
			update_post_meta( $gm_id, '_lk_gallery_ids', $gal_ids );
		}

		// Additional clearly marked placeholder projects so Portfolio Filters, Residential, Commercial & Locations pages work richly
		$samples = array(
			array(
				'slug'     => 'lakhani-boulevard-residences-sample',
				'title'    => 'Lakhani Boulevard Residences (Sample Project)',
				'cat'      => array( 'Residential' ),
				'status'   => array( 'Upcoming' ),
				'loc'      => array( 'Residential Enclave North (Sample)' ),
				'thumb'    => 'interior-master-bedroom.jpg',
				'location' => 'Residential Enclave North — [Sample Address Placeholder]',
				'scale'    => '2 & 3 Bedroom Family Apartments [Sample]',
				'excerpt'  => '[Sample Placeholder Project] Contemporary mid-rise residential community concept designed with private balconies and landscaped courtyards. Replace via Projects → Edit.',
			),
			array(
				'slug'     => 'lakhani-commerce-atrium-sample',
				'title'    => 'Lakhani Commerce Atrium (Sample Project)',
				'cat'      => array( 'Commercial' ),
				'status'   => array( 'Completed' ),
				'loc'      => array( 'Central Business District (Sample)' ),
				'thumb'    => 'commercial-retail-showroom.jpg',
				'location' => 'Central Business District — [Sample Address Placeholder]',
				'scale'    => 'Corporate Offices & Flagship Retail [Sample]',
				'excerpt'  => '[Sample Placeholder Project] Double-height retail showroom podium and modular office suites engineered for modern enterprises. Replace via Projects → Edit.',
			),
			array(
				'slug'     => 'the-crest-penthouse-collection-sample',
				'title'    => 'The Crest Penthouse Collection (Sample Project)',
				'cat'      => array( 'Luxury Developments', 'Residential' ),
				'status'   => array( 'Ongoing' ),
				'loc'      => array( 'Main Boulevard Corridor (Sample)' ),
				'thumb'    => 'amenity-penthouse-pool.jpg',
				'location' => 'Skyline District — [Sample Address Placeholder]',
				'scale'    => 'Duplex Sky Residences w/ Private Terraces [Sample]',
				'excerpt'  => '[Sample Placeholder Project] Limited-edition duplex sky homes featuring private plunge pools, marble staircases, and skyline decks. Replace via Projects → Edit.',
			),
		);

		$ids = array( 'gm_lakhani' => $gm_id );
		foreach ( $samples as $sp ) {
			$pid = self::upsert_post_by_slug(
				$sp['slug'],
				array(
					'post_type'    => 'lakhani_project',
					'post_status'  => 'publish',
					'post_title'   => $sp['title'],
					'post_excerpt' => $sp['excerpt'],
					'post_content' => '<p>' . esc_html( $sp['excerpt'] ) . '</p><p><em>This is an editable placeholder project installed for demonstration. Update or delete it anytime under WordPress Admin → Projects.</em></p>',
					'menu_order'   => 10,
				)
			);
			if ( $pid ) {
				if ( $img_id( $sp['thumb'] ) ) {
					set_post_thumbnail( $pid, $img_id( $sp['thumb'] ) );
				}
				wp_set_object_terms( $pid, $sp['cat'], 'project_category' );
				wp_set_object_terms( $pid, $sp['status'], 'project_status' );
				wp_set_object_terms( $pid, $sp['loc'], 'project_location' );
				update_post_meta( $pid, '_lk_subtitle', $sp['scale'] );
				update_post_meta( $pid, '_lk_location_label', $sp['location'] );
				update_post_meta( $pid, '_lk_area_range', $sp['scale'] );
				update_post_meta( $pid, '_lk_is_placeholder', '1' );
				update_post_meta( $pid, '_lk_related_ids', array( $gm_id ) );
				$ids[ $sp['slug'] ] = $pid;
			}
		}

		return $ids;
	}

	private static function make_el_widget( $widget_type, $settings = array() ) {
		return array(
			'id'         => substr( md5( uniqid( $widget_type, true ) ), 0, 7 ),
			'elType'     => 'widget',
			'widgetType' => $widget_type,
			'settings'   => $settings,
			'elements'   => array(),
		);
	}

	private static function make_el_container( $elements = array(), $settings = array() ) {
		return array(
			'id'       => substr( md5( uniqid( 'cont', true ) ), 0, 7 ),
			'elType'   => 'container',
			'settings' => $settings,
			'elements' => $elements,
		);
	}

	private static function save_elementor_page( $slug, $title, $elements, $tpl_type = 'wp-page' ) {
		$post_type = in_array( $tpl_type, array( 'header', 'footer', 'single-post' ), true ) ? 'elementor_library' : 'page';
		$pid       = self::upsert_post_by_slug(
			$slug,
			array(
				'post_type'   => $post_type,
				'post_status' => 'publish',
				'post_title'  => $title,
			)
		);

		if ( $pid && ! is_wp_error( $pid ) ) {
			update_post_meta( $pid, '_elementor_edit_mode', 'builder' );
			update_post_meta( $pid, '_elementor_template_type', $tpl_type );
			update_post_meta( $pid, '_elementor_version', '3.24.0' );
			update_post_meta( $pid, '_elementor_data', wp_slash( wp_json_encode( $elements ) ) );
			if ( 'page' === $post_type ) {
				update_post_meta( $pid, '_wp_page_template', 'elementor_header_footer' );
			}
		}
		return $pid;
	}

	private static function create_elementor_templates() {
		$header_id = self::save_elementor_page(
			'lakhani-global-header',
			'Lakhani Global Header',
			array( self::make_el_container( array( self::make_el_widget( 'lakhani_header_nav', array() ) ), array( 'content_width' => 'full', 'padding' => array( 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'unit' => 'px', 'isLinked' => true ) ) ) ),
			'header'
		);
		$footer_id = self::save_elementor_page(
			'lakhani-global-footer',
			'Lakhani Global Footer',
			array( self::make_el_container( array( self::make_el_widget( 'lakhani_footer', array() ) ), array( 'content_width' => 'full', 'padding' => array( 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'unit' => 'px', 'isLinked' => true ) ) ) ),
			'footer'
		);
		$single_id = self::save_elementor_page(
			'lakhani-single-project-template',
			'Lakhani Single Project Template',
			array( self::make_el_container( array( self::make_el_widget( 'lakhani_single_project_details', array() ) ), array( 'content_width' => 'full', 'padding' => array( 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'unit' => 'px', 'isLinked' => true ) ) ) ),
			'single-post'
		);

		set_theme_mod( 'lakhani_elementor_header_id', $header_id );
		set_theme_mod( 'lakhani_elementor_footer_id', $footer_id );
		set_theme_mod( 'lakhani_elementor_single_project_id', $single_id );
	}

	private static function create_elementor_pages( $media ) {
		$img = function( $fn ) use ( $media ) {
			return array(
				'id'  => $media[ $fn ]['id'] ?? '',
				'url' => $media[ $fn ]['url'] ?? ( function_exists( 'lakhani_asset_image_url' ) ? lakhani_asset_image_url( $fn ) : '' ),
			);
		};

		$banner = function( $kicker, $title, $subtitle ) {
			return self::make_el_container(
				array(
					self::make_el_widget( 'heading', array( 'title' => $kicker, 'header_size' => 'span', 'title_color' => '#600040', 'typography_typography' => 'custom', 'typography_font_size' => array( 'unit' => 'px', 'size' => 12 ), 'typography_letter_spacing' => array( 'unit' => 'px', 'size' => 2.5 ), 'typography_text_transform' => 'uppercase' ) ),
					self::make_el_widget( 'heading', array( 'title' => $title, 'header_size' => 'h1', 'title_color' => '#002060', 'typography_typography' => 'custom', 'typography_font_family' => 'DM Serif Display', 'typography_font_size' => array( 'unit' => 'px', 'size' => 54 ) ) ),
					self::make_el_widget( 'text-editor', array( 'editor' => '<p style="color:#5C6470;max-width:680px;font-size:18px;">' . esc_html( $subtitle ) . '</p>' ) ),
				),
				array(
					'background_background' => 'classic',
					'background_color'      => '#F7F8FB',
					'padding'               => array( 'top' => '164', 'right' => '32', 'bottom' => '64', 'left' => '32', 'unit' => 'px', 'isLinked' => false ),
				)
			);
		};

		// 1. HOME PAGE (All 13 Sections + Interactive Floor Plans)
		$home_elements = array(
			// Sec 1: Hero Showcase
			self::make_el_container( array( self::make_el_widget( 'lakhani_hero_showcase', array( 'exterior_image' => $img( 'exterior-daytime-towers.jpg' ), 'interior_image' => $img( 'interior-living-lounge.jpg' ) ) ) ), array( 'content_width' => 'full', 'padding' => array( 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'unit' => 'px', 'isLinked' => true ) ) ),
			// Sec 2: Featured Development
			self::make_el_container( array( self::make_el_widget( 'lakhani_featured_development', array( 'image' => $img( 'hero-twilight-towers.jpg' ) ) ) ), array( 'content_width' => 'full', 'padding' => array( 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'unit' => 'px', 'isLinked' => true ) ) ),
			// Floor Plans Interactive Viewer (GM Lakhani exact PDF structure)
			self::make_el_container( array( self::make_el_widget( 'lakhani_floor_plans', array() ) ), array( 'content_width' => 'full', 'padding' => array( 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'unit' => 'px', 'isLinked' => true ) ) ),
			// Sec 3: Project Portfolio
			self::make_el_container( array( self::make_el_widget( 'lakhani_project_portfolio', array() ) ), array( 'content_width' => 'full', 'padding' => array( 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'unit' => 'px', 'isLinked' => true ) ) ),
			// Sec 4: About Company
			self::make_el_container( array( self::make_el_widget( 'lakhani_about_story', array( 'image' => $img( 'aerial-masterplan-view.jpg' ) ) ) ), array( 'content_width' => 'full', 'padding' => array( 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'unit' => 'px', 'isLinked' => true ) ) ),
			// Sec 5: Residential Developments (Native Elementor Split Container)
			self::make_el_container(
				array(
					self::make_el_container(
						array(
							self::make_el_widget( 'heading', array( 'title' => 'RESIDENTIAL DEVELOPMENTS', 'header_size' => 'span', 'title_color' => '#600040', 'typography_typography' => 'custom', 'typography_font_size' => array( 'unit' => 'px', 'size' => 12 ), 'typography_letter_spacing' => array( 'unit' => 'px', 'size' => 2.2 ) ) ),
							self::make_el_widget( 'heading', array( 'title' => 'Thoughtful Homes Crafted for Modern Living', 'header_size' => 'h2', 'title_color' => '#002060', 'typography_typography' => 'custom', 'typography_font_family' => 'DM Serif Display', 'typography_font_size' => array( 'unit' => 'px', 'size' => 42 ) ) ),
							self::make_el_widget( 'text-editor', array( 'editor' => '<p>From spacious 2-Bedroom Type-C residences (1,220 sq. ft.) and 3-Bedroom Type-B homes (1,580 sq. ft.) to 4-Bedroom Type-A family suites (2,460 sq. ft.) and 12th–13th floor duplex penthouses with private plunge pools, every home maximizes natural light and living comfort.</p>' ) ),
							self::make_el_widget( 'button', array( 'text' => 'Explore Residential Projects', 'link' => array( 'url' => '/residential/' ), 'background_color' => '#600040', 'button_text_color' => '#FFFFFF', 'border_radius' => array( 'unit' => 'px', 'top' => '50', 'right' => '50', 'bottom' => '50', 'left' => '50', 'isLinked' => true ) ) ),
						),
						array( 'width' => array( 'unit' => '%', 'size' => 48 ) )
					),
					self::make_el_container(
						array(
							self::make_el_widget( 'image', array( 'image' => $img( 'interior-master-bedroom.jpg' ), 'image_border_radius' => array( 'unit' => 'px', 'top' => '18', 'right' => '18', 'bottom' => '18', 'left' => '18', 'isLinked' => true ) ) ),
						),
						array( 'width' => array( 'unit' => '%', 'size' => 48 ) )
					),
				),
				array(
					'flex_direction'        => 'row',
					'flex_wrap'             => 'wrap',
					'flex_align_items'      => 'center',
					'flex_justify_content'  => 'space-between',
					'background_background' => 'classic',
					'background_color'      => '#FFFFFF',
					'padding'               => array( 'top' => '84', 'right' => '32', 'bottom' => '84', 'left' => '32', 'unit' => 'px', 'isLinked' => false ),
				)
			),
			// Sec 6: Commercial Developments (Native Elementor Bright Blush-Alabaster Split Container)
			self::make_el_container(
				array(
					self::make_el_container(
						array(
							self::make_el_widget( 'image', array( 'image' => $img( 'commercial-retail-showroom.jpg' ), 'image_border_radius' => array( 'unit' => 'px', 'top' => '18', 'right' => '18', 'bottom' => '18', 'left' => '18', 'isLinked' => true ) ) ),
						),
						array( 'width' => array( 'unit' => '%', 'size' => 48 ) )
					),
					self::make_el_container(
						array(
							self::make_el_widget( 'heading', array( 'title' => 'COMMERCIAL DEVELOPMENTS', 'header_size' => 'span', 'title_color' => '#600040', 'typography_typography' => 'custom', 'typography_font_size' => array( 'unit' => 'px', 'size' => 12 ), 'typography_letter_spacing' => array( 'unit' => 'px', 'size' => 2.2 ) ) ),
							self::make_el_widget( 'heading', array( 'title' => 'High-Visibility Flagship Retail & Business Spaces', 'header_size' => 'h2', 'title_color' => '#002060', 'typography_typography' => 'custom', 'typography_font_family' => 'DM Serif Display', 'typography_font_size' => array( 'unit' => 'px', 'size' => 42 ) ) ),
							self::make_el_widget( 'text-editor', array( 'editor' => '<p style="color:#5C6470;">Anchored by a 12,154.00 sq. ft. Ground Floor Flagship Showroom (142\'-0" x 89\'-6" Avg.) with wide boulevard frontage, dedicated sub-station infrastructure, cargo lifts, and seamless vehicular parking ramps.</p>' ) ),
							self::make_el_widget( 'button', array( 'text' => 'Explore Commercial Projects', 'link' => array( 'url' => '/commercial/' ), 'background_color' => '#600040', 'button_text_color' => '#FFFFFF', 'border_radius' => array( 'unit' => 'px', 'top' => '50', 'right' => '50', 'bottom' => '50', 'left' => '50', 'isLinked' => true ) ) ),
						),
						array( 'width' => array( 'unit' => '%', 'size' => 48 ) )
					),
				),
				array(
					'flex_direction'        => 'row',
					'flex_wrap'             => 'wrap',
					'flex_align_items'      => 'center',
					'flex_justify_content'  => 'space-between',
					'background_background' => 'classic',
					'background_color'      => '#FAF6F8',
					'padding'               => array( 'top' => '84', 'right' => '32', 'bottom' => '84', 'left' => '32', 'unit' => 'px', 'isLinked' => false ),
				)
			),
			// Sec 7: Why Choose Us
			self::make_el_container( array( self::make_el_widget( 'lakhani_why_choose_us', array() ) ), array( 'content_width' => 'full', 'padding' => array( 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'unit' => 'px', 'isLinked' => true ) ) ),
			// Sec 8: Project Gallery
			self::make_el_container( array( self::make_el_widget( 'lakhani_masonry_gallery', array() ) ), array( 'content_width' => 'full', 'padding' => array( 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'unit' => 'px', 'isLinked' => true ) ) ),
			// Sec 9: Our Process
			self::make_el_container( array( self::make_el_widget( 'lakhani_process_timeline', array() ) ), array( 'content_width' => 'full', 'padding' => array( 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'unit' => 'px', 'isLinked' => true ) ) ),
			// Sec 10: Testimonials
			self::make_el_container( array( self::make_el_widget( 'lakhani_testimonials', array() ) ), array( 'content_width' => 'full', 'padding' => array( 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'unit' => 'px', 'isLinked' => true ) ) ),
			// Sec 11: Call to Action
			self::make_el_container( array( self::make_el_widget( 'lakhani_cta_banner', array( 'bg_image' => $img( 'exterior-night-tower.jpg' ) ) ) ), array( 'content_width' => 'full', 'padding' => array( 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'unit' => 'px', 'isLinked' => true ) ) ),
			// Sec 12: Contact / Inquiry
			self::make_el_container( array( self::make_el_widget( 'lakhani_inquiry_form', array() ) ), array( 'content_width' => 'full', 'padding' => array( 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'unit' => 'px', 'isLinked' => true ) ) ),
		);

		$pages = array();
		$pages['home'] = self::save_elementor_page( 'home', 'Home', $home_elements );

		// 2. Projects Page
		$pages['projects'] = self::save_elementor_page(
			'projects',
			'Projects',
			array(
				$banner( 'PORTFOLIO', 'Our Developments', 'Explore GM Lakhani Towers alongside our residential, commercial, and mixed-use portfolio.' ),
				self::make_el_container( array( self::make_el_widget( 'lakhani_project_portfolio', array( 'posts_per_page' => 12, 'show_filters' => 'yes' ) ) ), array( 'content_width' => 'full' ) ),
				self::make_el_container( array( self::make_el_widget( 'lakhani_cta_banner', array( 'bg_image' => $img( 'exterior-night-tower.jpg' ) ) ) ), array( 'content_width' => 'full' ) ),
			)
		);

		// 3. Residential Page
		$pages['residential'] = self::save_elementor_page(
			'residential',
			'Residential',
			array(
				$banner( 'RESIDENTIAL LIVING', 'Residential Developments', '2, 3 & 4 bedroom suites and duplex sky penthouses engineered around privacy, light, and elevated amenities.' ),
				self::make_el_container( array( self::make_el_widget( 'lakhani_project_portfolio', array( 'heading' => 'Residential Portfolio', 'category_filter' => 'residential', 'show_filters' => 'no' ) ) ), array( 'content_width' => 'full' ) ),
				self::make_el_container( array( self::make_el_widget( 'lakhani_floor_plans', array( 'heading' => 'Residential Apartment Floor Plans' ) ) ), array( 'content_width' => 'full' ) ),
				self::make_el_container( array( self::make_el_widget( 'lakhani_inquiry_form', array() ) ), array( 'content_width' => 'full' ) ),
			)
		);

		// 4. Commercial Page
		$pages['commercial'] = self::save_elementor_page(
			'commercial',
			'Commercial',
			array(
				$banner( 'COMMERCIAL & RETAIL', 'Commercial Developments', 'Expansive boulevard-facing showrooms, corporate spaces, and dedicated logistical access.' ),
				self::make_el_container( array( self::make_el_widget( 'lakhani_project_portfolio', array( 'heading' => 'Commercial & Mixed-Use Portfolio', 'category_filter' => 'commercial', 'show_filters' => 'no' ) ) ), array( 'content_width' => 'full' ) ),
				self::make_el_container( array( self::make_el_widget( 'lakhani_inquiry_form', array( 'heading' => 'Inquire About Commercial Spaces' ) ) ), array( 'content_width' => 'full' ) ),
			)
		);

		// 5. About Us Page
		$pages['about-us'] = self::save_elementor_page(
			'about-us',
			'About Us',
			array(
				$banner( 'OUR STORY', 'About the Developers', 'Diamond Builders & Ali Lakhani Builders — driven by architectural discipline and enduring quality.' ),
				self::make_el_container( array( self::make_el_widget( 'lakhani_about_story', array( 'image' => $img( 'aerial-masterplan-view.jpg' ) ) ) ), array( 'content_width' => 'full' ) ),
				self::make_el_container( array( self::make_el_widget( 'lakhani_why_choose_us', array() ) ), array( 'content_width' => 'full' ) ),
				self::make_el_container( array( self::make_el_widget( 'lakhani_process_timeline', array() ) ), array( 'content_width' => 'full' ) ),
			)
		);

		// 6. Locations Page
		$pages['locations'] = self::save_elementor_page(
			'locations',
			'Locations',
			array(
				$banner( 'STRATEGIC CORRIDORS', 'Development Locations', 'Discover our developments across prime urban boulevards and residential enclaves (editable location placeholders).' ),
				self::make_el_container( array( self::make_el_widget( 'lakhani_project_portfolio', array( 'heading' => 'Projects by Location', 'show_filters' => 'yes' ) ) ), array( 'content_width' => 'full' ) ),
				self::make_el_container( array( self::make_el_widget( 'lakhani_inquiry_form', array() ) ), array( 'content_width' => 'full' ) ),
			)
		);

		// 7. Contact Page
		$pages['contact'] = self::save_elementor_page(
			'contact',
			'Contact',
			array(
				$banner( 'GET IN TOUCH', 'Contact & Sales Gallery', 'Connect with our advisory team for floor plan bookings, showroom availability, or site viewings.' ),
				self::make_el_container( array( self::make_el_widget( 'lakhani_inquiry_form', array() ) ), array( 'content_width' => 'full' ) ),
			)
		);

		// 8. Privacy Policy
		$pages['privacy-policy'] = self::save_elementor_page(
			'privacy-policy',
			'Privacy Policy',
			array(
				$banner( 'LEGAL', 'Privacy Policy', 'Editable placeholder privacy policy — customize in Elementor to match your official company policy.' ),
				self::make_el_container(
					array(
						self::make_el_widget( 'text-editor', array( 'editor' => '<h3>1. Information We Collect (Placeholder)</h3><p>When you submit an inquiry form on this website, we collect your name, email address, phone number, and project interest solely to respond to your request.</p><h3>2. Use &amp; Protection of Data</h3><p>Replace this placeholder text inside Elementor with your organization\'s legal privacy disclosures, cookie policies, and data retention terms.</p>' ) ),
					),
					array( 'padding' => array( 'top' => '64', 'right' => '32', 'bottom' => '84', 'left' => '32', 'unit' => 'px', 'isLinked' => false ) )
				),
			)
		);

		// 9. Terms & Conditions
		$pages['terms-conditions'] = self::save_elementor_page(
			'terms-conditions',
			'Terms & Conditions',
			array(
				$banner( 'LEGAL', 'Terms & Conditions', 'Editable placeholder terms & conditions — replace with your official legal disclaimers in Elementor.' ),
				self::make_el_container(
					array(
						self::make_el_widget( 'text-editor', array( 'editor' => '<h3>1. Architectural Renders &amp; Floor Plans Disclaimer</h3><p>All architectural renders, floor plans, dimensions, and specifications shown on this website are indicative representations and subject to formal booking agreements.</p><h3>2. Website Use</h3><p>Replace this placeholder text inside Elementor with your official legal terms and conditions.</p>' ) ),
					),
					array( 'padding' => array( 'top' => '64', 'right' => '32', 'bottom' => '84', 'left' => '32', 'unit' => 'px', 'isLinked' => false ) )
				),
			)
		);

		return $pages;
	}

	private static function create_navigation_menus( $page_ids ) {
		$menu_name = 'Lakhani Primary Menu';
		$menu_obj  = wp_get_nav_menu_object( $menu_name );
		$menu_id   = $menu_obj ? $menu_obj->term_id : wp_create_nav_menu( $menu_name );

		if ( is_wp_error( $menu_id ) ) {
			return;
		}

		// Clear existing items to keep re-runs idempotent
		$existing_items = wp_get_nav_menu_items( $menu_id );
		if ( ! empty( $existing_items ) ) {
			foreach ( $existing_items as $item ) {
				wp_delete_post( $item->ID, true );
			}
		}

		$order = array(
			'home'        => 'Home',
			'projects'    => 'Projects',
			'residential' => 'Residential',
			'commercial'  => 'Commercial',
			'about-us'    => 'About Us',
			'locations'   => 'Locations',
			'contact'     => 'Contact',
		);

		foreach ( $order as $slug => $label ) {
			if ( ! empty( $page_ids[ $slug ] ) ) {
				wp_update_nav_menu_item(
					$menu_id,
					0,
					array(
						'menu-item-title'     => $label,
						'menu-item-object-id' => $page_ids[ $slug ],
						'menu-item-object'    => 'page',
						'menu-item-type'      => 'post_type',
						'menu-item-status'    => 'publish',
					)
				);
			}
		}

		$locations            = get_theme_mod( 'nav_menu_locations', array() );
		$locations['primary'] = $menu_id;
		set_theme_mod( 'nav_menu_locations', $locations );
	}
}
