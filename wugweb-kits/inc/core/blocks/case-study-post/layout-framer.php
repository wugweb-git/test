<?php
/**
 * Case study layout "framer": the 19 case studies that were live on www.wugweb.com (Framer).
 * Content, section order and where each image sits come from the Framer page (owner, 8 Dec 2026: "map and sync from
 * prod"); every visual style is the theme's own (owner, 8 Dec: "don't copy styles, use ours"): the markup is template 2's
 * components (layout-v2.css: case-page, case-chapter, case-points, case-figure, case-pair, case-mosaic, case-video) built
 * with template 2's helpers, so they look exactly as on the other case studies.
 *
 * Data: post meta wugweb_cs_framer (JSON):
 *   meta:  [[label, value], ...]  the six facts (Timeline, Client, Industry, Disciplines, Team, Special Thanks)
 *   secs:  [{title, kind, paras[] | summary, items[{t, d, col, y}], media[{type, src, slot, col, y}]}]
 * Order and slots: About (text, video), Styles (pair), Challenges (points, wide image), Solutions (points, two stacked
 * images beside a tall one, wide image), Impact (points, wide image), Strategic Insights & Design Philosophy (three
 * columns of a point and an image, closing video).
 * The Framer page shows no title; the h1 is kept for search and screen readers only.
 * Motion: entrances through data-reveal (assets/js/wugweb-appear.js); media scale with the scroll (layout-framer.js,
 * GSAP) and a hover zoom (owner, reference kyrik.studio); all off under reduced motion.
 * Included from render.php ($id, $part).
 */
defined('ABSPATH') || exit;

$fr_raw = (string) get_post_meta($id, 'wugweb_cs_framer', true);
$fr = $fr_raw !== '' ? json_decode($fr_raw, true) : null;
if (!is_array($fr) || empty($fr['secs'])) { return; }

require_once __DIR__ . '/layout-v2-helpers.php';
require_once __DIR__ . '/layout-v2-components.php';
if (function_exists('wugweb_case_layout_v2_enqueue')) { wugweb_case_layout_v2_enqueue(); }

$fr_uri = get_theme_file_uri('inc/core/blocks/case-study-post');
$fr_css = __DIR__ . '/layout-framer.css'; $fr_js = __DIR__ . '/layout-framer.js'; $fr_v = get_theme_file_uri('assets/js/vendor/');
wp_enqueue_style('wugweb-case-layout-framer', $fr_uri . '/layout-framer.css', array('wugweb-case-layout-v2'), (string) (is_readable($fr_css) ? filemtime($fr_css) : '1'));
wp_enqueue_script('gsap', $fr_v . 'gsap.min.js', array(), '3.15.0', true);
wp_enqueue_script('gsap-ScrollTrigger', $fr_v . 'ScrollTrigger.min.js', array('gsap'), '3.15.0', true);
wp_enqueue_script('wugweb-case-layout-framer', $fr_uri . '/layout-framer.js', array('gsap', 'gsap-ScrollTrigger'), (string) (is_readable($fr_js) ? filemtime($fr_js) : '1'), true);

$fr_brand = function_exists('wugweb_cs_client') ? wugweb_cs_client($id) : '';
$fr_brand = $fr_brand !== '' ? $fr_brand : get_the_title($id);

// One picture or video in template 2's markup.
$fr_media = function ($m, $kind) use ($fr_brand) {
    $src = (string) ($m['src'] ?? '');
    if ($src === '') { return ''; }
    if (($m['type'] ?? '') === 'video') { return wugweb_cl2_video($src, $fr_brand . ' case study video', ''); }
    $alt = (string) ($m['alt'] ?? '') !== '' ? $m['alt'] : $fr_brand . ' case study image';
    if ($kind === 'pair') { return '<figure class="case-pair-item">' . wugweb_cl2_img($src, $alt, 'case-pair-media') . '</figure>'; }
    if ($kind === 'mosaic' || $kind === 'tall') { return '<figure class="case-mosaic-item' . ($kind === 'tall' ? ' fr-mosaic-tall' : '') . '">' . wugweb_cl2_img($src, $alt, 'case-mosaic-media') . '</figure>'; }
    return '<figure class="case-figure" data-reveal>' . wugweb_cl2_img($src, $alt, 'case-figure-media') . '</figure>';
};
$fr_point = function ($it) {
    $t = trim((string) ($it['t'] ?? '')); $d = trim((string) ($it['d'] ?? ''));
    if ($t === '' && $d === '') { return ''; }
    return '<li class="case-point">' . ($t !== '' ? '<h3 class="case-point-title">' . esc_html($t) . '</h3>' : '') . ($d !== '' ? '<p class="case-point-text">' . esc_html($d) . '</p>' : '') . '</li>';
};
$fr_slot = function ($media, $slot) { return array_values(array_filter((array) $media, function ($m) use ($slot) { return ($m['slot'] ?? '') === $slot; })); };
?>
<div <?php echo get_block_wrapper_attributes(array('class' => 'wugweb-case-study-v2 wugweb-cs-framer is-part-' . esc_attr($part))); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes ?>>
<?php if ($part === 'all' || $part === 'hero') : ?>
<section class="case-page case-page--hero" aria-label="Case study introduction">
  <h1 class="case-hero-title sr-only"><?php echo esc_html(get_the_title($id)); ?></h1>
  <dl class="case-points fr-facts" data-reveal>
    <?php foreach ((array) $fr['meta'] as $f) : if (trim((string) ($f[1] ?? '')) === '') { continue; } ?>
    <div class="case-point"><dt class="case-point-title"><?php echo esc_html($f[0]); ?></dt><dd class="case-point-text"><?php echo esc_html($f[1]); ?></dd></div>
    <?php endforeach; ?>
  </dl>
