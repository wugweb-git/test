<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
/* Source note: highlights where a stat or claim comes from. Label, source name (linked only when the URL is https) and optional date. No name, no output. */
$name = trim((string) ($attributes['name'] ?? ''));
if ($name === '') { return; }
$label = trim((string) ($attributes['label'] ?? '')) ?: 'Source';
$url = trim((string) ($attributes['url'] ?? ''));
$date = trim((string) ($attributes['date'] ?? ''));
$linked = $url !== '' && preg_match('#^https://#i', $url);
$name_html = $linked
    ? '<a href="' . esc_url($url) . '" target="_blank" rel="noopener">' . esc_html($name) . '<span class="sr-only"> (opens in a new tab)</span></a>'
    : esc_html($name);
 // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() output is escaped by core; $name_html is escaped above ?><aside <?php echo get_block_wrapper_attributes(array('class' => 'wrap source-note')); ?>>
<p class="source-note-line"><span class="source-note-label"><?php echo esc_html($label); ?>:</span> <span class="source-note-name"><?php echo $name_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above ?></span><?php if ($date !== ''): ?> <span class="source-note-date">(<?php echo esc_html($date); ?>)</span><?php endif; ?></p>
</aside>
