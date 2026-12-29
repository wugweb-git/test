<?php
/** Service Stack: port of the .svc-stack panels in services/index.astro. */
defined('ABSPATH') || exit;

$template = array(
  array('n'=>'01','slug'=>'strategy','title'=>'Strategy','sub'=>'Turn vision into direction. Direction into results.','bg'=>'var(--neutral-8)','fg'=>'var(--fg)','accent'=>'var(--color-accent-primary)','tiers'=>array(array('id'=>'sprint','name'=>'Sprint','body'=>'A focused strategy sprint to sharpen positioning, pressure-test the opportunity and turn complex thinking into a direction your teams and your audiences can actually act on.'),array('id'=>'partnership','name'=>'Partnership','body'=>'An embedded strategy partnership for the bigger bets: transformation programmes, new market entry, and roadmaps that need dedicated thinking over quarters, not weeks.'))),
  array('n'=>'02','slug'=>'brand','title'=>'Brand','sub'=>'Creating brands that stand the test of time.','bg'=>'var(--neutral-7)','fg'=>'var(--fg)','accent'=>'var(--color-accent-primary)','tiers'=>array(array('id'=>'foundations','name'=>'Foundations','body'=>'A complete brand foundation built to hold its own alongside organisations ten times your size, from visual identity to voice, delivered as a system your team can actually run with.'),array('id'=>'partnership','name'=>'Partnership','body'=>'A bespoke brand partnership with dedicated creative resource for the work that needs more room: a full rebrand, a campaign identity, or something nobody has done before.'))),
  array('n'=>'03','slug'=>'experience','title'=>'Experience','sub'=>'Design experiences people choose, enjoy and return to.','bg'=>'var(--neutral-8)','fg'=>'var(--fg)','accent'=>'var(--color-accent-primary)','tiers'=>array(array('id'=>'foundations','name'=>'Foundations','body'=>'A research-led UX and UI build designed to convert, communicate and hold up under scrutiny: journeys, interfaces and a design system that ships with the product.'),array('id'=>'partnership','name'=>'Partnership','body'=>'An ongoing experience partnership for multi-product estates: continuous research, a governed design system, and a design team that stays with the roadmap.'))),
  array('n'=>'04','slug'=>'engineering','title'=>'Engineering','sub'=>'Build digital products designed to perform, scale and evolve.','bg'=>'var(--neutral-7)','fg'=>'var(--fg)','accent'=>'var(--color-accent-primary)','tiers'=>array(array('id'=>'build','name'=>'Build','body'=>'A production-grade web or app build on modern foundations: performant, accessible, secure by default, and handed over with the documentation to keep it that way.'),array('id'=>'partnership','name'=>'Partnership','body'=>'A long-run engineering partnership: a dedicated squad on your roadmap, covering platform work, integrations, cloud and the reliability that comes after launch.'))),
  array('n'=>'05','slug'=>'growth','title'=>'Growth','sub'=>'Turn attention into customers. Customers into advocates.','bg'=>'var(--neutral-8)','fg'=>'var(--fg)','accent'=>'var(--color-accent-primary)','tiers'=>array(array('id'=>'foundations','name'=>'Foundations','body'=>'A martech and analytics foundation that turns scattered tooling into one measurable acquisition engine: tracking, automation and reporting you can trust.'),array('id'=>'partnership','name'=>'Partnership','body'=>'A retained growth partnership running lifecycle automation, AI-assisted campaigns and experimentation against targets we agree upfront and report on monthly.'))),
  array('n'=>'06','slug'=>'operations','title'=>'Operations','sub'=>'Keep your digital products secure, reliable and evolving.','bg'=>'var(--neutral-7)','fg'=>'var(--fg)','accent'=>'var(--color-accent-primary)','tiers'=>array(array('id'=>'essentials','name'=>'Essentials','body'=>'A QA, no-code and automation pass that removes the manual work slowing delivery down: test coverage, workflow automation and the tooling to keep releases boring.'),array('id'=>'partnership','name'=>'Partnership','body'=>'An embedded operations partnership covering continuous QA, release engineering and site reliability so your products ship faster and scale without friction.'))),
);
$panels = (!empty($attributes['panels']) && is_array($attributes['panels'])) ? $attributes['panels'] : $template;

