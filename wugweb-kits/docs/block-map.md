# Block map (test.wugweb.com, 8 Dec 2026; usage recounted 18 Dec 2026)

Source: the theme repo (`inc/core/blocks/<group>/*/block.json`, `templates`, `parts`, `patterns`, `functions.php`, `styles`) and the live database and block registry on test, read on 8 Dec 2026 with read-only WP-CLI (`wp db query`, `wp eval` reads). WordPress 7.1.5. Nothing was written on the server.

Status, 18 Dec 2026: the 8 Dec verdicts and proposed names are struck: superseded by the owner's ruling to keep all 63 blocks (18 Dec). Names in use are the registered block titles (`governance.md`, theme inventory).

**Recount, 18 Dec 2026:** the T, P, Pat, DB live and DB draft columns were counted again from the theme files and the test database (read only). DB columns: published or draft rows by post type, plus saved patterns ("synced", with their IDs). Names, verdicts, the Code column and the sections below the usage tables are still the 8 Dec reading; verdicts are the 8 Dec proposal, not decisions. The Framer case study template is gone (removed 18 Dec), and the page hero block is no longer used anywhere (heroes are core blocks since 17 and 18 Dec).

How usage was counted:

- **Files:** a block counts when `wp:wugweb/<slug>` is followed by a space or `/`, so `blog-card` does not count `blog-cards`. macOS `._` files are skipped.
- **Database:** published rows (`post_status = publish`) whose content holds the block, by post type. Draft rows are listed apart because they are not live. Revisions and trash are left out.
- **Templates and parts in the database:** none. `wp_template` and `wp_template_part` hold 0 rows, so every template and part is served from the theme files.
- **Code:** some blocks are printed by other blocks or hooks (`render_block`, `do_blocks`). Those are listed under "Code", because that is reuse too.
- **Not measured:** how each block behaves at @375, @768 and @1200 (only the steps in its CSS are listed), and states kept in shared CSS files (`inc/core/assets/*.css`, `assets/css/*`) rather than the block's own `style.css`.

## Owner's model

tokens > styles (`theme.json`, Site Editor › Styles) > block > (bigger block) or pattern > section > template > page.

- **Component = block.** A block is justified only when it is reused: in 2 or more places, or clearly meant to be. One-off things are patterns or plain core blocks, not custom blocks.
- A **card block** is one item: one card, one client, one industry, one tool, one platform. It carries variations, states, CSS and breakpoint behaviour. A grid of cards is a **pattern**: a `<div>` arrangement, usually a Query Loop or Terms Query, with no landmark of its own.
- **Hero block plus its items = the Hero section**, with variations by page type. Hero variations change the schema, so they are variations, not patterns.
- **Marketing group** holds the CTA blocks: Yellow CTA, Service mid CTA, Inline CTA.
- Names: `<Block>_<Variation>`; a state is `<Block>_<Variation> / <State>`. Breakpoint behaviour is labelled @375, @768, @1200. Standard names are used unless the thing is custom.
- Static agency site: keep it simple. Inline bits become blocks or schema only when the owner sees heavy use.
- Primary blocks, patterns and templates get locked (`lock: {move, remove}`) once settled.

Layers used in the tables: **block** (one item or one control), **bigger block** (a block that holds other blocks or several parts and pulls data), **should be pattern** (a grid or arrangement that core blocks can build), **should be section part** (a page band or page body, used on one page or one page type).

## Measured shape

| What | Count |
|---|---|
| Wugweb block folders | 63; all 63 registered on test (62 from `inc/core/bootstrap.php`, `read-time` from `inc/core/includes/block-bindings.php`) |
| Hidden from the inserter | 1 (`case-study-card`) |
| Core blocks registered on test | 116 |
| Block styles on wugweb blocks | `blog-card` 5 in block.json (4 also in PHP), `editorial-card` 5, `portfolio-card` 3, `media-card` 4, `stat-card` 2, `article-post` 2, `client-card`, `industry-card`, `team-card`, `testimonial-card` 1 each (Default only); `case-study-post` 5 JSON styles in `styles/case-study`. The other 52 blocks have none |
| Styles on `core/group` | 30 from `register_block_style` (live registry) plus 22 JSON styles in `styles/` = 52. The earlier note said 50; the gap is not resolved |
| Verdicts | keep all 63 (owner, 18 Dec 2026). The 8 Dec proposal (keep 26, merge 8, turn into pattern 19, retire 10) is dropped; the per-block verdicts below are kept only as its record |
| Used in no template, part, pattern file, database row or code path | 18 Dec: `announcement-bar`, `case-study-card`, `client-card`, `industry-card`, `page-hero`, `reviews-page`, `service-hero-metrics`, `service-mid-cta`, `source-note`, `testimonial-card`; `service-page` is not rendered but feeds `inc/seo-engine.php` |
| Used only in saved pattern files or draft rows (nothing live) | 18 Dec: `article-meta-toc`, `blog-cards`, `case-study-brief-matrix`, `chart`, `copyright-year`, `editorial-card`, `impact-page`, `overlay`, `pillar-scope`, `read-time`, `subscription-page` |
| Live synced patterns placed on no live page | 534 `wugweb-blog-teaser` (Recent Blog Posts), 3012 `toolkit-tool-groups-experience` (Toolkit Grid), 3013 `accordion-faq-questions` (FAQ List) |
| Own `style.css` files measured | 56 of 63 (`read-time` and `service-tools` have none; `blog-cards`, `case-studies-grid`, `copyright-year`, `service-page`, `service-related-work` hold under 60 bytes of CSS after comments) |
| Raw hex colours in own CSS | 2, both in `subscription-page` |
| Raw px literals in own CSS (outside query lines) | 508 in 44 files; largest `article-post` 122, `subscription-page` 57, `blog-card` 28 |
| Own CSS files that step off the shell (anything but 767/768 and 1199/1200) | 33 of the 56 measured: see Breakpoints |

Correction to the earlier list of blocks "used nowhere": `cookie-consent` is printed on every page from `wp_footer` (`inc/core/includes/global-sections.php`), and `service-page` is not rendered anywhere but feeds `inc/seo-engine.php`. Counts that said "synced" for `page-hero` (13), `portfolio-card`, `blog-card` and `read-time` are draft synced patterns, not live ones.

## The map, per block

### Usage and verdict

Columns: **T** templates/*.html, **P** parts/*.html, **Pat** patterns/**/*.php (files, with block count where higher), **DB live** published rows on test, **DB draft** draft rows (not live), **Code** other blocks or hooks that render it.


#### Cards (`wugweb-cards`, 10)

