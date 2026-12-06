<?php
/**
 * Taxonomy: one top-level admin menu group that holds every taxonomy once, and one shared structure for all content types
 * (posts and case studies carry the same taxonomies). Menu entries and post-type attachment only: no URLs or data change.
 * (Menu grouping only. Definitions, labels and attachments of custom taxonomies come from acf-json / SCF.)
 */
defined( 'ABSPATH' ) || exit;

function wugweb_master_taxonomies() {
	// taxonomy => menu label. The list screen opens under case_study when the taxonomy is attached to it, else post.
	return array(
		'category'      => 'Categories',
		'post_tag'      => 'Tags',
		'client'        => 'Clients',
		'industry'      => 'Industry',
		'sector'        => 'Sectors',
		'country'       => 'Countries',
		'discipline'    => 'Discipline',
		'tool'          => 'Tool Stack',
		'services'      => 'Services',
		'atomic_service' => 'Atomic services',
		'platform'      => 'Platforms',
		'project_type'  => 'Project Types',
	);
}

// SCF (acf-json) defines and attaches every custom taxonomy, including labels and show_in_menu. Only the two core taxonomies are handled here.
add_filter( 'register_taxonomy_args', function ( $args, $taxonomy ) {
	if ( in_array( $taxonomy, array( 'category', 'post_tag' ), true ) ) { $args['show_in_menu'] = false; }
	return $args;
}, 10, 2 );

function wugweb_master_post_type( $tax ) {
	$t = get_taxonomy( $tax );
	return ( $t && in_array( 'case_study', (array) $t->object_type, true ) ) ? 'case_study' : 'post';
}

// Core taxonomies cannot live in SCF: attach them to case studies and pages (custom taxonomies are attached by their acf-json object_type).
add_action( 'init', function () {
	foreach ( array( 'category', 'post_tag' ) as $tax ) {
		foreach ( array( 'case_study', 'page' ) as $type ) { register_taxonomy_for_object_type( $tax, $type ); }
	}
}, 99 );

add_action( 'admin_menu', function () {
	$cap = 'manage_categories';
	add_menu_page( 'Taxonomy', 'Taxonomy', $cap, 'wugweb-taxonomy', '__return_null', 'dashicons-database', 58 );
	foreach ( wugweb_master_taxonomies() as $tax => $label ) {
		if ( taxonomy_exists( $tax ) ) {
			add_submenu_page( 'wugweb-taxonomy', $label, $label, $cap, 'edit-tags.php?taxonomy=' . $tax . '&post_type=' . wugweb_master_post_type( $tax ) );
		}
	}
	remove_submenu_page( 'wugweb-taxonomy', 'wugweb-taxonomy' ); // the group opens on its first taxonomy, no empty landing page
}, 99 );

// Keep the Taxonomy group open and the right entry highlighted on its taxonomy screens.
add_filter( 'parent_file', function ( $parent ) {
	global $current_screen;
	$tax = isset( $current_screen->taxonomy ) ? $current_screen->taxonomy : '';
	return ( $tax && isset( wugweb_master_taxonomies()[ $tax ] ) ) ? 'wugweb-taxonomy' : $parent;
} );
add_filter( 'submenu_file', function ( $submenu_file ) {
	global $current_screen;
	$tax = isset( $current_screen->taxonomy ) ? $current_screen->taxonomy : '';
	if ( $tax && isset( wugweb_master_taxonomies()[ $tax ] ) ) {
		return 'edit-tags.php?taxonomy=' . $tax . '&post_type=' . wugweb_master_post_type( $tax );
	}
	return $submenu_file;
} );
