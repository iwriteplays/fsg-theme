<?php
/**
 * Block: List card (fsg/list-card)
 *
 * A white card with a label, a display-size intro, a three-per-row list of
 * title + detail items, and a closing line.
 *
 * @package fsg
 *
 * @var array $block      ACF block settings.
 * @var bool  $is_preview Whether this is the editor preview.
 */

?>

<div<?php echo fsg_block_attrs( $block, 'fsg-part fsg-list-card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<p class="fsg-eyebrow"<?php echo fsg_inline( 'label' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( get_field( 'label' ) ); ?></p>
	<p class="fsg-list-card__intro"<?php echo fsg_inline( 'intro' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( get_field( 'intro' ) ); ?></p>
	<ul class="fsg-grid fsg-list-card__list">
		<?php while ( have_rows( 'items' ) ) : ?>
			<?php the_row(); ?>
			<li class="fsg-span-4">
				<p class="fsg-list-card__title"><?php echo esc_html( get_sub_field( 'title' ) ); ?></p>
				<p class="fsg-list-card__detail"><?php echo esc_html( get_sub_field( 'detail' ) ); ?></p>
			</li>
		<?php endwhile; ?>
	</ul>
	<p class="fsg-list-card__note"<?php echo fsg_inline( 'note' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( get_field( 'note' ) ); ?></p>
</div>
