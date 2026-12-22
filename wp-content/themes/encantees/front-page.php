<?php
/**
 * Home page. Each section is a file in template-parts/home and can be switched off in
 * Appearance → Customize → Encantees home page → Show or hide sections.
 *
 * @package Encantees
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="enc-home">
	<?php
	get_template_part( 'template-parts/home/hero' );

	$encantees_sections = array(
		'marquee'     => 'show_marquee',
		'deal'        => 'show_deal',
		'moods'       => 'show_moods',
		'bestsellers' => 'show_bestsellers',
		'budget'      => 'show_budget',
		'story'       => 'show_story',
		'duo'         => 'show_duo',
		'quiz'        => 'show_quiz',
		'why'         => 'show_why',
		'brands'      => 'show_brands',
		'newsletter'  => 'show_newsletter',
	);
	foreach ( $encantees_sections as $encantees_part => $encantees_toggle ) {
		if ( encantees_mod( $encantees_toggle ) ) {
			get_template_part( 'template-parts/home/' . $encantees_part );
		}
	}
	?>
</div>
<?php
get_footer();
