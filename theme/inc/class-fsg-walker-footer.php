<?php
/**
 * Footer menu walker
 *
 * @package fsg
 */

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
