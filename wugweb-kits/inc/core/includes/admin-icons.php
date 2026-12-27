<?php
/**
 * Admin: live image preview for SCF icon/logo path fields on taxonomy term edit screens.
 * - Field inputs and saving belong to SCF (field `wugweb_icon_path` in each taxonomy's own group); this adds no inputs and no meta boxes.
 * - List-table thumbnail columns belong to term-columns.php (wugweb_term_columns_value), so no columns are added here either.
 * - Taxonomies and field keys are discovered from active SCF field groups with a `wugweb_icon_path` field on `taxonomy == ...`.
 */
if ( ! defined( 'ABSPATH' ) || ! is_admin() ) { return; }

if ( function_exists( 'wugweb_admin_icon_field_map' ) ) { return; }

if ( ! function_exists( 'wugweb_admin_icon_field_map' ) ) {
    function wugweb_admin_icon_field_map() {
    	static $map = null;
    	if ( $map !== null ) { return $map; }
    	$map = array();
    	if ( ! function_exists( 'acf_get_field_groups' ) || ! function_exists( 'acf_get_fields' ) ) { return $map; }
    	foreach ( acf_get_field_groups() as $group ) {
    		if ( empty( $group['active'] ) ) { continue; }
    		$taxes = array();
    		foreach ( (array) ( $group['location'] ?? array() ) as $rule_set ) {
    			foreach ( (array) $rule_set as $rule ) {
    				if ( ( $rule['param'] ?? '' ) === 'taxonomy' && ( $rule['operator'] ?? '' ) === '==' && taxonomy_exists( $rule['value'] ?? '' ) ) {
    					$taxes[] = $rule['value'];
    				}
    			}
    		}
    		if ( ! $taxes ) { continue; }
    		foreach ( (array) acf_get_fields( $group ) as $f ) {
    			if ( ( $f['name'] ?? '' ) !== 'wugweb_icon_path' || empty( $f['key'] ) ) { continue; }
    			foreach ( $taxes as $tax ) { $map[ $tax ] = $f['key']; }
    		}
    	}
    	return $map;
    }

    add_action( 'admin_footer', 'wugweb_admin_icon_preview_footer' );

    function wugweb_admin_icon_preview_footer() {
    	global $taxnow;
    	$map = wugweb_admin_icon_field_map();
    	if ( ! $taxnow || ! isset( $map[ $taxnow ] ) ) { return; }
    	$field_key = $map[ $taxnow ];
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
    }
}
