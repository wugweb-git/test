<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
/* Blog Card block: renders the core-block blog card (same markup as the patterns) for the post in context. */
$id = wugweb_block_post_id($block ?? null, $attributes, array('post'));
if (!$id) { return; }
echo '<div ' . get_block_wrapper_attributes() . '>' . wugweb_bc_render($id, wugweb_bc_style_from_class($attributes['className'] ?? '')) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core block output
