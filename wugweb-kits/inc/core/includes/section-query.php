<?php
/**
 * Section query: one "Content" setting shared by the section blocks, chosen per block wherever the section is placed.
 * Attribute `query` = { source, taxonomy, terms, count, order }.
 *   source ''      everything, no filter (what the section showed before)
 *          'terms' the terms picked in the panel
 *          'page'  the terms ticked on the page (or post, case study, archive) the section is shown on; the block default
 *          'items' the posts (or sectors, clients) picked one by one in the panel, in the order picked (`items`)
 * The panel is the only source of what a section shows (owner, 11 Dec 2026): no hidden lists, no CSS-hidden items.
 * Post sections (blog, case studies) filter their posts by those terms.
 * Term sections (industries = sectors, client logos = clients) show those terms directly when the taxonomy is their own,
 * or else the sectors or clients of the case studies that carry those terms.
 * Editor panel: assets/js/wugweb-query-panel.js.
 */
defined('ABSPATH') || exit;

function wugweb_sq_blocks() {
    return array(
        // page_tax: the taxonomy a new or untouched block follows by default ("This page's terms"; owner, 7 Dec 2026).
        'wugweb/recent-thoughts'   => array('kind' => 'posts', 'post_type' => 'post', 'page_tax' => 'services'),
        'wugweb/case-studies-grid' => array('kind' => 'posts', 'post_type' => 'case_study', 'page_tax' => 'services'),
        'wugweb/industries-served' => array('kind' => 'terms', 'taxonomy' => 'sector', 'page_tax' => 'sector'),
        'wugweb/clients-served'    => array('kind' => 'terms', 'taxonomy' => 'client', 'page_tax' => 'client'),
    );
}

add_filter('register_block_type_args', function ($args, $name) {
    $b = wugweb_sq_blocks()[$name] ?? null;
    if (!$b) return $args;
    $args['attributes'] = isset($args['attributes']) ? $args['attributes'] : array();
    // Default: follow the terms ticked on the page the section is shown on; nothing ticked, the section shows all.
    $args['attributes']['query'] = array('type' => 'object', 'default' => array('source' => 'page', 'taxonomy' => $b['page_tax']));
    return $args;
}, 10, 2);

/** The query attribute, cleaned. Returns null when the section uses its default content. */
function wugweb_sq_get($attributes) {
    $q = isset($attributes['query']) ? (array) $attributes['query'] : array();
    $source = in_array($q['source'] ?? '', array('terms', 'page', 'items'), true) ? $q['source'] : '';
    $tax = sanitize_key((string) ($q['taxonomy'] ?? ''));
    $count = max(0, min(24, (int) ($q['count'] ?? 0)));
    $order = in_array($q['order'] ?? '', array('date', 'title', 'rand'), true) ? $q['order'] : 'date';
    if ($source === 'items') {
        $items = array_values(array_unique(array_filter(array_map('intval', (array) ($q['items'] ?? array())))));
        return $items ? array('source' => 'items', 'taxonomy' => '', 'terms' => array(), 'items' => $items, 'count' => $count, 'order' => $order) : null;
    }
    if ($source === '' || !$tax || !taxonomy_exists($tax)) {
        return $count ? array('source' => '', 'taxonomy' => '', 'terms' => array(), 'count' => $count, 'order' => $order) : null;
    }
    return array('source' => $source, 'taxonomy' => $tax, 'terms' => array_values(array_filter(array_map('intval', (array) ($q['terms'] ?? array())))), 'count' => $count, 'order' => $order);
}

/** Term IDs the query points at: picked in the panel, or those of the page being shown. */
function wugweb_sq_term_ids($q) {
    if (!$q || !$q['taxonomy']) return array();
    if ($q['source'] === 'terms') return $q['terms'];
    // 'page': a term archive of that taxonomy is its own term; otherwise the terms ticked on the post or page.
    $obj = get_queried_object();
    if ($obj instanceof WP_Term && $obj->taxonomy === $q['taxonomy']) return array((int) $obj->term_id);
    return array_keys(wugweb_core_page_terms($q['taxonomy']));
}

