<?php
/**
 * Block: Contact form (fsg/contact-form)
 *
 * Intro and email on the left, the contact form on the right.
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
?>

<div<?php echo fsg_block_attrs( $block, 'fsg-part fsg-grid fsg-contact-form' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="fsg-contact-form__intro">
		<p class="fsg-lede"<?php echo fsg_inline( 'intro' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( get_field( 'intro' ) ); ?></p>
		<?php if ( $fsg_email ) : ?>
			<a href="<?php echo esc_url( 'mailto:' . $fsg_email ); ?>" class="fsg-text-link fsg-contact-form__email"><?php echo esc_html( $fsg_email ); ?></a>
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
