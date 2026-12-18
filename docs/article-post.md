# Blog post (article-post) type, features and blocks

Source of the numbers: `wugweb-kits/theme.json` > `settings.custom.article` (Site Editor tokens). `inc/core/blocks/article-post/style.css` reads them as `--wp--custom--article--*` with the same values as fallbacks. Change them in `theme.json`; nothing else holds a size.

| Token | Value |
|---|---|
| bodySize / bodySizeWide (768px+) | 16px / 17px |
| lineHeight | 1.7 |
| ledeSize / ledeSizeWide | 17px / 18px |
| h1Size / h1SizeMid / h1SizeWide | 32px / 40px / 48px |

h2 and h3 in the article still use `--fluid-h2` and `--fluid-h3` (the site scale).

Saved Global Styles (`wp_global_styles` post "Custom Styles") has the same root typography as `theme.json` and no `settings` override, so the editor and the front end agree.

## Fonts
Inter Tight is self-hosted: `assets/fonts/inter-tight-normal-latin.woff2`, `-latin-ext.woff2`, `inter-tight-italic-latin.woff2` (variable, weights 100 to 900, `font-display: swap`). `functions.php` prints the `@font-face` rules and preloads the main face. No request goes to Google Fonts. ~~Not done: a size-matched fallback face. Metrics measured 18 Dec (Inter Tight at weight 400 against Arial): size-adjust 96.96%, ascent-override 99.91%, descent-override 24.88%, line-gap-override 0%. Blocked: the fallback has to sit in the font stack, which is theme.json (`Inter Tight, system-ui, sans-serif`), and theme.json changes only on the owner's named change (governance).~~ Resolved (owner, 18 Dec); theme.json not changed.

## Post features (render.php)
- Category chip in the breadcrumb; extra categories under the lede; tag chips at the foot (`get_the_tags()`); read time in the date card (200 words per minute).
- "Get summary on" ChatGPT, Perplexity, Claude: links carrying only the post URL in a fixed prompt.
- "View as Markdown": `/blog/<slug>/md/` returns the post as `text/markdown` with `X-Robots-Tag: noindex` and a canonical `Link` header (`inc/core/includes/post-markdown.php`). The rewrite endpoint flushes itself once per theme version.

## Blocks for posts and site
- `wugweb/inline-cta`: promo card (logo, chip, heading, text, one button), tones dark, light, yellow.
- `wugweb/announcement-bar`: strip above the header, in `parts/header.html`. Off until Enabled is switched on in the Site Editor; optional start/end date; dismissal remembered in `localStorage`; it sets `--header-height` while visible.
- `wugweb/sticky-bar`: phones only, in `templates/single.html`. Off until enabled. Appears after `showAfter` px, goes away while scrolling down, returns on scroll up or when the reader pauses, close button for the session, hidden while the cookie banner is open.
- Block styles: Table > Comparison, Group > Callout (in `assets/css/content-blocks.css`). Code blocks get a Copy button (`article-post/view.js`).
- Patterns: Article: Inline CTA card, Callout, Comparison table.

## Content note
~~Sub-point labels such as "The NoSQL Edge:" should be Heading level 3 blocks, not bold paragraphs (one h1 = the title; h2 sections; h3 sub-points). Do this in the post editor.~~ Done on test 18 Dec: the 23 bold-only label paragraphs in posts 203, 198, 174 and 3375 are now heading blocks, one level under the heading above them (h3, or h4 under an h3), wording unchanged, saved through WordPress (revisions kept; backup `post-label-headings-test-20261218.json`); no level skips. Post 166 left as written (owner's own post, 17 Dec). None left in 135.
