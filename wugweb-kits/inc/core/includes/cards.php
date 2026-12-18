<?php
/** Shared renderer for the Wugweb card blocks. */
defined('ABSPATH') || exit;

function wugweb_card_dynamic($type, array $a) {
    $id = get_the_ID();
    if (!$id) return $a;
    $pt = get_post_type($id);
    if ($type === 'blog' && $pt === 'post') {
        $cat = get_the_category($id);
        $a['eyebrow'] = $cat ? $cat[0]->name : '';
        $a['title'] = get_the_title($id);
        $a['text'] = wp_trim_words(get_the_excerpt($id), 24);
        $a['meta'] = max(1, (int) ceil(str_word_count(wp_strip_all_tags((string) get_post_field('post_content', $id))) / 200)) . ' min read';
        $a['url'] = get_permalink($id);
        $a['imageUrl'] = (string) get_the_post_thumbnail_url($id, 'large');
    } elseif ($type === 'portfolio' && $pt === 'case_study') {
        $client = wugweb_cs_client($id);
        $disc = (string) get_post_meta($id, 'wugweb_cs_additional_disciplines', true);
        if ($disc === '') $disc = (string) get_post_meta($id, 'wugweb_cs_primary_discipline', true);
        if ($disc === '' && function_exists('wugweb_term_names')) $disc = implode(', ', wugweb_term_names($id, 'discipline'));
        $a['eyebrow'] = trim($client . ($disc !== '' ? ' — ' . $disc : ''));
        $a['title'] = get_the_title($id);
        $a['text'] = '';
        $a['meta'] = '';
        $a['url'] = get_permalink($id);
        $cover = (string) get_post_meta($id, 'wugweb_cs_cover_image', true);
        $a['imageUrl'] = get_the_post_thumbnail_url($id, 'large') ?: $cover;
    }
    return $a;
}

function wugweb_render_card($type, array $a, $wrapper) {
    $a = wugweb_card_dynamic($type, $a);
    $url = !empty($a['url']) ? $a['url'] : '';
    echo '<article ' . $wrapper . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() output is escaped by core 
    if ($type === 'stat') echo '<p class="wugweb-card__value">' . esc_html($a['eyebrow']) . '</p>';
    if ($type === 'testimonial') echo '<blockquote class="wugweb-card__quote">' . esc_html($a['text']) . '</blockquote>';
    if (empty($a['imageUrl']) && in_array($type, array('blog', 'portfolio'), true) && get_the_ID()) {
        echo '<div class="wugweb-card__media wugweb-card__media--empty" aria-hidden="true"></div>';
    } elseif (!empty($a['imageUrl']) && !in_array($type, array('stat', 'testimonial'), true)) {
        echo '<div class="wugweb-card__media wp-block-image ' . ($type === 'client' ? 'is-style-logo' : 'is-style-fill') . '"><img src="' . esc_url($a['imageUrl']) . '" alt="' . esc_attr($a['imageAlt']) . '" loading="lazy" decoding="async"></div>';
    }
    echo '<div class="wugweb-card__body">';
    if ($type !== 'stat' && !empty($a['eyebrow'])) echo '<p class="wugweb-card__eyebrow">' . esc_html($a['eyebrow']) . '</p>';
    $t = esc_html($a['title']);
    if ($url) $t = '<a href="' . esc_url($url) . '">' . $t . '</a>';
    echo '<h3 class="wugweb-card__title">' . $t . '</h3>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts 
    if ($type !== 'testimonial' && !empty($a['text'])) echo '<p class="wugweb-card__text">' . esc_html($a['text']) . '</p>';
    if (!empty($a['meta'])) echo '<p class="wugweb-card__meta">' . esc_html($a['meta']) . '</p>';
    echo '</div>';
    if ($url) echo '<span class="wugweb-card__arrow" aria-hidden="true"><svg aria-hidden="true" focusable="false" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">' . wugweb_icon_use('arrow-up-right') . '</svg></span>';
    echo '</article>';
}

