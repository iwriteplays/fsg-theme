<?php
/**
 * Block: Our approach (fsg/approach)
 *
 * @package fsg
 *
 * @var array $block      ACF block settings.
 * @var bool  $is_preview Whether this is the editor preview.
 */

?>

<section<?php echo fsg_block_attrs( $block, 'fsg-wrap fsg-section', array( 'aria-labelledby' => fsg_heading_id( $block ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php fsg_section_head( $block, $is_preview ); ?>
	<ol class="fsg-grid fsg-cards">
		<?php while ( have_rows( 'steps' ) ) : ?>
			<?php the_row(); ?>
			<li class="fsg-card-3">
				<h3 class="fsg-h3"><?php echo esc_html( get_sub_field( 'title' ) ); ?></h3>
				<p class="fsg-body"><?php echo esc_html( get_sub_field( 'body' ) ); ?></p>
			</li>
		<?php endwhile; ?>
	</ol>
</section>
