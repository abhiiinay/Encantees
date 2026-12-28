<?php
/**
 * Helper functions used by the templates.
 *
 * @package Encantees
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default values for every Customizer setting. Shared by the Customizer and the templates.
 *
 * @return array
 */
function encantees_defaults() {
	return array(
		// Hero.
		'hero_issue_left'    => __( 'The year-end edit', 'encantees' ),
		'hero_issue_mid'     => __( 'Our own perfumes, delivered', 'encantees' ),
		'hero_issue_right'   => '',
		'hero_style'         => 'scenes',
		'scenes_autoplay'    => true,
		'scenes_seconds'     => 3,
		'hero_wordmark'      => 'ENCANTESS',
		'hero_title'         => __( 'Our own perfumes, delivered to your door', 'encantees' ),
		'hero_eyebrow'       => __( 'The sale', 'encantees' ),
		'hero_sale_title'    => __( "Up to {max_off}%\noff the whole\ncollection.", 'encantees' ),
		'hero_text'          => __( 'Until {sale_end}. Every bottle sealed and shipped by us.', 'encantees' ),
		'hero_cta_label'     => __( 'Shop the sale', 'encantees' ),
		'hero_cta_url'       => '',
		'hero_quiz_label'    => __( 'Find your scent in 30 seconds', 'encantees' ),
		'hero_duo'           => __( 'Buy any 2, get {duo_off}% off', 'encantees' ),
		'hero_badge_kicker'  => __( 'New in', 'encantees' ),
		'hero_badge_name'    => __( 'Kenzar', 'encantees' ),
		'hero_image'         => 0,
		// Strip.
		'marquee'            => __( "Made by Encantees\nCash on delivery\nFree shipping over {free_shipping}\nEasy 7-day returns\nBuy any 2, get {duo_off}% off", 'encantees' ),
		// Products.
		'bestsellers_count'  => 8,
		'story_product'      => 0,
		// Shop page.
		'shop_title'             => __( 'The', 'encantees' ),
		'shop_title_gold'        => __( 'collection.', 'encantees' ),
		'shop_intro'             => __( 'Every perfume we blend, rest and bottle ourselves. Choose who it’s for, then pick a mood.', 'encantees' ),
		'shop_issue'             => __( 'Every perfume here is made by Encantees', 'encantees' ),
		'shop_feature_label'     => __( 'Our signature', 'encantees' ),
		'shop_show_feature'      => true,
		'shop_show_promises'     => true,
		// Product page.
		'product_price_note'     => __( 'Inclusive of all taxes', 'encantees' ),
		'product_info'           => __( "Ships in 1–2 working days | Free shipping on orders over {free_shipping}.\nPay your way | Cash on delivery, UPI, cards or net banking.\nEasy returns | Return unopened bottles within 7 days.", 'encantees' ),
		'product_whatsapp_label' => __( 'Ask us about this perfume on WhatsApp', 'encantees' ),
		'product_wear'           => __( 'Spray once or twice on your wrists and neck from about 15 cm away, and let it dry without rubbing. For a softer trail, spray once into the air and walk through it.', 'encantees' ),
		'product_shipping'       => __( 'Orders leave us within 1–2 working days. Free shipping on orders over {free_shipping}. Return unopened bottles within 7 days.', 'encantees' ),
		'product_notes_title'    => __( 'How it changes on your skin.', 'encantees' ),
		'product_notes_text'     => __( 'Perfume opens bright and settles slowly. Here’s what you’ll notice first, and what stays with you.', 'encantees' ),
		'product_show_made'      => true,
		'product_made_title'     => __( 'Blended, rested and sealed by us.', 'encantees' ),
		'product_made_text'      => __( 'Every bottle of {product} is made in our studio in Kozhikode, then packed and sent straight to you.', 'encantees' ),
		'product_related_title'  => __( 'You may also like.', 'encantees' ),

		// About page.
		'about_issue_mid'        => __( 'A perfume house from Kozhikode', 'encantees' ),
		'about_issue_right'      => __( 'Est. [YEAR]', 'encantees' ),
		'about_title'            => __( 'Perfume we make', 'encantees' ),
		'about_title_gold'       => __( 'ourselves.', 'encantees' ),
		'about_intro'            => __( 'Encantees blends, rests and bottles its own perfumes, then sends them straight to your door. This is who we are and how we work.', 'encantees' ),
		'about_facts'            => __( "[YEAR] | Founded\nKozhikode | Where we blend\n{perfumes} | Perfumes in the collection\n{steps} | Steps from blend to door", 'encantees' ),
		'about_image'            => 0,
		'about_story_title'      => __( 'How it started.', 'encantees' ),
		'about_quote'            => __( '[One line from the founder on why Encantees exists.]', 'encantees' ),
		'about_quote_name'       => __( '[FOUNDER NAME], Founder', 'encantees' ),
		'about_promises_title'   => '',
		'about_cta_title'        => __( "Find the one\nthat’s yours.", 'encantees' ),

		// Contact page.
		'contactpage_reply'      => __( 'We reply within [N] hours', 'encantees' ),
		'contactpage_title'      => __( 'Ask us', 'encantees' ),
		'contactpage_title_gold' => __( 'anything.', 'encantees' ),
		'contactpage_intro'      => __( 'About a scent, an order or a gift. WhatsApp is the fastest way to reach us, or write to us below.', 'encantees' ),
		'contactpage_topics'     => __( "An order | Tell us what happened with your order.\nA scent | Which perfume are you curious about, and what do you usually like?\nA gift | Who is it for, and when do you need it?\nBulk or corporate | How many bottles, and for what occasion?\nSomething else | How can we help?", 'encantees' ),
		'contactpage_note'       => __( 'We reply by email within [N] hours.', 'encantees' ),
		'contactpage_faqs'       => __( "Where is my order? | Send us your order number and we’ll check it for you. Orders leave us within 1–2 working days.\nCan I return a perfume? | Yes, unopened bottles within 7 days.\nDo you offer cash on delivery? | Yes. You can also pay by UPI, card or net banking.\nWhich perfume should I choose? | Take the 30-second scent quiz on the home page, or tell us what you like on WhatsApp.", 'encantees' ),
		'contactpage_address'    => '',
		'contactpage_to'         => '',

		// How it's made.
		'making_title'       => __( "From first blend\nto sealed bottle.", 'encantees' ),
		'making_text'        => __( 'Every Encantees perfume goes through the same four steps before it reaches you. Tap a step to follow one bottle through it.', 'encantees' ),
		'making_steps'       => __( "Blend | Oils measured to the formula | Perfume oils are weighed and blended to the formula for each Encantees scent. | Eau de Parfum strength\nRest | The blend settles | The blend rests so the notes settle into one another before it is bottled. | Rested before bottling\nBottle and seal | Filled, capped and sealed | Each bottle is filled, capped and sealed, then checked before it goes into its box. | Made in Kozhikode, India\nTo your door | Boxed and shipped | Boxed, packed with care and sent to your door. | Ships in 1–2 working days", 'encantees' ),
		'making_cta_label'   => __( 'Meet the collection', 'encantees' ),
		'making_cta_url'     => '',
		// Newsletter.
		'newsletter_title'   => __( "First dibs on\ndrops and deals.", 'encantees' ),
		'newsletter_text'    => __( 'New arrivals, restocks and members-only offers. One email a week, at most.', 'encantees' ),
		'newsletter_action'  => '',
		'newsletter_field'   => 'EMAIL',
		'newsletter_to'      => '',
		// Contact and social.
		'whatsapp'           => '',
		'contact_email'      => '',
		'contact_phone'      => '',
		'contact_hours'      => '',
		'instagram'          => '',
		'facebook'           => '',
		'youtube'            => '',
		// Footer.
		'footer_tagline'     => __( 'Perfumes made by Encantees, delivered to your door.', 'encantees' ),
		'footer_wordmark'    => '',
		'footer_payments'    => __( 'UPI · Visa · Mastercard · RuPay · Net banking · COD', 'encantees' ),
		// Deal of the day.
		'deal_product'       => 0,
		'deal_ends'          => '',
		'deal_title'         => '',
		'deal_text'          => '',
		'deal_label'         => __( 'Deal of the day', 'encantees' ),
		'deal_button'        => __( 'Grab the deal', 'encantees' ),
		'deal_link'          => __( 'View details', 'encantees' ),
		// Duo.
		'duo_product_1'      => 0,
		'duo_product_2'      => 0,
		'duo_percent'        => 5,
		'duo_text'           => __( 'Buy any 2 perfumes and get an extra {duo_off}% off at checkout. One for day, one for night, or one to give away.', 'encantees' ),
		'duo_badge'          => __( '+ extra {duo_off}% off at checkout', 'encantees' ),
		// Why Encantees.
		'why_title'          => __( 'Perfume shopping, done properly.', 'encantees' ),
		'why_text'           => __( 'Buying perfume online should feel as safe as buying it in a store. Here’s what you get with every order.', 'encantees' ),
		'why_items'          => __( "Made by us | Every bottle is blended, rested and sealed by Encantees, then shipped to you.\nPay your way | Cash on delivery, UPI, cards or net banking. Whatever suits you.\nPacked with care | Bottles are packed to arrive safely. Free shipping on orders over {free_shipping}.\nEasy returns | Changed your mind? Return unopened bottles within 7 days.", 'encantees' ),
		'why_seal'           => __( 'MADE BY ENCANTEES · BLENDED · SEALED ·', 'encantees' ),
		// Sections on or off.
		'show_deal'          => true,
		'show_budget'        => false,
		'show_duo'           => true,
		'show_why'           => false,
		'show_marquee'       => true,
		'show_moods'         => false,
		'show_bestsellers'   => true,
		'show_story'         => true,
		'show_quiz'          => true,
		'show_making'        => true,
		'show_newsletter'    => true,
	);
}

