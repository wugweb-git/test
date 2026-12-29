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
    if (function_exists('wugweb_icon_svg')) {
        $html = preg_replace('#(<span class="wp-block-accordion-heading__toggle-icon"[^>]*>).*?(</span>)#s', '$1' . wugweb_icon_svg('plus', 16) . '$2', $html, 1);
    }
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
    if (!wugweb_faq_rows(get_the_ID())) return '';
    $processor = new WP_HTML_Tag_Processor($html);
    if ($processor->next_tag(array('class_name' => 'wp-block-accordion'))) {
        $processor->set_attribute('data-wp-context', '{ "autoclose": true, "accordionItems": [] }');
        $html = $processor->get_updated_html();
    }
    if (!is_admin() && !wp_is_json_request()) {
        $file = 'assets/js/faq-accordion.js';
        wp_enqueue_script('wugweb-faq-accordion', get_theme_file_uri($file), array(), (string) filemtime(get_theme_file_path($file)), true);
    }
    return $html;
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
        'attributes'  => array('className' => 'wugweb-faq is-style-lines', 'headingLevel' => 3, 'autoclose' => true),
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
            . '<!-- wp:accordion-heading ' . $hb . ' --><h3 class="wp-block-accordion-heading"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title">Question ' . $n . '</span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">' . (function_exists('wugweb_icon_svg') ? wugweb_icon_svg('plus', 16) : '+') . '</span></button></h3><!-- /wp:accordion-heading -->'
            . '<!-- wp:accordion-panel --><div role="region" class="wp-block-accordion-panel"><!-- wp:paragraph ' . $pb . ' --><p>Answer ' . $n . '</p><!-- /wp:paragraph --></div><!-- /wp:accordion-panel -->'
            . '</div><!-- /wp:accordion-item -->';
}

function wugweb_faq_markup() {
    $o = '<!-- wp:accordion {"headingLevel":3,"autoclose":true,"className":"wugweb-faq is-style-lines"} --><div role="group" class="wp-block-accordion wugweb-faq is-style-lines">';
    for ($i = 0; $i < WUGWEB_FAQ_MAX; $i++) { $o .= wugweb_faq_item_markup($i); }
    return $o . '</div><!-- /wp:accordion -->';
}

