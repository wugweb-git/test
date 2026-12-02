<?php
/**
 * Wugweb's settings for InsightWeb (site layer; the plugin stays neutral).
 *
 * Market: InsightWeb reads Google Trends for the site's country, taken from the site language (en_US) by default.
 * Wugweb works from India, so Trends, Rising and news reads use India in English (owner, 3 Dec 2026). The site language
 * is not changed.
 *
 * @package wugweb-kits
 */

if (!defined('ABSPATH')) {
    exit;
}

add_filter('insightweb_si_rising_market', function ($set) {
    $set = is_array($set) ? $set : array();
    return array_merge($set, array(
        'country'  => 'IN',
        'language' => 'en',
        'hl'       => 'en-IN',
        'ceid'     => 'IN:en',
    ));
});
