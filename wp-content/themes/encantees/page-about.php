<?php
/**
 * Template Name: About Encantees
 *
 * The About us page: title and key facts, your story (written in the page editor) beside a photo,
 * the promises from "Why Encantees", the How it's made steps, and a call to action.
 * Edit the words in Appearance → Customize → Encantees home page → About page.
 *
 * Used for any page with this template chosen, and for a page with the slug "about".
 *
 * @package Encantees
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$encantees_facts    = encantees_about_facts();
	$encantees_promises = encantees_why_items();
	$encantees_making   = encantees_making_steps();
	$encantees_image_id = absint( encantees_mod( 'about_image' ) );
	$encantees_story    = trim( get_the_content() );
	$encantees_quote    = encantees_mod( 'about_quote' );
	$encantees_issue    = array_filter(
		array(
			/* translators: %s: site name. */
			sprintf( __( 'About %s', 'encantees' ), get_bloginfo( 'name' ) ),
			encantees_mod( 'about_issue_mid' ),
			encantees_mod( 'about_issue_right' ),
		)
	);
	$encantees_promise_title = encantees_mod( 'about_promises_title' );
	if ( '' === $encantees_promise_title ) {
		$encantees_words         = array( '', __( 'One promise', 'encantees' ), __( 'Two promises', 'encantees' ), __( 'Three promises', 'encantees' ), __( 'Four promises', 'encantees' ), __( 'Five promises', 'encantees' ), __( 'Six promises', 'encantees' ) );
		$encantees_count         = count( $encantees_promises );
		$encantees_promise_title = isset( $encantees_words[ $encantees_count ] ) && $encantees_count
			/* translators: %s: e.g. "Four promises". */
			? sprintf( __( '%s we keep.', 'encantees' ), $encantees_words[ $encantees_count ] )
			: __( 'What we promise.', 'encantees' );
	}
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'enc-about' ); ?>>

		<section class="enc-pagehero" aria-labelledby="enc-about-title">
			<div class="enc-wrap">
				<p class="enc-pagehero__issue">
					<?php foreach ( $encantees_issue as $encantees_label ) : ?>
						<span><?php echo esc_html( $encantees_label ); ?></span>
					<?php endforeach; ?>
				</p>
				<div class="enc-pagehero__grid">
					<h1 class="enc-pagehero__title" id="enc-about-title">
						<?php echo esc_html( encantees_mod( 'about_title' ) ); ?>
						<?php if ( encantees_mod( 'about_title_gold' ) ) : ?>
							<span><?php echo esc_html( encantees_mod( 'about_title_gold' ) ); ?></span>
						<?php endif; ?>
					</h1>
					<?php if ( encantees_mod( 'about_intro' ) ) : ?>
						<p class="enc-pagehero__intro"><?php echo esc_html( encantees_mod( 'about_intro' ) ); ?></p>
					<?php endif; ?>
				</div>

				<?php if ( $encantees_facts ) : ?>
					<dl class="enc-about__facts" style="--enc-cols: <?php echo esc_attr( min( 4, count( $encantees_facts ) ) ); ?>">
						<?php foreach ( $encantees_facts as $encantees_fact ) : ?>
							<div class="enc-about__fact">
								<dt><?php echo esc_html( $encantees_fact['label'] ); ?></dt>
								<dd><?php echo esc_html( $encantees_fact['value'] ); ?></dd>
							</div>
						<?php endforeach; ?>
					</dl>
				<?php endif; ?>
			</div>
		</section>

		<section class="enc-section enc-about__story" aria-labelledby="enc-about-story">
			<div class="enc-wrap">
				<div class="enc-about__story-grid<?php echo ( $encantees_image_id || current_user_can( 'edit_theme_options' ) ) ? '' : ' enc-about__story-grid--text'; ?>">
					<?php if ( $encantees_image_id ) : ?>
						<figure class="enc-about__photo">
							<?php echo wp_get_attachment_image( $encantees_image_id, 'large', false, array( 'loading' => 'lazy' ) ); ?>
						</figure>
					<?php elseif ( current_user_can( 'edit_theme_options' ) ) : ?>
						<div class="enc-about__photo enc-about__photo--empty">
							<?php esc_html_e( 'Only you see this: add a founder or studio photo in Customize → Encantees home page → About page.', 'encantees' ); ?>
						</div>
					<?php endif; ?>

					<div class="enc-about__words">
						<p class="enc-eyebrow"><?php esc_html_e( 'Our story', 'encantees' ); ?></p>
						<h2 class="enc-h2" id="enc-about-story"><?php echo esc_html( encantees_mod( 'about_story_title' ) ); ?></h2>

						<?php if ( '' !== $encantees_story ) : ?>
							<div class="enc-content enc-about__text">
								<?php the_content(); ?>
							</div>
						<?php elseif ( current_user_can( 'edit_pages' ) ) : ?>
							<p class="enc-about__hint"><?php esc_html_e( 'Only you see this: write your story in this page’s editor (Pages → About us → Edit). The readme has a short outline to start from.', 'encantees' ); ?></p>
						<?php endif; ?>

						<?php if ( $encantees_quote ) : ?>
							<figure class="enc-about__quote">
								<blockquote><p><?php echo esc_html( $encantees_quote ); ?></p></blockquote>
								<?php if ( encantees_mod( 'about_quote_name' ) ) : ?>
									<figcaption><?php echo esc_html( encantees_mod( 'about_quote_name' ) ); ?></figcaption>
								<?php endif; ?>
							</figure>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</section>

		<?php if ( $encantees_promises ) : ?>
			<section class="enc-section enc-section--pearl" aria-labelledby="enc-about-promises">
				<div class="enc-wrap">
					<div class="enc-panel">
						<div class="enc-head">
							<div>
								<p class="enc-eyebrow enc-eyebrow--gold"><?php esc_html_e( 'What you can count on', 'encantees' ); ?></p>
								<h2 class="enc-h2" id="enc-about-promises"><?php echo esc_html( $encantees_promise_title ); ?></h2>
							</div>
						</div>
						<ol class="enc-about__promises">
							<?php foreach ( $encantees_promises as $encantees_i => $encantees_item ) : ?>
								<li class="enc-about__promise">
									<span class="enc-about__promise-num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $encantees_i + 1 ) ); ?></span>
									<span>
										<span class="enc-about__promise-title"><?php echo esc_html( $encantees_item['title'] ); ?></span>
										<?php if ( $encantees_item['text'] ) : ?>
											<span class="enc-about__promise-text"><?php echo esc_html( $encantees_item['text'] ); ?></span>
										<?php endif; ?>
									</span>
								</li>
							<?php endforeach; ?>
						</ol>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<?php if ( $encantees_making ) : ?>
			<section class="enc-section enc-section--pearl enc-about__made" aria-labelledby="enc-about-made">
				<div class="enc-wrap">
					<div class="enc-head">
						<div>
							<p class="enc-eyebrow"><?php esc_html_e( 'How it’s made', 'encantees' ); ?></p>
							<h2 class="enc-h2" id="enc-about-made"><?php echo esc_html( str_replace( array( "\r\n", "\n" ), ' ', encantees_mod( 'making_title' ) ) ); ?></h2>
						</div>
						<?php if ( encantees_mod( 'show_making' ) ) : ?>
							<a class="enc-link" href="<?php echo esc_url( home_url( '/#how-its-made' ) ); ?>"><span><?php esc_html_e( 'See each step', 'encantees' ); ?></span> <?php echo encantees_icon( 'arrow-right', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></a>
						<?php endif; ?>
					</div>
					<ol class="enc-about__steps" style="--enc-cols: <?php echo esc_attr( min( 4, count( $encantees_making ) ) ); ?>">
						<?php foreach ( $encantees_making as $encantees_i => $encantees_step ) : ?>
							<li class="enc-about__step">
								<span class="enc-about__step-num"><?php echo esc_html( sprintf( '%02d', $encantees_i + 1 ) ); ?></span>
								<span class="enc-about__step-title"><?php echo esc_html( $encantees_step['title'] ); ?></span>
								<?php if ( $encantees_step['short'] ) : ?>
									<span class="enc-about__step-text"><?php echo esc_html( $encantees_step['short'] ); ?></span>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ol>
				</div>
			</section>
		<?php endif; ?>

		<?php if ( encantees_mod( 'about_cta_title' ) ) : ?>
			<section class="enc-about__cta" aria-labelledby="enc-about-cta">
				<div class="enc-wrap enc-about__cta-inner">
					<h2 id="enc-about-cta"><?php echo nl2br( esc_html( encantees_mod( 'about_cta_title' ) ) ); ?></h2>
					<div class="enc-about__cta-actions">
						<?php if ( encantees_mod( 'show_quiz' ) ) : ?>
							<a class="enc-btn enc-btn--navy enc-btn--lg" href="<?php echo esc_url( home_url( '/#scent-quiz' ) ); ?>">
								<span><?php esc_html_e( 'Take the scent quiz', 'encantees' ); ?></span>
								<?php echo encantees_icon( 'arrow-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
							</a>
						<?php endif; ?>
						<a class="enc-btn enc-btn--outline-navy enc-btn--lg" href="<?php echo esc_url( encantees_shop_url() ); ?>"><span><?php esc_html_e( 'Shop the collection', 'encantees' ); ?></span></a>
					</div>
				</div>
			</section>
		<?php endif; ?>

	</article>
	<?php
endwhile;

get_footer();
