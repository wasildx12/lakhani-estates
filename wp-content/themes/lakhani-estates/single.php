<?php
/**
 * Single Blog Post Template
 *
 * @package Lakhani_Estates
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<div class="lk-page-banner">
		<div class="lk-container">
			<h1 class="lk-page-title"><?php the_title(); ?></h1>
		</div>
	</div>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'lk-section' ); ?>>
		<div class="lk-container lk-prose">
			<?php
			if ( has_post_thumbnail() ) {
				echo '<div class="lk-single-featured">';
				the_post_thumbnail( 'large' );
				echo '</div>';
			}
			the_content();
			?>
		</div>
	</article>
	<?php
endwhile;

get_footer();
