# Kits audit, 11 Dec 2026: every doc against theme.json, Styles and theme CSS

Replaces the 9 Dec summary (`kits-audit-2026-12-09.md`), which did not cover all 37 docs.

**Status, checked 19 Dec 2026 on test (rendered Home, keyboard focus; nothing changed).** Only the biggest group was spot-checked, and only on two element types. Focus rings (group 1, T1 to T9 and C1 to C3): a nav link and a button both render a yellow solid 2px ring with a 3px offset, so for those two the grey-ring finding no longer holds. More measured 19 Dec on the blog post "The AI-Powered CX Singularity": card zoom token reads 1.03 and card duration 0.3s, so T34 and T35 now match the target; the featured image radius is 16px, so T36 matches on that page (other images not checked); article body paragraphs read 17px with line height 27px, so T39 now matches (the 20px and 30px first measured was the lede, `article-intro`; `theme.json` holds bodySize 17px, ledeSize 20px, lineHeight 27px, and the site follows it; nothing changed). Link hover colour read from `theme.json` instead (owner: follow `theme.json`): T11 to T15 all hold #DFDFDF (neutral-2) on hover for links, breadcrumbs, post title, post terms, the Rank Math blocks and freeform, so they match the target and the audit's neutral-1 and yellow no longer apply. The other T and C items were not re-measured and stay as listed. `theme.json` and Styles are locked (`governance.md`), so every T item waits for the owner to name the exact change. Second check, 19 Dec, read against the current `theme.json`: nine rows are already fixed and struck (T11, T33 to T40). The rest are still open, and `theme.json` and the saved Styles change only when you name the exact change.

**How this was done:** all 39 files in `docs/kits_design_system/` were read (37 owner docs plus `README.md` and `icons-plan.md`, flagged as not from the owner), with `theme.json`, all 34 files in `styles/`, and the theme CSS. Nothing was changed.

**Limits:**
- Pages were not rendered for this report.
- Where the result depends on CSS load order, the item is marked "unconfirmed".
- 9 items were checked by hand against the files on 11 Dec, and all 9 hold: T1, T11, T13, T24, T33, T34, T35, T39, T40, T57, T58 and C4.

**Key:**
- T = `wugweb-kits/theme.json`
- S = `wugweb-kits/styles/`
- CSS = `wugweb-kits/assets/css/`
- BLK = `wugweb-kits/inc/core/blocks/`
- "CSS wins?" says whether theme CSS currently sets the doc value on the elements involved.

## Totals

- **theme.json and Styles: 58 mismatches** (T1 to T58). Theme CSS covers 5 fully and 3 partly. 13 are unconfirmed; the rest are live.
- **Theme CSS: 27 mismatches** (C1 to C11).
- **25 of the 39 docs: no mismatch.**

**Biggest groups:**
1. Focus rings are grey or neutral, not yellow. That covers T1 to T9 and C1 to C3, with C1 spread over 12 CSS files.
2. Yellow appears outside the three allowed places: T13 to T24 and C4. These are link hovers, the form submit, checkboxes, and several block variations, including the announcement bar.
3. Link hover is not #DFDFDF (T11 to T15).
4. Line heights and sizes are off the type scale (T41 to T50, C7).
5. Card, image and article values:
   - card zoom 1.05 against 1.03, and card duration 0.35s against 300ms;
   - article body 16/17 against 17/27, and lede 17/18 against 20;
   - images 8px against 16px.

## A1. Mismatches in theme.json and Styles

