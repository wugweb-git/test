<?php
/**
 * Case study layouts picked per template (block attribute "layout"):
 *   bento     – template 3, the uat.wugweb.com case page (work-detail-hero + bento sections + screens carousel).
 *   panels    – template 2 body, the www.wugweb.com case page (label beside copy, points as a ruled panel, wide images).
 *   editorial – template 4, numbered chapters beside a sticky contents rail.
 *   showcase  – template 5, a Behance style project page: centred text modules between images stacked edge to edge.
 * Included from render.php after the body is parsed ($secs, $by, $closing, $key, $ok, $ph, $brand, $title, $part, $id).
 * The hero data comes from the v2 resolver so every layout shows the same client, tags and facts.
 */
defined('ABSPATH') || exit;

$alt_uri = get_theme_file_uri('inc/core/blocks/page-parts/case-study-post');
$alt_css = __DIR__ . '/layout-alt.css';
wp_enqueue_style('wugweb-case-layout-alt', $alt_uri . '/layout-alt.css', array(), (string) (is_readable($alt_css) ? filemtime($alt_css) : '1'));
if ($layout === 'editorial' && $part !== 'hero') {
    $alt_js = __DIR__ . '/layout-alt.js';
    wp_enqueue_script('wugweb-case-layout-alt', $alt_uri . '/layout-alt.js', array(), (string) (is_readable($alt_js) ? filemtime($alt_js) : '1'), true);
}

// Hero data (client, title, subtitle, tags, facts, cover) from the v2 resolver.
$hero = null;
if ($part === 'all' || $part === 'hero') {
    require_once __DIR__ . '/layout-v2-resolver.php';
    require_once __DIR__ . '/layout-v2-components.php';
    foreach (wugweb_cl2_resolve(wugweb_cl2_collect($id)) as $hb) { if ($hb['type'] === 'hero') { $hero = $hb; break; } }
    // uat: the bento head shows the post tags as chips and opens its facts with Category (the case study categories field).
    if ($hero && $layout === 'bento') {
        $b_tags = wp_get_post_terms($id, 'post_tag', array('fields' => 'names'));
        if (!is_wp_error($b_tags) && $b_tags) { $hero['tags'] = array_map('html_entity_decode', $b_tags); }
        $b_cat = trim((string) get_post_meta($id, 'wugweb_cs_categories', true));
        $b_has = false; foreach ((array) $hero['meta'] as $r) { if (strcasecmp($r[0], 'Category') === 0) { $b_has = true; break; } }
        if ($b_cat !== '' && !$b_has) { array_unshift($hero['meta'], array('Category', $b_cat)); }
    }
}

// One image or video, or the grey box where the file is not on our storage.
$alt_img = function ($md, $label, $cls = '') use ($ok, $ph) {
    if (!empty($md['video'])) {
        return $ok($md['src']) ? '<video aria-hidden="true" data-src="' . esc_url($md['src']) . '" muted loop playsinline preload="none"' . ($cls ? ' class="' . esc_attr($cls) . '"' : '') . '></video>' : $ph('16/9');
    }
    return $ok($md['src']) ? '<img src="' . esc_url($md['src']) . '" alt="' . esc_attr(function_exists('wugweb_cs_alt') ? wugweb_cs_alt($md['src'], $label) : $label) . '" loading="lazy" decoding="async"' . ($cls ? ' class="' . esc_attr($cls) . '"' : '') . '>' : $ph('16/10');
};

