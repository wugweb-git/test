/* "Content" panel for the section blocks (blog, case studies, industries, client logos).
 * Sets the block's `query` attribute; inc/core/includes/section-query.php applies it at render. */
(function (wp, cfg) {
  if (!cfg) return;
  var el = wp.element.createElement, Fragment = wp.element.Fragment;
  var InspectorControls = wp.blockEditor.InspectorControls;
  var C = wp.components, PanelBody = C.PanelBody, SelectControl = C.SelectControl, FormTokenField = C.FormTokenField, RangeControl = C.RangeControl, Spinner = C.Spinner;
  var useSelect = wp.data.useSelect;

  function taxOptions(b) {
    var want = b.kind === 'posts' ? b.post_type : 'case_study';
    return cfg.taxonomies.filter(function (t) { return t.types.indexOf(want) !== -1 || t.value === b.taxonomy; });
  }

  function Terms(props) {
    var tax = props.taxonomy, ids = props.value || [];
    var terms = useSelect(function (select) {
      return select('core').getEntityRecords('taxonomy', tax, { per_page: -1, hide_empty: false, _fields: 'id,name', orderby: 'name', order: 'asc' });
    }, [tax]);
    if (!terms) return el(Spinner);
    var byId = {}, byName = {};
    terms.forEach(function (t) { var n = wp.htmlEntities ? wp.htmlEntities.decodeEntities(t.name) : t.name; byId[t.id] = n; byName[n] = t.id; });
    return el(FormTokenField, {
      label: 'Terms',
      value: ids.filter(function (id) { return byId[id]; }).map(function (id) { return byId[id]; }),
      suggestions: Object.keys(byName),
      maxSuggestions: 20,
      __experimentalExpandOnFocus: true,
      __next40pxDefaultSize: true,
      __nextHasNoMarginBottom: true,
      onChange: function (names) { props.onChange(names.map(function (n) { return byName[typeof n === 'string' ? n : n.value]; }).filter(Boolean)); }
    });
  }

  // Picked items: posts of the section's type, or its own terms (sectors, clients), in the order picked.
  function Items(props) {
    var b = props.block, ids = props.value || [];
    var recs = useSelect(function (select) {
      return b.kind === 'posts'
        ? select('core').getEntityRecords('postType', b.post_type, { per_page: 100, status: 'publish', _fields: 'id,title', orderby: 'date', order: 'desc' })
        : select('core').getEntityRecords('taxonomy', b.taxonomy, { per_page: -1, hide_empty: false, _fields: 'id,name', orderby: 'name', order: 'asc' });
    }, [b.kind, b.post_type, b.taxonomy]);
    if (!recs) return el(Spinner);
    var dec = function (s) { return wp.htmlEntities ? wp.htmlEntities.decodeEntities(s) : s; };
    var byId = {}, byName = {};
    recs.forEach(function (r) { var n = dec(b.kind === 'posts' ? ((r.title && r.title.rendered) || ('#' + r.id)) : r.name); byId[r.id] = n; byName[n] = r.id; });
    return el(FormTokenField, {
      label: b.kind === 'posts' ? 'Items, in order' : 'Items',
      value: ids.filter(function (id) { return byId[id]; }).map(function (id) { return byId[id]; }),
      suggestions: Object.keys(byName), maxSuggestions: 30, __experimentalExpandOnFocus: true,
      __next40pxDefaultSize: true, __nextHasNoMarginBottom: true,
      onChange: function (names) { props.onChange(names.map(function (n) { return byName[typeof n === 'string' ? n : n.value]; }).filter(Boolean)); }
    });
  }

  function Panel(props) {
    // Shows what is ticked; when nothing matches, the section shows all.
    var b = cfg.blocks[props.name], a = props.attributes, q = Object.assign({}, a.query || {});
    function put(patch) { props.setAttributes({ query: Object.assign({}, q, patch) }); }
    var source = q.source || '', opts = taxOptions(b);
    var tax = q.taxonomy || (b.kind === 'terms' ? b.taxonomy : (opts[0] && opts[0].value)) || '';
    var taxObj = opts.filter(function (t) { return t.value === tax; })[0];
    var what = b.kind === 'posts' ? (b.post_type === 'post' ? 'posts' : 'case studies') : (b.taxonomy === 'sector' ? 'sectors' : 'clients');
    var help = source === 'page'
      ? 'Shows ' + what + ' that share the ' + (taxObj ? taxObj.label.toLowerCase() : 'terms') + ' ticked on the page this section is shown on. Nothing ticked: shows all.'
      : source === 'terms' ? 'Shows ' + what + ' for the terms picked below.' : source === 'items' ? 'Shows exactly the ' + what + ' picked below' + (b.kind === 'posts' ? ', in that order.' : '.') : 'Shows all, with no filter.';
    if (b.kind === 'terms' && (source === 'terms' || source === 'page') && tax !== b.taxonomy) help += ' Taken from the case studies with those terms.';

    return el(PanelBody, { title: 'Content', initialOpen: true },
      el(SelectControl, {
        label: 'Show', value: source, __next40pxDefaultSize: true, __nextHasNoMarginBottom: true, help: help,
        options: [{ label: 'All (no filter)', value: '' }, { label: 'Picked terms', value: 'terms' }, { label: 'This page\'s terms', value: 'page' }, { label: 'Picked items', value: 'items' }],
        onChange: function (v) { put({ source: v, taxonomy: tax }); }
      }),
      source === 'items' ? el(Items, { block: b, value: q.items, onChange: function (v) { put({ items: v }); } }) : null,
      source && source !== 'items' ? el(SelectControl, {
        label: 'Filter by', value: tax, __next40pxDefaultSize: true, __nextHasNoMarginBottom: true,
        options: opts.map(function (t) { return { label: t.label, value: t.value }; }),
        onChange: function (v) { put({ taxonomy: v, terms: [] }); }
      }) : null,
      source === 'terms' && taxObj ? el(Terms, { taxonomy: taxObj.value, value: q.terms, onChange: function (v) { put({ terms: v, taxonomy: tax }); } }) : null,
      b.kind === 'posts' && source !== 'items' ? el(RangeControl, {
        label: 'Number of items', min: 1, max: 24, value: q.count || a.count || b.defaultCount, __next40pxDefaultSize: true, __nextHasNoMarginBottom: true,
        onChange: function (v) { put({ count: v || 0 }); }
      }) : null,
      b.kind === 'posts' && source && source !== 'items' ? el(SelectControl, {
        label: 'Order', value: q.order || 'date', __next40pxDefaultSize: true, __nextHasNoMarginBottom: true,
        options: [{ label: 'Newest first', value: 'date' }, { label: 'Title A to Z', value: 'title' }, { label: 'Random', value: 'rand' }],
        onChange: function (v) { put({ order: v }); }
      }) : null
    );
  }

  wp.hooks.addFilter('editor.BlockEdit', 'wugweb/query-panel', function (BlockEdit) {
    return function (props) {
      if (!props.isSelected || !cfg.blocks[props.name]) return el(BlockEdit, props);
      return el(Fragment, null, el(BlockEdit, props), el(InspectorControls, null, el(Panel, props)));
    };
  });
})(window.wp, window.wugwebQueryPanel);
