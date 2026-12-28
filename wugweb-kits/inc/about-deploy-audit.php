<?php
/** Temporary read-only About deployment audit on test. Removed after the preflight check. */
if (!defined('ABSPATH')) { exit; }

$page = get_post(18);
$home = get_post(17);
$template_assignments = array();
foreach (get_posts(array('post_type' => array('page', 'post'), 'post_status' => 'any', 'numberposts' => -1)) as $item) {
    $template = get_post_meta($item->ID, '_wp_page_template', true);
    $template_assignments[] = array('id' => (int) $item->ID, 'type' => $item->post_type, 'status' => $item->post_status, 'slug' => $item->post_name, 'template' => $template ?: '');
}
$published = get_posts(array('post_type' => array('page', 'post', 'portfolio'), 'post_status' => 'publish', 'numberposts' => -1, 'fields' => 'ids'));
$reusable_blocks = array();
foreach (array(4102, 642, 665, 3920, 3013, 2885, 535, 510, 646, 533, 534, 4346) as $ref) {
    $post = get_post($ref);
    if (!$post) { continue; }
    $usage = array();
    foreach ($published as $id) {
        $content = (string) get_post_field('post_content', $id);
        if (!preg_match('/<!-- wp:block \\{[^{}]*"ref"\\s*:\\s*' . $ref . '\\b/', $content)) { continue; }
        $usage[] = array('id' => (int) $id, 'type' => get_post_type($id), 'slug' => get_post_field('post_name', $id));
    }
    $reusable_blocks[] = array(
        'id' => (int) $post->ID,
        'type' => $post->post_type,
        'status' => $post->post_status,
        'slug' => $post->post_name,
        'title' => $post->post_title,
        'content' => $post->post_status === 'publish' ? $post->post_content : null,
        'published_usage' => $usage,
    );
}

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

$template_parts = array();
foreach (get_posts(array('post_type' => 'wp_template_part', 'post_status' => 'any', 'numberposts' => -1)) as $post) {
    if (!in_array($post->post_name, array('global-sections', 'footer'), true)) { continue; }
    $template_parts[] = array('id' => (int) $post->ID, 'slug' => $post->post_name, 'status' => $post->post_status, 'content' => $post->post_content);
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
    'audit' => 'about-home-content-before-deploy-v5',
    'page' => $page ? array('id' => (int) $page->ID, 'type' => $page->post_type, 'status' => $page->post_status, 'slug' => $page->post_name, 'template' => get_post_meta(18, '_wp_page_template', true), 'content' => $page->post_content) : null,
    'home' => $home ? array('id' => (int) $home->ID, 'type' => $home->post_type, 'status' => $home->post_status, 'slug' => $home->post_name, 'template' => get_post_meta(17, '_wp_page_template', true), 'content' => $home->post_content) : null,
    'template_assignments' => $template_assignments,
    'reusable_blocks' => $reusable_blocks,
    'page_faq_row_count' => function_exists('wugweb_faq_rows') ? count(wugweb_faq_rows(18)) : null,
    'faq_patterns' => $faq_patterns,
    'template_parts' => $template_parts,
    'rank_math' => $rank_math,
    'theme' => array(
        'stylesheet' => $stylesheet,
        'version' => wp_get_theme()->get('Version'),
        'saved_styles' => $styles,
        'font_families' => function_exists('wp_get_global_settings') ? wp_get_global_settings(array('typography', 'fontFamilies')) : null,
        'font_sizes' => function_exists('wp_get_global_settings') ? wp_get_global_settings(array('typography', 'fontSizes')) : null,
        'palette' => function_exists('wp_get_global_settings') ? wp_get_global_settings(array('color', 'palette')) : null,
    ),
), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . "\n";
exit;
