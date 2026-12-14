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

/**
 * Parses a result-card headline into tiles.
 *
 * One tile per character; a space becomes a gap, not a tile. Characters in
 * curly braces are pink. An arrow isn't a tile: it sits bare between the
 * "before" and "after" groups, as in the stats, with a gap on each side:
 *
 *     '20+ → {15}' → array( array( '2', 'ink' ), ..., null, array( '→', 'arrow' ), null, array( '1', 'pink' ), ... )
 *
 * @param string $text Headline text.
 * @return array<int,array{0:string,1:string}|null> Tiles, with null for a gap.
 */
function fsg_parse_headline( $text ) {
	$tiles = array();
	$color = 'ink';
	foreach ( mb_str_split( trim( (string) $text ) ) as $ch ) {
		if ( '{' === $ch || '}' === $ch ) {
			$color = '{' === $ch ? 'pink' : 'ink';
			continue;
		}
		if ( '→' === $ch ) {
			if ( $tiles && null !== end( $tiles ) ) {
				$tiles[] = null;
			}
			$tiles[] = array( $ch, 'arrow' );
			$tiles[] = null;
			continue;
		}
		if ( preg_match( '/\s/u', $ch ) ) {
			// Collapse runs of spaces into one gap.
			if ( $tiles && null !== end( $tiles ) ) {
				$tiles[] = null;
			}
			continue;
		}
		$tiles[] = array( $ch, $color );
	}
	if ( $tiles && null === end( $tiles ) ) {
		array_pop( $tiles );
	}
	return $tiles;
}

/**
 * Plain-text version of a result headline, for screen readers.
 *
 * Drops the pink markers, reads an arrow as "to" ("20+ → {15}" → "20+ to 15")
 * and puts all-caps words in sentence case ("{N}EW REVENUE" → "New revenue").
 *
 * @param string $text Headline text.
 * @return string
 */
function fsg_headline_text( $text ) {
	$text = str_replace( array( '{', '}' ), '', (string) $text );
	$text = preg_replace( '/\s*→\s*/u', ' to ', $text );
	$text = trim( preg_replace( '/\s+/u', ' ', $text ) );
	// Tiles are all caps; some screen readers spell all-caps words out
	// letter by letter, so read "FROM SCRATCH" as "From scratch". Acronyms
	// stay in caps: "HR, FROM SCRATCH" → "HR, from scratch".
	if ( preg_match( '/\p{Lu}{2}/u', $text ) && ! preg_match( '/\p{Ll}/u', $text ) ) {
		$acronyms = apply_filters( 'fsg_headline_acronyms', array( 'AI', 'CEO', 'CFO', 'COO', 'CTO', 'HR', 'KPI', 'KPIS', 'OKR', 'OKRS', 'ROI', 'SOP', 'SOPS' ) );
		$text     = preg_replace_callback(
			'/\p{L}+/u',
			function ( $m ) use ( $acronyms ) {
				return in_array( $m[0], $acronyms, true ) ? $m[0] : mb_strtolower( $m[0] );
			},
			$text
		);
		$text     = mb_strtoupper( mb_substr( $text, 0, 1 ) ) . mb_substr( $text, 1 );
	}
	return $text;
}

/**
 * Groups a result headline's tiles into words, split at spaces. The arrow is
 * its own word.
 *
 * @param string $text Headline text, with {pink} markers.
 * @return array<int,array<int,array{0:string,1:string}>>
 */
function fsg_headline_words( $text ) {
	$words = array( array() );
	foreach ( fsg_parse_headline( $text ) as $tile ) {
		if ( null === $tile ) {
			$words[] = array();
			continue;
		}
		$words[ count( $words ) - 1 ][] = $tile;
	}
	return $words;
}

/**
 * The longest word in a headline, in tiles.
 *
 * @param string $text Headline text.
 * @return int
 */
function fsg_headline_longest( $text ) {
	return max( array_map( 'count', fsg_headline_words( $text ) ) );
}

/**
 * Lays a word headline out as a full rectangle of tiles, like a real
 * split-flap board: rows of exactly $cols tiles. Words fill each row in
 * order; a word that doesn't fit starts the next row. Every tile that isn't
 * a letter is a blank colored tile (`array( '', 'space' )`): the space
 * between two words on the same row, and the tiles that fill out each row.
 *
 * @param string $text Headline text.
 * @param int    $cols Tiles per row; at least the longest word.
 * @return array<int,array{0:string,1:string}> Tiles, row by row.
 */