/**
 * Read a theme setting with its default.
 *
 * @param string $key Setting key without the enc_ prefix.
 * @return mixed
 */
function encantees_mod( $key ) {
	$defaults = encantees_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	$value    = get_theme_mod( 'enc_' . $key, $default );
	if ( is_string( $value ) && false !== strpos( $value, '{' ) ) {
		// The sale headline is all or nothing; other texts lose only the sentence that can't be filled.
		$value = encantees_fill_live( $value, 'hero_sale_title' === $key );
	}
	return $value;
}

/**
 * Values the store itself supplies, for texts:
 *   {max_off}       biggest discount among perfumes on sale, e.g. 32
 *   {sale_end}      the scheduled end of that perfume's sale, e.g. 31 December
 *   {free_shipping} the minimum for free shipping (WooCommerce → Settings → Shipping), e.g. ₹1,999
 *   {duo_off}       the duo discount (Customize → Duo and Why Encantees), e.g. 5
 * A value is empty when the store doesn't have it (nothing on sale, no free-shipping rule…).
 *
 * @return array Token => value.
 */
function encantees_live_values() {
	static $values = null;
	if ( null !== $values ) {
		return $values;
	}
	$values = array(
		'{max_off}'       => '',
		'{sale_end}'      => '',
		'{free_shipping}' => '',
		'{duo_off}'       => '',
	);
	if ( ! function_exists( 'wc_get_product_ids_on_sale' ) ) {
		return $values;
	}

	$duo = encantees_duo_percent();
	if ( $duo > 0 ) {
		$values['{duo_off}'] = number_format_i18n( $duo );
	}

	$best    = 0;
	$winner  = null;
	foreach ( array_slice( wc_get_product_ids_on_sale(), 0, 300 ) as $id ) {
		$product = wc_get_product( $id );
		if ( ! $product || $product->is_type( 'variation' ) || ! $product->is_visible() ) {
			continue;
		}
		$percent = encantees_sale_percent( $product );
		if ( $percent > $best ) {
			$best   = $percent;
			$winner = $product;
		}
	}
	if ( $best > 0 ) {
		$values['{max_off}'] = number_format_i18n( $best );
		$end                 = encantees_sale_end( $winner );
		if ( $end ) {
			$format               = wp_date( 'Y', $end ) === wp_date( 'Y' ) ? 'j F' : 'j F Y';
			$values['{sale_end}'] = wp_date( $format, $end );
		}
	}

	$free = encantees_free_shipping_min();
	if ( $free > 0 ) {
		$values['{free_shipping}'] = encantees_money( $free );
	}
	return $values;
}

/**
 * When a product's sale ends (its scheduled end date), as a timestamp. 0 when it has none.
 * For perfumes with sizes: the earliest end among the sizes on sale.
 *
 * @param WC_Product $product Product.
 * @return int
 */
function encantees_sale_end( $product ) {
	$items = $product->is_type( 'variable' ) ? array_filter( array_map( 'wc_get_product', $product->get_children() ) ) : array( $product );
	$end   = 0;
	foreach ( $items as $item ) {
		$date = $item->is_on_sale() ? $item->get_date_on_sale_to() : null;
		if ( $date && $date->getTimestamp() > time() ) {
			$end = $end ? min( $end, $date->getTimestamp() ) : $date->getTimestamp();
		}
	}
	return $end;
}

/**
 * The store's free-shipping minimum (the lowest, if there are several zones). 0 when there's none.
 *
 * @return float
 */
function encantees_free_shipping_min() {
	if ( ! class_exists( 'WC_Shipping_Zones' ) ) {
		return 0;
	}
	$min     = 0;
	$methods = array();
	foreach ( WC_Shipping_Zones::get_zones() as $zone ) {
		$methods = array_merge( $methods, (array) $zone['shipping_methods'] );
	}
	$rest    = new WC_Shipping_Zone( 0 );
	$methods = array_merge( $methods, $rest->get_shipping_methods( true ) );
	foreach ( $methods as $method ) {
		if ( 'free_shipping' !== $method->id || 'yes' !== $method->enabled || ! in_array( $method->requires, array( 'min_amount', 'either' ), true ) ) {
			continue;
		}
		$amount = (float) $method->min_amount;
		if ( $amount > 0 ) {
			$min = $min ? min( $min, $amount ) : $amount;
		}
	}
	return $min;
}

/**
 * The duo discount in percent (0 = off).
 *
 * @return int
 */
function encantees_duo_percent() {
	return max( 0, min( 90, absint( get_theme_mod( 'enc_duo_percent', 5 ) ) ) );
}

/**
 * Puts the store's values into a text. A sentence that needs a value the store doesn't have is
 * left out (a line with nothing left is dropped); in "Title | Text" lines, a missing value in the
 * title drops the line. With $whole, any missing value empties the whole text.
 *
 * @param string $text  Text.
 * @param bool   $whole All or nothing.
 * @return string
 */
function encantees_fill_live( $text, $whole = false ) {
	$values = encantees_live_values();
	$found  = false;
	foreach ( $values as $token => $value ) {
		if ( false !== strpos( $text, $token ) ) {
			$found = true;
			break;
		}
	}
	if ( ! $found ) {
		return $text;
	}
	$missing = static function ( $part ) use ( $values ) {
		foreach ( $values as $token => $value ) {
			if ( '' === $value && false !== strpos( $part, $token ) ) {
				return true;
			}
		}
		return false;
	};
	if ( $whole ) {
		return $missing( $text ) ? '' : strtr( $text, $values );
	}
	$keep_sentences = static function ( $part ) use ( $missing ) {
		$sentences = preg_split( '/(?<=[.!?])\s+/u', trim( $part ) );
		return trim( implode( ' ', array_filter( $sentences, static function ( $sentence ) use ( $missing ) {
			return '' !== trim( $sentence ) && ! $missing( $sentence );
		} ) ) );
	};
	$lines = array();
	foreach ( preg_split( '/\r\n|\r|\n/', $text ) as $line ) {
		if ( ! $missing( $line ) ) {
			$lines[] = $line;
			continue;
		}
		$parts = explode( '|', $line );
		if ( count( $parts ) > 1 ) {
			if ( $missing( $parts[0] ) ) {
				continue;
			}
			foreach ( $parts as $i => $part ) {
				$parts[ $i ] = $i ? $keep_sentences( $part ) : trim( $part );
			}
			// Drop parts that emptied out, so no line ends in a bare "|".
			$parts   = array_merge( array( $parts[0] ), array_filter( array_slice( $parts, 1 ), 'strlen' ) );
			$lines[] = implode( ' | ', $parts );
		} else {
			$kept = $keep_sentences( $line );
			if ( '' !== $kept ) {
				$lines[] = $kept;
			}
		}
	}
	return strtr( implode( "\n", $lines ), $values );
}

