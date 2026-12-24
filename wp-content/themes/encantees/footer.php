<?php
/**
 * Site footer with the giant wordmark.
 *
 * @package Encantees
 */

defined( 'ABSPATH' ) || exit;

// The big wordmark at the bottom: the logo's shape, unless a word is set in the Customizer.
$encantees_wordmark = (string) encantees_mod( 'footer_wordmark' );
$encantees_social = array(
	'Instagram' => encantees_mod( 'instagram' ),
	'Facebook'  => encantees_mod( 'facebook' ),
	'YouTube'   => encantees_mod( 'youtube' ),
	'WhatsApp'  => encantees_whatsapp_url(),
);
$encantees_contact = array_filter(
	array(
		'email' => encantees_mod( 'contact_email' ),
		'phone' => encantees_mod( 'contact_phone' ),
		'hours' => encantees_mod( 'contact_hours' ),
	)
);
?>
</main>

<footer class="enc-footer">
	<div class="enc-wrap">
		<div class="enc-footer__top">
			<div class="enc-footer__intro">
				<p class="enc-footer__tagline"><?php echo esc_html( encantees_mod( 'footer_tagline' ) ); ?></p>
				<?php if ( array_filter( $encantees_social ) ) : ?>
					<ul class="enc-footer__social">
						<?php foreach ( array_filter( $encantees_social ) as $encantees_label => $encantees_url ) : ?>
							<li><a href="<?php echo esc_url( $encantees_url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $encantees_label ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>

			<div class="enc-footer__cols">
				<div>
					<h2 class="enc-footer__heading"><?php esc_html_e( 'Shop', 'encantees' ); ?></h2>
					<?php encantees_footer_menu( 'footer_shop' ); ?>
				</div>
				<div>
					<h2 class="enc-footer__heading"><?php esc_html_e( 'Help', 'encantees' ); ?></h2>
					<?php encantees_footer_menu( 'footer_help' ); ?>
				</div>
				<div>
					<h2 class="enc-footer__heading"><?php esc_html_e( 'Company', 'encantees' ); ?></h2>
					<?php encantees_footer_menu( 'footer_company' ); ?>
				</div>
				<?php if ( $encantees_contact ) : ?>
					<div>
						<h2 class="enc-footer__heading"><?php esc_html_e( 'Contact', 'encantees' ); ?></h2>
						<ul class="enc-footer__list">
							<?php if ( ! empty( $encantees_contact['email'] ) ) : ?>
								<li><a href="<?php echo esc_url( 'mailto:' . antispambot( $encantees_contact['email'] ) ); ?>"><?php echo esc_html( antispambot( $encantees_contact['email'] ) ); ?></a></li>
							<?php endif; ?>
							<?php if ( ! empty( $encantees_contact['phone'] ) ) : ?>
								<li><a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $encantees_contact['phone'] ) ); ?>"><?php echo esc_html( $encantees_contact['phone'] ); ?></a></li>
							<?php endif; ?>
							<?php if ( ! empty( $encantees_contact['hours'] ) ) : ?>
								<li><?php echo esc_html( $encantees_contact['hours'] ); ?></li>
							<?php endif; ?>
						</ul>
					</div>
				<?php endif; ?>
			</div>
		</div>

		<?php if ( '' !== $encantees_wordmark ) : ?>
			<p class="enc-footer__wordmark" aria-hidden="true"><?php echo esc_html( $encantees_wordmark ); ?></p>
		<?php else : ?>
			<div class="enc-footer__wordmark enc-footer__wordmark--logo" aria-hidden="true"></div>
		<?php endif; ?>

		<div class="enc-footer__bottom">
			<span>
				<?php
				/* translators: 1: year, 2: site name. */
				printf( esc_html__( '© %1$s %2$s. All rights reserved.', 'encantees' ), esc_html( wp_date( 'Y' ) ), esc_html( get_bloginfo( 'name' ) ) );
				?>
			</span>
			<?php if ( encantees_mod( 'footer_payments' ) ) : ?>
				<span><?php echo esc_html( encantees_mod( 'footer_payments' ) ); ?></span>
			<?php endif; ?>
		</div>
	</div>
</footer>

<?php if ( class_exists( 'WooCommerce' ) ) : ?>
	<div class="enc-toast" data-enc-toast role="status" aria-live="polite" hidden>
		<?php echo encantees_icon( 'check', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
		<span><?php esc_html_e( 'Added to your cart.', 'encantees' ); ?></span>
		<a href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php esc_html_e( 'View cart', 'encantees' ); ?></a>
	</div>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
