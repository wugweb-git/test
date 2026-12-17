<?php
$tax = get_object_taxonomies('case_study');
$ids = get_posts(['post_type'=>'case_study','post_status'=>['publish','draft','pending','private','future'],'numberposts'=>-1,'orderby'=>'ID','order'=>'ASC','fields'=>'ids']);
$out = fopen('php://stdout','w');
$head = ['id','status','title','slug','seo_title','seo_description','excerpt','date','modified'];
foreach ($tax as $t) $head[] = $t;
fputcsv($out,$head);
foreach ($ids as $id) {
  $p = get_post($id);
  $row = [$id,$p->post_status,$p->post_title,$p->post_name,get_post_meta($id,'rank_math_title',true),get_post_meta($id,'rank_math_description',true),$p->post_excerpt,$p->post_date,$p->post_modified];
  foreach ($tax as $t) { $n = wp_get_post_terms($id,$t,['fields'=>'names']); $row[] = is_wp_error($n)?'':implode('; ',$n); }
  fputcsv($out,$row);
}
