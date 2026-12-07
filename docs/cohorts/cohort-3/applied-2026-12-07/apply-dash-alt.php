<?php
/**
 * Rebuilds the post fields changed by option 1 from the pre-option-1 backup, applies the revised dash rules,
 * then re-applies the alt text. Dry run by default. Writes only with DASH2_APPLY=1, after a backup of the live field.
 */
global $wpdb;
$apply = getenv('DASH2_APPLY') === '1';
$home = getenv('HOME');
$base = json_decode(file_get_contents($home . '/wugweb-test-backups/dash-fields-before-20261207-092833.json'), true);
$rules = json_decode(file_get_contents($home . '/tmp/dash-rules.json'), true);
$alts = json_decode(file_get_contents($home . '/tmp/alt-apply.json'), true);
$stamp = gmdate('Ymd-His');
$bdir = $home . '/wugweb-test-backups';

function chars_of($s) { return preg_split('//u', $s, -1, PREG_SPLIT_NO_EMPTY); }
function walk($text, $ids, $actions) {
    $ch = chars_of($text); $n = count($ch); $out = array(); $k = 0; $cap = false; $i = 0;
    while ($i < $n) {
        $c = $ch[$i];
        if ($c === "\u{2014}" || $c === "\u{2013}") {
            if ($k >= count($ids)) { return array(null, 'more dashes than ids'); }
            $id = $ids[$k++]; $code = $actions[(string) $id] ?? 'X';
            $prev = $i > 0 ? $ch[$i - 1] : ''; $next = $i + 1 < $n ? $ch[$i + 1] : '';
            $spaced = ($prev === ' ' && $next === ' ');
            switch ($code) {
                case 'X': $out[] = $c; break;
                case 'T': $out[] = ' to '; break;
                case 'C': case 'P': case 'F':
                    if ($spaced) { array_pop($out); $i++; }
                    $out[] = $code === 'C' ? ', ' : ($code === 'P' ? ': ' : '. ');
                    if ($code === 'F') $cap = true;
                    break;
                case 'S':
                    if ($spaced) { $i++; }
                    $out[] = 'Source: '; break;
                case 'D': case 'DC':
                    if ($spaced) { $i++; }
                    if ($code === 'DC') $cap = true;
                    break;
                default: return array(null, "unknown action $code for id $id");
            }
            $i++; continue;
        }
        if ($cap && $c !== ' ') { if (preg_match('/^\p{Ll}$/u', $c)) { $c = mb_strtoupper($c, 'UTF-8'); } $cap = false; }
        $out[] = $c; $i++;
    }
    if ($k !== count($ids)) { return array(null, "dash count mismatch: used $k of " . count($ids)); }
    return array(implode('', $out), null);
}
function alt_apply($content, $entries) {
    $fail = 0; $done = 0; $seen = array();
    foreach ($entries as $e) {
        $src = $e['src']; $want = $seen[$src] ?? 0; $seen[$src] = $want + 1;
        $idx = 0; $hit = false;
        $content = preg_replace_callback('/<img\b[^>]*>/i', function ($m) use ($src, $want, &$idx, &$hit, $e) {
            if ($hit) return $m[0];
            $tag = $m[0];
            if (!preg_match('/\ssrc="([^"]*)"/i', $tag, $s)) return $tag;
            if (html_entity_decode($s[1]) !== $src) return $tag;
            if ($idx++ !== $want) return $tag;
            $hit = true;
            $alt = htmlspecialchars($e['alt'], ENT_QUOTES);
            if (preg_match('/\salt="[^"]*"/i', $tag)) return preg_replace('/\salt="[^"]*"/i', ' alt="' . $alt . '"', $tag, 1);
            return preg_replace('/<img\b/i', '<img alt="' . $alt . '"', $tag, 1);
        }, $content);
        if ($hit) $done++; else $fail++;
    }
    return array($content, $done, $fail);
}

$fields = $rules['fields'];
$results = array(); $log = array();
foreach ($base as $row) {
    $pid = (int) $row['id']; $field = $row['field']; $orig = (string) $row['original'];
    $text = $orig; $err = null;
    foreach ($rules['pre'] as $p) {
        if ((int) $p['post'] !== $pid || $p['field'] !== $field) continue;
        $cnt = substr_count($text, $p['old']);
        if ($cnt !== 1) { $err = "pre pair count $cnt: " . substr($p['old'], 0, 40); break; }
        $text = str_replace($p['old'], $p['new'], $text);
    }
    if ($err) { $log[] = "ERR $pid $field: $err"; continue; }
    $spec = null;
    foreach ($fields as $f) { if ((int) $f['post'] === $pid && $f['field'] === $field) { $spec = $f; } }
    if (!$spec) { $log[] = "NO SPEC $pid $field"; continue; }
    $ids = array(); foreach ($spec['ids'] as $id) { if (($spec['actions'][(string) $id] ?? '') !== 'PRE') $ids[] = $id; }
    [$new, $werr] = walk($text, $ids, $spec['actions']);
    if ($werr) { $log[] = "ERR $pid $field: $werr"; continue; }
    $rest = preg_match_all('/[\x{2014}\x{2013}]/u', $new, $mm);
    $results[] = array('pid' => $pid, 'field' => $field, 'new' => $new, 'left' => $rest);
    $log[] = "OK $pid $field dashes_left=$rest len " . strlen($orig) . "->" . strlen($new);
}
foreach ($log as $l) { WP_CLI::log($l); }
$byp = array(); foreach ($alts as $e) { $byp[$e['pid']][] = $e; }
$alt_fail = 0;
foreach ($results as $k => $r) {
    if ($r['field'] !== 'content' || !isset($byp[$r['pid']])) continue;
    [$c2, $d, $f] = alt_apply($r['new'], $byp[$r['pid']]);
    $results[$k]['new'] = $c2; $alt_fail += $f;
}
WP_CLI::log("alt not matched: $alt_fail; fields ready: " . count($results));
if ($apply) {
    if (!is_dir($bdir)) { mkdir($bdir, 0700, true); }
    foreach ($results as $r) {
        $col = $r['field'] === 'excerpt' ? 'post_excerpt' : 'post_content';
        $live = (string) $wpdb->get_var($wpdb->prepare("SELECT $col FROM {$wpdb->posts} WHERE ID=%d", $r['pid']));
        $bf = "$bdir/dash-alt-before-$stamp-{$r['pid']}-{$r['field']}.json";
        file_put_contents($bf, json_encode(array('post_id' => $r['pid'], 'field' => $r['field'], 'live' => $live), JSON_UNESCAPED_UNICODE));
        $wpdb->update($wpdb->posts, array($col => $r['new']), array('ID' => $r['pid']), array('%s'), array('%d'));
        clean_post_cache($r['pid']);
        WP_CLI::log("WROTE {$r['pid']} {$r['field']} backup $bf");
    }
}
if (getenv('PEEK') === '1') {
    $keys = array(159 => 'Chris Messina', 193 => 'Andy Goodman', 162 => 'Source:', 174 => 'Phase 1', 208 => 'manifestation', 202 => 'Credited', 166 => 'LangChain');
    foreach ($results as $r) {
        if (!isset($keys[$r['pid']]) || $r['field'] !== 'content') continue;
        $p = mb_strpos($r['new'], $keys[$r['pid']]);
        if ($p === false) { WP_CLI::log("nf {$r['pid']}"); continue; }
        WP_CLI::log("[{$r['pid']}] " . mb_substr($r['new'], max(0, $p - 60), 170));
    }
}
