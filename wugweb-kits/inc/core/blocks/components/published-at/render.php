<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
/* Also published on: one logo tile per platform link (logo only; the platform name is for screen readers) set on the post (SCF "Also published on": wugweb_pub_medium, wugweb_pub_behance, wugweb_pub_dribbble). No link, no section. */
$id = (int) (get_the_ID() ?: get_queried_object_id());
if (!$id) { return; }
$platforms = array('medium' => 'Medium', 'behance' => 'Behance', 'dribbble' => 'Dribbble');
$links = array();
foreach ($platforms as $key => $label) {
    $url = trim((string) get_post_meta($id, 'wugweb_pub_' . $key, true));
    if ($url !== '' && preg_match('#^https://#i', $url)) { $links[$key] = array($label, $url); }
}
if (!$links) { return; }
$icon = function ($key) {
    $file = get_theme_file_path('assets/icons/publish/' . $key . '.svg');
    if (!is_readable($file)) { return ''; }
    $svg = preg_replace('#<title>.*?</title>#s', '', (string) file_get_contents($file));
    return str_replace('<svg ', '<svg class="published-at-icon" aria-hidden="true" focusable="false" fill="currentColor" ', $svg);
};
$heading = (string) ($attributes['heading'] ?? 'Also published on');
 // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() output is escaped by core ?><section <?php echo get_block_wrapper_attributes(array('class' => 'wrap published-at', 'aria-labelledby' => 'published-at-title')); ?>>
<h2 class="published-at-title" id="published-at-title"><?php echo esc_html($heading); ?></h2>
<ul class="published-at-list" role="list"><?php foreach ($links as $key => $l): ?><li><a class="published-at-tile" href="<?php echo esc_url($l[1]); ?>" target="_blank" rel="noopener"><?php echo $icon($key); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- theme SVG file ?><span class="sr-only"><?php echo esc_html($l[0]); ?> (opens in a new tab)</span></a></li><?php endforeach; ?></ul>
</section>
