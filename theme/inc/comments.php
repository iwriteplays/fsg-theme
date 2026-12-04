<?php
/**
 * Turns comments off across the site.
 *
 * FSG's site has no blog or discussion. An open comment form would invite
 * spam and collect personal data the Privacy Policy doesn't cover, so the
 * theme closes comments, pingbacks and trackbacks everywhere, whatever the
 * Discussion settings or a page's own settings say.
 *
 * @package fsg
 */

// Close comments and pings on all content, including anything already published.
add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open', '__return_false', 20 );

// Hide any comments already in the database.
add_filter( 'comments_array', '__return_empty_array', 20 );
add_filter( 'get_comments_number', '__return_zero', 20 );

// No comments feed link in the page head.
add_filter( 'feed_links_show_comments_feed', '__return_false' );

/**
 * Removes comment and trackback support from every post type, which also
 * removes the Discussion panel from the block editor.
 */
function fsg_remove_comment_support() {
	foreach ( get_post_types() as $post_type ) {
		if ( post_type_supports( $post_type, 'comments' ) ) {
			remove_post_type_support( $post_type, 'comments' );
		}
		if ( post_type_supports( $post_type, 'trackbacks' ) ) {
			remove_post_type_support( $post_type, 'trackbacks' );
		}
	}
}
add_action( 'init', 'fsg_remove_comment_support', 100 );

/**
 * Removes the Comments screen from the admin menu.
 */
function fsg_remove_comments_menu() {
	remove_menu_page( 'edit-comments.php' );
}
add_action( 'admin_menu', 'fsg_remove_comments_menu' );

/**
 * Sends anyone who opens the Comments screen directly to the dashboard.
 */
function fsg_redirect_comments_screen() {
	global $pagenow;

	if ( 'edit-comments.php' === $pagenow ) {
		wp_safe_redirect( admin_url() );
		exit;
	}
}
add_action( 'admin_init', 'fsg_redirect_comments_screen' );

/**
 * Removes the comments counter from the admin bar.
 *
 * @param WP_Admin_Bar $wp_admin_bar The admin bar.
 */
function fsg_remove_comments_admin_bar( $wp_admin_bar ) {
	$wp_admin_bar->remove_node( 'comments' );
}
add_action( 'admin_bar_menu', 'fsg_remove_comments_admin_bar', 999 );

/**
 * Stops advertising the pingback endpoint in response headers.
 *
 * @param array $headers HTTP headers WordPress is about to send.
 * @return array
 */
function fsg_remove_pingback_header( $headers ) {
	unset( $headers['X-Pingback'] );
	return $headers;
}
add_filter( 'wp_headers', 'fsg_remove_pingback_header' );

/**
 * Removes the pingback methods from XML-RPC.
 *
 * @param array $methods XML-RPC methods.
 * @return array
 */
function fsg_remove_pingback_methods( $methods ) {
	unset( $methods['pingback.ping'], $methods['pingback.extensions.getPingbacks'] );
	return $methods;
}
add_filter( 'xmlrpc_methods', 'fsg_remove_pingback_methods' );
