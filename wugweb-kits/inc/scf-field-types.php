<?php
/**
 * SCF: only the field types this site uses are offered in the field-type picker.
 * Existing fields and saved values are untouched; this only shortens the list when adding a field.
 * Add a type to the list (or use the filter) to offer it again.
 */
defined( 'ABSPATH' ) || exit;

add_filter( 'acf/get_field_types', function ( $groups ) {
	$allowed = apply_filters( 'wugweb_scf_field_types', array( 'text', 'textarea', 'number', 'url', 'true_false', 'color_picker', 'taxonomy' ) );
	foreach ( $groups as $cat => $types ) {
		$groups[ $cat ] = array_intersect_key( (array) $types, array_flip( $allowed ) );
		if ( empty( $groups[ $cat ] ) ) {
			unset( $groups[ $cat ] );
		}
	}
	return $groups;
} );
