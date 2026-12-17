<?php
global $wpdb;
$c = $wpdb->get_var("SELECT post_content FROM {$wpdb->posts} WHERE ID=209");
$edge = '<li><strong>Edge cases.</strong> Refunds, cancellations and failed payments are rare for the business but memorable for the customer.</li><!-- /wp:list-item -->';
if (substr_count($c, $edge) !== 1) { echo "edge not found\n"; return; }
$add = '<!-- wp:list-item --><li><strong>Inconsistent tone and messaging.</strong> When the app, emails and support conversations sound like three different companies, trust erodes.</li><!-- /wp:list-item -->'
     . '<!-- wp:list-item --><li><strong>Optimising one touchpoint at the expense of the journey.</strong> Removing a step in one place can simply move the effort somewhere else.</li><!-- /wp:list-item -->';
$n = str_replace($edge, $edge . $add, $c);
$n = str_replace(['organizations','prioritizing','reorganization'], ['organisations','prioritising','reorganisation'], $n);
echo strlen($c), ' -> ', strlen($n), "\n";
if (getenv('APPLY') === '1') { $wpdb->update($wpdb->posts, ['post_content'=>$n, 'post_modified'=>current_time('mysql'), 'post_modified_gmt'=>current_time('mysql',1)], ['ID'=>209]); clean_post_cache(209); echo "written\n"; }
