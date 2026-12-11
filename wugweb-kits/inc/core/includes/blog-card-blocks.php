<?php
/**
 * Blog card from core blocks: Group block styles (Styles panel) + their CSS (front end and editor).
 */
add_action('init', function () {
    $styles = array(
        'row'             => 'Blog card: Row',
        'featured'        => 'Blog card: Featured',
        'landscape'       => 'Blog card: Landscape left',
        'landscape-right' => 'Blog card: Landscape right',
    );
    foreach ($styles as $name => $label) {
        register_block_style('core/group', array('name' => $name, 'label' => $label));
        // Registered in PHP too, so theme.json styles.blocks.wugweb/blog-card.variations are printed (Styles > Blocks > Card · Blog post).
        register_block_style('wugweb/blog-card', array('name' => $name, 'label' => substr($label, strlen('Blog card: '))));
    }
    wp_enqueue_block_style('core/group', array(
        'handle' => 'wugweb-blog-card-blocks',
        'src'    => get_theme_file_uri('assets/css/blog-card-blocks.css'),
        'path'   => get_theme_file_path('assets/css/blog-card-blocks.css'),
        'deps'   => array('wugweb-card-states'),
        'ver'    => wp_get_theme()->get('Version'),
    ));
});

/**
 * The blog card's block markup, one source for every place a blog card appears
 * (patterns, the Blog Card block, /blog/ slots). $style: standard|row|featured|landscape|landscape-right.
 */
function wugweb_bc_markup($style = 'standard', $extra_class = '', $id = '') {
    $style = in_array($style, array('standard', 'row', 'featured', 'landscape', 'landscape-right'), true) ? $style : 'standard';
    $cls   = trim('wugweb-bc' . ('standard' === $style ? '' : ' is-style-' . $style) . ' ' . $extra_class);
    $attrs = array('className' => $cls);
    if ($id) { $attrs['anchor'] = $id; }
    $level = 'featured' === $style ? 2 : 3;
    return '<!-- wp:group ' . wp_json_encode($attrs) . ' -->' . "\n"
        . '<div' . ($id ? ' id="' . esc_attr($id) . '"' : '') . ' class="wp-block-group ' . esc_attr($cls) . '">'
        . '<!-- wp:group {"className":"bc-media"} -->' . "\n" . '<div class="wp-block-group bc-media"><!-- wp:post-featured-image /-->' . "\n"
        . '<!-- wp:post-terms {"term":"category","className":"bc-chip"} /--></div>' . "\n" . '<!-- /wp:group -->' . "\n"
        . '<!-- wp:group {"className":"bc-body"} -->' . "\n" . '<div class="wp-block-group bc-body">'
        . '<!-- wp:group {"className":"bc-meta","layout":{"type":"flex","flexWrap":"wrap"}} -->' . "\n" . '<div class="wp-block-group bc-meta"><!-- wp:post-date {"className":"bc-date"} /-->' . "\n"
        . '<!-- wp:post-time-to-read {"displayAsRange":false,"className":"bc-read"} /--></div>' . "\n" . '<!-- /wp:group -->' . "\n"
        . '<!-- wp:post-title {"level":' . $level . ',"isLink":true,"className":"bc-title"} /-->' . "\n"
        . '</div>' . "\n" . '<!-- /wp:group --></div>' . "\n" . '<!-- /wp:group -->';
}

/**
 * The card block from the synced pattern "Blog card · <style>" (Site Editor > Patterns, slug blog-card-<style>),
 * so edits made there show wherever the card is printed from PHP. Null when the pattern is missing.
 */
function wugweb_bc_pattern_block($style) {
    static $cache = array();
    if (array_key_exists($style, $cache)) { return $cache[$style]; }
    $cache[$style] = null;
    $p = get_posts(array('post_type' => 'wp_block', 'name' => 'blog-card-' . $style, 'post_status' => 'publish', 'numberposts' => 1));
    if (!$p) { return null; }
    $find = function ($blocks) use (&$find) {
        foreach ($blocks as $b) {
            if ('core/group' === $b['blockName'] && false !== strpos($b['attrs']['className'] ?? '', 'wugweb-bc')) { return $b; }
            if (!empty($b['innerBlocks']) && ($f = $find($b['innerBlocks']))) { return $f; }
        }
        return null;
    };
    $cache[$style] = $find(parse_blocks($p[0]->post_content));
    return $cache[$style];
}

/** Render the blog card for one post (used where a card is printed from PHP, e.g. /blog/ slots). */
function wugweb_bc_render($post_id, $style = 'standard', $extra_class = '', $id = '') {
    global $post;
    $prev = $post;
    $post = get_post((int) $post_id); // Post Title and Post Date read the global post, as inside a Query Loop
    setup_postdata($post);
    $ctx    = array('postId' => (int) $post_id, 'postType' => 'post');
    $synced = wugweb_bc_pattern_block($style);
    $out    = '';
    if ($synced) {
        $out = (new WP_Block($synced, $ctx))->render();
        $tags = new WP_HTML_Tag_Processor($out);
        if ($tags->next_tag()) {
            foreach (array_filter(explode(' ', $extra_class)) as $c) { $tags->add_class($c); }
            if ($id) { $tags->set_attribute('id', $id); }
            $out = $tags->get_updated_html();
        }
    } else {
        foreach (parse_blocks(wugweb_bc_markup($style, $extra_class, $id)) as $b) {
            if (empty($b['blockName'])) { continue; }
            $out .= (new WP_Block($b, $ctx))->render();
        }
    }
    $post = $prev;
    if ($prev instanceof WP_Post) { setup_postdata($prev); }
    return $out;
}

/** Time to Read reads "5 min read" (as on the reference site), not "5 minutes". */
add_filter('render_block_core/post-time-to-read', function ($html) {
    return preg_replace('/>\s*(\d+)\s+minutes?\s*</i', '>$1 Min Read<', $html);
});

/** Map a block style class (is-style-row, is-style-featured ...) to a blog card style. */
function wugweb_bc_style_from_class($class) {
    return preg_match('/is-style-(row|featured|landscape-right|landscape)\b/', (string) $class, $m) ? $m[1] : 'standard';
}

/* Card meta (owner, 11 Dec 2026): the date on every blog card reads dd, mmm, yy (03, Oct, 25),
   in title case like the read time, so the row stays on one line at every width.
   Set here so cards saved in the database get it too. */
add_filter('render_block_data', function ($block) {
    if (($block['blockName'] ?? '') === 'core/post-date' && preg_match('/(^|\s)bc-date(\s|$)/', $block['attrs']['className'] ?? '')) {
        $block['attrs']['format'] = 'd, M, y';
    }
    return $block;
});

/* Blog cards show no excerpt (owner, 11 Dec 2026). Also drops it from cards saved in the database and the post loop. */
add_filter('render_block_core/post-excerpt', function ($html, $block) {
    return preg_match('/(^|\s)bc-excerpt(\s|$)/', $block['attrs']['className'] ?? '') ? '' : $html;
}, 10, 2);
