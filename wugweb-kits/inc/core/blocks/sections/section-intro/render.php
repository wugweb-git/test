<?php
/** Section Intro — .services-intro / .why-wugweb bands from services/index.astro. */
defined('ABSPATH') || exit;
$v = (($attributes['variant'] ?? 'intro') === 'why') ? 'why' : 'intro';
$id = $v === 'why' ? 'why-wugweb' : 'services-intro';
$cls = $v === 'why' ? 'wrap why-wugweb' : 'wrap services-intro';
$h = (string) ($attributes['heading'] ?? '');
$t = (string) ($attributes['text'] ?? '');
$points = array();
foreach ((array) ($attributes['points'] ?? array()) as $point) {
  if (!is_array($point)) { continue; }
  $pt = trim((string) ($point['title'] ?? '')); $pp = trim((string) ($point['text'] ?? ''));
  if ($pt !== '' || $pp !== '') { $points[] = array('title' => $pt, 'text' => $pp); }
}
if ($h === '' && $t === '' && !$points) { return; }
 // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() output is escaped by core ?><section <?php echo get_block_wrapper_attributes(array('class' => $cls, 'id' => $id, 'aria-labelledby' => $id . '-title')); ?>>
<?php if ($h !== '') : ?><h2 data-reveal id="<?php echo esc_attr($id); ?>-title"><?php echo esc_html($h); ?></h2><?php endif; ?>
<?php if ($t !== '') : ?><p data-reveal><?php echo esc_html($t); ?></p><?php endif; ?>
<?php if ($points) : ?><ul class="<?php echo esc_attr($cls); ?>-points"><?php foreach ($points as $point) : ?><li data-reveal><?php if ($point['title'] !== '') : ?><h3><?php echo esc_html($point['title']); ?></h3><?php endif; ?><?php if ($point['text'] !== '') : ?><p><?php echo esc_html($point['text']); ?></p><?php endif; ?></li><?php endforeach; ?></ul><?php endif; ?>
</section>
