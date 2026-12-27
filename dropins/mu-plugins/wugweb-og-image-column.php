<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'admin_init', function () {
	$cover_block_url = function ( $post_id ) {
		$cover = '';
		$img = '';
		$walk = function ( $blocks ) use ( &$walk, &$cover, &$img ) {
			foreach ( (array) $blocks as $b ) {
				$bn = $b['blockName'] ?? '';
				$u = '';
				if ( $bn === 'core/cover' || $bn === 'core/image' ) {
					$u = (string) ( $b['attrs']['url'] ?? '' );
					if ( $u === '' && preg_match( '/<img[^>]+src="([^"]+)"/', (string) ( $b['innerHTML'] ?? '' ), $m ) ) {
						$u = $m[1];
					}
				}
				if ( $u !== '' && $bn === 'core/cover' && $cover === '' ) { $cover = $u; }
				if ( $u !== '' && $bn === 'core/image' && $img === '' ) { $img = $u; }
				if ( ! empty( $b['innerBlocks'] ) ) { $walk( $b['innerBlocks'] ); }
			}
		};
		$walk( parse_blocks( (string) get_post_field( 'post_content', (int) $post_id ) ) );
		return $cover !== '' ? $cover : $img;
	};

	$resolve_url = function ( $id ) use ( $cover_block_url ) {
		$id = (int) $id;
		$url = trim( (string) get_post_meta( $id, '_rankweb_og_image', true ) );
		if ( '' === $url ) { $url = trim( (string) get_post_meta( $id, 'rank_math_facebook_image', true ) ); }
		if ( '' === $url && function_exists( 'rankweb_seo_item_image' ) ) {
			$img = rankweb_seo_item_image( $id );
			if ( is_array( $img ) && ! empty( $img['url'] ) ) { $url = (string) $img['url']; }
		}
		if ( '' === $url ) { $url = $cover_block_url( $id ); }
		if ( '' === $url ) { $url = trim( (string) get_post_meta( $id, 'wugweb_cs_og_image', true ) ); }
		if ( '' === $url ) { $url = trim( (string) get_post_meta( $id, 'wugweb_cs_cover_image', true ) ); }
		if ( '' === $url ) { $url = trim( (string) get_post_meta( $id, 'wugweb_page_hero_path', true ) ); }
		if ( '' === $url ) { $url = trim( (string) get_post_meta( $id, 'wugweb_cover_url', true ) ); }
		if ( '' !== $url && strpos( $url, 'http' ) !== 0 && function_exists( 'wugweb_r2_key_url' ) && strpos( $url, '/' ) !== false ) {
			$url = wugweb_r2_key_url( $url );
		}
		if ( '' === $url && function_exists( 'rankweb_seo_default_image' ) ) {
			$def = rankweb_seo_default_image();
			if ( is_array( $def ) && ! empty( $def['url'] ) ) { $url = (string) $def['url']; }
		}
		if ( '' === $url ) {
			$u = wp_get_attachment_image_url( (int) get_option( 'site_icon' ), 'full' );
			if ( $u ) { $url = (string) $u; }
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
		add_action( "manage_{$pt}_posts_custom_column", function ( $col, $post_id ) use ( $resolve_url ) {
			if ( 'wugweb_og_image' !== $col ) { return; }
			$url = $resolve_url( (int) $post_id );
			if ( '' === $url ) {
				echo esc_html( '—' );
				return;
			}
			echo '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener"><img src="' . esc_url( $url ) . '" alt="" loading="lazy" style="display:block;width:48px;height:48px;object-fit:cover;border-radius:4px;background:#fff" /></a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}, 20, 2 );
	}
}, 20 );
