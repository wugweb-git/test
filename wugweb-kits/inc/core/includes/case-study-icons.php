<?php
/**
 * Case study icon and link enhancements (owner, 28 Dec 2026):
 * - Lucide system icons inlined from assets/icons/sprite.svg (no external <use> dependency) on main section headings
 *   (Challenges, Solutions, Impact/outcome, Philosophy, Styles, About and matching other titles) and hero meta rows.
 * - Client logo beside the Client value, brand logos on Platform and Tool rows, Live website link with globe + arrow.
 * - Published row with calendar icon, external-link arrows on external text links, and styled AI summary / Markdown row.
 */
defined('ABSPATH') || exit;

/** Map of sprite symbol id => inner SVG markup (cached per request). */
function wugweb_cs_icon_symbols() {
    static $map = null;
    if ($map === null) {
        $map = array();
        $f = get_theme_file_path('assets/icons/sprite.svg');
        if (is_readable($f)) {
            preg_match_all('#<symbol\s+id="([^"]+)"[^>]*>(.*?)</symbol>#s', (string) file_get_contents($f), $m, PREG_SET_ORDER);
            foreach ($m as $row) { $map[$row[1]] = trim($row[2]); }
        }
    }
    return $map;
}

/** Inline Lucide <svg> for a known sprite symbol (empty string for unknown names). */
function wugweb_cs_icon_svg($name, $size = 18, $class = 'cs-svg-ico') {
    $symbols = wugweb_cs_icon_symbols();
    $name = (string) $name;
    if ($name === '' || !isset($symbols[$name])) return '';
    return '<svg class="' . esc_attr($class) . '" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $symbols[$name] . '</svg>';
}

/** Section icon name from layout-alt section kind, falling back to title keywords for 'other' sections. */
function wugweb_cs_section_icon_name($kind, $title) {
    $byKind = array('about' => 'briefcase', 'challenges' => 'circle-alert', 'solutions' => 'workflow', 'outcome' => 'chart-bar', 'philosophy' => 'lightbulb', 'styles' => 'palette');
    if (isset($byKind[$kind])) return $byKind[$kind];
    $t = strtolower(html_entity_decode((string) $title, ENT_QUOTES));
    $map = array(
        'impact|result|outcome' => 'chart-bar',
        'challenge|problem' => 'circle-alert',
        'solution|approach' => 'workflow',
        'research|insight' => 'search',
        'philosophy|idea' => 'lightbulb',
        'style|visual' => 'palette',
        'about|overview|brief' => 'briefcase',
        'goal|objective' => 'target',
        'award|recognition' => 'award',
        'tech|stack|tool' => 'code',
        'strategy|process|method' => 'compass',
        'testimonial|feedback|review' => 'message-circle',
        'faq|frequently asked|questions' => 'circle-help',
    );
    foreach ($map as $re => $icon) { if (preg_match('/' . $re . '/', $t)) return $icon; }
    return '';
}

/** Inner HTML of a section <h2>: icon chip + title span, or plain escaped title when no icon matches. */
function wugweb_cs_section_heading_inner($kind, $title) {
    $svg = wugweb_cs_icon_svg(wugweb_cs_section_icon_name($kind, $title), 19);
    if ($svg === '') return esc_html($title);
    return '<span class="cs-h2-flex"><span class="cs-sec-icon" aria-hidden="true">' . $svg . '</span><span class="cs-sec-title">' . esc_html($title) . '</span></span>';
}

/** Lucide icon for a case study's industry / sector, using the term's Lucide icon name where it exists in the sprite. */
function wugweb_cs_industry_icon_name($post_id) {
    $symbols = wugweb_cs_icon_symbols();
    foreach (array('industry', 'sector') as $tax) {
        $terms = get_the_terms((int) $post_id, $tax);
        if (!$terms || is_wp_error($terms)) continue;
        foreach ($terms as $t) {
            $v = trim((string) get_term_meta($t->term_id, 'wugweb_icon_path', true));
            if ($tax === 'sector' && $v === '') $v = trim((string) get_term_meta($t->term_id, 'wugweb_sector_icon', true));
            if ($v !== '' && isset($symbols[$v])) return $v;
        }
    }
    return 'building-2';
}

/** Brand <img> tag for a tool/platform/client icon URL. */
function wugweb_cs_brand_img($url, $size = 18) {
    $url = trim((string) $url);
    if ($url === '' || !preg_match('#^https?://#i', $url)) return '';
    return '<img class="cs-brand-ico" src="' . esc_url($url) . '" alt="" width="' . (int) $size . '" height="' . (int) $size . '" loading="lazy" decoding="async">';
}

