<?php
/** About Section — #culture and #reviews bands from about.astro. */
defined('ABSPATH') || exit;
$section = in_array(($attributes['section'] ?? 'culture'), array('reviews', 'stats', 'values'), true) ? $attributes['section'] : 'culture';
if ($section === 'stats') :
  $cases = (int) wp_count_posts('case_study')->publish; $inds = (int) wp_count_terms(array('taxonomy' => 'industry', 'hide_empty' => false)); $clients = wugweb_client_count(); $years = max(1, (int) gmdate('Y') - 2020);
  $stats = array(array($years . '+', 'Years of experience', 'Expertise that drives meaningful results.'), array(($cases ?: '—') . ($cases ? '+' : ''), 'Projects delivered', 'Creative solutions built with purpose.'), array(($inds ?: '—') . ($inds ? '+' : ''), 'Industries served', 'Sector fluency built case by case.'), array(($clients ?: '—') . ($clients ? '+' : ''), 'Brands transformed', 'From strategy to standout visuals.')); ?>
<section <?php echo get_block_wrapper_attributes(array('class' => 'wrap stats', 'id' => 'stats', 'data-scroll' => 'rise', 'aria-label' => 'Stats')); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() output is escaped by core ?>>
  <ul data-counters><?php foreach ($stats as $i => $s) : // each card is the Card · Stat block; the third is the inverse card, as on wugweb.com About
    echo '<li>' . render_block(array('blockName' => 'wugweb/stat-card', 'attrs' => array('eyebrow' => $s[0], 'title' => $s[1], 'text' => $s[2], 'index' => sprintf('%02d', $i + 1), 'className' => $i === 2 ? 'is-style-inverse' : 'is-style-dark'), 'innerBlocks' => array(), 'innerHTML' => '', 'innerContent' => array())) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block output
  endforeach; ?></ul>
</section>
<?php elseif ($section === 'values') :
  $values = array(array('01', 'Bold', 'We balance distinctive expression with measurable results.'), array('02', 'Adaptive', 'We build flexible solutions without sacrificing creative vision.'), array('03', 'Distinct', 'We reject sameness, crafting experiences with unique identities.'), array('04', 'Start Smart, Start Small', 'We start focused, prove value early, and scale what works.')); ?>
<section <?php echo get_block_wrapper_attributes(array('class' => 'wrap values', 'id' => 'values', 'data-scroll' => 'rise', 'aria-labelledby' => 'values-title')); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() output is escaped by core ?>>
  <h2 class="sr-only" id="values-title">Our values</h2>
  <p class="values-lede" data-reveal>Creating projects at the nexus of design and technology, bringing the future into the present. We develop comprehensive strategies, looking from a hybrid and more coherent perspective. Then we give it a life of its own by equipping it with cutting-edge systems that allow it to adapt to and live in the wild, ever-evolving environment.</p>
  <ol class="values-list"><?php foreach ($values as $v) : ?><li data-reveal><div class="value-card"><span class="value-n"><?php echo esc_html($v[0]); ?></span><h3><?php echo esc_html($v[1]); ?></h3><p><?php echo esc_html($v[2]); ?></p></div></li><?php endforeach; ?></ol>
</section>
<?php elseif ($section === 'reviews') :
  // wugweb.com About band "Engage visitors and convert them into loyal customers." (owner, 8 Dec 2026). wugweb.com shows
  // template ratings there ("4.98/5 from 500+ reviews"); real data only, so each column names a platform Wugweb is listed
  // on and links to its profile, where the current rating lives (same list as the Reviews page).
  $platforms = array(array('Clutch', 'https://clutch.co/profile/wugweb'), array('DesignRush', 'https://www.designrush.com/agency/profile/wugweb'), array('GoodFirms', 'https://www.goodfirms.co/company/wugweb')); ?>
<section <?php echo get_block_wrapper_attributes(array('class' => 'wrap reviews', 'id' => 'reviews', 'data-scroll' => 'rise', 'aria-labelledby' => 'reviews-title')); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() output is escaped by core ?>>
  <div class="reviews-band">
    <h2 id="reviews-title" data-reveal>Engage visitors and convert them into loyal customers.</h2>
    <ul class="reviews-platforms">
      <?php foreach ($platforms as $pl) : ?><li data-reveal><a href="<?php echo esc_url($pl[1]); ?>" target="_blank" rel="noopener noreferrer"><span class="reviews-platform"><?php echo esc_html($pl[0]); ?></span><span class="reviews-platform-cta">Read our reviews<span class="sr-only"> on <?php echo esc_html($pl[0]); ?> (opens in a new tab)</span></span></a></li><?php endforeach; ?>
    </ul>
  </div>
  <?php if (wugweb_page_path_is_live('/reviews/')) : // Reviews unpublished (owner, 11 Dec 2026). ?>
  <p class="reviews-more" data-reveal><a href="<?php echo esc_url(home_url('/reviews/')); ?>">All reviews and recognition</a></p>
  <?php endif; ?>
</section>
<?php else :
$culture = array('We create trust', 'We listen closely', 'We define your value', 'We pivot', 'We hustle', 'We form connections', 'We get cosy', 'We get our hands dirty'); ?>
<?php // Culture (owner, 8 Dec 2026: as on wugweb.com, kept simple): title, the line and the eight values; no picture. ?>
<section <?php echo get_block_wrapper_attributes(array('class' => 'wrap culture', 'id' => 'culture', 'data-scroll' => 'rise', 'aria-labelledby' => 'culture-title')); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() output is escaped by core ?>>
  <div class="culture-head">
    <div>
      <h2 data-reveal id="culture-title">Culture reigns supreme</h2>
      <p data-reveal>Establishing a robust foundational culture within our organisation is vital to Wugweb's long-term vision, growth, and success. We are driven by four core values: intimacy, transparency, urgency, and pivoting.</p>
    </div>
  </div>
  <ul class="culture-grid"><?php foreach ($culture as $c) : ?><li data-reveal><?php echo esc_html($c); ?></li><?php endforeach; ?></ul>
</section>
<?php endif;