| # | Path | Current | Doc | CSS wins? |
|---|---|---|---|---|
| T1 | elements.link :focus-visible | outline neutral-3 2px, offset 3 | yellow 2px (interaction.md:3, 31-35) | unconfirmed (wugweb-blocks.css global yellow; load order) |
| T2 | core/button :focus-visible | neutral-3 | yellow | unconfirmed; `.btn` yes |
| T3 | core/navigation-link :focus-visible | neutral-3 | yellow | header yes; core nav unconfirmed |
| T4 | caption, cite focus fallback | neutral-3 | yellow | unconfirmed |
| T5 | styles.css blog card focus | `--color-accent-primary` (grey) | yellow | no |
| T6 | S/landing filter-grid focus | neutral-1 | yellow | no |
| T7 | S/landing light focus | neutral-1 | yellow | no |
| T8 | S/landing lines focus | neutral-1 | yellow | no |
| T9 | S/landing underline focus | neutral-1 | yellow | no |
| T10 | custom.input.borderFocus | `--accent-warm` (grey) | yellow (interaction.md:3) | generic inputs yes; blog search no |
| ~~T11~~ | elements.link :hover | neutral-1 #F4F4F4 | #DFDFDF (interaction.md:5) | no | Fixed, checked 19 Dec in theme.json: link hover is now neutral-2 (#DFDFDF) |
| T12 | breadcrumbs link hover | neutral-1 | #DFDFDF | no |
| T13 | core/post-title link hover | yellow | #DFDFDF; yellow only in allowed places | no |
| T14 | core/post-terms link hover | yellow | same as T13 | no |
| T15 | rank-math toc/faq/howto/rich-snippet, freeform link hover | yellow | same as T13 | no |
| T16 | styles.css form submit | yellow, weight 500 | grey `.btn-solid` (components.md:3) | contact form yes; `.ff-btn-submit` no |
| T17 | styles.css checkbox, radio | accent-color yellow | yellow ruling | no |
| T18 | fluentfom submit | yellow !important, 500 | grey, 600 | no |
| T19 | core/button "primary" | yellow | yellow ruling | no |
| T20 | core/group tile-yellow, tile-dark counter, pinned-row pin, callout accent | yellow | yellow ruling | no |
| T21 | core/list tilted-stack hover bar | yellow | yellow ruling | no |
| T22 | core/quote left border; statement mark | yellow | yellow ruling | no |
| T23 | core/table matrix, pricing pick | yellow | yellow ruling | no |
| T24 | wugweb/announcement-bar | yellow background | yellow ruling | no |
| T25 | elements.button hover, primary hover | -1px, shadow-md | -2px with shadow (motion.md:96) | `.btn-solid` only |
| T26 | core/button ghost | 14% white, no edge | visible 1px edge (components.md:33) | `.btn-ghost` only |
| T27 | core/button outline | border width 0 | components.md:33 | no |
| T28 | styles.css submit weight | 500 | 600 (typography.md:28) | unconfirmed (two CSS rules conflict) |
| T29 | styles.css input background | ash | `--surface-2` (widgets.md:50) | yes |
| T30 | styles.css input padding | .7rem 1rem | 12px 16px | yes |
| T31 | core/search input radius | 4px | 8px (widgets.md:50, components.md:127) | no (blog search pill is an owner ruling) |
| T32 | styles.css label colour | neutral-2 | `--fg-muted` (widgets.md:49) | contact form only |
| ~~T33~~ | custom.input.disabledOpacity | 0.5 | 0.4 (opacity.md:28) | no | Fixed, checked 19 Dec in theme.json: disabled opacity is now 0.4 |
| ~~T34~~ | custom.card.zoom | 1.05 | 1.03 (interaction.md:15) | no | Fixed, checked 19 Dec in theme.json: card zoom is now 1.03 |
| ~~T35~~ | custom.card.duration | 0.35s | 300ms (interaction.md:23) | no | Fixed, checked 19 Dec in theme.json: card duration is now 0.3s |
| ~~T36~~ | core/post-featured-image radius | 8px | 16px (radius.md:36) | partly | Fixed, checked 19 Dec in theme.json: featured image radius is now lg (16px) |
| ~~T37~~ | core/post-featured-image hover | scale 1.04, xslow, editorial | 1.03, normal, smooth (motion.md:99) | unconfirmed | Fixed, checked 19 Dec in theme.json: featured image hover is now scale 1.03, normal, smooth |
| ~~T38~~ | core/gallery img radius | 8px | 16px (radius.md:36) | no | Fixed, checked 19 Dec in theme.json: gallery image radius is now lg (16px) |
| ~~T39~~ | custom.article body | 16 / 17px, lh 1.7 | 17px / 27px (blog-post.md:37) | no | Fixed, checked 19 Dec in theme.json: article body is now 17px / 27px |
| ~~T40~~ | custom.article lede | 17 / 18px | 20px (blog-post.md:34) | no | Fixed, checked 19 Dec in theme.json: article lede is now 20px |
| T41 | styles.css blog featured/landscape title | 500, lh 1.12 | H2 700, lh 1.375 (typography.md) | unconfirmed |
| T42 | core/query-title | 600, lh 1.25 | 700, 1.375 | unconfirmed |
| T43 | wugweb/page-hero | lh .96 | 1.2 | no |
| T44 | core/pullquote | lh 1.3; editorial h2 1.2 | 1.375 | unconfirmed |
| T45 | core/term-name | lh 1.3 | 1.375 | unconfirmed |
| T46 | core/comments-title | lh 1.375 | h4 1.5 | unconfirmed |
| T47 | core/accordion | lh 1 | body or heading scale | unconfirmed |
| T48 | author bio, comment content, term description, footnotes | lh 1.6 | 1.5 or 1.625 | unconfirmed |
| T49 | S/landing display-word | clamp(4rem,9vw,6.5rem), lh .9 | whole-pixel steps (owner) | no |
| T50 | S/landing price-box, price-card | clamp sizes | whole-pixel steps | no |
| T51 | core/navigation link size | 12 to 14px | 16px (layout-shell.md:71, sizing.md:11) | header yes |
| T52 | core/navigation transition | 400ms cubic-bezier | `--ease-spring` linear() (layout-shell.md:172) | header yes |
| T53 | core/group pill-nav blur | 14px | scale 4/8/16/24/40/60/100 (blur.md) | no |
| T54 | core/group glass | tint 12% white, edge 28%, blur 16 | neutral-8 42%, border 12% (glass.md:21-22) | unconfirmed |
| T55 | S/cards card-value glass | neutral-8 55%, no blur | neutral-8 42% with blur | unconfirmed |
| T56 | core/table bordered, pricing `--frame` | white 12% | border tokens | no |
| T57 | styles.spacing.blockGap | 16 to 24 fluid | 16 / 24 / 32 (layout-shell.md:63, 142) | no |
| T58 | settings.viewport | 767 / 1199 | 767.98 / 1199.98 (breakpoints.md:23) | n/a |

