<?php
/**
 * Home: "How it changes on your skin" — top, heart and base notes of one product.
 * Shows only when the product has its notes filled in (Products → Edit → Scent profile).
 *
 * @package Encantees
 */

defined( 'ABSPATH' ) || exit;

$encantees_product = encantees_get_story_product();
if ( ! $encantees_product ) {
	return;
}
$encantees_notes = encantees_product_notes( $encantees_product );
if ( '' === $encantees_notes['top']['note'] && '' === $encantees_notes['heart']['note'] && '' === $encantees_notes['base']['note'] ) {
	return;
}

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
<section class="enc-section enc-section--pearl">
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
