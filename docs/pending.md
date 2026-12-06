# test.wugweb.com — pending

Updated 2026-12-06, theme 0.9.271 (deployed to test over SSH on 2026-12-06; see Kits `docs/operations/installs.md`).
Claude purges the LiteSpeed cache after each deploy (`wp litespeed-purge all`).

## Needs the owner

Decisions
- Contact-submit change (from `main`, on test since 1 Dec): keep or drop.
- Contact pages: Request quote plus Contact, or one page (UAT contact-v2 redirects to contact-us since 11 Aug 2026).
- Subscription FAQ "How do we submit requests?" answers "Through your Wugweb workspace/client portal." (`subscription-page/render.php` line 749). Copied from the Astro site (`wugweb_site` `src/pages/footer/subscription.astro`, July 2026), where "client portal" is the name of an animated request-queue mock in the hero, not a product. No portal found in any repo. Owner: name the real channel (email, Notion, Slack...) or confirm a portal.
- Contact budget is in dollars only: add INR?
- SCF FAQ field group (blog posts and case studies, no FAQs there by owner's call): remove on a yes. `inc/faq-field.php` on the server is not loaded and not in the repo.
- Blog index and related-posts grids use the older one-column rule up to 1023px: bound them like the home teaser, or leave.
- Sanity case study field `platform` ("Platforms the work ships on (iOS, Android, web, desktop)", synced from Notion) has no home on test: test's Platform taxonomy means where an article appears (Medium, Substack, LinkedIn). Skip it, or add a case-study taxonomy such as "Delivery format" (Web, iOS, Android, Desktop).
- Optional: alt-text fields for icons and logos (not in SCF; the theme does not print them).

Impact page (55)
- Images: campaign banner, poster, social post; Animal Writes cover (the draft animal testing one); Nawabi Tails; Robin Hood Army.
- "You can help too" card headings: old or current form.

SEO
- `www.test` DNS record in hPanel (Rank Math WWW canonicalisation).
- Impact and Reviews focus keyphrases do not match the page wording: new ones on request ("wugweb reviews" is not in the Reviews SEO title).
- Rank Math analyser 6 Dec (74/100), left as they are: noindex (test by design), www canonicalisation (the DNS record above), plugin auto-updates off, links ratio on home (8 external links: the 7 social profiles and WhatsApp), 23 requests (20 scripts, each a block's own file), "12 page titles without the focus keyword" (Rank Math reads the WordPress title, e.g. "Strategy"; every rendered SEO title carries its keyphrase except Reviews).

Service pages (not case studies, blog or counters)
- Growth: industries strip shows one sector (Consumer & Retail, Fashion & Lifestyle), and the "Trusted by leading brands" logo strip is missing. Both read the Sectors, Industries and Clients ticked on the page, else Growth's case studies. Fix: tick them on the Growth page (needs the owner's list and a yes for the taxonomy ticks). Operations shows 11 sectors, Engineering 15.

Tool stack (Notion, parked 3 Dec)
- Table 10 has 25 rows named "DELETE: …" and the stale Tool_tech stack database (Wugweb HQ / Services) to delete; Adobe and GTag stubs need a decision. Optional: link Capability Area to Table 20 Service Sub-Group.

## Claude can do next (say go)

- Tracker check (GTM reconnected 6 Dec): tracker check on test (consent and no consent, thank-you lead, Meta PageView and Lead), then one Fluent Forms test enquiry and one newsletter sign-up (form 3 notifies hello@wugweb.com; confirm the entry keeps the visitor's real IP).
- SCF read-only checks: open Appearance > Design System once; taxonomy edit screens open from the Taxonomy menu.
- Share image alt text is the page name ("Home", "About", "Wugweb"): write real alt text after looking at each og image.
- Mobile speed check, once the PageSpeed quota is back (Rank Math 6 Dec: good on all key metrics).
- FAQ text: the service pages and the FAQ page still draw their questions from the theme (service data, blocks) while RankWeb holds a copy; make the theme's FAQ block read RankWeb's rows so there is one place to edit.

## Parked by the owner (content and numbers)

- Case studies: clients for 14 names with no client term, 32 project types, tool source on most (`taxonomy-move-list-4_case_studies.csv`, `taxonomy-move-list-2_platform.csv`).
- Posts: missing taxonomy assignments (`taxonomy-move-list-3_posts.csv`).
- Service hero stats with no source: Strategy 70%; Brand 306% and 71%; Experience $1→$100; Engineering 50ms; Growth 451% and 8%; Operations "0 unplanned downtime".
- About and /services counts disagree: "112+ brands", "45+ industries", "Forty-four industries", "6+ years" (verified: 44 case studies; 12 sector groups on Industries).
- Cookie policy: lists only Google Tag Manager, Google Analytics and Razorpay; update after all integrations are in (owner, 6 Dec).
- Skipped 3 Dec: Growth thin industries strip and work grid; unrelated related posts on Operations and Engineering; blog section B merges and 410s.

## Go-live

- Lift noindex; canonical moves to www.wugweb.com.
- OpenAI pixel debug true to false in GTM.
- Site Kit reconnect on the live domain.
- RankWeb "Let trackers wait" stays off unless the fbq fix ships.

## Done 6 Dec (for reference)

- FAQs on one block (`wugweb/faq-list`, the service pages' design) on: six services, FAQ, Subscription, Refund, Contact, Industries, Impact, Reviews, About, Privacy, Cookie, Terms. Every page's questions are in RankWeb's FAQ box; the page shows only the theme section (RankWeb's accordion off via `rankweb_faq_show_here`); FAQPage goes into Rank Math's graph from the theme (`inc/seo-engine.php`). Home: 5 questions in RankWeb and Rank Math's FAQPage, nothing on the page (owner's call; filter `wugweb_faq_schema_only`). No FAQs on blog posts or case studies. Drafts and sources `docs/faq-drafts-2026-12-06.md`; backups `~/aw-backups/test-pages-faq-20261206/`, `~/aw-backups/test-rankweb-faq-sync-*-20261206.json`. RankWeb flaw (no questions-only mode) noted in Kits `plugins/rankweb/PENDING.md`.
- Privacy, Cookie and Terms dated "Updated 30 November 2026"; Refund keeps 3 December.
- 404: the UAT 404 is the 404 (`templates/404.html`, theme 0.9.262 and 0.9.263); title "Page not found | Wugweb", noindex, HTTP 404. One 404 only, the one with the game (owner, 6 Dec 2026): pages 49 and 64 in the bin, saved block 651 deleted; copies in ~/postfix-20261203/post-*.20261206-pre-delete.html.
- Trends lists (`inc/insightweb-site.php`): anchor "ux design", 12 interest terms, 10 related seeds (plugin reads 5). InsightWeb check window 14 days (Kits e6d9914).
- Impact page rebuilt to the UAT order with impact cards (P-53, P-54; `styles/cards/card-impact*.json`, `assets/css/card-states.css`). The December 2025 community dogs campaign is NOT Animal Writes; directory 10,000+ settled.
- British spelling on term names (Performance Optimisation renamed 6 Dec; slugs unchanged). Tobacco industry term deleted (backup `~/postfix-20261203/term-140-tobacco.json`).
- Amplitude stays in the theme, not GTM: sends with consent, nothing without.
- Wugweb Registry stays open: new blocks and patterns take the next number, never reused. B-57 is the announcement bar; P-55 was used briefly and retired; landing patterns from another session take P-56 to P-65 (uncommitted in this checkout on 6 Dec). Next free: B-58, P-66.
- Tracking: Tag Manager reconnected in Site Kit (account wugweb, container GTM-KV9JWXZ); gtm.js loads on test. GA4 (wugweb.com property) key events: generate_lead, contact_whatsapp, contact_email starred. RankWeb "Let trackers wait" stays off (`RANKWEB_YIELD_TRACKERS` 0); fbq fix logged in Kits `plugins/rankweb/PENDING.md`.
- PHP error page on test replaced with a Wugweb one (source `dropins/php-error.php`; old copy `~/postfix-20261203/php-error.20261206-pre-wugweb.php`).
- FAQ page timelines kept: "4 to 8 weeks" (brand) and "8 to 16 weeks" (web) are the live wugweb.com FAQ wording (`wugweb_site` `src/pages/faq.astro`); Claude's call on the owner's word, 6 Dec.
- SEO: home description 146 characters; `twitter:image:alt` on every page (copied from `og:image:alt`, `inc/seo-engine.php`); /work/ cards all carry width and height (measured sizes in `inc/core/img-dims-extra.json`); LiteSpeed CSS and JS minify on (combine off).
- Phone messages on one screen (375 x 812): thank-you, contact error and 404 each end inside the screen (`form-status/style.css`, `page-hero/style.css`, 0.9.264).
- Announcement bar (B-57, 0.9.265 to 0.9.271): never above the header; out of the header part. Placed inside a single post or case study only, never on pages or listings. Desktop: in its place. Below 1200px: the same yellow bar, left aligned, rides the bottom while the reader is in its section, on top of the sticky CTA bar on posts. Spec `docs/kits_design_system/blocks/announcement.md`. Not placed in any post yet.

## Deferred by the owner

Services tree audit, offline page font (`system-ui`), admin bar font, contact form mail setup beyond Fluent Forms, work-block GSAP animation, social disc positions (code defaults), PWA offline page.

## Rules in force

- Global sections (blog teaser, industries/sectors, action block) are decided per page in `wugweb_global_sections_for_page()` in `inc/core/includes/global-sections.php`: no blog teaser on blog surfaces; no sectors on industry-led or utility pages; legal pages carry none.
- One taxonomy structure for every content type (see `docs/content-structure-master.md`).
- One font family: Inter Tight.
- Every FAQ uses `wugweb/faq-list`; FAQ schema comes from the theme into Rank Math's graph.
- Server `acf-json` is SCF's: deploys leave it alone (19 files differ from the repo).
