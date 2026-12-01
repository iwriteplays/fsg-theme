<?php
/**
 * Block: Stats (fsg/stats)
 *
 * Split-flap numbers with captions, two per row, animating on view. Screen
 * readers get the numbers and caption as one sr-only sentence; the visible
 * caption is aria-hidden.
 *
 * @package fsg
 *
 * @var array $block      ACF block settings.
 * @var bool  $is_preview Whether this is the editor preview.
 */

?>

<div<?php echo fsg_block_attrs( $block, 'fsg-part fsg-grid fsg-stats' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php while ( have_rows( 'stats' ) ) : ?>
		<?php
		the_row();
		$fsg_before = (string) get_sub_field( 'before' );
		$fsg_after  = (string) get_sub_field( 'after' );
		$fsg_color  = get_sub_field( 'highlight' ) ? 'pink' : 'ink';
		$fsg_parts  = '' === $fsg_after
			? array( array( $fsg_before, $fsg_color ) )
			: array( $fsg_before, '→', array( $fsg_after, $fsg_color ) );
		?>
		<div>
			<?php
			fsg_flap_digits(
				$fsg_parts,
				array(
					'onview' => true,
					'class'  => 'fsg-digits--wrap',
				)
			);
			?>
			<?php $fsg_caption = (string) get_sub_field( 'caption' ); ?>
			<p class="fsg-stat__caption"><span class="sr-only"><?php echo esc_html( fsg_stat_sr_text( $fsg_before, $fsg_after, $fsg_caption ) ); ?></span><span aria-hidden="true"><?php echo esc_html( $fsg_caption ); ?></span></p>
		</div>
	<?php endwhile; ?>
</div>
