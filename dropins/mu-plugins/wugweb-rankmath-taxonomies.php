<?php
/**
 * Plugin Name: Wugweb Rank Math accessible taxonomies (test)
 * Description: Test-only Rank Math configuration using Rank Math's own `rank_math/excluded_taxonomies` filter so custom non-publicly-queryable UI taxonomies are eligible for Rank Math's allowed list. Rank Math's metabox and native columns are controlled by Rank Math's own `titles.tax_*_add_meta_box` and `titles.tax_*_bulk_editing` options. No column or metabox code lives here or in the theme.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_filter( 'rank_math/excluded_taxonomies', function ( $taxonomies ) {
	$wanted = array( 'category', 'post_tag', 'services', 'atomic_service', 'discipline', 'tool', 'platform', 'client', 'industry', 'sector', 'country', 'project_type' );
	if ( ! is_array( $taxonomies ) ) { $taxonomies = array(); }
	foreach ( $wanted as $tax ) {
		if ( ! isset( $taxonomies[ $tax ] ) && taxonomy_exists( $tax ) ) {
			$taxonomies[ $tax ] = get_taxonomy( $tax );
		}
	}
	return $taxonomies;
}, 20 );
