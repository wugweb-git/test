<?php
$e = [
 110  => 'Ten unethical UX patterns that go beyond dark patterns: business decisions that take more from people than they knowingly agreed to give.',
 3375 => 'Scope of work for a Philips tablet app that helps shoppers explore products in store, with categories, product carousels and 3D product views.',
 3587 => 'What drives the cost of UI/UX design, when a fixed project or a subscription fits, and what a quote should list so you can compare it fairly.',
 3588 => 'Judge a UX agency by the work it can show from start to finish: the evidence to ask for, questions for a first call and the warning signs.',
 3589 => 'Redesign when the structure works and only the surface is dated; rebuild when the structure is the problem. How to tell which, and test first.',
];
global $wpdb;
foreach ($e as $id => $t) {
  $cur = $wpdb->get_var($wpdb->prepare("SELECT post_excerpt FROM {$wpdb->posts} WHERE ID=%d", $id));
  echo "$id len ".mb_strlen($t)." current [".$cur."]\n";
  if (getenv('APPLY') === '1') { $wpdb->update($wpdb->posts, ['post_excerpt'=>$t], ['ID'=>$id]); clean_post_cache($id); }
}
