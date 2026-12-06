<?php
/**
 * Title: GB Query Loop: Query Loop F 14
 * Slug: wugweb-kits/gb-query-loop-f-14
 * Categories: wugweb-generateblocks, query
 * Keywords: generateblocks, query loop
 * Description: From the GenerateBlocks free pattern library (GPL), restyled to the Wugweb tokens: theme text and surface colours, theme buttons, section rhythm 96/70/48 and a 1200px container.
 */
defined('ABSPATH') || exit;
?>
<!-- wp:generateblocks/element {"uniqueId":"a6667b5d","tagName":"div","styles":{"paddingTop":"96px","paddingLeft":"48px","paddingBottom":"96px","paddingRight":"48px","@media (max-width:1024px)":{"paddingTop":"70px","paddingLeft":"32px","paddingBottom":"70px","paddingRight":"32px"},"@media (max-width:767px)":{"paddingTop":"48px","paddingLeft":"16px","paddingBottom":"48px","paddingRight":"16px"}},"css":".gb-element-a6667b5d{padding:96px 48px}@media (max-width:1024px){.gb-element-a6667b5d{padding:70px 32px}}@media (max-width:767px){.gb-element-a6667b5d{padding:48px 16px}}","metadata":{"name":"Section"}} -->
<div class="gb-element-a6667b5d"><!-- wp:generateblocks/element {"uniqueId":"b546e397","tagName":"div","styles":{"maxWidth":"1200px","marginLeft":"auto","marginRight":"auto"},"css":".gb-element-b546e397{margin-left:auto;margin-right:auto;max-width:1200px}","metadata":{"name":"inner container max width"}} -->
<div class="gb-element-b546e397"><!-- wp:generateblocks/element {"uniqueId":"d4b01099","tagName":"div","metadata":{"name":"content container","categories":[],"patternName":"core/block/5790"}} -->
<div><!-- wp:generateblocks/text {"uniqueId":"d087acd8","tagName":"h2","styles":{"marginBottom":"1.5rem"},"css":".gb-text-d087acd8{margin-bottom:1.5rem}"} -->
<h2 class="gb-text gb-text-d087acd8">Short H2 Heading</h2>
<!-- /wp:generateblocks/text -->

<!-- wp:generateblocks/text {"uniqueId":"b2a536ff","tagName":"p","styles":{"fontSize":"1.125rem","marginBottom":"5rem","@media (max-width:1024px)":{"marginBottom":"4rem"}},"css":".gb-text-b2a536ff{font-size:1.125rem;margin-bottom:5rem}@media (max-width:1024px){.gb-text-b2a536ff{margin-bottom:4rem}}"} -->
<p class="gb-text gb-text-b2a536ff">Lorem ipsum dolor sit amet, consectetur adipiscing elit. </p>
<!-- /wp:generateblocks/text -->

<!-- wp:generateblocks/query {"uniqueId":"4c7b1073","tagName":"div","query":{"post_type":["post"],"posts_per_page":"1"}} -->
<div><!-- wp:generateblocks/looper {"uniqueId":"c769ddbc","tagName":"div","styles":{"gridTemplateColumns":"1fr","columnGap":"2rem","rowGap":"3rem","@media (max-width:767px)":{"gridTemplateColumns":"1fr"},"paddingLeft":"0px","marginLeft":"0px","listStyleType":"none"},"css":".gb-looper-c769ddbc{column-gap:2rem;grid-template-columns:1fr;list-style-type:none;margin-left:0px;padding-left:0px;row-gap:3rem}@media (max-width:767px){.gb-looper-c769ddbc{grid-template-columns:1fr}}"} -->
<div class="gb-looper-c769ddbc"><!-- wp:generateblocks/loop-item {"uniqueId":"048a13bb","tagName":"article","styles":{"display":"grid","gridTemplateColumns":"repeat(2, minmax(0, 1fr))","columnGap":"3rem","rowGap":"2rem","@media (max-width:1024px)":{"display":"block"}},"css":".gb-loop-item-048a13bb{column-gap:3rem;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));row-gap:2rem}@media (max-width:1024px){.gb-loop-item-048a13bb{display:block}}"} -->
<article class="gb-loop-item gb-loop-item-048a13bb"><!-- wp:generateblocks/media {"uniqueId":"caec297a","tagName":"img","styles":{"height":"auto","maxWidth":"100%","objectFit":"cover","width":"auto","@media (max-width:1024px)":{"marginBottom":"1.5rem"},"display":"block"},"css":".gb-media-caec297a{display:block;height:auto;max-width:100%;object-fit:cover;width:auto}@media (max-width:1024px){.gb-media-caec297a{margin-bottom:1.5rem}}","htmlAttributes":{"src":"{{featured_image key:url}}"},"linkHtmlAttributes":{"href":"{{post_permalink}}"}} -->
<a href="{{post_permalink}}"><img class="gb-media-caec297a" src="{{featured_image key:url}}"/></a>
<!-- /wp:generateblocks/media -->

