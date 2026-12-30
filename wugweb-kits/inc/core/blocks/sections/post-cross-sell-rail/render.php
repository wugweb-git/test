<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
/** Post Cross-Sell Rail: "More insights" under an article, three Blog cards (the core-block card from the blog pattern). */
$cur = wugweb_block_post_id($block ?? null, $attributes, array());
$posts = array();
if ($cur && function_exists('wugweb_post_card_data')) {
    $cats = wp_get_post_categories($cur);
    $ids = array();
    if ($cats) { $ids = get_posts(array('post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 3, 'fields' => 'ids', 'post__not_in' => array($cur), 'category__in' => $cats)); }
    if (count($ids) < 3) {
        $ids = array_merge($ids, get_posts(array('post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 3 - count($ids), 'fields' => 'ids', 'post__not_in' => array_merge(array($cur), $ids))));
    }
    $posts = $ids;
}
if (!$posts) { return; }
$blog_id = (int) get_option('page_for_posts');
$blog_url = $blog_id ? get_permalink($blog_id) : home_url('/blog/');
 // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() output is escaped by core ?><div <?php echo get_block_wrapper_attributes(array('class' => 'post-cross-sell-rail')); ?>><section class="wrap article-related" id="related-posts" aria-labelledby="related-posts-title"><div class="related-head"><h2 id="related-posts-title">More insights</h2><a href="<?php echo esc_url($blog_url); ?>" class="btn btn-ghost">All insights</a></div><ul class="related-grid is-posts" role="list"><?php foreach ($posts as $pid): ?><li><?php echo wugweb_bc_render($pid, 'standard'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core block output ?></li><?php endforeach; ?></ul></section></div>