// Per section: copy, points, images, videos and the styles row, in one shape for every layout.
$alt_secs = array();
foreach ($secs as $si => $s) {
    $mm = $by[$si] ?? array();
    $imgs = array_values(array_filter($mm, function ($x) { return !$x['video']; }));
    $vids = array_values(array_filter($mm, function ($x) { return $x['video']; }));
    $styles = $key($s['title']) === 'styles' ? $imgs : array();
    if ($styles) { $imgs = array(); }
    $kind = $key($s['title']);
    if (!in_array($kind, array('about', 'challenges', 'solutions', 'philosophy', 'outcome', 'styles'), true)) { $kind = 'other'; }
    // A short section that is not a main one (a point written as its own heading in the site copy) becomes a point of the main section above it.
    $last = count($alt_secs) - 1;
    $is_main = (bool) preg_match('/^(about|context|styles?|challenges?|problems?|solutions?|approach|what we built|impact|conclusion|outcomes?|results?|design philosophy|philosophy|strategic insights|insights)\\b/i', trim($s['title']));
    if (!$is_main && $last >= 0 && $alt_secs[$last]['kind'] !== 'other' && !$s['tiles'] && count($s['paras']) <= 2 && !$styles) {
        $alt_secs[$last]['tiles'][] = array($s['title'], implode(' ', $s['paras']));
        $alt_secs[$last]['imgs'] = array_merge($alt_secs[$last]['imgs'], $imgs);
        $alt_secs[$last]['vids'] = array_merge($alt_secs[$last]['vids'], $vids);
        continue;
    }
    $alt_secs[] = array('i' => $si, 'title' => $s['title'], 'paras' => $s['paras'], 'tiles' => $s['tiles'], 'imgs' => $imgs, 'vids' => $vids, 'styles' => $styles, 'kind' => $kind);
}
// Styles images match no copy section, so the parser leaves them with the closing media. Take them back out.
$alt_styles = array(); $alt_rest = array();
foreach ($closing as $md) { if (!$md['video'] && $key($md['alt']) === 'styles') { $alt_styles[] = $md; } else { $alt_rest[] = $md; } }
$closing = $alt_rest;
if ($alt_styles && $alt_secs) {
    $about = 0; foreach ($alt_secs as $k => $x) { if ($x['kind'] === 'about') { $about = $k; break; } }
    if ($layout === 'panels') {
        // www: Styles is its own section right after About.
        array_splice($alt_secs, $about + 1, 0, array(array('i' => 900, 'title' => 'Styles', 'paras' => array(), 'tiles' => array(), 'imgs' => array(), 'vids' => array(), 'styles' => $alt_styles, 'kind' => 'styles')));
    } elseif (!$alt_secs[$about]['styles']) {
        // uat: the styles row sits inside About.
        $alt_secs[$about]['styles'] = $alt_styles;
    }
}
// www: section titles follow the short copy (Impact, Strategic Insights and Design Philosophy) where it names the same section.
if ($layout === 'panels' && $short) {
    $alt_names = array();
    foreach ($short as $x) { $alt_names[$key($x['title'])] = trim(preg_replace('/\s*\(context\)\s*/i', '', $x['title'])); }
    foreach ($alt_secs as $k => $x) { if ($x['kind'] !== 'other' && $x['kind'] !== 'styles' && isset($alt_names[$x['kind']])) { $alt_secs[$k]['title'] = $alt_names[$x['kind']]; } }
}
// www: Impact comes before Strategic Insights and Design Philosophy.
if ($layout === 'panels') {
    $po = $pp = -1; foreach ($alt_secs as $k => $x) { if ($x['kind'] === 'outcome') { $po = $k; } if ($x['kind'] === 'philosophy') { $pp = $k; } }
    if ($po > -1 && $pp > -1 && $pp < $po) { $tmp = $alt_secs[$po]; array_splice($alt_secs, $po, 1); array_splice($alt_secs, $pp, 0, array($tmp)); }
}
// uat: a section shows one image before every second point; images past those slots join the screens strip (Design Philosophy keeps them).
if ($layout === 'bento') {
    $alt_extra = array();
    foreach ($alt_secs as $k => $x) {
        $slots = (int) ceil(count($x['tiles']) / 2);
        if ($x['kind'] === 'philosophy' || !$x['tiles'] || count($x['imgs']) <= $slots) { continue; }
        $alt_extra = array_merge($alt_extra, array_slice($x['imgs'], $slots));
        $alt_secs[$k]['imgs'] = array_slice($x['imgs'], 0, $slots);
    }
    $closing = array_merge($alt_extra, $closing);
}
$label = $brand !== '' ? $brand : $title;
$wrap_cls = 'cs-alt cs-' . $layout . ' is-part-' . $part;
?>
<div <?php echo get_block_wrapper_attributes(array('class' => $wrap_cls)); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes ?>>
<?php
/* ---------- Hero ---------- */
if ($hero && ($part === 'all' || $part === 'hero')) :
    $h_title = $hero['title'] !== '' ? $hero['title'] : $title;
    if ($layout === 'showcase') : ?>
