<?php
/**
 * FAQ = a variation of the core Accordion (WordPress block variations: initial attributes and inner blocks).
 *
 * Inner blocks: Accordion > Accordion Item > Accordion Heading (the question) + Accordion Panel (the answer).
 * Text comes from one place, the page's FAQ rows (wugweb_faq_rows()), through the block binding source "wugweb/faq":
 * the heading title and the panel paragraph are bound to row N. Items with no row print nothing, so one synced FAQ
 * pattern works on every page and each page shows its own questions. The FAQPage schema reads the same rows
 * (inc/seo-engine.php), so what readers see and the schema always match.
 * Look: Styles > Blocks > Accordion (core accordion styles; the Lines style is the default for FAQ).
 */
defined('ABSPATH') || exit;

/** Slots saved in the FAQ block (the synced pattern and the inserter variation). Not a limit: a page with more rows gets the extra items when it renders (no maximum, owner 18 Dec 2026). */
const WUGWEB_FAQ_MAX = 12;

/** The page's FAQ rows as array( array('q' => , 'a' => ), ... ): RankWeb FAQ rows on pages, the SCF FAQ field on posts and case studies. */
function wugweb_faq_rows($post_id) {
    static $cache = array();
    $post_id = (int) $post_id;
    if (!$post_id) return array();
    if (isset($cache[$post_id])) return $cache[$post_id];
    $rows = function_exists('wugweb_faq_rankweb_pairs') ? wugweb_faq_rankweb_pairs($post_id) : array();
    if (!$rows && function_exists('wugweb_faq_field_items')) {
        foreach (wugweb_faq_field_items($post_id) as $r) { $rows[] = array('q' => $r[0], 'a' => $r[1]); }
    }
    return $cache[$post_id] = array_values($rows); // every row: no maximum (owner, 18 Dec 2026)
}

/** Row N of the current post, or null. */
function wugweb_faq_row($index, $post_id = 0) {
    $rows = wugweb_faq_rows($post_id ? $post_id : get_the_ID());
    return $rows[(int) $index] ?? null;
}

/** True when a parsed block is the FAQ variation of the core Accordion. */
function wugweb_is_faq_accordion($block) {
    return ($block['blockName'] ?? '') === 'core/accordion' && preg_match('/(^|\s)wugweb-faq(\s|$)/', (string) ($block['attrs']['className'] ?? ''));
}

/** The FAQ binding on an accordion heading, or null. */
function wugweb_faq_binding($block) {
    $b = $block['attrs']['metadata']['bindings']['title'] ?? null;
    return (is_array($b) && ($b['source'] ?? '') === 'wugweb/faq') ? $b : null;
}

add_action('init', function () {
    if (!function_exists('register_block_bindings_source')) return;
    register_block_bindings_source('wugweb/faq', array(
        'label'              => 'FAQ row',
        'uses_context'       => array('postId'),
        'get_value_callback' => function ($args, $block) {
            $row = wugweb_faq_row((int) ($args['index'] ?? 0), (int) ($block->context['postId'] ?? 0));
            if (!$row) return null;
            return ($args['part'] ?? 'q') === 'a' ? esc_html($row['a']) : esc_html($row['q']);
        },
    ));
});

/* The accordion heading's title may be bound (core lists only some attributes). */
add_filter('block_bindings_supported_attributes', function ($attrs, $name) {
    if ($name === 'core/accordion-heading' && !in_array('title', (array) $attrs, true)) { $attrs[] = 'title'; }
    return $attrs;
}, 10, 2);

/* WordPress 7.1 swaps bound rich text only into plain tag selectors; the heading title sits in a classed span, so fill it here. */
add_filter('render_block_core/accordion-heading', function ($html, $block) {
    $bind = wugweb_faq_binding($block);
    if (!$bind) return $html;
    $row = wugweb_faq_row((int) ($bind['args']['index'] ?? 0));
    if (!$row) return $html;
    return preg_replace('#(<span class="wp-block-accordion-heading__toggle-title">).*?(</span>)#s', '$1' . esc_html($row['q']) . '$2', $html, 1);
}, 10, 2);

/* An item whose row does not exist on this page prints nothing. */
add_filter('render_block_core/accordion-item', function ($html, $block) {
    foreach ((array) ($block['innerBlocks'] ?? array()) as $ib) {
        if (($ib['blockName'] ?? '') !== 'core/accordion-heading') continue;
        $bind = wugweb_faq_binding($ib);
        if ($bind && !wugweb_faq_row((int) ($bind['args']['index'] ?? 0))) return '';
    }
    return $html;
}, 10, 2);

add_filter('render_block_core/accordion', function ($html, $block) {
    if (!wugweb_is_faq_accordion($block)) return $html;
    if (!is_admin() && is_singular() && function_exists('rankweb_faq_print_once')) { return rankweb_faq_print_once(); }
    return wugweb_faq_rows(get_the_ID()) ? $html : '';
}, 10, 2);

