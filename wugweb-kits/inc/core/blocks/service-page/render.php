<?php
/**
 * service-page: thin wrapper composing the pillar's blocks.
 * Experience uses an extended narrative order with the statement, industries,
 * clients and closing-CTA sections; the other five pillars keep the original order.
 */
defined('ABSPATH') || exit;
$p = sanitize_key($attributes['pillar'] ?? 'brand');
$wrap = get_block_wrapper_attributes(array('class' => 'wugweb-service-page'));
$d = wugweb_core_service_data($p);
$title = !empty($d['h1']) ? $d['h1'] : ucfirst($p);

$blk = function ($name, $attrs = null) {
  $json = (is_array($attrs) && $attrs) ? ' ' . wp_json_encode($attrs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : '';
  return '<!-- wp:wugweb/' . $name . $json . ' /-->';
};
$faq = array(
  'heading' => 'Frequently asked questions',
  'lede'    => 'Everything worth knowing before we start on ' . strtolower($title) . '.',
  'items'   => array_map(function ($f) { return array('q' => $f['q'], 'a' => $f['a']); }, (array) ($d['faqs'] ?? array())),
);

$out = '';
if ($p === 'experience') {
  $out .= $blk('service-hero-metrics', array('pillar' => $p));
  if (!empty($d['statement'])) {
    $st = $d['statement'];
    $out .= $blk('intro-statement', array(
      'heading'    => $st['heading'] ?? '',
      'paragraphs' => array_values((array) ($st['paragraphs'] ?? array())),
      'tags'       => array_values((array) ($st['tags'] ?? array())),
    ));
  }
  $out .= $blk('capability-showcase', array('pillar' => $p));
  $out .= $blk('service-impact-bento', array('pillar' => $p));
  $out .= $blk('service-related-work', array('pillar' => $p, 'limit' => 4));
  $out .= $blk('service-mid-cta', array('pillar' => $p));
  if (!empty($d['industries'])) {
    $out .= $blk('industries-served', array(
      'heading' => $d['industries']['heading'] ?? '',
      'intro'   => $d['industries']['intro'] ?? '',
    ));
  }
  $out .= $blk('process-timeline', array('pillar' => $p));
  $out .= $blk('framework-loop', array('pillar' => $p));
  $out .= $blk('toolkit-grid', array('pillar' => $p));
  if ($faq['items']) { $out .= $blk('faq-list', $faq); }
  if (!empty($d['clients'])) {
    $out .= $blk('clients-served', array(
      'heading'       => $d['clients']['heading'] ?? 'Trusted by',
      'headingAccent' => $d['clients']['accent'] ?? '',
    ));
  }
  $out .= $blk('recent-thoughts', array('heading' => $title . ' thinking from the team', 'buttonLabel' => 'Visit our blog', 'count' => 3, 'category' => $p));
  if (!empty($d['closingCta'])) {
    $out .= $blk('cta-band', array(
      'heading'     => $d['closingCta']['heading'] ?? '',
      'text'        => $d['closingCta']['text'] ?? '',
      'buttonLabel' => $d['closingCta']['buttonLabel'] ?? "Let's talk",
    ));
  }
} else {
  foreach (array('service-hero-metrics', 'capability-showcase', 'service-impact-bento', 'process-timeline', 'service-mid-cta', 'framework-loop', 'toolkit-grid') as $b) {
    $out .= $blk($b, array('pillar' => $p));
  }
  if ($faq['items']) { $out .= $blk('faq-list', $faq); }
  $out .= $blk('service-related-work', array('pillar' => $p));
  $out .= $blk('recent-thoughts', array('heading' => $title . ' thinking from the team', 'buttonLabel' => 'Visit our Blog', 'count' => 3, 'category' => $p));
}
echo '<div ' . $wrap . '>' . do_blocks($out) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() output is escaped by core
