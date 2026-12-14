<?php
/**
 * Shared link rendering for the menu walkers
 *
 * @package fsg
 */

/**
 * Shared link rendering for the FSG walkers.
 */
trait FSG_Menu_Link {

	/**
	 * Returns the href for a menu item, resolving `#contact`.
	 *
	 * @param WP_Post $item Menu item.
	 * @return string
	 */
	protected function item_url( $item ) {
		$url = (string) $item->url;
		if ( 'custom' === $item->type && in_array( $url, array( '#contact', home_url( '/#contact' ), '/#contact' ), true ) ) {
			return fsg_contact_url();
		}
		return $url;
	}

	/**
	 * Returns the classes an editor added to the item (not WordPress's own).
	 *
	 * @param WP_Post $item Menu item.
	 * @return string[]
	 */
	protected function item_classes( $item ) {
		return array_values(
			array_filter(
				(array) $item->classes,
				function ( $name ) {
					return $name && ! preg_match( '/^(menu-item|current[-_]|page[-_]item|page_item)/', $name );
				}
			)
		);
	}

	/**
	 * Returns an <a> for a menu item.
	 *
	 * @param WP_Post  $item    Menu item.
	 * @param stdClass $args    wp_nav_menu() arguments.
	 * @param string[] $classes Extra classes.
	 * @return string
	 */
	protected function item_link( $item, $args, $classes = array() ) {
		$atts = array(
			'href'         => $this->item_url( $item ),
			'class'        => implode( ' ', array_merge( $classes, $this->item_classes( $item ) ) ),
			'target'       => $item->target,
			'rel'          => $item->xfn ? $item->xfn : ( '_blank' === $item->target ? 'noopener' : '' ),
			'title'        => $item->attr_title,
			'aria-current' => $item->current ? 'page' : '',
		);

		/** This filter is documented in wp-includes/class-walker-nav-menu.php */
		$atts = apply_filters( 'nav_menu_link_attributes', $atts, $item, $args, 0 );

		$html = '';
		foreach ( $atts as $name => $value ) {
			if ( '' === $value || null === $value ) {
				continue;
			}
			$value = 'href' === $name ? esc_url( $value ) : esc_attr( $value );
			$html .= sprintf( ' %s="%s"', $name, $value );
		}

		/** This filter is documented in wp-includes/post-template.php */
		$title = apply_filters( 'the_title', $item->title, $item->ID );

		return '<a' . $html . '>' . esc_html( $title ) . '</a>';
	}
}
