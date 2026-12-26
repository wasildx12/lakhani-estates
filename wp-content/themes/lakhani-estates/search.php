<?php
/**
 * Search Results Template
 *
 * @package Lakhani_Estates
 */

get_header();
?>
<section class="lk-page-banner">
	<div class="lk-container">
		<span class="lk-kicker"><?php esc_html_e( 'SEARCH', 'lakhani-estates' ); ?></span>
		<h1 class="lk-page-title">
			<?php
			/* translators: %s: search query */
			printf( esc_html__( 'Results for: %s', 'lakhani-estates' ), esc_html( get_search_query() ) );
			?>
		</h1>
	</div>
</section>

<section class="lk-section">
	<div class="lk-container">
		<?php if ( have_posts() ) : ?>
			<div class="lk-portfolio-grid lk-cols-3">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article class="lk-project-card">
						<div class="lk-project-card-media">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'lakhani-card' ); ?>
							<?php else : ?>
								<img src="<?php echo esc_url( lakhani_asset_image_url( 'exterior-daytime-towers.jpg' ) ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
							<?php endif; ?>
						</div>
						<div class="lk-project-card-body">
							<span class="lk-meta-pill"><?php echo esc_html( get_post_type_object( get_post_type() )->labels->singular_name ?? 'Page' ); ?></span>
							<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
							<a href="<?php the_permalink(); ?>" class="lk-link-arrow"><?php esc_html_e( 'View Details', 'lakhani-estates' ); ?> &rarr;</a>
						</div>
					</article>
					<?php
				endwhile;
				?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'No matching projects or pages were found. Try another keyword.', 'lakhani-estates' ); ?></p>
			<?php get_search_form(); ?>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
