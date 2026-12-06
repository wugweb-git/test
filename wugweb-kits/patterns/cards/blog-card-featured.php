<?php
/**
 * Title: Blog card: Featured
 * Slug: wugweb-kits/blog-card-featured
 * Categories: wugweb-cards
 * Description: Latest post as a large Featured Blog Card, image on top.
 * Keywords: blog,card,featured
 */
?>
<!-- wp:query {"queryId":36,"query":{"perPage":1,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"exclude","inherit":false}} -->
<div class="wp-block-query wrap"><!-- wp:post-template {"layout":{"type":"default"}} -->
<?php echo wugweb_bc_markup('featured'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup ?>
<!-- /wp:post-template --></div>
<!-- /wp:query -->
