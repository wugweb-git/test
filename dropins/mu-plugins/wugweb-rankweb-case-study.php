<?php
/**
 * Plugin Name: Wugweb RankWeb Portfolio FAQ subject and schema config (test)
 * Description: Reuses RankWeb's own FAQ subject column callbacks on Portfolio (`case_study`) so label and cell rendering come from RankWeb itself, and adds case_study to rankweb_generic_schema_post_types. Not deployed by the theme workflow.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'admin_init', function () {
	$find_cb = function ( $hook ) {
		if ( empty( $GLOBALS['wp_filter'][ $hook ] ) || ! is_object( $GLOBALS['wp_filter'][ $hook ] ) ) { return null; }
		foreach ( $GLOBALS['wp_filter'][ $hook ]->callbacks as $cbs ) {
			foreach ( $cbs as $entry ) {
				$fn = $entry['function'] ?? null;
				if ( $fn instanceof \Closure ) {
					try {
						$r = new \ReflectionFunction( $fn );
						if ( substr( $r->getFileName(), -strlen( 'modules/faq/faq.php' ) ) === 'modules/faq/faq.php' ) { return $fn; }
					} catch ( \Throwable $e ) {}
				}
			}
		}
		return null;
	};
	$col_cb = $find_cb( 'manage_post_posts_columns' );
	$cell_cb = $find_cb( 'manage_post_posts_custom_column' );
	if ( $col_cb ) { add_filter( 'manage_case_study_posts_columns', $col_cb, 10 ); }
	if ( $cell_cb ) { add_action( 'manage_case_study_posts_custom_column', $cell_cb, 10, 2 ); }
}, 20 );

add_filter( 'rankweb_generic_schema_post_types', function ( $types ) {
	return array_values( array_unique( array_merge( (array) $types, array( 'case_study' ) ) ) );
} );
