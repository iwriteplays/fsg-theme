<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default. Please note that
 * this is the WordPress construct of pages: specifically, posts with a post
 * type of `page`.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package fsg
 */

get_header();

/*
 * Pages built from FSG blocks (a Page hero, Section or Hero) render full
 * width, like the front page: no page title header or typography wrapper.
 */
if ( fsg_is_block_page() ) :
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
	return;
endif;
?>

	<section id="primary">
		<main id="main">

			<?php
			while ( have_posts() ) :
				the_post();

				get_template_part( 'template-parts/content/content', 'page' );
			endwhile; // End of the loop.
			?>

		</main><!-- #main -->
	</section><!-- #primary -->

<?php
get_footer();
