<?php
/**
 * Pages, including Cart, Checkout and My account.
 *
 * @package Encantees
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="enc-wrap enc-page">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
			<header class="enc-page__head">
				<h1 class="enc-page__title"><?php the_title(); ?></h1>
			</header>
			<div class="enc-content">
				<?php
				the_content();
				wp_link_pages();
				?>
			</div>
		</article>
	<?php endwhile; ?>
</div>
<?php
get_footer();
