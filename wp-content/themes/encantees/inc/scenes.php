<?php
/**
 * Scenes hero: one full-screen scene per perfume at the top of the home page. Moving to the next
 * perfume sends a burst of light from the bottle: the screen washes out, then the next scene
 * comes out of the light.
 *
 * Products → Edit → Product data → Home page scene: show the perfume or not, its scene style,
 * a bottle cut-out and optional background photos.
 * Appearance → Customize → Encantees home page → Hero: Hero style, autoplay and seconds.
 *
 * @package Encantees
 */

defined( 'ABSPATH' ) || exit;

/**
 * The scene styles. tone: light scenes get navy text, dark scenes pearl text.
 *
 * @return array
 */
function encantees_scene_styles() {
	return array(
		'plum'   => array(
			'label' => __( 'Dark plum: smoke, rose petals and gold sparks', 'encantees' ),
			'tone'  => 'dark',
		),
		'sea'    => array(
			'label' => __( 'Deep sea: light from above and water droplets', 'encantees' ),
			'tone'  => 'dark',
		),
		'citrus' => array(
			'label' => __( 'Morning light: orange slices, tea leaves and zest', 'encantees' ),
			'tone'  => 'light',
		),
		'navy'   => array(
			'label' => __( 'Navy and gold: plain, with soft gold light', 'encantees' ),
			'tone'  => 'dark',
		),
	);
}

/**
 * Style picked from the perfume's name, description and notes when none is chosen:
 * marine notes → sea, citrus → morning light, rose, oud, leather and the like → plum.
 *
 * @param WC_Product $product  Product.
 * @param int        $position Place in the hero, for perfumes that match nothing.
 * @return string
 */
function encantees_scene_auto_style( $product, $position ) {
	$notes = wp_list_pluck( encantees_product_notes( $product ), 'note' );
	$text  = strtolower( encantees_product_name( $product ) . ' ' . wp_strip_all_tags( $product->get_short_description() ) . ' ' . implode( ' ', $notes ) );
	if ( preg_match( '/\b(marine|aquatic|ocean|sea|seaweed|water)\b/', $text ) ) {
		return 'sea';
	}
	if ( preg_match( '/\b(orange|lemon|citrus|grapefruit|mandarin|lime|yuzu|neroli|zest)\b/', $text ) ) {
		return 'citrus';
	}
	if ( preg_match( '/\b(rose|oud|leather|tobacco|plum|amber|incense|frankincense|vanilla|patchouli|saffron|cherry)\b/', $text ) ) {
		return 'plum';
	}
	$cycle = array( 'plum', 'sea', 'citrus', 'navy' );
	return $cycle[ $position % count( $cycle ) ];
}

/**
 * The perfume types and sizes that can be taken off a long product name.
 *
 * @return string Regular expression.
 */
function encantees_scene_type_pattern() {
	return '/\b(extrait de parfum|eau de parfum|eau de toilette|eau de cologne|parfum|edp|edt)\b/i';
}

/**
 * Big name in the scene: the Short name field, else the product name without the type and size,
 * so "Deniz Eau de Parfum 50ml" shows as "Deniz".
 *
 * @param WC_Product $product Product.
 * @return string
 */
function encantees_scene_title( $product ) {
	$short = trim( (string) $product->get_meta( '_enc_short_name' ) );
	if ( '' !== $short ) {
		return $short;
	}
	$name  = $product->get_name();
	$title = preg_replace( encantees_scene_type_pattern(), '', $name );
	$title = preg_replace( '/\b\d+\s?ml\b/i', '', $title );
	$title = trim( preg_replace( '/\s{2,}/', ' ', $title ), " \t-–—|,·:" );
	return '' !== $title ? $title : $name;
}

/**
 * Small label above the name: the Subtitle field, else a Concentration attribute, else the type and
 * size found in the product's name or short description ("Eau de Parfum · 50 ml").
 *
 * @param WC_Product $product Product.
 * @return string
 */
function encantees_scene_label( $product ) {
	$label = encantees_product_subtitle( $product );
	if ( '' !== $label ) {
		return $label;
	}
	$type = '';
	foreach ( encantees_product_details( $product ) as $row ) {
		if ( preg_match( '/concentration|strength/i', $row[0] ) ) {
			$type = $row[1];
			break;
		}
	}
	$text = $product->get_name() . ' ' . wp_strip_all_tags( $product->get_short_description() );
	if ( '' === $type && preg_match( encantees_scene_type_pattern(), $text, $found ) ) {
		$type = 'edp' === strtolower( $found[1] ) ? 'Eau de Parfum' : ( 'edt' === strtolower( $found[1] ) ? 'Eau de Toilette' : ucwords( strtolower( $found[1] ) ) );
		$type = str_replace( ' De ', ' de ', $type );
	}
	$size = preg_match( '/\b(\d+)\s?ml\b/i', $text, $ml ) ? $ml[1] . ' ml' : '';
	return implode( ' · ', array_filter( array( $type, $size ), 'strlen' ) );
}

