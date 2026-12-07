<?php
/**
 * Applies the dash change list (dash-spans-apply-option1-2026-12-07.json) to test.wugweb.com.
 * DO NOT RUN without the owner's yes for the exact change list.
 *
 * Usage (on the server, from the site root):
 *   wp eval-file apply-dashes.php -- --dry-run        (default: prints the plan, writes nothing)
 *   DASH_APPLY=1 wp eval-file apply-dashes.php        (backs up every field first, then writes)
 *
 * Input: dash-spans JSON (copy it to the server next to this file).
 * Each change is a code-point span [start, end) in the stored field, replaced by "new".
 * A field is changed only if its sha1 still matches the guard (the field has not moved since the list was made).
 */
$apply = (getenv('DASH_APPLY') === '1') || in_array('--apply', $GLOBALS['argv'] ?? [], true);
$json  = json_decode(file_get_contents(__DIR__ . '/dash-spans-apply-option1-2026-12-07.json'), true);
if (!$json) { WP_CLI::error('Span file not found or invalid.'); }

$backup_dir = getenv('HOME') . '/wugweb-test-backups';
$stamp = gmdate('Ymd-His');
$plan = [];
$backup = [];
$fields = [];
foreach ($json['changes'] as $c) { $fields[$c['id'] . '|' . $c['field']][] = $c; }

foreach ($fields as $key => $changes) {
    [$id, $field] = explode('|', $key);
    $post = get_post((int) $id);
    if (!$post) { WP_CLI::warning("Post $id missing, skipped."); continue; }
    $current = (string) $post->{'post_' . $field};
    $guard = $json['guards'][$key] ?? null;
    if (!$guard || sha1($current) !== $guard) {
        WP_CLI::warning("Post $id $field has changed since the list was made. Skipped; rebuild the list.");
        continue;
    }
    // apply from the last span to the first, so earlier offsets stay valid
    usort($changes, fn($a, $b) => $b['start'] <=> $a['start']);
    $new = $current;
    foreach ($changes as $c) {
        $old_here = mb_substr($new, $c['start'], $c['end'] - $c['start'], 'UTF-8');
        if ($old_here !== $c['old']) { WP_CLI::error("Post $id $field: span text mismatch at {$c['start']}. Nothing written."); }
        $new = mb_substr($new, 0, $c['start'], 'UTF-8') . $c['new'] . mb_substr($new, $c['end'], null, 'UTF-8');
    }
    $plan[] = ['id' => (int) $id, 'field' => $field, 'changes' => count($changes), 'remaining_dashes' => preg_match_all('/[\x{2013}\x{2014}]/u', $new)];
    $backup[] = ['id' => (int) $id, 'field' => $field, 'original' => $current];
    if ($apply) {
        if ($field === 'content') { wp_update_post(['ID' => (int) $id, 'post_content' => wp_slash($new)]); }
        elseif ($field === 'excerpt') { wp_update_post(['ID' => (int) $id, 'post_excerpt' => wp_slash($new)]); }
        elseif ($field === 'title') { wp_update_post(['ID' => (int) $id, 'post_title' => wp_slash($new)]); }
    }
}

if (!$plan) { WP_CLI::success('Nothing to change (or every field failed its guard).'); return; }
WP_CLI::log(($apply ? 'APPLIED' : 'DRY RUN') . ': ' . count($plan) . ' fields');
foreach ($plan as $p) { WP_CLI::log(json_encode($p)); }

if ($apply) {
    if (!is_dir($backup_dir)) { mkdir($backup_dir, 0700, true); }
    $file = "$backup_dir/dash-fields-before-$stamp.json";
    file_put_contents($file, json_encode($backup, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
    WP_CLI::log("Backup written: $file");
    WP_CLI::run_command(['cache', 'flush']);
    WP_CLI::success('Done. Now run: wp litespeed-purge all');
}
