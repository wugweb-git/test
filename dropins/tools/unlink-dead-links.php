<?php
/**
 * One-off (owner, 11 to 17 Dec 2026): remove links to pages that do not exist or are unpublished,
 * keeping the link text. Run with: wp eval-file unlink-dead-links.php [dry] <path> [<path> ...]
 * Writes post_content directly (no revision), then clears the post cache.
 */
global $wpdb;
$dry = in_array('dry', $args ?? array(), true);
// Paths to unlink: the arguments other than "dry", e.g. reviews subscription impact.
$dead = array_values(array_filter($args ?? array(), function ($a) { return $a !== 'dry'; }));
if (!$dead) { WP_CLI::error('Name the paths to unlink.'); }
$alt = implode('|', array_map(function ($d) { return preg_quote($d, '#'); }, $dead));
$re = '#<a\b[^>]*\bhref="(?:https?://(?:www\.)?wugweb\.com)?/(?:' . $alt . ')/?(?:[?\#][^"]*)?"[^>]*>(.*?)</a>#is';
$like = array();
foreach ($dead as $d) { $like[] = $wpdb->prepare('post_content LIKE %s', '%/' . $wpdb->esc_like($d) . '%'); }
$rows = $wpdb->get_results("SELECT ID, post_name, post_content FROM {$wpdb->posts} WHERE post_status = 'publish' AND post_type NOT IN ('revision') AND (" . implode(' OR ', $like) . ')');
$total = 0;
foreach ($rows as $r) {
    $n = 0;
    $new = preg_replace($re, '$1', $r->post_content, -1, $n);
    if (!$n) { continue; }
    $total += $n;
    echo $r->ID . ' ' . $r->post_name . ': ' . $n . "\n";
    if (!$dry) { $wpdb->update($wpdb->posts, array('post_content' => $new), array('ID' => $r->ID)); clean_post_cache($r->ID); }
}
echo ($dry ? 'would unlink ' : 'unlinked ') . $total . " links\n";
