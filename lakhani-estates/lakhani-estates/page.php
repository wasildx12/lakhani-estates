<?php
/**
 * Standard Page Template (Full Elementor Canvas / Content Compatibility)
 *
 * @package Lakhani_Estates
 */

get_header();

while ( have_posts() ) :
	the_post();
	$is_elementor = (bool) get_post_meta( get_the_ID(), '_elementor_edit_mode', true );
	if ( $is_elementor ) :
		the_content();
	else :
		?>
		<div class="lk-page-banner">
			<div class="lk-container">
				<h1 class="lk-page-title"><?php the_title(); ?></h1>
			</div>
		</div>
		<section class="lk-section">
			<div class="lk-container lk-prose">
				<?php the_content(); ?>
			</div>
		</section>
		<?php
	endif;
endwhile;

get_footer();
