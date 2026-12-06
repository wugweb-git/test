<?php
/**
 * Title: Page: Blog mosaic
 * Slug: wugweb-kits/blog-mosaic
 * Categories: wugweb-pages
 * Description: Blog index mosaic: two core Group grids (columns per breakpoint in blog-index/style.css); cards are real posts / case studies.
 * Keywords: blog,mosaic,featured
 * Inserter: no
 */
defined('ABSPATH') || exit;
if (!function_exists('wugweb_blog_grid')) {
  /** A core Group block used as a grid; the grid itself (columns, gap) is in blog-index/style.css under its class. */
  function wugweb_blog_grid($class, $inner) {
    return '<!-- wp:group ' . wp_json_encode(array('className' => $class)) . ' --><div class="wp-block-group ' . esc_attr($class) . '">' . $inner . '</div><!-- /wp:group -->';
  }
  function wugweb_blog_slot($slot) { return '<!-- wp:wugweb/blog-cards ' . wp_json_encode(array('slot' => $slot)) . ' /-->'; }
}
echo wugweb_blog_grid('featured-grid', wugweb_blog_slot('featured') . wugweb_blog_slot('list')); // phpcs:ignore
echo wugweb_blog_grid('picks-grid', wugweb_blog_slot('picks-rows') . wugweb_blog_slot('picks-big')); // phpcs:ignore
echo wugweb_blog_slot('newsletter'); // phpcs:ignore
