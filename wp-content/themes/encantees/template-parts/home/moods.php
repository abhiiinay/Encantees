<?php
/**
 * Home: shop by mood, five panels that open on click.
 *
 * @package Encantees
 */

defined( 'ABSPATH' ) || exit;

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
