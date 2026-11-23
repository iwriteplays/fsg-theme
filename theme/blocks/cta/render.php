<?php
/**
 * Block: Call to action (fsg/cta)
 *
 * A short intro and a pink pill button, in the left columns like the Form
 * block's intro.
 *
 * @package fsg
 *
 * @var array $block      ACF block settings.
 * @var bool  $is_preview Whether this is the editor preview.
 */

$fsg_link = get_field( 'link' );
?>

<div<?php echo fsg_block_attrs( $block, 'fsg-part fsg-grid fsg-cta' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="fsg-cta__body">
		<p class="fsg-lede"<?php echo fsg_inline( 'intro' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( get_field( 'intro' ) ); ?></p>
		<?php
		if ( ! empty( $fsg_link['url'] ) ) {
			echo fsg_get_link( $fsg_link, '', 'fsg-pill' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
		}
		?>
	</div>
</div>
