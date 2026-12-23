<?php
/**
 * "Scent profile" tab on the product edit screen (Products → Edit → Product data):
 * name and subtitle, notes, best worn, season and ingredients.
 *
 * @package Encantees
 */

defined( 'ABSPATH' ) || exit;

/**
 * Field definitions: meta key => label, type, placeholder.
 *
 * @return array
 */
function encantees_product_field_list() {
	return array(
		'_enc_short_name' => array( __( 'Short name', 'encantees' ), 'text', __( 'e.g. Kenzar (used on the home page and shop cards)', 'encantees' ) ),
		'_enc_subtitle'   => array( __( 'Subtitle', 'encantees' ), 'text', __( 'e.g. Eau de Parfum · 100 ml', 'encantees' ) ),
		'_enc_brand'      => array( __( 'Small label above the name', 'encantees' ), 'text', __( 'Optional, e.g. a collection name. Empty shows nothing.', 'encantees' ) ),
		'_enc_pitch'      => array( __( 'One-line pitch', 'encantees' ), 'text', __( 'Shown as the scent quiz result', 'encantees' ) ),
		'_enc_top_note'   => array( __( 'Top note', 'encantees' ), 'text', __( 'e.g. Juniper', 'encantees' ) ),
		'_enc_top_desc'   => array( __( 'Top note: description', 'encantees' ), 'textarea', __( 'How it smells in the first 15 minutes', 'encantees' ) ),
		'_enc_heart_note' => array( __( 'Heart note', 'encantees' ), 'text', __( 'e.g. Sage', 'encantees' ) ),
		'_enc_heart_desc' => array( __( 'Heart note: description', 'encantees' ), 'textarea', __( 'How it smells over the next few hours', 'encantees' ) ),
		'_enc_base_note'  => array( __( 'Base note', 'encantees' ), 'text', __( 'e.g. Vetiver', 'encantees' ) ),
		'_enc_base_desc'  => array( __( 'Base note: description', 'encantees' ), 'textarea', __( 'What stays on the skin', 'encantees' ) ),
		'_enc_best_worn'  => array( __( 'Best worn', 'encantees' ), 'times', '' ),
		'_enc_season'     => array( __( 'Season', 'encantees' ), 'text', __( 'e.g. Autumn · Winter. Empty hides it.', 'encantees' ) ),
		'_enc_ingredients' => array( __( 'Ingredients', 'encantees' ), 'textarea', __( 'The ingredient list printed on the box. Empty hides it.', 'encantees' ) ),
	);
}

/**
 * Add the tab.
 *
 * @param array $tabs Tabs.
 * @return array
 */
function encantees_product_data_tab( $tabs ) {
	$tabs['encantees_scent'] = array(
		'label'    => __( 'Scent profile', 'encantees' ),
		'target'   => 'encantees_scent_data',
		'class'    => array(),
		'priority' => 65,
	);
	return $tabs;
}
add_filter( 'woocommerce_product_data_tabs', 'encantees_product_data_tab' );

/**
 * Tab content.
 */
function encantees_product_data_panel() {
	global $post;
	echo '<div id="encantees_scent_data" class="panel woocommerce_options_panel hidden"><div class="options_group">';
	foreach ( encantees_product_field_list() as $key => $field ) {
		$args = array(
			'id'          => $key,
			'label'       => $field[0],
			'placeholder' => $field[2],
			'value'       => get_post_meta( $post->ID, $key, true ),
		);
		if ( 'times' === $field[1] ) {
			$picked = array_map( 'trim', explode( ',', (string) $args['value'] ) );
			echo '<fieldset class="form-field"><legend style="float:left;width:150px;margin:0 0 0 -150px;padding:0;">' . esc_html( $field[0] ) . '</legend>';
			foreach ( encantees_best_worn_options() as $time => $label ) {
				printf(
					'<label style="display:inline-block;width:auto;float:none;margin:0 18px 0 0;"><input type="checkbox" name="%1$s[]" value="%2$s"%3$s> %4$s</label>',
					esc_attr( $key ),
					esc_attr( $time ),
					checked( in_array( $time, $picked, true ), true, false ),
					esc_html( $label )
				);
			}
			echo '<span class="description" style="display:block;clear:both;">' . esc_html__( 'Shown on the product page. Times you leave unticked are crossed out. Tick none to hide the row.', 'encantees' ) . '</span></fieldset>';
		} elseif ( 'textarea' === $field[1] ) {
			woocommerce_wp_textarea_input( $args );
		} else {
			woocommerce_wp_text_input( $args );
		}
	}
	echo '<p class="form-field"><em>' . esc_html__( 'Notes: fill them in here, or add attributes named Top Notes, Heart Notes and Base Notes (Attributes tab). These fields win when both are filled. Moods: add the product tags fresh, woody, floral, spicy or oud. For the quiz, put products in the categories men, women or unisex.', 'encantees' ) . '</em></p>';
	echo '</div></div>';
}
add_action( 'woocommerce_product_data_panels', 'encantees_product_data_panel' );

/**
 * Save the fields. WooCommerce has already checked the nonce and permissions at this point.
 *
 * @param WC_Product $product Product being saved.
 */
function encantees_save_product_fields( $product ) {
	foreach ( encantees_product_field_list() as $key => $field ) {
		if ( 'times' === $field[1] ) {
			$raw   = isset( $_POST[ $key ] ) ? array_map( 'sanitize_key', (array) wp_unslash( $_POST[ $key ] ) ) : array(); // phpcs:ignore WordPress.Security.NonceVerification.Missing -- verified by WooCommerce.
			$times = array_values( array_intersect( array_keys( encantees_best_worn_options() ), $raw ) );
			if ( $times ) {
				$product->update_meta_data( $key, implode( ',', $times ) );
			} else {
				$product->delete_meta_data( $key );
			}
			continue;
		}
		if ( ! isset( $_POST[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- verified by WooCommerce.
			continue;
		}
		$raw   = wp_unslash( $_POST[ $key ] ); // phpcs:ignore WordPress.Security.NonceVerification.Missing,WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized below.
		$value = 'textarea' === $field[1] ? sanitize_textarea_field( $raw ) : sanitize_text_field( $raw );
		if ( '' === $value ) {
			$product->delete_meta_data( $key );
		} else {
			$product->update_meta_data( $key, $value );
		}
	}
}
add_action( 'woocommerce_admin_process_product_object', 'encantees_save_product_fields' );
