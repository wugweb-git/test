<?php
/**
 * Case study FAQ layout and JSON-LD bridge (owner, 28 Dec 2026 — layout ready now, content added later in RankWeb's FAQ box).
 * When a case study has approved FAQ rows (wugweb_faq_rows, reading RankWeb's rankweb_faq rows):
 * - renders them as the native core Accordion with the theme's wugweb-faq / Lines card styling (Stylebook-synced);
 * - emits ONE FAQPage JSON-LD node built from those exact rows;
 * - keeps RankWeb's custom HTML auto-append off on case studies so markup and schema never duplicate.
 * Case studies with 0 FAQ rows render no empty FAQ box and emit no FAQPage node.
 */
defined('ABSPATH') || exit;

// 1. RankWeb's custom HTML FAQ auto-append / schema off on single Portfolio items (our bridge below owns both).
add_filter('rankweb_faq_show_here', function ($show) {
    if (!is_admin() && is_singular('case_study')) return false;
    return $show;
}, 25);

// 2. Render the visible FAQ accordion after the case study body block when the item has FAQ rows and no FAQ block of its own.
add_filter('render_block', function ($html, $block) {
    if (($block['blockName'] ?? '') !== 'wugweb/case-study-post') return $html;
    $part = (string) ($block['attrs']['part'] ?? 'all');
    if (!in_array($part, array('body', 'all'), true)) return $html;
    if (is_admin() || wp_is_json_request() || !is_singular('case_study')) return $html;
    static $appended = false;
    if ($appended) return $html;
    $appended = true;
    $id = (int) get_queried_object_id();
    if (!$id || !function_exists('wugweb_faq_rows') || !function_exists('wugweb_faq_markup')) return $html;
    if (function_exists('wugweb_page_content_has_faq_block') && wugweb_page_content_has_faq_block($id)) return $html;
    $rows = wugweb_faq_rows($id);
    if (!$rows) return $html; // no FAQ content yet: layout stays clean, no empty section

    $h2Inner = function_exists('wugweb_cs_section_heading_inner') ? wugweb_cs_section_heading_inner('other', 'Frequently asked questions') : esc_html('Frequently asked questions');
    $section = '<section class="cs-faq-section" id="case-study-faq" aria-labelledby="cs-faq-title">'
        . '<div class="cs-faq-head"><h2 class="wp-block-heading" id="cs-faq-title">' . $h2Inner . '</h2></div>'
        . '<div class="wugweb-page-faq-accordion">' . do_blocks(wugweb_faq_markup()) . '</div>'
        . '</section>';
    return $html . $section;
}, 25, 2);

// 3. One FAQPage JSON-LD node from the exact rows rendered above; replaces any pre-existing FAQPage node on Portfolio items.
add_filter('rank_math/json_ld', function ($data, $jsonld = null) {
    if (is_admin() || !is_singular('case_study')) return $data;
    $id = (int) get_queried_object_id();
    if (!$id || !function_exists('wugweb_faq_rows')) return $data;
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
    $data['wugweb_cs_faq'] = array(
        '@type'      => 'FAQPage',
        '@id'        => untrailingslashit($url) . '#faq',
        'url'        => $url,
        'name'       => (string) ($ctx['head'] ?? 'Frequently asked questions'),
        'inLanguage' => 'en-GB',
        'isPartOf'   => array('@id' => untrailingslashit($url)),
        'mainEntity' => $main,
    );
    return $data;
}, 1000, 2);
