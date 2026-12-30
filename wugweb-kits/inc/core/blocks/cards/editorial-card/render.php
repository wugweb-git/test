<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
/** Editorial Card: alias of Card · Blog post, kept for older content. Renders through the Blog Card block so both stay in sync (styles, variants, markup). */
$id = wugweb_block_post_id($block ?? null, $attributes, array('post'));
if (!$id) { return; }
echo render_block(array('blockName' => 'wugweb/blog-card', 'attrs' => array('postId' => $id, 'className' => (string) ($attributes['className'] ?? '')), 'innerBlocks' => array(), 'innerHTML' => '', 'innerContent' => array())); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Blog Card block output is escaped
