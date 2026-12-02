<?php
/** Service Related Work — port of #svc-work + lib/work-mapping.ts (disciplines → pillar, de-duplicated on title, featured first). */
defined('ABSPATH') || exit;
$pillar = sanitize_key($attributes['pillar'] ?? 'strategy');
$limit = max(1, min(8, (int) ($attributes['limit'] ?? 4)));
// Which case studies map to the service: wugweb_core_pillar_map() in includes/service-data.php (one rule for every service block).
$seen = array(); $rows = array();
foreach (wugweb_core_pillar_case_studies($pillar) as $p) {
  $disc = wugweb_core_cs_disciplines($p->ID);
  $key = strtolower(trim(get_the_title($p))); if ($key === '' || isset($seen[$key])) { continue; } $seen[$key] = 1;
  $rows[] = array('title' => get_the_title($p), 'client' => wugweb_cs_client($p->ID), 'disc' => $disc, 'url' => get_permalink($p));
}
$rows = array_slice($rows, 0, $limit);
if (!$rows) { return; }
 // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() output is escaped by core ?><section <?php echo get_block_wrapper_attributes(array('class' => 'wrap svc-work', 'id' => 'svc-work', 'aria-labelledby' => 'svc-work-title')); ?>>
  <div class="svc-work-head">
    <h2 data-reveal id="svc-work-title">Work that leads with clarity and delivers with impact</h2>
    <a href="<?php echo esc_url(home_url('/work/')); ?>" class="btn btn-ghost" data-reveal>View all case studies</a>
  </div>
  <ul class="svc-work-grid">
    <?php foreach ($rows as $cs) : ?>
    <li data-reveal><a href="<?php echo esc_url($cs['url']); ?>" class="glass-panel svc-work-card"><div class="card-glow"></div><h3><?php echo esc_html($cs['title']); ?></h3><p><?php echo esc_html($cs['client'] . ($cs['disc'] ? ': ' . implode(', ', $cs['disc']) : '')); ?></p></a></li>
    <?php endforeach; ?>
  </ul>
</section>
