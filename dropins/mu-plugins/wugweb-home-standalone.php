<?php
/**
 * Plugin Name: Wugweb standalone Home main landmark wrapper
 * Description: Keeps <header>, <main> and <footer> HTML landmarks valid on pages using the page-home-standalone template while all 10 blocks (header template part, 8 flat sections, footer template part) sit at the same top level in the Page's block list. No DB writes.
 */

add_filter('the_content', function ($content) {
    if (!is_singular() || is_admin() || wp_is_json_request()) {
        return $content;
    }
    $id = (int) get_the_ID();
    if (!$id || get_post_meta($id, '_wp_page_template', true) !== 'page-home-standalone') {
        return $content;
    }
    $header_end = strpos($content, '</header>');
    $footer_pos = strpos($content, '<footer');
    if ($header_end === false || $footer_pos === false || $footer_pos <= $header_end) {
        return $content;
    }
    $header_end += strlen('</header>');
    $footer_wrap = strrpos(substr($content, 0, $footer_pos), '<div class="wp-block-template-part">');
    $main_close_pos = ($footer_wrap !== false && $footer_wrap > $header_end) ? $footer_wrap : $footer_pos;
    return substr($content, 0, $header_end)
        . '<main id="main" tabindex="-1">'
        . substr($content, $header_end, $main_close_pos - $header_end)
        . '</main>'
        . substr($content, $main_close_pos);
}, 15);
