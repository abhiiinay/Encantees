<?php
/**
 * Neat order numbers: ENC-1001, ENC-1002… in place of WordPress's internal IDs
 * (which are shared with pages, products and images, so they start high and skip).
 *
 * The ID stays the same behind the scenes. Customers and the shop see the number:
 * emails, the thank-you page, My account, WooCommerce's order list and order screen,
 * the Orders page and WhatsApp messages. Prefix and next number: Orders page, right-hand box.
 *
 * @package Encantees
 */

defined( 'ABSPATH' ) || exit;

/**
 * Text before the number, e.g. ENC-.
 *
 * @return string
 */
function encantees_order_prefix() {
	return (string) get_option( 'encantees_order_prefix', 'ENC-' );
}

/**
 * First number for a shop that has no numbered orders yet.
 *
 * @return int
 */
function encantees_order_start() {
	return max( 1, (int) apply_filters( 'encantees_order_number_start', 1001 ) );
}

/**
 * The next number, read from the database itself (not from a cache).
 *
 * @return int|null Null if the counter doesn't exist yet.
 */
function encantees_order_next_raw() {
	global $wpdb;
	$value = $wpdb->get_var( $wpdb->prepare( "SELECT option_value FROM {$wpdb->options} WHERE option_name = %s", 'encantees_order_next' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery -- must bypass the cache.
	return null === $value ? null : (int) $value;
}

/**
 * The highest number any order has.
 *
 * @return int
 */
function encantees_order_highest() {
	global $wpdb;
	$tables = array( $wpdb->postmeta );
	if ( class_exists( '\Automattic\WooCommerce\Internal\DataStores\Orders\OrdersTableDataStore' ) && is_callable( array( '\Automattic\WooCommerce\Internal\DataStores\Orders\OrdersTableDataStore', 'get_meta_table_name' ) ) ) {
		$tables[] = \Automattic\WooCommerce\Internal\DataStores\Orders\OrdersTableDataStore::get_meta_table_name();
	}
	$highest = 0;
	foreach ( $tables as $table ) {
		$suppress = $wpdb->suppress_errors( true );
		$value    = $wpdb->get_var( $wpdb->prepare( "SELECT MAX(meta_value + 0) FROM {$table} WHERE meta_key = %s", '_enc_order_seq' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery,WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- table name from WordPress/WooCommerce.
		$wpdb->suppress_errors( $suppress );
		$highest = max( $highest, (int) $value );
	}
	return $highest;
}

/**
 * Takes the next number and moves the counter on by one. Safe when two orders arrive at
 * the same moment: the counter only moves if nobody else moved it first.
 *
 * @return int
 */
function encantees_order_take_number() {
	global $wpdb;
	if ( null === encantees_order_next_raw() ) {
		add_option( 'encantees_order_next', (string) max( encantees_order_start(), encantees_order_highest() + 1 ), '', false );
	}
	for ( $try = 0; $try < 25; $try++ ) {
		$number = (int) encantees_order_next_raw();
		$moved  = $wpdb->query( // phpcs:ignore WordPress.DB.DirectDatabaseQuery -- atomic compare-and-swap.
			$wpdb->prepare(
				"UPDATE {$wpdb->options} SET option_value = %s WHERE option_name = %s AND option_value = %s",
				(string) ( $number + 1 ),
				'encantees_order_next',
				(string) $number
			)
		);
		if ( 1 === (int) $moved ) {
			wp_cache_delete( 'encantees_order_next', 'options' );
			return $number;
		}
		usleep( 20000 );
	}
	// Very unlikely: fall back to a plain update.
	$number = (int) encantees_order_next_raw();
	update_option( 'encantees_order_next', (string) ( $number + 1 ), false );
	return $number;
}

/**
 * Gives an order its number, once. Drafts wait until they become real orders.
 *
 * @param WC_Order|false $order Order.
 */
function encantees_order_assign_number( $order ) {
	if ( ! $order instanceof WC_Order || $order instanceof WC_Order_Refund || 'shop_order' !== $order->get_type() ) {
		return;
	}
	if ( '' !== (string) $order->get_meta( '_enc_order_number' ) || in_array( $order->get_status(), array( 'auto-draft', 'checkout-draft', 'draft', 'trash' ), true ) ) {
		return;
	}
	$number = encantees_order_take_number();
	$order->update_meta_data( '_enc_order_seq', $number );
	$order->update_meta_data( '_enc_order_number', encantees_order_prefix() . $number );
	$order->save_meta_data();
}

/**
 * New and updated orders: number them if they have no number yet.
 *
 * @param int           $order_id Order ID.
 * @param WC_Order|null $order    Order.
 */
function encantees_order_number_on_save( $order_id, $order = null ) {
	encantees_order_assign_number( $order instanceof WC_Order ? $order : wc_get_order( $order_id ) );
}
add_action( 'woocommerce_new_order', 'encantees_order_number_on_save', 20, 2 );
add_action( 'woocommerce_update_order', 'encantees_order_number_on_save', 20, 2 );

/**
 * Shows the neat number wherever WooCommerce shows an order number.
 *
 * @param string   $number Order number (the ID).
 * @param WC_Order $order  Order.
 * @return string
 */
function encantees_order_number_display( $number, $order ) {
	$neat = is_object( $order ) && is_callable( array( $order, 'get_meta' ) ) ? (string) $order->get_meta( '_enc_order_number' ) : '';
	return '' !== $neat ? $neat : $number;
}
add_filter( 'woocommerce_order_number', 'encantees_order_number_display', 10, 2 );

/**
 * WooCommerce's order search finds orders by the neat number too.
 *
 * @param array $keys Meta keys searched.
 * @return array
 */
function encantees_order_number_search( $keys ) {
	$keys   = (array) $keys;
	$keys[] = '_enc_order_number';
	return array_unique( $keys );
}
add_filter( 'woocommerce_shop_order_search_fields', 'encantees_order_number_search' );
add_filter( 'woocommerce_order_table_search_query_meta_keys', 'encantees_order_number_search' );

/**
 * Order ID for a neat number, e.g. ENC-1001 (or 1001) → 47.
 *
 * @param string $typed What the customer typed.
 * @return int 0 if none.
 */
function encantees_order_id_from_number( $typed ) {
	$typed = trim( (string) $typed, " \t#" );
	if ( '' === $typed ) {
		return 0;
	}
	$candidates = array( $typed );
	if ( ctype_digit( $typed ) ) {
		$candidates[] = encantees_order_prefix() . $typed;
	}
	foreach ( $candidates as $candidate ) {
		$ids = wc_get_orders(
			array(
				'type'       => 'shop_order',
				'limit'      => 1,
				'return'     => 'ids',
				'meta_query' => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- small lookup.
					array(
						'key'   => '_enc_order_number',
						'value' => $candidate,
					),
				),
			)
		);
		if ( $ids ) {
			return (int) reset( $ids );
		}
	}
	return 0;
}

/**
 * WooCommerce's "track your order" form accepts the neat number.
 *
 * @param string|int $order_id What the customer typed.
 * @return string|int
 */
function encantees_order_tracking_id( $order_id ) {
	$found = encantees_order_id_from_number( $order_id );
	return $found ? $found : $order_id;
}
add_filter( 'woocommerce_shortcode_order_tracking_order_id', 'encantees_order_tracking_id' );

/**
 * Once, after this version is installed: numbers the orders the shop already has,
 * oldest first (ENC-1001, ENC-1002…), so old and new orders follow on.
 */
function encantees_order_numbers_setup() {
	if ( get_option( 'encantees_order_numbers_ready' ) || ! function_exists( 'wc_get_orders' ) ) {
		return;
	}
	update_option( 'encantees_order_numbers_ready', 1 );
	$ids = wc_get_orders(
		array(
			'type'    => 'shop_order',
			'status'  => array_keys( wc_get_order_statuses() ),
			'limit'   => -1,
			'orderby' => 'date',
			'order'   => 'ASC',
			'return'  => 'ids',
		)
	);
	foreach ( $ids as $id ) {
		encantees_order_assign_number( wc_get_order( $id ) );
	}
}
add_action( 'init', 'encantees_order_numbers_setup', 30 );
