<?php
/**
 * Elementor Widget: Editable Header Navigation (Free Elementor + Theme Builder Ready)
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Lakhani_Widget_Header_Nav extends \Elementor\Widget_Base {

	public function get_name() { return 'lakhani_header_nav'; }
	public function get_title() { return __( 'Lakhani Header Navigation', 'lakhani-core' ); }
	public function get_icon() { return 'eicon-nav-menu'; }
	public function get_categories() { return array( 'lakhani-estates' ); }

	protected function register_controls() {
		$this->start_controls_section( 'section_header', array( 'label' => __( 'Header Settings', 'lakhani-core' ) ) );

		$this->add_control( 'logo', array( 'label' => __( 'Company Logo (Optional)', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::MEDIA ) );
		$this->add_control( 'brand_title', array( 'label' => __( 'Wordmark Title', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'GM LAKHANI' ) );
		$this->add_control( 'brand_subtitle', array( 'label' => __( 'Wordmark Subtitle', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'REAL ESTATE DEVELOPMENTS' ) );
		$this->add_control( 'cta_text', array( 'label' => __( 'CTA Button Text', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Enquire Now', 'lakhani-core' ) ) );
		$this->add_control( 'cta_url', array( 'label' => __( 'CTA Button Link', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::URL, 'default' => array( 'url' => '#contact-inquiry' ) ) );
		$this->add_control( 'show_search', array( 'label' => __( 'Show Search Icon', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ) );

		$menus = wp_get_nav_menus();
		$menu_opts = array( '' => __( 'Primary Theme Menu (Default)', 'lakhani-core' ) );
		foreach ( $menus as $m ) {
			$menu_opts[ $m->slug ] = $m->name;
		}
		$this->add_control( 'menu_slug', array( 'label' => __( 'Navigation Menu', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::SELECT, 'options' => $menu_opts, 'default' => '' ) );

		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		$logo_url = $s['logo']['url'] ?? '';
		$menu_args = array(
			'menu_class' => 'lk-nav-list',
			'container'  => false,
			'depth'      => 2,
		);
		if ( ! empty( $s['menu_slug'] ) ) {
			$menu_args['menu'] = $s['menu_slug'];
		} else {
			$menu_args['theme_location'] = 'primary';
		}
		?>
		<header id="lk-site-header" class="lk-header" data-sticky="true">
			<div class="lk-container lk-header-inner">
				<div class="lk-header-left">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="lk-brand-mark" rel="home">
						<?php if ( $logo_url ) : ?>
							<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( $s['brand_title'] ); ?>" style="max-height:44px;width:auto;">
						<?php else : ?>
							<span class="lk-brand-icon" aria-hidden="true">
								<svg width="28" height="28" viewBox="0 0 32 32" fill="none"><path d="M5 27V11L11 7V27M13 27V4L19 7V27M21 27V13L27 16V27" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><path d="M3 27H29" stroke="#C6A46A" stroke-width="1.8" stroke-linecap="round"/></svg>
							</span>
							<span class="lk-brand-text">
								<span class="lk-brand-name"><?php echo esc_html( $s['brand_title'] ); ?></span>
								<span class="lk-brand-sub"><?php echo esc_html( $s['brand_subtitle'] ); ?></span>
							</span>
						<?php endif; ?>
					</a>
				</div>

				<nav class="lk-nav-desktop" aria-label="<?php esc_attr_e( 'Primary Navigation', 'lakhani-core' ); ?>">
					<?php
					if ( has_nav_menu( 'primary' ) || ! empty( $s['menu_slug'] ) ) {
						wp_nav_menu( $menu_args );
					}
					?>
				</nav>

				<div class="lk-header-actions">
					<?php if ( 'yes' === $s['show_search'] ) : ?>
						<button type="button" class="lk-icon-btn lk-search-trigger" aria-label="<?php esc_attr_e( 'Open Search', 'lakhani-core' ); ?>">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
						</button>
					<?php endif; ?>
					<a href="<?php echo esc_url( $s['cta_url']['url'] ?? '#contact-inquiry' ); ?>" class="lk-btn lk-btn-gold lk-header-cta">
						<?php echo esc_html( $s['cta_text'] ); ?>
					</a>
					<button type="button" class="lk-mobile-toggle" aria-label="<?php esc_attr_e( 'Toggle Menu', 'lakhani-core' ); ?>" aria-expanded="false" aria-controls="lk-mobile-drawer">
						<span></span><span></span><span></span>
					</button>
				</div>
			</div>

			<div id="lk-search-overlay" class="lk-search-overlay" hidden>
				<div class="lk-container lk-search-overlay-inner">
					<?php get_search_form(); ?>
					<button type="button" class="lk-search-close" aria-label="<?php esc_attr_e( 'Close Search', 'lakhani-core' ); ?>">&times;</button>
				</div>
			</div>

			<div id="lk-mobile-drawer" class="lk-mobile-drawer" hidden>
				<nav>
					<?php
					$mob_args = $menu_args;
					$mob_args['menu_class'] = 'lk-mobile-nav-list';
					wp_nav_menu( $mob_args );
					?>
					<a href="<?php echo esc_url( $s['cta_url']['url'] ?? '#contact-inquiry' ); ?>" class="lk-btn lk-btn-gold lk-mobile-cta">
						<?php echo esc_html( $s['cta_text'] ); ?>
					</a>
				</nav>
			</div>
		</header>
		<?php
	}
}
