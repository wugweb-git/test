<?php
/**
 * Logo marquee. source "text" (default): the brand names track, as before.
 * source "logos": a section head (h2 + ghost button, the theme's work-head pattern) over two rows of client logo cards
 * (includes/logo-mark.php, the same card as the Trusted by wall), moving in opposite directions, faded at the edges.
 * Logos load eagerly: lazy images in a moving, clipped row start blank. Logos: client terms with a Trusted by logo, in wall order. Pause button for everyone; still under reduced motion.
 */
defined('ABSPATH') || exit;
$src = (($attributes['source'] ?? 'text') === 'logos') ? 'logos' : 'text';
$ctx = array('data-wp-interactive' => 'wugweb/marquee', 'data-wp-context' => wp_json_encode(array('paused' => false)), 'data-wp-class--is-paused' => 'context.paused');
$toggle = '<button type="button" class="wugweb-marquee__toggle" data-wp-on--click="actions.toggle" data-wp-bind--aria-pressed="context.paused" aria-label="Pause scrolling logos"><span data-wp-text="state.label">Pause</span></button>';

if ($src === 'text') {
	$items = array('Acko', 'Tanishq', 'ITC', 'Airtel', 'Amazon Ads', 'Aditya Birla Capital', 'NTUC', 'LinkedIn Ads', 'SpiceJet', 'IndusInd Bank', 'YouTube', 'FMI');
	$wrap = get_block_wrapper_attributes(array_merge(array('class' => 'wugweb-marquee', 'role' => 'region', 'aria-label' => 'Trusted brands'), $ctx));
	echo '<div ' . $wrap . '><ul class="wugweb-marquee__track">'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes
	foreach ($items as $i) { echo '<li class="wugweb-marquee__item">' . esc_html($i) . '</li>'; }
	foreach ($items as $i) { echo '<li class="wugweb-marquee__item" aria-hidden="true">' . esc_html($i) . '</li>'; }
	echo '</ul>' . $toggle . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup
	return;
}

if (!function_exists('wugweb_logo_tile_html')) { return; }
$logos = array();
foreach ((array) get_terms(array('taxonomy' => 'client', 'hide_empty' => false, 'meta_key' => 'wugweb_wall_order', 'orderby' => 'meta_value_num', 'order' => 'ASC')) as $t) {
	if (!$t instanceof WP_Term) { continue; }
	$u = function_exists('wugweb_icon_url') ? wugweb_icon_url('term', $t->term_id) : '';
	if ($u === '') { $u = (string) get_term_meta($t->term_id, 'wugweb_wall_logo', true); }
	if ($u === '') { continue; }
	$logos[] = array('url' => $u, 'name' => html_entity_decode($t->name, ENT_QUOTES), 'alt' => trim(sanitize_text_field((string) get_term_meta($t->term_id, 'wugweb_wall_logo_alt', true))));
}
if (!$logos) { return; }
$half = (int) ceil(count($logos) / 2);
$rows = array(array_slice($logos, 0, $half), array_slice($logos, $half));
$head = trim((string) ($attributes['heading'] ?? ''));
$label = trim((string) ($attributes['buttonLabel'] ?? ''));
$href = trim((string) ($attributes['buttonUrl'] ?? ''));
$hid = wp_unique_id('marquee-title-');
$wrap = get_block_wrapper_attributes(array_merge(array('class' => 'wrap wugweb-marquee is-logos', 'data-scroll' => 'rise') + ($head !== '' ? array('aria-labelledby' => $hid) : array('aria-label' => 'Clients')), $ctx));
?>
<section <?php echo $wrap; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes ?>>
  <?php if ($head !== '' || ($label !== '' && $href !== '')) : ?>
  <div class="wugweb-marquee__head">
    <?php if ($head !== '') : ?><h2 id="<?php echo esc_attr($hid); ?>" data-reveal><?php echo esc_html($head); ?></h2><?php endif; ?>
    <?php if ($label !== '' && $href !== '') : ?><a class="btn btn-ghost" href="<?php echo esc_url($href); ?>"><?php echo esc_html($label); ?></a><?php endif; ?>
  </div>
  <?php endif; ?>
  <div class="wugweb-marquee__rows">
  <?php foreach ($rows as $ri => $row) : if (!$row) { continue; } ?>
    <ul class="wugweb-marquee__track<?php echo $ri ? ' is-reverse' : ''; ?>">
      <?php foreach ($row as $l) { echo str_replace(' loading="lazy"', ' loading="eager"', wugweb_logo_tile_html($l, 'li')); } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapes its values ?>
      <?php foreach ($row as $l) { echo str_replace(array('<li class="logo-tile"', ' loading="lazy"'), array('<li class="logo-tile" aria-hidden="true"', ' loading="eager"'), wugweb_logo_tile_html($l, 'li')); } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapes its values ?>
    </ul>
  <?php endforeach; ?>
  </div>
  <?php echo $toggle; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup ?>
</section>
