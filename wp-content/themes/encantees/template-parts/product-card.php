<?php
/**
 * Product card used in the bestsellers rail.
 *
 * Expects $args['product'] (WC_Product) and $args['index'] (int).
 *
 * @package Encantees
 */

defined( 'ABSPATH' ) || exit;

if ( empty( $args['product'] ) ) {
	return;
}
$encantees_product = $args['product'];
$encantees_index   = isset( $args['index'] ) ? absint( $args['index'] ) : 0;
$encantees_name    = encantees_product_name( $encantees_product );
$encantees_brand   = encantees_product_brand( $encantees_product );
$encantees_chips   = encantees_note_chips( $encantees_product );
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
		<?php if ( $encantees_index ) : ?>
			<span class="enc-card__index" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $encantees_index ) ); ?></span>
		<?php endif; ?>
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
