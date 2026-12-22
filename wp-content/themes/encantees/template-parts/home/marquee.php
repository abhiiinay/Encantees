<?php
/**
 * Home: scrolling gold strip.
 *
 * @package Encantees
 */

defined( 'ABSPATH' ) || exit;

$encantees_items = encantees_lines( 'marquee' );
if ( ! $encantees_items ) {
	return;
}
?>
<section class="enc-strip" aria-label="<?php esc_attr_e( 'Why shop with us', 'encantees' ); ?>">
	<div class="enc-strip__track">
		<?php for ( $encantees_copy = 0; $encantees_copy < 2; $encantees_copy++ ) : ?>
			<ul class="enc-strip__group"<?php echo $encantees_copy ? ' aria-hidden="true"' : ''; ?>>
				<?php foreach ( $encantees_items as $encantees_item ) : ?>
					<li><?php echo esc_html( $encantees_item ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endfor; ?>
	</div>
</section>
