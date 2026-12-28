<?php
/** Global sections (BaseLayout.astro): the sectors showcase and blog teaser sit above the final CTA on most pages.
 *  Blocks in the footer part carry className "is-global"; this decides per page whether each one renders. */
defined('ABSPATH') || exit;
function wugweb_global_sections_for_page() {
    $slug = is_page() ? (string) get_post_field('post_name', get_queried_object_id()) : '';
    $none = array('privacy-policy', 'terms-of-use', 'refund-policy', 'cookie-policy', 'industries', 'contact-us'); // no sections, no CTA; contact-us: the form is the one call to action, no blog teaser or Request Quote band (owner, 18 Dec 2026)
    $teaser_only = array('thank-you', 'offline', 'contact-error', 'page-not-found', 'page-not-found-alt', 'subscription'); // subscription: landing page, no sectors grid (UAT has none, 6 Dec 2026)
    if (is_front_page() || is_home() && false) return array('sectors' => false, 'teaser' => true, 'cta' => true); // home carries its own industries section; the blog section comes from the global part
    if (in_array($slug, $none, true)) return array('sectors' => false, 'teaser' => false, 'cta' => false);
    // Reading and browsing surfaces: the blog index and everything that lists or shows posts already is the blog, so the teaser would repeat it; the sectors showcase is off-topic there.
    $blog_surface = $slug === 'blog' || is_home() || is_singular('post') || is_category() || is_tag() || is_author() || is_date() || is_search();
    if ($blog_surface) return array('sectors' => false, 'teaser' => false, 'cta' => true);
    // Utility pages: a map of the site needs neither section.
    if ($slug === 'sitemap') return array('sectors' => false, 'teaser' => false, 'cta' => true);
    // Industry-led surfaces: the work listing, a single case study and the industry/sector/discipline archives are already organised by industry, so the sectors showcase would repeat it. The blog teaser stays.
    if (is_post_type_archive('case_study') || is_singular('case_study') || is_tax(array('industry', 'sector', 'discipline'))) return array('sectors' => false, 'teaser' => true, 'cta' => true);
    if (is_404() || in_array($slug, $teaser_only, true)) return array('sectors' => false, 'teaser' => true, 'cta' => true);
    return array('sectors' => true, 'teaser' => true, 'cta' => true);
}
add_filter('render_block', function ($html, $block) {
    $name = $block['blockName'] ?? '';
    if (!in_array($name, array('wugweb/industries-served', 'wugweb/recent-thoughts', 'wugweb/cta-band'), true)) return $html;
    $global = strpos((string) ($block['attrs']['className'] ?? ''), 'is-global') !== false;
    static $in_content = array();
    // A page that renders its own copy of one of these (service pages: teaser, industries, closing CTA) drops the footer's global one: no duplicate section or ids.
    if (!$global) { $in_content[$name] = true; return $html; }
    if (!empty($in_content[$name])) return '';
    $r = wugweb_global_sections_for_page();
    $key = $name === 'wugweb/industries-served' ? 'sectors' : ($name === 'wugweb/recent-thoughts' ? 'teaser' : 'cta');
    return $r[$key] ? $html : '';
}, 10, 2);

