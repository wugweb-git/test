<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$logos = array(); $fill = array();
// On a service page (pillar set): the clients ticked on the page (Clients box in the page editor);
// none ticked, the clients of the case studies that map to the service. Wall order either way; only clients with a Trusted by logo.
$pillar = sanitize_key($attributes['pillar'] ?? '');
$keep = $pillar ? wugweb_core_service_terms($pillar, 'client') : null;
$sq = wugweb_sq_section_terms($attributes, 'client'); // Content panel (section-query.php)
if ($sq) { $keep = $sq; }
foreach ((array) get_terms(array('taxonomy' => 'client', 'hide_empty' => false, 'meta_key' => 'wugweb_wall_order', 'orderby' => 'meta_value_num', 'order' => 'ASC')) as $t) {
  if (is_wp_error($t)) { continue; }
  $u = function_exists('wugweb_icon_url') ? wugweb_icon_url('term', $t->term_id) : ''; if ($u === '') { $u = (string) get_term_meta($t->term_id, 'wugweb_wall_logo', true); } if ($u === '') { continue; }
  $alt = trim(sanitize_text_field((string) get_term_meta($t->term_id, 'wugweb_wall_logo_alt', true))); // Client details > Logo alt text; empty: "Name logo"
  $l = array('url' => $u, 'name' => html_entity_decode($t->name, ENT_QUOTES), 'alt' => $alt);
  if ($keep !== null && !isset($keep[$t->term_id])) { $fill[] = $l; continue; }
  $logos[] = $l;
}
/* Owner, 17 Dec 2026: a service page shows at least 12 logos; when its own clients fall short, the home page wall (wall order) fills the rest. */
if ($keep !== null && count($logos) < 12) { $logos = array_merge($logos, array_slice($fill, 0, 12 - count($logos))); }
if (!$logos) { return; }
$split = 14; $sd = $pillar ? (wugweb_core_service_data($pillar)['clients'] ?? array()) : array();
$heading = wugweb_core_attr_or_pillar('wugweb/clients-served', $attributes, 'heading', $sd['heading'] ?? null);
$accent = wugweb_core_attr_or_pillar('wugweb/clients-served', $attributes, 'headingAccent', $sd['accent'] ?? null);
if (($pillar || $sq) && count($logos) < $split) { $split = (int) ceil(count($logos) / 2); } // keep the title mid-wall on a short list
// client-assembly-grid.md: phones 4 across, up to 32 logos, 12 above the title; 6 across, up to 34.
// No part rows (owner, 11 Dec 2026): every row is full except the one holding the title. Logos that would leave a
// part row are hidden at that width, last ones first; on a short list the title moves to where the rows close.
$fits = function ($m, $cols, $before, $tw) { // $m tiles, $before of them ahead of a title $tw cells wide (flex wrap)
  $rows = array(); $row = 0; $has = false; $before = min($before, $m);
  for ($i = 0; $i <= $m; $i++) {
    if ($i === $before) { if ($row + $tw > $cols) { $rows[] = array($row, $has); $row = 0; $has = false; } $row += $tw; $has = true; }
    if ($i < $m) { $row++; }
    while ($row >= $cols) { $rows[] = array($cols, $has); $row -= $cols; $has = $row > 0 && $has && false; }
  }
  if ($row) { $rows[] = array($row, $has); }
  foreach ($rows as $r) { if ($r[0] < $cols && !$r[1]) { return false; } }
  return true;
};
$n = count($logos); $desk = 0; $dsplit = $split;
for ($m = min($n, 34); $m > 0 && !$desk; $m--) {
  $want = min($split, $m);
  for ($d = 0; $d <= min($m, 6) && !$desk; $d++) { foreach (array($want - $d, $want + $d) as $sp) { if ($sp >= 0 && $sp <= $m && $fits($m, 6, $sp, 2)) { $desk = $m; $dsplit = $sp; break; } } }
}
if (!$desk) { $desk = min($n, 34); } else { $split = $dsplit; }
$ph_top = min($split, 12) - (min($split, 12) % 4); // whole phone rows above the title
$phone = 0; for ($m = min($n, 32); $m > 0 && !$phone; $m--) { if ($fits($m, 4, $ph_top, 4)) { $phone = $m; } }
if (!$phone) { $phone = min($n, 32); } // too few to close a row: show them all
// Phone order: the first $ph_top logos, the title, then the rest (CSS order), so logos $ph_top..$split-1 move below the title.
$tile = function ($l, $i) use ($desk, $phone, $ph_top) {
  $c = array('logo-tile'); if ($i >= $desk) { $c[] = 'is-desk-off'; } if ($i >= $phone) { $c[] = 'is-phone-off'; } if ($i >= $ph_top) { $c[] = 'is-phone-after'; }
  return str_replace('class="logo-tile"', 'class="' . implode(' ', $c) . '"', wugweb_logo_tile_html($l, 'li'));
}; // logo card: includes/logo-mark.php, shared with the Card · Client logo block
 // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() output is escaped by core ?><section <?php echo get_block_wrapper_attributes(array('class' => 'logos-band', 'id' => 'logos-band', 'aria-labelledby' => 'logos-band-title')); ?>><div class="wrap logos"><ul class="logo-grid" data-scroll="assemble"><?php
foreach (array_slice($logos, 0, $split) as $i => $l) echo $tile($l, $i); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- tile closure escapes its values 
?><li class="logo-grid-title" data-assemble-static><h2 class="logos-heading" data-appear-static id="logos-band-title"><?php echo esc_html($heading); ?> <span><?php echo esc_html($accent); ?></span></h2></li><?php
foreach (array_slice($logos, $split) as $i => $l) echo $tile($l, $split + $i); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- tile closure escapes its values 
?></ul></div></section>