</section>
<?php endif; ?>
<?php if ($part === 'all' || $part === 'body') : ?>
<section class="case-page case-page--body" aria-label="Case study">
<?php foreach ((array) $fr['secs'] as $si => $s) :
    $kind = (string) ($s['kind'] ?? ''); $sid = 'fr-' . (sanitize_title($s['title']) ?: (string) $si); ?>
  <section class="case-chapter fr-sec--<?php echo esc_attr($kind); ?>" id="<?php echo esc_attr($sid); ?>" aria-labelledby="<?php echo esc_attr($sid); ?>-title">
    <div class="case-chapter-head">
      <h2 class="case-chapter-title" id="<?php echo esc_attr($sid); ?>-title" data-reveal><?php echo esc_html($s['title']); ?></h2>
      <?php if (!empty($s['summary'])) : ?><p class="case-chapter-lead" data-reveal><?php echo esc_html($s['summary']); ?></p><?php endif; ?>
    </div>
    <?php if (!empty($s['paras'])) : ?>
    <div class="case-chapter-body" data-reveal><?php foreach ((array) $s['paras'] as $p) { echo '<p class="case-chapter-para">' . esc_html($p) . '</p>'; } ?></div>
    <?php endif; ?>
    <?php
    $items = (array) ($s['items'] ?? array());
    if ($kind === 'insights') {
        // Three columns, each a point and an image in the Framer order.
        $cols = array();
        foreach ($items as $it) { $cols[(int) ($it['col'] ?? 0)][] = array('y' => (int) ($it['y'] ?? 0), 'html' => $fr_point($it)); }
        foreach ($fr_slot($s['media'] ?? array(), 'col') as $m) { $src = (string) ($m['src'] ?? ''); if ($src === '') { continue; } $cols[(int) ($m['col'] ?? 0)][] = array('y' => (int) ($m['y'] ?? 0), 'html' => '<li class="fr-col-media"><figure class="case-figure">' . wugweb_cl2_img($src, $fr_brand . ' case study image', 'case-figure-media') . '</figure></li>'); }
        ksort($cols);
        echo '<div class="fr-cols" data-reveal>';
        foreach ($cols as $c) { usort($c, function ($a, $b) { return $a['y'] - $b['y']; }); echo '<ul class="case-points fr-col">'; foreach ($c as $x) { echo $x['html']; } echo '</ul>'; } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts
        echo '</div>';
    } elseif ($items) {
        echo '<ul class="case-points" data-count="' . (int) count($items) . '" data-reveal>';
        foreach ($items as $it) { echo $fr_point($it); } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in $fr_point
        echo '</ul>';
    }
    $pair = $fr_slot($s['media'] ?? array(), 'pair');
    if ($pair) { echo '<div class="case-pair" data-reveal>'; foreach ($pair as $m) { echo $fr_media($m, 'pair'); } echo '</div>'; } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in $fr_media
    $stack = $fr_slot($s['media'] ?? array(), 'stack'); $tall = $fr_slot($s['media'] ?? array(), 'tall');
    if ($stack || $tall) {
        echo '<div class="case-mosaic fr-mosaic" data-reveal>'; // two stacked images beside a tall one, as on the Framer page
        foreach ($stack as $m) { echo $fr_media($m, 'mosaic'); } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in $fr_media
        foreach ($tall as $m) { echo $fr_media($m, 'tall'); } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in $fr_media
        echo '</div>';
    }
    foreach ($fr_slot($s['media'] ?? array(), 'wide') as $m) { echo $fr_media($m, 'wide'); } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in $fr_media
    ?>
  </section>
<?php endforeach; ?>
</section>
<?php endif; ?>
</div>
