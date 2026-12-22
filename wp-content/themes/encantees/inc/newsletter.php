<?php
/**
 * Newsletter form handler.
 *
 * If a mailing list form URL is set in the Customizer, the form posts straight to it.
 * Otherwise sign-ups come here and are emailed to you.
 *
 * @package Encantees
 */

defined( 'ABSPATH' ) || exit;

/**
 * Send the visitor back to the page they came from, with a status.
 *
 * @param string $status ok, invalid, error or slow.
 */
function encantees_newsletter_redirect( $status ) {
	$back = wp_get_referer();
	if ( ! $back ) {
		$back = home_url( '/' );
	}
	$back = remove_query_arg( 'enc_nl', $back );
	$back = strtok( $back, '#' );
	wp_safe_redirect( add_query_arg( 'enc_nl', $status, $back ) . '#newsletter' );
	exit;
}

/**
 * Handle a sign-up.
 */
function encantees_handle_subscribe() {
	$nonce = isset( $_POST['enc_nl_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['enc_nl_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'encantees_subscribe' ) ) {
		encantees_newsletter_redirect( 'error' );
	}

	// Honeypot: real visitors never fill this hidden field.
	if ( ! empty( $_POST['enc_website'] ) ) {
		encantees_newsletter_redirect( 'ok' );
	}

	$email = isset( $_POST['enc_email'] ) ? sanitize_email( wp_unslash( $_POST['enc_email'] ) ) : '';
	if ( ! is_email( $email ) ) {
		encantees_newsletter_redirect( 'invalid' );
	}

	// At most 5 sign-ups an hour from one address.
	$ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key   = 'enc_nl_' . md5( $ip );
	$tries = (int) get_transient( $key );
	if ( $tries >= 5 ) {
		encantees_newsletter_redirect( 'slow' );
	}
	set_transient( $key, $tries + 1, HOUR_IN_SECONDS );

	$to = encantees_mod( 'newsletter_to' );
	if ( ! is_email( $to ) ) {
		$to = get_option( 'admin_email' );
	}

	wp_mail(
		$to,
		/* translators: %s: site name. */
		sprintf( __( '[%s] New newsletter sign-up', 'encantees' ), wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) ),
		/* translators: 1: email address, 2: date and time. */
		sprintf( __( "Someone joined your list from the website.\n\nEmail: %1\$s\nWhen: %2\$s", 'encantees' ), $email, wp_date( 'j M Y, H:i' ) )
	);

	/**
	 * Fires after a newsletter sign-up, e.g. to send it to a mailing list service.
	 *
	 * @param string $email Email address.
	 */
	do_action( 'encantees_newsletter_subscribed', $email );

	encantees_newsletter_redirect( 'ok' );
}
add_action( 'admin_post_nopriv_encantees_subscribe', 'encantees_handle_subscribe' );
add_action( 'admin_post_encantees_subscribe', 'encantees_handle_subscribe' );
