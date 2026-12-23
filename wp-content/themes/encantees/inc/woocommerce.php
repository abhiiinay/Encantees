<?php
/**
 * WooCommerce integration: cart count, sale badge, shop cards, the featured perfume, shop counts,
 * the Buy now button and related products.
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

/**
 * Perfumes sold in several sizes show "From ₹699" instead of a price range.
 *
 * @param string     $price   Price HTML.
 * @param WC_Product $product Variable product.
 * @return string
 */
function encantees_variable_price_from( $price, $product ) {
	$min = $product->get_variation_price( 'min', true );
	$max = $product->get_variation_price( 'max', true );
	if ( '' === $min || (float) $min === (float) $max ) {
		return $price;
	}
	/* translators: %s: lowest price. */
	return sprintf( esc_html__( 'From %s', 'encantees' ), wc_price( $min ) ) . $product->get_price_suffix();
}
add_filter( 'woocommerce_variable_price_html', 'encantees_variable_price_from', 10, 2 );

/**
 * One product card for the shop, category, mood and product pages.
 *
 * @param WC_Product $product Product.
 * @param string     $heading Heading tag for the name: h2 or h3.
 */
function encantees_shop_card( $product, $heading = 'h2' ) {
	$heading = 'h3' === $heading ? 'h3' : 'h2';
	$url     = $product->get_permalink();
	$name    = encantees_product_name( $product );
	$mood    = encantees_product_mood( $product );
	$chips   = encantees_note_chips( $product );
	$sub     = encantees_product_subtitle( $product );
	$tone    = $mood ? ' enc-pcard__media--' . $mood['slug'] : '';
	?>
	<article class="enc-pcard">
		<div class="enc-pcard__media<?php echo esc_attr( $tone ); ?>">
			<a class="enc-pcard__link" href="<?php echo esc_url( $url ); ?>" tabindex="-1" aria-hidden="true">
				<?php echo $product->get_image( 'woocommerce_single', array( 'class' => 'enc-pcard__img' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WooCommerce image markup. ?>
			</a>
			<?php if ( $mood ) : ?>
				<span class="enc-pcard__tag"><?php echo esc_html( $mood['label'] ); ?></span>
			<?php endif; ?>
			<?php echo encantees_sale_badge( $product, 'enc-pcard__badge' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
			<?php
			encantees_add_to_cart_button(
				$product,
				array(
					'class'     => 'enc-pcard__add',
					'icon'      => 'plus',
					'icon_only' => true,
				)
			);
			?>
		</div>
		<div class="enc-pcard__row">
			<<?php echo esc_html( $heading ); ?> class="enc-pcard__title"><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $name ); ?></a></<?php echo esc_html( $heading ); ?>>
			<p class="enc-pcard__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></p>
		</div>
		<?php if ( $chips ) : ?>
			<p class="enc-pcard__notes"><?php echo esc_html( implode( ' · ', array_slice( $chips, 0, 3 ) ) ); ?></p>
		<?php endif; ?>
		<?php if ( $sub ) : ?>
			<p class="enc-pcard__sub"><?php echo esc_html( $sub ); ?></p>
		<?php endif; ?>
	</article>
	<?php
}

/**
 * Is the shop showing everything in its default order (no category, mood, search or other sorting)?
 *
 * @param WP_Query|null $query Query to check; the main query when empty.
 * @return bool
 */
function encantees_shop_is_plain( $query = null ) {
	$query = $query ? $query : $GLOBALS['wp_query'];
	if ( ! $query->is_post_type_archive( 'product' ) || $query->is_tax() || $query->is_search() ) {
		return false;
	}
	$orderby = isset( $_GET['orderby'] ) ? wc_clean( wp_unslash( $_GET['orderby'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only sorting choice.
	$default = apply_filters( 'woocommerce_default_catalog_orderby', get_option( 'woocommerce_default_catalog_orderby', 'menu_order' ) );
	return '' === $orderby || $orderby === $default;
}

/**
 * The perfume shown big at the start of the shop: the first featured product (the star in Products) that shoppers can see.
 *
 * @return int Product ID, or 0.
 */
function encantees_shop_feature_id() {
	static $id = null;
	if ( null !== $id ) {
		return $id;
	}
	$id = 0;
	if ( ! encantees_mod( 'shop_show_feature' ) ) {
		return $id;
	}
	foreach ( wc_get_featured_product_ids() as $candidate ) {
		$product = wc_get_product( $candidate );
		if ( $product && 'publish' === $product->get_status() && $product->is_visible() ) {
			$id = (int) $candidate;
			break;
		}
	}
	return $id;
}

/**
 * On the plain shop, leave the featured perfume out of the grid: it has its own tile on page 1.
 *
 * @param WP_Query $query Query.
 */
function encantees_shop_skip_feature( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! encantees_shop_is_plain( $query ) ) {
		return;
	}
	$id = encantees_shop_feature_id();
	if ( $id ) {
		$query->set( 'post__not_in', array_merge( (array) $query->get( 'post__not_in' ), array( $id ) ) );
		$GLOBALS['encantees_feature_skipped'] = $id;
	}
}
add_action( 'pre_get_posts', 'encantees_shop_skip_feature', 20 );

/**
 * Forget the cached category and mood counts when a product changes.
 */
add_action( 'save_post_product', 'encantees_forget_shop_counts' );
add_action( 'woocommerce_product_set_stock_status', 'encantees_forget_shop_counts' );
add_action( 'woocommerce_product_set_visibility', 'encantees_forget_shop_counts' );

/**
 * Also when a product's categories, tags or visibility terms change.
 *
 * @param int    $object_id Object ID.
 * @param array  $terms     Terms.
 * @param array  $tt_ids    Term taxonomy IDs.
 * @param string $taxonomy  Taxonomy.
 */
function encantees_forget_counts_on_terms( $object_id, $terms, $tt_ids, $taxonomy ) {
	if ( in_array( $taxonomy, array( 'product_cat', 'product_tag', 'product_visibility' ), true ) ) {
		encantees_forget_shop_counts();
	}
}
add_action( 'set_object_terms', 'encantees_forget_counts_on_terms', 10, 4 );

/**
 * And when a product is trashed, restored or deleted.
 *
 * @param int $post_id Post ID.
 */
function encantees_forget_counts_on_delete( $post_id ) {
	if ( 'product' === get_post_type( $post_id ) ) {
		encantees_forget_shop_counts();
	}
}
add_action( 'trashed_post', 'encantees_forget_counts_on_delete' );
add_action( 'untrashed_post', 'encantees_forget_counts_on_delete' );
add_action( 'before_delete_post', 'encantees_forget_counts_on_delete' );

/**
 * "Buy now" on the product page: the perfume goes into the cart, then straight to checkout.
 */
function encantees_buy_now_button() {
	global $product;
	if ( ! is_product() || ! $product || ! $product->is_purchasable() || ! $product->is_in_stock() || $product->is_type( array( 'grouped', 'external' ) ) ) {
		return;
	}
	printf(
		'<button type="submit" name="add-to-cart" value="%1$d" class="single_add_to_cart_button enc-buynow" formaction="%2$s">%3$s%4$s</button>',
		absint( $product->get_id() ),
		esc_url( add_query_arg( 'enc_buy_now', '1', $product->get_permalink() ) ),
		esc_html__( 'Buy now', 'encantees' ),
		encantees_icon( 'arrow-right', 18 ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG.
	);
}
add_action( 'woocommerce_after_add_to_cart_button', 'encantees_buy_now_button' );

/**
 * Send "Buy now" to checkout once the perfume is in the cart.
 *
 * @param string|false $url Redirect URL.
 * @return string|false
 */
function encantees_buy_now_redirect( $url ) {
	if ( ! empty( $_GET['enc_buy_now'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only picks where to go after WooCommerce's own add-to-cart.
		return wc_get_checkout_url();
	}
	return $url;
}
add_filter( 'woocommerce_add_to_cart_redirect', 'encantees_buy_now_redirect' );

/**
 * Up to four products for "You may also like": the product's upsells first, else WooCommerce's related products.
 *
 * @param WC_Product $product Product.
 * @return WC_Product[]
 */
function encantees_more_like( $product ) {
	$ids = $product->get_upsell_ids();
	if ( ! $ids ) {
		$ids = wc_get_related_products( $product->get_id(), 8 );
	}
	$list = array();
	foreach ( $ids as $id ) {
		$item = wc_get_product( $id );
		if ( $item && 'publish' === $item->get_status() && $item->is_visible() ) {
			$list[] = $item;
		}
		if ( count( $list ) >= 4 ) {
			break;
		}
	}
	return $list;
}

/**
 * The product page draws its own title, price, buttons, tabs and related products, so WooCommerce's
 * default ones come off. Anything a plugin adds to these hooks still shows.
 */
function encantees_single_product_hooks() {
	if ( ! is_product() ) {
		return;
	}
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_title', 5 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 10 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_sharing', 50 );
	remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10 );
	remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15 );
	remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 );
}
add_action( 'template_redirect', 'encantees_single_product_hooks' );
