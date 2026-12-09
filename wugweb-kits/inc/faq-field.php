<?php
/**
 * FAQ field (SCF repeater `wugweb_faq`, rows q and a) on posts, case studies and pages.
 * One source for both the visible accordion and the FAQPage schema, so the markup always matches what readers see.
 */
defined( 'ABSPATH' ) || exit;

/** Rows of the FAQ field as array( array( question, answer ), ... ). Reads post meta directly, so it works without SCF loaded. */
function wugweb_faq_field_items( $post_id ) {
	$out = array();
	$n   = (int) get_post_meta( $post_id, 'wugweb_faq', true );
	for ( $i = 0; $i < min( $n, 12 ); $i++ ) {
		$q = trim( wp_strip_all_tags( (string) get_post_meta( $post_id, "wugweb_faq_{$i}_q", true ) ) );
		$a = trim( wp_strip_all_tags( (string) get_post_meta( $post_id, "wugweb_faq_{$i}_a", true ) ) );
		if ( '' !== $q && '' !== $a ) {
			$out[] = array( $q, $a );
		}
	}
	return $out;
}

/** Show the accordion after the content of a post or case study, unless the content already carries an FAQ block. */
add_filter( 'the_content', function ( $content ) {
	if ( is_admin() || ! is_singular( array( 'post', 'case_study' ) ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	if ( false !== strpos( $content, 'faq-list' ) ) {
		return $content;
	}
	$rows = wugweb_faq_field_items( get_the_ID() );
	if ( ! $rows || ! function_exists( 'render_block' ) ) {
		return $content;
	}
	$items = array();
	foreach ( $rows as $r ) {
		$items[] = array( 'q' => $r[0], 'a' => $r[1] );
	}
	$html = render_block( array(
		'blockName'    => 'wugweb/faq-list',
		'attrs'        => array( 'items' => $items, 'heading' => 'Frequently asked questions' ),
		'innerBlocks'  => array(),
		'innerHTML'    => '',
		'innerContent' => array(),
	) );
	return $content . $html;
}, 20 );
