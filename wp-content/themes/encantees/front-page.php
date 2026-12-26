<?php
/**
 * Home page. Every section is in this file, top to bottom:
 *
 *  1. Hero (scenes or cover)      7. How it changes on your skin
 *  2. Gold strip                  8. Build your duo
 *  3. Deal of the day             9. Scent quiz
 *  4. Shop by mood               10. Why Encantees
 *  5. Bestsellers                11. How it’s made
 *  6. Shop by budget             12. Newsletter
 *
 * Sections 2–12 can be switched off in
 * Appearance → Customize → Encantees home page → Show or hide sections.
 * The hero is edited in Appearance → Customize → Encantees home page → Hero: Scenes (one per
 * perfume, set under Products → Edit → Home page scene) or the magazine cover.
 *
 * @package Encantees
 */

defined( 'ABSPATH' ) || exit;

get_header();

// Shared by the hero and the sections its links point to.
$encantees_story       = encantees_mod( 'show_story' ) ? encantees_get_story_product() : null;
$encantees_story_notes = $encantees_story ? encantees_note_chips( $encantees_story ) : array();
$encantees_pair   = encantees_mod( 'show_duo' ) ? encantees_get_duo_products() : array();
$encantees_has_duo = count( $encantees_pair ) >= 2;
$encantees_making = encantees_mod( 'show_making' ) ? encantees_making_steps() : array();
?>
<div class="enc-home">

	<?php
	/*
	 * 1. Hero. Customize → Hero → Hero style picks one of two:
	 *    Scenes: one full-screen scene per perfume (Products → Edit → Home page scene).
	 *    Magazine cover: the big word, the sale and the bottle (further down).
	 */
	$encantees_scenes = ( 'scenes' === encantees_mod( 'hero_style' ) && function_exists( 'encantees_scene_items' ) ) ? encantees_scene_items() : array();
	if ( $encantees_scenes ) :
		$encantees_scene_count = count( $encantees_scenes );
		$encantees_scene_secs  = max( 3, min( 15, absint( encantees_mod( 'scenes_seconds' ) ) ) );
		$encantees_scene_auto  = encantees_mod( 'scenes_autoplay' ) && $encantees_scene_count > 1;
		$encantees_scene_names = wp_list_pluck( $encantees_scenes, 'name' );
		?>
	<section class="enc-scenes<?php echo 'light' === $encantees_scenes[0]['tone'] ? ' is-light' : ''; ?>" data-enc-scenes data-autoplay="<?php echo encantees_mod( 'scenes_autoplay' ) && $encantees_scene_count > 1 ? '1' : '0'; ?>" data-seconds="<?php echo esc_attr( $encantees_scene_secs ); ?>" tabindex="0" aria-roledescription="<?php esc_attr_e( 'carousel', 'encantees' ); ?>" aria-label="<?php esc_attr_e( 'Our perfumes', 'encantees' ); ?>">
		<?php encantees_scene_defs(); ?>
		<h1 class="screen-reader-text"><?php echo esc_html( get_bloginfo( 'name' ) . ': ' . implode( ', ', $encantees_scene_names ) ); ?></h1>
		<p class="screen-reader-text" aria-live="off" data-enc-scene-live></p>

		<?php foreach ( $encantees_scenes as $encantees_i => $encantees_scene ) : ?>
			<?php
			$encantees_p      = $encantees_scene['product'];
			$encantees_bottle = $encantees_scene['bottle'];
			$encantees_num    = sprintf( '%02d', $encantees_i + 1 );
			$encantees_photo  = $encantees_scene['bg'] && wp_attachment_is_image( $encantees_scene['bg'] );
			?>
			<div class="enc-scene enc-scene--<?php echo esc_attr( $encantees_scene['style'] ); ?><?php echo 0 === $encantees_i ? ' is-on' : ' is-wait'; ?><?php echo $encantees_photo ? ' has-photo' : ''; ?>" data-enc-scene data-style="<?php echo esc_attr( $encantees_scene['style'] ); ?>" data-tone="<?php echo esc_attr( $encantees_scene['tone'] ); ?>" data-name="<?php echo esc_attr( $encantees_scene['name'] ); ?>" role="group" aria-roledescription="<?php esc_attr_e( 'slide', 'encantees' ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: 1: number, 2: how many, 3: perfume. */ __( '%1$d of %2$d: %3$s', 'encantees' ), $encantees_i + 1, $encantees_scene_count, $encantees_scene['name'] ) ); ?>"<?php echo $encantees_i ? ' inert aria-hidden="true"' : ''; ?>>
				<div class="enc-scene__bg"><?php $encantees_photo && encantees_scene_photo( $encantees_scene, 0 === $encantees_i ); ?></div>
				<?php if ( ! $encantees_photo ) : ?>
					<div class="enc-scene__fx" aria-hidden="true"><?php encantees_scene_fx( $encantees_scene['style'] ); ?></div>
					<div class="enc-scene__layer enc-scene__layer--back" aria-hidden="true"><?php encantees_scene_particles( $encantees_scene['style'], 'back' ); ?></div>
				<?php endif; ?>

				<div class="enc-scene__wrap">
					<div class="enc-scene__stage">
						<p class="enc-scene__ghost" aria-hidden="true"><span><?php echo esc_html( $encantees_scene['name'] ); ?></span></p>
						<div class="enc-scene__glow" aria-hidden="true"></div>
						<div class="enc-scene__par">
							<div class="enc-scene__bottle-wrap">
								<div class="enc-scene__floor" aria-hidden="true"></div>
								<div class="enc-scene__float">
								<img class="enc-scene__bottle<?php echo $encantees_bottle['cutout'] ? '' : ' is-photo'; ?>" src="<?php echo esc_url( $encantees_bottle['url'] ); ?>" width="<?php echo esc_attr( $encantees_bottle['w'] ); ?>" height="<?php echo esc_attr( $encantees_bottle['h'] ); ?>" alt="<?php echo esc_attr( $encantees_p->get_name() ); ?>" decoding="async" draggable="false"<?php echo 0 === $encantees_i ? ' fetchpriority="high"' : ''; ?>>
								</div>
							</div>
						</div>
					</div>
				</div>

				<?php if ( ! $encantees_photo ) : ?>
					<div class="enc-scene__layer enc-scene__layer--front" aria-hidden="true"><?php encantees_scene_particles( $encantees_scene['style'], 'front' ); ?></div>
				<?php endif; ?>

				<div class="enc-scene__wrap">
					<div class="enc-scene__copy">
						<div class="enc-scene__head">
							<p class="enc-scene__rise enc-scene__eyebrow" style="--d: 0ms"><span><?php echo esc_html( $encantees_num ); ?></span><?php echo '' !== $encantees_scene['label'] ? ' — ' . esc_html( $encantees_scene['label'] ) : ''; ?></p>
							<h2 class="enc-scene__rise enc-scene__title<?php echo mb_strlen( $encantees_scene['name'] ) > 9 ? ' is-long' : ''; ?>" style="--d: 30ms"><?php echo esc_html( $encantees_scene['name'] ); ?></h2>
							<?php if ( '' !== $encantees_scene['line'] ) : ?>
								<p class="enc-scene__rise enc-scene__line" style="--d: 80ms"><?php echo esc_html( $encantees_scene['line'] ); ?></p>
							<?php endif; ?>
						</div>
						<div class="enc-scene__foot">
							<?php if ( $encantees_scene['notes'] ) : ?>
								<dl class="enc-scene__rise enc-scene__notes" style="--d: 160ms">
									<?php foreach ( $encantees_scene['notes'] as $encantees_note ) : ?>
										<div><dt><?php echo esc_html( $encantees_note[0] ); ?></dt><dd><?php echo esc_html( $encantees_note[1] ); ?></dd></div>
									<?php endforeach; ?>
								</dl>
							<?php endif; ?>
							<p class="enc-scene__rise enc-scene__price" style="--d: 240ms"><?php echo wp_kses_post( $encantees_p->get_price_html() ); ?></p>
							<div class="enc-scene__rise enc-scene__actions" style="--d: 300ms">
								<a class="enc-scene__btn enc-scene__btn--p" href="<?php echo esc_url( $encantees_p->get_permalink() ); ?>"><span><?php esc_html_e( 'Discover', 'encantees' ); ?><span class="enc-scene__name"> <?php echo esc_html( $encantees_scene['name'] ); ?></span></span><?php echo encantees_icon( 'arrow-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></a>
								<?php
								encantees_add_to_cart_button(
									$encantees_p,
									array(
										'class' => 'enc-scene__btn enc-scene__btn--s',
										'icon'  => 'bag',
									)
								);
								?>
							</div>
						</div>
					</div>
				</div>
			</div>
		<?php endforeach; ?>

		<?php if ( $encantees_scene_count > 1 ) : ?>
			<div class="enc-scenes__ui">
				<div class="enc-scenes__wrap">
					<div class="enc-scenes__index">
						<p class="enc-scenes__index-label"><?php esc_html_e( 'The collection', 'encantees' ); ?></p>
						<div class="enc-scenes__index-list">
							<?php foreach ( $encantees_scenes as $encantees_i => $encantees_scene ) : ?>
								<button type="button" class="enc-scenes__index-btn<?php echo 0 === $encantees_i ? ' is-on' : ''; ?>" data-enc-scene-go="<?php echo esc_attr( $encantees_i ); ?>" aria-current="<?php echo 0 === $encantees_i ? 'true' : 'false'; ?>"><span class="enc-scenes__index-n"><?php echo esc_html( sprintf( '%02d', $encantees_i + 1 ) ); ?></span><?php echo esc_html( $encantees_scene['name'] ); ?><span class="enc-scenes__index-bar" aria-hidden="true"></span></button>
							<?php endforeach; ?>
						</div>
					</div>
					<div class="enc-scenes__bar">
						<div class="enc-scenes__arrows">
							<button type="button" class="enc-scenes__arrow" data-enc-scene-prev aria-label="<?php esc_attr_e( 'Previous perfume', 'encantees' ); ?>"><?php echo encantees_icon( 'arrow-left', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></button>
							<button type="button" class="enc-scenes__arrow" data-enc-scene-next aria-label="<?php esc_attr_e( 'Next perfume', 'encantees' ); ?>"><?php echo encantees_icon( 'arrow-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></button>
							<p class="enc-scenes__hint"><?php esc_html_e( 'Drag, swipe or use the arrow keys', 'encantees' ); ?></p>
						</div>
						<div class="enc-scenes__progress">
							<?php if ( $encantees_scene_auto ) : ?>
								<button type="button" class="enc-scenes__play" data-enc-scene-toggle aria-pressed="false" aria-label="<?php esc_attr_e( 'Pause the slideshow', 'encantees' ); ?>" data-label-pause="<?php esc_attr_e( 'Pause the slideshow', 'encantees' ); ?>" data-label-play="<?php esc_attr_e( 'Play the slideshow', 'encantees' ); ?>">
									<svg class="is-pause" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><rect x="6" y="5" width="4" height="14" rx="1"/><rect x="14" y="5" width="4" height="14" rx="1"/></svg>
									<svg class="is-play" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M8 5.5v13a1 1 0 0 0 1.5.86l11-6.5a1 1 0 0 0 0-1.72l-11-6.5A1 1 0 0 0 8 5.5z"/></svg>
								</button>
							<?php endif; ?>
							<p class="enc-scenes__count"><span data-enc-scene-count>01</span><span class="enc-scenes__count-all"> / <?php echo esc_html( sprintf( '%02d', $encantees_scene_count ) ); ?></span></p>
							<div class="enc-scenes__segs">
								<?php foreach ( $encantees_scenes as $encantees_i => $encantees_scene ) : ?>
									<button type="button" class="enc-scenes__seg<?php echo 0 === $encantees_i ? ' is-on' : ''; ?>" data-enc-scene-seg="<?php echo esc_attr( $encantees_i ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: perfume. */ __( 'Show %s', 'encantees' ), $encantees_scene['name'] ) ); ?>"><span><i></i></span></button>
								<?php endforeach; ?>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="enc-scenes__flash" data-enc-scene-flash aria-hidden="true">
				<div class="enc-scenes__wash"></div>
				<div class="enc-scenes__wrap">
					<div class="enc-scenes__bloom"></div>
					<p class="enc-scenes__fword" data-enc-scene-word></p>
				</div>
			</div>
		<?php endif; ?>
	</section>
	<?php else : ?>

	<?php
	/*
	 * 1. Hero, magazine cover: the big word is your site title, the left column is the sale,
	 * the right column points to the quiz, the duo offer and how it's made.
	 */
	$encantees_image_id   = absint( encantees_mod( 'hero_image' ) );
	$encantees_cta_url    = encantees_mod( 'hero_cta_url' ) ? encantees_mod( 'hero_cta_url' ) : encantees_shop_url();
	$encantees_word       = encantees_mod( 'hero_wordmark' ) ? encantees_mod( 'hero_wordmark' ) : get_bloginfo( 'name' );
	$encantees_issue      = array(
		'left'  => encantees_mod( 'hero_issue_left' ),
		'mid'   => encantees_mod( 'hero_issue_mid' ),
		'right' => encantees_mod( 'hero_issue_right' ) ? encantees_mod( 'hero_issue_right' ) : wp_date( 'F Y' ),
	);
	$encantees_has_quiz   = encantees_mod( 'show_quiz' ) && encantees_mod( 'hero_quiz_label' );
	$encantees_duo_line   = encantees_mod( 'hero_duo' );
	// The sale headline fills in the biggest real discount. With nothing on sale, the left
	// column talks about the collection instead, so the page never shows a sale that isn't on.
	$encantees_sale_title = encantees_mod( 'hero_sale_title' );
	$encantees_eyebrow    = encantees_mod( 'hero_eyebrow' );
	$encantees_cta_label  = encantees_mod( 'hero_cta_label' );
	if ( '' === trim( (string) $encantees_sale_title ) ) {
		$encantees_sale_title = __( "Our own\nperfumes, from\nKozhikode.", 'encantees' );
		$encantees_defaults   = encantees_defaults();
		if ( $encantees_eyebrow === $encantees_defaults['hero_eyebrow'] ) {
			$encantees_eyebrow = __( 'The collection', 'encantees' );
		}
		if ( $encantees_cta_label === $encantees_defaults['hero_cta_label'] ) {
			$encantees_cta_label = __( 'Shop the collection', 'encantees' );
		}
	}
	$encantees_badge      = encantees_mod( 'hero_badge_name' );
	$encantees_note_list  = '';
	if ( $encantees_story_notes ) {
		$encantees_last      = end( $encantees_story_notes );
		$encantees_note_list = implode( ', ', array_slice( $encantees_story_notes, 0, -1 ) );
		/* translators: 1: notes, e.g. "Juniper, Sage", 2: last note, e.g. "Vetiver". */
		$encantees_note_list = $encantees_note_list ? sprintf( __( '%1$s and %2$s', 'encantees' ), $encantees_note_list, $encantees_last ) : $encantees_last;
	}
	?>
	<section class="enc-hero enc-cover">
		<div class="enc-wrap">
			<p class="enc-cover__issue">
				<?php foreach ( $encantees_issue as $encantees_pos => $encantees_label ) : ?>
					<?php if ( $encantees_label ) : ?>
						<span class="enc-cover__issue-<?php echo esc_attr( $encantees_pos ); ?>"><?php echo esc_html( $encantees_label ); ?></span>
					<?php endif; ?>
				<?php endforeach; ?>
			</p>

			<h1 class="enc-cover__word"><span class="enc-cover__word-text"><?php echo esc_html( $encantees_word ); ?></span><?php if ( encantees_mod( 'hero_title' ) ) : ?><span class="screen-reader-text">: <?php echo esc_html( encantees_mod( 'hero_title' ) ); ?></span><?php endif; ?></h1>

			<div class="enc-cover__grid">
				<div class="enc-cover__col">
					<div class="enc-cover__items">
						<div class="enc-cover__item">
							<?php if ( $encantees_eyebrow ) : ?>
								<p class="enc-cover__kicker"><?php echo esc_html( $encantees_eyebrow ); ?></p>
							<?php endif; ?>
							<p class="enc-cover__sale"><?php echo nl2br( esc_html( $encantees_sale_title ) ); ?></p>
							<?php if ( encantees_mod( 'hero_text' ) ) : ?>
								<p class="enc-cover__note"><?php echo esc_html( encantees_mod( 'hero_text' ) ); ?></p>
							<?php endif; ?>
						</div>

						<?php if ( $encantees_story_notes ) : ?>
							<div class="enc-cover__item">
								<p class="enc-cover__kicker"><?php esc_html_e( 'Inside', 'encantees' ); ?></p>
								<p class="enc-cover__title">
									<a href="#scent-story">
										<?php
										/* translators: %s: brand and product name. */
										echo esc_html( sprintf( __( '%s, decoded', 'encantees' ), trim( encantees_product_brand( $encantees_story ) . ' ' . encantees_product_name( $encantees_story ) ) ) );
										?>
									</a>
								</p>
								<p class="enc-cover__text">
									<?php
									/* translators: %s: the perfume's notes, e.g. "Juniper, Sage and Vetiver". */
									echo esc_html( sprintf( __( '%s: how it changes on your skin.', 'encantees' ), $encantees_note_list ) );
									?>
								</p>
							</div>
						<?php endif; ?>
					</div>

					<a class="enc-btn enc-btn--navy enc-btn--lg enc-cover__cta" href="<?php echo esc_url( $encantees_cta_url ); ?>">
						<span><?php echo esc_html( $encantees_cta_label ); ?></span>
						<?php echo encantees_icon( 'arrow-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
					</a>
				</div>

				<div class="enc-cover__visual">
					<span class="enc-cover__disc" aria-hidden="true"></span>
					<span class="enc-cover__shadow" aria-hidden="true"></span>
					<?php
					if ( $encantees_image_id ) {
						echo wp_get_attachment_image(
							$encantees_image_id,
							'large',
							false,
							array(
								'class'         => 'enc-cover__bottle',
								'fetchpriority' => 'high',
							)
						);
					} else {
						printf(
							'<img class="enc-cover__bottle" src="%1$s" width="545" height="1060" alt="%2$s" fetchpriority="high">',
							esc_url( ENCANTEES_URI . '/assets/img/hero-bottle.webp' ),
							esc_attr__( 'Kenzar Eau de Parfum, 50 ml bottle', 'encantees' )
						);
					}
					?>
					<?php if ( $encantees_badge ) : ?>
						<p class="enc-cover__badge">
							<?php if ( encantees_mod( 'hero_badge_kicker' ) ) : ?>
								<span class="enc-cover__badge-kicker"><?php echo esc_html( encantees_mod( 'hero_badge_kicker' ) ); ?></span>
							<?php endif; ?>
							<span class="enc-cover__badge-name"><?php echo esc_html( $encantees_badge ); ?></span>
						</p>
					<?php endif; ?>
				</div>

				<div class="enc-cover__col enc-cover__col--right">
					<div class="enc-cover__items">
						<?php if ( $encantees_has_quiz ) : ?>
							<div class="enc-cover__item">
								<p class="enc-cover__kicker"><?php esc_html_e( 'The quiz', 'encantees' ); ?></p>
								<?php
								// The last word and the arrow stay together on one line.
								$encantees_words = explode( ' ', trim( encantees_mod( 'hero_quiz_label' ) ) );
								$encantees_last  = array_pop( $encantees_words );
								?>
								<a class="enc-cover__quiz" href="#scent-quiz"><?php echo esc_html( implode( ' ', $encantees_words ) ); ?> <span class="enc-cover__nowrap"><?php echo esc_html( $encantees_last ); ?>&nbsp;<?php echo encantees_icon( 'arrow-right', 26 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span></a>
							</div>
						<?php endif; ?>

						<?php if ( $encantees_duo_line ) : ?>
							<div class="enc-cover__item">
								<p class="enc-cover__kicker"><?php esc_html_e( 'The duo deal', 'encantees' ); ?></p>
								<p class="enc-cover__title">
									<?php if ( $encantees_has_duo ) : ?>
										<a href="#duo"><?php echo esc_html( $encantees_duo_line ); ?></a>
									<?php else : ?>
										<?php echo esc_html( $encantees_duo_line ); ?>
									<?php endif; ?>
								</p>
							</div>
						<?php endif; ?>

						<?php if ( $encantees_making ) : ?>
							<div class="enc-cover__item">
								<p class="enc-cover__kicker"><?php esc_html_e( 'How it’s made', 'encantees' ); ?></p>
								<p class="enc-cover__title"><a href="#how-its-made"><?php echo esc_html( str_replace( array( "\r\n", "\n" ), ' ', encantees_mod( 'making_title' ) ) ); ?></a></p>
								<p class="enc-cover__text"><?php echo esc_html( implode( ' · ', wp_list_pluck( $encantees_making, 'title' ) ) ); ?></p>
							</div>
						<?php endif; ?>
					</div>

					<svg class="enc-cover__barcode" viewBox="0 0 150 34" aria-hidden="true" focusable="false"><g fill="currentColor"><rect x="0" width="2" height="34"/><rect x="4" width="3" height="34"/><rect x="11" width="1" height="34"/><rect x="14" width="4" height="34"/><rect x="20" width="2" height="34"/><rect x="26" width="1" height="34"/><rect x="31" width="1" height="34"/><rect x="34" width="1" height="34"/><rect x="38" width="3" height="34"/><rect x="43" width="1" height="34"/><rect x="46" width="4" height="34"/><rect x="53" width="1" height="34"/><rect x="58" width="1" height="34"/><rect x="61" width="4" height="34"/><rect x="67" width="4" height="34"/><rect x="75" width="3" height="34"/><rect x="80" width="1" height="34"/><rect x="83" width="4" height="34"/><rect x="89" width="2" height="34"/><rect x="94" width="1" height="34"/><rect x="99" width="1" height="34"/><rect x="104" width="2" height="34"/><rect x="110" width="1" height="34"/><rect x="113" width="4" height="34"/><rect x="121" width="1" height="34"/><rect x="125" width="1" height="34"/><rect x="130" width="1" height="34"/><rect x="135" width="1" height="34"/><rect x="140" width="1" height="34"/><rect x="144" width="4" height="34"/></g></svg>
				</div>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<?php
	// 2. Gold strip: the scrolling messages. Edit them in Customize → Gold strip.
	$encantees_items = encantees_mod( 'show_marquee' ) ? encantees_lines( 'marquee' ) : array();
	if ( $encantees_items ) :
		?>
	<section class="enc-strip" aria-label="<?php esc_attr_e( 'Why shop with us', 'encantees' ); ?>">
		<div class="enc-strip__track">
			<?php for ( $encantees_copy = 0; $encantees_copy < 2; $encantees_copy++ ) : ?>
				<ul class="enc-strip__group"<?php echo $encantees_copy ? ' aria-hidden="true"' : ''; ?>>
					<?php foreach ( $encantees_items as $encantees_item ) : ?>
						<li><?php echo esc_html( $encantees_item ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endfor; ?>
		</div>
	</section>
	<?php endif; ?>

	<?php
	/*
	 * 3. Deal of the day, with a live countdown.
	 * Shows the product picked in the Customizer, or the biggest discount in the store.
	 */
	$encantees_product = encantees_mod( 'show_deal' ) ? encantees_get_deal_product() : null;
	if ( $encantees_product && $encantees_product->is_on_sale() ) :
		$encantees_percent = encantees_sale_percent( $encantees_product );
		$encantees_end     = encantees_deal_end( $encantees_product );
		$encantees_title   = encantees_mod( 'deal_title' ) ? encantees_mod( 'deal_title' ) : encantees_product_name( $encantees_product );
		$encantees_text    = encantees_mod( 'deal_text' );
		if ( '' === $encantees_text ) {
			$encantees_text = trim( encantees_product_pitch( $encantees_product ) . ' ' . encantees_product_subtitle( $encantees_product ) );
		}
		$encantees_save = 0;
		if ( $encantees_product->is_type( 'simple' ) ) {
			$encantees_save = (float) $encantees_product->get_regular_price() - (float) $encantees_product->get_sale_price();
		}
		$encantees_offset = wp_timezone()->getOffset( new DateTime( 'now', wp_timezone() ) );
		?>
	<section class="enc-section">
		<div class="enc-wrap">
			<div class="enc-deal">
				<div class="enc-deal__media">
					<?php if ( $encantees_percent ) : ?>
						<span class="enc-deal__ghost" aria-hidden="true"><?php echo esc_html( $encantees_percent . '%' ); ?></span>
					<?php endif; ?>
					<a class="enc-deal__img" href="<?php echo esc_url( $encantees_product->get_permalink() ); ?>" tabindex="-1" aria-hidden="true">
						<?php echo $encantees_product->get_image( 'woocommerce_single' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WooCommerce image markup. ?>
					</a>
					<?php if ( $encantees_save > 0 ) : ?>
						<p class="enc-deal__save"><small><?php esc_html_e( 'Save', 'encantees' ); ?></small><strong><?php echo esc_html( encantees_money( $encantees_save ) ); ?></strong></p>
					<?php endif; ?>
				</div>

				<div class="enc-deal__body">
					<p class="enc-deal__label">
						<span class="enc-deal__live"><span class="enc-deal__dot" aria-hidden="true"></span><?php echo esc_html( encantees_mod( 'deal_label' ) ? encantees_mod( 'deal_label' ) : __( 'Deal of the day', 'encantees' ) ); ?></span>
						<span class="enc-deal__when">
							<?php
							if ( 'date' === $encantees_end['mode'] ) {
								/* translators: %s: date the deal ends. */
								echo esc_html( sprintf( __( 'Ends %s', 'encantees' ), wp_date( 'j M, g:i a', $encantees_end['timestamp'] ) ) );
							} else {
								esc_html_e( 'Today only', 'encantees' );
							}
							?>
						</span>
					</p>

					<h2 class="enc-deal__title">
						<?php echo esc_html( $encantees_title ); ?>,
						<?php if ( $encantees_percent ) : ?>
							<?php /* translators: %d: discount percent. */ ?>
							<span><?php echo esc_html( sprintf( __( '%d%% off.', 'encantees' ), $encantees_percent ) ); ?></span>
						<?php endif; ?>
					</h2>

					<?php if ( $encantees_text ) : ?>
						<p class="enc-deal__text"><?php echo esc_html( $encantees_text ); ?></p>
					<?php endif; ?>

					<div class="enc-timer" role="timer" data-enc-timer data-mode="<?php echo esc_attr( $encantees_end['mode'] ); ?>" data-end="<?php echo esc_attr( $encantees_end['timestamp'] ); ?>" data-offset="<?php echo esc_attr( $encantees_offset ); ?>" aria-label="<?php esc_attr_e( 'Time left on this deal', 'encantees' ); ?>">
						<?php
						$encantees_units = array(
							'h' => __( 'Hours', 'encantees' ),
							'm' => __( 'Minutes', 'encantees' ),
							's' => __( 'Seconds', 'encantees' ),
						);
						$encantees_first = true;
						foreach ( $encantees_units as $encantees_key => $encantees_label ) :
							if ( ! $encantees_first ) :
								?>
								<span class="enc-timer__sep" aria-hidden="true">:</span>
								<?php
							endif;
							$encantees_first = false;
							?>
							<span class="enc-timer__box"><span class="enc-timer__num" data-unit="<?php echo esc_attr( $encantees_key ); ?>">00</span><span class="enc-timer__unit"><?php echo esc_html( $encantees_label ); ?></span></span>
						<?php endforeach; ?>
					</div>

					<div class="enc-deal__price">
						<p class="enc-price enc-price--deal"><?php echo wp_kses_post( $encantees_product->get_price_html() ); ?></p>
						<?php if ( $encantees_save > 0 ) : ?>
							<?php /* translators: %s: amount saved. */ ?>
							<span class="enc-deal__pill"><?php echo esc_html( sprintf( __( 'You save %s', 'encantees' ), encantees_money( $encantees_save ) ) ); ?></span>
						<?php endif; ?>
					</div>

					<div class="enc-deal__actions">
						<?php
						encantees_add_to_cart_button(
							$encantees_product,
							array(
								'class' => 'enc-btn enc-btn--gold enc-btn--lg',
								'label' => encantees_mod( 'deal_button' ) ? encantees_mod( 'deal_button' ) : __( 'Grab the deal', 'encantees' ),
								'icon'  => 'arrow-right',
							)
						);
						?>
						<a class="enc-link enc-link--light" href="<?php echo esc_url( $encantees_product->get_permalink() ); ?>"><span><?php echo esc_html( encantees_mod( 'deal_link' ) ? encantees_mod( 'deal_link' ) : __( 'View details', 'encantees' ) ); ?></span></a>
					</div>
				</div>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<?php
	// 4. Shop by mood: five panels that open on click.
	if ( encantees_mod( 'show_moods' ) ) :
		$encantees_moods = encantees_moods();
		$encantees_open  = isset( $encantees_moods['woody'] ) ? 'woody' : array_key_first( $encantees_moods );
		$encantees_index = 0;
		?>
	<section class="enc-section enc-section--pearl">
		<div class="enc-wrap">
			<div class="enc-head">
				<div>
					<p class="enc-eyebrow"><?php esc_html_e( 'Shop by mood', 'encantees' ); ?></p>
					<h2 class="enc-h2"><?php echo wp_kses( __( 'What are you<br>in the mood for?', 'encantees' ), array( 'br' => array() ) ); ?></h2>
				</div>
				<p class="enc-head__text"><?php esc_html_e( "Pick a mood and we'll show you the scents that match it. Tap a panel to open it.", 'encantees' ); ?></p>
			</div>

			<div class="enc-moods" data-enc-moods>
				<?php
				foreach ( $encantees_moods as $encantees_slug => $encantees_mood ) :
					++$encantees_index;
					$encantees_is_open = ( $encantees_slug === $encantees_open );
					$encantees_url     = encantees_term_link( $encantees_slug, 'product_tag' );
					$encantees_url     = $encantees_url ? $encantees_url : encantees_shop_url();
					$encantees_body_id = 'enc-mood-' . sanitize_html_class( $encantees_slug );
					?>
					<div class="enc-mood enc-mood--<?php echo esc_attr( $encantees_mood['tone'] ); ?><?php echo $encantees_is_open ? ' is-open' : ''; ?>">
						<button class="enc-mood__tab" type="button" aria-expanded="<?php echo $encantees_is_open ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( $encantees_body_id ); ?>">
							<span class="enc-mood__num"><?php echo esc_html( sprintf( '%02d', $encantees_index ) ); ?></span>
							<span class="enc-mood__label"><?php echo esc_html( $encantees_mood['label'] ); ?></span>
						</button>
						<div class="enc-mood__body" id="<?php echo esc_attr( $encantees_body_id ); ?>">
							<span class="enc-mood__num"><?php echo esc_html( sprintf( '%02d', $encantees_index ) ); ?></span>
							<div>
								<h3 class="enc-mood__title"><?php echo esc_html( $encantees_mood['label'] ); ?></h3>
								<p class="enc-mood__text"><?php echo esc_html( $encantees_mood['text'] ); ?></p>
								<ul class="enc-chips">
									<?php foreach ( $encantees_mood['notes'] as $encantees_chip ) : ?>
										<li><?php echo esc_html( $encantees_chip ); ?></li>
									<?php endforeach; ?>
								</ul>
								<a class="enc-btn enc-mood__cta" href="<?php echo esc_url( $encantees_url ); ?>">
									<?php
									/* translators: %s: mood name, e.g. woody. */
									echo esc_html( sprintf( __( 'Explore %s scents', 'encantees' ), function_exists( 'mb_strtolower' ) ? mb_strtolower( $encantees_mood['label'] ) : strtolower( $encantees_mood['label'] ) ) );
									?>
								</a>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<?php
	// 5. Bestsellers rail with arrow buttons.
	$encantees_products = encantees_mod( 'show_bestsellers' ) ? encantees_get_bestsellers( encantees_mod( 'bestsellers_count' ) ) : array();
	if ( $encantees_products ) :
		?>
	<section class="enc-section">
		<div class="enc-wrap">
			<div class="enc-head">
				<div>
					<p class="enc-eyebrow"><?php esc_html_e( 'Most loved', 'encantees' ); ?></p>
					<h2 class="enc-h2"><?php esc_html_e( 'Bestsellers', 'encantees' ); ?></h2>
				</div>
				<div class="enc-rail-nav">
					<a class="enc-link" href="<?php echo esc_url( encantees_shop_url() ); ?>"><span><?php esc_html_e( 'Shop all', 'encantees' ); ?></span></a>
					<button class="enc-circle" type="button" data-enc-rail-prev aria-controls="enc-rail" disabled>
						<span class="screen-reader-text"><?php esc_html_e( 'Scroll bestsellers left', 'encantees' ); ?></span>
						<?php echo encantees_icon( 'arrow-left', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
					</button>
					<button class="enc-circle enc-circle--solid" type="button" data-enc-rail-next aria-controls="enc-rail">
						<span class="screen-reader-text"><?php esc_html_e( 'Scroll bestsellers right', 'encantees' ); ?></span>
						<?php echo encantees_icon( 'arrow-right', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
					</button>
				</div>
			</div>

			<div class="enc-rail" id="enc-rail" data-enc-rail tabindex="0" aria-label="<?php esc_attr_e( 'Bestsellers', 'encantees' ); ?>">
				<?php
				// One card per bestseller.
				foreach ( $encantees_products as $encantees_i => $encantees_product ) :
					$encantees_name  = encantees_product_name( $encantees_product );
					$encantees_brand = encantees_product_brand( $encantees_product );
					$encantees_chips = encantees_note_chips( $encantees_product );
					if ( ! $encantees_chips && encantees_product_subtitle( $encantees_product ) ) {
						$encantees_chips = array_map( 'trim', explode( '·', encantees_product_subtitle( $encantees_product ) ) );
					}
					?>
				<article class="enc-card">
					<div class="enc-card__media">
						<a class="enc-card__link" href="<?php echo esc_url( $encantees_product->get_permalink() ); ?>" tabindex="-1" aria-hidden="true">
							<?php echo $encantees_product->get_image( 'woocommerce_single', array( 'class' => 'enc-card__img' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WooCommerce image markup. ?>
						</a>
						<?php echo encantees_sale_badge( $encantees_product, 'enc-card__badge' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
						<?php
						encantees_add_to_cart_button(
							$encantees_product,
							array(
								'class' => 'enc-btn enc-btn--navy enc-card__add',
								'icon'  => 'plus',
							)
						);
						?>
					</div>
					<div class="enc-card__row">
						<div>
							<?php if ( $encantees_brand ) : ?>
								<p class="enc-kicker"><?php echo esc_html( $encantees_brand ); ?></p>
							<?php endif; ?>
							<h3 class="enc-card__title"><a href="<?php echo esc_url( $encantees_product->get_permalink() ); ?>"><?php echo esc_html( $encantees_name ); ?></a></h3>
						</div>
						<span class="enc-card__index" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $encantees_i + 1 ) ); ?></span>
					</div>
					<p class="enc-price"><?php echo wp_kses_post( $encantees_product->get_price_html() ); ?></p>
					<?php if ( $encantees_chips ) : ?>
						<ul class="enc-chips enc-chips--soft">
							<?php foreach ( array_slice( $encantees_chips, 0, 3 ) as $encantees_chip ) : ?>
								<li><?php echo esc_html( $encantees_chip ); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</article>
				<?php endforeach; ?>
				<a class="enc-card enc-card--all" href="<?php echo esc_url( encantees_shop_url() ); ?>">
					<span class="enc-card--all__kicker"><?php esc_html_e( 'View the full range', 'encantees' ); ?></span>
					<span>
						<span class="enc-card--all__title"><?php esc_html_e( 'Shop all perfumes', 'encantees' ); ?></span>
						<span class="enc-card--all__arrow"><?php echo encantees_icon( 'arrow-right', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
					</span>
				</a>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<?php
	/*
	 * 6. Shop by budget: price tabs, each with its bestsellers.
	 * A tab with no products in its range is left out.
	 */
	$encantees_panels = array();
	if ( encantees_mod( 'show_budget' ) && class_exists( 'WooCommerce' ) ) {
		foreach ( encantees_budget_ranges() as $encantees_range ) {
			$encantees_items = encantees_get_products_by_price( $encantees_range['min'], $encantees_range['max'], 2 );
			if ( $encantees_items ) {
				$encantees_range['products'] = $encantees_items;
				$encantees_panels[]          = $encantees_range;
			}
		}
	}
	if ( $encantees_panels ) :
		?>
	<section class="enc-section enc-section--ink">
		<div class="enc-wrap" data-enc-tabs>
			<div class="enc-head">
				<div>
					<p class="enc-eyebrow enc-eyebrow--gold"><?php esc_html_e( 'Shop by budget', 'encantees' ); ?></p>
					<h2 class="enc-h2"><?php echo wp_kses( __( 'Great scents<br>at every price.', 'encantees' ), array( 'br' => array() ) ); ?></h2>
				</div>
				<?php if ( count( $encantees_panels ) > 1 ) : ?>
					<div class="enc-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Price range', 'encantees' ); ?>">
						<?php foreach ( $encantees_panels as $encantees_i => $encantees_panel ) : ?>
							<button class="enc-tab" type="button" role="tab" id="enc-budget-tab-<?php echo esc_attr( $encantees_i ); ?>" aria-controls="enc-budget-<?php echo esc_attr( $encantees_i ); ?>" aria-selected="<?php echo 0 === $encantees_i ? 'true' : 'false'; ?>" tabindex="<?php echo 0 === $encantees_i ? '0' : '-1'; ?>"><?php echo esc_html( $encantees_panel['tab'] ); ?></button>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

			<?php foreach ( $encantees_panels as $encantees_i => $encantees_panel ) : ?>
				<?php
				$encantees_args = array( 'min_price' => (int) $encantees_panel['min'] );
				if ( $encantees_panel['max'] > 0 ) {
					$encantees_args['max_price'] = (int) ceil( $encantees_panel['max'] );
				}
				$encantees_see_all = add_query_arg( $encantees_args, encantees_shop_url() );
				?>
				<div class="enc-budget" role="tabpanel" id="enc-budget-<?php echo esc_attr( $encantees_i ); ?>" aria-labelledby="enc-budget-tab-<?php echo esc_attr( $encantees_i ); ?>"<?php echo $encantees_i ? ' hidden' : ''; ?>>
					<div class="enc-budget__lead">
						<span class="enc-budget__kicker"><?php echo esc_html( $encantees_panel['kicker'] ); ?></span>
						<div>
							<p class="enc-budget__big"><?php echo esc_html( $encantees_panel['big'] ); ?></p>
							<p class="enc-budget__text"><?php echo esc_html( $encantees_panel['text'] ); ?></p>
							<a class="enc-btn enc-btn--navy" href="<?php echo esc_url( $encantees_see_all ); ?>"><span><?php echo esc_html( $encantees_panel['cta'] ); ?></span><?php echo encantees_icon( 'arrow-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></a>
						</div>
					</div>

					<?php foreach ( $encantees_panel['products'] as $encantees_product ) : ?>
						<article class="enc-dcard">
							<a class="enc-dcard__media" href="<?php echo esc_url( $encantees_product->get_permalink() ); ?>" tabindex="-1" aria-hidden="true">
								<?php echo $encantees_product->get_image( 'woocommerce_single' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WooCommerce image markup. ?>
								<?php echo encantees_sale_badge( $encantees_product, 'enc-card__badge' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
							</a>
							<div class="enc-dcard__body">
								<?php if ( encantees_product_brand( $encantees_product ) ) : ?>
									<p class="enc-kicker enc-kicker--light"><?php echo esc_html( encantees_product_brand( $encantees_product ) ); ?></p>
								<?php endif; ?>
								<h3 class="enc-dcard__title"><a href="<?php echo esc_url( $encantees_product->get_permalink() ); ?>"><?php echo esc_html( encantees_product_name( $encantees_product ) ); ?></a></h3>
								<div class="enc-dcard__foot">
									<p class="enc-price enc-price--light"><?php echo wp_kses_post( $encantees_product->get_price_html() ); ?></p>
									<?php
									encantees_add_to_cart_button(
										$encantees_product,
										array(
											'class'     => 'enc-roundbtn enc-roundbtn--gold',
											'icon'      => 'plus',
											'icon_only' => true,
										)
									);
									?>
								</div>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</section>
	<?php endif; ?>

	<?php
	/*
	 * 7. How it changes on your skin: top, heart and base notes of one product.
	 * Shows only when the product has its notes filled in (Products → Edit → Scent profile).
	 */
	if ( $encantees_story_notes ) :
		$encantees_product = $encantees_story;
		$encantees_notes   = encantees_product_notes( $encantees_product );
		$encantees_name   = encantees_product_name( $encantees_product );
		$encantees_brand  = encantees_product_brand( $encantees_product );
		$encantees_stages = array(
			'top'   => array(
				'time'     => __( 'First 15 min', 'encantees' ),
				'type'     => __( 'Top note', 'encantees' ),
				'fallback' => __( 'The first notes you smell: bright, lively and quick to fade.', 'encantees' ),
			),
			'heart' => array(
				'time'     => __( 'Next 2–3 hrs', 'encantees' ),
				'type'     => __( 'Heart note', 'encantees' ),
				'fallback' => __( 'Once the opening settles, the heart of the scent comes through.', 'encantees' ),
			),
			'base'  => array(
				'time'     => __( '4 hrs and more', 'encantees' ),
				'type'     => __( 'Base note', 'encantees' ),
				'fallback' => __( 'What stays close to your skin for the rest of the day.', 'encantees' ),
			),
		);
		$encantees_first      = true;
		$encantees_first_desc = '';
		?>
	<section class="enc-section enc-section--pearl" id="scent-story">
		<div class="enc-wrap enc-story">
			<div class="enc-story__media">
				<div class="enc-story__img">
					<?php echo $encantees_product->get_image( 'woocommerce_single' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WooCommerce image markup. ?>
				</div>
				<div class="enc-story__tag">
					<?php if ( $encantees_brand ) : ?>
						<p class="enc-kicker"><?php echo esc_html( $encantees_brand ); ?></p>
					<?php endif; ?>
					<p class="enc-story__tag-name"><?php echo esc_html( $encantees_name ); ?></p>
					<p class="enc-price"><?php echo wp_kses_post( $encantees_product->get_price_html() ); ?></p>
				</div>
			</div>

			<div class="enc-story__copy">
				<p class="enc-eyebrow">
					<?php
					/* translators: %s: brand and product name. */
					echo esc_html( sprintf( __( 'Scent story · %s', 'encantees' ), trim( $encantees_brand . ' ' . $encantees_name ) ) );
					?>
				</p>
				<h2 class="enc-h2 enc-h2--md"><?php esc_html_e( 'How it changes on your skin.', 'encantees' ); ?></h2>
				<p class="enc-story__intro">
					<?php
					/* translators: %s: product name. */
					echo esc_html( sprintf( __( "A perfume isn't one smell. It opens, settles and lingers. Tap each stage to see how %s unfolds through the day.", 'encantees' ), $encantees_name ) );
					?>
				</p>

				<div class="enc-stages" data-enc-stages>
					<div class="enc-stages__tabs">
						<?php
						foreach ( $encantees_stages as $encantees_key => $encantees_stage ) :
							if ( '' === $encantees_notes[ $encantees_key ]['note'] ) {
								continue;
							}
							$encantees_desc = $encantees_notes[ $encantees_key ]['desc'] ? $encantees_notes[ $encantees_key ]['desc'] : $encantees_stage['fallback'];
							?>
							<button class="enc-stage<?php echo $encantees_first ? ' is-active' : ''; ?>" type="button" aria-pressed="<?php echo $encantees_first ? 'true' : 'false'; ?>" data-desc="<?php echo esc_attr( $encantees_desc ); ?>">
								<span class="enc-stage__bar" aria-hidden="true"></span>
								<span class="enc-stage__time"><?php echo esc_html( $encantees_stage['time'] ); ?></span>
								<span class="enc-stage__type"><?php echo esc_html( $encantees_stage['type'] ); ?></span>
								<span class="enc-stage__note"><?php echo esc_html( $encantees_notes[ $encantees_key ]['note'] ); ?></span>
							</button>
							<?php
							if ( $encantees_first ) {
								$encantees_first_desc = $encantees_desc;
							}
							$encantees_first = false;
						endforeach;
						?>
					</div>
					<p class="enc-stages__desc" aria-live="polite" data-enc-stage-desc><?php echo esc_html( $encantees_first_desc ); ?></p>
				</div>

				<div class="enc-story__actions">
					<?php
					encantees_add_to_cart_button(
						$encantees_product,
						array(
							'class' => 'enc-btn enc-btn--navy enc-btn--lg',
							/* translators: %s: price. */
							'label' => sprintf( __( 'Add to cart · %s', 'encantees' ), wc_price( wc_get_price_to_display( $encantees_product ) ) ),
						)
					);
					?>
					<a class="enc-link" href="<?php echo esc_url( $encantees_product->get_permalink() ); ?>"><span><?php esc_html_e( 'View full details', 'encantees' ); ?></span></a>
				</div>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<?php
	/*
	 * 8. Build your duo: two perfumes, a live total and one button that adds both.
	 * The extra discount itself is set up in WooCommerce (a coupon or a discount rule); this section shows it.
	 */
	if ( $encantees_has_duo ) :
		$encantees_total   = 0;
		$encantees_regular = 0;
		foreach ( $encantees_pair as $encantees_p ) {
			$encantees_total   += (float) wc_get_price_to_display( $encantees_p );
			$encantees_regular += (float) wc_get_price_to_display( $encantees_p, array( 'price' => $encantees_p->get_regular_price() ) );
		}
		$encantees_locale = str_replace( '_', '-', get_locale() );
		?>
	<section class="enc-section" id="duo">
		<div class="enc-wrap">
			<div class="enc-head">
				<div>
					<p class="enc-eyebrow"><?php esc_html_e( 'Better together', 'encantees' ); ?></p>
					<h2 class="enc-h2"><?php esc_html_e( 'Build your duo.', 'encantees' ); ?></h2>
				</div>
				<p class="enc-head__text"><?php echo esc_html( encantees_mod( 'duo_text' ) ); ?></p>
			</div>

			<div class="enc-duo" data-enc-duo data-currency="<?php echo esc_attr( get_woocommerce_currency() ); ?>" data-locale="<?php echo esc_attr( $encantees_locale ); ?>" data-decimals="<?php echo esc_attr( wc_get_price_decimals() ); ?>">
				<?php foreach ( $encantees_pair as $encantees_i => $encantees_p ) : ?>
					<?php if ( $encantees_i ) : ?>
						<div class="enc-duo__op" aria-hidden="true"><span><?php echo encantees_icon( 'plus', 26 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span></div>
					<?php endif; ?>
					<div class="enc-duo__item is-picked" data-id="<?php echo esc_attr( $encantees_p->get_id() ); ?>" data-price="<?php echo esc_attr( wc_get_price_to_display( $encantees_p ) ); ?>" data-regular="<?php echo esc_attr( wc_get_price_to_display( $encantees_p, array( 'price' => $encantees_p->get_regular_price() ) ) ); ?>">
						<a class="enc-duo__media" href="<?php echo esc_url( $encantees_p->get_permalink() ); ?>" tabindex="-1" aria-hidden="true">
							<?php echo $encantees_p->get_image( 'woocommerce_single' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WooCommerce image markup. ?>
							<?php echo encantees_sale_badge( $encantees_p, 'enc-card__badge' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
						</a>
						<div class="enc-duo__info">
							<div>
								<?php if ( encantees_product_brand( $encantees_p ) ) : ?>
									<p class="enc-kicker"><?php echo esc_html( encantees_product_brand( $encantees_p ) ); ?></p>
								<?php endif; ?>
								<h3 class="enc-card__title"><a href="<?php echo esc_url( $encantees_p->get_permalink() ); ?>"><?php echo esc_html( encantees_product_name( $encantees_p ) ); ?></a></h3>
								<p class="enc-price"><?php echo wp_kses_post( $encantees_p->get_price_html() ); ?></p>
							</div>
							<button class="enc-duo__toggle" type="button" aria-pressed="true">
								<?php echo encantees_icon( 'check', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
								<span class="enc-duo__on"><?php esc_html_e( 'In your duo', 'encantees' ); ?></span>
								<span class="enc-duo__off"><?php esc_html_e( 'Add to duo', 'encantees' ); ?></span>
								<span class="screen-reader-text"><?php echo esc_html( encantees_product_name( $encantees_p ) ); ?></span>
							</button>
						</div>
					</div>
				<?php endforeach; ?>

				<div class="enc-duo__op enc-duo__op--eq" aria-hidden="true"><span>=</span></div>

				<div class="enc-duo__sum">
					<div>
						<p class="enc-eyebrow enc-eyebrow--gold"><?php esc_html_e( 'Your duo', 'encantees' ); ?></p>
						<p class="enc-duo__count">
							<?php /* translators: %s: number of perfumes picked. */ ?>
							<?php printf( esc_html__( '%s of 2 picked', 'encantees' ), '<span data-duo-count>2</span>' ); ?>
						</p>
					</div>
					<div aria-live="polite">
						<p class="enc-duo__total"><span data-duo-total><?php echo esc_html( encantees_money( $encantees_total ) ); ?></span><?php if ( $encantees_regular > $encantees_total ) : ?><s class="enc-duo__was" data-duo-was><?php echo esc_html( encantees_money( $encantees_regular ) ); ?></s><?php endif; ?></p>
						<p class="enc-duo__offer" data-duo-offer><?php echo esc_html( encantees_mod( 'duo_badge' ) ); ?></p>
						<p class="enc-duo__need" data-duo-need hidden><?php esc_html_e( 'Pick one more to unlock the duo offer.', 'encantees' ); ?></p>
					</div>
					<a class="enc-btn enc-btn--gold enc-btn--lg enc-duo__add" href="<?php echo esc_url( $encantees_pair[0]->add_to_cart_url() ); ?>" rel="nofollow" data-duo-add data-added="<?php esc_attr_e( 'Added to your cart', 'encantees' ); ?>">
						<span><?php esc_html_e( 'Add both to cart', 'encantees' ); ?></span>
						<?php echo encantees_icon( 'arrow-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
					</a>
				</div>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<?php
	/*
	 * 9. Scent quiz in 3 steps. Matches real products by category (men, women, unisex),
	 * mood tag (fresh, woody, floral, spicy, oud) and price.
	 */
	$encantees_candidates = ( encantees_mod( 'show_quiz' ) && class_exists( 'WooCommerce' ) ) ? encantees_get_bestsellers( 60 ) : array();
	if ( $encantees_candidates ) :
		$encantees_questions = encantees_quiz_questions();
		$encantees_data      = encantees_quiz_data( $encantees_candidates );
		$encantees_total = count( $encantees_questions );
		?>
	<section class="enc-section enc-section--ink" id="scent-quiz">
		<div class="enc-wrap enc-quiz">
			<div class="enc-quiz__intro">
				<p class="enc-eyebrow enc-eyebrow--gold"><?php esc_html_e( 'Scent quiz', 'encantees' ); ?></p>
				<h2 class="enc-h2"><?php esc_html_e( 'Find your scent in 30 seconds.', 'encantees' ); ?></h2>
				<p class="enc-quiz__lead"><?php esc_html_e( 'Three quick questions, one perfect match. No sign-up needed.', 'encantees' ); ?></p>
			</div>

			<div class="enc-quiz__card" data-enc-quiz>
				<noscript><p><a class="enc-link enc-link--light" href="<?php echo esc_url( encantees_shop_url() ); ?>"><span><?php esc_html_e( 'Browse all perfumes', 'encantees' ); ?></span></a></p></noscript>

				<?php foreach ( $encantees_questions as $encantees_q => $encantees_question ) : ?>
					<div class="enc-quiz__step" data-step="<?php echo esc_attr( $encantees_q ); ?>"<?php echo $encantees_q ? ' hidden' : ''; ?>>
						<div class="enc-quiz__top">
							<span class="enc-quiz__count">
								<?php
								/* translators: 1: question number, 2: number of questions. */
								echo esc_html( sprintf( __( 'Question %1$d of %2$d', 'encantees' ), $encantees_q + 1, $encantees_total ) );
								?>
							</span>
							<?php if ( $encantees_q ) : ?>
								<button class="enc-link enc-link--light enc-quiz__back" type="button" data-enc-quiz-back><span><?php esc_html_e( 'Back', 'encantees' ); ?></span></button>
							<?php endif; ?>
						</div>
						<div class="enc-quiz__progress" aria-hidden="true"><span style="width: <?php echo esc_attr( round( ( $encantees_q + 1 ) / $encantees_total * 100 ) ); ?>%"></span></div>
						<h3 class="enc-quiz__question" tabindex="-1"><?php echo esc_html( $encantees_question['text'] ); ?></h3>
						<div class="enc-quiz__opts">
							<?php foreach ( $encantees_question['opts'] as $encantees_opt ) : ?>
								<button class="enc-quiz__opt" type="button" data-value="<?php echo esc_attr( $encantees_opt[0] ); ?>" data-label="<?php echo esc_attr( $encantees_opt[1] ); ?>">
									<span class="enc-quiz__opt-label"><?php echo esc_html( $encantees_opt[1] ); ?></span>
									<span class="enc-quiz__opt-hint"><?php echo esc_html( $encantees_opt[2] ); ?></span>
								</button>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endforeach; ?>

				<div class="enc-quiz__result" data-enc-quiz-result hidden>
					<p class="enc-eyebrow enc-eyebrow--gold" tabindex="-1" data-r="heading"><?php esc_html_e( 'Your match', 'encantees' ); ?></p>
					<div class="enc-quiz__match">
						<div class="enc-quiz__img"><img data-r="img" src="" alt="" width="200" height="200" loading="lazy"></div>
						<div class="enc-quiz__info">
							<p class="enc-kicker enc-kicker--light" data-r="brand"></p>
							<h3 class="enc-quiz__name" data-r="name"></h3>
							<p class="enc-quiz__why" data-r="why"></p>
							<p class="enc-price enc-price--light" data-r="price"></p>
						</div>
					</div>
					<p class="enc-quiz__for"><?php esc_html_e( 'Picked for:', 'encantees' ); ?> <span data-r="for"></span></p>
					<div class="enc-quiz__actions">
						<span data-r="cart"></span>
						<a class="enc-btn enc-btn--outline-light" data-r="view" href="#"><?php esc_html_e( 'View perfume', 'encantees' ); ?></a>
						<button class="enc-btn enc-btn--outline-light" type="button" data-enc-quiz-restart><?php esc_html_e( 'Start again', 'encantees' ); ?></button>
					</div>
				</div>

				<script type="application/json" data-enc-quiz-data><?php echo wp_json_encode( array( 'products' => $encantees_data, 'i18n' => array( 'add' => __( 'Add to cart', 'encantees' ) ) ), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ); ?></script>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<?php
	/*
	 * 10. Why Encantees: four reasons and a spinning "made by us" seal.
	 * Edit the reasons in Customize → Encantees home page → Duo and Why Encantees.
	 */
	$encantees_items = encantees_mod( 'show_why' ) ? encantees_why_items() : array();
	if ( $encantees_items ) :
		$encantees_icons = array( 'shield', 'card', 'truck', 'return' );
		$encantees_wa    = encantees_whatsapp_url();
		$encantees_quiz  = encantees_mod( 'show_quiz' );
		?>
	<section class="enc-section enc-section--pearl">
		<div class="enc-wrap enc-why">
			<div class="enc-why__intro">
				<div>
					<p class="enc-eyebrow"><?php esc_html_e( 'Why Encantees', 'encantees' ); ?></p>
					<h2 class="enc-h2"><?php echo esc_html( encantees_mod( 'why_title' ) ); ?></h2>
					<p class="enc-why__text"><?php echo esc_html( encantees_mod( 'why_text' ) ); ?></p>
				</div>

				<div class="enc-why__help">
					<div class="enc-seal" aria-hidden="true">
						<svg viewBox="0 0 200 200" focusable="false">
							<defs><path id="enc-seal-path" d="M100,100 m-80,0 a80,80 0 1,1 160,0 a80,80 0 1,1 -160,0"/></defs>
							<text textLength="500" lengthAdjust="spacing"><textPath href="#enc-seal-path"><?php echo esc_html( encantees_mod( 'why_seal' ) ); ?></textPath></text>
						</svg>
						<span class="enc-seal__core"><span class="enc-seal__big"><?php esc_html_e( 'Made', 'encantees' ); ?></span><span class="enc-seal__small"><?php esc_html_e( 'by us', 'encantees' ); ?></span></span>
					</div>
					<?php if ( $encantees_quiz || $encantees_wa ) : ?>
						<p class="enc-why__helptext">
							<?php esc_html_e( 'Not sure what to pick?', 'encantees' ); ?>
							<?php if ( $encantees_quiz ) : ?>
								<a href="#scent-quiz"><?php esc_html_e( 'Take the scent quiz', 'encantees' ); ?></a><?php echo $encantees_wa ? ' ' . esc_html__( 'or', 'encantees' ) . ' ' : '.'; ?>
							<?php endif; ?>
							<?php if ( $encantees_wa ) : ?>
								<a href="<?php echo esc_url( $encantees_wa ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'message us on WhatsApp', 'encantees' ); ?></a>.
							<?php endif; ?>
						</p>
					<?php endif; ?>
				</div>
			</div>

			<div class="enc-why__grid">
				<?php foreach ( $encantees_items as $encantees_i => $encantees_item ) : ?>
					<div class="enc-reason<?php echo 0 === $encantees_i ? ' enc-reason--dark' : ''; ?>">
						<div class="enc-reason__top">
							<span class="enc-reason__icon"><?php echo encantees_icon( $encantees_icons[ $encantees_i % count( $encantees_icons ) ], 26 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
							<span class="enc-reason__num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $encantees_i + 1 ) ); ?></span>
						</div>
						<div>
							<h3 class="enc-reason__title"><?php echo esc_html( $encantees_item['title'] ); ?></h3>
							<?php if ( $encantees_item['text'] ) : ?>
								<p class="enc-reason__text"><?php echo esc_html( $encantees_item['text'] ); ?></p>
							<?php endif; ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<?php
	/*
	 * 11. How it's made: one bottle followed through each step. The bottle fills up step by step,
	 * the cap goes on when it is full, and the last step shows "On its way".
	 * Edit it in Customize → Encantees home page → How it's made.
	 */
	if ( $encantees_making ) :
		$encantees_count = count( $encantees_making );
		$encantees_level = encantees_making_level( 0, $encantees_count );
		$encantees_cta   = encantees_mod( 'making_cta_url' ) ? encantees_mod( 'making_cta_url' ) : encantees_shop_url();
		$encantees_stage = 'enc-making__stage' . ( $encantees_level >= 1 ? ' is-capped' : '' );
		?>
	<section class="enc-section enc-section--navy" id="how-its-made" aria-labelledby="enc-making-title">
		<div class="enc-wrap">
			<div class="enc-making" data-enc-making>
				<div class="enc-making__head">
					<div>
						<p class="enc-eyebrow enc-eyebrow--gold"><?php esc_html_e( 'How it’s made', 'encantees' ); ?></p>
						<h2 class="enc-h2" id="enc-making-title"><?php echo nl2br( esc_html( encantees_mod( 'making_title' ) ) ); ?></h2>
					</div>
					<?php if ( encantees_mod( 'making_text' ) ) : ?>
						<p class="enc-making__intro"><?php echo esc_html( encantees_mod( 'making_text' ) ); ?></p>
					<?php endif; ?>
				</div>

				<div class="enc-making__grid">
					<div class="enc-making__visual" aria-hidden="true">
						<div class="<?php echo esc_attr( $encantees_stage ); ?>" data-making-stage style="--enc-level: <?php echo esc_attr( round( $encantees_level * 100, 2 ) ); ?>%">
							<p class="enc-making__where"><?php esc_html_e( 'Step', 'encantees' ); ?> <span data-making-num>01</span> · <span data-making-name><?php echo esc_html( $encantees_making[0]['title'] ); ?></span></p>
							<span class="enc-making__ghost" data-making-ghost>01</span>
							<span class="enc-making__bottle">
								<span class="enc-making__cap"></span>
								<span class="enc-making__neck"></span>
								<span class="enc-making__seal"></span>
								<span class="enc-making__body">
									<span class="enc-making__liquid"></span>
									<span class="enc-making__plate"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
								</span>
							</span>
							<span class="enc-making__tag"><?php esc_html_e( 'On its way', 'encantees' ); ?></span>
						</div>
						<div class="enc-making__progress">
							<?php for ( $encantees_i = 0; $encantees_i < $encantees_count; $encantees_i++ ) : ?>
								<span class="<?php echo 0 === $encantees_i ? 'is-on' : ''; ?>" data-making-bar></span>
							<?php endfor; ?>
						</div>
					</div>

					<div class="enc-making__list">
						<ol class="enc-making__steps">
							<?php foreach ( $encantees_making as $encantees_i => $encantees_step ) : ?>
								<?php
								$encantees_open = 0 === $encantees_i;
								$encantees_pid  = 'enc-making-step-' . ( $encantees_i + 1 );
								?>
								<li class="enc-making__step<?php echo $encantees_open ? ' is-open' : ''; ?>" data-making-step>
									<button type="button" class="enc-making__toggle" aria-expanded="<?php echo $encantees_open ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( $encantees_pid ); ?>">
										<span class="enc-making__num"><?php echo esc_html( sprintf( '%02d', $encantees_i + 1 ) ); ?></span>
										<span>
											<span class="enc-making__name"><?php echo esc_html( $encantees_step['title'] ); ?></span>
											<?php if ( $encantees_step['short'] ) : ?>
												<span class="enc-making__short"><?php echo esc_html( $encantees_step['short'] ); ?></span>
											<?php endif; ?>
										</span>
										<span class="enc-making__sign" aria-hidden="true"></span>
									</button>
									<div class="enc-making__panel" id="<?php echo esc_attr( $encantees_pid ); ?>"<?php echo $encantees_open ? '' : ' hidden'; ?>>
										<?php if ( $encantees_step['text'] ) : ?>
											<p class="enc-making__text"><?php echo esc_html( $encantees_step['text'] ); ?></p>
										<?php endif; ?>
										<?php if ( $encantees_step['fact'] ) : ?>
											<p class="enc-making__fact"><?php echo esc_html( $encantees_step['fact'] ); ?></p>
										<?php endif; ?>
									</div>
								</li>
							<?php endforeach; ?>
						</ol>

						<div class="enc-making__actions">
							<?php if ( encantees_mod( 'making_cta_label' ) ) : ?>
								<a class="enc-btn enc-btn--gold enc-btn--lg" href="<?php echo esc_url( $encantees_cta ); ?>">
									<span><?php echo esc_html( encantees_mod( 'making_cta_label' ) ); ?></span>
									<?php echo encantees_icon( 'arrow-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
								</a>
							<?php endif; ?>
							<?php if ( $encantees_count > 1 ) : ?>
								<button type="button" class="enc-link enc-link--light enc-making__next" data-making-next data-next="<?php esc_attr_e( 'Next step', 'encantees' ); ?>" data-again="<?php esc_attr_e( 'Start again', 'encantees' ); ?>"><span><?php esc_html_e( 'Next step', 'encantees' ); ?></span></button>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<?php
	// 12. Newsletter sign-up on gold.
	if ( encantees_mod( 'show_newsletter' ) ) :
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
	<?php endif; ?>
</div>
<?php
get_footer();
