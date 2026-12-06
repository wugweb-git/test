<?php
/** announcement-bar: slim strip above the header. Off by default; optional date window; dismissal remembered per message. */
defined('ABSPATH') || exit;
if (empty($attributes['enabled'])) { return; }
$msg = trim((string) ($attributes['message'] ?? ''));
if ($msg === '') { return; }
$now = current_time('timestamp');
$start = trim((string) ($attributes['startDate'] ?? ''));
$end = trim((string) ($attributes['endDate'] ?? ''));
if ($start !== '' && strtotime($start) && $now < strtotime($start)) { return; }
if ($end !== '' && strtotime($end) && $now > strtotime($end)) { return; }
$label = trim((string) ($attributes['linkLabel'] ?? ''));
$href = trim((string) ($attributes['linkUrl'] ?? ''));
$inline = (($attributes['layout'] ?? 'strip') === 'inline');
// Strip only: not on the page the strip links to, or below it (no "Read the blog" on the blog).
$link_path = $href !== '' ? untrailingslashit((string) wp_parse_url($href, PHP_URL_PATH)) : '';
$req_path = untrailingslashit((string) wp_parse_url(isset($_SERVER['REQUEST_URI']) ? wp_unslash($_SERVER['REQUEST_URI']) : '', PHP_URL_PATH)); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- path only compared, never output
if (!$inline && $link_path !== '' && ($req_path === $link_path || strpos($req_path . '/', $link_path . '/') === 0)) { return; }
if (!$inline && (is_singular('post') || is_home() || is_category() || is_tag())) { return; }
$key = 'wugwebAnn:' . substr(md5($msg . $label . $href . ($inline ? 'i' : '')), 0, 10);
$wrap = get_block_wrapper_attributes(array('class' => 'wugweb-announcement' . ($inline ? ' is-inline' : ' is-strip'), 'role' => 'region', 'aria-label' => 'Announcement', 'data-key' => $key));
?>
<div <?php echo $wrap; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() output is escaped by core ?>>
  <p class="ann-text"><span class="ann-msg"><?php echo esc_html($msg); ?></span><?php if ($label !== '' && $href !== '') : ?> <a class="ann-link" href="<?php echo esc_url($href); ?>"><?php echo esc_html($label); ?></a><?php endif; ?></p>
  <?php if (!empty($attributes['dismissible'])) : ?><button type="button" class="ann-close" aria-label="Dismiss announcement"><svg stroke-linejoin="round" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true" focusable="false"><?php echo wugweb_icon_use('x'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></svg></button><?php endif; ?>
</div>
<script>try{if(localStorage.getItem(<?php echo wp_json_encode($key); ?>)){document.currentScript.previousElementSibling.hidden=true;}}catch(e){}</script>
