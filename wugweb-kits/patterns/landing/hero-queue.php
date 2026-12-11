<?php
/**
 * Title: Landing: Hero with request queue
 * Slug: wugweb-kits/landing-hero-queue
 * Categories: wugweb-landing
 * Description: Two-column hero: heading, line, price box and the button pair; a window card on the right whose active request moves down the queue. Styles: Price box, Window card.
 * Keywords: landing,subscription,hero,queue
 */
?>
<!-- wp:group {"tagName":"section","align":"full","layout":{"type":"constrained","justifyContent":"left"},"className":"is-style-hero-service"} -->
<section class="wp-block-group alignfull is-style-hero-service"><!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|g-10"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"52%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:52%"><!-- wp:heading {"level":1,"className":"page-title","style":{"typography":{"lineHeight":"var(\u002d\u002dwp\u002d\u002dcustom\u002d\u002dline-height\u002d\u002dnone)","letterSpacing":"var(\u002d\u002dwp\u002d\u002dcustom\u002d\u002dtracking\u002d\u002dtighter)"}},"fontSize":"display"} -->
<h1 class="wp-block-heading page-title has-display-font-size" style="line-height:var(--wp--custom--line-height--none);letter-spacing:var(--wp--custom--tracking--tighter)">Your digital team, on subscription.</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"hero-text"} -->
<p class="hero-text">Design, technology, strategy and growth support, continuously, without the overhead of hiring another team.</p>
<!-- /wp:paragraph -->
<!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|g-8"}}},"className":"is-style-price-box"} -->
<div class="wp-block-group is-style-price-box" style="margin-top:var(--wp--preset--spacing--g-8)"><!-- wp:paragraph {"className":"price"} -->
<p class="price">₹95,000<span class="per">/ month</span></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"price-note"} -->
<p class="price-note">One active request · Unlimited queue · Pause anytime · No long-term contract</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|g-6"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--g-6)"><!-- wp:button {"className":"is-style-light"} -->
<div class="wp-block-button is-style-light"><a class="wp-block-button__link wp-element-button" href="/contact-us/">Start subscription</a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/contact-us/">Talk to us</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:column -->
<!-- wp:column {"verticalAlignment":"center","width":"48%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:48%"><!-- wp:group {"className":"is-style-window is-queue"} -->
<div class="wp-block-group is-style-window is-queue"><!-- wp:group {"className":"window-bar"} -->
<div class="wp-block-group window-bar"><!-- wp:paragraph {"className":"window-label"} -->
<p class="window-label">Request queue</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"window-rows"} -->
<div class="wp-block-group window-rows"><!-- wp:group {"className":"window-row is-active"} -->
<div class="wp-block-group window-row is-active"><!-- wp:paragraph {"className":"wr-num"} -->
<p class="wr-num">01</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"wr-title"} -->
<p class="wr-title">Landing page redesign</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"wr-status"} -->
<p class="wr-status">Active</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"window-row"} -->
<div class="wp-block-group window-row"><!-- wp:paragraph {"className":"wr-num"} -->
<p class="wr-num">02</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"wr-title"} -->
<p class="wr-title">Product UX improvements</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"wr-status"} -->
<p class="wr-status">Queued</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"window-row"} -->
<div class="wp-block-group window-row"><!-- wp:paragraph {"className":"wr-num"} -->
<p class="wr-num">03</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"wr-title"} -->
<p class="wr-title">SEO audit</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"wr-status"} -->
<p class="wr-status">Queued</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"window-row"} -->
<div class="wp-block-group window-row"><!-- wp:paragraph {"className":"wr-num"} -->
<p class="wr-num">04</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"wr-title"} -->
<p class="wr-title">CMS improvements</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"wr-status"} -->
<p class="wr-status">Queued</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"window-row"} -->
<div class="wp-block-group window-row"><!-- wp:paragraph {"className":"wr-num"} -->
<p class="wr-num">05</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"wr-title"} -->
<p class="wr-title">Campaign landing page</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"wr-status"} -->
<p class="wr-status">Queued</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:paragraph {"className":"window-foot"} -->
<p class="window-foot">Simulated workspace</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</section>
<!-- /wp:group -->
