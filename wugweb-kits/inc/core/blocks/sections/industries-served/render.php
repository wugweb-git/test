<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$items = array();
// On a service page (pillar set): the sectors and industries ticked on the page, or else those of the case studies that map to the service.
$pillar = sanitize_key($attributes['pillar'] ?? '');
$used_sec = $pillar ? wugweb_core_service_terms($pillar, 'sector') : array(); // ticked on the page, else from the service's case studies
$used_ind = $pillar ? wugweb_core_service_terms($pillar, 'industry') : array();
// Content panel (section-query.php): picked or page terms choose the sectors; industries under each follow the same filter, or the card setting when filtering by sector.
$sq = wugweb_sq_section_terms($attributes, 'sector');
if ($sq) { $pillar = 'query'; $used_sec = $sq; $sqq = wugweb_sq_get($attributes); $used_ind = $sqq['taxonomy'] === 'sector' ? ($sqq['source'] === 'page' ? (wugweb_core_page_terms('industry') ?: null) : null) : (wugweb_sq_section_terms($attributes, 'industry') ?: null); }
$one_row = $pillar && count($used_sec) < 2; // owner, 11 Dec 2026: fewer than 2 mapped sectors shows one row of the showcase
if ($pillar && (!$used_sec || $one_row)) { $pillar = ''; } // no mapped case studies yet: show the full showcase
$sectors = array(); $fill = array();
foreach ((array) get_terms(array('taxonomy' => 'sector', 'hide_empty' => false)) as $t) {
    $s = array('t' => $t, 'order' => (int) (get_term_meta($t->term_id, 'wugweb_sector_order', true) ?: 99), 'icon' => (string) get_term_meta($t->term_id, 'wugweb_sector_icon', true), 'fill' => false);
    $shown = (bool) get_term_meta($t->term_id, 'wugweb_sector_show', true);
    if ($pillar ? !isset($used_sec[$t->term_id]) : !$shown) { if ($pillar && $shown) { $s['fill'] = true; $fill[] = $s; } continue; }
    $sectors[] = $s;
}
usort($sectors, function ($a, $b) { return $a['order'] <=> $b['order']; });
/* Owner, 17 Dec 2026: a service page shows at least 12 sectors; when its own fall short, the home page showcase (in Order) fills the rest. */
if ($pillar && count($sectors) < 12) { usort($fill, function ($a, $b) { return $a['order'] <=> $b['order']; }); $sectors = array_merge($sectors, array_slice($fill, 0, 12 - count($sectors))); }
/* Owner decision, 11 Dec 2026 (sector-showcase.md): the showcase is the 12 shown sectors in Order; a service page never shows more
   than that and always an even number (the last cards in Order drop); fewer than 2 mapped shows one row of 6. */
$sectors = $pillar ? array_slice($sectors, 0, min(12, count($sectors) - count($sectors) % 2)) : array_slice($sectors, 0, !empty($one_row) ? 6 : 12);
$inds = (array) get_terms(array('taxonomy' => 'industry', 'hide_empty' => false, 'orderby' => 'name'));
/* Card order (sector-showcase.md): the industry's "Order on the sector card" first, then A to Z. */
usort($inds, function ($a, $b) { $oa = get_term_meta($a->term_id, 'wugweb_industry_order', true); $ob = get_term_meta($b->term_id, 'wugweb_industry_order', true); $oa = $oa === '' ? PHP_INT_MAX : (int) $oa; $ob = $ob === '' ? PHP_INT_MAX : (int) $ob; return $oa <=> $ob ?: strcasecmp($a->name, $b->name); });
foreach ($sectors as $s) {
    $names = array();
    foreach ($inds as $in) {
        if (($pillar && $used_ind !== null && !$s['fill'] ? isset($used_ind[$in->term_id]) : get_term_meta($in->term_id, 'wugweb_on_sector_card', true)) && (int) get_term_meta($in->term_id, 'wugweb_sector', true) === (int) $s['t']->term_id) $names[] = html_entity_decode($in->name, ENT_QUOTES);
    }
    $items[] = array(html_entity_decode($s['t']->name, ENT_QUOTES), $s['t']->slug, implode(' · ', array_slice($names, 0, 2)), wugweb_sector_icon($s['icon']));
};
$sd = $attributes['pillar'] ?? '' ? (wugweb_core_service_data($attributes['pillar'])['industries'] ?? array()) : array();
$heading = wugweb_core_attr_or_pillar('wugweb/industries-served', $attributes, 'heading', $sd['heading'] ?? null);
$intro = wugweb_core_attr_or_pillar('wugweb/industries-served', $attributes, 'intro', $sd['intro'] ?? null);
$cta = (string) ($attributes['buttonLabel'] ?? ''); $href = (string) ($attributes['buttonUrl'] ?? ''); // block settings; defaults in block.json
 // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() output is escaped by core ?><section <?php echo get_block_wrapper_attributes(array('class' => 'sectors-section', 'id' => 'sectors', 'aria-labelledby' => 'sectors-title')); ?>><div class="wrap">
<div class="sectors-head"><h2 id="sectors-title" data-reveal><?php echo esc_html($heading); ?></h2><?php if ($intro): ?><p class="sectors-intro" data-reveal><?php echo esc_html($intro); ?></p><?php endif; ?></div>
<ul class="sectors-grid" role="list"><?php foreach ($items as $i => $c): ?><li class="sectors-item" data-reveal data-reveal-delay="<?php echo esc_attr((string) (min($i, 7) * 0.05)); ?>"><a class="sector-card wp-block-group" href="<?php echo esc_url($href . '#' . $c[1]); ?>"><div class="sector-icon-tile"><?php echo $c[3]; // phpcs:ignore ?></div><div class="sector-text"><h3 class="sector-name"><?php echo esc_html($c[0]); ?></h3><p class="sector-industries"><?php echo esc_html($c[2]); ?></p></div></a></li><?php endforeach; ?></ul>
<?php if ($cta && $href): ?><div class="sectors-cta"><a href="<?php echo esc_url($href); ?>" class="btn btn-ghost"><?php echo esc_html($cta); ?></a></div><?php endif; ?>
</div></section>
