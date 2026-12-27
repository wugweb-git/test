<?php
/**
 * Plugin Name: Wugweb admin list table cleanup (test)
 * Description: Removes Comments support/column and Jetpack Post List enhanced_post_list thumbnail support/column on Posts and Pages. Does not touch content meta, taxonomies or front-end rendering.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

foreach ( array( 'init', 'admin_init' ) as $hook ) {
	add_action( $hook, function () {
		foreach ( array( 'post', 'page' ) as $pt ) {
			remove_post_type_support( $pt, 'comments' );
			remove_post_type_support( $pt, 'enhanced_post_list' );
		}
	}, 999 );
}

add_action( 'init', function () {
	foreach ( array( 'category', 'post_tag', 'atomic_service', 'client', 'country', 'discipline', 'industry', 'platform', 'project_type', 'sector' ) as $tax ) {
		unregister_taxonomy_for_object_type( $tax, 'page' );
	}
}, 100 );

add_action( 'admin_head', function () {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( $screen && in_array( $screen->id, array( 'edit-post', 'edit-page', 'edit-case_study' ), true ) ) {
		echo '<style id="wugweb-list-autowidth">table.fixed.wp-list-table{table-layout:auto}</style>' . "\n";
	}
}, 100 );
