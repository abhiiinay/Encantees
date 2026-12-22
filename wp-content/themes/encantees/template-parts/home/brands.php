<?php
/**
 * Home: brands as a giant list.
 *
 * @package Encantees
 */

defined( 'ABSPATH' ) || exit;

$encantees_brands = encantees_get_brands();
if ( ! $encantees_brands ) {
	return;
}
$encantees_max   = max( 1, absint( encantees_mod( 'brands_max' ) ) );
$encantees_shown = array_slice( $encantees_brands, 0, $encantees_max );
$encantees_more  = count( $encantees_brands ) - count( $encantees_shown );
$encantees_all   = encantees_mod( 'brands_url' ) ? encantees_mod( 'brands_url' ) : encantees_shop_url();
$encantees_arrow = encantees_icon( 'arrow-right', 20 );
?>
<section class="enc-section">
	<div class="enc-wrap">
		<div class="enc-head enc-head--tight">
			<div>
				<p class="enc-eyebrow"><?php esc_html_e( 'Brands', 'encantees' ); ?></p>
				<h2 class="enc-h2 enc-h2--sm"><?php esc_html_e( 'The names you know.', 'encantees' ); ?></h2>
			</div>
			<p class="enc-head__text"><?php esc_html_e( 'Designer and niche perfumes from the brands you already know and love.', 'encantees' ); ?></p>
		</div>

		<ul class="enc-brands">
			<?php foreach ( $encantees_shown as $encantees_brand ) : ?>
				<li>
					<a class="enc-brands__row" href="<?php echo esc_url( $encantees_brand['url'] ); ?>">
						<span class="enc-brands__name"><?php echo esc_html( $encantees_brand['name'] ); ?></span>
						<span class="enc-brands__cta">
							<span class="enc-hide-sm">
								<?php
								/* translators: %s: brand name. */
								echo esc_html( sprintf( __( 'Shop %s', 'encantees' ), $encantees_brand['name'] ) );
								?>
							</span>
							<?php echo $encantees_arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
						</span>
					</a>
				</li>
			<?php endforeach; ?>
			<li>
				<a class="enc-brands__row enc-brands__row--muted" href="<?php echo esc_url( $encantees_all ); ?>">
					<span class="enc-brands__name">
						<?php
						if ( $encantees_more > 0 ) {
							/* translators: %d: number of other brands. */
							echo esc_html( sprintf( _n( '+ %d more brand', '+ %d more brands', $encantees_more, 'encantees' ), $encantees_more ) );
						} else {
							esc_html_e( 'All perfumes', 'encantees' );
						}
						?>
					</span>
					<span class="enc-brands__cta">
						<span class="enc-hide-sm"><?php echo $encantees_more > 0 ? esc_html__( 'All brands', 'encantees' ) : esc_html__( 'Shop all', 'encantees' ); ?></span>
						<?php echo $encantees_arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
					</span>
				</a>
			</li>
		</ul>
	</div>
</section>