<header class="cx-hero cs-shell" aria-labelledby="cx-title">
  <?php if ($hero['clientName'] !== '') : ?><p class="cx-client"><?php echo esc_html($hero['clientName']); ?></p><?php endif; ?>
  <h1 class="cx-title" id="cx-title"><?php echo esc_html($h_title); ?></h1>
  <?php if ($hero['subtitle'] !== '') : ?><p class="cx-lede"><?php echo wugweb_cl2_inline($hero['subtitle']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in wugweb_cl2_inline() ?></p><?php endif; ?>
  <?php if ($hero['tags']) : ?><ul class="cx-tags" aria-label="Tags"><?php foreach ($hero['tags'] as $t) : ?><li><?php echo esc_html($t); ?></li><?php endforeach; ?></ul><?php endif; ?>
  <?php if ($hero['meta']) : ?><dl class="cx-facts"><?php foreach ($hero['meta'] as $r) : ?><div><dt><?php echo esc_html($r[0]); ?></dt><dd><?php echo wugweb_cl2_inline($r[1]); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in wugweb_cl2_inline() ?></dd></div><?php endforeach; ?></dl><?php endif; ?>
  <?php echo wugweb_ai_summary_html($id); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built with esc_url/esc_html ?>
</header>
<?php if ($hero['cover'] !== '') : ?><figure class="cx-cover cs-shell" id="work-cover"><?php echo wugweb_cl2_img($hero['cover'], $hero['coverAlt'], 'cx-cover-media', true); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside ?></figure><?php endif; ?>
    <?php elseif ($layout === 'editorial') : ?>
<header class="ce-hero cs-shell" aria-labelledby="ce-title">
  <?php if ($hero['clientName'] !== '') : ?><p class="ce-client"><?php echo esc_html($hero['clientName']); ?></p><?php endif; ?>
  <h1 class="ce-title" id="ce-title"><?php echo esc_html($h_title); ?></h1>
  <div class="ce-intro">
    <div class="ce-intro-copy">
      <?php if ($hero['subtitle'] !== '') : ?><p class="ce-lede"><?php echo wugweb_cl2_inline($hero['subtitle']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in wugweb_cl2_inline() ?></p><?php endif; ?>
      <?php if ($hero['tags']) : ?><ul class="ce-tags" aria-label="Tags"><?php foreach ($hero['tags'] as $t) : ?><li><?php echo esc_html($t); ?></li><?php endforeach; ?></ul><?php endif; ?>
    </div>
    <?php if ($hero['meta']) : ?><dl class="ce-facts"><?php foreach ($hero['meta'] as $r) : ?><div><dt><?php echo esc_html($r[0]); ?></dt><dd><?php echo wugweb_cl2_inline($r[1]); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in wugweb_cl2_inline() ?></dd></div><?php endforeach; ?></dl><?php endif; ?>
  </div>
  <?php echo wugweb_ai_summary_html($id); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built with esc_url/esc_html ?>
  <?php if ($hero['cover'] !== '') : ?><figure class="ce-cover" id="work-cover"><?php echo wugweb_cl2_img($hero['cover'], $hero['coverAlt'], 'ce-cover-media', true); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside ?></figure><?php endif; ?>
</header>
    <?php else : // bento: the uat hero ?>
<section class="work-detail-hero" id="work-detail-hero" aria-labelledby="work-detail-hero-title"><div class="cs-shell">
  <?php if ($hero['clientName'] !== '') : ?><p class="eyebrow"><?php echo esc_html($hero['clientName']); ?></p><?php endif; ?>
  <h1 id="work-detail-hero-title"><?php echo esc_html($h_title); ?></h1>
  <?php if ($hero['subtitle'] !== '') : ?><p class="work-subtitle"><?php echo wugweb_cl2_inline($hero['subtitle']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in wugweb_cl2_inline() ?></p><?php endif; ?>
  <?php if ($hero['tags']) : ?><?php echo wugweb_tags_html($hero['tags'], 'chip', array('label' => 'Tags', 'class' => 'work-tags')); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside ?><?php endif; ?>
  <?php if ($hero['meta']) : ?><dl class="work-meta"><?php foreach ($hero['meta'] as $r) : ?><div><dt class="meta-label"><?php echo esc_html($r[0]); ?></dt><dd><?php echo wugweb_cl2_inline($r[1]); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in wugweb_cl2_inline() ?></dd></div><?php endforeach; ?></dl><?php endif; ?>
  <?php echo wugweb_ai_summary_html($id); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built with esc_url/esc_html ?>
</div></section>
<?php if ($hero['cover'] !== '') : ?><section class="work-cover cs-shell" id="work-cover" aria-label="Work cover"><?php echo wugweb_cl2_img($hero['cover'], $hero['coverAlt'], 'work-cover-media', true); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside ?></section><?php endif; ?>
    <?php endif;
endif;

/* ---------- Body ---------- */
if ($alt_secs && ($part === 'all' || $part === 'body')) :

    if ($layout === 'bento') : ?>
<div class="bento-body cs-shell" id="case-study">
<?php foreach ($alt_secs as $s) :
    // Same order as the uat page: an image before every second point, then any images left over.
    $items = array(); $mi = 0;
    foreach ($s['tiles'] as $ti => $t) { if ($ti % 2 === 0 && $mi < count($s['imgs'])) { $items[] = array('media', $s['imgs'][$mi++]); } $items[] = array('point', $t); }
    while ($mi < count($s['imgs'])) { $items[] = array('media', $s['imgs'][$mi++]); }
    $lead = $s['paras'][0] ?? ''; $rest = array_slice($s['paras'], 1); $n = (int) $s['i']; ?>
<section class="bento" id="b-s-<?php echo $n; ?>" aria-labelledby="b-h-<?php echo $n; ?>">
  <div class="b-head<?php echo $items ? '' : ' b-head--solo'; ?>"><h2 id="b-h-<?php echo $n; ?>"><?php echo function_exists('wugweb_cs_section_heading_inner') ? wugweb_cs_section_heading_inner($s['kind'], $s['title']) : esc_html($s['title']); ?></h2><?php if ($lead !== '') : ?><p><?php echo esc_html($lead); ?></p><?php endif; foreach ($rest as $p) : ?><p><?php echo esc_html($p); ?></p><?php endforeach; ?></div>
  <?php if ($s['styles']) : ?><div class="b-styles"><?php foreach ($s['styles'] as $md) { echo '<figure>' . $alt_img($md, $label . ' style') . '</figure>'; } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in $alt_img ?></div><?php endif; ?>
  <?php foreach ($items as $it) {
      if ($it[0] === 'media') { echo '<figure class="b-media" data-shape="landscape">' . $alt_img($it[1], $label . ' case study image') . '</figure>'; } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in $alt_img
      else { $t = $it[1]; echo '<div class="b-point' . (strlen($t[1]) > 170 ? ' b-point--long' : '') . '">' . ($t[0] !== '' ? '<h3>' . esc_html($t[0]) . '</h3>' : '') . '<p>' . esc_html($t[1]) . '</p></div>'; }
  }
  foreach ($s['vids'] as $v) { echo '<figure class="b-media b-video">' . $alt_img($v, '') . '</figure>'; } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in $alt_img ?>
</section>
<?php endforeach; ?>
<?php if ($closing) : ?>
<section class="b-carousel-wrap" id="b-screens" aria-label="<?php echo esc_attr($label . ' screens'); ?>"><div class="b-carousel" tabindex="0" role="group" aria-label="<?php echo esc_attr($label . ' screens, scroll sideways'); ?>"><?php foreach ($closing as $md) { echo '<figure>' . $alt_img($md, $label . ' screen') . '</figure>'; } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in $alt_img ?></div></section>
<?php endif; ?>
</div>
    <?php elseif ($layout === 'panels') :
        // www image rhythm: one runs wide, two sit as a pair, three or more open with a mosaic (two stacked beside one tall); Design Philosophy runs rows of three.
        $media_rows = function ($imgs, $kind = '') use ($alt_img, $label, &$media_rows) {
            $o = ''; $list = array_values($imgs); $n = count($list); $fig = function ($md, $c = 'cp-media') use ($alt_img, $label) { return '<figure class="' . $c . '">' . $alt_img($md, $label . ' case study image') . '</figure>'; };
            if (!$n) { return ''; }
            if ($kind === 'philosophy' && $n > 1) { foreach (array_chunk($list, 3) as $row) { $o .= '<div class="cp-row cp-row--' . count($row) . '">'; foreach ($row as $md) { $o .= $fig($md); } $o .= '</div>'; } return $o; }
            if ($n === 1) { return $fig($list[0], 'cp-media cp-media--wide'); }
            if ($n === 2) { return '<div class="cp-pair">' . $fig($list[0]) . $fig($list[1]) . '</div>'; }
            $o .= '<div class="cp-mosaic">' . $fig($list[0]) . $fig($list[1]) . $fig($list[2], 'cp-media cp-media--tall') . '</div>';
            return $o . $media_rows(array_slice($list, 3));
        }; ?>
<div class="cp-body cs-shell" id="case-study">
<?php foreach ($alt_secs as $s) : $n = (int) $s['i']; $nt = count($s['tiles']);
    $cols = $nt === 4 ? 4 : ($nt === 2 ? 2 : ($nt === 1 ? 1 : 3)); ?>
<section class="cp-sec" data-kind="<?php echo esc_attr($s['kind']); ?>" id="cp-s-<?php echo $n; ?>" aria-labelledby="cp-h-<?php echo $n; ?>">
  <div class="cp-head"><h2 id="cp-h-<?php echo $n; ?>"><?php echo function_exists('wugweb_cs_section_heading_inner') ? wugweb_cs_section_heading_inner($s['kind'], $s['title']) : esc_html($s['title']); ?></h2><?php if ($s['paras']) : ?><div class="cp-copy"><?php foreach ($s['paras'] as $p) : ?><p><?php echo esc_html($p); ?></p><?php endforeach; ?></div><?php endif; ?></div>
  <?php if ($s['styles']) : ?><div class="cp-pair cp-styles"><?php foreach ($s['styles'] as $md) { echo '<figure class="cp-media">' . $alt_img($md, $label . ' style') . '</figure>'; } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in $alt_img ?></div><?php endif; ?>
  <?php if ($nt) : $csTag = function_exists('wugweb_cs_bento_tag_label') ? wugweb_cs_bento_tag_label($s['kind']) : $s['title']; $csTagIco = function_exists('wugweb_cs_section_icon_name') ? (wugweb_cs_section_icon_name($s['kind'], $s['title']) ?: 'feather') : 'feather'; ?>
  <ul class="bento-values-grid" role="list"><?php foreach ($s['tiles'] as $ti => $t) : ?>
    <li class="bento-tile">
      <span class="bento-top"><span class="bento-tag"><?php if (function_exists('wugweb_cs_icon_svg')) { echo wugweb_cs_icon_svg($csTagIco, 14); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed inline svg } ?><?php echo esc_html($csTag); ?></span><span class="bento-top-n" aria-hidden="true"><?php echo esc_html(sprintf('%02d', $ti + 1)); ?></span></span>
      <div class="bento-body"><?php if ($t[0] !== '') : ?><h3><?php echo esc_html($t[0]); ?></h3><?php endif; ?><p><?php echo esc_html($t[1]); ?></p></div>
    </li>
  <?php endforeach; ?></ul><?php endif; ?>
  <?php echo $media_rows($s['imgs'], $s['kind']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in $alt_img
  foreach ($s['vids'] as $v) { echo '<figure class="cp-media cp-media--wide cp-video">' . $alt_img($v, '') . '</figure>'; } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in $alt_img ?>
</section>
<?php endforeach; ?>
<?php if ($closing) : ?><section class="cp-sec cp-closing" aria-label="More from the project"><?php echo $media_rows(array_values(array_filter($closing, function ($x) { return !$x['video']; })), 'philosophy'); foreach (array_filter($closing, function ($x) { return $x['video']; }) as $v) { echo '<figure class="cp-media cp-media--wide cp-video">' . $alt_img($v, '') . '</figure>'; } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in $alt_img ?></section><?php endif; ?>
</div>
    <?php elseif ($layout === 'showcase') :
        // Images run edge to edge with no gap: one per row, two side by side where a section has an even count after the first.
        $cx_media = function ($imgs) use ($alt_img, $label) {
            $o = ''; $list = array_values($imgs);
            if (!$list) { return ''; }
            $o .= '<figure class="cx-media">' . $alt_img(array_shift($list), $label . ' case study image') . '</figure>';
            foreach (array_chunk($list, 2) as $row) {
                if (count($row) === 2) { $o .= '<div class="cx-row">'; foreach ($row as $md) { $o .= '<figure class="cx-media">' . $alt_img($md, $label . ' case study image') . '</figure>'; } $o .= '</div>'; }
                else { $o .= '<figure class="cx-media">' . $alt_img($row[0], $label . ' case study image') . '</figure>'; }
            }
            return $o;
        }; ?>
<div class="cx-body cs-shell" id="case-study"><div class="cx-canvas">
<?php foreach ($alt_secs as $s) : $n = (int) $s['i']; ?>
  <section class="cx-sec" id="cx-s-<?php echo $n; ?>" aria-labelledby="cx-h-<?php echo $n; ?>">
    <div class="cx-text">
      <h2 id="cx-h-<?php echo $n; ?>"><?php echo function_exists('wugweb_cs_section_heading_inner') ? wugweb_cs_section_heading_inner($s['kind'], $s['title']) : esc_html($s['title']); ?></h2>
      <?php foreach ($s['paras'] as $p) : ?><p><?php echo esc_html($p); ?></p><?php endforeach; ?>
      <?php if ($s['tiles']) : ?><ul class="cx-points"><?php foreach ($s['tiles'] as $t) : ?><li><?php if ($t[0] !== '') : ?><h3><?php echo esc_html($t[0]); ?></h3><?php endif; ?><p><?php echo esc_html($t[1]); ?></p></li><?php endforeach; ?></ul><?php endif; ?>
    </div>
    <?php if ($s['styles']) { echo '<div class="cx-row">'; foreach ($s['styles'] as $md) { echo '<figure class="cx-media">' . $alt_img($md, $label . ' style') . '</figure>'; } echo '</div>'; } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in $alt_img
    echo $cx_media($s['imgs']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in $alt_img
    foreach ($s['vids'] as $v) { echo '<figure class="cx-media cx-video">' . $alt_img($v, '') . '</figure>'; } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in $alt_img ?>
  </section>
<?php endforeach; ?>
<?php if ($closing) : ?><section class="cx-sec cx-closing" aria-label="More from the project"><?php echo $cx_media(array_values(array_filter($closing, function ($x) { return !$x['video']; }))); foreach (array_filter($closing, function ($x) { return $x['video']; }) as $v) { echo '<figure class="cx-media cx-video">' . $alt_img($v, '') . '</figure>'; } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in $alt_img ?></section><?php endif; ?>
</div></div>
    <?php else : // editorial ?>
<div class="ce-body cs-shell" id="case-study">
  <nav class="ce-rail" aria-label="Case study contents"><p class="ce-rail-head">Contents</p><ol class="ce-toc">
  <?php foreach ($alt_secs as $k => $s) : ?><li><a href="#ce-s-<?php echo (int) $s['i']; ?>"><span class="ce-num"><?php echo esc_html(str_pad((string) ($k + 1), 2, '0', STR_PAD_LEFT)); ?></span><?php echo esc_html($s['title']); ?></a></li><?php endforeach; ?>
  </ol></nav>
  <div class="ce-main">
  <?php foreach ($alt_secs as $k => $s) : $n = (int) $s['i']; $lead = $s['paras'][0] ?? ''; $rest = array_slice($s['paras'], 1); ?>
  <section class="ce-sec" id="ce-s-<?php echo $n; ?>" data-kind="<?php echo esc_attr($s['kind']); ?>" aria-labelledby="ce-h-<?php echo $n; ?>">
    <header class="ce-sec-head"><span class="ce-num" aria-hidden="true"><?php echo esc_html(str_pad((string) ($k + 1), 2, '0', STR_PAD_LEFT)); ?></span><h2 id="ce-h-<?php echo $n; ?>"><?php echo function_exists('wugweb_cs_section_heading_inner') ? wugweb_cs_section_heading_inner($s['kind'], $s['title']) : esc_html($s['title']); ?></h2></header>
    <?php if ($lead !== '') : ?><p class="ce-sec-lede"><?php echo esc_html($lead); ?></p><?php endif; ?>
    <?php foreach ($rest as $p) : ?><p class="ce-sec-para"><?php echo esc_html($p); ?></p><?php endforeach; ?>
    <?php if ($s['styles']) : ?><div class="ce-grid"><?php foreach ($s['styles'] as $md) { echo '<figure class="ce-media">' . $alt_img($md, $label . ' style') . '</figure>'; } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in $alt_img ?></div><?php endif; ?>
    <?php if ($s['tiles']) : ?><ol class="ce-points"><?php foreach ($s['tiles'] as $t) : ?><li class="ce-point"><?php if ($t[0] !== '') : ?><h3><?php echo esc_html($t[0]); ?></h3><?php endif; ?><p><?php echo esc_html($t[1]); ?></p></li><?php endforeach; ?></ol><?php endif; ?>
    <?php $imgs = $s['imgs'];
    if ($imgs) { echo '<figure class="ce-media ce-media--lead">' . $alt_img(array_shift($imgs), $label . ' case study image') . '</figure>'; } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in $alt_img
    if ($imgs) { echo '<div class="ce-grid">'; foreach ($imgs as $md) { echo '<figure class="ce-media">' . $alt_img($md, $label . ' case study image') . '</figure>'; } echo '</div>'; } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in $alt_img
    foreach ($s['vids'] as $v) { echo '<figure class="ce-media ce-media--lead">' . $alt_img($v, '') . '</figure>'; } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in $alt_img ?>
  </section>
  <?php endforeach; ?>
  <?php if ($closing) : ?><section class="ce-sec ce-closing" aria-label="More from the project"><div class="ce-grid"><?php foreach ($closing as $md) { echo '<figure class="ce-media">' . $alt_img($md, $label . ' case study image') . '</figure>'; } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in $alt_img ?></div></section><?php endif; ?>
  </div>
</div>
    <?php endif;
endif; ?>
</div>
