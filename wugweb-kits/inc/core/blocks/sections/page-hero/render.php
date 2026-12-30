<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
/** Page Hero: heroes of wugweb_site/src/pages/*.astro, one variant per source hero. */
$a = $attributes; $v = sanitize_key((string) ($a['variant'] ?? 'standard'));
$pid = wugweb_block_post_id($block ?? null, $a, array());
// Archive, search and blog-list pages: the title is the term, archive or search (no "Category:" prefix), the lede the term description.
if (empty($a['title']) && !is_singular() && (is_archive() || is_search() || is_home())) {
  $pid = 0;
  if (is_search()) { $a['title'] = sprintf(__('Search results for “%s”', 'wugweb-kits'), get_search_query()); }
  elseif (is_category() || is_tag() || is_tax()) { $a['title'] = single_term_title('', false); if (empty($a['lede'])) { $a['lede'] = trim(wp_strip_all_tags(term_description())); } }
  elseif (is_post_type_archive()) { $a['title'] = post_type_archive_title('', false); }
  elseif (is_author()) { $a['title'] = get_the_author_meta('display_name', (int) get_queried_object_id()); }
  else { $a['title'] = wp_strip_all_tags(get_the_archive_title()); }
}
$title = (string) ($a['title'] ?? ''); $lede = (string) ($a['lede'] ?? ''); $sub = (string) ($a['sub'] ?? ''); $eyebrow = (string) ($a['eyebrow'] ?? '');
$tags = array_filter(array_map('trim', explode(',', (string) ($a['tags'] ?? ''))));
if ($title === '' && $pid) { $title = get_the_title($pid); }
if ($lede === '' && $pid && in_array($v, array('article', 'case'), true)) { $lede = has_excerpt($pid) ? wp_strip_all_tags(get_the_excerpt($pid)) : ''; }
if (!$tags && $pid && $v === 'article') { $t = get_the_tags($pid); if ($t) $tags = wp_list_pluck($t, 'name'); }
if (!$tags && $pid && $v === 'case') { $tags = array_merge(wugweb_term_names($pid, 'industry'), wugweb_term_names($pid, 'sector')); }
if ($eyebrow === '' && $pid && $v === 'case') { $eyebrow = wugweb_cs_client($pid); }
$btn = function ($l, $u, $cls) { return $l !== '' ? '<a href="' . esc_url($u) . '" class="btn ' . $cls . '">' . esc_html($l) . '</a>' : ''; };
$b1 = $btn((string) ($a['primaryLabel'] ?? ''), (string) ($a['primaryUrl'] ?? '#'), 'btn-solid');
$b2 = $btn((string) ($a['secondaryLabel'] ?? ''), (string) ($a['secondaryUrl'] ?? '#'), 'btn-ghost');
$media = (string) ($a['mediaUrl'] ?? ''); $poster = (string) ($a['posterUrl'] ?? '');
if ($v === 'about') { if ($media === '') { $hp = $pid ? (string) get_post_meta($pid, 'wugweb_page_hero_path', true) : ''; $media = $hp !== '' ? (preg_match('#^https?://#', $hp) ? $hp : wugweb_r2_url($hp)) : wugweb_r2_url('assets/site/about/about__about-message.mp4'); } if ($poster === '') { $poster = wugweb_r2_url('assets/site/about/about-section.jpg'); } }
$is_vid = (bool) preg_match('/\.(mp4|webm)(\?|$)/i', $media);
$h1 = '<h1 class="page-title" data-reveal id="page-hero-title">' . esc_html($title) . '</h1>';
$eb = $eyebrow !== '' ? '<p class="eyebrow">' . esc_html($eyebrow) . '</p>' : '';
echo '<div ' . get_block_wrapper_attributes(array('class' => 'page-hero--' . $v)) . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() output is escaped by core 
switch ($v) {
case 'about':
  // part: all (default), intro (title + lede) or media (the video with its statement), so the About page can place the
  // counters between them as on wugweb.com. The statement fades and rises in with the other entrances (data-appear, wugweb-appear.js).
  $ap = in_array(($a['part'] ?? 'all'), array('intro', 'media'), true) ? $a['part'] : 'all';
  if ($ap !== 'media') { echo '<section class="about-hero" id="about-hero" aria-labelledby="page-hero-title"><div class="wrap about-hero-content">' . $h1 . ($lede !== '' ? '<p class="about-hero-lede" data-reveal>' . esc_html($lede) . '</p>' : '') . '</div>'; } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from esc_html()
  if ($ap === 'intro') { echo '</section>'; break; }
  if ($ap === 'media') { echo '<section class="about-hero about-hero--media" aria-label="' . esc_attr__('About Wugweb', 'wugweb-kits') . '">'; }
  echo '<div class="wrap about-hero-media" data-reveal><div class="about-hero-frame">'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from esc_html()/esc_url() or a sanitized variant key above 
  if ($is_vid) echo '<video aria-hidden="true" autoplay muted loop playsinline src="' . esc_url($media) . '"' . ($poster ? ' poster="' . esc_url($poster) . '"' : '') . '></video>';
  elseif ($media) echo '<img src="' . esc_url($media) . '" alt="" style="display:block;width:100%;aspect-ratio:2/1;object-fit:cover">';
  else echo '<span class="wugweb-ph" style="--ph-ar:2/1" aria-hidden="true"></span>';
  echo '<img class="about-hero-logo" src="' . esc_url('https://cdn.wugweb.com/assets/brand/Logo%20Large.svg') . '" alt="" width="149" height="54" aria-hidden="true">';
  if (!empty($a['statement'])) echo '<p class="about-hero-statement is-lead" data-appear="words">' . esc_html($a['statement']) . '</p>';
  if (!empty($a['statementSub'])) echo '<p class="about-hero-statement is-sub">' . esc_html($a['statementSub']) . '</p>';
  echo '</div></div></section>'; break;
case 'services': case 'work': case 'blog':
  echo '<section class="' . $v . '-hero" id="' . $v . '-hero" aria-labelledby="page-hero-title"><div class="wrap ' . $v . '-hero-content">' . $h1 . ($lede !== '' ? '<p data-reveal>' . esc_html($lede) . '</p>' : '') . ($sub !== '' ? '<p class="services-hero-sub" data-reveal>' . esc_html($sub) . '</p>' : '') . '</div></section>'; break; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from esc_html()/esc_url() or a sanitized variant key above 
case 'faq':
  echo '<section class="wrap faq" id="faq" aria-labelledby="page-hero-title">' . $h1 . ($lede !== '' ? '<p class="faq-lede" data-reveal>' . esc_html($lede) . '</p>' : '') . ($sub !== '' ? '<p class="faq-updated" data-reveal>' . esc_html($sub) . '</p>' : '') . '</section>'; break; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from esc_html()/esc_url() or a sanitized variant key above 
case 'contact':
  echo '<div class="contact-v2-container wrap"><header class="contact-v2-hero">' . (!empty($a['badge']) ? '<div class="hero-badge"><span class="pulse-dot"></span><span>' . esc_html($a['badge']) . '</span></div>' : '') . $h1 . ($lede !== '' ? '<p class="hero-statement">' . esc_html($lede) . '</p>' : '') . ($sub !== '' ? '<p class="hero-subtext">' . esc_html($sub) . '</p>' : '') . '<div class="hero-quick-actions">'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from esc_html()/esc_url() or a sanitized variant key above 
  foreach ((array) ($a['chips'] ?? array()) as $c) { if (empty($c['label'])) continue; $ext = !empty($c['href']) && strpos($c['href'], 'http') === 0; $ci = in_array($c['icon'] ?? '', array('mail', 'phone', 'message-circle', 'clock'), true) ? '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . wugweb_icon_use($c['icon']) . '</svg>' : ''; echo !empty($c['href']) ? '<a href="' . esc_url($c['href']) . '" class="quick-chip"' . ($ext ? ' target="_blank" rel="noopener noreferrer"' : '') . '>' . $ci . esc_html($c['label']) . '</a>' : '<span class="quick-sla">' . $ci . esc_html($c['label']) . '</span>'; } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- icon markup is fixed, names from an allowlist
  echo '</div></header>';
  /* Contact card beside the heading (owner, 8 Dec 2026: as wugweb.com/contact-us): email, phones, address. */
  $cc = array_filter((array) ($a['card'] ?? array()), function ($c) { return !empty($c['value']); });
  if ($cc) {
    echo '<address class="contact-card">';
    foreach ($cc as $c) {
      $ic = in_array($c['icon'] ?? '', array('mail', 'phone', 'map-pin'), true) ? $c['icon'] : 'mail';
      $lines = array_filter(array_map('trim', explode("\n", (string) $c['value'])));
      echo '<div class="contact-card-item"><p class="contact-card-label"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . wugweb_icon_use($ic) . '</svg>' . esc_html($c['label'] ?? '') . '</p><p class="contact-card-value">'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
      $out = array();
      foreach ($lines as $l) {
        $href = 'mail' === $ic ? 'mailto:' . $l : ('phone' === $ic ? 'tel:' . preg_replace('/[^0-9+]/', '', $l) : '');
        $out[] = $href ? '<a href="' . esc_url($href) . '">' . esc_html($l) . '</a>' : esc_html($l);
      }
      echo implode('<br>', $out) . '</p></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    }
    echo '</address>';
  }
  echo '</div>'; break;
case 'notfound':
  /* 404 (owner, 6 Dec 2026: the UAT 404 is the 404; design and functions enhanced). Game: view.js. */
  $nf_path = is_404() && isset($_SERVER['REQUEST_URI']) ? wp_parse_url(esc_url_raw(wp_unslash($_SERVER['REQUEST_URI'])), PHP_URL_PATH) : '';
  $nf_game = '';
  if (!empty($a['showGame'])) {
    $nf_cells = '';
    for ($i = 0; $i < 9; $i++) { $nf_cells .= '<button type="button" class="cell" data-cell="' . $i . '" aria-label="' . esc_attr(sprintf('Row %d, column %d, empty', intdiv($i, 3) + 1, $i % 3 + 1)) . '"></button>'; }
    $nf_game = '<div class="nf-game" data-nf-game><p class="nf-status" role="status" aria-live="polite" data-nf-status>Your move. You are X.</p><div class="game" id="game" role="group" aria-label="Noughts and crosses, you are X">' . $nf_cells . '</div><div class="nf-score" aria-label="Score"><span>You <b data-nf-score="x">0</b></span><span>Wugweb <b data-nf-score="o">0</b></span><span>Draws <b data-nf-score="d">0</b></span></div><button type="button" class="btn btn-ghost nf-again" data-nf-again>New game</button></div>';
  }
  $nf_links = array('Services' => '/services/', 'Work' => '/work/', 'Blog' => '/blog/', 'Contact' => '/contact-us/');
  $nf_nav = '<nav class="nf-links" aria-label="Popular pages">';
  foreach ($nf_links as $nf_l => $nf_u) { $nf_nav .= '<a href="' . esc_url(home_url($nf_u)) . '">' . esc_html($nf_l) . '</a>'; }
  $nf_nav .= '</nav>';
  $nf_search = '<form role="search" method="get" class="nf-search" action="' . esc_url(home_url('/')) . '"><label class="screen-reader-text" for="nf-s">Search the site</label><input id="nf-s" type="search" name="s" placeholder="Search the site" autocomplete="off"><button type="submit" class="btn btn-ghost">Search</button></form>';
  echo '<section class="wrap not-found" id="not-found" aria-labelledby="page-hero-title"><p class="nf-code" aria-hidden="true">404</p><h1 id="page-hero-title">' . esc_html($title) . '</h1>' . ($lede !== '' ? '<p class="nf-lede">' . esc_html($lede) . '</p>' : '') . ($nf_path ? '<p class="nf-path">Nothing lives at <code>' . esc_html($nf_path) . '</code>.</p>' : '') . $nf_game . '<div class="nf-actions">' . $b1 . $nf_search . '</div>' . $nf_nav . '</section>'; break; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from esc_html()/esc_url()/esc_attr() above
  echo '<section class="wrap not-found" id="not-found" aria-labelledby="page-hero-title"><h1 id="page-hero-title">' . esc_html($title) . '</h1>' . ($lede !== '' ? '<p>' . esc_html($lede) . '</p>' : '') . (!empty($a['showGame']) ? '<div class="game" id="game"><span class="cell" data-cell></span><span class="cell" data-cell></span><span class="cell" data-cell></span><span class="cell" data-cell></span><span class="cell" data-cell></span><span class="cell" data-cell></span><span class="cell" data-cell></span><span class="cell" data-cell></span><span class="cell" data-cell></span></div>' : '') . $b1 . '</section>'; break; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from esc_html()/esc_url() or a sanitized variant key above 
case 'thanks':
  echo '<section class="wrap thank-you" id="thank-you" aria-labelledby="page-hero-title"><h1 id="page-hero-title">' . esc_html($title) . '</h1>' . ($lede !== '' ? '<p>' . esc_html($lede) . '</p>' : '') . '<div class="thank-you-actions">' . $b1 . $b2 . '</div></section>'; break; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from esc_html()/esc_url() or a sanitized variant key above 
case 'split':
  echo '<section class="hero-section is-split wrap" id="hero-section" aria-labelledby="page-hero-title"><div class="hero-content">' . $eb . $h1 . ($lede !== '' ? '<p class="hero-lead" data-reveal>' . esc_html($lede) . '</p>' : '') . ($sub !== '' ? '<p class="hero-body" data-reveal>' . esc_html($sub) . '</p>' : ''); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from esc_html()/esc_url() or a sanitized variant key above 
  if (!empty($a['priceValue'])) echo '<div class="hero-price-box" data-reveal><div class="price-row"><span class="price-val">' . esc_html($a['priceValue']) . '</span><span class="price-period">' . esc_html($a['pricePeriod'] ?? '') . '</span></div><p class="price-support">' . esc_html($a['priceNote'] ?? '') . '</p></div>';
  echo '<div class="hero-actions" data-reveal>' . $b1 . $b2 . '</div></div><div class="hero-visual-slot" data-reveal><div class="visual-container ratio-16-9">'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from esc_html()/esc_url() or a sanitized variant key above 
  if ($is_vid) echo '<video aria-hidden="true" autoplay muted loop playsinline src="' . esc_url($media) . '"></video>'; elseif ($media) echo '<img src="' . esc_url($media) . '" alt="" loading="lazy">'; else echo '<span class="wugweb-ph" style="--ph-ar:16/9" aria-hidden="true"></span>';
  echo '</div></div></section>'; break;
case 'narrow':
  echo '<section class="hero-section is-narrow wrap" id="hero-section" aria-labelledby="page-hero-title">' . $h1 . ($lede !== '' ? '<p class="hero-lead" data-reveal>' . esc_html($lede) . '</p>' : '') . '</section>'; break; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from esc_html()/esc_url() or a sanitized variant key above 
case 'service':
  echo '<section class="detail-hero" id="detail-hero" aria-labelledby="page-hero-title"><div class="hero-glow" data-reveal></div><div class="wrap detail-hero-content">' . $eb . $h1 . ($sub !== '' ? '<p class="hero-sub" data-reveal>' . esc_html($sub) . '</p>' : '') . ($lede !== '' ? '<p class="hero-text" data-reveal>' . esc_html($lede) . '</p>' : ''); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from esc_html()/esc_url() or a sanitized variant key above 
  if ($tags) { echo '<ul class="service-tags" data-reveal>'; foreach ($tags as $t) echo '<li>' . esc_html($t) . '</li>'; echo '</ul>'; }
  echo ($b1 ? str_replace('class="btn', 'data-reveal class="btn', $b1) : '') . '</div></section>'; break; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from esc_html()/esc_url() or a sanitized variant key above 
case 'article':
  echo '<header class="post-hero" id="article-hero"><h1 id="page-hero-title" data-reveal>' . esc_html($title) . '</h1>' . ($lede !== '' ? '<p class="article-intro" data-reveal>' . esc_html($lede) . '</p>' : '');
  if ($tags) { echo '<ul class="article-tags" aria-label="Tags" data-reveal>'; foreach ($tags as $t) echo '<li class="u-tag">' . esc_html($t) . '</li>'; echo '</ul>'; }
  echo '</header>'; break;
case 'case':
  echo '<section class="work-detail-hero" id="work-detail-hero" aria-labelledby="page-hero-title"><div class="wrap">' . $eb . '<h1 id="page-hero-title">' . esc_html($title) . '</h1>' . ($lede !== '' ? '<p class="work-subtitle">' . esc_html($lede) . '</p>' : ''); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from esc_html()/esc_url() or a sanitized variant key above 
  if ($tags) { echo '<div class="work-tags">'; foreach ($tags as $t) echo '<span class="u-tag">' . esc_html($t) . '</span>'; echo '</div>'; }
  echo '</div></section>'; break;
default:
  echo '<section class="wrap" aria-labelledby="page-hero-title">' . $eb . $h1 . ($lede !== '' ? '<p data-reveal>' . esc_html($lede) . '</p>' : '') . '</section>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from esc_html()/esc_url() or a sanitized variant key above 
}
echo '</div>';
