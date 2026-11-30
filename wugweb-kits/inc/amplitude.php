<?php
/**
 * Amplitude Browser SDK (project "default", US region).
 * Sends one "Page Viewed" event per page load. The loader and init are emitted as
 * type="text/plain" scripts with data-wugweb-consent="analytics", so they only run after the
 * visitor allows analytics in the cookie-consent block (inc/core/blocks/cookie-consent/view.js).
 * The project API key is public and ingestion-scoped; it is meant to ship in the page.
 */
defined('ABSPATH') || exit;

const WUGWEB_AMPLITUDE_API_KEY = '42fe818efa25ac84aac7e921a56b4286';

add_action('wp_head', function () {
    if (is_admin()) return;
    $key    = WUGWEB_AMPLITUDE_API_KEY;
    $loader = 'https://cdn.amplitude.com/script/' . $key . '.js';
    $init   = "(function(){"
        . "if(!window.amplitude){return;}"
        . "if(window.sessionReplay){window.amplitude.add(window.sessionReplay.plugin({sampleRate:1,serverZone:'US'}));}"
        . "window.amplitude.init('" . esc_js($key) . "',{serverZone:'US',autocapture:true});"
        . "window.amplitude.track('Page Viewed');"
        . "})();";
    echo '<script type="text/plain" data-wugweb-consent="analytics" src="' . esc_url($loader) . '"></script>' . "\n";
    echo '<script type="text/plain" data-wugweb-consent="analytics">' . $init . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- $init is built from esc_js output and constants
}, 3);
