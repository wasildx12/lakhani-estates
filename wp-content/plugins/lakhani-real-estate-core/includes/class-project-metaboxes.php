<?php
/**
 * User-Friendly Project Meta Boxes (Native WP + ACF Compatible)
 *
 * Allows non-technical admins to add/edit Project Specs, Floor Plans, Amenities,
 * Galleries, Map Embeds, and Related Projects directly inside Projects -> Edit.
 *
 * @package Lakhani_Real_Estate_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Lakhani_Project_Metaboxes {

	public static function init() {
		add_action( 'add_meta_boxes', array( __CLASS__, 'register_meta_boxes' ) );
		add_action( 'save_post_lakhani_project', array( __CLASS__, 'save_meta_boxes' ) );
	}

	public static function register_meta_boxes() {
		add_meta_box(
			'lk_project_overview',
			__( 'Project Overview, Location & Specifications', 'lakhani-core' ),
			array( __CLASS__, 'render_overview_metabox' ),
			'lakhani_project',
			'normal',
			'high'
		);

		add_meta_box(
			'lk_project_floorplans',
			__( 'Floor Plans & Unit Types (Levels, Bedrooms & Layouts)', 'lakhani-core' ),
			array( __CLASS__, 'render_floorplans_metabox' ),
			'lakhani_project',
			'normal',
			'high'
		);

		add_meta_box(
			'lk_project_gallery_amenities',
			__( 'Project Gallery, Amenities & Related Projects', 'lakhani-core' ),
			array( __CLASS__, 'render_gallery_amenities_metabox' ),
			'lakhani_project',
			'normal',
			'default'
		);
	}

	public static function render_overview_metabox( $post ) {
		wp_nonce_field( 'lk_save_project_meta', 'lk_project_meta_nonce' );

		$subtitle        = get_post_meta( $post->ID, '_lk_subtitle', true );
		$builder         = get_post_meta( $post->ID, '_lk_builder', true );
		$location_label  = get_post_meta( $post->ID, '_lk_location_label', true );
		$floors_label    = get_post_meta( $post->ID, '_lk_floors_label', true );
		$area_range      = get_post_meta( $post->ID, '_lk_area_range', true );
		$commercial_info = get_post_meta( $post->ID, '_lk_commercial_info', true );
		$highlights      = get_post_meta( $post->ID, '_lk_highlights', true );
		$specs           = get_post_meta( $post->ID, '_lk_specs', true );
		$map_embed       = get_post_meta( $post->ID, '_lk_map_embed', true );
		$is_placeholder  = get_post_meta( $post->ID, '_lk_is_placeholder', true );

		if ( ! is_array( $specs ) ) {
			$specs = array();
		}
		?>
		<div class="lk-admin-grid">
			<p class="lk-admin-field">
				<label><strong><?php esc_html_e( 'Project Subtitle / Tagline', 'lakhani-core' ); ?></strong></label>
				<input type="text" name="lk_subtitle" value="<?php echo esc_attr( $subtitle ); ?>" class="widefat" placeholder="e.g., Flagship Twin-Tower Mixed-Use Development">
			</p>
			<p class="lk-admin-field">
				<label><strong><?php esc_html_e( 'Developers / Builders', 'lakhani-core' ); ?></strong></label>
				<input type="text" name="lk_builder" value="<?php echo esc_attr( $builder ); ?>" class="widefat" placeholder="e.g., Diamond Builders & Ali Lakhani Builders">
			</p>
			<p class="lk-admin-field">
				<label><strong><?php esc_html_e( 'Location Label (Editable Placeholder)', 'lakhani-core' ); ?></strong></label>
				<input type="text" name="lk_location_label" value="<?php echo esc_attr( $location_label ); ?>" class="widefat" placeholder="e.g., Main Boulevard — [Insert Official Address]">
			</p>
			<p class="lk-admin-field">
				<label><strong><?php esc_html_e( 'Structure / Levels', 'lakhani-core' ); ?></strong></label>
				<input type="text" name="lk_floors_label" value="<?php echo esc_attr( $floors_label ); ?>" class="widefat" placeholder="e.g., Basement + Ground + 13 Floors">
			</p>
			<p class="lk-admin-field">
				<label><strong><?php esc_html_e( 'Residential Area Range', 'lakhani-core' ); ?></strong></label>
				<input type="text" name="lk_area_range" value="<?php echo esc_attr( $area_range ); ?>" class="widefat" placeholder="e.g., 1,220 – 2,460 sq. ft. + Duplex Penthouses">
			</p>
			<p class="lk-admin-field">
				<label><strong><?php esc_html_e( 'Commercial Component', 'lakhani-core' ); ?></strong></label>
				<input type="text" name="lk_commercial_info" value="<?php echo esc_attr( $commercial_info ); ?>" class="widefat" placeholder="e.g., 12,154 sq. ft. Ground Floor Flagship Showroom">
			</p>
		</div>

		<p class="lk-admin-field">
			<label><strong><?php esc_html_e( 'Architectural Highlights (One per line)', 'lakhani-core' ); ?></strong></label>
			<textarea name="lk_highlights" rows="4" class="widefat"><?php echo esc_textarea( is_array( $highlights ) ? implode( "\n", $highlights ) : $highlights ); ?></textarea>
		</p>

		<div class="lk-admin-repeater-wrap">
			<label><strong><?php esc_html_e( 'Project Specifications (Key / Value Pairs)', 'lakhani-core' ); ?></strong></label>
			<div id="lk-specs-repeater" class="lk-repeater-list">
				<?php foreach ( $specs as $spec ) : ?>
					<div class="lk-repeater-row">
						<input type="text" name="lk_spec_label[]" value="<?php echo esc_attr( $spec['label'] ?? '' ); ?>" placeholder="Specification (e.g. Swimming Pool)">
						<input type="text" name="lk_spec_value[]" value="<?php echo esc_attr( $spec['value'] ?? '' ); ?>" placeholder="Value (e.g. 43'-0&quot; x 17'-9&quot; on 3rd Floor)">
						<button type="button" class="button lk-remove-row">&times;</button>
					</div>
				<?php endforeach; ?>
			</div>
			<button type="button" class="button button-secondary" id="lk-add-spec"><?php esc_html_e( '+ Add Specification', 'lakhani-core' ); ?></button>
		</div>

		<p class="lk-admin-field" style="margin-top:16px;">
			<label><strong><?php esc_html_e( 'Location Map Embed URL (Google Maps iframe src URL)', 'lakhani-core' ); ?></strong></label>
			<input type="url" name="lk_map_embed" value="<?php echo esc_attr( $map_embed ); ?>" class="widefat" placeholder="https://www.google.com/maps/embed?pb=...">
		</p>

		<p>
			<label>
				<input type="checkbox" name="lk_is_placeholder" value="1" <?php checked( $is_placeholder, '1' ); ?>>
				<?php esc_html_e( 'Display subtle "Editable Placeholder Project" note in admin & preview badges', 'lakhani-core' ); ?>
			</label>
		</p>
		<?php
	}

	public static function render_floorplans_metabox( $post ) {
		$plans = get_post_meta( $post->ID, '_lk_floor_plans', true );
		if ( ! is_array( $plans ) ) {
			$plans = array();
		}
		?>
		<p class="description"><?php esc_html_e( 'Add floor levels (e.g., Ground Floor, 3rd Floor Amenities, 4th–11th Typical, 12th–13th Penthouses) and apartment unit types (Type-A, Type-B, Type-C).', 'lakhani-core' ); ?></p>
		<div id="lk-plans-repeater" class="lk-repeater-list">
			<?php foreach ( $plans as $idx => $plan ) :
				$img_id  = absint( $plan['image_id'] ?? 0 );
				$img_url = $img_id ? wp_get_attachment_image_url( $img_id, 'medium' ) : ( $plan['image_url'] ?? '' );
				?>
				<div class="lk-plan-admin-card">
					<div class="lk-plan-admin-fields">
						<input type="text" name="lk_plan_title[]" value="<?php echo esc_attr( $plan['title'] ?? '' ); ?>" placeholder="Title (e.g., Type-A · 4 Bedrooms)">
						<input type="text" name="lk_plan_group[]" value="<?php echo esc_attr( $plan['group'] ?? '' ); ?>" placeholder="Group (Unit Type / Tower Level)">
						<input type="text" name="lk_plan_area[]" value="<?php echo esc_attr( $plan['area'] ?? '' ); ?>" placeholder="Area (e.g., 2,460 sq. ft.)">
						<textarea name="lk_plan_details[]" rows="3" placeholder="Room dimensions or floor notes (one per line)"><?php echo esc_textarea( $plan['details'] ?? '' ); ?></textarea>
					</div>
					<div class="lk-plan-admin-media">
						<input type="hidden" name="lk_plan_image_id[]" class="lk-plan-img-id" value="<?php echo esc_attr( $img_id ); ?>">
						<div class="lk-plan-thumb-preview">
							<?php if ( $img_url ) : ?>
								<img src="<?php echo esc_url( $img_url ); ?>" alt="">
							<?php endif; ?>
						</div>
						<button type="button" class="button lk-select-plan-img"><?php esc_html_e( 'Choose Floor Plan Image', 'lakhani-core' ); ?></button>
						<button type="button" class="button lk-remove-row"><?php esc_html_e( 'Remove Plan', 'lakhani-core' ); ?></button>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
		<button type="button" class="button button-primary" id="lk-add-plan"><?php esc_html_e( '+ Add Floor Plan / Unit Type', 'lakhani-core' ); ?></button>
		<?php
	}

	public static function render_gallery_amenities_metabox( $post ) {
		$gallery_ids = get_post_meta( $post->ID, '_lk_gallery_ids', true );
		$amenities   = get_post_meta( $post->ID, '_lk_amenities', true );
		$related     = get_post_meta( $post->ID, '_lk_related_ids', true );

		if ( ! is_array( $gallery_ids ) ) {
			$gallery_ids = array();
		}
		if ( ! is_array( $related ) ) {
			$related = array();
		}

		$all_projects = get_posts(
			array(
				'post_type'      => 'lakhani_project',
				'posts_per_page' => 50,
				'exclude'        => array( $post->ID ),
			)
		);
		?>
		<div class="lk-admin-field">
			<label><strong><?php esc_html_e( 'Project Photo Gallery', 'lakhani-core' ); ?></strong></label>
			<input type="hidden" id="lk-gallery-ids" name="lk_gallery_ids" value="<?php echo esc_attr( implode( ',', $gallery_ids ) ); ?>">
			<div id="lk-gallery-preview" class="lk-gallery-preview">
				<?php foreach ( $gallery_ids as $gid ) :
					$thumb = wp_get_attachment_image_url( absint( $gid ), 'thumbnail' );
					if ( $thumb ) : ?>
						<span class="lk-gal-thumb" data-id="<?php echo esc_attr( $gid ); ?>">
							<img src="<?php echo esc_url( $thumb ); ?>" alt="">
							<button type="button" class="lk-gal-remove">&times;</button>
						</span>
					<?php endif;
				endforeach; ?>
			</div>
			<button type="button" class="button button-secondary" id="lk-add-gallery-images"><?php esc_html_e( 'Add / Manage Gallery Images', 'lakhani-core' ); ?></button>
		</div>

		<p class="lk-admin-field" style="margin-top:16px;">
			<label><strong><?php esc_html_e( 'Available Amenities (One per line)', 'lakhani-core' ); ?></strong></label>
			<textarea name="lk_amenities" rows="5" class="widefat"><?php echo esc_textarea( is_array( $amenities ) ? implode( "\n", $amenities ) : $amenities ); ?></textarea>
		</p>

		<?php if ( ! empty( $all_projects ) ) : ?>
		<div class="lk-admin-field">
			<label><strong><?php esc_html_e( 'Related Projects', 'lakhani-core' ); ?></strong></label>
			<div class="lk-related-checks">
				<?php foreach ( $all_projects as $rp ) : ?>
					<label style="margin-right:16px;">
						<input type="checkbox" name="lk_related_ids[]" value="<?php echo esc_attr( $rp->ID ); ?>" <?php checked( in_array( $rp->ID, $related, true ) ); ?>>
						<?php echo esc_html( $rp->post_title ); ?>
					</label>
				<?php endforeach; ?>
			</div>
		</div>
		<?php endif;
	}

	public static function save_meta_boxes( $post_id ) {
		if ( ! isset( $_POST['lk_project_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['lk_project_meta_nonce'] ) ), 'lk_save_project_meta' ) ) {
			return;
		}
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$text_fields = array(
			'_lk_subtitle'        => 'lk_subtitle',
			'_lk_builder'         => 'lk_builder',
			'_lk_location_label'  => 'lk_location_label',
			'_lk_floors_label'    => 'lk_floors_label',
			'_lk_area_range'      => 'lk_area_range',
			'_lk_commercial_info' => 'lk_commercial_info',
		);

		foreach ( $text_fields as $meta_key => $post_key ) {
			if ( isset( $_POST[ $post_key ] ) ) {
				update_post_meta( $post_id, $meta_key, sanitize_text_field( wp_unslash( $_POST[ $post_key ] ) ) );
			}
		}

		if ( isset( $_POST['lk_map_embed'] ) ) {
			update_post_meta( $post_id, '_lk_map_embed', esc_url_raw( wp_unslash( $_POST['lk_map_embed'] ) ) );
		}

		update_post_meta( $post_id, '_lk_is_placeholder', isset( $_POST['lk_is_placeholder'] ) ? '1' : '0' );

		// Highlights & Amenities (line-separated)
		foreach ( array( '_lk_highlights' => 'lk_highlights', '_lk_amenities' => 'lk_amenities' ) as $mk => $pk ) {
			if ( isset( $_POST[ $pk ] ) ) {
				$raw   = sanitize_textarea_field( wp_unslash( $_POST[ $pk ] ) );
				$lines = array_values( array_filter( array_map( 'trim', explode( "\n", $raw ) ) ) );
				update_post_meta( $post_id, $mk, $lines );
			}
		}

		// Specifications
		$specs = array();
		if ( ! empty( $_POST['lk_spec_label'] ) && is_array( $_POST['lk_spec_label'] ) ) {
			$labels = wp_unslash( $_POST['lk_spec_label'] );
			$values = isset( $_POST['lk_spec_value'] ) ? wp_unslash( $_POST['lk_spec_value'] ) : array();
			foreach ( $labels as $i => $lbl ) {
				$lbl = sanitize_text_field( $lbl );
				$val = sanitize_text_field( $values[ $i ] ?? '' );
				if ( '' !== $lbl || '' !== $val ) {
					$specs[] = array( 'label' => $lbl, 'value' => $val );
				}
			}
		}
		update_post_meta( $post_id, '_lk_specs', $specs );

		// Floor Plans
		$plans = array();
		if ( ! empty( $_POST['lk_plan_title'] ) && is_array( $_POST['lk_plan_title'] ) ) {
			$titles  = wp_unslash( $_POST['lk_plan_title'] );
			$groups  = isset( $_POST['lk_plan_group'] ) ? wp_unslash( $_POST['lk_plan_group'] ) : array();
			$areas   = isset( $_POST['lk_plan_area'] ) ? wp_unslash( $_POST['lk_plan_area'] ) : array();
			$details = isset( $_POST['lk_plan_details'] ) ? wp_unslash( $_POST['lk_plan_details'] ) : array();
			$img_ids = isset( $_POST['lk_plan_image_id'] ) ? wp_unslash( $_POST['lk_plan_image_id'] ) : array();
			foreach ( $titles as $i => $t ) {
				$t = sanitize_text_field( $t );
				if ( '' === $t ) {
					continue;
				}
				$plans[] = array(
					'title'    => $t,
					'group'    => sanitize_text_field( $groups[ $i ] ?? 'Unit Type' ),
					'area'     => sanitize_text_field( $areas[ $i ] ?? '' ),
					'details'  => sanitize_textarea_field( $details[ $i ] ?? '' ),
					'image_id' => absint( $img_ids[ $i ] ?? 0 ),
				);
			}
		}
		update_post_meta( $post_id, '_lk_floor_plans', $plans );

		// Gallery IDs
		if ( isset( $_POST['lk_gallery_ids'] ) ) {
			$ids = array_filter( array_map( 'absint', explode( ',', sanitize_text_field( wp_unslash( $_POST['lk_gallery_ids'] ) ) ) ) );
			update_post_meta( $post_id, '_lk_gallery_ids', array_values( $ids ) );
		}

		// Related IDs
		$related = array();
		if ( ! empty( $_POST['lk_related_ids'] ) && is_array( $_POST['lk_related_ids'] ) ) {
			$related = array_map( 'absint', wp_unslash( $_POST['lk_related_ids'] ) );
		}
		update_post_meta( $post_id, '_lk_related_ids', $related );
	}
}