/** Inner blocks for one FAQ item bound to row $i. */
function wugweb_faq_item_template($i) {
    return array('core/accordion-item', array(), array(
        array('core/accordion-heading', array('title' => 'Question ' . ($i + 1), 'metadata' => array('bindings' => array('title' => array('source' => 'wugweb/faq', 'args' => array('index' => $i, 'part' => 'q')))))),
        array('core/accordion-panel', array(), array(
            array('core/paragraph', array('content' => 'Answer ' . ($i + 1), 'metadata' => array('bindings' => array('content' => array('source' => 'wugweb/faq', 'args' => array('index' => $i, 'part' => 'a')))))),
        )),
    ));
}

/* The FAQ variation in the inserter: Accordion, Lines style, h3 questions, 12 items to start; a page with more rows shows them all. */
add_filter('get_block_type_variations', function ($variations, $block_type) {
    if ($block_type->name !== 'core/accordion') return $variations;
    $items = array();
    for ($i = 0; $i < WUGWEB_FAQ_MAX; $i++) { $items[] = wugweb_faq_item_template($i); }
    $variations[] = array(
        'name'        => 'faq',
        'title'       => 'FAQ',
        'description' => 'Questions and answers from this page\'s FAQ rows. The FAQPage schema reads the same rows.',
        'icon'        => 'editor-help',
        'keywords'    => array('faq', 'questions', 'answers'),
        'scope'       => array('inserter', 'transform'),
        'attributes'  => array('className' => 'wugweb-faq is-style-lines', 'headingLevel' => 3),
        'innerBlocks' => $items,
        'isActive'    => array('className'),
    );
    return $variations;
}, 10, 2);

/** Block markup of the FAQ variation, for the synced pattern and for moving pages off the old FAQ List. */
/** Block markup of one FAQ item bound to row $i. */
function wugweb_faq_item_markup($i) {
        $n = $i + 1;
        $hb = wp_json_encode(array('title' => "Question $n", 'level' => 3, 'metadata' => array('bindings' => array('title' => array('source' => 'wugweb/faq', 'args' => array('index' => $i, 'part' => 'q'))))));
        $pb = wp_json_encode(array('metadata' => array('bindings' => array('content' => array('source' => 'wugweb/faq', 'args' => array('index' => $i, 'part' => 'a'))))));
        return '<!-- wp:accordion-item --><div class="wp-block-accordion-item">'
            . '<!-- wp:accordion-heading ' . $hb . ' --><h3 class="wp-block-accordion-heading"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title">Question ' . $n . '</span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3><!-- /wp:accordion-heading -->'
            . '<!-- wp:accordion-panel --><div role="region" class="wp-block-accordion-panel"><!-- wp:paragraph ' . $pb . ' --><p>Answer ' . $n . '</p><!-- /wp:paragraph --></div><!-- /wp:accordion-panel -->'
            . '</div><!-- /wp:accordion-item -->';
}

function wugweb_faq_markup() {
    $o = '<!-- wp:accordion {"headingLevel":3,"className":"wugweb-faq is-style-lines"} --><div role="group" class="wp-block-accordion wugweb-faq is-style-lines">';
    for ($i = 0; $i < WUGWEB_FAQ_MAX; $i++) { $o .= wugweb_faq_item_markup($i); }
    return $o . '</div><!-- /wp:accordion -->';
}

/* No maximum (owner, 18 Dec 2026): a page with more FAQ rows than the block has slots gets the extra items when it renders. */
add_filter('render_block_data', function ($parsed) {
    if (!wugweb_is_faq_accordion($parsed)) return $parsed;
    $have = count((array) ($parsed['innerBlocks'] ?? array()));
    $need = count(wugweb_faq_rows(get_the_ID()));
    if ($need <= $have || !is_array($parsed['innerContent'] ?? null)) return $parsed;
    $close = array_pop($parsed['innerContent']);
    for ($i = $have; $i < $need; $i++) {
        $b = parse_blocks(wugweb_faq_item_markup($i));
        if (empty($b[0]['blockName'])) break;
        $parsed['innerBlocks'][] = $b[0];
        $parsed['innerContent'][] = null;
    }
    $parsed['innerContent'][] = $close;
    return $parsed;
});

/* The editor shows the page's own FAQ rows in the FAQ accordion (assets/js/wugweb-faq-binding.js), not the source's label. */
add_action('enqueue_block_editor_assets', function () {
    $id = isset($_GET['post']) ? (int) $_GET['post'] : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read only
    $rows = $id ? wugweb_faq_rows($id) : array();
    $f = 'assets/js/wugweb-faq-binding.js';
    wp_enqueue_script('wugweb-faq-binding', get_theme_file_uri($f), array('wp-blocks', 'wp-element', 'wp-hooks', 'wp-compose', 'wp-data'), (string) filemtime(get_theme_file_path($f)), true);
    wp_add_inline_script('wugweb-faq-binding', 'window.wugwebFaqRows = ' . wp_json_encode(array_values(array_map(function ($r) { return array('q' => (string) $r['q'], 'a' => (string) $r['a']); }, $rows))) . ';', 'before');
});