/** Primary nav: mark the current section (SiteHeader.astro isActive: exact or prefix match). */
function wugweb_mark_active_nav($html) {
    if (strpos($html, 'id="site-nav"') === false) return $html;
    $path = trailingslashit((string) wp_parse_url(add_query_arg(array()), PHP_URL_PATH));
    $extra = array();
    $is_on = function ($url) use ($path, $extra) {
        $href = str_replace('/our-work/', '/work/', trailingslashit((string) wp_parse_url($url, PHP_URL_PATH)));
        $on = $path === $href || strpos($path, $href) === 0 && $href !== '/';
        foreach ($extra[$href] ?? array() as $alt) { if (strpos($path, $alt) === 0) $on = true; }
        return $on;
    };
    $html = preg_replace_callback('#<a href="([^"]+)" class="nav-link">#', function ($m) use ($is_on) {
        return $is_on($m[1]) ? '<a href="' . $m[1] . '" class="nav-link is-active" aria-current="page">' : $m[0];
    }, $html);
    // Header menu as a core Navigation block (owner, 18 Dec 2026): same rule, on the block's links.
    return preg_replace_callback('#<a class="wp-block-navigation-item__content"([^>]*?)\shref="([^"]+)"([^>]*)>#', function ($m) use ($is_on) {
        if (!$is_on($m[2])) return $m[0];
        $rest = $m[1] . ' href="' . $m[2] . '"' . $m[3];
        return '<a class="wp-block-navigation-item__content is-active"' . $rest . (strpos($rest, 'aria-current') === false ? ' aria-current="page"' : '') . '>';
    }, $html);
}
add_filter('render_block_core/html', 'wugweb_mark_active_nav');
// The header part can be saved as non-html blocks in the database; mark the active link on the whole part too.
add_filter('render_block_core/template-part', 'wugweb_mark_active_nav');

/** Editable copy: every wugweb/* block gets a `copy` attribute { original: replacement } edited in the "Text & links" panel (assets/js/wugweb-copy-editor.js). */
add_filter('register_block_type_args', function ($args, $name) {
    if (strpos($name, 'wugweb/') !== 0) return $args;
    $args['attributes'] = isset($args['attributes']) ? $args['attributes'] : array();
    if (!isset($args['attributes']['copy'])) $args['attributes']['copy'] = array('type' => 'object', 'default' => new stdClass());
    return $args;
}, 10, 2);
add_filter('render_block', function ($html, $block) {
    $name = $block['blockName'] ?? '';
    $copy = $block['attrs']['copy'] ?? null;
    if (strpos($name, 'wugweb/') !== 0 || empty($copy) || !is_array($copy) || $html === '') return $html;
    $norm = function ($s) { return trim(preg_replace('/\s+/', ' ', html_entity_decode((string) $s, ENT_QUOTES))); };
    $html = preg_replace_callback('#>([^<>]+)<#', function ($m) use ($copy, $norm) {
        $t = $norm($m[1]); if ($t === '' || !array_key_exists($t, $copy)) return $m[0];
        return '>' . esc_html((string) $copy[$t]) . '<';
    }, $html);
    $html = preg_replace_callback('#href="([^"]*)"#', function ($m) use ($copy) {
        $h = html_entity_decode($m[1], ENT_QUOTES); return array_key_exists($h, $copy) ? 'href="' . esc_url((string) $copy[$h]) . '"' : $m[0];
    }, $html);
    $html = preg_replace_callback('#<a\b[^>]*\shref="([^"]*)"[^>]*>#i', function ($m) use ($copy) {
        $h = html_entity_decode($m[1], ENT_QUOTES);
        if (!isset($copy['aria:' . $h]) || $copy['aria:' . $h] === '') return $m[0];
        $tag = preg_replace('#\saria-label="[^"]*"#i', '', $m[0]);
        return preg_replace('#^<a\b#i', '<a aria-label="' . esc_attr((string) $copy['aria:' . $h]) . '"', $tag, 1);
    }, $html);
    $html = preg_replace_callback('#<img\b[^>]*>#i', function ($m) use ($copy) {
        $tag = $m[0];
        if (!preg_match('#\ssrc="([^"]*)"#i', $tag, $sm)) return $tag;
        $src = html_entity_decode($sm[1], ENT_QUOTES);
        if (isset($copy['src:' . $src]) && $copy['src:' . $src] !== '') {
            $tag = preg_replace('#\ssrc="[^"]*"#i', ' src="' . esc_url((string) $copy['src:' . $src]) . '"', $tag, 1);
            $tag = preg_replace('#\s(srcset|sizes)="[^"]*"#i', '', $tag);
        }
        if (array_key_exists('alt:' . $src, $copy)) {
            $alt = ' alt="' . esc_attr((string) $copy['alt:' . $src]) . '"';
            $tag = preg_match('#\salt="[^"]*"#i', $tag) ? preg_replace('#\salt="[^"]*"#i', $alt, $tag, 1) : preg_replace('#<img#i', '<img' . $alt, $tag, 1);
        }
        return $tag;
    }, $html);
    return $html;
}, 20, 2);
add_action('enqueue_block_editor_assets', function () {
    wp_enqueue_script('wugweb-copy-editor', get_theme_file_uri('assets/js/wugweb-copy-editor.js'), array('wp-hooks', 'wp-element', 'wp-components', 'wp-block-editor', 'wp-api-fetch', 'wp-data'), wp_get_theme()->get('Version'), true);
});

