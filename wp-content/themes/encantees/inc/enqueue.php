<?php
/**
 * Styles and scripts.
 *
 * @package Encantees
 */

defined( 'ABSPATH' ) || exit;

/**
 * Version string for a theme asset: the file's modified time, so browsers pick up edits.
 *
 * @param string $relative Path inside the theme folder.
 * @return string
 */
function encantees_asset_version( $relative ) {
	$file = ENCANTEES_DIR . '/' . ltrim( $relative, '/' );
	return file_exists( $file ) ? (string) filemtime( $file ) : ENCANTEES_VERSION;
}

/**
 * Enqueue front-end assets.
 */
function encantees_enqueue_assets() {
	wp_enqueue_style( 'encantees-main', ENCANTEES_URI . '/assets/css/main.css', array(), encantees_asset_version( 'assets/css/main.css' ) );

	if ( class_exists( 'WooCommerce' ) ) {
		wp_enqueue_style( 'encantees-woocommerce', ENCANTEES_URI . '/assets/css/woocommerce.css', array( 'encantees-main' ), encantees_asset_version( 'assets/css/woocommerce.css' ) );

		// Keeps the header cart count in sync after AJAX add-to-cart (WooCommerce 7.8+ no longer loads this everywhere).
		wp_enqueue_script( 'wc-cart-fragments' );

		// AJAX add-to-cart buttons on the home page.
		if ( 'yes' === get_option( 'woocommerce_enable_ajax_add_to_cart' ) ) {
			wp_enqueue_script( 'wc-add-to-cart' );
		}
	}

	wp_enqueue_script(
		'encantees-main',
		ENCANTEES_URI . '/assets/js/main.js',
		array(),
		encantees_asset_version( 'assets/js/main.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	if ( class_exists( 'WC_AJAX' ) ) {
		wp_add_inline_script(
			'encantees-main',
			'window.encantees = ' . wp_json_encode( array( 'wcAjax' => WC_AJAX::get_endpoint( '%%endpoint%%' ) ) ) . ';',
			'before'
		);
	}
}
add_action( 'wp_enqueue_scripts', 'encantees_enqueue_assets', 20 );

/**
 * Preload the two main font files (Manrope and Inter are bundled in assets/fonts).
 */
function encantees_preload_fonts() {
	foreach ( array( 'manrope-latin-wght-normal.woff2', 'inter-latin-wght-normal.woff2' ) as $font ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( ENCANTEES_URI . '/assets/fonts/' . $font )
		);
	}
}
add_action( 'wp_head', 'encantees_preload_fonts', 2 );
