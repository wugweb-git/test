<?php
/**
 * Service Impact Bento — port of BentoBlock.astro (+ the six per-pillar layouts
 * from services/[slug].astro). Data: service-data.json `bentoTitle` + `bento`.
 */
defined('ABSPATH') || exit;
$variant = in_array(($attributes['variant'] ?? 'pillar'), array('why', 'about'), true) ? $attributes['variant'] : 'pillar';
$lede = '';
$media_image = isset($attributes['mediaImage']) ? esc_url($attributes['mediaImage']) : '';
// Natural size of mediaImage, so the browser reserves its box before it loads.
$media_w = absint($attributes['mediaWidth'] ?? 0);
$media_h = absint($attributes['mediaHeight'] ?? 0);
if ($variant === 'about') {
  // about.astro "Why Wugweb?" bento: tall light media tile + CTA, short + inset media, toolkit stack + tall media.
  $heading = 'Why Wugweb?';
  $lede = 'Most digital problems cross more than one discipline. Strategy, brand, experience, engineering, growth and operations sit under one roof, so nothing is handed across a gap between agencies.';
  $tools = array('Figma', 'Notion', 'Slack', 'Webflow', 'Framer', 'Shopify', 'Zapier', 'HubSpot');
  $tiles = array(
    array('col'=>0,'span'=>'tall','title'=>'Direction and a brand that lasts','body'=>'We turn vision into direction, then build the brand that carries it: positioning, identity, messaging and the guidelines your team keeps.','tone'=>'light','image'=>wugweb_r2_url('assets/site/services/service_benefit_6.webp'),'fit'=>'cover'),
    array('col'=>0,'span'=>'strip','kind'=>'cta','href'=>'/contact-us/','linkLabel'=>"Let's talk"),
    array('col'=>1,'span'=>'short','title'=>'Experiences people return to','body'=>'We design experiences people choose, enjoy and return to: grounded in research, clear to use and accessible.'),
    array('col'=>1,'span'=>'mid','title'=>'Products built to scale','body'=>'We build digital products designed to perform, scale and evolve, and hand over systems your team can run.','video'=>wugweb_r2_url('assets/site/about/about-7.mp4'),'fit'=>'inset'),
    array('col'=>2,'span'=>'slim','kind'=>'stack','items'=>array_map(function ($n) { return array('name' => $n); }, $tools)),
    array('col'=>2,'span'=>'tall','title'=>'Growth and care after launch','body'=>'We turn attention into customers, then keep the product secure, reliable and improving long after it ships.','image'=>wugweb_r2_url('assets/site/about/about_5.webp'),'fit'=>'cover'),
  );
} elseif ($variant === 'why') {
  // services/index.astro "Why Wugweb?" bento: media opens the left column, weight falls to the middle.
  $heading = '';
  $r = is_array($attributes['reasons'] ?? null) ? $attributes['reasons'] : array();
  $defaults = array(
    array('t' => 'Six disciplines, one team', 'p' => 'Strategy, brand, experience, engineering, growth and operations sit under one roof, so nothing is handed across a gap between agencies.'),
    array('t' => 'Proven across sectors', 'p' => 'From fintech and logistics to luxury and OTT, with sector knowledge built case by case.'),
    array('t' => 'Systems, not one-offs', 'p' => 'Design systems, platforms and documentation you own and can run without us. The handover is the deliverable, not an afterthought.'),
    array('t' => 'Start smart, start small', 'p' => 'We scope the smallest piece that proves the idea, ship it, and scale what works. No twelve-month reveal.'),
  );
  for ($i = 0; $i < 4; $i++) { if (empty($r[$i]['t'])) { $r[$i] = $defaults[$i]; } }
  $media = array('col'=>0,'span'=>'slim','kind'=>'media','fit'=>'cover');
  if ($media_image) { $media['image'] = $media_image; $media['w'] = $media_w; $media['h'] = $media_h; }
  else { $media['image'] = wugweb_r2_url('assets/site/services/service_benefit_6.webp'); } // as services/index.astro
  $tiles = array(
    $media,
    array('col'=>0,'span'=>'tall','title'=>$r[0]['t'],'body'=>$r[0]['p'] ?? '','tone'=>'light'),
    array('col'=>1,'span'=>'tall','title'=>$r[1]['t'],'body'=>$r[1]['p'] ?? ''),
    array('col'=>1,'span'=>'strip','kind'=>'cta','href'=>'/contact-us/','linkLabel'=>'Start a project'),
    array('col'=>2,'span'=>'mid','title'=>$r[2]['t'],'body'=>$r[2]['p'] ?? ''),
    array('col'=>2,'span'=>'short','title'=>$r[3]['t'],'body'=>$r[3]['p'] ?? ''),
  );
} else {
  $pillar = sanitize_key($attributes['pillar'] ?? 'strategy');
  $d = wugweb_core_service_data($pillar);
  if (!$d) { return; }
  $why = array_slice(is_array($d['bento'] ?? null) ? $d['bento'] : array(), 0, 4);
  if (!$why) { return; }
  $heading = !empty($d['bentoTitle']) ? $d['bentoTitle'] : 'Built to deliver lasting impact.';
  $service_title = !empty($d['h1']) ? $d['h1'] : ucfirst($pillar);
  // [column, weight, role] per slot. One layout per pillar, as in the page.
  $layouts = array(
    array(array(0,'tall','0'),array(0,'strip','cta'),array(1,'short','1'),array(1,'mid','2'),array(2,'slim','media'),array(2,'tall','3')),
    array(array(0,'short','0'),array(0,'mid','1'),array(1,'tall','2'),array(1,'strip','cta'),array(2,'mid','3'),array(2,'slim','media')),
    array(array(0,'slim','media'),array(0,'tall','0'),array(1,'mid','1'),array(1,'short','2'),array(2,'tall','3'),array(2,'strip','cta')),
    array(array(0,'mid','0'),array(0,'short','1'),array(1,'strip','cta'),array(1,'tall','2'),array(2,'tall','3'),array(2,'slim','media')),
    array(array(0,'tall','0'),array(0,'slim','media'),array(1,'strip','cta'),array(1,'mid','1'),array(2,'short','2'),array(2,'tall','3')),
    array(array(0,'short','0'),array(0,'tall','1'),array(1,'mid','2'),array(1,'slim','media'),array(2,'tall','3'),array(2,'strip','cta')),
  );
  $order = array('strategy','brand','experience','engineering','growth','operations');
  $idx = array_search($pillar, $order, true);
  $layout = $layouts[($idx === false ? 0 : $idx) % count($layouts)];
  
  $hero_index = -1;
  foreach ($layout as $i => $slot) { if ($slot[1] === 'tall') { $hero_index = $i; break; } }
  // As services/[slug].astro: capability clips go to the hero, mid and media slots in layout order; the media slot plays its share.
  $clips = array_values(array_filter(array_map(function ($c) { return $c['media'] ?? null; }, is_array($d['caps'] ?? null) ? $d['caps'] : array())));
  $clip_slots = array();
  if ($hero_index >= 0) { $clip_slots[] = $hero_index; }
  foreach ($layout as $i => $slot) { if ($slot[1] === 'mid' && $slot[2] !== 'cta' && $slot[2] !== 'media') { $clip_slots[] = $i; break; } }
  foreach ($layout as $i => $slot) { if ($slot[2] === 'media') { $clip_slots[] = $i; break; } }
  $clip_slots = array_values(array_unique($clip_slots)); sort($clip_slots);
  
  $tiles = array();
  foreach ($layout as $i => $slot) {
    list($col, $span, $role) = $slot;
    if ($role === 'cta') {
      $tiles[] = array('col'=>$col,'span'=>$span,'kind'=>'cta','href'=>'/contact-us/','linkLabel'=>'Talk ' . $service_title);
    } elseif ($role === 'media') {
      $t = array('col'=>$col,'span'=>$span,'kind'=>'media','fit'=>'cover');
      if ($media_image) { $t['image'] = $media_image; $t['w'] = $media_w; $t['h'] = $media_h; }
      else {
        $n = array_search($i, $clip_slots, true);
        $clip = ($n !== false && !empty($clips[$n]['video'])) ? $clips[$n] : null;
        if ($clip) { $t['video'] = $clip['video']; $t['poster'] = $clip['poster'] ?? ''; }
        else { $t['image'] = wugweb_r2_url('assets/site/services/service_benefit_6.webp'); }
      }
      $tiles[] = $t;
    } else {
      $r = $why[(int) $role] ?? null;
      if (!$r || empty($r['t'])) { continue; }
      $t = array('col'=>$col,'span'=>$span,'title'=>$r['t'],'body'=>$r['p'] ?? '');
      if ($i === $hero_index) { $t['tone'] = 'light'; }
      $tiles[] = $t;
    }
  }
  if (!$tiles) { return; }
}
if (empty($tiles)) { return; }

