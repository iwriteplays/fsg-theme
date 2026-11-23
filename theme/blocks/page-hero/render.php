<?php
/**
 * Block: Page hero (fsg/page-hero)
 *
 * Opens a subpage: an optional one-row split-flap board, then eyebrow and h1
 * on the left, intro on the right, buttons below. Not in the approved comp;
 * composed from its board, section-head and hero button styles.
 *
 * @package fsg
 *
 * @var array $block      ACF block settings.
 * @var bool  $is_preview Whether this is the editor preview.
 */

$fsg_lede      = (string) get_field( 'lede' );
$fsg_board     = (string) get_field( 'board_tiles' );
$fsg_primary   = get_field( 'primary_link' );
$fsg_secondary = get_field( 'secondary_link' );
?>

<div<?php echo fsg_block_attrs( $block, 'fsg-wrap fsg-page-hero' . ( '' !== $fsg_board ? ' fsg-page-hero--board' : '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( '' !== $fsg_board ) : ?>
		<div class="fsg-page-hero__board">
			<?php fsg_flap_board( fsg_parse_board( $fsg_board ) ); ?>
		</div>
	<?php endif; ?>
	<div class="fsg-grid fsg-head">
		<div class="fsg-head__title">
			<?php // With a board, the eyebrow it echoes is kept for screen readers only. ?>
			<p class="<?php echo esc_attr( '' !== $fsg_board ? 'sr-only' : 'fsg-eyebrow' ); ?>"<?php echo fsg_inline( 'eyebrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( get_field( 'eyebrow' ) ); ?></p>
			<h1 class="fsg-h2"<?php echo fsg_inline( 'heading' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( get_field( 'heading' ) ); ?></h1>
		</div>
		<?php if ( '' !== $fsg_lede || $is_preview ) : ?>
			<div class="fsg-head__lede">
				<p class="fsg-lede"<?php echo fsg_inline( 'lede' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $fsg_lede ); ?></p>
			</div>
		<?php endif; ?>
	</div>
	<?php if ( ! empty( $fsg_primary['url'] ) || ! empty( $fsg_secondary['url'] ) ) : ?>
		<div class="fsg-hero__actions">
			<?php
			if ( ! empty( $fsg_primary['url'] ) ) {
				echo fsg_get_link( $fsg_primary, '', 'fsg-pill' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
			}
			if ( ! empty( $fsg_secondary['url'] ) ) {
				echo fsg_get_link( $fsg_secondary, '', 'fsg-text-link' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
			}
			?>
		</div>
	<?php endif; ?>
</div>