| Block | Title | Layer now | T | P | Pat | DB live | DB draft | Code | Verdict |
|---|---|---|---|---|---|---|---|---|---|
| `wugweb/blog-card` | Card · Blog post | block | 0 | 0 | 1: saved/blog-card | 0 | 1 synced (519) | Blog index, Blog cards, Editorial card | ~~keep as block (survivor for Editorial card)~~ |
| `wugweb/case-study-card` | Portfolio card (old, use Portfolio card) | block (hidden) | 0 | 0 | 0 | 0 | 0 | none | ~~merge into Portfolio card (already prints it); retire after one release~~ |
| `wugweb/client-card` | Card · Client logo | block | 0 | 0 | 0 | 0 | 0 | none | ~~keep as block (the item for Clients_Wall and Clients_Marquee; shares the logo helper with Client logos)~~ |
| `wugweb/editorial-card` | Card · Blog post (alias) | block | 0 | 0 | 1: saved/wugweb-editorial-card | 0 | 1 synced (549) | none | ~~merge into Blog card (alias, renders through it)~~ |
| `wugweb/industry-card` | Card · Industry | block | 0 | 0 | 0 | 0 | 0 | none | ~~keep as block (the item for Industries_Grid and Industries_Directory)~~ |
| `wugweb/media-card` | Card · Media (image + text) | block | 0 | 0 | 4 (15 uses): cards/media-card-grid ×4, cards/media-card-list ×3, cards/team-media-list ×4, +1 more | 0 | 0 | Article post, Blog cards | ~~keep as block~~ |
| `wugweb/portfolio-card` | Portfolio card | block | 0 | 1: case-study-loop | 4 (6 uses): cards/work-card-variants ×3, cards/work-cards-grid, cards/work-cards-row-list, +1 more | 0 | 1 synced (520) | Work index, Portfolio grid, Service related work, Case study post, Case study card | ~~keep as block (survivor for Case study card)~~ |
| `wugweb/stat-card` | Card · Stat | block | 0 | 0 | 2 (8 uses): saved/stats-counter-dark ×4, saved/values-section ×4 | 1 synced (663) | 2 synced (662, 664) | none | ~~keep as block: Data card~~ |
| `wugweb/team-card` | Card · Team member | block | 0 | 0 | 0 | 1 synced (665) | 0 | none | ~~keep as block~~ |
| `wugweb/testimonial-card` | Card · Testimonial | block | 0 | 0 | 0 | 0 | 0 | none | ~~retire (unused). Revive only as the item of a Reviews pattern~~ |

#### Layout (`wugweb-layout`, 11)

| Block | Title | Layer now | T | P | Pat | DB live | DB draft | Code | Verdict |
|---|---|---|---|---|---|---|---|---|---|
| `wugweb/announcement-bar` | Announcement bar | block | 0 | 0 | 0 | 0 | 0 | none | ~~retire (unused). If kept, move to Marketing~~ |
| `wugweb/copyright-year` | Wugweb Copyright Year | block | 0 | 0 | 1: saved/wugweb-copyright-year | 0 | 1 synced (556) | none | ~~retire (unused: footer does not use it; saved pattern and 1 draft only)~~ |
| `wugweb/cta-band` | Yellow CTA Box | block | 0 | 1: footer | 1: saved/yellow-cta-box | 7 page | 1 synced (568) | global-sections filter | ~~keep as block: Marketing, Yellow CTA~~ |
| `wugweb/hero-section` | Hero Section | bigger block | 0 | 0 | 1: saved/wugweb-hero | 1 page | 1 synced (528) | none | ~~merge into Hero (`page-hero`) as Hero_Home~~ |
| `wugweb/intro-statement` | Team Statement | should be pattern | 0 | 0 | 1: saved/wugweb-team-statement | 1 page | 1 synced (529) | none | ~~turn into pattern: Home_Intro (Heading, Paragraph, Tag_Chip)~~ |
| `wugweb/marquee` | Wugweb Logo Marquee | should be pattern | 0 | 0 | 2: saved/partners-logo-marquee, saved/wugweb-marquee | 1 page | 1 synced (558) | none | ~~turn into pattern: Clients_Marquee (Client card_Marquee in a pauseable row)~~ |
| `wugweb/page-hero` | Page Hero | bigger block | 0 | 0 | 0 | 0 | 0 | none | ~~keep as block: Hero (survivor of the Hero cluster)~~ |
| `wugweb/pillar-scope` | Wugweb 6-Pillar Switcher & Scope Selector | block | 0 | 0 | 1: saved/wugweb-pillar-scope | 0 | 1 synced (566) | none | ~~retire (unused: saved pattern and 1 draft only)~~ |
| `wugweb/read-time` | Wugweb Read Time | block | 0 | 0 | 1: saved/wugweb-read-time | 0 | 1 synced (555) | none | ~~merge into core Time to Read~~ |
| `wugweb/section-intro` | Section Intro | should be pattern | 0 | 0 | 2: sections/intro-why, sections/intro | 1 page | 0 | none | ~~turn into pattern: Intro_Default, Intro_Why (Group, Heading, Paragraph)~~ |
| `wugweb/sticky-bar` | Sticky mobile bar | block | 5: single-blog-4, single-blog-5, single-research, +2 more | 0 | 0 | 0 | 0 | none | ~~keep as block (5 templates); candidate for Marketing~~ |

#### Content (`wugweb-content`, 6)

| Block | Title | Layer now | T | P | Pat | DB live | DB draft | Code | Verdict |
|---|---|---|---|---|---|---|---|---|---|
| `wugweb/about-section` | About Section | should be pattern | 0 | 0 | 0 | 3 page | 0 | none | ~~turn into pattern: About_Culture and About_Reviews teaser. Its stats band hand-copies Data card markup; use Data card~~ |
| `wugweb/clients-served` | Client Logos | should be pattern | 0 | 0 | 0 | 6 page, 1 synced (532) | 0 | none | ~~turn into pattern: Clients_Wall (Terms Query + Client card)~~ |
| `wugweb/faq-list` | FAQ List | block | 0 | 0 | 1: saved/wugweb-faq-accordion | 16 page, 1 synced (3013) | 1 synced (535) | Service page | ~~merge into FAQ (core/accordion, variation faq)~~ |
| `wugweb/industries-directory` | Industries Directory | should be section part | 0 | 0 | 1: pages/industries-directory | 1 page | 0 | none | ~~turn into pattern: Industries_Directory (Terms Query + Industry card)~~ |
| `wugweb/industries-served` | Industries Served | should be pattern | 0 | 1: global-sections | 0 | 6 page, 1 synced (533) | 0 | global-sections filter | ~~turn into pattern: Industries_Grid (Terms Query + Industry card). The per-service sector filter needs a query filter~~ |
| `wugweb/taxonomy-filter` | Wugweb Taxonomy Filter | block | 2 (4 uses): taxonomy-discipline ×2, taxonomy-industry ×2 | 0 | 1: saved/wugweb-taxonomy-filter | 0 | 1 synced (557) | none | ~~keep as block: Filter bar~~ |

#### Blog and work (`wugweb-blog-work`, 14)

