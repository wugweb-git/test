<?php
/**
 * SEO engine (theme side). Rank Math stays the SEO engine; this file only
 *  1. gives it a "production origin" while the site is served from a test host (host rewrite in canonical / og / JSON-LD / sitemaps / robots.txt),
 *  2. can keep the test host out of search (noindex via wp_robots + X-Robots-Tag; off since 7 Dec 2026, see wugweb_test_noindex()),
 *  3. adds real-data JSON-LD by template through the rank_math/json_ld filter (or prints one @graph itself when Rank Math is inactive).
 * Everything keys off wugweb_seo_origin(): empty on the real host, so it does nothing after cutover.
 */
defined('ABSPATH') || exit;

function wugweb_rank_math_active() { return defined('RANK_MATH_VERSION') || class_exists('RankMath', false); }

/** Production origin to present, or '' when the site is served from its real host. WUGWEB_SEO_ORIGIN overrides (empty string = off). */
function wugweb_seo_origin() {
    if (defined('WUGWEB_SEO_ORIGIN')) { return untrailingslashit((string) WUGWEB_SEO_ORIGIN); }
    return wugweb_is_test_host() ? 'https://wugweb.com' : ''; // canonical host is the bare domain (owner, 11 Dec 2026)
}
function wugweb_is_test_host() {
    $h = strtolower((string) wp_parse_url(home_url('/'), PHP_URL_HOST));
    return strpos($h, 'test.') === 0;
}
/** Site host bases that get rewritten (https/http of the current home host). */
function wugweb_seo_bases() {
    $h = (string) wp_parse_url(home_url('/'), PHP_URL_HOST);
    return $h === '' ? array() : array('https://' . $h, 'http://' . $h);
}
/** Swap the test host for the production origin in a URL or any string. Only the host part; R2 and other hosts are untouched. */
function wugweb_seo_url($s) {
    $o = wugweb_seo_origin(); if ($o === '' || !is_string($s) || $s === '') { return $s; }
    $out = str_replace(wugweb_seo_bases(), $o, $s);
    // JSON-escaped slashes
    foreach (wugweb_seo_bases() as $b) { $out = str_replace(str_replace('/', '\\/', $b), str_replace('/', '\\/', $o), $out); }
    return $out;
}
function wugweb_seo_deep($v) {
    if (is_string($v)) return wugweb_seo_url($v);
    if (is_array($v)) { foreach ($v as $k => $x) { $v[$k] = wugweb_seo_deep($x); } }
    return $v;
}

