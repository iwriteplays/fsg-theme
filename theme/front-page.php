<?php
/**
 * The front page template
 *
 * Built from the approved comp, `split-flap-v2a.html`.
 * Each section lives in its own part under `template-parts/home/`.
 *
 * @package fsg
 */

get_header();
?>

	<main id="main">
		<?php
		get_template_part( 'template-parts/home/hero' );
		get_template_part( 'template-parts/home/partners' );
		get_template_part( 'template-parts/home/services' );
		get_template_part( 'template-parts/home/approach' );
		get_template_part( 'template-parts/home/track-record' );
		get_template_part( 'template-parts/home/people' );
		get_template_part( 'template-parts/home/contact' );
		?>
	</main><!-- #main -->

<?php
get_footer();
