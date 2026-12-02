<?php
/** Block styles and content-block CSS (ported from the Wugweb Design System Layer plugin). */
defined('ABSPATH') || exit;
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('wugweb-content-blocks', get_theme_file_uri('assets/css/content-blocks.css'), array(), wp_get_theme()->get('Version'));
});
add_action('enqueue_block_editor_assets', function () {
    wp_enqueue_style('wugweb-content-blocks-editor', get_theme_file_uri('assets/css/content-blocks.css'), array(), wp_get_theme()->get('Version'));
});
add_action('init', function () {
    register_block_style('core/quote', array('name' => 'wugweb-ash-quote', 'label' => 'Wugweb Ash Quote'));
    register_block_style('core/details', array('name' => 'wugweb-details', 'label' => 'Wugweb Details'));
    /* 'Wugweb Table' removed from the picker 2026-12-03: it matched the default table look and no content used it. Its CSS stays. */
});
