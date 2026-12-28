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
        if (function_exists('generate_block_asset_handle')) {
            $bh = generate_block_asset_handle('wugweb/service-impact-bento', 'style');
            if (wp_style_is($bh, 'registered')) wp_enqueue_style($bh);
        }
    }
});

add_filter('render_block', function ($html, $block, $instance = null) {
    if (is_admin() || wp_is_json_request() || !is_singular('case_study')) return $html;
    $name = (string) ($block['blockName'] ?? '');
    $class = ' ' . (string) ($block['attrs']['className'] ?? '') . ' ';

    if ($name === 'core/paragraph' && strpos($class, ' meta-value ') !== false) {
        $label = (string) ($block['attrs']['metadata']['bindings']['content']['args']['label'] ?? '');
        $id = ($instance instanceof WP_Block && !empty($instance->context['postId'])) ? (int) $instance->context['postId'] : (int) get_queried_object_id();
        if ($id <= 0) $id = (int) get_the_ID();
        // Client: logo card block (slightly larger card) when a logo exists; otherwise keep clean text + small icon.
        if (strtolower($label) === 'client' && function_exists('wugweb_cs_client_logo')) {
            $logo = (string) wugweb_cs_client_logo($id);
            if ($logo !== '' && preg_match('#^https?://#i', $logo) && trim(wp_strip_all_tags(html_entity_decode($html, ENT_QUOTES))) !== '') {
                $cname = html_entity_decode(wp_strip_all_tags($html), ENT_QUOTES);
                $attrs = wp_json_encode(array('title' => $cname, 'imageUrl' => $logo, 'url' => '', 'alt' => '', 'imageAlt' => $cname . ' logo'));
                $card = do_blocks('<!-- wp:wugweb/client-card ' . $attrs . ' /-->');
                $blockAttrs = trim((string) ($block['attrs']['className'] ?? ''));
                return '<div class="' . esc_attr(trim('meta-value ' . $blockAttrs)) . '">' . $card . '</div>';
            }
        }
        if (trim(wp_strip_all_tags(html_entity_decode($html, ENT_QUOTES))) === '') return $html;
        $pre = wugweb_cs_meta_label_icon($label, $id);
        if ($pre !== '') $html = preg_replace_callback('#^(<p\b[^>]*>)#', function ($m) use ($pre) { return $m[1] . $pre; }, $html, 1);
        return wugweb_cs_external_arrows($html);
    }

    if (($name === 'core/paragraph' || $name === 'core/list') && strpos($class, ' ai-links ') === false) {
        return wugweb_cs_external_arrows($html);
    }

    if ($name === 'core/group' && strpos($class, ' work-meta ') !== false) {
        static $extras_done = false;
        if ($extras_done) return $html;
        $extras_done = true;
        $id = (int) get_queried_object_id();
        if ($id <= 0) return $html;
        $rows = '';

        $rows .= wugweb_cs_meta_row_html('Published', '<span class="cs-meta-ico" aria-hidden="true">' . wugweb_cs_icon_svg('calendar', 16) . '</span>' . esc_html(get_the_date('j M Y', $id)));

        // Tool stack and Platform: ONE shared chip-list builder -> identical size and style, Platform directly below Tool stack.
        $toolNames = array();
        $tt = get_the_terms($id, 'tool');
        if (is_array($tt)) foreach ($tt as $t) $toolNames[] = html_entity_decode($t->name, ENT_QUOTES);
        if ($toolNames) $rows .= wugweb_cs_meta_row_html('Tool stack', wugweb_cs_chip_list_html($toolNames, true), true);

        $platforms = array();
        foreach (preg_split('/\s*,\s*/', (string) get_post_meta($id, 'wugweb_cs_platform', true), -1, PREG_SPLIT_NO_EMPTY) as $nm) {
            $nm = trim($nm);
            if ($nm !== '' && $nm !== '—' && $nm !== '–' && $nm !== '-') $platforms[] = $nm;
        }
        if ($platforms) $rows .= wugweb_cs_meta_row_html('Platform', wugweb_cs_chip_list_html($platforms, false), true);

        $live = trim((string) get_post_meta($id, 'wugweb_cs_live_url', true));
        if (preg_match('#^https?://#i', $live)) {
            $host = preg_replace('#^www\.#i', '', (string) wp_parse_url($live, PHP_URL_HOST));
            $link = '<a href="' . esc_url($live) . '" target="_blank" rel="noopener noreferrer">' . esc_html($host) . '</a>';
            $val = '<span class="cs-meta-ico" aria-hidden="true">' . wugweb_cs_icon_svg('globe', 16) . '</span>' . $link . '<span class="cs-ext-arrow" aria-hidden="true">' . wugweb_cs_icon_svg('arrow-up-right', 12) . '</span>';
            $rows .= wugweb_cs_meta_row_html('Live website', $val);
        }
        $pos = strrpos($html, '</div>');
        if ($pos !== false) return substr($html, 0, $pos) . $rows . substr($html, $pos);
        return $html . $rows;
    }
    return $html;
}, 20, 3);

