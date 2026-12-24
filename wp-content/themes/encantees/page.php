<?php
/**
 * Pages, including Cart, Checkout and My account.
 *
 * Cart and Checkout always show WooCommerce's classic cart and checkout in the theme's own
 * layout (inc/cart-checkout.php), even if the page holds WooCommerce's cart or checkout block.
 *
 * @package Encantees
 */

defined( 'ABSPATH' ) || exit;

get_header();

if ( function_exists( 'encantees_is_flow_page' ) && encantees_is_flow_page() ) :
	$encantees_kinds = array(
		1 => 'cart',
		2 => 'checkout',
		3 => 'done',
	);
	?>
	<div class="enc-flowpage enc-flowpage--<?php echo esc_attr( $encantees_kinds[ encantees_flow_step() ] ); ?>" data-enc-flow data-enc-less="<?php esc_attr_e( 'One fewer', 'encantees' ); ?>" data-enc-more="<?php esc_attr_e( 'One more', 'encantees' ); ?>"<?php echo 2 === encantees_flow_step() ? ' data-enc-pin="' . esc_attr( wp_json_encode( encantees_pincode_strings() ) ) . '"' : ''; ?>>
		<div class="enc-wrap">
			<?php
			encantees_flow_head();
			echo do_shortcode( is_cart() ? '[woocommerce_cart]' : '[woocommerce_checkout]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WooCommerce output.
			?>
		</div>
	</div>
	<?php
else :
	?>
	<div class="enc-wrap enc-page">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<header class="enc-page__head">
					<h1 class="enc-page__title"><?php the_title(); ?></h1>
				</header>
				<div class="enc-content">
					<?php
					the_content();
					wp_link_pages();
					?>
				</div>
			</article>
		<?php endwhile; ?>
	</div>
	<?php
endif;

get_footer();
