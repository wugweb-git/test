# test.wugweb.com — pending

Updated 2026-12-06, theme 0.9.271 (deployed to test over SSH on 2026-12-06; see Kits `docs/operations/installs.md`).
Claude purges the LiteSpeed cache after each deploy (`wp litespeed-purge all`).

## Needs the owner

Tracking
- Reconnect Tag Manager in Site Kit (Google sign-in). The module is off and its container ID is empty (on 3 Dec it was on with GTM-KV9JWXZ). Until then no GTM tag runs on test: Meta, Hotjar, Clarity, OpenAI, Pinterest, UX events, the generate_lead mapping. GA4 page views still come through Site Kit's GT-PZSC5C27.
- GA4 key events: star generate_lead, contact_whatsapp and contact_email once they show in Recent events.
- RankWeb fbq wrap (`rankweb-yield.js` lines 128-129): fix in the plugin repo or keep the setting off. Off on test since 6 Dec (backup `~/aw-backups/test-rankweb_seo_settings.20261206-1259.json`).

Decisions
- Contact-submit change (from `main`, on test since 1 Dec): keep or drop.
- Contact pages: Request quote plus Contact, or one page (UAT contact-v2 redirects to contact-us since 11 Aug 2026).
- Subscription FAQ says requests go "through your Wugweb workspace/client portal": does the portal exist?
- FAQ page timelines "4 to 8 weeks" (brand) and "8 to 16 weeks" (web): yes or change.
- Contact budget is in dollars only: add INR?
- PHP error page on test (`wp-content/php-error.php`) has the Animal Writes logo and contact@animalwrites.in: replace with a Wugweb one, or remove.
- SCF FAQ field group (blog posts and case studies, no FAQs there by owner's call): remove on a yes. `inc/faq-field.php` on the server is not loaded and not in the repo.
- Blog index and related-posts grids use the older one-column rule up to 1023px: bound them like the home teaser, or leave.
- Sanity `platform` field (Website, Mobile App and so on): skip, or add a delivery-format taxonomy.
- Optional: alt-text fields for icons and logos (not in SCF; the theme does not print them).

Impact page (55)
- Images: campaign banner, poster, social post; Animal Writes cover (the draft animal testing one); Nawabi Tails; Robin Hood Army.
- "You can help too" card headings: old or current form.

SEO
- `www.test` DNS record in hPanel (Rank Math WWW canonicalisation).
- Impact and Reviews focus keyphrases do not match the page wording: new ones on request.

Tool stack (Notion, parked 3 Dec)
- Table 10 has 25 rows named "DELETE: …" and the stale Tool_tech stack database (Wugweb HQ / Services) to delete; Adobe and GTag stubs need a decision. Optional: link Capability Area to Table 20 Service Sub-Group.

## Claude can do next (say go)

- After the GTM reconnect: tracker check on test (consent and no consent, thank-you lead, Meta PageView and Lead), then one Fluent Forms test enquiry and one newsletter sign-up (form 3 notifies hello@wugweb.com; confirm the entry keeps the visitor's real IP).
- SCF read-only checks: open Appearance > Design System once; taxonomy edit screens open from the Taxonomy menu.
- Home meta description: 127 characters, house range 140 to 160.
- twitter:image:alt on every page.
- /work/: 8 of 35 images without width and height.
- Rank Math analyzer (78): focus keyword vs page title on 10 pages; minify CSS/JS and 29 requests; links ratio.
- Mobile speed check, once the PageSpeed quota is back.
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
- Wugweb Registry stays open: new blocks and patterns take the next number, never reused. Next free: P-55, B-58 (B-57 is the announcement bar).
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