/** PostCard markup (components/PostCard.astro). $c: slug-less url, title, excerpt, topic, author, minutes, cover, alt, accent, initials. */
function wugweb_post_card_data($id) {
    $f = wugweb_fields_post($id);
    $pillars = array('Strategy', 'Brand', 'Experience', 'Engineering', 'Growth', 'Operations');
    $pillar = in_array($f['category'], $pillars, true) ? $f['category'] : 'Strategy';
    $w = preg_split('/\s+/', trim(preg_replace('/[^\w\s]/', '', $f['title'])), -1, PREG_SPLIT_NO_EMPTY);
    $ini = $w ? strtoupper(substr($w[0], 0, 1) . (isset($w[1]) ? substr($w[1], 0, 1) : '')) : 'Ww';
    return array('url' => $f['url'], 'title' => $f['title'], 'excerpt' => $f['excerpt'], 'topic' => $f['category'] ?: 'Strategy', 'author' => $f['author'], 'minutes' => $f['minutes'],
        'cover' => $f['image'], 'alt' => $f['title'], 'accent' => 'var(--svc-' . strtolower($pillar) . ')', 'initials' => $ini);
}
/** Blog index filtered to one topic (view.js reads ?topic=). */
function wugweb_topic_url($topic) { return add_query_arg('topic', sanitize_title((string) $topic), home_url('/blog/')); }
/** Render a post card through the wugweb/blog-card block, so Styles > Blocks > Blog Card governs every card slot. $c carries the showcase data (date, author, tags) the block would not otherwise have. */
function wugweb_blog_card_block(array $c, $row = false, $style = '') {
    $bc = wugweb_bc_style_from_class($style);
    $extra = ($row && 'standard' === $bc) ? 'bc-row-sm' : ''; // full card from 768px, compact row on phones
    return wugweb_bc_render((int) ($c['pid'] ?? 0), $bc, $extra, !empty($c['_anchor']) ? 'blog-featured' : '');
}

/** Large landscape/featured card markup: image with topic chip, then title, excerpt and date. Used by the Blog Card block styles Featured, Landscape and Landscape (image right). */
function wugweb_featured_card_html(array $c, $anchor = false) {
    $cal = '<svg class="date-icon" viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . wugweb_icon_use('calendar') . '</svg>';
    $date = (string) ($c['date'] ?? '');
    if ($date === '' && !empty($c['pid']) && function_exists('wugweb_post_date_label')) { $date = wugweb_post_date_label((int) $c['pid']); }
    ob_start(); ?>
<div class="featured-card wp-block-group<?php echo $anchor ? ' blog-featured' : ''; ?>"<?php echo $anchor ? ' id="blog-featured"' : ''; ?> style="--card-accent: <?php echo esc_attr($c['accent'] ?? 'var(--svc-strategy)'); ?>">
    <div class="featured-visual wp-block-image is-style-fill"><?php if (!empty($c['topic'])) : ?><a class="pc-chip" href="<?php echo esc_url(wugweb_topic_url($c['topic'])); ?>"><?php echo esc_html($c['topic']); ?></a><?php endif; ?><?php if (!empty($c['cover'])) : ?><img src="<?php echo esc_url($c['cover']); ?>" alt="<?php echo esc_attr($c['alt'] ?? ''); ?>" loading="eager" decoding="async"><?php else : ?><div class="wugweb-ph" style="height:100%;aspect-ratio:auto;border-radius:0" aria-hidden="true"></div><?php endif; ?></div>
    <div class="featured-content">
      <h2><a class="pc-link" href="<?php echo esc_url($c['url']); ?>"><?php echo esc_html($c['title']); ?></a></h2>
      <div class="post-meta"><span class="pc-date"><?php echo $cal; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html($date); ?></span></div>
    </div></div>
<?php return ob_get_clean();
}

