<?php
/**
 * Template Name: Contact
 *
 * The Contact us page: ways to reach you (from Customize → Contact and social), a message form
 * that emails you, and quick answers. Edit the words in
 * Appearance → Customize → Encantees home page → Contact page.
 * Anything written in the page editor shows under the form, e.g. company details.
 *
 * Used for any page with this template chosen, and for a page with the slug "contact".
 *
 * @package Encantees
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$encantees_status = isset( $_GET['enc_contact'] ) ? sanitize_key( wp_unslash( $_GET['enc_contact'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.
	$encantees_ways   = encantees_contact_ways();
	$encantees_topics = encantees_contact_topics();
	$encantees_faqs   = encantees_contact_faqs();
	$encantees_issue  = array_filter(
		array(
			__( 'Contact', 'encantees' ),
			encantees_mod( 'contactpage_reply' ),
			encantees_mod( 'contact_hours' ),
		)
	);
	$encantees_errors = array(
		'invalid' => __( 'Please fill in your name, a valid email address and a message.', 'encantees' ),
		'slow'    => __( 'You have sent several messages in the last hour. Please try again later, or message us on WhatsApp.', 'encantees' ),
		'error'   => __( 'Something went wrong and your message was not sent. Please try again, or message us on WhatsApp.', 'encantees' ),
	);
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'enc-contact' ); ?>>

		<section class="enc-pagehero" aria-labelledby="enc-contact-title">
			<div class="enc-wrap">
				<p class="enc-pagehero__issue">
					<?php foreach ( $encantees_issue as $encantees_label ) : ?>
						<span><?php echo esc_html( $encantees_label ); ?></span>
					<?php endforeach; ?>
				</p>
				<div class="enc-pagehero__grid">
					<h1 class="enc-pagehero__title" id="enc-contact-title">
						<?php echo esc_html( encantees_mod( 'contactpage_title' ) ); ?>
						<?php if ( encantees_mod( 'contactpage_title_gold' ) ) : ?>
							<span><?php echo esc_html( encantees_mod( 'contactpage_title_gold' ) ); ?></span>
						<?php endif; ?>
					</h1>
					<?php if ( encantees_mod( 'contactpage_intro' ) ) : ?>
						<p class="enc-pagehero__intro"><?php echo esc_html( encantees_mod( 'contactpage_intro' ) ); ?></p>
					<?php endif; ?>
				</div>

				<?php if ( $encantees_ways ) : ?>
					<ul class="enc-contact__ways" style="--enc-cols: <?php echo esc_attr( min( 4, count( $encantees_ways ) ) ); ?>">
						<?php foreach ( $encantees_ways as $encantees_way ) : ?>
							<li>
								<a class="enc-contact__way enc-contact__way--<?php echo esc_attr( $encantees_way['style'] ); ?>" href="<?php echo esc_url( $encantees_way['url'] ); ?>"<?php echo $encantees_way['external'] ? ' target="_blank" rel="noopener"' : ''; ?>>
									<span class="enc-contact__way-top">
										<span><?php echo esc_html( $encantees_way['label'] ); ?></span>
										<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M7 17L17 7M9 7h8v8"/></svg>
									</span>
									<span>
										<span class="enc-contact__way-title"><?php echo esc_html( $encantees_way['title'] ); ?></span>
										<span class="enc-contact__way-value"><?php echo esc_html( $encantees_way['value'] ); ?></span>
									</span>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		</section>

		<section class="enc-section enc-contact__main" id="contact-form" aria-label="<?php esc_attr_e( 'Send us a message', 'encantees' ); ?>">
			<div class="enc-wrap enc-contact__grid">

				<div class="enc-contact__card">
					<?php if ( 'ok' === $encantees_status ) : ?>
						<div class="enc-contact__done" role="status">
							<span class="enc-contact__tick" aria-hidden="true"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" focusable="false"><path d="M5 12l5 5 9-10"/></svg></span>
							<h2 class="enc-h2 enc-h2--sm"><?php esc_html_e( 'Thanks. Your message is with us.', 'encantees' ); ?></h2>
							<?php if ( encantees_mod( 'contactpage_note' ) ) : ?>
								<p class="enc-contact__note"><?php echo esc_html( encantees_mod( 'contactpage_note' ) ); ?></p>
							<?php endif; ?>
							<a class="enc-link" href="<?php echo esc_url( get_permalink() . '#contact-form' ); ?>"><span><?php esc_html_e( 'Send another message', 'encantees' ); ?></span></a>
						</div>
					<?php else : ?>
						<p class="enc-eyebrow"><?php esc_html_e( 'Send a message', 'encantees' ); ?></p>
						<h2 class="enc-h2 enc-h2--sm"><?php esc_html_e( 'Write to us.', 'encantees' ); ?></h2>

						<?php if ( isset( $encantees_errors[ $encantees_status ] ) ) : ?>
							<p class="enc-contact__alert" role="alert"><?php echo esc_html( $encantees_errors[ $encantees_status ] ); ?></p>
						<?php endif; ?>

						<form class="enc-contact__form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" data-enc-contact>
							<input type="hidden" name="action" value="encantees_contact">
							<?php wp_nonce_field( 'encantees_contact', 'enc_ct_nonce' ); ?>
							<p class="enc-contact__trap" aria-hidden="true">
								<label><?php esc_html_e( 'Leave this empty', 'encantees' ); ?> <input type="text" name="enc_company" tabindex="-1" autocomplete="off"></label>
							</p>

							<?php if ( $encantees_topics ) : ?>
								<fieldset class="enc-contact__topics">
									<legend><?php esc_html_e( 'What is it about?', 'encantees' ); ?></legend>
									<div class="enc-contact__pills">
										<?php foreach ( $encantees_topics as $encantees_i => $encantees_topic ) : ?>
											<label class="enc-contact__pill">
												<input type="radio" name="enc_ct_topic" value="<?php echo esc_attr( $encantees_topic['label'] ); ?>" data-hint="<?php echo esc_attr( $encantees_topic['hint'] ); ?>"<?php checked( 0, $encantees_i ); ?><?php echo 0 === $encantees_i ? ' data-order' : ''; ?>>
												<span><?php echo esc_html( $encantees_topic['label'] ); ?></span>
											</label>
										<?php endforeach; ?>
									</div>
								</fieldset>
							<?php endif; ?>

							<div class="enc-contact__fields">
								<p class="enc-field">
									<label for="enc-ct-name"><?php esc_html_e( 'Your name', 'encantees' ); ?></label>
									<input type="text" id="enc-ct-name" name="enc_ct_name" autocomplete="name" maxlength="100" required>
								</p>
								<p class="enc-field">
									<label for="enc-ct-email"><?php esc_html_e( 'Email', 'encantees' ); ?></label>
									<input type="email" id="enc-ct-email" name="enc_ct_email" autocomplete="email" maxlength="190" required>
								</p>
								<p class="enc-field">
									<label for="enc-ct-phone"><?php esc_html_e( 'Phone', 'encantees' ); ?> <span class="enc-field__opt"><?php esc_html_e( '(optional)', 'encantees' ); ?></span></label>
									<input type="tel" id="enc-ct-phone" name="enc_ct_phone" autocomplete="tel" maxlength="30">
								</p>
								<p class="enc-field" data-contact-order>
									<label for="enc-ct-order"><?php esc_html_e( 'Order number', 'encantees' ); ?> <span class="enc-field__opt"><?php esc_html_e( '(if you have one)', 'encantees' ); ?></span></label>
									<input type="text" id="enc-ct-order" name="enc_ct_order" maxlength="30" inputmode="numeric">
								</p>
								<p class="enc-field enc-field--full">
									<label for="enc-ct-message"><?php esc_html_e( 'Message', 'encantees' ); ?></label>
									<textarea id="enc-ct-message" name="enc_ct_message" rows="5" maxlength="3000" required placeholder="<?php echo esc_attr( $encantees_topics ? $encantees_topics[0]['hint'] : '' ); ?>"></textarea>
								</p>
							</div>

							<div class="enc-contact__send">
								<button type="button" class="enc-btn enc-btn--navy enc-btn--lg is-disabled" disabled aria-disabled="true">
									<span><?php esc_html_e( 'Send message', 'encantees' ); ?></span>
									<?php echo encantees_icon( 'arrow-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
								</button>
								<?php if ( encantees_mod( 'contactpage_note' ) ) : ?>
									<p class="enc-contact__note"><?php echo esc_html( encantees_mod( 'contactpage_note' ) ); ?></p>
								<?php endif; ?>
							</div>
						</form>
					<?php endif; ?>
				</div>

				<div class="enc-contact__side">
					<?php if ( $encantees_faqs ) : ?>
						<p class="enc-eyebrow"><?php esc_html_e( 'Before you write', 'encantees' ); ?></p>
						<h2 class="enc-h2 enc-h2--sm"><?php esc_html_e( 'Quick answers.', 'encantees' ); ?></h2>
						<div class="enc-faq">
							<?php foreach ( $encantees_faqs as $encantees_i => $encantees_faq ) : ?>
								<details<?php echo 0 === $encantees_i ? ' open' : ''; ?>>
									<summary><?php echo esc_html( $encantees_faq['q'] ); ?></summary>
									<p><?php echo esc_html( $encantees_faq['a'] ); ?></p>
								</details>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

					<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
						<span class="enc-link enc-contact__track is-disabled" aria-disabled="true"><span><?php esc_html_e( 'Track an order in My account', 'encantees' ); ?></span> <?php echo encantees_icon( 'arrow-right', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
					<?php endif; ?>

					<?php if ( encantees_mod( 'contactpage_address' ) ) : ?>
						<div class="enc-contact__visit">
							<p class="enc-eyebrow enc-eyebrow--gold"><?php esc_html_e( 'Visit us', 'encantees' ); ?></p>
							<address><?php echo nl2br( esc_html( encantees_mod( 'contactpage_address' ) ) ); ?></address>
						</div>
					<?php endif; ?>
				</div>
			</div>

			<?php if ( '' !== trim( get_the_content() ) ) : ?>
				<div class="enc-wrap">
					<div class="enc-content enc-contact__extra">
						<?php the_content(); ?>
					</div>
				</div>
			<?php endif; ?>
		</section>

	</article>
	<?php
endwhile;

get_footer();