| Block | Title | Layer now | T | P | Pat | DB live | DB draft | Code | Verdict |
|---|---|---|---|---|---|---|---|---|---|
| `wugweb/article-meta-toc` | Article Meta & Contents | block | 0 | 0 | 1: saved/wugweb-article-meta-toc | 0 | 1 synced (552) | none | ~~merge into Article post (its body already has the contents rail); later core Table of Contents~~ |
| `wugweb/article-post` | Article Post | bigger block | 5 (10 uses): single-blog-4 ×2, single-blog-5 ×2, single-research ×2, +2 more | 0 | 1: pages/article-post | 0 | 0 | none | ~~keep as block (5 templates). Hero part moves to Hero_Blog post~~ |
| `wugweb/article-share-newsletter` | Article Share & Newsletter | bigger block | 0 | 0 | 1: saved/wugweb-article-share-newsletter | 0 | 1 synced (553) | Article post (every post) | ~~keep as block, split into Share and Newsletter (two jobs in one)~~ |
| `wugweb/blog-cards` | Blog Cards (slot) | should be pattern | 0 | 0 | 1: pages/blog-mosaic | 0 | 0 | none | ~~turn into pattern: Blog_Mosaic (Query Loop + Blog card)~~ |
| `wugweb/blog-index` | Blog Index | should be section part | 0 | 0 | 2: pages/blog-index, pages/blog-page | 1 page | 0 | none | ~~turn into pattern: Blog_Index (Filter bar + Query Loop + Blog card)~~ |
| `wugweb/case-studies-grid` | Portfolio Grid | should be pattern | 0 | 0 | 1: saved/wugweb-portfolio-grid | 7 page | 1 synced (531) | none | ~~turn into pattern: Portfolio_Grid (Query Loop + Portfolio card)~~ |
| `wugweb/case-study-brief-matrix` | Case Study Brief Matrix | block | 0 | 0 | 1: saved/wugweb-case-study-brief-matrix | 0 | 1 synced (551) | none | ~~retire (unused: saved pattern file and 1 draft only)~~ |
| `wugweb/case-study-post` | Case Study Post | bigger block | 6 (15 uses): case-study-centred ×3, case-study-cover-first ×2, case-study-reverse ×3, +3 more | 0 | 1: pages/case-study-post | 0 | 0 | none | ~~keep as block (6 templates). Hero part moves to Hero_Case study~~ |
| `wugweb/inline-cta` | Inline CTA card | block | 0 | 0 | 1: sections/article-inline-cta | 1 page | 0 | none | ~~keep as block: Marketing, Inline CTA~~ |
| `wugweb/post-cross-sell-rail` | Post Cross-Sell Rail | should be pattern | 5: single-blog-4, single-blog-5, single-research, +2 more | 0 | 1: saved/wugweb-post-cross-sell-rail | 0 | 1 synced (554) | none | ~~turn into pattern: Blog_Related (three Blog cards, same category first)~~ |
| `wugweb/published-at` | Also Published On | block | 5: single-blog-4, single-blog-5, single-research, +2 more | 1: case-study-more | 0 | 0 | 0 | none | ~~keep as block (12 templates); split into Platform card item plus the Also published on pattern~~ |
| `wugweb/recent-thoughts` | Recent Blog Posts | should be pattern | 0 | 1: global-sections | 0 | 8 page, 1 synced (534) | 0 | Service page, global-sections filter | ~~turn into pattern: Blog_Latest (Query Loop + Blog card)~~ |
| `wugweb/source-note` | Source | block | 0 | 0 | 0 | 0 | 0 | none | ~~retire (unused)~~ |
| `wugweb/work-index` | Work Index | should be section part | 1: archive-case_study | 0 | 2: pages/work-index, pages/work-page | 1 page | 0 | none | ~~turn into pattern: Portfolio_Index (Filter bar + Query Loop + Portfolio card)~~ |

#### Services (`wugweb-service`, 12)

| Block | Title | Layer now | T | P | Pat | DB live | DB draft | Code | Verdict |
|---|---|---|---|---|---|---|---|---|---|
| `wugweb/capability-showcase` | Capability Showcase | should be section part | 0 | 0 | 1: saved/wugweb-capability-showcase | 6 page | 1 synced (563) | none | ~~keep as block (6 service pages, pillar data)~~ |
| `wugweb/framework-loop` | Framework Loop | should be section part | 0 | 0 | 1: saved/wugweb-framework-loop | 5 page | 1 synced (561) | none | ~~keep as block (6 service pages, pillar data)~~ |
| `wugweb/process-timeline` | Process Timeline | should be section part | 0 | 0 | 1: saved/wugweb-process-timeline | 7 page | 1 synced (560) | none | ~~keep as block (7 pages, pillar data)~~ |
| `wugweb/service-hero-metrics` | Service Hero Metrics | should be section part | 0 | 0 | 0 | 0 | 0 | none | ~~retire (unused); its job is Hero_Service, its stats are Data cards~~ |
| `wugweb/service-impact-bento` | Service Impact Bento | should be section part | 0 | 0 | 1: saved/wugweb-service-impact-bento | 8 page | 1 synced (559) | none | ~~keep as block (8 pages)~~ |
| `wugweb/service-mid-cta` | Service Mid Cta | block | 0 | 0 | 0 | 0 | 0 | none | ~~keep as block: Marketing, Service mid CTA. Unused today: place it or retire it~~ |
| `wugweb/service-page` | Service Page | should be section part | 0 | 0 | 0 | 0 | 0 | none | ~~retire (unused; service pages are built from separate blocks)~~ |
| `wugweb/service-related-work` | Service Related Work | should be pattern | 0 | 0 | 1: sections/service-related-work | 0 | 0 | Service page | ~~turn into pattern: Portfolio_Related (Query Loop + Portfolio card, by pillar)~~ |
| `wugweb/service-stack` | Service Stack | should be section part | 0 | 0 | 1: sections/service-stack | 1 page | 0 | none | ~~turn into pattern (one page): core Tabs + Group + Portfolio card~~ |
| `wugweb/service-tags` | Service Tags | should be pattern | 0 | 0 | 1: saved/wugweb-services-teaser | 1 page | 1 synced (530) | none | ~~turn into pattern (one page): Services_Teaser with Tag_Chip~~ |
| `wugweb/service-tools` | Service Tool Stack | bigger block | 0 | 0 | 0 | 6 page | 0 | none | ~~keep as block (6 pages), survivor of the Tool cluster: Tool card item plus Tool grid pattern~~ |
| `wugweb/toolkit-grid` | Toolkit Grid | bigger block | 0 | 0 | 0 | 1 synced (3012) | 0 | none | ~~merge into Service tools (Tool card)~~ |

#### Pages (`wugweb-pages`, 7)

| Block | Title | Layer now | T | P | Pat | DB live | DB draft | Code | Verdict |
|---|---|---|---|---|---|---|---|---|---|
| `wugweb/contact-form` | Contact Form | bigger block | 0 | 0 | 2: saved/wugweb-form-shell, sections/form-shell | 1 page | 1 synced (511) | none | ~~keep as block (no core form block; survivor for Form status)~~ |
| `wugweb/form-status` | Form Status | block | 0 | 0 | 0 | 2 page | 0 | none | ~~merge into Contact form (its success and error states)~~ |
| `wugweb/impact-page` | Impact Page | should be pattern | 0 | 0 | 0 | 0 | 1 page | none | ~~retire (only on draft page impact-old; live /impact/ does not use it)~~ |
| `wugweb/legal-hub` | Legal Hub | should be section part | 0 | 0 | 1: pages/legal-hub | 4 page | 0 | none | ~~turn into pattern (or a Legal page template): breadcrumb, title, date, legal nav~~ |
| `wugweb/reviews-page` | Reviews Page | should be section part | 0 | 0 | 0 | 0 | 0 | none | ~~turn into pattern: Reviews_Platforms, Reviews_Employees, Reviews_Recognition~~ |
| `wugweb/sitemap-index` | Sitemap Index | should be section part | 0 | 0 | 1 (3 uses): pages/sitemap-index ×3 | 1 page | 0 | none | ~~turn into pattern (one page): Page List and Query Loops~~ |
| `wugweb/subscription-page` | Subscription Page | should be pattern | 0 | 0 | 1: pages/subscription-page | 0 | 1 page | none | ~~retire (only on draft page subscription-old; live /subscription/ does not use it)~~ |

#### Charts (`wugweb-charts`, 1)

| Block | Title | Layer now | T | P | Pat | DB live | DB draft | Code | Verdict |
|---|---|---|---|---|---|---|---|---|---|
| `wugweb/chart` | Chart / graph | block | 0 | 0 | 13: charts/area, charts/bar-h, charts/bar-v, +10 more | 0 | 0 | none | ~~keep as block (13 pattern files, one per type)~~ |

#### Overlays (`wugweb-overlays`, 2)

| Block | Title | Layer now | T | P | Pat | DB live | DB draft | Code | Verdict |
|---|---|---|---|---|---|---|---|---|---|
| `wugweb/cookie-consent` | Cookie consent | block | 0 | 0 | 0 | 0 | 0 | wp_footer on every page | ~~keep as block (printed on every page from wp_footer)~~ |
| `wugweb/overlay` | Overlay (modal / drawer) | block | 0 | 0 | 5: overlays/banner-bottom, overlays/drawer-bottom, overlays/drawer-left, +2 more | 0 | 0 | none | ~~keep as block (5 overlay patterns)~~ |

