<?php
/**
 * Case study section icons, hero meta icons/chips and external link arrows (owner, 28 Dec 2026).
 * Reuses existing theme classes and the existing service-impact-bento block stylesheet (bento-tile / bento-tag / bento-values-grid).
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
        'impact|result|outcome' => 'chart-bar', 'challenge|problem' => 'circle-alert', 'solution|approach' => 'workflow',
        'research|insight' => 'search', 'philosophy|idea' => 'lightbulb', 'style|visual' => 'palette',
        'about|overview|brief' => 'briefcase', 'goal|objective' => 'target', 'award|recognition' => 'award',
        'tech|stack|tool' => 'code', 'strategy|process|method' => 'compass', 'testimonial|feedback|review' => 'message-circle',
        'faq|frequently asked|questions' => 'circle-help',
    );
    foreach ($map as $re => $icon) { if (preg_match('/' . $re . '/', $t)) return $icon; }
    return '';
}

/** Short tag label for bento cards in a section kind (matches About values bento tag pill pattern). */
function wugweb_cs_bento_tag_label($kind) {
    $labels = array('about' => 'Overview', 'challenges' => 'Challenge', 'solutions' => 'Approach', 'outcome' => 'Impact', 'philosophy' => 'Insight', 'styles' => 'Visual');
    return $labels[$kind] ?? 'Detail';
}

/** Inner HTML of a section <h2>: inline Lucide icon + title. */
function wugweb_cs_section_heading_inner($kind, $title) {
    $svg = wugweb_cs_icon_svg(wugweb_cs_section_icon_name($kind, $title), 20, 'cs-h2-ico');
    return $svg !== '' ? $svg . esc_html($title) : esc_html($title);
}

/** Brand <img> for a tool/platform icon URL (16px chip icon). */
function wugweb_cs_brand_img($url, $size = 16) {
    $url = trim((string) $url);
    if ($url === '' || !preg_match('#^https?://#i', $url)) return '';
    return '<img src="' . esc_url($url) . '" alt="" width="' . (int) $size . '" height="' . (int) $size . '" loading="lazy" decoding="async">';
}

/** Icon span for a non-empty hero meta label (never called on empty value text). */
function wugweb_cs_meta_label_icon($label, $post_id) {
    $l = strtolower(trim((string) $label));
    if ($l === 'client') {
        $logo = function_exists('wugweb_cs_client_logo') ? wugweb_cs_client_logo($post_id) : '';
        if ($logo !== '' && preg_match('#^https?://#i', $logo)) {
            return '<img src="' . esc_url($logo) . '" alt="" loading="lazy" decoding="async" class="cs-client-mark" style="height:20px;width:auto;max-width:64px;object-fit:contain;vertical-align:-5px;margin-right:8px">';
        }
        return '<span class="cs-meta-ico" aria-hidden="true">' . wugweb_cs_icon_svg('briefcase', 16) . '</span>';
    }
    $symbols = wugweb_cs_icon_symbols();
    $icon = '';
    if ($l === 'industry') {
        foreach (array('industry', 'sector') as $tax) {
            $terms = get_the_terms((int) $post_id, $tax);
            if (!$terms || is_wp_error($terms)) continue;
            foreach ($terms as $t) {
                $v = trim((string) get_term_meta($t->term_id, 'wugweb_icon_path', true));
                if ($tax === 'sector' && $v === '') $v = trim((string) get_term_meta($t->term_id, 'wugweb_sector_icon', true));
                if ($v !== '' && isset($symbols[$v])) { $icon = $v; break 2; }
            }
        }
        if ($icon === '') $icon = 'building-2';
    }
    $byLabel = array(
        'disciplines' => 'palette', 'category' => 'layout-dashboard', 'partner' => 'share-2',
        'team' => 'users', 'year' => 'calendar', 'timeline' => 'clock', 'country' => 'map-pin', 'special thanks' => 'sparkles',
    );
    if ($icon === '' && isset($byLabel[$l])) $icon = $byLabel[$l];
    return $icon !== '' ? '<span class="cs-meta-ico" aria-hidden="true">' . wugweb_cs_icon_svg($icon, 16) . '</span>' : '';
}

/** Append a small arrow-up-right icon to external text links (skips internal hosts, AI links and image-only links). */
function wugweb_cs_external_arrows($html) {
    if (strpos($html, 'href=') === false) return $html;
    return (string) preg_replace_callback('#<a\s+([^>]*?)href="(https?://[^"]+)"([^>]*)>(.*?)</a>#s', function ($m) {
        if (strpos($m[1] . $m[3], 'ai-link') !== false || strpos($m[4], 'cs-ext-arrow') !== false) return $m[0];
        if (trim(wp_strip_all_tags($m[4])) === '') return $m[0];
        $host = strtolower((string) wp_parse_url(html_entity_decode($m[2], ENT_QUOTES), PHP_URL_HOST));
        if (in_array($host, array('test.wugweb.com', 'www.test.wugweb.com', 'wugweb.com', 'www.wugweb.com', 'cdn.wugweb.com'), true)) return $m[0];
        $arrow = '<span class="cs-ext-arrow" aria-hidden="true">' . wugweb_cs_icon_svg('arrow-up-right', 12) . '</span>';
        return '<a ' . $m[1] . 'href="' . $m[2] . '"' . $m[3] . '>' . $m[4] . $arrow . '</a>';
    }, $html);
}

