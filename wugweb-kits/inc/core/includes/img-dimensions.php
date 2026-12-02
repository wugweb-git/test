<?php
/**
 * Width and height for Image blocks that point at a file inside the theme.
 *
 * Core adds width and height only for Media Library attachments. An Image block
 * whose src is a theme file (for example assets/brand/logo-large.svg in the
 * service CTA) has neither, so the browser cannot reserve its box before it loads.
 * This reads the file's own size (SVG width/height or viewBox, raster header)
 * and adds both attributes when they are missing. CSS still sets the shown size;
 * the attributes only give the ratio. Saved block markup is untouched.
 */
defined('ABSPATH') || exit;

if (!function_exists('wugweb_theme_file_dimensions')) {
  function wugweb_theme_file_dimensions($src) {
    static $cache = array();
    $base = trailingslashit(get_theme_file_uri());
    $path = (string) wp_parse_url($src, PHP_URL_PATH);
    $base_path = (string) wp_parse_url($base, PHP_URL_PATH);
    if ($path === '' || strpos($path, $base_path) !== 0) { return null; }
    $rel = ltrim(substr($path, strlen($base_path)), '/');
    if (isset($cache[$rel])) { return $cache[$rel]; }
    $file = get_theme_file_path($rel);
    $dims = null;
    if (is_readable($file)) {
      if (strtolower(pathinfo($file, PATHINFO_EXTENSION)) === 'svg') {
        $head = (string) file_get_contents($file, false, null, 0, 2048);
        if (preg_match('~<svg\b[^>]*>~i', $head, $tag)) {
          $w = preg_match('~\bwidth="([\d.]+)(?:px)?"~', $tag[0], $m) ? (float) $m[1] : 0;
          $h = preg_match('~\bheight="([\d.]+)(?:px)?"~', $tag[0], $m) ? (float) $m[1] : 0;
          if ((!$w || !$h) && preg_match('~\bviewBox="[\d.\-]+[ ,]+[\d.\-]+[ ,]+([\d.]+)[ ,]+([\d.]+)"~i', $tag[0], $m)) {
            $w = (float) $m[1];
            $h = (float) $m[2];
          }
          if ($w > 0 && $h > 0) { $dims = array((int) round($w), (int) round($h)); }
        }
      } else {
        $size = @getimagesize($file); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged -- unreadable files fall through to null.
        if ($size && $size[0] && $size[1]) { $dims = array((int) $size[0], (int) $size[1]); }
      }
    }
    $cache[$rel] = $dims;
    return $dims;
  }
}

add_filter('render_block_core/image', function ($html) {
  if (strpos((string) $html, '<img') === false || !class_exists('WP_HTML_Tag_Processor')) { return $html; }
  $p = new WP_HTML_Tag_Processor($html);
  while ($p->next_tag('img')) {
    if ($p->get_attribute('width') || $p->get_attribute('height')) { continue; }
    $dims = wugweb_theme_file_dimensions((string) $p->get_attribute('src'));
    if (!$dims) { continue; }
    $p->set_attribute('width', (string) $dims[0]);
    $p->set_attribute('height', (string) $dims[1]);
  }
  return $p->get_updated_html();
}, 20);
