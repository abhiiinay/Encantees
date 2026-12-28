<?php
/**
 * Encantees theme functions.
 *
 * Each part of the theme lives in its own file under /inc.
 *
 * @package Encantees
 */

defined( 'ABSPATH' ) || exit;

define( 'ENCANTEES_VERSION', '1.8.10' );
define( 'ENCANTEES_DIR', get_template_directory() );
define( 'ENCANTEES_URI', get_template_directory_uri() );

require ENCANTEES_DIR . '/inc/setup.php';
require ENCANTEES_DIR . '/inc/enqueue.php';
require ENCANTEES_DIR . '/inc/template-tags.php';
require ENCANTEES_DIR . '/inc/customizer.php';
require ENCANTEES_DIR . '/inc/newsletter.php';
require ENCANTEES_DIR . '/inc/contact.php';

if ( class_exists( 'WooCommerce' ) ) {
	require ENCANTEES_DIR . '/inc/woocommerce.php';
	require ENCANTEES_DIR . '/inc/product-fields.php';
	require ENCANTEES_DIR . '/inc/scenes.php';
	require ENCANTEES_DIR . '/inc/admin-deal.php';
	require ENCANTEES_DIR . '/inc/cart-checkout.php';
	require ENCANTEES_DIR . '/inc/admin-orders.php';
	require ENCANTEES_DIR . '/inc/order-numbers.php';
}
