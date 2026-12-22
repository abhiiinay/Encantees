<?php
/**
 * Theme setup: supports, menus, image sizes.
 *
 * @package Encantees
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register theme supports and menus.
 */
function encantees_setup() {
	load_theme_textdomain( 'encantees', ENCANTEES_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 60,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	// WooCommerce.
	add_theme_support(
		'woocommerce',
		array(
			'thumbnail_image_width' => 600,
			'single_image_width'    => 900,
			'product_grid'          => array(
				'default_rows'    => 3,
				'min_rows'        => 1,
				'default_columns' => 4,
				'min_columns'     => 2,
				'max_columns'     => 4,
			),
		)
	);
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus(
		array(
			'primary'        => __( 'Main menu (header)', 'encantees' ),
			'footer_shop'    => __( 'Footer: Shop', 'encantees' ),
			'footer_help'    => __( 'Footer: Help', 'encantees' ),
			'footer_company' => __( 'Footer: Company', 'encantees' ),
		)
	);
}
add_action( 'after_setup_theme', 'encantees_setup' );

/**
 * Content width for embeds.
 */
function encantees_content_width() {
	$GLOBALS['content_width'] = 1650;
}
add_action( 'after_setup_theme', 'encantees_content_width', 0 );

/**
 * Body classes.
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function encantees_body_classes( $classes ) {
	$classes[] = 'enc';
	if ( is_front_page() ) {
		$classes[] = 'enc-is-home';
	}
	return $classes;
}
add_filter( 'body_class', 'encantees_body_classes' );

/**
 * Give any menu item called "Sale" (or with the CSS class is-sale) the gold colour.
 *
 * @param string[] $classes Menu item classes.
 * @param WP_Post  $item    Menu item.
 * @return string[]
 */
function encantees_sale_menu_class( $classes, $item ) {
	if ( isset( $item->title ) && 'sale' === strtolower( trim( wp_strip_all_tags( $item->title ) ) ) ) {
		$classes[] = 'is-sale';
	}
	return $classes;
}
add_filter( 'nav_menu_css_class', 'encantees_sale_menu_class', 10, 2 );