/**
 * Inline SVG icons. Static markup, safe to echo.
 *
 * @param string $name Icon name.
 * @param int    $size Width and height in px.
 * @return string
 */
function encantees_icon( $name, $size = 20 ) {
	$paths = array(
		'arrow-right' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'arrow-left'  => '<path d="M19 12H5M11 6l-6 6 6 6"/>',
		'plus'        => '<path d="M12 5v14M5 12h14"/>',
		'search'      => '<circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/>',
		'user'        => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/>',
		'menu'        => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'close'       => '<path d="M6 6l12 12M18 6L6 18"/>',
		'check'       => '<path d="M5 12.5l4.5 4.5L19 7.5"/>',
		'shield'      => '<path d="M12 3l7 3v5c0 5-3.5 8.5-7 10-3.5-1.5-7-5-7-10V6l7-3z"/><path d="M8.5 12l2.5 2.5 4.5-5"/>',
		'card'        => '<rect x="3" y="6" width="18" height="13" rx="2"/><path d="M3 10h18M7 15h3"/>',
		'truck'       => '<path d="M3 7h11v9H3zM14 10h4l3 3v3h-7z"/><circle cx="7" cy="17.5" r="1.5"/><circle cx="17" cy="17.5" r="1.5"/>',
		'return'      => '<path d="M4 4v6h6"/><path d="M5.5 15a7 7 0 1 0 1.6-7.3L4 10"/>',
		'drop'        => '<path d="M12 3c3 4 6 7.5 6 11a6 6 0 0 1-12 0c0-3.5 3-7 6-11z"/>',
		'bag'         => '<path d="M6 8h12l-1 12H7L6 8z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/>',
		'box'         => '<path d="M3 8l9-5 9 5v8l-9 5-9-5z"/><path d="M3 8l9 5 9-5M12 13v8"/>',
		'chat'        => '<path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/>',
		'chevron'     => '<path d="M6 9l6 6 6-6"/>',
		'minus'       => '<path d="M5 12h14"/>',
		'star'        => '<path d="M12 3l2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1-4.4-4.3 6.1-.9z"/>',
	);
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}
	return sprintf(
		'<svg class="enc-icon" width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%2$s</svg>',
		absint( $size ),
		$paths[ $name ]
	);
}

/**
 * The scent quiz's three questions (home page section and the shop's quiz band).
 * Each option: value, label, short hint.
 *
 * @return array[]
 */
function encantees_quiz_questions() {
	return array(
		array(
			'text' => __( 'Who is it for?', 'encantees' ),
			'opts' => array(
				array( 'men', __( 'For him', 'encantees' ), __( 'Woody, spicy and fresh', 'encantees' ) ),
				array( 'women', __( 'For her', 'encantees' ), __( 'Floral, sweet and soft', 'encantees' ) ),
				array( 'unisex', __( 'For anyone', 'encantees' ), __( 'Unisex favourites', 'encantees' ) ),
				array( 'gift', __( 'It’s a gift', 'encantees' ), __( 'Boxed and ready to give', 'encantees' ) ),
			),
		),
		array(
			'text' => __( 'Pick a vibe.', 'encantees' ),
			'opts' => array(
				array( 'fresh', __( 'Fresh and clean', 'encantees' ), __( 'Citrus, sea air, green', 'encantees' ) ),
				array( 'woody', __( 'Warm and woody', 'encantees' ), __( 'Sandalwood, cedar, vetiver', 'encantees' ) ),
				array( 'floral', __( 'Soft and floral', 'encantees' ), __( 'Rose, jasmine, tuberose', 'encantees' ) ),
				array( 'spicy', __( 'Bold and spicy', 'encantees' ), __( 'Saffron, amber, oud', 'encantees' ) ),
			),
		),
		array(
			'text' => __( 'What’s your budget?', 'encantees' ),
			'opts' => array(
				/* translators: %s: price. */
				array( '0-999', sprintf( __( 'Under %s', 'encantees' ), encantees_money( 1000 ) ), __( 'Everyday favourites', 'encantees' ) ),
				array( '1000-1999', encantees_money( 1000 ) . ' – ' . encantees_money( 1999 ), __( 'Our bestsellers', 'encantees' ) ),
				/* translators: %s: price. */
				array( '2000-', sprintf( __( '%s and above', 'encantees' ), encantees_money( 2000 ) ), __( 'For the days that matter', 'encantees' ) ),
				array( 'any', __( 'No limit', 'encantees' ), __( 'Show me the best', 'encantees' ) ),
			),
		),
	);
}

/**
 * What the quiz needs to know about each perfume to pick a match: who it's for (category),
 * its moods (tags) and price. Read by main.js.
 *
 * @param WC_Product[] $products Perfumes to choose from, best first.
 * @return array[]
 */
function encantees_quiz_data( $products ) {
	$moods = array_keys( encantees_moods() );
	$data  = array();
	foreach ( $products as $product ) {
		if ( ! $product instanceof WC_Product ) {
			continue;
		}
		$id   = $product->get_id();
		$cats = wp_get_post_terms( $id, 'product_cat', array( 'fields' => 'slugs' ) );
		$tags = wp_get_post_terms( $id, 'product_tag', array( 'fields' => 'slugs' ) );
		$cats = is_wp_error( $cats ) ? array() : $cats;
		$tags = is_wp_error( $tags ) ? array() : $tags;
		$img  = wp_get_attachment_image_url( $product->get_image_id(), 'woocommerce_thumbnail' );
		$buy  = $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock();

		$data[] = array(
			'id'        => $id,
			'name'      => encantees_product_name( $product ),
			'brand'     => encantees_product_brand( $product ),
			'pitch'     => encantees_product_pitch( $product ),
			'price'     => (float) wc_get_price_to_display( $product ),
			'priceHtml' => wp_kses_post( $product->get_price_html() ),
			'url'       => $product->get_permalink(),
			'img'       => $img ? $img : wc_placeholder_img_src( 'woocommerce_thumbnail' ),
			'cart'      => $buy ? $product->add_to_cart_url() : '',
			'ajax'      => $buy && $product->supports( 'ajax_add_to_cart' ),
			'sku'       => $product->get_sku(),
			'for'       => array_values( array_intersect( $cats, array( 'men', 'women', 'unisex' ) ) ),
			'gift'      => in_array( 'gifts', $cats, true ),
			'moods'     => array_values( array_intersect( $tags, $moods ) ),
		);
	}
	return $data;
}

/**
 * Perfumes the shop's quiz band chooses from: the open category or mood, or the whole shop.
 *
 * @param WP_Term|null $term Category or tag being viewed.
 * @return WC_Product[]
 */
function encantees_quiz_collection( $term = null ) {
	if ( ! $term instanceof WP_Term ) {
		return encantees_get_bestsellers( 60 );
	}
	$ids = get_posts(
		array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => 60,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'meta_key'       => 'total_sales', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'orderby'        => array(
				'meta_value_num' => 'DESC',
				'date'           => 'DESC',
			),
			'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				'relation' => 'AND',
				encantees_visibility_tax_query(),
				array(
					'taxonomy' => $term->taxonomy,
					'field'    => 'term_id',
					'terms'    => array( $term->term_id ),
				),
			),
		)
	);
	$products = array_values( array_filter( array_map( 'wc_get_product', $ids ) ) );
	return $products ? $products : encantees_get_bestsellers( 60 );
}

/**
 * Text of the logo image, for screen readers.
 *
 * @return string
 */
function encantees_logo_alt() {
	return (string) apply_filters( 'encantees_logo_alt', __( 'Encantess, luxury fragrances', 'encantees' ) );
}

