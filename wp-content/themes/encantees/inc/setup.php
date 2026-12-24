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
	// The product page has its own gallery, so WooCommerce's zoom, lightbox and slider scripts are not loaded.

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

/**
 * Browser tab icon: the gold "E" from the logo, unless a Site Icon is set in
 * Customize → Site Identity (that one wins).
 */
function encantees_favicon() {
	if ( has_site_icon() ) {
		return;
	}
	$base = ENCANTEES_URI . '/assets/img/';
	printf( '<link rel="icon" href="%s" sizes="48x48">' . "\n", esc_url( $base . 'favicon.ico' ) );
	printf( '<link rel="icon" href="%s" type="image/png" sizes="192x192">' . "\n", esc_url( $base . 'favicon-192.png' ) );
	printf( '<link rel="icon" href="%s" type="image/png" sizes="512x512">' . "\n", esc_url( $base . 'favicon-512.png' ) );
	printf( '<link rel="apple-touch-icon" href="%s">' . "\n", esc_url( $base . 'apple-touch-icon.png' ) );
}
add_action( 'wp_head', 'encantees_favicon', 3 );
add_action( 'admin_head', 'encantees_favicon' );
add_action( 'login_head', 'encantees_favicon' );

/**
 * Browsers also ask for /favicon.ico on their own. Without a Site Icon, WordPress would send
 * its own "W" logo; send the "E" instead.
 */
function encantees_favicon_ico() {
	if ( has_site_icon() ) {
		return;
	}
	wp_safe_redirect( ENCANTEES_URI . '/assets/img/favicon.ico', 302, 'Encantees' );
	exit;
}
add_action( 'do_faviconico', 'encantees_favicon_ico', 5 );
