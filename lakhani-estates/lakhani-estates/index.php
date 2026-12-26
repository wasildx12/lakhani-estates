<?php
/**
 * Main Index Fallback Template
 *
 * @package Lakhani_Estates
 */

get_header();
?>
<div class="lk-page-header-spacer"></div>
<section class="lk-section lk-container">
	<?php if ( have_posts() ) : ?>
		<div class="lk-archive-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'lk-post-card' ); ?>>
					<?php if ( has_post_thumbnail() ) : ?>
						<a href="<?php the_permalink(); ?>" class="lk-post-thumb">
							<?php the_post_thumbnail( 'lakhani-card' ); ?>
						</a>
					<?php endif; ?>
					<div class="lk-post-body">
						<h2 class="lk-post-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<div class="lk-post-excerpt"><?php the_excerpt(); ?></div>
						<a href="<?php the_permalink(); ?>" class="lk-link-arrow"><?php esc_html_e( 'Read More', 'lakhani-estates' ); ?> &rarr;</a>
					</div>
				</article>
				<?php
			endwhile;
			?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'No content found.', 'lakhani-estates' ); ?></p>
	<?php endif; ?>
</section>
<?php
get_footer();
