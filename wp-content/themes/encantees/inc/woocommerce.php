<?php
/**
 * WooCommerce integration: cart count, sale badge, brand and scent notes in shop pages.
 *
 * @package Encantees
 */

defined( 'ABSPATH' ) || exit;

/**
 * Refresh the header cart count after AJAX add-to-cart.
 *
 * @param array $fragments Fragments.
 * @return array
 */
function encantees_cart_fragment( $fragments ) {
	$fragments['span.enc-cart__count'] = encantees_cart_count();
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'encantees_cart_fragment' );

/**
 * Sale badge shows the discount, e.g. "−40%".
 *
 * @param string     $html    Default badge.
 * @param WP_Post    $post    Post.
 * @param WC_Product $product Product.
 * @return string
 */
function encantees_sale_flash( $html, $post, $product ) {
	$badge = encantees_sale_badge( $product, 'onsale' );
	return $badge ? $badge : $html;
}
add_filter( 'woocommerce_sale_flash', 'encantees_sale_flash', 10, 3 );

/**
 * Brand name above product titles in shop grids.
 */
function encantees_loop_brand() {
	global $product;
	if ( ! $product ) {
		return;
	}
	$brand = encantees_product_brand( $product );
	if ( $brand ) {
		echo '<span class="enc-loop-brand">' . esc_html( $brand ) . '</span>';
	}
}
add_action( 'woocommerce_shop_loop_item_title', 'encantees_loop_brand', 5 );

/**
 * Brand above the title on the product page.
 */
function encantees_single_brand() {
	global $product;
	if ( ! $product ) {
		return;
	}
	$brand = encantees_product_brand( $product );
	if ( $brand ) {
		echo '<p class="enc-single-brand">' . esc_html( $brand ) . '</p>';
	}
}
add_action( 'woocommerce_single_product_summary', 'encantees_single_brand', 4 );

/**
 * Scent profile (top, heart, base) on the product page.
 */
function encantees_single_scent_profile() {
	global $product;
	if ( ! $product ) {
		return;
	}
	$labels = array(
		'top'   => __( 'Top', 'encantees' ),
		'heart' => __( 'Heart', 'encantees' ),
		'base'  => __( 'Base', 'encantees' ),
	);
	$rows   = array();
	foreach ( encantees_product_notes( $product ) as $stage => $data ) {
		if ( '' !== $data['note'] ) {
			$rows[ $stage ] = $data['note'];
		}
	}
	if ( ! $rows ) {
		return;
	}
	echo '<div class="enc-profile"><p class="enc-profile__title">' . esc_html__( 'Scent profile', 'encantees' ) . '</p><dl class="enc-profile__list">';
	foreach ( $rows as $stage => $note ) {
		printf( '<div><dt>%1$s</dt><dd>%2$s</dd></div>', esc_html( $labels[ $stage ] ), esc_html( $note ) );
	}
	echo '</dl></div>';
}
add_action( 'woocommerce_single_product_summary', 'encantees_single_scent_profile', 25 );

/**
 * Four related products in one row.
 *
 * @param array $args Args.
 * @return array
 */
function encantees_related_products_args( $args ) {
	$args['posts_per_page'] = 4;
	$args['columns']        = 4;
	return $args;
}
add_filter( 'woocommerce_output_related_products_args', 'encantees_related_products_args' );
