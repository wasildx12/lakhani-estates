<?php
/**
 * Projects Archive Template
 *
 * @package Lakhani_Estates
 */

get_header();

if ( ! lakhani_render_elementor_location( 'archive_project' ) ) :
	?>
	<section class="lk-page-banner">
		<div class="lk-container">
			<span class="lk-kicker"><?php esc_html_e( 'DEVELOPMENT PORTFOLIO', 'lakhani-estates' ); ?></span>
			<h1 class="lk-page-title"><?php post_type_archive_title( '', true ) ?: esc_html_e( 'Our Projects', 'lakhani-estates' ); ?></h1>
			<p class="lk-page-subtitle"><?php esc_html_e( 'Explore our flagship mixed-use, residential, and commercial developments.', 'lakhani-estates' ); ?></p>
		</div>
	</section>

	<section class="lk-section">
		<div class="lk-container">
			<?php
			if ( function_exists( 'lakhani_render_portfolio_grid_markup' ) ) {
				lakhani_render_portfolio_grid_markup(
					array(
						'posts_per_page' => 12,
						'show_filters'   => true,
						'columns'        => 3,
					)
				);
			}
			?>
		</div>
	</section>
	<?php
endif;

get_footer();