/**
 * Line under the name: the One-line pitch, else the start of the short description.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function encantees_scene_line( $product ) {
	$pitch = trim( (string) $product->get_meta( '_enc_pitch' ) );
	if ( '' !== $pitch ) {
		return $pitch;
	}
	return wp_trim_words( wp_strip_all_tags( $product->get_short_description() ), 16, '…' );
}

/**
 * The bottle picture: the cut-out chosen on the product, else a cut-out that comes with the theme
 * (assets/img/scenes/<name>.webp), else the product photo.
 *
 * @param WC_Product $product Product.
 * @return array url, w, h, cutout. Empty when there is no picture.
 */
function encantees_scene_bottle( $product ) {
	$id = absint( $product->get_meta( '_enc_scene_bottle' ) );
	if ( $id && wp_attachment_is_image( $id ) ) {
		$src = wp_get_attachment_image_src( $id, 'full' );
		if ( $src ) {
			return array(
				'url'    => $src[0],
				'w'      => (int) $src[1],
				'h'      => (int) $src[2],
				'cutout' => true,
			);
		}
	}

	// A cut-out that comes with the theme: assets/img/scenes/deniz.webp is used for "Deniz",
	// "Deniz Eau de Parfum" or the slug deniz-eau-de-parfum.
	$names = array_filter( array( sanitize_title( encantees_scene_title( $product ) ), sanitize_title( $product->get_name() ), $product->get_slug() ), 'strlen' );
	foreach ( (array) glob( ENCANTEES_DIR . '/assets/img/scenes/*.webp' ) as $path ) {
		$key = basename( $path, '.webp' );
		foreach ( $names as $name ) {
			if ( $name === $key || 0 === strpos( $name, $key . '-' ) ) {
				$size = wp_getimagesize( $path );
				return array(
					'url'    => ENCANTEES_URI . '/assets/img/scenes/' . $key . '.webp',
					'w'      => $size ? (int) $size[0] : 0,
					'h'      => $size ? (int) $size[1] : 0,
					'cutout' => true,
				);
			}
		}
	}

	$id = $product->get_image_id();
	if ( $id ) {
		$src = wp_get_attachment_image_src( $id, 'large' );
		if ( $src ) {
			return array(
				'url'    => $src[0],
				'w'      => (int) $src[1],
				'h'      => (int) $src[2],
				'cutout' => false,
			);
		}
	}
	return array();
}

/**
 * Perfumes in the hero: those set to "Yes" under Home page scene, else the first six perfumes
 * (menu order) not set to "No". At most six.
 *
 * @return array[]
 */
function encantees_scene_items() {
	if ( ! function_exists( 'wc_get_product' ) ) {
		return array();
	}
	$query = array(
		'post_type'        => 'product',
		'post_status'      => 'publish',
		'numberposts'      => 6,
		'orderby'          => array(
			'menu_order' => 'ASC',
			'ID'         => 'ASC',
		),
		'fields'           => 'ids',
		'suppress_filters' => false,
	);
	$ids   = get_posts(
		$query + array(
			'meta_key'   => '_enc_scene_show', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- small, cached query.
			'meta_value' => 'yes', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- small, cached query.
		)
	);
	if ( ! $ids ) {
		$ids = get_posts(
			$query + array(
				'meta_query' => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- small, cached query.
					'relation' => 'OR',
					array(
						'key'     => '_enc_scene_show',
						'compare' => 'NOT EXISTS',
					),
					array(
						'key'     => '_enc_scene_show',
						'value'   => 'no',
						'compare' => '!=',
					),
				),
			)
		);
	}

	$styles = encantees_scene_styles();
	$items  = array();
	foreach ( $ids as $id ) {
		$product = wc_get_product( $id );
		if ( ! $product || ! $product->is_visible() ) {
			continue;
		}
		$bottle = encantees_scene_bottle( $product );
		if ( ! $bottle ) {
			continue;
		}
		$style = (string) $product->get_meta( '_enc_scene_style' );
		if ( ! isset( $styles[ $style ] ) ) {
			$style = encantees_scene_auto_style( $product, count( $items ) );
		}
		$notes = array();
		$names = array(
			'top'   => __( 'Top', 'encantees' ),
			'heart' => __( 'Heart', 'encantees' ),
			'base'  => __( 'Base', 'encantees' ),
		);
		foreach ( encantees_product_notes( $product ) as $stage => $note ) {
			if ( '' !== $note['note'] ) {
				$parts   = array_filter( array_map( 'trim', preg_split( '/\s*[,|]\s*/', $note['note'] ) ), 'strlen' );
				$notes[] = array( $names[ $stage ], implode( ' · ', $parts ) );
			}
		}
		$items[] = array(
			'product'  => $product,
			'name'     => encantees_scene_title( $product ),
			'style'    => $style,
			'tone'     => $styles[ $style ]['tone'],
			'label'    => encantees_scene_label( $product ),
			'line'     => encantees_scene_line( $product ),
			'notes'    => $notes,
			'bottle'   => $bottle,
			'bg'       => absint( $product->get_meta( '_enc_scene_bg' ) ),
			'bg_phone' => absint( $product->get_meta( '_enc_scene_bg_phone' ) ),
		);
	}
	return $items;
}

