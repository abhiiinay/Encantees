<?php
/**
 * Home: shop by budget — price tabs, each with its bestsellers.
 * A tab with no products in its range is left out.
 *
 * @package Encantees
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'WooCommerce' ) ) {
	return;
}

$encantees_panels = array();
foreach ( encantees_budget_ranges() as $encantees_range ) {
	$encantees_items = encantees_get_products_by_price( $encantees_range['min'], $encantees_range['max'], 2 );
	if ( $encantees_items ) {
		$encantees_range['products'] = $encantees_items;
		$encantees_panels[]          = $encantees_range;
	}
}
if ( ! $encantees_panels ) {
	return;
}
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
