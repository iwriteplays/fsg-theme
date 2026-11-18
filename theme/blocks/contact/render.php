<?php
/**
 * Block: Let's connect (fsg/contact)
 *
 * OPEN: the form has no handler yet, matching the comp. Wire it once the form
 * plugin / handler is chosen (see HANDOFF.md, "Build decisions").
 *
 * @package fsg
 *
 * @var array $block      ACF block settings.
 * @var bool  $is_preview Whether this is the editor preview.
 */

$fsg_email   = (string) get_field( 'email' );
$fsg_form_id = sanitize_html_class( $block['id'] );
$fsg_extra   = array( 'aria-labelledby' => fsg_heading_id( $block ) );
if ( empty( $block['anchor'] ) ) {
	$fsg_extra['id'] = 'contact';
}
?>

<section<?php echo fsg_block_attrs( $block, 'fsg-band', $fsg_extra ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="fsg-wrap">
		<p class="fsg-eyebrow fsg-contact__eyebrow"<?php echo fsg_inline( 'eyebrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( get_field( 'eyebrow' ) ); ?></p>
		<h2 id="<?php echo esc_attr( fsg_heading_id( $block ) ); ?>" class="sr-only"><?php echo esc_html( get_field( 'board_heading' ) ); ?></h2>
		<?php fsg_flap_board( fsg_parse_board( get_field( 'board_tiles' ) ), array( 'onview' => true ) ); ?>

		<div class="fsg-grid fsg-contact__row">
			<div class="fsg-contact__intro">
				<p class="fsg-lede"<?php echo fsg_inline( 'intro' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( get_field( 'intro' ) ); ?></p>
				<?php if ( $fsg_email ) : ?>
					<a href="<?php echo esc_url( 'mailto:' . $fsg_email ); ?>" class="fsg-text-link fsg-contact__email"><?php echo esc_html( $fsg_email ); ?></a>
				<?php endif; ?>
			</div>
			<form class="fsg-form" onsubmit="event.preventDefault()">
				<div class="fsg-form__field">
					<label for="<?php echo esc_attr( $fsg_form_id ); ?>-name">Name</label>
					<input id="<?php echo esc_attr( $fsg_form_id ); ?>-name" name="name" autocomplete="name">
				</div>
				<div class="fsg-form__field">
					<label for="<?php echo esc_attr( $fsg_form_id ); ?>-email">Email</label>
					<input id="<?php echo esc_attr( $fsg_form_id ); ?>-email" name="email" type="email" autocomplete="email">
				</div>
				<div class="fsg-form__field">
					<label for="<?php echo esc_attr( $fsg_form_id ); ?>-org">Organization</label>
					<input id="<?php echo esc_attr( $fsg_form_id ); ?>-org" name="organization" autocomplete="organization">
				</div>
				<div class="fsg-form__field">
					<label for="<?php echo esc_attr( $fsg_form_id ); ?>-message">What’s next for your business?</label>
					<textarea id="<?php echo esc_attr( $fsg_form_id ); ?>-message" name="message" rows="4"></textarea>
				</div>
				<button type="submit" class="fsg-form__submit">Send</button>
			</form>
		</div>
	</div>
</section>
