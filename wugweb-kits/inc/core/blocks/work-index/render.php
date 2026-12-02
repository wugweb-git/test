<?php
/** Work Index — filter chips + case study grid, port of work/index.astro (.work-grid-section). */
defined('ABSPATH') || exit;
$pillars = array('Strategy', 'Brand', 'Experience', 'Engineering', 'Growth', 'Operations');
$kw = array(
  'Strategy' => array('strategy', 'consulting', 'research', 'branding-strategy'),
  'Brand' => array('brand', 'identity', 'naming'),
  'Experience' => array('ux', 'ui', 'design', 'experience', 'product'),
  'Engineering' => array('development', 'engineering', 'web', 'app', 'tech', 'saas', 'platform'),
  'Growth' => array('marketing', 'growth', 'seo', 'martech', 'lead'),
  'Operations' => array('operations', 'qa', 'automation', 'devops', 'support'),
);
$posts = get_posts(array('post_type' => 'case_study', 'post_status' => 'publish', 'numberposts' => max(1, min(300, (int) ($attributes['limit'] ?? 200))), 'orderby' => 'date', 'order' => 'DESC'));
$items = array();
foreach ($posts as $p) {
  $f = wugweb_fields_case_study($p->ID);
  $disc = array_values(array_filter(array_unique(array_map('trim', array_merge(explode(',', (string) get_post_meta($p->ID, 'wugweb_cs_primary_discipline', true)), explode(',', (string) get_post_meta($p->ID, 'wugweb_cs_additional_disciplines', true)))))));
  $hay = strtolower(implode(' ', array_merge($disc, (array) $f['industry'], array($f['client']))));
  $pillar = 'Experience';
  foreach ($pillars as $pl) { foreach ($kw[$pl] as $k) { if (strpos($hay, $k) !== false) { $pillar = $pl; break 2; } } }
  $items[] = array('client' => $f['client'], 'category' => $disc ? implode(', ', $disc) : 'UX Design', 'pillar' => $pillar, 'title' => $f['title'], 'url' => $f['url'], 'media' => $f['image']);
}
if (!$items) { return; }
 // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() output is escaped by core ?><section <?php echo get_block_wrapper_attributes(array('class' => 'wrap work-grid-section', 'id' => 'work-grid-section', 'aria-labelledby' => 'work-grid-title')); ?>>
  <h2 class="sr-only" id="work-grid-title">Case studies</h2>
  <div class="work-filters" role="toolbar" aria-label="Filter case studies" data-reveal>
    <?php foreach (array_merge(array('All'), $pillars) as $c) : ?><button type="button" class="filter-chip" data-category="<?php echo esc_attr($c); ?>" aria-pressed="false"><?php echo esc_html($c); ?></button><?php endforeach; ?>
  </div>
  <label class="work-search" data-reveal><span class="sr-only">Search case studies</span><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg><input type="search" id="work-search" placeholder="Search by client, title or discipline" autocomplete="off"></label>
  <p class="work-status" id="work-status" role="status" aria-live="polite"></p>
  <ul class="work-grid">
    <?php foreach ($items as $w) : echo wugweb_portfolio_card_block(array_merge($w, array('index' => true))); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block output is escaped
    endforeach; ?>
  </ul>
  <div class="work-empty" id="work-empty" hidden><p>No case studies match your search.</p><button type="button" class="btn btn-ghost" id="work-clear">Clear search and filters</button></div>
</section>
