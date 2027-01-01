<?php
/**
 * Investor & Partnership Inquiry Form Handler (CSRF Nonce + Honeypot + Rate Limit)
 *
 * @package ArthamasGrahaGroup
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Process public form submissions and store them inside wp-admin -> Pesan Masuk.
 */
function ag_process_public_inquiry(): void {
	$redirect_base = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$redirect_base = remove_query_arg( array( 'ag_inquiry_status' ), $redirect_base );

	if ( ! isset( $_POST['ag_inquiry_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ag_inquiry_nonce'] ) ), 'ag_submit_inquiry_action' ) ) {
		wp_safe_redirect( add_query_arg( 'ag_inquiry_status', 'invalid', $redirect_base ) . '#investor-kemitraan' );
		exit;
	}

	// Honeypot check against automated bots.
	if ( ! empty( $_POST['ag_company_fax_hp'] ) ) {
		wp_safe_redirect( add_query_arg( 'ag_inquiry_status', 'sent', $redirect_base ) . '#investor-kemitraan' );
		exit;
	}

	// Simple IP rate-limit (max 1 submission per 45 seconds per IP hash).
	$ip_raw  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '0.0.0.0';
	$rl_key  = 'ag_inq_rl_' . substr( md5( $ip_raw ), 0, 16 );
	if ( get_transient( $rl_key ) ) {
		wp_safe_redirect( add_query_arg( 'ag_inquiry_status', 'throttled', $redirect_base ) . '#investor-kemitraan' );
		exit;
	}

	$name    = isset( $_POST['inq_name'] ) ? sanitize_text_field( wp_unslash( $_POST['inq_name'] ) ) : '';
	$org     = isset( $_POST['inq_org'] ) ? sanitize_text_field( wp_unslash( $_POST['inq_org'] ) ) : '';
	$phone   = isset( $_POST['inq_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['inq_phone'] ) ) : '';
	$email   = isset( $_POST['inq_email'] ) ? sanitize_email( wp_unslash( $_POST['inq_email'] ) ) : '';
	$purpose = isset( $_POST['inq_purpose'] ) ? sanitize_text_field( wp_unslash( $_POST['inq_purpose'] ) ) : 'Kemitraan & Investasi';
	$message = isset( $_POST['inq_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['inq_message'] ) ) : '';

	if ( '' === $name || '' === $phone || '' === $message ) {
		wp_safe_redirect( add_query_arg( 'ag_inquiry_status', 'missing', $redirect_base ) . '#investor-kemitraan' );
		exit;
	}

	$title_label = $name . ( $org ? ' - ' . $org : '' );
	$post_id     = wp_insert_post(
		array(
			'post_type'   => 'ag_inquiry',
			'post_status' => 'publish',
			'post_title'  => $title_label,
		)
	);

	if ( $post_id && ! is_wp_error( $post_id ) ) {
		update_post_meta( $post_id, '_ag_inq_name', $name );
		update_post_meta( $post_id, '_ag_inq_org', $org );
		update_post_meta( $post_id, '_ag_inq_phone', $phone );
		update_post_meta( $post_id, '_ag_inq_email', $email );
		update_post_meta( $post_id, '_ag_inq_purpose', $purpose );
		update_post_meta( $post_id, '_ag_inq_message', $message );

		set_transient( $rl_key, 1, 45 );

		// Optional email notification to corporate inbox.
		$admin_email = (string) ag_get_option( 'email_corporate', get_option( 'admin_email' ) );
		if ( is_email( $admin_email ) ) {
			$subject = '[Arthamas Graha Group] Pesan ' . $purpose . ' dari ' . $title_label;
			$body    = "Nama: {$name}\nInstansi: {$org}\nKeperluan: {$purpose}\nTelepon/WA: {$phone}\nEmail: {$email}\n\nPesan:\n{$message}\n";
			wp_mail( $admin_email, $subject, $body );
		}
	}

	wp_safe_redirect( add_query_arg( 'ag_inquiry_status', 'sent', $redirect_base ) . '#investor-kemitraan' );
	exit;
}
add_action( 'admin_post_nopriv_ag_submit_inquiry', 'ag_process_public_inquiry' );
add_action( 'admin_post_ag_submit_inquiry', 'ag_process_public_inquiry' );
