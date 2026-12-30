<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$img = $attributes['imageUrl'] ?? ''; $name = $attributes['title'] ?? ''; $link = $attributes['url'] ?? '';
$tag = ($link && $link !== '#') ? 'a' : 'div';
 // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() output is escaped by core ?><div <?php echo get_block_wrapper_attributes(); ?>><?php echo wugweb_logo_tile_html(array('url' => $img, 'name' => $name), $tag, $tag === 'a' ? $link : ''); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in wugweb_logo_tile_html() ?></div>
