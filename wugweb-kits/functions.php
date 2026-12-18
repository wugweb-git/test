<?php
/** Wugweb Kits theme bootstrap. */
add_action('after_setup_theme', function () {
    add_theme_support('wp-block-styles');
    add_theme_support('editor-styles');
});

/** Read tenant values from the SCF Design System options page. */
function wugweb_kits_tenant_tokens() {
    $get = static function ($name, $fallback = '') {
        if (function_exists('get_field')) {
            $value = get_field($name, 'option');
            if ($value !== null && $value !== '') return $value;
        }
        return $fallback;
    };
    $hex = static function ($value, $fallback) {
        $clean = sanitize_hex_color((string) $value);
        return $clean ?: $fallback;
    };
    $radius = (string) $get('corner_radius', '8px');
    if (!preg_match('/^[0-9.]+(px|rem|em|%)$/', $radius)) $radius = '8px';
    $tenant = sanitize_text_field((string) $get('tenant_name', 'wugweb'));
    return array(
        'tenant' => $tenant ?: 'wugweb',
        'primary' => $hex($get('primary_color', ''), '#ffbe1a'),
        'secondary' => $hex($get('secondary_color', ''), '#2167e9'),
        'accent' => $hex($get('accent_color', ''), '#09e2c0'),
        'body_font' => sanitize_text_field((string) $get('body_font', 'Inter Tight, system-ui, sans-serif')),
        'radius' => $radius,
    );
}

/**
 * SCF Design System overrides (6 Dec 2026): only values actually saved on that page are printed. Nothing saved, nothing
 * printed, so theme.json and Appearance > Editor > Styles stay the one source for colours, font and button corners.
 * (Before: hard-coded fallbacks were always printed and beat Styles; the blue fallback #2167e9 never matched theme.json.)
 */
function wugweb_kits_tenant_css() {
    $set = static function ($name) {
        if (!function_exists('get_field')) return '';
        $v = get_field($name, 'option');
        return ($v === null || $v === false) ? '' : trim((string) $v);
    };
    $root = '';
    foreach (array('primary_color' => array('--wugweb-tenant-primary', '--wp--preset--color--yellow'), 'secondary_color' => array('--wugweb-tenant-secondary', '--wp--preset--color--blue'), 'accent_color' => array('--wugweb-tenant-accent', '--wp--preset--color--aqua')) as $field => $vars) {
        $hex = sanitize_hex_color($set($field));
        if ($hex) foreach ($vars as $var) $root .= $var . ':' . esc_attr($hex) . ';';
    }
    $font = sanitize_text_field($set('body_font'));
    if ($font !== '') $root .= '--wp--preset--font-family--body:' . esc_attr($font) . ';';
    $css = $root !== '' ? ':root{' . $root . '}' : '';
    $radius = $set('corner_radius');
    if ($radius !== '' && preg_match('/^[0-9.]+(px|rem|em|%)$/', $radius)) $css .= '.wp-block-button__link,.wugweb-scope-cta{border-radius:' . esc_attr($radius) . ';}';
    return $css;
}

add_action('wp_head', function () {
    $css = wugweb_kits_tenant_css();
    if (!is_admin() && $css !== '') echo '<style id="wugweb-tenant-design-system">' . $css . '</style>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- every value passes through esc_attr inside the function 
}, 20);
add_action('enqueue_block_editor_assets', function () {
    wp_register_style('wugweb-tenant-editor', false, array(), wp_get_theme()->get('Version'));
    wp_enqueue_style('wugweb-tenant-editor');
    $css = wugweb_kits_tenant_css();
    if ($css !== '') wp_add_inline_style('wugweb-tenant-editor', $css);
});
add_filter('body_class', function ($classes) {
    $classes[] = 'wugweb-tenant-' . sanitize_html_class(strtolower(wugweb_kits_tenant_tokens()['tenant']));
    return $classes;
});

require_once __DIR__ . '/inc/motion-enqueue.php';

