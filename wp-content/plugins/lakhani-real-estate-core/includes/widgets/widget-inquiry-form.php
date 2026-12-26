<?php
/**
 * Elementor Widget: Contact & Property Inquiry Section (All Labels, Placeholders & Styles Editable)
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Lakhani_Widget_Inquiry_Form extends \Elementor\Widget_Base {

	public function get_name() { return 'lakhani_inquiry_form'; }
	public function get_title() { return __( 'Contact & Inquiry Section', 'lakhani-core' ); }
	public function get_icon() { return 'eicon-form-horizontal'; }
	public function get_categories() { return array( 'lakhani-estates' ); }

	protected function register_controls() {
		$this->start_controls_section( 'section_inquiry', array( 'label' => __( 'Contact Information & Heading', 'lakhani-core' ) ) );

		$this->add_control( 'kicker', array( 'label' => __( 'Kicker', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'CONNECT WITH OUR TEAM', 'lakhani-core' ) ) );
		$this->add_control( 'heading', array( 'label' => __( 'Heading', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Request Booking Details or a Private Viewing', 'lakhani-core' ) ) );
		$this->add_control( 'description', array( 'label' => __( 'Description', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => __( 'Submit an inquiry regarding GM Lakhani Towers residential units, penthouse duplexes, or commercial showroom spaces.', 'lakhani-core' ) ) );
		$this->add_control( 'address', array( 'label' => __( 'Office Address (Placeholder)', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Sales & Experience Gallery — [Add Official Address]', 'lakhani-core' ) ) );
		$this->add_control( 'phone', array( 'label' => __( 'Phone (Placeholder)', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( '+92 (000) 000-0000 [Placeholder]', 'lakhani-core' ) ) );
		$this->add_control( 'email', array( 'label' => __( 'Display Email (Placeholder)', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'inquiries@example-lakhani-estates.com' ) );
		$this->add_control( 'recipient_email', array( 'label' => __( 'Notification Recipient Email', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => get_option( 'admin_email' ) ) );
		$this->add_control( 'map_embed_url', array( 'label' => __( 'Google Maps Embed URL (Optional)', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '' ) );

		$this->end_controls_section();

		$this->start_controls_section( 'section_form_fields', array( 'label' => __( 'Form Field Labels & Placeholders', 'lakhani-core' ) ) );
		$this->add_control( 'name_label', array( 'label' => __( 'Name Field Label', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Full Name *', 'lakhani-core' ) ) );
		$this->add_control( 'name_placeholder', array( 'label' => __( 'Name Placeholder', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Your full name', 'lakhani-core' ) ) );
		$this->add_control( 'email_label', array( 'label' => __( 'Email Field Label', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Email Address *', 'lakhani-core' ) ) );
		$this->add_control( 'email_placeholder', array( 'label' => __( 'Email Placeholder', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'you@example.com' ) );
		$this->add_control( 'phone_label', array( 'label' => __( 'Phone Field Label', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Phone Number', 'lakhani-core' ) ) );
		$this->add_control( 'phone_placeholder', array( 'label' => __( 'Phone Placeholder', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '+92 300 0000000' ) );
		$this->add_control( 'project_label', array( 'label' => __( 'Project Dropdown Label', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Interested Project', 'lakhani-core' ) ) );
		$this->add_control( 'message_label', array( 'label' => __( 'Message Field Label', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Inquiry Message *', 'lakhani-core' ) ) );
		$this->add_control( 'message_placeholder', array( 'label' => __( 'Message Placeholder', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => __( 'Tell us about your preferred unit type (Type-A, B, C, Penthouse or Commercial Showroom) or request booking details...', 'lakhani-core' ) ) );
		$this->add_control( 'button_text', array( 'label' => __( 'Submit Button Text', 'lakhani-core' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Submit Inquiry', 'lakhani-core' ) ) );
		$this->end_controls_section();

		Lakhani_Widget_Style_Helper::add_section_style_controls(
			$this,
			array(
				'card'   => '{{WRAPPER}} .lk-contact-card, {{WRAPPER}} .lk-spec-box',
				'button' => '{{WRAPPER}} .lk-ajax-inquiry-form .lk-btn',
			)
		);
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		?>
		<section class="lk-section lk-section-soft" id="contact-inquiry">
			<div class="lk-container lk-contact-grid">
				<div data-lk-reveal>
					<span class="lk-kicker"><?php echo esc_html( $s['kicker'] ); ?></span>
					<h2 class="lk-section-heading"><?php echo esc_html( $s['heading'] ); ?></h2>
					<p class="lk-lead" style="margin-bottom:28px;"><?php echo esc_html( $s['description'] ); ?></p>

					<div class="lk-specs-table" style="grid-template-columns:1fr;margin-bottom:24px;">
						<div class="lk-spec-box"><span><?php esc_html_e( 'Address', 'lakhani-core' ); ?></span><strong><?php echo esc_html( $s['address'] ); ?></strong></div>
						<div class="lk-spec-box"><span><?php esc_html_e( 'Direct Line', 'lakhani-core' ); ?></span><strong><?php echo esc_html( $s['phone'] ); ?></strong></div>
						<div class="lk-spec-box"><span><?php esc_html_e( 'Email', 'lakhani-core' ); ?></span><strong><?php echo esc_html( $s['email'] ); ?></strong></div>
					</div>

					<?php if ( ! empty( $s['map_embed_url'] ) ) : ?>
						<div style="border-radius:14px;overflow:hidden;border:1px solid var(--lk-border-light);">
							<iframe src="<?php echo esc_url( $s['map_embed_url'] ); ?>" width="100%" height="240" style="border:0;" allowfullscreen loading="lazy"></iframe>
						</div>
					<?php else : ?>
						<div class="lk-spec-box" style="text-align:center;color:var(--lk-muted);">
							<span><?php esc_html_e( 'Interactive Map Placeholder', 'lakhani-core' ); ?></span>
							<p style="margin:6px 0 0;font-size:0.88rem;"><?php esc_html_e( 'Paste your Google Maps embed URL in this widget settings panel to display a live map.', 'lakhani-core' ); ?></p>
						</div>
					<?php endif; ?>
				</div>

				<div class="lk-contact-card" data-lk-reveal>
					<?php
					if ( function_exists( 'lakhani_render_inquiry_form_markup' ) ) {
						lakhani_render_inquiry_form_markup(
							array(
								'button_text'         => $s['button_text'],
								'recipient'           => $s['recipient_email'],
								'name_label'          => $s['name_label'],
								'name_placeholder'    => $s['name_placeholder'],
								'email_label'         => $s['email_label'],
								'email_placeholder'   => $s['email_placeholder'],
								'phone_label'         => $s['phone_label'],
								'phone_placeholder'   => $s['phone_placeholder'],
								'project_label'       => $s['project_label'],
								'message_label'       => $s['message_label'],
								'message_placeholder' => $s['message_placeholder'],
							)
						);
					}
					?>
				</div>
			</div>
		</section>
		<?php
	}
}
