<?php
/**
 * Navigation: menu locations and walkers
 *
 * Header and footer links are WordPress menus (Appearance → Menus), rendered
 * by FSG_Walker_Header and FSG_Walker_Footer to the comp's markup: plain links inside a <nav>, no
 * list wrappers.
 *
 * - Header menu: one level. Give an item the CSS class `fsg-topnav__cta`
 *   (Screen Options → CSS Classes) to show it as the pill button.
 * - Footer menu: two levels. Each top-level item is a column heading (its URL
 *   is ignored; use a Custom Link to `#`), its children are that column's
 *   links. The first two columns sit on the comp's grid positions.
 * - A Custom Link to `#contact` becomes the "Get in touch" link: the contact
 *   section on the current page if it has one, otherwise the homepage's.
 *
 * `scripts/create-menus.php` creates both menus with the site's links.
 *
 * @package fsg
 */

/**
 * Registers the menu locations.
 */
function fsg_register_menus() {
	register_nav_menus(
		array(
			'primary' => __( 'Header menu', 'fsg' ),
			'footer'  => __( 'Footer menu', 'fsg' ),
		)
	);
}
add_action( 'after_setup_theme', 'fsg_register_menus', 20 );

/**
 * URL for "Get in touch": the contact section on this page if it has one
 * (a section with the anchor `contact`), otherwise the homepage's.
 *
 * @return string
 */
function fsg_contact_url() {
	if ( is_singular() && false !== strpos( (string) get_post_field( 'post_content', get_queried_object_id() ), '"anchor":"contact"' ) ) {
		return '#contact';
	}
	return home_url( '/#contact' );
}
