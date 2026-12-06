<?php
/**
 * Title: Blog cards: Row list
 * Slug: wugweb-kits/blog-cards-row-list
 * Categories: wugweb-cards
 * Description: Latest posts as compact Blog Card rows (Row style) in a single column.
 * Keywords: blog,cards,list,row,posts
 */
?>
<!-- wp:query {"queryId":33,"query":{"perPage":5,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"exclude","inherit":false}} -->
<div class="wp-block-query wrap"><!-- wp:post-template {"layout":{"type":"grid","columnCount":1}} -->
<?php echo wugweb_bc_markup('row'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup ?>
<!-- /wp:post-template --></div>
<!-- /wp:query -->