/**
 * Background photo for a scene, with the phone version when there is one.
 *
 * @param array $item  Scene.
 * @param bool  $first First scene: load straight away.
 */
function encantees_scene_photo( $item, $first ) {
	$desk = wp_get_attachment_image_src( $item['bg'], 'full' );
	if ( ! $desk ) {
		return;
	}
	$srcset = wp_get_attachment_image_srcset( $item['bg'], 'full' );
	$phone  = $item['bg_phone'] ? wp_get_attachment_image_src( $item['bg_phone'], 'large' ) : false;
	echo '<picture>';
	if ( $phone ) {
		printf( '<source media="(max-width: 760px)" srcset="%s">', esc_url( $phone[0] ) );
	}
	printf(
		'<img class="enc-scene__photo" src="%1$s"%2$s sizes="100vw" width="%3$d" height="%4$d" alt="" decoding="async"%5$s>',
		esc_url( $desk[0] ),
		$srcset ? ' srcset="' . esc_attr( $srcset ) . '"' : '',
		(int) $desk[1],
		(int) $desk[2],
		$first ? ' fetchpriority="high"' : ' loading="lazy"'
	);
	echo '</picture>';
}

/**
 * Shared gradients for the drawn petals, slices and leaves.
 */
function encantees_scene_defs() {
	echo '<svg class="enc-scenes__defs" width="0" height="0" aria-hidden="true" focusable="false"><defs>'
		. '<linearGradient id="encScPetal" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#B3263F"/><stop offset="0.55" stop-color="#7A1226"/><stop offset="1" stop-color="#3E0612"/></linearGradient>'
		. '<radialGradient id="encScFlesh" cx="0.5" cy="0.5" r="0.6"><stop offset="0" stop-color="#FFC46A"/><stop offset="0.7" stop-color="#F59A2F"/><stop offset="1" stop-color="#E9791C"/></radialGradient>'
		. '<radialGradient id="encScGloss" cx="0.32" cy="0.28" r="0.75"><stop offset="0" stop-color="#FFFFFF" stop-opacity="0.45"/><stop offset="0.45" stop-color="#FFFFFF" stop-opacity="0.08"/><stop offset="1" stop-color="#7A3A00" stop-opacity="0.18"/></radialGradient>'
		. '<linearGradient id="encScLeaf" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#8DAF55"/><stop offset="1" stop-color="#3E5F25"/></linearGradient>'
		. '</defs></svg>';
}

/**
 * One drawn element's inner markup.
 *
 * @param string $shape petal, leaf, slice, ember, drop, speck or berry.
 * @return string
 */
