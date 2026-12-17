<?php
global $wpdb;
$map = [
 191 => ['ai-is-the-new-baseline-for-cx'=>'data-speaks-the-oracle-has-spoken','what-customers-now-expect'=>'the-customer-a-digital-nomad-with-exquisite-demands','strategic-priorities-for-ai-in-cx'=>'unleashing-the-ai-kraken-key-strategic-imperatives','keeping-the-human-element'=>'beyond-the-algorithm-the-soul-of-cx','where-to-start'=>'the-call-to-action-crafting-your-ai-legacy'],
 193 => ['what-zero-ui-is'=>'what-is-zero-ui','why-we-are-moving-beyond-the-screen'=>'why-do-we-need-this-transition','the-main-types-of-zero-ui'=>'different-types-of-zero-ui','voice-recognition-and-control'=>'i-voice-recognition-and-control','haptic-feedback'=>'ii-haptic-feedback','ambient-devices'=>'iii-ambient','gesture-based-interfaces'=>'iv-gesture-based-user-interface','context-awareness'=>'v-context-awareness','how-zero-ui-changes-the-designers-job'=>'how-will-zero-ui-change-the-design','zero-ui-relies-on-data-and-ai'=>'zero-ui-will-rely-on-data-and-ai','what-comes-after-zero-ui'=>'whats-after-zero-ui'],
];
foreach ($map as $id => $m) {
  $c = $wpdb->get_var($wpdb->prepare("SELECT post_content FROM {$wpdb->posts} WHERE ID=%d", $id)); $n = $c; $k = 0;
  foreach ($m as $new => $old) {
    $n = str_replace(['"anchor":"'.$new.'"', 'id="'.$new.'"'], ['"anchor":"'.$old.'"', 'id="'.$old.'"'], $n, $cnt); $k += $cnt;
  }
  echo "$id replacements $k\n";
  if (getenv('APPLY')==='1') { $wpdb->update($wpdb->posts, ['post_content'=>$n], ['ID'=>$id]); clean_post_cache($id); }
}
$all = array_merge(array_values($map[191]), array_values($map[193]), ['the-zero-ui-and-why-it-is-crucial-to-the-future-of-design','launching-advertising-of-wii','googles-project-soli']);
foreach ($all as $a) { $n = $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_status='publish' AND post_content LIKE %s", '%#'.$a.'%')); if ($n) echo "links to #$a: $n\n"; }
echo "done\n";