/**
 * Shop page URL, or the home page if WooCommerce is off.
 *
 * @return string
 */
function encantees_shop_url() {
	if ( function_exists( 'wc_get_page_permalink' ) ) {
		return wc_get_page_permalink( 'shop' );
	}
	return home_url( '/' );
}

/**
 * Link to a term by slug, or '' when the term does not exist.
 *
 * @param string $slug     Term slug.
 * @param string $taxonomy Taxonomy.
 * @return string
 */
function encantees_term_link( $slug, $taxonomy ) {
	if ( ! taxonomy_exists( $taxonomy ) ) {
		return '';
	}
	$term = get_term_by( 'slug', $slug, $taxonomy );
	if ( ! $term ) {
		return '';
	}
	$link = get_term_link( $term );
	return is_wp_error( $link ) ? '' : $link;
}

/**
 * URL of the first published page found among the slugs, or ''.
 *
 * @param string[] $slugs Page slugs to try.
 * @return string
 */
function encantees_page_url( $slugs ) {
	foreach ( (array) $slugs as $slug ) {
		$page = get_page_by_path( $slug );
		if ( $page && 'publish' === $page->post_status ) {
			return get_permalink( $page );
		}
	}
	return '';
}

/**
 * Lines of a textarea setting.
 *
 * @param string $key Setting key.
 * @return string[]
 */
function encantees_lines( $key ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) encantees_mod( $key ) ) ) ) );
}

/* -------------------------------------------------------------------------
 * Products
 * ---------------------------------------------------------------------- */

/**
 * Brand name of a product. Looks at WooCommerce Brands, then a "brand" attribute, then the Scent profile field.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function encantees_product_brand( $product ) {
	$id = $product->get_parent_id() ? $product->get_parent_id() : $product->get_id();

	foreach ( array( 'product_brand', 'pwb-brand' ) as $taxonomy ) {
		if ( taxonomy_exists( $taxonomy ) ) {
			$terms = get_the_terms( $id, $taxonomy );
			if ( $terms && ! is_wp_error( $terms ) ) {
				return $terms[0]->name;
			}
		}
	}

	$attribute = $product->get_attribute( 'pa_brand' );
	if ( '' === $attribute ) {
		$attribute = $product->get_attribute( 'brand' );
	}
	if ( '' !== $attribute ) {
		$parts = explode( ',', $attribute );
		return trim( $parts[0] );
	}

	return (string) get_post_meta( $id, '_enc_brand', true );
}

/**
 * Short display name (Scent profile field) or the product title.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function encantees_product_name( $product ) {
	$short = (string) $product->get_meta( '_enc_short_name' );
	return '' !== $short ? $short : $product->get_name();
}

/**
 * Subtitle such as "Eau de Parfum · 100 ml".
 *
 * @param WC_Product $product Product.
 * @return string
 */
function encantees_product_subtitle( $product ) {
	return (string) $product->get_meta( '_enc_subtitle' );
}

/**
 * Top, heart and base notes with their descriptions.
 *
 * Each note comes from the Scent profile tab, or else from a product attribute named
 * "Top notes", "Heart notes" (or "Middle notes") or "Base notes" (Product data → Attributes).
 *
 * @param WC_Product $product Product.
 * @return array
 */
function encantees_product_notes( $product ) {
	$from_attributes = null;
	$notes           = array();
	foreach ( array( 'top', 'heart', 'base' ) as $stage ) {
		$note = trim( (string) $product->get_meta( '_enc_' . $stage . '_note' ) );
		if ( '' === $note ) {
			if ( null === $from_attributes ) {
				$from_attributes = encantees_attribute_notes( $product );
			}
			$note = isset( $from_attributes[ $stage ] ) ? $from_attributes[ $stage ] : '';
		}
		$notes[ $stage ] = array(
			'note' => $note,
			'desc' => (string) $product->get_meta( '_enc_' . $stage . '_desc' ),
		);
	}
	return $notes;
}

/**
 * Which layer an attribute name means: "Top notes" → top, "Heart notes" or "Middle notes" → heart,
 * "Base notes" → base. Anything else → ''.
 *
 * @param string $label Attribute name.
 * @return string
 */
function encantees_note_stage( $label ) {
	$label = strtolower( $label );
	if ( false === strpos( $label, 'note' ) ) {
		return '';
	}
	if ( preg_match( '/\b(top|head|opening)\b/', $label ) ) {
		return 'top';
	}
	if ( preg_match( '/\b(heart|middle|mid)\b/', $label ) ) {
		return 'heart';
	}
	if ( preg_match( '/\b(base|dry ?down)\b/', $label ) ) {
		return 'base';
	}
	return '';
}

/**
 * Notes taken from the product's attributes, e.g. "Top Notes: Plum | Raspberry | Bergamot".
 *
 * @param WC_Product $product Product (a size uses its main product's attributes).
 * @return array Stage => "Plum, Raspberry, Bergamot".
 */
function encantees_attribute_notes( $product ) {
	$source = $product->get_parent_id() ? wc_get_product( $product->get_parent_id() ) : $product;
	$found  = array();
	if ( ! $source ) {
		return $found;
	}
	foreach ( $source->get_attributes() as $attribute ) {
		if ( ! $attribute instanceof WC_Product_Attribute || $attribute->get_variation() ) {
			continue;
		}
		$stage = encantees_note_stage( wc_attribute_label( $attribute->get_name(), $source ) );
		if ( '' === $stage || isset( $found[ $stage ] ) ) {
			continue;
		}
		$values = encantees_attribute_values( $source, $attribute );
		if ( $values ) {
			$found[ $stage ] = implode( ', ', $values );
		}
	}
	return $found;
}

/**
 * An attribute's values as plain text.
 *
 * @param WC_Product           $product   Product.
 * @param WC_Product_Attribute $attribute Attribute.
 * @return string[]
 */
function encantees_attribute_values( $product, $attribute ) {
	$values = $attribute->is_taxonomy()
		? wc_get_product_terms( $product->get_id(), $attribute->get_name(), array( 'fields' => 'names' ) )
		: $attribute->get_options();
	return array_values( array_filter( array_map( 'trim', array_map( 'wp_strip_all_tags', (array) $values ) ), 'strlen' ) );
}

/**
 * The product's other attributes (not the notes, not the sizes), for "Details" on the product page.
 * Only attributes ticked "Visible on the product page" show.
 *
 * @param WC_Product $product Product.
 * @return array List of array( label, "value, value" ).
 */
function encantees_product_details( $product ) {
	$rows = array();
	foreach ( $product->get_attributes() as $attribute ) {
		if ( ! $attribute instanceof WC_Product_Attribute || $attribute->get_variation() || ! $attribute->get_visible() ) {
			continue;
		}
		$label = wc_attribute_label( $attribute->get_name(), $product );
		if ( '' !== encantees_note_stage( $label ) ) {
			continue;
		}
		$values = encantees_attribute_values( $product, $attribute );
		if ( $values ) {
			$rows[] = array( $label, implode( ', ', $values ) );
		}
	}
	return $rows;
}

/**
 * One short note per layer (the first of each), for the chips on product cards: "Plum · Orris · Leather".
 *
 * @param WC_Product $product Product.
 * @return string[]
 */
function encantees_note_chips( $product ) {
	$chips = array();
	foreach ( encantees_product_notes( $product ) as $stage ) {
		if ( '' !== $stage['note'] ) {
			$parts   = preg_split( '/\s*[,|]\s*/', $stage['note'] );
			$chips[] = trim( $parts[0] );
		}
	}
	return array_values( array_filter( $chips, 'strlen' ) );
}

/**
 * One-line pitch: Scent profile field, else the short description.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function encantees_product_pitch( $product ) {
	$pitch = (string) $product->get_meta( '_enc_pitch' );
	if ( '' === $pitch ) {
		// A real ellipsis, not the &hellip; entity: the scent quiz shows this as plain text.
		$pitch = wp_trim_words( wp_strip_all_tags( $product->get_short_description() ), 22, '…' );
	}
	return $pitch;
}

/**
 * Biggest discount on a product, as a whole percent. 0 when not on sale.
 *
 * @param WC_Product $product Product.
 * @return int
 */
