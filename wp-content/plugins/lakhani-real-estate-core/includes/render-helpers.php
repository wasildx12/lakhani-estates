<?php
/**
 * Shared Rendering Helpers for Projects, Floor Plans, Portfolio Grids & Forms
 *
 * Used by both Elementor Widgets and Theme Fallback Templates to avoid duplication.
 *
 * @package Lakhani_Real_Estate_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Retrieve normalized project metadata array for any lakhani_project post.
 *
 * @param int $post_id Project post ID.
 * @return array
 */
function lakhani_get_project_data( $post_id ) {
	$cats     = wp_get_post_terms( $post_id, 'project_category', array( 'fields' => 'names' ) );
	$cat_slug = wp_get_post_terms( $post_id, 'project_category', array( 'fields' => 'slugs' ) );
	$statuses = wp_get_post_terms( $post_id, 'project_status', array( 'fields' => 'names' ) );
	$locs     = wp_get_post_terms( $post_id, 'project_location', array( 'fields' => 'names' ) );

	return array(
		'subtitle'        => get_post_meta( $post_id, '_lk_subtitle', true ),
		'builder'         => get_post_meta( $post_id, '_lk_builder', true ),
		'location_label'  => get_post_meta( $post_id, '_lk_location_label', true ) ?: ( ! empty( $locs ) ? $locs[0] : '' ),
		'floors_label'    => get_post_meta( $post_id, '_lk_floors_label', true ),
		'area_range'      => get_post_meta( $post_id, '_lk_area_range', true ),
		'commercial_info' => get_post_meta( $post_id, '_lk_commercial_info', true ),
		'highlights'      => (array) ( get_post_meta( $post_id, '_lk_highlights', true ) ?: array() ),
		'specs'           => (array) ( get_post_meta( $post_id, '_lk_specs', true ) ?: array() ),
		'floor_plans'     => (array) ( get_post_meta( $post_id, '_lk_floor_plans', true ) ?: array() ),
		'amenities'       => (array) ( get_post_meta( $post_id, '_lk_amenities', true ) ?: array() ),
		'gallery_ids'     => (array) ( get_post_meta( $post_id, '_lk_gallery_ids', true ) ?: array() ),
		'related_ids'     => (array) ( get_post_meta( $post_id, '_lk_related_ids', true ) ?: array() ),
		'map_embed'       => get_post_meta( $post_id, '_lk_map_embed', true ),
		'is_placeholder'  => get_post_meta( $post_id, '_lk_is_placeholder', true ),
		'categories'      => is_wp_error( $cats ) ? array() : $cats,
		'category_slugs'  => is_wp_error( $cat_slug ) ? array() : $cat_slug,
		'status'          => ( ! is_wp_error( $statuses ) && ! empty( $statuses ) ) ? $statuses[0] : '',
	);
}

/**
 * Render Project Portfolio Grid with Optional Live Category Filtering.
 *
 * @param array $args Query and display options.
 */
