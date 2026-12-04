<?php
/**
 * Block: Hero (fsg/hero)
 *
 * Split-flap headline board, intro row, and an optional track-record counter.
 * With no counter (Before left empty), the intro fills the row.
 *
 * @package fsg
 *
 * @var array $block      ACF block settings.
 * @var bool  $is_preview Whether this is the editor preview.
 */

$fsg_stat_before = (string) get_field( 'stat_before' );
$fsg_stat_after  = (string) get_field( 'stat_after' );
$fsg_has_stat    = '' !== $fsg_stat_before;
$fsg_digits      = array( $fsg_stat_before );
if ( '' !== $fsg_stat_after ) {
	$fsg_digits[] = '→';
	$fsg_digits[] = array( $fsg_stat_after, 'pink' );
}
?>

<div<?php echo fsg_block_attrs( $block, 'fsg-wrap fsg-hero' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<h1 class="sr-only"><?php echo esc_html( get_field( 'board_heading' ) ); ?></h1>
	<div class="fsg-hero__board">
		<?php fsg_flap_board( fsg_parse_board( get_field( 'board_tiles' ) ) ); ?>
	</div>

	<div class="fsg-hero__row<?php echo $fsg_has_stat ? '' : ' fsg-hero__row--no-stat'; ?>">
		<div class="fsg-hero__intro">
			<div class="fsg-hero__lead">
				<p class="fsg-eyebrow"<?php echo fsg_inline( 'eyebrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( get_field( 'eyebrow' ) ); ?></p>
				<p class="fsg-hero__statement"<?php echo fsg_inline( 'statement' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( get_field( 'statement' ) ); ?></p>
				<div class="fsg-hero__actions">
					<?php
					echo fsg_get_link( get_field( 'primary_link' ), 'Tell us what’s next', 'fsg-pill' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
					echo fsg_get_link( get_field( 'secondary_link' ), 'How we work', 'fsg-text-link' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
					?>
				</div>
			</div>
			<p class="fsg-hero__body"<?php echo fsg_inline( 'body' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( get_field( 'body' ) ); ?></p>
		</div>

		<?php if ( $fsg_has_stat ) : ?>
		<div class="fsg-hero__stat">
			<p class="fsg-eyebrow"<?php echo fsg_inline( 'stat_label' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( get_field( 'stat_label' ) ); ?></p>
			<?php
			fsg_flap_digits(
				$fsg_digits,
				array(
					'size'  => 'sm',
					'delay' => 34,
					'class' => 'fsg-digits--center',
				)
			);
			?>
			<?php $fsg_stat_caption = (string) get_field( 'stat_caption' ); ?>
			<p class="fsg-hero__stat-caption"><span class="sr-only"><?php echo esc_html( fsg_stat_sr_text( $fsg_stat_before, $fsg_stat_after, $fsg_stat_caption ) ); ?></span><span aria-hidden="true"<?php echo $is_preview ? fsg_inline( 'stat_caption' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $fsg_stat_caption ); ?></span></p>
		</div>
		<?php endif; ?>
	</div>
</div>
