<?php
/**
 * Block: Card grid (fsg/card-grid)
 *
 * A row of title + description cards: 2, 3, or 4 per row, with optional color
 * tiles, links, a label above, step numbers, a closing line, per-card anchors,
 * and ordered-list semantics for steps. Line breaks typed in a description
 * are kept.
 *
 * @package fsg
 *
 * @var array $block      ACF block settings.
 * @var bool  $is_preview Whether this is the editor preview.
 */

$fsg_columns = (int) get_field( 'columns' );
$fsg_columns = in_array( $fsg_columns, array( 2, 3, 4 ), true ) ? $fsg_columns : 3;
$fsg_span    = 'fsg-span-' . ( 12 / $fsg_columns );
$fsg_tiles   = (bool) get_field( 'tiles' );
$fsg_ordered = (bool) get_field( 'ordered' );
$fsg_label   = (string) get_field( 'label' );
$fsg_number  = (bool) get_field( 'numbered' );
$fsg_note    = (string) get_field( 'note' );
$fsg_index   = 0;
$fsg_list    = $fsg_ordered ? 'ol' : 'div';
$fsg_item    = $fsg_ordered ? 'li' : 'div';

$fsg_classes = 'fsg-part fsg-card-grid';
if ( $fsg_tiles ) {
	$fsg_classes .= ' fsg-card-grid--tiles';
}
if ( '' !== $fsg_label ) {
	$fsg_classes .= ' fsg-card-grid--labeled';
}
?>

<div<?php echo fsg_block_attrs( $block, $fsg_classes ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( '' !== $fsg_label ) : ?>
		<p class="fsg-eyebrow fsg-card-grid__label"<?php echo fsg_inline( 'label' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $fsg_label ); ?></p>
	<?php endif; ?>
	<<?php echo $fsg_list; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- 'ol' or 'div'. ?> class="fsg-grid fsg-grid--cards">
		<?php while ( have_rows( 'cards' ) ) : ?>
			<?php
			the_row();
			$fsg_title  = (string) get_sub_field( 'title' );
			$fsg_link   = get_sub_field( 'link' );
			$fsg_anchor = sanitize_title( (string) get_sub_field( 'anchor' ) );
			++$fsg_index;
			?>
			<<?php echo $fsg_item; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- 'li' or 'div'. ?> class="<?php echo esc_attr( $fsg_span ); ?>"<?php echo $fsg_anchor ? ' id="' . esc_attr( $fsg_anchor ) . '"' : ''; ?>>
				<?php if ( $fsg_tiles ) : ?>
					<div class="fsg-card__tile" aria-hidden="true">
						<?php
						echo fsg_get_flap_tile( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
							'',
							array(
								'size'    => 'mini',
								'color'   => get_sub_field( 'color' ) ? get_sub_field( 'color' ) : 'pink',
								'animate' => false,
							)
						);
						?>
					</div>
				<?php endif; ?>
				<?php if ( $fsg_number ) : ?>
					<?php
					fsg_flap_digits(
						array( sprintf( '%02d', $fsg_index ) ),
						array(
							'size'   => 'xs',
							'onview' => true,
							'class'  => 'fsg-card__number',
						)
					);
					?>
				<?php endif; ?>
				<h3 class="fsg-h3"><?php echo esc_html( $fsg_title ); ?></h3>
				<p class="fsg-body"><?php echo nl2br( esc_html( trim( (string) get_sub_field( 'body' ) ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped before nl2br. ?></p>
				<?php
				if ( ! empty( $fsg_link['url'] ) ) {
					echo fsg_get_link( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
						$fsg_link,
						'Learn more',
						'fsg-text-link fsg-card__link',
						'<span class="sr-only"> about ' . esc_html( strtolower( $fsg_title ) ) . '</span>'
					);
				}
				?>
			</<?php echo $fsg_item; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
		<?php endwhile; ?>
	</<?php echo $fsg_list; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( '' !== $fsg_note ) : ?>
		<p class="fsg-card-grid__note"<?php echo fsg_inline( 'note' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $fsg_note ); ?></p>
	<?php endif; ?>
</div>
