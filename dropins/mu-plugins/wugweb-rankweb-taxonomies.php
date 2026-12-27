<?php
/**
 * Plugin Name: Wugweb RankWeb taxonomy SEO column (test)
 * Description: Test-only configuration of RankWeb's own `rankweb_bulk_taxonomies` filter so RankWeb's native `SEO` score/check column appears on the 12 taxonomy lists. RankWeb registers and renders the column itself; no column markup or extra columns live here or in the theme. Not deployed by the theme workflow.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_filter( 'rankweb_bulk_taxonomies', function ( $tax ) {
	$taxonomies = array( 'category', 'post_tag', 'services', 'atomic_service', 'discipline', 'tool', 'platform', 'client', 'industry', 'sector', 'country', 'project_type' );
	return array_values( array_unique( array_merge( (array) $tax, $taxonomies ) ) );
}, 20 );
