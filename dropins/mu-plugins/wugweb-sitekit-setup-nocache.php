<?php
/**
 * Plugin Name: Wugweb Site Kit setup, no cache
 * Description: While Site Kit's setup token exists, purge LiteSpeed when the token is made and keep front pages out of LiteSpeed's cache, so Google reads the fresh googlesitekit-setup tag (owner, 11 Dec 2026).
 */
if (!defined('ABSPATH')) { exit; }
add_action('set_transient_googlesitekit_setup_token', function () {
    do_action('litespeed_purge_all');
});
add_action('template_redirect', function () {
    if (get_transient('googlesitekit_setup_token')) {
        do_action('litespeed_control_set_nocache', 'Site Kit setup in progress');
        if (!defined('DONOTCACHEPAGE')) { define('DONOTCACHEPAGE', true); }
        nocache_headers();
    }
}, 0);