function encantees_sale_percent( $product ) {
	if ( ! $product->is_on_sale() ) {
		return 0;
	}
	$best = 0;
	if ( $product->is_type( 'variable' ) ) {
		$prices = $product->get_variation_prices();
		foreach ( $prices['regular_price'] as $variation_id => $regular ) {
			$sale = isset( $prices['sale_price'][ $variation_id ] ) ? (float) $prices['sale_price'][ $variation_id ] : 0;
			if ( (float) $regular > 0 && $sale > 0 && $sale < (float) $regular ) {
				$best = max( $best, ( (float) $regular - $sale ) / (float) $regular * 100 );
			}
		}
	} else {
		$regular = (float) $product->get_regular_price();
		$sale    = (float) $product->get_sale_price();
		if ( $regular > 0 && $sale > 0 && $sale < $regular ) {
			$best = ( $regular - $sale ) / $regular * 100;
		}
	}
	return (int) round( $best );
}

/**
 * Sale badge markup, e.g. "−40%".
 *
 * @param WC_Product $product Product.
 * @param string     $class   Extra class.
 * @return string
 */
function encantees_sale_badge( $product, $class = '' ) {
	$percent = encantees_sale_percent( $product );
	if ( ! $percent ) {
		return '';
	}
	return sprintf(
		'<span class="enc-badge %1$s"><span class="screen-reader-text">%2$s</span><span aria-hidden="true">−%3$d%%</span></span>',
		esc_attr( $class ),
		/* translators: %d: discount percent. */
		esc_html( sprintf( __( '%d percent off', 'encantees' ), $percent ) ),
		$percent
	);
}

/**
 * Add-to-cart button. AJAX for simple products, a link to the product for the rest.
 *
 * @param WC_Product $product Product.
 * @param array      $args    class, label, icon, icon_only.
 */
function encantees_add_to_cart_button( $product, $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'class'     => 'enc-btn enc-btn--navy',
			'label'     => __( 'Add to cart', 'encantees' ),
			'icon'      => '',
			'icon_only' => false,
		)
	);

	$name = encantees_product_name( $product );
	$icon = $args['icon'] ? encantees_icon( $args['icon'], 20 ) : '';

	if ( $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock() ) {
		$label   = $args['icon_only'] ? '<span class="screen-reader-text">' . esc_html( $args['label'] ) . '</span>' : '<span>' . wp_kses_post( $args['label'] ) . '</span>';
		$classes = $args['class'] . ' add_to_cart_button';
		if ( $product->supports( 'ajax_add_to_cart' ) ) {
			$classes .= ' ajax_add_to_cart';
		}
		printf(
			'<a href="%1$s" data-quantity="1" data-product_id="%2$d" data-product_sku="%3$s" class="%4$s" aria-label="%5$s" rel="nofollow">%6$s%7$s</a>',
			esc_url( $product->add_to_cart_url() ),
			absint( $product->get_id() ),
			esc_attr( $product->get_sku() ),
			esc_attr( $classes ),
			/* translators: %s: product name. */
			esc_attr( sprintf( __( 'Add %s to your cart', 'encantees' ), $name ) ),
			$label, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
			$icon   // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG.
		);
		return;
	}

	if ( $product->is_in_stock() ) {
		$text = $args['icon_only'] ? '<span class="screen-reader-text">' . esc_html__( 'Choose options', 'encantees' ) . '</span>' : '<span>' . esc_html__( 'Choose options', 'encantees' ) . '</span>';
		printf(
			'<a href="%1$s" class="%2$s" aria-label="%3$s">%4$s%5$s</a>',
			esc_url( $product->get_permalink() ),
			esc_attr( $args['class'] ),
			/* translators: %s: product name. */
			esc_attr( sprintf( __( 'Choose options for %s', 'encantees' ), $name ) ),
			$text, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
			$args['icon_only'] ? encantees_icon( 'arrow-right', 20 ) : '' // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG.
		);
		return;
	}

	printf(
		'<span class="%1$s is-disabled" aria-disabled="true">%2$s</span>',
		esc_attr( $args['icon_only'] ? 'enc-soldout' : $args['class'] ),
		esc_html__( 'Sold out', 'encantees' )
	);
}

/**
 * Header cart count. Replaced by WooCommerce cart fragments after AJAX add-to-cart.
 *
 * @return string
 */
function encantees_cart_count() {
	$count = 0;
	if ( function_exists( 'WC' ) && WC()->cart ) {
		$count = WC()->cart->get_cart_contents_count();
	}
	return '<span class="enc-cart__count">' . esc_html( number_format_i18n( $count ) ) . '</span>';
}

/**
 * Product for the "scent story" section: the chosen one, else the newest product with notes filled in.
 *
 * @return WC_Product|null
 */
function encantees_get_story_product() {
	if ( ! function_exists( 'wc_get_product' ) ) {
		return null;
	}
	$id = absint( encantees_mod( 'story_product' ) );
	if ( $id ) {
		$product = wc_get_product( $id );
		if ( $product && 'publish' === $product->get_status() ) {
			return $product;
		}
	}
	$found = get_posts(
		array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- one small query on the home page.
				array(
					'key'     => '_enc_top_note',
					'value'   => '',
					'compare' => '!=',
				),
			),
		)
	);
	return $found ? wc_get_product( $found[0] ) : null;
}

/**
 * Visible products ordered by sales.
 *
 * @param int $limit How many.
 * @return WC_Product[]
 */
function encantees_get_bestsellers( $limit = 8 ) {
	if ( ! function_exists( 'wc_get_product' ) ) {
		return array();
	}
	$ids = get_posts(
		array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => max( 1, absint( $limit ) ),
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'meta_key'       => 'total_sales', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'orderby'        => array(
				'meta_value_num' => 'DESC',
				'date'           => 'DESC',
			),
			'tax_query'      => array( encantees_visibility_tax_query() ), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
		)
	);

	return array_values( array_filter( array_map( 'wc_get_product', $ids ) ) );
}

/**
 * The five moods. Products are matched by product tag (fresh, woody, floral, spicy, oud).
 *
 * @return array
 */
function encantees_moods() {
	$moods = array(
		'fresh'  => array(
			'label' => __( 'Fresh', 'encantees' ),
			'text'  => __( 'Citrus, sea air and green leaves. Clean, bright and easy to wear every day.', 'encantees' ),
			'notes' => array( __( 'Bergamot', 'encantees' ), __( 'Sea salt', 'encantees' ), __( 'Green tea', 'encantees' ) ),
			'tone'  => 'light',
		),
		'woody'  => array(
			'label' => __( 'Woody', 'encantees' ),
			'text'  => __( 'Sandalwood, cedar and vetiver. Warm, grounded and smooth from morning to night.', 'encantees' ),
			'notes' => array( __( 'Sandalwood', 'encantees' ), __( 'Cedar', 'encantees' ), __( 'Vetiver', 'encantees' ) ),
			'tone'  => 'navy',
		),
		'floral' => array(
			'label' => __( 'Floral', 'encantees' ),
			'text'  => __( 'Rose, jasmine and tuberose. Soft, romantic and elegant.', 'encantees' ),
			'notes' => array( __( 'Rose', 'encantees' ), __( 'Jasmine', 'encantees' ), __( 'Tuberose', 'encantees' ) ),
			'tone'  => 'blush',
		),
		'spicy'  => array(
			'label' => __( 'Spicy', 'encantees' ),
			'text'  => __( 'Saffron, cardamom and pepper. Bold, warm and made for evenings.', 'encantees' ),
			'notes' => array( __( 'Saffron', 'encantees' ), __( 'Cardamom', 'encantees' ), __( 'Pink pepper', 'encantees' ) ),
			'tone'  => 'gold',
		),
		'oud'    => array(
			'label' => __( 'Oud', 'encantees' ),
			'text'  => __( 'Rich oud, amber and resin. Deep, smoky and luxurious.', 'encantees' ),
			'notes' => array( __( 'Oud', 'encantees' ), __( 'Amber', 'encantees' ), __( 'Incense', 'encantees' ) ),
			'tone'  => 'ink',
		),
	);

	/**
	 * Filter the home page moods.
	 *
	 * @param array $moods Moods keyed by product tag slug.
	 */
	return apply_filters( 'encantees_moods', $moods );
}

