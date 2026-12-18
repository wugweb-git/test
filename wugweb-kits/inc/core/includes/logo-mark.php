<?php
/**
 * Logo card: one markup for the Trusted by wall (wugweb/clients-served) and the Card · Client logo block
 * (wugweb/client-card), so both read the same and a change here changes both.
 *
 * Balance: logo files come in two sets, wide 1500x876 boards with about 15% empty margin and tight 300x150 crops,
 * so sizing the file left the marks at very different sizes. Each file is measured once (GD, cached in an option):
 * the box of its visible pixels. The mark is cropped to that box and every mark gets the same visual area in the
 * tile, capped so a long mark stays inside the width and a tall one inside the height.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Visible-pixel box of a logo image: [w, h, x0, y0, x1, y1] in source pixels, or null when it cannot be read. */
function wugweb_logo_box( $url ) {
	$url = (string) $url;
	if ( $url === '' ) { return null; }
	$key   = md5( $url );
	$cache = get_option( 'wugweb_logo_boxes', array() );
	if ( ! is_array( $cache ) ) { $cache = array(); }
	if ( array_key_exists( $key, $cache ) ) { return $cache[ $key ] ?: null; }
	// A page view measures at most 2 new logos, and a logo that failed waits an hour before the next try;
	// the rest show plain until measured (saving a logo field measures it in the admin, see below).
	static $budget = 2;
	if ( get_transient( 'wugweb_logo_miss_' . $key ) ) { return null; }
	if ( ! is_admin() && ! wp_doing_cron() ) {
		if ( $budget <= 0 ) { return null; }
		$budget--;
	}
	$box = null;
	if ( function_exists( 'imagecreatefromstring' ) ) {
		$res = wp_remote_get( $url, array( 'timeout' => 4 ) );
		$raw = is_wp_error( $res ) ? '' : (string) wp_remote_retrieve_body( $res );
		$im  = $raw !== '' ? @imagecreatefromstring( $raw ) : false;
		if ( $im ) {
			$w = imagesx( $im ); $h = imagesy( $im );
			$x0 = $w; $y0 = $h; $x1 = -1; $y1 = -1;
			$step = max( 1, (int) floor( max( $w, $h ) / 600 ) ); // about 600 samples a side is enough for a 1px-accurate share
			$alpha = imageistruecolor( $im );
			for ( $y = 0; $y < $h; $y += $step ) {
				for ( $x = 0; $x < $w; $x += $step ) {
					$c = imagecolorat( $im, $x, $y );
					$a = $alpha ? ( $c >> 24 ) & 0x7F : ( imagecolorsforindex( $im, $c )['alpha'] ?? 0 );
					if ( $a < 110 ) { // 127 is fully transparent
						if ( $x < $x0 ) { $x0 = $x; } if ( $x > $x1 ) { $x1 = $x; }
						if ( $y < $y0 ) { $y0 = $y; } if ( $y > $y1 ) { $y1 = $y; }
					}
				}
			}
			imagedestroy( $im );
			if ( $x1 >= $x0 && $y1 >= $y0 ) {
				$x1 = min( $w, $x1 + $step ); $y1 = min( $h, $y1 + $step );
				$box = array( $w, $h, $x0, $y0, $x1, $y1 );
			}
		}
		// A failed fetch is not cached, so a later request tries again; a file with no transparency is (whole file).
		if ( $box === null && $raw === '' ) { set_transient( 'wugweb_logo_miss_' . $key, 1, HOUR_IN_SECONDS ); return null; }
	}
	$cache[ $key ] = $box ?: 0;
	update_option( 'wugweb_logo_boxes', $cache, false );
	return $box;
}

/* Measure a logo when its field is saved, so visitors never wait for it. */
function wugweb_logo_measure_on_save( $meta_id, $object_id, $meta_key, $value ) {
	if ( ! in_array( $meta_key, array( 'wugweb_icon_path', 'wugweb_client_logo' ), true ) ) { return; }
	$url = is_string( $value ) ? trim( $value ) : '';
	if ( $url !== '' && preg_match( '#^https?://#i', $url ) ) { delete_transient( 'wugweb_logo_miss_' . md5( $url ) ); wugweb_logo_box( $url ); }
}
foreach ( array( 'added_post_meta', 'updated_post_meta', 'added_term_meta', 'updated_term_meta' ) as $wugweb_hook ) {
	add_action( $wugweb_hook, 'wugweb_logo_measure_on_save', 10, 4 );
}
unset( $wugweb_hook );

/**
 * The logo card. $l: url, name, alt. $tag: element for the tile (li in the wall, a or div in the card block).
 * Inline sizes are the measured crop and area, so the CSS only places the tile.
 */
function wugweb_logo_tile_html( array $l, $tag = 'li', $href = '' ) {
	$name = (string) ( $l['name'] ?? '' );
	$alt  = trim( (string) ( $l['alt'] ?? '' ) );
	$alt  = $alt !== '' ? $alt : ( $name !== '' ? $name . ' logo' : '' );
	$attr = ' class="logo-tile"';
	if ( $tag === 'a' && $href !== '' ) {
		$attr .= ' href="' . esc_url( $href ) . '" target="_blank" rel="noopener noreferrer" aria-label="' . esc_attr( $name ) . '"';
	}
	if ( empty( $l['url'] ) ) {
		return '<' . $tag . $attr . '><span class="wugweb-ph" style="--ph-ar:16/9;border-radius:inherit" aria-hidden="true"></span></' . $tag . '>';
	}
	$img = '<img src="' . esc_url( $l['url'] ) . '" alt="' . esc_attr( $alt ) . '" loading="lazy" decoding="async" />';
	$b   = wugweb_logo_box( $l['url'] );
	if ( ! $b ) {
		return '<' . $tag . $attr . '><span class="logo-mark logo-mark--plain wp-block-image is-style-logo">' . $img . '</span></' . $tag . '>';
	}
	list( $w, $h, $x0, $y0, $x1, $y1 ) = $b;
	$cw = max( 1, $x1 - $x0 ); $ch = max( 1, $y1 - $y0 ); $ar = $cw / $ch;
	// Tile is 16:9 (width 1, height .5625). Same area for every mark, then capped to 62% of the width and 44% of the height (client-assembly-grid.md).
	$area = 0.15;
	$mw = sqrt( $area * $ar ); $mh = $mw / $ar;
	if ( $mw > 0.62 ) { $mw = 0.62; $mh = $mw / $ar; }
	if ( $mh > 0.5625 * 0.44 ) { $mh = 0.5625 * 0.44; $mw = $mh * $ar; }
	$f = function ( $n ) { return rtrim( rtrim( number_format( $n, 3, '.', '' ), '0' ), '.' ); };
	$mark  = 'width:' . $f( $mw * 100 ) . '%;aspect-ratio:' . $f( $ar );
	$crop  = 'width:' . $f( $w / $cw * 100 ) . '%;height:' . $f( $h / $ch * 100 ) . '%;left:' . $f( -$x0 / $cw * 100 ) . '%;top:' . $f( -$y0 / $ch * 100 ) . '%';
	$img   = str_replace( '<img ', '<img style="' . esc_attr( $crop ) . '" ', $img );
	return '<' . $tag . $attr . '><span class="logo-mark wp-block-image is-style-logo" style="' . esc_attr( $mark ) . '">' . $img . '</span></' . $tag . '>';
}