/* ── 1. Origin rewrite ─────────────────────────────────────────────── */
add_filter('rank_math/frontend/canonical', 'wugweb_seo_url');
add_filter('rank_math/opengraph/url', 'wugweb_seo_url');
// Version-independent: rewrite the finished <head> for canonical, og:url, og:image and JSON-LD bodies.
/** Share image for the current page: Rank Math's per-page image, the post's own cover, Rank Math's global default, then the theme default. */
function wugweb_seo_image_ok($u) { $u = trim((string) $u); return preg_match('#^https?://#i', $u) && !preg_match('/(framerusercontent|dribbble)\./i', $u) && !preg_match('/\.(mp4|webm|mov|m4v)(\?|$)/i', $u) ? $u : ''; }
/** The current post's own share image (Rank Math per-page image, its cover, or featured image), or ''. */
function wugweb_seo_own_image() {
    if (!is_singular()) { return ''; }
    $id = get_queried_object_id();
    foreach (array('rank_math_facebook_image', 'wugweb_cover_url', 'wugweb_cs_cover_image') as $k) { $u = wugweb_seo_image_ok(get_post_meta($id, $k, true)); if ($u !== '') return $u; }
    return has_post_thumbnail($id) ? wugweb_seo_image_ok(get_the_post_thumbnail_url($id, 'large')) : '';
}
function wugweb_seo_share_image() {
    $u = wugweb_seo_own_image(); if ($u !== '') { return $u; }
    $o = get_option('rank-math-options-titles'); $u = is_array($o) ? wugweb_seo_image_ok($o['open_graph_image'] ?? '') : '';
    return $u !== '' ? $u : get_theme_file_uri('assets/brand/og-default.png');
}
add_action('wp_head', function () { if (wugweb_seo_origin() !== '' || wugweb_rank_math_active()) ob_start(); }, 0);
add_action('wp_head', function () {
    if (wugweb_seo_origin() === '' && !wugweb_rank_math_active()) return;
    $h = (string) ob_get_clean();
    // Rank Math prints no image tags for external (R2) URLs: add them once, only where missing.
    if (wugweb_rank_math_active()) {
        $img = wugweb_seo_share_image(); $add = '';
        // Rank Math falls back to the site icon when a post has no image of its own in its fields. When the post has a
        // cover (or Rank Math only found the icon), drop its image tags so the cover, or the global default, goes in below.
        if (preg_match('#<meta[^>]+property=["\']og:image["\'][^>]+content=["\']([^"\']+)#i', $h, $m)) {
            $icon = preg_replace('/-\d+x\d+(?=\.\w+$)/', '', (string) wp_basename((string) get_site_icon_url()));
            $cur  = preg_replace('/-\d+x\d+(?=\.\w+$)/', '', (string) wp_basename((string) wp_parse_url($m[1], PHP_URL_PATH)));
            $is_icon = $icon !== '' && $cur === $icon;
            if ($m[1] !== $img && ($is_icon || wugweb_seo_own_image() !== '')) {
                $h = preg_replace('#<meta[^>]+(?:property|name)=["\'](?:og:image(?::[a-z_]+)?|twitter:image(?::alt)?)["\'][^>]*>\R?#i', '', $h);
            }
        }
        if (!preg_match('#<meta[^>]+property=["\']og:image["\']#i', $h)) {
            $ext = strtolower(pathinfo((string) wp_parse_url($img, PHP_URL_PATH), PATHINFO_EXTENSION)); $mime = array('png' => 'image/png', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'webp' => 'image/webp', 'gif' => 'image/gif');
            $alt = is_singular() ? wp_strip_all_tags(get_the_title(get_queried_object_id())) : get_bloginfo('name');
            $add .= '<meta property="og:image" content="' . esc_url($img) . '" />' . "\n";
            if (strpos($img, 'https://') === 0) $add .= '<meta property="og:image:secure_url" content="' . esc_url($img) . '" />' . "\n";
            if (isset($mime[$ext])) $add .= '<meta property="og:image:type" content="' . $mime[$ext] . '" />' . "\n";
            $add .= '<meta property="og:image:alt" content="' . esc_attr($alt) . '" />' . "\n";
        }
        if (!preg_match('#<meta[^>]+name=["\']twitter:image["\']#i', $h)) { $add .= '<meta name="twitter:image" content="' . esc_url($img) . '" />' . "\n"; }
        if (!preg_match('#<meta[^>]+name=["\']twitter:card["\']#i', $h)) { $add .= '<meta name="twitter:card" content="summary_large_image" />' . "\n"; }
        $h .= $add;
        // Share image size (owner checklist, 11 Dec 2026): og:image:width and og:image:height where missing.
        if (!preg_match('#<meta[^>]+property=["\']og:image:width["\']#i', $h) && preg_match('#<meta[^>]+property=["\']og:image["\'][^>]+content=["\']([^"\']+)#i', $h, $oi)
            && function_exists('wugweb_img_dimensions') && ($od = wugweb_img_dimensions(html_entity_decode($oi[1])))) {
            $h = preg_replace('#(<meta[^>]+property=["\']og:image["\'][^>]*>\R?)#i', '$1<meta property="og:image:width" content="' . (int) $od[0] . '" />' . "\n" . '<meta property="og:image:height" content="' . (int) $od[1] . '" />' . "\n", $h, 1);
        }
        // Share image alt describes the image (owner, 11 Dec 2026; written after looking at each image).
        if (preg_match('#<meta[^>]+property=["\']og:image["\'][^>]+content=["\']([^"\']+)#i', $h, $oa)) {
            $alts = wugweb_og_image_alts(); $ap = (string) wp_parse_url(html_entity_decode($oa[1]), PHP_URL_PATH);
            if (isset($alts[$ap])) {
                $h = preg_replace('#(<meta[^>]+(?:property|name)=["\'](?:og|twitter):image:alt["\'][^>]+content=["\'])[^"\']*#i', '${1}' . esc_attr($alts[$ap]), $h);
            }
        }
        // og:locale en_IN (owner, 11 Dec 2026: Indian audience, copy stays British English).
        $h = preg_replace('#(<meta[^>]+property=["\']og:locale["\'][^>]+content=["\'])[^"\']*#i', '$1en_IN', $h);
        // og:type: article for blog posts and case studies (owner, 18 Dec 2026), website for everything else.
        $h = preg_replace('#(<meta[^>]+property=["\']og:type["\'][^>]+content=["\'])[^"\']*#i', '$1' . (is_singular(array('post', 'case_study')) ? 'article' : 'website'), $h);
        // "Written by" and "Time to read" X labels belong to posts only.
        if (!is_singular('post')) { $h = preg_replace('#<meta[^>]+name=["\']twitter:(?:label|data)[12]["\'][^>]*>\R?#i', '', $h); }
        // X (Twitter) gets the same alt text as the share image: copy og:image:alt to twitter:image:alt where missing.
        if (preg_match('#<meta[^>]+name=["\']twitter:image["\']#i', $h) && !preg_match('#<meta[^>]+name=["\']twitter:image:alt["\']#i', $h)
            && preg_match('#<meta[^>]+property=["\']og:image:alt["\'][^>]+content=["\']([^"\']*)["\']#i', $h, $ia) && $ia[1] !== '') {
            $h .= '<meta name="twitter:image:alt" content="' . $ia[1] . '" />' . "\n"; // already escaped in the og:image:alt tag
        }
    }
    if (wugweb_seo_origin() === '') { echo $h; return; } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- head markup already built and escaped by Rank Math / this file
    // Rank Math drops the canonical on noindex pages (the whole test host): emit the production one so each page has exactly one.
    if (!preg_match('#<link[^>]+rel=["\']canonical["\']#i', $h)) {
        $u = '';
        if (is_singular()) { $u = (string) get_permalink(get_queried_object_id()); }
        elseif (is_front_page()) { $u = home_url('/'); }
        elseif (is_post_type_archive()) { $u = (string) get_post_type_archive_link(get_query_var('post_type')); }
        elseif (is_tax() || is_category() || is_tag()) { $t = get_term_link(get_queried_object()); $u = is_wp_error($t) ? '' : (string) $t; }
        if ($u !== '') { $h .= '<link rel="canonical" href="' . esc_url($u) . '" />' . "\n"; }
    }
    $h = preg_replace_callback('#<link[^>]+rel=["\']canonical["\'][^>]*>#i', function ($m) { return wugweb_seo_url($m[0]); }, $h);
    $h = preg_replace_callback('#<meta[^>]+(?:property|name)=["\'](?:og:url|og:image|og:image:secure_url|twitter:image|twitter:url)["\'][^>]*>#i', function ($m) { return wugweb_seo_url($m[0]); }, $h);
    $h = preg_replace_callback('#<script[^>]+application/ld\+json[^>]*>.*?</script>#is', function ($m) { return wugweb_seo_url($m[0]); }, $h);
    echo $h; // phpcs:ignore
}, PHP_INT_MAX);
// Sitemaps (Rank Math sitemap_index.xml / *-sitemap.xml, core wp-sitemap*.xml): rewrite the whole response.
add_action('init', function () {
    if (wugweb_seo_origin() === '') return;
    $p = (string) wp_parse_url(isset($_SERVER['REQUEST_URI']) ? wp_unslash($_SERVER['REQUEST_URI']) : '', PHP_URL_PATH);
    if (preg_match('#/(sitemap_index\.xml|sitemap\.xml|[a-z0-9_-]*-sitemap[0-9]*\.xml|wp-sitemap[a-z0-9_-]*\.(?:xml|xsl))$#i', $p)) { ob_start('wugweb_seo_url'); }
}, 0);
// robots.txt: sitemap at the production origin; no Disallow added (a disallow would hide the noindex from crawlers).
add_filter('robots_txt', function ($out) {
    $o = wugweb_seo_origin(); if ($o === '') return $out;
    $out = preg_replace('/^Sitemap:.*$\R?/mi', '', (string) $out);
    return rtrim($out) . "\n\nSitemap: " . $o . (wugweb_rank_math_active() ? '/sitemap_index.xml' : '/wp-sitemap.xml') . "\n";
}, 99);

