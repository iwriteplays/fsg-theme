<?php
/**
 * Block: Page hero (fsg/page-hero)
 *
 * Opens a subpage: eyebrow and h1 on the left, intro on the right, buttons
 * below. Not in the approved comp; composed from its section-head and hero
 * button styles.
 *
 * @package fsg
 *
 * @var array $block      ACF block settings.
 * @var bool  $is_preview Whether this is the editor preview.
 */

$fsg_lede      = (string) get_field( 'lede' );
$fsg_primary   = get_field( 'primary_link' );
$fsg_secondary = get_field( 'secondary_link' );
?>

<div<?php echo fsg_block_attrs( $block, 'fsg-wrap fsg-page-hero' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="fsg-grid fsg-head">
		<div class="fsg-head__title">
			<p class="fsg-eyebrow"<?php echo fsg_inline( 'eyebrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( get_field( 'eyebrow' ) ); ?></p>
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