/** Icon span for a hero meta label (empty string for labels without a mapped icon). */
function wugweb_cs_meta_label_icon($label, $post_id) {
    $l = strtolower(trim((string) $label));
    $wrap = function ($svg) { return $svg !== '' ? '<span class="cs-meta-ico" aria-hidden="true">' . $svg . '</span>' : ''; };
    if ($l === 'client') {
        $logo = function_exists('wugweb_cs_client_logo') ? wugweb_cs_client_logo($post_id) : '';
        $img = wugweb_cs_brand_img($logo, 22);
        if ($img !== '') return '<img class="cs-meta-logo" src="' . esc_url($logo) . '" alt="" loading="lazy" decoding="async">';
        return $wrap(wugweb_cs_icon_svg('briefcase', 18));
    }
    $byLabel = array(
        'industry' => wugweb_cs_industry_icon_name($post_id),
        'disciplines' => 'palette', 'category' => 'layout-dashboard', 'partner' => 'share-2',
        'team' => 'users', 'year' => 'calendar', 'timeline' => 'clock', 'country' => 'map-pin',
        'special thanks' => 'sparkles', 'live' => 'globe', 'live url' => 'globe', 'live website' => 'globe',
        'prototype' => 'code', 'platform' => 'code', 'platforms' => 'code', 'tools' => 'code',
    );
    if (!isset($byLabel[$l])) return '';
    return $wrap(wugweb_cs_icon_svg($byLabel[$l], 18));
}

/** Append a small arrow-up-right icon to external text links (skips internal hosts, AI summary links and image-only links). */
function wugweb_cs_external_arrows($html) {
    if (strpos($html, 'href=') === false) return $html;
    return (string) preg_replace_callback('#<a\s+([^>]*?)href="(https?://[^"]+)"([^>]*)>(.*?)</a>#s', function ($m) {
        $attrs = $m[1] . $m[3];
        if (strpos($attrs, 'ai-link') !== false || strpos($m[4], 'cs-ext-arrow') !== false) return $m[0];
        if (trim(wp_strip_all_tags($m[4])) === '') return $m[0];
        $host = strtolower((string) wp_parse_url(html_entity_decode($m[2], ENT_QUOTES), PHP_URL_HOST));
        if (in_array($host, array('test.wugweb.com', 'www.test.wugweb.com', 'wugweb.com', 'www.wugweb.com', 'cdn.wugweb.com'), true)) return $m[0];
        $arrow = '<span class="cs-ext-arrow" aria-hidden="true">' . wugweb_cs_icon_svg('arrow-up-right', 12) . '</span>';
        return '<a ' . $m[1] . 'href="' . $m[2] . '"' . $m[3] . '>' . $m[4] . $arrow . '</a>';
    }, $html);
}

/** One meta row matching the hero pattern's group/paragraph structure. */
function wugweb_cs_meta_row_html($label, $value_html) {
    return '<div class="wp-block-group hide-if-empty is-layout-flow wp-block-group-is-layout-flow"><p class="meta-label wp-block-paragraph">' . esc_html($label) . '</p><p class="meta-value wp-block-paragraph">' . $value_html . '</p></div>';
}

add_action('wp_enqueue_scripts', function () {
    if (is_singular(array('case_study', 'post'))) {
        $f = 'assets/css/case-study-icons.css';
        wp_enqueue_style('wugweb-cs-icons', get_theme_file_uri($f), array(), (string) filemtime(get_theme_file_path($f)));
    }
});