function encantees_scene_shape( $shape ) {
	switch ( $shape ) {
		case 'petal':
			return '<svg viewBox="0 0 40 52" aria-hidden="true" focusable="false"><path d="M20 2 C33 7 40 22 35 37 C31 47 25 51 20 51 C15 51 9 47 5 37 C0 22 7 7 20 2 Z" fill="url(#encScPetal)"/><path d="M20 5 C29 10 33 22 30 33 C27 26 23 16 20 5 Z" fill="#E0627A" opacity="0.35"/></svg>';
		case 'leaf':
			return '<svg viewBox="0 0 30 60" aria-hidden="true" focusable="false"><path d="M15 1 C27 14 29 40 15 59 C1 40 3 14 15 1 Z" fill="url(#encScLeaf)"/><path d="M15 6 L15 55" stroke="#B9CF8A" stroke-width="1.2" opacity="0.7"/></svg>';
		case 'slice':
			$wedges = '';
			$pt     = function ( $r, $a ) {
				return sprintf( '%.1f %.1f', 50 + $r * cos( $a ), 50 + $r * sin( $a ) );
			};
			for ( $i = 0; $i < 9; $i++ ) {
				$a0      = 2 * M_PI * $i / 9 + 0.07;
				$a1      = 2 * M_PI * ( $i + 1 ) / 9 - 0.07;
				$wedges .= '<path d="M' . $pt( 5, $a0 + 0.25 ) . ' L' . $pt( 42, $a0 ) . ' A42 42 0 0 1 ' . $pt( 42, $a1 ) . ' L' . $pt( 5, $a1 - 0.25 ) . ' Z" fill="url(#encScFlesh)"/>';
			}
			return '<svg viewBox="0 0 100 100" aria-hidden="true" focusable="false"><circle cx="50" cy="50" r="49" fill="#E98A2E"/><circle cx="50" cy="50" r="45.5" fill="#FBE6C0"/>' . $wedges . '<circle cx="50" cy="50" r="4" fill="#FBE6C0"/><circle cx="50" cy="50" r="48.5" fill="url(#encScGloss)"/><circle cx="50" cy="50" r="48.5" fill="none" stroke="#C9691A" stroke-width="1" opacity="0.5"/></svg>';
		default:
			return '<i class="enc-scene__' . esc_attr( $shape ) . '"></i>';
	}
}

/**
 * Drawn elements for each style: shape, left %, top %, size px, blur px, opacity, delay ms,
 * float seconds, start and end turn (degrees). "d" = wide screens, "m" = phones.
 *
 * @return array
 */
