<?php
/**
 * Editor List View names (owner, 10 Dec 2026): the Header, each Section and the Footer are named.
 * theme.json is locked (inc/styles-lock.php), so the template part titles and areas are set here
 * instead of in theme.json "templateParts". Sections inside pages carry metadata.name already.
 */
defined('ABSPATH') || exit;

function wugweb_part_names() {
    return array(
        'header'          => array('Header', 'header'),
        'footer'          => array('Footer', 'footer'),
        'global-sections' => array('Global sections (Industries and Recent thoughts)', 'uncategorized'),
        'case-study-more' => array('Case study tags and Also published on', 'uncategorized'),
    );
}

function wugweb_name_part($t) {
    if (!$t instanceof WP_Block_Template || $t->type !== 'wp_template_part') { return $t; }
    $names = wugweb_part_names();
    if (!isset($names[$t->slug])) { return $t; }
    /* Only the theme's own title (its slug) is replaced; a title someone set in the Site Editor stays. */
    if ($t->title === '' || $t->title === $t->slug) { $t->title = $names[$t->slug][0]; }
    if (empty($t->area) || $t->area === WP_TEMPLATE_PART_AREA_UNCATEGORIZED) { $t->area = $names[$t->slug][1]; }
    return $t;
}

add_filter('get_block_templates', function ($list) { return array_map('wugweb_name_part', $list); }, 10);
add_filter('get_block_template', 'wugweb_name_part', 10);
add_filter('get_block_file_template', 'wugweb_name_part', 10);
