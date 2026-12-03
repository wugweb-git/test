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

/*
 * Trending words for the Google Trends RSS filter (owner, 3 Dec 2026). The India trending list is mostly sport, shares and
 * news; a trending term is kept when it names one of these words (whole words) or one of Wugweb's keywords.
 */
add_filter('insightweb_si_rising_lists', function ($lists) {
    $words = array(
        'ai', 'artificial intelligence', 'genai', 'chatgpt', 'openai', 'gemini', 'claude', 'anthropic', 'copilot', 'llm',
        'perplexity', 'deepseek', 'grok', 'midjourney', 'nvidia',
        'tech', 'technology', 'software', 'app', 'apps', 'saas', 'startup', 'startups', 'cyber', 'cybersecurity',
        'iphone', 'apple', 'android', 'google', 'microsoft', 'meta', 'samsung', 'pixel', 'ios', 'windows',
        'design', 'designer', 'ux', 'ui', 'figma', 'adobe', 'canva', 'website', 'web', 'branding', 'logo',
        'digital marketing', 'seo', 'ecommerce', 'automation', 'robot', 'robotics',
    );
    $lists['topics'] = array_values(array_unique(array_merge((array) ($lists['topics'] ?? array()), $words)));
    return $lists;
});
