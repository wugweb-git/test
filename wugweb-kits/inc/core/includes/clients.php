<?php
/**
 * Client helpers. Clients are the `client` taxonomy (defined in acf-json); a client can have child terms
 * (a product or sub-brand). A case study is assigned to its most specific client term.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Client terms of a case study (most specific first as stored). */
function wugweb_cs_client_terms( $post_id ) {
	$t = get_the_terms( (int) $post_id, 'client' );
	return is_array( $t ) ? $t : array();
}

/** Display name of a case study's client(s): "Airtel XSafe", or "Adtech & iMedia" when it has two. */
function wugweb_cs_client( $post_id ) {
	$n = array();
	foreach ( wugweb_cs_client_terms( $post_id ) as $t ) { $n[] = html_entity_decode( $t->name, ENT_QUOTES ); }
	return implode( ' & ', $n );
}

/** Logo URL of a case study's client: the term's own logo, else the nearest parent that has one. */
function wugweb_cs_client_logo( $post_id ) {
	foreach ( wugweb_cs_client_terms( $post_id ) as $t ) {
		$cur = $t;
		while ( $cur && ! is_wp_error( $cur ) ) {
			$u = wugweb_icon_url( 'term', $cur->term_id );
			if ( $u ) { return $u; }
			$cur = $cur->parent ? get_term( $cur->parent, 'client' ) : null;
		}
	}
	return '';
}

/** Number of clients: top-level client terms (products and sub-brands sit under their company). */
function wugweb_client_count() {
	$ids = get_terms( array( 'taxonomy' => 'client', 'hide_empty' => false, 'parent' => 0, 'fields' => 'ids' ) );
	return is_wp_error( $ids ) ? 0 : count( $ids );
}

/* Single Client logo: SCF field `Logo` (`wugweb_icon_path`) is the master; keep legacy `wugweb_wall_logo` mirrored. */
function wugweb_client_logo_meta_sync( $meta_id, $term_id, $meta_key, $value ) {
	static $busy = false;
	if ( $busy || ! in_array( $meta_key, array( 'wugweb_icon_path', 'wugweb_wall_logo' ), true ) ) { return; }
	$t = get_term( (int) $term_id );
	if ( ! $t || is_wp_error( $t ) || $t->taxonomy !== 'client' ) { return; }
	$busy = true;
	$value = trim( (string) $value );
	if ( $meta_key === 'wugweb_icon_path' && $value !== '' ) {
		if ( (string) get_term_meta( $term_id, 'wugweb_wall_logo', true ) !== $value ) {
			update_term_meta( (int) $term_id, 'wugweb_wall_logo', $value );
		}
	} elseif ( $meta_key === 'wugweb_wall_logo' && $value !== '' && trim( (string) get_term_meta( (int) $term_id, 'wugweb_icon_path', true ) ) === '' ) {
		update_term_meta( (int) $term_id, 'wugweb_icon_path', $value );
	}
	$busy = false;
}
add_action( 'added_term_meta', 'wugweb_client_logo_meta_sync', 20, 4 );
add_action( 'updated_term_meta', 'wugweb_client_logo_meta_sync', 20, 4 );

/* Keep Industry `wugweb_icon_path` (SCF Icon or logo) in step with its sector's icon SVG when a sector icon is edited. */
add_action( 'updated_term_meta', function ( $meta_id, $term_id, $meta_key, $value ) {
	static $busy = false;
	if ( $busy || $meta_key !== 'wugweb_sector_icon' || ! is_string( $value ) || $value === '' ) { return; }
	$st = get_term( (int) $term_id );
	if ( ! $st || is_wp_error( $st ) || $st->taxonomy !== 'sector' ) { return; }
	if ( ! file_exists( get_theme_file_path( 'assets/icons/' . $value . '.svg' ) ) ) { return; }
	$busy = true;
	$icon_name = sanitize_key( $value );
	foreach ( get_terms( array( 'taxonomy' => 'industry', 'hide_empty' => false ) ) as $in ) {
		if ( (int) get_term_meta( $in->term_id, 'wugweb_sector', true ) === (int) $term_id ) {
			update_field( 'field_wugweb_industry_wugweb_icon_path', $icon_name, 'term_' . $in->term_id );
		}
	}
	$busy = false;
}, 25, 4 );
