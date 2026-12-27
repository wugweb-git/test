<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'admin_init', function () {
	$og_url = function ( $id ) {
		$id = (int) $id;
		$url = trim( (string) get_post_meta( $id, 'rank_math_facebook_image', true ) );
		if ( '' === $url ) { $url = trim( (string) get_post_meta( $id, '_rankweb_og_image', true ) ); }
		if ( '' === $url ) {
			$att_id = (int) get_post_meta( $id, 'rank_math_facebook_image_id', true );
			if ( $att_id > 0 ) {
				$u = wp_get_attachment_image_url( $att_id, 'full' );
				if ( $u ) { $url = (string) $u; }
			}
		}
		return $url;
	};

	foreach ( array( 'page', 'case_study' ) as $pt ) {
		add_filter( "manage_{$pt}_posts_columns", function ( $cols ) {
			$out = array();
			foreach ( $cols as $key => $label ) {
				$out[ $key ] = $label;
				if ( 'title' === $key ) { $out['wugweb_og_image'] = 'OG image'; }
			}
			if ( ! isset( $out['wugweb_og_image'] ) ) { $out['wugweb_og_image'] = 'OG image'; }
			return $out;
		} );
		add_action( "manage_{$pt}_posts_custom_column", function ( $col, $post_id ) use ( $og_url ) {
			if ( 'wugweb_og_image' !== $col ) { return; }
			$url = $og_url( (int) $post_id );
			if ( '' === $url ) {
				echo esc_html( '—' );
				return;
			}
			echo '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener"><img src="' . esc_url( $url ) . '" alt="" loading="lazy" style="display:block;width:48px;height:48px;object-fit:cover;border-radius:4px;background:#fff" /></a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}, 20, 2 );
	}
}, 20 );
