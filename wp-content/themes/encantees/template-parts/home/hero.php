<?php
/**
 * Home: hero with the rotating headline and the gold arch.
 *
 * @package Encantees
 */

defined( 'ABSPATH' ) || exit;

$encantees_words    = encantees_hero_words();
$encantees_image_id = absint( encantees_mod( 'hero_image' ) );
$encantees_cta_url  = encantees_mod( 'hero_cta_url' ) ? encantees_mod( 'hero_cta_url' ) : encantees_shop_url();
$encantees_brands  = encantees_get_brands();
$encantees_note    = encantees_mod( 'hero_eyebrow_note' );
?>
<section class="enc-hero">
	<div class="enc-wrap enc-hero__grid">
		<div class="enc-hero__copy">
			<p class="enc-hero__eyebrow">
				<span class="enc-hero__eyebrow-gold"><?php echo esc_html( encantees_mod( 'hero_eyebrow' ) ); ?></span>
				<?php if ( $encantees_note ) : ?>
					<span><?php echo esc_html( $encantees_note ); ?></span>
				<?php endif; ?>
			</p>

			<h1 class="enc-hero__title">
				<?php echo esc_html( encantees_mod( 'hero_title' ) ); ?>
				<span class="screen-reader-text"><?php echo esc_html( $encantees_words[0] ); ?></span>
				<span class="enc-words" aria-hidden="true" data-enc-words>
					<span class="enc-words__track">
						<?php foreach ( $encantees_words as $encantees_word ) : ?>
							<span><?php echo esc_html( $encantees_word ); ?></span>
						<?php endforeach; ?>
						<span><?php echo esc_html( $encantees_words[0] ); ?></span>
					</span>
				</span>
			</h1>

			<p class="enc-hero__text"><?php echo esc_html( encantees_mod( 'hero_text' ) ); ?></p>

			<div class="enc-hero__actions">
				<a class="enc-btn enc-btn--gold enc-btn--lg" href="<?php echo esc_url( $encantees_cta_url ); ?>">
					<span><?php echo esc_html( encantees_mod( 'hero_cta_label' ) ); ?></span>
					<?php echo encantees_icon( 'arrow-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
				</a>
				<?php if ( encantees_mod( 'show_quiz' ) ) : ?>
					<a class="enc-link enc-link--light" href="#scent-quiz"><span><?php echo esc_html( encantees_mod( 'hero_quiz_label' ) ); ?></span></a>
				<?php endif; ?>
			</div>

			<?php if ( $encantees_brands ) : ?>
				<div class="enc-hero__brands">
					<span class="enc-hero__brands-label"><?php esc_html_e( 'Brands on Encantees', 'encantees' ); ?></span>
					<?php foreach ( array_slice( $encantees_brands, 0, 3 ) as $encantees_brand ) : ?>
						<a class="enc-hero__brand" href="<?php echo esc_url( $encantees_brand['url'] ); ?>"><?php echo esc_html( $encantees_brand['name'] ); ?></a>
					<?php endforeach; ?>
					<?php if ( count( $encantees_brands ) > 3 ) : ?>
						<span class="enc-hero__brands-more">
							<?php
							/* translators: %d: number of other brands. */
							echo esc_html( sprintf( __( '+ %d more', 'encantees' ), count( $encantees_brands ) - 3 ) );
							?>
						</span>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>

		<div class="enc-hero__visual">
			<div class="enc-hero__stage">
				<div class="enc-hero__arch">
					<?php
					if ( $encantees_image_id ) {
						echo wp_get_attachment_image(
							$encantees_image_id,
							'large',
							false,
							array(
								'class'         => 'enc-hero__bottle',
								'fetchpriority' => 'high',
							)
						);
					} else {
						printf(
							'<img class="enc-hero__bottle" src="%1$s" width="736" height="1288" alt="%2$s" fetchpriority="high">',
							esc_url( ENCANTEES_URI . '/assets/img/hero-bottle.webp' ),
							esc_attr__( 'Bellavita CEO Man Intense Eau de Parfum 100 ml bottle', 'encantees' )
						);
					}
					?>
				</div>

				<?php if ( encantees_mod( 'hero_vertical' ) ) : ?>
					<p class="enc-hero__vertical" aria-hidden="true"><?php echo esc_html( encantees_mod( 'hero_vertical' ) ); ?></p>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
