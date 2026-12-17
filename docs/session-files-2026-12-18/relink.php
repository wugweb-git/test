<?php
global $wpdb;
$f = [142 => ['<a href="https://wugweb.com/blog/ux-meets-cx-seamless-experiences">where UX and CX meet</a>', '<a href="https://wugweb.com/blog/ux-vs-cx-best-products/">where UX and CX meet</a>'],
      209 => ['<a href="https://wugweb.com/blog/ux-meets-cx-seamless-experiences">UX and CX</a>', 'UX and CX']];
foreach ($f as $id => [$a, $b]) {
  $c = $wpdb->get_var($wpdb->prepare("SELECT post_content FROM {$wpdb->posts} WHERE ID=%d", $id));
  echo "$id count ", substr_count($c, $a), "\n";
  if (getenv('APPLY') === '1' && substr_count($c, $a) === 1) { $wpdb->update($wpdb->posts, ['post_content'=>str_replace($a,$b,$c)], ['ID'=>$id]); clean_post_cache($id); echo "$id written\n"; }
}
