<?php
/**
 * ACF blocks
 *
 * - fsg/hero: the homepage hero. fsg/page-hero: the subpage opener.
 * - fsg/section: a full-width band (paper, white, or dark) with an optional
 *   head, holding the content blocks below via InnerBlocks.
 * - Content blocks, only insertable inside a section: fsg/card-grid,
 *   fsg/results, fsg/stats, fsg/quote, fsg/list-card, fsg/board,
 *   fsg/contact-form, fsg/faq, fsg/cta.
 *
 * Each block lives in `blocks/<name>/` with a `block.json` and a `render.php`.
 * Its fields are an ACF field group in `acf-json/` (location: Block is
 * fsg/<name>), so they can be edited in the ACF UI and stay in version control.
 *
 * Every block root carries `not-prose` so Tailwind Typography leaves it alone
 * and, in the editor, Preflight applies inside it the same way it does on the
 * front end.
 *
 * @package fsg
 */

/**
 * Registers every block in `blocks/`.
 */
function fsg_register_blocks() {
	foreach ( glob( get_template_directory() . '/blocks/*/block.json' ) as $block_json ) {
		register_block_type( dirname( $block_json ) );
	}
}
add_action( 'init', 'fsg_register_blocks' );

/**
 * Whether the current page is built from FSG blocks and should render full
 * width (see page.php).
 *
 * @return bool
 */
function fsg_is_block_page() {
	return has_block( 'fsg/page-hero' ) || has_block( 'fsg/section' ) || has_block( 'fsg/hero' );
}

/**
 * Content blocks a section can hold.
 *
 * @return string[]
 */
function fsg_section_allowed_blocks() {
	return array( 'fsg/card-grid', 'fsg/results', 'fsg/stats', 'fsg/quote', 'fsg/list-card', 'fsg/board', 'fsg/contact-form', 'fsg/faq', 'fsg/cta' );
}

/**
 * Adds an "FSG" category to the block inserter, listed first.
 *
 * @param array $categories Block categories.
 * @return array
 */
function fsg_block_categories( $categories ) {
	array_unshift(
		$categories,
		array(
			'slug'  => 'fsg',
			'title' => __( 'FSG', 'fsg' ),
		)
	);
	return $categories;
}
add_filter( 'block_categories_all', 'fsg_block_categories' );

/**
 * Loads and saves ACF field groups as JSON in the theme.
 *
 * @param array $paths Load paths.
 * @return array
 */
function fsg_acf_json_load( $paths ) {
	$paths[] = get_template_directory() . '/acf-json';
	return $paths;
}
add_filter( 'acf/settings/load_json', 'fsg_acf_json_load' );

/**
 * Saves ACF field groups edited in the UI back to the theme.
 *
 * @return string
 */
function fsg_acf_json_save() {
	return get_template_directory() . '/acf-json';
}
add_filter( 'acf/settings/save_json', 'fsg_acf_json_save' );

/**
 * Returns ACF's inline-editing attributes for a text field.
 *
 * Empty outside the block editor, so front-end markup stays clean.
 *
 * @param string $field_name Field name.
 * @return string Escaped attributes, with a leading space when not empty.
 */
function fsg_inline( $field_name ) {
	if ( ! function_exists( 'acf_inline_text_editing_attrs' ) ) {
		return '';
	}
	// ACF's block renderer flags every render as a preview, front end
	// included, so only add the attributes for editor requests.
	$is_editor_request = is_admin() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST );
	if ( ! $is_editor_request ) {
		return '';
	}
	$attrs = acf_inline_text_editing_attrs( $field_name );
	return $attrs ? ' ' . $attrs : '';
}

/**
 * Builds the root element attributes for a section block.
 *
 * @param array  $block   ACF block settings.
 * @param string $classes Section classes.
 * @param array  $extra   Extra attributes.
 * @return string
 */
function fsg_block_attrs( $block, $classes, $extra = array() ) {
	$attrs = array( 'class' => 'not-prose ' . $classes );
	if ( ! empty( $block['anchor'] ) ) {
		$attrs['id'] = $block['anchor'];
	}
	if ( ! empty( $block['className'] ) ) {
		$attrs['class'] .= ' ' . $block['className'];
	}
	$attrs = array_merge( $attrs, $extra );

	$out = '';
	foreach ( $attrs as $name => $value ) {
		$out .= sprintf( ' %s="%s"', esc_attr( $name ), esc_attr( $value ) );
	}
	return $out;
}