add_action('wp_enqueue_scripts', function () { wp_enqueue_style('wugweb-site-shell', get_theme_file_uri('assets/css/site-shell.css'), array('wugweb-layout-shell'), wp_get_theme()->get('Version')); wp_enqueue_script('wugweb-site-header', get_theme_file_uri('assets/js/site-header.js'), array(), wp_get_theme()->get('Version'), true); wp_enqueue_style('wugweb-blocks', get_theme_file_uri('assets/css/wugweb-blocks.css'), array('wugweb-site-shell'), wp_get_theme()->get('Version')); });
add_action('enqueue_block_editor_assets', function () { wp_enqueue_style('wugweb-site-shell-editor', get_theme_file_uri('assets/css/site-shell.css'), array(), wp_get_theme()->get('Version')); wp_enqueue_style('wugweb-blocks-editor', get_theme_file_uri('assets/css/wugweb-blocks.css'), array(), wp_get_theme()->get('Version')); });
add_action('wp_enqueue_scripts', function () { wp_enqueue_style('wugweb-card-states'); }, 30);
// Theme cards print images and icons outside core blocks; load the Image, Gallery and Icon block styles on every page so their Styles settings (Styles > Blocks > Image, Gallery, Icon) reach them.
add_action('wp_enqueue_scripts', function () { foreach (array('image', 'gallery', 'icon') as $b) { wp_enqueue_style('wp-block-' . $b); } }, 5);
add_action('enqueue_block_editor_assets', function () { wp_enqueue_script('wugweb-two-tone', get_theme_file_uri('assets/js/wugweb-two-tone.js'), array('wp-rich-text', 'wp-block-editor', 'wp-element', 'wp-i18n'), wp_get_theme()->get('Version'), true); });
add_action('wp_enqueue_scripts', function () { wp_enqueue_style('wugweb-layout-shell', get_theme_file_uri('assets/css/layout-shell.css'), array(), wp_get_theme()->get('Version')); });

