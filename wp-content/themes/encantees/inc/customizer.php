<?php
/**
 * Customizer: everything on the home page that you may want to change without code.
 * Appearance → Customize → Encantees home page.
 *
 * @package Encantees
 */

defined( 'ABSPATH' ) || exit;

/**
 * Sanitize a checkbox.
 *
 * @param mixed $value Value.
 * @return bool
 */
function encantees_sanitize_checkbox( $value ) {
	return (bool) $value;
}

/**
 * Sanitize the hero style.
 *
 * @param string $value Value.
 * @return string
 */
function encantees_sanitize_hero_style( $value ) {
	return in_array( $value, array( 'scenes', 'cover' ), true ) ? $value : 'scenes';
}

/**
 * Sanitize the seconds each perfume stays in the Scenes hero (3–15).
 *
 * @param mixed $value Value.
 * @return int
 */
function encantees_sanitize_scene_seconds( $value ) {
	return max( 3, min( 15, absint( $value ) ) );
}

/**
 * True when the hero is the magazine cover: its settings only show then.
 *
 * @return bool
 */
function encantees_hero_is_cover() {
	return 'cover' === encantees_mod( 'hero_style' );
}

/**
 * Sanitize a form field name (letters, numbers, _ - [ ]).
 *
 * @param string $value Value.
 * @return string
 */
function encantees_sanitize_field_name( $value ) {
	$value = preg_replace( '/[^A-Za-z0-9_\-\[\]]/', '', (string) $value );
	return '' !== $value ? $value : 'EMAIL';
}

/**
 * Sanitize a date and time like 2026-12-31 23:59 (or empty).
 *
 * @param string $value Value.
 * @return string
 */
function encantees_sanitize_datetime( $value ) {
	$value = trim( (string) $value );
	return preg_match( '/^\d{4}-\d{2}-\d{2}( \d{1,2}:\d{2})?$/', $value ) ? $value : '';
}

/**
 * Sanitize a product choice: a published product ID or 0.
 *
 * @param mixed $value Value.
 * @return int
 */
function encantees_sanitize_product( $value ) {
	$id = absint( $value );
	return ( $id && 'product' === get_post_type( $id ) ) ? $id : 0;
}

/**
 * Product dropdown choices for the Customizer.
 *
 * @return array
 */
function encantees_product_choices() {
	$choices = array( 0 => __( '— Pick automatically —', 'encantees' ) );
	$ids     = get_posts(
		array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => 300,
			'orderby'        => 'title',
			'order'          => 'ASC',
			'fields'         => 'ids',
		)
	);
	foreach ( $ids as $id ) {
		$choices[ $id ] = get_the_title( $id );
	}
	return $choices;
}

