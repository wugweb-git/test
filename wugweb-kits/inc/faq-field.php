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

/* Rendering and FAQPage schema for wugweb_faq rows (plus RankWeb rows) are unified in inc/faq-accordion.php for all singular content. */
