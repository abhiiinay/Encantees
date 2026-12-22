<?php
/**
 * WooCommerce shop, category and product pages.
 *
 * @package Encantees
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="enc-wrap enc-shop">
	<?php
	if ( function_exists( 'woocommerce_breadcrumb' ) ) {
		woocommerce_breadcrumb();
	}
	woocommerce_content();
	?>
</div>
<?php
get_footer();
