<?php
/**
 * Block: Quote (fsg/quote)
 *
 * A partner quote on a warm card with the color brandmark watermark.
 *
 * OPEN (see HANDOFF.md): the large, cropped brandmark needs the client's sign-off.
 *
 * @package fsg
 *
 * @var array $block      ACF block settings.
 * @var bool  $is_preview Whether this is the editor preview.
 */

$fsg_attribution = (string) get_field( 'attribution' );
?>

<div<?php echo fsg_block_attrs( $block, 'fsg-part fsg-grid fsg-quote' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="fsg-quote__card">
		<img class="fsg-quote__mark" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/fsg-brandmark-color.svg' ); ?>" alt="" aria-hidden="true">
		<p class="fsg-eyebrow fsg-quote__eyebrow"<?php echo fsg_inline( 'eyebrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( get_field( 'eyebrow' ) ); ?></p>
		<figure class="fsg-quote__figure">
			<blockquote>
				<p>“<?php echo esc_html( get_field( 'quote' ) ); ?>”</p>
			</blockquote>
			<?php if ( '' !== $fsg_attribution ) : ?>
				<figcaption>&ndash; <?php echo esc_html( $fsg_attribution ); ?></figcaption>
			<?php endif; ?>
		</figure>
	</div>
</div>
