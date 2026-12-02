<?php
/** Portfolio Card: pages/index.astro #work item via the shared wugweb_work_card_html(). */
$id = wugweb_block_post_id($block ?? null, $attributes, array('case_study'));
$c = array('client' => $attributes['eyebrow'] ?? '', 'title' => $attributes['title'] ?? '', 'url' => $attributes['url'] ?? '#', 'media' => $attributes['imageUrl'] ?? '');
if ($id) { $f = wugweb_fields_case_study($id); $c = array('client' => $f['client'] . ' — ' . $f['discipline'], 'title' => $f['title'], 'url' => $f['url'], 'media' => $f['image']); }
if (isset($GLOBALS['wugweb_card_override']['_item'])) { $o = $GLOBALS['wugweb_card_override']; echo wugweb_work_card_html($o, get_block_wrapper_attributes(array('data-reveal' => '', 'data-categories' => (string) ($o['pillar'] ?? '')))); return; } // inside a list: this block is the <li>
echo '<ul ' . get_block_wrapper_attributes(array('class' => 'work-grid')) . '>' . wugweb_work_card_html($c) . '</ul>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() output is escaped by core 
