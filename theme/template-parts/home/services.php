<?php
/**
 * Home: Our services (dark band)
 *
 * "Learn more" links point to `#` until service pages exist.
 *
 * @package fsg
 */

$fsg_services = array(
	array(
		'color' => 'pink',
		'title' => 'Strategy and advisory',
		'body'  => 'Fractional executive leadership, strategic advice for founders and leadership teams, and special projects like systems, process and org design. We start by figuring out what the business actually needs, then stay in and help run it. We don’t hand you a deck and leave.',
	),
	array(
		'color' => 'blue',
		'title' => 'Embedded talent',
		'body'  => 'Bring an experienced expert into your team, part time or full time, for as long as the work requires. When the need is for a permanent leader or key hire, we can help you find that talent, too.',
	),
	array(
		'color' => 'orange',
		'title' => 'Build a function',
		'body'  => 'Finance, HR, and operations need more than a job title to work well. We help stand up new functions or rebuild existing ones, bringing together the people, processes, and structure the business needs.',
	),
);
?>

<section class="fsg-band-dark" aria-labelledby="fsg-services-title">
	<div class="fsg-wrap">
		<div class="fsg-grid fsg-head">
			<div class="fsg-head__title">
				<p class="fsg-eyebrow">Our services</p>
				<h2 id="fsg-services-title" class="fsg-h2">The right support for the work ahead.</h2>
			</div>
			<div class="fsg-head__lede">
				<p class="fsg-lede">We work with startups and small businesses that are growing faster than their team. Some challenges call for one person. Others need a function built or a specific problem solved. We figure out what the business needs, then do the work with you, or bring in the people who can.</p>
			</div>
		</div>
		<div class="fsg-grid fsg-cards fsg-cards--services">
			<?php foreach ( $fsg_services as $fsg_service ) : ?>
				<div class="fsg-card-4">
					<div class="fsg-service__tile" aria-hidden="true">
						<?php
						echo fsg_get_flap_tile( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
							'',
							array(
								'size'    => 'mini',
								'color'   => $fsg_service['color'],
								'animate' => false,
							)
						);
						?>
					</div>
					<h3 class="fsg-h3"><?php echo esc_html( $fsg_service['title'] ); ?></h3>
					<p class="fsg-body"><?php echo esc_html( $fsg_service['body'] ); ?></p>
					<a href="#" class="fsg-text-link fsg-service__link">Learn more<span class="sr-only"> about <?php echo esc_html( strtolower( $fsg_service['title'] ) ); ?></span></a>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
