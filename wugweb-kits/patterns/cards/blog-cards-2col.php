<?php
/**
 * Title: Blog cards: 2-column grid
 * Slug: wugweb-kits/blog-cards-2col
 * Categories: wugweb-cards
 * Description: Latest posts as core-block blog cards in a two-column grid (Query Loop).
 * Keywords: blog,cards,grid,posts
 */
?>
<!-- wp:query {"queryId":32,"query":{"perPage":4,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"exclude","inherit":false}} -->
<div class="wp-block-query wrap"><!-- wp:post-template {"layout":{"type":"grid","columnCount":2}} -->
<?php echo wugweb_bc_markup('standard'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup ?>
<!-- /wp:post-template --></div>
<!-- /wp:query -->
