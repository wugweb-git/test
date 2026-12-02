<?php
/**
 * Title: Blog card: Landscape, image right
 * Slug: wugweb-kits/blog-card-landscape-right
 * Categories: wugweb-cards
 * Description: Latest post as a large landscape Blog Card, image right and text left; stacks on phones.
 * Keywords: blog,card,landscape,featured
 */
?>
<!-- wp:query {"queryId":35,"query":{"perPage":1,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"exclude","inherit":false}} -->
<div class="wp-block-query wrap"><!-- wp:post-template {"layout":{"type":"default"}} -->
<?php echo wugweb_bc_markup('landscape-right'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup ?>
<!-- /wp:post-template --></div>
<!-- /wp:query -->
