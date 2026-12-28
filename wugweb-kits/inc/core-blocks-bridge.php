<?php
/**
 * Core block bridge (owner, 17 Dec 2026): sections rebuilt from core blocks keep the theme's behaviour.
 * - Class "is-reveal" on a core block adds data-reveal; "is-scroll-rise" and "is-scroll-bento" add their data-scroll hooks.
 * - Class "hide-unpublished" on a core List drops items that link to an unpublished page; on any other block it drops the
 *   whole block when its first link points to an unpublished page (Impact, Reviews, Subscription unpublished on production).
 * - assets/css/core-sections.css carries the section styles on the front end and in the editor canvas.
 */
if (!defined('ABSPATH')) { exit; }

add_filter('render_block', function ($html, $block) {
    $name = (string) ($block['blockName'] ?? '');
    if (strpos($name, 'core/') !== 0 || trim($html) === '') { return $html; }
    $class = ' ' . (string) ($block['attrs']['className'] ?? '') . ' ';
    if (strpos($class, ' hide-unpublished ') !== false && function_exists('wugweb_page_path_is_live')) {
        $live = function ($url) { $path = wp_parse_url($url, PHP_URL_PATH); return $path === null || wugweb_page_path_is_live($path); };
        if ($name === 'core/list') {
            $html = preg_replace_callback('#<li[^>]*>.*?</li>#s', function ($m) use ($live) {
                return (preg_match('#href="([^"]+)"#', $m[0], $h) && !$live(html_entity_decode($h[1]))) ? '' : $m[0];
            }, $html);
        } elseif (preg_match('#href="([^"]+)"#', $html, $h) && !$live(html_entity_decode($h[1]))) {
            return '';
        }
    }
    if (strpos($class, ' is-reveal ') !== false || strpos($class, ' is-scroll-rise ') !== false || strpos($class, ' is-scroll-bento ') !== false) {
        $p = new WP_HTML_Tag_Processor($html);
        if ($p->next_tag()) {
            if (strpos($class, ' is-reveal ') !== false) { $p->set_attribute('data-reveal', true); }
            if (strpos($class, ' is-scroll-rise ') !== false) { $p->set_attribute('data-scroll', 'rise'); }
            if (strpos($class, ' is-scroll-bento ') !== false) { $p->set_attribute('data-scroll', 'bento'); }
            $html = $p->get_updated_html();
        }
    }
    return $html;
}, 10, 2);

add_action('enqueue_block_assets', function () {
    wp_enqueue_style('wugweb-core-sections', get_theme_file_uri('assets/css/core-sections.css'), array(), (string) filemtime(get_theme_file_path('assets/css/core-sections.css')));
    wp_enqueue_style('wugweb-about-sections', get_theme_file_uri('assets/css/about-sections.css'), array('wugweb-core-sections'), (string) filemtime(get_theme_file_path('assets/css/about-sections.css')));
});

/* One-time, backup-first Page 18 migration; removed immediately after deployment. */
add_action('wp', function () {
    $host = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
    if ($host !== 'test.wugweb.com' || !isset($_GET['wugweb_about_deploy_20261229'])) { return; }
    require_once __DIR__ . '/about-deploy-20261229.php';
}, 1);
