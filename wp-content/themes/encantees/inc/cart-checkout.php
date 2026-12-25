<?php
/**
 * Cart, checkout and "order received" pages.
 *
 * The theme shows WooCommerce's classic cart and checkout in its own layout (see page.php),
 * whatever the Cart and Checkout pages contain. The classic checkout is the one every
 * payment plugin supports. No WooCommerce template is copied: the look comes from the hooks
 * and filters below plus assets/css/woocommerce.css, so WooCommerce updates keep working.
 *
 * @package Encantees
 */

defined( 'ABSPATH' ) || exit;

/* -------------------------------------------------------------------------
 * One-time store setup
 * ---------------------------------------------------------------------- */

/**
 * Runs once after this theme version is installed:
 * customers can buy without an account or a login, and WooCommerce's emails get the brand
 * colours if they still have WooCommerce's own. Both stay editable afterwards
 * (Orders → Settings in the admin menu, or WooCommerce → Settings).
 */
function encantees_store_setup() {
	if ( (int) get_option( 'encantees_store_setup', 0 ) >= 1 ) {
		return;
	}

	update_option( 'woocommerce_enable_guest_checkout', 'yes' );
	update_option( 'woocommerce_enable_checkout_login_reminder', 'no' );
	update_option( 'woocommerce_enable_signup_and_login_from_checkout', 'no' );

	$stock_colours = array( '', '#7f54b3', '#720eec', '#96588a', '#8526ff' );
	if ( in_array( strtolower( (string) get_option( 'woocommerce_email_base_color', '' ) ), $stock_colours, true ) ) {
		update_option( 'woocommerce_email_base_color', '#0B1F3B' );
		update_option( 'woocommerce_email_background_color', '#F5F1E8' );
		update_option( 'woocommerce_email_body_background_color', '#FFFFFF' );
		update_option( 'woocommerce_email_text_color', '#3E4A5E' );
		update_option( 'woocommerce_email_footer_text_color', '#5B6577' );
	}

	update_option( 'encantees_store_setup', 1 );
}
add_action( 'init', 'encantees_store_setup', 20 );

/* -------------------------------------------------------------------------
 * Which page is showing
 * ---------------------------------------------------------------------- */

/**
 * True on the cart, checkout, "pay for order" and "order received" pages.
 *
 * @return bool
 */
function encantees_is_flow_page() {
	return function_exists( 'is_cart' ) && ( is_cart() || is_checkout() );
}

/**
 * Step of the buying flow: 1 cart, 2 details and payment, 3 done.
 *
 * @return int
 */
function encantees_flow_step() {
	if ( is_cart() ) {
		return 1;
	}
	return is_wc_endpoint_url( 'order-received' ) ? 3 : 2;
}

/**
 * The order on the "order received" page, only when the link's order key matches.
 *
 * @return WC_Order|false
 */