/* No maximum (owner, 18 Dec 2026): a page with more FAQ rows than the block has slots gets the extra items when it renders. */
add_filter('render_block_data', function ($parsed) {
    if (!wugweb_is_faq_accordion($parsed)) return $parsed;
    $parsed['attrs']['autoclose'] = true;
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


/* -------------------------------------------------------------------------
 * Unified FAQ bridge (owner, 28 Dec 2026; extended to ALL public single content 29 Dec 2026):
 * every FAQ on Pages, Posts and Portfolio (and any viewable singular content) renders as the native
 * core Accordion block (wugweb-faq, Lines style) so Stylebook's Styles > Blocks > Accordion settings
 * apply everywhere. RankWeb's custom HTML FAQ auto-append and auto-schema are switched off on single
 * content; the FAQPage JSON-LD is built once from the exact wugweb_faq_rows() items the accordion shows.
 * ------------------------------------------------------------------------- */
function wugweb_faq_singular_context_ok() {
    if (is_admin() || wp_is_json_request() || !is_singular() || is_attachment()) return false;
    $id = (int) get_queried_object_id();
    return $id && is_post_type_viewable(get_post_type($id));
}

function wugweb_page_content_has_faq_block($post_id) {
    static $cache = array();
    $post_id = (int) $post_id;
    if (isset($cache[$post_id])) return $cache[$post_id];
    $content = (string) get_post_field('post_content', $post_id);
    $found = false;
    $walk = function ($blocks) use (&$walk, &$found) {
        foreach ($blocks as $b) {
            $name = $b['blockName'] ?? '';
            if ($name === 'wugweb/faq-list' || ($name === 'core/accordion' && function_exists('wugweb_is_faq_accordion') && wugweb_is_faq_accordion($b))) { $found = true; return; }
            if ($name === 'core/block' && !empty($b['attrs']['ref'])) {
                $sub = get_post((int) $b['attrs']['ref']);
                if ($sub && $sub->post_type === 'wp_block') $walk(parse_blocks((string) $sub->post_content));
            }
            if (!empty($b['innerBlocks'])) $walk($b['innerBlocks']);
            if ($found) return;
        }
    };
    $walk(parse_blocks($content));
    $cache[$post_id] = $found;
    return $found;
}

// 1. RankWeb's custom HTML FAQ auto-append and its own FAQ schema off on every single content view (our bridge owns both).
add_filter('rankweb_faq_show_here', function ($show) {
    if (wugweb_faq_singular_context_ok()) return false;
    return $show;
}, 20);

/** Shared native H2 + core Accordion markup for the auto-appended FAQ section. */
function wugweb_faq_auto_section_html($id, $is_case_study = false) {
    $h2 = $is_case_study
        ? do_blocks('<!-- wp:heading {"level":2,"anchor":"cs-faq-title"} --><h2 class="wp-block-heading" id="cs-faq-title">Frequently asked questions</h2><!-- /wp:heading -->')
        : do_blocks('<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Frequently asked questions</h2><!-- /wp:heading -->');
    if ($is_case_study) {
        return '<section class="cs-shell wugweb-page-faq-accordion" id="case-study-faq" aria-labelledby="cs-faq-title">' . $h2 . do_blocks(wugweb_faq_markup()) . '</section>';
    }
    return '<div class="wugweb-page-faq-accordion">' . $h2 . do_blocks(wugweb_faq_markup()) . '</div>';
}

// 2. Append the FAQ after the main body block of whatever template the content type uses (never twice per item).
add_filter('render_block', function ($html, $block, $instance = null) {
    $name = $block['blockName'] ?? '';
    $part_ok = true;
    if ($name === 'wugweb/article-post' || $name === 'wugweb/case-study-post') {
        $part = (string) ($block['attrs']['part'] ?? 'all');
        $part_ok = in_array($part, array('body', 'all'), true);
    } elseif ($name !== 'core/post-content') {
        return $html;
    }
    if (!$part_ok || !wugweb_faq_singular_context_ok()) return $html;
    $id = (int) get_queried_object_id();
    if ($instance instanceof WP_Block && isset($instance->context['postId']) && $name === 'core/post-content' && (int) $instance->context['postId'] !== $id) return $html;
    static $appended = array();
    if (isset($appended[$id])) return $html;
    $appended[$id] = true;
    if (!function_exists('wugweb_faq_markup') || !function_exists('wugweb_faq_rows')) return $html;
    if (wugweb_page_content_has_faq_block($id)) return $html; // its own FAQ block renders the accordion where placed
    if (!wugweb_faq_rows($id)) return $html;
    return $html . wugweb_faq_auto_section_html($id, $name === 'wugweb/case-study-post');
}, 20, 3);

// 3. One FAQPage JSON-LD node per single item, built from the exact rows the visible accordion shows.
add_filter('rank_math/json_ld', function ($data, $jsonld = null) {
    if (!wugweb_faq_singular_context_ok() || !function_exists('wugweb_faq_rows')) return $data;
    $id = (int) get_queried_object_id();
    $rows = wugweb_faq_rows($id);
    if (!$rows) return $data;
    if (!is_array($data)) $data = (array) $data;
    foreach ($data as $k => $node) {
        if (is_array($node) && ($node['@type'] ?? '') === 'FAQPage') unset($data[$k]);
    }
    if (isset($data['@graph']) && is_array($data['@graph'])) {
        $data['@graph'] = array_values(array_filter($data['@graph'], function ($n) { return !is_array($n) || ($n['@type'] ?? '') !== 'FAQPage'; }));
    }
    $ctx = function_exists('rankweb_faq_context') ? rankweb_faq_context(get_post($id)) : null;
    $url = (string) ($ctx['url'] ?? get_permalink($id));
    $main = array();
    foreach ($rows as $r) {
        $main[] = array('@type' => 'Question', 'name' => (string) $r['q'], 'acceptedAnswer' => array('@type' => 'Answer', 'text' => (string) $r['a']));
    }
    $data['wugweb_core_faq'] = array(
        '@type'       => 'FAQPage',
        '@id'         => untrailingslashit($url) . '#faq',
        'url'         => $url,
        'name'        => (string) ($ctx['head'] ?? 'Frequently asked questions'),
        'inLanguage'  => 'en-GB',
        'isPartOf'    => array('@id' => untrailingslashit($url)),
        'mainEntity'  => $main,
    );
    return $data;
}, 1000, 2);
