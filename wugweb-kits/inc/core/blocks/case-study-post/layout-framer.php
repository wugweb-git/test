<?php
/**
 * Case study layout "framer": the www.wugweb.com (Framer) case study page, section for section (owner, 8 Dec 2026:
 * map and sync from prod: media, media layout, section sequence and layout, content layout, hero layout).
 *
 * Data: post meta wugweb_cs_framer (JSON), taken from the live Framer page on 8 Dec 2026, media imported to the media library:
 *   meta:  [[label, value], ...]                    six fact cards, three a row (Timeline, Client, Industry / Disciplines, Team, Special Thanks)
 *   secs:  [{title, paras[] | summary, items[{t, d, col}], media[{type, src, slot}]}]
 * Section order and slots as on the Framer page:
 *   About      text beside the heading, one wide video
 *   Styles     text, two images side by side (38 / 62)
 *   Challenges summary, four points in a row, one wide image
 *   Solutions  summary, six points three a row, two stacked images beside a tall one, one wide image
 *   Impact     summary, four points in a row, one wide image
 *   Strategic Insights & Design Philosophy: summary, three columns of a point and an image, one wide closing video
 * The page has no visible title on the Framer site; the h1 is kept for search and screen readers only.
 * Layout shell and tokens as the theme guide (docs/layout-shell.md); entrances as on wugweb.com through data-appear
 * (headings word by word, text 40px, cards and media 80px; assets/js/wugweb-appear.js). Added (owner, reference kyrik.studio):
 * media scale with the scroll (layout-framer.js, GSAP) and a 1.05 image zoom on hover; both off under reduced motion.
 * Included from render.php ($id, $part).
 */
defined('ABSPATH') || exit;

$fr_raw = (string) get_post_meta($id, 'wugweb_cs_framer', true);
$fr = $fr_raw !== '' ? json_decode($fr_raw, true) : null;
if (!is_array($fr) || empty($fr['secs'])) { return; }

$fr_uri = get_theme_file_uri('inc/core/blocks/case-study-post');
$fr_css = __DIR__ . '/layout-framer.css';
wp_enqueue_style('wugweb-case-layout-framer', $fr_uri . '/layout-framer.css', array(), (string) (is_readable($fr_css) ? filemtime($fr_css) : '1'));
// Media scale with the scroll (layout-framer.js), on the theme's own GSAP 3.15 and ScrollTrigger (assets/js/vendor).
$fr_js = __DIR__ . '/layout-framer.js'; $fr_v = get_theme_file_uri('assets/js/vendor/');
wp_enqueue_script('gsap', $fr_v . 'gsap.min.js', array(), '3.15.0', true);
wp_enqueue_script('gsap-ScrollTrigger', $fr_v . 'ScrollTrigger.min.js', array('gsap'), '3.15.0', true);
wp_enqueue_script('wugweb-case-layout-framer', $fr_uri . '/layout-framer.js', array('gsap', 'gsap-ScrollTrigger'), (string) (is_readable($fr_js) ? filemtime($fr_js) : '1'), true);

$fr_brand = function_exists('wugweb_cs_client') ? wugweb_cs_client($id) : '';
$fr_brand = $fr_brand !== '' ? $fr_brand : get_the_title($id);

$fr_media = function ($m, $cls = '') use ($fr_brand) {
    $src = (string) ($m['src'] ?? '');
    if ($src === '') { return ''; }
    $ar = (!empty($m['w']) && !empty($m['h'])) ? ' style="aspect-ratio:' . (int) $m['w'] . '/' . (int) $m['h'] . '"' : '';
    if (($m['type'] ?? '') === 'video') {
        return '<figure class="fr-media fr-media--video ' . esc_attr($cls) . '"' . $ar . ' data-appear="block"><video src="' . esc_url($src) . '" autoplay muted loop playsinline preload="metadata" aria-label="' . esc_attr($fr_brand . ' case study video') . '"></video></figure>';
    }
    $alt = (string) ($m['alt'] ?? '') !== '' ? $m['alt'] : $fr_brand . ' case study image';
    return '<figure class="fr-media ' . esc_attr($cls) . '"' . $ar . ' data-appear="block"><img src="' . esc_url($src) . '" alt="' . esc_attr($alt) . '" loading="lazy" decoding="async"></figure>';
};
$fr_point = function ($it) {
    $t = trim((string) ($it['t'] ?? '')); $d = trim((string) ($it['d'] ?? ''));
    if ($t === '' && $d === '') { return ''; }
    return '<li class="fr-point" data-appear="block">' . ($t !== '' ? '<h3 class="fr-point-title">' . esc_html($t) . '</h3>' : '') . ($d !== '' ? '<p class="fr-point-text">' . esc_html($d) . '</p>' : '') . '</li>';
};
$fr_slot = function ($media, $slot) { return array_values(array_filter((array) $media, function ($m) use ($slot) { return ($m['slot'] ?? '') === $slot; })); };
?>
<div <?php echo get_block_wrapper_attributes(array('class' => 'wugweb-cs-framer is-part-' . esc_attr($part))); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes ?>>
<?php if ($part === 'all' || $part === 'hero') : ?>
<header class="fr-hero">
  <h1 class="fr-title screen-reader-text"><?php echo esc_html(get_the_title($id)); ?></h1>
  <dl class="fr-facts">
    <?php foreach ((array) $fr['meta'] as $f) : if (trim((string) ($f[1] ?? '')) === '') { continue; } ?>
    <div class="fr-fact" data-appear="block"><dt><?php echo esc_html($f[0]); ?></dt><dd><?php echo esc_html($f[1]); ?></dd></div>
    <?php endforeach; ?>
  </dl>