### Names, variations, states and tokens

States are the ones found as selectors in the block's own `style.css` (comments stripped). Hex and px are raw literals outside `@media` and `@container` lines. "Steps today" are the `@media` and `@container` widths in that file; the shell steps at 768 and 1200, so anything else is flagged off-shell. RM = has a `prefers-reduced-motion` rule.


#### Cards

| Block | Proposed name | Variations registered | Variant attributes | States in CSS | RM | Steps today | Hex | px |
|---|---|---|---|---|---|---|---|---|
| `blog-card` | ~~Blog card_Standard, _Row, _Featured, _Landscape left, _Landscape right~~ | Standard, Row, Featured, Landscape left, Landscape right; same four also as PHP styles (blog-card-blocks.php) and as core/group styles | none | default, hover, focus-visible | yes | 767, 768, 1024 (off-shell: 1024) | 0 | 28 |
| `case-study-card` | ~~(goes)~~ | none | layout (default related) | default, hover, focus-visible | no | 768, 1024 (off-shell: 1024) | 0 | 3 |
| `client-card` | ~~Client card_Tile, _Marquee~~ | Default | none | default, hover | yes | none | 0 | 1 |
| `editorial-card` | ~~(goes)~~ | Card, Row (compact, every width), Featured (image top, large), Landscape (image left), Landscape (image right) | none | default, hover | no | 767 | 0 | 16 |
| `industry-card` | ~~Industry card_Tile, _Sector~~ | Default | none | default, hover, focus-visible | yes | 640, 768, 1024 (off-shell: 640, 1024) | 0 | 0 |
| `media-card` | ~~Media card_Default, _Compact, _Stacked, _Wide~~ | Default, Compact, Stacked, Wide (16:9 image) | none | default, hover | no | 767 | 0 | 7 |
| `portfolio-card` | ~~Portfolio card_Grid, _Compact, _Row~~ | Portfolio card_Grid, Portfolio card_Compact, Portfolio card_Row; theme.json variations: compact, row | none | default | no | 640 (off-shell: 640) | 0 | 0 |
| `stat-card` | ~~Data card_Number, _Counter, _Dark~~ | Light (services), Dark (about counters) | none | default, hover | no | none | 0 | 0 |
| `team-card` | ~~Team card_Default~~ | Default | none | default, hover | yes | 1024 (off-shell: 1024) | 0 | 0 |
| `testimonial-card` | ~~Testimonial card_Default~~ | Default | none | default | no | 768 | 0 | 3 |

#### Layout

| Block | Proposed name | Variations registered | Variant attributes | States in CSS | RM | Steps today | Hex | px |
|---|---|---|---|---|---|---|---|---|
| `announcement-bar` | ~~Announcement bar_Default~~ | none | none | default, hover, focus-visible | yes | 1200 | 0 | 9 |
| `copyright-year` | ~~(goes)~~ | none | none | not measured: own style.css holds 32 bytes of CSS (styles live in shared files) | n/a | n/a | 0 | 0 |
| `cta-band` | ~~Yellow CTA_Default~~ | none | none | default, hover, focus-visible | yes | 767, 1024 (off-shell: 1024) | 0 | 13 |
| `hero-section` | ~~Hero_Home~~ | none | none | default, hover | no | none | 0 | 2 |
| `intro-statement` | ~~Home_Intro (pattern)~~ | none | none | default | yes | 1024 (off-shell: 1024) | 0 | 2 |
| `marquee` | ~~Clients_Marquee (pattern)~~ | none | none | default, hover | yes | none | 0 | 3 |
| `page-hero` | ~~Hero_<Page type> (13, see Hero section)~~ | none | variant: 13 (in render.php, not an enum) | default, hover, focus-visible, disabled, loading | yes | 767, 768, 1024 (off-shell: 1024) | 0 | 16 |
| `pillar-scope` | ~~(goes)~~ | none | none | default, hover | yes | none | 0 | 11 |
| `read-time` | ~~Read time_Default (core)~~ | none | none | no style.css | n/a | n/a | n/a | n/a |
| `section-intro` | ~~Intro_Default, Intro_Why (patterns)~~ | none | variant: 2 | default | no | none | 0 | 0 |
| `sticky-bar` | ~~Sticky bar_Default~~ | none | none | default, focus-visible | yes | 767 | 0 | 9 |

#### Content

| Block | Proposed name | Variations registered | Variant attributes | States in CSS | RM | Steps today | Hex | px |
|---|---|---|---|---|---|---|---|---|
| `about-section` | ~~About_Culture, About_Reviews teaser (patterns)~~ | none | section: 4 | default, hover, focus-visible | yes | 768, 1024 (off-shell: 1024) | 0 | 1 |
| `clients-served` | ~~Clients_Wall (pattern)~~ | none | none | default, hover | yes | 639, 640 (off-shell: 639, 640) | 0 | 0 |
| `faq-list` | ~~(goes); FAQ_Section, FAQ_Bare~~ | none | none | default, hover, focus-visible | yes | 768 | 0 | 2 |
| `industries-directory` | ~~Industries_Directory (pattern)~~ | none | none | default, hover | no | 640, 768, 1024 (off-shell: 640, 1024) | 0 | 1 |
| `industries-served` | ~~Industries_Grid (pattern)~~ | none | none | default, hover, focus-visible | yes | 640, 768, 1024 (off-shell: 640, 1024) | 0 | 0 |
| `taxonomy-filter` | ~~Filter bar_Chips~~ | none | taxonomy: 5 | default, hover | no | none | 0 | 0 |

#### Blog and work

| Block | Proposed name | Variations registered | Variant attributes | States in CSS | RM | Steps today | Hex | px |
|---|---|---|---|---|---|---|---|---|
| `article-meta-toc` | ~~(goes)~~ | none | none | default, hover | no | 640, 768, 1200 (off-shell: 640) | 0 | 3 |
| `article-post` | ~~Article_Hero, Article_Body, Article_More (parts); styles Article_Default, Article_Resources~~ | Default, Resources | part: 4 | default, hover, focus-visible, empty | no | 640, 767, 768, 1199, 1200 (off-shell: 640) | 0 | 122 |
| `article-share-newsletter` | ~~Share_Row and Newsletter_Inline~~ | none | none | default, hover | no | 640, 768, 1200 (off-shell: 640) | 0 | 3 |
| `blog-cards` | ~~Blog_Mosaic (pattern)~~ | none | slot (6 kinds, per description) | not measured: own style.css holds 0 bytes of CSS (styles live in shared files) | n/a | n/a | 0 | 0 |
| `blog-index` | ~~Blog_Index (pattern)~~ | none | none | default, hover, focus-visible, empty | no | 639, 767, 768, 1024 (off-shell: 639, 1024) | 0 | 13 |
| `case-studies-grid` | ~~Portfolio_Grid (pattern)~~ | none | none | not measured: own style.css holds 0 bytes of CSS (styles live in shared files) | n/a | n/a | 0 | 0 |
| `case-study-brief-matrix` | ~~(goes)~~ | none | none | default | no | 768 | 0 | 2 |
| `case-study-post` | ~~Case study_Hero, _Body, _More (parts); layouts _Bento, _Panels, _Editorial, _Showcase, _Framer~~ | 5 JSON styles in styles/case-study: Hero: Centred, Hero: Cover first, Body: Reading width, Hero: Cover left, Hero: Stacked | part: 4, layout: 6 | default, hover, focus-visible | no | 640, 767, 768, 1024 (off-shell: 640, 1024) | 0 | 18 |
| `inline-cta` | ~~Inline CTA_Dark, _Light, _Yellow~~ | none | tone: 3 | default, hover, focus-visible | no | 768 | 0 | 6 |
| `post-cross-sell-rail` | ~~Blog_Related (pattern)~~ | none | none | default | no | 640, 1200 (off-shell: 640) | 0 | 0 |
| `published-at` | ~~Platform card_Inline; Platforms_Also published on (pattern)~~ | none | none | default, hover, focus-visible | yes | none | 0 | 2 |
| `recent-thoughts` | ~~Blog_Latest (pattern)~~ | none | none | default | no | 767, 768, 1199, 1200 | 0 | 1 |
| `source-note` | ~~(goes)~~ | none | none | default, focus-visible | no | none | 0 | 2 |
| `work-index` | ~~Portfolio_Index (pattern)~~ | none | none | default, hover, empty | no | none | 0 | 1 |

