<?php
/**
 * Landing UI (theme 0.9.272, 6 Dec 2026): landing sections built from core blocks.
 *
 * Styles: block style variations in styles/landing/*.json, registered by WordPress from the theme and editable
 * under Styles > Blocks (each carries its own states in its Additional CSS).
 * Sections: patterns/landing/*.php (P-56 to P-65), in the "Landing sections" pattern category.
 * Tabs and fold-outs: core Tabs and core Accordion. Behaviour the core blocks lack (filter pills, request pop-up,
 * request queue, pipeline, subscription controls preview, chip strip, timeline) is in assets/js/landing-ui.js.
 * First used on Subscription (page 57).
 */
if (!defined('ABSPATH')) { exit; }

add_action('init', function () {
	register_block_pattern_category('wugweb-landing', array(
		'label'       => __('Landing sections', 'wugweb-kits'),
		'description' => __('Sections for landing pages, built from core blocks and the landing block styles.', 'wugweb-kits'),
	));
});

add_action('wp_enqueue_scripts', function () {
	$v = wp_get_theme()->get('Version');
	wp_enqueue_style('wugweb-landing-ui', get_theme_file_uri('assets/css/landing-ui.css'), array('wugweb-blocks'), $v);
	wp_enqueue_script('wugweb-landing-ui', get_theme_file_uri('assets/js/landing-ui.js'), array(), $v, array('in_footer' => true, 'strategy' => 'defer'));
}, 20);

add_action('enqueue_block_assets', function () {
	if (is_admin()) {
		wp_enqueue_style('wugweb-landing-ui-editor', get_theme_file_uri('assets/css/landing-ui.css'), array(), wp_get_theme()->get('Version'));
	}
});
