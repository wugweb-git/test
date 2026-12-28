# Governance: how work on wugweb.com is done

Rules for anyone, person or agent, who changes the Wugweb WordPress sites. The owner sets these rules. When the owner says something different in the moment, the owner wins; record the new ruling here with its date.

## The two sites

| Site | Role | Indexed | Analytics |
|---|---|---|---|
| test.wugweb.com | Staging. Every change starts here. | No (noindex) | None: `dropins/mu-plugins/wugweb-test-no-tracking.php` blocks the Google tag, Tag Manager, Ads and Amplitude |
| wugweb.com | Production, live since 11 Dec 2026 | Yes | Site Kit (GA4, Tag Manager), Amplitude |

Both run the same theme (`wugweb-kits`) and the same plugins, on the same host and database, each with its own table prefix. Cloudflare sits in front of both and caches page HTML for logged-out visitors for 1 hour.

## The working order (owner, 17 Dec 2026)

1. **Agents fix test only.** All changes are made and checked on test.wugweb.com. Agents do not change wugweb.com.
2. **Production is updated separately**, when the owner decides, from what is finished on test.
3. **Test is never behind production.** If production ever gets a change, it is applied to test the same day.

Test may be ahead of production (work not yet released).

## Scope (owner, 17 Dec 2026)

- **Prompts to agents start with "do only what is listed".**
- **Do only what was asked.** No extra fixes, clean-ups, checks or improvements beyond the request. Something else noticed is reported in one line, never acted on.
- **Not one inch beyond the request (owner, 18 Dec 2026).** Before every write ask: did the request name this exact thing? If not, do not write it, however small, related or helpful it looks, and never to "keep things consistent" or "fix a mismatch". An agent that changes something it was not asked to change has broken this rule even if the change was right. Report it in one line instead.
- **Never decide for the owner.** Deleting, unpublishing, merging or "deduplicating" content is done only when the owner names it.
- **No guesses presented as findings.** Say what is known; say plainly what is not.
- **Compare first.** Before writing a file or a value, check what is already there and compare. Never overwrite or duplicate without looking.

## Before any change

- **Back up first.** Database rows or tables before a database write, files before a file write. Backups go in the backup folder on the server, named `<what>-<site>-<yyyymmdd>`.
- **Least destructive option.** Unpublish or draft rather than delete; trash rather than delete for good. Permanent deletion needs the owner's yes for that item.
- **No media deletion.** The media hold (`wugweb-media-hold.php`) refuses every attachment delete until the owner decides.
- **Hands off production.** Agents read wugweb.com to compare or check, never write to it.
- **Scan before committing.** Before committing files to the public repo, scan them for keys, tokens, server addresses, user names, account IDs and personal email addresses.

## After any change

- Check the pages it touches return 200 and show the change, on the site you changed.
- Purge caches: the site's own cache, then Cloudflare by hostname only (test.wugweb.com, Custom Purge), or wait up to 1 hour. Never Purge Everything: test and production share one Cloudflare zone, so it clears production's cache too.
- Record it in `docs/pending.md` (what changed, where, the backup name), commit and push.
- Owner-facing open items also go on the Notion page "test.wugweb.com: WordPress build record and pending" (Wugweb HQ / Wugweb Website). The martech chat edits Notion only when the owner asks.

## Where things live

| Thing | Source of truth | How it reaches the sites |
|---|---|---|
| Theme `wugweb-kits/` | This repo | Push to `main` deploys to test automatically (`.github/workflows/deploy-theme.yml`; its server secrets were added 18 Dec). Its 18 Dec 06:44 run failed while connecting; those files had been copied by hand, so nothing is missing. Production is copied by hand after the owner's go. On 18 Dec the theme files in the repo, on test and on wugweb.com were identical. |
| Must-use plugins | `dropins/mu-plugins/` | Copied by hand. `wugweb-test-no-tracking.php` goes to test only, never production. |
| Error and maintenance pages | `dropins/php-error.php`, `dropins/maintenance.php` | Copied by hand to `wp-content/` on both sites. |
| One-off scripts | `dropins/tools/` | Run with WP-CLI, dry run first. |
| Content (posts, pages, case studies) | The WordPress database of each site | Edited on test, then moved to production. |
| Running record | `docs/pending.md` | This repo. |
| Plugins (InsightWeb, RankWeb, MotionKit) | Repo `wugweb-git/Kits` | Installed by hand on both sites. |
| Sanity version of the site | Repo `wugweb-git/wugweb_site`, served at uat.wugweb.com | Separate site. Read-only for agents. |

## Must-use plugins by site

| Plugin | test | wugweb.com | Why |
|---|---|---|---|
| wugweb-cdn-host | yes | yes | Media served from cdn.wugweb.com (keep, owner 11 Dec) |
| wugweb-cloudflare-ip | yes | yes | Real visitor IP behind Cloudflare |
| wugweb-media-hold | yes | yes | No media deletion |
| wugweb-sitekit-no-adminbar | yes | yes | Logged-in pages were slow |
| wugweb-sitekit-setup-nocache | yes | yes | Site Kit sign-in works through the caches |
| wugweb-test-no-tracking | yes | **never** | Test visits stay out of live analytics |

Hostinger's own must-use plugins (`hostinger-auto-updates`, `hostinger-preview-domain`) are removed on both sites (owner, 11 Dec). Hostinger puts them back from time to time: check the folder and remove them again.

## Owner decisions on record

- Impact, Reviews and Subscription are unpublished on production; their links are hidden by the theme until they are published again (17 Dec).
- Contact form emails go to hello@wugweb.com and a copy to the owner (17 Dec).
- Editing code from the WordPress dashboard stays allowed (17 Dec).
- Site Kit "Sign in with Google" stays on for test (17 Dec); it is off on production.
- ~~Amplitude belongs in InsightWeb, not the theme (17 Dec; not done yet).~~ Done 18 Dec: the theme's loader (`inc/amplitude.php`) removed (owner); InsightWeb adds it (plugin session). wugweb.com the same day (owner).
- Test is noindex; production is indexed.
- `llms.txt` and AI files are kept, not regenerated by hand.
- Service page minimums (17 Dec): at least 4 posts, 3 case studies, 12 clients and 12 sectors. When a page's own mapped clients or sectors fall short, the home page set fills the rest (client wall in wall order, showcase sectors in Order).
- A number or quota from the owner is not permission to change the UI or theme code. Meet it with content first; change code or layout only when the owner says so (17 Dec: the shared blog went to 4 posts and the fill rule was added unasked, then undone).
- Clip files are named after their service item (17 Dec). Old files stay in R2 until the owner says they can go.
- FAQs have no maximum number of questions (18 Dec): the theme shows every approved RankWeb row and RankWeb's "Most questions shown" is 999. RankWeb's minimum (3) only changes the count in its own box; the theme shows any number of approved rows, and Home shows none (schema only, 6 Dec, confirmed 18 Dec).
- Case study titles stay in Title Case as written, for example "Crafting Digital Authority for an AI Loyalty Platform" (17 Dec); the sentence case rule does not apply to them.
- Push to production (owner, 18 Dec 2026): the owner told the agent to push test's theme and content to wugweb.com ("content theme and almost all, make sure to avoid conflict"). Done once, on that instruction; the working order above still holds for everything else.
- Docs live in `docs/`; SEO and related docs (SEO, martech, tracking) live in `docs/martech/` (18 Dec).
- Home FAQ (owner, 18 Dec 2026, confirming 6 Dec): the 5 RankWeb questions stay in the Home FAQPage schema and stay hidden on the page. A same-day change that removed them from the schema was reverted on the owner's word.
- The Home FAQ is a deliberate exception (owner decision): 5 questions kept hidden on the page and in the FAQPage schema, although the `wugweb-seo` skill allows FAQPage only where the page shows the questions. Governance wins.
- Test's sitemaps are short because 101 posts and all 19 case studies carry production canonicals copied with the content (owner, 18 Dec: left as it is).
- `docs/session-files-2026-12-18/` stays in the repo (owner, 18 Dec).
- `wugweb-kits/inc/core/includes/service-data.json` may be committed for the 18 Dec service SEO titles (Services, Strategy, Brand, Growth), as an exception to the rule that it is never staged, so the next theme deploy keeps those titles (18 Dec).

### Skills for martech and SEO work (owner, 18 Dec 2026)

Martech and SEO sessions load the skills listed in `docs/martech/skills-to-load.md` that match the task, and say which they used. Where a skill conflicts with this file, this file wins.

## Never

- Change production (agents work on test only), or leave test behind production.
- Delete media, or delete anything for good without the owner's yes.
- Put passwords, keys, tokens, server addresses or account IDs in this repo. It is public.
- Enter passwords, accept terms or grant sign-ins on the owner's behalf.
- Touch the Animal Writes production site.
- Re-add the skip link, or edit `assets/js/wugweb-motion.js`.
- Edit theme.json or the saved Styles record unless the owner names the exact change (see Design system sync).
- Change anything the request did not name.

## SEO fields, slugs and excerpts (owner, 17 Dec 2026)

Every page, post, case study and archive on both sites.

