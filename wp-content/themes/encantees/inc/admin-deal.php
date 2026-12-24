<?php
/**
 * "Deal of the day" in the WordPress admin menu (left sidebar, between Comments and WooCommerce): a simple
 * page for the home page's deal: on or off, which perfume, its deal price, when the countdown ends, and the words.
 * Shortcuts to the theme's other settings are under Appearance.
 * The same settings are in Appearance → Customize → Encantees home page → Deal of the day.
 *
 * Also adds an "Edit deal of the day" link to the top bar when viewing the home page.
 *
 * @package Encantees
 */

defined( 'ABSPATH' ) || exit;

/**
 * Who may change the deal: people who may change the theme's settings (administrators and shop managers).
 *
 * @return string Capability.
 */
function encantees_deal_capability() {
	return apply_filters( 'encantees_deal_capability', 'edit_theme_options' );
}

/**
 * "Deal of the day" in the menu, right after Comments (WooCommerce comes next), plus shortcuts
 * into the Customizer under Appearance.
 */
function encantees_admin_menu() {
	$cap = encantees_deal_capability();
	add_menu_page(
		__( 'Deal of the day', 'encantees' ),
		__( 'Deal of the day', 'encantees' ),
		$cap,
		'encantees-deal',
		'encantees_deal_page',
		'dashicons-clock',
		25.71 // Own spot after Comments (25), so nothing else bumps it.
	);

	$back     = rawurlencode( admin_url( 'admin.php?page=encantees-deal' ) );
	$one      = wc_get_products(
		array(
			'status' => 'publish',
			'limit'  => 1,
			'return' => 'ids',
		)
	);
	$shortcut = array(
		array( __( 'Home page hero', 'encantees' ), 'autofocus[section]=encantees_hero', home_url( '/' ) ),
		array( __( 'Home page settings', 'encantees' ), 'autofocus[panel]=encantees_home', home_url( '/' ) ),
		array( __( 'Shop page settings', 'encantees' ), 'autofocus[section]=encantees_shoppage', encantees_shop_url() ),
		array( __( 'Product page settings', 'encantees' ), 'autofocus[section]=encantees_productpg', $one ? get_permalink( $one[0] ) : home_url( '/' ) ),
		array( __( 'Contact and social', 'encantees' ), 'autofocus[section]=encantees_contact', home_url( '/' ) ),
	);
	foreach ( $shortcut as $item ) {
		add_submenu_page( 'themes.php', $item[0], $item[0], $cap, 'customize.php?' . $item[1] . '&url=' . rawurlencode( $item[2] ) . '&return=' . $back );
	}
}
add_action( 'admin_menu', 'encantees_admin_menu' );

/**
 * "Edit deal of the day" in the top bar on the home page.
 *
 * @param WP_Admin_Bar $bar Admin bar.
 */
function encantees_deal_admin_bar( $bar ) {
	if ( is_admin() || ! is_front_page() || ! current_user_can( encantees_deal_capability() ) ) {
		return;
	}
	$bar->add_node(
		array(
			'id'    => 'encantees-deal',
			'title' => __( 'Edit deal of the day', 'encantees' ),
			'href'  => admin_url( 'admin.php?page=encantees-deal' ),
		)
	);
}
add_action( 'admin_bar_menu', 'encantees_deal_admin_bar', 80 );

/**
 * Save the deal page.
 */
