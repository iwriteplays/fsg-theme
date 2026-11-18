<?php
/**
 * Home: Our track record (white band) with stats, testimonial, case studies
 *
 * OPEN (see HANDOFF.md):
 * - "Proof points headline TK" is a placeholder for the final copy.
 * - Testimonial wording is pending.
 * - Large, cropped brandmark watermark pending the client's sign-off.
 *
 * @package fsg
 */

$fsg_stats = array(
	array(
		'parts'   => array( '20+', '→', '15' ),
		'sr'      => '20+ to 15. ',
		'caption' => 'Placeholder stat caption',
	),
	array(
		'parts'   => array( '00+' ),
		'sr'      => '00+. ',
		'caption' => 'Placeholder stat caption',
	),
	array(
		'parts'   => array( '00%' ),
		'sr'      => '00%. ',
		'caption' => 'Placeholder stat caption',
	),
	array(
		'parts'   => array( array( '0', 'pink' ) ),
		'sr'      => '0. ',
		'caption' => 'Placeholder stat caption',
		'nowrap'  => true,
	),
);

$fsg_cases = array(
	array(
		'title' => 'First case study',
		'body'  => 'Placeholder case study summary.',
	),
	array(
		'title' => 'National nonprofit',
		'body'  => 'Placeholder case study summary.',
	),
	array(
		'title' => 'Third case study',
		'body'  => 'Placeholder case study summary.',
	),
);
?>

<section class="fsg-band" aria-labelledby="fsg-track-title">
	<div class="fsg-wrap">
		<div class="fsg-grid fsg-head">
			<div class="fsg-head__title">
				<p class="fsg-eyebrow">Our track record</p>
				<h2 id="fsg-track-title" class="fsg-h2">Proof points headline TK</h2>
			</div>
		</div>

		<div class="fsg-grid fsg-stats">
			<?php foreach ( $fsg_stats as $fsg_stat ) : ?>
				<div>
					<?php
					fsg_flap_digits(
						$fsg_stat['parts'],
						array(
							'onview' => true,
							'class'  => empty( $fsg_stat['nowrap'] ) ? 'fsg-digits--wrap' : '',
						)
					);
					?>
					<p class="fsg-stat__caption"><span class="sr-only"><?php echo esc_html( $fsg_stat['sr'] ); ?></span><?php echo esc_html( $fsg_stat['caption'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="fsg-grid fsg-testimonial">
			<div class="fsg-testimonial__card">
				<img class="fsg-testimonial__mark" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/fsg-brandmark-color.svg' ); ?>" alt="" aria-hidden="true">
				<p class="fsg-eyebrow fsg-testimonial__eyebrow">From a partner</p>
				<figure class="fsg-testimonial__quote">
					<blockquote>
						<p>“Future Systems Group has been an essential partner to us as we’ve started scaling our operations. They enable our group to nimbly plug in world-class talent where we need it quickly.”</p>
					</blockquote>
					<figcaption>&ndash; Leadership team, national nonprofit</figcaption>
				</figure>
			</div>
		</div>

		<div class="fsg-cases">
			<p class="fsg-eyebrow">Case studies</p>
			<div class="fsg-grid">
				<?php foreach ( $fsg_cases as $fsg_case ) : ?>
					<div class="fsg-card-4">
						<h3 class="fsg-h3"><?php echo esc_html( $fsg_case['title'] ); ?></h3>
						<p class="fsg-body"><?php echo esc_html( $fsg_case['body'] ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
