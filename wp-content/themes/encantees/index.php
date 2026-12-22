<?php
/**
 * Fallback template: blog, archives and search results.
 *
 * @package Encantees
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="enc-wrap enc-page">
	<header class="enc-page__head">
		<h1 class="enc-page__title">
			<?php
			if ( is_search() ) {
				/* translators: %s: search term. */
				printf( esc_html__( 'Results for “%s”', 'encantees' ), esc_html( get_search_query() ) );
			} elseif ( is_archive() ) {
				echo esc_html( wp_strip_all_tags( get_the_archive_title() ) );
			} elseif ( is_home() && get_option( 'page_for_posts' ) ) {
				echo esc_html( get_the_title( get_option( 'page_for_posts' ) ) );
			} else {
				esc_html_e( 'Journal', 'encantees' );
			}
			?>
		</h1>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="enc-posts">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'enc-post' ); ?>>
					<?php if ( has_post_thumbnail() ) : ?>
						<a class="enc-post__img" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php the_post_thumbnail( 'medium_large' ); ?></a>
					<?php endif; ?>
					<h2 class="enc-post__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<div class="enc-post__excerpt"><?php the_excerpt(); ?></div>
				</article>
			<?php endwhile; ?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'Nothing found. Try another search.', 'encantees' ); ?></p>
		<?php get_search_form(); ?>
	<?php endif; ?>
</div>
<?php
get_footer();
