<?php
global $wpdb;
$apply = getenv('APPLY') === '1';
$fixes = [
 159 => [['re','~<!-- wp:paragraph -->\s*<p>Try Design System Manager for yourself\.</p>\s*<!-- /wp:paragraph -->~',''],
         ['re','~<!-- wp:paragraph -->\s*<p>Languages:</p>\s*<!-- /wp:paragraph -->~','']],
 160 => [['re','~ \(<a href="[^"]*">Large preview</a>\)~','']],
 143 => [['re','~<!-- wp:heading \{"level":2,"anchor":"game-up-bonuses"\} -->\s*<h2 class="wp-block-heading" id="game-up-bonuses">Game up bonuses</h2>\s*<!-- /wp:heading -->~','']],
 200 => [['re','~This is why hangovers play~','This is why handovers play']],
 196 => [['re','~our absurd illustrations will~','these absurd illustrations will']],
 135 => [['re','~<!-- wp:paragraph -->\s*<p>#WebDev #NoSQL #Supabase #Database #TechStack #Programming</p>\s*<!-- /wp:paragraph -->\s*~','']],
];
foreach ($fixes as $id => $list) {
  $c = $wpdb->get_var($wpdb->prepare("SELECT post_content FROM {$wpdb->posts} WHERE ID=%d", $id));
  $n = $c;
  foreach ($list as $f) { $n = preg_replace($f[1], $f[2], $n, -1, $cnt); echo "$id {$f[1]} => $cnt\n"; }
  if ($apply && $n !== $c) { $wpdb->update($wpdb->posts, ['post_content'=>$n], ['ID'=>$id]); clean_post_cache($id); echo "$id written\n"; }
}
