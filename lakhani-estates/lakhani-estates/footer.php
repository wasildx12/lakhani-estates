<?php
/**
 * Theme Footer Template
 *
 * Uses Elementor Pro Theme Builder or Free Elementor Footer Template if configured,
 * otherwise renders a clean, sophisticated multi-column real estate footer.
 *
 * @package Lakhani_Estates
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
</main><!-- #lk-main-content -->

<?php if ( ! lakhani_render_elementor_location( 'footer' ) ) : ?>
<footer id="lk-site-footer" class="lk-footer">
	<div class="lk-container">
		<div class="lk-footer-grid">
			<div class="lk-footer-brand">
				<?php lakhani_site_brand_html(); ?>
				<p class="lk-footer-desc">
					<?php echo esc_html( get_theme_mod( 'lakhani_company_tagline', __( 'Thoughtfully engineered residential and commercial developments built for enduring architectural value.', 'lakhani-estates' ) ) ); ?>
				</p>
				<div class="lk-footer-socials" aria-label="<?php esc_attr_e( 'Social Media', 'lakhani-estates' ); ?>">
					<a href="#" aria-label="Instagram">IG</a>
					<a href="#" aria-label="LinkedIn">IN</a>
					<a href="#" aria-label="Facebook">FB</a>
					<a href="#" aria-label="YouTube">YT</a>
				</div>
			</div>

			<div class="lk-footer-col">
				<h4><?php esc_html_e( 'Quick Links', 'lakhani-estates' ); ?></h4>
				<?php
				if ( has_nav_menu( 'footer_quick' ) ) {
					wp_nav_menu( array( 'theme_location' => 'footer_quick', 'container' => false, 'menu_class' => 'lk-footer-links' ) );
				} else {
					echo '<ul class="lk-footer-links">';
					echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'lakhani-estates' ) . '</a></li>';
					echo '<li><a href="' . esc_url( home_url( '/projects/' ) ) . '">' . esc_html__( 'All Projects', 'lakhani-estates' ) . '</a></li>';
					echo '<li><a href="' . esc_url( home_url( '/about-us/' ) ) . '">' . esc_html__( 'About Us', 'lakhani-estates' ) . '</a></li>';
					echo '<li><a href="' . esc_url( home_url( '/locations/' ) ) . '">' . esc_html__( 'Locations', 'lakhani-estates' ) . '</a></li>';
					echo '<li><a href="' . esc_url( home_url( '/contact/' ) ) . '">' . esc_html__( 'Contact', 'lakhani-estates' ) . '</a></li>';
					echo '</ul>';
				}
				?>
			</div>

			<div class="lk-footer-col">
				<h4><?php esc_html_e( 'Developments', 'lakhani-estates' ); ?></h4>
				<ul class="lk-footer-links">
					<li><a href="<?php echo esc_url( home_url( '/residential/' ) ); ?>"><?php esc_html_e( 'Residential Projects', 'lakhani-estates' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/commercial/' ) ); ?>"><?php esc_html_e( 'Commercial & Retail', 'lakhani-estates' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/projects/' ) ); ?>"><?php esc_html_e( 'GM Lakhani Towers', 'lakhani-estates' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/projects/' ) ); ?>"><?php esc_html_e( 'Floor Plans & Booking', 'lakhani-estates' ); ?></a></li>
				</ul>
			</div>

			<div class="lk-footer-col">
				<h4><?php esc_html_e( 'Contact (Placeholder)', 'lakhani-estates' ); ?></h4>
				<ul class="lk-footer-contact">
					<li><?php echo esc_html( get_theme_mod( 'lakhani_contact_address', __( 'Sales & Experience Gallery — [Add Official Address]', 'lakhani-estates' ) ) ); ?></li>
					<li><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', get_theme_mod( 'lakhani_contact_phone', '+920000000000' ) ) ); ?>"><?php echo esc_html( get_theme_mod( 'lakhani_contact_phone', '+92 (000) 000-0000' ) ); ?></a></li>
					<li><a href="mailto:<?php echo esc_attr( get_theme_mod( 'lakhani_contact_email', 'inquiries@example-lakhani-estates.com' ) ); ?>"><?php echo esc_html( get_theme_mod( 'lakhani_contact_email', 'inquiries@example-lakhani-estates.com' ) ); ?></a></li>
				</ul>
			</div>
		</div>

		<div class="lk-footer-bottom">
			<p class="lk-copyright"><?php echo esc_html( get_theme_mod( 'lakhani_footer_copyright', '© ' . gmdate( 'Y' ) . ' GM Lakhani Developments (Sample Placeholder). All rights reserved.' ) ); ?></p>
			<div class="lk-legal-links">
				<a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>"><?php esc_html_e( 'Privacy Policy', 'lakhani-estates' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/terms-conditions/' ) ); ?>"><?php esc_html_e( 'Terms & Conditions', 'lakhani-estates' ); ?></a>
			</div>
		</div>
	</div>
</footer>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
