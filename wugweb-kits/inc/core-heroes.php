<?php
/**
 * Heroes built from core blocks (owner, 17 Dec 2026: the blog post, case study and page heroes are core blocks, same look).
 * - Block bindings source "wugweb/hero": the values a hero shows that core blocks cannot read on their own
 *   (excerpt, case study client, title, subtitle, tags, facts, cover, the "Get summary on" links).
 * - Render rules, by class on a core block:
 *   "hide-if-empty"          drops the block when it renders no text and no media.
 *   "has-post-accent"        sets --accent from the post's service colour; "reading-progress-bar" sets --bar-accent and aria-hidden.
 *   "is-labelledby-heading"  labels the section or article by the first heading with an id inside it.
 *   "article-crumbs"         on core/breadcrumbs: "‹ Blog" then the post's first category, as before.
 *   "post-cover"             on core/post-featured-image: alt is the post title, loaded eagerly (it is the first screen).
 *   "is-r2-image"            on core/image: the image is printed by the case study image helper (sizes from R2, eager).
 */
if (!defined('ABSPATH')) { exit; }

// The case study resolver needs these two (same code as case-study-post/render.php, which skips its copy when these exist).
if (!function_exists('wugweb_cs_alt_split')) {
  function wugweb_cs_alt_split($alt, $src) { $p = strpos($alt, ' | '); if ($p === false) { return $alt; } $d = trim(substr($alt, $p + 3)); if ($d !== '' && (string) $src !== '') { $GLOBALS['wugweb_cs_alt_desc'][(string) $src] = $d; } return trim(substr($alt, 0, $p)); }
  function wugweb_cs_alt($src, $fallback) { $d = $GLOBALS['wugweb_cs_alt_desc'][(string) $src] ?? ''; return ($d !== '' && (string) $fallback !== '') ? $d : $fallback; }
}

/** Case study hero data, as the bento hero read it. */
function wugweb_hero_cs_data($id) {
    static $cache = array();
    $id = (int) $id;
    if (isset($cache[$id])) { return $cache[$id]; }
    $hero = null;
    $dir = get_theme_file_path('inc/core/blocks/page-parts/case-study-post');
    if ($id && get_post_type($id) === 'case_study' && is_readable($dir . '/layout-v2-resolver.php')) {
        require_once $dir . '/layout-v2-resolver.php';
        require_once $dir . '/layout-v2-components.php';
        foreach (wugweb_cl2_resolve(wugweb_cl2_collect($id)) as $hb) { if ($hb['type'] === 'hero') { $hero = $hb; break; } }
        if ($hero) {
            $b_tags = wp_get_post_terms($id, 'post_tag', array('fields' => 'names'));
            if (!is_wp_error($b_tags) && $b_tags) { $hero['tags'] = array_map('html_entity_decode', $b_tags); }
            $b_cat = trim((string) get_post_meta($id, 'wugweb_cs_categories', true));
            $b_has = false; foreach ((array) $hero['meta'] as $r) { if (strcasecmp($r[0], 'Category') === 0) { $b_has = true; break; } }
            if ($b_cat !== '' && !$b_has) { array_unshift($hero['meta'], array('Category', $b_cat)); }
        }
    }
    return $cache[$id] = $hero;
}

function wugweb_hero_value($args, $id) {
    $key = sanitize_key($args['key'] ?? '');
    if ($key === 'archive_title' || $key === 'archive_lede') {
        // As the page hero block chose them: the term, archive or search name (no "Category:" prefix), the term description.
        $t = ''; $l = '';
        if (is_search()) { $t = sprintf(__('Search results for “%s”', 'wugweb-kits'), get_search_query()); }
        elseif (is_category() || is_tag() || is_tax()) { $t = single_term_title('', false); $l = trim(wp_strip_all_tags(term_description())); }
        elseif (is_post_type_archive()) { $t = post_type_archive_title('', false); }
        elseif (is_author()) { $t = get_the_author_meta('display_name', (int) get_queried_object_id()); }
        elseif (is_archive() || is_home()) { $t = wp_strip_all_tags(get_the_archive_title()); }
        else { $t = get_the_title(get_queried_object_id()); }
        return esc_html($key === 'archive_title' ? (string) $t : $l);
    }
    if ($key === 'nf_path') {
        // 404: the address that was asked for.
        $path = is_404() && isset($_SERVER['REQUEST_URI']) ? (string) wp_parse_url(esc_url_raw(wp_unslash($_SERVER['REQUEST_URI'])), PHP_URL_PATH) : '';
        return $path !== '' ? 'Nothing lives at <code>' . esc_html($path) . '</code>.' : '';
    }
    if ($key === 'excerpt') { return esc_html(wp_strip_all_tags(get_the_excerpt($id))); }
    if ($key === 'ai_links') {
        if (!function_exists('wugweb_ai_summary_html')) { return ''; }
        // Same links as wugweb_ai_summary_html(); icons come from CSS (core text cannot carry an svg).
        $html = preg_replace('#<svg\b.*?</svg>#s', '', wugweb_ai_summary_html($id));
        $html = preg_replace('#^<div[^>]*>\s*<span class="ai-label">.*?</span>#s', '', $html);
        $html = preg_replace('#</div>\s*$#', '', $html);
        return preg_replace_callback('#<a class="ai-link ai-icon"([^>]*)title="([^"]*)">#', function ($m) {
            return '<a class="ai-link ai-icon ai-' . sanitize_html_class(strtolower($m[2])) . '"' . $m[1] . 'title="' . $m[2] . '">';
        }, $html);
    }
    $h = wugweb_hero_cs_data($id);
    if (!$h) { return ''; }
    $title = $h['title'] !== '' ? $h['title'] : get_the_title($id);
    switch ($key) {
        case 'client':    return esc_html($h['clientName']);
        case 'title':     return esc_html($title);
        case 'subtitle':  return $h['subtitle'] !== '' ? wugweb_cl2_inline($h['subtitle']) : '';
        case 'tags':      return implode('', array_map(function ($t) { return '<span>' . esc_html($t) . '</span>'; }, array_filter((array) $h['tags'], 'strlen')));
        case 'cover':     return (string) $h['cover'];
        case 'cover_alt': return (string) $h['coverAlt'];
        case 'fact':
        case 'fact_label':
            $label = (string) ($args['label'] ?? '');
            foreach ((array) $h['meta'] as $r) {
                if (strcasecmp($r[0], $label) === 0 && trim((string) $r[1]) !== '') { return $key === 'fact' ? wugweb_cl2_inline($r[1]) : esc_html($r[0]); }
            }
            return '';
    }
    return '';
}

