<?php
/**
 * Title: GB Query Loop: Query Loop F 26
 * Slug: wugweb-kits/gb-query-loop-f-26
 * Categories: wugweb-generateblocks, query
 * Keywords: generateblocks, query loop
 * Description: From the GenerateBlocks free pattern library (GPL), restyled to the Wugweb tokens: theme text and surface colours, theme buttons, section rhythm 96/70/48 and a 1200px container.
 */
defined('ABSPATH') || exit;
?>
<!-- wp:generateblocks/element {"uniqueId":"e089127a","tagName":"div","styles":{"paddingTop":"96px","paddingLeft":"48px","paddingBottom":"96px","paddingRight":"48px","@media (max-width:1024px)":{"paddingTop":"70px","paddingLeft":"32px","paddingBottom":"70px","paddingRight":"32px"},"@media (max-width:767px)":{"paddingTop":"48px","paddingLeft":"16px","paddingBottom":"48px","paddingRight":"16px"}},"css":".gb-element-e089127a{padding:96px 48px}@media (max-width:1024px){.gb-element-e089127a{padding:70px 32px}}@media (max-width:767px){.gb-element-e089127a{padding:48px 16px}}","metadata":{"name":"Section"}} -->
<div class="gb-element-e089127a"><!-- wp:generateblocks/element {"uniqueId":"b546e397","tagName":"div","styles":{"maxWidth":"1200px","marginLeft":"auto","marginRight":"auto"},"css":".gb-element-b546e397{margin-left:auto;margin-right:auto;max-width:1200px}","metadata":{"name":"inner container max width"}} -->
<div class="gb-element-b546e397"><!-- wp:generateblocks/element {"uniqueId":"d4b01099","tagName":"div","metadata":{"name":"content container","categories":[],"patternName":"core/block/5790"}} -->
<div><!-- wp:generateblocks/text {"uniqueId":"d087acd8","tagName":"h2","styles":{"marginBottom":"1.5rem"},"css":".gb-text-d087acd8{margin-bottom:1.5rem}"} -->
<h2 class="gb-text gb-text-d087acd8">H2 Section title</h2>
<!-- /wp:generateblocks/text -->

<!-- wp:generateblocks/text {"uniqueId":"b2a536ff","tagName":"p","styles":{"fontSize":"1.125rem","marginBottom":"5rem","@media (max-width:1024px)":{"marginBottom":"4rem"}},"css":".gb-text-b2a536ff{font-size:1.125rem;margin-bottom:5rem}@media (max-width:1024px){.gb-text-b2a536ff{margin-bottom:4rem}}"} -->
<p class="gb-text gb-text-b2a536ff">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Suspendisse varius enim in eros elementum tristique. Duis cursus, mi quis viverra ornare, eros dolor interdum nulla, ut commodo diam libero vitae erat.</p>
<!-- /wp:generateblocks/text -->

<!-- wp:generateblocks/query {"uniqueId":"4c7b1073","tagName":"div","query":{"post_type":["post"],"posts_per_page":"6"}} -->
<div><!-- wp:generateblocks/looper {"uniqueId":"c769ddbc","tagName":"ul","styles":{"display":"grid","gridTemplateColumns":"repeat(2, minmax(0, 1fr))","columnGap":"2rem","rowGap":"3rem","@media (max-width:767px)":{"gridTemplateColumns":"1fr"},"listStyleType":"none","paddingLeft":"0px","marginLeft":"0px"},"css":".gb-looper-c769ddbc{column-gap:2rem;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));list-style-type:none;margin-left:0px;padding-left:0px;row-gap:3rem}@media (max-width:767px){.gb-looper-c769ddbc{grid-template-columns:1fr}}"} -->
<ul class="gb-looper-c769ddbc"><!-- wp:generateblocks/loop-item {"uniqueId":"048a13bb","tagName":"li"} -->
<li class="gb-loop-item"><!-- wp:generateblocks/element {"uniqueId":"122a54b2","tagName":"article","metadata":{"name":"article"}} -->
<article><!-- wp:generateblocks/text {"uniqueId":"5e5863a2","tagName":"h3","styles":{"fontSize":"1.25rem"},"css":".gb-text-5e5863a2{font-size:1.25rem}"} -->
<h3 class="gb-text gb-text-5e5863a2">{{post_title link:post}}</h3>
<!-- /wp:generateblocks/text -->

<!-- wp:generateblocks/text {"uniqueId":"77f7e2be","tagName":"div","styles":{"fontSize":"1rem","marginBottom":"1.5rem"},"css":".gb-text-77f7e2be{font-size:1rem;margin-bottom:1.5rem}"} -->
<div class="gb-text gb-text-77f7e2be">{{post_excerpt length:25}}</div>
<!-- /wp:generateblocks/text -->

<!-- wp:generateblocks/text {"uniqueId":"6d524993","tagName":"div","styles":{"fontSize":"0.875rem","marginBottom":"0.5rem"},"css":".gb-text-6d524993{font-size:0.875rem;margin-bottom:0.5rem}"} -->
<div class="gb-text gb-text-6d524993">{{term_list tax:category|sep:, }}</div>
<!-- /wp:generateblocks/text --></article>
<!-- /wp:generateblocks/element --></li>
<!-- /wp:generateblocks/loop-item --></ul>
<!-- /wp:generateblocks/looper --></div>
<!-- /wp:generateblocks/query --></div>
<!-- /wp:generateblocks/element --></div>
<!-- /wp:generateblocks/element --></div>
<!-- /wp:generateblocks/element -->
