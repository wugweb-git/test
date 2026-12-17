<?php
/**
 * Title: Hero: blog post
 * Slug: wugweb-kits/hero-post
 * Categories: wugweb-sections
 * Inserter: no
 * Description: Title, intro and cover of the post being read. Used by the templates by slug; edit here once and every template follows.
 */
?>
<!-- wp:group {"className":"wugweb-article-post is-part-hero","lock":{"move":true,"remove":true}} --><div class="wp-block-group wugweb-article-post is-part-hero"><!-- wp:group {"anchor":"reading-progress","className":"reading-progress-bar"} --><div id="reading-progress" class="wp-block-group reading-progress-bar"></div><!-- /wp:group --><!-- wp:group {"tagName":"article","className":"post-article is-labelledby-heading"} --><article class="wp-block-group post-article is-labelledby-heading"><!-- wp:group {"tagName":"section","anchor":"article","className":"wrap post-layout has-post-accent is-labelledby-heading"} --><section id="article" class="wp-block-group wrap post-layout has-post-accent is-labelledby-heading"><!-- wp:group {"tagName":"header","anchor":"article-hero","className":"post-hero"} --><header id="article-hero" class="wp-block-group post-hero"><!-- wp:breadcrumbs {"showHomeItem":false,"showCurrentItem":false,"className":"article-crumbs"} /--><!-- wp:post-title {"level":1,"anchor":"article-hero-title","className":"is-reveal"} /--><!-- wp:paragraph {"className":"article-intro is-reveal hide-if-empty","metadata":{"bindings":{"content":{"source":"wugweb/hero","args":{"key":"excerpt"}}}}} --><p class="article-intro is-reveal hide-if-empty"></p><!-- /wp:paragraph --></header><!-- /wp:group --><!-- wp:post-featured-image {"sizeSlug":"large","anchor":"article-cover","className":"post-cover is-reveal"} /--></section><!-- /wp:group --></article><!-- /wp:group --></div><!-- /wp:group -->