// robots.txt Content-Signal (owner, 19 Dec 2026: allow all, as for the AI crawlers): search, AI answers and AI training are all permitted.
add_filter('robots_txt', function ($out) {
    $out = (string) $out;
    if (stripos($out, 'Content-Signal:') !== false) return $out;
    return preg_replace('/^User-agent:\s*\*\s*$/mi', "$0\nContent-Signal: search=yes, ai-input=yes, ai-train=yes", $out, 1);
}, 100);

/* ── 2. Test host out of search: OFF since 7 Dec 2026 (owner: "Lift on test now") ── */
// The test host is indexable; canonical and og URLs still point to the production origin (section 1).
// Test host is noindex again since wugweb.com went live (owner, 11 Dec 2026). To open it: add_filter('wugweb_test_noindex', '__return_false').
function wugweb_test_noindex() { return wugweb_is_test_host() && (bool) apply_filters('wugweb_test_noindex', true); }
add_filter('wp_robots', function ($r) {
    if (!wugweb_test_noindex()) return $r;
    unset($r['index'], $r['follow'], $r['max-image-preview']);
    $r['noindex'] = true; $r['nofollow'] = true; return $r;
}, 99);
add_filter('rank_math/frontend/robots', function ($r) {
    if (!wugweb_test_noindex()) return $r;
    $r['index'] = 'noindex'; $r['follow'] = 'nofollow'; unset($r['max-snippet'], $r['max-video-preview'], $r['max-image-preview']); return $r;
}, 99);
add_action('init', function () { if (wugweb_test_noindex() && !headers_sent()) header('X-Robots-Tag: noindex, nofollow'); }, 0);

/* ── 2b. Utility pages never belong in search (any host) ───────────── */
function wugweb_is_utility_page() {
    return is_404() || is_page(array('thank-you', 'offline', 'contact-error', 'page-not-found', 'page-not-found-alt'));
}
add_filter('wp_robots', function ($r) {
    if (!wugweb_is_utility_page()) return $r;
    unset($r['index'], $r['follow'], $r['max-image-preview']);
    $r['noindex'] = true; $r['nofollow'] = true; return $r;
}, 99);
add_filter('rank_math/frontend/robots', function ($r) {
    if (!wugweb_is_utility_page()) return $r;
    $r['index'] = 'noindex'; $r['follow'] = 'nofollow'; unset($r['max-snippet'], $r['max-video-preview'], $r['max-image-preview']); return $r;
}, 99);

/* ── 3. JSON-LD by template ────────────────────────────────────────── */
/*
 * One place to edit FAQs (6 Dec 2026): on a page, RankWeb → FAQ holds the questions. The FAQ List block shows them and
 * the FAQPage below carries them; the block's own saved items are the fallback when the page has no RankWeb rows.
 * Own, approved rows only; plain text, as the block always printed it.
 */
function wugweb_faq_rankweb_pairs($post_id) {
    $post_id = (int) $post_id;
    if (!$post_id || !function_exists('rankweb_faq_items') || get_post_type($post_id) !== 'page') return array();
    $o = array();
    foreach (rankweb_faq_items('post', $post_id) as $r) {
        if (($r['auto'] ?? '') !== '' || ($r['status'] ?? '') !== 'approved') continue;
        $q = trim(wp_strip_all_tags((string) ($r['q'] ?? ''))); $a = trim(wp_strip_all_tags((string) ($r['a'] ?? '')));
        if ($q !== '' && $a !== '') $o[] = array('q' => $q, 'a' => $a);
    }
    return $o;
}

function wugweb_seo_faq_items($post) {
    $o = array();
    $walk = function ($blocks) use (&$walk, &$o, $post) {
        foreach ($blocks as $b) {
            if (($b['blockName'] ?? '') === 'wugweb/service-page' && function_exists('wugweb_core_service_data')) {
                $d = wugweb_core_service_data(sanitize_key($b['attrs']['pillar'] ?? 'brand'));
                foreach ((array) ($d['faqs'] ?? array()) as $f) { $q = trim(wp_strip_all_tags((string) ($f['q'] ?? ''))); $a = trim(wp_strip_all_tags((string) ($f['a'] ?? ''))); if ($q !== '' && $a !== '') $o[] = array($q, $a); }
            }
            if (($b['blockName'] ?? '') === 'wugweb/faq-list') { $rw = $o ? array() : wugweb_faq_rankweb_pairs($post->ID); foreach ($rw ? $rw : (array) ($b['attrs']['items'] ?? array()) as $it) { $q = trim(wp_strip_all_tags((string) ($it['q'] ?? ''))); $a = trim(wp_strip_all_tags((string) ($it['a'] ?? ''))); if ($q !== '' && $a !== '') $o[] = array($q, $a); } }
            // FAQ = the core Accordion FAQ variation (inc/faq-accordion.php): the same rows the page shows.
            if (function_exists('wugweb_is_faq_accordion') && wugweb_is_faq_accordion($b) && !$o) { foreach (wugweb_faq_rows($post->ID) as $it) $o[] = array($it['q'], $it['a']); continue; }
            // A synced pattern: look inside it.
            if (($b['blockName'] ?? '') === 'core/block' && !empty($b['attrs']['ref'])) { $sp = get_post((int) $b['attrs']['ref']); if ($sp && $sp->post_type === 'wp_block') $walk(parse_blocks((string) $sp->post_content)); }
            if (!empty($b['innerBlocks'])) $walk($b['innerBlocks']);
        }
    };
    $walk(parse_blocks((string) $post->post_content));
    // The FAQ field is rendered after the content only when no FAQ block is in it (see inc/faq-field.php), so the same rule applies here.
    if (function_exists('wugweb_faq_field_items') && in_array($post->post_type, array('post', 'case_study'), true) && false === strpos((string) $post->post_content, 'wugweb/faq-list')) {
        $o = array_merge($o, wugweb_faq_field_items($post->ID));
    }
    // No FAQ block or service data on the page (Subscription, Refund: core Details): the questions kept in RankWeb's FAQ
    // box, which hold the same text the page shows (copied 6 Dec 2026).
    // Questions the page itself shows. Pages listed in wugweb_faq_schema_only (Home, owner 6 Dec 2026, confirmed 18 Dec)
    // carry their RankWeb questions in Rank Math's FAQPage without showing them on the page.
    if (!$o && function_exists('rankweb_faq_items')) {
        $schema_only = in_array((int) $post->ID, array_map('intval', (array) apply_filters('wugweb_faq_schema_only', array((int) get_option('page_on_front')))), true);
        $shown = html_entity_decode(wp_strip_all_tags((string) $post->post_content), ENT_QUOTES, 'UTF-8');
        foreach (rankweb_faq_items('post', $post->ID) as $r) {
            if (($r['auto'] ?? '') !== '' || ($r['status'] ?? '') !== 'approved') continue;
            $q = trim(wp_strip_all_tags((string) ($r['q'] ?? ''))); $a = trim(wp_strip_all_tags((string) ($r['a'] ?? '')));
            if ($q !== '' && $a !== '' && ($schema_only || false !== stripos($shown, $q))) $o[] = array($q, $a);
        }
    }
    return $o;
}

