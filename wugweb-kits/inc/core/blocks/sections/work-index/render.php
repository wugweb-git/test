<?php
/** Work Index — filter chips + case study grid, port of work/index.astro (.work-grid-section). */
defined('ABSPATH') || exit;
// Filter chips and the words that place a case study under each are the block's settings (pillars, owner 18 Dec 2026).
$pillars = array(); $kw = array();
foreach ((array) ($attributes['pillars'] ?? array()) as $it) { $nm = trim((string) ($it['name'] ?? '')); if ($nm === '') { continue; } $pillars[] = $nm; $kw[$nm] = array_values(array_filter(array_map('trim', explode(',', strtolower((string) ($it['keywords'] ?? '')))))); }
$fallback_pillar = (string) ($attributes['fallbackPillar'] ?? ''); $fallback_cat = (string) ($attributes['fallbackCategory'] ?? '');
$posts = get_posts(array('post_type' => 'case_study', 'post_status' => 'publish', 'numberposts' => max(1, min(300, (int) ($attributes['limit'] ?? 200))), 'orderby' => 'date', 'order' => 'DESC'));
$items = array(); $counts = array();
foreach ($posts as $p) {
  $f = wugweb_fields_case_study($p->ID);
  $card = wugweb_work_card_data($p->ID); // thumbnail clip with its poster, else the cover, as every other case study card
  $disc = array_values(array_filter(array_unique(array_map('trim', array_merge(explode(',', (string) get_post_meta($p->ID, 'wugweb_cs_primary_discipline', true)), explode(',', (string) get_post_meta($p->ID, 'wugweb_cs_additional_disciplines', true)))))));
  // Every pillar the case study touches (all its disciplines and services), so each chip finds its work.
  $hay = strtolower(implode(' ', array_merge($disc, wugweb_term_names($p->ID, 'discipline'), wugweb_term_names($p->ID, 'services'))));
  $match = array();
  foreach ($pillars as $pl) { foreach ($kw[$pl] as $k) { if (preg_match('/\b' . preg_quote($k, '/') . '/', $hay)) { $match[] = $pl; break; } } }
  if (!$match && $fallback_pillar !== '') { $match = array($fallback_pillar); }
  foreach ($match as $pl) { $counts[$pl] = ($counts[$pl] ?? 0) + 1; }
  $items[] = array('client' => $f['client'], 'category' => $disc ? implode(', ', $disc) : $fallback_cat, 'pillar' => implode(',', $match), 'title' => $f['title'], 'url' => $f['url'], 'media' => $card['media'], 'poster' => $card['poster']);
}
$pillars = array_values(array_filter($pillars, function ($pl) use ($counts) { return !empty($counts[$pl]); })); // no chip that would show nothing
if (!$items) { return; }
 // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() output is escaped by core ?><section <?php echo get_block_wrapper_attributes(array('class' => 'wrap work-grid-section', 'id' => 'work-grid-section', 'aria-labelledby' => 'work-grid-title')); ?>>
  <h2 class="sr-only" id="work-grid-title"><?php echo esc_html($attributes['listTitle'] ?? ''); ?></h2>
  <div class="work-filters" role="toolbar" aria-label="<?php echo esc_attr($attributes['filterLabel'] ?? ''); ?>" data-reveal>
    <?php foreach (array_merge(array((string) ($attributes['allLabel'] ?? '')), $pillars) as $c) : ?><button type="button" class="filter-chip" data-category="<?php echo esc_attr($c); ?>" aria-pressed="false"><?php echo esc_html($c); ?></button><?php endforeach; ?>
  </div>
  <label class="work-search" data-reveal><span class="sr-only"><?php echo esc_html($attributes['searchLabel'] ?? ''); ?></span><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><?php echo wugweb_icon_use('search'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></svg><input type="search" id="work-search" placeholder="<?php echo esc_attr($attributes['searchPlaceholder'] ?? ''); ?>" autocomplete="off"></label>
  <p class="work-status" id="work-status" role="status" aria-live="polite"></p>
  <ul class="work-grid">
    <?php foreach ($items as $w) : echo wugweb_portfolio_card_block(array_merge($w, array('index' => true))); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block output is escaped
    endforeach; ?>
  </ul>
  <div class="work-empty" id="work-empty" hidden><p><?php echo esc_html($attributes['emptyText'] ?? ''); ?></p><button type="button" class="btn btn-ghost" id="work-clear"><?php echo esc_html($attributes['clearLabel'] ?? ''); ?></button></div>
</section>