add_action('init', function () {
    register_block_style('core/group', array('name' => 'stats-row', 'label' => 'Stats row'));
    register_block_style('core/group', array('name' => 'values-row', 'label' => 'Values row'));
    register_block_style('core/group', array('name' => 'team-cards', 'label' => 'Team cards grid'));
    register_block_style('core/button', array('name' => 'magnetic', 'label' => 'Magnetic pill'));
    register_block_style('core/button', array('name' => 'ghost', 'label' => 'Ghost'));
    register_block_style('core/paragraph', array('name' => 'label', 'label' => 'Label'));
    register_block_style('core/paragraph', array('name' => 'caption', 'label' => 'Caption'));
    // Two-tone title (owner, 11 Dec 2026): white at 700 with a grey part, marked with the Grey text format (wugweb-two-tone.js).
    foreach (array('core/heading', 'core/post-title', 'core/query-title') as $wb_blk) { register_block_style($wb_blk, array('name' => 'two-tone', 'label' => 'Two-tone')); }
    foreach (array('core/post-terms', 'core/tag-cloud', 'core/group', 'core/icon') as $wb_blk) { register_block_style($wb_blk, array('name' => 'chip', 'label' => 'Chip')); register_block_style($wb_blk, array('name' => 'pill', 'label' => 'Pill')); register_block_style($wb_blk, array('name' => 'blend', 'label' => 'Blend')); }
    register_block_style('core/group', array('name' => 'label', 'label' => 'Label'));
    foreach (array('primary' => 'Primary', 'secondary' => 'Secondary', 'small' => 'Small') as $wb_n => $wb_l) { register_block_style('core/button', array('name' => $wb_n, 'label' => $wb_l)); }
    register_block_style('core/group', array('name' => 'surface', 'label' => 'Surface card'));
    register_block_style('core/table', array('name' => 'comparison', 'label' => 'Comparison'));
    register_block_style('core/group', array('name' => 'callout', 'label' => 'Callout'));
    register_block_style('core/group', array('name' => 'pill-nav', 'label' => 'Morphing pill header'));
    /* Post and data block styles (CSS in assets/css/content-blocks.css). */
    foreach (array(
        'core/table'     => array('data' => 'Data', 'matrix' => 'Feature matrix', 'spec' => 'Spec sheet', 'minimal' => 'Minimal', 'bordered' => 'Bordered', 'pricing' => 'Pricing'),
        'core/quote'     => array('statement' => 'Statement', 'testimonial' => 'Testimonial'),
        'core/pullquote' => array('editorial' => 'Editorial'),
        'core/code'      => array('terminal' => 'Terminal'),
        'core/embed'     => array('framed' => 'Framed'),
        'core/gallery'   => array('slider' => 'Slider', 'circles' => 'Logo circles'),
        'core/image'     => array('circle' => 'Circle mask', 'clover' => 'Clover mask', 'logo' => 'Logo', 'mono' => 'Mono', 'fill' => 'Fill'),
        'core/list'      => array('tilted-stack' => 'Tilted stack'),
        'core/columns'   => array('rising' => 'Rising folders', 'joined' => 'Joined with plus'),
        'core/cover'     => array('tile' => 'Rounded tile'),
        'core/button'    => array('icon-pill' => 'Pill with icon'),
        'core/group'     => array('bento' => 'Bento grid', 'scroll-row' => 'Scroll row', 'link-card' => 'External link card', 'metric' => 'Metric tile', 'stat-card' => 'Number card, dark', 'value-card' => 'Value card, dark', 'cta-split' => 'CTA split card', 'notched' => 'Notched tile', 'pinned-row' => 'Pinned cards', 'folder' => 'Folder card', 'swatches' => 'Color swatches', 'glass' => 'Glass bar', 'layered' => 'Text over image', 'tile-yellow' => 'Yellow tile', 'tile-dark' => 'Dark tile', 'tile-logo' => 'Logo tile'),
        'core/heading'   => array('counter' => 'Count-up number', 'spread' => 'Spread words'),
        'core/paragraph' => array('counter' => 'Count-up number', 'chip' => 'Chip'),
    ) as $wb_blk => $wb_styles) {
        foreach ($wb_styles as $wb_n => $wb_l) { register_block_style($wb_blk, array('name' => $wb_n, 'label' => $wb_l)); }
    }
    // Pattern groups in Site Editor > Patterns (core already registers about, banner, call-to-action, contact, gallery, portfolio, query, services, team, testimonials, text).
    foreach (array('hero' => 'Hero', 'features' => 'Features', 'faq' => 'FAQ', 'wugweb-pages' => 'Page layouts', 'wugweb-charts' => 'Charts', 'wugweb-overlays' => 'Overlays', 'wugweb-data' => 'Data and results', 'wugweb-post' => 'Blog post blocks', 'careers' => 'Careers', 'events' => 'Events', 'pricing' => 'Pricing') as $wb_slug => $wb_label) {
        register_block_pattern_category($wb_slug, array('label' => $wb_label));
    }
});

require_once __DIR__ . '/inc/design-system.php';

