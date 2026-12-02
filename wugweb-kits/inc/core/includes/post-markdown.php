<?php
/** Blog posts as Markdown: /blog/<slug>/md/ returns the article as text/markdown (noindex, canonical to the HTML page). */
defined('ABSPATH') || exit;

add_action('init', function () {
    add_rewrite_endpoint('md', EP_PERMALINK);
    // Flush once per theme version so the new endpoint is registered without a manual Permalinks save.
    $v = wp_get_theme()->get('Version');
    if (get_option('wugweb_md_rewrite_v') !== $v) {
        flush_rewrite_rules(false);
        update_option('wugweb_md_rewrite_v', $v, false);
    }
});

function wugweb_post_markdown_url($id) {
    return trailingslashit(get_permalink($id)) . 'md/';
}

/** Tell crawlers and tools the Markdown twin exists. */
add_action('wp_head', function () {
    if (!is_singular(array('post', 'case_study'))) { return; }
    echo '<link rel="alternate" type="text/markdown" href="' . esc_url(wugweb_post_markdown_url(get_queried_object_id())) . '">' . "\n";
}, 6);

add_action('template_redirect', function () {
    global $wp_query;
    if (!is_singular(array('post', 'case_study')) || !isset($wp_query->query_vars['md'])) { return; }
    $post = get_queried_object();
    if (!$post || $post->post_status !== 'publish' || post_password_required($post)) { return; }
    $key = 'wugweb_md_' . $post->ID . '_' . strtotime($post->post_modified_gmt);
    $md = get_transient($key);
    if ($md === false) {
        $html = apply_filters('the_content', $post->post_content);
        $head = '# ' . wp_strip_all_tags(get_the_title($post)) . "\n\n";
        $ex = trim(wp_strip_all_tags(get_the_excerpt($post)));
        if ($ex !== '') { $head .= '> ' . $ex . "\n\n"; }
        $head .= ($post->post_type === 'post' ? 'By ' . get_the_author_meta('display_name', $post->post_author) . ', ' : '') . get_the_date('j F Y', $post) . '. Source: ' . get_permalink($post) . "\n\n";
        $md = $head . wugweb_html_to_markdown($html);
        set_transient($key, $md, DAY_IN_SECONDS);
    }
    status_header(200);
    header('Content-Type: text/markdown; charset=utf-8');
    header('X-Robots-Tag: noindex, follow');
    header('Link: <' . get_permalink($post) . '>; rel="canonical"');
    header('Cache-Control: public, max-age=300');
    echo $md; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- text/markdown, not HTML
    exit;
});

/** Small HTML to Markdown converter for post bodies (headings, paragraphs, lists, emphasis, links, images, quotes, code, tables). */
function wugweb_html_to_markdown($html) {
    if (trim($html) === '') { return ''; }
    $dom = new DOMDocument();
    $prev = libxml_use_internal_errors(true);
    $dom->loadHTML('<?xml encoding="utf-8" ?><div id="wugweb-md-root">' . $html . '</div>');
    libxml_clear_errors();
    libxml_use_internal_errors($prev);
    $root = $dom->getElementById('wugweb-md-root');
    if (!$root) { return trim(wp_strip_all_tags($html)); }
    $out = wugweb_md_blocks($root, 0);
    $out = preg_replace("/\n{3,}/", "\n\n", $out);
    return trim($out) . "\n";
}

function wugweb_md_inline(DOMNode $n) {
    $s = '';
    foreach ($n->childNodes as $c) {
        if ($c->nodeType === XML_TEXT_NODE) { $s .= preg_replace('/\s+/', ' ', $c->textContent); continue; }
        if ($c->nodeType !== XML_ELEMENT_NODE) { continue; }
        $t = strtolower($c->nodeName);
        $in = wugweb_md_inline($c);
        switch ($t) {
            case 'strong': case 'b': $s .= trim($in) === '' ? $in : '**' . trim($in) . '**'; break;
            case 'em': case 'i': $s .= trim($in) === '' ? $in : '*' . trim($in) . '*'; break;
            case 'code': $s .= '`' . $c->textContent . '`'; break;
            case 'br': $s .= "  \n"; break;
            case 'a': $href = $c->getAttribute('href'); $s .= $href !== '' ? '[' . trim($in) . '](' . $href . ')' : $in; break;
            case 'img': $s .= '![' . $c->getAttribute('alt') . '](' . $c->getAttribute('src') . ')'; break;
            case 'script': case 'style': break;
            default: $s .= $in;
        }
    }
    return $s;
}

