<?php
$paths = ['/','/services','/services/strategy','/services/experience','/services/brand','/services/engineering','/services/growth','/services/operations','/about','/contact-us','/faq','/work','/blog','/subscription','/industries','/impact','/reviews','/terms-of-use','/privacy-policy','/cookie-policy','/refund-policy','/sitemap'];
echo "siteurl\t".get_option('siteurl')."\thome\t".get_option('home')."\tfront\t".get_option('page_on_front')."\tposts\t".get_option('page_for_posts')."\n";
foreach ($paths as $p) {
  $page = $p==='/' ? get_post((int)get_option('page_on_front')) : get_page_by_path(trim($p,'/'),OBJECT,'page');
  if (!$page) { echo "$p\tNOPAGE\n"; continue; }
  $id=$page->ID;
  echo implode("\t",[$p,$id,$page->post_name,$page->post_status,get_post_meta($id,'rank_math_title',true),get_post_meta($id,'rank_math_description',true),get_post_meta($id,'rank_math_focus_keyword',true)])."\n";
}
