<?php
/**
 * Title: Blog card · Landscape right
 * Slug: wugweb-kits/saved-blog-card-landscape-right
 * Categories: wugweb-sections
 * Description: Moved from the saved patterns in the database (ID 2930).
 */
?>
<!-- wp:query {"query":{"perPage":1,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template {"layout":{"type":"default"}} -->
<!-- wp:group {"className":"wugweb-bc is-style-landscape-right"} -->
<div class="wp-block-group wugweb-bc is-style-landscape-right"><!-- wp:group {"className":"bc-media"} -->
<div class="wp-block-group bc-media"><!-- wp:post-featured-image /-->
<!-- wp:post-terms {"term":"category","className":"bc-chip"} /--></div>
<!-- /wp:group -->
<!-- wp:group {"className":"bc-body"} -->
<div class="wp-block-group bc-body"><!-- wp:group {"className":"bc-meta","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group bc-meta"><!-- wp:post-date {"className":"bc-date"} /-->
<!-- wp:post-time-to-read {"displayAsRange":false,"className":"bc-read"} /--></div>
<!-- /wp:group -->
<!-- wp:post-title {"level":3,"isLink":true,"className":"bc-title"} /-->
<!-- wp:post-excerpt {"excerptLength":24,"className":"bc-excerpt"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query -->