/**
 * The product's mood: the first of its tags that is one of the moods.
 *
 * @param WC_Product $product Product.
 * @return array Empty, or slug and label.
 */
function encantees_product_mood( $product ) {
	$id    = $product->get_parent_id() ? $product->get_parent_id() : $product->get_id();
	$moods = encantees_moods();
	$tags  = get_the_terms( $id, 'product_tag' );
	if ( ! $tags || is_wp_error( $tags ) ) {
		return array();
	}
	foreach ( $tags as $tag ) {
		if ( isset( $moods[ $tag->slug ] ) ) {
			return array(
				'slug'  => $tag->slug,
				'label' => $moods[ $tag->slug ]['label'],
			);
		}
	}
	return array();
}

/**
 * The product's main category: men, women or unisex first, else its first real category.
 *
 * @param WC_Product $product Product.
 * @return WP_Term|null
 */
function encantees_product_main_cat( $product ) {
	$id    = $product->get_parent_id() ? $product->get_parent_id() : $product->get_id();
	$terms = get_the_terms( $id, 'product_cat' );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return null;
	}
	foreach ( array( 'men', 'women', 'unisex' ) as $slug ) {
		foreach ( $terms as $term ) {
			if ( $slug === $term->slug ) {
				return $term;
			}
		}
	}
	$default = (int) get_option( 'default_product_cat' );
	foreach ( $terms as $term ) {
		if ( (int) $term->term_id !== $default ) {
			return $term;
		}
	}
	return null;
}

/**
 * Who the perfume is for, as a short label: "For men", "For women", "Unisex" or the category name.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function encantees_product_audience( $product ) {
	$term = encantees_product_main_cat( $product );
	if ( ! $term ) {
		return '';
	}
	$labels = array(
		'men'    => __( 'For men', 'encantees' ),
		'women'  => __( 'For women', 'encantees' ),
		'unisex' => __( 'Unisex', 'encantees' ),
	);
	return isset( $labels[ $term->slug ] ) ? $labels[ $term->slug ] : $term->name;
}

/**
 * Times of day a perfume can be worn.
 *
 * @return array
 */
function encantees_best_worn_options() {
	return array(
		'day'     => __( 'Day', 'encantees' ),
		'evening' => __( 'Evening', 'encantees' ),
		'night'   => __( 'Night', 'encantees' ),
	);
}

/**
 * The "Best worn" times ticked for a product.
 *
 * @param WC_Product $product Product.
 * @return string[] Keys from encantees_best_worn_options().
 */
function encantees_product_best_worn( $product ) {
	$raw = (string) $product->get_meta( '_enc_best_worn' );
	if ( '' === $raw ) {
		return array();
	}
	return array_values( array_intersect( array_keys( encantees_best_worn_options() ), array_map( 'trim', explode( ',', $raw ) ) ) );
}

/**
 * Bottle size in ml, read from the subtitle (e.g. "Eau de Parfum · 100 ml"). 0 when there is none.
 *
 * @param WC_Product $product Product.
 * @return float
 */
function encantees_product_ml( $product ) {
	if ( preg_match( '/(\d+(?:[.,]\d+)?)\s*ml\b/i', encantees_product_subtitle( $product ), $match ) ) {
		return (float) str_replace( ',', '.', $match[1] );
	}
	return 0;
}

/**
 * How many shop products are in a category and mood (either may be empty). Cached until a product changes.
 *
 * @param string $cat  Category slug or ''.
 * @param string $mood Mood (tag) slug or ''.
 * @return int
 */
function encantees_shop_count( $cat, $mood ) {
	$key    = 'enc_cnt_' . (int) get_option( 'encantees_counts_ver', 1 ) . '_' . md5( $cat . '|' . $mood );
	$cached = get_transient( $key );
	if ( false !== $cached ) {
		return (int) $cached;
	}
	$tax = array( 'relation' => 'AND', encantees_visibility_tax_query() );
	if ( $cat ) {
		$tax[] = array(
			'taxonomy' => 'product_cat',
			'field'    => 'slug',
			'terms'    => $cat,
		);
	}
	if ( $mood ) {
		$tax[] = array(
			'taxonomy' => 'product_tag',
			'field'    => 'slug',
			'terms'    => $mood,
		);
	}
	$query = new WP_Query(
		array(
			'post_type'              => 'product',
			'post_status'            => 'publish',
			'posts_per_page'         => 1,
			'fields'                 => 'ids',
			'tax_query'              => $tax, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- cached.
			'ignore_sticky_posts'    => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
		)
	);
	$count = (int) $query->found_posts;
	set_transient( $key, $count, 12 * HOUR_IN_SECONDS );
	return $count;
}

/**
 * Forget the cached shop counts (called when a product changes).
 */
function encantees_forget_shop_counts() {
	update_option( 'encantees_counts_ver', (int) get_option( 'encantees_counts_ver', 1 ) + 1, false );
}

/**
 * Is this product something a shopper can add with one click (simple, purchasable, in stock)?
 *
 * @param WC_Product $product Product.
 * @return bool
 */
function encantees_is_quick_buy( $product ) {
	return $product && $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock();
}

/**
 * Plain-text price, e.g. ₹1,000, for labels.
 *
 * @param float $amount Amount.
 * @return string
 */
function encantees_money( $amount ) {
	if ( ! function_exists( 'wc_price' ) ) {
		return (string) $amount;
	}
	return html_entity_decode( wp_strip_all_tags( wc_price( $amount, array( 'decimals' => 0 ) ) ), ENT_QUOTES, 'UTF-8' );
}

/**
 * Visibility filter shared by the product queries (hides hidden and, if set, out-of-stock products).
 *
 * @return array A tax_query clause.
 */
function encantees_visibility_tax_query() {
	$visibility = wc_get_product_visibility_term_ids();
	$exclude    = array( $visibility['exclude-from-catalog'] );
	if ( 'yes' === get_option( 'woocommerce_hide_out_of_stock_items' ) ) {
		$exclude[] = $visibility['outofstock'];
	}
	return array(
		'taxonomy' => 'product_visibility',
		'field'    => 'term_taxonomy_id',
		'terms'    => array_filter( $exclude ),
		'operator' => 'NOT IN',
	);
}

/**
 * Product for "Deal of the day": the one picked in the Customizer, else the biggest discount on sale.
 *
 * @return WC_Product|null
 */
function encantees_get_deal_product() {
	if ( ! function_exists( 'wc_get_product' ) ) {
		return null;
	}
	$id = absint( encantees_mod( 'deal_product' ) );
	if ( $id ) {
		$product = wc_get_product( $id );
		if ( $product && 'publish' === $product->get_status() ) {
			return $product;
		}
	}
	$best    = null;
	$percent = 0;
	foreach ( wc_get_product_ids_on_sale() as $sale_id ) {
		$product = wc_get_product( $sale_id );
		if ( $product && $product->is_type( 'variation' ) ) {
			$product = wc_get_product( $product->get_parent_id() );
		}
		if ( ! $product || 'publish' !== $product->get_status() || ! $product->is_visible() ) {
			continue;
		}
		$p = encantees_sale_percent( $product );
		if ( $p > $percent ) {
			$best    = $product;
			$percent = $p;
		}
	}
	return $best;
}

/**
 * When the deal ends. Order: the Customizer date, the product's scheduled sale end, else midnight (site time).
 *
 * @param WC_Product $product Product.
 * @return array mode (date|midnight) and timestamp (for mode date).
 */
function encantees_deal_end( $product ) {
	$now = time();
	$set = trim( (string) encantees_mod( 'deal_ends' ) );
	if ( '' !== $set ) {
		try {
			$date = new DateTime( $set, wp_timezone() );
			if ( $date->getTimestamp() > $now ) {
				return array(
					'mode'      => 'date',
					'timestamp' => $date->getTimestamp(),
				);
			}
		} catch ( Exception $e ) { // phpcs:ignore Generic.CodeAnalysis.EmptyStatement.DetectedCatch -- fall through to the next option.
		}
	}
	$sale_end = $product->get_date_on_sale_to();
	if ( $sale_end && $sale_end->getTimestamp() > $now ) {
		return array(
			'mode'      => 'date',
			'timestamp' => $sale_end->getTimestamp(),
		);
	}
	return array(
		'mode'      => 'midnight',
		'timestamp' => 0,
	);
}