/** Site Identity logo: header/footer logo images follow the Site Identity logo when one is set (the DB header part keeps its theme-asset fallback). */
add_filter('render_block', function ($html, $block) {
    if (strpos($html, 'site-logo-img') === false) return $html;
    $id = (int) get_option('site_logo') ?: (int) get_theme_mod('custom_logo');
    if (!$id) return $html;
    $src = wp_get_attachment_image_url($id, 'full');
    if (!$src) return $html;
    return preg_replace_callback('#<img\b[^>]*site-logo-img[^>]*>#', function ($m) use ($src) {
        return preg_replace('#\ssrc="[^"]*"#', ' src="' . esc_url($src) . '"', $m[0], 1);
    }, $html);
}, 25, 2);

/** Layout shell (docs/layout-shell.md): one skip link targeting #main; main landmark id/tabindex/aria-label; scroll flow + per-section index. */
add_action('init', function () {
    remove_action('wp_footer', 'the_block_template_skip_link');
    remove_action('wp_enqueue_scripts', 'wp_enqueue_block_template_skip_link');
}, 20);
// No skip link (owner, 19 Dec 2026: governance rule stands, never re-add it). WP core's is removed above; the landmarks (header, nav, main, footer) cover bypass.
add_filter('render_block_core/group', function ($html, $block) {
    if (($block['attrs']['tagName'] ?? '') !== 'main' || !preg_match('#^\s*<main\b[^>]*>#', $html, $om)) return $html;
    $title = is_singular() ? get_the_title() : (is_search() ? __('Search results', 'wugweb-kits') : (is_404() ? __('Page not found', 'wugweb-kits') : wp_strip_all_tags(get_the_archive_title())));
    if ($title === '') $title = get_bloginfo('name');
    $parts = preg_split('#(</?section\b[^>]*>)#i', $html, -1, PREG_SPLIT_DELIM_CAPTURE);
    $depth = 0; $n = 0; $ids = array();
    foreach ($parts as $i => $p) {
        if (!preg_match('#^<(/?)section\b#i', $p, $sm)) continue;
        if ($sm[1] === '/') { $depth = max(0, $depth - 1); continue; }
        if ($depth === 0) {
            $n++;
            if (preg_match('#\sid="([^"]+)"#', $p, $im)) $ids[] = $im[1];
            else { $ids[] = 'section-' . $n; $p = preg_replace('#^<section\b#i', '<section id="section-' . $n . '"', $p); }
            $parts[$i] = preg_replace('#^<section\b#i', '<section data-scroll-index="' . $n . '"', $p);
        }
        $depth++;
    }
    $html = implode('', $parts);
    $open = ltrim($om[0]);
    $new = preg_replace('#\s(id|tabindex|aria-label|data-scroll-flow)="[^"]*"#', '', $open);
    $new = preg_replace('#^<main\b#', '<main id="main" tabindex="-1" aria-label="' . esc_attr($title) . '"' . ($ids ? ' data-scroll-flow="' . esc_attr(implode(' ', $ids)) . '"' : ''), $new);
    return preg_replace('#^\s*<main\b[^>]*>#', addcslashes($new, '\\$'), $html, 1);
}, 10, 2);