#### Services

| Block | Proposed name | Variations registered | Variant attributes | States in CSS | RM | Steps today | Hex | px |
|---|---|---|---|---|---|---|---|---|
| `capability-showcase` | ~~Capability showcase_<Pillar>~~ | none | pillar: 6 | default, hover, focus-visible | yes | 639, 1200 (off-shell: 639) | 0 | 3 |
| `framework-loop` | ~~Framework loop_<Pillar>~~ | none | pillar: 6 | default, hover, focus-visible | yes | 1024 (off-shell: 1024) | 0 | 16 |
| `process-timeline` | ~~Process timeline_<Pillar>~~ | none | pillar: 6 | default, hover | yes | 640, 767, 1024 (off-shell: 640, 1024) | 0 | 11 |
| `service-hero-metrics` | ~~(goes)~~ | none | pillar: 6 | default, hover | no | 768 | 0 | 0 |
| `service-impact-bento` | ~~Impact bento_Pillar, _Why, _About~~ | none | pillar: 6, variant: 3 | default, hover, focus-visible | yes | 768, 1024 (off-shell: 1024) | 0 | 7 |
| `service-mid-cta` | ~~Service mid CTA_<Pillar>~~ | none | pillar: 6 | default, hover | no | 767, 1024 (off-shell: 1024) | 0 | 5 |
| `service-page` | ~~(goes)~~ | none | pillar: 6 | not measured: own style.css holds 40 bytes of CSS (styles live in shared files) | n/a | n/a | 0 | 0 |
| `service-related-work` | ~~Portfolio_Related (pattern)~~ | none | none | not measured: own style.css holds 0 bytes of CSS (styles live in shared files) | n/a | n/a | 0 | 0 |
| `service-stack` | ~~Services_Stack (pattern)~~ | none | none | default, hover | yes | 1023 (off-shell: 1023) | 0 | 7 |
| `service-tags` | ~~Services_Teaser (pattern)~~ | none | none | default, hover, focus-visible, loading | yes | 639, 640, 767, 1024 (off-shell: 639, 640, 1024) | 0 | 0 |
| `service-tools` | ~~Tool card_Icon, _Row; Tool grid (pattern)~~ | none | pillar: 6 | no style.css | n/a | n/a | n/a | n/a |
| `toolkit-grid` | ~~(goes)~~ | none | pillar: 6 | default, hover | no | 640 (off-shell: 640) | 0 | 1 |

#### Pages

| Block | Proposed name | Variations registered | Variant attributes | States in CSS | RM | Steps today | Hex | px |
|---|---|---|---|---|---|---|---|---|
| `contact-form` | ~~Contact form_Default; states idle, focus, invalid, submitting, success, error~~ | none | none | default, hover, focus-visible, disabled, error | yes | 640, 1024 (off-shell: 640, 1024) | 0 | 24 |
| `form-status` | ~~Contact form / Success, Contact form / Error~~ | none | none | default, focus-visible, error | no | 767, 768 | 0 | 8 |
| `impact-page` | ~~(goes)~~ | none | none | default, hover | no | 640, 768, 1024 (off-shell: 640, 1024) | 0 | 6 |
| `legal-hub` | ~~Legal_Layout (pattern or template)~~ | none | active: 4 | default, hover, focus-visible | no | 1023, 1024 (off-shell: 1023, 1024) | 0 | 4 |
| `reviews-page` | ~~Reviews_* (patterns)~~ | none | none | default, hover | no | 640 (off-shell: 640) | 0 | 3 |
| `sitemap-index` | ~~Sitemap_Columns (pattern)~~ | none | none | default, hover | no | 640, 1024 (off-shell: 640, 1024) | 0 | 0 |
| `subscription-page` | ~~(goes)~~ | none | none | default, hover | no | 640, 768, 1024 (off-shell: 640, 1024) | 2 | 57 |

#### Charts

| Block | Proposed name | Variations registered | Variant attributes | States in CSS | RM | Steps today | Hex | px |
|---|---|---|---|---|---|---|---|---|
| `chart` | ~~Chart card_Count, _Bar h, _Bar v, _Progress, _Line, _Area, _Sparkline, _Donut, _Ring, _Compare~~ | none | type: 10 | default | no | 639 (off-shell: 639) | 0 | 10 |

#### Overlays

| Block | Proposed name | Variations registered | Variant attributes | States in CSS | RM | Steps today | Hex | px |
|---|---|---|---|---|---|---|---|---|
| `cookie-consent` | ~~Cookie consent_Banner, _Preferences~~ | none | none | default, hover, focus-visible | yes | 767, 768 | 0 | 21 |
| `overlay` | ~~Overlay_Modal, _Drawer right, _Drawer left, _Drawer bottom, _Banner bottom~~ | none | layout: 5 | default, hover, focus-visible | yes | 768, 1200 | 0 | 25 |

## Hero section (Hero block plus its items)

Survivor: `wugweb/page-hero`, renamed Hero. Its 13 `variant` values live in `render.php` (a `switch`, not a block.json enum). Today four more things also draw a hero: `hero-section` (home), the hero part of `article-post` and of `case-study-post`, and the `core/group` style "Hero: Service" (`styles/heroes/hero-service.json`). `service-hero-metrics` was meant for it and is unused.

| Variation (schema) | Drawn today by | Templates | Live pages | Pattern files |
|---|---|---|---|---|
| Hero_Home (WebPage) | `hero-section` | 0 | 1 (home) | 1 (saved/wugweb-hero) |
| Hero_About (AboutPage) | `page-hero` variant `about` | 0 | 1 (about) | 1 |
| Hero_Services (CollectionPage) | `page-hero` variant `services` | 0 | 1 (services) | 1 |
| Hero_Service (Service) | Group style "Hero: Service"; `page-hero` variant `service` exists but is not live | 0 | 8 with the Group style (six service pages, impact, subscription); 0 with the variant | 1 (saved/page-hero-service-detail) |
| Hero_Work (CollectionPage) | `page-hero` variant `work` | 3 (archive-case_study, taxonomy-discipline, taxonomy-industry) | 1 (our-work) | 2 |
| Hero_Case study (CreativeWork) | `case-study-post` part `hero`; variant `case` not live | 7 (all case study templates) | 0 | 1 |
| Hero_Blog (CollectionPage) | `page-hero` variant `blog` | 4 (archive, home, index, search) | 1 (blog) | 2 |
| Hero_Blog post (BlogPosting) | `article-post` part `hero`; variant `article` not live | 5 (single templates) | 0 | 1 |
| Hero_FAQ (FAQPage, only from visible questions) | `page-hero` variant `faq` | 0 | 1 (faq) | 1 |
| Hero_Contact (ContactPage) | `page-hero` variant `contact` | 0 | 1 (contact-us) | 1 |
| Hero_Narrow (WebPage) | `page-hero` variant `narrow` | 0 | 2 (reviews, sitemap) | 1 |
| Hero_Split (WebPage) | `page-hero` variant `split` | 0 | 0 (impact and subscription use the Group style instead) | 2 |
| Hero_Legal (WebPage) | `legal-hub` title area | 0 | 4 (legal pages) | 1 |
| Hero_404 (none) | `page-hero` variant `notfound` | 1 (404) | 0 | 1 |
| Hero_Thanks (none) | `page-hero` variant `thanks` | 0 | 3 (contact-error, thank-you, offline) | 1 |

