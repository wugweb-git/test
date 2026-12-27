<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'admin_init', function () {
	foreach ( array( 'page', 'case_study' ) as $pt ) {
		add_filter( "manage_{$pt}_posts_columns", function ( $cols ) {
			$out = array();
			foreach ( $cols as $key => $label ) {
				$out[ $key ] = $label;
				if ( 'title' === $key ) {
					$out['wugweb_og_image'] = 'OG image';
				}
			}
			if ( ! isset( $out['wugweb_og_image'] ) ) {
				$out['wugweb_og_image'] = 'OG image';
			}
			return $out;
		} );
		add_action( "manage_{$pt}_posts_custom_column", function ( $col, $post_id ) {
			if ( 'wugweb_og_image' !== $col ) { return; }
			$id = (int) $post_id;
			$url = trim( (string) get_post_meta( $id, '_rankweb_og_image', true ) );
			if ( '' === $url ) { $url = trim( (string) get_post_meta( $id, 'rank_math_facebook_image', true ) ); }
			if ( '' === $url ) { $url = trim( (string) get_post_meta( $id, 'wugweb_cs_og_image', true ) ); }
			if ( '' === $url ) { $url = trim( (string) get_post_meta( $id, 'wugweb_cs_cover_image', true ) ); }
			if ( '' === $url ) { $url = trim( (string) get_post_meta( $id, 'wugweb_cover_url', true ) ); }
			if ( '' === $url ) { $url = (string) get_the_post_thumbnail_url( $id, 'thumbnail' ); }
			if ( '' === $url ) {
				echo esc_html( '—' );
				return;
			}
			echo '<img src="' . esc_url( $url ) . '" alt="" loading="lazy" style="display:block;max-width:72px;max-height:40px;width:auto;height:auto;border-radius:4px;background:#fff" />'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}, 20, 2 );
	}
}, 20 );
