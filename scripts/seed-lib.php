<?php
/**
 * Shared helpers for the seed scripts (seed-home.php, seed-subpages.php).
 *
 * A page is described as a list of block specs:
 *
 *     array( block name, field values, inner blocks, extra block attributes )
 *
 * Field values are keyed by ACF field name; repeaters take a list of rows.
 * Inner blocks use the same shape.
 *
 * @package fsg
 */

/**
 * Flattens values into ACF block data: `name` => value plus `_name` => field key,
 * with repeater rows as `name_0_sub`.
 *
 * @param array  $fields ACF fields.
 * @param array  $values Values keyed by field name.
 * @param string $prefix Name prefix for repeater rows.
 * @return array
 */
function fsg_seed_flatten( $fields, $values, $prefix = '' ) {
	$data = array();
	foreach ( $fields as $field ) {
		if ( empty( $field['name'] ) || ! array_key_exists( $field['name'], $values ) ) {
			continue;
		}
		$name = $prefix . $field['name'];
		if ( 'repeater' === $field['type'] ) {
			$rows                = array_values( $values[ $field['name'] ] );
			$data[ $name ]       = count( $rows );
			$data[ '_' . $name ] = $field['key'];
			foreach ( $rows as $i => $row ) {
				$data = array_merge( $data, fsg_seed_flatten( $field['sub_fields'], $row, "{$name}_{$i}_" ) );
			}
			continue;
		}
		$data[ $name ]       = $values[ $field['name'] ];
		$data[ '_' . $name ] = $field['key'];
	}
	return $data;
}

/**
 * Builds a parsed block array, with ACF data, for serialize_block().
 *
 * @param array $spec array( block name, values, inner blocks, extra attributes ).
 * @return array
 */
function fsg_seed_block( $spec ) {
	list( $name, $values ) = $spec;
	$inner                 = isset( $spec[2] ) ? $spec[2] : array();
	$extra                 = isset( $spec[3] ) ? $spec[3] : array();

	$fields = array();
	foreach ( acf_get_field_groups( array( 'block' => $name ) ) as $group ) {
		$fields = array_merge( $fields, acf_get_fields( $group ) );
	}
	if ( ! $fields ) {
		WP_CLI::error( "No ACF fields found for {$name}. Is the fsg theme active?" );
	}

	$data    = fsg_seed_flatten( $fields, $values );
	$missing = array_diff( array_keys( $values ), array_keys( $data ) );
	if ( $missing ) {
		WP_CLI::error( "{$name}: no field named " . implode( ', ', $missing ) );
	}

	$attrs = array_merge(
		array(
			'name' => $name,
			'data' => $data,
			'mode' => 'preview',
		),
		$extra
	);
	if ( ! WP_Block_Type_Registry::get_instance()->get_registered( $name )->parent ) {
		$attrs['align'] = 'full';
	}

	$inner_blocks  = array_map( 'fsg_seed_block', $inner );
	$inner_content = $inner_blocks ? array( "\n" ) : array();
	foreach ( $inner_blocks as $unused ) {
		$inner_content[] = null;
		$inner_content[] = "\n";
	}

	return array(
		'blockName'    => $name,
		'attrs'        => $attrs,
		'innerBlocks'  => $inner_blocks,
		'innerHTML'    => implode( '', array_filter( $inner_content ) ),
		'innerContent' => $inner_content,
	);
}

/**
 * Serializes a list of block specs into post content.
 *
 * @param array $specs Block specs.
 * @return string
 */
function fsg_seed_serialize( $specs ) {
	return implode(
		"\n\n",
		array_map(
			function ( $spec ) {
				return serialize_block( fsg_seed_block( $spec ) );
			},
			$specs
		)
	);
}
