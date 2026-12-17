<?php
global $wpdb;
$o = get_option('rank-math-options-sitemap');
echo "home ", parse_url(home_url(), PHP_URL_HOST) === 'wugweb.com' ? 'production' : 'test', "\n";
foreach (array('post','page','case_study') as $pt) {
  $pub = (int) $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type=%s AND post_status='publish'", $pt));
  $noidx = (int) $wpdb->get_var($wpdb->prepare("SELECT COUNT(DISTINCT p.ID) FROM {$wpdb->posts} p JOIN {$wpdb->postmeta} m ON m.post_id=p.ID AND m.meta_key='rank_math_robots' WHERE p.post_type=%s AND p.post_status='publish' AND m.meta_value LIKE %s", $pt, '%noindex%'));
  echo "$pt published=$pub noindex_meta=$noidx sitemap_on=", var_export($o["pt_{$pt}_sitemap"] ?? null, true), "\n";
}
echo "exclude_posts=", var_export($o['exclude_posts'] ?? '', true), " items_per_page=", var_export($o['items_per_page'] ?? null, true), " include_images=", var_export($o['include_images'] ?? null, true), "\n";
echo "rm_sitemap_cache_files=", var_export(class_exists('\RankMath\Sitemap\Cache') ? 'class present' : 'n/a', true), "\n";
$c = (int) $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->options} WHERE option_name LIKE '%rank_math%sitemap%' OR option_name LIKE '_transient%sitemap%'");
echo "sitemap-related options/transients=$c\n";
foreach ($wpdb->get_col("SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE '%sitemap%' LIMIT 20") as $n) echo "  opt $n\n";
$dir = wp_upload_dir()['basedir'] . '/rank-math';
echo "rank-math upload dir: ", is_dir($dir) ? implode(',', array_slice(scandir($dir), 2, 10)) : 'none', "\n";
echo "blog_public=", get_option('blog_public'), "\n";