function lakhani_render_portfolio_grid_markup( $args = array() ) {
	$defaults = array(
		'category'       => '',
		'status'         => '',
		'posts_per_page' => 6,
		'columns'        => 3,
		'show_filters'   => true,
		'button_text'    => __( 'View Details', 'lakhani-core' ),
	);
	$opts     = wp_parse_args( $args, $defaults );

	$tax_query = array();
	if ( ! empty( $opts['category'] ) ) {
		$tax_query[] = array(
			'taxonomy' => 'project_category',
			'field'    => 'slug',
			'terms'    => sanitize_title( $opts['category'] ),
		);
	}
	if ( ! empty( $opts['status'] ) ) {
		$tax_query[] = array(
			'taxonomy' => 'project_status',
			'field'    => 'slug',
			'terms'    => sanitize_title( $opts['status'] ),
		);
	}

	$query_args = array(
		'post_type'      => 'lakhani_project',
		'post_status'    => 'publish',
		'posts_per_page' => intval( $opts['posts_per_page'] ),
		'orderby'        => 'menu_order date',
		'order'          => 'ASC',
	);
	if ( ! empty( $tax_query ) ) {
		$query_args['tax_query'] = $tax_query;
	}

	$projects = new WP_Query( $query_args );
	$terms    = get_terms( array( 'taxonomy' => 'project_category', 'hide_empty' => true ) );
	$col_cls  = ( 2 === intval( $opts['columns'] ) ) ? 'lk-cols-2' : 'lk-cols-3';

	echo '<div class="lk-portfolio-wrapper">';

	if ( $opts['show_filters'] && empty( $opts['category'] ) && ! is_wp_error( $terms ) && ! empty( $terms ) ) {
		echo '<div class="lk-portfolio-filters" role="tablist" aria-label="' . esc_attr__( 'Filter Projects by Category', 'lakhani-core' ) . '">';
		echo '<button type="button" class="lk-filter-pill is-active" data-filter="all">' . esc_html__( 'All Developments', 'lakhani-core' ) . '</button>';
		foreach ( $terms as $term ) {
			echo '<button type="button" class="lk-filter-pill" data-filter="' . esc_attr( $term->slug ) . '">' . esc_html( $term->name ) . '</button>';
		}
		echo '</div>';
	}

	if ( $projects->have_posts() ) {
		echo '<div class="lk-portfolio-grid ' . esc_attr( $col_cls ) . '">';
		while ( $projects->have_posts() ) {
			$projects->the_post();
			$pid  = get_the_ID();
			$data = lakhani_get_project_data( $pid );
			$slug_attr = implode( ',', $data['category_slugs'] );
			$cat_label = ! empty( $data['categories'] ) ? $data['categories'][0] : __( 'Development', 'lakhani-core' );
			$thumb_url = get_the_post_thumbnail_url( $pid, 'lakhani-card' );
			if ( ! $thumb_url && function_exists( 'lakhani_asset_image_url' ) ) {
				$thumb_url = lakhani_asset_image_url( 'exterior-daytime-towers.jpg' );
			}
			?>
			<article class="lk-project-card" data-categories="<?php echo esc_attr( $slug_attr ); ?>" data-lk-reveal>
				<a href="<?php the_permalink(); ?>" class="lk-project-card-media">
					<img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
					<div class="lk-card-badges">
						<span class="lk-meta-pill"><?php echo esc_html( $cat_label ); ?></span>
						<?php if ( ! empty( $data['status'] ) ) : ?>
							<span class="lk-meta-pill lk-status-pill"><?php echo esc_html( $data['status'] ); ?></span>
						<?php endif; ?>
					</div>
				</a>
				<div class="lk-project-card-body">
					<?php if ( ! empty( $data['location_label'] ) ) : ?>
						<div class="lk-project-location"><?php echo esc_html( $data['location_label'] ); ?></div>
					<?php endif; ?>
					<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
					<p><?php echo esc_html( wp_trim_words( get_the_excerpt() ?: get_the_content(), 22 ) ); ?></p>
					<a href="<?php the_permalink(); ?>" class="lk-link-arrow">
						<?php echo esc_html( $opts['button_text'] ); ?> &rarr;
					</a>
				</div>
			</article>
			<?php
		}
		echo '</div>';
		wp_reset_postdata();
	} else {
		echo '<p>' . esc_html__( 'No projects published yet. Run One-Click Demo Setup or add a project under Projects → Add New.', 'lakhani-core' ) . '</p>';
	}

	echo '</div>';
}

/**
 * Render Interactive Floor Plans & Unit Types Module.
 *
 * @param array  $plans    Array of floor plan entries.
 * @param string $cta_url  Target URL for booking/inquiry CTA.
 * @param string $cta_text Button label.
 */
