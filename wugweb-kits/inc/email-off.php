<?php
/**
 * Email links stay as plain mailto links behind Cloudflare.
 *
 * Cloudflare's Email Address Obfuscation rewrites mailto links and
 * plain email addresses to /cdn-cgi/l/email-protection, which Rank Math's SEO Analyzer reports as a
 * broken link. Cloudflare skips anything between email_off comments, so the
 * innermost block that prints an email address is wrapped once (owner, 18 Dec 2026).
 *
 * @package wugweb-kits
 */

defined('ABSPATH') || exit;

add_filter('render_block', function ($html) {
    if (!is_string($html) || false !== strpos($html, 'email_off')) {
        return $html; // already wrapped by an inner block
    }
    if (!preg_match('/[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}/i', $html)) {
        return $html;
    }
    return '<!--email_off-->' . $html . '<!--/email_off-->';
}, 99);
