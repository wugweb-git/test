<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$args = array('post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => max(1, min(12, (int) ($attributes['count'] ?? 3))), 'ignore_sticky_posts' => true);
/* On a service page (child of /services/), show only posts tagged with that service. */
$svc_page = is_page() ? get_queried_object() : null;
if ($svc_page && $svc_page->post_parent && get_post_field('post_name', $svc_page->post_parent) === 'services' && term_exists($svc_page->post_name, 'services')) {
    $args['tax_query'] = array(array('taxonomy' => 'services', 'field' => 'slug', 'terms' => $svc_page->post_name));
}
/* The service filter replaces the old category setting on service pages. */
if (empty($args['tax_query']) && !empty($attributes['category'])) { $cats = get_terms(array('taxonomy' => 'category', 'name__like' => (string) $attributes['category'], 'fields' => 'ids', 'hide_empty' => true)); if (!$cats || is_wp_error($cats)) { return; } $args['category__in'] = $cats; }
/* Content panel (section-query.php): picked or page terms replace the default query; its count applies either way. */
$sq = wugweb_sq_post_ids($attributes, 'post', (int) $args['posts_per_page']);
if ($sq) { $args = array('post_type' => 'post', 'post_status' => 'publish', 'post__in' => $sq, 'orderby' => 'post__in', 'posts_per_page' => count($sq), 'ignore_sticky_posts' => true); }
else { $args['posts_per_page'] = wugweb_sq_count($attributes, $args['posts_per_page']); }
$q = new WP_Query($args);
if (!$q->have_posts()) { return; }
$heading = $attributes['heading'] ?? 'Thoughts on design, product and strategy';
 // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() output is escaped by core ?><section <?php echo get_block_wrapper_attributes(array('class' => 'wrap blog-teaser', 'id' => 'blog-teaser', 'aria-labelledby' => 'blog-teaser-title')); ?>>
<div class="blog-teaser-head"><div class="btc-head-text"><h2 data-reveal id="blog-teaser-title"><?php echo esc_html($heading); ?></h2></div><a href="<?php echo esc_url($attributes['buttonUrl'] ?? '/blog/'); ?>" class="btn btn-block-mobile btc-cta"><?php echo esc_html($attributes['buttonLabel'] ?? 'View all articles'); ?></a></div>
<ul class="blog-teaser-grid"><?php $i = 0; while ($q->have_posts()): $q->the_post(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core block output (the Blog card) ?><li data-reveal data-reveal-delay="<?php echo esc_attr((string) ($i * 0.12)); ?>"><?php echo wugweb_bc_render(get_the_ID(), 'standard', $i > 0 ? 'bc-row-sm' : ''); ?></li><?php $i++; endwhile; wp_reset_postdata(); ?></ul></section>
