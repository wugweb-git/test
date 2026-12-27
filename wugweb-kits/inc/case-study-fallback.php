<?php
/**
 * Case study fallback.
 *
 * SCF registers the case_study post type. If that type is ever missing (SCF removed or switched off),
 * every case study moves into posts on a case study template (no blog sidebar), so its page keeps showing.
 * Its old /work/ address redirects to the new one. When the case_study type is back, the moved entries
 * return to case studies with the template they had before. Nothing runs while the state is unchanged.
 *
 * Taxonomies follow the same switch. Each SCF taxonomy (Clients, Industries, Tool Stack and the rest) becomes a parent
 * category of the same name, its terms sit under it with their own parent and child links kept, and every entry keeps
 * its terms as categories. The original terms are never changed or deleted, so when SCF is back they work again at once
 * and the added categories are removed.
 */
defined('ABSPATH') || exit;

const WUGWEB_CS_MARK = '_wugweb_was_case_study';
const WUGWEB_CS_TPL_BEFORE = '_wugweb_cs_template_before';
const WUGWEB_CS_STATE = 'wugweb_cs_fallback_state';
const WUGWEB_CS_TAX_MADE = 'wugweb_cs_fallback_categories';

/**
 * Move case studies into posts ('post') or back ('cpt'). With $dry true it only lists what would move.
 *
 * @return string[] One line per entry.
 */
function wugweb_cs_fallback_run($dir, $dry = false) {
    global $wpdb;
    $out = array();
    if ($dir === 'post') {
        $ids = $wpdb->get_col("SELECT ID FROM {$wpdb->posts} WHERE post_type = 'case_study'");
        foreach ($ids as $id) {
            $id = (int) $id;
            $tpl = (string) get_post_meta($id, '_wp_page_template', true);
            $use = strpos($tpl, 'portfolio-') === 0 ? $tpl : 'portfolio-split';
            $out[] = 'to post ' . $id . ' ' . get_post_field('post_name', $id) . ' template ' . $use;
            if ($dry) { continue; }
            $wpdb->update($wpdb->posts, array('post_type' => 'post'), array('ID' => $id));
            update_post_meta($id, WUGWEB_CS_MARK, 1);
            update_post_meta($id, WUGWEB_CS_TPL_BEFORE, $tpl);
            update_post_meta($id, '_wp_page_template', $use);
            clean_post_cache($id);
        }
    } elseif ($dir === 'cpt') {
        $ids = $wpdb->get_col($wpdb->prepare("SELECT p.ID FROM {$wpdb->posts} p INNER JOIN {$wpdb->postmeta} m ON m.post_id = p.ID AND m.meta_key = %s WHERE p.post_type = 'post'", WUGWEB_CS_MARK));
        foreach ($ids as $id) {
            $id = (int) $id;
            $out[] = 'to case study ' . $id . ' ' . get_post_field('post_name', $id);
            if ($dry) { continue; }
            $before = (string) get_post_meta($id, WUGWEB_CS_TPL_BEFORE, true);
            $wpdb->update($wpdb->posts, array('post_type' => 'case_study'), array('ID' => $id));
            if ($before === '') { delete_post_meta($id, '_wp_page_template'); } else { update_post_meta($id, '_wp_page_template', $before); }
            delete_post_meta($id, WUGWEB_CS_MARK);
            delete_post_meta($id, WUGWEB_CS_TPL_BEFORE);
            clean_post_cache($id);
        }
    }
    return $out;
}

/** The SCF taxonomies, read straight from the stored SCF settings so this works with SCF switched off. */
function wugweb_cs_fallback_taxonomies() {
    global $wpdb;
    $out = array();
    foreach ($wpdb->get_results("SELECT post_title, post_content FROM {$wpdb->posts} WHERE post_type = 'acf-taxonomy' AND post_status = 'publish'") as $r) {
        $c = maybe_unserialize($r->post_content);
        if (is_array($c) && !empty($c['taxonomy'])) { $out[(string) $c['taxonomy']] = (string) $r->post_title; }
    }
    return $out;
}

/**
 * Copy SCF taxonomy terms into categories ('post') or remove those copies ('cpt'). With $dry true it only counts.
 *
 * @return string[] One line per taxonomy.
 */
