<?php
/**
 * Core Video block, one set of rules for every video on the site (owner, 8 Dec 2026).
 * Kits: no sound anywhere, every video muted; loops stop under reduced motion; a loop gets a pause control.
 * Front end only: the stored block is never changed.
 *  - muted, loop, playsinline, disablepictureinpicture; no controls, no download menu.
 *  - src moves to data-src with preload none, so assets/js/wugweb-video.js loads it near the viewport,
 *    plays it, pauses it off screen and never plays it under reduced motion.
 *  - cover frame: the block's own poster, else the generated poster (inc/core/video-posters.json),
 *    else the first frame (#t=0.1 on the source).
 *  - a small pause and play button (assets/js/wugweb-video-toggle.js).
 */
if (!defined('ABSPATH')) { exit; }

add_filter('render_block_core/video', function ($html) {
    if (is_admin() || !is_string($html) || stripos($html, '<video') === false) { return $html; }
    static $map = null;
    if (null === $map) {
        $f = dirname(__DIR__) . '/video-posters.json';
        $map = is_readable($f) ? (array) json_decode((string) file_get_contents($f), true) : array();
    }
    $html = preg_replace_callback('#<video\b([^>]*)>#i', function ($m) use ($map) {
        $a = $m[1];
        // Drop what the site never shows, then set the house attributes once.
        $a = preg_replace('#\s(?:controls|autoplay|muted|loop|playsinline|preload|disablepictureinpicture|controlslist)(?:="[^"]*")?(?=[\s/>]|$)#i', '', $a);
        $src = '';
        if (preg_match('#\s(?:data-)?src="([^"]+)"#i', $a, $s)) {
            $src = html_entity_decode($s[1], ENT_QUOTES);
            $a = preg_replace('#\s(?:data-)?src="[^"]+"#i', '', $a);
        }
        if ($src !== '' && stripos($a, ' poster=') === false) {
            $k = function_exists('wugweb_r2_key_from_url') ? wugweb_r2_key_from_url($src) : '';
            if ($k !== '' && !empty($map[$k]) && function_exists('wugweb_r2_key_url')) {
                $a .= ' poster="' . esc_url(wugweb_r2_key_url($map[$k])) . '"';
            } elseif (strpos($src, '#') === false) {
                $src .= '#t=0.1';
            }
        }
        $a .= ' muted loop playsinline disablepictureinpicture controlslist="nodownload noplaybackrate noremoteplayback" preload="none"';
        if ($src !== '') { $a .= ' data-src="' . esc_url($src) . '"'; }
        return '<video' . $a . '>';
    }, $html, 1);
    // One pause and play control per video, after the video, inside the figure.
    $btn = '<button type="button" class="wugweb-video-toggle" aria-pressed="false" aria-label="' . esc_attr__('Pause video', 'wugweb-kits') . '" hidden>'
         . '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path class="i-pause" d="M8 5v14M16 5v14"/><path class="i-play" d="M8 5l11 7-11 7z"/></svg></button>';
    $html = preg_replace('#</video>#i', '</video>' . $btn, $html, 1);
    if (!wp_script_is('wugweb-video-toggle', 'enqueued')) {
        wp_enqueue_script('wugweb-video-toggle', get_template_directory_uri() . '/assets/js/wugweb-video-toggle.js', array(), wp_get_theme()->get('Version'), true);
    }
    return $html;
}, 20);
