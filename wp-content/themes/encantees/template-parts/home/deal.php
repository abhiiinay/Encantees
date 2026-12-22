<?php
/**
 * Home: deal of the day with a live countdown.
 * Shows the product picked in the Customizer, or the biggest discount in the store.
 *
 * @package Encantees
 */

defined( 'ABSPATH' ) || exit;

$encantees_product = encantees_get_deal_product();
if ( ! $encantees_product || ! $encantees_product->is_on_sale() ) {
	return;
}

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
					<span class="enc-deal__live"><span class="enc-deal__dot" aria-hidden="true"></span><?php esc_html_e( 'Deal of the day', 'encantees' ); ?></span>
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
							'label' => __( 'Grab the deal', 'encantees' ),
							'icon'  => 'arrow-right',
						)
					);
					?>
					<a class="enc-link enc-link--light" href="<?php echo esc_url( $encantees_product->get_permalink() ); ?>"><span><?php esc_html_e( 'View details', 'encantees' ); ?></span></a>
				</div>
			</div>
		</div>
	</div>
</section>
