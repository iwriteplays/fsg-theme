<?php
/**
 * Block: Section (fsg/section)
 *
 * A full-width band (warm paper, white, or dark) with an optional eyebrow,
 * headline and intro, holding FSG content blocks (card grid, stats, quote,
 * list card, split-flap board, contact form).
 *
 * @package fsg
 *
 * @var array $block      ACF block settings.
 * @var bool  $is_preview Whether this is the editor preview.
 */

$fsg_background = get_field( 'background' );
$fsg_background = in_array( $fsg_background, array( 'paper', 'white', 'dark' ), true ) ? $fsg_background : 'white';
$fsg_space      = get_field( 'space_above' );
$fsg_heading    = (string) get_field( 'heading' );
$fsg_eyebrow    = (string) get_field( 'eyebrow' );

$fsg_classes = 'fsg-section fsg-section--' . $fsg_background;
if ( in_array( $fsg_space, array( 'reduced', 'none' ), true ) ) {
	$fsg_classes .= ' fsg-section--space-' . $fsg_space;
}
if ( '' === $fsg_heading ) {
	$fsg_classes .= ' fsg-section--no-heading';
}

$fsg_extra = '' !== $fsg_heading ? array( 'aria-labelledby' => fsg_heading_id( $block ) ) : array();
?>

<section<?php echo fsg_block_attrs( $block, $fsg_classes, $fsg_extra ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="fsg-wrap">
		<?php if ( '' !== $fsg_heading ) : ?>
			<?php fsg_section_head( $block, $is_preview ); ?>
		<?php elseif ( '' !== $fsg_eyebrow || $is_preview ) : ?>
			<p class="fsg-eyebrow fsg-section__eyebrow"<?php echo fsg_inline( 'eyebrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $fsg_eyebrow ); ?></p>
		<?php endif; ?>
		<InnerBlocks className="fsg-section__body" allowedBlocks="<?php echo esc_attr( wp_json_encode( fsg_section_allowed_blocks() ) ); ?>" />
	</div>
</section>