/** Shared chip list for Tool stack and Platform — identical classes, 16px brand icons and pill sizing. */
function wugweb_cs_chip_list_html(array $names, $withLogos = true) {
    $chips = ''; $n = 0;
    foreach ($names as $nm) {
        $nm = trim((string) $nm);
        if ($nm === '') continue;
        if (++$n > 5) break;
        $img = ($withLogos && function_exists('wugweb_tool_icon_by_name')) ? wugweb_cs_brand_img((string) wugweb_tool_icon_by_name($nm), 16) : '';
        $chips .= '<li class="wugweb-chip">' . $img . '<span>' . esc_html(html_entity_decode($nm, ENT_QUOTES)) . '</span></li>';
    }
    return '<ul class="wugweb-chip-list" role="list">' . $chips . '</ul>';
}

/**
 * True asymmetric Bento mosaic for a case study section's cards (Impact Bento block's bento / bento-col / bento-tile
 * weights, icon tag pills and an optional cover-image media tile using the section's own first image via $alt_img).
 * Each tile is rendered through GenerateBlocks' container block. Returns [bento_html, remaining_section_images].
 */
function wugweb_cs_section_bento_html(array $s, callable $alt_img, $label) {
    $items = array();
    $imgs = is_array($s['imgs'] ?? null) ? array_values($s['imgs']) : array();
    $restImgs = $imgs;
    if ($imgs) {
        $m = array_shift($imgs);
        $restImgs = $imgs;
        $items[] = array('type' => 'media', 'item' => $m);
    }
    foreach ((array) ($s['tiles'] ?? array()) as $t) {
        $items[] = array('type' => 'text', 'title' => (string) ($t[0] ?? ''), 'body' => (string) ($t[1] ?? ''));
    }
    if (!$items) return array('', $restImgs);

    foreach ($items as $idx => $it) { $items[$idx]['num'] = $idx + 1; }
    $colCount = min(3, count($items));
    $cols = array_fill(0, $colCount, array());
    foreach ($items as $i => $it) { $cols[$i % $colCount][] = $it; }

    $cycles = array(
        array('tall', 'short', 'mid'),
        array('mid', 'tall', 'short'),
        array('short', 'mid', 'tall'),
    );
    $tagLabel = wugweb_cs_bento_tag_label($s['kind']);
    $iconName = wugweb_cs_section_icon_name($s['kind'], $s['title']) ?: 'feather';
    $iconSvg = wugweb_cs_icon_svg($iconName, 14);

    $out = '';
    foreach ($cols as $ci => $colItems) {
        $colHtml = '';
        $pos = 0;
        foreach ($colItems as $it) {
            $weight = $it['type'] === 'media' ? 'mid' : $cycles[$ci % 3][$pos % 3];
            $pos++;
            if ($it['type'] === 'media') {
                $imgTag = (string) $alt_img($it['item'], $label . ' case study image');
                $mediaHtml = '<article class="bento-tile is-' . $weight . ' media-cover kind-media"><span class="wp-block-image is-style-fill bento-media is-cover">' . $imgTag . '</span></article>';
                $colHtml .= do_blocks('<!-- wp:generateblocks/container {"tagName":"article"} -->' . $mediaHtml . '<!-- /wp:generateblocks/container -->');
                continue;
            }
            $card = '<article class="bento-tile is-' . $weight . ' kind-reason">'
                . '<span class="bento-top"><span class="bento-tag">' . $iconSvg . esc_html($tagLabel) . '</span><span class="bento-top-n" aria-hidden="true">' . sprintf('%02d', (int) $it['num']) . '</span></span>'
                . '<div class="bento-body">'
                . ($it['title'] !== '' ? '<h3>' . esc_html($it['title']) . '</h3>' : '')
                . '<p>' . esc_html($it['body']) . '</p></div></article>';
            $colHtml .= do_blocks('<!-- wp:generateblocks/container {"tagName":"article"} -->' . $card . '<!-- /wp:generateblocks/container -->');
        }
        $out .= '<div class="bento-col">' . $colHtml . '</div>';
    }
    return array('<div class="bento cs-case-bento cs-bento-cols-' . (int) $colCount . '">' . $out . '</div>', $restImgs);
}