Six shapes cover all of them: Title, Title with meta, Split, Media stacked, Contact, 404. Items inside are core blocks (Title, Paragraph, Buttons, Post Terms, Date, Time to Read) plus Data card for service metrics. Each page type's schema moves out of the SEO head into its variation, with one node per type checked before release. States: default, with media, reduced motion; `page-hero` CSS also has hover, focus-visible, disabled and busy selectors. Steps today 767, 768, 1024: 1024 moves to 1200.

## Marketing group

There is no Marketing inserter category yet. The bootstrap registers `wugweb-layout`, `-content`, `-cards`, `-service`, `-blog-work`, `-charts`, `-overlays`, `-pages`, plus `wugweb`. Add `wugweb-marketing` and move these in. They stay separate custom blocks, not variations of one.

| Block | Today (category) | Used (measured) | Variations | States in CSS | Action |
|---|---|---|---|---|---|
| Yellow CTA | `wugweb/cta-band` "Yellow CTA Box" (layout) | footer part, 6 service pages, 1 pattern file, 1 draft synced; also filtered in `global-sections.php` | Yellow CTA_Default | default, hover, focus-visible, reduced motion | Move, rename. Step 1024 to 1200. Retire the Group styles "CTA split card", "Call-to-action panel" and "Service: CTA band" once checked for use |
| Service mid CTA | `wugweb/service-mid-cta` (service) | 0 | Service mid CTA_<Pillar> (6, by `pillar`) | default, hover | Move. Unused: place it on the six service pages or retire it |
| Inline CTA | `wugweb/inline-cta` "Inline CTA card" (blog and work) | 1 page (about), 1 pattern file | Inline CTA_Dark, _Light, _Yellow (by `tone`) | default, hover, focus-visible | Move, rename "Inline CTA" |
| Candidate: Sticky bar | `wugweb/sticky-bar` (layout) | 5 single templates | Sticky bar_Default | default, focus-visible, reduced motion | Move if the owner agrees: it is a CTA bar |
| Candidate: Announcement bar | `wugweb/announcement-bar` (layout) | 0 | Announcement bar_Default | default, hover, focus-visible, reduced motion | Retire, or move here if the owner wants it |

## Duplicate clusters (same role, more than one thing)

| Role | Members today | Survivor | Then |
|---|---|---|---|
| Hero | `page-hero`, `hero-section`, `service-hero-metrics`, hero parts of `article-post` and `case-study-post`, Group style "Hero: Service" (8 live pages) | Hero (`page-hero`) | Variations as in Hero section above |
| FAQ | `faq-list` (16 live pages, 1 live synced), core Accordion variation `faq` (synced 3920 on /faq/, by hand on subscription) | FAQ (core Accordion) | Move the 16 pages; `service-page` render stops printing FAQ List |
| Portfolio item | `portfolio-card`, `case-study-card` (hidden alias), Group style "Card: Case study" | Portfolio card | |
| Portfolio grids | `case-studies-grid` (home), `work-index` (our-work, archive template), `service-related-work` (six service pages), `service-stack` gallery | Patterns: Portfolio_Grid, Portfolio_Index, Portfolio_Related | All print Portfolio card already |
| Blog item | `blog-card`, `editorial-card` (alias), 4 Group styles "Blog card: *" | Blog card | |
| Blog grids | `recent-thoughts` (6 pages, global part, 1 template), `post-cross-sell-rail` (5 templates), `blog-cards` (1 pattern), `blog-index` (blog page) | Patterns: Blog_Latest, Blog_Related, Blog_Mosaic, Blog_Index | All print Blog card already |
| Logos | `clients-served` (6 pages, live synced 532 on home), `marquee` (about), `client-card` (0); one helper `wugweb_logo_tile_html()` | Client card | Patterns Clients_Wall and Clients_Marquee |
| Industries | `industries-served` (6 pages, live synced 533 on home, global part), `industries-directory` (industries), `industry-card` (0), Group style "Card: Industry" | Industry card | Patterns Industries_Grid and Industries_Directory |
| Stats | `stat-card`; the same `stat-card` markup hand-copied in `about-section` and `service-hero-metrics`; Group styles "Metric tile", "Number card, dark", "Card: Stat, light", "Service: Stats" | Data card (`stat-card`) | One markup only |
| Tools | `service-tools` (6 pages), `toolkit-grid` (live synced 3012, placed nowhere), Group style "Service: Toolkit" | `service-tools` as Tool card plus Tool grid pattern | |
| Read time | `read-time` (draft only), core Time to Read | core Time to Read | |
| Form | `contact-form`, `form-status` (contact-error, thank-you) | Contact form | Success and error become named states |
| Article meta | `article-meta-toc` (draft only), contents rail inside `article-post` | Article post (then core Table of Contents when it is registered) | |
| CTAs | `cta-band`, `service-mid-cta`, `inline-cta`, `sticky-bar`, `announcement-bar`; Group styles "CTA split card", "Call-to-action panel", "Service: CTA band" | Marketing group blocks | See Marketing group |
| Page bodies | `impact-page`, `subscription-page` (draft pages only), `reviews-page`, `legal-hub`, `sitemap-index`, `about-section`, `section-intro`, `intro-statement`, `service-tags` | none: patterns of core blocks and card blocks | Each is used on one page or one page type |

## Target card set (one item each)

| Block | Built from | Variations | States | Breakpoints today | Used (measured) | Action |
|---|---|---|---|---|---|---|
| Portfolio card | `wugweb/portfolio-card`, `wugweb_portfolio_card_block()` | Portfolio card_Grid, _Compact, _Row | default, hover, focus-visible, no media (grey); own CSS holds no state selectors, they are in shared CSS | 640 | 1 part, 4 pattern files, 1 draft synced; printed by Work index, Portfolio Grid, Service Related Work, Case Study Post, Case study card | Done. Step 640 moves to 768 |
| Blog card | `wugweb/blog-card` | Blog card_Standard, _Row, _Featured, _Landscape left, _Landscape right | default, hover, focus-visible, no image | 767, 768, 1024 | 1 pattern file, 1 draft synced; printed by Blog Index and Blog Cards | Rename "Card · Blog post" to Blog card. `editorial-card` becomes deprecated:Blog card |
| Client card | `wugweb/client-card` and `wugweb_logo_tile_html()` | Client card_Tile, _Marquee | default, hover, link, no logo | none | 0 | Make it the item in Terms Query. Clients_Wall and Clients_Marquee replace `clients-served` and `marquee` |
| Industry card | `wugweb/industry-card` (icon and name) | Industry card_Tile, _Sector (icon, sector, two industries) | default, hover, focus-visible | 640, 768, 1024 | 0 | Item for Industries_Grid and Industries_Directory |
| Platform card | new; recycles `published-at` markup and `assets/icons/publish/*.svg` | Platform card_Inline (icon and label) | default, hover, focus-visible | none | (published-at: 12 templates) | Also published on = a pattern: inline `<div>` with a label and Platform cards. No `<section>` or `<h2>` |
| Tool card | `service-tools` (tool terms) plus `toolkit-grid` (service data) | Tool card_Icon, _Row | default, hover | 640 (toolkit-grid) | service-tools 6 live pages; toolkit-grid 1 live synced placed on no page | Tool card = one tool. Tool grid = the pattern (Terms Query over tool terms). `toolkit-grid` becomes deprecated:Tool grid |
| Team card | `wugweb/team-card`, `wugweb_team_card_html()` | Team card_Default | default, hover (pointer), hover none | 1024 | 1 live synced (665), placed on about | Keep. Step 1024 to 1200 |
| Data card | `wugweb/stat-card` | Data card_Number, _Counter (count-up), _Dark | default, counting, reduced motion | none | 2 pattern files; 1 live synced (663, on services); 2 draft synced | Rename "Card · Stat" to Data card. Counter takes the `core/heading` Count-up style |
| Chart card | `wugweb/chart` | 10 types by `type` | as today | 639 | 13 pattern files; 0 live | Rename "Chart / graph" to Chart card. Separate from Data card |
| Value card | `value-card-html.php` (server), pattern `cards-values` | Value card_Glass, _Dark | default, hover | none yet | pattern only | New block from the existing helper; Values_Row pattern |
| Service card | the six service pillars (`--svc-*` tokens) | Service card_<Pillar> | default, hover, focus-visible | per block | not measured (new block) | One block, six variations by pillar colour token |
| Media card | `wugweb/media-card` | Media card_Default, _Compact, _Stacked, _Wide | default, hover | 767 | 4 pattern files (15 uses); printed by Article Post and Blog Cards | Keep |
| Testimonial card | `wugweb/testimonial-card` | Testimonial card_Default | default | 768 | 0 | Retire, or make it the Reviews item |

