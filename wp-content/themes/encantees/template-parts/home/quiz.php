<?php
/**
 * Home: 3-step scent quiz. Matches real products by category (men, women, unisex),
 * mood tag (fresh, woody, floral, spicy, oud) and price.
 *
 * @package Encantees
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'WooCommerce' ) ) {
	return;
}

$encantees_candidates = encantees_get_bestsellers( 60 );
if ( ! $encantees_candidates ) {
	return;
}

/**
 * Plain-text price for quiz labels, e.g. ₹1,000.
 *
 * @param float $amount Amount.
 * @return string
 */
$encantees_money = static function ( $amount ) {
	return html_entity_decode( wp_strip_all_tags( wc_price( $amount, array( 'decimals' => 0 ) ) ), ENT_QUOTES, 'UTF-8' );
};

$encantees_questions = array(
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
			array( '0-999', sprintf( __( 'Under %s', 'encantees' ), $encantees_money( 1000 ) ), __( 'Everyday favourites', 'encantees' ) ),
			array( '1000-1999', $encantees_money( 1000 ) . ' – ' . $encantees_money( 1999 ), __( 'Designer bestsellers', 'encantees' ) ),
			/* translators: %s: price. */
			array( '2000-', sprintf( __( '%s and above', 'encantees' ), $encantees_money( 2000 ) ), __( 'Luxury and niche', 'encantees' ) ),
			array( 'any', __( 'No limit', 'encantees' ), __( 'Show me the best', 'encantees' ) ),
		),
	),
);