function encantees_received_order() {
	global $wp;
	if ( empty( $wp->query_vars['order-received'] ) ) {
		return false;
	}
	$order = wc_get_order( absint( $wp->query_vars['order-received'] ) );
	$key   = isset( $_GET['key'] ) ? wc_clean( wp_unslash( $_GET['key'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only check, as WooCommerce does.
	return ( $order instanceof WC_Order && '' !== $key && hash_equals( $order->get_order_key(), $key ) ) ? $order : false;
}

/**
 * True when customers can check out without an account.
 *
 * @return bool
 */
function encantees_guest_checkout() {
	return 'yes' === get_option( 'woocommerce_enable_guest_checkout' );
}

/**
 * Plain-text amount with the store's decimals, e.g. ₹1,349.10, for button labels.
 *
 * @param float $amount Amount.
 * @return string
 */
function encantees_money_exact( $amount ) {
	return html_entity_decode( wp_strip_all_tags( wc_price( $amount ) ), ENT_QUOTES, 'UTF-8' );
}

/* -------------------------------------------------------------------------
 * Page head: breadcrumb, steps and title
 * ---------------------------------------------------------------------- */

/**
 * Head of the cart, checkout and order-received pages.
 */
function encantees_flow_head() {
	$step  = encantees_flow_step();
	$steps = array(
		1 => __( 'Cart', 'encantees' ),
		2 => __( 'Details & payment', 'encantees' ),
		3 => __( 'Done', 'encantees' ),
	);
	$title = __( 'Your cart', 'encantees' );
	$here  = __( 'Cart', 'encantees' );
	$sub   = '';

	if ( 2 === $step ) {
		$here = __( 'Checkout', 'encantees' );
		if ( is_wc_endpoint_url( 'order-pay' ) ) {
			$title = __( 'Pay for your order', 'encantees' );
		} else {
			$title = __( 'Checkout', 'encantees' );
			if ( ! is_user_logged_in() && encantees_guest_checkout() ) {
				$sub = __( 'No account needed. Add your delivery details, then pay.', 'encantees' );
			}
		}
	} elseif ( 3 === $step ) {
		$order = encantees_received_order();
		$here  = __( 'Order received', 'encantees' );
		$title = ( $order && $order->has_status( 'failed' ) ) ? __( 'Payment didn’t go through.', 'encantees' ) : __( 'Thank you.', 'encantees' );
	}
	?>
	<header class="enc-flowhead">
		<div class="enc-pagehero__issue enc-flowhead__bar">
			<nav class="enc-flowhead__trail" aria-label="<?php esc_attr_e( 'Breadcrumb', 'encantees' ); ?>">
				<a href="<?php echo esc_url( encantees_shop_url() ); ?>"><?php esc_html_e( 'Shop', 'encantees' ); ?></a>
				<span aria-hidden="true">/</span>
				<span aria-current="page"><?php echo esc_html( $here ); ?></span>
			</nav>
			<ol class="enc-steps" aria-label="<?php esc_attr_e( 'Steps to buy', 'encantees' ); ?>">
				<?php foreach ( $steps as $n => $label ) : ?>
					<?php
					$state = $n < $step ? 'is-done' : ( $n === $step ? 'is-now' : '' );
					$link  = ( 1 === $n && 2 === $step ) ? wc_get_cart_url() : '';
					$inner = '<span class="enc-steps__dot">' . ( $n < $step ? encantees_icon( 'check', 14 ) : (int) $n ) . '</span><span class="enc-steps__name">' . esc_html( $label ) . '</span>';
					?>
					<li class="enc-steps__item <?php echo esc_attr( $state ); ?>"<?php echo $n === $step ? ' aria-current="step"' : ''; ?>>
						<?php if ( $link ) : ?>
							<a href="<?php echo esc_url( $link ); ?>"><?php echo $inner; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built above from escaped parts. ?></a>
						<?php else : ?>
							<?php echo $inner; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built above from escaped parts. ?>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
		<h1 class="enc-flowhead__title"><?php echo esc_html( $title ); ?></h1>
		<?php if ( '' !== $sub ) : ?>
			<p class="enc-flowhead__sub"><?php echo esc_html( $sub ); ?></p>
		<?php endif; ?>
	</header>
	<?php
}

/* -------------------------------------------------------------------------
 * Wording on these pages
 * ---------------------------------------------------------------------- */

/**
 * A few of WooCommerce's labels, reworded for these pages only.
 *
 * @param string $translation Translated text.
 * @param string $text        Original text.
 * @return string
 */
function encantees_flow_strings( $translation, $text ) {
	switch ( $text ) {
		case 'Cart totals':
			return __( 'Order summary', 'encantees' );
		case 'Billing details':
		case 'Billing &amp; Shipping':
			return __( 'Contact and delivery', 'encantees' );
		case 'Additional information':
			return __( 'Gift message or note', 'encantees' );
		case 'Apply coupon':
			return __( 'Apply', 'encantees' );
	}
	return $translation;
}

/**
 * Error messages: "Email address is a required field." instead of "Billing Email address…",
 * since the form says "Contact and delivery". Shipping errors keep their "Shipping" prefix.
 *
 * @param string $translation Translated text.
 * @param string $text        Original text.
 * @param string $context     Context.
 * @return string
 */
function encantees_flow_strings_context( $translation, $text, $context ) {
	if ( 'checkout-validation' === $context && 'Billing %s' === $text ) {
		return '%s';
	}
	return $translation;
}

/**
 * Turns the wording on for the cart and checkout pages and for the updates they fetch.
 */
function encantees_flow_strings_on() {
	add_filter( 'gettext_woocommerce', 'encantees_flow_strings', 10, 2 );
	add_filter( 'gettext_with_context_woocommerce', 'encantees_flow_strings_context', 10, 3 );
}

/**
 * On page load: turns the wording on for the cart and checkout pages.
 */
function encantees_flow_page_setup() {
	if ( encantees_is_flow_page() ) {
		encantees_flow_strings_on();
	}
}
add_action( 'wp', 'encantees_flow_page_setup' );

foreach ( array( 'get_cart_totals', 'update_shipping_method', 'update_order_review', 'checkout' ) as $encantees_ajax ) {
	add_action( 'wc_ajax_' . $encantees_ajax, 'encantees_flow_strings_on', 1 );
}
unset( $encantees_ajax );

/**
 * Swaps WooCommerce's default cart parts for the theme's. Runs on every request, because
 * the cart totals are also fetched in the background when a coupon or delivery option changes.
 */
function encantees_flow_hooks() {
	remove_action( 'woocommerce_cart_collaterals', 'woocommerce_cross_sell_display' );
	remove_action( 'woocommerce_proceed_to_checkout', 'woocommerce_button_proceed_to_checkout', 20 );
	remove_action( 'woocommerce_cart_is_empty', 'wc_empty_cart_message', 10 );
}
add_action( 'init', 'encantees_flow_hooks' );

/* -------------------------------------------------------------------------
 * Cart
 * ---------------------------------------------------------------------- */

/**
 * Opens the two-column cart layout (after WooCommerce's notices).
 */
function encantees_cart_open() {
	echo '<div class="enc-cartpg">';
}
add_action( 'woocommerce_before_cart', 'encantees_cart_open', 99 );

/**
 * Closes the two-column cart layout.
 */
function encantees_cart_close() {
	echo '</div>';
}
add_action( 'woocommerce_after_cart', 'encantees_cart_close', 1 );

/**
 * Line above the cart items: how many items, and a way back to the shop.
 */
function encantees_cart_head() {
	$count = WC()->cart->get_cart_contents_count();
	?>
	<div class="enc-cartpg__head">
		<p class="enc-cartpg__count">
			<?php
			/* translators: %s: number of items in the cart. */
			echo esc_html( sprintf( _n( '%s item', '%s items', $count, 'encantees' ), number_format_i18n( $count ) ) );
			?>
		</p>
		<a class="enc-cartpg__more" href="<?php echo esc_url( encantees_shop_url() ); ?>"><?php echo encantees_icon( 'arrow-left', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?><span><?php esc_html_e( 'Continue shopping', 'encantees' ); ?></span></a>
	</div>
	<?php
}
add_action( 'woocommerce_before_cart_table', 'encantees_cart_head' );

/**
 * Remove button: a cross icon instead of the × character.
 *
 * @param string $html WooCommerce's link.
 * @return string
 */
function encantees_cart_remove_link( $html ) {
	return str_replace( '&times;', encantees_icon( 'close', 16 ), $html );
}
add_filter( 'woocommerce_cart_item_remove_link', 'encantees_cart_remove_link' );

/**
 * How far the cart is from free shipping, from the store's own free shipping rule
 * for the customer's delivery area. Null when no such rule applies.
 *
 * @return array|null Keys min (the threshold) and left (amount still to add).
 */
function encantees_free_shipping_gap() {
	$cart = WC()->cart;
	if ( ! $cart || $cart->is_empty() || ! $cart->needs_shipping() || ! class_exists( 'WC_Shipping_Zones' ) ) {
		return null;
	}
	$packages = $cart->get_shipping_packages();
	$package  = $packages ? reset( $packages ) : null;
	if ( ! $package ) {
		return null;
	}

	$best = null;
	$zone = WC_Shipping_Zones::get_zone_matching_package( $package );
	foreach ( $zone->get_shipping_methods( true ) as $method ) {
		if ( 'free_shipping' !== $method->id || ! in_array( $method->requires, array( 'min_amount', 'either' ), true ) ) {
			continue;
		}
		$min = (float) $method->min_amount;
		if ( $min <= 0 ) {
			continue;
		}
		// Same total WooCommerce checks for this rule.
		$total = $cart->get_displayed_subtotal();
		if ( $cart->display_prices_including_tax() ) {
			$total -= $cart->get_discount_tax();
		}
		if ( 'no' === $method->ignore_discounts ) {
			$total -= $cart->get_discount_total();
		}
		$left = max( 0, round( $min - round( $total, wc_get_price_decimals() ), wc_get_price_decimals() ) );
		if ( null === $best || $left < $best['left'] ) {
			$best = array(
				'min'  => $min,
				'left' => $left,
			);
		}
	}
	return $best;
}

/**
 * Free shipping progress at the top of the order summary.
 */
function encantees_cart_free_shipping() {
	$gap = encantees_free_shipping_gap();
	if ( ! $gap ) {
		return;
	}
	$done   = $gap['left'] <= 0;
	$pct    = $done ? 100 : max( 4, min( 100, round( ( $gap['min'] - $gap['left'] ) / $gap['min'] * 100 ) ) );
	$chosen = WC()->session ? (array) WC()->session->get( 'chosen_shipping_methods', array() ) : array();
	$free   = $chosen && 0 === strpos( (string) reset( $chosen ), 'free_shipping' );
	?>
	<div class="enc-freeship<?php echo $done ? ' is-done' : ''; ?>">
		<p class="enc-freeship__text">
			<?php echo encantees_icon( 'truck', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
			<span>
				<?php
				if ( $done && $free ) {
					esc_html_e( 'Your order ships free.', 'encantees' );
				} elseif ( $done ) {
					esc_html_e( 'You get free shipping. Choose it under Shipping below.', 'encantees' );
				} else {
					printf(
						/* translators: %s: amount still to add to the cart. */
						esc_html__( 'Add %s more for free shipping.', 'encantees' ),
						'<strong>' . esc_html( encantees_money_exact( $gap['left'] ) ) . '</strong>'
					);
				}
				?>
			</span>
		</p>
		<span class="enc-freeship__track" aria-hidden="true"><span style="width: <?php echo esc_attr( $pct ); ?>%"></span></span>
	</div>
	<?php
}
add_action( 'woocommerce_before_cart_totals', 'encantees_cart_free_shipping' );

/**
 * The duo offer: 2 or more perfumes in the cart take the duo discount off the order
 * (Customize → Encantees home page → Duo and Why Encantees → Duo discount). It shows as its own
 * line in the cart, at checkout, in the order and in the emails.
 *
 * @param WC_Cart $cart Cart.
 */
function encantees_duo_discount( $cart ) {
	if ( ( is_admin() && ! wp_doing_ajax() ) || ! $cart instanceof WC_Cart ) {
		return;
	}
	$percent = encantees_duo_percent();
	if ( $percent <= 0 || $cart->get_cart_contents_count() < 2 ) {
		return;
	}
	$base = (float) $cart->get_subtotal() - (float) $cart->get_discount_total();
	if ( $base <= 0 ) {
		return;
	}
	$amount = round( $base * $percent / 100, wc_get_price_decimals() );
	if ( $amount > 0 ) {
		/* translators: %s: discount percent. */
		$cart->add_fee( sprintf( __( 'Duo offer (%s%% off)', 'encantees' ), number_format_i18n( $percent ) ), -$amount, false );
	}
}
add_action( 'woocommerce_cart_calculate_fees', 'encantees_duo_discount' );

/**
 * With one perfume in the cart: a line saying one more unlocks the duo discount.
 */
function encantees_cart_duo_hint() {
	$percent = encantees_duo_percent();
	if ( $percent <= 0 || 1 !== (int) WC()->cart->get_cart_contents_count() ) {
		return;
	}
	?>
	<p class="enc-duohint">
		<?php echo encantees_icon( 'plus', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
		<span>
			<?php
			printf(
				/* translators: %s: discount, e.g. 5% off. */
				esc_html__( 'Add one more perfume and get %s your order.', 'encantees' ),
				'<strong>' . esc_html( sprintf( __( '%s%% off', 'encantees' ), number_format_i18n( $percent ) ) ) . '</strong>'
			);
			?>
		</span>
	</p>
	<?php
}
add_action( 'woocommerce_before_cart_totals', 'encantees_cart_duo_hint', 5 );

/**
 * Checkout button, with a line saying no account is needed.
 */
function encantees_cart_checkout_button() {
	?>
	<a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="checkout-button button alt wc-forward enc-cartpg__go" data-enc-cartgo>
		<span><?php esc_html_e( 'Checkout', 'encantees' ); ?></span><?php echo encantees_icon( 'arrow-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
	</a>
	<?php if ( ! is_user_logged_in() && encantees_guest_checkout() ) : ?>
		<p class="enc-cartpg__guest"><?php esc_html_e( 'No account or login needed.', 'encantees' ); ?></p>
	<?php endif; ?>
	<?php
}
add_action( 'woocommerce_proceed_to_checkout', 'encantees_cart_checkout_button', 20 );

/**
 * Line under the summary (secure checkout, ways to pay) and the phone checkout bar.
 */
function encantees_cart_after_totals() {
	$payments = trim( (string) encantees_mod( 'footer_payments' ) );
	if ( is_ssl() || '' !== $payments ) :
		?>
		<p class="enc-cartpg__secure">
			<?php echo encantees_icon( 'shield', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
			<span>
				<?php if ( is_ssl() ) : ?>
					<strong><?php esc_html_e( 'Secure checkout', 'encantees' ); ?></strong>
				<?php endif; ?>
				<?php echo esc_html( $payments ); ?>
			</span>
		</p>
		<?php
	endif;
	?>
	<div class="enc-cartbar" data-enc-cartbar>
		<p class="enc-cartbar__total"><span><?php esc_html_e( 'Total', 'encantees' ); ?></span><strong><?php echo wp_kses_post( WC()->cart->get_total() ); ?></strong></p>
		<a class="enc-cartbar__go" href="<?php echo esc_url( wc_get_checkout_url() ); ?>"><?php esc_html_e( 'Checkout', 'encantees' ); ?><?php echo encantees_icon( 'arrow-right', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></a>
	</div>
	<?php
}
add_action( 'woocommerce_after_cart_totals', 'encantees_cart_after_totals' );

/**
 * Delivery, payment and returns lines under the summary (same text as the product page).
 */
function encantees_cart_perks() {
	$rows  = array_slice( encantees_pipe_rows( 'product_info' ), 0, 3 );
	$icons = array( 'truck', 'card', 'return' );
	if ( ! $rows ) {
		return;
	}
	?>
	<ul class="enc-cartpg__perks">
		<?php foreach ( $rows as $n => $row ) : ?>
			<li>
				<?php echo encantees_icon( $icons[ $n ], 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
				<span><strong><?php echo esc_html( $row[0] ); ?></strong><?php if ( '' !== $row[1] ) : ?><span><?php echo esc_html( $row[1] ); ?></span><?php endif; ?></span>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php
}
add_action( 'woocommerce_cart_collaterals', 'encantees_cart_perks', 20 );

/**
 * Up to four perfumes to suggest: the cart's cross-sells first, then bestsellers.
 *
 * @param int[] $skip Product IDs to leave out.
 * @return WC_Product[]
 */
function encantees_cart_picks( $skip = array() ) {
	$picks = array();
	$ids   = WC()->cart && ! WC()->cart->is_empty() ? WC()->cart->get_cross_sells() : array();
	foreach ( array_merge( array_map( 'wc_get_product', $ids ), encantees_get_bestsellers( 8 ) ) as $product ) {
		if ( ! $product || ! $product->is_visible() || in_array( $product->get_id(), $skip, true ) || isset( $picks[ $product->get_id() ] ) ) {
			continue;
		}
		$picks[ $product->get_id() ] = $product;
		if ( count( $picks ) >= 4 ) {
			break;
		}
	}
	return array_values( $picks );
}

/**
 * Suggestions under a cart that has items.
 */
function encantees_cart_suggestions() {
	$skip = array();
	foreach ( WC()->cart->get_cart() as $item ) {
		$skip[] = (int) $item['product_id'];
	}
	$picks = encantees_cart_picks( $skip );
	if ( ! $picks ) {
		return;
	}
	?>
	<section class="enc-cartsugg" aria-labelledby="enc-cartsugg-title">
		<h2 class="enc-h2 enc-h2--sm" id="enc-cartsugg-title"><?php echo esc_html( encantees_mod( 'product_related_title' ) ); ?></h2>
		<div class="enc-pgrid enc-pgrid--related">
			<?php
			foreach ( $picks as $product ) {
				encantees_shop_card( $product, 'h3' );
			}
			?>
		</div>
	</section>
	<?php
}
add_action( 'woocommerce_after_cart', 'encantees_cart_suggestions', 20 );

/**
 * Empty cart. Keeps WooCommerce's wc-empty-cart-message class, which its cart script looks
 * for when the last item is removed without a page reload.
 */
function encantees_cart_empty() {
	$picks = encantees_cart_picks();
	?>
	<div class="enc-cartempty wc-empty-cart-message">
		<div class="enc-cartempty__box">
			<span class="enc-cartempty__icon"><?php echo encantees_icon( 'box', 30 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
			<h2 class="enc-cartempty__title"><?php esc_html_e( 'Your cart is empty.', 'encantees' ); ?></h2>
			<p class="enc-cartempty__text"><?php esc_html_e( 'Have a look around and find a scent you love.', 'encantees' ); ?></p>
			<div class="enc-cartempty__actions">
				<a class="enc-btn enc-btn--navy" href="<?php echo esc_url( encantees_shop_url() ); ?>"><?php esc_html_e( 'Browse perfumes', 'encantees' ); ?><?php echo encantees_icon( 'arrow-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></a>
				<?php if ( encantees_mod( 'show_quiz' ) ) : ?>
					<a class="enc-btn enc-btn--outline-navy" href="<?php echo esc_url( home_url( '/#scent-quiz' ) ); ?>"><?php esc_html_e( 'Take the scent quiz', 'encantees' ); ?></a>
				<?php endif; ?>
			</div>
		</div>
		<?php if ( $picks ) : ?>
			<section class="enc-cartsugg" aria-labelledby="enc-cartsugg-title">
				<h2 class="enc-h2 enc-h2--sm" id="enc-cartsugg-title"><?php esc_html_e( 'Start with these.', 'encantees' ); ?></h2>
				<div class="enc-pgrid enc-pgrid--related">
					<?php
					foreach ( $picks as $product ) {
						encantees_shop_card( $product, 'h3' );
					}
					?>
				</div>
			</section>
		<?php endif; ?>
	</div>
	<?php
}
add_action( 'woocommerce_cart_is_empty', 'encantees_cart_empty', 10 );

/* -------------------------------------------------------------------------
 * Checkout
 * ---------------------------------------------------------------------- */

/**
 * Simpler checkout form: email and phone first, no company field, clearer hints.
 *
 * @param array $fields Checkout fields.
 * @return array
 */
function encantees_checkout_fields( $fields ) {
	unset( $fields['billing']['billing_company'], $fields['shipping']['shipping_company'] );

	if ( isset( $fields['billing']['billing_email'] ) ) {
		$fields['billing']['billing_email']['priority'] = 1;
		$fields['billing']['billing_email']['class']    = array( 'form-row-first' );
	}
	if ( isset( $fields['billing']['billing_phone'] ) ) {
		$fields['billing']['billing_phone']['priority'] = 2;
		$fields['billing']['billing_phone']['class']    = array( 'form-row-last' );
	}
	if ( isset( $fields['order']['order_comments'] ) ) {
		$fields['order']['order_comments']['label']       = __( 'Message', 'encantees' );
		$fields['order']['order_comments']['placeholder'] = __( 'A gift message, or a note for the delivery. Optional.', 'encantees' );
	}
	return $fields;
}
add_filter( 'woocommerce_checkout_fields', 'encantees_checkout_fields', 20 );

/**
 * Address fields in the same order and widths everywhere (checkout, My account):
 * street, flat or landmark, then PIN code and city side by side, then state.
 * Set on the default address fields, which WooCommerce's country script also reads,
 * so the order holds when the page loads.
 *
 * @param array $fields Address fields.
 * @return array
 */
function encantees_address_fields( $fields ) {
	$layout = array(
		'first_name' => array( 10, 'form-row-first' ),
		'last_name'  => array( 20, 'form-row-last' ),
		'company'    => array( 30, 'form-row-wide' ),
		'country'    => array( 40, 'form-row-wide' ),
		'address_1'  => array( 50, 'form-row-wide' ),
		'address_2'  => array( 60, 'form-row-wide' ),
		'postcode'   => array( 70, 'form-row-first' ),
		'city'       => array( 80, 'form-row-last' ),
		'state'      => array( 90, 'form-row-wide' ),
	);
	foreach ( $layout as $key => $set ) {
		if ( ! isset( $fields[ $key ] ) ) {
			continue;
		}
		$classes = array_diff( isset( $fields[ $key ]['class'] ) ? (array) $fields[ $key ]['class'] : array(), array( 'form-row-first', 'form-row-last', 'form-row-wide' ) );
		array_unshift( $classes, $set[1] );
		$fields[ $key ]['class']    = array_values( $classes );
		$fields[ $key ]['priority'] = $set[0];
	}
	if ( isset( $fields['address_2'] ) ) {
		$fields['address_2']['placeholder'] = ( isset( $fields['address_2']['required'] ) && $fields['address_2']['required'] )
			? __( 'Flat, floor or landmark', 'encantees' )
			: __( 'Flat, floor or landmark (optional)', 'encantees' );
	}
	return $fields;
}
add_filter( 'woocommerce_default_address_fields', 'encantees_address_fields', 20 );

/**
 * WooCommerce 11 moves the phone field to the end of the form when the page loads.
 * Leaving it out of the country script keeps it next to the email, where the theme puts it.
 *
 * @param array $selectors Field selectors the country script changes.
 * @return array
 */
function encantees_locale_selectors( $selectors ) {
	unset( $selectors['phone'] );
	return $selectors;
}
add_filter( 'woocommerce_country_locale_field_selectors', 'encantees_locale_selectors', 20 );

/* -------------------------------------------------------------------------
 * PIN code: show the area and fill in city and state
 * ---------------------------------------------------------------------- */

/**
 * WooCommerce's code for an Indian state name from India Post, e.g. Kerala → KL.
 *
 * @param string $name State name.
 * @return string Code, or '' if none matches.
 */
function encantees_india_state_code( $name ) {
	$norm = function ( $text ) {
		$text = strtolower( remove_accents( html_entity_decode( (string) $text, ENT_QUOTES, 'UTF-8' ) ) );
		$text = preg_replace( '/^the\s+/', '', str_replace( '&', ' and ', $text ) );
		return preg_replace( '/[^a-z]/', '', $text );
	};
	$want    = $norm( $name );
	$aliases = array(
		'chattisgarh' => 'CT',
		'orissa'      => 'OD',
		'uttaranchal' => 'UK',
		'puducherry'  => 'PY',
	);
	if ( '' === $want ) {
		return '';
	}
	if ( isset( $aliases[ $want ] ) ) {
		return $aliases[ $want ];
	}
	$states = WC()->countries->get_states( 'IN' );
	$best   = '';
	$length = 0;
	foreach ( (array) $states as $code => $label ) {
		$have = $norm( $label );
		if ( $have === $want ) {
			return (string) $code;
		}
		if ( ( false !== strpos( $have, $want ) || false !== strpos( $want, $have ) ) && strlen( $have ) > $length ) {
			$best   = (string) $code;
			$length = strlen( $have );
		}
	}
	return $best;
}

/**
 * Area, district and state for an Indian PIN code, from India Post's directory
 * (api.postalpincode.in). Answers are kept for 30 days.
 *
 * @param string $pin Six-digit PIN code.
 * @return array|null Keys city, state, state_code and areas; an empty array for an unknown
 *                    PIN code; null when the directory can't be reached.
 */
function encantees_pincode_lookup( $pin ) {
	$key    = 'enc_pin_' . $pin;
	$cached = get_transient( $key );
	if ( is_array( $cached ) ) {
		return $cached;
	}

	$response = wp_remote_get( 'https://api.postalpincode.in/pincode/' . rawurlencode( $pin ), array( 'timeout' => 6 ) );
	if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
		return null;
	}
	$body = json_decode( wp_remote_retrieve_body( $response ), true );
	if ( ! is_array( $body ) || empty( $body[0] ) || ! is_array( $body[0] ) ) {
		return null;
	}
	$row = $body[0];
	if ( empty( $row['Status'] ) || 'Success' !== $row['Status'] || empty( $row['PostOffice'] ) || ! is_array( $row['PostOffice'] ) ) {
		$unknown = ( isset( $row['Status'] ) && 'Error' === $row['Status'] ) ? array() : null;
		if ( is_array( $unknown ) ) {
			set_transient( $key, $unknown, DAY_IN_SECONDS );
		}
		return $unknown;
	}

	$areas     = array();
	$districts = array();
	$states    = array();
	foreach ( $row['PostOffice'] as $office ) {
		if ( ! is_array( $office ) ) {
			continue;
		}
		if ( ! empty( $office['Name'] ) ) {
			$areas[] = sanitize_text_field( $office['Name'] );
		}
		if ( ! empty( $office['District'] ) ) {
			$districts[] = sanitize_text_field( $office['District'] );
		}
		if ( ! empty( $office['State'] ) ) {
			$states[] = sanitize_text_field( $office['State'] );
		}
	}
	if ( ! $districts || ! $states ) {
		return null;
	}
	// The most common district and state among the post offices.
	$districts = array_count_values( $districts );
	$states    = array_count_values( $states );
	arsort( $districts );
	arsort( $states );
	$state = (string) key( $states );

	$result = array(
		'city'       => (string) key( $districts ),
		'state'      => $state,
		'state_code' => encantees_india_state_code( $state ),
		'areas'      => array_slice( array_values( array_unique( $areas ) ), 0, 30 ),
	);
	set_transient( $key, $result, 30 * DAY_IN_SECONDS );
	return $result;
}

/**
 * Background lookup for the checkout's PIN code field (?wc-ajax=encantees_pincode&pin=673602).
 * Read-only and public, with a simple limit per visitor.
 */
function encantees_pincode_ajax() {
	$pin = isset( $_GET['pin'] ) ? preg_replace( '/\D+/', '', sanitize_text_field( wp_unslash( $_GET['pin'] ) ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- public, read-only lookup.
	if ( ! preg_match( '/^[1-9][0-9]{5}$/', (string) $pin ) ) {
		wp_send_json_error( array( 'reason' => 'format' ) );
	}

	$ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$limit = 'enc_pin_rl_' . md5( $ip );
	$count = (int) get_transient( $limit );
	if ( $count >= 40 ) {
		wp_send_json_error( array( 'reason' => 'busy' ) );
	}
	set_transient( $limit, $count + 1, 10 * MINUTE_IN_SECONDS );

	$found = encantees_pincode_lookup( $pin );
	if ( null === $found ) {
		wp_send_json_error( array( 'reason' => 'unavailable' ) );
	}
	if ( ! $found ) {
		wp_send_json_error( array( 'reason' => 'unknown' ) );
	}
	wp_send_json_success( $found );
}
add_action( 'wc_ajax_encantees_pincode', 'encantees_pincode_ajax' );

/**
 * Words the PIN code helper on the checkout page shows.
 *
 * @return array
 */
function encantees_pincode_strings() {
	return array(
		'finding' => __( 'Finding your area…', 'encantees' ),
		'unknown' => __( 'We couldn’t find this PIN code. Please check it.', 'encantees' ),
		/* translators: %s: post office areas, e.g. Alli, Karasseri. */
		'areas'   => __( 'Areas: %s', 'encantees' ),
		/* translators: %s: number of further areas. */
		'more'    => __( '+%s more', 'encantees' ),
	);
}

/**
 * Opens the details column.
 */
function encantees_checkout_main_open() {
	echo '<div class="enc-co__main">';
}
add_action( 'woocommerce_checkout_before_customer_details', 'encantees_checkout_main_open', 1 );

/**
 * Closes the details column.
 */
function encantees_checkout_main_close() {
	echo '</div>';
}
add_action( 'woocommerce_checkout_after_customer_details', 'encantees_checkout_main_close', 99 );

/**
 * Opens the order and payment card.
 */
function encantees_checkout_side_open() {
	echo '<div class="enc-co__side"><div class="enc-co__card">';
}
add_action( 'woocommerce_checkout_before_order_review_heading', 'encantees_checkout_side_open', 1 );

/**
 * Closes the order and payment card, with the secure-checkout line under it.
 */
function encantees_checkout_side_close() {
	$payments = trim( (string) encantees_mod( 'footer_payments' ) );
	echo '</div>';
	if ( is_ssl() || '' !== $payments ) :
		?>
		<p class="enc-co__secure">
			<?php echo encantees_icon( 'shield', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
			<span>
				<?php if ( is_ssl() ) : ?>
					<strong><?php esc_html_e( 'Secure checkout', 'encantees' ); ?></strong>
				<?php endif; ?>
				<?php echo esc_html( $payments ); ?>
			</span>
		</p>
		<?php
	endif;
	echo '</div>';
}
add_action( 'woocommerce_checkout_after_order_review', 'encantees_checkout_side_close', 99 );

/**
 * Marks the item rows of the order summary, so the filters below only change those.
 */
function encantees_review_rows_start() {
	$GLOBALS['encantees_in_review'] = true;
}
add_action( 'woocommerce_review_order_before_cart_contents', 'encantees_review_rows_start' );

/**
 * End of the item rows.
 */
function encantees_review_rows_end() {
	$GLOBALS['encantees_in_review'] = false;
}
add_action( 'woocommerce_review_order_after_cart_contents', 'encantees_review_rows_end' );

/**
 * Order summary items: a picture with the quantity on it, then the name.
 *
 * @param string $name      Item name.
 * @param array  $cart_item Cart item.
 * @return string
 */
function encantees_review_item_name( $name, $cart_item ) {
	if ( empty( $GLOBALS['encantees_in_review'] ) || empty( $cart_item['data'] ) ) {
		return $name;
	}
	$qty = (int) $cart_item['quantity'];
	return '<span class="enc-co__item"><span class="enc-co__thumb">' . $cart_item['data']->get_image( 'woocommerce_gallery_thumbnail' )
		. '<span class="enc-co__qty" aria-hidden="true">' . esc_html( number_format_i18n( $qty ) ) . '</span></span>'
		/* translators: %s: quantity. */
		. '<span class="enc-co__name">' . $name . '<span class="screen-reader-text"> ' . esc_html( sprintf( __( 'Quantity: %s', 'encantees' ), number_format_i18n( $qty ) ) ) . '</span></span></span>';
}
add_filter( 'woocommerce_cart_item_name', 'encantees_review_item_name', 20, 2 );

/**
 * Hides WooCommerce's "× 2" in the order summary (the quantity is on the picture).
 *
 * @param string $html Quantity markup.
 * @return string
 */
function encantees_review_item_qty( $html ) {
	return empty( $GLOBALS['encantees_in_review'] ) ? $html : '';
}
add_filter( 'woocommerce_checkout_cart_item_quantity', 'encantees_review_item_qty', 20 );

/**
 * "Place order · ₹2,298": the button shows what the customer will pay.
 *
 * @param string $text Button text.
 * @return string
 */
function encantees_order_button_text( $text ) {
	if ( ! WC()->cart || WC()->cart->is_empty() ) {
		return $text;
	}
	$total = (float) WC()->cart->get_total( 'edit' );
	/* translators: %s: order total. */
	return $total > 0 ? sprintf( __( 'Place order · %s', 'encantees' ), encantees_money_exact( $total ) ) : __( 'Place order', 'encantees' );
}
add_filter( 'woocommerce_order_button_text', 'encantees_order_button_text' );

/* -------------------------------------------------------------------------
 * Order received
 * ---------------------------------------------------------------------- */

/**
 * True when WooCommerce has emailed (or will email) the customer about this order.
 *
 * @param WC_Order $order Order.
 * @return bool
 */
function encantees_customer_was_emailed( $order ) {
	$map = array(
		'processing' => 'WC_Email_Customer_Processing_Order',
		'on-hold'    => 'WC_Email_Customer_On_Hold_Order',
		'completed'  => 'WC_Email_Customer_Completed_Order',
	);
	$status = $order->get_status();
	if ( ! isset( $map[ $status ] ) || ! $order->get_billing_email() ) {
		return false;
	}
	$emails = WC()->mailer()->get_emails();
	return isset( $emails[ $map[ $status ] ] ) && $emails[ $map[ $status ] ]->is_enabled();
}

/**
 * Opening line of the order-received page.
 *
 * @param string        $text  WooCommerce's text.
 * @param WC_Order|bool $order Order.
 * @return string
 */
function encantees_thankyou_text( $text, $order ) {
	if ( ! $order instanceof WC_Order ) {
		return $text;
	}
	$name = trim( $order->get_billing_first_name() );
	/* translators: %s: customer's first name. */
	$lead = '' !== $name ? sprintf( __( '%s, your order is placed.', 'encantees' ), $name ) : __( 'Your order is placed.', 'encantees' );
	$out  = '<strong class="enc-done__lead">' . esc_html( $lead ) . '</strong>';
	if ( encantees_customer_was_emailed( $order ) ) {
		$out .= ' <span class="enc-done__mail">' . sprintf(
			/* translators: %s: email address. */
			esc_html__( 'A confirmation email is on its way to %s.', 'encantees' ),
			'<b>' . esc_html( $order->get_billing_email() ) . '</b>'
		) . '</span>';
	}
	return $out;
}
add_filter( 'woocommerce_thankyou_order_received_text', 'encantees_thankyou_text', 10, 2 );

/**
 * Opens the main column of the order-received page, with a tick for a placed order.
 *
 * @param int $order_id Order ID.
 */
function encantees_thankyou_open( $order_id ) {
	$order = wc_get_order( $order_id );
	echo '<div class="enc-done__main">';
	if ( $order && ! $order->has_status( 'failed' ) ) {
		echo '<span class="enc-done__tick">' . encantees_icon( 'check', 30 ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG.
	}
}
add_action( 'woocommerce_before_thankyou', 'encantees_thankyou_open', 1 );

/**
 * Next steps at the end of the main column.
 *
 * @param int $order_id Order ID.
 */
function encantees_thankyou_next( $order_id ) {
	$order = wc_get_order( $order_id );
	$wa    = $order ? encantees_whatsapp_url(
		/* translators: %s: order number. */
		sprintf( __( 'Hi! I have a question about my order #%s.', 'encantees' ), $order->get_order_number() )
	) : '';
	?>
	<div class="enc-done__next">
		<a class="enc-btn enc-btn--navy" href="<?php echo esc_url( encantees_shop_url() ); ?>"><?php esc_html_e( 'Continue shopping', 'encantees' ); ?><?php echo encantees_icon( 'arrow-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></a>
		<?php if ( $wa ) : ?>
			<a class="enc-done__ask" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener"><?php echo encantees_icon( 'chat', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?><span><?php esc_html_e( 'Questions about your order? Message us on WhatsApp', 'encantees' ); ?></span></a>
		<?php endif; ?>
	</div>
	<?php
}
add_action( 'woocommerce_thankyou', 'encantees_thankyou_next', 4 );

/**
 * Closes the main column and opens the side column (order details and addresses).
 */
function encantees_thankyou_side_open() {
	echo '</div><div class="enc-done__side">';
}
add_action( 'woocommerce_thankyou', 'encantees_thankyou_side_open', 5 );

/**
 * Closes the side column.
 */
function encantees_thankyou_side_close() {
	echo '</div>';
}
add_action( 'woocommerce_thankyou', 'encantees_thankyou_side_close', 20 );
