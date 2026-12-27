<?php
/**
 * Service Tool Stack: the tools a service is executed with, grouped by each tool's own capability.
 * Tools come from the tool taxonomy: ticked on the page (Tools box in the page editor) win; none ticked, the tools tagged on the service's case studies.
 * A tool's group is its own Notion "Capability Area" (term meta wugweb_notion_data); services hold no tool data.
 * Tools with no Notion record go last under "Other tools". Groups are ordered by size, then A to Z.
 * Markup matches the page-built stacks (is-style-service-tools).
 */
defined('ABSPATH') || exit;
$pillar = sanitize_key($attributes['pillar'] ?? 'strategy');
$d = wugweb_core_service_data($pillar) ?: array();
$heading = trim((string) ($attributes['heading'] ?? '')) ?: (string) ($d['toolsTitle'] ?? 'Tools we work with');
$other = 'Other tools';
$groups = array(); $labels = array();
foreach (array_keys(wugweb_core_service_terms($pillar, 'tool')) as $tid) {
  $t = get_term($tid, 'tool');
  if (!$t || is_wp_error($t)) { continue; }
  $nd = get_term_meta($t->term_id, 'wugweb_notion_data', true);
  $nd = is_array($nd) ? $nd : (array) json_decode((string) $nd, true);
  $cap = trim((string) get_term_meta($t->term_id, 'wugweb_capability_area', true));
  $label = html_entity_decode($cap !== '' ? $cap : (string) ($nd['Capability Area'] ?? ''), ENT_QUOTES);
  $label = trim($label) ?: $other;
  // "UX/UI & Design Systems" and "UX, UI & Design Systems" are one area spelt two ways in Notion: group on letters only.
  $key = strtolower(preg_replace('/[^a-z]/i', '', $label));
  $labels[$key] = $labels[$key] ?? $label;
  $groups[$key][] = $t;
}
if (!$groups) { return; }
$okey = strtolower(preg_replace('/[^a-z]/i', '', $other));
uksort($groups, function ($a, $b) use ($groups, $labels, $okey) {
  if ($a === $okey || $b === $okey) { return $a === $okey ? 1 : -1; }
  return (count($groups[$b]) <=> count($groups[$a])) ?: strcasecmp($labels[$a], $labels[$b]);
});
$wrap = get_block_wrapper_attributes(array('class' => 'wp-block-group alignfull wrap is-style-service-tools'));
$o = '<section ' . $wrap . '><h2 class="wp-block-heading">' . esc_html($heading) . '</h2><div class="wp-block-group service-tools-grid">';
foreach ($groups as $key => $terms) {
  usort($terms, function ($a, $b) { return strcasecmp($a->name, $b->name); });
  $o .= '<div class="wp-block-group service-tools-cat"><p class="service-tools-label">' . esc_html($labels[$key]) . '</p><ul class="wp-block-list">';
  foreach ($terms as $t) {
    $icon = function_exists('wugweb_icon_url') ? wugweb_icon_url('term', $t->term_id) : '';
    $o .= '<li>' . ($icon ? '<span class="wp-block-icon"><img src="' . esc_url($icon) . '" alt="" width="16" height="16" loading="lazy" decoding="async"></span>' : '') . esc_html(html_entity_decode($t->name, ENT_QUOTES)) . '</li>';
  }
  $o .= '</ul></div>';
}
echo $o . '</div></section>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from esc_html()/esc_url() and get_block_wrapper_attributes()
