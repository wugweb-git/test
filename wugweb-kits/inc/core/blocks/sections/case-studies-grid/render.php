<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
// What shows comes only from the Content panel (section-query.php): picked items, filtered terms, or the newest case studies.
$count = wugweb_sq_count($attributes, max(1, min(12, (int) ($attributes['count'] ?? 6))));
$ids = get_posts(array('post_type' => 'case_study', 'post_status' => 'publish', 'numberposts' => $count, 'fields' => 'ids'));
$sq = wugweb_sq_post_ids($attributes, 'case_study', $count); // Content panel (section-query.php)
if ($sq) { $ids = $sq; }
$url = !empty($attributes['buttonUrl']) ? $attributes['buttonUrl'] : (get_post_type_archive_link('case_study') ?: '/work/');
 // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() output is escaped by core ?><section <?php echo get_block_wrapper_attributes(array('class' => 'wrap work', 'id' => 'work', 'data-scroll' => 'rise', 'aria-labelledby' => 'work-title')); ?>>
<div class="work-head"><h2 data-reveal id="work-title"><?php echo esc_html($attributes['heading'] ?? 'Work that leads with clarity and delivers with impact'); ?></h2><a href="<?php echo esc_url($url); ?>" class="btn btn-ghost"><?php echo esc_html($attributes['buttonLabel'] ?? 'View case studies'); ?></a></div>
<ul class="work-grid"><?php foreach ($ids as $id) { echo wugweb_portfolio_card_block(wugweb_work_card_data($id)); } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block output is escaped ?></ul></section>
