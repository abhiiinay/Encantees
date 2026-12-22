<?php
/**
 * Home: build your duo — two perfumes, a live total and one button that adds both.
 * The extra discount itself is set up in WooCommerce (a coupon or a discount rule); this section shows it.
 *
 * @package Encantees
 */

defined( 'ABSPATH' ) || exit;

$encantees_pair = encantees_get_duo_products();
if ( count( $encantees_pair ) < 2 ) {
	return;
}

$encantees_total   = 0;
$encantees_regular = 0;
foreach ( $encantees_pair as $encantees_p ) {
	$encantees_total   += (float) wc_get_price_to_display( $encantees_p );
	$encantees_regular += (float) wc_get_price_to_display( $encantees_p, array( 'price' => $encantees_p->get_regular_price() ) );
}
$encantees_locale = str_replace( '_', '-', get_locale() );
?>
<section class="enc-section">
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
