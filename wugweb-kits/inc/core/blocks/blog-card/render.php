<?php
$id = wugweb_block_post_id($block ?? null, $attributes, array('post'));
if ($id) { $c = (isset($GLOBALS['wugweb_card_override']['pid']) && (int) $GLOBALS['wugweb_card_override']['pid'] === (int) $id) ? $GLOBALS['wugweb_card_override'] : wugweb_post_card_data($id); }
else {
    $c = array('url' => $attributes['url'] ?? '#', 'title' => $attributes['title'] ?? 'Blog post title', 'excerpt' => $attributes['text'] ?? '', 'topic' => $attributes['eyebrow'] ?? 'Strategy',
        'author' => '', 'minutes' => (int) filter_var($attributes['meta'] ?? '', FILTER_SANITIZE_NUMBER_INT), 'cover' => $attributes['imageUrl'] ?? '', 'alt' => $attributes['imageAlt'] ?? '',
        'accent' => 'var(--svc-strategy)', 'initials' => 'Ww');
}
$row = isset($c['_row']) ? (bool) $c['_row'] : strpos((string) ($attributes['className'] ?? ''), 'is-style-row') !== false;
$featured = (bool) preg_match('/is-style-(featured|landscape)/', (string) ($attributes['className'] ?? ''));
echo '<div ' . get_block_wrapper_attributes() . '>' . ($featured ? wugweb_featured_card_html($c, !empty($c['_anchor'])) : wugweb_post_card_html($c, $row)) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() output is escaped by core 
