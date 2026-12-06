<?php
/** announcement-bar: the yellow bar. In its place on desktop; below 1200px it rides the bottom of the screen while the reader is in its part of the page. Off by default; optional date window; dismissal remembered per message. */
defined('ABSPATH') || exit;
if (empty($attributes['enabled'])) { return; }
// Single entries only (posts, case studies, other post types). Never on pages or listings: blog, work, archives, search.
if (!is_singular() || is_singular('page')) { return; }
$msg = trim((string) ($attributes['message'] ?? ''));
if ($msg === '') { return; }
$now = current_time('timestamp');
$start = trim((string) ($attributes['startDate'] ?? ''));
$end = trim((string) ($attributes['endDate'] ?? ''));
if ($start !== '' && strtotime($start) && $now < strtotime($start)) { return; }
if ($end !== '' && strtotime($end) && $now > strtotime($end)) { return; }
$label = trim((string) ($attributes['linkLabel'] ?? ''));
$href = trim((string) ($attributes['linkUrl'] ?? ''));
$key = 'wugwebAnn:' . substr(md5($msg . $label . $href), 0, 10);
$wrap = get_block_wrapper_attributes(array('class' => 'wugweb-announcement', 'role' => 'region', 'aria-label' => 'Announcement', 'data-key' => $key));
?>
<div class="wugweb-announcement-slot"><div <?php echo $wrap; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() output is escaped by core ?>>
  <p class="ann-text"><?php echo esc_html($msg); ?><?php if ($label !== '' && $href !== '') : ?> <a class="ann-link" href="<?php echo esc_url($href); ?>"><?php echo esc_html($label); ?></a><?php endif; ?></p>
  <?php if (!empty($attributes['dismissible'])) : ?><button type="button" class="ann-close" aria-label="Dismiss announcement"><svg stroke-linejoin="round" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true" focusable="false"><?php echo wugweb_icon_use('x'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></svg></button><?php endif; ?>
</div></div>
<script>try{if(localStorage.getItem(<?php echo wp_json_encode($key); ?>)){document.currentScript.previousElementSibling.hidden=true;}}catch(e){}</script>