function lakhani_render_floor_plans_markup( $plans, $cta_url = '#contact-inquiry', $cta_text = '' ) {
	if ( empty( $plans ) ) {
		return;
	}
	$cta_label = $cta_text ?: __( 'Enquire About This Layout', 'lakhani-core' );
	?>
	<div class="lk-floorplans-module">
		<div class="lk-floorplans-tabs" role="tablist">
			<?php foreach ( $plans as $idx => $plan ) :
				$active = ( 0 === $idx ) ? 'is-active' : '';
				?>
				<button type="button" class="lk-plan-tab <?php echo esc_attr( $active ); ?>" role="tab" aria-selected="<?php echo 0 === $idx ? 'true' : 'false'; ?>" data-plan-target="plan-<?php echo esc_attr( $idx ); ?>">
					<?php echo esc_html( $plan['title'] ); ?>
				</button>
			<?php endforeach; ?>
		</div>

		<?php foreach ( $plans as $idx => $plan ) :
			$active  = ( 0 === $idx ) ? 'is-active' : '';
			$img_url = ! empty( $plan['image_id'] ) ? wp_get_attachment_image_url( absint( $plan['image_id'] ), 'lakhani-plan' ) : ( $plan['image_url'] ?? '' );
			$details = array_filter( array_map( 'trim', explode( "\n", $plan['details'] ?? '' ) ) );
			?>
			<div class="lk-plan-panel <?php echo esc_attr( $active ); ?>" data-plan-panel="plan-<?php echo esc_attr( $idx ); ?>">
				<div class="lk-plan-image-wrap" data-lk-lightbox="<?php echo esc_url( $img_url ); ?>" data-lk-caption="<?php echo esc_attr( $plan['title'] . ( ! empty( $plan['area'] ) ? ' — ' . $plan['area'] : '' ) ); ?>">
					<?php if ( $img_url ) : ?>
						<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $plan['title'] ); ?>" loading="lazy">
					<?php endif; ?>
				</div>
				<div class="lk-plan-specs">
					<?php if ( ! empty( $plan['group'] ) ) : ?>
						<span class="lk-kicker"><?php echo esc_html( $plan['group'] ); ?></span>
					<?php endif; ?>
					<h3><?php echo esc_html( $plan['title'] ); ?></h3>
					<?php if ( ! empty( $plan['area'] ) ) : ?>
						<div class="lk-plan-area-badge"><?php echo esc_html( $plan['area'] ); ?></div>
					<?php endif; ?>

					<?php if ( ! empty( $details ) ) : ?>
						<ul class="lk-plan-room-list">
							<?php foreach ( $details as $line ) :
								$parts = explode( ':', $line, 2 );
								?>
								<li>
									<span><?php echo esc_html( trim( $parts[0] ) ); ?></span>
									<?php if ( isset( $parts[1] ) ) : ?>
										<strong><?php echo esc_html( trim( $parts[1] ) ); ?></strong>
									<?php endif; ?>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>

					<a href="<?php echo esc_url( $cta_url ); ?>" class="lk-btn lk-btn-primary">
						<?php echo esc_html( $cta_label ); ?>
					</a>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
	<?php
}

/**
 * Render Reusable Inquiry Form Markup.
 *
 * @param array $opts Form labels and options.
 */
