<?php
/**
 * Plugin Name: Wugweb RankWeb taxonomy SEO column (test)
 * Description: Test-only configuration of RankWeb's own `rankweb_bulk_taxonomies` filter. RankWeb registers and renders its native `SEO` column on these taxonomy lists; the theme adds no SEO columns and no column markup. Not deployed by the theme workflow.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_filter( 'rankweb_bulk_taxonomies', function ( $tax ) {
	$taxonomies = array( 'category', 'post_tag', 'services', 'atomic_service', 'discipline', 'tool', 'platform', 'client', 'industry', 'sector', 'country', 'project_type' );
	return array_values( array_unique( array_merge( (array) $tax, $taxonomies ) ) );
}, 20 );
