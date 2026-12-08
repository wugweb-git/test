<?php
/**
 * Case-study layout v2 renderer: the Astro case-page (src/components/work/Case*.astro) as PHP.
 * Included from render.php only when wugweb_case_layout_v2_active(); $id is the case study's post id.
 * Markup, class names and element order follow the Astro components so layout-v2.css applies unchanged.
 */
defined('ABSPATH') || exit;
require_once __DIR__ . '/layout-v2-resolver.php';
require_once __DIR__ . '/layout-v2-components.php';
require_once __DIR__ . '/layout-v2-media.php';
require_once __DIR__ . '/layout-v2-media-components.php';
if (function_exists('wugweb_case_layout_v2_enqueue')) { wugweb_case_layout_v2_enqueue(); } // normally already in <head>; this covers a block used outside the single template

$wugweb_cl2 = wugweb_cl2_resolve(wugweb_cl2_collect($id));
// Portfolio cards at the case study end, switch "pair" on the More part (owner, 8 Dec 2026): related and up next as one set, no repeats, up to 4, two per row.
// "More from the project" (parts/case-study-more.html) and the blog section are separate blocks in the template.
if (isset($part) && $part === 'more' && !empty($attributes['pair'])) {
    $wugweb_cl2_cards = array(); $wugweb_cl2_ids = array();
    foreach ($wugweb_cl2 as $b) {
        if ($b['type'] !== 'related' && $b['type'] !== 'next') { continue; }
        foreach ($b['type'] === 'next' ? array($b['item']) : $b['items'] as $it) {
            if (!empty($it['id']) && !in_array((int) $it['id'], $wugweb_cl2_ids, true) && count($wugweb_cl2_ids) < 4) { $wugweb_cl2_ids[] = (int) $it['id']; $wugweb_cl2_cards[] = $it; }
        }
    }
    if (!$wugweb_cl2_cards) { return; }
    echo '<div ' . get_block_wrapper_attributes(array('class' => 'wugweb-case-study-v2 is-part-more is-pair')) . '><section class="case-page case-page--more" aria-label="Related case studies">'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes
    echo wugweb_cl2_related(array('type' => 'related', 'items' => $wugweb_cl2_cards, 'pair' => true)); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside
    echo '</section></div>';
    return;
}
if (wugweb_cl3_active() && wugweb_cl3_has_script_blocks($wugweb_cl2)) { wugweb_cl3_enqueue_script(); } // rail, chips, viewer and loops need the small script

// Group like CaseBlocks.astro: a chapter owns the blocks that carry its chapterId; everything else sits beside it.
// Part: the hero alone, the body (no hero, no related or next), the More part (related and next only), or the whole page ($part comes from render.php).
$wugweb_cl2_part = isset($part) ? $part : 'all';
$wugweb_cl2_groups = array(); $wugweb_cl2_cur = null;
foreach ($wugweb_cl2 as $b) {
    if ($wugweb_cl2_part === 'hero' && $b['type'] !== 'hero') { continue; }
    if ($b['type'] === 'next' && isset($attributes['upNext']) && !$attributes['upNext']) { continue; } // Up next off for this template
    $wugweb_cl2_is_more = in_array($b['type'], array('related', 'next'), true); // the More part: related and next case studies
    if ($wugweb_cl2_part === 'body' && ($b['type'] === 'hero' || $wugweb_cl2_is_more)) { continue; }
    if ($wugweb_cl2_part === 'more' && !$wugweb_cl2_is_more) { continue; }
    if ($b['type'] === 'chapter') { if ($wugweb_cl2_cur) { $wugweb_cl2_groups[] = $wugweb_cl2_cur; } $wugweb_cl2_cur = array('chapter' => $b, 'items' => array()); continue; }
    if (!empty($b['chapterId']) && $wugweb_cl2_cur && $wugweb_cl2_cur['chapter']['id'] === $b['chapterId']) { $wugweb_cl2_cur['items'][] = $b; continue; }
    if ($wugweb_cl2_cur) { $wugweb_cl2_groups[] = $wugweb_cl2_cur; $wugweb_cl2_cur = null; }
    $wugweb_cl2_groups[] = array('solo' => $b);
}
if ($wugweb_cl2_cur) { $wugweb_cl2_groups[] = $wugweb_cl2_cur; }
?>
<div <?php echo get_block_wrapper_attributes(array('class' => 'wugweb-case-study-v2 is-part-' . $wugweb_cl2_part)); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes ?>>
<section class="case-page<?php echo $wugweb_cl2_part === 'all' ? '' : ' case-page--' . esc_attr($wugweb_cl2_part); ?>" aria-label="<?php echo $wugweb_cl2_part === 'hero' ? 'Case study introduction' : ($wugweb_cl2_part === 'more' ? 'More case studies' : 'Case study'); ?>">
<?php foreach ($wugweb_cl2_groups as $g) :
    if (isset($g['solo'])) { echo wugweb_cl2_block($g['solo']); continue; } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- every value is escaped inside wugweb_cl2_block()
    $c = $g['chapter']; ?>
<article class="case-chapter-wrap" aria-labelledby="<?php echo esc_attr($c['id']); ?>-head">
  <article class="case-chapter" id="<?php echo esc_attr($c['id']); ?>" aria-labelledby="<?php echo esc_attr($c['id']); ?>-head">
    <header class="case-chapter-head" data-reveal>
      <h2 class="case-chapter-title" id="<?php echo esc_attr($c['id']); ?>-head"><?php echo esc_html($c['title']); ?></h2>
      <?php if ($c['lead'] !== '') : ?><p class="case-chapter-lead"><?php echo wugweb_cl2_inline($c['lead']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in wugweb_cl2_inline() ?></p><?php endif; ?>
    </header>
    <?php if ($c['paras']) : ?><div class="case-chapter-body" data-reveal><?php foreach ($c['paras'] as $p) { echo '<p class="case-chapter-para">' . wugweb_cl2_inline($p) . '</p>'; } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in wugweb_cl2_inline() ?></div><?php endif; ?>
  </article>
  <?php foreach ($g['items'] as $it) { echo wugweb_cl2_block($it); } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- every value is escaped inside wugweb_cl2_block() ?>
</article>
<?php endforeach; ?>
</section>
</div>
