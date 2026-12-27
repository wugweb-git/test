<?php
/**
 * Admin list columns for the content taxonomies (categories, tags and the Notion taxonomies).
 * One column per field in the taxonomy's field group (SCF), read from term meta, then the
 * Rank Math SEO fields (SEO title, SEO description, focus keyword) and RankWeb's SEO score bar.
 * Each column can be shown or hidden in Screen Options. Display only; writes nothing.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function wugweb_term_columns_taxonomies() {
	$out = array();
	foreach ( array( 'category', 'post_tag', 'services', 'atomic_service', 'discipline', 'tool', 'platform', 'client', 'industry', 'sector', 'country', 'project_type' ) as $t ) {
		if ( taxonomy_exists( $t ) ) { $out[] = $t; }
	}
	return $out;
}

// RankWeb's SEO score bar on every one of these lists, not only categories and tags.
add_filter( 'rankweb_bulk_taxonomies', function ( $tax ) {
	return array_values( array_unique( array_merge( (array) $tax, wugweb_term_columns_taxonomies() ) ) );
} );

function wugweb_term_columns_seo() {
	return array( 'rank_math_title' => 'SEO title', 'rank_math_description' => 'SEO description', 'rank_math_focus_keyword' => 'Focus keyword' );
}

function wugweb_term_columns_fields( $tax ) {
	static $cache = array();
	if ( isset( $cache[ $tax ] ) ) { return $cache[ $tax ]; }
	$out = array();
	if ( function_exists( 'acf_get_field_groups' ) && function_exists( 'acf_get_fields' ) ) {
		foreach ( acf_get_field_groups( array( 'taxonomy' => $tax ) ) as $group ) {
			foreach ( (array) acf_get_fields( $group ) as $f ) {
				if ( empty( $f['name'] ) || in_array( $f['type'], array( 'tab', 'message', 'accordion' ), true ) ) { continue; }
				// Alt text belongs to the image in the Media Library, not the term (owner, 18 Dec).
				if ( in_array( $f['name'], array( 'wugweb_wall_logo_alt' ), true ) ) { continue; }
				$out[ $f['name'] ] = $f;
			}
		}
	}
	return $cache[ $tax ] = $out;
}

function wugweb_term_columns_value( $f, $term_id ) {
	$v = get_term_meta( $term_id, $f['name'], true );
	if ( $f['type'] === 'true_false' ) { return $v ? '✔' : '—'; }
	if ( $v === '' || $v === null || $v === array() ) { return '—'; }
	if ( $f['type'] === 'taxonomy' ) {
		$names = array();
		foreach ( (array) maybe_unserialize( $v ) as $id ) {
			$t = get_term( (int) $id );
			if ( $t && ! is_wp_error( $t ) ) { $names[] = $t->name; }
		}
		return $names ? esc_html( implode( ', ', $names ) ) : '—';
	}
	if ( $f['type'] === 'select' && ! empty( $f['choices'] ) ) {
		$vals = (array) maybe_unserialize( $v );
		$vals = array_map( function ( $x ) use ( $f ) { return isset( $f['choices'][ $x ] ) ? $f['choices'][ $x ] : $x; }, $vals );
		return esc_html( implode( ', ', $vals ) );
	}
	if ( is_array( $v ) ) { $v = implode( ', ', $v ); }
	$s = (string) $v;
	if ( $f['name'] === 'wugweb_icon_path' ) {
		$u = function_exists( 'wugweb_icon_url' ) ? wugweb_icon_url( 'term', $term_id ) : $s;
		return '<img src="' . esc_url( $u ) . '" alt="" loading="lazy" style="display:block;max-width:64px;max-height:28px;width:auto;height:auto;background:#fff;padding:2px;border-radius:4px" />';
	}
	if ( $f['name'] === 'wugweb_sector_icon' ) {
		$u = get_theme_file_uri( 'assets/icons/' . rawurlencode( $s ) . '.svg' );
		return '<span style="display:inline-flex;align-items:center;gap:6px"><img src="' . esc_url( $u ) . '" alt="" loading="lazy" style="width:20px;height:20px;background:#fff;padding:2px;border-radius:4px" /> <code>' . esc_html( $s ) . '</code></span>';
	}
	if ( preg_match( '#^https?://#', $s ) ) {
		$short = strlen( $s ) > 40 ? '…' . substr( $s, -38 ) : $s;
		return '<a href="' . esc_url( $s ) . '" target="_blank" rel="noopener">' . esc_html( $short ) . '</a>';
	}
	if ( mb_strlen( $s ) > 90 ) { return '<span title="' . esc_attr( $s ) . '">' . esc_html( mb_substr( $s, 0, 90 ) ) . '…</span>'; }
	return esc_html( $s );
}

add_action( 'admin_init', function () {
	foreach ( wugweb_term_columns_taxonomies() as $tax ) {
		add_filter( "manage_edit-{$tax}_columns", function ( $cols ) use ( $tax ) {
			$count = isset( $cols['posts'] ) ? $cols['posts'] : null;
			unset( $cols['posts'] );
			// Tools and platforms: the parent term is the category (owner, 18 Dec).
			if ( in_array( $tax, array( 'tool', 'platform' ), true ) ) { $cols['wtc_parent_category'] = __( 'Category', 'wugweb-kits' ); }
			foreach ( wugweb_term_columns_fields( $tax ) as $name => $f ) {
				$cols[ 'wtc_' . $name ] = $f['label'] ? $f['label'] : ucwords( str_replace( '_', ' ', $name ) );
			}
			foreach ( wugweb_term_columns_seo() as $key => $label ) { $cols[ 'wtcseo_' . $key ] = $label; }
			if ( $count !== null ) { $cols['posts'] = $count; }
			return $cols;
		} );
		add_filter( "manage_{$tax}_custom_column", function ( $out, $col, $term_id ) use ( $tax ) {
			if ( strpos( $col, 'wtcseo_' ) === 0 ) {
				$v = trim( (string) get_term_meta( $term_id, substr( $col, 7 ), true ) );
				if ( $v === '' ) { return '—'; }
				return mb_strlen( $v ) > 90 ? '<span title="' . esc_attr( $v ) . '">' . esc_html( mb_substr( $v, 0, 90 ) ) . '…</span>' : esc_html( $v );
			}
			if ( strpos( $col, 'wtc_' ) !== 0 ) { return $out; }
			if ( $col === 'wtc_parent_category' ) {
				$t = get_term( $term_id, $tax );
				$p = ( $t && ! is_wp_error( $t ) && $t->parent ) ? get_term( $t->parent, $tax ) : null;
				return ( $p && ! is_wp_error( $p ) ) ? esc_html( $p->name ) : '—';
			}
			$fields = wugweb_term_columns_fields( $tax );
			$name   = substr( $col, 4 );
			return isset( $fields[ $name ] ) ? wugweb_term_columns_value( $fields[ $name ], $term_id ) : $out;
		}, 10, 3 );
	}
} );

/*
 * Client list: Date, Notes and Order on the logo wall start hidden (owner, 18 Dec).
 * Each user can still show them in Screen Options.
 */