$columns = 3;
$show_numbers = false;
$anchor = !empty($attributes['anchor']);
$wrap_args = array('class' => 'wrap bento-block');
if ($heading !== '') { $wrap_args['aria-labelledby'] = 'bento-block-title'; } else { $wrap_args['aria-label'] = 'Why us'; }
if (!$anchor) { $wrap_args['id'] = 'bento-block'; }
$wrap = get_block_wrapper_attributes($wrap_args);
?>
<section <?php echo $wrap; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() output is escaped by core ?>>
  <?php if ($heading !== '') : ?><h2 data-reveal id="bento-block-title"><?php echo esc_html($heading); ?></h2><?php endif; ?>
  <?php if ($lede !== '') : ?><p class="bento-lede" data-reveal><?php echo esc_html($lede); ?></p><?php endif; ?>

  <span class="bento-cursor" data-bento-cursor aria-hidden="true"></span>
  <div class="bento" data-bento data-scroll="bento">
    <?php for ($col = 0; $col < $columns; $col++) : ?>
    <div class="bento-col">
      <?php foreach ($tiles as $ti => $t) :
        if ($t['col'] !== $col) { continue; }
        $num   = str_pad((string) ($ti + 1), 2, '0', STR_PAD_LEFT);
        $kind  = $t['kind'] ?? 'reason';
        $tag   = !empty($t['href']) ? 'a' : 'article';
        $ph    = !empty($t['ph']);
        $media = !empty($t['video']) || !empty($t['image']) || $ph;
        $fit   = $t['fit'] ?? 'cover';
        $tone  = $t['tone'] ?? '';
        $cls   = array('bento-tile', 'is-' . $t['span'], 'kind-' . $kind);
        if ($tone === 'light') { $cls[] = 'is-light'; }
        if ($tone === 'accent') { $cls[] = 'is-accent'; }
        if (!empty($t['href'])) { $cls[] = 'is-link'; }
        if (($t['align'] ?? '') === 'start') { $cls[] = 'align-start'; }
        if (!empty($t['headline'])) { $cls[] = 'has-headline'; }
        if ($media) { $cls[] = 'media-' . $fit; }
      ?>
      <<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- tag name is a fixed a/div choice; attributes escaped ?><?php echo !empty($t['href']) ? ' href="' . esc_url($t['href']) . '"' : ''; ?> class="<?php echo esc_attr(implode(' ', $cls)); ?>">
        <?php if (!empty($t['eyebrow'])) : ?><span class="bento-eyebrow"><?php echo esc_html($t['eyebrow']); ?></span><?php endif; ?>
        <?php if (!empty($t['mark'])) : ?>
          <span class="bento-mark" aria-hidden="true">
            <svg aria-hidden="true" focusable="false" stroke-linejoin="round" stroke-linecap="round" stroke-width="2" stroke="currentColor" fill="none" viewBox="0 0 24 24" focusable="false"><?php echo wugweb_icon_use('plus'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></svg>
          </span>
        <?php endif; ?>
        <?php if (!$media && $kind === 'media') : ?>
          <span class="bento-media is-cover"><span class="wugweb-ph" aria-hidden="true"></span></span>
        <?php endif; ?>
        <?php if ($media) : ?>
          <span class="bento-media is-<?php echo esc_attr($fit); ?>">
            <?php if ($ph) : ?>
              <span class="wugweb-ph" aria-hidden="true"></span>
            <?php elseif (!empty($t['video'])) : ?>
              <video data-bento-video src="<?php echo esc_url($t['video']); ?>"<?php echo !empty($t['poster']) ? ' poster="' . esc_url($t['poster']) . '"' : ''; ?> preload="none" muted loop playsinline tabindex="-1" aria-hidden="true"></video>
            <?php else : ?>
              <img src="<?php echo esc_url($t['image']); ?>" alt=""<?php if (!empty($t['w']) && !empty($t['h'])) : ?> width="<?php echo (int) $t['w']; ?>" height="<?php echo (int) $t['h']; ?>"<?php endif; ?> loading="lazy" decoding="async" />
            <?php endif; ?>
            <?php if ($fit === 'cover' && !empty($t['chips'])) : ?>
              <span class="bento-chips">
                <?php foreach ($t['chips'] as $c) : ?>
                  <span class="bento-chip"><strong><?php echo esc_html($c['value']); ?></strong><?php if (!empty($c['label'])) : ?><em><?php echo esc_html($c['label']); ?></em><?php endif; ?></span>
                <?php endforeach; ?>
              </span>
            <?php endif; ?>
          </span>
        <?php endif; ?>

        <div class="bento-body">
          <?php if ($kind === 'stat') : ?>
            <span class="bento-stat"><?php echo esc_html($t['value'] ?? ''); ?></span>
            <?php if (!empty($t['label'])) : ?><span class="bento-stat-label"><?php echo esc_html($t['label']); ?></span><?php endif; ?>
          <?php elseif ($kind === 'stack') : ?>
            <ul class="bento-stack">
              <?php foreach (($t['items'] ?? array()) as $s) : ?>
                <li><?php $s_icon = wugweb_tool_icon_by_name($s['name'] ?? '') ?: ($s['iconPath'] ?? ''); if (!empty($s_icon)) : ?><img src="<?php echo esc_url($s_icon); ?>" alt="" width="18" height="18" loading="lazy" /><?php endif; ?><?php echo esc_html($s['name']); ?></li>
              <?php endforeach; ?>
            </ul>
          <?php elseif ($kind === 'cta') : ?>
            <span class="bento-cta">
              <img src="<?php echo esc_url(get_theme_file_uri('assets/brand/logo-large.svg')); ?>" alt="wugweb" width="149" height="54" />
              <span><?php echo esc_html(!empty($t['linkLabel']) ? $t['linkLabel'] : "Let's talk"); ?></span>
            </span>
          <?php elseif ($kind === 'checklist') : ?>
            <?php if (!empty($t['title'])) : ?><h3><?php echo esc_html($t['title']); ?></h3><?php endif; ?>
            <?php if (!empty($t['body'])) : ?><p><?php echo esc_html($t['body']); ?></p><?php endif; ?>
            <ul class="bento-list">
              <?php foreach (($t['list'] ?? array()) as $li) : ?>
                <li><svg stroke-linejoin="round" stroke-linecap="round" stroke-width="2" stroke="currentColor" fill="none" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><?php echo wugweb_icon_use('check'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></svg><?php echo esc_html($li); ?></li>
              <?php endforeach; ?>
            </ul>
          <?php else : ?>
            <?php if ($show_numbers && !empty($t['title'])) : ?><span class="bento-n"><?php echo esc_html($num); ?></span><?php endif; ?>
            <?php if (!empty($t['title'])) : ?><h3><?php echo esc_html($t['title']); ?></h3><?php endif; ?>
            <?php if (!empty($t['body'])) : ?><p><?php echo esc_html($t['body']); ?></p><?php endif; ?>
            <?php if (!empty($t['caption'])) : ?><span class="bento-caption"><?php echo esc_html($t['caption']); ?></span><?php endif; ?>
          <?php endif; ?>
        </div>
      </<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- tag name is a fixed a/div choice; attributes escaped ?>>
      <?php endforeach; ?>
    </div>
    <?php endfor; ?>
  </div>
</section>
