/**
 * Editor side of the "wugweb/faq" binding (inc/faq-accordion.php). The FAQ accordion in the editor shows exactly what
 * the page shows: the page's own approved RankWeb rows (window.wugwebFaqRows, [{q, a}], from PHP), every one of them.
 * - Each bound item shows its row's question and answer (read only; edit them in the page's FAQ box, RankWeb).
 * - A slot with no row is hidden, as it is on the page.
 * - Rows beyond the block's saved slots are shown after them as a preview (the page adds them when it renders), so the
 *   saved block is never changed by opening the editor.
 */
( function () {
	if ( ! window.wp || ! wp.blocks || ! wp.blocks.registerBlockBindingsSource ) { return; }
	var rows = window.wugwebFaqRows || [];
	var el = wp.element.createElement;

	wp.blocks.registerBlockBindingsSource( {
		name: 'wugweb/faq',
		getValues: function ( o ) {
			var out = {};
			Object.keys( o.bindings || {} ).forEach( function ( attr ) {
				var a = ( o.bindings[ attr ] && o.bindings[ attr ].args ) || {};
				var r = rows[ parseInt( a.index, 10 ) || 0 ];
				out[ attr ] = r ? ( a.part === 'a' ? r.a : r.q ) : '';
			} );
			return out;
		},
		canUserEditValue: function () { return false; },
	} );

	if ( ! wp.hooks || ! wp.compose || ! wp.data ) { return; }

	function isFaq( attrs ) { return /(^|\s)wugweb-faq(\s|$)/.test( ( attrs && attrs.className ) || '' ); }
	function slotIndex( item ) {
		var h = ( item.innerBlocks || [] ).filter( function ( b ) { return b.name === 'core/accordion-heading'; } )[ 0 ];
		var bind = h && h.attributes.metadata && h.attributes.metadata.bindings && h.attributes.metadata.bindings.title;
		return bind && bind.source === 'wugweb/faq' ? parseInt( ( bind.args || {} ).index, 10 ) || 0 : -1;
	}

	// A slot with no row: hidden, as on the page.
	wp.hooks.addFilter( 'editor.BlockListBlock', 'wugweb/faq-empty-slots', wp.compose.createHigherOrderComponent( function ( BlockListBlock ) {
		return function ( props ) {
			if ( props.name !== 'core/accordion-item' ) { return el( BlockListBlock, props ); }
			var item = wp.data.select( 'core/block-editor' ).getBlock( props.clientId );
			var i = item ? slotIndex( item ) : -1;
			if ( i < 0 || i < rows.length ) { return el( BlockListBlock, props ); }
			return el( BlockListBlock, Object.assign( {}, props, { wrapperProps: Object.assign( {}, props.wrapperProps, { style: Object.assign( {}, ( props.wrapperProps || {} ).style, { display: 'none' } ) } ) } ) );
		};
	}, 'withWugwebFaqEmptySlots' ) );

	// Rows beyond the saved slots: shown after them.
	wp.hooks.addFilter( 'editor.BlockEdit', 'wugweb/faq-extra-rows', wp.compose.createHigherOrderComponent( function ( BlockEdit ) {
		return function ( props ) {
			if ( props.name !== 'core/accordion' || ! isFaq( props.attributes ) ) { return el( BlockEdit, props ); }
			var slots = wp.data.select( 'core/block-editor' ).getBlockCount( props.clientId );
			var extra = rows.slice( slots );
			if ( ! extra.length ) { return el( BlockEdit, props ); }
			var level = 'h' + ( props.attributes.headingLevel || 3 );
			return el( wp.element.Fragment, null,
				el( BlockEdit, props ),
				el( 'div', { className: 'wp-block-accordion wugweb-faq is-style-lines wugweb-faq-extra', title: 'More questions from this page’s FAQ box' },
					extra.map( function ( r, k ) {
						return el( 'div', { key: k, className: 'wp-block-accordion-item' },
							el( level, { className: 'wp-block-accordion-heading' },
								el( 'button', { type: 'button', className: 'wp-block-accordion-heading__toggle', tabIndex: -1 },
									el( 'span', { className: 'wp-block-accordion-heading__toggle-title' }, r.q ),
									el( 'span', { className: 'wp-block-accordion-heading__toggle-icon', 'aria-hidden': 'true' }, '+' ) ) ) );
					} ) ) );
		};
	}, 'withWugwebFaqExtraRows' ) );
} )();
