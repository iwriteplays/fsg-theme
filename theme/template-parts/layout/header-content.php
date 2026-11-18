<?php
/**
 * Template part for displaying the header content
 *
 * Nav links point to `#` until the site map is final (see HANDOFF.md).
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package fsg
 */

?>

<div class="fsg-wrap">
	<header id="masthead" class="fsg-header">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" class="fsg-header__logo">
			<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/fsg-lockup-ink.svg' ); ?>" alt="Future Systems Group" width="142" height="32">
		</a>
		<nav class="fsg-topnav" aria-label="<?php esc_attr_e( 'Main', 'fsg' ); ?>">
			<a href="#">For Clients</a>
			<a href="#">For Talent</a>
			<a href="#" class="fsg-topnav__cta">Get in touch</a>
		</nav>
	</header>
</div>
