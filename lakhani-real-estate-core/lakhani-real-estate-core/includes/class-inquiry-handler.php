<?php
/**
 * Secure Project Inquiry Handler + Inquiries Admin CPT
 *
 * Includes nonce verification, honeypot field, email validation, DB persistence,
 * and wp_mail() notifications.
 *
 * @package Lakhani_Real_Estate_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Lakhani_Inquiry_Handler {

	public static function init() {
		add_action( 'init', array( __CLASS__, 'register_inquiry_cpt' ) );
		add_action( 'wp_ajax_lakhani_submit_inquiry', array( __CLASS__, 'handle_submission' ) );
		add_action( 'wp_ajax_nopriv_lakhani_submit_inquiry', array( __CLASS__, 'handle_submission' ) );
		add_filter( 'manage_lakhani_inquiry_posts_columns', array( __CLASS__, 'admin_columns' ) );
		add_action( 'manage_lakhani_inquiry_posts_custom_column', array( __CLASS__, 'admin_column_content' ), 10, 2 );
	}

	public static function register_inquiry_cpt() {
		register_post_type(
			'lakhani_inquiry',
			array(
				'labels'          => array(
					'name'          => __( 'Project Inquiries', 'lakhani-core' ),
					'singular_name' => __( 'Inquiry', 'lakhani-core' ),
				),
				'public'          => false,
				'show_ui'         => true,
				'menu_icon'       => 'dashicons-email-alt',
				'menu_position'   => 6,
				'supports'        => array( 'title', 'editor' ),
				'capability_type' => 'post',
			)
		);
	}

	public static function admin_columns( $cols ) {
		return array(
			'cb'         => $cols['cb'],
			'title'      => __( 'Inquiry', 'lakhani-core' ),
			'lk_email'   => __( 'Email', 'lakhani-core' ),
			'lk_phone'   => __( 'Phone', 'lakhani-core' ),
			'lk_project' => __( 'Interested Project', 'lakhani-core' ),
			'date'       => $cols['date'],
		);
	}

	public static function admin_column_content( $col, $post_id ) {
		if ( 'lk_email' === $col ) {
			echo esc_html( get_post_meta( $post_id, '_lk_inq_email', true ) );
		} elseif ( 'lk_phone' === $col ) {
			echo esc_html( get_post_meta( $post_id, '_lk_inq_phone', true ) );
		} elseif ( 'lk_project' === $col ) {
			echo esc_html( get_post_meta( $post_id, '_lk_inq_project', true ) );
		}
	}

	public static function handle_submission() {
		$nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';
		if ( ! wp_verify_nonce( $nonce, 'lakhani_inquiry_nonce' ) ) {
			wp_send_json_error( array( 'message' => __( 'Security check failed. Please refresh and try again.', 'lakhani-core' ) ), 403 );
		}

		// Honeypot spam protection
		if ( ! empty( $_POST['website_url_trap'] ) ) {
			wp_send_json_success( array( 'message' => __( 'Thank you. Your inquiry has been received.', 'lakhani-core' ) ) );
		}

		$name    = sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) );
		$email   = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
		$phone   = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
		$project = sanitize_text_field( wp_unslash( $_POST['project'] ?? '' ) );
		$message = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );
		$to_addr = sanitize_email( wp_unslash( $_POST['recipient'] ?? '' ) );

		if ( empty( $name ) || ! is_email( $email ) || empty( $message ) ) {
			wp_send_json_error( array( 'message' => __( 'Please enter your name, a valid email address, and your message.', 'lakhani-core' ) ), 400 );
		}

		$inquiry_id = wp_insert_post(
			array(
				'post_type'    => 'lakhani_inquiry',
				'post_status'  => 'publish',
				'post_title'   => sprintf( '%s — %s', $name, $project ?: __( 'General Inquiry', 'lakhani-core' ) ),
				'post_content' => $message,
			)
		);

		if ( $inquiry_id && ! is_wp_error( $inquiry_id ) ) {
			update_post_meta( $inquiry_id, '_lk_inq_email', $email );
			update_post_meta( $inquiry_id, '_lk_inq_phone', $phone );
			update_post_meta( $inquiry_id, '_lk_inq_project', $project );
		}

		$notify_to = is_email( $to_addr ) ? $to_addr : get_option( 'admin_email' );
		$subject   = sprintf( '[%s] New Property Inquiry: %s', get_bloginfo( 'name' ), $project ?: 'General' );
		$body      = "Name: {$name}\nEmail: {$email}\nPhone: {$phone}\nProject: {$project}\n\nMessage:\n{$message}\n";
		$headers   = array( 'Reply-To: ' . $name . ' <' . $email . '>' );

		@wp_mail( $notify_to, $subject, $body, $headers ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged

		wp_send_json_success(
			array(
				'message' => __( 'Thank you! Your inquiry has been logged and our advisory team will respond shortly.', 'lakhani-core' ),
			)
		);
	}
}
