<?php
/**
 * Home: bestsellers rail with arrow buttons.
 *
 * @package Encantees
 */

defined( 'ABSPATH' ) || exit;

$encantees_products = encantees_get_bestsellers( encantees_mod( 'bestsellers_count' ) );
if ( ! $encantees_products ) {
	return;
}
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
			foreach ( $encantees_products as $encantees_i => $encantees_product ) {
				get_template_part(
					'template-parts/product-card',
					null,
					array(
						'product' => $encantees_product,
						'index'   => $encantees_i + 1,
					)
				);
			}
			?>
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
