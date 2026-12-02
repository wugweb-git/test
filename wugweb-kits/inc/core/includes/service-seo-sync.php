<?php
/**
 * Service pages: SEO fields come from service-data.json, like the copy.
 *
 * Each pillar's `seo` object (and `_hub.seo` for /services) holds focus keywords, SEO title and description.
 * They are written to the page's Rank Math fields, which RankWeb (link anchors, content analysis) and
 * InsightWeb (focus roles) already read. So the JSON is the one source; the Rank Math box shows the result.
 *
 * Writes happen only when the JSON's seo data changes (hash in an option), so an edit made in the Rank Math
 * box stays until the JSON changes again. `wp wugweb seo-sync [--force]` runs it by hand.
 * The pillar pages also get Rank Math's Pillar Content flag. Stored Rank Math scores are cleared so the
 * page is scored again on the new keyword (RankWeb's daily score run, or on opening the editor).
 */
defined('ABSPATH') || exit;

/** The seo objects: page ID => seo array (pillar pages by slug under /services, hub by its own slug). */
function wugweb_core_service_seo_map() {
    $all = wugweb_core_service_all();
    $map = array();
    $hub = get_page_by_path('services');
    foreach ($all as $key => $row) {
        if (!is_array($row) || empty($row['seo']) || !is_array($row['seo'])) {
            continue;
        }
        if ('_hub' === $key) {
            $page = $hub;
            $pillar = false;
        } else {
            $page = get_page_by_path('services/' . $key);
            if (!$page && $hub) {
                $kids = get_pages(array('parent' => $hub->ID, 'post_status' => 'publish'));
                foreach ($kids as $kid) {
                    if ($kid->post_name === $key) { $page = $kid; break; }
                }
            }
            $pillar = true;
        }
        if ($page instanceof WP_Post) {
            $map[$page->ID] = $row['seo'] + array('_pillar' => $pillar, '_key' => $key);
        }
    }
    return $map;
}

/**
 * Write the seo objects to Rank Math's fields.
 *
 * @param bool $force Write even when the JSON's seo data has not changed.
 * @return array page ID => list of fields changed
 */
function wugweb_core_service_seo_sync($force = false) {
    $map  = wugweb_core_service_seo_map();
    $hash = md5((string) wp_json_encode($map));
    if (!$force && get_option('wugweb_service_seo_hash') === $hash) {
        return array();
    }
    $done = array();
    foreach ($map as $id => $seo) {
        $want = array(
            'rank_math_focus_keyword' => implode(', ', array_map('trim', (array) ($seo['focus'] ?? array()))),
            'rank_math_title'         => (string) ($seo['title'] ?? ''),
            'rank_math_description'   => (string) ($seo['description'] ?? ''),
        );
        if (!empty($seo['_pillar'])) {
            $want['rank_math_pillar_content'] = 'on';
        }
        $changed = array();
        foreach ($want as $meta => $value) {
            if ('' === $value) {
                continue; // an empty field in the JSON leaves the page's own value alone
            }
            if ((string) get_post_meta($id, $meta, true) !== $value) {
                update_post_meta($id, $meta, $value);
                $changed[] = $meta;
            }
        }
        if ($changed) {
            delete_post_meta($id, 'rank_math_seo_score'); // scored again on the new fields
            delete_transient('rankweb_seo_rendered_' . $id);
            if (function_exists('rankweb_link_index_item')) {
                rankweb_link_index_item($id); // RankWeb's anchors for this page, now
            }
            $done[$id] = $changed;
        }
    }
    update_option('wugweb_service_seo_hash', $hash, false);
    return $done;
}

add_action('admin_init', function () {
    if (current_user_can('edit_pages')) {
        wugweb_core_service_seo_sync();
    }
});

if (defined('WP_CLI') && WP_CLI) {
    WP_CLI::add_command('wugweb seo-sync', function ($args, $assoc) {
        $done = wugweb_core_service_seo_sync(!empty($assoc['force']));
        if (!$done) {
            WP_CLI::success('Nothing to change.');
            return;
        }
        foreach ($done as $id => $fields) {
            WP_CLI::log($id . ' ' . get_post_field('post_name', $id) . ': ' . implode(', ', $fields));
        }
        WP_CLI::success(count($done) . ' pages updated.');
    });
}
