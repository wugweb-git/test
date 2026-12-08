# Block map (test.wugweb.com, 8 Dec 2026)

Source: the live registry on test, read with WP-CLI on 8 Dec 2026. That covers block types, block styles, `theme.json` variations, and usage counted in pages, posts, case studies, templates, parts, synced patterns and pattern files. The theme repo was synced with the server first, so this maps the newest code. Where it says "Styles › Blocks", the stylebook at Site Editor › Styles › Blocks shows the same list.

## Rules this map follows (owner)

- A **block** is one item: one card, one client, one industry, one tool, one platform. It carries variations, states, CSS and breakpoint behaviour.
- A **pattern** is a `<div>` arrangement of blocks, usually a Query Loop or Terms Query. It is not a section and gets no landmark.
- **Hero block plus its items = the Hero section.** Hero variations change the schema, so they are variations, not patterns.
- Names: `<Block>_<Variation>`; a state is `<Block>_<Variation> / <State>`. Standard names are used unless the thing is custom.
- Static agency site: keep it simple. Inline bits become blocks or schema only when the owner sees heavy use.
- Primary blocks, patterns and templates get locked (`lock: {move, remove}`) once settled.

## Measured shape

| What | Count |
|---|---|
| Registered core and wugweb blocks | 171 (63 wugweb, 1 hidden) |
| Styles on `core/group` | 50, of which 17 copy a card or hero block's job (listed under "Delete list") |
| Card or hero CSS files that step at 640 or 1024 (the shell steps only at 768 and 1200) | 10 of 19 |
| Wugweb blocks used nowhere (no page, post, template, part, pattern) | client-card, industry-card, testimonial-card, service-page, service-hero-metrics, service-mid-cta, cookie-consent, announcement-bar, source-note |

## The map

Columns: **Block** (editor name) · **Built from** (what is recycled) · **Variations** · **States** · **Breakpoints** (from its CSS today) · **Used** (files and records) · **Action**.

Every block spec also lists its **transforms** (what it can turn into, from the WordPress block transforms API) and its full **state set**. Forms carry every state: idle, focus, invalid field (message under the field), submitting, success message, error message.

### Cards (one item each)

| Block | Built from | Variations | States | Breakpoints today | Used | Action |
|---|---|---|---|---|---|---|
| Portfolio card | `wugweb/portfolio-card`, `wugweb_portfolio_card_block()` | Portfolio card_Grid, _Compact, _Row | default, hover, focus-visible, no media (grey) | 640 | 5 files, 1 synced | Done. Step 640 moves to 768 |
| Blog card | `wugweb/blog-card` | Blog card_Standard, _Row, _Featured, _Landscape left, _Landscape right | default, hover, focus-visible, no image | 768, 1024; under 768 | 1 file, 1 synced | Rename "Card · Blog post" to Blog card. `editorial-card` becomes deprecated:Blog card |
| Client card | `wugweb/client-card` and `wugweb_logo_tile_html()` (server, other session) | Client card_Tile, _Marquee | default, hover, link, no logo | hover only | 0 | Make it the item in Terms Query. Clients_Wall and Clients_Marquee patterns replace hand-built markup in `clients-served` and `marquee` |
| Industry card | `wugweb/industry-card` (icon and name) | Industry card_Tile, _Sector (icon, sector, two industries) | default, hover, focus-visible | 640, 768, 1024 | 0 | Item for Industries_Grid and Industries_Directory. `industries-served` and `industries-directory` render through it |
| Platform card | new; recycles `published-at` markup and `assets/icons/publish/*.svg` | Platform card_Inline (icon and label) | default, hover, focus-visible | none | (published-at: 12 files) | Also published on = a pattern: inline `<div>` with a label and Platform cards. No `<section>` or `<h2>` |
| Tool card | `service-tools` (tool terms) plus `toolkit-grid` (service data) | Tool card_Icon, _Row | default, hover | 640 | service-tools 6 pages, toolkit-grid 1 synced | Tool card = one tool. Tool grid = the pattern, a grid of Tool cards (Terms Query over tool terms). Both old blocks become deprecated:Tool grid |
| Team card | `wugweb/team-card` | Team card_Default | default, hover (pointer), hover none | 1024 | 1 synced | Keep |
| Data card | `wugweb/stat-card` | Data card_Number, _Counter (count-up), _Dark | default, counting, reduced motion | none | 3 synced, 2 files | Rename "Card · Stat" to Data card. Counter variant takes the `core/heading` Count-up style |
| Chart card | `wugweb/chart` | stays as it is (extended library) | as today | under 640 | 13 files | Rename "Chart / graph" to Chart card. Separate from Data card |
| Value card | `value-card-html.php` (server), pattern `cards-values` | Value card_Glass, _Dark | default, hover | none yet | pattern only | New block from the existing helper; Values_Row pattern |
| Service card | the six service blocks | Service card_<pillar> | default, hover, focus-visible | per block | 6 pages | One block, six variations by pillar colour token (`--svc-*`) |
| Media card | `wugweb/media-card` | Media card_Default, _Compact, _Stacked, _Wide | default, hover | under 768 | 4 files | Keep (already in Styles › Blocks) |
| Testimonial card | `wugweb/testimonial-card` | Testimonial card_Default | default | 768 | 0 | Keep for Reviews |