function fsg_headline_rows( $text, $cols ) {
	$rows = array( array() );
	foreach ( fsg_headline_words( $text ) as $word ) {
		$row = &$rows[ count( $rows ) - 1 ];
		if ( $row && count( $row ) + 1 + count( $word ) > $cols ) {
			unset( $row );
			$rows[] = array();
			$row    = &$rows[ count( $rows ) - 1 ];
		}
		if ( $row ) {
			$row[] = array( '', 'space' );
		}
		foreach ( $word as $tile ) {
			$row[] = $tile;
		}
		unset( $row );
	}

	$tiles = array();
	foreach ( $rows as $row ) {
		$tiles = array_merge( $tiles, $row, array_fill( 0, max( 0, $cols - count( $row ) ), array( '', 'space' ) ) );
	}
	return $tiles;
}

/**
 * Prints a result-card headline as split-flap tiles.
 *
 * Word headlines ("TRUSTED TO LEAD") are a full rectangle: black letter
 * tiles, with colored blanks for spaces and to fill out each row (see
 * fsg_headline_rows()). Tiles size so each row spans the card.
 * Number headlines ("20+ → {15}") are one row that shrinks to fit, down to
 * 26px, then wraps between words. A word is never split. Headlines with
 * letters scramble like the letter boards; all-number ones roll like the
 * stats.
 *
 * @param string $text Headline text, with {pink} markers.
 * @param array  $args {
 *     @type int $cols Tiles per row for a word headline. The Results block
 *                     passes one value for all its cards so they match.
 *                     Default: this headline's longest word plus one.
 * }
 */
function fsg_flap_headline( $text, $args = array() ) {
	// Blank tiles take turns through the brand colors, across the page, so
	// no two in a row match.
	static $fsg_space = 0;
	$space_colors     = array( 'pink', 'blue', 'orange', 'purple' );

	if ( preg_match( '/\p{L}/u', $text ) ) {
		$longest = fsg_headline_longest( $text );
		$cols    = empty( $args['cols'] ) ? $longest + 1 : max( $longest, (int) $args['cols'] );
		$tiles   = '';
		foreach ( fsg_headline_rows( $text, $cols ) as $tile ) {
			list( $ch, $color ) = $tile;
			if ( 'space' === $color ) {
				$color = $space_colors[ $fsg_space % count( $space_colors ) ];
				++$fsg_space;
			}
			$tiles .= fsg_get_flap_tile(
				$ch,
				array(
					'size'  => 'card',
					'color' => $color,
				)
			);
		}
		printf(
			'<div aria-hidden="true" data-flap="board" data-onview="1" class="fsg-result__headline fsg-result__headline--board" style="--cols:%1$d">%2$s</div>',
			(int) $cols,
			$tiles // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in fsg_get_flap_tile().
		);
		return;
	}

	$words = fsg_headline_words( $text );
	$count = array_sum( array_map( 'count', $words ) );
	$html  = array();
	foreach ( $words as $word ) {
		$tiles = '';
		foreach ( $word as $tile ) {
			if ( 'arrow' === $tile[1] ) {
				$tiles .= '<span class="fsg-result__arrow">→</span>';
				continue;
			}
			$tiles .= fsg_get_flap_tile(
				$tile[0],
				array(
					'size'  => 'card',
					'color' => $tile[1],
				)
			);
		}
		$html[] = $tiles;
	}

	printf(
		'<div aria-hidden="true" data-flap="digits" data-onview="1" class="%1$s" style="--n:%2$s;--g:%3$d;--l:%4$d"><span class="fsg-result__word">%5$s</span></div>',
		esc_attr( 'fsg-result__headline fsg-result__headline--digits' . ( $count <= 4 ? ' fsg-result__headline--short' : '' ) ),
		esc_attr( (string) ( $count + 0.4 * ( count( $words ) - 1 ) ) ),
		(int) max( 0, $count - 1 ),
		(int) max( 1, max( array_map( 'count', $words ) ) ),
		implode( '</span><span class="fsg-result__word">', $html ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in fsg_get_flap_tile().
	);
}
