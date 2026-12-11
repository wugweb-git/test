<?php
/**
 * Title: Recent Thoughts (query)
 * Slug: wugweb-kits/saved-recent-thoughts-query
 * Categories: wugweb-sections
 * Description: Moved from the saved patterns in the database (ID 516).
 */
?>
<!-- wp:group {"align":"wide","layout":{"type":"constrained","wideSize":"1200px"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"className":"wp-block-heading has-h2-font-size"} -->
<h2 class="wp-block-heading has-h2-font-size">Thoughts on design, product and strategy</h2>
<!-- /wp:heading -->

<!-- wp:query {"queryId":12,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}},"border":{"radius":"var(\u002d\u002dwp\u002d\u002dcustom\u002d\u002dradius\u002d\u002dlg)"}},"backgroundColor":"ash"} -->
<div class="wp-block-group has-ash-background-color has-background" style="border-radius:var(--wp--custom--radius--lg);padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)"><!-- wp:post-featured-image {"isLink":true} /-->

<!-- wp:post-terms {"term":"category","textColor":"aqua","fontSize":"label"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"h4"} /-->

<!-- wp:post-excerpt {"textColor":"neutral-3","fontSize":"body-sm"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
