<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'updated_post_meta', function ( $meta_id, $object_id, $meta_key, $meta_value ) {
	if ( 'wugweb_cs_cover_image' !== $meta_key || ! empty( $GLOBALS['wugweb_og_syncing'] ) ) { return; }
	if ( get_post_type( (int) $object_id ) !== 'case_study' ) { return; }
	$url = trim( (string) $meta_value );
	if ( $url === '' || preg_match( '/\.(mp4|webm|mov|m4v)(\?|#|$)/i', $url ) ) { return; }
	$GLOBALS['wugweb_og_syncing'] = true;
	if ( (string) get_post_meta( (int) $object_id, 'rank_math_facebook_image', true ) !== $url ) {
		update_post_meta( (int) $object_id, 'rank_math_facebook_image', $url );
	}
	if ( (string) get_post_meta( (int) $object_id, '_rankweb_og_image', true ) !== $url ) {
		update_post_meta( (int) $object_id, '_rankweb_og_image', $url );
	}
	$GLOBALS['wugweb_og_syncing'] = false;
}, 10, 4 );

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

	foreach ( array( 'post', 'page', 'case_study' ) as $pt ) {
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

add_action( 'init', function () {
	$registered = get_registered_meta_keys( 'post' );
	foreach ( array( 'post', 'page', 'case_study' ) as $pt ) {
		foreach ( array( 'rank_math_facebook_image', '_rankweb_og_image' ) as $key ) {
			$args = isset( $registered[ $key ] ) && is_array( $registered[ $key ] ) ? $registered[ $key ] : array();
			$args = array_merge( array( 'type' => 'string', 'single' => true, 'sanitize_callback' => 'esc_url_raw' ), $args );
			$args['show_in_rest'] = true;
			$args['auth_callback'] = function () { return current_user_can( 'edit_posts' ); };
			register_post_meta( $pt, $key, $args );
		}
	}
}, 999 );

add_action( 'enqueue_block_editor_assets', function () {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'post' !== $screen->base || ! in_array( $screen->post_type, array( 'post', 'page', 'case_study' ), true ) ) { return; }
	wp_enqueue_media();
	wp_register_script( 'wugweb-social-share-panel', '', array( 'wp-plugins', 'wp-editor', 'wp-edit-post', 'wp-element', 'wp-components', 'wp-data', 'wp-i18n' ), '1.0.0', true );
	wp_enqueue_script( 'wugweb-social-share-panel' );
	$js = <<<'JS'
(function () {
	var el = wp.element.createElement;
	var P = (wp.editor && wp.editor.PluginDocumentSettingPanel) || (wp.editPost && wp.editPost.PluginDocumentSettingPanel);
	if (!P || !wp.plugins || !wp.data) { return; }
	var useSelect = wp.data.useSelect;
	var useDispatch = wp.data.useDispatch;

	function renderPanel() {
		var meta = useSelect(function (s) { return s('core/editor').getEditedPostAttribute('meta'); }, []);
		var dispatch = useDispatch('core/editor');
		var og = (meta && (meta.rank_math_facebook_image || meta._rankweb_og_image)) || '';
		function setOg(v) {
			dispatch.editPost({ meta: { rank_math_facebook_image: v, _rankweb_og_image: v } });
		}
		function pickImage() {
			var frame = wp.media({ title: 'Select image', library: { type: 'image' }, multiple: false });
			frame.on('select', function () {
				var m = frame.state().get('selection').first().toJSON();
				if (m && m.url) { setOg(m.url); }
			});
			frame.open();
		}
		var children = [];
		if (og) {
			children.push(el('img', { key: 'preview', src: og, alt: '', style: { width: '100%', maxHeight: '140px', objectFit: 'cover', borderRadius: '4px', marginBottom: '8px' } }));
		}
		children.push(el(wp.components.TextControl, {
			key: 'url',
			label: 'Image URL',
			type: 'url',
			value: og,
			onChange: setOg
		}));
		children.push(el('div', { key: 'actions', style: { display: 'flex', gap: '8px', marginTop: '8px' } },
			el(wp.components.Button, { variant: 'secondary', onClick: pickImage }, og ? 'Replace image' : 'Select image'),
			og ? el(wp.components.Button, { variant: 'tertiary', isDestructive: true, onClick: function () { setOg(''); } }, 'Clear') : null
		));
		children.push(el('p', { key: 'hint', className: 'description', style: { fontSize: '12px' } }, 'Social share image (og:image). Leave blank on posts to use the media thumbnail automatically.'));
		return el(P, { name: 'wugweb-social-share-image', title: 'Featured image', initialOpen: true }, children);
	}

	wp.plugins.registerPlugin('wugweb-social-share-panel', { icon: 'format-image', render: renderPanel });
})();
JS;
	wp_add_inline_script( 'wugweb-social-share-panel', $js );
} );

foreach ( array( 'post', 'page', 'case_study' ) as $wugweb_label_pt ) {
	add_filter( "post_type_labels_{$wugweb_label_pt}", function ( $labels ) {
		$labels->featured_image = 'Thumbnail image';
		$labels->set_featured_image = 'Set thumbnail image';
		$labels->remove_featured_image = 'Remove thumbnail image';
		$labels->use_featured_image = 'Use as thumbnail image';
		return $labels;
	} );
}