/**
 * Register settings and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function encantees_customize_register( $wp_customize ) {
	$defaults = encantees_defaults();

	$wp_customize->add_panel(
		'encantees_home',
		array(
			'title'    => __( 'Encantees home page', 'encantees' ),
			'priority' => 30,
		)
	);

	$sections = array(
		'encantees_hero'       => __( 'Hero', 'encantees' ),
		'encantees_strip'      => __( 'Gold strip', 'encantees' ),
		'encantees_products'   => __( 'Products', 'encantees' ),
		'encantees_newsletter' => __( 'Newsletter and WhatsApp', 'encantees' ),
		'encantees_contact'    => __( 'Contact and social', 'encantees' ),
		'encantees_footer'     => __( 'Footer', 'encantees' ),
		'encantees_deal'       => __( 'Deal of the day', 'encantees' ),
		'encantees_duo_why'    => __( 'Duo and Why Encantees', 'encantees' ),
		'encantees_making'     => __( 'How it’s made', 'encantees' ),
		'encantees_shoppage'   => __( 'Shop page', 'encantees' ),
		'encantees_productpg'  => __( 'Product page', 'encantees' ),
		'encantees_about'      => __( 'About page', 'encantees' ),
		'encantees_contactpg'  => __( 'Contact page', 'encantees' ),
		'encantees_sections'   => __( 'Show or hide sections', 'encantees' ),
	);
	foreach ( $sections as $id => $title ) {
		$wp_customize->add_section(
			$id,
			array(
				'title' => $title,
				'panel' => 'encantees_home',
			)
		);
	}

	$is_woo = class_exists( 'WooCommerce' );

	// key => array( section, type, label, sanitize, description ).
	$fields = array(
		'hero_issue_left'   => array( 'encantees_hero', 'text', __( 'Top line: left', 'encantees' ), 'sanitize_text_field' ),
		'hero_issue_mid'    => array( 'encantees_hero', 'text', __( 'Top line: middle', 'encantees' ), 'sanitize_text_field', __( 'Hidden on phones.', 'encantees' ) ),
		'hero_issue_right'  => array( 'encantees_hero', 'text', __( 'Top line: right', 'encantees' ), 'sanitize_text_field', __( 'Empty = this month and year, e.g. December 2026.', 'encantees' ) ),
		'hero_wordmark'     => array( 'encantees_hero', 'text', __( 'Big word', 'encantees' ), 'sanitize_text_field', __( 'Empty = your site title. Keep it short, about 9 letters, so it fits on one line.', 'encantees' ) ),
		'hero_title'        => array( 'encantees_hero', 'text', __( 'Words after the big word (hidden)', 'encantees' ), 'sanitize_text_field', __( 'Not shown on screen. Read by Google and screen readers as part of the main heading.', 'encantees' ) ),
		'hero_eyebrow'      => array( 'encantees_hero', 'text', __( 'Left: small gold label', 'encantees' ), 'sanitize_text_field' ),
		'hero_sale_title'   => array( 'encantees_hero', 'textarea', __( 'Left: sale headline', 'encantees' ), 'sanitize_textarea_field', __( 'Each line here is a line on the page. {max_off} = the biggest discount among perfumes on sale. When nothing is on sale, the hero says "Our own perfumes, from Kozhikode." instead.', 'encantees' ) ),
		'hero_text'         => array( 'encantees_hero', 'textarea', __( 'Left: text under the headline', 'encantees' ), 'sanitize_textarea_field', __( '{max_off} = biggest discount on sale, {sale_end} = when that sale ends, {free_shipping} = your free-shipping minimum, {duo_off} = the duo discount. A sentence whose value doesn’t exist is left out.', 'encantees' ) ),
		'hero_cta_label'    => array( 'encantees_hero', 'text', __( 'Button text', 'encantees' ), 'sanitize_text_field' ),
		'hero_cta_url'      => array( 'encantees_hero', 'url', __( 'Button link (also the menu "Sale" link)', 'encantees' ), 'esc_url_raw', __( 'Leave empty to link to the shop.', 'encantees' ) ),
		'hero_quiz_label'   => array( 'encantees_hero', 'text', __( 'Right: quiz link text', 'encantees' ), 'sanitize_text_field', __( 'Shown when the scent quiz is switched on. Empty hides it.', 'encantees' ) ),
		'hero_duo'          => array( 'encantees_hero', 'text', __( 'Right: duo offer', 'encantees' ), 'sanitize_text_field', __( 'Empty hides it. {duo_off} = the duo discount; with no duo discount it hides itself.', 'encantees' ) ),
		'hero_badge_kicker' => array( 'encantees_hero', 'text', __( 'Round badge: small gold line', 'encantees' ), 'sanitize_text_field' ),
		'hero_badge_name'   => array( 'encantees_hero', 'text', __( 'Round badge: perfume name', 'encantees' ), 'sanitize_text_field', __( 'Match it to the bottle image. Empty hides the badge.', 'encantees' ) ),
		'marquee'           => array( 'encantees_strip', 'textarea', __( 'Strip messages', 'encantees' ), 'sanitize_textarea_field', __( 'One message per line. {max_off} = biggest discount on sale, {sale_end} = when that sale ends, {free_shipping} = your free-shipping minimum, {duo_off} = the duo discount. A sentence whose value doesn’t exist is left out.', 'encantees' ) ),
		'bestsellers_count' => array( 'encantees_products', 'number', __( 'How many bestsellers to show', 'encantees' ), 'absint' ),
		'making_title'      => array( 'encantees_making', 'textarea', __( 'Heading', 'encantees' ), 'sanitize_textarea_field', __( 'Each line here is a line on the page.', 'encantees' ) ),
		'making_text'       => array( 'encantees_making', 'textarea', __( 'Text beside the heading', 'encantees' ), 'sanitize_textarea_field' ),
		'making_steps'      => array( 'encantees_making', 'textarea', __( 'Steps', 'encantees' ), 'sanitize_textarea_field', __( 'One step per line: Title | Short line | Text | Fact. The bottle fills up step by step, and the last step shows "On its way".', 'encantees' ) ),
		'making_cta_label'  => array( 'encantees_making', 'text', __( 'Button text', 'encantees' ), 'sanitize_text_field' ),
		'making_cta_url'    => array( 'encantees_making', 'url', __( 'Button link', 'encantees' ), 'esc_url_raw', __( 'Leave empty to link to the shop.', 'encantees' ) ),
		'newsletter_title'  => array( 'encantees_newsletter', 'textarea', __( 'Heading', 'encantees' ), 'sanitize_textarea_field' ),
		'newsletter_text'   => array( 'encantees_newsletter', 'textarea', __( 'Text', 'encantees' ), 'sanitize_textarea_field' ),
		'newsletter_action' => array( 'encantees_newsletter', 'url', __( 'Mailing list form URL (optional)', 'encantees' ), 'esc_url_raw', __( 'From Mailchimp, Brevo and similar. Leave empty and new sign-ups are emailed to you instead.', 'encantees' ) ),
		'newsletter_field'  => array( 'encantees_newsletter', 'text', __( 'Email field name for that form', 'encantees' ), 'encantees_sanitize_field_name', __( 'Mailchimp uses EMAIL.', 'encantees' ) ),
		'newsletter_to'     => array( 'encantees_newsletter', 'email', __( 'Send sign-ups to', 'encantees' ), 'sanitize_email', __( 'Empty = the site admin email.', 'encantees' ) ),
		'whatsapp'          => array( 'encantees_newsletter', 'text', __( 'WhatsApp number', 'encantees' ), 'sanitize_text_field', __( 'With country code, e.g. 91XXXXXXXXXX. Empty hides the WhatsApp links.', 'encantees' ) ),
		'contact_email'     => array( 'encantees_contact', 'email', __( 'Email', 'encantees' ), 'sanitize_email' ),
		'contact_phone'     => array( 'encantees_contact', 'text', __( 'Phone', 'encantees' ), 'sanitize_text_field' ),
		'contact_hours'     => array( 'encantees_contact', 'text', __( 'Opening hours', 'encantees' ), 'sanitize_text_field', __( 'e.g. Mon–Sat, 10am–7pm', 'encantees' ) ),
		'instagram'         => array( 'encantees_contact', 'url', __( 'Instagram URL', 'encantees' ), 'esc_url_raw' ),
		'facebook'          => array( 'encantees_contact', 'url', __( 'Facebook URL', 'encantees' ), 'esc_url_raw' ),
		'youtube'           => array( 'encantees_contact', 'url', __( 'YouTube URL', 'encantees' ), 'esc_url_raw' ),
		'deal_ends'         => array( 'encantees_deal', 'text', __( 'Deal ends (optional)', 'encantees' ), 'encantees_sanitize_datetime', __( 'Easier: Deal of the day in the admin menu has a date picker. Format here: 2026-12-31 23:59. Empty = the product’s sale end date, or midnight every day.', 'encantees' ) ),
		'deal_title'        => array( 'encantees_deal', 'text', __( 'Headline (optional)', 'encantees' ), 'sanitize_text_field', __( 'Empty = the product name. The discount is added after it.', 'encantees' ) ),
		'deal_label'        => array( 'encantees_deal', 'text', __( 'Small label', 'encantees' ), 'sanitize_text_field', __( 'The gold words above the headline.', 'encantees' ) ),
		'deal_button'       => array( 'encantees_deal', 'text', __( 'Button text', 'encantees' ), 'sanitize_text_field' ),
		'deal_link'         => array( 'encantees_deal', 'text', __( 'Link text', 'encantees' ), 'sanitize_text_field' ),
		'deal_text'         => array( 'encantees_deal', 'textarea', __( 'Text (optional)', 'encantees' ), 'sanitize_textarea_field', __( 'Empty = the product’s one-line pitch.', 'encantees' ) ),
		'duo_percent'       => array( 'encantees_duo_why', 'number', __( 'Duo discount (%)', 'encantees' ), 'absint', __( 'Taken off automatically at checkout when the cart has 2 or more perfumes. 0 switches the duo offer off, and the offer lines hide themselves.', 'encantees' ) ),
		'duo_text'          => array( 'encantees_duo_why', 'textarea', __( 'Duo: text', 'encantees' ), 'sanitize_textarea_field', __( '{duo_off} becomes the duo discount above.', 'encantees' ) ),
		'duo_badge'         => array( 'encantees_duo_why', 'text', __( 'Duo: offer line', 'encantees' ), 'sanitize_text_field' ),
		'why_title'         => array( 'encantees_duo_why', 'text', __( 'Why Encantees: heading', 'encantees' ), 'sanitize_text_field' ),
		'why_text'          => array( 'encantees_duo_why', 'textarea', __( 'Why Encantees: text', 'encantees' ), 'sanitize_textarea_field' ),
		'why_items'         => array( 'encantees_duo_why', 'textarea', __( 'Why Encantees: reasons', 'encantees' ), 'sanitize_textarea_field', __( 'One per line: Title | Text. Up to four look best. {free_shipping} = your free-shipping minimum.', 'encantees' ) ),
		'why_seal'          => array( 'encantees_duo_why', 'text', __( 'Why Encantees: words around the seal', 'encantees' ), 'sanitize_text_field' ),
		'shop_title'             => array( 'encantees_shoppage', 'text', __( 'Heading (navy part)', 'encantees' ), 'sanitize_text_field', __( 'Category and mood pages use their own name and description instead (Products → Categories / Tags).', 'encantees' ) ),
		'shop_title_gold'        => array( 'encantees_shoppage', 'text', __( 'Heading (gold part)', 'encantees' ), 'sanitize_text_field' ),
		'shop_intro'             => array( 'encantees_shoppage', 'textarea', __( 'Text under the heading', 'encantees' ), 'sanitize_textarea_field' ),
		'shop_issue'             => array( 'encantees_shoppage', 'text', __( 'Top line: middle', 'encantees' ), 'sanitize_text_field', __( 'Hidden on phones. Empty hides it.', 'encantees' ) ),
		'shop_show_feature'      => array( 'encantees_shoppage', 'checkbox', __( 'Show the featured perfume big at the start', 'encantees' ), 'encantees_sanitize_checkbox', __( 'It shows the first product you star as featured in Products. No star, no big tile.', 'encantees' ) ),
		'shop_feature_label'     => array( 'encantees_shoppage', 'text', __( 'Featured perfume: small gold label', 'encantees' ), 'sanitize_text_field', __( 'The perfume’s mood is added after it, e.g. "Our signature · Oud".', 'encantees' ) ),
		'shop_show_promises'     => array( 'encantees_shoppage', 'checkbox', __( 'Show "With every order" at the bottom', 'encantees' ), 'encantees_sanitize_checkbox', __( 'It uses the four Why Encantees reasons.', 'encantees' ) ),
		'product_price_note'     => array( 'encantees_productpg', 'text', __( 'Line under the price', 'encantees' ), 'sanitize_text_field', __( 'Empty hides it.', 'encantees' ) ),
		'product_info'           => array( 'encantees_productpg', 'textarea', __( 'Delivery, payment and returns', 'encantees' ), 'sanitize_textarea_field', __( 'Three lines under the buttons, one per line: Title | Text. The icons are a van, a card and a return arrow, in that order. {free_shipping} = your free-shipping minimum.', 'encantees' ) ),
		'product_whatsapp_label' => array( 'encantees_productpg', 'text', __( 'WhatsApp link text', 'encantees' ), 'sanitize_text_field', __( 'Shown when a WhatsApp number is set in Contact and social.', 'encantees' ) ),
		'product_wear'           => array( 'encantees_productpg', 'textarea', __( '"How to wear it" text', 'encantees' ), 'sanitize_textarea_field', __( 'The same for every perfume. Empty hides it.', 'encantees' ) ),
		'product_shipping'       => array( 'encantees_productpg', 'textarea', __( '"Shipping and returns" text', 'encantees' ), 'sanitize_textarea_field', __( 'Empty hides it.', 'encantees' ) ),
		'product_notes_title'    => array( 'encantees_productpg', 'text', __( 'Notes section: heading', 'encantees' ), 'sanitize_text_field', __( 'The notes come from each product’s Scent profile tab. No notes, no section.', 'encantees' ) ),
		'product_notes_text'     => array( 'encantees_productpg', 'textarea', __( 'Notes section: text', 'encantees' ), 'sanitize_textarea_field' ),
		'product_show_made'      => array( 'encantees_productpg', 'checkbox', __( 'Show the "Made by Encantees" panel', 'encantees' ), 'encantees_sanitize_checkbox', __( 'Its four steps come from How it’s made.', 'encantees' ) ),
		'product_made_title'     => array( 'encantees_productpg', 'text', __( 'Made by Encantees: heading', 'encantees' ), 'sanitize_text_field' ),
		'product_made_text'      => array( 'encantees_productpg', 'textarea', __( 'Made by Encantees: text', 'encantees' ), 'sanitize_textarea_field', __( '{product} becomes the perfume’s name.', 'encantees' ) ),
		'product_related_title'  => array( 'encantees_productpg', 'text', __( '"You may also like" heading', 'encantees' ), 'sanitize_text_field', __( 'Shows the product’s upsells, or else WooCommerce’s related products.', 'encantees' ) ),
		'about_issue_mid'        => array( 'encantees_about', 'text', __( 'Top line: middle', 'encantees' ), 'sanitize_text_field' ),
		'about_issue_right'      => array( 'encantees_about', 'text', __( 'Top line: right', 'encantees' ), 'sanitize_text_field' ),
		'about_title'            => array( 'encantees_about', 'text', __( 'Heading (navy part)', 'encantees' ), 'sanitize_text_field' ),
		'about_title_gold'       => array( 'encantees_about', 'text', __( 'Heading (gold part)', 'encantees' ), 'sanitize_text_field' ),
		'about_intro'            => array( 'encantees_about', 'textarea', __( 'Text beside the heading', 'encantees' ), 'sanitize_textarea_field' ),
		'about_facts'            => array( 'encantees_about', 'textarea', __( 'Key facts', 'encantees' ), 'sanitize_textarea_field', __( 'One per line: Value | Label. {perfumes} counts your published products and {steps} counts the How it’s made steps.', 'encantees' ) ),
		'about_story_title'      => array( 'encantees_about', 'text', __( 'Story heading', 'encantees' ), 'sanitize_text_field', __( 'The story itself is the About page’s own text: write it in Pages → Edit.', 'encantees' ) ),
		'about_quote'            => array( 'encantees_about', 'textarea', __( 'Founder quote', 'encantees' ), 'sanitize_textarea_field', __( 'Empty hides it.', 'encantees' ) ),
		'about_quote_name'       => array( 'encantees_about', 'text', __( 'Quote: name and role', 'encantees' ), 'sanitize_text_field' ),
		'about_promises_title'   => array( 'encantees_about', 'text', __( 'Promises heading', 'encantees' ), 'sanitize_text_field', __( 'The promises are the "Why Encantees" reasons. Empty = e.g. "Four promises we keep."', 'encantees' ) ),
		'about_cta_title'        => array( 'encantees_about', 'textarea', __( 'Gold band heading', 'encantees' ), 'sanitize_textarea_field', __( 'Empty hides the gold band.', 'encantees' ) ),
		'contactpage_reply'      => array( 'encantees_contactpg', 'text', __( 'Top line: middle', 'encantees' ), 'sanitize_text_field', __( 'The right side shows your opening hours from Contact and social.', 'encantees' ) ),
		'contactpage_title'      => array( 'encantees_contactpg', 'text', __( 'Heading (navy part)', 'encantees' ), 'sanitize_text_field' ),
		'contactpage_title_gold' => array( 'encantees_contactpg', 'text', __( 'Heading (gold part)', 'encantees' ), 'sanitize_text_field' ),
		'contactpage_intro'      => array( 'encantees_contactpg', 'textarea', __( 'Text beside the heading', 'encantees' ), 'sanitize_textarea_field', __( 'The cards under it (WhatsApp, email, phone, Instagram) come from Contact and social.', 'encantees' ) ),
		'contactpage_topics'     => array( 'encantees_contactpg', 'textarea', __( 'Form topics', 'encantees' ), 'sanitize_textarea_field', __( 'One per line: Topic | Hint shown in the message box. The first topic also shows an Order number box.', 'encantees' ) ),
		'contactpage_note'       => array( 'encantees_contactpg', 'text', __( 'Line beside the Send button', 'encantees' ), 'sanitize_text_field' ),
		'contactpage_to'         => array( 'encantees_contactpg', 'email', __( 'Send messages to', 'encantees' ), 'sanitize_email', __( 'Empty = the email in Contact and social, or else the site admin email.', 'encantees' ) ),
		'contactpage_faqs'       => array( 'encantees_contactpg', 'textarea', __( 'Quick answers', 'encantees' ), 'sanitize_textarea_field', __( 'One per line: Question | Answer.', 'encantees' ) ),
		'contactpage_address'    => array( 'encantees_contactpg', 'textarea', __( 'Address (optional)', 'encantees' ), 'sanitize_textarea_field', __( 'Shown as "Visit us" if you have a place people can come to. Empty hides it.', 'encantees' ) ),
		'footer_tagline'    => array( 'encantees_footer', 'text', __( 'Tagline', 'encantees' ), 'sanitize_text_field' ),
		'footer_wordmark'   => array( 'encantees_footer', 'text', __( 'Giant word', 'encantees' ), 'sanitize_text_field', __( 'Empty = the logo. Type a word to show that instead.', 'encantees' ) ),
		'footer_payments'   => array( 'encantees_footer', 'text', __( 'Payment methods line', 'encantees' ), 'sanitize_text_field' ),
	);

	foreach ( $fields as $key => $field ) {
		$wp_customize->add_setting(
			'enc_' . $key,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => $field[3],
			)
		);
		$control = array(
			'section' => $field[0],
			'type'    => $field[1],
			'label'   => $field[2],
		);
		if ( isset( $field[4] ) ) {
			$control['description'] = $field[4];
		}
		// The magazine cover's own settings show only when it is the hero (its button link is also the menu's Sale link, so it stays).
		if ( 'encantees_hero' === $field[0] && 'hero_cta_url' !== $key ) {
			$control['active_callback'] = 'encantees_hero_is_cover';
		}
		$wp_customize->add_control( 'enc_' . $key, $control );
	}

	// Hero style and the Scenes hero's timing.
	$wp_customize->add_setting(
		'enc_hero_style',
		array(
			'default'           => $defaults['hero_style'],
			'sanitize_callback' => 'encantees_sanitize_hero_style',
		)
	);
	$wp_customize->add_control(
		'enc_hero_style',
		array(
			'section'     => 'encantees_hero',
			'type'        => 'select',
			'priority'    => 1,
			'label'       => __( 'Hero style', 'encantees' ),
			'description' => __( 'Scenes: one full-screen scene per perfume, changing with a burst of light. Set each perfume under Products → Edit → Home page scene. Magazine cover: the settings below.', 'encantees' ),
			'choices'     => array(
				'scenes' => __( 'Scenes (one per perfume)', 'encantees' ),
				'cover'  => __( 'Magazine cover', 'encantees' ),
			),
		)
	);
	$wp_customize->add_setting(
		'enc_scenes_autoplay',
		array(
			'default'           => $defaults['scenes_autoplay'],
			'sanitize_callback' => 'encantees_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'enc_scenes_autoplay',
		array(
			'section'         => 'encantees_hero',
			'type'            => 'checkbox',
			'priority'        => 2,
			'label'           => __( 'Scenes: move to the next perfume by itself', 'encantees' ),
			'description'     => __( 'Visitors can stop it with the pause button. It also stops while the hero is off screen, and stays still for visitors who turn off motion on their device.', 'encantees' ),
			'active_callback' => function () {
				return ! encantees_hero_is_cover();
			},
		)
	);
	$wp_customize->add_setting(
		'enc_scenes_seconds',
		array(
			'default'           => $defaults['scenes_seconds'],
			'sanitize_callback' => 'encantees_sanitize_scene_seconds',
		)
	);
	$wp_customize->add_control(
		'enc_scenes_seconds',
		array(
			'section'         => 'encantees_hero',
			'type'            => 'number',
			'priority'        => 3,
			'label'           => __( 'Scenes: seconds per perfume', 'encantees' ),
			'input_attrs'     => array(
				'min'  => 3,
				'max'  => 15,
				'step' => 1,
			),
			'active_callback' => function () {
				return ! encantees_hero_is_cover();
			},
		)
	);

	// About page photo.
	$wp_customize->add_setting(
		'enc_about_image',
		array(
			'default'           => 0,
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Media_Control(
			$wp_customize,
			'enc_about_image',
			array(
				'section'     => 'encantees_about',
				'label'       => __( 'Photo beside the story', 'encantees' ),
				'description' => __( 'A founder or studio photo, upright (about 4 × 5). Empty: the story uses the full width.', 'encantees' ),
				'mime_type'   => 'image',
			)
		)
	);

	// Hero bottle image.
	$wp_customize->add_setting(
		'enc_hero_image',
		array(
			'default'           => 0,
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Media_Control(
			$wp_customize,
			'enc_hero_image',
			array(
				'section'         => 'encantees_hero',
				'active_callback' => 'encantees_hero_is_cover',
				'label'       => __( 'Bottle image', 'encantees' ),
				'description' => __( 'Your Encantees bottle. A PNG or WebP with a transparent background works best, about 740 × 1290 px. Empty = the sample bottle that comes with the theme.', 'encantees' ),
				'mime_type'   => 'image',
			)
		)
	);

	if ( $is_woo ) {
		$products = encantees_product_choices();
		$pickers  = array(
			'story_product' => array( 'encantees_products', __( 'Product in "How it changes on your skin"', 'encantees' ), __( 'Fill in its notes under Products → Edit → Scent profile.', 'encantees' ) ),
			'deal_product'  => array( 'encantees_deal', __( 'Deal product', 'encantees' ), __( 'Must be on sale. Automatic = the biggest discount in the store.', 'encantees' ) ),
			'duo_product_1' => array( 'encantees_duo_why', __( 'Duo: first perfume', 'encantees' ), __( 'Automatic = your bestsellers.', 'encantees' ) ),
			'duo_product_2' => array( 'encantees_duo_why', __( 'Duo: second perfume', 'encantees' ), '' ),
		);
		foreach ( $pickers as $key => $picker ) {
			$wp_customize->add_setting(
				'enc_' . $key,
				array(
					'default'           => 0,
					'sanitize_callback' => 'encantees_sanitize_product',
				)
			);
			$wp_customize->add_control(
				'enc_' . $key,
				array(
					'section'     => $picker[0],
					'type'        => 'select',
					'label'       => $picker[1],
					'description' => $picker[2],
					'choices'     => $products,
				)
			);
		}
	}

	$toggles = array(
		'show_marquee'     => __( 'Gold strip', 'encantees' ),
		'show_deal'        => __( 'Deal of the day', 'encantees' ),
		'show_moods'       => __( 'Shop by mood', 'encantees' ),
		'show_bestsellers' => __( 'Bestsellers', 'encantees' ),
		'show_budget'      => __( 'Shop by budget', 'encantees' ),
		'show_story'       => __( 'How it changes on your skin', 'encantees' ),
		'show_duo'         => __( 'Build your duo', 'encantees' ),
		'show_quiz'        => __( 'Scent quiz', 'encantees' ),
		'show_why'         => __( 'Why Encantees', 'encantees' ),
		'show_making'      => __( 'How it’s made', 'encantees' ),
		'show_newsletter'  => __( 'Newsletter', 'encantees' ),
	);
	$toggle_defaults = encantees_defaults();
	foreach ( $toggles as $key => $label ) {
		$wp_customize->add_setting(
			'enc_' . $key,
			array(
				'default'           => ! empty( $toggle_defaults[ $key ] ),
				'sanitize_callback' => 'encantees_sanitize_checkbox',
			)
		);
		$wp_customize->add_control(
			'enc_' . $key,
			array(
				'section' => 'encantees_sections',
				'type'    => 'checkbox',
				'label'   => $label,
			)
		);
	}
}
add_action( 'customize_register', 'encantees_customize_register' );
