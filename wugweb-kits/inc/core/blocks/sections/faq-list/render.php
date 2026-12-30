<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
if (function_exists('wugweb_faq_rows') && function_exists('wugweb_faq_markup')) {
    $wugweb_faq_pid = ($block instanceof WP_Block && !empty($block->context['postId'])) ? (int) $block->context['postId'] : (int) get_the_ID();
    $rows = $wugweb_faq_pid ? wugweb_faq_rows($wugweb_faq_pid) : array();
    if ($rows) {
        $heading = trim((string) ($attributes['heading'] ?? ''));
        $lede = trim((string) ($attributes['lede'] ?? ''));
        $framed = $heading !== '' || $lede !== '';
        echo '<div ' . get_block_wrapper_attributes(array('class' => $framed ? 'wrap faq-block' : '')) . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        if ($framed) {
            echo '<div class="faq-head">' . ($heading !== '' ? '<h2>' . esc_html($heading) . '</h2>' : '') . ($lede !== '' ? '<p class="faq-lede">' . esc_html($lede) . '</p>' : '') . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        }
        echo do_blocks(wugweb_faq_markup()); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        echo '</div>';
        return;
    }
}
$items = !empty($attributes['items']) ? (array) $attributes['items'] : array(); // No built-in sample questions (owner, 18 Dec 2026): what the page shows is what its FAQ schema carries.
// One place to edit (6 Dec 2026): on a page, the first FAQ List shows the page's RankWeb → FAQ rows; saved items are the fallback.
static $wugweb_faq_rw_used = array(); $pid = (int) get_the_ID();
if ($pid && empty($wugweb_faq_rw_used[$pid]) && function_exists('wugweb_faq_rankweb_pairs') && ($rw = wugweb_faq_rankweb_pairs($pid))) { $items = $rw; $wugweb_faq_rw_used[$pid] = true; }
if (!$items) return; // No RankWeb rows and no saved items: no FAQ at all.
$heading = $attributes['heading'] ?? ''; $lede = $attributes['lede'] ?? ''; $framed = $heading || $lede; $uid = 'faq-' . wp_unique_id();
 // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() output is escaped by core ?><div <?php echo get_block_wrapper_attributes(array('class' => $framed ? 'wrap faq-block' : '')); ?>>
<?php if ($framed): ?><div class="faq-head"><?php if ($heading): ?><h2 data-reveal><?php echo esc_html($heading); ?></h2><?php endif; ?><?php if ($lede): ?><p class="faq-lede" data-reveal><?php echo esc_html($lede); ?></p><?php endif; ?></div><?php endif; ?>
<?php if (!$framed): ?><h2 class="sr-only">Questions and answers</h2><?php endif; ?>
<ul class="faq-list<?php echo $framed ? '' : ' is-bare'; ?>" data-faq><?php foreach ($items as $i => $f): $o = $i === 0; ?>
<li class="faq-card" data-reveal><h3 class="faq-q"><button type="button" class="faq-trigger" aria-expanded="<?php echo $o ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr("$uid-p$i"); ?>" id="<?php echo esc_attr("$uid-t$i"); ?>"><span class="faq-q-text"><?php echo esc_html($f['q'] ?? ''); ?></span><span class="u-chip faq-toggle" aria-hidden="true"><svg aria-hidden="true" focusable="false" stroke-linejoin="round" stroke-linecap="round" stroke-width="2" stroke="currentColor" fill="none" viewBox="0 0 24 24" focusable="false"><?php echo wugweb_icon_use('plus'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></svg></span></button></h3><div class="faq-panel" id="<?php echo esc_attr("$uid-p$i"); ?>" role="region" aria-labelledby="<?php echo esc_attr("$uid-t$i"); ?>"<?php echo $o ? '' : ' hidden'; ?>><p><?php echo esc_html($f['a'] ?? ''); ?></p></div></li>
<?php endforeach; ?></ul></div>
