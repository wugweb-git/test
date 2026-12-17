<?php
/** Sitemap Index — .sitemap-grid from footer/sitemap.astro, fed by WordPress content. */
defined('ABSPATH') || exit;
$pages = array('/' => 'Home', '/about/' => 'About', '/services/' => 'Services', '/work/' => 'Work', '/blog/' => 'Blog', '/faq/' => 'FAQ', '/contact-us/' => 'Contact', '/impact/' => 'Impact', '/subscription/' => 'Subscription');
// Unpublished pages (Impact, Subscription: owner, 11 Dec 2026) drop out; they come back when published again.
$pages = array_filter($pages, 'wugweb_page_path_is_live', ARRAY_FILTER_USE_KEY);
$services = get_pages(array('parent' => (int) (get_page_by_path('services')->ID ?? 0), 'sort_column' => 'menu_order,post_title'));
$cs = get_posts(array('post_type' => 'case_study', 'post_status' => 'publish', 'numberposts' => -1, 'fields' => 'ids', 'orderby' => 'date', 'order' => 'DESC'));
$posts = get_posts(array('post_type' => 'post', 'post_status' => 'publish', 'numberposts' => -1, 'fields' => 'ids', 'orderby' => 'date', 'order' => 'DESC', 'ignore_sticky_posts' => true));
$legal = array('/privacy-policy/' => 'Privacy Policy', '/cookie-policy/' => 'Cookie Policy', '/terms-of-use/' => 'Terms of Use', '/refund-policy/' => 'Refund Policy');
$col = function ($n, $title, $items, $more_url = '', $more_n = 0) { ?>
  <div class="sitemap-col">
    <div class="sitemap-col-head"><span class="sitemap-n"><?php echo esc_html($n); ?></span><h2><?php echo esc_html($title); ?></h2></div>
    <ul>
      <?php foreach ($items as $url => $label) : ?><li><a href="<?php echo esc_url(home_url($url)); ?>"><?php echo esc_html($label); ?></a></li><?php endforeach; ?>
      <?php if ($more_n > 0) : ?><li><a href="<?php echo esc_url(home_url($more_url)); ?>" class="sitemap-more">… and <?php echo (int) $more_n; ?> more</a></li><?php endif; ?>
    </ul>
  </div>
<?php };
$svc = array(); foreach ($services as $s) { $svc[wp_make_link_relative(get_permalink($s))] = get_the_title($s); }
$csl = array(); foreach (array_slice($cs, 0, 24) as $id) { $csl[wp_make_link_relative(get_permalink($id))] = get_the_title($id); }
$pl = array(); foreach (array_slice($posts, 0, 24) as $id) { $pl[wp_make_link_relative(get_permalink($id))] = get_the_title($id); }
// Column mode (owner, 17 Dec 2026): the Sitemap page is core blocks; this block fills only the queried columns (services, case studies, posts).
$column = (string) ($attributes['column'] ?? '');
if ($column !== '') {
    $cols = array('services' => array('02', 'Services (' . count($svc) . ')', $svc, '', 0), 'case-studies' => array('03', 'Case studies (' . count($cs) . ')', $csl, '/work/', max(0, count($cs) - 24)), 'posts' => array('04', 'Blog posts (' . count($posts) . ')', $pl, '/blog/', max(0, count($posts) - 24)));
    if (!isset($cols[$column])) { return; }
    ob_start(); call_user_func_array($col, $cols[$column]); $one = trim(ob_get_clean());
    $one = preg_replace('#^<div class="sitemap-col">#', '<div ' . get_block_wrapper_attributes(array('class' => 'sitemap-col')) . '>', $one, 1);
    echo $one; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts above
    return;
}
?>
<section <?php echo get_block_wrapper_attributes(array('class' => 'wrap static-page sitemap', 'id' => 'static-page')); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() output is escaped by core ?>>
  <div class="sitemap-grid" data-reveal>
    <?php
    $col('01', 'Pages', $pages);
    $col('02', 'Services (' . count($svc) . ')', $svc);
    $col('03', 'Case studies (' . count($cs) . ')', $csl, '/work/', max(0, count($cs) - 24));
    $col('04', 'Blog posts (' . count($posts) . ')', $pl, '/blog/', max(0, count($posts) - 24));
    $col('05', 'Legal', $legal);
    ?>
  </div>
</section>
