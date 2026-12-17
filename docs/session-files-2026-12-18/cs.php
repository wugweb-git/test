<?php
$q = get_posts(['post_type'=>'case_study','post_status'=>'publish','numberposts'=>-1,'orderby'=>'ID','order'=>'ASC']);
if (!$q) { $pt = get_post_type_object('case-study') ? 'case-study' : 'work'; $q = get_posts(['post_type'=>$pt,'post_status'=>'publish','numberposts'=>-1,'orderby'=>'ID','order'=>'ASC']); }
$feat=0;
foreach ($q as $p) {
  $t = get_post_meta($p->ID,'rank_math_title',true); $d = get_post_meta($p->ID,'rank_math_description',true);
  $c = $p->post_content;
  if (has_post_thumbnail($p->ID)) $feat++;
  $flags=[];
  if (stripos($c,'Cartier')!==false && $p->ID==476) $flags[]='cartier';
  if (stripos($c,'learer')!==false) $flags[]='learer';
  if (strlen(trim(wp_strip_all_tags($c)))<400) $flags[]='nobody';
  echo implode("\t",[$p->ID, $p->post_date, mb_strlen(html_entity_decode($p->post_title)), $p->post_title, mb_strlen($t), $t, mb_strlen($d), implode(',',$flags)])."\n";
}
echo "count ".count($q)." featured $feat type ".($q?$q[0]->post_type:'none')."\n";