add_filter( 'default_hidden_columns', function ( $hidden, $screen ) {
	if ( $screen && $screen->id === 'edit-client' ) {
		$hidden = array_merge( (array) $hidden, array( 'wtc_wugweb_date', 'wtc_wugweb_notes', 'wtc_wugweb_wall_order' ) );
	}
	return $hidden;
}, 10, 2 );

/*
 * Full-width term lists (owner, 18 Dec): the table takes the whole screen, like the post lists,
 * and the native add form opens above it from an "Add" button beside the title. WordPress and
 * SCF have no setting for this layout, so it is set here: styling only, plus the button, which
 * WordPress gives no hook for. The form, fields and saving stay native; if WordPress changes the
 * screen, it falls back to the native two columns.
 */
function wugweb_term_list_is_ours() {
	$s = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	return $s && $s->base === 'edit-tags' && in_array( $s->taxonomy, wugweb_term_columns_taxonomies(), true ) ? $s : null;
}
add_action( 'admin_head-edit-tags.php', function () {
	if ( ! wugweb_term_list_is_ours() ) { return; }
	echo '<style>#col-container{display:block}#col-left,#col-right{float:none;width:100%}#col-left{display:none}#col-left:target,body.wugweb-add-open #col-left{display:block}#col-left .col-wrap{max-width:760px;margin:12px 0 20px;padding:4px 20px 12px;background:#fff;border:1px solid #c3c4c7}</style>';
} );
add_action( 'admin_footer-edit-tags.php', function () {
	$s = wugweb_term_list_is_ours();
	if ( ! $s ) { return; }
	$tax   = get_taxonomy( $s->taxonomy );
	$label = $tax && ! empty( $tax->labels->add_new_item ) ? $tax->labels->add_new_item : __( 'Add New' );
	$btn   = '<a href="#col-left" id="wugweb-term-add-toggle" class="page-title-action" aria-controls="col-left" aria-expanded="false" data-label-open="' . esc_attr( $label ) . '" data-label-close="' . esc_attr( 'Close form' ) . '">' . esc_html( $label ) . '</a>';
	$js    = "(function(){var btn=document.getElementById('wugweb-term-add-toggle');var box=document.getElementById('col-left');if(!btn||!box){return;}function setOpen(open){document.body.classList.toggle('wugweb-add-open',open);btn.setAttribute('aria-expanded',open?'true':'false');btn.textContent=open?btn.getAttribute('data-label-close'):btn.getAttribute('data-label-open');}btn.addEventListener('click',function(e){e.preventDefault();var open=!document.body.classList.contains('wugweb-add-open');setOpen(open);if(open){box.scrollIntoView({behavior:'smooth',block:'start'});}else{btn.blur();}});document.addEventListener('keydown',function(e){if(e.key==='Escape'&&document.body.classList.contains('wugweb-add-open')){setOpen(false);}});})();";
	printf(
		'<script>(function(){var h=document.querySelector(".wrap h1.wp-heading-inline")||document.querySelector(".wrap h1");if(h){h.insertAdjacentHTML("afterend",%s);}%s})();</script>',
		wp_json_encode( $btn ),
		$js
	);
} );
