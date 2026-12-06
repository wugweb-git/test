<?php
/**
 * Title: Blog cards: 3-column grid
 * Slug: wugweb-kits/blog-cards-grid
 * Categories: wugweb-cards
 * Description: Latest posts as core-block blog cards in a three-column grid (Query Loop).
 * Keywords: blog,cards,grid,posts
 */
?>
<!-- wp:query {"queryId":31,"query":{"perPage":6,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"exclude","inherit":false}} -->
<div class="wp-block-query wrap"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
<?php echo wugweb_bc_markup('standard'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup ?>
<!-- /wp:post-template --></div>
<!-- /wp:query -->
