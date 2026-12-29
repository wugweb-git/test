<?php
/** About Section — #culture and #reviews bands from about.astro. */
defined('ABSPATH') || exit;
$section = in_array(($attributes['section'] ?? 'culture'), array('reviews', 'stats', 'values'), true) ? $attributes['section'] : 'culture';
if ($section === 'stats') :
  $cases = (int) wp_count_posts('case_study')->publish; $inds = (int) wp_count_terms(array('taxonomy' => 'industry', 'hide_empty' => false)); $clients = wugweb_client_count(); $years = max(1, (int) gmdate('Y') - 2020);
  // Numbers are counted live; the labels and lines under them are the block's settings (statsItems, owner 18 Dec 2026).
  $nums = array($years . '+', ($cases ?: '—') . ($cases ? '+' : ''), ($inds ?: '—') . ($inds ? '+' : ''), ($clients ?: '—') . ($clients ? '+' : ''));
  $stats = array(); foreach (array_values((array) ($attributes['statsItems'] ?? array())) as $i => $it) { if (!isset($nums[$i])) { break; } $stats[] = array($nums[$i], (string) ($it['label'] ?? ''), (string) ($it['text'] ?? '')); } ?>
<?php $stats_tag = !empty($attributes['unsectioned']) ? 'div' : 'section'; ?>
<<?php echo $stats_tag; ?> <?php echo get_block_wrapper_attributes(array('class' => 'wrap stats', 'id' => 'stats', 'data-scroll' => 'rise', 'aria-label' => 'Stats')); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() output is escaped by core ?>
  <ul data-counters><?php foreach ($stats as $i => $s) : // each card is the Card · Stat block; the third is the inverse card, as on wugweb.com About
    echo '<li>' . render_block(array('blockName' => 'wugweb/stat-card', 'attrs' => array('eyebrow' => $s[0], 'title' => $s[1], 'text' => $s[2], 'index' => sprintf('%02d', $i + 1), 'className' => $i === 2 ? 'is-style-inverse' : 'is-style-dark'), 'innerBlocks' => array(), 'innerHTML' => '', 'innerContent' => array())) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block output
  endforeach; ?></ul>
</<?php echo $stats_tag; ?>>
<?php elseif ($section === 'values') :
  $values = array(); foreach ((array) ($attributes['valuesItems'] ?? array()) as $it) { $values[] = array((string) ($it['number'] ?? ''), (string) ($it['title'] ?? ''), (string) ($it['text'] ?? '')); } // block settings (owner, 18 Dec 2026) ?>
<section <?php echo get_block_wrapper_attributes(array('class' => 'wrap values', 'id' => 'values', 'data-scroll' => 'rise', 'aria-labelledby' => 'values-title')); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() output is escaped by core ?>>
  <h2 class="sr-only" id="values-title"><?php echo esc_html($attributes['valuesTitle'] ?? ''); ?></h2>
  <p class="values-lede" data-reveal><?php echo esc_html($attributes['valuesLede'] ?? ''); ?></p>
  <ol class="values-list"><?php foreach ($values as $v) : ?><li data-reveal><div class="value-card"><span class="value-n"><?php echo esc_html($v[0]); ?></span><h3><?php echo esc_html($v[1]); ?></h3><p><?php echo esc_html($v[2]); ?></p></div></li><?php endforeach; ?></ol>
</section>
<?php elseif ($section === 'reviews') :
  // wugweb.com About band "Engage visitors and convert them into loyal customers." (owner, 8 Dec 2026). wugweb.com shows
  // template ratings there ("4.98/5 from 500+ reviews"); real data only, so each column names a platform Wugweb is listed
  // on and links to its profile, where the current rating lives (same list as the Reviews page).
  $platforms = array(); foreach ((array) ($attributes['reviewsPlatforms'] ?? array()) as $it) { $platforms[] = array((string) ($it['name'] ?? ''), (string) ($it['url'] ?? '')); } // block settings (owner, 18 Dec 2026) ?>
<section <?php echo get_block_wrapper_attributes(array('class' => 'wrap reviews', 'id' => 'reviews', 'data-scroll' => 'rise', 'aria-labelledby' => 'reviews-title')); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() output is escaped by core ?>>
  <div class="reviews-band">
    <h2 id="reviews-title" data-reveal><?php echo esc_html($attributes['reviewsTitle'] ?? ''); ?></h2>
    <ul class="reviews-platforms">
      <?php foreach ($platforms as $pl) : ?><li data-reveal><a href="<?php echo esc_url($pl[1]); ?>" target="_blank" rel="noopener noreferrer"><span class="reviews-platform"><?php echo esc_html($pl[0]); ?></span><span class="reviews-platform-cta"><?php echo esc_html($attributes['reviewsLinkLabel'] ?? ''); ?><span class="sr-only"> on <?php echo esc_html($pl[0]); ?> (opens in a new tab)</span></span></a></li><?php endforeach; ?>
    </ul>
  </div>
  <?php if (wugweb_page_path_is_live('/reviews/')) : // Reviews unpublished (owner, 11 Dec 2026). ?>
  <p class="reviews-more" data-reveal><a href="<?php echo esc_url(home_url('/reviews/')); ?>"><?php echo esc_html($attributes['reviewsMoreLabel'] ?? ''); ?></a></p>
  <?php endif; ?>
</section>
<?php else :
$culture = array_map('strval', (array) ($attributes['cultureItems'] ?? array())); // block settings (owner, 18 Dec 2026) ?>
<?php // Culture (owner, 8 Dec 2026: as on wugweb.com, kept simple): title, the line and the eight values; no picture. ?>
<section <?php echo get_block_wrapper_attributes(array('class' => 'wrap culture', 'id' => 'culture', 'data-scroll' => 'rise', 'aria-labelledby' => 'culture-title')); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() output is escaped by core ?>>
  <div class="culture-head">
    <div>
      <h2 data-reveal id="culture-title"><?php echo esc_html($attributes['cultureTitle'] ?? ''); ?></h2>
      <p data-reveal><?php echo esc_html($attributes['cultureText'] ?? ''); ?></p>
    </div>
  </div>
  <ul class="culture-grid"><?php foreach ($culture as $c) : ?><li data-reveal><?php echo esc_html($c); ?></li><?php endforeach; ?></ul>
</section>
<?php endif;
