<?php
/** sticky-bar: phone-only bar pinned to the bottom. Off by default; optional posts-only and date window. Behaviour in view.js. */
defined('ABSPATH') || exit;
if (empty($attributes['enabled'])) { return; }
if (!empty($attributes['postsOnly']) && !is_singular('post')) { return; }
$msg = trim((string) ($attributes['message'] ?? ''));
$label = trim((string) ($attributes['buttonLabel'] ?? ''));
$href = trim((string) ($attributes['buttonUrl'] ?? ''));
if ($msg === '' || $label === '' || $href === '') { return; }
$now = current_time('timestamp');
$start = trim((string) ($attributes['startDate'] ?? ''));
$end = trim((string) ($attributes['endDate'] ?? ''));
if ($start !== '' && strtotime($start) && $now < strtotime($start)) { return; }
if ($end !== '' && strtotime($end) && $now > strtotime($end)) { return; }
$key = 'wugwebSticky:' . substr(md5($msg . $label . $href), 0, 10);
$wrap = get_block_wrapper_attributes(array('class' => 'wugweb-sticky-bar', 'role' => 'region', 'aria-label' => 'Promotion', 'data-key' => $key, 'data-after' => (string) max(0, (int) ($attributes['showAfter'] ?? 400)), 'hidden' => ''));
?>
<div <?php echo $wrap; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() output is escaped by core ?>>
  <p class="sticky-text"><?php echo esc_html($msg); ?></p>
  <a class="sticky-btn" href="<?php echo esc_url($href); ?>"><?php echo esc_html($label); ?></a>
  <button type="button" class="sticky-close" aria-label="Close promotion"><svg stroke-linejoin="round" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true" focusable="false"><?php echo wugweb_icon_use('x'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></svg></button>
</div>
