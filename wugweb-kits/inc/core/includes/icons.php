<?php
/**
 * Shared icons (docs/kits_design_system/icons-plan.md): Lucide, ISC licence.
 * Files: assets/icons/<name>.svg. Sprite: assets/icons/sprite.svg (one <symbol> per icon).
 * Colour, size and line weight come from the <svg> that holds the <use>, so the icon follows the text.
 */
defined('ABSPATH') || exit;

function wugweb_icon_href($name) {
    return get_theme_file_uri('assets/icons/sprite.svg') . '?v=' . rawurlencode((string) wp_get_theme()->get('Version')) . '#' . rawurlencode((string) $name);
}
function wugweb_icon_use($name) {
    return '<use href="' . esc_url(wugweb_icon_href($name)) . '"></use>';
}
/** A sector icon by name (the term meta wugweb_sector_icon). Empty when the name has no file in assets/icons/. */
function wugweb_sector_icon($name) {
    $name = (string) $name;
    if ($name === '' || !preg_match('/^[a-z0-9-]+$/', $name) || !file_exists(get_theme_file_path('assets/icons/' . $name . '.svg'))) return '';
    return '<svg class="sector-icon" aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' . wugweb_icon_use($name) . '</svg>';
}
/**
 * A decorative Lucide icon from the shared sprite, as one inline <svg> (hidden from screen readers).
 * One place for the size and line weight of the small icons inside blocks: 16px by default, 18px on buttons.
 */
function wugweb_icon_svg($name, $size = 16, $class = '') {
    if ('' === (string) $name) return '';
    $size = (int) $size;
    return '<svg' . ('' !== $class ? ' class="' . esc_attr($class) . '"' : '') . ' width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . wugweb_icon_use($name) . '</svg>';
}
