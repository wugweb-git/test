<?php
global $wpdb; $d=getenv('HOME').'/small-in/';
foreach (glob($d.'*.html') as $f) { $id=(int)basename($f,'.html'); $b=file_get_contents($f);
  if (strlen($b)<1000) { echo "$id SKIP\n"; continue; }
  $r=$wpdb->update($wpdb->posts,['post_content'=>$b,'post_modified'=>current_time('mysql'),'post_modified_gmt'=>current_time('mysql',1)],['ID'=>$id]); clean_post_cache($id); echo "$id ".($r===false?'FAIL':'ok')."\n"; }
$n=$wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_status='publish' AND post_content LIKE '%#networking-and-referrals%'"); echo "links to 199 removed anchor: $n\n";