/** Bare Default page canvas (owner, 28 Dec 2026): templates/page.html outputs only post-content so a Page can hold
 *  its own flat block canvas (like Framer/Webflow), including its own header/footer template-part blocks when wanted.
 *  Keeps proper HTML landmarks either way: wraps the middle in <main id="main"> when header+footer blocks are in content,
 *  or supplies the standard header/main/footer shell for a plain Default page that has no header/footer blocks inside. */
add_filter('the_content', function ($html) {
    static $done = false;
    if ($done || is_admin() || wp_is_json_request() || !is_singular('page') || is_front_page()) return $html;
    $slug_tpl = get_page_template_slug(get_the_ID());
    if ($slug_tpl && $slug_tpl !== 'default') return $html;
    $done = true;
    $header_end = strpos($html, '</header>');
    $footer_pos = strpos($html, '<footer');
    if ($header_end !== false && $footer_pos !== false && $footer_pos > $header_end) {
        $header_end += strlen('</header>');
        $wrap = strrpos(substr($html, 0, $footer_pos), '<div class="wp-block-template-part">');
        $close_at = ($wrap !== false && $wrap > $header_end) ? $wrap : $footer_pos;
        return substr($html, 0, $header_end)
            . '<main id="main" tabindex="-1">'
            . substr($html, $header_end, $close_at - $header_end)
            . '</main>'
            . substr($html, $close_at);
    }
    return do_blocks('<!-- wp:template-part {"slug":"header","tagName":"header","theme":"wugweb-kits"} /-->')
        . '<main id="main" tabindex="-1">' . $html . '</main>'
        . do_blocks('<!-- wp:template-part {"slug":"footer","tagName":"div","theme":"wugweb-kits"} /--> ');
}, 12);

/** Site ownership tags read from the raw HTML by crawlers (they do not run GTM). Pinterest domain claim. */
add_action('wp_head', function () {
    if (is_admin() || is_feed() || is_embed()) return;
    echo '<meta name="p:domain_verify" content="fca21866221876212abe76a0433230d7">' . "\n";
}, 1);

/** Consent Mode default, before GTM or any Google tag loads: analytics denied until the visitor accepts (wugweb_cookie_consent_v1), ads always denied. The banner's view.js sends the update. */
add_action('wp_head', function () {
    if (is_admin() || is_feed() || is_embed()) return;
    echo "<script id=\"wugweb-consent-default\">window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}(function(){var a='denied';try{var c=JSON.parse(localStorage.getItem('wugweb_cookie_consent_v1')||'null');if(c&&c.analytics)a='granted';}catch(e){}gtag('consent','default',{analytics_storage:a,ad_storage:a,ad_user_data:a,ad_personalization:a});})();</script>\n";
}, -1000);