/** Post IDs for a post section, or null when the section keeps its default query (also when the filter finds nothing). */
function wugweb_sq_post_ids($attributes, $post_type, $default_count) {
    $q = wugweb_sq_get($attributes);
    if (!$q || $q['source'] === '') return null;
    if ($q['source'] === 'items') { // picked one by one: published ones only, in the order picked
        $found = get_posts(array('post_type' => $post_type, 'post_status' => 'publish', 'fields' => 'ids', 'post__in' => $q['items'], 'orderby' => 'post__in', 'posts_per_page' => count($q['items']), 'ignore_sticky_posts' => true));
        return $found ? $found : null;
    }
    $ids = wugweb_sq_term_ids($q);
    if (!$ids) return null;
    $count = $q['count'] ?: $default_count;
    $args = array(
        'post_type' => $post_type, 'post_status' => 'publish', 'fields' => 'ids', 'ignore_sticky_posts' => true,
        'posts_per_page' => $count, 'orderby' => $q['order'], 'order' => $q['order'] === 'title' ? 'ASC' : 'DESC',
        'tax_query' => array(array('taxonomy' => $q['taxonomy'], 'field' => 'term_id', 'terms' => $ids)),
    );
    if (is_singular()) $args['post__not_in'] = array((int) get_queried_object_id());
    $found = get_posts($args);
    return $found ? $found : null; // nothing found: the section keeps its default content
}

/** Count for a section: the panel's count, else the block's own. */
function wugweb_sq_count($attributes, $fallback) {
    $q = wugweb_sq_get($attributes);
    return $q && $q['count'] ? $q['count'] : $fallback;
}

/**
 * Term IDs (as keys) for a term section, or null when the section keeps its default list (also when the filter finds nothing).
 * $target is the section's own taxonomy (sector or client).
 */
function wugweb_sq_section_terms($attributes, $target) {
    $q = wugweb_sq_get($attributes);
    if (!$q || $q['source'] === '') return null;
    if ($q['source'] === 'items') return array_fill_keys($q['items'], 1); // sectors or clients picked one by one
    $ids = wugweb_sq_term_ids($q);
    if (!$ids) return null;
    if ($q['taxonomy'] === $target) return array_fill_keys($ids, 1);
    $cases = get_posts(array(
        'post_type' => 'case_study', 'post_status' => 'publish', 'fields' => 'ids', 'numberposts' => -1,
        'tax_query' => array(array('taxonomy' => $q['taxonomy'], 'field' => 'term_id', 'terms' => $ids)),
    ));
    if (!$cases) return null;
    $out = array();
    foreach (wp_get_object_terms($cases, $target, array('fields' => 'ids')) as $tid) $out[(int) $tid] = 1;
    return $out ? $out : null;
}

/** Editor: the "Content" panel. */
add_action('enqueue_block_editor_assets', function () {
    $tax = array();
    foreach (get_taxonomies(array('public' => true, 'show_in_rest' => true), 'objects') as $t) {
        if ($t->name === 'post_format') continue;
        $tax[] = array('value' => $t->name, 'label' => $t->labels->singular_name, 'rest' => $t->rest_base ? $t->rest_base : $t->name, 'types' => array_values((array) $t->object_type));
    }
    $blocks = array();
    foreach (wugweb_sq_blocks() as $name => $b) {
        $pt = isset($b['post_type']) ? get_post_type_object($b['post_type']) : null;
        $b['rest'] = $pt ? ($pt->rest_base ? $pt->rest_base : $pt->name) : '';
        $blocks[$name] = $b + array('defaultCount' => array('wugweb/recent-thoughts' => 3, 'wugweb/case-studies-grid' => 6)[$name] ?? 0);
    }
    wp_enqueue_script('wugweb-query-panel', get_theme_file_uri('assets/js/wugweb-query-panel.js'), array('wp-hooks', 'wp-element', 'wp-components', 'wp-block-editor', 'wp-data', 'wp-core-data'), wp_get_theme()->get('Version'), true);
    wp_add_inline_script('wugweb-query-panel', 'window.wugwebQueryPanel=' . wp_json_encode(array('taxonomies' => $tax, 'blocks' => $blocks)) . ';', 'before');
});
