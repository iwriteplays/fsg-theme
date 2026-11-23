<?php
/**
 * Split-flap tile markup
 *
 * Renders the tile markup the animation script in `javascript/script.js`
 * expects: each group is an element with `data-flap="board|digits"`, and each
 * animated tile carries either `data-ch` (its settled character) or
 * `data-blank` + `data-bg` (a color-only tile and its settled color).
 *
 * Groups are always `aria-hidden`. Pair every group with real text for screen
 * readers (a visually hidden heading, or an `sr-only` caption prefix).
 *
 * @package fsg
 */

/**
 * Brand colors for flap tiles, keyed by the slug used in markup.
 *
 * @return array<string,string>
 */
function fsg_flap_colors() {
	return array(
		'ink'       => '#101821',
		'pink'      => '#FD62A6',
		'blue'      => '#2A84FC',
		'orange'    => '#FF895D',
		'purple'    => '#6926AD',
		'deep-blue' => '#1752B8',
	);
}

/**
 * Turns editor-friendly board text into fsg_flap_board() tokens.
 *
 * Words become one tile per character; a color in square brackets becomes
 * one blank colored tile. Spaces only separate tokens, they are not tiles:
 *
 *     'YOUR [pink] FUTURE' → array( 'YOUR', '#pink', 'FUTURE' )
 *
 * @param string $text Board text.
 * @return string[]
 */
function fsg_parse_board( $text ) {
	$tokens = array();
	foreach ( preg_split( '/\s+/u', trim( (string) $text ), -1, PREG_SPLIT_NO_EMPTY ) as $word ) {
		// Allow "[pink][blue]" and "WORD[pink]" without spaces too.
		foreach ( preg_split( '/(\[[^\]]*\])/u', $word, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY ) as $part ) {
			if ( preg_match( '/^\[([^\]]*)\]$/u', $part, $m ) ) {
				$tokens[] = '#' . strtolower( trim( $m[1] ) );
			} else {
				$tokens[] = $part;
			}
		}
	}
	return $tokens;
}

/**
 * Counts the tiles a set of board tokens produces.
 *
 * @param string[] $tokens Tokens from fsg_parse_board().
 * @return int
 */
function fsg_board_tile_count( $tokens ) {
	$count = 0;
	foreach ( $tokens as $token ) {
		$count += 0 === strpos( $token, '#' ) ? 1 : mb_strlen( $token );
	}
	return $count;
}

/**
 * Returns the markup for one flap tile.
 *
 * @param string $ch   Settled character. Empty string for a blank tile.
 * @param array  $args {
 *     @type string $size    board|xs|sm|lg|mini. Default board.
 *     @type string $color   Color slug from fsg_flap_colors(). Default ink.
 *     @type bool   $animate Whether to add the data attributes the script reads. Default true.
 * }
 * @return string
 */
function fsg_get_flap_tile( $ch, $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'size'    => 'board',
			'color'   => 'ink',
			'animate' => true,
		)
	);

	$colors = fsg_flap_colors();
	if ( ! isset( $colors[ $args['color'] ] ) ) {
		$args['color'] = 'ink';
	}
	$classes = array( 'fsg-flap', 'fsg-flap--' . $args['size'] );
	if ( 'ink' !== $args['color'] ) {
		$classes[] = 'fsg-flap--' . $args['color'];
	}

	$data = '';
	if ( $args['animate'] ) {
		if ( '' === $ch ) {
			$data = sprintf( ' data-bg="%s" data-blank="1"', esc_attr( $colors[ $args['color'] ] ) );
		} else {
			$data = sprintf( ' data-ch="%s"', esc_attr( $ch ) );
		}
	}

	return sprintf(
		'<div class="%1$s"%2$s><div class="fsg-flap__shine"></div><span>%3$s</span><div class="fsg-flap__seam"></div></div>',
		esc_attr( implode( ' ', $classes ) ),
		$data,
		esc_html( $ch )
	);
}

/**
 * Prints a 12-column letter board.
 *
 * Tokens are either words, which become one tile per character, or a color
 * slug prefixed with `#`, which becomes one blank colored tile:
 *
 *     fsg_flap_board( array( 'YOUR', '#pink', 'FUTURE' ) );
 *
 * @param string[] $tokens Words and `#color` blanks, in reading order.
 * @param array    $args {
 *     @type bool   $onview Play when scrolled into view instead of on load.
 *     @type string $class  Extra classes for the group.
 * }
 */
function fsg_flap_board( $tokens, $args = array() ) {
	$args  = wp_parse_args(
		$args,
		array(
			'onview' => false,
			'class'  => '',
		)
	);
	$tiles = '';

	foreach ( $tokens as $token ) {
		if ( 0 === strpos( $token, '#' ) ) {
			$tiles .= fsg_get_flap_tile( '', array( 'color' => substr( $token, 1 ) ) );
			continue;
		}
		foreach ( mb_str_split( $token ) as $ch ) {
			$tiles .= fsg_get_flap_tile( $ch );
		}
	}

	printf(
		'<div aria-hidden="true" data-flap="board"%1$s class="%2$s">%3$s</div>',
		$args['onview'] ? ' data-onview="1"' : '',
		esc_attr( trim( 'fsg-board ' . $args['class'] ) ),
		$tiles // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in fsg_get_flap_tile().
	);
}

/**
 * Prints a row of digit tiles.
 *
 * Each part is a string of ink tiles, the string `→` for the unflapped arrow
 * between two numbers, or an array( string, color slug ) for colored tiles:
 *
 *     fsg_flap_digits( array( '20+', '→', array( '15', 'pink' ) ), array( 'size' => 'sm' ) );
 *
 * @param array $parts Parts in reading order.
 * @param array $args {
 *     @type string $size   xs|sm|lg. Default lg.
 *     @type bool   $onview Play when scrolled into view instead of on load.
 *     @type int    $delay  Ticks to wait before digits start settling.
 *     @type string $class  Extra classes for the group.
 * }
 */
function fsg_flap_digits( $parts, $args = array() ) {
	$args  = wp_parse_args(
		$args,
		array(
			'size'   => 'lg',
			'onview' => false,
			'delay'  => 0,
			'class'  => '',
		)
	);
	$tiles = '';

	foreach ( $parts as $part ) {
		if ( '→' === $part ) {
			$tiles .= sprintf( '<div class="fsg-flap-arrow--%s">→</div>', esc_attr( $args['size'] ) );
			continue;
		}
		list( $chars, $color ) = is_array( $part ) ? $part : array( $part, 'ink' );
		foreach ( mb_str_split( $chars ) as $ch ) {
			$tiles .= fsg_get_flap_tile(
				$ch,
				array(
					'size'  => $args['size'],
					'color' => $color,
				)
			);
		}
	}

	$data = '';
	if ( $args['delay'] ) {
		$data .= sprintf( ' data-delay="%d"', (int) $args['delay'] );
	}
	if ( $args['onview'] ) {
		$data .= ' data-onview="1"';
	}

	printf(
		'<div aria-hidden="true" data-flap="digits"%1$s class="%2$s">%3$s</div>',
		$data, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped values above.
		esc_attr( trim( 'fsg-digits ' . $args['class'] ) ),
		$tiles // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in fsg_get_flap_tile().
	);
}
