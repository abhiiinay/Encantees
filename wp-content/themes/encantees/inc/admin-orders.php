<?php
/**
 * "Orders" in the admin menu, right below "Deal of the day": each order with the customer,
 * what they bought, how they paid and where it goes, plus the order email settings.
 * Full editing, refunds and printing stay in WooCommerce → Orders.
 *
 * @package Encantees
 */

defined( 'ABSPATH' ) || exit;

/**
 * Who can see the Orders page (shop managers and administrators).
 *
 * @return string
 */
function encantees_orders_capability() {
	return 'edit_shop_orders';
}

/**
 * Tabs on the Orders page and the order statuses each one shows.
 *
 * @return array[] Key => array( label, statuses ).
 */
function encantees_order_tabs() {
	return array(
		'new'       => array( __( 'To pack', 'encantees' ), array( 'processing' ) ),
		'waiting'   => array( __( 'Waiting for payment', 'encantees' ), array( 'on-hold', 'pending' ) ),
		'completed' => array( __( 'Completed', 'encantees' ), array( 'completed' ) ),
		'cancelled' => array( __( 'Cancelled', 'encantees' ), array( 'cancelled', 'refunded', 'failed' ) ),
		'all'       => array( __( 'All', 'encantees' ), array( 'processing', 'on-hold', 'pending', 'completed', 'cancelled', 'refunded', 'failed' ) ),
	);
}

/**
 * Number of orders in some statuses.
 *
 * @param string[] $statuses Statuses without the wc- prefix.
 * @return int
 */
function encantees_orders_count( $statuses ) {
	$total = 0;
	foreach ( $statuses as $status ) {
		$total += (int) wc_orders_count( $status );
	}
	return $total;
}

/**
 * WooCommerce's own orders screen (it moved in newer versions).
 *
 * @return string
 */
function encantees_wc_orders_url() {
	if ( class_exists( '\Automattic\WooCommerce\Utilities\OrderUtil' ) && \Automattic\WooCommerce\Utilities\OrderUtil::custom_orders_table_usage_is_enabled() ) {
		return admin_url( 'admin.php?page=wc-orders' );
	}
	return admin_url( 'edit.php?post_type=shop_order' );
}

/**
 * Address of the Orders page.
 *
 * @param array $args Extra query arguments.
 * @return string
 */
function encantees_orders_url( $args = array() ) {
	return add_query_arg( $args, admin_url( 'admin.php?page=encantees-orders' ) );
}

/**
 * Adds "Orders" below "Deal of the day", with a bubble for orders waiting to be packed.
 */
function encantees_orders_menu() {
	$cap   = encantees_orders_capability();
	$label = __( 'Orders', 'encantees' );
	$new   = current_user_can( $cap ) ? encantees_orders_count( array( 'processing' ) ) : 0;
	$title = $label;
	if ( $new > 0 ) {
		$title .= ' <span class="awaiting-mod count-' . absint( $new ) . '"><span class="pending-count">' . esc_html( number_format_i18n( $new ) ) . '</span></span>';
	}
	add_menu_page( $label, $title, $cap, 'encantees-orders', 'encantees_orders_page', 'dashicons-cart', 25.72 ); // Right after Deal of the day (25.71).
}
add_action( 'admin_menu', 'encantees_orders_menu' );

/**
 * Where to go back to after a button on the Orders page.
 *
 * @return string
 */