function wugweb_post_card_html(array $c, $row = false, $wrapper = '') {
    $cls = 'post-card wp-block-group' . ($row ? ' post-card--row' : '');
    ob_start(); ?>
<?php if ($row): ?><a href="<?php echo esc_url($c['url']); ?>" class="<?php echo esc_attr($cls); ?>" style="--card-accent: <?php echo esc_attr($c['accent']); ?>"><?php else: ?><div class="<?php echo esc_attr($cls); ?>" style="--card-accent: <?php echo esc_attr($c['accent']); ?>"><?php endif; ?><div class="pc-thumb-wrap wp-block-image is-style-fill"><?php if (!empty($c['cover'])): ?><img src="<?php echo esc_url($c['cover']); ?>" alt="<?php echo esc_attr($c['alt']); ?>" loading="<?php echo !empty($c['eager']) ? 'eager' : 'lazy'; ?>" decoding="async" class="pc-thumb"><?php else: ?><div class="pc-thumb wugweb-ph" aria-hidden="true"></div><?php endif; ?><?php if (!empty($c['topic'])): if (!$row): ?><a class="pc-chip" href="<?php echo esc_url(wugweb_topic_url($c['topic'])); ?>"><?php echo esc_html($c['topic']); ?></a><?php else: ?><span class="pc-chip" aria-hidden="true"><?php echo esc_html($c['topic']); ?></span><?php endif; endif; ?><span class="pc-dot" aria-hidden="true"></span><span class="pc-arrow" aria-hidden="true"><svg aria-hidden="true" focusable="false" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><?php echo wugweb_icon_use('arrow-up-right'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></svg></span></div><div class="pc-content"><?php if ($row): ?><div class="pc-cat-row"><span class="pc-category"><?php echo esc_html($c['topic']); ?></span><?php if ($row): ?><span class="u-chip pc-launch" aria-hidden="true"><svg aria-hidden="true" focusable="false" stroke-linejoin="round" stroke-linecap="round" stroke-width="2" stroke="currentColor" fill="none" viewBox="0 0 24 24" focusable="false"><?php echo wugweb_icon_use('plus'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></svg></span><?php endif; ?></div><?php endif; ?><h3><?php if ($row): echo esc_html($c['title']); else: ?><a class="pc-link" href="<?php echo esc_url($c['url']); ?>"><?php echo esc_html($c['title']); ?></a><?php endif; ?></h3><?php if (!empty($c['excerpt'])): ?><?php endif; ?><div class="pc-meta"><?php if (!empty($c['date'])): ?><span class="pc-date"><svg class="date-icon" viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><?php echo wugweb_icon_use('calendar'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></svg><?php echo esc_html($c['date']); ?></span><?php endif; ?></div></div><?php echo $row ? '</a>' : '</div>'; ?>
<?php return ob_get_clean();
}

/** Case study card (the Portfolio card): media, then client, title and discipline. One card for /work/, the home work grid and the service pages. $c: url, client, title, category, media. */
function wugweb_work_card_html(array $c, $li_attrs = 'data-reveal') {
    $media = (string) ($c['media'] ?? '');
    $is_video = (bool) preg_match('/\.(mp4|webm)(\?|$)/i', $media);
    $cat = (string) ($c['category'] ?? '');
    ob_start(); ?>
<li <?php echo $li_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts ?>><a href="<?php echo esc_url($c['url']); ?>" class="wp-block-image is-style-fill wp-block-group">
      <?php if ($is_video) : ?><video aria-hidden="true" muted loop playsinline preload="none" data-src="<?php echo esc_url($media); ?>"<?php echo !empty($c['poster']) ? ' poster="' . esc_url($c['poster']) . '"' : ''; ?>></video>
      <?php elseif ($media) : $mk = function_exists('wugweb_r2_key_from_url') ? wugweb_r2_key_from_url($media) : ''; if ($mk === '') { $mk = ltrim(rawurldecode((string) wp_parse_url(strtok($media, '?#'), PHP_URL_PATH)), '/'); } $md = function_exists('wugweb_r2_img_dims') ? wugweb_r2_img_dims() : array(); ?><img src="<?php echo esc_url($media); ?>" alt="<?php echo esc_attr($c['title']); ?>"<?php if (!empty($md[$mk][0]) && !empty($md[$mk][1])) { echo ' width="' . (int) $md[$mk][0] . '" height="' . (int) $md[$mk][1] . '"'; } ?> loading="lazy" decoding="async">
      <?php else : ?><span class="wugweb-ph" style="--ph-ar:16/10;border-radius:0" aria-hidden="true"></span><?php endif; ?>
      <?php echo wugweb_tags_html(array_slice(array_values(array_filter(array_map('trim', explode(',', $cat)), 'strlen')), 0, 2), 'blend', array('taxonomy' => 'discipline', 'class' => 'work-category work-card-tags')); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. Tags sit over the thumbnail (owner, 8 Dec 2026), Tag_Blend style; at most 2 shown, all stay in the data (owner, 9 Dec 2026). ?>
      <div class="work-content"><p class="work-client"><?php echo esc_html($c['client']); ?></p><h3><?php echo esc_html($c['title']); ?></h3></div>
    </a></li>
<?php return ob_get_clean();
}

/** Card data for one case study, the same in every list. */
function wugweb_work_card_data($id, $pillar = '') {
    $f = wugweb_fields_case_study($id);
    // Card plays the thumbnail clip as on UAT; the cover stays in the hero and is the still until the clip loads.
    $tv = (string) get_post_meta($id, 'wugweb_cs_thumb_video', true);
    $tp = (string) get_post_meta($id, 'wugweb_cs_thumb_poster', true);
    return array('client' => $f['client'], 'title' => $f['title'], 'url' => $f['url'], 'media' => $tv !== '' ? $tv : $f['image'], 'poster' => $tv !== '' ? ($tp !== '' ? $tp : $f['image']) : '', 'category' => $f['discipline'], 'pillar' => $pillar);
}

/** Render a case-study card for a list through the wugweb/portfolio-card block (as the <li> of an existing <ul class="work-grid">). */
function wugweb_portfolio_card_block(array $c, $style = '') {
    $c['_item'] = true;
    $GLOBALS['wugweb_card_override'] = $c;
    $html = render_block(array('blockName' => 'wugweb/portfolio-card', 'attrs' => array('className' => $style), 'innerBlocks' => array(), 'innerHTML' => '', 'innerContent' => array()));
    unset($GLOBALS['wugweb_card_override']);
    return $html;
}

