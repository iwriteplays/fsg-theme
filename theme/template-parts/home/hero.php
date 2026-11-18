<?php
/**
 * Home: hero board and hero row
 *
 * OPEN: the 20+ → 15 stat is pending confirmation.
 *
 * @package fsg
 */

?>

<div class="fsg-wrap fsg-hero">
	<h1 class="sr-only">Your Future is Human.</h1>
	<div class="fsg-hero__board">
		<?php fsg_flap_board( array( 'YOUR', '#pink', 'FUTURE', '#blue', 'IS', '#orange', 'HUMAN.', '#purple', '#deep-blue', '#pink' ) ); ?>
	</div>

	<div class="fsg-hero__row">
		<div class="fsg-hero__intro">
			<div class="fsg-hero__lead">
				<p class="fsg-eyebrow">Future Systems Group</p>
				<p class="fsg-hero__statement">We believe people are the future’s most important system.</p>
				<div class="fsg-hero__actions">
					<a href="#" class="fsg-pill">Tell us what’s next</a>
					<a href="#" class="fsg-text-link">How we work</a>
				</div>
			</div>
			<p class="fsg-hero__body">Every business reaches a moment when what comes next calls for someone new. Future Systems Group meets those inflection points with the right expertise. Whether the goal is growth or transformation, we create an approach that fits the need and curate talent who fit the work.</p>
		</div>

		<div class="fsg-hero__stat">
			<p class="fsg-eyebrow">Our track record</p>
			<?php
			fsg_flap_digits(
				array( '20+', '→', array( '15', 'pink' ) ),
				array(
					'size'  => 'sm',
					'delay' => 34,
					'class' => 'fsg-digits--center',
				)
			);
			?>
			<p class="fsg-hero__stat-caption"><span class="sr-only">20+ to 15. </span>Days to close the books each month.</p>
		</div>
	</div>
</div>