add_action('init', function () {
    if (!function_exists('register_block_bindings_source')) { return; }
    register_block_bindings_source('wugweb/hero', array(
        'label' => 'Wugweb hero',
        'uses_context' => array('postId', 'postType'),
        'get_value_callback' => function ($args, $block) { return wugweb_hero_value($args, (int) ($block->context['postId'] ?? get_the_ID())); },
    ));
});

/** Breadcrumbs on a blog post: "‹ Blog" then the first category (as the article hero printed them). */
function wugweb_hero_post_crumbs($items) {
    $id = get_the_ID();
    $out = array(array('label' => '<span aria-hidden="true">&lsaquo;</span> Blog', 'url' => home_url('/blog/'), 'allow_html' => true));
    foreach ((array) get_the_category($id) as $c) {
        if (strtolower($c->name) !== 'uncategorized') { $out[] = array('label' => $c->name, 'url' => get_category_link($c)); return $out; }
    }
    $f = function_exists('wugweb_fields_post') ? wugweb_fields_post($id) : array();
    if (!empty($f['category'])) { $out[] = array('label' => (string) $f['category'], 'url' => ''); }
    return $out;
}
add_filter('render_block_data', function ($parsed) {
    if (($parsed['blockName'] ?? '') === 'core/breadcrumbs' && strpos(' ' . ($parsed['attrs']['className'] ?? '') . ' ', ' article-crumbs ') !== false) {
        add_filter('block_core_breadcrumbs_items', 'wugweb_hero_post_crumbs');
    }
    return $parsed;
});