</header>
<?php endif; ?>
<?php if ($part === 'all' || $part === 'body') : ?>
<div class="fr-body">
<?php foreach ((array) $fr['secs'] as $si => $s) :
    $kind = (string) ($s['kind'] ?? ''); $sid = 'fr-' . sanitize_title($s['title']) ?: 'fr-' . $si; ?>
  <section class="fr-sec fr-sec--<?php echo esc_attr($kind); ?>" aria-labelledby="<?php echo esc_attr($sid); ?>">
    <div class="fr-head<?php echo $kind === 'insights' ? ' fr-head--stacked' : ''; ?>">
      <h2 class="fr-sec-title" id="<?php echo esc_attr($sid); ?>" data-appear="words"><?php echo esc_html($s['title']); ?></h2>
      <?php if (!empty($s['paras']) || !empty($s['summary'])) : ?>
      <div class="fr-lead" data-appear="<?php echo !empty($s['paras']) ? 'block' : 'text'; ?>">
        <?php foreach ((array) ($s['paras'] ?? array()) as $p) { echo '<p>' . esc_html($p) . '</p>'; } ?>
        <?php if (!empty($s['summary'])) { echo '<p>' . esc_html($s['summary']) . '</p>'; } ?>
      </div>
      <?php endif; ?>
    </div>
    <?php
    $items = (array) ($s['items'] ?? array());
    if ($kind === 'insights') {
        // Three columns, each a point and an image in the Framer order (point first, or image first in the middle column).
        $cols = array();
        foreach ($items as $it) { $cols[(int) ($it['col'] ?? 0)][] = array('y' => (int) ($it['y'] ?? 0), 'html' => $fr_point($it), 'point' => 1); }
        foreach ($fr_slot($s['media'] ?? array(), 'col') as $m) { $cols[(int) ($m['col'] ?? 0)][] = array('y' => (int) ($m['y'] ?? 0), 'html' => $fr_media($m, 'fr-media--col'), 'point' => 0); }
        ksort($cols);
        echo '<div class="fr-cols">';
        foreach ($cols as $c) { usort($c, function ($a, $b) { return $a['y'] - $b['y']; }); echo '<div class="fr-col"><ul class="fr-col-list">'; foreach ($c as $x) { echo $x['point'] ? $x['html'] : '<li class="fr-col-media">' . $x['html'] . '</li>'; } echo '</ul></div>'; } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts
        echo '</div>';
    } elseif ($items) {
        $n = count($items) > 4 ? 3 : count($items);
        echo '<ul class="fr-points" style="--fr-cols-lg:' . (int) $n . '">';
        foreach ($items as $it) { echo $fr_point($it); } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in $fr_point
        echo '</ul>';
    }
    $pair = $fr_slot($s['media'] ?? array(), 'pair');
    if ($pair) { echo '<div class="fr-pair">'; foreach ($pair as $k => $m) { echo $fr_media($m, $k === 0 ? 'fr-media--narrow' : 'fr-media--wide'); } echo '</div>'; } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in $fr_media
    $stack = $fr_slot($s['media'] ?? array(), 'stack'); $tall = $fr_slot($s['media'] ?? array(), 'tall');
    if ($stack || $tall) {
        echo '<div class="fr-mosaic"><div class="fr-mosaic-stack">'; foreach ($stack as $m) { echo $fr_media($m, 'fr-media--fill'); } echo '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in $fr_media
        foreach ($tall as $m) { echo $fr_media($m, 'fr-media--fill fr-media--tall'); } echo '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in $fr_media
    }
    foreach ($fr_slot($s['media'] ?? array(), 'wide') as $m) { echo $fr_media($m, 'fr-media--full'); } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in $fr_media
    ?>
  </section>
<?php endforeach; ?>
</div>
<?php endif; ?>
</div>
