<?php
/**
 * The front page template
 *
 * The homepage is built from the FSG section blocks in `blocks/` (Hero,
 * Our partners, Our services, …), edited in the block editor. This template
 * only adds the site header and footer around them.
 *
 * @package fsg
 */

get_header();
?>

	<main id="main">
		<?php
		while ( have_posts() ) :
			the_post();
			the_content();
		endwhile;
		?>
	</main><!-- #main -->

<?php
get_footer();