add_filter('render_block', function ($html, $block) {
    $name = (string) ($block['blockName'] ?? '');
    if (strpos($name, 'core/') !== 0) { return $html; }
    $class = ' ' . (string) ($block['attrs']['className'] ?? '') . ' ';
    if ($name === 'core/breadcrumbs') { remove_filter('block_core_breadcrumbs_items', 'wugweb_hero_post_crumbs'); }
    if (trim($html) === '') { return $html; }
    // A page hero made of core blocks still uses the page hero block's stylesheet and script (they load only when that block renders).
    if ($name === 'core/group' && strpos($class, ' page-hero--') !== false && function_exists('generate_block_asset_handle')) {
        wp_enqueue_style(generate_block_asset_handle('wugweb/page-hero', 'style'));
        wp_enqueue_script(generate_block_asset_handle('wugweb/page-hero', 'viewScript'));
        // The page hero CSS was written for plain elements: drop the layout and core class names WordPress adds
        // (flow layout margins, the theme's h1.wp-block-heading width and the paragraph block styles) so it applies as before.
        $html = preg_replace_callback('#\sclass="([^"]*)"#', function ($m) {
            $c = preg_replace('#(^|\s)(is-layout-flow|wp-block-group-is-layout-flow|wp-block-heading|wp-block-paragraph)(?=\s|$)#', '', $m[1]);
            return ' class="' . trim(preg_replace('#\s+#', ' ', $c)) . '"';
        }, $html);
    }
    $has = function ($c) use ($class) { return strpos($class, ' ' . $c . ' ') !== false; };

    if ($has('hide-if-empty') && trim(html_entity_decode(wp_strip_all_tags($html))) === '' && !preg_match('#<(img|video|svg|iframe)\b#i', $html)) { return ''; }

    if ($has('is-r2-image') && $name === 'core/image' && function_exists('wugweb_cl2_img')) {
        if (!preg_match('#<img\b[^>]*>#', $html, $im)) { return ''; }
        $src = preg_match('#\ssrc="([^"]*)"#', $im[0], $s) ? html_entity_decode($s[1]) : '';
        $alt = preg_match('#\salt="([^"]*)"#', $im[0], $a) ? html_entity_decode($a[1]) : '';
        if ($src === '') { return ''; }
        $cls = trim(str_replace(array(' is-r2-image ', ' hide-if-empty '), ' ', $class));
        return wugweb_cl2_img($src, $alt, $cls, true);
    }

    if ($has('is-bare') && ($name === 'core/video' || $name === 'core/image')) {
        // The media element alone, without the figure (the hero frame positions it directly).
        if (!preg_match($name === 'core/video' ? '#<video\b.*?</video>#s' : '#<img\b[^>]*>#', $html, $m)) { return ''; }
        $p = new WP_HTML_Tag_Processor($m[0]);
        $p->next_tag();
        $keep = trim(str_replace(array(' is-bare ', ' is-decorative ', ' is-resized '), ' ', $class));
        if ($name === 'core/image') {
            $p->remove_attribute('style');
            foreach (array('width', 'height') as $d) { if (!empty($block['attrs'][$d])) { $p->set_attribute($d, (string) (int) $block['attrs'][$d]); } }
            $p->set_attribute('decoding', 'async');
            if ($keep !== '') { $p->set_attribute('class', $keep); }
        }
        if ($has('is-decorative')) { $p->set_attribute('aria-hidden', 'true'); }
        return $p->get_updated_html();
    }
    if ($has('is-aria-hidden')) {
        $p = new WP_HTML_Tag_Processor($html);
        if ($p->next_tag()) { $p->set_attribute('aria-hidden', 'true'); $html = $p->get_updated_html(); }
    }
    if ($has('is-nf-game') && $name === 'core/group') {
        // 404 game: the board needs real buttons with data hooks for view.js of the page hero block; the theme prints them.
        $cells = '';
        for ($i = 0; $i < 9; $i++) { $cells .= '<button type="button" class="cell" data-cell="' . $i . '" aria-label="' . esc_attr(sprintf('Row %d, column %d, empty', intdiv($i, 3) + 1, $i % 3 + 1)) . '"></button>'; }
        $game = '<p class="nf-status" role="status" aria-live="polite" data-nf-status>Your move. You are X.</p><div class="game" id="game" role="group" aria-label="Noughts and crosses, you are X">' . $cells . '</div><div class="nf-score" aria-label="Score"><span>You <b data-nf-score="x">0</b></span><span>Wugweb <b data-nf-score="o">0</b></span><span>Draws <b data-nf-score="d">0</b></span></div><button type="button" class="btn btn-ghost nf-again" data-nf-again>New game</button>';
        return '<div class="nf-game" data-nf-game>' . $game . '</div>';
    }
    if ($has('nf-search') && $name === 'core/search') {
        $p = new WP_HTML_Tag_Processor($html);
        if ($p->next_tag(array('tag_name' => 'button'))) { $p->add_class('btn'); $p->add_class('btn-ghost'); $html = $p->get_updated_html(); }
    }
    if ($has('is-appear-words')) {
        $p = new WP_HTML_Tag_Processor($html);
        if ($p->next_tag()) { $p->set_attribute('data-appear', 'words'); $html = $p->get_updated_html(); }
    }

    if ($has('has-post-accent') || $has('reading-progress-bar') || $has('is-labelledby-heading') || $has('post-cover')) {
        $p = new WP_HTML_Tag_Processor($html);
        if ($p->next_tag()) {
            $accent = '';
            if (($has('has-post-accent') || $has('reading-progress-bar')) && function_exists('wugweb_post_card_data')) {
                $card = wugweb_post_card_data(get_the_ID());
                $accent = (string) ($card['accent'] ?? '');
            }
            if ($accent !== '') {
                $var = $has('reading-progress-bar') ? '--bar-accent' : '--accent';
                $p->set_attribute('style', trim($var . ': ' . $accent . ';' . (string) $p->get_attribute('style')));
            }
            if ($has('reading-progress-bar')) { $p->set_attribute('aria-hidden', 'true'); }
            if ($has('is-labelledby-heading') && !$p->get_attribute('aria-label') && preg_match('#<h[1-6]\b[^>]*\sid="([^"]+)"#', $html, $hm)) {
                $p->set_attribute('aria-labelledby', html_entity_decode($hm[1]));
            }
            if ($has('post-cover') && $name === 'core/post-featured-image' && $p->next_tag('img')) {
                $p->set_attribute('alt', html_entity_decode(wp_strip_all_tags(get_the_title()), ENT_QUOTES));
                $p->set_attribute('loading', 'eager');
                $p->set_attribute('fetchpriority', 'high');
            }
            $html = $p->get_updated_html();
        }
    }
    return $html;
}, 9, 2);

/* Saved patterns may override a video's file and poster per page (the About and Services video band); core lists no video attributes. */
add_filter('block_bindings_supported_attributes', function ($attrs, $name) {
    if ($name === 'core/video') { foreach (array('src', 'poster') as $a) { if (!in_array($a, (array) $attrs, true)) { $attrs[] = $a; } } }
    return $attrs;
}, 10, 2);
