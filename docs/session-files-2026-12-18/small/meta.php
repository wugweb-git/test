<?php
global $wpdb;
$old='top-10-design-systems-ux-ui-2026';
$new='future-proofing-your-designs-the-top-10-design-systems-for-ux-ui-designers-in-2023';
$A = getenv('APPLY')==='1';
// 159
if ($A) {
  $wpdb->update($wpdb->posts, ['post_title'=>'Future-Proofing Your Designs: The Top 10 Design Systems for UX/UI Designers in 2023','post_name'=>$new], ['ID'=>159]);
  update_post_meta(159,'rank_math_title','The 10 Best Design Systems for UX/UI Designers | Wugweb');
  update_post_meta(159,'rank_math_description','A look at 10 of the best design systems for UX/UI designers, including Material, Fluent, Polaris and Carbon, and what each can teach your own design work.');
  foreach (['rank_math_canonical_url','wugweb_canonical_url'] as $k) { $v=get_post_meta(159,$k,true); if ($v) update_post_meta(159,$k,str_replace($old,$new,$v)); }
  clean_post_cache(159);
  // 186
  $wpdb->update($wpdb->posts, ['post_title'=>'15 Must-Know Figma Features in 2023'], ['ID'=>186]);
  update_post_meta(186,'rank_math_title','15 Must-Know Figma Features in 2023 | Wugweb');
  update_post_meta(186,'rank_math_description','Fifteen Figma features worth knowing in 2023, from component variants and Auto Layout to interactive components and FigJam templates, with workflow tips.');
  clean_post_cache(186);
}
// links to 159's old slug
$ids = $wpdb->get_col($wpdb->prepare("SELECT ID FROM {$wpdb->posts} WHERE post_content LIKE %s AND post_status IN ('publish','draft')", '%'.$old.'%'));
foreach ($ids as $id) {
  $c = $wpdb->get_var($wpdb->prepare("SELECT post_content FROM {$wpdb->posts} WHERE ID=%d",$id));
  $n = str_replace('/blog/'.$old, '/blog/'.$new, $c, $k);
  echo "post $id links $k\n";
  if ($A && $k) { $wpdb->update($wpdb->posts,['post_content'=>$n],['ID'=>$id]); clean_post_cache($id); }
}
$v = get_post_meta(186,'wugweb_related_slugs',true);
echo "186 related: ".(is_string($v)?$v:json_encode($v))."\n";
if ($A && is_string($v)) update_post_meta(186,'wugweb_related_slugs',str_replace($old,$new,$v));
echo "done\n";
