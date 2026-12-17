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
 * Full-width term lists (owner, 18 Dec): the table takes the whole screen, like the post lists,
 * and the add form opens from an "Add new" button beside the page title. SCF has no setting for
 * this layout; it is WordPress core's, so it is set here, for the same taxonomies as above.
 */
function wugweb_term_list_is_ours() {
	$s = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	return $s && $s->base === 'edit-tags' && in_array( $s->taxonomy, wugweb_term_columns_taxonomies(), true ) ? $s : null;
}
add_action( 'admin_head-edit-tags.php', function () {
	if ( ! wugweb_term_list_is_ours() ) { return; }
	echo '<style>#col-container{display:block}#col-left,#col-right{float:none;width:100%}#col-left{display:none}#col-left.is-open{display:block}#col-left .col-wrap{max-width:760px;margin:12px 0 20px;padding:4px 20px 12px;background:#fff;border:1px solid #c3c4c7}</style>';
} );
add_action( 'admin_footer-edit-tags.php', function () {
	$s = wugweb_term_list_is_ours();
	if ( ! $s ) { return; }
	$tax   = get_taxonomy( $s->taxonomy );
	$label = $tax && ! empty( $tax->labels->add_new_item ) ? $tax->labels->add_new_item : __( 'Add new' );
	?>
	<script>
	(function () {
		var h = document.querySelector('.wrap h1.wp-heading-inline') || document.querySelector('.wrap h1');
		var left = document.getElementById('col-left');
		if (!h || !left) { return; }
		var a = document.createElement('a');
		a.href = '#col-left'; a.className = 'page-title-action'; a.textContent = <?php echo wp_json_encode( $label ); ?>;
		a.addEventListener('click', function (e) {
			e.preventDefault();
			left.classList.toggle('is-open');
			if (left.classList.contains('is-open')) { var n = document.getElementById('tag-name'); if (n) { n.focus(); } }
		});
		h.insertAdjacentElement('afterend', a);
		var right = document.getElementById('col-right');
		if (right && left.parentNode) { left.parentNode.insertBefore(left, right); }
	})();
	</script>
	<?php
} );
