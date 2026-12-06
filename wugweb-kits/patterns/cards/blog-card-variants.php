<?php
/**
 * Title: Blog card: All variants
 * Slug: wugweb-kits/blog-card-variants
 * Categories: wugweb-cards
 * Description: Every blog card style side by side, built from core blocks. Switch a card in Styles (select its outer Group), each with its name and where it is used. Delete the ones you do not need.
 * Keywords: blog,card,variants,styles,showcase
 */
?>
<!-- wp:group {"align":"wide","layout":{"type":"constrained","wideSize":"1200px"}} --><div class="wp-block-group alignwide">
<!-- wp:heading {"level":3,"fontSize":"h4"} --><h3 class="wp-block-heading has-h4-font-size">Standard</h3><!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"neutral-3","fontSize":"body-sm"} --><p class="has-neutral-3-color has-text-color has-body-sm-font-size">Vertical card: image on top, date, title, excerpt. Used in the /blog/ article grid.</p><!-- /wp:paragraph -->
<!-- wp:query {"queryId":51,"query":{"perPage":1,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"exclude","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template -->
<?php echo wugweb_bc_markup('standard'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup ?>
<!-- /wp:post-template --></div>
<!-- /wp:query -->
<!-- wp:spacer {"height":"var:preset|spacing|g-8"} --><div style="height:var(--wp--preset--spacing--g-8)" aria-hidden="true" class="wp-block-spacer"></div><!-- /wp:spacer -->
<!-- wp:heading {"level":3,"fontSize":"h4"} --><h3 class="wp-block-heading has-h4-font-size">Row</h3><!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"neutral-3","fontSize":"body-sm"} --><p class="has-neutral-3-color has-text-color has-body-sm-font-size">Small square thumbnail with category and title. Used for the Picks list.</p><!-- /wp:paragraph -->
<!-- wp:query {"queryId":52,"query":{"perPage":1,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"exclude","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template -->
<?php echo wugweb_bc_markup('row'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup ?>
<!-- /wp:post-template --></div>
<!-- /wp:query -->
<!-- wp:spacer {"height":"var:preset|spacing|g-8"} --><div style="height:var(--wp--preset--spacing--g-8)" aria-hidden="true" class="wp-block-spacer"></div><!-- /wp:spacer -->
<!-- wp:heading {"level":3,"fontSize":"h4"} --><h3 class="wp-block-heading has-h4-font-size">Featured</h3><!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"neutral-3","fontSize":"body-sm"} --><p class="has-neutral-3-color has-text-color has-body-sm-font-size">Large card, image on top. Used at the top of /blog/.</p><!-- /wp:paragraph -->
<!-- wp:query {"queryId":53,"query":{"perPage":1,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"exclude","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template -->
<?php echo wugweb_bc_markup('featured'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup ?>
<!-- /wp:post-template --></div>
<!-- /wp:query -->
<!-- wp:spacer {"height":"var:preset|spacing|g-8"} --><div style="height:var(--wp--preset--spacing--g-8)" aria-hidden="true" class="wp-block-spacer"></div><!-- /wp:spacer -->
<!-- wp:heading {"level":3,"fontSize":"h4"} --><h3 class="wp-block-heading has-h4-font-size">Landscape left</h3><!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"neutral-3","fontSize":"body-sm"} --><p class="has-neutral-3-color has-text-color has-body-sm-font-size">Image left, text right from 768px; stacks on phones.</p><!-- /wp:paragraph -->
<!-- wp:query {"queryId":54,"query":{"perPage":1,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"exclude","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template -->
<?php echo wugweb_bc_markup('landscape'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup ?>
<!-- /wp:post-template --></div>
<!-- /wp:query -->
<!-- wp:spacer {"height":"var:preset|spacing|g-8"} --><div style="height:var(--wp--preset--spacing--g-8)" aria-hidden="true" class="wp-block-spacer"></div><!-- /wp:spacer -->
<!-- wp:heading {"level":3,"fontSize":"h4"} --><h3 class="wp-block-heading has-h4-font-size">Landscape right</h3><!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"neutral-3","fontSize":"body-sm"} --><p class="has-neutral-3-color has-text-color has-body-sm-font-size">Image right, text left from 768px; stacks on phones.</p><!-- /wp:paragraph -->
<!-- wp:query {"queryId":55,"query":{"perPage":1,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"exclude","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template -->
<?php echo wugweb_bc_markup('landscape-right'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- block markup ?>
<!-- /wp:post-template --></div>
<!-- /wp:query -->
<!-- wp:spacer {"height":"var:preset|spacing|g-8"} --><div style="height:var(--wp--preset--spacing--g-8)" aria-hidden="true" class="wp-block-spacer"></div><!-- /wp:spacer -->
</div><!-- /wp:group -->