/** Cookie consent: render the banner + modal in the footer; hold analytics scripts (Site Kit / gtag) until consent (view.js releases them). */
add_action('wp_footer', function () {
    if (is_admin() || is_feed() || is_embed()) return;
    echo do_blocks('<!-- wp:wugweb/cookie-consent /-->'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup; every block escapes its own output 
}, 5);
add_action('template_redirect', function () {
    if (is_admin() || is_feed() || is_embed() || wp_doing_ajax() || (defined('REST_REQUEST') && REST_REQUEST) || is_customize_preview()) return;
    ob_start(function ($html) {
        if (stripos($html, '</html>') === false) return $html;
        return preg_replace_callback('#<script\b([^>]*)>(.*?)</script>#is', function ($m) {
            $attrs = $m[1]; $body = $m[2];
            $isGa = preg_match('#\bsrc=["\'][^"\']*(googletagmanager\.com|google-analytics\.com)#i', $attrs)
                || preg_match('#\bid=["\']google_gtagjs#i', $attrs)
                || (stripos($body, 'gtag(') !== false && stripos($body, 'dataLayer') !== false && stripos($body, 'wugweb_cookie') === false);
            if (!$isGa) return $m[0];
            $attrs = preg_replace('#\stype=["\'][^"\']*["\']#i', '', $attrs);
            return '<script type="text/plain" data-wugweb-consent="analytics"' . $attrs . '>' . $body . '</script>';
        }, $html);
    });
}, 1);

/** Cache busting: every theme-served CSS/JS (blocks' style/view/edit, assets/) is versioned by the file's mtime, not block.json's static version. */
$wugweb_bust = function ($src) {
    if (!is_string($src) || $src === '') return $src;
    $base = get_theme_file_uri('');
    $base = rtrim($base, '/') . '/';
    $clean = strtok($src, '?');
    if (strpos($clean, $base) !== 0) return $src;
    $file = get_theme_file_path(substr($clean, strlen($base)));
    if (!is_file($file)) return $src;
    return add_query_arg('ver', filemtime($file), $clean);
};
add_filter('style_loader_src', $wugweb_bust, 20);
add_filter('script_loader_src', $wugweb_bust, 20);


/** /our-work/ is retired: /work/ is the one case-study listing. 301 keeps path remainder and query string. */
add_action('template_redirect', function () {
    $path = (string) wp_parse_url(isset($_SERVER['REQUEST_URI']) ? wp_unslash($_SERVER['REQUEST_URI']) : '', PHP_URL_PATH);
    if (!preg_match('#^/our-work(/.*)?$#', $path, $m)) return;
    $rest = isset($m[1]) ? $m[1] : '/';
    $q = (string) wp_parse_url(wp_unslash($_SERVER['REQUEST_URI']), PHP_URL_QUERY);
    wp_safe_redirect(home_url('/work' . ($rest === '' ? '/' : $rest)) . ($q !== '' ? '?' . $q : ''), 301);
    exit;
}, 1);
/** Any remaining /our-work/ link in stored content (header/footer parts, patterns, blocks) renders as /work/. */
add_filter('render_block', function ($html) {
    return is_string($html) && strpos($html, '/our-work') !== false ? preg_replace('#(href=["\'](?:https?://[^"\'/]+)?)/our-work(/|["\'?\#])#', '$1/work$2', $html) : $html;
}, 99);
/** Core sitemap: the retired our-work page out, the /work/ listing in. */
add_filter('wp_sitemaps_posts_query_args', function ($args, $type) {
    if ($type !== 'page') return $args;
    $pg = get_page_by_path('our-work');
    if ($pg) { $args['post__not_in'] = array_merge((array) ($args['post__not_in'] ?? array()), array((int) $pg->ID)); }
    return $args;
}, 10, 2);
add_filter('wp_sitemaps_posts_entry', function ($entry, $post) {
    if ($post && $post->post_type === 'page' && $post->post_name === 'our-work') { $entry['loc'] = home_url('/work/'); }
    return $entry;
}, 10, 2);
/** Rank Math sitemap (the one robots.txt lists): same swap, so /work/ is listed and the redirecting /our-work/ is not. */
add_filter('rank_math/sitemap/entry', function ($url, $type, $post) {
    if (is_array($url) && !empty($url['loc']) && is_object($post) && ($post->post_type ?? '') === 'page' && ($post->post_name ?? '') === 'our-work') {
        $url['loc'] = preg_replace('#/our-work/?$#', '/work/', (string) $url['loc']);
    }
    return $url;
}, 10, 3);

/** The footer template part is already a <footer> (the page's contentinfo); an inner role="contentinfo" would be a second landmark. */
add_filter('render_block_core/template-part', function ($html) { return strpos($html, 'role="contentinfo"') === false ? $html : str_replace(' role="contentinfo"', '', $html); });
