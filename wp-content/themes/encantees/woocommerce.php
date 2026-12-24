<?php
/**
 * WooCommerce pages in the Encantees layout.
 *
 * Product pages: gallery, name, price, sizes, Add to cart and Buy now, best worn and season,
 * delivery lines, details, the notes timeline, Made by Encantees, reviews and "You may also like".
 * Shop, category and mood pages: magazine title, who-it's-for buttons, the mood list, sorting,
 * the featured perfume, product cards, the scent quiz band, "Show more" and "With every order".
 * Cart, checkout and account pages keep WooCommerce's own layout.
 *
 * Text: Appearance → Customize → Encantees home page → Shop page / Product page.
 * Per-perfume details: Products → Edit → Product data → Scent profile.
 *
 * @package Encantees
 */

defined( 'ABSPATH' ) || exit;

get_header();

/*
 * Product page.
 */
if ( is_product() ) :
	global $product;
	while ( have_posts() ) :
		the_post();
		$product = wc_get_product( get_the_ID() ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- WooCommerce's own global for this product.
		if ( ! $product ) {
			continue;
		}

		$encantees_pid      = $product->get_id();
		$encantees_name     = $product->get_name();
		$encantees_mood     = encantees_product_mood( $product );
		$encantees_cat      = encantees_product_main_cat( $product );
		$encantees_label    = (string) $product->get_meta( '_enc_brand' );
		$encantees_eyebrow  = array_filter( array( $encantees_label, $encantees_mood ? $encantees_mood['label'] : '', encantees_product_audience( $product ) ) );
		$encantees_sub      = encantees_product_subtitle( $product );
		$encantees_pitch    = encantees_product_pitch( $product );
		$encantees_worn     = encantees_product_best_worn( $product );
		$encantees_season   = (string) $product->get_meta( '_enc_season' );
		$encantees_notes    = encantees_product_notes( $product );
		$encantees_images   = array_values( array_filter( array_merge( array( (int) $product->get_image_id() ), array_map( 'intval', $product->get_gallery_image_ids() ) ) ) );
		$encantees_count    = count( $encantees_images );
		$encantees_ml       = encantees_product_ml( $product );
		$encantees_can_buy  = $product->is_purchasable() && $product->is_in_stock();
		$encantees_shop_url = encantees_shop_url();

		// Plain prices for the script: one bottle, and the saving when on sale (simple products; sizes send their own).
		$encantees_unit = $product->is_type( 'simple' ) ? (float) wc_get_price_to_display( $product ) : 0;
		$encantees_save = 0;
		if ( $product->is_type( 'simple' ) && $product->is_on_sale() ) {
			$encantees_save = (float) wc_get_price_to_display( $product, array( 'price' => $product->get_regular_price() ) ) - $encantees_unit;
		}
		$encantees_money = array(
			'symbol'   => html_entity_decode( get_woocommerce_currency_symbol(), ENT_QUOTES, 'UTF-8' ),
			'pos'      => get_option( 'woocommerce_currency_pos', 'left' ),
			'decimals' => wc_get_price_decimals(),
			'dec'      => wc_get_price_decimal_separator(),
			'thousand' => wc_get_price_thousand_separator(),
			/* translators: %s: amount of money. */
			'save'     => __( 'Save %s', 'encantees' ),
			/* translators: %s: price for 10 ml. */
			'per'      => __( '%s per 10 ml', 'encantees' ),
			'less'     => __( 'One fewer', 'encantees' ),
			'more'     => __( 'One more', 'encantees' ),
		);

		// Best worn and season.
		$encantees_times = encantees_best_worn_options();

		// Delivery, payment and returns lines.
		$encantees_info  = array_slice( encantees_pipe_rows( 'product_info' ), 0, 3 );
		$encantees_icons = array( 'truck', 'card', 'return' );

		// Details: description, how to wear it, ingredients, shipping and returns.
		$encantees_desc   = trim( (string) get_the_content() );
		$encantees_wear   = trim( (string) encantees_mod( 'product_wear' ) );
		$encantees_ingr   = trim( (string) $product->get_meta( '_enc_ingredients' ) );
		$encantees_ship   = trim( (string) encantees_mod( 'product_shipping' ) );
		$encantees_attrs  = encantees_product_details( $product );
		$encantees_opened = false;

		// Notes timeline.
		$encantees_stages = array();
		$encantees_kinds  = array(
			'top'   => array( __( 'Top', 'encantees' ), __( 'The opening', 'encantees' ) ),
			'heart' => array( __( 'Heart', 'encantees' ), __( 'The middle', 'encantees' ) ),
			'base'  => array( __( 'Base', 'encantees' ), __( 'What stays', 'encantees' ) ),
		);
		foreach ( $encantees_kinds as $encantees_kind => $encantees_meta ) {
			if ( '' !== $encantees_notes[ $encantees_kind ]['note'] ) {
				$encantees_stages[] = array_merge( $encantees_meta, array( $encantees_notes[ $encantees_kind ]['note'], $encantees_notes[ $encantees_kind ]['desc'] ) );
			}
		}

		$encantees_steps   = encantees_mod( 'product_show_made' ) ? encantees_making_steps() : array();
		$encantees_reviews = comments_open() || get_comments_number();
		$encantees_more    = encantees_more_like( $product );
		$encantees_wa      = encantees_whatsapp_url(
			/* translators: %s: perfume name. */
			sprintf( __( 'Hi! I have a question about %s.', 'encantees' ), $encantees_name )
		);
		?>
		<div class="enc-pdpage">
			<div class="enc-wrap">
				<?php do_action( 'woocommerce_before_single_product' ); ?>
			</div>

			<?php if ( post_password_required() ) : ?>
				<div class="enc-wrap enc-pd__locked"><?php echo get_the_password_form(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WordPress core form. ?></div>
		</div>
				<?php
				continue;
			endif;
			?>

			<div id="product-<?php the_ID(); ?>" <?php wc_product_class( 'enc-pd', $product ); ?> data-enc-product data-enc-unit="<?php echo esc_attr( $encantees_unit ); ?>" data-enc-save="<?php echo esc_attr( $encantees_save ); ?>" data-enc-ml="<?php echo esc_attr( $encantees_ml ); ?>" data-enc-money="<?php echo esc_attr( wp_json_encode( $encantees_money ) ); ?>">
				<div class="enc-wrap">
					<nav class="enc-pagehero__issue enc-pd__trail" aria-label="<?php esc_attr_e( 'Breadcrumb', 'encantees' ); ?>">
						<span>
							<a href="<?php echo esc_url( $encantees_shop_url ); ?>"><?php esc_html_e( 'Shop', 'encantees' ); ?></a>
							<?php if ( $encantees_cat ) : ?>
								<span aria-hidden="true">/</span> <a href="<?php echo esc_url( get_term_link( $encantees_cat ) ); ?>"><?php echo esc_html( $encantees_cat->name ); ?></a>
							<?php endif; ?>
							<span class="enc-pd__crumbnow"><span aria-hidden="true">/</span> <span aria-current="page"><?php echo esc_html( $encantees_name ); ?></span></span>
						</span>
						<a class="enc-pd__back" href="<?php echo esc_url( $encantees_shop_url ); ?>"><?php echo encantees_icon( 'arrow-left', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?><span><?php echo esc_html_x( 'Back', 'link back to the shop', 'encantees' ); ?><span class="enc-pd__backmore"> <?php esc_html_e( 'to the collection', 'encantees' ); ?></span></span></a>
					</nav>

					<div class="enc-pd__top">

						<div class="enc-pd__gallery<?php echo $encantees_count > 1 ? ' has-thumbs' : ''; ?>" data-enc-gallery>
							<?php if ( $encantees_count > 1 ) : ?>
								<div class="enc-pd__thumbs" role="group" aria-label="<?php esc_attr_e( 'Pictures', 'encantees' ); ?>">
									<?php foreach ( $encantees_images as $encantees_i => $encantees_img ) : ?>
										<button class="enc-pd__thumb" type="button" data-enc-go="<?php echo esc_attr( $encantees_i ); ?>" aria-pressed="<?php echo 0 === $encantees_i ? 'true' : 'false'; ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: 1: picture number, 2: number of pictures. */ __( 'Show picture %1$d of %2$d', 'encantees' ), $encantees_i + 1, $encantees_count ) ); ?>">
											<?php echo wp_get_attachment_image( $encantees_img, 'woocommerce_gallery_thumbnail', false, array( 'alt' => '' ) ); ?>
										</button>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>

							<div class="enc-pd__stage<?php echo $encantees_mood ? ' enc-pcard__media--' . esc_attr( $encantees_mood['slug'] ) : ''; ?>">
								<?php if ( $encantees_mood ) : ?>
									<span class="enc-pd__tag"><?php echo esc_html( $encantees_mood['label'] ); ?></span>
								<?php endif; ?>
								<?php echo encantees_sale_badge( $product, 'enc-pd__badge' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>

								<?php if ( $encantees_images ) : ?>
									<?php foreach ( $encantees_images as $encantees_i => $encantees_img ) : ?>
										<figure class="enc-pd__slide" data-enc-slide="<?php echo esc_attr( $encantees_i ); ?>" data-enc-caption="<?php echo esc_attr( (string) get_post_meta( $encantees_img, '_wp_attachment_image_alt', true ) ); ?>"<?php echo $encantees_i ? ' hidden' : ''; ?>>
											<?php
											echo wp_get_attachment_image(
												$encantees_img,
												'woocommerce_single',
												false,
												array(
													'class'   => 'enc-pd__img',
													'loading' => $encantees_i ? 'lazy' : 'eager',
													'alt'     => (string) get_post_meta( $encantees_img, '_wp_attachment_image_alt', true ) ? get_post_meta( $encantees_img, '_wp_attachment_image_alt', true ) : $encantees_name,
												)
											);
											?>
										</figure>
									<?php endforeach; ?>
								<?php else : ?>
									<figure class="enc-pd__slide"><?php echo wc_placeholder_img( 'woocommerce_single', array( 'class' => 'enc-pd__img' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WooCommerce image markup. ?></figure>
								<?php endif; ?>

								<?php if ( $encantees_count > 1 ) : ?>
									<p class="enc-pd__caption" aria-live="polite" data-enc-caption-out>1 / <?php echo esc_html( $encantees_count ); ?></p>
									<div class="enc-pd__arrows">
										<button class="enc-pd__arrow" type="button" data-enc-step="-1" aria-label="<?php esc_attr_e( 'Previous picture', 'encantees' ); ?>"><?php echo encantees_icon( 'arrow-left', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></button>
										<button class="enc-pd__arrow enc-pd__arrow--next" type="button" data-enc-step="1" aria-label="<?php esc_attr_e( 'Next picture', 'encantees' ); ?>"><?php echo encantees_icon( 'arrow-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></button>
									</div>
									<div class="enc-pd__dots" role="group" aria-label="<?php esc_attr_e( 'Pictures', 'encantees' ); ?>">
										<?php for ( $encantees_i = 0; $encantees_i < $encantees_count; $encantees_i++ ) : ?>
											<button class="enc-pd__dot" type="button" data-enc-go="<?php echo esc_attr( $encantees_i ); ?>" aria-pressed="<?php echo 0 === $encantees_i ? 'true' : 'false'; ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: 1: picture number, 2: number of pictures. */ __( 'Show picture %1$d of %2$d', 'encantees' ), $encantees_i + 1, $encantees_count ) ); ?>"><span></span></button>
										<?php endfor; ?>
									</div>
								<?php endif; ?>
							</div>
						</div>

						<div class="enc-pd__info">
							<?php if ( $encantees_eyebrow ) : ?>
								<p class="enc-pd__eyebrow"><?php echo esc_html( implode( ' · ', $encantees_eyebrow ) ); ?></p>
							<?php endif; ?>
							<h1 class="enc-pd__title product_title entry-title"><?php echo esc_html( $encantees_name ); ?></h1>
							<?php if ( $encantees_sub ) : ?>
								<p class="enc-pd__sub"><?php echo esc_html( $encantees_sub ); ?></p>
							<?php endif; ?>

							<?php if ( wc_review_ratings_enabled() && $encantees_reviews ) : ?>
								<p class="enc-pd__rating">
									<?php if ( $product->get_review_count() ) : ?>
										<?php echo wc_get_rating_html( $product->get_average_rating(), $product->get_review_count() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WooCommerce markup. ?>
										<a href="#reviews">
											<?php
											/* translators: 1: average rating, 2: number of reviews. */
											echo esc_html( sprintf( _n( '%1$s · %2$s review', '%1$s · %2$s reviews', $product->get_review_count(), 'encantees' ), number_format_i18n( (float) $product->get_average_rating(), 1 ), number_format_i18n( $product->get_review_count() ) ) );
											?>
										</a>
									<?php else : ?>
										<span class="enc-pd__stars" aria-hidden="true"><?php echo str_repeat( encantees_icon( 'star', 16 ), 5 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
										<a href="#reviews"><?php esc_html_e( 'No reviews yet', 'encantees' ); ?></a>
									<?php endif; ?>
								</p>
							<?php endif; ?>

							<div class="enc-pd__pricebox">
								<p class="enc-pd__price price" data-enc-price><?php echo wp_kses_post( $product->get_price_html() ); ?></p>
								<span class="enc-pd__save" data-enc-save-out<?php echo $encantees_save > 0 ? '' : ' hidden'; ?>>
									<?php
									/* translators: %s: amount saved. */
									echo esc_html( $encantees_save > 0 ? sprintf( __( 'Save %s', 'encantees' ), encantees_money( $encantees_save ) ) : '' );
									?>
								</span>
							</div>
							<?php
							$encantees_note_bits = array_filter( array( (string) encantees_mod( 'product_price_note' ) ) );
							if ( $encantees_ml > 0 && $encantees_unit > 0 ) {
								/* translators: %s: price for 10 ml. */
								$encantees_note_bits[] = sprintf( __( '%s per 10 ml', 'encantees' ), encantees_money( $encantees_unit / $encantees_ml * 10 ) );
							}
							?>
							<?php if ( $encantees_note_bits ) : ?>
								<p class="enc-pd__pnote"><?php echo esc_html( implode( ' · ', $encantees_note_bits ) ); ?></p>
							<?php endif; ?>

							<?php if ( $encantees_pitch ) : ?>
								<p class="enc-pd__pitch"><?php echo esc_html( $encantees_pitch ); ?></p>
							<?php endif; ?>

							<?php if ( $encantees_worn || '' !== $encantees_season ) : ?>
								<dl class="enc-pd__traits">
									<?php if ( $encantees_worn ) : ?>
										<div>
											<dt><?php esc_html_e( 'Best worn', 'encantees' ); ?></dt>
											<dd>
												<?php foreach ( $encantees_times as $encantees_time => $encantees_time_label ) : ?>
													<?php if ( in_array( $encantees_time, $encantees_worn, true ) ) : ?>
														<span class="enc-pd__time is-on"><?php echo esc_html( $encantees_time_label ); ?></span>
													<?php else : ?>
														<span class="enc-pd__time"><s><?php echo esc_html( $encantees_time_label ); ?></s><span class="screen-reader-text"><?php esc_html_e( '(not suggested)', 'encantees' ); ?></span></span>
													<?php endif; ?>
												<?php endforeach; ?>
											</dd>
										</div>
									<?php endif; ?>
									<?php if ( '' !== $encantees_season ) : ?>
										<div>
											<dt><?php esc_html_e( 'Season', 'encantees' ); ?></dt>
											<dd><?php echo esc_html( $encantees_season ); ?></dd>
										</div>
									<?php endif; ?>
								</dl>
							<?php endif; ?>

							<div class="enc-pd__buy" data-enc-buy>
								<?php woocommerce_template_single_add_to_cart(); ?>
							</div>

							<?php if ( $encantees_wa && encantees_mod( 'product_whatsapp_label' ) ) : ?>
								<a class="enc-pd__ask" href="<?php echo esc_url( $encantees_wa ); ?>" target="_blank" rel="noopener"><?php echo encantees_icon( 'chat', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?><span><?php echo esc_html( encantees_mod( 'product_whatsapp_label' ) ); ?></span></a>
							<?php endif; ?>

							<?php if ( $encantees_info ) : ?>
								<ul class="enc-pd__perks">
									<?php foreach ( $encantees_info as $encantees_n => $encantees_row ) : ?>
										<li>
											<?php echo encantees_icon( $encantees_icons[ $encantees_n ], 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
											<span><strong><?php echo esc_html( $encantees_row[0] ); ?></strong><?php if ( '' !== $encantees_row[1] ) : ?><span><?php echo esc_html( $encantees_row[1] ); ?></span><?php endif; ?></span>
										</li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>

							<div class="enc-pd__extra"><?php do_action( 'woocommerce_single_product_summary' ); ?></div>
						</div>

						<div class="enc-pd__details">
							<?php if ( '' !== $encantees_desc ) : ?>
								<details class="enc-acc"<?php echo $encantees_opened ? '' : ' open'; ?>>
									<summary><?php esc_html_e( 'About this perfume', 'encantees' ); ?><span class="enc-acc__sign" aria-hidden="true"></span></summary>
									<div class="enc-acc__body"><?php the_content(); ?></div>
								</details>
								<?php $encantees_opened = true; ?>
							<?php endif; ?>
							<?php if ( $encantees_attrs ) : ?>
								<details class="enc-acc"<?php echo $encantees_opened ? '' : ' open'; ?>>
									<summary><?php esc_html_e( 'Details', 'encantees' ); ?><span class="enc-acc__sign" aria-hidden="true"></span></summary>
									<div class="enc-acc__body">
										<dl class="enc-pd__attrs">
											<?php foreach ( $encantees_attrs as $encantees_attr ) : ?>
												<div><dt><?php echo esc_html( $encantees_attr[0] ); ?></dt><dd><?php echo esc_html( $encantees_attr[1] ); ?></dd></div>
											<?php endforeach; ?>
										</dl>
									</div>
								</details>
								<?php $encantees_opened = true; ?>
							<?php endif; ?>
							<?php if ( '' !== $encantees_wear ) : ?>
								<details class="enc-acc"<?php echo $encantees_opened ? '' : ' open'; ?>>
									<summary><?php esc_html_e( 'How to wear it', 'encantees' ); ?><span class="enc-acc__sign" aria-hidden="true"></span></summary>
									<div class="enc-acc__body"><?php echo wp_kses_post( wpautop( esc_html( $encantees_wear ) ) ); ?></div>
								</details>
								<?php $encantees_opened = true; ?>
							<?php endif; ?>
							<?php if ( '' !== $encantees_ingr ) : ?>
								<details class="enc-acc"<?php echo $encantees_opened ? '' : ' open'; ?>>
									<summary><?php esc_html_e( 'Ingredients', 'encantees' ); ?><span class="enc-acc__sign" aria-hidden="true"></span></summary>
									<div class="enc-acc__body"><?php echo wp_kses_post( wpautop( esc_html( $encantees_ingr ) ) ); ?></div>
								</details>
								<?php $encantees_opened = true; ?>
							<?php endif; ?>
							<?php if ( '' !== $encantees_ship ) : ?>
								<details class="enc-acc"<?php echo $encantees_opened ? '' : ' open'; ?>>
									<summary><?php esc_html_e( 'Shipping and returns', 'encantees' ); ?><span class="enc-acc__sign" aria-hidden="true"></span></summary>
									<div class="enc-acc__body"><?php echo wp_kses_post( wpautop( esc_html( $encantees_ship ) ) ); ?></div>
								</details>
							<?php endif; ?>
						</div>

					</div>
				</div>

				<?php if ( $encantees_stages ) : ?>
					<section class="enc-pd__notes" aria-labelledby="enc-notes-title">
						<div class="enc-wrap">
							<div class="enc-pd__head">
								<div>
									<p class="enc-eyebrow"><?php esc_html_e( 'The notes', 'encantees' ); ?></p>
									<h2 class="enc-h2 enc-h2--sm" id="enc-notes-title"><?php echo esc_html( encantees_mod( 'product_notes_title' ) ); ?></h2>
								</div>
								<?php if ( encantees_mod( 'product_notes_text' ) ) : ?>
									<p class="enc-pd__headtext"><?php echo esc_html( encantees_mod( 'product_notes_text' ) ); ?></p>
								<?php endif; ?>
							</div>
							<ol class="enc-pd__stages">
								<?php foreach ( $encantees_stages as $encantees_n => $encantees_stage ) : ?>
									<li class="enc-pd__stagecol">
										<span class="enc-pd__dotmark" aria-hidden="true"></span>
										<p class="enc-pd__stagelabel"><span><?php echo esc_html( sprintf( '%02d · %s', $encantees_n + 1, $encantees_stage[0] ) ); ?></span> <?php echo esc_html( $encantees_stage[1] ); ?></p>
										<h3 class="enc-pd__stagenote"><?php echo esc_html( $encantees_stage[2] ); ?></h3>
										<?php if ( '' !== $encantees_stage[3] ) : ?>
											<p class="enc-pd__stagetext"><?php echo esc_html( $encantees_stage[3] ); ?></p>
										<?php endif; ?>
									</li>
								<?php endforeach; ?>
							</ol>
						</div>
					</section>
				<?php endif; ?>

				<?php if ( $encantees_steps ) : ?>
					<section class="enc-pd__made" aria-labelledby="enc-made-title">
						<div class="enc-wrap">
							<div class="enc-pd__madepanel">
								<div>
									<p class="enc-eyebrow enc-eyebrow--gold"><?php esc_html_e( 'Made by Encantees', 'encantees' ); ?></p>
									<h2 class="enc-h2 enc-h2--sm" id="enc-made-title"><?php echo esc_html( encantees_mod( 'product_made_title' ) ); ?></h2>
									<?php if ( encantees_mod( 'product_made_text' ) ) : ?>
										<p class="enc-pd__madetext"><?php echo esc_html( str_replace( '{product}', $encantees_name, encantees_mod( 'product_made_text' ) ) ); ?></p>
									<?php endif; ?>
									<a class="enc-link enc-link--light" href="<?php echo esc_url( home_url( '/#how-its-made' ) ); ?>"><span><?php esc_html_e( 'See how it’s made', 'encantees' ); ?></span><?php echo encantees_icon( 'arrow-right', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></a>
								</div>
								<ol class="enc-pd__steps">
									<?php foreach ( array_slice( $encantees_steps, 0, 4 ) as $encantees_n => $encantees_step ) : ?>
										<li>
											<span class="enc-pd__stepnum"><?php echo esc_html( sprintf( '%02d', $encantees_n + 1 ) ); ?></span>
											<span class="enc-pd__steptitle"><?php echo esc_html( $encantees_step['title'] ); ?></span>
											<?php if ( '' !== $encantees_step['short'] ) : ?>
												<span class="enc-pd__steptext"><?php echo esc_html( $encantees_step['short'] ); ?></span>
											<?php endif; ?>
										</li>
									<?php endforeach; ?>
								</ol>
							</div>
						</div>
					</section>
				<?php endif; ?>

				<?php if ( $encantees_reviews ) : ?>
					<section class="enc-pd__reviews" aria-labelledby="enc-reviews-title">
						<div class="enc-wrap">
							<div class="enc-pd__reviewsgrid">
								<div>
									<p class="enc-eyebrow"><?php esc_html_e( 'Reviews', 'encantees' ); ?></p>
									<h2 class="enc-h2 enc-h2--sm" id="enc-reviews-title"><?php esc_html_e( 'What people say.', 'encantees' ); ?></h2>
									<?php if ( wc_review_ratings_enabled() && $product->get_review_count() ) : ?>
										<p class="enc-pd__score">
											<?php echo wc_get_rating_html( $product->get_average_rating(), $product->get_review_count() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WooCommerce markup. ?>
											<?php
											/* translators: 1: average rating, 2: number of reviews. */
											echo esc_html( sprintf( _n( '%1$s out of 5 from %2$s review', '%1$s out of 5 from %2$s reviews', $product->get_review_count(), 'encantees' ), number_format_i18n( (float) $product->get_average_rating(), 1 ), number_format_i18n( $product->get_review_count() ) ) );
											?>
										</p>
									<?php else : ?>
										<p class="enc-pd__headtext"><?php esc_html_e( 'Reviews come from people who bought this perfume. Their stars and words show here.', 'encantees' ); ?></p>
									<?php endif; ?>
								</div>
								<div class="enc-pd__reviewsbox<?php echo $product->get_review_count() ? ' has-reviews' : ''; ?>" data-enc-reviews data-write="<?php esc_attr_e( 'Write a review', 'encantees' ); ?>" data-invite="<?php esc_attr_e( 'Tell others how it wears on you: how long it lasts, when you wear it, and what people notice.', 'encantees' ); ?>">
									<?php comments_template(); ?>
								</div>
							</div>
						</div>
					</section>
				<?php endif; ?>

				<div class="enc-wrap"><?php do_action( 'woocommerce_after_single_product_summary' ); ?></div>

				<?php if ( $encantees_more ) : ?>
					<section class="enc-pd__related" aria-labelledby="enc-related-title">
						<div class="enc-wrap">
							<div class="enc-pd__head enc-pd__head--row">
								<h2 class="enc-h2 enc-h2--sm" id="enc-related-title"><?php echo esc_html( encantees_mod( 'product_related_title' ) ); ?></h2>
								<a class="enc-link" href="<?php echo esc_url( $encantees_shop_url ); ?>"><span><?php esc_html_e( 'See all perfumes', 'encantees' ); ?></span><?php echo encantees_icon( 'arrow-right', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></a>
							</div>
							<div class="enc-pgrid enc-pgrid--related">
								<?php
								foreach ( $encantees_more as $encantees_item ) {
									encantees_shop_card( $encantees_item, 'h3' );
								}
								?>
							</div>
						</div>
					</section>
				<?php endif; ?>

				<?php if ( $encantees_can_buy && ! $product->is_type( array( 'grouped', 'external' ) ) ) : ?>
					<div class="enc-pd__bar" data-enc-bar hidden>
						<p class="enc-pd__barinfo">
							<span class="enc-pd__barprice" data-enc-bar-price><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
							<span class="enc-pd__barname"><?php echo esc_html( $encantees_sub ? $encantees_name . ' · ' . $encantees_sub : $encantees_name ); ?></span>
						</p>
						<button class="enc-btn enc-btn--navy enc-pd__baradd" type="button" data-enc-bar-add><?php esc_html_e( 'Add to cart', 'encantees' ); ?></button>
					</div>
				<?php endif; ?>
			</div>

			<?php do_action( 'woocommerce_after_single_product' ); ?>
		</div>
		<?php
	endwhile;
	get_footer();
	return;
endif;

/*
 * Cart, checkout, account and anything else WooCommerce sends here: its own layout.
 */
if ( ! ( is_shop() || is_product_taxonomy() ) ) :
	?>
	<div class="enc-wrap enc-shop">
		<?php
		if ( function_exists( 'woocommerce_breadcrumb' ) ) {
			woocommerce_breadcrumb();
		}
		woocommerce_content();
		?>
	</div>
	<?php
	get_footer();
	return;
endif;

/*
 * Shop, category and mood pages.
 */
$encantees_term     = is_product_taxonomy() ? get_queried_object() : null;
$encantees_mood     = sanitize_title( (string) get_query_var( 'product_tag' ) );
$encantees_cat_now  = ( is_product_category() && $encantees_term ) ? $encantees_term->slug : '';
$encantees_shop_url = encantees_shop_url();
$encantees_paged    = max( 1, (int) get_query_var( 'paged' ) );
$encantees_found    = (int) $GLOBALS['wp_query']->found_posts;
$encantees_pages    = (int) $GLOBALS['wp_query']->max_num_pages;
$encantees_per_page = max( 1, (int) $GLOBALS['wp_query']->get( 'posts_per_page' ) );
$encantees_skipped  = ! empty( $GLOBALS['encantees_feature_skipped'] ) ? (int) $GLOBALS['encantees_feature_skipped'] : 0;
$encantees_total    = $encantees_found + ( $encantees_skipped ? 1 : 0 );
$encantees_feature  = ( $encantees_skipped && 1 === $encantees_paged ) ? wc_get_product( $encantees_skipped ) : null;
$encantees_filtered = '' !== $encantees_cat_now || '' !== $encantees_mood;

// Title and text: the shop's from the Customizer, a category's or mood's from its own name and description.
if ( $encantees_term && ! ( is_product_tag() && is_shop() ) ) {
	$encantees_title = $encantees_term->name;
	$encantees_gold  = '';
	$encantees_intro = wp_strip_all_tags( term_description( $encantees_term ) );
} else {
	$encantees_title = encantees_mod( 'shop_title' );
	$encantees_gold  = encantees_mod( 'shop_title_gold' );
	$encantees_intro = encantees_mod( 'shop_intro' );
}

// Who it's for: All plus each top-level category that has products, with counts. A chosen mood is kept.
$encantees_cats = get_terms(
	array(
		'taxonomy'   => 'product_cat',
		'parent'     => 0,
		'hide_empty' => true,
		'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
	)
);
$encantees_cats = is_wp_error( $encantees_cats ) ? array() : $encantees_cats;
$encantees_pill = array(
	array(
		'label'   => __( 'All', 'encantees' ),
		'url'     => $encantees_mood ? add_query_arg( 'product_tag', $encantees_mood, $encantees_shop_url ) : $encantees_shop_url,
		'current' => '' === $encantees_cat_now,
		'count'   => encantees_shop_count( '', $encantees_mood ),
	),
);
foreach ( $encantees_cats as $encantees_cat ) {
	$encantees_link   = get_term_link( $encantees_cat );
	$encantees_pill[] = array(
		'label'   => $encantees_cat->name,
		'url'     => $encantees_mood ? add_query_arg( 'product_tag', $encantees_mood, $encantees_link ) : $encantees_link,
		'current' => $encantees_cat->slug === $encantees_cat_now,
		'count'   => encantees_shop_count( $encantees_cat->slug, $encantees_mood ),
	);
}

// The mood list filters the page you are on (the shop or a category), with counts.
$encantees_base  = $encantees_cat_now ? get_term_link( $encantees_term ) : $encantees_shop_url;
$encantees_moods = array(
	array(
		'label'   => __( 'All moods', 'encantees' ),
		'notes'   => __( 'Every scent family', 'encantees' ),
		'url'     => $encantees_base,
		'current' => '' === $encantees_mood,
		'count'   => encantees_shop_count( $encantees_cat_now, '' ),
	),
);
foreach ( encantees_moods() as $encantees_slug => $encantees_info ) {
	if ( ! term_exists( $encantees_slug, 'product_tag' ) ) {
		continue;
	}
	$encantees_moods[] = array(
		'label'   => $encantees_info['label'],
		'notes'   => implode( ', ', $encantees_info['notes'] ),
		'url'     => add_query_arg( 'product_tag', $encantees_slug, $encantees_base ),
		'current' => $encantees_slug === $encantees_mood,
		'count'   => encantees_shop_count( $encantees_cat_now, $encantees_slug ),
	);
}

// Chosen filters, each with a link that takes it away.
$encantees_chips = array();
if ( $encantees_cat_now ) {
	$encantees_chips[] = array( $encantees_term->name, $encantees_mood ? add_query_arg( 'product_tag', $encantees_mood, $encantees_shop_url ) : $encantees_shop_url );
}
if ( $encantees_mood ) {
	$encantees_mood_info = encantees_moods();
	$encantees_chips[]   = array( isset( $encantees_mood_info[ $encantees_mood ] ) ? $encantees_mood_info[ $encantees_mood ]['label'] : $encantees_mood, $encantees_base );
}

// WooCommerce prints these in our bar instead, and our empty state and "Show more" replace its notice and page numbers.
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );
remove_action( 'woocommerce_after_shop_loop', 'woocommerce_pagination', 10 );
remove_action( 'woocommerce_no_products_found', 'wc_no_products_found' );

// The quiz band comes after two rows of cards on page 1.
$encantees_band_at = ( encantees_mod( 'show_quiz' ) && 1 === $encantees_paged ) ? ( $encantees_feature ? 6 : 8 ) : 0;

// "Show more": how many have been shown up to this page.
$encantees_before = $encantees_skipped ? 1 : 0;
$encantees_upto   = $encantees_before + min( $encantees_found, $encantees_paged * $encantees_per_page );
$encantees_from   = $encantees_before + ( $encantees_paged - 1 ) * $encantees_per_page + 1;
$encantees_next   = $encantees_paged < $encantees_pages ? get_pagenum_link( $encantees_paged + 1 ) : '';
$encantees_prev   = $encantees_paged > 1 ? get_pagenum_link( $encantees_paged - 1 ) : '';
/* translators: 1: perfumes shown so far, 2: all perfumes. */
$encantees_showing = __( 'Showing %1$s of %2$s perfumes', 'encantees' );
/* translators: %s: number of perfumes. */
$encantees_all_text = __( 'That’s all %s perfumes.', 'encantees' );

// The quiz band: the same three questions as the home page quiz, answered right here.
// It picks from the perfumes in view (this category or mood, or the whole shop).
$encantees_quiz_products = $encantees_band_at ? encantees_quiz_data( encantees_quiz_collection( $encantees_term ) ) : array();

$encantees_band_html = static function () use ( $encantees_quiz_products ) {
	$questions = encantees_quiz_questions();
	$total     = count( $questions );
	?>
	<div class="enc-pgrid__band">
		<div class="enc-quizband">
			<div>
				<p class="enc-eyebrow enc-eyebrow--gold"><?php esc_html_e( 'Not sure which one?', 'encantees' ); ?></p>
				<h2 class="enc-quizband__title"><?php esc_html_e( 'Find your scent in 30 seconds.', 'encantees' ); ?></h2>
				<p class="enc-quizband__text"><?php esc_html_e( 'Three quick questions. The quiz picks from this collection for you.', 'encantees' ); ?></p>
			</div>
			<div class="enc-quizband__card" data-enc-quiz>
				<?php foreach ( $questions as $q => $question ) : ?>
					<div class="enc-quizband__step" data-step="<?php echo esc_attr( $q ); ?>"<?php echo $q ? ' hidden' : ''; ?>>
						<div class="enc-quizband__q">
							<h3 class="enc-quizband__qtext" tabindex="-1" data-enc-quiz-q><?php echo esc_html( $question['text'] ); ?></h3>
							<span class="enc-quizband__meta">
								<?php if ( $q ) : ?>
									<button class="enc-quizband__back" type="button" data-enc-quiz-back><?php echo encantees_icon( 'arrow-left', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?><span><?php esc_html_e( 'Back', 'encantees' ); ?></span></button>
								<?php endif; ?>
								<span class="enc-quizband__count">
									<?php
									/* translators: 1: question number, 2: number of questions. */
									echo esc_html( sprintf( __( '%1$d of %2$d', 'encantees' ), $q + 1, $total ) );
									?>
									<span aria-hidden="true" class="enc-quizband__steps">
										<?php for ( $n = 0; $n < $total; $n++ ) : ?>
											<span<?php echo $n <= $q ? ' class="is-on"' : ''; ?>></span>
										<?php endfor; ?>
									</span>
								</span>
							</span>
						</div>
						<div class="enc-quizband__opts">
							<?php foreach ( $question['opts'] as $opt ) : ?>
								<button class="enc-quizband__opt" type="button" data-value="<?php echo esc_attr( $opt[0] ); ?>" data-label="<?php echo esc_attr( $opt[1] ); ?>" title="<?php echo esc_attr( $opt[2] ); ?>"><?php echo esc_html( $opt[1] ); ?></button>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endforeach; ?>

				<div class="enc-quizband__result" data-enc-quiz-result hidden>
					<div class="enc-quizband__match">
						<a class="enc-quizband__img" data-r="view" href="#" tabindex="-1" aria-hidden="true"><img data-r="img" src="" alt="" width="96" height="96" loading="lazy"></a>
						<div class="enc-quizband__info">
							<p class="enc-eyebrow enc-eyebrow--gold" tabindex="-1" data-r="heading"><?php esc_html_e( 'Your match', 'encantees' ); ?></p>
							<h3 class="enc-quizband__name" data-r="name"></h3>
							<p class="enc-quizband__price" data-r="price"></p>
							<p class="enc-quizband__for"><?php esc_html_e( 'Picked for:', 'encantees' ); ?> <span data-r="for"></span></p>
						</div>
					</div>
					<div class="enc-quizband__actions">
						<span data-r="cart"></span>
						<a class="enc-btn enc-btn--outline-light" data-r="view" href="#"><?php esc_html_e( 'View perfume', 'encantees' ); ?></a>
						<button class="enc-quizband__again" type="button" data-enc-quiz-restart><?php esc_html_e( 'Start again', 'encantees' ); ?></button>
					</div>
				</div>

				<script type="application/json" data-enc-quiz-data><?php echo wp_json_encode( array( 'products' => $encantees_quiz_products, 'i18n' => array( 'add' => __( 'Add to cart', 'encantees' ) ) ), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ); ?></script>
			</div>
		</div>
	</div>
	<?php
};
?>
<div class="enc-shoppage">

	<section class="enc-shophead" aria-labelledby="enc-shop-title">
		<div class="enc-wrap">
			<p class="enc-pagehero__issue">
				<span class="enc-shop__trail">
					<a href="<?php echo esc_url( $encantees_shop_url ); ?>"><?php esc_html_e( 'Shop', 'encantees' ); ?></a>
					<?php if ( $encantees_term && ! is_shop() ) : ?>
						<span aria-hidden="true">/</span> <?php echo esc_html( $encantees_term->name ); ?>
					<?php endif; ?>
				</span>
				<?php if ( encantees_mod( 'shop_issue' ) ) : ?>
					<span><?php echo esc_html( encantees_mod( 'shop_issue' ) ); ?></span>
				<?php endif; ?>
				<span>
					<?php
					/* translators: %s: number of perfumes. */
					echo esc_html( sprintf( _n( '%s perfume', '%s perfumes', $encantees_total, 'encantees' ), number_format_i18n( $encantees_total ) ) );
					?>
				</span>
			</p>

			<div class="enc-shophead__grid">
				<div class="enc-shophead__main">
					<h1 class="enc-shophead__title" id="enc-shop-title">
						<?php echo esc_html( $encantees_title ); ?>
						<?php if ( $encantees_gold ) : ?>
							<span><?php echo esc_html( $encantees_gold ); ?></span>
						<?php endif; ?>
					</h1>
					<?php if ( $encantees_intro ) : ?>
						<p class="enc-shophead__intro"><?php echo esc_html( $encantees_intro ); ?></p>
					<?php endif; ?>
					<?php if ( count( $encantees_pill ) > 1 ) : ?>
						<p class="enc-shophead__label" id="enc-for-label"><?php esc_html_e( 'Who it’s for', 'encantees' ); ?></p>
						<nav class="enc-shophead__pills" aria-labelledby="enc-for-label">
							<?php foreach ( $encantees_pill as $encantees_item ) : ?>
								<a class="enc-pill<?php echo $encantees_item['current'] ? ' is-current' : ''; ?><?php echo $encantees_item['count'] ? '' : ' is-empty'; ?>" href="<?php echo esc_url( $encantees_item['url'] ); ?>"<?php echo $encantees_item['current'] ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $encantees_item['label'] ); ?><span class="enc-pill__count"><?php echo esc_html( number_format_i18n( $encantees_item['count'] ) ); ?></span></a>
							<?php endforeach; ?>
						</nav>
					<?php endif; ?>
				</div>

				<?php if ( count( $encantees_moods ) > 1 ) : ?>
					<div class="enc-shophead__moods">
						<p class="enc-shophead__label enc-shophead__label--row" id="enc-mood-label"><span><?php esc_html_e( 'Shop by mood', 'encantees' ); ?></span><span class="enc-shophead__hint" aria-hidden="true"><?php esc_html_e( 'Tap one to filter', 'encantees' ); ?></span></p>
						<nav class="enc-moodlist" aria-labelledby="enc-mood-label">
							<?php foreach ( $encantees_moods as $encantees_n => $encantees_item ) : ?>
								<a class="enc-moodrow<?php echo $encantees_item['current'] ? ' is-current' : ''; ?><?php echo $encantees_item['count'] ? '' : ' is-empty'; ?>" href="<?php echo esc_url( $encantees_item['url'] ); ?>"<?php echo $encantees_item['current'] ? ' aria-current="true"' : ''; ?>>
									<span class="enc-moodrow__num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $encantees_n ) ); ?></span>
									<span class="enc-moodrow__words"><span class="enc-moodrow__label"><?php echo esc_html( $encantees_item['label'] ); ?></span><span class="enc-moodrow__notes"><?php echo esc_html( $encantees_item['notes'] ); ?></span></span>
									<span class="enc-moodrow__count">
										<?php echo esc_html( number_format_i18n( $encantees_item['count'] ) ); ?>
										<span class="screen-reader-text"><?php echo esc_html( _n( 'perfume', 'perfumes', $encantees_item['count'], 'encantees' ) ); ?></span>
									</span>
									<span class="enc-moodrow__arrow" aria-hidden="true"><?php echo encantees_icon( 'arrow-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
								</a>
							<?php endforeach; ?>
						</nav>
					</div>
				<?php endif; ?>
			</div>

			<div class="enc-toolbar">
				<div class="enc-toolbar__left">
					<p class="enc-toolbar__count">
						<?php
						/* translators: %s: number of perfumes. */
						echo esc_html( sprintf( _n( '%s perfume', '%s perfumes', $encantees_total, 'encantees' ), number_format_i18n( $encantees_total ) ) );
						?>
					</p>
					<?php foreach ( $encantees_chips as $encantees_chip ) : ?>
						<a class="enc-toolbar__chip" href="<?php echo esc_url( $encantees_chip[1] ); ?>">
							<?php echo esc_html( $encantees_chip[0] ); ?>
							<?php echo encantees_icon( 'close', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
							<span class="screen-reader-text"><?php esc_html_e( '(remove this filter)', 'encantees' ); ?></span>
						</a>
					<?php endforeach; ?>
					<?php if ( $encantees_filtered ) : ?>
						<a class="enc-link enc-toolbar__clear" href="<?php echo esc_url( $encantees_shop_url ); ?>"><span><?php esc_html_e( 'Clear all', 'encantees' ); ?></span></a>
					<?php endif; ?>
				</div>
				<?php if ( $encantees_total > 1 ) : ?>
					<div class="enc-toolbar__sort">
						<span class="enc-toolbar__sortlabel" aria-hidden="true"><?php esc_html_e( 'Sort by', 'encantees' ); ?></span>
						<?php woocommerce_catalog_ordering(); ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<section class="enc-shopbody" aria-label="<?php esc_attr_e( 'Perfumes', 'encantees' ); ?>">
		<div class="enc-wrap">
			<?php if ( woocommerce_product_loop() ) : ?>

				<?php do_action( 'woocommerce_before_shop_loop' ); ?>

				<div class="enc-pgrid" data-enc-grid>
					<?php if ( $encantees_feature ) : ?>
						<?php
						$encantees_f_mood  = encantees_product_mood( $encantees_feature );
						$encantees_f_chips = encantees_note_chips( $encantees_feature );
						$encantees_f_pitch = encantees_product_pitch( $encantees_feature );
						$encantees_f_url   = $encantees_feature->get_permalink();
						$encantees_f_label = array_filter( array( encantees_mod( 'shop_feature_label' ), $encantees_f_mood ? $encantees_f_mood['label'] : '' ) );
						?>
						<article class="enc-feature">
							<div class="enc-feature__text">
								<div>
									<?php if ( $encantees_f_label ) : ?>
										<p class="enc-eyebrow enc-eyebrow--gold"><?php echo esc_html( implode( ' · ', $encantees_f_label ) ); ?></p>
									<?php endif; ?>
									<h2 class="enc-feature__title"><a href="<?php echo esc_url( $encantees_f_url ); ?>"><?php echo esc_html( encantees_product_name( $encantees_feature ) ); ?></a></h2>
									<?php if ( $encantees_f_pitch ) : ?>
										<p class="enc-feature__pitch"><?php echo esc_html( $encantees_f_pitch ); ?></p>
									<?php endif; ?>
									<?php if ( $encantees_f_chips ) : ?>
										<ul class="enc-feature__chips" aria-label="<?php esc_attr_e( 'Notes', 'encantees' ); ?>">
											<?php foreach ( array_slice( $encantees_f_chips, 0, 3 ) as $encantees_chip ) : ?>
												<li><?php echo esc_html( $encantees_chip ); ?></li>
											<?php endforeach; ?>
										</ul>
									<?php endif; ?>
								</div>
								<div>
									<p class="enc-feature__price">
										<span class="enc-price enc-price--light"><?php echo wp_kses_post( $encantees_feature->get_price_html() ); ?></span>
										<?php echo encantees_sale_badge( $encantees_feature, 'enc-feature__badge' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
									</p>
									<div class="enc-feature__actions">
										<?php encantees_add_to_cart_button( $encantees_feature, array( 'class' => 'enc-btn enc-btn--gold' ) ); ?>
										<a class="enc-link enc-link--light" href="<?php echo esc_url( $encantees_f_url ); ?>"><span><?php esc_html_e( 'View perfume', 'encantees' ); ?></span></a>
									</div>
								</div>
							</div>
							<a class="enc-feature__media" href="<?php echo esc_url( $encantees_f_url ); ?>" tabindex="-1" aria-hidden="true">
								<?php echo $encantees_feature->get_image( 'woocommerce_single', array( 'class' => 'enc-feature__img' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WooCommerce image markup. ?>
							</a>
						</article>
					<?php endif; ?>

					<?php
					$encantees_i         = 0;
					$encantees_band_done = false;
					while ( have_posts() ) :
						the_post();
						$encantees_product = wc_get_product( get_the_ID() );
						if ( ! $encantees_product || ! $encantees_product->is_visible() ) {
							continue;
						}
						$encantees_i++;
						encantees_shop_card( $encantees_product );
						if ( $encantees_band_at && $encantees_i === $encantees_band_at ) {
							$encantees_band_html();
							$encantees_band_done = true;
						}
					endwhile;
					if ( $encantees_band_at && ! $encantees_band_done && $encantees_i > 0 ) {
						$encantees_band_html();
					}
					?>
				</div>

				<?php do_action( 'woocommerce_after_shop_loop' ); ?>

				<nav class="enc-pager" aria-label="<?php esc_attr_e( 'More perfumes', 'encantees' ); ?>" data-enc-pager data-total="<?php echo esc_attr( $encantees_total ); ?>" data-shown="<?php echo esc_attr( $encantees_upto ); ?>" data-showing="<?php echo esc_attr( $encantees_showing ); ?>" data-all="<?php echo esc_attr( $encantees_all_text ); ?>">
					<?php if ( $encantees_next || $encantees_prev ) : ?>
						<p class="enc-pager__text" data-enc-pager-text aria-live="polite">
							<?php
							if ( 1 === $encantees_paged ) {
								echo esc_html( sprintf( $encantees_showing, number_format_i18n( $encantees_upto ), number_format_i18n( $encantees_total ) ) );
							} else {
								/* translators: 1: first perfume number on this page, 2: last perfume number, 3: all perfumes. */
								echo esc_html( sprintf( __( 'Showing %1$s–%2$s of %3$s perfumes', 'encantees' ), number_format_i18n( $encantees_from ), number_format_i18n( $encantees_upto ), number_format_i18n( $encantees_total ) ) );
							}
							?>
						</p>
						<span class="enc-pager__bar" aria-hidden="true"><span data-enc-pager-bar style="width: <?php echo esc_attr( round( $encantees_upto / max( 1, $encantees_total ) * 100 ) ); ?>%"></span></span>
						<span class="enc-pager__links">
							<?php if ( $encantees_next ) : ?>
								<a class="enc-btn enc-btn--outline-navy enc-pager__more" href="<?php echo esc_url( $encantees_next ); ?>" data-enc-more><span><?php esc_html_e( 'Show more perfumes', 'encantees' ); ?></span><?php echo encantees_icon( 'chevron', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></a>
							<?php endif; ?>
							<?php if ( $encantees_prev ) : ?>
								<a class="enc-link" href="<?php echo esc_url( $encantees_prev ); ?>"><span><?php esc_html_e( 'See earlier perfumes', 'encantees' ); ?></span></a>
							<?php endif; ?>
						</span>
					<?php elseif ( $encantees_total > 1 ) : ?>
						<p class="enc-pager__text"><?php echo esc_html( sprintf( $encantees_all_text, number_format_i18n( $encantees_total ) ) ); ?></p>
					<?php endif; ?>
				</nav>

			<?php else : ?>

				<?php do_action( 'woocommerce_no_products_found' ); ?>
				<div class="enc-shopempty">
					<p class="enc-eyebrow"><?php esc_html_e( 'Nothing here yet', 'encantees' ); ?></p>
					<h2 class="enc-h2 enc-h2--sm"><?php esc_html_e( 'No perfumes match these filters.', 'encantees' ); ?></h2>
					<p class="enc-shopempty__text"><?php esc_html_e( 'Try another mood, or see the whole collection.', 'encantees' ); ?></p>
					<a class="enc-btn enc-btn--navy enc-btn--lg" href="<?php echo esc_url( $encantees_shop_url ); ?>"><span><?php esc_html_e( 'See all perfumes', 'encantees' ); ?></span></a>
				</div>

			<?php endif; ?>
		</div>
	</section>

	<?php
	$encantees_promises = encantees_mod( 'shop_show_promises' ) ? array_slice( encantees_why_items(), 0, 4 ) : array();
	if ( $encantees_promises ) :
		$encantees_promise_icons = array( 'drop', 'card', 'box', 'return' );
		?>
		<section class="enc-promises" aria-labelledby="enc-promises-title">
			<div class="enc-wrap">
				<h2 class="enc-promises__title" id="enc-promises-title"><?php esc_html_e( 'With every order', 'encantees' ); ?></h2>
				<ul class="enc-promises__list">
					<?php foreach ( $encantees_promises as $encantees_n => $encantees_promise ) : ?>
						<li>
							<?php echo encantees_icon( $encantees_promise_icons[ $encantees_n ], 28 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
							<p class="enc-promises__name"><?php echo esc_html( $encantees_promise['title'] ); ?></p>
							<?php if ( '' !== $encantees_promise['text'] ) : ?>
								<p class="enc-promises__text"><?php echo esc_html( $encantees_promise['text'] ); ?></p>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>
	<?php endif; ?>

</div>
<?php
get_footer();
