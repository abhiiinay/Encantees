<?php
/**
 * Home: hero "moving type". Three rows of giant words slide behind the bottle,
 * with the headline and buttons in one row underneath.
 * Edit the words in Appearance → Customize → Encantees home page → Hero.
 *
 * @package Encantees
 */

defined( 'ABSPATH' ) || exit;

$encantees_image_id = absint( encantees_mod( 'hero_image' ) );
$encantees_cta_url  = encantees_mod( 'hero_cta_url' ) ? encantees_mod( 'hero_cta_url' ) : encantees_shop_url();
$encantees_note     = encantees_mod( 'hero_eyebrow_note' );
$encantees_tag      = encantees_mod( 'hero_tag' );
$encantees_gold     = encantees_mod( 'hero_title_gold' );
$encantees_rows     = encantees_hero_rows();
?>
<section class="enc-hero">
	<div class="enc-wrap">
		<div class="enc-kinetic">
			<?php if ( $encantees_rows ) : ?>
				<div class="enc-kinetic__rows" aria-hidden="true">
					<?php foreach ( $encantees_rows as $encantees_i => $encantees_row ) : ?>
						<div class="enc-kinetic__row enc-kinetic__row--<?php echo esc_attr( $encantees_i + 1 ); ?>">
							<div class="enc-kinetic__track">
								<?php for ( $encantees_copy = 0; $encantees_copy < 6; $encantees_copy++ ) : ?>
									<span><?php echo esc_html( $encantees_row ); ?> · </span>
								<?php endfor; ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<span class="enc-kinetic__glow" aria-hidden="true"></span>
			<span class="enc-kinetic__shadow" aria-hidden="true"></span>
			<?php
			if ( $encantees_image_id ) {
				echo wp_get_attachment_image(
					$encantees_image_id,
					'large',
					false,
					array(
						'class'         => 'enc-kinetic__bottle',
						'fetchpriority' => 'high',
					)
				);
			} else {
				printf(
					'<img class="enc-kinetic__bottle" src="%1$s" width="736" height="1288" alt="%2$s" fetchpriority="high">',
					esc_url( ENCANTEES_URI . '/assets/img/hero-bottle.webp' ),
					esc_attr__( 'Bellavita CEO Man Intense Eau de Parfum 100 ml bottle', 'encantees' )
				);
			}
			?>

			<?php if ( $encantees_tag ) : ?>
				<span class="enc-kinetic__tag"><?php echo esc_html( $encantees_tag ); ?></span>
			<?php endif; ?>
		</div>

		<div class="enc-hero__bar">
			<div class="enc-hero__copy">
				<p class="enc-hero__eyebrow">
					<span class="enc-hero__eyebrow-gold"><?php echo esc_html( encantees_mod( 'hero_eyebrow' ) ); ?></span>
					<?php if ( $encantees_note ) : ?>
						<span><?php echo esc_html( $encantees_note ); ?></span>
					<?php endif; ?>
				</p>
				<h1 class="enc-hero__title">
					<?php echo esc_html( encantees_mod( 'hero_title' ) ); ?>
					<?php if ( $encantees_gold ) : ?>
						<span><?php echo esc_html( $encantees_gold ); ?></span>
					<?php endif; ?>
				</h1>
			</div>

			<div class="enc-hero__side">
				<?php if ( encantees_mod( 'hero_text' ) ) : ?>
					<p class="enc-hero__text"><?php echo esc_html( encantees_mod( 'hero_text' ) ); ?></p>
				<?php endif; ?>
				<div class="enc-hero__actions">
					<a class="enc-btn enc-btn--gold enc-btn--lg" href="<?php echo esc_url( $encantees_cta_url ); ?>">
						<span><?php echo esc_html( encantees_mod( 'hero_cta_label' ) ); ?></span>
						<?php echo encantees_icon( 'arrow-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
					</a>
					<?php if ( encantees_mod( 'show_quiz' ) ) : ?>
						<a class="enc-link enc-link--light" href="#scent-quiz"><span><?php echo esc_html( encantees_mod( 'hero_quiz_label' ) ); ?></span></a>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</section>