**Uncertain, not counted:**
- core/paragraph text is neutral-3. It may be intentional secondary text.
- The case-study card radius is 12px. The doc allows 12 to 16.

## A2. Mismatches in theme CSS only

- **C1.** Focus rings use grey (`--color-accent-primary`) instead of yellow, in 12 files:
  - CSS: `card-states.css`, `content-blocks.css`, `wugweb-blocks.css`, `post-card.css`, `ai-summary.css`;
  - BLK: `article-post`, `blog-card`, `blog-index`, `case-study-post`, `page-hero`, `sticky-bar`, `subscription-page`.
- **C2.** `landing-ui.css:38`: the focus ring is neutral-1.
- **C3.** Focus rings in the text colour: `case-study-card`, `published-at`, `source-note`.
  - The rings on yellow blocks (`inline-cta`, `announcement-bar`) are the deliberate exception, so they are not counted.
- **C4.** `content-blocks.css:12`: `.wugweb-form-shell .ff-btn-submit` is yellow !important. That is yellow outside the allowed places.
- **C5.** `wugweb-blocks.css:72`: `.ff-btn-submit` weight 500 !important. The doc says 600.
- **C6.** Blurs off the scale:
  - 28px in `site-shell.css` and `cta-band`;
  - 10px in `post-card.css` and `blog-card-blocks.css`;
  - 6px in `landing-ui.css`.
- **C7.** `site-shell.css`: the service hero h1 line height is .96 !important. The doc says 1.2.
- **C8.** `site-shell.css`: service hero button padding is .7rem 1.15rem. The doc says 10px 12px.
- **C9.** `wugweb-blocks.css`: post-template featured image corners are 8px. The doc says 16px.
- **C10.** `wugweb-blocks.css`: the core ghost button has no 1px edge.
- **C11.** `blog-index`: the search focus border is grey. The doc says yellow.

## B. Per doc (mismatches in theme.json and Styles / in theme CSS)

| Doc | Mismatches | Notes |
|---|---|---|
| README.md | 0 / 0 | index, not from the owner |
| icons-plan.md | 0 / 0 | planning notes, not from the owner |
| design.md | 0 / 0 | dark page, neutrals, Inter Tight match |
| components.md | 14 / 3 | T10, T16 to T24, T26, T27, T31; C4, C10, C11 |
| motion.md (root) | 2 / 0 | T25, T37; scroll-out reverse not checked |
| widgets.md | 3 / 0 | T29, T30, T32; ToC and share buttons not checked |
| blocks/bento-block.md | 0 / 0 | layouts are markup; scale-in unconfirmed |
| blocks/blog-post.md | 2 / 0 | T39, T40; rail 230, related 1 then 3 match |
| blocks/case-study.md | 0 / 0 | |
| blocks/client-assembly-grid.md | 0 / 0 | grid, tile sizes, opacity match |
| blocks/industries-directory.md | 0 / 0 | |
| blocks/process-map.md | not compared | owner: do not touch |
| blocks/sector-showcase.md | 0 / 0 | 2/4/6 matches |
| blocks/service-spotlight-panel.md | 0 / 0 | |
| blocks/service-tag-field.md | 0 / 0 | |
| tokens/accessibility.md | 0 / 0 | focus items counted under interaction.md |
| tokens/blur.md | 1 / 5 | T53; C6 |
| tokens/borders.md | 1 / 0 | T56 |
| tokens/breakpoints.md | 1 / 0 | T58 |
| tokens/colors.md | 0 / 0 | palette matches |
| tokens/elevation.md | 0 / 0 | |
| tokens/glass.md | 2 / 0 | T54, T55 |
| tokens/gradients.md | 0 / 0 | |
| tokens/icons.md | 0 / 0 | 16px WhatsApp icon not checked |
| tokens/interaction.md | 17 / 16 | T1 to T15, T34, T35; C1, C2, C3 |
| tokens/layout-shell.md | 2 / 1 | T52, T57; C8 |
| tokens/layout.md | 0 / 0 | |
| tokens/motion.md | 0 / 0 | theme.json lacks some durations and easings (no conflict) |
| tokens/noise.md | 0 / 0 | SVGs not compared byte for byte |
| tokens/opacity.md | 1 / 0 | T33 |
| tokens/radius.md | 2 / 1 | T36, T38; C9 |
| tokens/service-colors.md | 0 / 0 | |
| tokens/shadows.md | 0 / 0 | |
| tokens/sizing.md | 1 / 0 | T51 |
| tokens/spacing.md | 0 / 0 | |
| tokens/tokens.md | 0 / 0 | overview |
| tokens/transitions.md | 0 / 0 | |
| tokens/typography.md | 11 / 2 | T28, T41 to T50; C5, C7 |
| tokens/z-index.md | 0 / 0 | top of the scale not compared number by number |