function wugweb_md_blocks(DOMNode $n, $depth) {
    $out = '';
    foreach ($n->childNodes as $c) {
        if ($c->nodeType === XML_TEXT_NODE) { $t = trim(preg_replace('/\s+/', ' ', $c->textContent)); if ($t !== '') { $out .= $t . "\n\n"; } continue; }
        if ($c->nodeType !== XML_ELEMENT_NODE) { continue; }
        $t = strtolower($c->nodeName);
        if (preg_match('/^h([1-6])$/', $t, $m)) { $out .= str_repeat('#', (int) $m[1]) . ' ' . trim(wugweb_md_inline($c)) . "\n\n"; continue; }
        switch ($t) {
            case 'p': $x = trim(wugweb_md_inline($c)); if ($x !== '') { $out .= $x . "\n\n"; } break;
            case 'ul': case 'ol': $out .= wugweb_md_list($c, $depth) . "\n"; break;
            case 'blockquote': $q = trim(wugweb_md_blocks($c, $depth)); $out .= preg_replace('/^/m', '> ', $q) . "\n\n"; break;
            case 'pre': $out .= "```\n" . rtrim($c->textContent) . "\n```\n\n"; break;
            case 'hr': $out .= "---\n\n"; break;
            case 'table': $out .= wugweb_md_table($c) . "\n\n"; break;
            case 'figure': $img = $c->getElementsByTagName('img')->item(0); $cap = $c->getElementsByTagName('figcaption')->item(0);
                if ($img) { $out .= '![' . $img->getAttribute('alt') . '](' . $img->getAttribute('src') . ')' . ($cap ? "\n*" . trim($cap->textContent) . '*' : '') . "\n\n"; } else { $out .= wugweb_md_blocks($c, $depth); } break;
            case 'img': $out .= '![' . $c->getAttribute('alt') . '](' . $c->getAttribute('src') . ")\n\n"; break;
            case 'details': $sum = $c->getElementsByTagName('summary')->item(0);
                if ($sum) { $out .= '**' . trim($sum->textContent) . "**\n\n"; $c->removeChild($sum); }
                $out .= wugweb_md_blocks($c, $depth); break;
            case 'script': case 'style': case 'nav': case 'form': case 'button': break;
            default: $out .= wugweb_md_blocks($c, $depth);
        }
    }
    return $out;
}

function wugweb_md_list(DOMNode $list, $depth) {
    $ordered = strtolower($list->nodeName) === 'ol';
    $i = 1; $out = '';
    foreach ($list->childNodes as $li) {
        if ($li->nodeType !== XML_ELEMENT_NODE || strtolower($li->nodeName) !== 'li') { continue; }
        $text = ''; $nested = '';
        foreach ($li->childNodes as $c) {
            $t = $c->nodeType === XML_ELEMENT_NODE ? strtolower($c->nodeName) : '';
            if ($t === 'ul' || $t === 'ol') { $nested .= wugweb_md_list($c, $depth + 1); continue; }
            $tmp = new DOMDocument(); $wrap = $tmp->createElement('span'); $wrap->appendChild($tmp->importNode($c, true)); $tmp->appendChild($wrap);
            $text .= wugweb_md_inline($wrap);
        }
        $out .= str_repeat('  ', $depth) . ($ordered ? ($i++ . '. ') : '- ') . trim($text) . "\n" . $nested;
    }
    return $out;
}

function wugweb_md_table(DOMNode $table) {
    $rows = array();
    foreach ($table->getElementsByTagName('tr') as $tr) {
        $cells = array();
        foreach ($tr->childNodes as $cell) {
            if ($cell->nodeType === XML_ELEMENT_NODE && in_array(strtolower($cell->nodeName), array('td', 'th'), true)) { $cells[] = str_replace('|', '\\|', trim(preg_replace('/\s+/', ' ', wugweb_md_inline($cell)))); }
        }
        if ($cells) { $rows[] = $cells; }
    }
    if (!$rows) { return ''; }
    $cols = max(array_map('count', $rows));
    $line = function ($r) use ($cols) { $r = array_pad($r, $cols, ''); return '| ' . implode(' | ', $r) . ' |'; };
    $out = $line($rows[0]) . "\n| " . implode(' | ', array_fill(0, $cols, '---')) . " |\n";
    foreach (array_slice($rows, 1) as $r) { $out .= $line($r) . "\n"; }
    return rtrim($out);
}
