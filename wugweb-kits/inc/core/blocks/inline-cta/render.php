<?php
/** inline-cta: promo card for articles (logo + chip, heading, text, one button). Three tones. */
defined('ABSPATH') || exit;
$tone = in_array(($attributes['tone'] ?? 'dark'), array('dark', 'light', 'yellow'), true) ? $attributes['tone'] : 'dark';
$logo = trim((string) ($attributes['logoUrl'] ?? ''));
$chip = trim((string) ($attributes['chip'] ?? ''));
$head = trim((string) ($attributes['heading'] ?? ''));
$text = trim((string) ($attributes['text'] ?? ''));
$label = trim((string) ($attributes['buttonLabel'] ?? ''));
$href = trim((string) ($attributes['buttonUrl'] ?? ''));
if ($head === '' && $text === '') { return; }
$wrap = get_block_wrapper_attributes(array('class' => 'wugweb-inline-cta is-tone-' . $tone));
?>
<aside <?php echo $wrap; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() output is escaped by core ?>>
  <?php if ($logo !== '' || $chip !== '') : ?>
  <div class="inline-cta-top">
    <?php if ($logo !== '') : ?><img class="inline-cta-logo" src="<?php echo esc_url($logo); ?>" alt="<?php echo esc_attr((string) ($attributes['logoAlt'] ?? '')); ?>" height="40" loading="lazy" decoding="async"><?php endif; ?>
    <?php if ($chip !== '') : ?><span class="inline-cta-chip"><?php echo esc_html($chip); ?></span><?php endif; ?>
  </div>
  <?php endif; ?>
  <?php if ($head !== '') : ?><p class="inline-cta-title"><?php echo esc_html($head); ?></p><?php endif; ?>
  <?php if ($text !== '') : ?><p class="inline-cta-text"><?php echo esc_html($text); ?></p><?php endif; ?>
  <?php if ($label !== '' && $href !== '') : ?><a class="btn btn-solid inline-cta-btn" href="<?php echo esc_url($href); ?>"><?php echo esc_html($label); ?></a><?php endif; ?>
</aside>
