<?php
/**
 * 404 Not Found Template
 *
 * @package Lakhani_Estates
 */

get_header();
?>
<section class="lk-page-banner">
	<div class="lk-container lk-center">
		<span class="lk-kicker">404</span>
		<h1 class="lk-page-title"><?php esc_html_e( 'Page Not Found', 'lakhani-estates' ); ?></h1>
		<p class="lk-page-subtitle"><?php esc_html_e( 'The page or development you requested could not be located.', 'lakhani-estates' ); ?></p>
		<div style="margin-top:24px;">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="lk-btn lk-btn-primary"><?php esc_html_e( 'Return Home', 'lakhani-estates' ); ?></a>
		</div>
	</div>
</section>
<?php
get_footer();