## Small blocks already in Styles › Blocks (core, kept)

| Block | Variations | Note |
|---|---|---|
| Tag (`core/post-terms`) | Tag_Chip, Tag_Pill, Tag_Blend | Done 8 Dec. `core/tag-cloud` has the Blend style but no Blend entry in `theme.json` yet: add it. Checked 19 Dec: still open; `theme.json` holds `chip` and `pill` for `core/tag-cloud` but no `blend`. `theme.json` is locked, so this waits for the owner to name the exact change |
| Date (`core/post-date`) | Date_Published, Date_Modified | Keep |
| Read time (`core/post-time-to-read`) | Read time_Default | `wugweb/read-time` (1 draft synced, 1 saved pattern file) becomes deprecated:Time to Read |
| Search bar (`core/search`) | Search bar_Default | Keep. No styles today |
| Filter bar (`wugweb/taxonomy-filter`) | Filter bar_Chips | Rename "Wugweb Taxonomy Filter" to Filter bar. Its options use Tag_Chip |
| Accordion (`core/accordion`) | Accordion_Lines | The core part of FAQ. Used by hand on 1 live page (subscription) |
| Tabs, Pagination, Breadcrumbs, Avatar, Author, Nav | as registered | Keep |

## FAQ (variation of core Accordion, with inner blocks)

| Block | Inner blocks | Variations | States | Transforms | Used | Status |
|---|---|---|---|---|---|---|
| FAQ (`core/accordion`, variation `faq`, class `wugweb-faq`, Lines style, h3 questions) | Accordion > Accordion Item > Accordion Heading (question) + Accordion Panel (answer paragraph). Heading and answer are bound to the page's FAQ row N (binding source `wugweb/faq`); items with no row print nothing | FAQ_Section (pattern: heading and lede above the FAQ), FAQ_Bare (FAQ only) | closed, open, hover, focus-visible, reduced motion (core Accordion) | Accordion to FAQ, from the variation's `transform` scope. FAQ List to FAQ is a server move: these blocks are PHP-only and transforms are editor JavaScript | Synced pattern "FAQ" (id 3920) on the FAQ page since 8 Dec. 16 live pages still use FAQ List | Live on /faq/: 10 questions shown, FAQPage 10 |

Source of the text: RankWeb FAQ rows on pages, the FAQ field on posts and case studies (`wugweb_faq_rows()` in `inc/faq-accordion.php`). The FAQPage schema reads the same rows, also inside synced patterns. Checked on test (WordPress 7.1.5): Accordion accepts only Accordion Item, so a synced pattern cannot hold one question. Core binds the heading title only after a filter, and it cannot write into the title's span, so a render filter fills it.

Retire: `wugweb/faq-list` becomes deprecated:FAQ once the 16 pages move. Synced pattern 3013 (live, placed on no page) and draft 535 then point to "FAQ".

## Newsletter and Share (split out)

| Block | Built from | Variations | States | Action |
|---|---|---|---|---|
| Newsletter | `article-share-newsletter` (newsletter half), blog index form | Newsletter_Inline, _Panel | default, focus, submitting, success, error | New block. The blog index form uses it |
| Share | `article-share-newsletter` (share half) | Share_Row | default, hover, focus-visible, copied | New block. The old combined block (printed on every post by Article Post) becomes deprecated:Newsletter plus Share |

## Core blocks first (WordPress core blocks reference, checked on test 8 Dec 2026)

Rule: use a core block, styled in `theme.json` (Styles › Blocks) and given style variations, before writing a custom block. A custom block is kept only when core cannot do the job (data from a record, a layout core has no block for).

Measured on test: **116 core blocks** are registered. 92 have styles in `theme.json`; 24 have none.

**Core blocks with no styles yet (excluding hidden, legacy and placeholder blocks):**

| Block | Used | Action |
|---|---|---|
| Next Page, Page Numbers, Previous Page (Query Pagination parts) | 2 templates | Style each part with states (hover, current page, focus-visible, disabled) |
| Read More | 0 | Style as the card link, with states |
| Social Icon | 2 synced (Social Icons) | Style with states; icons use `currentColor` |
| Home Link, Login/out, Comment links, Comments Pagination parts | 0 | Leave until used |
| Template Part, Custom HTML, Shortcode, More, Page Break | structural | No styles needed |

**States:** only 2 core blocks (Button, Custom Link) carry `:hover` and `:focus-visible` in `theme.json`. Every interactive core block gets its states there: Search, Pagination parts, Read More, Post Title link, Post Terms, Social Icon, Accordion Heading, Tab List, Details, File, Navigation Submenu.

### Design category (core blocks reference, "Design Blocks" page, last modified 14 Oct 2026), against test

| Core block | On test | Styles today | States in `theme.json` | Use for |
|---|---|---|---|---|
| Accordion, Accordion Item, Accordion Heading, Accordion Panel | yes | Accordion_Lines | none | FAQ variation (done); any show and hide list |
| Button, Buttons | yes | 7 styles: Primary, Secondary, Ghost, Small, Light, Magnetic pill, Pill with icon | hover, focus-visible | Every action. Marketing CTAs use Button inside them |
| Column, Columns | yes | Columns: Rising folders, Joined with plus | none | Two to four side by side, inside patterns |
| Group | yes | 52 styles by source count (see Measured shape) | none | Pattern wrapper (`<div>`) |
| Tabs, Tab List, Tab Panel, Tab Panels | yes | Tabs_Underline | none | Switchers (Services_Stack tier tabs are a candidate) |
| Separator, Spacer | yes | none | n/a | Rare; section rhythm comes from the shell tokens |
| Navigation Link, Submenu, Navigation Overlay Close | yes | none | Custom Link: hover, focus-visible | Header and mobile menu |
| Comment Template | yes | none | none | Comments are not used |
| Home Link, More, Page Break | yes | none | none | Not used |
| Table of Contents | **no**: listed in the reference, not registered on test (WordPress 7.1.5) | n/a | n/a | Would replace the contents rail of Article Post once it is registered |

**Custom blocks that core already covers (use core, retire the custom one):**