/**
 * Price ranges for "Shop by budget".
 *
 * @return array[]
 */
function encantees_budget_ranges() {
	$ranges = array(
		array(
			'min'    => 0,
			'max'    => 999.99,
			/* translators: %s: price. */
			'tab'    => sprintf( __( 'Under %s', 'encantees' ), encantees_money( 1000 ) ),
			'kicker' => __( 'Under', 'encantees' ),
			'big'    => encantees_money( 1000 ),
			'text'   => __( 'Everyday favourites, easy on the wallet.', 'encantees' ),
			/* translators: %s: price. */
			'cta'    => sprintf( __( 'See all under %s', 'encantees' ), encantees_money( 1000 ) ),
		),
		array(
			'min'    => 1000,
			'max'    => 1999.99,
			'tab'    => encantees_money( 1000 ) . ' – ' . encantees_money( 1999 ),
			/* translators: %s: price. */
			'kicker' => sprintf( __( '%s to', 'encantees' ), encantees_money( 1000 ) ),
			'big'    => encantees_money( 1999 ),
			'text'   => __( 'Our bestsellers at sale prices.', 'encantees' ),
			'cta'    => __( 'See all in this range', 'encantees' ),
		),
		array(
			'min'    => 2000,
			'max'    => 0,
			/* translators: %s: price. */
			'tab'    => sprintf( __( '%s+', 'encantees' ), encantees_money( 2000 ) ),
			'kicker' => __( 'From', 'encantees' ),
			'big'    => encantees_money( 2000 ),
			'text'   => __( 'Our richest blends, for the days that matter.', 'encantees' ),
			/* translators: %s: price. */
			'cta'    => sprintf( __( 'See all from %s', 'encantees' ), encantees_money( 2000 ) ),
		),
	);

	/**
	 * Filter the budget ranges. max 0 means no upper limit.
	 *
	 * @param array $ranges Ranges.
	 */
	return apply_filters( 'encantees_budget_ranges', $ranges );
}

/**
 * Bestselling visible products whose price is in a range.
 *
 * @param float $min   Lowest price.
 * @param float $max   Highest price, 0 for no limit.
 * @param int   $limit How many.
 * @return WC_Product[]
 */
function encantees_get_products_by_price( $min, $max, $limit = 3 ) {
	if ( ! function_exists( 'wc_get_product' ) ) {
		return array();
	}
	$price = $max > 0
		? array(
			'key'     => '_price',
			'value'   => array( (float) $min, (float) $max ),
			'compare' => 'BETWEEN',
			'type'    => 'DECIMAL(10,2)',
		)
		: array(
			'key'     => '_price',
			'value'   => (float) $min,
			'compare' => '>=',
			'type'    => 'DECIMAL(10,2)',
		);

	$ids = get_posts(
		array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => max( 1, absint( $limit ) ),
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'meta_key'       => 'total_sales', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'orderby'        => array(
				'meta_value_num' => 'DESC',
				'date'           => 'DESC',
			),
			'meta_query'     => array( $price ), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
			'tax_query'      => array( encantees_visibility_tax_query() ), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
		)
	);
	return array_values( array_filter( array_map( 'wc_get_product', $ids ) ) );
}

/**
 * Two different one-click products for "Build your duo": the Customizer picks, else the top bestsellers.
 *
 * @return WC_Product[] Zero or two products.
 */
function encantees_get_duo_products() {
	if ( ! function_exists( 'wc_get_product' ) ) {
		return array();
	}
	$picked = array();
	foreach ( array( 'duo_product_1', 'duo_product_2' ) as $key ) {
		$product = wc_get_product( absint( encantees_mod( $key ) ) );
		if ( encantees_is_quick_buy( $product ) && 'publish' === $product->get_status() && ! isset( $picked[ $product->get_id() ] ) ) {
			$picked[ $product->get_id() ] = $product;
		}
	}
	if ( count( $picked ) < 2 ) {
		// Filled automatically: leave out the deal-of-the-day perfume first, so it isn't shown twice in a row.
		$deal       = encantees_mod( 'show_deal' ) ? encantees_get_deal_product() : null;
		$deal_id    = ( $deal && $deal->is_on_sale() ) ? $deal->get_id() : 0;
		$candidates = encantees_get_bestsellers( 12 );
		foreach ( array( true, false ) as $skip_deal ) {
			foreach ( $candidates as $product ) {
				if ( count( $picked ) >= 2 ) {
					break 2;
				}
				if ( $skip_deal && $product->get_id() === $deal_id ) {
					continue;
				}
				if ( encantees_is_quick_buy( $product ) && ! isset( $picked[ $product->get_id() ] ) ) {
					$picked[ $product->get_id() ] = $product;
				}
			}
		}
	}
	return count( $picked ) >= 2 ? array_slice( array_values( $picked ), 0, 2 ) : array();
}

/**
 * "Why Encantees" reasons from the Customizer, one per line: "Title | Text".
 *
 * @return array[] Each item has title and text.
 */
function encantees_why_items() {
	$items = array();
	foreach ( encantees_lines( 'why_items' ) as $line ) {
		$parts = array_map( 'trim', explode( '|', $line, 2 ) );
		if ( '' === $parts[0] ) {
			continue;
		}
		$items[] = array(
			'title' => $parts[0],
			'text'  => isset( $parts[1] ) ? $parts[1] : '',
		);
	}
	return $items;
}

/**
 * Steps of "How it's made", from the setting: one per line, Title | Short line | Text | Fact.
 *
 * @return array[] Each item has title, short, text and fact.
 */
function encantees_making_steps() {
	$steps = array();
	foreach ( encantees_lines( 'making_steps' ) as $line ) {
		$parts = array_pad( array_map( 'trim', explode( '|', $line, 4 ) ), 4, '' );
		if ( '' === $parts[0] ) {
			continue;
		}
		$steps[] = array(
			'title' => $parts[0],
			'short' => $parts[1],
			'text'  => $parts[2],
			'fact'  => $parts[3],
		);
	}
	return $steps;
}

/**
 * How full the bottle is at a step of "How it's made": it fills up to the last-but-one step.
 *
 * @param int $index Step index, from 0.
 * @param int $count Number of steps.
 * @return float 0 to 1.
 */
function encantees_making_level( $index, $count ) {
	if ( $count <= 1 || $index >= $count - 1 ) {
		return 1.0;
	}
	return min( 1.0, ( $index + 1 ) / ( $count - 1 ) );
}

/**
 * Split a textarea setting into rows of "A | B" (or more parts).
 *
 * @param string $key   Setting key.
 * @param int    $parts How many parts a row has.
 * @return array[] Rows of trimmed strings, each padded to $parts.
 */
function encantees_pipe_rows( $key, $parts = 2 ) {
	$rows = array();
	foreach ( encantees_lines( $key ) as $line ) {
		$row = array_pad( array_map( 'trim', explode( '|', $line, $parts ) ), $parts, '' );
		if ( '' !== $row[0] ) {
			$rows[] = $row;
		}
	}
	return $rows;
}

/**
 * Key facts on the About page. {perfumes} and {steps} are counted for you.
 *
 * @return array[] Each item has value and label.
 */
function encantees_about_facts() {
	$perfumes = '';
	if ( post_type_exists( 'product' ) ) {
		$counts   = wp_count_posts( 'product' );
		$perfumes = isset( $counts->publish ) ? (string) (int) $counts->publish : '';
	}
	$tokens = array(
		'{perfumes}' => $perfumes,
		'{steps}'    => (string) count( encantees_making_steps() ),
	);
	$facts  = array();
	foreach ( encantees_pipe_rows( 'about_facts' ) as $row ) {
		$value = strtr( $row[0], $tokens );
		if ( '' === $value || '0' === $value ) {
			continue;
		}
		$facts[] = array(
			'value' => $value,
			'label' => $row[1],
		);
	}
	return $facts;
}