function encantees_scene_particle_sets() {
	return array(
		'plum'   => array(
			'back'  => array(
				'd' => array( array( 'petal', 40, 17, 26, 3, .5, 160, 12, -30, 10 ), array( 'petal', 71, 12, 30, 2.5, .6, 260, 10, 20, 50 ), array( 'petal', 83, 70, 24, 3.5, .45, 340, 13, -10, 25 ), array( 'petal', 45, 73, 22, 3, .45, 420, 11, 40, 70 ), array( 'ember', 39, 40, 4, 0, .85, 80, 7, 0, 0 ), array( 'ember', 47, 11, 3, 0, .8, 200, 8, 0, 0 ), array( 'ember', 66, 29, 5, 1, .8, 300, 9, 0, 0 ), array( 'ember', 73, 84, 4, 0, .75, 380, 7, 0, 0 ), array( 'ember', 95, 22, 3, 0, .7, 460, 8, 0, 0 ), array( 'ember', 59, 8, 4, 0, .8, 520, 9, 0, 0 ) ),
				'm' => array( array( 'petal', 8, 34, 18, 2.5, .5, 160, 12, -30, 10 ), array( 'petal', 82, 30, 20, 2.5, .55, 260, 10, 20, 50 ), array( 'ember', 18, 46, 3, 0, .85, 80, 7, 0, 0 ), array( 'ember', 80, 52, 4, 0, .8, 200, 8, 0, 0 ), array( 'ember', 30, 70, 3, 0, .8, 300, 9, 0, 0 ), array( 'ember', 90, 64, 3, 0, .7, 380, 7, 0, 0 ) ),
			),
			'front' => array(
				'd' => array( array( 'petal', 68, 70, 70, .5, .95, 220, 12, -25, 5 ), array( 'petal', 75, 19, 50, 4, .8, 360, 14, 30, 60 ), array( 'petal', 37.5, 80, 58, 5, .7, 480, 13, 60, 90 ), array( 'ember', 67, 42, 7, 1.5, .9, 300, 8, 0, 0 ), array( 'ember', 41, 60, 8, 2.5, .7, 420, 9, 0, 0 ) ),
				'm' => array( array( 'petal', 77, 64, 40, .5, .95, 220, 12, -25, 5 ), array( 'petal', 6, 60, 34, 4, .7, 360, 14, 30, 60 ), array( 'ember', 76, 40, 6, 1.5, .9, 300, 8, 0, 0 ) ),
			),
		),
		'sea'    => array(
			'back'  => array(
				'd' => array( array( 'drop', 41, 21, 22, 2.5, .55, 120, 11, 0, 0 ), array( 'drop', 68, 13, 28, 2, .6, 220, 12, 0, 0 ), array( 'drop', 86, 74, 24, 3, .5, 300, 10, 0, 0 ), array( 'drop', 44, 68, 20, 3, .5, 380, 12, 0, 0 ), array( 'drop', 72, 36, 18, 2, .55, 440, 11, 0, 0 ), array( 'drop', 95, 18, 26, 3, .5, 520, 13, 0, 0 ), array( 'drop', 52, 9, 14, 1.5, .6, 600, 10, 0, 0 ) ),
				'm' => array( array( 'drop', 10, 36, 16, 2.5, .55, 120, 11, 0, 0 ), array( 'drop', 84, 31, 20, 2, .6, 220, 12, 0, 0 ), array( 'drop', 88, 66, 16, 3, .5, 300, 10, 0, 0 ), array( 'drop', 16, 62, 14, 3, .5, 380, 12, 0, 0 ) ),
			),
			'front' => array(
				'd' => array( array( 'drop', 68, 72, 46, .5, .9, 200, 12, 0, 0 ), array( 'drop', 74, 20, 62, 4, .8, 320, 14, 0, 0 ), array( 'drop', 38.5, 57, 34, 2, .75, 420, 11, 0, 0 ), array( 'drop', 58, 13, 24, 1, .85, 500, 10, 0, 0 ), array( 'drop', 69, 80, 20, 0, .9, 560, 9, 0, 0 ) ),
				'm' => array( array( 'drop', 79, 62, 30, .5, .9, 200, 12, 0, 0 ), array( 'drop', 8, 50, 36, 4, .75, 320, 14, 0, 0 ), array( 'drop', 80, 42, 16, 1, .85, 420, 10, 0, 0 ) ),
			),
		),
		'citrus' => array(
			'back'  => array(
				'd' => array( array( 'speck', 40, 22, 6, 0, .8, 100, 8, 0, 0 ), array( 'speck', 46, 12, 4, 0, .7, 160, 9, 0, 0 ), array( 'speck', 69, 32, 5, 0, .8, 220, 8, 0, 0 ), array( 'speck', 95, 70, 6, 1, .7, 280, 9, 0, 0 ), array( 'speck', 58, 84, 5, 0, .7, 340, 8, 0, 0 ), array( 'speck', 75, 9, 4, 0, .8, 400, 9, 0, 0 ), array( 'leaf', 42.5, 31, 24, 2.5, .65, 260, 13, -30, -5 ), array( 'leaf', 85, 18, 22, 3, .55, 380, 12, 20, 45 ), array( 'slice', 72.5, 8, 44, 2.5, .8, 300, 14, 0, 40 ), array( 'berry', 47, 82, 14, 2, .6, 440, 10, 0, 0 ) ),
				'm' => array( array( 'speck', 14, 36, 5, 0, .8, 100, 8, 0, 0 ), array( 'speck', 86, 34, 4, 0, .7, 160, 9, 0, 0 ), array( 'speck', 22, 66, 5, 0, .8, 220, 8, 0, 0 ), array( 'leaf', 86, 46, 18, 2.5, .6, 260, 13, -30, -5 ), array( 'slice', 6, 30, 34, 2.5, .8, 300, 14, 0, 40 ) ),
			),
			'front' => array(
				'd' => array( array( 'slice', 31, 76, 120, 4, .95, 200, 15, -10, 20 ), array( 'slice', 67.5, 55, 84, .6, 1, 320, 13, 10, 45 ), array( 'leaf', 61, 18, 34, 1, .95, 280, 12, 15, 40 ), array( 'leaf', 70.5, 79, 30, 0, 1, 420, 11, -40, -15 ), array( 'berry', 67, 82, 18, 0, 1, 480, 9, 0, 0 ), array( 'berry', 69, 86, 14, 0, 1, 540, 10, 0, 0 ) ),
				'm' => array( array( 'slice', -4, 58, 90, 3.5, .95, 200, 15, -10, 20 ), array( 'slice', 77, 62, 58, 0, 1, 320, 13, 10, 45 ), array( 'leaf', 78, 36, 24, 1, .95, 280, 12, 15, 40 ), array( 'berry', 80, 72, 13, 0, 1, 480, 9, 0, 0 ) ),
			),
		),
		'navy'   => array(
			'back'  => array(
				'd' => array( array( 'ember', 40, 20, 4, 0, .8, 80, 8, 0, 0 ), array( 'ember', 48, 10, 3, 0, .7, 160, 9, 0, 0 ), array( 'ember', 67, 28, 5, 1, .75, 240, 8, 0, 0 ), array( 'ember', 74, 82, 4, 0, .7, 320, 9, 0, 0 ), array( 'ember', 94, 24, 3, 0, .7, 400, 8, 0, 0 ), array( 'ember', 44, 72, 4, 1, .6, 480, 9, 0, 0 ) ),
				'm' => array( array( 'ember', 14, 40, 3, 0, .8, 80, 8, 0, 0 ), array( 'ember', 84, 36, 4, 0, .7, 160, 9, 0, 0 ), array( 'ember', 22, 68, 3, 0, .7, 240, 8, 0, 0 ) ),
			),
			'front' => array(
				'd' => array( array( 'ember', 67, 46, 7, 1.5, .85, 300, 8, 0, 0 ), array( 'ember', 39, 62, 8, 2.5, .6, 420, 9, 0, 0 ) ),
				'm' => array( array( 'ember', 78, 44, 6, 1.5, .85, 300, 8, 0, 0 ) ),
			),
		),
	);
}

