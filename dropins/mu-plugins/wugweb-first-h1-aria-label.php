<?php
/**
 * Plugin Name: Wugweb first-fold H1 accessibility label
 * Description: On singular front-end pages, assigns the Page title (post_title) as the aria-label of the first-fold <h1> (its text already matches the Page title). Native WP_HTML_Tag_Processor; front-end only; no database writes.
 */

add_filter('render_block', function ($html, $block) {
    static $done = false;
    if ($done || is_admin() || wp_is_json_request() || !is_singular()) {
        return $html;
    }
    if (stripos($html, '<h1') === false) {
        return $html;
    }
    $id = (int) get_queried_object_id();
    if (!$id) {
        return $html;
    }
    $title = (string) get_post_field('post_title', $id);
    if ($title === '' || !class_exists('WP_HTML_Tag_Processor')) {
        return $html;
    }
    $p = new WP_HTML_Tag_Processor($html);
    if ($p->next_tag(array('tag_name' => 'h1'))) {
        $p->set_attribute('aria-label', html_entity_decode($title, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        $done = true;
        return $p->get_updated_html();
    }
    return $html;
}, 20, 2);