$encantees_mood_slugs = array_keys( encantees_moods() );
$encantees_data       = array();
foreach ( $encantees_candidates as $encantees_p ) {
	$encantees_id   = $encantees_p->get_id();
	$encantees_cats = wp_get_post_terms( $encantees_id, 'product_cat', array( 'fields' => 'slugs' ) );
	$encantees_tags = wp_get_post_terms( $encantees_id, 'product_tag', array( 'fields' => 'slugs' ) );
	$encantees_cats = is_wp_error( $encantees_cats ) ? array() : $encantees_cats;
	$encantees_tags = is_wp_error( $encantees_tags ) ? array() : $encantees_tags;
	$encantees_img  = wp_get_attachment_image_url( $encantees_p->get_image_id(), 'woocommerce_thumbnail' );
	$encantees_buy  = $encantees_p->is_type( 'simple' ) && $encantees_p->is_purchasable() && $encantees_p->is_in_stock();

	$encantees_data[] = array(
		'id'        => $encantees_id,
		'name'      => encantees_product_name( $encantees_p ),
		'brand'     => encantees_product_brand( $encantees_p ),
		'pitch'     => encantees_product_pitch( $encantees_p ),
		'price'     => (float) wc_get_price_to_display( $encantees_p ),
		'priceHtml' => wp_kses_post( $encantees_p->get_price_html() ),
		'url'       => $encantees_p->get_permalink(),
		'img'       => $encantees_img ? $encantees_img : wc_placeholder_img_src( 'woocommerce_thumbnail' ),
		'cart'      => $encantees_buy ? $encantees_p->add_to_cart_url() : '',
		'ajax'      => $encantees_buy && $encantees_p->supports( 'ajax_add_to_cart' ),
		'sku'       => $encantees_p->get_sku(),
		'for'       => array_values( array_intersect( $encantees_cats, array( 'men', 'women', 'unisex' ) ) ),
		'gift'      => in_array( 'gifts', $encantees_cats, true ),
		'moods'     => array_values( array_intersect( $encantees_tags, $encantees_mood_slugs ) ),
	);
}
$encantees_total = count( $encantees_questions );
?>
<section class="enc-section enc-section--ink" id="scent-quiz">
	<div class="enc-wrap enc-quiz">
		<div class="enc-quiz__intro">
			<p class="enc-eyebrow enc-eyebrow--gold"><?php esc_html_e( 'Scent quiz', 'encantees' ); ?></p>
			<h2 class="enc-h2"><?php esc_html_e( 'Find your scent in 30 seconds.', 'encantees' ); ?></h2>
			<p class="enc-quiz__lead"><?php esc_html_e( 'Three quick questions, one perfect match. No sign-up needed.', 'encantees' ); ?></p>
		</div>

		<div class="enc-quiz__card" data-enc-quiz>
			<noscript><p><a class="enc-link enc-link--light" href="<?php echo esc_url( encantees_shop_url() ); ?>"><span><?php esc_html_e( 'Browse all perfumes', 'encantees' ); ?></span></a></p></noscript>

			<?php foreach ( $encantees_questions as $encantees_q => $encantees_question ) : ?>
				<div class="enc-quiz__step" data-step="<?php echo esc_attr( $encantees_q ); ?>"<?php echo $encantees_q ? ' hidden' : ''; ?>>
					<div class="enc-quiz__top">
						<span class="enc-quiz__count">
							<?php
							/* translators: 1: question number, 2: number of questions. */
							echo esc_html( sprintf( __( 'Question %1$d of %2$d', 'encantees' ), $encantees_q + 1, $encantees_total ) );
							?>
						</span>
						<?php if ( $encantees_q ) : ?>
							<button class="enc-link enc-link--light enc-quiz__back" type="button" data-enc-quiz-back><span><?php esc_html_e( 'Back', 'encantees' ); ?></span></button>
						<?php endif; ?>
					</div>
					<div class="enc-quiz__progress" aria-hidden="true"><span style="width: <?php echo esc_attr( round( ( $encantees_q + 1 ) / $encantees_total * 100 ) ); ?>%"></span></div>
					<h3 class="enc-quiz__question" tabindex="-1"><?php echo esc_html( $encantees_question['text'] ); ?></h3>
					<div class="enc-quiz__opts">
						<?php foreach ( $encantees_question['opts'] as $encantees_opt ) : ?>
							<button class="enc-quiz__opt" type="button" data-value="<?php echo esc_attr( $encantees_opt[0] ); ?>" data-label="<?php echo esc_attr( $encantees_opt[1] ); ?>">
								<span class="enc-quiz__opt-label"><?php echo esc_html( $encantees_opt[1] ); ?></span>
								<span class="enc-quiz__opt-hint"><?php echo esc_html( $encantees_opt[2] ); ?></span>
							</button>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endforeach; ?>

			<div class="enc-quiz__result" data-enc-quiz-result hidden>
				<p class="enc-eyebrow enc-eyebrow--gold" tabindex="-1" data-r="heading"><?php esc_html_e( 'Your match', 'encantees' ); ?></p>
				<div class="enc-quiz__match">
					<div class="enc-quiz__img"><img data-r="img" src="" alt="" width="200" height="200" loading="lazy"></div>
					<div class="enc-quiz__info">
						<p class="enc-kicker enc-kicker--light" data-r="brand"></p>
						<h3 class="enc-quiz__name" data-r="name"></h3>
						<p class="enc-quiz__why" data-r="why"></p>
						<p class="enc-price enc-price--light" data-r="price"></p>
					</div>
				</div>
				<p class="enc-quiz__for"><?php esc_html_e( 'Picked for:', 'encantees' ); ?> <span data-r="for"></span></p>
				<div class="enc-quiz__actions">
					<span data-r="cart"></span>
					<a class="enc-btn enc-btn--outline-light" data-r="view" href="#"><?php esc_html_e( 'View perfume', 'encantees' ); ?></a>
					<button class="enc-btn enc-btn--outline-light" type="button" data-enc-quiz-restart><?php esc_html_e( 'Start again', 'encantees' ); ?></button>
				</div>
			</div>

			<script type="application/json" data-enc-quiz-data><?php echo wp_json_encode( array( 'products' => $encantees_data, 'i18n' => array( 'add' => __( 'Add to cart', 'encantees' ) ) ), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ); ?></script>
		</div>
	</div>
</section>
