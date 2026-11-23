<?php
/**
 * Creates the Header and Footer menus and assigns them to their locations.
 *
 * Usage (from the WordPress root), after the pages exist:
 *
 *     wp eval-file wp-content/themes/fsg-theme/scripts/create-menus.php
 *     wp eval-file wp-content/themes/fsg-theme/scripts/create-menus.php force
 *
 * A menu that already exists is left alone (still assigned to its location)
 * unless `force` is passed, which REPLACES its items. Page links point at the
 * pages themselves, so they follow slug changes. See theme/inc/navigation.php
 * for how the walkers read these menus.
 *
 * @package fsg
 */

if ( ! defined( 'WP_CLI' ) ) {
	echo "Run with `wp eval-file`.\n";
	return;
}

$fsg_force = in_array( 'force', isset( $args ) ? (array) $args : array(), true );

/**
 * Returns the ID of a page by path, or fails.
 *
 * @param string $path Page path.
 * @return int
 */
function fsg_menu_page_id( $path ) {
	$page = get_page_by_path( $path );
	if ( ! $page ) {
		WP_CLI::error( "No page at /{$path}/. Run scripts/seed-subpages.php first." );
	}
	return $page->ID;
}

$fsg_front = (int) get_option( 'page_on_front' );
if ( ! $fsg_front ) {
	WP_CLI::error( 'No static front page set. Run scripts/seed-home.php first.' );
}

/*
 * Menu specs: location => array( menu name, items ). An item is
 * array( title, page ID or URL, options ); options may hold `classes` and
 * `children` (footer columns).
 */
$fsg_menus = array(
	'primary' => array(
		'Header',
		array(
			array( 'For Clients', fsg_menu_page_id( 'for-clients' ) ),
			array( 'For Talent', fsg_menu_page_id( 'for-talent' ) ),
			array( 'Get in touch', '#contact', array( 'classes' => 'fsg-topnav__cta' ) ),
		),
	),
	'footer'  => array(
		'Footer',
		array(
			array(
				'Site',
				'#',
				array(
					'children' => array(
						array( 'Home', $fsg_front ),
						array( 'For Clients', fsg_menu_page_id( 'for-clients' ) ),
						array( 'For Talent', fsg_menu_page_id( 'for-talent' ) ),
					),
				),
			),
			array(
				'Contact',
				'#',
				array(
					'children' => array(
						array( 'Get in touch', '#contact' ),
						// LinkedIn: replace # with FSG's company page URL in Appearance → Menus.
						array( 'LinkedIn', '#' ),
					),
				),
			),
		),
	),
);

/**
 * Adds menu items, recursively.
 *
 * @param int   $menu_id Menu term ID.
 * @param array $items   Item specs.
 * @param int   $parent  Parent menu item ID.
 */
function fsg_menu_add_items( $menu_id, $items, $parent = 0 ) {
	foreach ( $items as $item ) {
		list( $title, $target ) = $item;
		$options                = isset( $item[2] ) ? $item[2] : array();

		$data = array(
			'menu-item-title'     => $title,
			'menu-item-status'    => 'publish',
			'menu-item-parent-id' => $parent,
			'menu-item-classes'   => isset( $options['classes'] ) ? $options['classes'] : '',
		);
		if ( is_int( $target ) ) {
			$data['menu-item-type']      = 'post_type';
			$data['menu-item-object']    = 'page';
			$data['menu-item-object-id'] = $target;
		} else {
			$data['menu-item-type'] = 'custom';
			$data['menu-item-url']  = $target;
		}

		$id = wp_update_nav_menu_item( $menu_id, 0, $data );
		if ( is_wp_error( $id ) ) {
			WP_CLI::error( $id );
		}
		if ( ! empty( $options['children'] ) ) {
			fsg_menu_add_items( $menu_id, $options['children'], $id );
		}
	}
}

$fsg_locations = get_theme_mod( 'nav_menu_locations', array() );

foreach ( $fsg_menus as $fsg_location => $fsg_spec ) {
	list( $fsg_name, $fsg_items ) = $fsg_spec;
	$fsg_menu                     = wp_get_nav_menu_object( $fsg_name );

	if ( $fsg_menu && ! $fsg_force ) {
		WP_CLI::warning( sprintf( 'Menu "%s" exists; left as is. Pass `force` to replace its items.', $fsg_name ) );
		$fsg_menu_id = $fsg_menu->term_id;
	} else {
		if ( $fsg_menu ) {
			foreach ( wp_get_nav_menu_items( $fsg_menu->term_id, array( 'post_status' => 'any' ) ) as $fsg_old ) {
				wp_delete_post( $fsg_old->ID, true );
			}
			$fsg_menu_id = $fsg_menu->term_id;
		} else {
			$fsg_menu_id = wp_create_nav_menu( $fsg_name );
			if ( is_wp_error( $fsg_menu_id ) ) {
				WP_CLI::error( $fsg_menu_id );
			}
		}
		fsg_menu_add_items( $fsg_menu_id, $fsg_items );
		WP_CLI::log( sprintf( '%s menu "%s".', $fsg_menu ? 'Rebuilt' : 'Created', $fsg_name ) );
	}

	$fsg_locations[ $fsg_location ] = $fsg_menu_id;
}

set_theme_mod( 'nav_menu_locations', $fsg_locations );
WP_CLI::success( 'Menus assigned: Header → Header menu, Footer → Footer menu.' );
