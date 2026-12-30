<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
/** Stat Card: services .stat-card-wrap / about .stat-card (counter) / about .value-card. eyebrow = number, title = label, text = copy. metric = live count. */
$n = (string) ($attributes['eyebrow'] ?? ''); $label = (string) ($attributes['title'] ?? ''); $copy = (string) ($attributes['text'] ?? '');
$metric = (string) ($attributes['metric'] ?? '');
if ($metric !== '') {
  $cnt = function ($pt) { $c = wp_count_posts($pt); return isset($c->publish) ? (int) $c->publish : 0; };
  $v = 0;
  if ($metric === 'years') $v = (int) gmdate('Y') - (int) ($attributes['foundedYear'] ?? 2020);
  elseif ($metric === 'projects') $v = $cnt('case_study');
  elseif ($metric === 'clients') $v = wugweb_client_count();
  elseif ($metric === 'industries') { $t = get_terms(array('taxonomy' => 'industry', 'hide_empty' => true, 'fields' => 'ids')); $v = is_wp_error($t) ? 0 : count($t); }
  if ($v > 0) $n = $v . '+';
}
$cls = (string) ($attributes['className'] ?? '');
$is_value = strpos($cls, 'is-style-value') !== false;
if ($is_value) {
  echo '<div ' . get_block_wrapper_attributes(array('class' => 'value-card', 'data-reveal' => '')) . '><span class="value-n">' . esc_html($n) . '</span><h3>' . esc_html($label) . '</h3>' . ($copy !== '' ? '<p>' . esc_html($copy) . '</p>' : '') . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() output is escaped by core 
  return;
}
$m = null; preg_match('/^(\d[\d,.]*)(.*)$/', $n, $m);
// Counter card (styles dark and inverse; About counters): label and index on top, the number, then the line and the
// plus icon (assets/icons, wugweb_icon_use). Inverse is the light card on the dark page.
if (preg_match('/is-style-(dark|inverse)/', $cls)) {
  $idx = trim((string) ($attributes['index'] ?? ''));
  $num = $m ? '<span class="stat-num" data-count-to="' . esc_attr(str_replace(',', '', $m[1])) . '">' . esc_html($m[1]) . '</span><span class="stat-suffix">' . esc_html($m[2]) . '</span>' : '<span class="stat-num is-blank">' . esc_html($n) . '</span>';
  $plus = function_exists('wugweb_icon_use') ? '<span class="stat-plus" aria-hidden="true"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" focusable="false">' . wugweb_icon_use('plus') . '</svg></span>' : '';
  echo '<div ' . get_block_wrapper_attributes(array('class' => 'stat-card-wrap wp-block-group is-counter', 'data-reveal' => '')) . '><div class="stat-top"><p class="stat-label">' . esc_html($label) . '</p>' . ($idx !== '' ? '<span class="stat-index" aria-hidden="true">' . esc_html($idx) . '</span>' : '') . '</div><span class="stat-n">' . $num . '</span><div class="stat-bottom">' . ($copy !== '' ? '<p class="stat-copy">' . esc_html($copy) . '</p>' : '<span></span>') . $plus . '</div></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts; wrapper escaped by core
  return;
}
 // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() output is escaped by core ?><div <?php echo get_block_wrapper_attributes(array('class' => 'stat-card-wrap', 'data-reveal' => '')); ?>><span class="stat-n"><?php if ($m): ?><span class="stat-num" data-count-to="<?php echo esc_attr(str_replace(',', '', $m[1])); ?>"><?php echo esc_html($m[1]); ?></span><span class="stat-suffix"><?php echo esc_html($m[2]); ?></span><?php else: ?><span class="stat-num is-blank"><?php echo esc_html($n); ?></span><?php endif; ?></span><p class="stat-label"><?php echo esc_html($label); ?></p><?php if ($copy !== ''): ?><p class="stat-copy"><?php echo esc_html($copy); ?></p><?php endif; ?></div>
