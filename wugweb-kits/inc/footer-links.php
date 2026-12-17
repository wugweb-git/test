<?php
/**
 * Footer links: drop any link to a page that is not published (owner, 11 Dec 2026:
 * Impact, Reviews and Subscription unpublished on wugweb.com). A page published
 * again gets its link back with no code change.
 */
if (!defined('ABSPATH')) { exit; }

add_filter('render_block', function ($html, $block) {
    if (($block['blockName'] ?? '') !== 'core/template-part' || ($block['attrs']['slug'] ?? '') !== 'footer') { return $html; }
    if (strpos($html, 'footer-links') === false) { return $html; }
    return preg_replace_callback('#<a href="(/[a-z0-9-]+/)">[^<]*</a>#', function ($m) {
        $page = get_page_by_path(trim($m[1], '/'), OBJECT, 'page');
        return ($page && $page->post_status !== 'publish') ? '' : $m[0];
    }, $html);
}, 10, 2);

/** True when $path is a published page, or not a page at all (home, archives). Used by the sitemap and about blocks. */
function wugweb_page_path_is_live($path) {
    $slug = trim((string) $path, '/');
    if ($slug === '') { return true; }
    $page = get_page_by_path($slug, OBJECT, 'page');
    return !$page || $page->post_status === 'publish';
}

/** False when Rank Math turns author archives off (they redirect to the home page), so bylines do not link there. */
function wugweb_author_archives_on() {
    $titles = get_option('rank-math-options-titles', array());
    return !(is_array($titles) && ($titles['disable_author_archives'] ?? 'off') === 'on');
}
