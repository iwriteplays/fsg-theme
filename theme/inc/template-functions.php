<?php
/**
 * Functions which enhance the theme by hooking into WordPress
 *
 * @package fsg
 */

/**
 * Favicons from the FSG brandmark: SVG for modern browsers, a 32px PNG
 * fallback, and a padded 180px touch icon. A Site Icon set in WordPress
 * (Settings → General) takes over instead.
 */
function fsg_favicons() {
	if ( has_site_icon() ) {
		return;
	}
	$dir = get_template_directory_uri() . '/assets/images/';
	printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( $dir . 'favicon.svg' ) );
	printf( '<link rel="icon" href="%s" sizes="32x32" type="image/png">' . "\n", esc_url( $dir . 'favicon-32.png' ) );
	printf( '<link rel="apple-touch-icon" href="%s">' . "\n", esc_url( $dir . 'apple-touch-icon.png' ) );
}
add_action( 'wp_head', 'fsg_favicons', 5 );

/**
 * Drops the author from oEmbed responses. Link previews already name the site
 * as provider, and the author fields would expose an admin's username.
 *
 * @param array $data oEmbed response data.
 * @return array
 */
function fsg_oembed_remove_author( $data ) {
	unset( $data['author_name'], $data['author_url'] );
	return $data;
}
add_filter( 'oembed_response_data', 'fsg_oembed_remove_author' );