### Hero section (Hero block plus its items)

| Block | Built from | Variations (schema) | States | Breakpoints today | Used | Action |
|---|---|---|---|---|---|---|
| Hero | `page-hero` (13 variants), `hero-section` (home), v2 `case-hero` | Hero_Home (WebPage), Hero_About (AboutPage), Hero_Services (CollectionPage), Hero_Service (Service), Hero_Work (CollectionPage), Hero_Case study (CreativeWork), Hero_Blog (CollectionPage), Hero_Blog post (BlogPosting), Hero_FAQ (FAQPage, only from visible questions), Hero_Contact (ContactPage), Hero_Legal (WebPage), Hero_404 (none), Hero_Thanks (none) | default, with media, reduced motion | 768, 1024; under 768 | page-hero 11 pages, 13 synced, 24 files; hero-section 1 | Six shapes cover the 13: Title, Title with meta, Split, Media stacked, Contact, 404. Items inside are core blocks (Title, Paragraph, Buttons, Post Terms, Date, Time to Read). Each page type's schema moves out of the SEO head into its variation, with one node per type checked before release |

### Small blocks already in Styles › Blocks (core, kept)

| Block | Variations | Note |
|---|---|---|
| Tag (`core/post-terms`) | Tag_Chip, Tag_Pill, Tag_Blend | Done 8 Dec. `core/tag-cloud` has the Blend style but no Blend entry in `theme.json` yet: add it |
| Date (`core/post-date`) | Date_Published, Date_Modified | Keep |
| Read time (`core/post-time-to-read`) | Read time_Default | `wugweb/read-time` (1 synced use) becomes deprecated:Time to Read |
| Search bar (`core/search`) | Search bar_Default | Keep. No styles today |
| Filter bar (`wugweb/taxonomy-filter`) | Filter bar_Chips | Rename "Wugweb Taxonomy Filter" to Filter bar. Its options use Tag_Chip |
| Accordion (`core/accordion`) | Accordion_Lines | The core part of FAQ: Accordion > Accordion Item > Accordion Heading + Accordion Panel. Used by hand on 1 page |
| Tabs, Pagination, Breadcrumbs, Avatar, Author, Nav, Cookie consent, Announcement bar, Sticky bar | as registered | Keep |

### FAQ (variation of core Accordion, with inner blocks)

| Block | Inner blocks | Variations | States | Transforms | Used | Status |
|---|---|---|---|---|---|---|
| FAQ (`core/accordion`, variation `faq`, class `wugweb-faq`, Lines style, h3 questions) | Accordion > Accordion Item > Accordion Heading (question) + Accordion Panel (answer paragraph). Heading and answer are bound to the page's FAQ row N (binding source `wugweb/faq`); items with no row print nothing | FAQ_Section (pattern: heading and lede above the FAQ), FAQ_Bare (FAQ only) | closed, open, hover, focus-visible, reduced motion (core Accordion) | Accordion to FAQ, from the variation's `transform` scope. FAQ List to FAQ is a server move: these blocks are PHP-only and transforms are editor JavaScript | Synced pattern "FAQ" (id 3920) on the FAQ page (52) since 8 Dec. Other 16 pages still use FAQ List | Live on /faq/: 10 questions shown, FAQPage 10 |

Source of the text: RankWeb FAQ rows on pages, the FAQ field on posts and case studies (`wugweb_faq_rows()` in `inc/faq-accordion.php`). The FAQPage schema reads the same rows, also inside synced patterns. Checked on test (WordPress 7.1.5): Accordion accepts only Accordion Item, so a synced pattern cannot hold one question. Core binds the heading title only after a filter, and it cannot write into the title's span, so a render filter fills it.

Retire: `wugweb/faq-list` becomes deprecated:FAQ once the 16 pages move. Synced patterns 535 and 3013 then point to "FAQ".

### Newsletter and Share (split out)