/**
 * Print the drawn elements of one layer of a scene.
 *
 * @param string $style Scene style.
 * @param string $layer back or front.
 */
function encantees_scene_particles( $style, $layer ) {
	$sets = encantees_scene_particle_sets();
	if ( empty( $sets[ $style ][ $layer ] ) ) {
		return;
	}
	$tall = array(
		'petal' => 52 / 40,
		'leaf'  => 2,
	);
	foreach ( $sets[ $style ][ $layer ] as $device => $list ) {
		foreach ( $list as $p ) {
			$h = round( $p[3] * ( isset( $tall[ $p[0] ] ) ? $tall[ $p[0] ] : 1 ) );
			printf(
				'<span class="enc-scene__p enc-scene__p--%1$s" data-o="%6$s" data-shape="%13$s" style="left:%2$s%%;top:%3$s%%;width:%4$dpx;height:%5$dpx;--o:%6$s;--b:%7$spx;--d:%8$dms;--t:%9$ss;--r0:%10$ddeg;--r1:%11$ddeg">%12$s</span>',
				esc_attr( $device ),
				esc_attr( $p[1] ),
				esc_attr( $p[2] ),
				(int) $p[3],
				(int) $h,
				esc_attr( $p[5] ),
				esc_attr( $p[4] ),
				(int) $p[6],
				esc_attr( $p[7] ),
				(int) $p[8],
				(int) $p[9],
				encantees_scene_shape( $p[0] ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG.
				esc_attr( $p[0] )
			);
		}
	}
}

/**
 * Print the slow light of a scene: smoke, beams or sun rays.
 *
 * @param string $style Scene style.
 */
function encantees_scene_fx( $style ) {
	switch ( $style ) {
		case 'plum':
			echo '<i class="enc-scene__smoke" style="left:38%;top:10%;width:760px;height:420px"></i>'
				. '<i class="enc-scene__smoke" style="left:52%;top:46%;width:620px;height:380px;animation-duration:26s;animation-delay:-9s"></i>'
				. '<i class="enc-scene__smoke" style="left:64%;top:4%;width:520px;height:340px;animation-duration:30s;animation-delay:-15s"></i>';
			break;
		case 'sea':
			echo '<i class="enc-scene__ray" style="left:47%;width:150px;rotate:-13deg"></i>'
				. '<i class="enc-scene__ray" style="left:56%;width:250px;rotate:5deg;animation-delay:-3s"></i>'
				. '<i class="enc-scene__ray" style="left:66%;width:110px;rotate:17deg;animation-delay:-6s"></i>'
				. '<span class="enc-scene__waves"><svg viewBox="0 0 1600 300" preserveAspectRatio="none" aria-hidden="true" focusable="false">'
				. '<path d="M0 60 C120 20 240 100 360 60 S600 20 720 60 S960 100 1080 60 S1320 20 1440 60 S1600 90 1600 60" fill="none" stroke="#CFF4FF" stroke-width="2" opacity="0.18"/>'
				. '<path d="M0 130 C140 90 260 170 400 130 S660 90 800 130 S1060 170 1200 130 S1460 90 1600 130" fill="none" stroke="#CFF4FF" stroke-width="1.5" opacity="0.12"/>'
				. '<path d="M0 200 C100 170 220 230 340 200 S560 170 680 200 S900 230 1020 200 S1240 170 1360 200 S1560 225 1600 200" fill="none" stroke="#CFF4FF" stroke-width="1.2" opacity="0.09"/>'
				. '</svg></span>';
			break;
		case 'citrus':
			echo '<i class="enc-scene__ray enc-scene__ray--sun" style="left:74%;width:200px;rotate:38deg"></i>'
				. '<i class="enc-scene__ray enc-scene__ray--sun" style="left:84%;width:140px;rotate:50deg;animation-delay:-4s"></i>'
				. '<i class="enc-scene__ray enc-scene__ray--sun" style="left:92%;width:260px;rotate:30deg;animation-delay:-7s"></i>';
			break;
		default:
			echo '<i class="enc-scene__smoke enc-scene__smoke--gold" style="left:44%;top:12%;width:680px;height:420px"></i>'
				. '<i class="enc-scene__smoke enc-scene__smoke--gold" style="left:60%;top:50%;width:560px;height:340px;animation-duration:28s;animation-delay:-11s"></i>';
	}
}

/**
 * GSAP, ScrollTrigger (free, standard licence, shipped with the theme) and the scenes script, only on
 * the home page when the Scenes hero is on.
 */
function encantees_scene_scripts() {
	if ( ! is_front_page() || 'scenes' !== encantees_mod( 'hero_style' ) ) {
		return;
	}
	$args = array(
		'in_footer' => true,
		'strategy'  => 'defer',
	);
	wp_enqueue_script( 'encantees-gsap', ENCANTEES_URI . '/assets/js/vendor/gsap.min.js', array(), '3.15.1', $args );
	wp_enqueue_script( 'encantees-scrolltrigger', ENCANTEES_URI . '/assets/js/vendor/ScrollTrigger.min.js', array( 'encantees-gsap' ), '3.15.1', $args );
	wp_enqueue_script( 'encantees-scenes', ENCANTEES_URI . '/assets/js/scenes.js', array( 'encantees-gsap', 'encantees-scrolltrigger' ), encantees_asset_version( 'assets/js/scenes.js' ), $args );
}
add_action( 'wp_enqueue_scripts', 'encantees_scene_scripts', 25 );

/*
 * Product edit screen: Product data → Home page scene.
 */

/**
 * Add the tab.
 *
 * @param array $tabs Tabs.
 * @return array
 */
function encantees_scene_tab( $tabs ) {
	$tabs['encantees_scene'] = array(
		'label'    => __( 'Home page scene', 'encantees' ),
		'target'   => 'encantees_scene_data',
		'class'    => array(),
		'priority' => 66,
	);
	return $tabs;
}
add_filter( 'woocommerce_product_data_tabs', 'encantees_scene_tab' );

/**
 * One picture field with Choose and Remove buttons.
 *
 * @param int    $post_id Product ID.
 * @param string $key     Meta key.
 * @param string $label   Label.
 * @param string $help    Help text.
 */
function encantees_scene_image_field( $post_id, $key, $label, $help ) {
	$id    = absint( get_post_meta( $post_id, $key, true ) );
	$thumb = $id ? wp_get_attachment_image( $id, 'thumbnail', false, array( 'style' => 'display:block;max-width:90px;height:auto;margin:0 0 8px;border-radius:6px;background:#eee;' ) ) : '';
	?>
	<p class="form-field enc-scene-image<?php echo $thumb ? ' has-image' : ''; ?>" data-title="<?php echo esc_attr( $label ); ?>" data-button="<?php esc_attr_e( 'Use this picture', 'encantees' ); ?>">
		<label for="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label>
		<input type="hidden" id="<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $key ); ?>" value="<?php echo $id ? esc_attr( $id ) : ''; ?>">
		<span class="enc-scene-image__preview"><?php echo $thumb; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core image markup. ?></span>
		<button type="button" class="button enc-scene-pick"><?php esc_html_e( 'Choose picture', 'encantees' ); ?></button>
		<button type="button" class="button-link enc-scene-remove" style="margin-left:10px;"><?php esc_html_e( 'Remove', 'encantees' ); ?></button>
		<span class="description" style="display:block;clear:both;margin-top:6px;"><?php echo esc_html( $help ); ?></span>
	</p>
	<?php
}

/**
 * Tab content.
 */
function encantees_scene_panel() {
	global $post;
	$styles = array( '' => __( 'Automatic (from the notes)', 'encantees' ) ) + wp_list_pluck( encantees_scene_styles(), 'label' );
	echo '<style>.enc-scene-image:not(.has-image) .enc-scene-remove{display:none}</style>';
	echo '<div id="encantees_scene_data" class="panel woocommerce_options_panel hidden"><div class="options_group">';
	woocommerce_wp_select(
		array(
			'id'          => '_enc_scene_show',
			'label'       => __( 'Show in the hero', 'encantees' ),
			'options'     => array(
				''    => __( 'Automatic', 'encantees' ),
				'yes' => __( 'Yes', 'encantees' ),
				'no'  => __( 'No', 'encantees' ),
			),
			'value'       => get_post_meta( $post->ID, '_enc_scene_show', true ),
			'desc_tip'    => false,
			'description' => __( 'Automatic: when no perfume is set to Yes, the first six perfumes show, in their menu order (Advanced tab → Menu order).', 'encantees' ),
		)
	);
	woocommerce_wp_select(
		array(
			'id'          => '_enc_scene_style',
			'label'       => __( 'Scene style', 'encantees' ),
			'options'     => $styles,
			'value'       => get_post_meta( $post->ID, '_enc_scene_style', true ),
			'desc_tip'    => false,
			'description' => __( 'Automatic: marine notes get the deep sea, citrus the morning light, rose, oud or leather the dark plum.', 'encantees' ),
		)
	);
	echo '</div><div class="options_group">';
	encantees_scene_image_field( $post->ID, '_enc_scene_bottle', __( 'Bottle cut-out', 'encantees' ), __( 'The bottle alone, on a transparent background (PNG or WebP), standing straight, about 700 × 1300 px. Empty: the cut-out that comes with the theme for this perfume, if there is one, else the product photo.', 'encantees' ) );
	encantees_scene_image_field( $post->ID, '_enc_scene_bg', __( 'Background photo (optional)', 'encantees' ), __( 'Wide, about 2400 × 1350 px, with an empty middle for the bottle and no text. It replaces the drawn scene. Keep it under about 400 KB (WebP).', 'encantees' ) );
	encantees_scene_image_field( $post->ID, '_enc_scene_bg_phone', __( 'Phone background (optional)', 'encantees' ), __( 'Tall, about 1080 × 1920 px. Empty: phones use the wide photo.', 'encantees' ) );
	echo '<p class="form-field"><em>' . esc_html__( 'The scene shows the short name, the Subtitle, the one-line pitch (or the short description), the notes and the price from this product.', 'encantees' ) . '</em></p>';
	echo '</div></div>';
}
add_action( 'woocommerce_product_data_panels', 'encantees_scene_panel' );

/**
 * Save the tab. WooCommerce has already checked the nonce and permissions at this point.
 *
 * @param WC_Product $product Product being saved.
 */
function encantees_scene_save( $product ) {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- verified by WooCommerce.
	if ( isset( $_POST['_enc_scene_show'] ) ) {
		$show = sanitize_key( wp_unslash( $_POST['_enc_scene_show'] ) );
		if ( in_array( $show, array( 'yes', 'no' ), true ) ) {
			$product->update_meta_data( '_enc_scene_show', $show );
		} else {
			$product->delete_meta_data( '_enc_scene_show' );
		}
	}
	if ( isset( $_POST['_enc_scene_style'] ) ) {
		$style = sanitize_key( wp_unslash( $_POST['_enc_scene_style'] ) );
		if ( isset( encantees_scene_styles()[ $style ] ) ) {
			$product->update_meta_data( '_enc_scene_style', $style );
		} else {
			$product->delete_meta_data( '_enc_scene_style' );
		}
	}
	foreach ( array( '_enc_scene_bottle', '_enc_scene_bg', '_enc_scene_bg_phone' ) as $key ) {
		if ( ! isset( $_POST[ $key ] ) ) {
			continue;
		}
		$id = absint( wp_unslash( $_POST[ $key ] ) );
		if ( $id && wp_attachment_is_image( $id ) ) {
			$product->update_meta_data( $key, $id );
		} else {
			$product->delete_meta_data( $key );
		}
	}
	// phpcs:enable WordPress.Security.NonceVerification.Missing
}
add_action( 'woocommerce_admin_process_product_object', 'encantees_scene_save' );

/**
 * The picture buttons on the product edit screen.
 *
 * @param string $hook Admin page.
 */
function encantees_scene_admin_assets( $hook ) {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}
	$screen = get_current_screen();
	if ( ! $screen || 'product' !== $screen->post_type ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script( 'encantees-admin-scene', ENCANTEES_URI . '/assets/js/admin-scene.js', array( 'jquery' ), encantees_asset_version( 'assets/js/admin-scene.js' ), true );
}
add_action( 'admin_enqueue_scripts', 'encantees_scene_admin_assets' );