/**
 * Topics on the contact form: Label | Hint shown in the message box.
 *
 * @return array[] Each item has label and hint.
 */
function encantees_contact_topics() {
	$topics = array();
	foreach ( encantees_pipe_rows( 'contactpage_topics' ) as $row ) {
		$topics[] = array(
			'label' => $row[0],
			'hint'  => $row[1],
		);
	}
	return $topics;
}

/**
 * Quick answers on the Contact page: Question | Answer.
 *
 * @return array[] Each item has q and a.
 */
function encantees_contact_faqs() {
	$faqs = array();
	foreach ( encantees_pipe_rows( 'contactpage_faqs' ) as $row ) {
		if ( '' !== $row[1] ) {
			$faqs[] = array(
				'q' => $row[0],
				'a' => $row[1],
			);
		}
	}
	return $faqs;
}

/**
 * Ways to reach you on the Contact page, from Customize → Contact and social.
 *
 * @return array[] Each item has style, label, title, value, url and external.
 */
function encantees_contact_ways() {
	$ways   = array();
	$digits = preg_replace( '/\D+/', '', (string) encantees_mod( 'whatsapp' ) );
	if ( $digits ) {
		$shown  = ( 12 === strlen( $digits ) && 0 === strpos( $digits, '91' ) )
			? '+91 ' . substr( $digits, 2, 5 ) . ' ' . substr( $digits, 7 )
			: '+' . $digits;
		$ways[] = array(
			'style'    => 'gold',
			'label'    => __( 'WhatsApp · Fastest', 'encantees' ),
			'title'    => __( 'Chat with us', 'encantees' ),
			'value'    => $shown,
			'url'      => encantees_whatsapp_url(),
			'external' => true,
		);
	}
	$email = encantees_mod( 'contact_email' );
	if ( is_email( $email ) ) {
		$ways[] = array(
			'style'    => 'white',
			'label'    => __( 'Email', 'encantees' ),
			'title'    => __( 'Write to us', 'encantees' ),
			'value'    => antispambot( $email ),
			'url'      => 'mailto:' . antispambot( $email ),
			'external' => false,
		);
	}
	$phone = encantees_mod( 'contact_phone' );
	if ( $phone ) {
		$hours  = encantees_mod( 'contact_hours' );
		$ways[] = array(
			'style'    => 'white',
			'label'    => __( 'Phone', 'encantees' ),
			'title'    => __( 'Call us', 'encantees' ),
			'value'    => $hours ? $phone . ' · ' . $hours : $phone,
			'url'      => 'tel:' . preg_replace( '/[^0-9+]/', '', $phone ),
			'external' => false,
		);
	}
	$instagram = encantees_mod( 'instagram' );
	if ( $instagram ) {
		$path   = trim( (string) wp_parse_url( $instagram, PHP_URL_PATH ), '/' );
		$handle = $path ? '@' . strtok( $path, '/' ) : __( 'Instagram', 'encantees' );
		$ways[] = array(
			'style'    => 'navy',
			'label'    => __( 'Instagram', 'encantees' ),
			'title'    => __( 'Message us', 'encantees' ),
			'value'    => $handle,
			'url'      => $instagram,
			'external' => true,
		);
	}
	return $ways;
}

/* -------------------------------------------------------------------------
 * Menus
 * ---------------------------------------------------------------------- */

/**
 * Header menu shown until a menu is assigned to "Main menu (header)".
 */
function encantees_primary_menu_fallback() {
	$shop  = encantees_shop_url();
	$items = array(
		array( __( 'Men', 'encantees' ), encantees_term_link( 'men', 'product_cat' ), '' ),
		array( __( 'Women', 'encantees' ), encantees_term_link( 'women', 'product_cat' ), '' ),
		array( __( 'Unisex', 'encantees' ), encantees_term_link( 'unisex', 'product_cat' ), '' ),
		array( __( 'How it’s made', 'encantees' ), home_url( '/#how-its-made' ), '' ),
		array( __( 'Gifts', 'encantees' ), encantees_term_link( 'gifts', 'product_cat' ), '' ),
		array( __( 'Sale', 'encantees' ), encantees_mod( 'hero_cta_url' ), 'is-sale' ),
	);
	echo '<ul class="enc-menu">';
	foreach ( $items as $item ) {
		printf(
			'<li class="menu-item %1$s"><a href="%2$s">%3$s</a></li>',
			esc_attr( $item[2] ),
			esc_url( $item[1] ? $item[1] : $shop ),
			esc_html( $item[0] )
		);
	}
	echo '</ul>';
}

/**
 * Links for a footer column when no menu is assigned. Only pages that exist are listed.
 *
 * @param string $location Menu location.
 * @return array[] Label and URL pairs.
 */
function encantees_footer_fallback_links( $location ) {
	$links = array();

	if ( 'footer_shop' === $location ) {
		foreach ( array(
			'men'    => __( 'Men', 'encantees' ),
			'women'  => __( 'Women', 'encantees' ),
			'unisex' => __( 'Unisex', 'encantees' ),
			'gifts'  => __( 'Gift sets', 'encantees' ),
		) as $slug => $label ) {
			$url = encantees_term_link( $slug, 'product_cat' );
			if ( $url ) {
				$links[] = array( $label, $url );
			}
		}
		$links[] = array( __( 'All perfumes', 'encantees' ), encantees_shop_url() );
	}

	if ( 'footer_help' === $location ) {
		$links[] = array( __( 'Shipping & refund policy', 'encantees' ), '' );
		$links[] = array( __( 'Returns', 'encantees' ), '' );
		$pages = array(
			array( __( 'FAQs', 'encantees' ), array( 'faq', 'faqs' ) ),
			array( __( 'Contact us', 'encantees' ), array( 'contact', 'contact-us' ) ),
		);
		foreach ( $pages as $page ) {
			$url = encantees_page_url( $page[1] );
			if ( $url ) {
				$links[] = array( $page[0], $url );
			}
		}
	}

	if ( 'footer_company' === $location ) {
		$about = encantees_page_url( array( 'about', 'about-us' ) );
		if ( $about ) {
			$links[] = array( __( 'About us', 'encantees' ), $about );
		}
		$privacy = get_privacy_policy_url();
		if ( $privacy ) {
			$links[] = array( __( 'Privacy policy', 'encantees' ), $privacy );
		}
		if ( function_exists( 'wc_terms_and_conditions_page_id' ) && wc_terms_and_conditions_page_id() ) {
			$links[] = array( __( 'Terms of service', 'encantees' ), get_permalink( wc_terms_and_conditions_page_id() ) );
		}
	}

	return $links;
}

/**
 * Print a footer column: the assigned menu, or the fallback links.
 *
 * @param string $location Menu location.
 */
function encantees_footer_menu( $location ) {
	if ( has_nav_menu( $location ) ) {
		wp_nav_menu(
			array(
				'theme_location' => $location,
				'container'      => false,
				'menu_class'     => 'enc-footer__list',
				'depth'          => 1,
			)
		);
		return;
	}
	echo '<ul class="enc-footer__list">';
	foreach ( encantees_footer_fallback_links( $location ) as $link ) {
		if ( '' !== $link[1] ) {
			printf( '<li><a href="%1$s">%2$s</a></li>', esc_url( $link[1] ), esc_html( $link[0] ) );
		} else {
			printf( '<li>%s</li>', esc_html( $link[0] ) );
		}
	}
	echo '</ul>';
}

/**
 * WhatsApp chat link from the number in the Customizer, or ''.
 *
 * @param string $text Optional pre-filled message.
 * @return string
 */
function encantees_whatsapp_url( $text = '' ) {
	$digits = preg_replace( '/\D+/', '', (string) encantees_mod( 'whatsapp' ) );
	if ( ! $digits ) {
		return '';
	}
	$url = 'https://wa.me/' . $digits;
	return $text ? add_query_arg( 'text', rawurlencode( $text ), $url ) : $url;
}