function encantees_deal_save() {
	if ( ! current_user_can( encantees_deal_capability() ) ) {
		wp_die( esc_html__( 'Sorry, you are not allowed to change the deal.', 'encantees' ), '', array( 'response' => 403 ) );
	}
	check_admin_referer( 'encantees_deal' );
	$data = wp_unslash( $_POST );

	set_theme_mod( 'enc_show_deal', ! empty( $data['show_deal'] ) );
	$product_id = encantees_sanitize_product( isset( $data['deal_product'] ) ? $data['deal_product'] : 0 );
	set_theme_mod( 'enc_deal_product', $product_id );

	$ends = '';
	if ( isset( $data['deal_when'] ) && 'date' === $data['deal_when'] && ! empty( $data['deal_ends'] ) ) {
		$ends = encantees_sanitize_datetime( str_replace( 'T', ' ', sanitize_text_field( $data['deal_ends'] ) ) );
	}
	set_theme_mod( 'enc_deal_ends', $ends );

	foreach ( array( 'deal_label', 'deal_title', 'deal_button', 'deal_link' ) as $key ) {
		set_theme_mod( 'enc_' . $key, isset( $data[ $key ] ) ? sanitize_text_field( $data[ $key ] ) : '' );
	}
	set_theme_mod( 'enc_deal_text', isset( $data['deal_text'] ) ? sanitize_textarea_field( $data['deal_text'] ) : '' );

	// The deal price becomes the perfume's sale price in WooCommerce.
	$notice = 'saved';
	$price  = isset( $data['deal_price'] ) ? trim( (string) $data['deal_price'] ) : '';
	if ( '' !== $price && $product_id ) {
		$product = wc_get_product( $product_id );
		if ( $product && $product->is_type( 'simple' ) && current_user_can( 'edit_product', $product_id ) ) {
			$price   = wc_format_decimal( $price );
			$regular = (float) $product->get_regular_price();
			if ( '' === $price || (float) $price <= 0 || ( $regular > 0 && (float) $price >= $regular ) ) {
				$notice = 'price';
			} else {
				$product->set_sale_price( $price );
				$product->set_date_on_sale_from( null );
				if ( $ends && ! empty( $data['end_sale'] ) ) {
					$end = new DateTime( $ends, wp_timezone() );
					$product->set_date_on_sale_to( $end->format( 'Y-m-d' ) . ' 23:59:59' );
				}
				$product->save();
			}
		}
	}

	wp_safe_redirect( add_query_arg( 'enc-notice', $notice, admin_url( 'admin.php?page=encantees-deal' ) ) );
	exit;
}
add_action( 'admin_post_encantees_save_deal', 'encantees_deal_save' );

/**
 * The Deal of the day page.
 */
