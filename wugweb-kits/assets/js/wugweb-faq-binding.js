/**
 * Editor side of the "wugweb/faq" binding (inc/faq-accordion.php): the FAQ accordion shows the page's own
 * RankWeb FAQ rows in the editor, the same text the page shows, instead of the source's label.
 * Rows are given by PHP as window.wugwebFaqRows ([{q, a}], approved rows only). Edit them in the page's FAQ box (RankWeb).
 */
( function () {
	if ( ! window.wp || ! wp.blocks || ! wp.blocks.registerBlockBindingsSource ) { return; }
	var rows = window.wugwebFaqRows || [];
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
} )();
