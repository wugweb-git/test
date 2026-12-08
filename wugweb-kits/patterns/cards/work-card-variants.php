<?php
/**
 * Title: Portfolio card: All variations
 * Slug: wugweb-kits/work-card-variants
 * Categories: wugweb-cards
 * Description: Every Portfolio card variation side by side, each with its name and where it is used.
 * Keywords: work,card,variants,styles,case study,showcase
 */
?>
<!-- wp:group {"align":"wide","layout":{"type":"constrained","wideSize":"1200px"}} --><div class="wp-block-group alignwide">
<!-- wp:heading {"level":3,"fontSize":"h4"} --><h3 class="wp-block-heading has-h4-font-size">Portfolio card_Grid</h3><!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"neutral-3","fontSize":"body-sm"} --><p class="has-neutral-3-color has-text-color has-body-sm-font-size">Image on top, client, title, summary. Used on /work/, the home work grid, service pages and the related case studies at the end of every case study.</p><!-- /wp:paragraph -->
<!-- wp:query {"queryId":71,"query":{"perPage":1,"pages":0,"offset":0,"postType":"case_study","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template -->
<!-- wp:wugweb/portfolio-card /-->
<!-- /wp:post-template --></div>
<!-- /wp:query -->
<!-- wp:spacer {"height":"var:preset|spacing|g-8"} --><div style="height:var(--wp--preset--spacing--g-8)" aria-hidden="true" class="wp-block-spacer"></div><!-- /wp:spacer -->
<!-- wp:heading {"level":3,"fontSize":"h4"} --><h3 class="wp-block-heading has-h4-font-size">Portfolio card_Compact</h3><!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"neutral-3","fontSize":"body-sm"} --><p class="has-neutral-3-color has-text-color has-body-sm-font-size">Smaller card with tighter spacing, for related-work strips.</p><!-- /wp:paragraph -->
<!-- wp:query {"queryId":72,"query":{"perPage":1,"pages":0,"offset":0,"postType":"case_study","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template -->
<!-- wp:wugweb/portfolio-card {"className":"is-style-compact"} /-->
<!-- /wp:post-template --></div>
<!-- /wp:query -->
<!-- wp:spacer {"height":"var:preset|spacing|g-8"} --><div style="height:var(--wp--preset--spacing--g-8)" aria-hidden="true" class="wp-block-spacer"></div><!-- /wp:spacer -->
<!-- wp:heading {"level":3,"fontSize":"h4"} --><h3 class="wp-block-heading has-h4-font-size">Portfolio card_Row</h3><!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"neutral-3","fontSize":"body-sm"} --><p class="has-neutral-3-color has-text-color has-body-sm-font-size">Image left, text right from 640px; stacks on phones.</p><!-- /wp:paragraph -->
<!-- wp:query {"queryId":73,"query":{"perPage":1,"pages":0,"offset":0,"postType":"case_study","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template -->
<!-- wp:wugweb/portfolio-card {"className":"is-style-row"} /-->
<!-- /wp:post-template --></div>
<!-- /wp:query -->
<!-- wp:spacer {"height":"var:preset|spacing|g-8"} --><div style="height:var(--wp--preset--spacing--g-8)" aria-hidden="true" class="wp-block-spacer"></div><!-- /wp:spacer -->
</div><!-- /wp:group -->
