<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
/** Retired block. Kept so old saved content still renders: it prints the Portfolio card (wugweb_work_card_html), the one case study card. */
$id = wugweb_block_post_id($block ?? null, $attributes, array('case_study'));
if (!$id) { return; }
echo '<ul ' . get_block_wrapper_attributes(array('class' => 'work-grid')) . '>' . wugweb_portfolio_card_block(wugweb_work_card_data($id)) . '</ul>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() output is escaped by core; the card escapes its own parts
