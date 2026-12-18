<?php
/**
 * Footer links: drop any link to a page that is not published (owner, 11 Dec 2026:
 * Impact, Reviews and Subscription unpublished on wugweb.com). A page published
 * again gets its link back with no code change.
 */
if (!defined('ABSPATH')) { exit; }

add_filter('render_block', function ($html, $block) {
    if (($block['blockName'] ?? '') === 'core/template-part' && ($block['attrs']['slug'] ?? '') === 'header') {
        // Header copyright line follows the current year too (header as core blocks, owner, 18 Dec 2026).
        return preg_replace('#(<p class="[^"]*menu-copyright[^"]*">.*?to )\d{4}#s', '${1}' . gmdate('Y'), $html);
    }
    if (($block['blockName'] ?? '') !== 'core/template-part' || ($block['attrs']['slug'] ?? '') !== 'footer') { return $html; }
    if (strpos($html, 'footer-links') === false) { return $html; }
    $hide = function ($m) {
        $page = get_page_by_path(trim($m[1], '/'), OBJECT, 'page');
        return ($page && $page->post_status !== 'publish') ? '' : $m[0];
    };
    // Footer links are a core Navigation block (17 Dec 2026): drop the whole list item of an unpublished page.
    $html = preg_replace_callback('#<li[^>]*>\s*<a[^>]*href="(/[a-z0-9-]+/)"[^>]*>.*?</a>\s*</li>#s', $hide, $html);
    $html = preg_replace_callback('#<a href="(/[a-z0-9-]+/)">[^<]*</a>#', $hide, $html);
    // Copyright year in the footer paragraph follows the current year (was an inline script before the footer moved to core blocks).
    return preg_replace('#(<p class="[^"]*footer-copy[^"]*">.*?to )\d{4}#s', '${1}' . gmdate('Y'), $html);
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
