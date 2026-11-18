<?php
/**
 * Block: Our people (fsg/people)
 *
 * Strategy & Special Projects stays first (client request).
 *
 * @package fsg
 *
 * @var array $block      ACF block settings.
 * @var bool  $is_preview Whether this is the editor preview.
 */

?>

<section<?php echo fsg_block_attrs( $block, 'fsg-wrap fsg-section', array( 'aria-labelledby' => fsg_heading_id( $block ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php fsg_section_head( $block, $is_preview ); ?>
	<div class="fsg-expertise">
		<p class="fsg-eyebrow"<?php echo fsg_inline( 'expertise_label' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( get_field( 'expertise_label' ) ); ?></p>
		<p class="fsg-expertise__intro"<?php echo fsg_inline( 'expertise_intro' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( get_field( 'expertise_intro' ) ); ?></p>
		<ul class="fsg-grid fsg-expertise__list">
			<?php while ( have_rows( 'lanes' ) ) : ?>
				<?php the_row(); ?>
				<li>
					<p class="fsg-expertise__lane"><?php echo esc_html( get_sub_field( 'title' ) ); ?></p>
					<p class="fsg-expertise__detail"><?php echo esc_html( get_sub_field( 'detail' ) ); ?></p>
				</li>
			<?php endwhile; ?>
		</ul>
		<p class="fsg-expertise__note"<?php echo fsg_inline( 'expertise_note' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( get_field( 'expertise_note' ) ); ?></p>
	</div>
</section>