| Block | Built from | Variations | States | Action |
|---|---|---|---|---|
| Newsletter | `article-share-newsletter` (newsletter half), blog index form | Newsletter_Inline, _Panel | default, focus, submitting, success, error | New block. The blog index form uses it |
| Share | `article-share-newsletter` (share half) | Share_Row | default, hover, focus-visible, copied | New block. The old combined block becomes deprecated:Newsletter plus Share |

### Marketing group (its own inserter category; separate custom blocks, not variations)

| Block | Today | Used | Action |
|---|---|---|---|
| Yellow CTA | `wugweb/cta-band` "Yellow CTA Box" | 6 pages, 2 files | Move to Marketing. Rename to Yellow CTA |
| Service mid CTA | `wugweb/service-mid-cta` | 0 | Move to Marketing |
| Inline CTA | `wugweb/inline-cta` | 1 file | Move to Marketing |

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
| Group | yes | 50 styles (17 to retire, see Delete list) | none | Pattern wrapper (`<div>`) |
| Tabs, Tab List, Tab Panel, Tab Panels | yes | Tabs_Underline | none | Switchers (the 6-Pillar Switcher is a candidate) |
| Separator, Spacer | yes | none | n/a | Rare; section rhythm comes from the shell tokens |
| Navigation Link, Submenu, Navigation Overlay Close | yes | none | Custom Link: hover, focus-visible | Header and mobile menu |
| Comment Template | yes | none | none | Comments are not used |
| Home Link, More, Page Break | yes | none | none | Not used |
| Table of Contents | **no**: listed in the reference, not registered on test (WordPress 7.1.5) | n/a | n/a | Would replace the contents half of `wugweb/article-meta-toc` once it is registered. Until then the custom block stays |

**Custom blocks that core already covers (use core, retire the custom one):**

| Custom block | Core block | Note |
|---|---|---|
| FAQ List | Accordion (FAQ variation) | Done on /faq/; 16 pages to move |
| Wugweb Read Time | Time to Read | Same job |
| Recent Blog Posts, Portfolio Grid, Blog Cards (slot) | Query Loop + Post Template with the card block | Grids are patterns |
| Client Logos, Industries Served, Industries Directory | Terms Query + Term Template with the card block | Grids are patterns |
| Wugweb Copyright Year | Paragraph with a date binding | Small; on your call |
| Section Intro | Group + Heading + Paragraph (pattern) | Pattern, not a block |
| Wugweb Taxonomy Filter (Filter bar) | No core block filters a Query Loop on the front end | Keep custom |
| Contact Form, Newsletter | No form block among the 116 core blocks on test | Keep custom; states: idle, focus, invalid field, submitting, success, error |

## Patterns to build or rename (divs, not sections)

Portfolio_Grid, Portfolio_Related (case study end), Blog_Grid, Blog_Related, Clients_Wall (heading mid-wall at item 14 by CSS), Clients_Marquee, Industries_Grid, Industries_Directory, Tool grid, Values_Row, Data_Row, Platforms_Also published on.

## Delete list (deprecate with a pointer, keep rendering one release, then remove)

| Item | Points to | Why |
|---|---|---|
| `wugweb/case-study-card` | Portfolio card | done, hidden |
| `wugweb/editorial-card` | Blog card | alias of the same card |
| `wugweb/read-time` | core Time to Read | same job |
| `wugweb/service-tools`, `wugweb/toolkit-grid` | Tool card plus the Tool grid pattern | two blocks for one item |
| `wugweb/article-share-newsletter` | Newsletter, Share | one block doing two jobs |
| `core/group` styles: Blog card: Row, Blog card: Featured, Blog card: Landscape left, Blog card: Landscape right, Card: Case study, Card: Industry, Card: Logo, Card: Media, Card: Stat, light, Card: Team member, Card: Testimonial, Card: Value, glass, Logo tile, Number card, dark, Value card, dark, Metric tile, Hero: Service | the matching card or Hero block | 17 group styles that copy a block's look; a Group dressed as a card cannot carry the card's data or states |

Each Group style is checked for use before removal; none is removed without your yes.

## Breakpoints

The shell steps at 768 and 1200 (`layout-shell.md`). Ten card or hero CSS files also step at 640 or 1024: portfolio-card, blog-card, industry-card, team-card, page-hero, article-share-newsletter, toolkit-grid, cta-band, service-mid-cta, chart. Each block's spec labels its behaviour at @375, @768 and @1200, and those off-shell steps move to 768 or 1200 when each block is rebuilt.

## Not now

Wugweb Registry (Appearance › Wugweb Registry) gets these names and numbers later, as you said.