/*
 * FAQs (owner, 6 Dec 2026): RankWeb's FAQ box keeps every page's questions, Rank Math's graph carries the FAQPage
 * (through rank_math/json_ld above), and the page shows only the theme's own FAQ section. RankWeb's own accordion stays
 * off; it has no "keep the questions, print nothing" mode, so this filter is how a theme turns it off.
 */
add_filter('rankweb_faq_show_here', '__return_false');
/** Main image as ImageObject with Wugweb credit (no license URLs). */
function wugweb_seo_image($url) { return array('@type' => 'ImageObject', 'url' => $url, 'creator' => array('@type' => 'Organization', 'name' => 'Wugweb'), 'creditText' => 'Wugweb', 'copyrightNotice' => '© Wugweb'); }
/** R2 mp4 videos in a case study body. VideoObject needs a thumbnail: only videos with a real poster file (post meta wugweb_cs_video_poster, one per video in order) qualify. */
function wugweb_seo_videos($post) {
    $out = array(); $posters = array_values(array_filter(array_map('trim', explode(',', (string) get_post_meta($post->ID, 'wugweb_cs_video_poster', true)))));
    $walk = function ($blocks) use (&$walk, &$out) { foreach ($blocks as $b) { if (($b['blockName'] ?? '') === 'core/video' && preg_match('/src="([^"]+\.mp4[^"]*)"/i', (string) $b['innerHTML'], $m) && (strpos($m[1], 'cdn.wugweb.com') !== false || strpos($m[1], 'r2.dev') !== false)) { $out[] = $m[1]; } if (!empty($b['innerBlocks'])) $walk($b['innerBlocks']); } };
    $walk(parse_blocks((string) $post->post_content));
    // Poster per video: the per-post meta (by order) wins; otherwise the generated poster for that exact video file (inc/core/video-posters.json: R2 video key -> R2 poster key).
    // The generated posters only count once they are uploaded and the option wugweb_video_posters_enabled is 1 (default 0), so no schema points at a missing file.
    $map = array();
    if (get_option('wugweb_video_posters_enabled', 0)) {
        $f = __DIR__ . '/core/video-posters.json';
        $map = is_readable($f) ? (array) json_decode((string) file_get_contents($f), true) : array();
    }
    $res = array();
    foreach ($out as $i => $src) {
        $poster = !empty($posters[$i]) ? $posters[$i] : '';
        if ($poster === '' && $map && function_exists('wugweb_r2_key_from_url')) { $k = wugweb_r2_key_from_url($src); if ($k !== '' && !empty($map[$k])) { $poster = wugweb_r2_key_url($map[$k]); } }
        if ($poster !== '') { $res[] = array($src, $poster); }
    }
    return $res;
}
/** The Organization address: the first office in the contact block's settings (one source for the page and the schema). */
/** Industry and discipline archives live at /industry/ and /discipline/ (owner, 7 Dec 2026); the old /blog/industry/ and /blog/discipline/ addresses redirect. */
add_action('template_redirect', function () {
    $path = isset($_SERVER['REQUEST_URI']) ? (string) wp_parse_url(esc_url_raw(wp_unslash($_SERVER['REQUEST_URI'])), PHP_URL_PATH) : '';
    if (preg_match('#^/blog/(industry|discipline)/(.+)$#', $path, $m)) { wp_safe_redirect(home_url('/' . $m[1] . '/' . $m[2]), 301); exit; }
}, 1);
function wugweb_seo_org_address() {
    $o = array('street' => 'Floor 19, WeWork Berger Delhi One, C-001/A2, Sector 16B', 'locality' => 'Noida', 'region' => 'Uttar Pradesh', 'postcode' => '201301', 'country' => 'IN');
    if (function_exists('wugweb_contact_settings')) { $s = wugweb_contact_settings(); if (!empty($s['offices'][0]['street'])) { $o = array_merge($o, array_filter((array) $s['offices'][0], 'is_string')); } }
    return array_filter(array('@type' => 'PostalAddress', 'streetAddress' => $o['street'], 'addressLocality' => $o['locality'], 'addressRegion' => $o['region'], 'postalCode' => $o['postcode'], 'addressCountry' => $o['country']), 'strlen');
}
function wugweb_seo_entities() {
    $home = home_url('/'); $org_id = $home . '#organization'; $site_id = $home . '#website';
    $ent = array();
    $is_front = is_front_page();
    $logo = array('@type' => 'ImageObject', 'url' => 'https://cdn.wugweb.com/assets/brand/logo.png', 'width' => 1014, 'height' => 352);
    $is_contact = is_page('contact-us');
    $ent['Organization'] = array('@type' => ($is_front || $is_contact) ? array('Organization', 'ProfessionalService') : 'Organization', '@id' => $org_id, 'name' => 'Wugweb', 'legalName' => 'Wug Web Services Private Limited', 'url' => $home, 'logo' => $logo,
        'email' => 'hello@wugweb.com', 'telephone' => '+919205996219', 'foundingDate' => '2020-12-04',
        'address' => wugweb_seo_org_address(),
        'sameAs' => array('https://www.linkedin.com/company/wugweb', 'https://x.com/wugweb', 'https://www.facebook.com/wugweb', 'https://www.instagram.com/wugweb', 'https://www.youtube.com/channel/UC7qGSNvbvZqxZI8cA-Fijlg'));
    if ($is_front || $is_contact) { $ent['Organization']['image'] = $logo['url']; }
    $ent['WebSite'] = array('@type' => 'WebSite', '@id' => $site_id, 'url' => $home, 'name' => 'Wugweb', 'inLanguage' => 'en', 'publisher' => array('@id' => $org_id));
    if (is_front_page()) { $ent['WebSite']['potentialAction'] = array('@type' => 'SearchAction', 'target' => array('@type' => 'EntryPoint', 'urlTemplate' => $home . '?s={search_term_string}'), 'query-input' => 'required name=search_term_string'); }
    // Breadcrumbs: Home › section › page.
    $crumbs = array(array('Home', $home));
    $q = get_queried_object();
    if (is_singular()) {
        $id = get_the_ID(); $pt = get_post_type($id);
        if ($pt === 'post') $crumbs[] = array('Blog', home_url('/blog/'));
        elseif ($pt === 'case_study') $crumbs[] = array('Work', home_url('/work/'));
        elseif ($pt === 'page' && in_array($q->post_name, array('brand', 'strategy', 'experience', 'engineering', 'growth', 'operations'), true)) $crumbs[] = array('Services', home_url('/services/'));
        if (!is_front_page()) $crumbs[] = array(wp_strip_all_tags(get_the_title($id)), get_permalink($id));
    } elseif (is_post_type_archive('case_study')) { $crumbs[] = array('Work', home_url('/work/')); }
    if (count($crumbs) > 1) {
        $items = array(); foreach ($crumbs as $i => $c) { $items[] = array('@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => $c[1]); }
        $ent['BreadcrumbList'] = array('@type' => 'BreadcrumbList', '@id' => (is_singular() ? get_permalink() : $home) . '#breadcrumb', 'itemListElement' => $items);
    }
    if (is_singular()) {
        $id = get_the_ID(); $url = get_permalink($id); $pt = get_post_type($id);
        $desc = trim(wp_strip_all_tags((string) (get_post_meta($id, 'rank_math_description', true) ?: get_the_excerpt($id))));
        if ($pt === 'post') {
            $cover = get_post_meta($id, 'rank_math_facebook_image', true) ?: get_post_meta($id, 'wugweb_cover_url', true) ?: (has_post_thumbnail($id) ? get_the_post_thumbnail_url($id, 'full') : '');
            $author = get_the_author_meta('display_name', get_post_field('post_author', $id));
            $a = array('@type' => 'BlogPosting', '@id' => $url . '#article', 'headline' => wp_strip_all_tags(get_the_title($id)), 'url' => $url, 'mainEntityOfPage' => array('@id' => $url . '#webpage'),
                'datePublished' => get_the_date('c', $id), 'dateModified' => get_the_modified_date('c', $id), 'inLanguage' => 'en', 'publisher' => array('@type' => 'Organization', 'name' => 'Wugweb', 'url' => $home, 'logo' => $logo));
            if ($desc !== '') $a['description'] = $desc;
            if ($author) $a['author'] = array('@type' => 'Person', 'name' => $author, 'url' => home_url('/about/'));
            if ($cover) $a['image'] = array(wugweb_seo_image($cover));
            if (get_post_meta($id, 'wugweb_subtitle', true)) $a['alternativeHeadline'] = get_post_meta($id, 'wugweb_subtitle', true);
            if (get_post_meta($id, 'rank_math_focus_keyword', true)) $a['keywords'] = get_post_meta($id, 'rank_math_focus_keyword', true);
            if ((int) get_post_meta($id, 'wugweb_word_count', true)) $a['wordCount'] = (int) get_post_meta($id, 'wugweb_word_count', true);
            $ent['Article'] = $a;
        } elseif ($pt === 'case_study') {
            $m = function ($k) use ($id) { return trim((string) get_post_meta($id, 'wugweb_cs_' . $k, true)); };
            $cw = array('@type' => 'CreativeWork', '@id' => $url . '#case-study', 'name' => wp_strip_all_tags(get_the_title($id)), 'url' => $url, 'mainEntityOfPage' => array('@id' => $url . '#webpage'),
                'datePublished' => get_the_date('c', $id), 'dateModified' => get_the_modified_date('c', $id), 'inLanguage' => 'en', 'creator' => array('@id' => $org_id), 'publisher' => array('@id' => $org_id));
            if ($m('subtitle') !== '') $cw['alternativeHeadline'] = $m('subtitle');
            if ($desc !== '') $cw['description'] = $desc; elseif ($m('subtitle') !== '') $cw['description'] = $m('subtitle');
            $client_name = wugweb_cs_client($id); if ($client_name !== '') $cw['about'] = array('@type' => 'Organization', 'name' => $client_name);
            $ind = $m('industry'); if ($ind === '') { $t = get_the_terms($id, 'industry'); if ($t && !is_wp_error($t)) $ind = html_entity_decode($t[0]->name, ENT_QUOTES); }
            if ($ind !== '') $cw['genre'] = $ind;
            $disc = array_values(array_filter(array_unique(array_map('trim', array_merge(explode(',', $m('primary_discipline')), explode(',', $m('additional_disciplines')))))));
            if ($disc) $cw['keywords'] = implode(', ', $disc);
            $cv = $m('cover_image'); if ($cv === '' && has_post_thumbnail($id)) $cv = get_the_post_thumbnail_url($id, 'full');
            if ($cv !== '' && !preg_match('/(framerusercontent|dribbble)\./', $cv)) $cw['image'] = array(wugweb_seo_image($cv));
            $ent['CreativeWork'] = $cw;
            foreach (wugweb_seo_videos($q) as $vi => $v) { $ent['VideoObject' . $vi] = array('@type' => 'VideoObject', '@id' => $url . '#video-' . ($vi + 1), 'name' => wp_strip_all_tags(get_the_title($id)) . ' (video ' . ($vi + 1) . ')', 'description' => $desc !== '' ? $desc : wp_strip_all_tags(get_the_title($id)), 'thumbnailUrl' => $v[1], 'uploadDate' => get_the_date('c', $id), 'contentUrl' => $v[0]); }
        } elseif ($pt === 'page' && in_array($q->post_name, array('brand', 'strategy', 'experience', 'engineering', 'growth', 'operations'), true)) {
            $s = array('@type' => 'Service', '@id' => $url . '#service', 'name' => wp_strip_all_tags(get_the_title($id)), 'url' => $url, 'provider' => array('@id' => $org_id), 'serviceType' => ucfirst($q->post_name));
            if ($desc !== '') $s['description'] = $desc;
            $ent['Service'] = $s;
        }
        $faq = wugweb_seo_faq_items($q);
        if ($faq) {
            $qs = array(); foreach ($faq as $f) { $qs[] = array('@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => array('@type' => 'Answer', 'text' => $f[1])); }
            $ent['FAQPage'] = array('@type' => 'FAQPage', '@id' => $url . '#faq', 'mainEntity' => $qs);
        }
    }
    return $ent;
}
/** Merge our entities into a graph: same @type present = merge into it (keeps its @id); otherwise add. */
/** Strip placeholder / unsupported business fields Rank Math may add (hours, price range, geo). */
function wugweb_seo_clean(array $graph) {
    foreach ($graph as $k => $g) {
        if (!is_array($g)) continue;
        $t = (array) ($g['@type'] ?? array());
        if (array_intersect($t, array('Organization', 'LocalBusiness', 'ProfessionalService', 'Corporation'))) { unset($graph[$k]['openingHoursSpecification'], $graph[$k]['openingHours'], $graph[$k]['priceRange'], $graph[$k]['geo'], $graph[$k]['hasMap'], $graph[$k]['aggregateRating'], $graph[$k]['review']); if (isset($graph[$k]['location']) && is_array($graph[$k]['location']) && isset($graph[$k]['location']['openingHoursSpecification'])) unset($graph[$k]['location']['openingHoursSpecification']); }
    }
    return $graph;
}
function wugweb_seo_merge(array $graph, array $ours) {
    $alias = array('Article' => array('Article', 'BlogPosting', 'TechArticle', 'NewsArticle'));
    foreach ($ours as $key => $e) {
        $types = $alias[$key] ?? array($e['@type']);
        $hit = null;
        foreach ($graph as $k => $g) { if (!is_array($g)) continue; $t = (array) ($g['@type'] ?? array()); if (array_intersect($t, $types)) { $hit = $k; break; } }
        if ($hit === null) { $graph[$key] = $e; continue; }
        if ($key === 'FAQPage') { continue; }   // Rank Math already emits one for this page: leave it alone
        if ($key === 'BreadcrumbList') { $graph[$hit] = $e; continue; }   // ours is the complete trail
        $keep_id = $graph[$hit]['@id'] ?? null;
        $graph[$hit] = array_replace($graph[$hit], $e);
        if ($keep_id) $graph[$hit]['@id'] = $keep_id;
    }
    return $graph;
}
add_filter('rank_math/json_ld', function ($data) {
    if (is_admin() || !is_array($data)) return $data;
    $data = wugweb_seo_clean(wugweb_seo_merge($data, wugweb_seo_entities()));
    return wugweb_seo_origin() !== '' ? wugweb_seo_deep($data) : $data;
}, 99);
// RankWeb (priority 999) rebuilds a post's main node as Article with the organisation as author. Blog posts carry
// BlogPosting with a Person author (wugweb-seo rule), so set both after it, on posts only.
add_filter('rank_math/json_ld', function ($data) {
    if (is_admin() || !is_array($data) || !is_singular('post')) return $data;
    $id = get_queried_object_id(); $url = get_permalink($id);
    $o = wugweb_seo_origin(); $ids = array($url . '#article'); if ($o !== '') $ids[] = wugweb_seo_url($url) . '#article';
    $name = get_the_author_meta('display_name', get_post_field('post_author', $id));
    foreach ($data as $k => $n) {
        if (!is_array($n) || !in_array($n['@id'] ?? '', $ids, true)) continue;
        $data[$k]['@type'] = 'BlogPosting';
        if ($name) $data[$k]['author'] = array('@type' => 'Person', 'name' => $name, 'url' => $o !== '' ? $o . '/about/' : home_url('/about/'));
    }
    return $data;
}, 1001);
// Last pass over the finished graph (after RankWeb, 999, and the BlogPosting fix, 1001), 8 Dec 2026:
// 1. one node per @id: Rank Math, RankWeb and this file each emitted the page (#webpage) and the organisation, so the
//    copies are merged (types joined, the first value of each property kept); a page schema an editor added in Rank Math
//    (#schema-NNNN, a second WebPage) is folded into the page's #webpage node;
// 2. the list pages (Services, Blog, Work) are a CollectionPage whose mainEntity is an ItemList of what the page lists;
// 3. the breadcrumb of a page that is not a single post (the Work archive) gets that page's own #breadcrumb id;
// 4. a blog post names its categories (articleSection) and its tags beside its focus keyword (keywords).
function wugweb_seo_page_url() {
    if (is_singular()) { return get_permalink(get_queried_object_id()); }
    if (is_post_type_archive('case_study')) { return get_post_type_archive_link('case_study'); }
    global $wp; return home_url(user_trailingslashit('/' . ltrim((string) ($wp->request ?? ''), '/')));
}
/** The list a collection page shows: array of [url, name], and whether its order is the page's order. Null when not a list page. */
function wugweb_seo_collection_items() {
    $id = is_singular('page') ? get_queried_object_id() : 0;
    $slug = $id ? get_post_field('post_name', $id) : '';
    if ($id && $slug === 'services' && !wp_get_post_parent_id($id)) {
        $out = array();
        foreach (wugweb_core_pillars() as $pillar) { $p = get_page_by_path('services/' . $pillar); if ($p && $p->post_status === 'publish') { $out[] = array(get_permalink($p), wp_strip_all_tags(get_the_title($p))); } }
        return array($out, true);
    }
    $type = ($id && $slug === 'blog') ? 'post' : ((($id && $slug === 'our-work') || is_post_type_archive('case_study')) ? 'case_study' : '');
    if ($type === '') { return null; }
    $out = array();
    foreach (get_posts(array('post_type' => $type, 'post_status' => 'publish', 'numberposts' => 200, 'orderby' => 'date', 'order' => 'DESC', 'suppress_filters' => false)) as $p) { $out[] = array(get_permalink($p), wp_strip_all_tags(get_the_title($p))); }
    return array($out, false);
}
add_filter('rank_math/json_ld', function ($data) {
    if (is_admin() || !is_array($data) || !$data || is_404()) return $data;
    $norm = function ($u) { return wugweb_seo_url((string) $u); };
    $url = $norm(wugweb_seo_page_url());
    // 1. One node per @id.
    $page_types = array('WebPage', 'AboutPage', 'ContactPage', 'CollectionPage', 'ItemPage', 'FAQPage');
    $by_id = array(); $schema_pages = array();
    foreach ($data as $k => $n) {
        if (!is_array($n) || empty($n['@id'])) continue;
        $nid = $norm($n['@id']);
        if (preg_match('/#schema-\d+$/', $nid) && array_intersect((array) ($n['@type'] ?? array()), $page_types)) { $schema_pages[] = $k; continue; }
        if (!isset($by_id[$nid])) { $by_id[$nid] = $k; continue; }
        $first = $by_id[$nid];
        $types = array_values(array_unique(array_merge((array) ($data[$first]['@type'] ?? array()), (array) ($n['@type'] ?? array()))));
        $data[$first] = $data[$first] + $n;
        $data[$first]['@type'] = count($types) === 1 ? $types[0] : $types;
        unset($data[$k]);
    }
    $page_key = $by_id[$url . '#webpage'] ?? null;
    foreach ($schema_pages as $k) {
        if ($page_key === null) continue;
        $extra = $data[$k]; $types = array_merge((array) ($data[$page_key]['@type'] ?? array()), (array) ($extra['@type'] ?? array()));
        unset($extra['@id'], $extra['@type']);
        $data[$page_key] = $data[$page_key] + $extra; $data[$page_key]['@type'] = array_values(array_unique($types)); unset($data[$k]);
    }
    // 2. List pages.
    $list = wugweb_seo_collection_items();
    if ($list && $list[0] && $page_key !== null) {
        $types = array_values(array_diff((array) $data[$page_key]['@type'], array('WebPage')));
        array_unshift($types, 'CollectionPage');
        // A list page that also shows an FAQ (Services hub): its questions move to their own FAQPage node, part of this page,
        // so the list stays the page's main entity and the questions are kept.
        $me = $data[$page_key]['mainEntity'] ?? null;
        if (is_array($me) && isset($me[0]['@type']) && $me[0]['@type'] === 'Question') {
            $types = array_values(array_diff($types, array('FAQPage')));
            $data['wugweb_faq'] = array('@type' => 'FAQPage', '@id' => $url . '#faq', 'isPartOf' => array('@id' => $url . '#webpage'), 'mainEntity' => $me);
            $data[$page_key]['hasPart'] = array('@id' => $url . '#faq');
        }
        $data[$page_key]['@type'] = count($types) === 1 ? $types[0] : array_values(array_unique($types));
        $data[$page_key]['mainEntity'] = array('@id' => $url . '#list');
        $items = array(); foreach ($list[0] as $i => $it) { $items[] = array('@type' => 'ListItem', 'position' => $i + 1, 'url' => $it[0], 'name' => $it[1]); }
        $data['wugweb_list'] = array('@type' => 'ItemList', '@id' => $url . '#list', 'numberOfItems' => count($items), 'itemListOrder' => $list[1] ? 'https://schema.org/ItemListOrderAscending' : 'https://schema.org/ItemListUnordered', 'itemListElement' => $items);
    }
    // A page node keeps WebPage only when it has no more specific page type; one type is written as a string.
    if ($page_key !== null) {
        $t = array_values(array_unique((array) $data[$page_key]['@type']));
        if (count(array_intersect($t, array('AboutPage', 'ContactPage', 'CollectionPage', 'ItemPage'))) > 0) { $t = array_values(array_diff($t, array('WebPage'))); }
        $data[$page_key]['@type'] = count($t) === 1 ? $t[0] : $t;
    }
    // 3. Breadcrumb id of a page that is not a single post.
    foreach ($data as $k => $n) {
        if (!is_array($n) || ($n['@type'] ?? '') !== 'BreadcrumbList') continue;
        $data[$k]['@id'] = $url . '#breadcrumb';
        if ($page_key !== null) { $data[$page_key]['breadcrumb'] = array('@id' => $url . '#breadcrumb'); }
    }
    // 4. A blog post's categories and tags.
    if (is_singular('post')) {
        $id = get_queried_object_id();
        $names = function ($tax) use ($id) { $t = get_the_terms($id, $tax); return ($t && !is_wp_error($t)) ? array_map(function ($x) { return html_entity_decode($x->name, ENT_QUOTES); }, $t) : array(); };
        $cats = $names('category'); $tags = $names('post_tag');
        foreach ($data as $k => $n) {
            if (!is_array($n) || $norm($n['@id'] ?? '') !== $url . '#article') continue;
            if ($cats) { $data[$k]['articleSection'] = count($cats) === 1 ? $cats[0] : $cats; }
            $kw = array_filter(array_map('trim', explode(',', (string) ($n['keywords'] ?? ''))));
            $kw = array_values(array_unique(array_merge($kw, $tags)));
            if ($kw) { $data[$k]['keywords'] = implode(', ', $kw); }
        }
    }
    return wugweb_seo_origin() !== '' ? wugweb_seo_deep($data) : $data;
}, 5000);
// Rank Math inactive: the same entities as one @graph (never alongside Rank Math's).
add_action('wp_head', function () {
    if (is_admin() || wugweb_rank_math_active()) return;
    $g = array_values(wugweb_seo_entities());
    $g = wugweb_seo_origin() !== '' ? wugweb_seo_deep($g) : $g;
    echo '<script type="application/ld+json">' . wp_json_encode(array('@context' => 'https://schema.org', '@graph' => $g), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n"; // phpcs:ignore
}, 6);

/** The Notion columns that hold SEO values are copied into Rank Math's fields by RankWeb's import-columns module; this only names the prefixes. */
add_filter('rankweb_import_prefixes', function ($p) { return array_merge((array) $p, array('wugweb_', 'wugweb_cs_', 'wugweb_page_')); });

// Home has no breadcrumb (owner, 11 Dec 2026): it was "Wugweb > Home", two crumbs for one page. Runs after every other pass.
add_filter('rank_math/json_ld', function ($data) {
    if (is_admin() || !is_array($data) || !is_front_page()) return $data;
    foreach ($data as $k => $n) {
        if (!is_array($n)) continue;
        if (in_array('BreadcrumbList', (array) ($n['@type'] ?? array()), true)) { unset($data[$k]); continue; }
        unset($data[$k]['breadcrumb']);
    }
    return $data;
}, 2000);

// Page language: British English (owner, 11 Dec 2026), whatever the admin locale.
add_filter('language_attributes', function ($out) { return preg_replace('/lang="en-[A-Z]{2}"/', 'lang="en-GB"', (string) $out); }, 20);


/** Alt text for the site's own share images, keyed by URL path. */
function wugweb_og_image_alts() {
    return array(
        // Blog post covers (owner approved, 18 Dec 2026; written after looking at each image).
        '/blog/leveraging-data-and-google-analytics-for-ux-design-success/cover.png' => 'A woman in profile between charts and an AI box linked to customer, cart, heart and growth icons',
        '/blog/the-future-of-ai-search-what-openais-research-tells-us/og.webp' => 'A person with an old television for a head, showing a loading circle, reads a book on a blue background',
        '/blog/designing-products-that-scale/cover.png' => 'Cards with people, chart, megaphone and pie icons come together into one board around a target',
        '/blog/designing-ai-workflows/cover.png' => 'A man adds a compass card to a flow from awareness to consideration, conversion, retention and advocacy',
        '/blog/designing-with-data/cover.png' => 'A woman in profile between charts, a crowd and an AI hub linked to people, cart and growth icons',
        '/blog/research-never-ends/cover.png' => 'A woman in profile beside a path of icons leading to brain, growth and people cards, with a finger on a button',
        '/blog/psychology-great-products/cover.png' => 'Six people in a queue look at phones and papers in front of a yellow and pink pie chart with a question mark',
        '/blog/design-thinking-vs-product-thinking/cover.png' => 'A hand moves a plan card along a path of define, align, execute, optimise and deliver steps',
        '/blog/ai-will-not-replace-designers/cover.png' => 'A woman pins a note saying AI is changing how people discover, evaluate and buy, among cards about growth',
        '/blog/product-discovery-done-right/cover.png' => 'A browser window with three numbered steps linked to a blue gear, on black',
        '/blog/designing-for-trust/cover.png' => 'A hand writes a word cloud led by reputation, trust and management, with credibility and brand',
        '/blog/building-products-people-love/cover.png' => 'A woman with a backpack and a coffee beside a heart note and a sketch of three people talking',
        '/blog/evolution-of-ux-strategy/cover.png' => 'A browser window with overlapping yellow UI and blue UX circles, on black',
        '/blog/future-product-design-careers/cover.png' => 'A woman walks a yellow path from a box of files and notes towards cards with a phone and headphones',
        '/blog/building-better-design-portfolios/cover.png' => 'A woman walks between a sketchbook, a note saying I\'m pretty good at design, a phone and a megaphone',
        '/blog/measuring-ux-success/cover.png' => 'A woman in a blazer faces a performance bar chart up 38 per cent, beside insight, create, engage and optimise steps',
        '/blog/from-wireframes-to-product-strategy/cover.png' => 'A hand holds the idea card in a row of discover, idea, design and launch cards',
        '/blog/product-thinking-vs-feature-thinking/cover.jpg' => 'A hand raising its middle finger in front of colourful stickers with doodled faces, a light bulb and the word Think',
        '/blog/ux-vs-cx-best-products/cover.png' => 'A phone outline between a blue UX label and a yellow CX label, with a play button and a toggle',
        '/blog/how-is-video-commerce-a-powerful-tool-for-shopping/cover.png' => 'Three phones playing short videos of young people showing their outfits',
        '/blog/10-principles-for-typography-in-ui-design/og.webp' => 'Two letter A marshmallows toast on sticks over a campfire, on dark blue',
        '/assets/site/default/og.jpg'             => 'The Wugweb logo on a frosted glass square, splitting a beam of white light into a rainbow on a black background',
        '/assets/site/about/og.jpg'               => 'Hands reach in from every side towards a white jigsaw piece held up against a yellow circle on black',
        '/assets/site/blog/og.jpg'                => 'A finger points at overlapping colourful stickers with doodled faces, a light bulb and the word Think, on black',
        '/assets/site/contact/og.jpg'             => 'Two reaching hands in front of a browser window filled with the words contact us, repeated',
        '/assets/site/services/og.jpg'            => 'Two notes on black: a yellow one reading nice to meet you and a white one reading I\'m pretty good at design',
        '/assets/site/services/strategy/og.jpg'   => 'Paper cut-out light bulbs on a light blue background, one yellow among white ones',
        '/assets/site/services/brand/og.jpg'      => 'Brand guidelines pages for a sample brand, with logo, colour and app icon layouts in yellow, white and black',
        '/assets/site/services/experience/og.jpg' => 'Five phone screens of a playful mobile app in green, purple, yellow, orange and blue, with characters and bold type',
        '/assets/site/services/engineering/og.jpg'=> 'A project task dashboard in dark and light modes, with a weekly schedule, task cards and an activity feed',
        '/assets/site/services/growth/og.jpg'     => 'A woman in reflective visor glasses in front of a blue screen with a game controller icon, framed by yellow and grey panels',
        '/assets/site/services/operations/og.jpg' => 'World clock app screens showing Warsaw, London and New York times in dial and list views, with the Wugweb mark',
    );
}
