<?php
global $wpdb; $A=getenv('APPLY')==='1';
$rows=$wpdb->get_results("SELECT ID,post_content FROM {$wpdb->posts} WHERE post_status='publish' AND post_type IN ('post','page','case_study','wp_block','wp_template_part','wp_template','wp_navigation') AND post_content REGEXP 'href=\"(https://wugweb.com)?/[a-z0-9/_-]*[a-z0-9_-]\"'");
$tot=0; $ids=[];
foreach($rows as $r){
  $n=preg_replace_callback('#href="((?:https://wugweb\.com)?/(?!/)[a-z0-9/_-]*[a-z0-9_-])"#i',function($m){
    $p=$m[1]; if (preg_match('#/wp-(content|admin|json)|\.[a-z0-9]{2,5}$#i',$p)) return $m[0]; return 'href="'.$p.'/"'; },$r->post_content,-1,$k);
  if ($n!==$r->post_content){ $tot+=$k; $ids[]=$r->ID; if($A){ $wpdb->update($wpdb->posts,['post_content'=>$n],['ID'=>$r->ID]); clean_post_cache($r->ID);} }
}
echo "posts ".count($ids)." links $tot\n".implode(',',$ids)."\n";