$norm = function ($s) { return preg_replace('/[^a-z0-9]+/', '', strtolower((string) $s)); };
$cs_all = get_posts(array('post_type' => 'case_study', 'numberposts' => 200, 'post_status' => 'publish', 'orderby' => 'date', 'order' => 'DESC'));
$resolve = function ($key) use ($cs_all, $norm) {
  $kn = $norm($key);
  foreach ($cs_all as $p) {
    $slug = $norm($p->post_name);
    $client = $norm(wugweb_cs_client($p->ID));
    if (($slug !== '' && strpos($slug, $kn) !== false) || ($client !== '' && (strpos($client, $kn) !== false || strpos($kn, substr($client, 0, 8)) !== false))) {
      $f = wugweb_fields_case_study($p->ID);
      return array('media' => $f['image'], 'label' => $f['client'] ?: $key, 'url' => $f['url'], 'id' => $p->ID);
    }
  }
  return array('media' => '', 'label' => ucwords(str_replace('-', ' ', $key)), 'url' => home_url('/work/'));
};
// Gallery from data: published case studies mapped to this panel's pillar,
// case studies no earlier panel has shown first, then featured, then newest; only those with an image
// (cover or featured image, else the thumbnail clip's poster). A gallery set on the block by an editor still wins.
$from_attrs = !empty($attributes['panels']) && is_array($attributes['panels']);
$svc_shown = array();
$by_pillar = function ($pillar) use (&$svc_shown) {
  $rank = array();
  // Same rule as every service block: wugweb_core_pillar_case_studies() in includes/service-data.php.
  foreach (wugweb_core_pillar_case_studies($pillar) as $i => $p) {
    $f = wugweb_fields_case_study($p->ID);
    $media = (string) $f['image'] !== '' ? $f['image'] : (string) get_post_meta($p->ID, 'wugweb_cs_thumb_poster', true);
    if ($media === '') { continue; }
    $score = (isset($svc_shown[$p->ID]) ? 2 : 0) + (get_post_meta($p->ID, 'wugweb_cs_featured', true) ? 0 : 1);
    $rank[] = array($score, $i, array('media' => $media, 'label' => $f['client'] ?: get_the_title($p->ID), 'url' => $f['url'], 'id' => $p->ID));
  }
  usort($rank, function ($a, $b) { return $a[0] === $b[0] ? $a[1] - $b[1] : $a[0] - $b[0]; });
  $out = array_slice(array_column($rank, 2), 0, 4);
  foreach ($out as $it) { $svc_shown[$it['id']] = true; }
  return $out;
};
$wrap = get_block_wrapper_attributes(array('class' => 'svc-stack'));
?>
<div <?php echo $wrap; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() output is escaped by core ?>>
<?php foreach ($panels as $s) :
  $slug = sanitize_key($s['slug']); ?>
  <section class="svc-panel" id="<?php echo esc_attr($slug); ?>" style="--svc-bg:<?php echo esc_attr($s['bg']); ?>;--svc-fg:<?php echo esc_attr($s['fg']); ?>;--svc-accent:<?php echo esc_attr($s['accent']); ?>" aria-label="<?php echo esc_attr($s['title']); ?>">
    <div class="wrap svc-inner">
      <div class="svc-copy">
        <span class="svc-num"><?php echo esc_html($s['n']); ?></span>
        <h2 class="svc-title"><?php echo esc_html($s['title']); ?></h2>
        <?php if (!empty($s['sub'])) : ?><p class="svc-sub"><?php echo esc_html($s['sub']); ?></p><?php endif; ?>
        <div class="svc-tabs" role="tablist" aria-label="<?php echo esc_attr($s['title'] . ' engagement options'); ?>">
          <?php foreach ($s['tiers'] as $ti => $t) : $tab_id = $slug . '-tab-' . sanitize_html_class($t['id']); ?>
          <button type="button" role="tab" id="<?php echo esc_attr($tab_id); ?>" class="svc-tab<?php echo $ti === 0 ? ' active' : ''; ?>" data-tier-btn="<?php echo esc_attr($t['id']); ?>" aria-controls="<?php echo esc_attr($slug . '-tier-' . sanitize_html_class($t['id'])); ?>" aria-selected="<?php echo $ti === 0 ? 'true' : 'false'; ?>" tabindex="<?php echo $ti === 0 ? '0' : '-1'; ?>"><?php echo esc_html($t['name']); ?></button>
          <?php endforeach; ?>
        </div>
        <?php foreach ($s['tiers'] as $ti => $t) : ?>
        <div class="svc-tier" id="<?php echo esc_attr($slug . '-tier-' . sanitize_html_class($t['id'])); ?>" role="tabpanel" aria-labelledby="<?php echo esc_attr($slug . '-tab-' . sanitize_html_class($t['id'])); ?>" data-tier-panel="<?php echo esc_attr($t['id']); ?>"<?php echo $ti !== 0 ? ' hidden' : ''; ?>>
          <p class="svc-desc"><?php echo esc_html($t['body']); ?></p>
          <div class="svc-btns">
            <?php if ($ti === 0) : ?><a href="<?php echo esc_url(home_url('/services/' . $slug . '/')); ?>" class="btn svc-btn">Learn more</a><a href="<?php echo esc_url(home_url('/contact-us/')); ?>" class="btn svc-btn">Get in touch</a>
            <?php else : ?><a href="<?php echo esc_url(home_url('/contact-us/')); ?>" class="btn svc-btn">Contact us</a><?php endif; ?>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <div class="svc-gallery">
        <?php $svc_items = ($from_attrs && !empty($s['gallery'])) ? array_map($resolve, (array) $s['gallery']) : $by_pillar($s['slug']);
          $svc_ids = array(); foreach ($svc_items as $item) : if (!empty($item['id'])) { $svc_ids[] = $item['id']; }
          $is_video = (bool) preg_match('/\.(mp4|webm)(\?|$)/i', $item['media']); ?>
        <a class="wp-block-image is-style-fill wp-block-group" href="<?php echo esc_url($item['url']); ?>" aria-label="<?php echo esc_attr($item['label'] . ', case study'); ?>">
          <?php if ($is_video) : ?><video aria-hidden="true" muted loop playsinline preload="none" data-src="<?php echo esc_url($item['media']); ?>"></video>
          <?php elseif ($item['media']) : ?><img src="<?php echo esc_url($item['media']); ?>" alt="" loading="lazy" decoding="async">
          <?php else : ?><span class="wugweb-ph" aria-hidden="true"></span><?php endif; ?>
          <span class="svc-gallery-label"><?php echo esc_html($item['label']); ?></span>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
<?php endforeach; ?>
</div>
