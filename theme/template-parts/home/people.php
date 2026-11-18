<?php
/**
 * Home: Our people (warm paper) with the expertise card
 *
 * Strategy & Special Projects stays first (client request).
 *
 * @package fsg
 */

$fsg_lanes = array(
	'Strategy & Special Projects' => 'Planning, programs and initiatives',
	'Finance & Accounting'        => 'Fractional CFO, controller, bookkeeping',
	'HR & People Operations'      => 'HR admin, policies, onboarding, benefits',
	'Recruiting & Search'         => 'Key hires and building teams',
	'Operations & Systems'        => 'SOPs, process, internal tools',
	'Growth & Partnerships'       => 'Sales, business development and marketing',
);
?>

<section class="fsg-wrap fsg-section" aria-labelledby="fsg-people-title">
	<div class="fsg-grid fsg-head">
		<div class="fsg-head__title">
			<p class="fsg-eyebrow">Our people</p>
			<h2 id="fsg-people-title" class="fsg-h2">Business people in the people business.</h2>
		</div>
		<div class="fsg-head__lede">
			<p class="fsg-lede">We’ve built, run, and scaled companies ourselves. That experience helps us understand what a business needs, recognize who can do the work, and bring the right people together.</p>
		</div>
	</div>
	<div class="fsg-expertise">
		<p class="fsg-eyebrow">Our expertise</p>
		<p class="fsg-expertise__intro">Our people are operators who’ve built, run and scaled companies, each one deep in their own lane.</p>
		<ul class="fsg-grid fsg-expertise__list">
			<?php foreach ( $fsg_lanes as $fsg_lane => $fsg_detail ) : ?>
				<li>
					<p class="fsg-expertise__lane"><?php echo esc_html( $fsg_lane ); ?></p>
					<p class="fsg-expertise__detail"><?php echo esc_html( $fsg_detail ); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
		<p class="fsg-expertise__note">Plus access to a diverse network of specialists.</p>
	</div>
</section>
