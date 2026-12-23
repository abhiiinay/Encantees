<?php
/**
 * Contact form handler: emails each message to you.
 *
 * Messages go to Customize → Contact page → "Send messages to", else the email in
 * Contact and social, else the site admin email. Replying to the email replies to the visitor.
 *
 * @package Encantees
 */

defined( 'ABSPATH' ) || exit;

/**
 * Send the visitor back to the contact form with a status.
 *
 * @param string $status ok, invalid, error or slow.
 */
function encantees_contact_redirect( $status ) {
	$back = wp_get_referer();
	if ( ! $back ) {
		$back = home_url( '/' );
	}
	$back = remove_query_arg( 'enc_contact', $back );
	$back = strtok( $back, '#' );
	wp_safe_redirect( add_query_arg( 'enc_contact', $status, $back ) . '#contact-form' );
	exit;
}

/**
 * One line of plain text: no line breaks, so it is safe in a subject or header.
 *
 * @param string $text Text.
 * @param int    $max  Longest length kept.
 * @return string
 */
function encantees_contact_line( $text, $max ) {
	$text = sanitize_text_field( $text );
	$text = trim( preg_replace( '/[\r\n\t]+/', ' ', $text ) );
	return function_exists( 'mb_substr' ) ? mb_substr( $text, 0, $max ) : substr( $text, 0, $max );
}

/**
 * Handle a message from the contact form.
 */
function encantees_handle_contact() {
	$nonce = isset( $_POST['enc_ct_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['enc_ct_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'encantees_contact' ) ) {
		encantees_contact_redirect( 'error' );
	}

	// Honeypot: real visitors never fill this hidden field.
	if ( ! empty( $_POST['enc_company'] ) ) {
		encantees_contact_redirect( 'ok' );
	}

	$name    = isset( $_POST['enc_ct_name'] ) ? encantees_contact_line( wp_unslash( $_POST['enc_ct_name'] ), 100 ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized in encantees_contact_line().
	$email   = isset( $_POST['enc_ct_email'] ) ? sanitize_email( wp_unslash( $_POST['enc_ct_email'] ) ) : '';
	$phone   = isset( $_POST['enc_ct_phone'] ) ? encantees_contact_line( wp_unslash( $_POST['enc_ct_phone'] ), 30 ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized in encantees_contact_line().
	$order   = isset( $_POST['enc_ct_order'] ) ? encantees_contact_line( wp_unslash( $_POST['enc_ct_order'] ), 30 ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized in encantees_contact_line().
	$topic   = isset( $_POST['enc_ct_topic'] ) ? encantees_contact_line( wp_unslash( $_POST['enc_ct_topic'] ), 60 ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized in encantees_contact_line().
	$message = isset( $_POST['enc_ct_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['enc_ct_message'] ) ) : '';
	$message = function_exists( 'mb_substr' ) ? mb_substr( $message, 0, 3000 ) : substr( $message, 0, 3000 );

	if ( '' === $name || ! is_email( $email ) || '' === trim( $message ) ) {
		encantees_contact_redirect( 'invalid' );
	}

	// Only topics from the form are accepted.
	$topics = wp_list_pluck( encantees_contact_topics(), 'label' );
	if ( ! in_array( $topic, $topics, true ) ) {
		$topic = $topics ? end( $topics ) : '';
	}

	// At most 5 messages an hour from one address.
	$ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key   = 'enc_ct_' . md5( $ip );
	$tries = (int) get_transient( $key );
	if ( $tries >= 5 ) {
		encantees_contact_redirect( 'slow' );
	}
	set_transient( $key, $tries + 1, HOUR_IN_SECONDS );

	$to = encantees_mod( 'contactpage_to' );
	if ( ! is_email( $to ) ) {
		$to = encantees_mod( 'contact_email' );
	}
	if ( ! is_email( $to ) ) {
		$to = get_option( 'admin_email' );
	}

	$site    = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
	$subject = $topic
		/* translators: 1: site name, 2: topic, 3: visitor's name. */
		? sprintf( __( '[%1$s] %2$s: message from %3$s', 'encantees' ), $site, $topic, $name )
		/* translators: 1: site name, 2: visitor's name. */
		: sprintf( __( '[%1$s] Message from %2$s', 'encantees' ), $site, $name );

	$lines = array(
		__( 'Topic', 'encantees' ) . ': ' . $topic,
		__( 'Name', 'encantees' ) . ': ' . $name,
		__( 'Email', 'encantees' ) . ': ' . $email,
	);
	if ( '' !== $phone ) {
		$lines[] = __( 'Phone', 'encantees' ) . ': ' . $phone;
	}
	if ( '' !== $order ) {
		$lines[] = __( 'Order number', 'encantees' ) . ': ' . $order;
	}
	$lines[] = __( 'Sent', 'encantees' ) . ': ' . wp_date( 'j M Y, H:i' );
	$lines[] = '';
	$lines[] = $message;

	$reply_name = trim( str_replace( array( '"', '<', '>', ',', ';' ), '', $name ) );
	$sent       = wp_mail(
		$to,
		$subject,
		implode( "\n", $lines ),
		array( 'Reply-To: ' . ( '' !== $reply_name ? '"' . $reply_name . '" ' : '' ) . '<' . $email . '>' )
	);

	/**
	 * Fires after a contact form message, e.g. to save it or send it to a help desk.
	 *
	 * @param array $message Topic, name, email, phone, order and message.
	 * @param bool  $sent    Whether the email went out.
	 */
	do_action( 'encantees_contact_sent', compact( 'topic', 'name', 'email', 'phone', 'order', 'message' ), $sent );

	encantees_contact_redirect( $sent ? 'ok' : 'error' );
}
add_action( 'admin_post_nopriv_encantees_contact', 'encantees_handle_contact' );
add_action( 'admin_post_encantees_contact', 'encantees_handle_contact' );