/** Wugweb Core (merged from the former plugin). Skipped while the old plugin is still active so nothing is declared twice. */
if (!in_array('wugweb-core/wugweb-core.php', (array) get_option('active_plugins', array()), true)) {
    require_once __DIR__ . '/inc/core/bootstrap.php';
}
require_once __DIR__ . '/inc/case-study-fallback.php';
require_once __DIR__ . '/inc/seo-engine.php';
require_once __DIR__ . '/inc/faq-accordion.php';
if (is_admin()) { require_once __DIR__ . '/inc/editor-metaboxes.php'; require_once __DIR__ . '/inc/scf-field-types.php'; }
require_once __DIR__ . '/inc/a11y-names.php';
require_once __DIR__ . '/inc/editor-names.php'; // List View names: Header, Footer, sections (owner, 10 Dec 2026)
if (is_admin()) { require_once __DIR__ . '/inc/admin-registry.php'; }
require_once __DIR__ . '/inc/seo-head.php';
require_once __DIR__ . '/inc/styles-lock.php'; // Styles locked (owner, 9 Dec 2026)
require_once __DIR__ . '/inc/insightweb-site.php';
require_once __DIR__ . '/inc/core/includes/icons.php';
require_once __DIR__ . '/inc/core/includes/video.php';
require_once __DIR__ . '/inc/amplitude.php';
require_once __DIR__ . '/inc/ab-testing.php';
require_once __DIR__ . '/inc/landing-ui.php';
require_once __DIR__ . '/inc/admin-comments-hidden.php';
require_once __DIR__ . '/inc/footer-links.php'; // hide footer links to unpublished pages (owner, 11 Dec 2026)
require_once __DIR__ . '/inc/core-blocks-bridge.php'; // core-block sections keep reveal motion and unpublished-link hiding (owner, 17 Dec 2026)
require_once __DIR__ . '/inc/core-heroes.php'; // blog post, case study and page heroes as core blocks (owner, 17 Dec 2026)
require_once __DIR__ . '/inc/email-off.php'; // mailto links kept out of Cloudflare email obfuscation (owner, 18 Dec 2026)

/* Motion: GSAP (self-hosted) + the site's scroll-animations / draggable-tags / lazy-video, bundled from wugweb_site. */
add_action('wp_head', function () {
    if (is_admin()) return;
    echo '<script>document.documentElement.classList.add("js-reveal");window.__revealWatchdog=setTimeout(function(){document.documentElement.classList.remove("js-reveal")},5000);</script>' . "\n";
}, 1);
/* GSAP is loaded only on pages that still have a GSAP-driven block (sequenced/scrubbed/draggable); everything else is CSS. */
$GLOBALS['wugweb_gsap'] = false; $GLOBALS['wugweb_gsap_tags'] = false;
add_filter('render_block', function ($content, $block) {
    if ($content === '' || ($GLOBALS['wugweb_gsap'] && $GLOBALS['wugweb_gsap_tags'])) { return $content; }
    $n = isset($block['blockName']) ? (string) $block['blockName'] : '';
    if ($n === 'wugweb/service-tags' || strpos($content, 'data-tag-field') !== false) { $GLOBALS['wugweb_gsap'] = true; $GLOBALS['wugweb_gsap_tags'] = true; return $content; }
    if (!$GLOBALS['wugweb_gsap']) {
        if (in_array($n, array('wugweb/framework-loop', 'wugweb/process-timeline', 'wugweb/stat-card', 'wugweb/chart'), true)
            || strpos($content, 'data-headline') !== false
            || preg_match('/data-scroll="(bento|cardstack|assemble)"/', $content)) { $GLOBALS['wugweb_gsap'] = true; }
    }
    return $content;
}, 10, 2);
add_action('wp_enqueue_scripts', function () {
    $v = wp_get_theme()->get('Version'); $u = get_theme_file_uri('assets/js/');
    wp_enqueue_script('wugweb-video', $u . 'wugweb-video.js', array(), $v, true);
    wp_enqueue_script('wugweb-reveal', $u . 'wugweb-reveal.js', array(), $v, true);
    // Entrances as on wugweb.com (timed, once, no exit) and the Trusted by wall; takes the reveal hooks before GSAP sees them.
    wp_enqueue_script('wugweb-appear', $u . 'wugweb-appear.js', array('wugweb-reveal'), $v, true);
    wp_enqueue_style('wugweb-appear', get_theme_file_uri('assets/css/appear.css'), array('wugweb-site-shell'), $v);
    wp_enqueue_script('wugweb-media', $u . 'wugweb-media.js', array(), $v, true);
});
add_action('wp_footer', function () {
    if (empty($GLOBALS['wugweb_gsap'])) { return; }
    $v = wp_get_theme()->get('Version'); $u = get_theme_file_uri('assets/js/');
    wp_enqueue_script('gsap', $u . 'vendor/gsap.min.js', array(), '3.15.0', true);
    wp_enqueue_script('gsap-ScrollTrigger', $u . 'vendor/ScrollTrigger.min.js', array('gsap'), '3.15.0', true);
    $deps = array('gsap', 'gsap-ScrollTrigger');
    if (!empty($GLOBALS['wugweb_gsap_tags'])) {
        foreach (array('Draggable', 'Flip', 'InertiaPlugin') as $p) { wp_enqueue_script('gsap-' . $p, $u . 'vendor/' . $p . '.min.js', array('gsap'), '3.15.0', true); $deps[] = 'gsap-' . $p; }
    }
    wp_enqueue_script('wugweb-motion', $u . 'wugweb-motion.js', $deps, $v, true);
    // Block view scripts and the reveal fallback read window.gsap, so they must print after it.
    foreach (array('framework-loop', 'process-timeline', 'stat-card', 'chart', 'service-tags') as $b) {
        $h = wp_scripts()->query('wugweb-' . $b . '-view-script', 'registered');
        if ($h) { $h->deps = array_values(array_unique(array_merge($h->deps, array('gsap', 'gsap-ScrollTrigger')))); }
    }
    $r = wp_scripts()->query('wugweb-reveal', 'registered');
    if ($r) { $r->deps = array_values(array_unique(array_merge($r->deps, array('gsap')))); }
}, 1);

