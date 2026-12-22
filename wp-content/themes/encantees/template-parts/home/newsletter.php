<?php
/**
 * Home: newsletter sign-up on gold.
 *
 * @package Encantees
 */

defined( 'ABSPATH' ) || exit;

$encantees_action = encantees_mod( 'newsletter_action' );
$encantees_status = isset( $_GET['enc_nl'] ) ? sanitize_key( wp_unslash( $_GET['enc_nl'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.
$encantees_notes  = array(
	'ok'      => __( 'You’re on the list. Watch your inbox.', 'encantees' ),
	'invalid' => __( 'That email address doesn’t look right. Please try again.', 'encantees' ),
	'slow'    => __( 'Too many tries. Please wait a little and try again.', 'encantees' ),
	'error'   => __( 'Something went wrong. Please refresh the page and try again.', 'encantees' ),
);
$encantees_wa     = encantees_whatsapp_url( __( 'Hi! Please send me Encantees offers.', 'encantees' ) );
?>
<section class="enc-section enc-section--gold enc-newsletter" id="newsletter">
	<div class="enc-wrap enc-newsletter__grid">
		<div>
			<h2 class="enc-h2 enc-h2--xl"><?php echo nl2br( esc_html( encantees_mod( 'newsletter_title' ) ) ); ?></h2>
			<p class="enc-newsletter__text"><?php echo esc_html( encantees_mod( 'newsletter_text' ) ); ?></p>
		</div>

		<div>
			<?php if ( $encantees_action ) : ?>
				<form class="enc-newsletter__form" method="post" action="<?php echo esc_url( $encantees_action ); ?>" target="_blank">
					<label for="enc-nl-email"><?php esc_html_e( 'Email address', 'encantees' ); ?></label>
					<div class="enc-newsletter__row">
						<input id="enc-nl-email" type="email" name="<?php echo esc_attr( encantees_mod( 'newsletter_field' ) ); ?>" placeholder="<?php esc_attr_e( 'you@example.com', 'encantees' ); ?>" autocomplete="email" required>
						<button class="enc-btn enc-btn--navy enc-btn--lg" type="submit"><span><?php esc_html_e( 'Subscribe', 'encantees' ); ?></span><?php echo encantees_icon( 'arrow-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></button>
					</div>
				</form>
			<?php else : ?>
				<form class="enc-newsletter__form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="encantees_subscribe">
					<?php wp_nonce_field( 'encantees_subscribe', 'enc_nl_nonce' ); ?>
					<label for="enc-nl-email"><?php esc_html_e( 'Email address', 'encantees' ); ?></label>
					<div class="enc-newsletter__row">
						<input id="enc-nl-email" type="email" name="enc_email" placeholder="<?php esc_attr_e( 'you@example.com', 'encantees' ); ?>" autocomplete="email" required>
						<button class="enc-btn enc-btn--navy enc-btn--lg" type="submit"><span><?php esc_html_e( 'Subscribe', 'encantees' ); ?></span><?php echo encantees_icon( 'arrow-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></button>
					</div>
					<div class="enc-hp" aria-hidden="true">
						<label for="enc-website"><?php esc_html_e( 'Leave this empty', 'encantees' ); ?></label>
						<input id="enc-website" type="text" name="enc_website" tabindex="-1" autocomplete="off">
					</div>
				</form>
			<?php endif; ?>

			<?php if ( isset( $encantees_notes[ $encantees_status ] ) ) : ?>
				<p class="enc-newsletter__note" role="status"><?php echo esc_html( $encantees_notes[ $encantees_status ] ); ?></p>
			<?php endif; ?>

			<?php if ( $encantees_wa ) : ?>
				<a class="enc-link enc-newsletter__wa" href="<?php echo esc_url( $encantees_wa ); ?>" target="_blank" rel="noopener"><span><?php esc_html_e( 'Or get offers on WhatsApp', 'encantees' ); ?></span></a>
			<?php endif; ?>
		</div>
	</div>
</section>