add_filter('render_block', function ($html, $block, $instance = null) {
    if (is_admin() || wp_is_json_request() || !is_singular('case_study')) return $html;
    $name = (string) ($block['blockName'] ?? '');
    $class = ' ' . (string) ($block['attrs']['className'] ?? '') . ' ';
    $pid = ($instance instanceof WP_Block && !empty($instance->context['postId'])) ? (int) $instance->context['postId'] : (int) get_queried_object_id();
    if ($pid <= 0 || get_post_type($pid) !== 'case_study') return $html;

    if ($name === 'core/paragraph' && strpos($class, ' meta-value ') !== false) {
        $label = (string) ($block['attrs']['metadata']['bindings']['content']['args']['label'] ?? '');
        $pre = wugweb_cs_meta_label_icon($label, $pid);
        if ($pre !== '') {
            $html = preg_replace_callback('#^(<p\b[^>]*>)#', function ($m) use ($pre) { return $m[1] . $pre; }, $html, 1);
        }
        return wugweb_cs_external_arrows($html);
    }

    if (($name === 'core/paragraph' || $name === 'core/list') && strpos($class, ' ai-links ') === false) {
        return wugweb_cs_external_arrows($html);
    }

    if ($name === 'core/group' && strpos($class, ' work-meta ') !== false) {
        static $extras_done = false;
        if ($extras_done || strpos($html, '>Published<') !== false) return $html;
        $extras_done = true;
        $rows = '';
        // Published date
        $pubIcon = wugweb_cs_icon_svg('calendar', 18);
        $rows .= wugweb_cs_meta_row_html('Published', '<span class="cs-meta-ico" aria-hidden="true">' . $pubIcon . '</span>' . esc_html(get_the_date('j M Y', $pid)));

        // Platform chips (brand icon when a matching platform/tool term has a logo, Lucide icon otherwise)
        $platforms = array();
        $rawPlat = (string) get_post_meta($pid, 'wugweb_cs_platform', true);
        foreach (preg_split('/\s*,\s*/', $rawPlat, -1, PREG_SPLIT_NO_EMPTY) as $nm) {
            $nm = trim($nm);
            if ($nm !== '' && $nm !== '—' && $nm !== '–' && $nm !== '-' && !in_array(strtolower($nm), array_map('strtolower', $platforms), true)) $platforms[] = $nm;
        }
        $pt = get_the_terms($pid, 'platform');
        if (is_array($pt)) {
            foreach ($pt as $term) {
                if (!in_array(strtolower($term->name), array_map('strtolower', $platforms), true)) $platforms[] = html_entity_decode($term->name, ENT_QUOTES);
            }
        }
        if ($platforms) {
            $chips = ''; $n = 0;
            foreach ($platforms as $nm) {
                if (++$n > 4) break;
                $img = function_exists('wugweb_tool_icon_by_name') ? wugweb_cs_brand_img(wugweb_tool_icon_by_name($nm), 18) : '';
                $lead = $img !== '' ? $img : wugweb_cs_icon_svg('layout-dashboard', 16);
                $chips .= '<span class="cs-plat-chip">' . $lead . '<span>' . esc_html(html_entity_decode($nm, ENT_QUOTES)) . '</span></span>';
            }
            $rows .= wugweb_cs_meta_row_html('Platform', '<span class="cs-plat-wrap">' . $chips . '</span>');
        }

        // Tool stack brand chips from the tool taxonomy
        $tt = get_the_terms($pid, 'tool');
        if (is_array($tt) && $tt) {
            $tChips = ''; $tn = 0;
            foreach ($tt as $term) {
                if (++$tn > 5) break;
                $u = function_exists('wugweb_icon_url') ? wugweb_icon_url('term', $term->term_id) : '';
                $img = wugweb_cs_brand_img($u, 18);
                $lead = $img !== '' ? $img : wugweb_cs_icon_svg('code', 16);
                $tChips .= '<span class="cs-plat-chip">' . $lead . '<span>' . esc_html(html_entity_decode($term->name, ENT_QUOTES)) . '</span></span>';
            }
            $rows .= wugweb_cs_meta_row_html('Tools', '<span class="cs-plat-wrap">' . $tChips . '</span>');
        }

        // Live website row when a real URL exists (placeholders like "—" skipped)
        $live = trim((string) get_post_meta($pid, 'wugweb_cs_live_url', true));
        if ($live === '' || $live === '—' || $live === '–' || $live === '-') $live = trim((string) get_post_meta($pid, 'wugweb_cs_project_url', true));
        if (preg_match('#^https?://#i', $live)) {
            $host = preg_replace('#^www\.#i', '', (string) wp_parse_url($live, PHP_URL_HOST));
            $link = '<a href="' . esc_url($live) . '" target="_blank" rel="noopener noreferrer">' . esc_html($host) . '</a>';
            $val = '<span class="cs-meta-ico" aria-hidden="true">' . wugweb_cs_icon_svg('globe', 18) . '</span>' . $link . '<span class="cs-ext-arrow" aria-hidden="true">' . wugweb_cs_icon_svg('arrow-up-right', 12) . '</span>';
            $rows .= wugweb_cs_meta_row_html('Live website', $val);
        }
        return $html . $rows;
    }
    return $html;
}, 20, 3);
