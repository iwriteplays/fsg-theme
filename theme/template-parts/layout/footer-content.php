<?php
/**
 * Template part for displaying the footer content
 *
 * LinkedIn stays `#` until FSG shares its company page URL.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package fsg
 */

?>

<footer id="colophon" class="fsg-footer">
	<div class="fsg-wrap">
		<div class="fsg-grid">
			<div class="fsg-footer__logo">
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/fsg-lockup-small-white.svg' ); ?>" alt="Future Systems Group" width="143" height="32">
			</div>
			<nav class="fsg-footer__col fsg-footer__col--site" aria-labelledby="fsg-footer-site">
				<p id="fsg-footer-site" class="fsg-footer__heading">Site</p>
				<?php fsg_nav_link( '', 'Home' ); ?>
				<?php fsg_nav_link( 'for-clients', 'For Clients' ); ?>
				<?php fsg_nav_link( 'for-talent', 'For Talent' ); ?>
			</nav>
			<nav class="fsg-footer__col fsg-footer__col--contact" aria-labelledby="fsg-footer-contact">
				<p id="fsg-footer-contact" class="fsg-footer__heading">Contact</p>
				<a href="<?php echo esc_url( fsg_contact_url() ); ?>">Get in touch</a>
				<a href="#">LinkedIn</a>
			</nav>
		</div>
		<div class="fsg-footer__legal"><span>&copy; 2026 Future Systems Group</span></div>
	</div>
</footer><!-- #colophon -->
