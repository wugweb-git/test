<?php
/** Legal Hub — LegalLayout.astro chrome around the policy text ($content = the page's own blocks). */
defined('ABSPATH') || exit;
$active = (string) ($attributes['active'] ?? 'privacy-policy');
$title = (string) ($attributes['title'] ?? '');
if ($title === '') { $title = get_the_title(); }
$updated = (string) ($attributes['updated'] ?? '');
$nav = array(); foreach ((array) ($attributes['links'] ?? array()) as $it) { $nav[(string) ($it['slug'] ?? '')] = array((string) ($it['label'] ?? ''), (string) ($it['url'] ?? '')); } // legal menu: block settings (owner, 18 Dec 2026)
?>
<section <?php echo get_block_wrapper_attributes(array('class' => 'wrap legal-hub', 'id' => 'legal-hub', 'aria-labelledby' => 'legal-hub-title')); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() output is escaped by core ?>>
  <header class="legal-hub-head">
    <a href="<?php echo esc_url(home_url((string) ($attributes['crumbUrl'] ?? '/'))); ?>" class="legal-hub-crumb" data-reveal><?php echo esc_html($attributes['crumbLabel'] ?? ''); ?></a>
    <h1 class="page-title" id="legal-hub-title" data-reveal><?php echo esc_html($title); ?></h1>
    <?php if ($updated !== '') : ?><p class="legal-hub-updated meta-row" data-reveal><span class="meta-item"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="meta-icon" aria-hidden="true"><?php echo wugweb_icon_use('calendar'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></svg> <?php echo esc_html(($attributes['updatedLabel'] ?? '') . ' ' . $updated); ?></span></p><?php endif; ?>
  </header>
  <div class="legal-hub-grid">
    <nav class="legal-hub-nav" aria-label="<?php echo esc_attr($attributes['navLabel'] ?? ''); ?>"><ul>
      <?php foreach ($nav as $slug => $n) : ?><li><a href="<?php echo esc_url(home_url($n[1])); ?>"<?php echo $slug === $active ? ' aria-current="page"' : ''; ?>><?php echo esc_html($n[0]); ?></a></li><?php endforeach; ?>
      <li><button type="button" id="legal-cookie-settings-btn" class="legal-hub-action"><?php echo esc_html($attributes['cookieLabel'] ?? ''); ?></button></li>
    </ul></nav>
    <div class="legal-hub-content"><div class="legal legal-body"><?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput ?></div></div>
  </div>
</section>
