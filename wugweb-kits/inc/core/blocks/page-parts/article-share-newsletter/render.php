<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
/** Article Share & Newsletter: the one Share button (native share sheet, else copies the link) and the newsletter signup. The article layout places both (owner, 9 Dec 2026). */
$url = (string) get_permalink();
$title = rawurlencode(wp_strip_all_tags(get_the_title()));
$links = array(
    array('Share on X', 'https://twitter.com/intent/tweet?url=' . rawurlencode($url) . '&text=' . $title, 'X', false),
    array('Share on LinkedIn', 'https://www.linkedin.com/sharing/share-offsite/?url=' . rawurlencode($url), 'Li', false),
    array('Share on WhatsApp', 'https://wa.me/?text=' . $title . '%20' . rawurlencode($url), 'Wa', false),
    array('Copy link', $url, '#', true),
);
$form_id = absint($attributes['formId'] ?? 0);
 // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() output is escaped by core ?><div <?php echo get_block_wrapper_attributes(array('class' => 'article-share-newsletter')); ?>><div class="article-share" role="group" aria-label="Share this article"><div class="share-links"><button type="button" class="share-native" data-share-url="<?php echo esc_url($url); ?>" data-share-title="<?php echo esc_attr(wp_strip_all_tags(get_the_title())); ?>"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><?php echo wugweb_icon_use('share-2'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></svg><span>Share</span></button></div></div><aside class="article-newsletter" aria-labelledby="newsletter-title"><h2 id="newsletter-title">Get insights like this in your inbox</h2><p>Design, product, and digital strategy. No spam, just thoughtful content.</p><?php if ($form_id && function_exists('fluentform')): ?><?php echo do_shortcode('[fluentform id="' . $form_id . '"]'); ?><?php else: ?><?php echo wugweb_nl_form_html( 'nl-form' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped fields from Fluent Forms ?><?php endif; ?></aside></div>
