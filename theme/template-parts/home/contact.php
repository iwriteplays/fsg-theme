<?php
/**
 * Home: Let's connect (white band) with the closing board and form
 *
 * OPEN: the form has no handler yet, matching the comp. Wire it once the form
 * plugin / handler is chosen (see HANDOFF.md, "Build decisions").
 *
 * @package fsg
 */

?>

<section id="contact" class="fsg-band" aria-labelledby="fsg-contact-title">
	<div class="fsg-wrap">
		<p class="fsg-eyebrow fsg-contact__eyebrow">Let’s connect</p>
		<h2 id="fsg-contact-title" class="sr-only">Tell us what’s next.</h2>
		<?php fsg_flap_board( array( 'TELL', '#blue', 'US', '#ink', '#ink', '#orange', '#ink', '#pink', 'WHAT’S', '#purple', 'NEXT.' ), array( 'onview' => true ) ); ?>

		<div class="fsg-grid fsg-contact__row">
			<div class="fsg-contact__intro">
				<p class="fsg-lede">Whether you know exactly who you need or are still figuring out the challenge, we’d like to hear about it. Let’s talk about where your business is headed and the people who can help you get there.</p>
				<a href="mailto:hello@futuresystemsgroup.com" class="fsg-text-link fsg-contact__email">hello@futuresystemsgroup.com</a>
			</div>
			<form class="fsg-form" onsubmit="event.preventDefault()">
				<div class="fsg-form__field">
					<label for="fsg-contact-name">Name</label>
					<input id="fsg-contact-name" name="name" autocomplete="name">
				</div>
				<div class="fsg-form__field">
					<label for="fsg-contact-email">Email</label>
					<input id="fsg-contact-email" name="email" type="email" autocomplete="email">
				</div>
				<div class="fsg-form__field">
					<label for="fsg-contact-org">Organization</label>
					<input id="fsg-contact-org" name="organization" autocomplete="organization">
				</div>
				<div class="fsg-form__field">
					<label for="fsg-contact-message">What’s next for your business?</label>
					<textarea id="fsg-contact-message" name="message" rows="4"></textarea>
				</div>
				<button type="submit" class="fsg-form__submit">Send</button>
			</form>
		</div>
	</div>
</section>