function encantees_orders_back() {
	$back = isset( $_POST['back'] ) ? esc_url_raw( wp_unslash( $_POST['back'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- each handler checks its nonce first.
	return wp_validate_redirect( $back, encantees_orders_url() );
}

/**
 * "Mark completed": the order is packed and sent. WooCommerce then emails the customer.
 */
function encantees_order_done() {
	$id = isset( $_POST['order'] ) ? absint( $_POST['order'] ) : 0;
	check_admin_referer( 'encantees_order_done_' . $id );
	if ( ! current_user_can( encantees_orders_capability() ) ) {
		wp_die( esc_html__( 'Sorry, you are not allowed to change orders.', 'encantees' ), 403 );
	}
	$order = wc_get_order( $id );
	$back  = encantees_orders_back();
	if ( $order && $order->has_status( array( 'processing', 'on-hold' ) ) ) {
		$order->update_status( 'completed', __( 'Marked as completed on the Orders page.', 'encantees' ), true );
		$back = add_query_arg( 'enc_done', $order->get_order_number(), $back );
	}
	wp_safe_redirect( $back );
	exit;
}
add_action( 'admin_post_encantees_order_done', 'encantees_order_done' );

/**
 * Who may delete orders: shop managers and administrators.
 *
 * @return bool
 */
function encantees_can_delete_orders() {
	return current_user_can( 'delete_shop_orders' );
}

/**
 * Brings an order back from the bin, to the status it had before.
 *
 * @param WC_Order $order Order in the bin.
 * @return bool
 */
function encantees_order_untrash( $order ) {
	if ( method_exists( $order, 'untrash' ) ) {
		return (bool) $order->untrash();
	}
	$store = WC_Data_Store::load( 'order' );
	if ( method_exists( $store->get_current_class_name(), 'untrash_order' ) ) {
		return (bool) $store->untrash_order( $order );
	}
	return (bool) wp_untrash_post( $order->get_id() );
}

/**
 * "Delete" on the Orders page. An order goes to the bin first (with an Undo); from the bin it can be
 * restored or deleted for good. Stock levels and the order numbers are left as they are.
 */
function encantees_order_bin() {
	$id = isset( $_POST['order'] ) ? absint( $_POST['order'] ) : 0;
	check_admin_referer( 'encantees_order_bin_' . $id );
	if ( ! encantees_can_delete_orders() ) {
		wp_die( esc_html__( 'Sorry, you are not allowed to delete orders.', 'encantees' ), 403 );
	}
	$do    = isset( $_POST['do'] ) ? sanitize_key( wp_unslash( $_POST['do'] ) ) : '';
	$order = wc_get_order( $id );
	$back  = encantees_orders_back();
	if ( $order && 'shop_order' === $order->get_type() ) {
		$number = $order->get_order_number();
		$binned = $order->has_status( 'trash' );
		if ( 'trash' === $do && ! $binned ) {
			$order->delete( false );
			// A site set up without a bin (EMPTY_TRASH_DAYS at 0) deletes the order at once.
			$back = wc_get_order( $id )
				? add_query_arg(
					array(
						'enc_binned' => $number,
						'enc_undo'   => $id,
					),
					$back
				)
				: add_query_arg( 'enc_deleted', $number, $back );
		} elseif ( 'restore' === $do && $binned ) {
			if ( encantees_order_untrash( $order ) ) {
				$back = add_query_arg( 'enc_restored', $number, $back );
			}
		} elseif ( 'delete' === $do && $binned ) {
			$order->delete( true );
			$back = add_query_arg( 'enc_deleted', $number, $back );
		}
	}
	wp_safe_redirect( $back );
	exit;
}
add_action( 'admin_post_encantees_order_bin', 'encantees_order_bin' );

/**
 * A button that sends an order to the bin, back from it, or deletes it for good.
 * With a question, the button opens a small box under it that asks first (Cancel or confirm).
 *
 * @param WC_Order $order Order.
 * @param string   $do    trash, restore or delete.
 * @param string   $back  Where to come back to.
 * @param string   $label Button text.
 * @param string   $class Button classes.
 * @param array    $ask   Optional: title, text and yes (the confirm button's text).
 */
function encantees_order_bin_button( $order, $do, $back, $label, $class, $ask = array() ) {
	$form = static function ( $button_class, $button_label ) use ( $order, $do, $back ) {
		?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="encantees_order_bin">
			<input type="hidden" name="do" value="<?php echo esc_attr( $do ); ?>">
			<input type="hidden" name="order" value="<?php echo esc_attr( $order->get_id() ); ?>">
			<input type="hidden" name="back" value="<?php echo esc_url( $back ); ?>">
			<?php wp_nonce_field( 'encantees_order_bin_' . $order->get_id() ); ?>
			<button type="submit" class="<?php echo esc_attr( $button_class ); ?>"><?php echo esc_html( $button_label ); ?></button>
		</form>
		<?php
	};
	if ( ! $ask ) {
		$form( $class, $label );
		return;
	}
	$box = 'enc-drop-' . $do . '-' . $order->get_id();
	?>
	<details class="enc-drop">
		<summary class="<?php echo esc_attr( $class ); ?>" aria-controls="<?php echo esc_attr( $box ); ?>"><?php echo esc_html( $label ); ?></summary>
		<div class="enc-drop__box" id="<?php echo esc_attr( $box ); ?>" role="group" aria-labelledby="<?php echo esc_attr( $box ); ?>-title">
			<div class="enc-drop__head">
				<span class="enc-drop__icon" aria-hidden="true">
					<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M8 6V4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/></svg>
				</span>
				<div class="enc-drop__copy">
					<p class="enc-drop__title" id="<?php echo esc_attr( $box ); ?>-title"><?php echo esc_html( $ask['title'] ); ?></p>
					<?php if ( ! empty( $ask['text'] ) ) : ?>
						<p class="enc-drop__text"><?php echo esc_html( $ask['text'] ); ?></p>
					<?php endif; ?>
				</div>
			</div>
			<div class="enc-drop__actions">
				<button type="button" class="button enc-drop__cancel" data-enc-drop-cancel><?php esc_html_e( 'Cancel', 'encantees' ); ?></button>
				<?php $form( 'button enc-drop__yes', $ask['yes'] ); ?>
			</div>
		</div>
	</details>
	<?php
}

/**
 * Saves the order email and checkout settings.
 */
function encantees_order_settings_save() {
	check_admin_referer( 'encantees_order_settings' );
	if ( ! current_user_can( 'manage_woocommerce' ) ) {
		wp_die( esc_html__( 'Sorry, you are not allowed to change these settings.', 'encantees' ), 403 );
	}

	// New-order emails: who gets them. Left empty, WooCommerce uses the site's admin email.
	$raw    = isset( $_POST['recipients'] ) ? sanitize_text_field( wp_unslash( $_POST['recipients'] ) ) : '';
	$emails = array();
	$bad    = false;
	foreach ( array_filter( array_map( 'trim', explode( ',', $raw ) ) ) as $email ) {
		if ( is_email( $email ) ) {
			$emails[] = sanitize_email( $email );
		} else {
			$bad = true;
		}
	}
	$settings              = (array) get_option( 'woocommerce_new_order_settings', array() );
	$settings['enabled']   = 'yes';
	$settings['recipient'] = implode( ', ', array_unique( $emails ) );
	update_option( 'woocommerce_new_order_settings', $settings );

	// Order confirmation emails to customers (paid / cash on delivery, and bank transfer).
	$customer = empty( $_POST['customer_mail'] ) ? 'no' : 'yes';
	foreach ( array( 'customer_processing_order', 'customer_on_hold_order' ) as $email_id ) {
		$option             = 'woocommerce_' . $email_id . '_settings';
		$settings           = (array) get_option( $option, array() );
		$settings['enabled'] = $customer;
		update_option( $option, $settings );
	}

	// Buying without an account. When it's off, customers can create one at checkout.
	$guest = ! empty( $_POST['guest'] );
	update_option( 'woocommerce_enable_guest_checkout', $guest ? 'yes' : 'no' );
	update_option( 'woocommerce_enable_checkout_login_reminder', $guest ? 'no' : 'yes' );
	update_option( 'woocommerce_enable_signup_and_login_from_checkout', $guest ? 'no' : 'yes' );

	// Phone number at checkout: required, or back to optional (a hidden field stays hidden).
	$phone_now = (string) get_option( 'woocommerce_checkout_phone_field', '' );
	if ( ! empty( $_POST['phone_required'] ) ) {
		update_option( 'woocommerce_checkout_phone_field', 'required' );
	} elseif ( 'hidden' !== $phone_now ) {
		update_option( 'woocommerce_checkout_phone_field', 'optional' );
	}

	// Order numbers: prefix and next number (never below a number an order already has).
	$low = false;
	if ( isset( $_POST['order_prefix'] ) && function_exists( 'encantees_order_prefix' ) ) {
		$prefix = substr( preg_replace( '/[^A-Za-z0-9#\/_-]/', '', sanitize_text_field( wp_unslash( $_POST['order_prefix'] ) ) ), 0, 10 );
		update_option( 'encantees_order_prefix', $prefix );
	}
	if ( isset( $_POST['order_next'] ) && function_exists( 'encantees_order_highest' ) ) {
		$next  = max( 1, absint( $_POST['order_next'] ) );
		$floor = encantees_order_highest() + 1;
		if ( $next < $floor ) {
			$next = $floor;
			$low  = true;
		}
		update_option( 'encantees_order_next', (string) $next, false );
		wp_cache_delete( 'encantees_order_next', 'options' );
	}

	$flag = $bad ? 'bad' : ( $low ? 'low' : '1' );
	wp_safe_redirect( add_query_arg( 'enc_saved', $flag, encantees_orders_back() ) . '#enc-order-emails' );
	exit;
}
add_action( 'admin_post_encantees_order_settings', 'encantees_order_settings_save' );

/**
 * Sends a test email to the new-order address(es), in WooCommerce's email design.
 */
function encantees_order_test_email() {
	check_admin_referer( 'encantees_order_test' );
	if ( ! current_user_can( 'manage_woocommerce' ) ) {
		wp_die( esc_html__( 'Sorry, you are not allowed to send test emails.', 'encantees' ), 403 );
	}
	$mailer = WC()->mailer();
	$to     = encantees_new_order_recipient();
	$site   = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
	$body   = '<p>' . esc_html__( 'This is a test from your website. If you can read it, new-order emails reach this inbox.', 'encantees' ) . '</p>'
		. '<p>' . esc_html__( 'Every new order arrives like this, with the customer’s details, what they bought and the total.', 'encantees' ) . '</p>';
	/* translators: %s: site name. */
	$sent = $to && $mailer->send( $to, sprintf( __( '[%s] Test order email', 'encantees' ), $site ), $mailer->wrap_message( __( 'Your order emails work', 'encantees' ), $body ) );
	wp_safe_redirect( add_query_arg( 'enc_test', $sent ? '1' : '0', encantees_orders_back() ) . '#enc-order-emails' );
	exit;
}
add_action( 'admin_post_encantees_order_test', 'encantees_order_test_email' );

/* -------------------------------------------------------------------------
 * Email check: the last emails the site tried to send, and whether they left
 * ---------------------------------------------------------------------- */

/**
 * Adds one line to the email check (the last 12 emails are kept).
 *
 * @param string|string[] $to      Recipients.
 * @param string          $subject Subject.
 * @param bool            $ok      True if the server accepted it.
 * @param string          $error   Error message when it failed.
 */
function encantees_mail_log_add( $to, $subject, $ok, $error = '' ) {
	$log = get_option( 'encantees_mail_log', array() );
	$log = is_array( $log ) ? $log : array();
	array_unshift(
		$log,
		array(
			't'  => time(),
			'to' => mb_substr( is_array( $to ) ? implode( ', ', $to ) : (string) $to, 0, 200 ),
			's'  => mb_substr( wp_strip_all_tags( (string) $subject ), 0, 200 ),
			'ok' => (bool) $ok,
			'e'  => mb_substr( wp_strip_all_tags( (string) $error ), 0, 300 ),
		)
	);
	update_option( 'encantees_mail_log', array_slice( $log, 0, 12 ), false );
}

/**
 * An email left the website.
 *
 * @param array $mail Email data.
 */
function encantees_mail_log_ok( $mail ) {
	encantees_mail_log_add( isset( $mail['to'] ) ? $mail['to'] : '', isset( $mail['subject'] ) ? $mail['subject'] : '', true );
}
add_action( 'wp_mail_succeeded', 'encantees_mail_log_ok' );

/**
 * An email could not be sent.
 *
 * @param WP_Error $error Error, with the email data.
 */
function encantees_mail_log_failed( $error ) {
	$data = is_wp_error( $error ) ? (array) $error->get_error_data() : array();
	encantees_mail_log_add(
		isset( $data['to'] ) ? $data['to'] : '',
		isset( $data['subject'] ) ? $data['subject'] : '',
		false,
		is_wp_error( $error ) ? $error->get_error_message() : ''
	);
}
add_action( 'wp_mail_failed', 'encantees_mail_log_failed' );

/**
 * Name of an active plugin that sends email through a proper mail service, or ''.
 *
 * @return string
 */
function encantees_mail_plugin() {
	$active = (array) get_option( 'active_plugins', array() );
	if ( is_multisite() ) {
		$active = array_merge( $active, array_keys( (array) get_site_option( 'active_sitewide_plugins', array() ) ) );
	}
	foreach ( $active as $file ) {
		if ( preg_match( '/smtp|mailgun|sendgrid|sendinblue|brevo|postmark|mailjet|sparkpost|zeptomail|amazon-ses|wp-ses/i', $file ) ) {
			if ( function_exists( 'get_plugins' ) ) {
				$all = get_plugins();
				if ( ! empty( $all[ $file ]['Name'] ) ) {
					return $all[ $file ]['Name'];
				}
			}
			return ucwords( str_replace( array( '-', '_' ), ' ', dirname( $file ) ) );
		}
	}
	return '';
}

/**
 * The address WooCommerce sends from, and whether it matches the website's domain.
 *
 * @return array Keys from (address) and matches (bool).
 */
function encantees_mail_from() {
	$from   = sanitize_email( (string) get_option( 'woocommerce_email_from_address', get_option( 'admin_email' ) ) );
	$domain = strtolower( (string) substr( (string) strrchr( $from, '@' ), 1 ) );
	$site   = strtolower( preg_replace( '/^www\./', '', (string) wp_parse_url( home_url(), PHP_URL_HOST ) ) );
	$match  = '' === $domain || '' === $site || $domain === $site || substr( $site, -strlen( '.' . $domain ) ) === '.' . $domain;
	return array(
		'from'    => $from,
		'site'    => $site,
		'matches' => $match,
	);
}

/**
 * Order emails show the Encantess logo at the top, unless a header image is chosen in
 * WooCommerce → Settings → Emails. The address follows the site, so it keeps working
 * after the site moves to its real domain.
 *
 * @param mixed $value Saved header image address.
 * @return mixed
 */
function encantees_email_logo( $value ) {
	return '' === trim( (string) $value ) ? ENCANTEES_URI . '/assets/img/logo-email.png' : $value;
}
add_filter( 'option_woocommerce_email_header_image', 'encantees_email_logo' );
add_filter( 'default_option_woocommerce_email_header_image', 'encantees_email_logo' );

/**
 * True when emails use the theme's logo (no header image chosen in WooCommerce).
 *
 * @return bool
 */
function encantees_email_uses_theme_logo() {
	remove_filter( 'option_woocommerce_email_header_image', 'encantees_email_logo' );
	remove_filter( 'default_option_woocommerce_email_header_image', 'encantees_email_logo' );
	$own = trim( (string) get_option( 'woocommerce_email_header_image', '' ) );
	add_filter( 'option_woocommerce_email_header_image', 'encantees_email_logo' );
	add_filter( 'default_option_woocommerce_email_header_image', 'encantees_email_logo' );
	return '' === $own;
}

/**
 * The logo is wide, so it gets 240px in emails instead of WooCommerce's 120px.
 *
 * @param mixed $value Saved width.
 * @return mixed
 */
function encantees_email_logo_width( $value ) {
	return ( in_array( trim( (string) $value ), array( '', '120' ), true ) && encantees_email_uses_theme_logo() ) ? '240' : $value;
}
add_filter( 'option_woocommerce_email_header_image_width', 'encantees_email_logo_width' );
add_filter( 'default_option_woocommerce_email_header_image_width', 'encantees_email_logo_width' );

/**
 * Where WooCommerce sends new-order emails now.
 *
 * @return string Comma-separated addresses.
 */
function encantees_new_order_recipient() {
	$settings = (array) get_option( 'woocommerce_new_order_settings', array() );
	$to       = isset( $settings['recipient'] ) ? trim( (string) $settings['recipient'] ) : '';
	return '' !== $to ? $to : (string) get_option( 'admin_email' );
}

/**
 * True when the checkout asks for a phone number as a required field.
 *
 * @return bool
 */
function encantees_phone_required() {
	if ( class_exists( '\Automattic\WooCommerce\Blocks\Utils\CartCheckoutUtils' ) && method_exists( '\Automattic\WooCommerce\Blocks\Utils\CartCheckoutUtils', 'get_phone_field_visibility' ) ) {
		return 'required' === \Automattic\WooCommerce\Blocks\Utils\CartCheckoutUtils::get_phone_field_visibility();
	}
	return 'required' === get_option( 'woocommerce_checkout_phone_field', 'required' );
}

/**
 * True when an email is switched on in WooCommerce (they're on unless turned off).
 *
 * @param string $email_id WooCommerce email ID, e.g. new_order.
 * @return bool
 */
function encantees_wc_email_on( $email_id ) {
	$settings = (array) get_option( 'woocommerce_' . $email_id . '_settings', array() );
	return ! isset( $settings['enabled'] ) || 'no' !== $settings['enabled'];
}

/**
 * WhatsApp link to the customer, with the country code added when it's missing.
 *
 * @param WC_Order $order Order.
 * @return string
 */
function encantees_order_whatsapp( $order ) {
	$digits = preg_replace( '/\D+/', '', (string) $order->get_billing_phone() );
	if ( strlen( $digits ) < 8 ) {
		return '';
	}
	$code = preg_replace( '/\D+/', '', (string) WC()->countries->get_country_calling_code( $order->get_billing_country() ? $order->get_billing_country() : WC()->countries->get_base_country() ) );
	$digits = ltrim( $digits, '0' );
	if ( $code && strlen( $digits ) <= 10 ) {
		$digits = $code . $digits;
	}
	/* translators: 1: customer's first name, 2: site name, 3: order number. */
	$text = sprintf( __( 'Hi %1$s, this is %2$s about your order #%3$s.', 'encantees' ), $order->get_billing_first_name(), wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ), $order->get_order_number() );
	return add_query_arg( 'text', rawurlencode( $text ), 'https://wa.me/' . $digits );
}

/**
 * One line telling the shop what to do about payment.
 *
 * @param WC_Order $order Order.
 * @return string
 */
function encantees_order_payment_hint( $order ) {
	$total = wp_strip_all_tags( wc_price( $order->get_total(), array( 'currency' => $order->get_currency() ) ) );
	if ( 'cod' === $order->get_payment_method() && $order->has_status( array( 'processing', 'on-hold' ) ) ) {
		/* translators: %s: amount. */
		return sprintf( __( 'Collect %s in cash on delivery.', 'encantees' ), $total );
	}
	if ( $order->has_status( 'on-hold' ) ) {
		/* translators: %s: amount. */
		return sprintf( __( 'Check that %s reached your account before you pack it.', 'encantees' ), $total );
	}
	if ( $order->has_status( 'pending' ) ) {
		return __( 'The customer hasn’t finished paying. Don’t pack it yet.', 'encantees' );
	}
	if ( $order->has_status( 'failed' ) ) {
		return __( 'The payment failed.', 'encantees' );
	}
	if ( $order->get_date_paid() ) {
		/* translators: %s: payment method, e.g. UPI. */
		return $order->get_payment_method_title() ? sprintf( __( 'Paid by %s.', 'encantees' ), $order->get_payment_method_title() ) : __( 'Paid.', 'encantees' );
	}
	return '';
}

/**
 * The Orders page.
 */
function encantees_orders_page() {
	if ( ! current_user_can( encantees_orders_capability() ) ) {
		return;
	}
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- read-only view and notice flags.
	$tabs = encantees_order_tabs();
	$counts = array();
	foreach ( $tabs as $key => $tab ) {
		$counts[ $key ] = encantees_orders_count( $tab[1] );
	}
	$tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : '';
	// The Bin: orders deleted from this page. Shown while it has orders in it.
	$can_delete = encantees_can_delete_orders();
	if ( $can_delete ) {
		$binned = wc_get_orders(
			array(
				'type'     => 'shop_order',
				'status'   => array( 'trash' ),
				'limit'    => 1,
				'paginate' => true,
				'return'   => 'ids',
			)
		);
		if ( $binned->total > 0 || 'bin' === $tab ) {
			$tabs['bin']   = array( __( 'Bin', 'encantees' ), array( 'trash' ) );
			$counts['bin'] = (int) $binned->total;
		}
	}
	if ( ! isset( $tabs[ $tab ] ) ) {
		$tab = $counts['new'] > 0 ? 'new' : 'all';
	}
	$paged  = isset( $_GET['paged'] ) ? max( 1, absint( $_GET['paged'] ) ) : 1;
	$done   = isset( $_GET['enc_done'] ) ? sanitize_text_field( wp_unslash( $_GET['enc_done'] ) ) : '';
	$saved  = isset( $_GET['enc_saved'] ) ? sanitize_key( wp_unslash( $_GET['enc_saved'] ) ) : '';
	$tested = isset( $_GET['enc_test'] ) ? sanitize_key( wp_unslash( $_GET['enc_test'] ) ) : '';
	$binned_num = isset( $_GET['enc_binned'] ) ? sanitize_text_field( wp_unslash( $_GET['enc_binned'] ) ) : '';
	$undo_order = isset( $_GET['enc_undo'] ) ? wc_get_order( absint( $_GET['enc_undo'] ) ) : false;
	$restored   = isset( $_GET['enc_restored'] ) ? sanitize_text_field( wp_unslash( $_GET['enc_restored'] ) ) : '';
	$deleted    = isset( $_GET['enc_deleted'] ) ? sanitize_text_field( wp_unslash( $_GET['enc_deleted'] ) ) : '';
	// phpcs:enable

	$result = wc_get_orders(
		array(
			'type'     => 'shop_order',
			'status'   => $tabs[ $tab ][1],
			'limit'    => 20,
			'paged'    => $paged,
			'paginate' => true,
			'orderby'  => 'date',
			'order'    => 'DESC',
		)
	);
	$here     = encantees_orders_url( array_filter( array( 'tab' => $tab, 'paged' => $paged > 1 ? $paged : 0 ) ) );
	$settings = current_user_can( 'manage_woocommerce' );
	$format   = get_option( 'date_format' ) . ', ' . get_option( 'time_format' );
	?>
	<div class="wrap enc-orders">
		<h1 class="wp-heading-inline"><?php esc_html_e( 'Orders', 'encantees' ); ?></h1>
		<a class="page-title-action" href="<?php echo esc_url( encantees_wc_orders_url() ); ?>"><?php esc_html_e( 'Open in WooCommerce', 'encantees' ); ?></a>
		<hr class="wp-header-end">

		<?php if ( '' !== $done ) : ?>
			<div class="notice notice-success is-dismissible"><p>
				<?php
				/* translators: %s: order number. */
				echo esc_html( sprintf( __( 'Order #%s is marked as completed. WooCommerce has emailed the customer.', 'encantees' ), $done ) );
				?>
			</p></div>
		<?php endif; ?>
		<?php if ( '' !== $binned_num ) : ?>
			<div class="notice notice-success is-dismissible enc-orders__binned">
				<p>
					<?php
					/* translators: %s: order number. */
					echo esc_html( sprintf( __( 'Order #%s is in the bin.', 'encantees' ), $binned_num ) );
					?>
				</p>
				<?php if ( $undo_order && $undo_order->has_status( 'trash' ) && $can_delete ) : ?>
					<?php encantees_order_bin_button( $undo_order, 'restore', remove_query_arg( array( 'enc_binned', 'enc_undo' ), $here ), __( 'Undo', 'encantees' ), 'button button-small' ); ?>
				<?php endif; ?>
			</div>
		<?php endif; ?>
		<?php if ( '' !== $restored ) : ?>
			<div class="notice notice-success is-dismissible"><p>
				<?php
				/* translators: %s: order number. */
				echo esc_html( sprintf( __( 'Order #%s is back.', 'encantees' ), $restored ) );
				?>
			</p></div>
		<?php endif; ?>
		<?php if ( '' !== $deleted ) : ?>
			<div class="notice notice-success is-dismissible"><p>
				<?php
				/* translators: %s: order number. */
				echo esc_html( sprintf( __( 'Order #%s is deleted for good.', 'encantees' ), $deleted ) );
				?>
			</p></div>
		<?php endif; ?>
		<?php if ( '1' === $saved ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Settings saved.', 'encantees' ); ?></p></div>
		<?php elseif ( 'low' === $saved && function_exists( 'encantees_order_highest' ) ) : ?>
			<div class="notice notice-warning is-dismissible"><p>
				<?php
				/* translators: %s: lowest allowed next order number. */
				echo esc_html( sprintf( __( 'Settings saved. The next order number can’t be lower than %s, because an order already has the number before it.', 'encantees' ), (string) ( encantees_order_highest() + 1 ) ) );
				?>
			</p></div>
		<?php elseif ( 'bad' === $saved ) : ?>
			<div class="notice notice-warning is-dismissible"><p><?php esc_html_e( 'Settings saved, but one of the email addresses wasn’t valid, so it was left out.', 'encantees' ); ?></p></div>
		<?php endif; ?>
		<?php if ( '1' === $tested ) : ?>
			<div class="notice notice-success is-dismissible"><p>
				<?php
				/* translators: %s: email address(es). */
				echo esc_html( sprintf( __( 'Test email sent to %s. It should arrive within a few minutes; check the spam folder too.', 'encantees' ), encantees_new_order_recipient() ) );
				?>
			</p></div>
		<?php elseif ( '0' === $tested ) : ?>
			<?php
			$encantees_log  = (array) get_option( 'encantees_mail_log', array() );
			$encantees_last = $encantees_log && empty( $encantees_log[0]['ok'] ) ? (string) $encantees_log[0]['e'] : '';
			?>
			<div class="notice notice-error is-dismissible">
				<p><?php esc_html_e( 'Your website couldn’t send the test email. Your hosting isn’t sending email: install an SMTP plugin (for example WP Mail SMTP or FluentSMTP) and connect it to your email account.', 'encantees' ); ?></p>
				<?php if ( '' !== $encantees_last ) : ?>
					<p>
						<?php
						/* translators: %s: error message from the mail server. */
						echo esc_html( sprintf( __( 'The error was: %s', 'encantees' ), $encantees_last ) );
						?>
					</p>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<p class="enc-orders__intro">
			<?php
			printf(
				/* translators: %s: email address(es). */
				esc_html__( 'New orders show up here as soon as the customer pays, or chooses cash on delivery. Each one is also emailed to %s.', 'encantees' ),
				'<strong>' . esc_html( encantees_new_order_recipient() ) . '</strong>'
			);
			?>
			<?php if ( $settings ) : ?>
				<a href="#enc-order-emails"><?php esc_html_e( 'Change', 'encantees' ); ?></a>
			<?php endif; ?>
		</p>

		<div class="enc-orders__grid">
			<div class="enc-orders__main">
				<nav class="enc-orders__tabs" aria-label="<?php esc_attr_e( 'Order status', 'encantees' ); ?>">
					<?php foreach ( $tabs as $key => $item ) : ?>
						<a href="<?php echo esc_url( encantees_orders_url( array( 'tab' => $key ) ) ); ?>" class="<?php echo $key === $tab ? 'is-on' : ''; ?>"<?php echo $key === $tab ? ' aria-current="page"' : ''; ?>>
							<?php echo esc_html( $item[0] ); ?> <span><?php echo esc_html( number_format_i18n( $counts[ $key ] ) ); ?></span>
						</a>
					<?php endforeach; ?>
				</nav>

				<?php if ( ! $result->orders ) : ?>
					<div class="enc-orders__empty">
						<span class="dashicons dashicons-cart" aria-hidden="true"></span>
						<p>
							<?php
							if ( 'bin' === $tab ) {
								esc_html_e( 'The bin is empty.', 'encantees' );
							} elseif ( 'new' === $tab || 'all' === $tab ) {
								esc_html_e( 'No orders here yet. New orders appear here as soon as they come in.', 'encantees' );
							} else {
								esc_html_e( 'No orders here.', 'encantees' );
							}
							?>
						</p>
					</div>
				<?php endif; ?>

				<?php foreach ( $result->orders as $order ) : ?>
					<?php
					/** @var WC_Order $order */
					$created = $order->get_date_created();
					$when    = '';
					if ( $created ) {
						/* translators: %s: time, e.g. 5 mins. */
						$when = ( time() - $created->getTimestamp() ) < DAY_IN_SECONDS ? sprintf( __( '%s ago', 'encantees' ), human_time_diff( $created->getTimestamp() ) ) : wc_format_datetime( $created, $format );
					}
					$address = $order->get_formatted_shipping_address();
					$address = $address ? $address : $order->get_formatted_billing_address();
					$wa      = encantees_order_whatsapp( $order );
					$hint    = $order->has_status( 'trash' ) ? '' : encantees_order_payment_hint( $order );
					$note    = trim( (string) $order->get_customer_note() );
					?>
					<article class="enc-order">
						<header class="enc-order__top">
							<a class="enc-order__num" href="<?php echo esc_url( $order->get_edit_order_url() ); ?>">#<?php echo esc_html( $order->get_order_number() ); ?></a>
							<span class="enc-order__status enc-order__status--<?php echo esc_attr( $order->get_status() ); ?>"><?php echo esc_html( $order->has_status( 'trash' ) ? __( 'In the bin', 'encantees' ) : wc_get_order_status_name( $order->get_status() ) ); ?></span>
							<?php if ( $created ) : ?>
								<time class="enc-order__when" datetime="<?php echo esc_attr( $created->date( 'c' ) ); ?>" title="<?php echo esc_attr( wc_format_datetime( $created, $format ) ); ?>"><?php echo esc_html( $when ); ?></time>
							<?php endif; ?>
							<span class="enc-order__total"><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></span>
						</header>

						<div class="enc-order__body">
							<div class="enc-order__col">
								<h3><?php esc_html_e( 'Customer', 'encantees' ); ?></h3>
								<p class="enc-order__name"><?php echo esc_html( $order->get_formatted_billing_full_name() ); ?></p>
								<?php if ( $order->get_billing_phone() ) : ?>
									<p><a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^\d+]/', '', $order->get_billing_phone() ) ); ?>"><?php echo esc_html( $order->get_billing_phone() ); ?></a></p>
								<?php endif; ?>
								<?php if ( $order->get_billing_email() ) : ?>
									<p><a href="<?php echo esc_url( 'mailto:' . $order->get_billing_email() ); ?>"><?php echo esc_html( $order->get_billing_email() ); ?></a></p>
								<?php endif; ?>
								<?php if ( $address ) : ?>
									<h3><?php esc_html_e( 'Deliver to', 'encantees' ); ?></h3>
									<address><?php echo wp_kses_post( $address ); ?></address>
								<?php endif; ?>
							</div>

							<div class="enc-order__col">
								<h3><?php esc_html_e( 'Items', 'encantees' ); ?></h3>
								<ul class="enc-order__items">
									<?php foreach ( $order->get_items() as $item ) : ?>
										<?php
										/** @var WC_Order_Item_Product $item */
										$product = is_callable( array( $item, 'get_product' ) ) ? $item->get_product() : null;
										$meta    = wc_display_item_meta(
											$item,
											array(
												'before'       => '',
												'after'        => '',
												'separator'    => ' · ',
												'echo'         => false,
												'autop'        => false,
												'label_before' => '',
												'label_after'  => ': ',
											)
										);
										?>
										<li>
											<span class="enc-order__pic"><?php echo $product ? wp_kses_post( $product->get_image( array( 48, 48 ) ) ) : ''; ?></span>
											<span class="enc-order__what">
												<strong><?php echo esc_html( $item->get_name() ); ?></strong>
												<?php if ( $meta ) : ?>
													<small><?php echo wp_kses_post( $meta ); ?></small>
												<?php endif; ?>
											</span>
											<span class="enc-order__qty">&times; <?php echo esc_html( number_format_i18n( $item->get_quantity() ) ); ?></span>
											<span class="enc-order__line"><?php echo wp_kses_post( $order->get_formatted_line_subtotal( $item ) ); ?></span>
										</li>
									<?php endforeach; ?>
								</ul>
								<?php if ( $order->get_shipping_method() ) : ?>
									<p class="enc-order__ship">
										<?php
										/* translators: %s: shipping method, e.g. Free delivery. */
										echo esc_html( sprintf( __( 'Shipping: %s', 'encantees' ), $order->get_shipping_method() ) );
										?>
									</p>
								<?php endif; ?>
								<?php if ( '' !== $note ) : ?>
									<p class="enc-order__note"><strong><?php esc_html_e( 'Customer’s message:', 'encantees' ); ?></strong> <?php echo esc_html( $note ); ?></p>
								<?php endif; ?>
							</div>
						</div>

						<footer class="enc-order__foot">
							<?php if ( '' !== $hint ) : ?>
								<p class="enc-order__hint"><?php echo esc_html( $hint ); ?></p>
							<?php endif; ?>
							<div class="enc-order__actions">
								<?php if ( $order->has_status( 'trash' ) ) : ?>
									<?php if ( $can_delete ) : ?>
										<?php
										encantees_order_bin_button(
											$order,
											'delete',
											$here,
											__( 'Delete permanently', 'encantees' ),
											'button enc-order__delete',
											array(
												/* translators: %s: order number. */
												'title' => sprintf( __( 'Delete order #%s for good?', 'encantees' ), $order->get_order_number() ),
												'text'  => __( 'This can’t be undone.', 'encantees' ),
												'yes'   => __( 'Delete for good', 'encantees' ),
											)
										);
										encantees_order_bin_button( $order, 'restore', $here, __( 'Restore', 'encantees' ), 'button button-primary' );
										?>
									<?php endif; ?>
								<?php else : ?>
								<?php if ( $can_delete ) : ?>
									<?php
									encantees_order_bin_button(
										$order,
										'trash',
										$here,
										__( 'Delete', 'encantees' ),
										'button enc-order__delete',
										array(
											/* translators: %s: order number. */
											'title' => sprintf( __( 'Move order #%s to the bin?', 'encantees' ), $order->get_order_number() ),
											'text'  => __( 'You can restore it from the Bin tab.', 'encantees' ),
											'yes'   => __( 'Move to bin', 'encantees' ),
										)
									);
									?>
								<?php endif; ?>
								<?php if ( $wa ) : ?>
									<a class="button" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'WhatsApp the customer', 'encantees' ); ?></a>
								<?php endif; ?>
								<a class="button" href="<?php echo esc_url( $order->get_edit_order_url() ); ?>"><?php esc_html_e( 'Open order', 'encantees' ); ?></a>
								<?php if ( $order->has_status( array( 'processing', 'on-hold' ) ) ) : ?>
									<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
										<input type="hidden" name="action" value="encantees_order_done">
										<input type="hidden" name="order" value="<?php echo esc_attr( $order->get_id() ); ?>">
										<input type="hidden" name="back" value="<?php echo esc_url( $here ); ?>">
										<?php wp_nonce_field( 'encantees_order_done_' . $order->get_id() ); ?>
										<button type="submit" class="button button-primary" title="<?php esc_attr_e( 'Use this once the order is sent. WooCommerce emails the customer.', 'encantees' ); ?>"><?php esc_html_e( 'Mark completed', 'encantees' ); ?></button>
									</form>
								<?php endif; ?>
								<?php endif; ?>
							</div>
						</footer>
					</article>
				<?php endforeach; ?>

				<?php if ( $result->max_num_pages > 1 ) : ?>
					<nav class="enc-orders__pages" aria-label="<?php esc_attr_e( 'More orders', 'encantees' ); ?>">
						<?php
						echo wp_kses_post(
							paginate_links(
								array(
									'base'      => add_query_arg( 'paged', '%#%', encantees_orders_url( array( 'tab' => $tab ) ) ),
									'format'    => '',
									'current'   => $paged,
									'total'     => $result->max_num_pages,
									'prev_text' => __( '← Newer', 'encantees' ),
									'next_text' => __( 'Older →', 'encantees' ),
								)
							)
						);
						?>
					</nav>
				<?php endif; ?>
			</div>

			<?php if ( $settings ) : ?>
				<aside class="enc-orders__side" id="enc-order-emails">
					<div class="enc-orders__panel">
						<h2><?php esc_html_e( 'Order emails and checkout', 'encantees' ); ?></h2>
						<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
							<input type="hidden" name="action" value="encantees_order_settings">
							<input type="hidden" name="back" value="<?php echo esc_url( $here ); ?>">
							<?php wp_nonce_field( 'encantees_order_settings' ); ?>

							<p class="enc-orders__field">
								<label for="enc-recipients"><?php esc_html_e( 'Email every new order to', 'encantees' ); ?></label>
								<input type="text" id="enc-recipients" name="recipients" class="widefat" value="<?php echo esc_attr( encantees_new_order_recipient() ); ?>" autocomplete="email">
								<span class="description"><?php esc_html_e( 'Sent once the order is paid, or placed with cash on delivery. Separate more than one address with commas.', 'encantees' ); ?></span>
							</p>
							<?php if ( ! encantees_wc_email_on( 'new_order' ) ) : ?>
								<p class="enc-orders__warn"><?php esc_html_e( 'New-order emails are switched off in WooCommerce. Saving here switches them on.', 'encantees' ); ?></p>
							<?php endif; ?>

							<p class="enc-orders__check">
								<label>
									<input type="checkbox" name="customer_mail" value="1" <?php checked( encantees_wc_email_on( 'customer_processing_order' ) ); ?>>
									<?php esc_html_e( 'Email customers an order confirmation', 'encantees' ); ?>
								</label>
							</p>
							<p class="enc-orders__check">
								<label>
									<input type="checkbox" name="guest" value="1" <?php checked( 'yes' === get_option( 'woocommerce_enable_guest_checkout' ) ); ?>>
									<?php esc_html_e( 'Customers can buy without an account or login', 'encantees' ); ?>
								</label>
							</p>

							<?php if ( function_exists( 'encantees_order_prefix' ) ) : ?>
								<?php
								$order_next = encantees_order_next_raw();
								$order_next = null === $order_next ? max( encantees_order_start(), encantees_order_highest() + 1 ) : $order_next;
								?>
								<div class="enc-orders__field enc-orders__numbers">
									<span class="enc-orders__label"><?php esc_html_e( 'Order numbers', 'encantees' ); ?></span>
									<span class="enc-orders__pair">
										<label><span><?php esc_html_e( 'Prefix', 'encantees' ); ?></span><input type="text" name="order_prefix" value="<?php echo esc_attr( encantees_order_prefix() ); ?>" maxlength="10"></label>
										<label><span><?php esc_html_e( 'Next number', 'encantees' ); ?></span><input type="number" name="order_next" value="<?php echo esc_attr( $order_next ); ?>" min="1" step="1"></label>
									</span>
									<span class="description">
										<?php
										/* translators: %s: next order number, e.g. ENC-1005. */
										echo esc_html( sprintf( __( 'The next order will be %s. Orders you already have keep their numbers.', 'encantees' ), encantees_order_prefix() . $order_next ) );
										?>
									</span>
								</div>
							<?php endif; ?>

							<p class="enc-orders__check">
								<label>
									<input type="checkbox" name="phone_required" value="1" <?php checked( encantees_phone_required() ); ?>>
									<?php esc_html_e( 'Customers must give a phone number (couriers need it)', 'encantees' ); ?>
								</label>
							</p>

							<?php submit_button( __( 'Save', 'encantees' ), 'primary', 'submit', false ); ?>
						</form>

						<?php
						$mail_plugin = encantees_mail_plugin();
						$mail_from   = encantees_mail_from();
						$mail_log    = (array) get_option( 'encantees_mail_log', array() );
						?>
						<div class="enc-orders__test">
							<h3><?php esc_html_e( 'Email check', 'encantees' ); ?></h3>
							<ul class="enc-orders__checks">
								<?php if ( '' !== $mail_plugin ) : ?>
									<li class="is-ok">
										<?php
										/* translators: %s: plugin name. */
										echo esc_html( sprintf( __( 'Emails go out through %s.', 'encantees' ), $mail_plugin ) );
										?>
									</li>
								<?php elseif ( ! function_exists( 'mail' ) ) : ?>
									<li class="is-bad"><?php esc_html_e( 'Your hosting has switched off email sending (PHP mail). Nothing can be sent until you set up SMTP.', 'encantees' ); ?></li>
								<?php else : ?>
									<li class="is-bad"><?php esc_html_e( 'No SMTP plugin. Emails go out through your hosting’s basic mail, which Gmail and other inboxes often block or put in spam.', 'encantees' ); ?></li>
								<?php endif; ?>
								<li class="<?php echo ( $mail_from['matches'] || '' !== $mail_plugin ) ? 'is-ok' : 'is-bad'; ?>">
									<?php
									/* translators: %s: email address. */
									echo esc_html( sprintf( __( 'Sent from %s.', 'encantees' ), $mail_from['from'] ) );
									if ( ! $mail_from['matches'] && '' === $mail_plugin ) {
										echo ' ' . esc_html(
											sprintf(
												/* translators: %s: website domain. */
												__( 'That isn’t an address at %s, so inboxes are likely to reject it unless you use SMTP.', 'encantees' ),
												$mail_from['site']
											)
										);
									}
									?>
								</li>
							</ul>
							<p><?php esc_html_e( 'Send a test, then check the inbox and the spam folder. If it doesn’t arrive, install an SMTP plugin such as WP Mail SMTP or FluentSMTP and connect it to your email account.', 'encantees' ); ?></p>
							<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
								<input type="hidden" name="action" value="encantees_order_test">
								<input type="hidden" name="back" value="<?php echo esc_url( $here ); ?>">
								<?php wp_nonce_field( 'encantees_order_test' ); ?>
								<button type="submit" class="button"><?php esc_html_e( 'Send a test email', 'encantees' ); ?></button>
							</form>

							<h3 class="enc-orders__logtitle"><?php esc_html_e( 'Last emails from the website', 'encantees' ); ?></h3>
							<?php if ( ! $mail_log ) : ?>
								<p><?php esc_html_e( 'None yet. Each email the website sends (orders, tests, password resets) is listed here, with any error.', 'encantees' ); ?></p>
							<?php else : ?>
								<ul class="enc-orders__log">
									<?php foreach ( array_slice( $mail_log, 0, 8 ) as $line ) : ?>
										<?php $line = wp_parse_args( (array) $line, array( 't' => 0, 'to' => '', 's' => '', 'ok' => false, 'e' => '' ) ); ?>
										<li class="<?php echo $line['ok'] ? 'is-ok' : 'is-bad'; ?>">
											<strong><?php echo $line['ok'] ? esc_html__( 'Sent', 'encantees' ) : esc_html__( 'Failed', 'encantees' ); ?></strong>
											<span class="enc-orders__logwhen">
												<?php
												/* translators: %s: time, e.g. 5 mins. */
												echo esc_html( sprintf( __( '%s ago', 'encantees' ), human_time_diff( (int) $line['t'] ) ) );
												?>
											</span>
											<span class="enc-orders__logsub"><?php echo esc_html( $line['s'] ); ?></span>
											<span class="enc-orders__logto">
												<?php
												/* translators: %s: email address(es). */
												echo esc_html( sprintf( __( 'To %s', 'encantees' ), $line['to'] ) );
												?>
											</span>
											<?php if ( ! $line['ok'] && '' !== $line['e'] ) : ?>
												<span class="enc-orders__logerr"><?php echo esc_html( $line['e'] ); ?></span>
											<?php endif; ?>
										</li>
									<?php endforeach; ?>
								</ul>
								<p class="description"><?php esc_html_e( '“Sent” means your server handed the email over. If a sent email never arrives, the inbox blocked it: set up SMTP.', 'encantees' ); ?></p>
							<?php endif; ?>
						</div>
					</div>
				</aside>
			<?php endif; ?>
		</div>
	</div>
	<?php
}

/**
 * Styles for the Orders page only.
 *
 * @param string $hook Admin page hook.
 */
function encantees_orders_styles( $hook ) {
	if ( 'toplevel_page_encantees-orders' !== $hook ) {
		return;
	}
	$css = '
.enc-orders__intro{max-width:760px;margin:12px 0 20px;font-size:14px;color:#3E4A5E}
.enc-orders__grid{display:grid;grid-template-columns:minmax(0,1fr) 340px;gap:24px;align-items:start}
.enc-orders__tabs{display:flex;flex-wrap:wrap;gap:6px;margin:0 0 16px}
.enc-orders__tabs a{display:inline-flex;align-items:center;gap:8px;min-height:36px;padding:0 14px;border:1px solid #dcdcde;border-radius:999px;background:#fff;color:#0B1F3B;font-weight:600;text-decoration:none}
.enc-orders__tabs a span{min-width:20px;padding:1px 7px;border-radius:999px;background:#F5F1E8;font-size:12px;text-align:center}
.enc-orders__tabs a.is-on{border-color:#0B1F3B;background:#0B1F3B;color:#F5F1E8}
.enc-orders__tabs a.is-on span{background:#D4AF37;color:#0B1F3B}
.enc-orders__tabs a:focus{box-shadow:0 0 0 2px #D4AF37}
.enc-orders__empty{padding:48px 24px;border:1px dashed #c3c4c7;border-radius:12px;background:#fff;text-align:center;color:#50575e}
.enc-orders__empty .dashicons{width:40px;height:40px;font-size:40px;color:#c3c4c7}
.enc-order{position:relative;margin:0 0 14px;border:1px solid #dcdcde;border-radius:12px;background:#fff}
.enc-order:focus-within{z-index:2}
.enc-order__top{display:flex;flex-wrap:wrap;align-items:center;gap:8px 14px;padding:14px 18px;border-bottom:1px solid #f0f0f1;border-radius:11px 11px 0 0;background:#fbfaf7}
.enc-order__num{color:#0B1F3B;font-size:17px;font-weight:700;text-decoration:none}
.enc-order__status{display:inline-flex;align-items:center;min-height:24px;padding:0 10px;border-radius:999px;background:#e5e5e5;color:#454545;font-size:12px;font-weight:600}
.enc-order__status--processing{background:#c6e1c6;color:#2c4700}
.enc-order__status--on-hold{background:#f8dda7;color:#573b00}
.enc-order__status--completed{background:#c8d7e1;color:#003d66}
.enc-order__status--cancelled,.enc-order__status--failed{background:#eba3a3;color:#570000}
.enc-order__when{color:#646970}
.enc-order__total{margin-left:auto;color:#0B1F3B;font-size:17px;font-weight:700}
.enc-order__total del{color:#8c8f94;font-weight:400}
.enc-order__body{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.4fr);gap:18px 28px;padding:16px 18px}
.enc-order__col h3{margin:0 0 6px;color:#646970;font-size:11px;font-weight:600;letter-spacing:.12em;text-transform:uppercase}
.enc-order__col h3:not(:first-child){margin-top:16px}
.enc-order__col p{margin:0 0 3px}
.enc-order__name{font-size:14px;font-weight:600;color:#1d2327}
.enc-order__col address{font-style:normal;line-height:1.55}
.enc-order__items{margin:0;padding:0;list-style:none}
.enc-order__items li{display:grid;grid-template-columns:48px minmax(0,1fr) auto auto;align-items:center;gap:12px;padding:6px 0;border-bottom:1px solid #f0f0f1}
.enc-order__items li:last-child{border-bottom:0}
.enc-order__pic img{display:block;width:48px;height:48px;border-radius:8px;object-fit:cover;background:#f2f2f2}
.enc-order__what strong{display:block;color:#1d2327}
.enc-order__what small{display:block;color:#646970}
.enc-order__what small p,.enc-order__what small strong{display:inline;margin:0;font-weight:400}
.enc-order__qty{color:#646970;font-weight:600}
.enc-order__line{min-width:80px;text-align:right;font-weight:600;color:#1d2327}
.enc-order__ship{margin-top:8px !important;color:#50575e}
.enc-order__note{margin-top:8px !important;padding:8px 10px;border-left:3px solid #D4AF37;background:#F5F1E8}
.enc-order__foot{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px 16px;padding:12px 18px;border-top:1px solid #f0f0f1}
.enc-order__hint{margin:0;font-weight:600;color:#0B1F3B}
.enc-order__actions{display:flex;flex-wrap:wrap;gap:8px;margin-left:auto}
.enc-order__actions form{margin:0}
.enc-order__actions .enc-order__delete{border-color:#e6b8b8;color:#b32d2e}
.enc-order__actions .enc-order__delete:hover,.enc-order__actions .enc-order__delete:focus{border-color:#b32d2e;background:#fcf0f1;color:#8a2424}
.enc-order__status--trash{background:#f0f0f1;color:#50575e}
.enc-drop{position:relative}
.enc-drop>summary{list-style:none}
.enc-drop>summary::-webkit-details-marker{display:none}
.enc-drop[open]>summary{border-color:#b32d2e;background:#fcf0f1;color:#8a2424}
.enc-drop__box{position:absolute;top:calc(100% + 10px);right:0;z-index:30;width:320px;max-width:calc(100vw - 48px);padding:18px;border:1px solid rgba(11,31,59,.1);border-radius:14px;background:#fff;box-shadow:0 18px 42px rgba(11,31,59,.16),0 2px 8px rgba(11,31,59,.06);text-align:left;animation:enc-drop-in .16s ease-out}
.enc-drop__box::before{content:"";position:absolute;top:-6px;right:24px;width:10px;height:10px;border-top:1px solid rgba(11,31,59,.1);border-left:1px solid rgba(11,31,59,.1);background:#fff;transform:rotate(45deg)}
.enc-drop__head{display:flex;align-items:flex-start;gap:12px}
.enc-drop__icon{flex:none;display:inline-flex;align-items:center;justify-content:center;width:34px;height:34px;border-radius:10px;background:#fcf0f1;color:#b32d2e}
.enc-drop__copy{min-width:0;flex:1}
.enc-drop__title{margin:1px 0 4px !important;color:#0B1F3B;font-size:14px;font-weight:700;line-height:1.35}
.enc-drop__text{margin:0 !important;color:#5B6577;font-size:13px;line-height:1.45}
.enc-drop__actions{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-top:16px;padding-top:14px;border-top:1px solid #f0f0f1}
.enc-drop__actions form{margin:0;display:flex}
.enc-drop__actions .button{flex:1;width:100%;min-height:36px;padding:0 14px;border-radius:8px;font-size:13px;font-weight:600;line-height:34px;text-align:center;box-shadow:none;transition:background-color .15s ease,border-color .15s ease,color .15s ease}
.enc-drop__actions .enc-drop__cancel{border:1px solid #d5d9df;background:#fff;color:#0B1F3B}
.enc-drop__actions .enc-drop__cancel:hover{border-color:#aeb6c2;background:#f7f5f0;color:#0B1F3B}
.enc-drop__actions .enc-drop__cancel:focus{border-color:#d5d9df;background:#fff;color:#0B1F3B;outline:none;box-shadow:none}
.enc-drop__actions .enc-drop__cancel:focus-visible{border-color:#0B1F3B;box-shadow:0 0 0 2px rgba(11,31,59,.18)}
.enc-drop__actions .enc-drop__yes{border:1px solid #b32d2e;background:#b32d2e;color:#fff}
.enc-drop__actions .enc-drop__yes:hover,.enc-drop__actions .enc-drop__yes:focus{border-color:#8a2424;background:#8a2424;color:#fff;outline:none;box-shadow:none}
.enc-drop__actions .enc-drop__yes:focus-visible{box-shadow:0 0 0 2px rgba(179,45,46,.3)}
@keyframes enc-drop-in{from{opacity:0;transform:translateY(-4px) scale(.98)}to{opacity:1;transform:none}}
.enc-orders__binned{display:flex;flex-wrap:wrap;align-items:center;gap:4px 12px}
.enc-orders__binned form{margin:6px 0}
.enc-orders__pages{margin:18px 0}
.enc-orders__pages .page-numbers{display:inline-block;min-width:32px;padding:6px 10px;margin-right:4px;border:1px solid #dcdcde;border-radius:6px;background:#fff;text-align:center;text-decoration:none}
.enc-orders__pages .page-numbers.current{border-color:#0B1F3B;background:#0B1F3B;color:#fff}
.enc-orders__side{position:sticky;top:46px}
.enc-orders__panel{padding:18px 20px;border:1px solid #dcdcde;border-radius:12px;background:#fff}
.enc-orders__panel h2{margin:0 0 14px;font-size:15px}
.enc-orders__field label{display:block;margin-bottom:6px;font-weight:600}
.enc-orders__field .description{display:block;margin-top:6px}
.enc-orders__numbers{margin:16px 0 4px;padding-top:14px;border-top:1px solid #f0f0f1}
.enc-orders__label{display:block;margin-bottom:6px;font-weight:600}
.enc-orders__pair{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.enc-orders__pair label{display:block}
.enc-orders__pair label span{display:block;margin-bottom:3px;color:#646970;font-size:12px}
.enc-orders__pair input{width:100%}
.enc-orders__check{margin:12px 0}
.enc-orders__warn{padding:8px 10px;border-left:3px solid #dba617;background:#fcf9e8}
.enc-orders__test{margin-top:18px;padding-top:16px;border-top:1px solid #f0f0f1}
.enc-orders__test h3{margin:0 0 6px;font-size:13px}
.enc-orders__test p{margin:0 0 10px;color:#50575e}
.enc-orders__checks{margin:0 0 12px;padding:0;list-style:none}
.enc-orders__checks li{position:relative;margin:0 0 8px;padding-left:22px;line-height:1.45}
.enc-orders__checks li::before{position:absolute;left:0;top:0;font-weight:700}
.enc-orders__checks li.is-ok::before{content:"\2713";color:#00a32a}
.enc-orders__checks li.is-bad::before{content:"!";left:5px;color:#d63638}
.enc-orders__checks li.is-bad{color:#1d2327}
.enc-orders__logtitle{margin-top:18px !important}
.enc-orders__log{margin:0 0 8px;padding:0;list-style:none}
.enc-orders__log li{display:grid;grid-template-columns:auto 1fr;gap:2px 8px;padding:8px 0;border-bottom:1px solid #f0f0f1}
.enc-orders__log li strong{color:#00a32a}
.enc-orders__log li.is-bad strong{color:#d63638}
.enc-orders__logwhen{color:#646970;text-align:right}
.enc-orders__logsub,.enc-orders__logto,.enc-orders__logerr{grid-column:1/-1;overflow-wrap:anywhere}
.enc-orders__logto{color:#646970}
.enc-orders__logerr{padding:6px 8px;border-left:3px solid #d63638;background:#fcf0f1;color:#8a2424}
@media (max-width:1280px){.enc-orders__grid{grid-template-columns:minmax(0,1fr)}.enc-orders__side{position:static}}
@media (max-width:782px){.enc-order__body{grid-template-columns:minmax(0,1fr)}.enc-order__total{margin-left:0}.enc-order__actions{margin-left:0}.enc-drop__box{right:auto;left:0}.enc-drop__box::before{right:auto;left:22px}}
';
	wp_register_style( 'encantees-orders', false, array(), ENCANTEES_VERSION );
	wp_enqueue_style( 'encantees-orders' );
	wp_add_inline_style( 'encantees-orders', $css );

	// The drop-down confirm boxes: Cancel, a click outside or Esc closes them; one open at a time.
	$js = "(function () {
	function boxes() { return Array.prototype.slice.call(document.querySelectorAll('details.enc-drop[open]')); }
	function shut(d, focus) { d.open = false; if (focus) { d.querySelector('summary').focus(); } }
	document.addEventListener('toggle', function (e) {
		var d = e.target;
		if (!d.matches || !d.matches('details.enc-drop') || !d.open) { return; }
		boxes().forEach(function (o) { if (o !== d) { shut(o, false); } });
		var cancel = d.querySelector('[data-enc-drop-cancel]');
		if (cancel) { cancel.focus(); }
	}, true);
	document.addEventListener('click', function (e) {
		var cancel = e.target.closest('[data-enc-drop-cancel]');
		boxes().forEach(function (d) {
			if (cancel && d.contains(cancel)) { shut(d, true); } else if (!d.contains(e.target)) { shut(d, false); }
		});
	});
	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape') { boxes().forEach(function (d) { shut(d, true); }); }
	});
}());";
	wp_register_script( 'encantees-orders', false, array(), ENCANTEES_VERSION, true );
	wp_enqueue_script( 'encantees-orders' );
	wp_add_inline_script( 'encantees-orders', $js );
}
add_action( 'admin_enqueue_scripts', 'encantees_orders_styles' );
