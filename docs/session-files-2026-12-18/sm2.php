<?php
global $wpdb;
$t = get_option('rank-math-options-titles');
foreach (array('post','page','case_study') as $pt) echo "$pt custom_robots=", var_export($t["pt_{$pt}_custom_robots"] ?? null, true), " robots=", json_encode($t["pt_{$pt}_robots"] ?? null), "\n";
echo "global robots=", json_encode($t['robots_global'] ?? null), "\n";
foreach (array('post','case_study') as $pt) {
  $rows = $wpdb->get_results($wpdb->prepare("SELECT m.meta_value v, COUNT(*) c FROM {$wpdb->posts} p JOIN {$wpdb->postmeta} m ON m.post_id=p.ID AND m.meta_key='rank_math_robots' WHERE p.post_type=%s AND p.post_status='publish' GROUP BY m.meta_value", $pt));
  foreach ($rows as $r) echo "$pt robots_meta ", $r->v, " x", $r->c, "\n";
}
