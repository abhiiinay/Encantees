<?php
/**
 * Home: why Encantees — four reasons and a spinning "100% original" seal.
 * Edit the reasons in Appearance → Customize → Encantees home page → Duo and Why Encantees.
 *
 * @package Encantees
 */

defined( 'ABSPATH' ) || exit;

$encantees_items = encantees_why_items();
if ( ! $encantees_items ) {
	return;
}
$encantees_icons = array( 'shield', 'card', 'truck', 'return' );
$encantees_wa    = encantees_whatsapp_url();
$encantees_quiz  = encantees_mod( 'show_quiz' );
?>
<section class="enc-section enc-section--pearl">
	<div class="enc-wrap enc-why">
		<div class="enc-why__intro">
			<div>
				<p class="enc-eyebrow"><?php esc_html_e( 'Why Encantees', 'encantees' ); ?></p>
				<h2 class="enc-h2"><?php echo esc_html( encantees_mod( 'why_title' ) ); ?></h2>
				<p class="enc-why__text"><?php echo esc_html( encantees_mod( 'why_text' ) ); ?></p>
			</div>

			<div class="enc-why__help">
				<div class="enc-seal" aria-hidden="true">
					<svg viewBox="0 0 200 200" focusable="false">
						<defs><path id="enc-seal-path" d="M100,100 m-80,0 a80,80 0 1,1 160,0 a80,80 0 1,1 -160,0"/></defs>
						<text textLength="500" lengthAdjust="spacing"><textPath href="#enc-seal-path"><?php echo esc_html( encantees_mod( 'why_seal' ) ); ?></textPath></text>
					</svg>
					<span class="enc-seal__core"><span class="enc-seal__big"><?php esc_html_e( '100%', 'encantees' ); ?></span><span class="enc-seal__small"><?php esc_html_e( 'Original', 'encantees' ); ?></span></span>
				</div>
				<?php if ( $encantees_quiz || $encantees_wa ) : ?>
					<p class="enc-why__helptext">
						<?php esc_html_e( 'Not sure what to pick?', 'encantees' ); ?>
						<?php if ( $encantees_quiz ) : ?>
							<a href="#scent-quiz"><?php esc_html_e( 'Take the scent quiz', 'encantees' ); ?></a><?php echo $encantees_wa ? ' ' . esc_html__( 'or', 'encantees' ) . ' ' : '.'; ?>
						<?php endif; ?>
						<?php if ( $encantees_wa ) : ?>
							<a href="<?php echo esc_url( $encantees_wa ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'message us on WhatsApp', 'encantees' ); ?></a>.
						<?php endif; ?>
					</p>
				<?php endif; ?>
			</div>
		</div>

		<div class="enc-why__grid">
			<?php foreach ( $encantees_items as $encantees_i => $encantees_item ) : ?>
				<div class="enc-reason<?php echo 0 === $encantees_i ? ' enc-reason--dark' : ''; ?>">
					<div class="enc-reason__top">
						<span class="enc-reason__icon"><?php echo encantees_icon( $encantees_icons[ $encantees_i % count( $encantees_icons ) ], 26 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
						<span class="enc-reason__num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $encantees_i + 1 ) ); ?></span>
					</div>
					<div>
						<h3 class="enc-reason__title"><?php echo esc_html( $encantees_item['title'] ); ?></h3>
						<?php if ( $encantees_item['text'] ) : ?>
							<p class="enc-reason__text"><?php echo esc_html( $encantees_item['text'] ); ?></p>
						<?php endif; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
