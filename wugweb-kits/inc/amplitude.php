<?php
/**
 * Amplitude Browser SDK (project "default", US region).
 * Sends one "Page Viewed" event per page load. The loader and init are emitted as
 * type="text/plain" scripts with data-wugweb-consent="analytics", so they only run after the
 * visitor allows analytics in the cookie-consent block (inc/core/blocks/components/cookie-consent/view.js).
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
        . wugweb_amplitude_events_js()
        . "})();";
    echo '<script type="text/plain" data-wugweb-consent="analytics" data-src="' . esc_url($loader) . '"></script>' . "\n"; // data-src: nothing is fetched or listed as a script file until consent (18 Dec 2026)
    echo '<script type="text/plain" data-wugweb-consent="analytics">' . $init . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- $init is built from esc_js output and constants
}, 3);

/**
 * Named events (docs/tracking-events.md). One delegated listener, so no block markup changes.
 * Runs inside the consent-gated init above, so nothing is sent before analytics is allowed.
 */
function wugweb_amplitude_events_js() {
    return <<<'JS'
(function(){var A=window.amplitude,d=document;
function sec(el){var s=el.closest('section,.wp-block-group.alignfull,header,footer,aside');if(!s)return '';var h=s.querySelector('h1,h2,h3');return h?h.textContent.trim().slice(0,80):(s.tagName.toLowerCase());}
function lab(el){return (el.getAttribute('aria-label')||el.textContent||'').replace(/\s+/g,' ').trim().slice(0,80);}
d.addEventListener('click',function(e){var a=e.target.closest('a,button');if(!a)return;var h=a.getAttribute('href')||'',p={label:lab(a),href:h,page:location.pathname,section:sec(a)};
if(/wa\.me|whatsapp\.com/i.test(h))return A.track('WhatsApp Clicked',p);
if(/^tel:/i.test(h))return A.track('Phone Clicked',p);
if(/^mailto:/i.test(h))return A.track('Email Clicked',p);
if(a.matches('.wp-block-button__link,.wp-element-button,.btn,[class*="btn-"]'))return A.track('CTA Clicked',p);
if(a.host&&a.host!==location.host)return A.track('Outbound Link Clicked',p);},true);
d.addEventListener('submit',function(e){var f=e.target;A.track('Form Submitted',{form:f.id||f.getAttribute('data-form_id')||f.className.split(' ')[0]||'form',page:location.pathname,section:sec(f)});},true);
})();
JS;
}