function lakhani_render_inquiry_form_markup( $opts = array() ) {
	$defaults = array(
		'button_text'         => __( 'Submit Inquiry', 'lakhani-core' ),
		'recipient'           => get_option( 'admin_email' ),
		'default_proj'        => '',
		'name_label'          => __( 'Full Name *', 'lakhani-core' ),
		'name_placeholder'    => __( 'Your full name', 'lakhani-core' ),
		'email_label'         => __( 'Email Address *', 'lakhani-core' ),
		'email_placeholder'   => __( 'you@example.com', 'lakhani-core' ),
		'phone_label'         => __( 'Phone Number', 'lakhani-core' ),
		'phone_placeholder'   => __( '+92 300 0000000', 'lakhani-core' ),
		'project_label'       => __( 'Interested Project', 'lakhani-core' ),
		'message_label'       => __( 'Inquiry Message *', 'lakhani-core' ),
		'message_placeholder' => __( 'Tell us about your preferred unit type (Type-A, B, C, Penthouse or Commercial Showroom) or request booking details...', 'lakhani-core' ),
	);
	$cfg = wp_parse_args( $opts, $defaults );

	$projects = get_posts(
		array(
			'post_type'      => 'lakhani_project',
			'post_status'    => 'publish',
			'posts_per_page' => 50,
			'orderby'        => 'title',
			'order'          => 'ASC',
		)
	);
	?>
	<form class="lk-ajax-inquiry-form" novalidate>
		<input type="hidden" name="recipient" value="<?php echo esc_attr( $cfg['recipient'] ); ?>">
		<div class="lk-hp-field" aria-hidden="true">
			<label>Website<input type="text" name="website_url_trap" tabindex="-1" autocomplete="off"></label>
		</div>

		<div class="lk-form-row">
			<div class="lk-form-field">
				<label><?php echo esc_html( $cfg['name_label'] ); ?></label>
				<input type="text" name="name" required placeholder="<?php echo esc_attr( $cfg['name_placeholder'] ); ?>">
			</div>
			<div class="lk-form-field">
				<label><?php echo esc_html( $cfg['email_label'] ); ?></label>
				<input type="email" name="email" required placeholder="<?php echo esc_attr( $cfg['email_placeholder'] ); ?>">
			</div>
		</div>

		<div class="lk-form-row">
			<div class="lk-form-field">
				<label><?php echo esc_html( $cfg['phone_label'] ); ?></label>
				<input type="tel" name="phone" placeholder="<?php echo esc_attr( $cfg['phone_placeholder'] ); ?>">
			</div>
			<div class="lk-form-field">
				<label><?php echo esc_html( $cfg['project_label'] ); ?></label>
				<select name="project">
					<option value="General Inquiry"><?php esc_html_e( 'General Inquiry / Portfolio', 'lakhani-core' ); ?></option>
					<?php foreach ( $projects as $p ) : ?>
						<option value="<?php echo esc_attr( $p->post_title ); ?>" <?php selected( $cfg['default_proj'], $p->post_title ); ?>>
							<?php echo esc_html( $p->post_title ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>
		</div>

		<div class="lk-form-field">
			<label><?php echo esc_html( $cfg['message_label'] ); ?></label>
			<textarea name="message" rows="4" required placeholder="<?php echo esc_attr( $cfg['message_placeholder'] ); ?>"></textarea>
		</div>

		<button type="submit" class="lk-btn lk-btn-primary" style="width:100%;">
			<?php echo esc_html( $cfg['button_text'] ); ?>
		</button>
		<div class="lk-form-feedback" role="status" aria-live="polite"></div>
	</form>
	<?php
}

/**
 * Render Complete Single Project Page Markup (Customizable via Elementor Single Widget or Fallback).
 *
 * @param int   $post_id Project post ID.
 * @param array $opts    Optional section visibility & heading overrides.
 */
function lakhani_render_single_project_markup( $post_id, $opts = array() ) {
	$defaults = array(
		'show_hero'         => true,
		'show_overview'     => true,
		'show_specs'        => true,
		'show_plans'        => true,
		'show_amenities'    => true,
		'show_gallery'      => true,
		'show_map_inquiry'  => true,
		'show_related'      => true,
		'overview_kicker'   => __( 'PROJECT OVERVIEW', 'lakhani-core' ),
		'highlights_kicker' => __( 'ARCHITECTURAL HIGHLIGHTS', 'lakhani-core' ),
		'specs_kicker'      => __( 'SPECIFICATIONS', 'lakhani-core' ),
		'specs_heading'     => __( 'Structural & Space Metrics', 'lakhani-core' ),
		'plans_kicker'      => __( 'BOOKING FLOOR PLANS', 'lakhani-core' ),
		'plans_heading'     => __( 'Levels, Residences & Showrooms', 'lakhani-core' ),
		'amenities_kicker'  => __( 'LIFESTYLE & INFRASTRUCTURE', 'lakhani-core' ),
		'amenities_heading' => __( 'Available Amenities', 'lakhani-core' ),
		'gallery_kicker'    => __( 'ARCHITECTURAL GALLERY', 'lakhani-core' ),
		'gallery_heading'   => __( 'Exteriors, Interiors & Amenities', 'lakhani-core' ),
		'map_kicker'        => __( 'LOCATION & SITE ACCESS', 'lakhani-core' ),
		'map_heading'       => __( 'Site Map & Inquiry', 'lakhani-core' ),
		'form_kicker'       => __( 'DIRECT BOOKING DESK', 'lakhani-core' ),
		'form_heading'      => __( 'Request Floor Plans & Availability', 'lakhani-core' ),
		'related_kicker'    => __( 'MORE DEVELOPMENTS', 'lakhani-core' ),
		'related_heading'   => __( 'Related Projects', 'lakhani-core' ),
	);
	$cfg      = wp_parse_args( $opts, $defaults );
	$data     = lakhani_get_project_data( $post_id );
	$hero_url = get_the_post_thumbnail_url( $post_id, 'lakhani-hero' );
	if ( ! $hero_url && function_exists( 'lakhani_asset_image_url' ) ) {
		$hero_url = lakhani_asset_image_url( 'hero-twilight-towers.jpg' );
	}
	?>
	<?php if ( $cfg['show_hero'] ) : ?>
	<!-- 1. Full-Width Project Hero -->
	<section class="lk-single-hero" style="background-image:url('<?php echo esc_url( $hero_url ); ?>');">
		<div class="lk-container">
			<div style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:18px;">
				<?php foreach ( $data['categories'] as $cat ) : ?>
					<span class="lk-meta-pill"><?php echo esc_html( $cat ); ?></span>
				<?php endforeach; ?>
				<?php if ( ! empty( $data['status'] ) ) : ?>
					<span class="lk-meta-pill lk-status-pill"><?php echo esc_html( $data['status'] ); ?></span>
				<?php endif; ?>
			</div>
			<h1><?php echo esc_html( get_the_title( $post_id ) ); ?></h1>
			<?php if ( ! empty( $data['location_label'] ) ) : ?>
				<p class="lk-page-subtitle"><?php echo esc_html( $data['location_label'] ); ?></p>
			<?php endif; ?>
			<?php if ( ! empty( $data['builder'] ) ) : ?>
				<p style="color:#ffffff;opacity:0.9;font-weight:600;margin-top:8px;"><?php echo esc_html( $data['builder'] ); ?></p>
			<?php endif; ?>
		</div>
	</section>
	<?php endif; ?>

	<?php if ( $cfg['show_overview'] ) : ?>
	<!-- 2. Project Overview & Architectural Highlights -->
	<section class="lk-section">
		<div class="lk-container">
			<div class="lk-featured-split">
				<div>
					<span class="lk-kicker"><?php echo esc_html( $cfg['overview_kicker'] ); ?></span>
					<h2 class="lk-section-heading"><?php echo esc_html( $data['subtitle'] ?: get_the_title( $post_id ) ); ?></h2>
					<div class="lk-prose">
						<?php echo wp_kses_post( apply_filters( 'the_content', get_post_field( 'post_content', $post_id ) ) ); ?>
					</div>
				</div>
				<div>
					<?php if ( ! empty( $data['highlights'] ) ) : ?>
						<div class="lk-contact-card">
							<span class="lk-kicker"><?php echo esc_html( $cfg['highlights_kicker'] ); ?></span>
							<ul class="lk-plan-room-list">
								<?php foreach ( $data['highlights'] as $hl ) : ?>
									<li><span><?php echo esc_html( $hl ); ?></span></li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<!-- 3. Project Specifications -->
	<?php if ( $cfg['show_specs'] && ! empty( $data['specs'] ) ) : ?>
	<section class="lk-section" style="padding-top:0;">
		<div class="lk-container">
			<span class="lk-kicker"><?php echo esc_html( $cfg['specs_kicker'] ); ?></span>
			<h2 class="lk-section-heading"><?php echo esc_html( $cfg['specs_heading'] ); ?></h2>
			<div class="lk-specs-table">
				<?php foreach ( $data['specs'] as $spec ) : ?>
					<div class="lk-spec-box">
						<span><?php echo esc_html( $spec['label'] ); ?></span>
						<strong><?php echo esc_html( $spec['value'] ); ?></strong>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<!-- 4. Interactive Floor Plans & Unit Types -->
	<?php if ( $cfg['show_plans'] && ! empty( $data['floor_plans'] ) ) : ?>
	<section class="lk-section lk-section-soft" id="project-floorplans">
		<div class="lk-container">
			<span class="lk-kicker"><?php echo esc_html( $cfg['plans_kicker'] ); ?></span>
			<h2 class="lk-section-heading"><?php echo esc_html( $cfg['plans_heading'] ); ?></h2>
			<?php lakhani_render_floor_plans_markup( $data['floor_plans'], '#project-inquiry-section' ); ?>
		</div>
	</section>
	<?php endif; ?>

	<!-- 5. Amenities -->
	<?php if ( $cfg['show_amenities'] && ! empty( $data['amenities'] ) ) : ?>
	<section class="lk-section">
		<div class="lk-container">
			<span class="lk-kicker"><?php echo esc_html( $cfg['amenities_kicker'] ); ?></span>
			<h2 class="lk-section-heading"><?php echo esc_html( $cfg['amenities_heading'] ); ?></h2>
			<div class="lk-amenities-grid">
				<?php foreach ( $data['amenities'] as $am ) : ?>
					<div class="lk-amenity-pill">
						<span class="lk-amenity-dot"></span>
						<span><?php echo esc_html( $am ); ?></span>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<!-- 6. Image Gallery -->
	<?php if ( $cfg['show_gallery'] && ! empty( $data['gallery_ids'] ) ) : ?>
	<section class="lk-section" style="padding-top:0;">
		<div class="lk-container">
			<span class="lk-kicker"><?php echo esc_html( $cfg['gallery_kicker'] ); ?></span>
			<h2 class="lk-section-heading"><?php echo esc_html( $cfg['gallery_heading'] ); ?></h2>
			<div class="lk-masonry-grid">
				<?php foreach ( $data['gallery_ids'] as $gid ) :
					$full_url = wp_get_attachment_image_url( absint( $gid ), 'large' );
					$alt      = get_post_meta( absint( $gid ), '_wp_attachment_image_alt', true ) ?: get_the_title( absint( $gid ) );
					if ( ! $full_url ) continue;
					?>
					<div class="lk-masonry-item" data-lk-lightbox="<?php echo esc_url( $full_url ); ?>" data-lk-caption="<?php echo esc_attr( $alt ); ?>">
						<img src="<?php echo esc_url( $full_url ); ?>" alt="<?php echo esc_attr( $alt ); ?>" loading="lazy">
						<?php if ( $alt ) : ?>
							<div class="lk-masonry-caption"><?php echo esc_html( $alt ); ?></div>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<?php if ( $cfg['show_map_inquiry'] ) : ?>
	<!-- 7. Location Map & Project Inquiry CTA -->
	<section class="lk-section lk-section-alt" id="project-inquiry-section">
		<div class="lk-container">
			<div class="lk-contact-grid">
				<div>
					<span class="lk-kicker"><?php echo esc_html( $cfg['map_kicker'] ); ?></span>
					<h2 class="lk-section-heading"><?php echo esc_html( $cfg['map_heading'] ); ?></h2>
					<p class="lk-lead"><?php echo esc_html( $data['location_label'] ?: __( 'Editable project location placeholder — update Google Maps embed URL in Project Details.', 'lakhani-core' ) ); ?></p>
					<div style="margin-top:24px;border-radius:16px;overflow:hidden;border:1px solid var(--lk-border-light);background:#fff;min-height:300px;display:flex;align-items:center;justify-content:center;">
						<?php if ( ! empty( $data['map_embed'] ) ) : ?>
							<iframe src="<?php echo esc_url( $data['map_embed'] ); ?>" width="100%" height="340" style="border:0;" allowfullscreen loading="lazy"></iframe>
						<?php else : ?>
							<div style="padding:36px;text-align:center;color:var(--lk-muted);">
								<strong><?php esc_html_e( 'Map Placeholder', 'lakhani-core' ); ?></strong>
								<p style="margin:8px 0 0;font-size:0.9rem;"><?php esc_html_e( 'Paste your Google Maps embed URL in Projects → Edit Project → Location Map Embed URL.', 'lakhani-core' ); ?></p>
							</div>
						<?php endif; ?>
					</div>
				</div>
				<div class="lk-contact-card">
					<span class="lk-kicker"><?php echo esc_html( $cfg['form_kicker'] ); ?></span>
					<h3 style="font-size:1.75rem;margin-bottom:16px;"><?php echo esc_html( $cfg['form_heading'] ); ?></h3>
					<?php lakhani_render_inquiry_form_markup( array( 'default_proj' => get_the_title( $post_id ) ) ); ?>
				</div>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<!-- 8. Related Projects -->
	<?php
	if ( $cfg['show_related'] ) :
	$rel_ids = ! empty( $data['related_ids'] ) ? $data['related_ids'] : get_posts(
		array(
			'post_type'      => 'lakhani_project',
			'posts_per_page' => 3,
			'exclude'        => array( $post_id ),
			'fields'         => 'ids',
		)
	);
	if ( ! empty( $rel_ids ) ) :
		?>
		<section class="lk-section">
			<div class="lk-container">
				<span class="lk-kicker"><?php echo esc_html( $cfg['related_kicker'] ); ?></span>
				<h2 class="lk-section-heading"><?php echo esc_html( $cfg['related_heading'] ); ?></h2>
				<div class="lk-portfolio-grid lk-cols-3">
					<?php foreach ( $rel_ids as $rid ) :
						$rdata  = lakhani_get_project_data( $rid );
						$rthumb = get_the_post_thumbnail_url( $rid, 'lakhani-card' ) ?: ( function_exists( 'lakhani_asset_image_url' ) ? lakhani_asset_image_url( 'exterior-daytime-towers.jpg' ) : '' );
						?>
						<article class="lk-project-card">
							<a href="<?php echo esc_url( get_permalink( $rid ) ); ?>" class="lk-project-card-media">
								<img src="<?php echo esc_url( $rthumb ); ?>" alt="<?php echo esc_attr( get_the_title( $rid ) ); ?>" loading="lazy">
							</a>
							<div class="lk-project-card-body">
								<div class="lk-project-location"><?php echo esc_html( $rdata['location_label'] ); ?></div>
								<h3><a href="<?php echo esc_url( get_permalink( $rid ) ); ?>"><?php echo esc_html( get_the_title( $rid ) ); ?></a></h3>
								<a href="<?php echo esc_url( get_permalink( $rid ) ); ?>" class="lk-link-arrow"><?php esc_html_e( 'View Details', 'lakhani-core' ); ?> &rarr;</a>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; endif;
}