<!-- wp:generateblocks/element {"uniqueId":"3d35253d","tagName":"div","styles":{"display":"flex","flexDirection":"column","height":"100%"},"css":".gb-element-3d35253d{display:flex;flex-direction:column;height:100%}"} -->
<div class="gb-element-3d35253d"><!-- wp:generateblocks/text {"uniqueId":"6d524993","tagName":"div","styles":{"fontSize":"0.875rem","marginBottom":"0.5rem"},"css":".gb-text-6d524993{font-size:0.875rem;margin-bottom:0.5rem}"} -->
<div class="gb-text gb-text-6d524993">{{term_list tax:category|sep:, }}</div>
<!-- /wp:generateblocks/text -->

<!-- wp:generateblocks/text {"uniqueId":"5e5863a2","tagName":"h3","styles":{}} -->
<h3 class="gb-text">{{post_title link:post}}</h3>
<!-- /wp:generateblocks/text -->

<!-- wp:generateblocks/text {"uniqueId":"77f7e2be","tagName":"div","styles":{"fontSize":"1rem","marginBottom":"1.5rem"},"css":".gb-text-77f7e2be{font-size:1rem;margin-bottom:1.5rem}"} -->
<div class="gb-text gb-text-77f7e2be">{{post_excerpt length:25}}</div>
<!-- /wp:generateblocks/text -->

<!-- wp:generateblocks/element {"uniqueId":"77adec66","tagName":"div","styles":{"display":"grid","gridTemplateColumns":"auto 1fr","alignItems":"center","columnGap":"1rem","marginTop":"auto"},"css":".gb-element-77adec66{align-items:center;column-gap:1rem;display:grid;grid-template-columns:auto 1fr;margin-top:auto}"} -->
<div class="gb-element-77adec66"><!-- wp:generateblocks/media {"uniqueId":"24fcb261","tagName":"img","styles":{"height":"auto","maxWidth":"100%","objectFit":"cover","width":"auto","borderTopLeftRadius":"100%","borderTopRightRadius":"100%","borderBottomLeftRadius":"100%","borderBottomRightRadius":"100%"},"css":".gb-media-24fcb261{height:auto;max-width:100%;object-fit:cover;width:auto;border-radius:100%}","htmlAttributes":{"src":"{{author_avatar_url size:50}}"}} -->
<img class="gb-media-24fcb261" src="{{author_avatar_url size:50}}"/>
<!-- /wp:generateblocks/media -->

<!-- wp:generateblocks/element {"uniqueId":"cd2daa6e","tagName":"div"} -->
<div><!-- wp:generateblocks/text {"uniqueId":"d4d53345","tagName":"div","styles":{"fontSize":"0.875rem","fontWeight":"600"},"css":".gb-text-d4d53345{font-size:0.875rem;font-weight:600}"} -->
<div class="gb-text gb-text-d4d53345">{{author_meta key:display_name}}</div>
<!-- /wp:generateblocks/text -->

<!-- wp:generateblocks/text {"uniqueId":"f057d3ce","tagName":"div","styles":{"fontSize":"0.875rem"},"css":".gb-text-f057d3ce{font-size:0.875rem}"} -->
<div class="gb-text gb-text-f057d3ce">{{post_date type:modified}}</div>
<!-- /wp:generateblocks/text --></div>
<!-- /wp:generateblocks/element --></div>
<!-- /wp:generateblocks/element --></div>
<!-- /wp:generateblocks/element --></article>
<!-- /wp:generateblocks/loop-item --></div>
<!-- /wp:generateblocks/looper --></div>
<!-- /wp:generateblocks/query --></div>
<!-- /wp:generateblocks/element --></div>
<!-- /wp:generateblocks/element --></div>
<!-- /wp:generateblocks/element -->
