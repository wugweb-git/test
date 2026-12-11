<?php
/**
 * Plugin Name: Wugweb test, no tracking
 * Description: test.wugweb.com only. Blocks Site Kit's Google tag, Tag Manager and Ads so test visits do not land in wugweb.com's analytics (owner, 11 Dec 2026). Never deploy to wugweb.com.
 */
if (!defined('ABSPATH')) { exit; }
if (strpos((string) home_url(), '://test.wugweb.com') === false) { return; } // Safety: does nothing anywhere but test.
foreach (array('analytics-4', 'tagmanager', 'ads') as $ww_mod) {
    add_filter("googlesitekit_{$ww_mod}_tag_blocked", '__return_true');
}