function wugweb_cs_fallback_terms($dir, $dry = false) {
    global $wpdb;
    $out = array();
    if ($dir === 'post') {
        $made = array();
        foreach (wugweb_cs_fallback_taxonomies() as $tax => $label) {
            if (taxonomy_exists($tax) && !$dry) { continue; }
            $rows = $wpdb->get_results($wpdb->prepare("SELECT t.term_id, t.name, t.slug, tt.term_taxonomy_id, tt.parent, tt.description FROM {$wpdb->terms} t INNER JOIN {$wpdb->term_taxonomy} tt ON tt.term_id = t.term_id WHERE tt.taxonomy = %s ORDER BY tt.parent, t.name", $tax));
            $links = 0; foreach ($rows as $r) { $links += (int) $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$wpdb->term_relationships} WHERE term_taxonomy_id = %d", $r->term_taxonomy_id)); }
            $nested = 0; foreach ($rows as $r) { if ((int) $r->parent) { $nested++; } }
            $out[] = $label . ' (' . $tax . '): ' . count($rows) . ' terms, ' . $nested . ' nested, ' . $links . ' entry links';
            if ($dry || !$rows) { continue; }
            $top = wp_insert_term($label, 'category', array('slug' => 'cs-' . sanitize_title($tax)));
            if (is_wp_error($top)) { $top = array('term_id' => (int) ($top->get_error_data('term_exists') ?: 0)); }
            $top_id = (int) $top['term_id']; if (!$top_id) { continue; }
            $made[] = $top_id;
            $map = array();
            // Parents before children: keep looping until every term whose parent is placed has been placed.
            $left = $rows;
            for ($pass = 0; $left && $pass < 20; $pass++) {
                $next = array();
                foreach ($left as $r) {
                    $p = (int) $r->parent;
                    if ($p && !isset($map[$p])) { $next[] = $r; continue; }
                    $parent_cat = $p ? $map[$p] : $top_id;
                    $new = wp_insert_term(html_entity_decode($r->name), 'category', array('slug' => 'cs-' . sanitize_title($tax) . '-' . $r->slug, 'parent' => $parent_cat, 'description' => (string) $r->description));
                    if (is_wp_error($new)) { $new = array('term_id' => (int) ($new->get_error_data('term_exists') ?: 0)); }
                    if (empty($new['term_id'])) { continue; }
                    $map[(int) $r->term_id] = (int) $new['term_id'];
                    $made[] = (int) $new['term_id'];
                    foreach ($wpdb->get_col($wpdb->prepare("SELECT object_id FROM {$wpdb->term_relationships} WHERE term_taxonomy_id = %d", $r->term_taxonomy_id)) as $obj) {
                        wp_set_object_terms((int) $obj, array((int) $new['term_id']), 'category', true);
                    }
                }
                $left = $next;
            }
        }
        if (!$dry) { update_option(WUGWEB_CS_TAX_MADE, array_values(array_unique(array_merge((array) get_option(WUGWEB_CS_TAX_MADE, array()), $made))), false); }
    } elseif ($dir === 'cpt') {
        $made = (array) get_option(WUGWEB_CS_TAX_MADE, array());
        $out[] = 'remove ' . count($made) . ' added categories';
        if (!$dry) {
            foreach (array_reverse($made) as $tid) { wp_delete_term((int) $tid, 'category'); }
            delete_option(WUGWEB_CS_TAX_MADE);
        }
    }
    return $out;
}

// Late on init, after SCF has registered its post types: act only when the state has changed.
add_action('init', function () {
    $now = post_type_exists('case_study') ? 'cpt' : 'post';
    if (get_option(WUGWEB_CS_STATE, 'cpt') === $now) { return; }
    wugweb_cs_fallback_run($now);
    wugweb_cs_fallback_terms($now);
    update_option(WUGWEB_CS_STATE, $now, true);
    flush_rewrite_rules(false);
}, 999);

// While case studies live in posts, an old /work/slug/ address redirects to the post.
add_action('template_redirect', function () {
    if (!is_404() || get_option(WUGWEB_CS_STATE, 'cpt') !== 'post') { return; }
    $path = trim((string) wp_parse_url((string) ($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH), '/');
    if (!preg_match('#^work/([^/]+)$#', $path, $m)) { return; }
    $found = get_posts(array('name' => sanitize_title($m[1]), 'post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 1, 'meta_key' => WUGWEB_CS_MARK, 'fields' => 'ids'));
    if ($found) { wp_safe_redirect(get_permalink($found[0]), 301); exit; }
});

// Automatic hierarchy templates are never manual template presets in the editor dropdown.
add_filter('theme_templates', function ($templates, $theme, $post, $post_type) {
    foreach (array('single-case_study', 'archive-case_study', 'taxonomy-industry', 'taxonomy-discipline') as $hierarchy_slug) {
        unset($templates[$hierarchy_slug]);
    }
    return $templates;
}, 20, 4);

// Block editor renders normal/advanced meta boxes below the canvas; keep every box on the side.
add_filter('filter_block_editor_meta_boxes', function ($wp_meta_boxes) {
    global $current_screen;
    if (!$current_screen || $current_screen->base !== 'post') { return $wp_meta_boxes; }
    $id = $current_screen->id;
    if (empty($wp_meta_boxes[$id])) { return $wp_meta_boxes; }
    foreach (array('normal', 'advanced') as $area) {
        if (empty($wp_meta_boxes[$id][$area]) || !is_array($wp_meta_boxes[$id][$area])) { continue; }
        foreach ($wp_meta_boxes[$id][$area] as $priority => $boxes) {
            foreach ($boxes as $box_id => $box) {
                if ($box) { $wp_meta_boxes[$id]['side'][$priority][$box_id] = $box; }
            }
            unset($wp_meta_boxes[$id][$area][$priority]);
        }
    }
    return $wp_meta_boxes;
}, 20);
