<?php
/**
 * Navigation: menu locations and walkers
 *
 * Header and footer links are WordPress menus (Appearance → Menus), rendered
 * by the walkers below to the comp's markup: plain links inside a <nav>, no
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
				function ( $class ) {
					return $class && ! preg_match( '/^(menu-item|current[-_]|page[-_]item|page_item)/', $class );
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

/**
 * Header menu: plain links, one level.
 */
class FSG_Walker_Header extends Walker_Nav_Menu {
	use FSG_Menu_Link;

	/**
	 * No sub-menu wrappers.
	 *
	 * @param string   $output Output.
	 * @param int      $depth  Depth.
	 * @param stdClass $args   Arguments.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {}

	/**
	 * No sub-menu wrappers.
	 *
	 * @param string   $output Output.
	 * @param int      $depth  Depth.
	 * @param stdClass $args   Arguments.
	 */
	public function end_lvl( &$output, $depth = 0, $args = null ) {}

	/**
	 * Outputs one link.
	 *
	 * @param string   $output            Output.
	 * @param WP_Post  $data_object       Menu item.
	 * @param int      $depth             Depth.
	 * @param stdClass $args              Arguments.
	 * @param int      $current_object_id Current object ID.
	 */
	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
		$output .= "\n\t\t\t" . $this->item_link( $data_object, $args );
	}

	/**
	 * Nothing to close.
	 *
	 * @param string   $output      Output.
	 * @param WP_Post  $data_object Menu item.
	 * @param int      $depth       Depth.
	 * @param stdClass $args        Arguments.
	 */
	public function end_el( &$output, $data_object, $depth = 0, $args = null ) {}
}

/**
 * Footer menu: top-level items are column headings, children are links.
 */
class FSG_Walker_Footer extends Walker_Nav_Menu {
	use FSG_Menu_Link;

	/**
	 * Column counter, for grid placement classes.
	 *
	 * @var int
	 */
	private $column = 0;

	/**
	 * No sub-menu wrappers.
	 *
	 * @param string   $output Output.
	 * @param int      $depth  Depth.
	 * @param stdClass $args   Arguments.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {}

	/**
	 * No sub-menu wrappers.
	 *
	 * @param string   $output Output.
	 * @param int      $depth  Depth.
	 * @param stdClass $args   Arguments.
	 */
	public function end_lvl( &$output, $depth = 0, $args = null ) {}

	/**
	 * Opens a column (top level) or outputs a link (second level).
	 *
	 * @param string   $output            Output.
	 * @param WP_Post  $data_object       Menu item.
	 * @param int      $depth             Depth.
	 * @param stdClass $args              Arguments.
	 * @param int      $current_object_id Current object ID.
	 */
	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
		if ( 0 === $depth ) {
			++$this->column;
			$heading_id = 'fsg-footer-col-' . $data_object->ID;
			$output    .= sprintf(
				"\n\t\t\t<nav class=\"fsg-footer__col fsg-footer__col--%1\$d\" aria-labelledby=\"%2\$s\">\n\t\t\t\t<p id=\"%2\$s\" class=\"fsg-footer__heading\">%3\$s</p>",
				$this->column,
				esc_attr( $heading_id ),
				esc_html( $data_object->title )
			);
			return;
		}
		$output .= "\n\t\t\t\t" . $this->item_link( $data_object, $args );
	}

	/**
	 * Closes a column.
	 *
	 * @param string   $output      Output.
	 * @param WP_Post  $data_object Menu item.
	 * @param int      $depth       Depth.
	 * @param stdClass $args        Arguments.
	 */
	public function end_el( &$output, $data_object, $depth = 0, $args = null ) {
		if ( 0 === $depth ) {
			$output .= "\n\t\t\t</nav>";
		}
	}
}
