<?php
global $wpdb;
$dir = getenv('HOME').'/rewrite-in/';
$ex = json_decode(file_get_contents($dir.'excerpts.json'), true);
foreach ($ex as $id => $e) {
  $body = file_get_contents($dir.$id.'.html');
  if (!$body || strlen($body) < 1000) { echo "$id SKIP short\n"; continue; }
  $r = $wpdb->update($wpdb->posts, ['post_content'=>$body, 'post_excerpt'=>$e, 'post_modified'=>current_time('mysql'), 'post_modified_gmt'=>current_time('mysql',1)], ['ID'=>(int)$id]);
  clean_post_cache((int)$id);
  echo "$id ".($r===false?'FAIL':'ok')."\n";
}
