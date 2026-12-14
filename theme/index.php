<?php
/**
 * The fallback template
 *
 * The site is made of pages, so WordPress reaches this only for search
 * results and for any post, archive or attachment URL that happens to exist.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package fsg
 */

get_header();
?>

	<section id="primary">
		<main id="main">

			<?php if ( ! is_singular() ) : ?>
				<header class="page-header">
					<h1 class="page-title">
						<?php
						if ( is_search() ) {
							/* translators: %s: Search term. */
							printf( esc_html__( 'Search results for: %s', 'fsg' ), get_search_query() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_search_query() escapes.
						} elseif ( is_archive() ) {
							the_archive_title();
						} else {
							single_post_title();
						}
						?>
					</h1>
				</header>
			<?php endif; ?>

			<?php
			while ( have_posts() ) :
				the_post();

				if ( is_singular() ) :
					get_template_part( 'template-parts/content/content', 'page' );
				else :
					?>
					<article <?php fsg_content_class( 'entry-content' ); ?>>
						<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<?php the_excerpt(); ?>
					</article>
					<?php
				endif;
			endwhile;

			the_posts_pagination();

			if ( ! $wp_query->post_count ) :
				?>
				<div <?php fsg_content_class( 'page-content' ); ?>>
					<p><?php esc_html_e( 'Nothing was found. Try a different search.', 'fsg' ); ?></p>
					<?php get_search_form(); ?>
				</div>
				<?php
			endif;
			?>

		</main><!-- #main -->
	</section><!-- #primary -->

<?php
get_footer();
