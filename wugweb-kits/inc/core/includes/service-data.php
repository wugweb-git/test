<?php
defined('ABSPATH') || exit;
function wugweb_core_service_all(){static $d=null;if($d===null){$f=__DIR__.'/service-data.json';$d=is_readable($f)?json_decode(file_get_contents($f),true):array();}return is_array($d)?$d:array();}
function wugweb_core_service_data($pillar){$a=wugweb_core_service_all();$k=sanitize_key($pillar);return ($k!==''&&'_'!==$k[0]&&isset($a[$k]))?$a[$k]:null;} // _toolkit and _hub are not pillars
function wugweb_core_service_toolkit(){$a=wugweb_core_service_all();return $a['_toolkit']??null;}

/** The six services, in sequence. */
function wugweb_core_pillars() { return array('strategy', 'brand', 'experience', 'engineering', 'growth', 'operations'); }

/**
 * The one rule that maps a case study to services: its primary and additional disciplines (case-study meta),
 * each discipline mapped to one or more services. Shared by Related work, Industries, Clients and Tools.
 */
function wugweb_core_pillar_map() {
    return array(
        'strategy' => array('strategy'), 'product strategy' => array('strategy'), 'consulting' => array('strategy'), 'leadership' => array('strategy'), 'content strategy' => array('strategy', 'brand'),
        'branding' => array('brand'), 'visual identity' => array('brand'), 'creative direction' => array('brand'), 'visual design' => array('brand', 'experience'),
        'cx' => array('experience'), 'ux design' => array('experience'), 'ui design' => array('experience'), 'ux/ui design' => array('experience'), 'ui/ux design' => array('experience'), 'product ui/ux' => array('experience'), 'product design' => array('experience'), 'interaction design' => array('experience'), 'dashboard design' => array('experience'), 'mobility ux' => array('experience'), 'erp design' => array('experience', 'operations'), 'data visualization' => array('experience', 'growth'),
        'development' => array('engineering'), 'web development' => array('engineering'), 'website development' => array('engineering'), 'frontend development' => array('engineering'), 'frontend engineering' => array('engineering'), 'backend development' => array('engineering'), 'full-stack development' => array('engineering'), 'e-commerce development' => array('engineering', 'growth'), 'creative technology' => array('engineering', 'brand'), 'cms architecture' => array('engineering'), 'content architecture' => array('engineering', 'brand'),
        'systems integration' => array('operations', 'engineering'), 'systems architecture' => array('operations', 'engineering'), 'system architecture' => array('operations', 'engineering'), 'systems design' => array('operations', 'engineering'),
    );
}

/** A case study's disciplines (primary first), trimmed and de-duplicated. */
function wugweb_core_cs_disciplines($post_id) {
    $m = function ($k) use ($post_id) { return (string) get_post_meta($post_id, 'wugweb_cs_' . $k, true); };
    return array_values(array_filter(array_unique(array_map('trim', array_merge(explode(',', $m('primary_discipline')), explode(',', $m('additional_disciplines')))))));
}

/**
 * Published case studies that map to a service, newest first.
 * Services ticked on the case study (services taxonomy, set by hand in wp-admin) win; none ticked, the Notion Services
 * relation (wugweb_cs_services) decides; neither present, its disciplines decide.
 */
function wugweb_core_pillar_case_studies($pillar) {
    static $cache = array();
    $pillar = sanitize_key($pillar);
    if (isset($cache[$pillar])) { return $cache[$pillar]; }
    $map = wugweb_core_pillar_map();
    $out = array();
    foreach (get_posts(array('post_type' => 'case_study', 'post_status' => 'publish', 'numberposts' => 200, 'orderby' => 'date', 'order' => 'DESC')) as $p) {
        $ticked_terms = wp_get_post_terms($p->ID, 'services');
        if ($ticked_terms && !is_wp_error($ticked_terms)) {
            $slugs = array();
            foreach ($ticked_terms as $term) {
                $slugs[$term->slug] = true;
                foreach (get_ancestors($term->term_id, 'services', 'taxonomy') as $anc_id) {
                    $anc = get_term($anc_id, 'services');
                    if ($anc && !is_wp_error($anc)) {
                        $slugs[$anc->slug] = true;
                    }
                }
            }
            if (isset($slugs[$pillar])) { $out[] = $p; }
            continue;
        }
        // The Services relation in the Notion case study table (synced as wugweb_cs_services, e.g. "Experience, Growth").
        $notion = array_filter(array_map('sanitize_key', array_map('trim', explode(',', (string) get_post_meta($p->ID, 'wugweb_cs_services', true)))));
        if ($notion) {
            if (in_array($pillar, $notion, true)) { $out[] = $p; }
            continue;
        }
        foreach (wugweb_core_cs_disciplines($p->ID) as $d) {
            if (in_array($pillar, $map[strtolower($d)] ?? array(), true)) { $out[] = $p; break; }
        }
    }
    return $cache[$pillar] = $out;
}

/** Term IDs of a taxonomy used by a service's case studies, with how many case studies use each. */
function wugweb_core_pillar_terms($pillar, $taxonomy) {
    $n = array();
    foreach (wugweb_core_pillar_case_studies($pillar) as $p) {
        $t = get_the_terms($p->ID, $taxonomy);
        foreach ((array) ($t && !is_wp_error($t) ? $t : array()) as $term) { $n[$term->term_id] = ($n[$term->term_id] ?? 0) + 1; }
    }
    return $n;
}

/**
 * A block attribute, or the service's value when the attribute was left at its block default.
 * So a service page shows its own copy from service-data.json, and an edit made in the block still wins.
 */
function wugweb_core_attr_or_pillar($block, $attributes, $key, $pillar_value) {
    $type = WP_Block_Type_Registry::get_instance()->get_registered($block);
    $default = $type && isset($type->attributes[$key]['default']) ? $type->attributes[$key]['default'] : null;
    $v = $attributes[$key] ?? $default;
    return (($v === $default || $v === null || $v === '') && $pillar_value !== null && $pillar_value !== '') ? $pillar_value : $v;
}

/** Term IDs of a taxonomy ticked on the page being shown (client, tool, sector and industry are attached to pages). */
function wugweb_core_page_terms($taxonomy) {
    $id = is_singular() ? (int) get_queried_object_id() : 0;
    if (!$id) { return array(); }
    $t = get_the_terms($id, $taxonomy);
    $out = array();
    foreach ((array) ($t && !is_wp_error($t) ? $t : array()) as $term) { $out[$term->term_id] = 1; }
    return $out;
}

/** The rule for a service page's clients, tools and industries: ticked on the page wins; none ticked, those of the service's case studies. */
function wugweb_core_service_terms($pillar, $taxonomy) {
    $ticked = wugweb_core_page_terms($taxonomy);
    return $ticked ? $ticked : wugweb_core_pillar_terms($pillar, $taxonomy);
}
