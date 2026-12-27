<?php
/**
 * Editor layout: boxes that plugins place below the block editor are moved to the sidebar (the "side" context).
 * One list, filterable. Stored data is untouched; only where the box shows changes.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'add_meta_boxes', function ( $post_type ) {
	global $wp_meta_boxes;
	$to_side = apply_filters( 'wugweb_sidebar_metaboxes', array(
		'rankweb-faq',          // RankWeb FAQ
		'rankweb-gallery',      // RankWeb "Structured data (Google)"
		'rankweb_reprint_meta', // RankWeb "Reprint & Canonical Attribution"
	) );
	if ( empty( $wp_meta_boxes[ $post_type ] ) ) {
		return;
	}
	foreach ( $to_side as $id ) {
		foreach ( array( 'normal', 'advanced' ) as $context ) {
			foreach ( array( 'high', 'core', 'default', 'low' ) as $priority ) {
				if ( isset( $wp_meta_boxes[ $post_type ][ $context ][ $priority ][ $id ] ) && is_array( $wp_meta_boxes[ $post_type ][ $context ][ $priority ][ $id ] ) ) {
					$box = $wp_meta_boxes[ $post_type ][ $context ][ $priority ][ $id ];
					unset( $wp_meta_boxes[ $post_type ][ $context ][ $priority ][ $id ] );
					$wp_meta_boxes[ $post_type ]['side']['low'][ $id ] = $box;
				}
			}
		}
	}
}, 100 );

/** RankWeb's SEO sidebar covers post, page and press by default; case studies get it too. */
add_filter( 'rankweb_sidebar_post_types', function ( $types ) {
	return array_values( array_unique( array_merge( (array) $types, array( 'case_study' ) ) ) );
} );
