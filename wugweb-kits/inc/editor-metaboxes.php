<?php
/**
 * Editor layout: boxes that plugins place below the block editor are moved to the sidebar (the "side" context).
 * One list, filterable. Stored data is untouched; only where the box shows changes.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'add_meta_boxes', function ( $post_type ) {
	global $wp_meta_boxes;
	$to_side = apply_filters( 'wugweb_sidebar_metaboxes', array(
		'rankweb-faq',          // RankWeb FAQ
		'rankweb-gallery',      // RankWeb "Structured data (Google)"
		'rankweb_reprint_meta', // RankWeb "Reprint & Canonical Attribution"
	) );
	if ( empty( $wp_meta_boxes[ $post_type ] ) ) {
		return;
	}
	foreach ( $to_side as $id ) {
		foreach ( array( 'normal', 'advanced' ) as $context ) {
			foreach ( array( 'high', 'core', 'default', 'low' ) as $priority ) {
				if ( isset( $wp_meta_boxes[ $post_type ][ $context ][ $priority ][ $id ] ) && is_array( $wp_meta_boxes[ $post_type ][ $context ][ $priority ][ $id ] ) ) {
					$box = $wp_meta_boxes[ $post_type ][ $context ][ $priority ][ $id ];
					unset( $wp_meta_boxes[ $post_type ][ $context ][ $priority ][ $id ] );
					$wp_meta_boxes[ $post_type ]['side']['low'][ $id ] = $box;
				}
			}
		}
	}
}, 100 );

/** RankWeb's SEO sidebar covers post, page and press by default; case studies get it too. */
add_filter( 'rankweb_sidebar_post_types', function ( $types ) {
	return array_values( array_unique( array_merge( (array) $types, array( 'case_study' ) ) ) );
} );

/* Live image preview under the SCF `wugweb_icon_path` text input on client/tool/platform term edit screens.
   The list-table thumbnail itself is rendered by term-columns.php (wugweb_term_columns_value), so no duplicate column here. */
add_action( 'admin_footer', function () {
	global $taxnow;
	if ( ! in_array( $taxnow, array( 'client', 'tool', 'platform' ), true ) ) { return; }
	$field_keys = array(
		'client'   => 'field_wugweb_client_wugweb_icon_path',
		'tool'     => 'field_wugweb_tool_wugweb_icon_path',
		'platform' => 'field_wugweb_platform_wugweb_icon_path',
	);
	$field_key = $field_keys[ $taxnow ];
	$base = rtrim( (string) apply_filters( 'wugweb_r2_base_url', defined( 'WUGWEB_R2_BASE_URL' ) ? WUGWEB_R2_BASE_URL : 'https://cdn.wugweb.com' ), '/' );
	?>
	<script>
	(function () {
		var name = <?php echo wp_json_encode( 'acf[' . $field_key . ']' ); ?>;
		var base = <?php echo wp_json_encode( $base ); ?>;
		function resolve(v) {
			v = (v || '').trim();
			if (!v) return '';
			return /^https?:\/\//i.test(v) ? v : base + '/' + v.replace(/^\/+/, '');
		}
		function attach() {
			var input = document.querySelector('input[name="' + name + '"]');
			if (!input || input.dataset.wugwebPreview) return;
			input.dataset.wugwebPreview = '1';
			var wrap = document.createElement('div');
			wrap.style.marginTop = '10px';
			var img = document.createElement('img');
			img.alt = '';
			img.style.cssText = 'max-width:220px;max-height:64px;width:auto;height:auto;display:block;background:#fff;padding:8px;border:1px solid #c3c4d7;border-radius:6px';
			wrap.appendChild(img);
			input.parentNode.insertAdjacentElement('afterend', wrap);
			function update() {
				var url = resolve(input.value);
				if (!url) { wrap.style.display = 'none'; return; }
				wrap.style.display = 'block';
				img.style.display = 'block';
				if (img.getAttribute('src') !== url) img.setAttribute('src', url);
			}
			img.addEventListener('error', function () { img.style.display = 'none'; });
			input.addEventListener('input', update);
			input.addEventListener('change', update);
			update();
		}
		attach();
		document.addEventListener('DOMContentLoaded', attach);
		setTimeout(attach, 1200);
	})();
	</script>
	<?php
} );