/** One extra meta row matching the exact pattern group/paragraph classes so existing grid styles apply. */
function wugweb_cs_meta_row_html($label, $value_html, $as_div = false) {
    $tag = $as_div ? 'div' : 'p';
    return '<div class="wp-block-group hide-if-empty is-layout-flow wp-block-group-is-layout-flow"><p class="meta-label wp-block-paragraph">' . esc_html($label) . '</p><' . $tag . ' class="meta-value wp-block-paragraph">' . $value_html . '</' . $tag . '></div>';
}

add_action('wp_enqueue_scripts', function () {
    if (is_singular('case_study')) {
        $f = 'assets/css/case-study-icons.css';
        wp_enqueue_style('wugweb-cs-icons', get_theme_file_uri($f), array(), (string) filemtime(get_theme_file_path($f)));
    }
});

add_filter('render_block', function ($html, $block, $instance = null) {
    if (is_admin() || wp_is_json_request() || !is_singular('case_study')) return $html;
    $name = (string) ($block['blockName'] ?? '');
    if ($name === 'wugweb/case-study-post' && function_exists('generate_block_asset_handle')) {
        $bh = generate_block_asset_handle('wugweb/service-impact-bento', 'style');
        if (wp_style_is($bh, 'registered')) wp_enqueue_style($bh);
    }

    $pid = ($instance instanceof WP_Block && !empty($instance->context['postId'])) ? (int) $instance->context['postId'] : (int) get_queried_object_id();
    $class = ' ' . (string) ($block['attrs']['className'] ?? '') . ' ';

    if ($name === 'core/paragraph' && strpos($class, ' meta-value ') !== false) {
        // Never put an icon into an empty value paragraph (avoids orphan icons in hidden-empty grid cells).
        if (trim(wp_strip_all_tags(html_entity_decode($html, ENT_QUOTES))) === '') return $html;
        $pidSafe = $pid > 0 ? $pid : (int) get_the_ID();
        $label = (string) ($block['attrs']['metadata']['bindings']['content']['args']['label'] ?? '');
        $pre = wugweb_cs_meta_label_icon($label, $pidSafe);
        if ($pre !== '') {
            $html = preg_replace_callback('#^(<p\b[^>]*>)#', function ($m) use ($pre) { return $m[1] . $pre; }, $html, 1);
        }
        return wugweb_cs_external_arrows($html);
    }

    if (($name === 'core/paragraph' || $name === 'core/list') && strpos($class, ' ai-links ') === false) {
        return wugweb_cs_external_arrows($html);
    }

    if ($name === 'core/group' && strpos($class, ' work-meta ') !== false && get_queried_object_id() > 0) {
        static $extras_done = false;
        if ($extras_done) return $html;
        $extras_done = true;
        $id = (int) get_queried_object_id();
        $rows = '';

        $rows .= wugweb_cs_meta_row_html('Published', '<span class="cs-meta-ico" aria-hidden="true">' . wugweb_cs_icon_svg('calendar', 16) . '</span>' . esc_html(get_the_date('j M Y', $id)));

        // Platform chips (brand icon where matched, text chip otherwise — existing wugweb-chip-list markup)
        $platforms = array();
        foreach (preg_split('/\s*,\s*/', (string) get_post_meta($id, 'wugweb_cs_platform', true), -1, PREG_SPLIT_NO_EMPTY) as $nm) {
            $nm = trim($nm);
            if ($nm !== '' && $nm !== '—' && $nm !== '–' && $nm !== '-') $platforms[] = $nm;
        }
        if ($platforms) {
            $chips = ''; $n = 0;
            foreach ($platforms as $nm) {
                if (++$n > 4) break;
                $u = function_exists('wugweb_tool_icon_by_name') ? (string) wugweb_tool_icon_by_name($nm) : '';
                $chips .= '<li class="wugweb-chip">' . wugweb_cs_brand_img($u, 16) . '<span>' . esc_html(html_entity_decode($nm, ENT_QUOTES)) . '</span></li>';
            }
            $rows .= wugweb_cs_meta_row_html('Platform', '<ul class="wugweb-chip-list" role="list">' . $chips . '</ul>', true);
        }

        $live = trim((string) get_post_meta($id, 'wugweb_cs_live_url', true));
        if (preg_match('#^https?://#i', $live)) {
            $host = preg_replace('#^www\.#i', '', (string) wp_parse_url($live, PHP_URL_HOST));
            $link = '<a href="' . esc_url($live) . '" target="_blank" rel="noopener noreferrer">' . esc_html($host) . '</a>';
            $val = '<span class="cs-meta-ico" aria-hidden="true">' . wugweb_cs_icon_svg('globe', 16) . '</span>' . $link . '<span class="cs-ext-arrow" aria-hidden="true">' . wugweb_cs_icon_svg('arrow-up-right', 12) . '</span>';
            $rows .= wugweb_cs_meta_row_html('Live website', $val);
        }
        return $html . $rows;
    }
    return $html;
}, 20, 3);
