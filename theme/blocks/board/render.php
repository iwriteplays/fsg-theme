<?php
/**
 * Block: Split-flap board (fsg/board)
 *
 * A 12-column letter board that plays when scrolled into view and replays on
 * click. The tiles are aria-hidden; the visually hidden h2 carries the text.
 *
 * @package fsg
 *
 * @var array $block      ACF block settings.
 * @var bool  $is_preview Whether this is the editor preview.
 */

?>

<div<?php echo fsg_block_attrs( $block, 'fsg-part fsg-board-block' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<h2 class="sr-only"><?php echo esc_html( get_field( 'heading' ) ); ?></h2>
	<?php fsg_flap_board( fsg_parse_board( get_field( 'tiles' ) ), array( 'onview' => true ) ); ?>
</div>
