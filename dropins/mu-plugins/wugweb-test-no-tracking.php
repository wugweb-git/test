<?php
/**
 * Plugin Name: Wugweb test, no tracking
 * Description: test.wugweb.com only. Blocks Site Kit's Google tag, Tag Manager and Ads, and the theme's Amplitude script, so test visits do not land in wugweb.com's analytics (owner, 11 Dec 2026). Never deploy to wugweb.com.
 */
if (!defined('ABSPATH')) { exit; }
if (strpos((string) home_url(), '://test.wugweb.com') === false) { return; } // Safety: does nothing anywhere but test.
foreach (array('analytics-4', 'tagmanager', 'ads') as $ww_mod) {
    add_filter("googlesitekit_{$ww_mod}_tag_blocked", '__return_true');
}

// Amplitude: the theme adds it on wp_head from inc/amplitude.php. Remove that hook here, without touching the theme.
add_action('wp_head', function () {
    global $wp_filter;
    if (empty($wp_filter['wp_head'])) { return; }
    foreach ($wp_filter['wp_head']->callbacks as $priority => $hooks) {
        foreach ($hooks as $hook) {
            if (!($hook['function'] instanceof Closure)) { continue; }
            $file = (new ReflectionFunction($hook['function']))->getFileName();
            if ($file && substr($file, -strlen('/inc/amplitude.php')) === '/inc/amplitude.php') {
                remove_action('wp_head', $hook['function'], $priority);
            }
        }
    }
}, -1000);
