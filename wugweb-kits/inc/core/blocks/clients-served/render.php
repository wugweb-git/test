<?php
$logos = array();
// On a service page (pillar set): the clients ticked on the page (Clients box in the page editor);
// none ticked, the clients of the case studies that map to the service. Wall order either way; only clients with a Trusted by logo.
$pillar = sanitize_key($attributes['pillar'] ?? '');
$keep = $pillar ? wugweb_core_service_terms($pillar, 'client') : null;
$sq = wugweb_sq_section_terms($attributes, 'client'); // Content panel (section-query.php)
if ($sq) { $keep = $sq; }
foreach ((array) get_terms(array('taxonomy' => 'client', 'hide_empty' => false, 'meta_key' => 'wugweb_wall_order', 'orderby' => 'meta_value_num', 'order' => 'ASC')) as $t) {
  if (is_wp_error($t)) { continue; }
  if ($keep !== null && !isset($keep[$t->term_id])) { continue; }
  $u = (string) get_term_meta($t->term_id, 'wugweb_wall_logo', true); if ($u === '') { continue; }
  $alt = trim(sanitize_text_field((string) get_term_meta($t->term_id, 'wugweb_wall_logo_alt', true))); // Client details > Logo alt text; empty: "Name logo"
  $logos[] = array('url' => $u, 'name' => html_entity_decode($t->name, ENT_QUOTES), 'alt' => $alt);
}
if (!$logos) { return; }
$split = 14; $sd = $pillar ? (wugweb_core_service_data($pillar)['clients'] ?? array()) : array();
$heading = wugweb_core_attr_or_pillar('wugweb/clients-served', $attributes, 'heading', $sd['heading'] ?? null);
$accent = wugweb_core_attr_or_pillar('wugweb/clients-served', $attributes, 'headingAccent', $sd['accent'] ?? null);
if (($pillar || $sq) && count($logos) < $split) { $split = (int) ceil(count($logos) / 2); } // keep the title mid-wall on a short list
$tile = function ($l) { return '<li class="logo-tile">' . (!empty($l['url']) ? '<img src="' . esc_url($l['url']) . '" alt="' . esc_attr(($l['alt'] ?? '') !== '' ? $l['alt'] : $l['name'] . ' logo') . '" loading="lazy" decoding="async" />' : '<span class="wugweb-ph" style="--ph-ar:16/9;border-radius:inherit" aria-hidden="true"></span>') . '</li>'; };
 // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() output is escaped by core ?><section <?php echo get_block_wrapper_attributes(array('class' => 'logos-band', 'id' => 'logos-band', 'aria-labelledby' => 'logos-band-title')); ?>><div class="wrap logos" data-scroll="fade-up"><ul class="logo-grid" data-scroll="assemble"><?php
foreach (array_slice($logos, 0, $split) as $l) echo $tile($l); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- tile closure escapes its values 
?><li class="logo-grid-title" data-assemble-static><h2 class="logos-heading" data-reveal id="logos-band-title"><?php echo esc_html($heading); ?> <span><?php echo esc_html($accent); ?></span></h2></li><?php
foreach (array_slice($logos, $split) as $l) echo $tile($l); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- tile closure escapes its values 
?></ul></div></section>