function encantees_deal_page() {
	if ( ! current_user_can( encantees_deal_capability() ) ) {
		return;
	}
	$products = wc_get_products(
		array(
			'status'  => 'publish',
			'limit'   => 300,
			'orderby' => 'title',
			'order'   => 'ASC',
			'type'    => array( 'simple', 'variable' ),
		)
	);
	$picked   = absint( encantees_mod( 'deal_product' ) );
	$showing  = encantees_mod( 'show_deal' ) ? encantees_get_deal_product() : null;
	$ends     = trim( (string) encantees_mod( 'deal_ends' ) );
	$ends_in  = '';
	if ( '' !== $ends ) {
		$ends_in = false === strpos( $ends, ' ' ) ? $ends . 'T23:59' : str_replace( ' ', 'T', $ends );
	}
	$notice    = isset( $_GET['enc-notice'] ) ? sanitize_key( wp_unslash( $_GET['enc-notice'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only picks which message to show.
	/* translators: %s: regular price. */
	$regular_label = __( 'Regular price: %s', 'encantees' );
	$customize     = admin_url( 'customize.php?autofocus[section]=encantees_deal&url=' . rawurlencode( home_url( '/' ) ) . '&return=' . rawurlencode( admin_url( 'admin.php?page=encantees-deal' ) ) );
	?>
	<div class="wrap enc-deal-admin">
		<h1><?php esc_html_e( 'Deal of the day', 'encantees' ); ?></h1>
		<p><?php esc_html_e( 'The deal sits on the home page under the hero, with a countdown, the price and a button. Change it here and press Save the deal.', 'encantees' ); ?></p>

		<?php if ( 'saved' === $notice ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Deal saved.', 'encantees' ); ?> <a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'See it on the home page', 'encantees' ); ?></a></p></div>
		<?php elseif ( 'price' === $notice ) : ?>
			<div class="notice notice-warning is-dismissible"><p><?php esc_html_e( 'Saved, but the deal price was not changed: it must be more than 0 and lower than the perfume’s regular price.', 'encantees' ); ?></p></div>
		<?php endif; ?>

		<div class="enc-deal-admin__status">
			<?php
			if ( ! encantees_mod( 'show_deal' ) ) {
				echo '<p><strong>' . esc_html__( 'The deal is switched off.', 'encantees' ) . '</strong> ' . esc_html__( 'Tick "Show the deal" below to put it back on the home page.', 'encantees' ) . '</p>';
			} elseif ( ! $showing ) {
				echo '<p><strong>' . esc_html__( 'Nothing is showing.', 'encantees' ) . '</strong> ' . esc_html__( 'No perfume is on sale yet. Pick a perfume below and give it a deal price.', 'encantees' ) . '</p>';
			} elseif ( ! $showing->is_on_sale() ) {
				/* translators: %s: perfume name. */
				echo '<p><strong>' . esc_html( sprintf( __( '%s is not on sale, so the deal is hidden.', 'encantees' ), $showing->get_name() ) ) . '</strong> ' . esc_html__( 'Give it a deal price below.', 'encantees' ) . '</p>';
			} else {
				$end_info = encantees_deal_end( $showing );
				$when     = 'date' === $end_info['mode']
					/* translators: %s: date and time the deal ends. */
					? sprintf( __( 'the countdown ends %s', 'encantees' ), wp_date( 'j M Y, g:i a', $end_info['timestamp'] ) )
					: __( 'the countdown runs to midnight and starts again each day', 'encantees' );
				echo '<p><strong>' . esc_html__( 'Showing now:', 'encantees' ) . '</strong> ' . esc_html( $showing->get_name() ) . ' · ' . wp_kses_post( $showing->get_price_html() );
				if ( encantees_sale_percent( $showing ) ) {
					/* translators: %d: discount percent. */
					echo ' · ' . esc_html( sprintf( __( '%d%% off', 'encantees' ), encantees_sale_percent( $showing ) ) );
				}
				echo ' · ' . esc_html( $when ) . '.</p>';
			}
			?>
		</div>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="encantees_save_deal">
			<?php wp_nonce_field( 'encantees_deal' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( 'Show the deal', 'encantees' ); ?></th>
					<td><label><input type="checkbox" name="show_deal" value="1"<?php checked( (bool) encantees_mod( 'show_deal' ) ); ?>> <?php esc_html_e( 'Show the deal of the day on the home page', 'encantees' ); ?></label></td>
				</tr>
				<tr>
					<th scope="row"><label for="enc-deal-product"><?php esc_html_e( 'Perfume', 'encantees' ); ?></label></th>
					<td>
						<select id="enc-deal-product" name="deal_product">
							<option value="0" data-type="auto"><?php esc_html_e( 'Automatic: the perfume with the biggest discount', 'encantees' ); ?></option>
							<?php foreach ( $products as $item ) : ?>
								<?php
								$is_simple = $item->is_type( 'simple' );
								$label     = $item->get_name();
								if ( $is_simple && $item->is_on_sale() ) {
									/* translators: 1: sale price, 2: regular price. */
									$label .= ' — ' . sprintf( __( '%1$s (was %2$s)', 'encantees' ), wp_strip_all_tags( wc_price( $item->get_sale_price() ) ), wp_strip_all_tags( wc_price( $item->get_regular_price() ) ) );
								} elseif ( $is_simple && '' !== $item->get_regular_price() ) {
									$label .= ' — ' . wp_strip_all_tags( wc_price( $item->get_regular_price() ) );
								} elseif ( ! $is_simple ) {
									$label .= ' — ' . __( 'has sizes', 'encantees' );
								}
								?>
								<option value="<?php echo esc_attr( $item->get_id() ); ?>" data-type="<?php echo esc_attr( $is_simple ? 'simple' : 'sizes' ); ?>" data-regular="<?php echo esc_attr( $is_simple ? wp_strip_all_tags( wc_price( $item->get_regular_price() ) ) : '' ); ?>" data-sale="<?php echo esc_attr( $is_simple && $item->is_on_sale() ? wc_format_localized_price( $item->get_sale_price() ) : '' ); ?>"<?php selected( $picked, $item->get_id() ); ?>><?php echo esc_html( $label ); ?></option>
							<?php endforeach; ?>
						</select>
						<p class="description"><?php esc_html_e( 'The perfume must be on sale to show. Give it a deal price below, or set its sale price in Products.', 'encantees' ); ?></p>
					</td>
				</tr>
				<tr data-enc-price-row>
					<th scope="row"><label for="enc-deal-price"><?php esc_html_e( 'Deal price', 'encantees' ); ?></label></th>
					<td>
						<input type="text" inputmode="decimal" id="enc-deal-price" name="deal_price" class="small-text" style="width: 140px" value="" autocomplete="off">
						<span data-enc-regular data-label="<?php echo esc_attr( $regular_label ); ?>"></span>
						<p class="description" data-enc-price-help><?php esc_html_e( 'This becomes the perfume’s sale price in WooCommerce, so the shop and product page show it too. Leave it empty to keep the price it has now.', 'encantees' ); ?></p>
						<p class="description" data-enc-sizes-help hidden><?php esc_html_e( 'This perfume has sizes: set the sale price of each size in Products → Edit → Variations.', 'encantees' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Deal ends', 'encantees' ); ?></th>
					<td>
						<fieldset>
							<legend class="screen-reader-text"><?php esc_html_e( 'Deal ends', 'encantees' ); ?></legend>
							<label><input type="radio" name="deal_when" value="midnight"<?php checked( '' === $ends_in ); ?>> <?php esc_html_e( 'Every day at midnight (the countdown starts again each day)', 'encantees' ); ?></label><br>
							<label><input type="radio" name="deal_when" value="date"<?php checked( '' !== $ends_in ); ?>> <?php esc_html_e( 'On this date and time:', 'encantees' ); ?></label>
							<input type="datetime-local" name="deal_ends" value="<?php echo esc_attr( $ends_in ); ?>" min="<?php echo esc_attr( wp_date( 'Y-m-d\TH:i' ) ); ?>" aria-label="<?php esc_attr_e( 'End date and time', 'encantees' ); ?>">
							<p><label><input type="checkbox" name="end_sale" value="1" checked> <?php esc_html_e( 'With a deal price: WooCommerce ends the sale price at the end of that day', 'encantees' ); ?></label></p>
							<p class="description">
								<?php
								/* translators: %s: the site's time zone, e.g. Asia/Kolkata. */
								echo esc_html( sprintf( __( 'Times are in the site’s time zone (%s), set in Settings → General.', 'encantees' ), wp_timezone_string() ) );
								?>
							</p>
						</fieldset>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="enc-deal-label"><?php esc_html_e( 'Small label', 'encantees' ); ?></label></th>
					<td><input type="text" id="enc-deal-label" name="deal_label" class="regular-text" value="<?php echo esc_attr( encantees_mod( 'deal_label' ) ); ?>"><p class="description"><?php esc_html_e( 'The gold words above the headline. "Today only" or the end date is added after it by itself.', 'encantees' ); ?></p></td>
				</tr>
				<tr>
					<th scope="row"><label for="enc-deal-title"><?php esc_html_e( 'Headline', 'encantees' ); ?></label></th>
					<td><input type="text" id="enc-deal-title" name="deal_title" class="regular-text" value="<?php echo esc_attr( encantees_mod( 'deal_title' ) ); ?>" placeholder="<?php esc_attr_e( 'The perfume’s name', 'encantees' ); ?>"><p class="description"><?php esc_html_e( 'Empty = the perfume’s name. The discount, like "60% off.", is added after it in gold.', 'encantees' ); ?></p></td>
				</tr>
				<tr>
					<th scope="row"><label for="enc-deal-text"><?php esc_html_e( 'Text', 'encantees' ); ?></label></th>
					<td><textarea id="enc-deal-text" name="deal_text" class="large-text" rows="3" placeholder="<?php esc_attr_e( 'The perfume’s one-line pitch', 'encantees' ); ?>"><?php echo esc_textarea( encantees_mod( 'deal_text' ) ); ?></textarea><p class="description"><?php esc_html_e( 'Empty = the perfume’s one-line pitch (Products → Edit → Scent profile), or its short description.', 'encantees' ); ?></p></td>
				</tr>
				<tr>
					<th scope="row"><label for="enc-deal-button"><?php esc_html_e( 'Button', 'encantees' ); ?></label></th>
					<td><input type="text" id="enc-deal-button" name="deal_button" class="regular-text" value="<?php echo esc_attr( encantees_mod( 'deal_button' ) ); ?>"><p class="description"><?php esc_html_e( 'The gold button that adds the perfume to the cart. Perfumes with sizes show "Choose options" instead.', 'encantees' ); ?></p></td>
				</tr>
				<tr>
					<th scope="row"><label for="enc-deal-link"><?php esc_html_e( 'Link', 'encantees' ); ?></label></th>
					<td><input type="text" id="enc-deal-link" name="deal_link" class="regular-text" value="<?php echo esc_attr( encantees_mod( 'deal_link' ) ); ?>"><p class="description"><?php esc_html_e( 'The underlined link to the perfume’s page.', 'encantees' ); ?></p></td>
				</tr>
			</table>
			<?php submit_button( __( 'Save the deal', 'encantees' ) ); ?>
		</form>

		<p><?php esc_html_e( 'Prefer to see your changes as you type?', 'encantees' ); ?> <a href="<?php echo esc_url( $customize ); ?>"><?php esc_html_e( 'Edit the deal in the Customizer', 'encantees' ); ?></a></p>
	</div>
	<?php
	$script = <<<'JS'
( function () {
	var select = document.getElementById( 'enc-deal-product' );
	var price = document.getElementById( 'enc-deal-price' );
	var row = document.querySelector( '[data-enc-price-row]' );
	if ( ! select || ! price || ! row ) { return; }
	var regular = row.querySelector( '[data-enc-regular]' );
	var help = row.querySelector( '[data-enc-price-help]' );
	var sizes = row.querySelector( '[data-enc-sizes-help]' );
	var label = regular ? regular.getAttribute( 'data-label' ) : '';
	function update() {
		var opt = select.options[ select.selectedIndex ];
		var type = opt.getAttribute( 'data-type' );
		row.hidden = type === 'auto';
		price.disabled = type !== 'simple';
		price.value = type === 'simple' ? ( opt.getAttribute( 'data-sale' ) || '' ) : '';
		if ( regular ) { regular.textContent = type === 'simple' && opt.getAttribute( 'data-regular' ) ? label.replace( '%s', opt.getAttribute( 'data-regular' ) ) : ''; }
		if ( help ) { help.hidden = type !== 'simple'; }
		if ( sizes ) { sizes.hidden = type !== 'sizes'; }
	}
	var ends = document.querySelector( 'input[name="deal_ends"]' );
	var onDate = document.querySelector( 'input[name="deal_when"][value="date"]' );
	select.addEventListener( 'change', update );
	if ( ends && onDate ) {
		ends.addEventListener( 'focus', function () { onDate.checked = true; } );
		ends.addEventListener( 'change', function () { if ( ends.value ) { onDate.checked = true; } } );
	}
	update();
}() );
JS;
	wp_print_inline_script_tag( $script );
}
