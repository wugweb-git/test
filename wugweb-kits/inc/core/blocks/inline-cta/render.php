<?php
/** inline-cta: promo card (logo + chip, heading, text, one button, optional picture beside the text from 768). Three tones.
    headingTag h2 when the card is a page section (About: Booking new partnerships); p inside articles. */
defined('ABSPATH') || exit;
$tone = in_array(($attributes['tone'] ?? 'dark'), array('dark', 'light', 'yellow'), true) ? $attributes['tone'] : 'dark';
$logo = trim((string) ($attributes['logoUrl'] ?? ''));
$chip = trim((string) ($attributes['chip'] ?? ''));
$head = trim((string) ($attributes['heading'] ?? ''));
$text = trim((string) ($attributes['text'] ?? ''));
$label = trim((string) ($attributes['buttonLabel'] ?? ''));
$href = trim((string) ($attributes['buttonUrl'] ?? ''));
if ($head === '' && $text === '') { return; }
$img = trim((string) ($attributes['imageUrl'] ?? ''));
$htag = (($attributes['headingTag'] ?? 'p') === 'h2') ? 'h2' : 'p';
$wa = array('class' => 'wugweb-inline-cta is-tone-' . $tone . ($img !== '' ? ' has-media' : ''));
$hid = '';
if ($htag === 'h2') { $hid = wp_unique_id('inline-cta-'); $wa['data-appear'] = 'card'; } // a page section: the card sits in its own shell section (.wrap, section rhythm) with the theme's card entrance
$tag = $htag === 'h2' ? 'div' : 'aside';
if ($hid !== '') { echo '<section class="wrap wugweb-inline-cta-band" aria-labelledby="' . esc_attr($hid) . '">'; }
$wrap = get_block_wrapper_attributes($wa);
?>
<<?php echo $tag; ?> <?php echo $wrap; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() output is escaped by core ?>>
  <?php if ($img !== '') : ?><div class="inline-cta-body"><?php endif; ?>
  <?php if ($logo !== '' || $chip !== '') : ?>
  <div class="inline-cta-top">
    <?php if ($logo !== '') : ?><img class="inline-cta-logo" src="<?php echo esc_url($logo); ?>" alt="<?php echo esc_attr((string) ($attributes['logoAlt'] ?? '')); ?>" height="40" loading="lazy" decoding="async"><?php endif; ?>
    <?php if ($chip !== '') : ?><span class="inline-cta-chip"><?php echo esc_html($chip); ?></span><?php endif; ?>
  </div>
  <?php endif; ?>
  <?php if ($head !== '') : ?><<?php echo $htag; ?> class="inline-cta-title"<?php echo $hid !== '' ? ' id="' . esc_attr($hid) . '"' : ''; ?>><?php echo esc_html($head); ?></<?php echo $htag; ?>><?php endif; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- tag is p or h2 ?>
  <?php if ($text !== '') : ?><p class="inline-cta-text"><?php echo esc_html($text); ?></p><?php endif; ?>
  <?php if ($label !== '' && $href !== '') : ?><a class="inline-cta-btn" href="<?php echo esc_url($href); ?>"><?php echo esc_html($label); ?></a><?php endif; ?>
  <?php if ($img !== '') : ?></div><img class="inline-cta-media" src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr((string) ($attributes['imageAlt'] ?? '')); ?>" loading="lazy" decoding="async"><?php endif; ?>
</<?php echo $tag; ?>>
<?php if ($hid !== '') { echo '</section>'; } ?>
