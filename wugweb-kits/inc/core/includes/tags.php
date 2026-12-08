<?php
/**
 * Tag: the core Post Terms block is the one tag component (Styles > Blocks > Post Terms).
 * Variations: Chip (outlined), Pill (filled) and Blend (see-through fill with blur, over media). States: default, hover, focus. CSS: assets/css/wugweb-blocks.css ("Tag").
 * Every hand-built tag list prints the same markup as Post Terms through this helper, so there is one tag everywhere.
 */
defined('ABSPATH') || exit;

/**
 * @param array  $items  Names (strings) or [name, url] pairs. A url makes the tag a link.
 * @param string $style  'chip', 'pill' or 'blend'.
 * @param array  $args   taxonomy (class only), label (aria-label), prefix (visible label), class (extra classes).
 */
function wugweb_tags_html(array $items, $style = 'chip', array $args = array()) {
    $items = array_values(array_filter($items, function ($i) { return is_array($i) ? (string) ($i[0] ?? '') !== '' : (string) $i !== ''; }));
    if (!$items) { return ''; }
    $style = in_array($style, array('pill', 'blend'), true) ? $style : 'chip';
    $class = 'wp-block-post-terms taxonomy-' . sanitize_html_class($args['taxonomy'] ?? 'post_tag') . ' is-style-' . $style;
    if (!empty($args['class'])) { $class .= ' ' . implode(' ', array_map('sanitize_html_class', preg_split('/\s+/', (string) $args['class']))); }
    $o = '<div class="' . esc_attr($class) . '"' . (!empty($args['label']) ? ' role="group" aria-label="' . esc_attr($args['label']) . '"' : '') . '>';
    if (!empty($args['prefix'])) { $o .= '<span class="wp-block-post-terms__prefix">' . esc_html($args['prefix']) . '</span>'; }
    foreach ($items as $i) {
        $name = is_array($i) ? (string) $i[0] : (string) $i;
        $url = is_array($i) ? (string) ($i[1] ?? '') : '';
        $o .= $url !== '' ? '<a href="' . esc_url($url) . '" rel="tag">' . esc_html($name) . '</a>' : '<span>' . esc_html($name) . '</span>';
    }
    return $o . '</div>';
}