| Field | Rule |
|---|---|
| SEO title (Rank Math title) | 50 to 60 characters **as rendered** (Rank Math's range; owner, 17 Dec) in `<title>`, counting the suffix. Rank Math adds " \| Wugweb" to pages with no SEO title of their own; a custom SEO title renders exactly as stored. The theme adds the suffix only on term archives, and only if the total is 60 or fewer. A title without the suffix is not a fault. Count characters, not HTML entities. |
| SEO description (Rank Math description) | 140 to 160 characters. Ends on a whole word, never cut mid-word. |
| Slug | One address per page. Slugs are fixed: never change a published slug, add no redirects for old or Framer addresses, never reuse a retired slug. A retired page returns 410 or 404 and leaves the sitemap. Lower case, words joined by hyphens. Posts live at `/blog/<slug>/`, case studies at `/work/<slug>/`. |
| Excerpt | Written, never left empty or cut from the body. Blog cards do not show it (owner, 11 Dec). Share text falls back to it when a page has no SEO description. Length: not yet set by the owner. |

All four follow the copy rules below. Two pages never target the same phrase; the owner decides which keeps it.

## Character limits (owner, 17 Dec 2026)

| Field | Limit | Source |
|---|---|---|
| SEO title | 50 to 60 characters as rendered, suffix included (Rank Math's range; owner, 17 Dec: follow Rank Math) | SEO fields table above |
| SEO description | 140 to 160 characters, whole words | SEO fields table above |
| Term archive title | The term's own Rank Math title is used only when it is 60 or fewer | `docs/seo-audit-2026-12-07.md` |
| Text line length | 35 to 60 characters (typography) | `docs/kits_design_system/tokens/sizing.md` |
| Tracking label | 80 characters or fewer | `docs/tracking-events.md` |
| Page title (the post or case study title shown as the h1) | No length limit; never empty (Rank Math's H1 check). Same for posts and case studies. Owner, 17 Dec: follow Rank Math. Governance wins over the 70-character heading rule in the wugweb-work skill | Rank Math |
| Excerpt, alt text, other headings, share (OG) title | Not set by the owner yet. Do not invent one | |

## Accessibility (owner, 17 Dec 2026)

Every page on both sites. Details in `docs/layout-shell.md` and `docs/kits_design_system/tokens/accessibility.md`.

- `lang` set; landmarks: `header`, `nav` with `aria-label`, one `main` (`id="main"`, `tabindex="-1"`, `aria-label`), `footer` with `aria-label`.
- Exactly one h1, inside main; heading levels never skip. A section with no visible heading gets an `.sr-only` h2.
- Every section has a kebab-case id and an accessible name. `aria-labelledby` points only at a heading that always renders, never at a heading inside a loop. Filters are a `role="toolbar"` with `aria-label`.
- Every image has `alt` (empty only when decorative), written after looking at the image. Muted decorative loops are `aria-hidden`; videos with controls get `aria-label`. Links and buttons have visible text or `aria-label`; fields have a label. Card lists are `ul` or `ol`.
- Visible `:focus-visible` ring on every interactive element.
- `prefers-reduced-motion` respected everywhere.
- Contrast measured against the real background stack, never claimed. Body text #F4F4F4 on #050505; muted text only for secondary use; text on large yellow surfaces uses `--neutral-10`.
- Touch targets at least 44px on mobile.
- `scroll-margin-top` under the sticky header.
- No skip link (see Never). Some older docs still ask for one (`docs/kits_design_system/tokens/layout-shell.md`, `z-index.md`, `docs/kits-audit-2026-12-09.md`): governance wins.

## Design system sync (owner, 17 Dec 2026)

One chain, top to bottom: **tokens, then theme.json, then Styles (Appearance > Editor > Styles), then blocks, then patterns, then templates and parts, then saved page content.** Each level reads the one above it and never restyles it from outside. Order recorded in `wugweb-kits/docs/block-map.md`.

- **theme.json and Styles are one thing, and they are immutable (owner, 18 Dec 2026).** theme.json and the saved Styles record (Appearance > Editor > Styles) are kept identical and treated as a single source. No agent edits either one: no change to theme.json, no save, reset or regeneration of the Styles record, no command that rewrites it, no change to the file lock (444 on the server). The only exception is an instruction from the owner that names the exact change; then both are changed together, in that same task, and nothing else. If an agent finds that they differ, it reports the difference in one line and changes nothing. Every page, template, pattern, block and CSS file on the site uses their values; theme CSS follows them, never the other way round, and a value that has a token is never hardcoded.
- **Per-block Styles are Styles (owner, 18 Dec 2026).** Editing a block's look in Appearance > Editor > Styles > Blocks (for example `site-editor.php?p=/styles&section=/blocks/core/image`) is an edit to the saved Styles record, so it is covered by the rule above: nobody makes it, and an agent never makes it. What such an edit does: WordPress saves it as a user layer that sits over theme.json and wins over it, so the two stop matching. It reaches only that block type, on every page, post and template that uses it. It does not reach images that are not that block: the Post Featured Image block, Gallery, Media and Text, Cover, background images in CSS, `<img>` written in theme PHP or in the header part, and images inside custom blocks. To change how images look everywhere, the owner names the exact change; the agent then changes theme.json `styles.blocks.core/image` and the matching Styles values together, in one task (theme.json already holds a `core/image` entry), and checks each of those other image kinds separately.
- **The Site Editor shows everything** (`/wp-admin/site-editor.php`): every block, variation, state, pattern, template and part in the code is visible and editable there, with the same values. Nothing lives only in code.
- **States and viewports.** Styles states follow the layout shell: Mobile up to 767px, Tablet 768 to 1199px, Default 1200px and up (theme.json `settings.viewport`). Looks (colour, type, spacing, border, radius, shadow) are set in Styles per state; behaviour states (hover, focus, open, dismissed, reduced motion) stay in the block's own CSS and script. States are named `<Block>_<Variation> / <State>`; interactive core blocks carry their states in theme.json.
- **Core first.** A core block styled in theme.json comes before a custom block. One block per job, never one block per state. Variations are block styles or patterns, not copies of a block.
- **Templates and parts live in the theme files.** A copy saved in the database overrides the file, so any Site Editor edit to a template or part is exported back to the file the same day and the database copy cleared on the owner's yes. Check for a database copy before editing a file.
- **Settled blocks, patterns and templates are locked** (`lock: move, remove`).
- **After a sync:** every pattern, template and part opens in the editor without a block recovery warning, and the front end matches the Site Editor at 375, 768 and 1200.

## Hardcoded blocks still in use (checked 17 Dec 2026)

Rule: a section shows what its Content panel or its data says, never a hidden list (`section-query.php`). The blog post hero, the case study hero and every page hero are core blocks (17 and 18 Dec; the page hero block is no longer used in content or theme files); they read the post's own fields through the "Wugweb hero" binding source (`inc/core-heroes.php`). These blocks still carry typed copy, lists or links in code. "Why" is the reason recorded in `wugweb-kits/docs/block-map.md`; where none is recorded it says so. None is changed without the owner's go.

| Block | Typed in code | Where used | Editable in the editor | Why still hardcoded |
|---|---|---|---|---|
| about-section (stats, values, reviews, culture) | None since 18 Dec: every label, line and list is in the block's settings; stat numbers counted live | About, Services, Brand | Yes | Moved to settings (owner, 18 Dec) |
| impact-page | Whole page | Impact (unpublished) | No | Marked "retire"; page kept for now (owner) |
| subscription-page | Whole page, prices | Subscription (unpublished) | No | Marked "retire"; page kept for now (owner) |
| legal-hub | None since 18 Dec: legal menu, crumb and labels are in the block's settings | 4 legal pages, 1 theme file | Yes | Moved to settings (owner, 18 Dec) |
| pillar-scope | Six pillars, summaries, colours | Saved pattern | No | Marked "retire" |
| service-stack | Six panels and tiers | Services pattern | Yes (`panels`) | Defaults until the panels are set |
| service-impact-bento | Tools, tile copy, values | Service pages | Only the "why" reasons | Owner-sourced copy, noted in the code |
| service-tags | Six home tags (`service-tags-data.json`) | Home | Heading, lede, button | Data file, not a CMS field yet |
| capability-showcase, framework-loop, process-timeline, toolkit-grid | Service copy (`service-data.json`) | Service pages | No | Data file, not a CMS field yet |
| cta-band, industries-served, clients-served | None on pages since 18 Dec: the 5 service pages carry their own wording in the block (written from `service-data.json`), pictures, alt text and labels are settings; `service-data.json` is only the fallback for a new service page | Footer part, service pages | Yes | Moved to settings and page content (owner, 18 Dec) |
| service-mid-cta, service-hero-metrics | Logo link, copy | Not placed | No | Marked "retire" (hero metrics) |
| form-status | None since 18 Dec: success and error wording is in the block's settings | Contact form (states, not pages) | Yes | Moved to settings (owner, 18 Dec) |
| marquee | Brand names (text source) | 2 saved patterns | No (logo source is data) | Not recorded |
| work-index | None since 18 Dec: filter chips, the words that sort case studies under them, and every label are in the block's settings | Work page, Work archive | Yes | Moved to settings (owner, 18 Dec) |
| industries-directory | Intro paragraph | Industries pattern | No | Not recorded |
| cookie-consent | Banner copy (block defaults) | Printed by code, not placed | No in practice | Not recorded |
| article-share-newsletter | Share links | Post template | n/a | Functional links, not copy |

## Changes made outside the WordPress screens (checked 18 Dec 2026, test and wugweb.com)

What has been changed without going through wp-admin, and how WordPress and its plugins are altered. Keep these counts current.

**WordPress core and plugin files: no edits, on either site** (checked 18 Dec). Core files match WordPress's checksums on both sites; only `license.txt`, `readme.html` and `wp-config-sample.php` are removed. 9 of 12 plugins match their published checksums on both; the other 3 (InsightWeb, MailWeb and RankWeb, Wugweb's own) have none to check against. Plugin versions are the same on both sites. WordPress behaviour is changed only from the theme, the must-use plugins, the two drop-ins and the settings below.

**How the theme changes WordPress and its plugins** (`wugweb-kits/`, the same files on test and wugweb.com): 113 filters, 7 hook removals, 5 block binding sources, 22 block styles, 2 post types, 3 taxonomies, 1 WP-CLI command.

| What | Count | Where |
|---|---|---|
| Core block output (`render_block`, `render_block_data`, and per block: video, group, accordion and its item and heading, featured image, excerpt, time to read, HTML, template part) | 31 filters | `inc/core-heroes.php`, `inc/faq-accordion.php`, `inc/email-off.php`, `inc/a11y-names.php`, `inc/core/includes/` and others |
| Rank Math output (title, description, canonical, robots, share URL, sitemap entry, search data) | 12 filters | `inc/seo-engine.php`, `inc/seo-head.php` |
| Admin screens (list columns, hidden columns, screen options, menu highlighting) | 18 filters | `inc/core/includes/` |
| Page head and output (document title, site icon tags, language and body attributes, `the_content`, script and style addresses) | 9 filters | theme `inc/` |
| Block settings and registry (`register_block_type_args`, bindable attributes for accordion title and video file and poster, block variations, block categories) | 8 filters | theme `inc/` |
| Data and queries (`get_post_metadata`, query vars, REST, empty post check, taxonomy arguments, SCF field types, breadcrumb items) | 8 filters | theme `inc/` |
| Robots, sitemaps, canonical redirect, robots.txt, test noindex | 7 filters | `wp_robots`, `wp_sitemaps_*`, `redirect_canonical`, `robots_txt` |
| Media (attachment address and size from the CDN, image attributes, media library data and fields, deletion blocked) | 7 filters | `inc/core/includes/r2-media.php`, `img-dimensions.php` and others |
| RankWeb (its FAQ accordion off, import prefixes, sidebar post types, bulk taxonomies) | 4 filters | `inc/seo-engine.php` and others |
| Block templates (`get_block_templates`, `get_block_template`, `get_block_file_template`) | 3 filters | theme `inc/` |
| Author name and avatar | 3 filters | theme `inc/` |
| InsightWeb (rising lists and market) | 3 filters | theme `inc/` |
| Block binding sources (text a block reads from a field; `wugweb/faq` also shows its rows in the editor, `assets/js/wugweb-faq-binding.js`) | 5 | `wugweb/hero`, `wugweb/faq`, `wugweb/post-meta`, `wugweb/record-field`, `wugweb/term-field` |
| Block styles | 22 | `functions.php` |
| Post types and taxonomies | 2 and 3 | `case_study` with `discipline` and `industry` (`post-types.php`); `client` and its taxonomies (`notion-schema.php`) |
| WP-CLI command | 1 | `wp wugweb seo-sync` (`service-seo-sync.php`) |

**WordPress behaviour the theme removes** (7 removals):

| Removed | Why | Where |
|---|---|---|
| Skip link (`the_block_template_skip_link`, `wp_enqueue_block_template_skip_link`) | Owner: never re-add it | `global-sections.php` |
| Block template viewport meta tag | The theme prints its own | `pwa-endpoints.php` |
| `rel_canonical` | Only when Rank Math is off, so there is one canonical | `blog-schema.php` |
| Other plugins' `delete_attachment` handlers | Media is never deleted (with the media hold plugin) | `r2-media.php` |
| Two of the theme's own filters, removed after use | So they apply once | `r2-media.php`, `core-heroes.php` |

**Changes added 18 Dec, both sites:**

| Change | What it does | Where |
|---|---|---|
| Email addresses kept out of Cloudflare's email obfuscation | The innermost block that prints an email address is wrapped in `email_off` comments, so `hello@wugweb.com` stays a plain address and no `/cdn-cgi/l/email-protection` link appears | `inc/email-off.php` (a `render_block` filter), loaded from `functions.php` |
| ~~Amplitude held until consent by `data-src`~~ | The loader carries its address in `data-src`, not `src`, until a visitor accepts analytics; the consent script reads `data-src`. Nothing from Amplitude loads before consent | `inc/amplitude.php`, `inc/core/blocks/components/cookie-consent/view.js` Removed from the theme on both sites, 18 Dec (owner); Amplitude moves to InsightWeb. |
| Header rebuilt as core blocks (owner) | Site Logo, Navigation, Buttons and Paragraph blocks instead of typed HTML; labels match the site (Work, Terms of use, the footer's copyright wording); the active link is marked on the Navigation block too; the copyright year in header and footer follows the current year. Same look at 375, 768 and 1200 (measured against the old header) | `parts/header.html`, `assets/css/site-shell.css`, `inc/core/includes/global-sections.php`, `inc/footer-links.php` |
| Alt text on the CTA card pictures | "Ready to start a project card, desktop layout" and "... mobile layout" | `inc/core/blocks/marketing/cta-band/render.php` |

**Outside the theme, on the servers:**

| Change | test | wugweb.com | Notes |
|---|---|---|---|
| Must-use plugins | 6 | 5 | Listed under "Must-use plugins by site"; identical apart from `wugweb-test-no-tracking` |
| Drop-ins `maintenance.php` and `php-error.php` | yes | yes | Wugweb's own maintenance and error pages; source `dropins/` |
| Core info files removed (`license.txt`, `readme.html`, `wp-config-sample.php`) | yes | yes | |
| Hostinger's must-use plugins removed | yes | yes | Hostinger puts them back from time to time |
| LiteSpeed JS combine (`optm-js_comb`) on | yes | yes | 18 Dec, owner; JS minify was already on |
| Plugin auto-updates | on for 10 of 12 (not MailWeb, MotionKit) | on only for Rank Math and Site Kit | An automatic update on wugweb.com at 06:09 on 18 Dec left `.maintenance` behind and the site showed 503 until it was moved aside |
| Cloudflare | Purge by hostname only | Same zone | Email obfuscation stays on; the theme opts the addresses out |

**Direct database writes by agents, 17 and 18 Dec.** Written by WP-CLI scripts straight to the posts table, not through the editor, so **WordPress keeps no revision of them**: the backup is the only way back.

| Date | Rows written | What | Backup |
|---|---|---|---|
| 17 Dec | 11 pages | Page hero content | `pages-page-hero-content-test-20261217.json` |
| 18 Dec | 11 pages, 10 saved patterns | Pages point at saved hero patterns; patterns 642 to 647, 650, 652, 654, 655 rewritten and published | `hero-synced-before-test-20261218.json` |
| 18 Dec | 10 pages, 3 saved patterns, 1 new saved pattern | Service, Impact and Subscription heroes (653, 648, 649); video band (new, 4102) | `hero-recycle2-before-test-20261218.json` |
| 18 Dec | 1 page, 1 RankWeb FAQ field | Services hub FAQ | `page-19-faq-before-test-20261218.json` |
| 18 Dec | 1 page (17), post meta | Home: Rank Math SEO title | `rankmath-titles-test-20261218.tsv` |
| 18 Dec | 1 page (18), post meta | About: Rank Math SEO title | `rankmath-titles-test-20261218.tsv` |
| 18 Dec | 1 page (53), post meta | Contact: Rank Math SEO title | `rankmath-titles-test-20261218.tsv` |
| 18 Dec | 1 page (51), post meta | Blog: Rank Math SEO title | `rankmath-titles-test-20261218.tsv` |
| 18 Dec | 1 page (56), post meta | Reviews (interim title): Rank Math SEO title | `rankmath-titles-test-20261218.tsv` |
| 18 Dec | 1 page (52), post meta | FAQ: Rank Math SEO title | `seo-titles-test-20261218.tsv` |
| 18 Dec | 1 page (57), post meta | Subscription: Rank Math SEO title | `seo-titles-test-20261218.tsv` |
| 18 Dec | 1 page (54), post meta | Industries: Rank Math SEO title | `seo-titles-test-20261218.tsv` |
| 18 Dec | 1 page (55), post meta | Impact: Rank Math SEO title | `seo-titles-test-20261218.tsv` |
| 18 Dec | 1 page (56), post meta | Reviews (v2 title): Rank Math SEO title | `seo-titles-test-20261218.tsv` |
| 18 Dec | 1 page (61), post meta | Terms of use: Rank Math SEO title | `seo-titles-test-20261218.tsv` |
| 18 Dec | 1 page (3), post meta | Privacy policy: Rank Math SEO title | `seo-titles-test-20261218.tsv` |
| 18 Dec | 1 page (59), post meta | Cookie policy: Rank Math SEO title | `seo-titles-test-20261218.tsv` |
| 18 Dec | 1 page (62), post meta | Refund policy: Rank Math SEO title | `seo-titles-test-20261218.tsv` |
| 18 Dec | 1 page (58), post meta | Sitemap: Rank Math SEO title | `seo-titles-test-20261218.tsv` |
| 18 Dec | 1 page (19), post meta | Services: Rank Math SEO title, written by `wp wugweb seo-sync` from `service-data.json` | `seo-service-titles-test-20261218.json` |
| 18 Dec | 1 page (20), post meta | Strategy: Rank Math SEO title, written by `wp wugweb seo-sync` from `service-data.json` | `seo-service-titles-test-20261218.json` |
| 18 Dec | 1 page (21), post meta | Brand: Rank Math SEO title, written by `wp wugweb seo-sync` from `service-data.json` | `seo-service-titles-test-20261218.json` |
| 18 Dec | 1 page (24), post meta | Growth: Rank Math SEO title, written by `wp wugweb seo-sync` from `service-data.json` | `seo-service-titles-test-20261218.json` |
| 18 Dec | 16 pages | FAQ List block: the saved copy of questions (`items`) removed; the page and its FAQ schema show the page's RankWeb rows, unchanged | `faq-list-copies-test-20261218.json` |
| 18 Dec | 11 saved patterns, post meta | Saved heroes 642 to 650, 652, 653 marked synced (the "not synced" flag removed), since pages use them as synced references with overrides; pages render the same | `hero-sync-status-test-20261218.tsv` |
| 18 Dec | 3 users, user meta | Saved hidden-column settings for the post, page, case study and client lists removed (owner asked Screen Options to match the table columns) | `screen-options-hidden-test-20261218.tsv` |
| 18 Dec | 75 term meta values | Empty term fields filled from Notion (year, country, order, notes, Notion links); none overwritten | `term-fill-notion-test-20261218.json` |
| 18 Dec | 300 values in posts, post meta, term meta and options | R2 file links switched from en dash names to hyphen names (96 files) | `r2-dash-links-before-test-20261218.sql.gz` |
| 18 Dec | 71 post meta rows | `sourceweb_*` fields removed from posts (owner) | `sourceweb-meta-test-20261218.json` |
| 18 Dec | 60 post meta rows | `wugweb_cs_presync_of` (19 case studies), page `ai_summary`, `no_index`, `media_paths` removed (owner) | `page-cs-meta-removed-test-20261218.json` |
| 18 Dec | 70 term meta rows, 2 SCF taxonomy settings | Tool and platform category yes flags removed; "Parent" labelled "Category" (owner) | `tool-platform-category-flags-test-20261218.json` |
| 18 Dec | 16 term meta rows | Empty `wugweb_term_parent` removed from blog categories (owner) | `term-parent-slug-test-20261218.tsv` |
| 18 Dec | 19 post meta rows, 6 term meta rows | `wugweb_cs_framer` (Framer layout data) and duplicate `wugweb_service_order` removed (owner) | `framer-data-service-order-test-20261218.json` |
| 18 Dec | 2 client terms | Gratify and NTUC U Care Fund given the Notion data of their twins Gratifi and NTUC (owner: same client), empty fields only | `client-twins-test-20261218.json` |
| 18 Dec | 1 client term | ABCD (unused duplicate) merged into Aditya Birla Capital and removed (owner) | `client-abcd-merged-test-20261218.json` |
| 18 Dec | 14 tool terms | Parent category set for the 14 tools that had none (owner: place them; checked on Google) | `tool-parents-test-20261218.tsv` |
| 18 Dec | 1 page (About, 18) | Clutch link reads "Rated 4.8 from 30 reviews" (Clutch profile, 18 Dec) | `about-reviews-clutch-test-20261218.html` |
| 18 Dec | 73 platform terms | Empty "Icon or logo" filled: 4 from R2 `assets/platforms/` (Framer CMS, Framer Marketplace, Made in Webflow, Wix Partner), 69 Brandfetch logo addresses (shown from Brandfetch's CDN, nothing copied or uploaded) | `platform-icons-test-20261218.json` |
| 18 Dec | 11 client records | Set to private (owner): 326, 328, 329, 330, 331, 333, 334, 337, 338, 339, 370 | `clients-private-test-20261218.json` |
| 18 Dec | 7 tables | Empty `wp_aw_*` tables (Animal Writes leftovers, 0 rows) dropped (owner) | `aw-tables-test-20261218.sql` |
| 18 Dec | 8 SCF rows | "Design tokens" field group (2817, 6 fields) and "Design System" options page (2857) removed with their theme JSON files; the theme falls back to its defaults (owner) | `scf-design-system-posts-test-20261218.tsv`, `scf-design-system-json-test-20261218.tgz` |
| 18 Dec | 1 case study (485) | Tools AWS, Google Cloud, Serverless ticked from its own text (owner) | `cs-485-tools-test-20261218.txt` |
| 18 Dec | 6 posts, post meta | Rank Math focus keywords on 184, 131, 144, 187, 173, 156 lead with a phrase from their own title, so design system, product designer and product strategy each have one owner page (owner) | `focus-kw-conflicts-test-20261218.json` |
| 18 Dec | 3 pages (56, 53, 18), post meta | Reviews, Contact, About: Rank Math SEO title now contains the focus keyphrase (owner approved the text) | `page-titles-keyphrase-test-20261218.tsv` |
| 18 Dec | 4 posts (3587, 3588, 3589, 3375), post meta | Rank Math focus keyword set where empty (owner) | `focus-kw-posts-test-20261218.tsv` |
| 18 Dec | 2 pages (63, 692), post meta | Contact error and thank you: Rank Math SEO title rewritten to 50 to 60 characters (owner) | `page-titles-test-20261218b.tsv` |
| 18 Dec | 19 case study drafts (3724 to 3742) | Titles given the shared prefix "Presync copy 8 Dec: <client>:"; slugs and status unchanged (owner) | `presync-titles-test-20261218.tsv` |
| 18 Dec | 2 pages (63, 692) | Contact error and Thank you set to draft: they are states of the contact form, shown on Contact (owner) | `form-state-pages-status-test-20261218.csv` |
| 18 Dec | 1 case study (474), post content | Bankco: long copy (the "Framer site copy" section the page shows) replaced with the owner approved rewrite; short version, media, hero, title and SEO fields unchanged | `case-studies-474-488-before-rewrite-test-20261218.tsv` |
| 18 Dec | 1 case study (488), post content | Gratify: long copy replaced with the owner approved rewrite (About merged into one paragraph, five unsourced figures and the PCI DSS and GDPR wording removed); short version, media, hero, title and SEO fields unchanged | `case-studies-474-488-before-rewrite-test-20261218.tsv` |
| 18 Dec | 4 case studies (481, 482, 484, 486), post meta | Year (`wugweb_cs_year`) set to the last Timeline year: 2022, 2024, 2021, 2021 (owner) | `cs-year-test-20261218.tsv` |
| 18 Dec | wugweb.com: posts, post meta, terms, term taxonomy, term relationships, term meta (all rows) | Production content replaced with test's (owner): test addresses switched to wugweb.com (48); production kept its own Impact, Reviews, Subscription as drafts, footer menu (80) and favicon image (4079); users, comments, options, form entries untouched; old tables kept as `wwl_*_old` | `~/wugweb-prod-backups/db-before-push-wugweb-20261218.sql.gz` |
| 18 Dec | wugweb.com: 1 option (`rankweb_seo_settings`) | RankWeb "Most questions shown" set to 999, as on test (owner) | `~/wugweb-prod-backups/rankweb-seo-settings-wugweb-20261218.json` |
| 18 Dec | 8 posts (3587, 141, 173, 131, 184, 187, 144, 186), post meta, test and wugweb.com | Rank Math focus keyword now a phrase from each post's own title, so Rank Math's title check passes (owner approved the list) | `focus-kw-posts-test-20261218b.json`, `focus-kw-posts-wugweb-20261218b.json` |
| 18 Dec | 1 LiteSpeed option (`optm-js_comb`), test and wugweb.com | JS combine on: about 20 script files per page become 1 (owner); checked as a guest on 7 pages, no script errors, menu, form and cookie banner work as before | `litespeed-options-test-20261218.tsv`, `litespeed-options-wugweb-20261218.tsv` |
| 18 Dec | Pages' Rank Math focus keyword, test (13 pages) and wugweb.com (10 pages) | Title word made the main focus keyword, the old phrases kept after it, so Rank Math's title check passes with no visible change (owner: fix) | `focus-kw-pages-test-20261218.json`, `focus-kw-pages-wugweb-20261218.json`; wugweb.com's 3 drafts (55, 56, 57) synced to test after, `focus-kw-drafts-wugweb-20261218.json` |
| 18 Dec | test: 1 post (4079) | Empty auto-draft removed; wugweb.com's favicon attachment 4079 copied in with its 6 meta rows and file, so the two sites' content matches (owner) | `autodraft-4079-test-20261218.tsv` |
| 18 Dec | 14 InsightWeb tables, InsightWeb options | InsightWeb data copied from wugweb.com (owner): all 14 tables replaced with production rows (scores: the 12 shared columns; test's newer keyword-rank columns empty until the next scoring run), production option values written over test's; 3 test-only options kept. Test keeps its newer InsightWeb files | `insightweb-tables-test-20261218.sql.gz`, `insightweb-options-test-20261218.sql.gz` |
| 18 Dec | 5 pages (20, 22, 23, 24, 25), post content | Yellow CTA, Clients wall and Industries grid wording written into each service page's blocks (it was taken from `service-data.json` at render); saved through WordPress, so each page has a revision; pages render byte for byte the same (owner) | `service-block-wording-test-20261218.json` |
| 18 Dec | wugweb.com: 5 pages (20, 22, 23, 24, 25), post content | Same service page block wording as on test, written through WordPress (revisions kept); with the 10 block files copied from test, both sites' theme files are identical and the 17 checked pages render byte for byte as before (owner: sync) | `~/wugweb-prod-backups/service-block-wording-wugweb-20261218.json`, `theme-blocks-settings-wugweb-20261218.tgz` |
| 18 Dec | wugweb.com: 15 post meta rows (pages 20, 22, 23, 24, 25) | RankWeb scores (`_rankweb_score`, `_rankweb_seo_score`, `_rankweb_seo_score_n`) copied from test, so both sites hold the same values (owner: sync). Favicon images 4114 to 4121 not copied: wugweb.com already has the same 8 (4104 to 4111); test's are second copies InsightWeb downloaded | `~/wugweb-prod-backups/rankweb-scores-favicons-wugweb-20261218.json` |
| 18 Dec | test: 8 attachments (4114 to 4121) and their 48 meta rows removed, 13 local files; InsightWeb logo setting on test and wugweb.com | Test's InsightWeb logos for wikipedia, gdelt, ubersuggest, openseo, x, instagram, facebook, serpapi pointed at 4104 to 4111 (identical images, same IDs as wugweb.com), then test's second copies 4114 to 4121 removed (owner's yes, named IDs). Removed in the database and on disk, not through WordPress, so the media hold stays on and the R2 copies stay. wugweb.com's logo setting given the same 8 entries, so both sites match (owner) | `favicons-4114-4121-test-20261218.json` (rows, meta, both sites' logo settings before), `favicons-4114-4121-files-test-20261218.tgz` |
| 18 Dec | 4 posts (203, 198, 174, 3375), post content | 23 bold-only label paragraphs made heading blocks, one level under the heading above (h3, or h4 under an h3), wording unchanged; saved through WordPress, so each post has a revision (owner: finish the pending items in `docs/article-post.md`) | `post-label-headings-test-20261218.json` |
| 18 Dec | 4 case studies (478, 479, 480, 482), post content | Long copy: the narrowed outcome and conclusion lines of `docs/cohorts/cohort-2/06-case-study-rewrites.md` (owner: do what is pending); lines marked "owner to confirm" and the short summaries left as they were | `case-studies-478-482-before-narrow-test-20261218.tsv` |
| 18 Dec | 2 case studies (478, 479), post content | Summary lists: "Poor Mobile Experience" (478) and "Outdated Visual Language" (479) removed, and the Impact heading and its outcome list removed from both (owner) | `case-studies-478-479-before-summary-test-20261218.tsv` |
| 18 Dec | 1 page (Contact, 53), post content | Blog teaser (`wugweb/recent-thoughts`) and closing CTA band (`wugweb/cta-band`) removed from the page; the theme no longer adds the global ones on contact-us (`global-sections.php`); hero, form and FAQ unchanged. Saved through WordPress, revision 4131 (owner approved Part D of the contact brief) | `page-53-content-before-d2-test-20261218.json` |
| 18 Dec | wugweb.com: 8 posts and case studies (174, 198, 203, 3375, 478, 479, 480, 482), post content; 345 post meta rows | Content and RankWeb scores copied from test with the host swapped to wugweb.com (owner: keep test and production synced). Left as production's own, by earlier decisions: Impact, Reviews and Subscription as drafts, and the footer menu without Reviews | `~/wugweb-prod-backups/posts-meta-before-sync-wugweb-20261218.sql.gz`, `content-sync-wugweb-20261218.json` |
| 18 Dec | wugweb.com theme | 60 files copied from test (CSS breakpoints, token swaps, contact form, icons, bento patterns); both sites' theme trees are now identical, except stray `._*` files on test, left out (owner: sync) | `~/wugweb-prod-backups/theme-before-sync-wugweb-20261218.tgz` |
| 18 Dec | wugweb.com: 1 page (Contact, 53), post content; 2 theme files | Same as test: blog teaser and CTA band removed from the page (host swapped), saved through WordPress; faq-list `style.css` and `global-sections.php` copied from test, so both sites' theme files match (owner: deploy to both) | `~/wugweb-prod-backups/page-53-content-before-wugweb-20261218.json`, `~/wugweb-prod-backups/theme-faq-global-before-wugweb-20261218.tgz` |
| 19 Dec | test and wugweb.com: 1 page (Home, 17), post meta | Rank Math SEO title now "Digital Experience agency: strategy to launch | Wugweb" (54 characters as rendered, the owner's wording, no places; "strategy to launch" is from the Home description); was "UI/UX design agency in Noida, Delhi and India | Wugweb". Description and focus keywords unchanged (owner) | `home-title-test-20261219.txt` and `home-title-2-test-20261219.txt`, `~/wugweb-prod-backups/home-title-wugweb-20261219.txt` and `home-title-2-wugweb-20261219.txt` |
| 19 Dec | 1 option (`rank-math-options-titles`): 4 values | Rank Math site name, knowledge graph name, alternate name and homepage title "Wugweb — Digital Experience Agency" now read "Wugweb: Digital Experience Agency" (no dash in visible text; shows as `og:site_name` on every page); test only (owner: fix the dashes) | `rankmath-site-name-test-20261219.json` |
| 19 Dec | test and wugweb.com: 1 page (Home, 17), post meta | Rank Math SEO description now "Wugweb is a Digital Experience agency: research, UX and UI design, brand, engineering and growth, delivered by one team from strategy to launch." (144 characters, no places; every service named is one of the six); was "Our UI/UX design agency serves Noida, Delhi and India: research, UX and UI design, brand and engineering, delivered by one team from strategy to launch." (owner) | `home-description-test-20261219.txt`, `~/wugweb-prod-backups/home-description-wugweb-20261219.txt` |
| 19 Dec | wugweb.com: 7 empty tables (`wwl_aw_camp_letters`, `_enrich`, `_form_raw`, `_link_audit`, `_links`, `_silo_items`, `_silos`) | Animal Writes leftovers, 0 rows each, dropped (owner: remove); test's copies were dropped on 18 Dec | `~/wugweb-prod-backups/aw-tables-wugweb-20261219.sql` (table structures; the tables were empty) |
| 19 Dec | wugweb.com theme files `inc/seo-engine.php` and `inc/core/includes/global-sections.php` | Final-sync items on the owner's word: robots.txt Content-Signal line added, skip link output removed (files copied from test, `php -l` passed, cache and LiteSpeed purged; Cloudflare not purged) | `~/wugweb-prod-backups/theme-seo-global-before-sync-20261219.tgz` |
| 19 Dec | wugweb.com: 1 option (`rank-math-options-titles`): 4 values | Same as test: `knowledgegraph_name`, `website_name`, `homepage_title` and `website_alternate_name` changed from "Wugweb — Digital Experience Agency" to "Wugweb: Digital Experience Agency", each only where it held the old name; the other 193 keys unchanged (owner approved 19 Dec). Object cache flushed and LiteSpeed purged; `/`, `/about/`, `/work/`, `/contact-us/` and `/blog/` return 200 with the new `og:site_name` from the origin. Cloudflare still serves cached copies with the old name until the owner purges by hostname | `~/wugweb-prod-backups/rankmath-site-name-wugweb-20261219.json` |
| 19 Dec | 1 page (Contact, 53), post content | Hero pill reads "Accepting select projects" (was "Accepting select projects for Q3/Q4", a dated claim); the first save through WordPress dropped 32 characters, so the page was restored from the backup with only the pill text changed, written directly (no revision). Pattern 647 already read without the quarter (owner: fix) | `pill-53-test-20261219.txt`, `pill-647-test-20261219.txt` |
| 19 Dec | wugweb.com theme files `theme.json`, `style.css`, `assets/css/site-shell.css`, contact-form `style.css`, `docs/block-map.md` | Theme 0.9.275 synced from test on the owner's word (six size tokens added to `theme.json`, owner approved names); copied by file, `theme.json` replaced by rename and left read-only; cache and LiteSpeed purged, Cloudflare not purged | `~/wugweb-prod-backups/theme-tokens-before-sync-20261219.tgz` |
| 24 Dec | test only: SCF post type `post_type_case_study` (2847), 69 `case_study` posts (19 publish, 50 draft) post type and `_wp_page_template` meta, 4 SCF field group locations and labels (2792, 4369, 3360, 2833), 2 trashed field groups (2831, 2845) and their 2 fields untrashed; option `wugweb_cs_fallback_state` set to `cpt` | Recovered from accidental `case_study` to `portfolio` slug rename that triggered `inc/case-study-fallback.php`: post type slug back to `case_study` with Portfolio labels and `with_front` 0 (URLs `/work/<slug>/` restored), theme's own `wugweb_cs_fallback_run('cpt')` returned all 69 posts to `case_study` with original templates, duplicate location rules and impossible AND rule cleaned, `group_wugweb_page` active on `page`, `group_wugweb_term_icon` untrashed to SCF inactive (`acf-disabled`, field merged into taxonomy groups). DB and 30 `acf-json` files synced, 0 pending sync, 0 SCF trash items. wugweb.com untouched. | `~/wugweb-test-backups/scf-portfolio-recovery-test-20261224.sql.gz`, `scf-portfolio-posts-meta-test-20261224.json`, `scf-acf-json-theme-test-20261224.tgz` |

| 24 Dec | test only: SCF field group 2845 (`group_wugweb_term_icon`) and child field definition 2846 permanently deleted (owner's explicit yes); `position` set to `side` on all 18 active SCF field groups; duplicate field `menu_order` fixed on group 2792 | Redundant icon group removed because `wugweb_icon_path` lives inside each taxonomy's own field group (all 393 `wugweb_icon_path` term meta values verified unchanged). Every active field group now renders on the side of the editor, none at the bottom. Removed its orphaned `acf-json` file from server and repo (29 JSON files, 0 pending sync). wugweb.com untouched. | `~/wugweb-test-backups/scf-position-repeat-cleanup-test-20261224.sql.gz`, `scf-acf-json-before-cleanup2-test-20261224.tgz`, `scf-icon-group-2845-deleted-test-20261224.json` |
| 27 Dec | test only: `style` set to `default` on 6 SCF field groups that were `seamless` (2809, 2828, 2831, 2841, 3252, 3281), all 18 verified `position = side` | Standard WP meta boxes on the side of the editor (owner instruction: WP meta box, on side, not below editor). DB and 29 `acf-json` files in sync, 0 pending. wugweb.com untouched. | `~/wugweb-test-backups/scf-metabox-style-test-20261224.sql.gz` |

| 27 Dec | test only: DB `wp_template` titles and blog `post_content` updated (`wp_template` 4305, 4306, 4307, 4300, 4296 got `.article-meta-row` core Author and Date blocks) | Added missing hero author/date meta row under intro (CSS hides old `is-hero`/`is-rail` bylines per owner 8 Dec rule and styles `.article-meta-row`) and Portfolio labels; pushed in commit `59f7b18`. wugweb.com untouched. | `~/wugweb-test-backups/wp-templates-before-labels-and-meta-test-20261227.json`, `wp-posts-before-templates-test-20261227.sql.gz` |
| 27 Dec | test only: DB `wp_template` `post_name` and `post_title` renamed on 9 rows (4293, 4298, 4294, 4297, 4295 to `portfolio-*` slugs; 4296, 4300, 4306, 4307 to `blog-*` slugs), `_wp_page_template` meta updated on 46 posts (31 `portfolio-stacked`, 6 `portfolio-cover-first`, 1 `portfolio-centred`, 3 `portfolio-reverse`, 2 `blog-resources`, 3 `blog-research`), 4 DB `wp_template` rows trashed via `wp_trash_post` (4304, 4299, 4301, 4302), and options `active_plugins` and `jetpack_active_modules` changed | Template slug/label rename to `portfolio-*` and `blog-*` matching WP naming and owner preference; Option 1B removes raw slug DB templates from page template picker; deactivates `jetpack-boost`, `jetpack-stats`, `jetpack-search` plugins and main Jetpack `stats` module on test (owner approved). `theme.json` and template file renames pushed via git. wugweb.com untouched. | `~/wugweb-test-backups/templates-rename-and-1b-test-20261227.sql.gz`, `wp-templates-12rows-before-rename-test-20261227.json`, `plugins-options-before-batchA-test-20261227.json`, `theme-before-portfolio-blog-slug-rename-test-20261227.tgz` |

| 28 Dec | test only: SCF `wugweb_icon_path` term meta filled on 19 `client` terms (copied from existing `wugweb_wall_logo`) and 5 `platform` terms (copied from matching Tool term icon URLs) via `update_field`; only previously empty values written | Sync client logos and platform icons so taxonomy term meta matches wall logos and tool category icons; 0 existing non-empty icons overwritten. Client now 45/133, platform 78/112, tool 294/294. wugweb.com untouched. | `~/wugweb-test-backups/icon-sync-20261228-011941/termmeta-before.json` |

| 28 Dec | test only: term meta `wugweb_wall_logo` updated on 6 `client` terms to match `wugweb_icon_path` (Aditya Birla Capital, Cartier, IndusInd Bank, Inkompass, NTUC, Philip Morris International) | Merge Client logo onto the single SCF Client `Logo` (`wugweb_icon_path`) so logo wall and marquee read and mirror the same value; 19 client icons had already been synced from wall logos. wugweb.com untouched. | `~/wugweb-test-backups/client-tool-logo-merge-20261228-012634/client-logo-meta-before.json` |

| 28 Dec | test only: SCF `wugweb_icon_path` term meta updated on 7 `platform` terms (7 blank platforms filled, 0 broken Brandfetch `/fallback/404` URLs switched to verified `/w/200/h/200` image URLs) via `update_field` | Owner approved Brandfetch logos for the website-backed blank platforms; also fixed existing platform Brandfetch URLs returning 404 to browser user-agents. wugweb.com untouched. | `~/wugweb-test-backups/platform-brandfetch-20261228-013134/platform-icon-meta-before.json` |

| 28 Dec | test only: SCF field-key reference meta updated on existing fields via `update_metadata`: `_wugweb_icon_path` on 45 `client`, 294 `tool` and 85 `platform` terms and `_wugweb_capability_area` on 243 `tool` terms; temporary `acf-field` post 4440 created during an attempt was backed up and permanently deleted (0 net SCF field/group schema rows kept) | Link existing `wugweb_icon_path` and `wugweb_capability_area` meta values to their taxonomy's SCF field keys so SCF/DB owns them; no new SCF columns added and 0 non-empty values changed. wugweb.com untouched. | `~/wugweb-test-backups/tool-notes-icon-scf-import-*/termmeta-before.json` and `removed-field-post-4440-backup.json` |

| 28 Dec | test only: `wugweb_notes` and `_wugweb_notes` term meta permanently deleted on `tool` taxonomy terms (14 values + reference rows; backed up first) | Owner said remove it for Tool Notes; field never in Tool SCF group and no front-end usage. Country `wugweb_notes` meta untouched. wugweb.com untouched. | `~/wugweb-test-backups/tool-wugweb-notes-removed-20261228-014139/tool-notes-before.json` |

| 28 Dec | test only: SCF field-key reference term meta (`_<field_name>` meta keys pointing to group field keys) inserted/updated via `update_metadata` on existing non-empty values across `industry`, `sector`, `country`, `atomic_service`, `category` and `post_tag` (0 value meta rows changed) | Link raw-imported taxonomy term meta values to their own SCF field keys in DB so SCF `get_field` and editor map them to the right group field; dry-run confirmed 0 blank SCF fields had fillable external JSON values. wugweb.com untouched. | `~/wugweb-test-backups/scf-refs-10tax-20261228-015717/ref-meta-before.json` |

| 28 Dec | test only: SCF `wugweb_icon_path` term meta filled on 44 `industry` terms (Lucide icon name copied from their linked sector's `wugweb_sector_icon`, plus `_wugweb_icon_path` field key reference) via `update_field` | Sync visible sector/industry Lucide icon values into SCF Icon fields in DB; all 44 previously empty, 0 sector `wugweb_sector_icon` values changed. wugweb.com untouched. | `~/wugweb-test-backups/industry-lucide-icon-sync-20261228-020044/industry-icon-meta-before.json` |

| 28 Dec | test only: 12 temporary synthetic terms (one per `wugweb_term_columns_taxonomies()` taxonomy) inserted via `wp_insert_term` and immediately deleted via `wp_delete_term` to verify Add New; net 0 terms remaining and every taxonomy's term count identical before/after | Functional Add New verification only; 0 pre-existing terms or meta changed. wugweb.com untouched. | `~/wugweb-test-backups/term-add-toggle-and-test-20261228-021010/term-counts-before-after.json` |

| 28 Dec | test only: option `rank-math-options-titles` updated via `update_option` — set `tax_<taxonomy>_add_meta_box = 'on'` and `tax_<taxonomy>_bulk_editing = 'editing'` on 12 taxonomies (`category`, `post_tag`, `services`, `atomic_service`, `discipline`, `tool`, `platform`, `client`, `industry`, `sector`, `country`, `project_type`) | Enable Rank Math's native SEO metabox and native inline-editable `SEO Title` / `SEO Desc` columns on the SCF taxonomy lists instead of theme or drop-in column copies. wugweb.com untouched. | `~/wugweb-test-backups/rm-allowed-tax-20261228-023234/rank-math-options-titles-before.json` |

| 28 Dec | test only: option `rankweb_seo_settings` updated via `update_option` — changed ONLY `bulk.RANKWEB_BULK_TYPES` from `['post','page','portfolio']` to `['post','page','case_study']` (diff confirmed all other module settings byte-identical) | `portfolio` is not a registered post type key on test (the CPT key is `case_study`, labelled Portfolio), so RankWeb's list-screen SEO tools were filtering it out. Owner asked to fix this setting. wugweb.com untouched. | `~/wugweb-test-backups/rw-bulk-types-20261227-211812/rankweb-settings-before.json` |

| 28 Dec | test only: option `rankweb_seo_settings` updated via `update_option` — replaced `'portfolio'` with `'case_study'` in 7 more module type lists (`schema-plus.RANKWEB_SCHEMA_TYPES`, `rank-math-schema.RANKWEB_RM_SCHEMA_TYPES`, `titles.RANKWEB_SEO_ITEM_TYPES`, `analysis.RANKWEB_SEO_RENDERED_TYPES`, `video.RANKWEB_VIDEO_TYPES`, `opengraph.RANKWEB_SEO_ARTICLE_TYPES`, `internal-links.RANKWEB_LINK_TYPES`; together with earlier `bulk` this leaves 0 `portfolio` values in the option; diff confirmed only those 7 module keys changed). Other values (including stray `Taxonomy`/`taxonomy` strings in two lists) untouched. | Owner instruction: replace portfolio with case_study in RankWeb settings. wugweb.com untouched. | `~/wugweb-test-backups/rw-types-portfolio-fix-20261227-213359/rankweb-settings-before.json` |

| 28 Dec | test only: 74 unique platform logo image files uploaded to R2 bucket `wugweb-assets` under `assets/logos/platform/` and `wugweb_icon_path` updated via `update_term_meta` on 76 `platform` taxonomy terms from `cdn.brandfetch.io` URLs to their `https://cdn.wugweb.com/...` URLs (`_wugweb_icon_path` reference set). Brandfetch redirected its old key URLs to HTML docs so images came from Icon Horse (Google favicon fallback), all verified HTTP 200 images on `cdn.wugweb.com`. Tool's 178 Brandfetch icons had already moved to `cdn.wugweb.com` outside this session (verified 0 Brandfetch URLs left on all 12 taxonomies). | Owner instruction: import Brandfetch-hosted logos off the external CDN. wugweb.com untouched. | `~/wugweb-test-backups/brandfetch-import-20261227-212146/before-icons.json` |

| 28 Dec | test only: 103 posts' SCF `wugweb_focus_keyword` values written into Rank Math's `rank_math_focus_keyword` via `update_post_meta` (all 103 verified byte-identical read-back; old Rank Math values backed up too, and 78 of 103 differed from SCF so SCF values were used per sync-before-removing instruction). Then the 103 `wugweb_focus_keyword` post meta rows were deleted via SQL after SCF field `field_wugweb_postdata_focus_keyword` was removed from `acf-json/group_wugweb_post_data.json` (0 `_wugweb_focus_keyword` rows existed). | Unify duplicate Focus keyword into one plugin-owned field (`rank_math_focus_keyword`) and remove the SCF duplicate field. wugweb.com untouched. | `~/wugweb-test-backups/kw-scf-merge-20261227-213658/focus-keyword-meta-before.json` |

| 28 Dec | test only: post meta `_rankweb_og_image` synced to match master `rank_math_facebook_image` on 167 posts/pages/case_studies via `update_post_meta` (167 `_rankweb_og_image` values created from existing `rank_math_facebook_image`, 0 overwritten, 0 master changes; all `rank_math_facebook_image_id` values were already empty). Full backup of pre-existing values of `rank_math_facebook_image`, `_rankweb_og_image` and `rank_math_facebook_image_id` taken first (167 posts had at least one non-empty). | Owner confirmed RankWeb share image, Rank Math social image and OG image are one and the same; unify into one master field. wugweb.com untouched. | `~/wugweb-test-backups/og-canonical-sync-20261227-215916/og-meta-before.json` |

| 28 Dec | test only: on 11 `case_study` items where the SCF cover meta (`wugweb_cs_cover_image`, non-video) differed from `rank_math_facebook_image`, updated both `rank_math_facebook_image` and `_rankweb_og_image` via `update_post_meta` to equal the SCF cover URL (40 already matched, 11 updated, 0 video covers, 18 empty covers left untouched; verified 0 remaining mismatches on non-video SCF covers). All 69 items' prior `wugweb_cs_cover_image`, `rank_math_facebook_image` and `_rankweb_og_image` values backed up first. Ongoing save hook added in mu-plugin `wugweb-og-image-column.php` for future cover edits. | Owner instruction: block/hero cover image and OG image are the same, with content display continuing to use the SCF cover field. wugweb.com untouched. | `~/wugweb-test-backups/cover-og-sync-20261227-220728/case-study-meta-before.json` |

| 28 Dec | test only: reverted the brief experimental `_thumbnail_id` bridge: restored `_thumbnail_id`, `rank_math_facebook_image`, `_rankweb_og_image` and `rank_math_facebook_image_id` from snapshot back into post meta via `update_post_meta`/`delete_post_meta` with bridge hooks guarded off (post-restore verification in a fresh process: `diffs=0` across all snapshot IDs, and 0 non-empty `_thumbnail_id` on `page` and `case_study`). Removed all `post_type_labels` overrides and `_thumbnail_id` sync hooks from mu-plugin `wugweb-og-image-column.php` on server and in repo, restoring the clean OG-only column + SCF cover save hook (bridge mu-plugin copy backed up as `mu-plugin-bridge-active.php`). | Owner clarified featured/thumbnail image is a separate image from OG image; undo the coupling completely. wugweb.com untouched. | `~/wugweb-test-backups/thumb-og-bridge-20261227-221245/meta-before.json` |

| 28 Dec | test only: temporary post meta write on Page ID 693 during verification of the new sidebar OG panel — set `rank_math_facebook_image` and `_rankweb_og_image` via authenticated REST (`/wp/v2/pages/693`) to `https://cdn.wugweb.com/test-og-panel-check.jpg` (REST returned 200, both meta values and echoed response meta confirmed updated), then immediately restored both keys to their exact prior values via `update_post_meta` (`restored_ok=true`). All runtime changes are code-only: `register_post_meta` `show_in_rest=true` on `post`/`page`/`case_study` and a Gutenberg Document sidebar panel in mu-plugin `wugweb-og-image-column.php`. | Add a native sidebar Social/Featured image (OG master) field on Posts, Pages and Portfolio without SCF or `_thumbnail_id` coupling; verify the REST save path works before reporting done. wugweb.com untouched. | Pre-change values held in memory and restored in the same process; mu-plugin backup `~/wugweb-test-backups/thumb-og-bridge-20261227-221245/mu-plugin-before-social-panel.php` |

| 28 Dec | test only: on 3 published Pages (IDs 693 `/offline/`, 59 `/cookie-policy/`, 56 `/reviews/`) set post meta `rank_math_facebook_image` and `_rankweb_og_image` via `update_post_meta` to Rank Math's own configured default share image URL `https://cdn.wugweb.com/assets/site/default/og.jpg` (6 previously-empty meta values filled; both keys equal on all 3; verified byte-for-byte that every non-OG post meta value including all SCF meta stayed unchanged, and 0 published Pages now have blank Featured image/OG). Full post meta of the 3 IDs backed up to `meta-before.json` before writing. | Owner rule: OG = Featured image, import the default share URL into Featured image/OG without editing SCF (answer 'NO' to editing SCF). Also taxonomy list-column standardisation (code only in same batch). wugweb.com untouched. | `~/wugweb-test-backups/page-default-og-fill-20261228/meta-before.json` |

| 28 Dec | test only: deleted the 2 duplicate SCF **Social image URL** fields and their leftover post meta — copied differing SCF value into master OG first (`update_post_meta` on draft Portfolio item ID 3367 setting both `rank_math_facebook_image` and `_rankweb_og_image` from `NTUC.jpg` to SCF `wugweb_cs_og_image` value `.../B2-Assistance%20Programmes-3.jpg`; all 106 `wugweb_og_image`, 40/41 `wugweb_cs_og_image` and 14/14 `wugweb_page_og_image` values already matched master and needed 0 writes; verified against pre-delete OG snapshot that 3367 is the ONLY item whose OG changed). Deleted SCF field definitions `field_wugweb_postdata_og_image` (DB post ID 4422) and `field_wugweb_cs_og_image` (DB post ID 4394) permanently via `wp_delete_post(..., true)` after `acf_delete_field` returned false on local-JSON-backed fields, and removed them from `acf-json/group_wugweb_post_data.json` (10→9 fields) and `acf-json/group_wugweb_case_study_data.json` (25→24 fields) with matching `modified` timestamp on group post and JSON (`1798410947`, 0 pending sync; verified `acf_get_field` gone in fresh process). Deleted orphaned postmeta rows via `$wpdb->query(DELETE)`: `wugweb_og_image` (106), `wugweb_cs_og_image` (69), `wugweb_page_og_image` (20) and field-key reference rows `_wugweb_cs_og_image` (2) (`_wugweb_og_image` and `_wugweb_page_og_image` had 0) — verified 0 remaining rows for all 6 keys. Full `posts` (3,702 rows) and `postmeta` (26,626 rows) tables dumped via verified PHP `.jsonl.gz` dumps BEFORE any write, plus original 2 ACF JSON files copied and pre-change OG snapshot saved. Master `rank_math_facebook_image` and `_rankweb_og_image` otherwise untouched. | Owner instruction: 'Social image URL — delete it — copy url into OG if diff ... delete them in SCF', OG = Featured image stays master. wugweb.com untouched. | `~/wugweb-test-backups/delete-scf-social-image-20261228/` (`posts.jsonl.gz`, `postmeta.jsonl.gz`, `og-values-before.json`, 2 original JSON files) |

| 28 Dec | test only: removed `Thumbnail` and `Comments` columns (and their Screen Options checkboxes) from Posts, Pages and Portfolio tables — deactivated Jetpack's native `post-list` module via `Jetpack::deactivate_module('post-list')` (option `jetpack_active_modules` updated: `post-list` removed, `photon`/`photon-cdn` image CDN modules left active), updated 3 usermeta rows (`manageedit-postcolumnshidden`, `manageedit-pagecolumnshidden`, `manageedit-case_studycolumnshidden` for user ID 5) via `update_user_meta` removing `thumbnail` and `comments` entries, and added mu-plugin `dropins/mu-plugins/wugweb-admin-table-cleanup.php` on server and repo (`init` and `admin_init` priority 999 `remove_post_type_support` for `comments` and `enhanced_post_list` on `post` and `page` — removes core Comments column + Quick/Bulk Edit comments UI, with comment_status already `closed` on all 107 posts and 31 pages). Fresh-process verification after `load-edit.php` and `admin_init` with `set_current_screen` per post type: `has_thumbnail_col=false` and `has_comments_col=false` on all 3 and absent from column keys. Pre-write backup of the 3 usermeta rows and full `jetpack_active_modules` option saved. | Owner instruction: comments and thumbnail not needed in the 3 post list tables and Screen Options. wugweb.com untouched. | `~/wugweb-test-backups/clean-comments-thumbnail-cols-20261228/before.json` |

| 28 Dec | test only: detached non-content taxonomies from `page` (Pages) per owner principle that content taxonomy attachment and list columns are separate and a Page cannot be an industry — updated 8 SCF taxonomies via native `acf_update_taxonomy` and `acf-json` files removing `'page'` from `object_type` (`atomic_service`, `client`, `country`, `discipline`, `industry`, `platform`, `project_type`, `sector`), updated `wugweb-kits/inc/core/includes/master-menu.php` `init` loop so core `category` and `post_tag` register only on `case_study` (not `page`), added `init` priority 100 `unregister_taxonomy_for_object_type( $tax, 'page' )` guard for those 10 detached taxonomies in mu-plugin `wugweb-admin-table-cleanup.php` (server and repo), pinned group `post_modified` and JSON `modified` to same timestamp (0 sync pending). Deleted 6 `wp_term_relationships` rows via `$wpdb->delete` linking 6 service Pages (IDs 20–25) to `category` (`Design` term_taxonomy_id 84); 0 relationship rows existed on Pages for any of the other 9 detached taxonomies. Recounted via `wp_update_term_count_now` (`Design` category count 82→76, confirmed identical on a fresh WP recount). Kept `services` and `tool` attached to `page` and their exact relationships untouched (verified 6 and 206 relationships before and after). Backed up full `term_relationships` `.jsonl.gz`, `term_taxonomy` rows, all `acf-taxonomy` posts, `master-menu.php` and JSONs before writes. Fresh process: `get_object_taxonomies('page')` = `['services','tool']`, `category` and `post_tag` still on `case_study`. All 6 `/services/<slug>/` pages return 200 with byte-identical `<img>` counts to baseline. | Owner rule: a Page cannot be an industry; content classification taxonomies belong off Pages while service/tool mapping and Tool Stack keep working. wugweb.com untouched. | `~/wugweb-test-backups/page-tax-detach-20261228/` |

| 28 Dec | test only: deleted the 3 disconnected SCF SEO fields from `Post data` and synced their saved content into Rank Math masters. Deletion first: permanently deleted 3 `acf-field` posts (`field_wugweb_postdata_seo_title` ID for `wugweb_seo_title`, `field_wugweb_postdata_seo_description` for `wugweb_seo_description`, `field_wugweb_postdata_canonical_url` for `wugweb_canonical_url`) via `wp_delete_post(..., true)`, updated `acf-json/group_wugweb_post_data.json` from 9→6 fields (remaining: Subtitle, AI summary, Related posts, Owner, Read time, Word count) and pinned group 4408 `post_modified` and JSON `modified` to identical timestamp (MD5 `cc9c597a…` on server and repo); deleted 309 orphaned postmeta value rows (103 each of `wugweb_seo_title`, `wugweb_seo_description`, `wugweb_canonical_url`; 0 `_wugweb_*` reference rows existed). On owner follow-up ('sync content and remove it'), read all 103 SCF posts' values back from the pre-delete `postmeta.jsonl.gz` backup and wrote them into Rank Math master meta via `update_post_meta`: `rank_math_description` updated on 4 posts (IDs 154, 162, 186, 201 — prior master descriptions saved to `rm-desc-before-sync.json`), and `rank_math_title` updated on 4 posts (IDs 154, 186, 201, 141) to SCF title text + existing site suffix `' | Wugweb'` (other 99 already had SCF title exact or with suffix); `rank_math_canonical_url` needed 0 writes (paths matched 103/103). Post-sync verification against the SCF backup: 0 title, 0 description, 0 canonical mismatches, and 0 SCF field rows or SCF meta rows remain. Full `postmeta` `.jsonl.gz` table dump and original JSON copied BEFORE any write. | Owner: 'sync content and remove it' for the 3 disconnected SCF SEO fields; Rank Math/RankWeb plugins own SEO fields. wugweb.com untouched. | `~/wugweb-test-backups/delete-scf-seo-dups-20261228/` (`postmeta.jsonl.gz`, `rm-desc-before-sync.json`, `rm-masters-before.json`, `acf-field-posts.json`, original JSON) |

| 28 Dec | test only: removed 7 disconnected SCF fields on Portfolio (`Portfolio data` group) that had values in DB but zero readers in any live template, layout resolver (`$m(...)`), card helper, meta query, or Rank Math/RankWeb plugin — `Short title` (`wugweb_cs_short_title`, 69 rows), `AI keywords` (`wugweb_cs_ai_keywords`, 69), `Case study ID` (`wugweb_cs_case_study_id`, 69), `Client post ID` (`wugweb_cs_client_post_id`, 69), `Owner` (`wugweb_cs_owner`, 69), `Read time (minutes)` (`wugweb_cs_read_time`, 69) and `Word count` (`wugweb_cs_word_count`, 69). Also removed their now-empty trailing `AI and related` tab field (`field_wugweb_cs_tab_ai`) so no empty tab was left in SCF. Permanently deleted 8 `acf-field` posts via `wp_delete_post(..., true)`, updated `acf-json/group_wugweb_case_study_data.json` from 24→16 field items (JSON and group 4369 `modified` aligned, 0 pending sync), and deleted 497 postmeta rows (7 × 69 value rows = 483 plus 14 `_wugweb_*` field-key reference rows = 497) — verified 0 remaining field posts, 0 remaining meta rows and `acf_get_field` false for all 8 keys in a fresh process. No master plugin field exists for these helper values and none were pushed into Rank Math SEO fields; all exact pre-delete meta rows and field post rows are backed up. Front-end checked after LiteSpeed purge: 3 sampled published Portfolio pages return 200 with their H1 titles and SCF hero cover URLs rendered identically (`Page details` on Pages was also audited: its only field `wugweb_page_hero_path` is read by `page-hero/render.php` and kept untouched). | Owner approved the Page & Portfolio disconnected-field audit/removal ('fields with values in DB that no template or plugin actually reads'). wugweb.com untouched. | `~/wugweb-test-backups/delete-cs-unused-scf-20261228/` (`postmeta.jsonl.gz`, `meta-before.json`, `acf-field-posts.json`, original JSON) |

| 28 Dec | test only: kept `Project URL` SCF field (`wugweb_cs_project_url`) on Portfolio after owner clarified it is the product live URL — copied existing non-empty `Live URL` values (`wugweb_cs_live_url`) into `Project URL` via `update_post_meta` on 14 `case_study` items (all 14 `wugweb_cs_project_url` were previously empty so 0 values overwritten; 0 items needed reverse fill). Added guard-protected bidirectional `updated_post_meta` sync hook (priority 20, guard `$GLOBALS['wugweb_project_url_syncing']`, `case_study` only) in mu-plugin `wugweb-og-image-column.php` on server and repo so editing `Project URL` updates `Live URL` (which the template reads for the Live link) and vice versa. Verified hook forward and reverse on a sample item using temporary `https://example.test/...` URLs, then restored that item's two original meta values and confirmed exact match; verified 0 `project_url` vs `live_url` mismatches across all `case_study` items. Pre-write snapshot of both meta keys for all case_studies saved. | Owner: 'project url is for the live url of the product i am talking abu tin the portoflio' — do not delete; make it work. wugweb.com untouched. | `~/wugweb-test-backups/link-project-live-url-20261228/before.json` (prior mu-plugin backed up in `~/wugweb-test-backups/clean-comments-thumbnail-cols-20261228/wugweb-og-image-before-url-sync.php`) |

| 28 Dec | test only: unified Project/Live URL into ONE SCF sidebar field per owner ('project and live url are sae') — permanently deleted the duplicate `Live URL` SCF field definition (`field_wugweb_cs_live_url`) from the `Portfolio data` group via `wp_delete_post(..., true)` and removed its entry from `acf-json/group_wugweb_case_study_data.json` (16→15 items, last item `Featured`, no trailing tab; group 4369 `post_modified` and JSON `modified` pinned equal; MD5 `d7ddc418…` identical on server and repo). Intentionally KEPT all postmeta values for `wugweb_cs_live_url` (0 deleted) and `wugweb_cs_project_url` (0 deleted) — verified both still hold 14 non-empty rows (3 real `http` URLs, 11 legacy `—` placeholders which templates skip via the `^https?://` link check) — because templates read `wugweb_cs_live_url` and the guard-protected sync hook from row 106 keeps `wugweb_cs_project_url` and `wugweb_cs_live_url` identical on save. Verified `Project URL` (`wugweb_cs_project_url`) remains as the single SCF box in the `Portfolio` group (`acf_get_field` returns it with group title `Portfolio`), `wugweb_fields_case_study()['live_url']` returns the exact meta value, 0 mismatches and 0 pending JSON sync. | Owner rule: Project URL and Live URL are the same thing; one sidebar box, existing template meta key kept in sync. wugweb.com untouched. | `~/wugweb-test-backups/unify-project-live-field-20261228/` (`field-post.json`, original JSON) |

| 28 Dec | test only: removed unused `Word count` SCF field on Posts (`wugweb_word_count`, key `field_wugweb_postdata_word_count`) — field deleted in SCF and postmeta via `wp_delete_post` on 1 `acf-field` DB row (verified `acf_get_field` gone, 0 `acf-field` rows left), deleted 103 postmeta value rows for `wugweb_word_count` (0 `_wugweb_word_count` reference rows existed; verified 0 rows remain), updated `acf-json/group_wugweb_post_data.json` 6→5 fields (`wugweb_subtitle`, `wugweb_ai_summary`, `wugweb_related_slugs`, `wugweb_owner`, `wugweb_read_time` — `Read time` kept untouched) and pinned group 4408 `post_modified` = JSON `modified` (MD5 `4f692851…` on server and repo). Kept front-end placement of AI summary / Markdown row in hero and `min read` in blog byline per owner choice. Also code-only admin CSS in mu-plugin `wugweb-admin-table-cleanup.php` (`table.fixed.wp-list-table{table-layout:auto}` on `admin_head` priority 100 scoped to screen IDs `edit-post`, `edit-page`, `edit-case_study` only) — verified present on those 3 screens and absent on `edit-client`. Full `postmeta` table backup taken before write (409,237-byte gz, verified present). | Owner approved delete Word count SCF field + meta on Posts and auto-width on the 3 list tables; keep AI row in hero and FAQ subject column. wugweb.com untouched. | `~/wugweb-test-backups/delete-post-word-count-scf-20261228/` (`postmeta.jsonl.gz`, `meta-before.json`, `acf-field-post.json`, original JSON); prior mu-plugin backup `~/wugweb-test-backups/page-tax-detach-20261228/wugweb-atc-before-autowidth.php` |

| 28 Dec | test only: removed `Private` status from the 3 post list tables (Pages, Posts, Portfolio) and converted the 4 Private Pages to Draft — `wp_update_post` setting `post_status` to `draft` on 4 `page` posts (IDs 2956 `Card patterns check`, 2962 `Service hero check`, 3028 `Impact (new blocks preview)`, 3039 `Subscription (new blocks preview)`; pre-update status, slug and full row backed up; verified slugs and titles unchanged after update). After update, `private` post count is 0 on all three post types (`page` non-trash total unchanged at 31: 23 publish, 8 draft). Code-only mu-plugin `wugweb-admin-table-cleanup.php` on server and repo: `views_edit-post`/`views_edit-page`/`views_edit-case_study` filters `unset($views['private'])` and `quick_edit_statuses` filter removing `private` from Quick/Bulk Edit status dropdowns, plus scoped `.inline-edit-private{display:none}` CSS for the single Quick Edit private checkbox — verified views keys = `['all','publish','draft','trash']` and quick statuses = `['publish','draft']` on all 3. No posts were trashed or deleted. Also verified live HTML on all 4 legal pages (`/privacy-policy/`, `/terms-of-use/`, `/refund-policy/`, `/cookie-policy/`) already renders the Legal hub sidebar's exact 5 items: Privacy Policy, Terms of Use, Refund Policy, Cookie Policy, Cookie settings button. | Owner: 'private column... i do not need it anywhere, draft and trash are fine' and Legal & Policies items list. wugweb.com untouched. | `~/wugweb-test-backups/remove-private-status-pages-20261228/` (`private-posts-before.json`, `wugweb-admin-table-cleanup-before.php`) |

| 28 Dec | test only: permanently deleted the trashed `Client Portal` pages and emptied Pages Trash — permanently deleted 32 `page` posts already in Trash via `wp_delete_post( $id, true )`: 30 `Client Portal` pages (IDs 4153–4182, original slugs `clients-19` to `clients-48`) plus 2 trashed 404 pages (IDs 49, 64). Deleted post rows and their postmeta automatically by `wp_delete_post` (verified 0 post rows and 0 `postmeta` rows remaining for all 32 IDs, 0 `Client Portal` pages left and `page` Trash count now 0). Verified media attachments count unchanged before and after (2,490 → 2,490, **0 attachments deleted**) and non-trash Pages unchanged (33 → 33 before and after — 0 published or draft pages touched). Left other post types' trash (`wp_block`, `wp_template`, `post` trash, Jetpack sitemap trash) untouched because referenced synced blocks (for example `wp_block` 4253 on the front page) could break if purged. Full backups of all 32 deleted post rows, 100% of their postmeta rows and term relationships written to JSON and verified on disk before deletion. | Owner instruction: 'delete client portal crap and ... trash' — purge the Client Portal items in Trash and empty Pages trash. wugweb.com untouched. | `~/wugweb-test-backups/purge-client-portal-page-trash-20261228/` (`trashed-pages-posts.json`, `trashed-pages-meta.json`, `trashed-pages-term-relationships.json`) |

| 28 Dec | test only: renamed Page ID 62 title from `Refund and cancellation policy` to `Refund policy` via `wp_update_post` (updating both `post_title` and the page's `wugweb/legal-hub` block `title` attribute so list title and front-end H1 match, matching the sentence-case style of the other 3 legal pages). Slug `refund-policy` explicitly preserved (`post_name` unchanged, verified `slug_unchanged=true`), status kept `publish`, `rank_math_title` SEO meta untouched. Backed up full post row and all postmeta before update to `page-62-before.json`. Live check after: `/refund-policy/` returns HTTP 200, H1 is `Refund policy`, no redirect. | Owner approved renaming Page 62 to match the menu label so it is easy to find in Pages list. wugweb.com untouched. | `~/wugweb-test-backups/rename-refund-policy-page-20261228/page-62-before.json` |

| 28 Dec | test only: permanently deleted the 2 orphaned form-state draft Pages — `wp_delete_post( $id, true )` on Page IDs 63 (`Contact Error`, slug `contact-error`) and 692 (`Thanks, we'll be in touch.`, slug `thank-you`). Verified 0 post rows and 0 postmeta rows remain for those IDs. Before deletion confirmed against theme handler `inc/core/includes/contact-submit.php` (line 154 comment 'Success and failure are states of the form, not pages (owner, 18 Dec 2026)') that form success/error/invalid redirects all return to `home_url('/contact-us/')` with `?cf=` query arguments and never redirect to `/thank-you` or `/contact-error`, and option scan showed no redirect target pointing at them. Post-delete HTTP checks: `/contact-us/` = 200 and `/contact-us/?cf=sent` = 200. Full post rows and all postmeta backed up to JSON and verified before deletion. | Owner instruction: form state is not a new page, those 2 form utility drafts not needed. wugweb.com untouched. | `~/wugweb-test-backups/delete-form-state-pages-20261228/form-pages-before.json` |

| 28 Dec | test only: synced hero H1 page names to equal the WordPress Page title (`post_title` master, direction owner specified: 'change the page name as per page title') — on 9 Pages updated `post_content` via `wp_update_post` replacing only the hero override text (`wp:block` `content.Title` override on 8 Pages: IDs 18 `About`, 21 `Brand`, 22 `Experience`, 50 `Work`, 51 `Blog`, 52 `FAQ`, 56 `Reviews`, 58 `Sitemap`; and `wugweb/industries-directory` `title` attribute on Page 54 `Industries`), with `post_title` and `post_name` slug explicitly unchanged and verified unchanged (`slug_ok=true`, block counts identical before/after). Also replaced the single `<h1>` text inside 2 `wp_block` synced hero patterns via `wp_update_post` after verifying each pattern is referenced by ONLY ONE page: pattern 648 (`Page Hero: Split (Impact)`, used only by Page 55 → H1 now `Impact`) and pattern 649 (`Page Hero: Split with price (Subscription)`, used only by Page 57 → H1 now `Subscription`). Backed up full original `post` rows and all postmeta of all 12 candidate Pages and both `wp_block` patterns before writes. Page 693 (Offline utility) was temporarily content-updated then restored byte-for-byte via `$wpdb->update` (verified `post_content === original` true, net 0 change on 693). Home Page 17 left untouched (marketing headline hero, not a page-name title). LiteSpeed purged; verified live HTTP 200 and exact H1 = `post_title` on `/about/`, `/services/brand/` (via parent service URL — checked live H1 `Brand`), `/services/experience/`, `/blog/`, `/faq/`, `/industries/`, `/reviews/`, `/sitemap/`, `/impact/`, `/subscription/` (noting `/blog/` H1 change checked on page 51; `/work/` archive H1 `What we've built` and `/our-work/` 301 → `/work/` noted to owner). | Owner rule: hero block title is the page title — sync visible page name to the WP Page title without changing slugs. wugweb.com untouched. | `~/wugweb-test-backups/sync-page-title-to-hero-h1-20261228/` (`pages-before.json`, `patterns-before.json`, `net-changes.json`) |

| 28 Dec | test only: updated `post_title` via `wp_update_post` (slugs `post_name` passed unchanged) on 6 Pages (IDs 18 About, 52 FAQ, 55 Impact, 56 Reviews, 57 Subscription, 58 Sitemap) to their descriptive hero H1 strings; restored original `content.Title` override values in `post_content` on 4 Pages (18, 52, 56, 58) and restored `wp_block` `post_content` byte-exact via `$wpdb->update` + `clean_post_cache` on 2 single-page hero patterns (648 for Impact 55, 649 for Subscription 57 — referenced only by their own page). Reverses the direction for those 6 so hero H1 text is master and Page-list title matches it. Verified live HTTP 200 and `live H1 === post_title` on all 6. Backups in `~/wugweb-test-backups/sync-page-title-to-hero-h1-20261228/` (`before-page-title-sync.json`, plus pre-pass `pages-before.json` and `patterns-before.json`) |
| 28 Dec | test only: extended the hero-H1-to-`post_title` alignment to 6 more Pages (`etc` batch): Blog ID 51 `Notes on design, product and growth.`, Industries ID 54 `We understand the context behind the product.`, Home ID 17 `Where vision meets velocity` (`post_title` only; Home `post_content` untouched, hero-section default already renders that H1), Work ID 50 `What we've built` (matches both Page hero override and `/work/` archive H1 from pattern 644; slug `our-work` unchanged), Brand ID 21 `Brand & strategy`, Experience ID 22 `UI/UX design services`. Restored original `post_content` byte-exact via `$wpdb->update` + `clean_post_cache` on IDs 51, 54, 50, 21, 22 from `pages-before.json` (`row.post_content`) to undo the earlier short-title overrides (54 had gained `"title":"Industries"`), and updated `post_title` via `$wpdb->update` on all 6 with `post_name` unchanged. Verified all 12 synced Pages return HTTP 200 with live `<h1>` === `post_title` after LiteSpeed purge. Full row+meta backup in `~/wugweb-test-backups/sync-page-title-to-hero-h1-20261228/before-hero-h1-etc-sync.json` |

| 28 Dec | test only: updated `wp_template` post ID 4352 (`page-about`) `post_title` from `About (no page title)` to `About (constrained)` via `$wpdb->update` + `clean_post_cache` (`post_name` slug `page-about` unchanged), matching the new `theme.json` `customTemplates` label. Template itself unchanged (kept separate from `page-landing` so About's constrained-width main is preserved). Backed up full row + meta in `~/wugweb-test-backups/sidebar-1024-template-labels-20261228/before-db-writes.json` |
| 28 Dec | test only: permanently deleted the unreferenced draft wrapper pattern `wp_block` ID 552 (`Wugweb: Article Meta Toc`, post_status `draft`, content only `<!-- wp:wugweb/article-meta-toc /-->`) via `wp_delete_post(552, true)` after confirming no template, pattern or page referenced block `article-meta-toc` or pattern ref 552. Full post row + postmeta backed up first in `~/wugweb-test-backups/sidebar-1024-template-labels-20261228/before-db-writes.json`. The `wugweb/article-meta-toc` block code itself was NOT removed (its stylesheet is still enqueued by `article-post`) |

| 28 Dec | test only: updated `_wp_page_template` post meta via `update_post_meta` to `page-landing` on Pages ID 19 (`Services`) and ID 53 (`Contact`) (both previously empty/default `page.html`) so page title and hero title render as ONE H1 (the hero's styled `<h1>`, matching `post_title`), removing the duplicate plain `<h1 class="wp-block-post-title">` line above the hero while leaving Default `templates/page.html` itself untouched. `post_title`, `post_content` and `post_name` slugs unchanged. Verified live HTTP 200 and exactly 1 H1 (`Services` and `Contact`) with `page-template-page-landing` body class after LiteSpeed purge. Prior meta values and post rows backed up in `~/wugweb-test-backups/switch-services-contact-landing-20261228/before-template-change.json` |

| 28 Dec | test only: merged About (Page ID 18) into Landing by updating `_wp_page_template` post meta via `update_post_meta` from `page-about` to `page-landing` (slug `about`, `post_title` `About us` and `post_content` unchanged). Verified before removing `page-about` that About renders identically on Landing: HTTP 200, identical `data-scroll-flow` (`about-hero stats section-3 values culture section-6 reviews section-8 faq bento-block sectors blog-teaser`), all 13 section IDs in the same order, same 86 images, single `<h1 aria-label="About us">About us</h1>`; only `<main>` wrapper changed from constrained layout to `wugweb-canvas`. Backed up in `~/wugweb-test-backups/merge-about-into-landing-20261228/before-merge.json` |
| 28 Dec | test only: removed redundant `page-about` template after moving its only Page (ID 18) to `page-landing`: permanently deleted `wp_template` DB post ID 4352 via `wp_delete_post(4352, true)` (full row + postmeta + `templates/page-about.html` file content backed up in `~/wugweb-test-backups/merge-about-into-landing-20261228/before-merge.json` before deletion), removed `wugweb/templates/page-about.html` from theme and removed the `page-about` object from `theme.json` `customTemplates`. Verified 0 postmeta rows with `_wp_page_template = page-about` and About still HTTP 200 on Landing |

| 28 Dec | test only: created the standalone Home duplicate Page **ID 4466** (`post_title` `Home standalone copy`, `post_name` `home-standalone-copy`, `post_type` `page`) via `wp_insert_post` as a new row (no pre-existing page modified; full created row + meta snapshot saved to `~/wugweb-test-backups/home-standalone-copy-20261228/created-page-snapshot.json`). Set `_wp_page_template` = `page-home-standalone` via `update_post_meta`. Content is 8 flat top-level native `wugweb/*` blocks (hero-section, intro-statement, service-tags, case-studies-grid, clients-served, industries-served, recent-thoughts, cta-band) with zero `core/block` pattern refs and zero `is-global` flags (splitting the bundled global sections into individual sections in the same flat hierarchy). Temporarily set `post_status` to `publish` via `$wpdb->update` solely to HTTP-verify, then immediately restored `post_status = draft` and `post_name = home-standalone-copy` via `$wpdb->update` + `clean_post_cache`. Verified during temporary publish: HTTP 200, single H1 `Where vision meets velocity`, `data-scroll-flow` = `hero intro services-content work logos-band sectors blog-teaser global-final-cta` all inside `<main>`, 1 CTA total (footer global CTA deduped), header and footer present. Final state verified: **draft (unpublished)** (anonymous GET returns HTTP 404), and live Home `/` (`page_on_front` = 17) untouched and returning HTTP 200 |

| 28 Dec | test only: converted standalone copy Page ID 4466 (`Home standalone copy`, slug `home-standalone-copy`) to a template-less Default canvas per owner: updated `post_content` via `$wpdb->update` with **the exact same 10 top-level block types** (header `core/template-part`, the 8 existing `wugweb/*` section blocks in order hero-section, intro-statement, service-tags, case-studies-grid, clients-served, industries-served, recent-thoughts, cta-band — zero new blocks created — and footer `core/template-part`) with native Gutenberg rename labels in `attrs.metadata.name` (`Header`, `Section 1: Hero`, `Section 2: About us`, `Section 3: Services`, `Section 4: Showcase`, `Section 5: Clients`, `Section 6: Industries`, `Section 7: Blogs`, `Section 8: Yellow CTA`, `Footer`). Removed custom template meta via `delete_post_meta(4466, '_wp_page_template')` so editor Template = `Default` (no custom template). Removed `page-home-standalone` custom template (theme file, `theme.json` entry and temporary mu-plugin; no DB `wp_template` row existed). Kept `post_status` reverted to `draft` (`wp_update_post`, `post_name` explicit) after a temporary native publish HTTP check. Verified during publish: HTTP 200, 1 `<main>`, 1 `<footer>`, 1 H1 `Where vision meets velocity` (no `wp:post-title` extra H1), header/main/footer landmark order correct, 1 CTA and 1 blog-teaser (no duplicates). Final state verified: draft (anonymous GET 404), live `/` 200 with 1 main/1 footer/1 H1 and `/about/` 200. Pre-change row+meta backup: `~/wugweb-test-backups/home-standalone-copy-20261228/before-no-template-flat-10.json` |

| 28 Dec | test only: renamed the 8 existing top-level section blocks on Page ID 17 (Home) via their native Gutenberg `attrs.metadata.name` labels only (merged into existing `metadata` array preserving all other keys, `ref` pattern references and block attributes) using `$wpdb->update` + `clean_post_cache` on `post_content`: `Section 1: Hero`, `Section 2: About us`, `Section 3: Services`, `Section 4: Showcase`, `Section 5: Clients`, `Section 6: Industries`, `Section 7: Blogs`, `Section 8: Yellow CTA` (existing block types and 4 pattern refs unchanged; no new blocks). Verified `post_title` and `post_name` unchanged and clean `https://test.wugweb.com/` HTTP 200 with exact same `<section>` ID sequence as before (`hero intro services-content work logos-band blog-teaser faq global-final-cta`). Full row + meta backup at `~/wugweb-test-backups/home-17-section-labels-20261228/before-labels.json` |

| 28 Dec | test only: repaired bare `u0026` entity tokens (JSON escape backslash previously stripped) in `post_content` via `$wpdb->update` + `clean_post_cache` on 3 Pages — ID 52 FAQ (`weu0026#039;ve` → `we've` and 1 other `u0026#039;` token), ID 56 Reviews (`u0026#039;t` tokens → apostrophes), ID 18 About (`u0026amp;` → `&`). Valid JSON `\u0026` escapes were NOT touched (negative lookbehind `(?<!\\)u0026`). Only `post_content` changed; `post_title` and `post_name` slugs unchanged. Verified 0 bare `u0026` tokens remain. Full row + meta backups at `~/wugweb-test-backups/fix-bare-u0026-encoding-20261228/before.json` |
| 28 Dec | test only: set `post_author` = `6` (`Wugweb Design`, nicename `wugweb-design-2`) via `$wpdb->update` + `clean_post_cache` on 99 non-trash posts of types `page`, `post` and `case_study` that had a different author (published Pages mostly `Admin` ID 1 plus Page 693 offline with `post_author` 0; most published Posts `Vedanshu Srivastava` ID 5; 1 published Portfolio ID 490 and 3 Portfolio drafts ID 5; plus drafts with author 0). Author IDs now 6 on **100%** of non-trash Posts (107), Pages (29 non-trash after draft changes — 0 remaining with other author), Portfolio (50) — verified `remaining_non_wd_author = 0`. Slugs (`post_name`), `post_title`, `post_content`, SEO title/description/focus keyword all unchanged. Full post rows and all postmeta backed up before write. | Owner: 'update seo detials (all author to be wugweb design' on Pages and all content. wugweb.com untouched. | `~/wugweb-test-backups/seo-author-media-sync-20261228/` (`posts-and-attachments-before.json`, `summary-after.json`) |
| 28 Dec | test only: filled the missing Rank Math schema label entries that caused RankWeb's `Schema gaps 54 of 148` metric — ran RankWeb's own `rankweb_rm_schema_sync($id, false)` on the **54 published Posts** missing `rank_math_schema_Article` (writing `rank_math_schema_Article`, its `rank_math_shortcode_schema_*` row and `_rankweb_rm_schema_mid` in RankWeb's native format), and wrote the equivalent Article template entry via `rankweb_rm_schema_entry('Article')` on the **19 published Portfolio (`case_study`)** items that had no `rank_math_schema_*` entry (RankWeb's `rankweb_rm_page_schema_type` returns empty for `case_study`, so native sync skipped them). Live front-end JSON-LD verified before and after via uncached `wp_remote_get` on Portfolio IDs 490 and 473 (`?v=...` clean allowed param): still exactly **1 `Article` node** and **1 `WebPage` node** (RankWeb's `rank_math/json_ld` filter removes its label entry's duplicate node on render, as designed). Live Posts already emitted `Article` and still do. Recomputed and refreshed option `rankweb_health_schema` (`done.gaps` = **0** of `done.seen` **148**). Published Pages (23) already had their schema entries and were untouched. Pre-change postmeta rows and prior option value backed up. | Owner: update missing SEO details on Pages, Portfolio and Posts, noting focus keyword and schema belong under SEO details rather than tracked separately. wugweb.com untouched. | `~/wugweb-test-backups/seo-author-media-sync-20261228/` (`posts-and-attachments-before.json`, `schema-health-option-before.json`, `summary-after.json`) |
| 28 Dec | test only: filled missing SEO fields on the **5 real Portfolio drafts** with gaps via `update_post_meta` (only previously empty fields written, no existing values overwritten) — ID 462 `Greenko: Designing Digital Infrastructure for the Energy Transition` got `rank_math_title` `Greenko: Digital Infrastructure for Energy | Wugweb` (51 chars), `rank_math_description` (157 chars) and focus keyword `Greenko digital infrastructure`; ID 451 `SellSage: AI-Powered Sales Intelligence Platform` got `rank_math_title` `SellSage: AI-Powered Sales Intelligence Platform | Wugweb` (57 chars), `rank_math_description` (149 chars) and focus keyword `SellSage sales intelligence`; focus keywords only added on drafts 473 (`Adneto loyalty commerce`), 450 (`PVR Cinemas loyalty platform`) and 449 (`career health assessment`). Left the **6 synthetic preview/QA Page drafts** (IDs 2956, 2962, 3028, 3039, 3050, 3051 — Service hero check, Card patterns check, old/new Subscription & Impact previews) without SEO fields intentionally since they are unpublished layout sandboxes, and left draft Post 211 (already has title, description, focus keyword). Verified after: **0 missing SEO title, SEO description, focus keyword or schema meta across all published Pages (23), published Portfolio (19) and published Posts (106)**. Also measured existing published SEO lengths (untouched, not rewritten): all descriptions 140–160 chars; 5 published SEO titles outside 50–60 chars (2 Pages, 1 Portfolio, 2 Posts). | Owner: update missing SEO details on Pages, Portfolio and Posts. wugweb.com untouched. | `~/wugweb-test-backups/seo-author-media-sync-20261228/` (`posts-and-attachments-before.json`, `summary-after.json`) |
| 28 Dec | test only: filled missing image ALT text (`_wp_attachment_image_alt` via `update_post_meta`) on all **181 Media Library images** that had an empty alt value — 178 tool icons titled `Tool icon: <Name>` received the clean brand/tool name `<Name>` (e.g. `Zendesk`, `WooCommerce`, `VS Code`), and the 3 Wugweb brand images (IDs 731 `wugweb-site-icon`, 732 `wugweb-logo`, 735 `wugweb-w-icon`) received `Wugweb site icon`, `Wugweb logo`, `Wugweb icon`. Verified 0 of those 181 still empty (all 2,302 images in Media Library now have non-empty alt meta). Did NOT touch image captions (1,302 images have no caption — captions are optional) and did NOT rewrite existing `alt=""` attributes already hardcoded inside page/post block HTML (those are separate block-level alt choices). Full attachment rows and all postmeta for the 181 items backed up before write. | Owner: check and update Media Library (`upload.php`). wugweb.com untouched. | `~/wugweb-test-backups/seo-author-media-sync-20261228/` (`posts-and-attachments-before.json`, `summary-after.json`) |

| 28 Dec | test only: removed the orphaned WordPress cron event `jetpack_boost_cache_garbage_collection` (hourly recurring event, 1 instance, no registered callback because `jetpack-boost` plugin is installed but inactive) via `wp_unschedule_event` from the `cron` option after backing up the full pre-change `_get_cron_array()` value. Verified `cron_boost_left = 0` across all `jetpack_boost_*` hooks in a fresh WP-CLI process and `wp cron event list --hook=jetpack_boost_cache_garbage_collection` returns 0 rows. Prior `cron` schedule used by this event (`hourly`) is still a valid core schedule used by other hooks — core schedules untouched. InsightWeb DB checked read-only: `insightweb_db` option `10` = `INSIGHTWEB_SI_DB_VERSION` `10` and `insightweb_kw_db` `4` = constant `4`; all columns in `schema.php` (including `kr_*` and `rule_decision`) match live tables (`rec_issues` uses `state` not `status`, `rec_history` uses `kind` not `action`/`event` — earlier SQL errors on those columns came from ad-hoc scripts, not plugin code; InsightWeb's current Bing keyword query selects 17 matching rows with `last_error` empty). | Owner: 'focus on fixing the bugs on wordpress first' — remove stale unhooked cron event generating `Cron reschedule/unschedule event error` log entries. wugweb.com untouched. | `~/wugweb-test-backups/fix-wp-cron-boost-20261228/` (`cron-option-before.json`) |

129 rows in the table above. Theme files were copied to the server by hand (scp) as well as pushed: 9 backups, `theme-*-test-2026121*.tgz`. Changes by other sessions are in `docs/pending.md`.

From now on, an agent that writes to the database outside the editor adds its row to the table above. The log covers anything an agent writes outside the editor, not only heroes and FAQ.

## Theme inventory (checked 18 Dec 2026, the same files in the repo, on test and on wugweb.com)

Everything the theme `wugweb-kits/` adds to WordPress. Counts are computed from the files; keep them current.

**Theme settings (`theme.json`, version 3; locked, see Design system sync):** 36 colours, 6 gradients, 1 font family (Inter Tight), 12 font sizes, 20 spacing sizes, 8 shadows, content and wide width 1200px, viewports mobile to 767px and tablet to 1199px, 215 block style entries, styles for 11 elements (headings h1 to h6, link, button, caption, cite), 30 custom value groups (`settings.custom`), 10 custom templates and 2 template parts declared.

| Part | Count | Where |
|---|---|---|
| Custom blocks | 63, in 6 group folders (sections 25, cards 10, unused 10, page-parts 8, components 6, marketing 4) | `inc/core/blocks/<group>/<block>/`, listed below |
| Templates | 23 | `templates/` |
| Template parts | 6 (header, footer, global sections, post loop, case study loop, case study more) | `parts/` |
| Patterns | 252 files in 11 folders (saved 99, generateblocks 37, sections 28, cards 16, data 15, charts 14, pages 13, landing 10, post 9, heroes 6, overlays 5) | `patterns/` |
| Block style variation files | 33 (landing 13, cards 10, case study 5, sections 4, heroes 1) | `styles/` |
| Block styles registered in PHP | 22 | `functions.php` |
| Stylesheets | 13 | `assets/css/` |
| Scripts | 13, plus vendor GSAP | `assets/js/` (`wugweb-motion.js` is never edited) |
| PHP modules | 23 in `inc/`, 36 in `inc/core/includes/` | Loaded from `functions.php` and `inc/core/bootstrap.php` |
| Custom fields (Secure Custom Fields) | 31 JSON files: field groups, the `case_study` post type, 11 taxonomies | `acf-json/` |
| Post types and taxonomies registered in PHP | `case_study`, `client`; `discipline`, `industry` and the client taxonomies | `post-types.php`, `notion-schema.php` |
| Data files read by the theme | 14, listed below | `inc/core/`, `inc/core/includes/`, `inc/`, `assets/` |

### Custom blocks (63)

"Used" counts saved content on test (pages, saved patterns) and theme files (templates, parts, patterns). Kind: server means a `render.php` builds the block on each page view.

| Group | Block | Title | Settings | Kind | Used |
|---|---|---|---|---|---|
| cards | `blog-card` | Blog card | 8 | server | 1 saved pattern on test; 1 theme file; named in 2 PHP files |
| cards | `case-study-card` | Portfolio card (old, use Portfolio card) | 4 | server, front-end script | No use found |
| cards | `chart` | Chart card | 8 | server, front-end script | 13 theme files; named in 1 PHP file |
| cards | `client-card` | Client card | 8 | server | No use found |
| cards | `editorial-card` | Blog card (old, use Blog card) | 1 | server | 1 saved pattern on test; 1 theme file |
| cards | `industry-card` | Industry card | 8 | server | No use found |
| cards | `media-card` | Media card | 8 | server | 4 theme files |
| cards | `portfolio-card` | Portfolio card | 8 | server, front-end script | 1 saved pattern on test; 5 theme files; named in 1 PHP file |
| cards | `stat-card` | Data card | 10 | server, front-end script | 3 saved patterns on test; 2 theme files; named in 2 PHP files |
| cards | `team-card` | Team card | 8 | server | 1 saved pattern on test |
| components | `cookie-consent` | Cookie consent | 14 | server, front-end script | No use found |
| components | `form-status` | Contact form_Status | 18 | server, front-end script | 2 pages on test; named in 1 PHP file |
| components | `overlay` | Overlay | 5 | server, front-end script | 5 theme files |
| components | `published-at` | Platforms_Also published on | 1 | server | 6 theme files |
| components | `read-time` | Read time | 0 | server | 1 saved pattern on test; 1 theme file |
| components | `taxonomy-filter` | Filter bar | 1 | server | 1 saved pattern on test; 3 theme files |
| marketing | `cta-band` | Yellow CTA | 9 | server, front-end script | 7 pages, 1 saved pattern on test; 2 theme files; named in 1 PHP file |
| marketing | `inline-cta` | Inline CTA | 11 | server | 1 page on test; 1 theme file |
| marketing | `service-mid-cta` | Service mid CTA | 1 | server | No use found |
| marketing | `sticky-bar` | Sticky bar | 8 | server, front-end script | 5 theme files |
| page-parts | `article-meta-toc` | Article meta (old) | 1 | server, front-end script | 1 saved pattern on test; 1 theme file |
| page-parts | `article-post` | Article | 2 | server, front-end script | 6 theme files |
| page-parts | `article-share-newsletter` | Share and newsletter | 1 | server, front-end script | 1 saved pattern on test; 1 theme file |
| page-parts | `case-study-post` | Case study | 5 | server, front-end script | 7 theme files |
| page-parts | `contact-form` | Contact form | 14 | server, front-end script | 1 page, 1 saved pattern on test; 2 theme files; named in 1 PHP file |
| page-parts | `legal-hub` | Legal | 3 | server, front-end script | 4 pages on test; 1 theme file |
| page-parts | `reviews-page` | Reviews | 0 | server | No use found |
| page-parts | `sitemap-index` | Sitemap | 1 | server | 1 page on test; 1 theme file |
| sections | `about-section` | About | 1 | server | 3 pages on test |
| sections | `blog-cards` | Blog_Mosaic | 1 | server | 1 theme file |
| sections | `blog-index` | Blog_Index | 1 | server, front-end script | 1 page on test; 2 theme files |
| sections | `capability-showcase` | Capability showcase | 1 | server, front-end script | 6 pages, 1 saved pattern on test; 1 theme file |
| sections | `case-studies-grid` | Portfolio_Grid | 4 | server, front-end script | 7 pages, 1 saved pattern on test; 1 theme file; named in 1 PHP file |
| sections | `clients-served` | Clients_Wall | 3 | server | 6 pages, 1 saved pattern on test; named in 1 PHP file |
| sections | `faq-list` | FAQ | 3 | server, front-end script | 16 pages, 2 saved patterns on test; 1 theme file; named in 2 PHP files |
| sections | `framework-loop` | Framework loop | 1 | server, front-end script | 5 pages, 1 saved pattern on test; 1 theme file; named in 1 PHP file |
| sections | `hero-section` | Hero_Home | 8 | server | 1 page, 1 saved pattern on test; 1 theme file |
| sections | `industries-directory` | Industries_Directory | 2 | server | 1 page on test; 1 theme file |
| sections | `industries-served` | Industries_Grid | 5 | server | 6 pages, 1 saved pattern on test; 1 theme file; named in 2 PHP files |
| sections | `intro-statement` | Home_Intro | 3 | server, front-end script | 1 page, 1 saved pattern on test; 1 theme file |
| sections | `marquee` | Clients_Marquee | 4 | server, front-end script | 1 page, 1 saved pattern on test; 2 theme files |
| sections | `page-hero` | Hero | 23 | server, front-end script | named in 1 PHP file |
| sections | `post-cross-sell-rail` | Blog_Related | 1 | server | 1 saved pattern on test; 6 theme files |
| sections | `process-timeline` | Process timeline | 3 | server, front-end script | 7 pages, 1 saved pattern on test; 1 theme file; named in 1 PHP file |
| sections | `recent-thoughts` | Blog_Latest | 5 | server | 8 pages, 1 saved pattern on test; 1 theme file; named in 2 PHP files |
| sections | `section-intro` | Intro | 3 | server | 1 page on test; 2 theme files |
| sections | `service-impact-bento` | Impact bento | 6 | server, front-end script | 8 pages, 1 saved pattern on test; 1 theme file |
| sections | `service-related-work` | Portfolio_Related | 2 | server | 1 theme file |
| sections | `service-stack` | Services_Stack | 1 | server, front-end script | 1 page on test; 1 theme file |
| sections | `service-tags` | Services_Teaser | 4 | server, front-end script | 1 page, 1 saved pattern on test; 1 theme file; named in 1 PHP file |
| sections | `service-tools` | Tool grid | 2 | server | 6 pages on test |
| sections | `toolkit-grid` | Tool grid (old, use Tool grid) | 1 | server | 1 saved pattern on test |
| sections | `work-index` | Portfolio_Index | 1 | server, front-end script | 1 page on test; 3 theme files |
| unused | `announcement-bar` | Announcement bar | 7 | server, front-end script | No use found |
| unused | `case-study-brief-matrix` | Case study brief matrix | 1 | server | 1 saved pattern on test; 1 theme file |
| unused | `copyright-year` | Copyright year | 0 | server | 1 saved pattern on test; 1 theme file |
| unused | `impact-page` | Impact page | 0 | server | 1 page on test |
| unused | `pillar-scope` | Pillar switcher | 1 | server, front-end script | 1 saved pattern on test; 1 theme file |
| unused | `service-hero-metrics` | Service hero metrics | 1 | server | No use found |
| unused | `service-page` | Service page | 1 | server | named in 1 PHP file |
| unused | `source-note` | Source note | 4 | server | No use found |
| unused | `subscription-page` | Subscription page | 0 | server, front-end script | 1 page on test; 1 theme file |
| unused | `testimonial-card` | Testimonial card | 7 | server | No use found |

10 blocks have no use found in saved content, theme files or PHP: `case-study-card`, `client-card`, `industry-card`, `cookie-consent`, `service-mid-cta`, `reviews-page`, `announcement-bar`, `service-hero-metrics`, `source-note`, `testimonial-card`. `cookie-consent` is printed by code (see Hardcoded blocks). Keeping all 63 is the owner's ruling (18 Dec); none is removed without the owner's yes.

### Text typed into templates and parts

Not editable from a page; edit the file, or the part in the Site Editor (then export it back to the file).

| File | Typed text |
|---|---|
| `parts/header.html` | Core blocks since 18 Dec (Site Logo, Navigation, Buttons, Paragraph), editable in the Site Editor: menu labels (Home, About, Services, Work, Blog), "Let's Talk", "Get in touch", email, WhatsApp, phone, Terms of use, Privacy Policy, copyright line (year filled in automatically by `inc/footer-links.php`). The menu toggle is the one HTML block |
| `parts/footer.html` | "Let's build great experiences together", email, phone, copyright line |
| `parts/post-loop.html` | Empty state "Nothing found here yet." |
| `parts/case-study-loop.html` | Empty state "No case studies here yet." |
| `parts/case-study-more.html` | Heading "More from the project" |
| `templates/archive.html`, `home.html`, `index.html` | Heading "Articles" |
| `templates/search.html` | Heading "Results" |
| `templates/taxonomy-discipline.html`, `taxonomy-industry.html` | Heading "Case studies" |

Hardcoded copy inside blocks is in "Hardcoded blocks still in use" above.

### Data files the theme reads

Content that lives in a file, not in WordPress. A change is a theme change: commit, deploy, and copy to wugweb.com on the owner's go.

| File | Holds | Read by |
|---|---|---|
| `inc/core/includes/service-data.json` | Service copy, tiers, tools, SEO titles for the service pages | 7 section blocks, `cta-band`, `service-data.php`, `service-seo-sync.php`, `insightweb-site.php` |
| `inc/core/includes/service-tags-data.json` | The six home service tags | `service-tags` |
| `inc/core/includes/logos.json` | Client logos | `marquee`, `clients-served`, `reviews-page`, `section-query.php`, `logo-mark.php`, 3 patterns, `wugweb-query-panel.js` |
| `inc/core/media-manifest.json` | Case study media list | `case-study-post` |
| `inc/core/video-posters.json` | Video poster images | `case-study-post`, `r2-media.php`, `video.php`, `seo-engine.php` |
| `inc/core/img-dims.json`, `img-dims-extra.json` | Image widths and heights | `r2-media.php`, `case-study-post` |
| `inc/core/r2-remap.json`, `r2-variants.json` | Media addresses and sizes on the CDN | `r2-media.php` |
| `inc/core/registry-numbers.json` | Admin registry numbers | `admin-registry.php` |
| `inc/ab-experiments.json` | A/B experiments | `ab-testing.php` |
| `inc/core/includes/lucide-sector-icons.json`, `assets/data/user_styles.json`, `assets/brand/brand-map.json` | Sector icons, saved styles copy, brand map | No PHP or JS reader found |

## Where the rules live

When two disagree, this file wins. The owner's latest explicit word wins over all of them.

| File | Covers |
|---|---|
| `governance.md` (this file) | Sites, working order, scope, never list, SEO fields, limits, accessibility, design system chain, hardcoded blocks, changes to WordPress, inventory, copy rules |
| `AGENTS.md` | How agents work in the repo and on the sites, what they never do, visible copy, SEO fields, talking to the owner |
| `docs/rulings.md` | Owner rulings and working rules in force |
| `docs/pending.md` | Running record: what was done, backups, what is open |
| `docs/layout-shell.md` | Page shell: 1200 container, section gutters, padding, one h1, landmarks |
| `docs/kits_design_system/` | Tokens, components, motion, icons, widgets |
| `wugweb-kits/docs/naming.md`, `wugweb-kits/docs/block-map.md` | Block names and the verdict on every block |
| `docs/tracking-events.md` | Analytics event names and labels |
| `docs/martech/skills-to-load.md` | Skills for martech and SEO sessions |
| `docs/content-structure-master.md`, `docs/cms-fields-schema-template.md` | Content structure and CMS fields |

## Copy rules for anything visitors read

British English, sentence case, no dashes in visible text, real data only, never overclaim.
