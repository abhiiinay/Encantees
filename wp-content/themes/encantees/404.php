<?php
/**
 * Page not found.
 *
 * @package Encantees
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="enc-wrap enc-page enc-404">
	<p class="enc-eyebrow"><?php esc_html_e( 'Error 404', 'encantees' ); ?></p>
	<h1 class="enc-page__title"><?php esc_html_e( 'This page has evaporated.', 'encantees' ); ?></h1>
	<p class="enc-404__text"><?php esc_html_e( 'The link may be old or mistyped. Try a search, or head back to the shop.', 'encantees' ); ?></p>
	<div class="enc-404__actions">
		<a class="enc-btn enc-btn--navy enc-btn--lg" href="<?php echo esc_url( encantees_shop_url() ); ?>"><span><?php esc_html_e( 'Shop all perfumes', 'encantees' ); ?></span><?php echo encantees_icon( 'arrow-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></a>
		<a class="enc-link" href="<?php echo esc_url( home_url( '/' ) ); ?>"><span><?php esc_html_e( 'Back to home', 'encantees' ); ?></span></a>
	</div>
</div>
<?php
get_footer();
