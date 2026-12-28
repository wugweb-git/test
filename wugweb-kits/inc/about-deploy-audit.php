<?php
/** Temporary read-only About deployment audit on test. Removed after the preflight check. */
if (!defined('ABSPATH')) { exit; }

$page = get_post(18);
$reusable = get_post(4102);
$stylesheet = wp_get_theme()->get_stylesheet();
$styles = array();
foreach (get_posts(array('post_type' => 'wp_global_styles', 'post_status' => 'any', 'numberposts' => -1)) as $post) {
    if ($post->post_name !== 'wp-global-styles-' . $stylesheet) { continue; }
    $styles[] = array('id' => (int) $post->ID, 'name' => $post->post_name, 'status' => $post->post_status, 'content' => $post->post_content);
}

$rank_math = array();
if (!function_exists('get_plugins')) { require_once ABSPATH . 'wp-admin/includes/plugin.php'; }
$active_plugins = (array) get_option('active_plugins', array());
foreach (get_plugins() as $basename => $plugin) {
    if (stripos($plugin['Name'], 'Rank Math') === false) { continue; }
    $rank_math[] = array('name' => $plugin['Name'], 'version' => $plugin['Version'], 'active' => in_array($basename, $active_plugins, true));
}

$uses_4102 = array();
foreach (get_posts(array('post_type' => array('page', 'post', 'portfolio'), 'post_status' => 'publish', 'numberposts' => -1, 'fields' => 'ids')) as $id) {
    $content = (string) get_post_field('post_content', $id);
    if (!preg_match('/<!-- wp:block \\{[^{}]*"ref"\\s*:\\s*4102\\b/', $content)) { continue; }
    $uses_4102[] = array('id' => (int) $id, 'type' => get_post_type($id), 'slug' => get_post_field('post_name', $id));
}

$faq_patterns = array();
foreach (get_posts(array('post_type' => 'wp_block', 'post_status' => 'any', 'numberposts' => -1)) as $post) {
    $haystack = $post->post_title . ' ' . $post->post_name . ' ' . $post->post_content;
    if (stripos($haystack, 'faq') === false && stripos($haystack, 'wugweb-faq') === false) { continue; }
    $faq_patterns[] = array('id' => (int) $post->ID, 'title' => $post->post_title, 'slug' => $post->post_name, 'status' => $post->post_status);
}

nocache_headers();
header('Content-Type: application/json; charset=utf-8');
echo wp_json_encode(array(
    'audit' => 'about-content-before-deploy',
    'page' => $page ? array('id' => (int) $page->ID, 'type' => $page->post_type, 'status' => $page->post_status, 'slug' => $page->post_name, 'content' => $page->post_content) : null,
    'reusable_4102' => $reusable ? array('id' => (int) $reusable->ID, 'type' => $reusable->post_type, 'status' => $reusable->post_status, 'slug' => $reusable->post_name, 'title' => $reusable->post_title, 'content' => $reusable->post_content, 'published_usage' => $uses_4102) : null,
    'page_faq_row_count' => function_exists('wugweb_faq_rows') ? count(wugweb_faq_rows(18)) : null,
    'faq_patterns' => $faq_patterns,
    'rank_math' => $rank_math,
    'theme' => array(
        'stylesheet' => $stylesheet,
        'version' => wp_get_theme()->get('Version'),
        'saved_styles' => $styles,
        'resolved_styles' => function_exists('wp_get_global_styles') ? wp_get_global_styles() : null,
        'font_families' => function_exists('wp_get_global_settings') ? wp_get_global_settings(array('typography', 'fontFamilies')) : null,
        'font_sizes' => function_exists('wp_get_global_settings') ? wp_get_global_settings(array('typography', 'fontSizes')) : null,
        'palette' => function_exists('wp_get_global_settings') ? wp_get_global_settings(array('color', 'palette')) : null,
    ),
), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . "\n";
exit;
