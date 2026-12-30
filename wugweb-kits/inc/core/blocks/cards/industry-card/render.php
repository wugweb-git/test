<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$tid = (int) ($attributes['termId'] ?? 0); if (!$tid && is_object($block ?? null) && !empty($block->context['termId']) && ($block->context['taxonomy'] ?? 'industry') === 'industry') $tid = (int) $block->context['termId'];
$name = $attributes['title'] ?? 'Industry'; $text = $attributes['text'] ?? ''; $url = $attributes['url'] ?? '#'; $svg = '';
if ($tid) { $f = wugweb_fields_industry($tid); if ($f) { $name = $f['name']; $text = $f['sector'] ?: wp_trim_words($f['description'], 10); $url = $f['url']; $svg = $f['icon_svg']; } }
if (!$svg) $svg = '<svg class="sector-icon" aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' . wugweb_icon_use('building-2') . '</svg>';
?><ul <?php echo get_block_wrapper_attributes(array('class' => 'sectors-grid', 'role' => 'list')); ?>><li class="sectors-item"><a class="sector-card wp-block-group" href="<?php echo esc_url($url); ?>"><div class="sector-icon-tile"><?php echo $svg; // phpcs:ignore ?></div><div class="sector-text"><h3 class="sector-name"><?php echo esc_html($name); ?></h3><?php if ($text): ?><p class="sector-industries"><?php echo esc_html($text); ?></p><?php endif; ?></div></a></li></ul>
