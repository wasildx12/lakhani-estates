<?php
/**
 * Single Project Detail Template
 *
 * Checks Elementor Pro / Free Elementor Single Project template first.
 * Otherwise renders a comprehensive, dynamic, scalable project page pulling
 * all custom fields, floor plans, specifications, amenities, gallery, map, and related projects.
 *
 * @package Lakhani_Estates
 */

get_header();

if ( ! lakhani_render_elementor_location( 'single_project' ) ) :
	while ( have_posts() ) :
		the_post();
		if ( function_exists( 'lakhani_render_single_project_markup' ) ) {
			lakhani_render_single_project_markup( get_the_ID() );
		} else {
			?>
			<section class="lk-section lk-container">
				<h1><?php the_title(); ?></h1>
				<?php the_content(); ?>
			</section>
			<?php
		}
	endwhile;
endif;

get_footer();
