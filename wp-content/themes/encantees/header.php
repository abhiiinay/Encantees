<?php
/**
 * Site header: floating capsule navigation.
 *
 * @package Encantees
 */

defined( 'ABSPATH' ) || exit;
$encantees_woo = class_exists( 'WooCommerce' );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'encantees' ); ?></a>

<header class="enc-header" data-enc-header>
	<div class="enc-wrap">
		<div class="enc-nav">
			<div class="enc-nav__brand">
				<?php if ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<a class="enc-logo enc-logo--img" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><img src="<?php echo esc_url( ENCANTEES_URI . '/assets/img/logo-light.webp' ); ?>" width="480" height="97" alt="<?php echo esc_attr( encantees_logo_alt() ); ?>" fetchpriority="high"></a>
				<?php endif; ?>
			</div>

			<nav class="enc-nav__menu" id="enc-menu" aria-label="<?php esc_attr_e( 'Main', 'encantees' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'enc-menu',
						'depth'          => 1,
						'fallback_cb'    => 'encantees_primary_menu_fallback',
					)
				);
				?>
			</nav>

			<div class="enc-nav__actions">
				<button class="enc-iconbtn" type="button" data-enc-search-toggle aria-expanded="false" aria-controls="enc-search">
					<span class="screen-reader-text"><?php esc_html_e( 'Search', 'encantees' ); ?></span>
					<?php echo encantees_icon( 'search', 19 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
				</button>
				<?php if ( $encantees_woo ) : ?>
					<!-- <a class="enc-iconbtn enc-hide-sm" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>">
						<span class="screen-reader-text"><?php esc_html_e( 'My account', 'encantees' ); ?></span>
						<?php echo encantees_icon( 'user', 19 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
					</a> -->
					<a class="enc-cart" href="<?php echo esc_url( wc_get_cart_url() ); ?>">
						<span class="enc-cart__label"><?php esc_html_e( 'Cart', 'encantees' ); ?></span>
						<?php echo encantees_cart_count(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
					</a>
				<?php endif; ?>
				<button class="enc-iconbtn enc-nav__toggle" type="button" data-enc-menu-toggle aria-expanded="false" aria-controls="enc-menu">
					<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'encantees' ); ?></span>
					<span class="enc-nav__toggle-open"><?php echo encantees_icon( 'menu', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
					<span class="enc-nav__toggle-close"><?php echo encantees_icon( 'close', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
				</button>
			</div>
		</div>

		<div class="enc-search" id="enc-search" hidden>
			<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<label class="screen-reader-text" for="enc-search-input"><?php esc_html_e( 'Search perfumes', 'encantees' ); ?></label>
				<input type="search" id="enc-search-input" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search perfumes or notes', 'encantees' ); ?>">
				<?php if ( $encantees_woo ) : ?>
					<input type="hidden" name="post_type" value="product">
				<?php endif; ?>
				<button type="submit" class="enc-btn enc-btn--gold"><?php esc_html_e( 'Search', 'encantees' ); ?></button>
			</form>
		</div>
	</div>
</header>

<main id="main" class="enc-main">
