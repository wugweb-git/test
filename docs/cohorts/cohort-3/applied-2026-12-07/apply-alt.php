<?php
/**
 * Applies case study image alt text proposals (alt-apply.json) to test.wugweb.com.
 * Dry run by default. Writes only with ALT_APPLY=1. Backs up every post_content first.
 * Each entry: pid, src, alt, k (order among duplicate src in the same post).
 */
global $wpdb;
$apply = getenv('ALT_APPLY') === '1';
$entries = json_decode(file_get_contents(__DIR__ . '/alt-apply.json'), true);
if (!$entries) { WP_CLI::error('alt-apply.json missing or invalid.'); }
$stamp = gmdate('Ymd-His');
$backup_dir = getenv('HOME') . '/wugweb-test-backups';
$by = array();
foreach ($entries as $e) { $by[$e['pid']][] = $e; }
$backup = array(); $report = array(); $fail = 0; $done = 0;
foreach ($by as $pid => $list) {
    $post = get_post((int) $pid);
    if (!$post) { WP_CLI::warning("post $pid missing"); $fail += count($list); continue; }
    $content = (string) $post->post_content;
    $backup[$pid] = $content;
    $seen = array();
    $new = $content;
    foreach ($list as $e) {
        $src = $e['src'];
        $seen[$src] = ($seen[$src] ?? 0);
        $want = $seen[$src]++;
        $pattern = '/<img\b[^>]*>/i';
        $idx = 0; $hit = false;
        $new = preg_replace_callback($pattern, function ($m) use ($src, $want, &$idx, &$hit, $e) {
            if ($hit) return $m[0];
            $tag = $m[0];
            if (!preg_match('/\ssrc="([^"]*)"/i', $tag, $s)) return $tag;
            if (html_entity_decode($s[1]) !== $src) return $tag;
            if ($idx++ !== $want) return $tag;
            $hit = true;
            $alt = htmlspecialchars($e['alt'], ENT_QUOTES);
            if (preg_match('/\salt="[^"]*"/i', $tag)) {
                return preg_replace('/\salt="[^"]*"/i', ' alt="' . $alt . '"', $tag, 1);
            }
            return preg_replace('/<img\b/i', '<img alt="' . $alt . '"', $tag, 1);
        }, $new);
        if (!$hit) { $fail++; $report[] = "NO MATCH post $pid pos {$e['pos']} $src"; }
        else { $done++; }
    }
    $backup_file = "$backup_dir/alt-text-before-$stamp-$pid.json";
    if ($apply) {
        if (!is_dir($backup_dir)) { mkdir($backup_dir, 0700, true); }
        file_put_contents($backup_file, json_encode(array('post_id' => $pid, 'post_content' => $content), JSON_UNESCAPED_UNICODE));
        $wpdb->update($wpdb->posts, array('post_content' => $new), array('ID' => (int) $pid), array('%s'), array('%d'));
        clean_post_cache((int) $pid);
    }
    WP_CLI::log(($apply ? 'APPLIED ' : 'DRY ') . "post $pid: " . count($list) . ' entries' . ($apply ? " backup $backup_file" : ''));
}
WP_CLI::log("matched $done, not matched $fail");
foreach ($report as $r) { WP_CLI::warning($r); }
