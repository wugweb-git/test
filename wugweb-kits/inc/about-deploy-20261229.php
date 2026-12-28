<?php
/** One-time, backup-first About, homepage labels and template normalisation on test.wugweb.com only. */
if (!defined('ABSPATH')) { exit; }

$respond = function ($ok, $data) {
    nocache_headers();
    http_response_code($ok ? 200 : 500);
    header('Content-Type: application/json; charset=utf-8');
    echo wp_json_encode(array_merge(array('ok' => $ok), $data), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . "\n";
    exit;
};
$complete_option = 'wugweb_about_deploy_20261229_complete';
$lock_option = 'wugweb_about_deploy_20261229_lock';
$complete = get_option($complete_option);
if ($complete) { $respond(true, array('status' => 'already_complete', 'report' => $complete)); }
if (!add_option($lock_option, time(), '', false)) { $respond(false, array('error' => 'Deployment is already running.')); }

$expected = array(
    17 => '7974336a3e6f3366968949415c121e69d9d1a7c6bffcce2c4703b7f63ae2e686',
    18 => '38907bcd55d8880370db2bfc3e65f4d2592bf7d38b5728fe6bf00aa8e92d71f5',
    642 => '6d5aeda06aaa9964d224ede6768c8a07561507ea88317601e9bc26bb1bcf4c21',
    665 => '155524e6dd06ff8d8c601e141b932b3c9110fc360b790ba023b2bfee8ffba4af',
    4102 => 'f8b92c8a0ade8dd3cc597742636fa44d66e0b887eab1dbdfb58f8c5130cd88df',
    3920 => '5770e0a54978faddb09ce7f8a32de742d15d7a579ea2f1e45b0296bffb3a1c25',
    3013 => 'c58338bc8f363b0182a5de172112428fb74828dea8e2ce9d4eb0561c3bc19e7d',
);
$posts = array();
foreach ($expected as $id => $hash) {
    $post = get_post($id);
    if (!$post || hash('sha256', (string) $post->post_content) !== $hash) {
        delete_option($lock_option);
        $respond(false, array('error' => 'Audited content changed; deployment aborted before writing.', 'post_id' => (int) $id));
    }
    $posts[$id] = $post;
}
if ($posts[18]->post_type !== 'page' || $posts[18]->post_name !== 'about' || $posts[18]->post_status !== 'publish'
    || wp_get_theme()->get('Version') !== '0.9.295'
    || !function_exists('wugweb_faq_rows') || count(wugweb_faq_rows(18)) !== 4) {
    delete_option($lock_option);
    $respond(false, array('error' => 'Theme, page or FAQ precondition failed; deployment aborted before writing.'));
}
foreach (array(2885, 535, 510) as $id) {
    $post = get_post($id);
    if (!$post || $post->post_type !== 'wp_block' || $post->post_status !== 'draft') {
        delete_option($lock_option);
        $respond(false, array('error' => 'Unused FAQ draft precondition failed.', 'post_id' => $id));
    }
}

$blocks = array_values(array_filter(parse_blocks($posts[18]->post_content), function ($block) { return !empty($block['blockName']); }));
$sequence = array('core/block', 'wugweb/about-section', 'core/block', 'wugweb/service-impact-bento', 'core/group', 'wugweb/inline-cta', 'core/block', 'core/group', 'wugweb/marquee', 'wugweb/faq-list', 'wugweb/service-impact-bento');
$actual_sequence = array_map(function ($block) { return $block['blockName']; }, $blocks);
if ($actual_sequence !== $sequence
    || ($blocks[0]['attrs']['ref'] ?? 0) !== 642 || ($blocks[2]['attrs']['ref'] ?? 0) !== 4102 || ($blocks[6]['attrs']['ref'] ?? 0) !== 665
    || ($blocks[1]['attrs']['section'] ?? '') !== 'stats' || ($blocks[3]['attrs']['variant'] ?? '') !== 'values' || ($blocks[10]['attrs']['variant'] ?? '') !== 'about') {
    delete_option($lock_option);
    $respond(false, array('error' => 'Page block structure differs from the audit; deployment aborted before writing.'));
}

$home_blocks = array_values(array_filter(parse_blocks($posts[17]->post_content), function ($block) { return !empty($block['blockName']); }));
$home_sequence = array('wugweb/hero-section', 'wugweb/intro-statement', 'wugweb/service-tags', 'wugweb/case-studies-grid', 'core/block', 'core/block', 'core/block', 'core/block');
$home_actual = array_map(function ($block) { return $block['blockName']; }, $home_blocks);
if ($posts[17]->post_type !== 'page' || $posts[17]->post_status !== 'publish' || $home_actual !== $home_sequence
    || ($home_blocks[4]['attrs']['ref'] ?? 0) !== 532 || ($home_blocks[5]['attrs']['ref'] ?? 0) !== 533
    || ($home_blocks[6]['attrs']['ref'] ?? 0) !== 534 || ($home_blocks[7]['attrs']['ref'] ?? 0) !== 4253) {
    delete_option($lock_option);
    $respond(false, array('error' => 'Homepage block structure differs from the audit; deployment aborted before writing.'));
}
$home_labels = array('Hero', 'About Us', 'Services', 'Showcase', 'Client', 'Industries', 'Blogs', 'Final yellow CTA');
foreach ($home_labels as $i => $label) { $home_blocks[$i]['attrs']['metadata']['name'] = $label; }
/* Replace only the homepage reference: the shared reusable Industries block stays unchanged. */
$home_blocks[5] = parse_blocks('<!-- wp:wugweb/industries-served {"metadata":{"name":"Industries"}} /-->')[0];
$new_home_content = implode("\n\n", array_map('serialize_block', $home_blocks));

$template_updates = array();
foreach (get_posts(array('post_type' => array('page', 'post'), 'post_status' => 'any', 'numberposts' => -1)) as $item) {
    $old = (string) get_post_meta($item->ID, '_wp_page_template', true);
    if (($item->post_type === 'page' && $old === 'page-landing') || ($item->post_type === 'post' && $old !== '')) {
        $template_updates[(int) $item->ID] = $old;
    }
}

/* Back up complete post rows and their metadata outside the public web root before any content write. */
$backup = array('created_utc' => gmdate('c'), 'posts' => array());
foreach (array_unique(array_merge(array_keys($expected), array(2885, 535, 510), array_keys($template_updates))) as $id) {
    $post = get_post($id);
    if (!$post) { continue; }
    $backup['posts'][$id] = array('post' => $post->to_array(), 'meta' => get_post_meta($id));
}
$backup_dir = dirname(ABSPATH) . '/wugweb-test-backups';
if (!wp_mkdir_p($backup_dir)) {
    delete_option($lock_option);
    $respond(false, array('error' => 'Could not create the backup directory; no content was written.'));
}
$backup_name = 'about-home-templates-' . gmdate('Ymd-His') . '.json';
$backup_path = $backup_dir . '/' . $backup_name;
if (file_put_contents($backup_path, wp_json_encode($backup, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)) === false) {
    delete_option($lock_option);
    $respond(false, array('error' => 'Could not write the database backup; no content was written.'));
}
chmod($backup_path, 0600);

$pattern = function ($path) {
    ob_start();
    include get_theme_file_path($path);
    return trim(ob_get_clean());
};
$hero = $blocks[0];
$hero['attrs']['metadata']['name'] = 'Hero';
$hero['attrs']['content']['Title']['content'] = 'One team. Six disciplines.';
$hero['attrs']['content']['Lede']['content'] = 'A product and experience architecture studio. We work across strategy, brand, experience, engineering, growth and operations. One team, six disciplines, and a single view of the thing being built.';
$message = $blocks[2];
$message['attrs']['metadata']['name'] = 'Message with background video';
$why = $blocks[10];
$why['attrs']['anchor'] = 'values';
$why['attrs']['metadata']['name'] = 'Why Us bento';
$partners = $blocks[8];
$partners['attrs']['metadata']['name'] = 'Partners';
$team = $blocks[6];
$team['attrs']['metadata']['name'] = 'Team';
$faq = '<!-- wp:group {"tagName":"section","metadata":{"name":"FAQ"},"anchor":"faq","className":"wrap faq-block is-labelledby-heading","layout":{"type":"default"}} -->' . "\n"
    . '<section id="faq" class="wp-block-group wrap faq-block is-labelledby-heading"><!-- wp:group {"className":"faq-head","layout":{"type":"default"}} -->' . "\n"
    . '<div class="wp-block-group faq-head"><!-- wp:heading {"level":2,"anchor":"faq-title","fontSize":"h2"} -->' . "\n"
    . '<h2 class="wp-block-heading has-h-2-font-size" id="faq-title">Frequently asked questions.</h2><!-- /wp:heading -->' . "\n"
    . '<!-- wp:paragraph {"className":"faq-lede","fontSize":"body-md"} --><p class="faq-lede has-body-md-font-size">Answers about working with Wugweb, from the first scope to long after launch.</p><!-- /wp:paragraph --></div><!-- /wp:group -->' . "\n"
    . '<!-- wp:block {"ref":3920,"metadata":{"name":"Accordion"}} /--></section><!-- /wp:group -->';
$new_page_content = implode("\n\n", array(
    serialize_block($hero),
    serialize_block($message),
    serialize_block($why),
    $pattern('patterns/saved/about-culture.php'),
    serialize_block($partners),
    serialize_block($team),
    $pattern('patterns/saved/about-clutch-banner.php'),
    '<!-- wp:wugweb/clients-served {"metadata":{"name":"Clients"}} /-->',
    $faq,
    '<!-- wp:wugweb/industries-served {"metadata":{"name":"Industries"}} /-->',
    '<!-- wp:wugweb/recent-thoughts {"metadata":{"name":"Blog"}} /-->',
    '<!-- wp:wugweb/cta-band {"metadata":{"name":"Final yellow CTA"}} /-->',
));

$updated = array();
$update = function ($id, $content) use (&$updated) {
    $post = get_post($id);
    $result = wp_update_post(array('ID' => $id, 'post_content' => wp_slash($content)), true);
    if (is_wp_error($result) || (int) $result !== (int) $id) { throw new Exception('Content update failed for post ' . (int) $id); }
    $updated[$id] = $post->post_content;
    clean_post_cache($id);
};
$template_changed = array();
try {
    $update(642, $pattern('patterns/saved/page-hero-about.php'));
    $update(18, $new_page_content);
    $update(17, $new_home_content);
    foreach ($template_updates as $id => $old) {
        if (update_post_meta($id, '_wp_page_template', '') === false) { throw new Exception('Template update failed for post ' . (int) $id); }
        $template_changed[$id] = $old;
        clean_post_cache($id);
    }
} catch (Exception $e) {
    foreach (array_reverse($template_changed, true) as $id => $old) { update_post_meta($id, '_wp_page_template', $old); clean_post_cache($id); }
    foreach (array_reverse($updated, true) as $id => $content) {
        wp_update_post(array('ID' => $id, 'post_content' => wp_slash($content)));
        clean_post_cache($id);
    }
    delete_option($lock_option);
    $respond(false, array('error' => 'Update failed and updated rows/metadata were restored.', 'detail' => $e->getMessage(), 'backup' => $backup_name));
}

$deleted = array();
$delete_failed = array();
foreach (array(3013, 2885, 535, 510) as $id) {
    if (wp_delete_post($id, true)) { $deleted[] = $id; } else { $delete_failed[] = $id; }
}
do_action('litespeed_purge_url', home_url('/about/'));
do_action('litespeed_purge_url', home_url('/'));
foreach (array_keys($template_changed) as $id) {
    if (get_post_status($id) === 'publish') { do_action('litespeed_purge_url', get_permalink($id)); }
}
$report = array(
    'sections' => array('Hero', 'Message with background video', 'Why Us bento', 'Culture', 'Partners', 'Team', 'Clutch', 'Clients', 'FAQ', 'Industries', 'Blog', 'Final yellow CTA'),
    'homepage_sections' => $home_labels,
    'backup' => $backup_name,
    'updated_posts' => array_keys($updated),
    'default_template_assignments' => array_keys($template_changed),
    'deleted_unused_faq_patterns' => $deleted,
    'kept_shared_blocks' => array(4102, 3920, 533, 534, 4346),
    'page_faq_rows' => count(wugweb_faq_rows(18)),
    'page_content_hash' => hash('sha256', (string) get_post_field('post_content', 18)),
    'home_content_hash' => hash('sha256', (string) get_post_field('post_content', 17)),
);
if ($delete_failed) { $report['delete_failed'] = $delete_failed; }
update_option($complete_option, $report, false);
delete_option($lock_option);
$respond(true, array('status' => 'deployed', 'report' => $report));
