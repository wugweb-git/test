<?php
/**
 * Title: FAQ
 * Slug: wugweb-kits/faq-list
 * Categories: faq
 * Description: The single Wugweb FAQ pattern. Uses the native Accordion block, Lines style and the page's synced FAQ rows.
 * Keywords: faq,accordion,questions,answers
 */
?>
<!-- wp:group {"tagName":"section","metadata":{"name":"FAQ"},"anchor":"faq","className":"wrap faq-block is-labelledby-heading","layout":{"type":"default"}} -->
<section id="faq" class="wp-block-group wrap faq-block is-labelledby-heading"><!-- wp:group {"className":"faq-head","layout":{"type":"default"}} -->
<div class="wp-block-group faq-head"><!-- wp:heading {"level":2,"anchor":"faq-title","fontSize":"h2"} -->
<h2 class="wp-block-heading has-h-2-font-size" id="faq-title">Frequently asked questions.</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"faq-lede","fontSize":"body-md"} -->
<p class="faq-lede has-body-md-font-size">Answers about working with Wugweb, from the first scope to long after launch.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<?php echo wugweb_faq_markup(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- serialized native Accordion blocks. ?></section>
<!-- /wp:group -->
