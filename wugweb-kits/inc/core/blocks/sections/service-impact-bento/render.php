<?php
/**
 * Service Impact Bento — port of BentoBlock.astro (+ the six per-pillar layouts
 * from services/[slug].astro). Data: service-data.json `bentoTitle` + `bento`.
 */
defined('ABSPATH') || exit;

if (!function_exists('wugweb_bento_why_layout')) {
  /**
   * Per-pillar "Why us?" arrangement (bento-block.md §8, layouts B to F; owner, 10 Dec 2026: same tiles and look,
   * shuffled and resized per pillar). $cards: four reason tiles (first three carry pictures); $media: the slim media tile.
   * Picture cards take the three heaviest reason slots, the text-only card the lightest; numbers follow reading order.
   */
  function wugweb_bento_why_layout($pillar, array $cards, array $media) {
    $L = array(
      'brand'       => array(array(0,'short','r'),array(0,'mid','r'),array(1,'tall','r'),array(1,'strip','cta'),array(2,'mid','r'),array(2,'slim','media')),
      'experience'  => array(array(0,'slim','media'),array(0,'tall','r'),array(1,'mid','r'),array(1,'short','r'),array(2,'tall','r'),array(2,'strip','cta')),
      'engineering' => array(array(0,'mid','r'),array(0,'short','r'),array(1,'strip','cta'),array(1,'tall','r'),array(2,'tall','r'),array(2,'slim','media')),
      'growth'      => array(array(0,'tall','r'),array(0,'slim','media'),array(1,'strip','cta'),array(1,'mid','r'),array(2,'short','r'),array(2,'tall','r')),
      'operations'  => array(array(0,'short','r'),array(0,'tall','r'),array(1,'mid','r'),array(1,'slim','media'),array(2,'tall','r'),array(2,'strip','cta')),
    );
    $layout = $L[$pillar] ?? $L['brand'];
    $w = array('tall'=>519,'mid'=>343,'short'=>250,'slim'=>172,'strip'=>90);
    // No-even-grid guards (bento-block.md §4): mixed weights, and columns that do not share one weight sequence.
    $weights = array(); $sig = array();
    foreach ($layout as $sl) { $weights[] = $sl[1]; $sig[$sl[0]] = ($sig[$sl[0]] ?? '') . '>' . $sl[1]; }
    if (count(array_unique($weights)) < 2 || count(array_unique($sig)) === 1) {
      if (defined('WP_DEBUG') && WP_DEBUG) { error_log('wugweb bento: layout for ' . $pillar . ' renders as an even grid'); }
      $layout = $L['brand'];
    }
    $slots = array(); foreach ($layout as $i => $sl) { if ($sl[2] === 'r') { $slots[] = $i; } }
    usort($slots, function ($a, $b) use ($layout, $w) { return $w[$layout[$b][1]] <=> $w[$layout[$a][1]] ?: $a <=> $b; });
    $with = array(); $without = array();
    foreach ($cards as $c) { if (!empty($c['image']) || !empty($c['video'])) { $with[] = $c; } else { $without[] = $c; } }
    $ordered = array_merge($with, $without);
    $assign = array(); foreach ($slots as $k => $i) { $assign[$i] = $ordered[$k] ?? end($cards); }
    $tiles = array(); $n = 0;
    foreach ($layout as $i => $sl) {
      list($col, $span, $role) = $sl;
      if ($role === 'cta') { $tiles[] = array('col'=>$col,'span'=>$span,'kind'=>'cta','href'=>'/contact-us/','linkLabel'=>"Let's talk"); continue; }
      if ($role === 'media') { $tiles[] = array_merge($media, array('col'=>$col,'span'=>$span)); continue; }
      $t = $assign[$i]; $t['col'] = $col; $t['span'] = $span; $t['n'] = sprintf('%02d', ++$n);
      $tiles[] = $t;
    }
    return $tiles;
  }
}
$variant = in_array(($attributes['variant'] ?? 'pillar'), array('why', 'about', 'values', 'services', 'brand-why', 'experience-why', 'engineering-why', 'growth-why', 'operations-why'), true) ? $attributes['variant'] : 'pillar';
$lede = '';
$media_image = isset($attributes['mediaImage']) ? esc_url($attributes['mediaImage']) : '';
$media_video = isset($attributes['mediaVideo']) ? esc_url($attributes['mediaVideo']) : '';
// Natural size of mediaImage, so the browser reserves its box before it loads.
$media_w = absint($attributes['mediaWidth'] ?? 0);
$media_h = absint($attributes['mediaHeight'] ?? 0);
if ($variant === 'about') {
  // About Section 3: merged values and Why Wugweb copy on the existing lower bento arrangement.
  $heading = 'Why Wugweb?';
  $lede = 'Most digital problems cross more than one discipline. Strategy, brand, experience, engineering, growth and operations sit under one roof, so nothing is handed across a gap between agencies.';
  $r = is_array($attributes['reasons'] ?? null) ? $attributes['reasons'] : array();
  $defaults = array(
    array('t' => 'Direction and a brand that lasts', 'p' => 'We turn vision into direction, then build a distinct brand system around it: positioning, identity, messaging and guidelines your team can keep using.'),
    array('t' => 'Experiences people return to', 'p' => 'We balance distinctive expression with research, accessibility and clear journeys, creating experiences people can understand, enjoy and return to.'),
    array('t' => 'Adaptive products built to scale', 'p' => 'We build flexible systems that perform and evolve, then hand over the documentation and tools your team needs to run them.'),
    array('t' => 'Start smart, with care after launch', 'p' => 'We prove the smallest useful version first, scale what works and keep the product secure, reliable and improving as it grows.'),
  );
  for ($i = 0; $i < 4; $i++) { if (empty($r[$i]['t'])) { $r[$i] = $defaults[$i]; } }
  if (!$media_image) { $media_image = wugweb_r2_url('assets/site/about/about-section.jpg'); }
  if (!$media_video) { $media_video = wugweb_r2_url('assets/site/about/about-7.mp4'); }
  $tiles = array(
    array('col'=>0,'span'=>'tall','title'=>$r[0]['t'],'body'=>$r[0]['p'] ?? '','tone'=>'light'),
    array('col'=>0,'span'=>'strip','kind'=>'cta','href'=>'/contact-us/','linkLabel'=>"Let's talk"),
    array('col'=>1,'span'=>'short','title'=>$r[1]['t'],'body'=>$r[1]['p'] ?? ''),
    array('col'=>1,'span'=>'mid','title'=>$r[2]['t'],'body'=>$r[2]['p'] ?? ''),
    array('col'=>2,'span'=>'slim','kind'=>'media','image'=>$media_image,'w'=>$media_w,'h'=>$media_h,'fit'=>'cover'),
    array('col'=>2,'span'=>'tall','title'=>$r[3]['t'],'body'=>$r[3]['p'] ?? '','video'=>$media_video,'fit'=>'cover'),
  );
} elseif ($variant === 'brand-why') {
  // Brand "Why us?" (owner, 8 Dec 2026: the wugweb.com Framer Brand & Strategy bento, its copy, media and arrangement, on
  // this block's tiles): the brand wheel and the CTA strip, the mockup tile and the storytelling tile, the reel and a tall
  // picture tile. Each value carries a feather tag and its number. Media are media library copies of the Framer files.
  $heading = 'Why us?';
  $lede = 'In a world overflowing with noise, your brand deserves more than attention. It needs lasting relevance. As a trusted brand strategy agency, Wugweb architects powerful narratives, cultivates real connections, and builds brand experiences that grow with time.';
  $b_m = function ($title) { $q = get_posts(array('post_type' => 'attachment', 'title' => $title, 'numberposts' => 1, 'fields' => 'ids')); return $q ? (string) wp_get_attachment_url($q[0]) : ''; };
  $tiles = wugweb_bento_why_layout('brand', array(
    array('title'=>'Strategic brand vision','body'=>'Brands are built on clarity and creativity. As a B2B brand strategy agency, we define foundations that drive measurable business impact.','image'=>$b_m('Brand why: vision'),'fit'=>'inset','tag'=>array('feather','Vision')),
    array('title'=>'Holistic brand experience design','body'=>'Every touchpoint matters. Our work ensures consistent and immersive brand presence from start to scale.','image'=>$b_m('Brand why: experience'),'fit'=>'inset','tag'=>array('feather','Experience')),
    array('title'=>'Authentic brand storytelling','body'=>'We uncover the core of your brand to craft stories that resonate, connect, and inspire loyalty.','tag'=>array('feather','Storytelling')),
    array('title'=>'Data-driven brand evolution','body'=>'As a forward-thinking brand strategy consulting agency, we use analytics to shape decisions, optimise brand value, and evolve with purpose.','image'=>$b_m('Brand why: evolution'),'fit'=>'cover','tag'=>array('feather','Evolution')),
  ), array('kind'=>'media','video'=>$b_m('Brand why: video'),'fit'=>'cover'));
} elseif (in_array($variant, array('experience-why', 'engineering-why', 'growth-why', 'operations-why'), true)) {
  // Per-pillar "Why us?" (owner, 8 Dec 2026: the wugweb.com service bentos, their copy on this block's tiles, filled with
  // the Framer canvas visuals the owner asked to reuse). Same arrangement as brand-why. Copy: experience-design,
  // martech-genai and qa-testing on wugweb.com; engineering has only its lede there, so its cards are our own
  // service-data.json engineering points. Media are media library copies, found by title.
  $p_m = function ($title) { $q = get_posts(array('post_type' => 'attachment', 'title' => $title, 'numberposts' => 1, 'fields' => 'ids')); return $q ? (string) wp_get_attachment_url($q[0]) : ''; };
  $why = array(
    'experience-why' => array(
      'lede' => 'Deeper connections forged through intuitive, impactful user experience design services. Experiences crafted here transcend the ordinary, driving engagement and fostering lasting brand loyalty.',
      'cards' => array(
        array('Empathy-driven design', 'User needs and behavioural insights that define design decisions, ensuring authentic connections.', 'Empathy'),
        array('Collaborative design partnership', 'Alignment and co-creation define the client relationship, leading to exceptional results.', 'Partnership'),
        array('Optimised journey mapping', 'Boundaries are pushed through journey mapping to create unique, memorable experiences that set industry standards.', 'Journeys'),
        array('Data-informed innovation', 'Insights from data and analytics illuminate design pathways, optimising performance and satisfaction.', 'Data'),
      ),
      'media' => array('Bento visual: fintech app', 'Bento visual: learn to design site', 'Bento visual: pink phone art', 'Bento visual: web layout collage'),
    ),
    'engineering-why' => array(
      'lede' => 'Your digital vision deserves more than just clean code. It demands a partner who can architect transformative experiences. As a future-focused web and app development company, we empower growth through precision, scalability, and innovation.',
      'cards' => array(
        array('Connected digital systems', 'Custom solutions that combine strategic thinking with sound technology for lasting impact.', 'Systems'),
        array('Platforms built to scale', 'Platforms and web applications that adapt as your business grows.', 'Scale'),
        array('Systems that work together', 'Tools, platforms and teams connected through CMS integration, sound architecture and secure applications.', 'Integration'),
        array('Agile delivery', 'Ideas turned into products quickly and precisely, through collaboration and continuous improvement.', 'Delivery'),
      ),
      'media' => array('Bento visual: Kits component library', 'Bento visual: code and laptop', 'Bento visual: dark dialog clip', 'Bento visual: credentials interface'),
    ),
    'growth-why' => array(
      'lede' => 'Your marketing deserves a strategic partner who architects digital revolutions, not just deploys tools. We build lasting alliances, empowering you to lead with AI-powered growth and responsible AI practices grounded in transparency and ethics.',
      'cards' => array(
        array('Integrated innovation', 'Experience the synergy of MarTech and AI integration, delivering bespoke strategies that unlock intelligent targeting and redefine leadership.', 'Innovation'),
        array('Strategic growth partnership', 'We go beyond execution with managed MarTech services and growth-led marketing strategies focused on long-term impact.', 'Partnership'),
        array('Optimised journey mapping', 'Boundaries are pushed through journey mapping to create unique, memorable experiences that set industry standards.', 'Journeys'),
        array('Data-driven mastery', 'Harness the full potential of marketing analytics, predictive insights, and conversion optimisation to drive measurable success.', 'Data'),
      ),
      'media' => array('Bento visual: revenue chart', 'Bento visual: 3D Google mark', 'Bento visual: AI site generator clip', 'Bento visual: neon portal'),
    ),
    'operations-why' => array(
      'lede' => 'In the fast-moving digital world, your business needs more than bug checks. You need a trusted partner that treats software quality assurance as a core business driver.',
      'cards' => array(
        array('Build user trust', 'We deliver seamless, error-free experiences through rigorous manual and automated QA services, helping you earn long-term user confidence.', 'Trust'),
        array('Optimise performance and ROI', 'By embedding test planning and execution early, we help reduce rework and delays, boosting development efficiency and business outcomes.', 'Performance'),
        array('Safeguard brand integrity', 'Our quality assurance services reduce costly bugs and failures, ensuring your brand is known for reliability and performance.', 'Integrity'),
        array('Support confident innovation', 'With robust test automation frameworks and a proactive approach, we give you the confidence to innovate without compromising on quality.', 'Innovation'),
      ),
      'media' => array('Bento visual: analytics dashboard', 'Bento visual: card design', 'Bento visual: colour bars loop', 'Bento visual: app interface on gradient'),
    ),
  );
  $w = $why[$variant];
  $heading = 'Why us?';
  $lede = $w['lede'];
  $c = $w['cards'];
  $m = array_map($p_m, $w['media']);
  $slim = array('kind'=>'media','fit'=>'cover');
  if (preg_match('/\.(mp4|webm)$/i', $m[2])) { $slim['video'] = $m[2]; } else { $slim['image'] = $m[2]; }
  $tiles = wugweb_bento_why_layout(substr($variant, 0, -4), array(
    array('title'=>$c[0][0],'body'=>$c[0][1],'image'=>$m[0],'fit'=>'inset','tag'=>array('feather',$c[0][2])),
    array('title'=>$c[1][0],'body'=>$c[1][1],'image'=>$m[1],'fit'=>'inset','tag'=>array('feather',$c[1][2])),
    array('title'=>$c[2][0],'body'=>$c[2][1],'tag'=>array('feather',$c[2][2])),
    array('title'=>$c[3][0],'body'=>$c[3][1],'image'=>$m[3],'fit'=>'cover','tag'=>array('feather',$c[3][2])),
  ), $slim);
} elseif ($variant === 'services') {
  // Services "Why Wugweb?" (owner, 8 Dec 2026: the wugweb.com Services bento, its copy, media and arrangement, on this
  // block's tiles): a light tile with the chat picture and the CTA strip, two text tiles, the tool stack and a tall
  // picture tile. Pictures are media library copies of the wugweb.com files.
  $heading = 'Why Wugweb?';
  $lede = 'In a world clamouring for attention, your brand deserves more than fleeting visibility. It requires a strategic partner that architects compelling narratives, cultivates authentic connections, and engineers brand experiences designed to stand the test of time.';
  $s_img = function ($title) { $q = get_posts(array('post_type' => 'attachment', 'title' => $title, 'numberposts' => 1, 'fields' => 'ids')); return $q ? (string) wp_get_attachment_url($q[0]) : ''; };
  $tools = array('Figma', 'Notion', 'Slack', 'X', 'Zapier', 'Discord');
  $tiles = array(
    array('col'=>0,'span'=>'tall','title'=>'Strategic brand vision','body'=>'Resonant brand foundations are architected through the synthesis of strategic insight and creative brilliance, driving measurable business growth.','tone'=>'light','image'=>$s_img('Services why: chat'),'fit'=>'inset','mod'=>'media-square','ph'=>$s_img('Services why: chat') === ''),
    array('col'=>0,'span'=>'strip','kind'=>'cta','href'=>'/contact-us/','linkLabel'=>"Let's talk"),
    array('col'=>1,'span'=>'mid','title'=>'Data-driven brand evolution','body'=>'Data and analytics inform brand strategy, optimising brand performance and fuelling sustainable brand evolution.','align'=>'start'),
    array('col'=>1,'span'=>'tall','note'=>array('Reviewed','New','Latest design','Today, 11:50'),'title'=>'Authentic brand storytelling','body'=>"Brand's core essence is unearthed, crafting authentic narratives that forge emotional connections and inspire unwavering loyalty."),
    array('col'=>2,'span'=>'slim','kind'=>'stack','mod'=>'stack-icons','items'=>array_map(function ($n) { $f = get_theme_file_path('assets/images/tools/' . strtolower($n) . '.svg'); return array('name' => $n, 'iconPath' => is_file($f) ? 'https://cdn.wugweb.com/assets/tools/' . strtolower($n) . '.svg' : ''); }, $tools)),
    array('col'=>2,'span'=>'tall','title'=>'Holistic brand experience design','body'=>'Cohesive brand experiences are engineered across all touchpoints, ensuring consistency, impact, and a seamless customer journey.','image'=>$s_img('Services why: stairs'),'fit'=>'cover','align'=>'start'),
  );
} elseif ($variant === 'values') {
  // About values (owner, 8 Dec 2026: the wugweb.com About values section, its arrangement only, every look from this
  // block's tiles): a picture beside a card with the heading and line, then four value cards in a row, each with a
  // feather tag and its number; the last is a full video with its title only, as on wugweb.com.
  $v_feather = '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . wugweb_icon_use('feather') . '</svg>'; // Lucide feather from the shared sprite (icons-plan.md)
  $v_items = array(
    array('t' => 'Bold', 'p' => 'We balance distinctive expression with measurable results.', 'tag' => 'Expression'),
    array('t' => 'Adaptive', 'p' => 'We build flexible solutions without sacrificing creative vision.', 'tag' => 'Flexibility'),
    array('t' => 'Distinct', 'p' => 'We reject sameness, crafting experiences with unique identities.', 'tag' => 'Identity'),
    array('t' => 'Start smart, start small', 'p' => '', 'tag' => 'Focus', 'video' => wugweb_r2_url('assets/site/about/about-7.mp4')),
  );
  $v_wrap = get_block_wrapper_attributes(array('class' => 'wrap bento-block bento-values', 'id' => 'values', 'aria-labelledby' => 'values-title'));
  ?>
<section <?php echo $v_wrap; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by core ?>>
  <div class="bento-values-intro">
    <div class="bento-tile media-cover bento-values-pic" data-appear="card"><span class="wp-block-image is-style-fill bento-media is-cover"><img src="<?php echo esc_url(wugweb_r2_url('assets/site/about/about-section.jpg')); ?>" alt="" loading="lazy" decoding="async" /></span></div>
    <div class="bento-tile bento-values-text" data-appear="card">
      <h2 id="values-title" data-reveal><?php echo esc_html('Bringing intuitive and beautiful innovations to life.'); ?></h2>
      <p class="bento-lede"><?php echo esc_html('Creating projects at the nexus of design and technology, bringing the future into the present. We develop comprehensive strategies, looking from a hybrid and more coherent perspective. Then we give it a life of its own by equipping it with cutting-edge systems that allow it to adapt to and live in the wild, ever-evolving environment.'); ?></p>
    </div>
  </div>
  <ul class="bento-values-grid" role="list">
    <?php foreach ($v_items as $vi => $it) : $v_media = !empty($it['video']); ?>
    <li class="bento-tile<?php echo $v_media ? ' media-cover' : ''; ?>" data-appear="card">
      <span class="bento-top"><span class="bento-tag"><?php echo $v_feather; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed markup ?><?php echo esc_html($it['tag']); ?></span><span class="bento-top-n" aria-hidden="true"><?php echo esc_html(sprintf('%02d', $vi + 1)); ?></span></span>
      <?php if ($v_media) : ?><span class="wp-block-image is-style-fill bento-media is-cover"><video data-bento-video src="<?php echo esc_url($it['video']); ?>" preload="metadata" muted loop playsinline tabindex="-1" aria-hidden="true"></video></span><?php endif; ?>
      <div class="bento-body"><h3><?php echo esc_html($it['t']); ?></h3><?php if ($it['p'] !== '') : ?><p><?php echo esc_html($it['p']); ?></p><?php endif; ?></div>
    </li>
    <?php endforeach; ?>
  </ul>
</section>
  <?php
  return;
} elseif ($variant === 'why') {
  // services/index.astro "Why Wugweb?" bento: media opens the left column, weight falls to the middle.
  $heading = (string) ($attributes['heading'] ?? '');
  $lede = (string) ($attributes['lede'] ?? '');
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
$wrap_args = array('class' => 'wrap bento-block' . ($variant === 'about' ? ' bento-about' : ''));
$title_id = 'bento-block-title';
if ($heading !== '') { $wrap_args['aria-labelledby'] = $title_id; } else { $wrap_args['aria-label'] = 'Why us'; }
if (!$anchor) { $wrap_args['id'] = 'bento-block'; }
$wrap = get_block_wrapper_attributes($wrap_args);
?>
<section <?php echo $wrap; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() output is escaped by core ?>>
  <?php if ($heading !== '') : ?><h2 data-reveal id="<?php echo esc_attr($title_id); ?>"><?php echo esc_html($heading); ?></h2><?php endif; ?>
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
        if (!empty($t['mod'])) { $cls[] = $t['mod']; }
      ?>
      <<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- tag name is a fixed a/div choice; attributes escaped ?><?php echo !empty($t['href']) ? ' href="' . esc_url($t['href']) . '"' : ''; ?> class="<?php echo esc_attr(implode(' ', $cls)); ?>">
        <?php if (!empty($t['tag']) || !empty($t['n'])) : ?>
          <span class="bento-top">
            <?php if (!empty($t['tag'])) : ?><span class="bento-tag"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><?php echo wugweb_icon_use($t['tag'][0]); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in wugweb_icon_use() ?></svg><?php echo esc_html($t['tag'][1]); ?></span><?php endif; ?>
            <?php if (!empty($t['n'])) : ?><span class="bento-top-n" aria-hidden="true"><?php echo esc_html($t['n']); ?></span><?php endif; ?>
          </span>
        <?php endif; ?>
        <?php if (!empty($t['note'])) : ?>
          <span class="bento-note" aria-hidden="true">
            <span class="bento-note-back"><?php echo esc_html($t['note'][0]); ?></span>
            <span class="bento-note-card"><span class="bento-note-icon"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><?php echo wugweb_icon_use('zap'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></svg></span><span class="bento-note-text"><em><?php echo esc_html($t['note'][1]); ?></em><strong><?php echo esc_html($t['note'][2]); ?></strong><small><?php echo esc_html($t['note'][3]); ?></small></span></span></span>
          </span>
        <?php endif; ?>
        <?php if (!empty($t['eyebrow'])) : ?><span class="bento-eyebrow"><?php echo esc_html($t['eyebrow']); ?></span><?php endif; ?>
        <?php if (!empty($t['mark'])) : ?>
          <span class="bento-mark" aria-hidden="true">
            <svg aria-hidden="true" focusable="false" stroke-linejoin="round" stroke-linecap="round" stroke-width="2" stroke="currentColor" fill="none" viewBox="0 0 24 24" focusable="false"><?php echo wugweb_icon_use('plus'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></svg>
          </span>
        <?php endif; ?>
        <?php if (!$media && $kind === 'media') : ?>
          <span class="wp-block-image is-style-fill bento-media is-cover"><span class="wugweb-ph" aria-hidden="true"></span></span>
        <?php endif; ?>
        <?php if ($media) : ?>
          <span class="wp-block-image is-style-fill bento-media is-<?php echo esc_attr($fit); ?>">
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
                <li><?php $s_icon = wugweb_tool_icon_by_name($s['name'] ?? '') ?: ($s['iconPath'] ?? ''); if (!empty($s_icon)) : ?><img src="<?php echo esc_url($s_icon); ?>" alt="" width="18" height="18" loading="lazy" /><?php endif; ?><span class="bento-stack-name"><?php echo esc_html($s['name']); ?></span></li>
              <?php endforeach; ?>
            </ul>
          <?php elseif ($kind === 'cta') : ?>
            <span class="bento-cta">
              <img src="<?php echo esc_url('https://cdn.wugweb.com/assets/brand/Logo%20Large.svg'); ?>" alt="wugweb" width="149" height="54" />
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
