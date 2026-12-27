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
