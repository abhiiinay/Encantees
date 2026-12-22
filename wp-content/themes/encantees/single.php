<?php
/**
 * Single blog post.
 *
 * @package Encantees
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="enc-wrap enc-page enc-page--narrow">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
			<header class="enc-page__head">
				<p class="enc-eyebrow"><?php echo esc_html( get_the_date() ); ?></p>
				<h1 class="enc-page__title"><?php the_title(); ?></h1>
			</header>
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="enc-single__img"><?php the_post_thumbnail( 'large' ); ?></div>
			<?php endif; ?>
			<div class="enc-content">
				<?php
				the_content();
				wp_link_pages();
				?>
			</div>
		</article>
		<?php
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
	endwhile;
	?>
</div>
<?php
get_footer();
