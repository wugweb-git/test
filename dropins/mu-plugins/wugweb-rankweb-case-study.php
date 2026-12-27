<?php
/**
 * Plugin Name: Wugweb RankWeb Portfolio FAQ subject column (test)
 * Description: Test-only configuration alongside RankWeb: adds RankWeb's native `FAQ subject` column on the Portfolio (`case_study`) list using RankWeb's own `rankweb_faq_context()` and `rankweb_faq_index()`. RankWeb's own FAQ metabox on case_study is already enabled in the `side` context by RankWeb's `faq.php`; this drop-in adds no metaboxes and no markup of its own. Not deployed by the theme workflow.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'admin_init', function () {
	add_filter( 'manage_case_study_posts_columns', function ( $cols ) {
		$cols['rankweb_faq_subject'] = __( 'FAQ subject', 'rankweb' );
		return $cols;
	} );
	add_action( 'manage_case_study_posts_custom_column', function ( $col, $post_id ) {
		if ( 'rankweb_faq_subject' !== $col ) {
			return;
		}
		static $shown = null;
		if ( null === $shown ) {
			$shown = array();
			foreach ( function_exists( 'rankweb_faq_index' ) ? rankweb_faq_index()['rows'] : array() as $row ) {
				if ( 'post' === $row['store'] && $row['shown'] ) {
					$shown[ (int) $row['id'] ] = true;
				}
			}
		}
		$post = isset( $shown[ (int) $post_id ] ) ? get_post( (int) $post_id ) : null;
		$ctx  = ( $post && function_exists( 'rankweb_faq_context' ) ) ? rankweb_faq_context( $post ) : null;
		if ( ! $ctx ) {
			echo esc_html( '—' );
			return;
		}
		echo esc_html( ! empty( $ctx['subject_missing'] ) ? __( 'Missing: uses the title', 'rankweb' ) : (string) $ctx['subject'] );
	}, 10, 2 );
}, 25 );

add_filter( 'rankweb_generic_schema_post_types', function ( $types ) {
	return array_values( array_unique( array_merge( (array) $types, array( 'case_study' ) ) ) );
} );