add_action('init', function () {
    $v = wp_get_theme()->get('Version');
    wp_register_style('wugweb-card-states', get_theme_file_uri('assets/css/card-states.css'), array(), $v);
    wp_register_style('wugweb-post-card', get_theme_file_uri('assets/css/post-card.css'), array('wugweb-card-states'), $v);
    wp_register_style('wugweb-work-card', get_theme_file_uri('assets/css/work-card.css'), array(), $v);
}, 5);

add_action('wp_head', function () { echo "<script>(function(){try{var n=performance.getEntriesByType('navigation')[0];if('scrollRestoration' in history){if(n&&n.type==='back_forward'){history.scrollRestoration='auto';}else{history.scrollRestoration='manual';if(!location.hash){window.scrollTo(0,0);}}}}catch(e){}})();</script>\n"; }, 1);

/* Inter Tight (the only typeface), self-hosted variable woff2 (weights 100-900, swap). No third-party font request. */
function wugweb_font_face_css() {
    $u = 'https://cdn.wugweb.com/assets/site/global/fonts/';
    $latin = 'U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD';
    $ext = 'U+0100-02BA,U+02BD-02C5,U+02C7-02CC,U+02CE-02D7,U+02DD-02FF,U+0304,U+0308,U+0329,U+1D00-1DBF,U+1E00-1E9F,U+1EF2-1EFF,U+2020,U+20A0-20AB,U+20AD-20C0,U+2113,U+2C60-2C7F,U+A720-A7FF';
    $face = function ($file, $style, $range) use ($u) {
        return '@font-face{font-family:"Inter Tight";font-style:' . $style . ';font-weight:100 900;font-display:swap;src:url("' . esc_url($u . $file) . '") format("woff2");unicode-range:' . $range . '}';
    };
    return $face('inter-tight-normal-latin.woff2', 'normal', $latin) . $face('inter-tight-normal-latin-ext.woff2', 'normal', $ext) . $face('inter-tight-italic-latin.woff2', 'italic', $latin);
}
function wugweb_register_fonts() {
    wp_register_style('wugweb-inter-tight', false, array(), null);
    wp_add_inline_style('wugweb-inter-tight', wugweb_font_face_css());
    wp_enqueue_style('wugweb-inter-tight');
}
add_action('wp_enqueue_scripts', 'wugweb_register_fonts', 1);
add_action('enqueue_block_editor_assets', 'wugweb_register_fonts');
add_action('wp_head', function () {
    echo '<link rel="preload" href="' . esc_url('https://cdn.wugweb.com/assets/site/global/fonts/inter-tight-normal-latin.woff2') . '" as="font" type="font/woff2" crossorigin>' . "\n";
}, 1);
