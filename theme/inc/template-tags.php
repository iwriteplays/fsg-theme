<?php
/**
 * Custom template tags for this theme
 *
 * @package fsg
 */

/**
 * Displays the class names for the post content wrapper.
 *
 * This allows us to add Tailwind Typography’s modifier classes throughout
 * the theme without repeating them in multiple files. (They can be edited
 * at the top of the `../functions.php` file via the
 * FSG_TYPOGRAPHY_CLASSES constant.)
 *
 * Based on WordPress core’s `body_class` and `get_body_class` functions.
 *
 * @param string|string[] $classes Space-separated string or array of class
 *                                 names to add to the class list.
 */
function fsg_content_class( $classes = '' ) {
	$all_classes = array( $classes, FSG_TYPOGRAPHY_CLASSES );

	foreach ( $all_classes as &$class_groups ) {
		if ( ! empty( $class_groups ) ) {
			if ( ! is_array( $class_groups ) ) {
				$class_groups = preg_split( '#\s+#', $class_groups );
			}
		} else {
			// Ensure that we always coerce class to being an array.
			$class_groups = array();
		}
	}

	$combined_classes = array_merge( $all_classes[0], $all_classes[1] );
	$combined_classes = array_map( 'esc_attr', $combined_classes );

	// Separates class names with a single space, preparing them for the
	// post content wrapper.
	echo 'class="' . esc_attr( implode( ' ', $combined_classes ) ) . '"';
}
