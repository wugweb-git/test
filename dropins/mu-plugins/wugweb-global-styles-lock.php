<?php
/**
 * Plugin Name: Wugweb global Styles lock
 * Description: Keeps the active theme's saved global Styles record identical to the owner-approved snapshot. To make an intentional Styles edit, define WUGWEB_ALLOW_GLOBAL_STYLE_EDITS as true for that job, then update or replace the lock snapshot.
 */
defined('ABSPATH') || exit;

function wugweb_global_styles_lock() {
    if (defined('WUGWEB_ALLOW_GLOBAL_STYLE_EDITS') && WUGWEB_ALLOW_GLOBAL_STYLE_EDITS) {
        return null;
    }
    $lock = get_option('wugweb_global_styles_lock');
    if (!is_array($lock) || empty($lock['id']) || !isset($lock['content']) || !is_string($lock['content']) || empty($lock['stylesheet'])) {
        return null;
    }
    return $lock;
}

function wugweb_global_styles_locked_post($lock) {
    $post = get_post((int) $lock['id']);
    if (!$post || $post->post_type !== 'wp_global_styles' || $post->post_status !== 'publish') {
        return null;
    }
    if ($post->post_name !== 'wp-global-styles-' . $lock['stylesheet'] || get_stylesheet() !== $lock['stylesheet']) {
        return null;
    }
    return $post;
}

// Restore direct database drift as well as blocking normal WordPress saves below.
add_action('init', function () {
    $lock = wugweb_global_styles_lock();
    if (!$lock) {
        return;
    }
    $post = wugweb_global_styles_locked_post($lock);
    if (!$post || $post->post_content === $lock['content']) {
        return;
    }
    global $wpdb;
    $updated = $wpdb->update($wpdb->posts, array('post_content' => $lock['content']), array('ID' => (int) $lock['id']));
    if ($updated !== false) {
        clean_post_cache((int) $lock['id']);
    }
}, 1);

// wp-admin, REST and WP-CLI post writes keep the locked content; other fields are untouched.
add_filter('wp_insert_post_data', function ($data, $postarr) {
    $lock = wugweb_global_styles_lock();
    if (!$lock || (int) ($postarr['ID'] ?? 0) !== (int) $lock['id'] || !wugweb_global_styles_locked_post($lock)) {
        return $data;
    }
    $data['post_content'] = wp_slash($lock['content']);
    return $data;
}, 1, 2);