/**
 * Returns a stable, unique id for a block's heading.
 *
 * @param array $block ACF block settings.
 * @return string
 */
function fsg_heading_id( $block ) {
	return 'fsg-' . sanitize_html_class( $block['id'] ) . '-title';
}

/**
 * Prints the shared section head: eyebrow + h2 on the left, lede on the right.
 *
 * Reads the block's `eyebrow`, `heading` and `lede` fields.
 *
 * @param array $block      ACF block settings.
 * @param bool  $is_preview Whether this is the editor preview.
 */
function fsg_section_head( $block, $is_preview ) {
	$lede = get_field( 'lede' );
	?>
	<div class="fsg-grid fsg-head">
		<div class="fsg-head__title">
			<p class="fsg-eyebrow"<?php echo fsg_inline( 'eyebrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( get_field( 'eyebrow' ) ); ?></p>
			<h2 id="<?php echo esc_attr( fsg_heading_id( $block ) ); ?>" class="fsg-h2"<?php echo fsg_inline( 'heading' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( get_field( 'heading' ) ); ?></h2>
		</div>
		<?php if ( $lede || $is_preview ) : ?>
			<div class="fsg-head__lede">
				<p class="fsg-lede"<?php echo fsg_inline( 'lede' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $lede ); ?></p>
			</div>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Returns an ACF link field as an anchor, falling back to a label and `#`.
 *
 * @param array|null $link     ACF link array.
 * @param string     $fallback Label when the link has no title.
 * @param string     $classes  Classes for the anchor.
 * @param string     $after    Extra escaped HTML inside the anchor (e.g. sr-only text).
 * @return string
 */
function fsg_get_link( $link, $fallback, $classes, $after = '' ) {
	$url    = ! empty( $link['url'] ) ? $link['url'] : '#';
	$title  = ! empty( $link['title'] ) ? $link['title'] : $fallback;
	$target = ! empty( $link['target'] ) ? sprintf( ' target="%s" rel="noopener"', esc_attr( $link['target'] ) ) : '';

	return sprintf(
		'<a href="%1$s"%2$s%3$s>%4$s%5$s</a>',
		esc_url( $url ),
		$classes ? ' class="' . esc_attr( $classes ) . '"' : '',
		$target,
		esc_html( $title ),
		$after
	);
}

/**
 * Returns the screen-reader text for a digit stat, numbers and caption in one
 * string, e.g. "20+ to 15. Days to close the books each month."
 *
 * Callers print it in a single sr-only span and hide the visible caption, so
 * screen readers never join the number to the caption ("…15.Days"): an
 * absolutely positioned sr-only span drops the space between them.
 *
 * @param string $before  First number.
 * @param string $after   Second number, if any.
 * @param string $caption Visible caption.
 * @return string
 */
function fsg_stat_sr_text( $before, $after = '', $caption = '' ) {
	$number = '' !== $after ? "{$before} to {$after}." : "{$before}.";
	return trim( $number . ' ' . $caption );
}

/**
 * Validates split-flap board fields: known colors, whole rows of 12.
 *
 * @param bool|string $valid Current validity.
 * @param string      $value Field value.
 * @return bool|string
 */
function fsg_validate_board( $valid, $value ) {
	if ( true !== $valid || '' === trim( (string) $value ) ) {
		return $valid;
	}

	$tokens = fsg_parse_board( $value );
	foreach ( $tokens as $token ) {
		if ( 0 === strpos( $token, '#' ) && ! isset( fsg_flap_colors()[ substr( $token, 1 ) ] ) ) {
			return sprintf(
				/* translators: 1: color name, 2: list of colors. */
				__( 'Unknown color [%1$s]. Use one of: %2$s.', 'fsg' ),
				substr( $token, 1 ),
				implode( ', ', array_keys( fsg_flap_colors() ) )
			);
		}
	}

	$count = fsg_board_tile_count( $tokens );
	if ( 0 !== $count % 12 ) {
		return sprintf(
			/* translators: %d: number of tiles. */
			__( 'The board needs whole rows of 12 tiles. It has %d.', 'fsg' ),
			$count
		);
	}

	return $valid;
}
add_filter( 'acf/validate_value/key=field_fsg_hero_board_tiles', 'fsg_validate_board', 10, 2 );
add_filter( 'acf/validate_value/key=field_fsg_board_tiles', 'fsg_validate_board', 10, 2 );
add_filter( 'acf/validate_value/key=field_fsg_page_hero_board_tiles', 'fsg_validate_board', 10, 2 );