| Custom block | Core block | Note |
|---|---|---|
| FAQ List | Accordion (FAQ variation) | Done on /faq/; 16 pages to move |
| Wugweb Read Time | Time to Read | Same job |
| Recent Blog Posts, Post Cross-Sell Rail, Blog Cards (slot), Portfolio Grid, Service Related Work, Work Index | Query Loop + Post Template with the card block | Grids are patterns. Related-by-category and by-pillar need a query filter |
| Client Logos, Logo Marquee, Industries Served, Industries Directory | Terms Query + Term Template with the card block | Grids are patterns |
| Wugweb Copyright Year | Paragraph with a date binding | Unused today |
| Section Intro, Team Statement, Service Tags | Group + Heading + Paragraph (+ Tag_Chip) | Patterns, not blocks |
| Sitemap Index | Page List + Query Loops | One page |
| Wugweb Taxonomy Filter (Filter bar) | No core block filters a Query Loop on the front end | Keep custom |
| Contact Form, Newsletter | No form block among the 116 core blocks on test | Keep custom; states: idle, focus, invalid field, submitting, success, error |

## Patterns to build or rename (divs, not sections)

Portfolio_Grid, Portfolio_Index, Portfolio_Related, Blog_Latest, Blog_Related, Blog_Mosaic, Blog_Index, Clients_Wall (heading mid-wall at item 14 by CSS), Clients_Marquee, Industries_Grid, Industries_Directory, Tool grid, Values_Row, Data_Row, Platforms_Also published on, Intro_Default, Intro_Why, Home_Intro, Services_Teaser, Services_Stack, About_Culture, About_Reviews teaser, Reviews_Platforms, Reviews_Employees, Reviews_Recognition, Legal_Layout, Sitemap_Columns, FAQ_Section.

## Delete list (deprecate with a pointer, keep rendering one release, then remove)

| Item | Points to | Why |
|---|---|---|
| `wugweb/case-study-card` | Portfolio card | done, hidden |
| `wugweb/editorial-card` | Blog card | alias of the same card |
| `wugweb/read-time` | core Time to Read | same job |
| `wugweb/faq-list` | FAQ (core Accordion) | same job, 16 pages to move |
| `wugweb/hero-section` | Hero_Home | one hero block |
| `wugweb/form-status` | Contact form / Success, / Error | states of the form |
| `wugweb/article-meta-toc` | Article Post contents rail | same job, unused live |
| `wugweb/toolkit-grid` | Tool card plus the Tool grid pattern | two blocks for one item |
| `wugweb/article-share-newsletter` | Newsletter, Share | one block doing two jobs |
| `core/group` styles: Blog card: Row, Blog card: Featured, Blog card: Landscape left, Blog card: Landscape right, Card: Case study, Card: Industry, Card: Logo, Card: Media, Card: Stat, light, Card: Team member, Card: Testimonial, Card: Value, glass, Logo tile, Number card, dark, Value card, dark, Metric tile, Hero: Service | the matching card or Hero block | 17 group styles that copy a block's look; a Group dressed as a card cannot carry the card's data or states. "Hero: Service" is on 8 live pages, so it moves last |
| `core/group` styles to check next: Service: Stats, Service: Toolkit, Service: CTA band, CTA split card, Call-to-action panel | Data card, Tool card, Marketing blocks | same roles; usage not measured |

Each Group style is checked for use before removal; none is removed without the owner's yes.

**Retire (proposal only, owner decides):** `announcement-bar`, `case-study-brief-matrix`, `copyright-year`, `impact-page`, `pillar-scope`, `service-hero-metrics`, `service-page`, `source-note`, `subscription-page`, `testimonial-card`. None is on a live page or template. `impact-page` and `subscription-page` sit only on draft pages `impact-old` and `subscription-old`; `service-page` is still read by `inc/seo-engine.php`, so that reference goes first.

## Breakpoints

The shell steps at 768 and 1200 (`layout-shell.md`). Measured: 33 of the 56 measured block CSS files step somewhere else.

| Off-shell step | Files |
|---|---|
| 639 or 640 | industry-card, portfolio-card, clients-served, industries-directory, industries-served, article-meta-toc, article-post, article-share-newsletter, blog-index, case-study-post, post-cross-sell-rail, capability-showcase, process-timeline, service-tags, toolkit-grid, contact-form, impact-page, reviews-page, sitemap-index, subscription-page, chart |
| 1023 or 1024 | blog-card, case-study-card, industry-card, team-card, cta-band, intro-statement, page-hero, about-section, industries-directory, industries-served, blog-index, case-study-post, framework-loop, process-timeline, service-impact-bento, service-mid-cta, service-stack, service-tags, contact-form, impact-page, legal-hub, sitemap-index, subscription-page |

Each block's spec labels its behaviour at @375, @768 and @1200 (not yet written: not measured here), and those off-shell steps move to 768 or 1200 when each block is rebuilt. Steps in files that become patterns go away with the block.

## To do, in order

1. ~~Owner signs off the verdicts in this map (keep 26, merge 8, pattern 19, retire 10).~~ Dropped (owner ruling 18 Dec: keep all 63 blocks; the merge, pattern and retire proposal is dropped).
2. ~~Add the `wugweb-marketing` category; move Yellow CTA, Service mid CTA and Inline CTA in and rename them. Decide on Sticky bar and Announcement bar.~~ Verified 18 Dec: Yellow CTA, Service mid CTA, Inline CTA and Sticky bar are in `wugweb-marketing`; Announcement bar is in `unused`.
3. ~~Hero: fold `hero-section` into Hero_Home, move the eight "Hero: Service" pages to Hero_Service, take the article and case study hero parts into Hero_Blog post and Hero_Case study, then retire `service-hero-metrics`.~~ Dropped (owner ruling 18 Dec: keep all 63 blocks; the merge, pattern and retire proposal is dropped).
4. ~~FAQ: move the 16 FAQ List pages to the FAQ variation and repoint synced 3013 and 535.~~ Dropped (owner ruling 18 Dec: keep all 63 blocks; the merge, pattern and retire proposal is dropped).
5. ~~Grids to patterns: Portfolio_* and Blog_* first (their cards already print through the card blocks), then Clients_* and Industries_* with Client card and Industry card.~~ Dropped (owner ruling 18 Dec: keep all 63 blocks; the merge, pattern and retire proposal is dropped).
6. ~~Merge the small aliases: Editorial card, Case study card, Read time, Article meta, Form status, Toolkit grid; deprecate with pointers for one release.~~ Dropped (owner ruling 18 Dec: keep all 63 blocks; the merge, pattern and retire proposal is dropped).
7. ~~Split Article Share & Newsletter into Share and Newsletter.~~ Dropped (owner ruling 18 Dec: keep all 63 blocks; the merge, pattern and retire proposal is dropped).
8. ~~One-page bodies to patterns: About, Reviews, Legal, Sitemap, Intro, Home intro, Services teaser, Services stack.~~ Dropped (owner ruling 18 Dec: keep all 63 blocks; the merge, pattern and retire proposal is dropped).
9. Tokens: remove the 2 hex colours in `subscription-page` (or retire it) and replace px literals with tokens, starting with `article-post` (122) and `blog-card` (28).
10. Move off-shell steps to 768 or 1200 and write the @375, @768, @1200 line in each kept block's spec; then lock settled blocks, patterns and templates.
11. ~~Retire the unused blocks once the owner agrees, after checking the deprecated pointers render.~~ Dropped (owner ruling 18 Dec: keep all 63 blocks; the merge, pattern and retire proposal is dropped).

## Not now

Wugweb Registry (Appearance › Wugweb Registry) gets these names and numbers later, as the owner said.
