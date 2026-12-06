# test.wugweb.com — pending

Updated 2026-12-06, theme 0.9.258 (deployed to test over SSH on 2026-12-06; see Kits `docs/operations/installs.md`).

## Open, needs the owner

- SCF (live on test 2026-12-01): open Appearance > Design System once; confirm taxonomy edit screens open from the Taxonomy menu (read-only checks). No FAQs on blog posts or case studies (owner, 6 Dec): `inc/faq-field.php` on the server is not loaded by `functions.php` and is not in the repo; the SCF FAQ field group can be removed on a yes.
- Decide whether the contact-submit change (from `main`, copied to test on 2026-12-01) should stay on test. `inc/amplitude.php` stays in the theme, not GTM (owner, 6 Dec): checked 6 Dec, sends with consent, nothing without. Minor: the loader file is fetched twice per page (one event batch, no double count).
- Optional: alt-text fields for icons and logos (master doc section 6 of the older draft) are not in SCF yet; the theme does not print them.

- Purge the LiteSpeed cache after each deploy (term names, teaser, forms markup). Claude cannot purge it.
- Fluent Forms: send one test enquiry and one newsletter signup after the purge. Form 3 notification to hello@wugweb.com is enabled. Confirm the entry shows the visitor's real IP.
- Case studies: assign clients (14 names in the old data have no client term: create or map), 32 project types to create, tool source missing on most. Drafts: `taxonomy-move-list-4_case_studies.csv`, `taxonomy-move-list-2_platform.csv`.
- Posts: fill the missing taxonomy assignments from `taxonomy-move-list-3_posts.csv`.
- Sanity `platform` field (Website, Mobile App and so on) is not in the WordPress model. Skip it, or add a delivery-format taxonomy.
- Rank Math analyzer (78): focus keyword vs page title on 10 pages; Minify CSS/JS and 29 requests (cache layer); WWW canonicalization needs the `www.test` DNS record in hPanel; Links ratio. Noindex is on for staging and is lifted at launch.
- Blog index and related-posts grids still use the older one-column rule up to 1023px. Bound them like the home teaser, or leave.
- Mobile speed check: needs the PageSpeed quota back (Site Kit).

- Tool stack (parked 2026-12-03): Notion Table 10 has 25 rows named "DELETE: …" and the stale Tool_tech stack database (Wugweb HQ / Services) for the owner to delete; Adobe and GTag stubs need a decision. Optional later: link each tool's Capability Area to Table 20 Service Sub-Group (one tool, many sub-services), and/or mirror Capability Areas as parent terms in the WordPress tool taxonomy. Pages group tools by Capability Area today; the service only decides which tools show.

- Service page hero stats with no source on the page (from the 2026 services doc): Strategy 70%; Brand 306% and 71%; Experience $1→$100; Engineering 50ms; Growth 451% and 8%; Operations "0 unplanned downtime". Give a source for each, or take the stat off the page. Hero copy tidy (sentence-case tags, no Oxford commas, no dashes in related work and framework loop) done 2026-12-03.

- About and /services counts disagree (deferred by the owner 2026-12-03): "112+ brands", "45+ industries", "Forty-four industries", "6+ years". Verified: 44 case studies; Industries page has 12 sector groups.

- From the 29 Nov page audit, owner decisions (3 Dec): Subscription FAQ says requests go "through your Wugweb workspace/client portal": does the portal exist? FAQ timelines "4 to 8 weeks" (brand) and "8 to 16 weeks" (web) need a yes. Contact budget is in dollars only: add INR? 404 (owner, 6 Dec): the UAT 404 is the 404. Live on test in theme 0.9.262: `templates/404.html` uses page-hero notfound (outlined 404, wrong address shown, game where Wugweb answers with status line and score, search, links to Services, Work, Blog, Contact). Pages 49 and 64 are left as they are; 64 is the old broken copy of UAT /404-2. 404 page SEO: title "Page not found | Wugweb" (Rank Math 404_title, backup ~/postfix-20261203/rank-math-options-titles.20261206.json), noindex, HTTP 404; outlined 404 sits in the background (theme 0.9.263). Contact pages on UAT: uat.wugweb.com/contact-us and uat.wugweb.com/contact-v2; since 11 Aug 2026 contact-v2 redirects to contact-us, so both show the project enquiry. Owner to decide Request quote plus Contact, or one page. Tobacco industry term deleted 6 Dec (was on client 426 and case study 479; backup ~/postfix-20261203/term-140-tobacco.json). Share images: already the 1200 by 630 brand image (checked 6 Dec). Terms contents list: not added, Privacy and Cookie have none.
- SEO check (wugweb-seo, 3 Dec): Home has one H1 (checked 6 Dec). Home description is 127 characters (house range 140 to 160). twitter:image:alt missing on every page. /work/ has 8 of 35 images without width and height. Canonical www.wugweb.com and noindex are expected on staging.

- Impact page (page 55, 6 Dec): rebuilt to the UAT order in core blocks; the four impacts are cards with all their content inside. Two variants, mapped in the theme: "Card: Impact" (normal: Nawabi Tails, Robin Hood Army) and "Card: Impact, expanded" (community dogs campaign, Animal Writes); Group styles in `styles/cards/card-impact*.json`, patterns P-53 and P-54, states in `assets/css/card-states.css`, row in `wugweb-kits/docs/card-map.md`. Figures sit inside the media slots; in body text they are bold. The campaign (December 2025, figures from Google) is NOT Animal Writes. Directory figure 10,000+ is settled; Nawabi Tails hosting question dropped. Waiting on the owner: all images (campaign banner, poster, social post; Animal Writes cover is the draft animal testing one; Nawabi Tails; Robin Hood Army); "You can help too" card headings, old or current form.
- Wugweb Registry stays open (owner, 6 Dec): new blocks and patterns take the next number (P-55, B-57 onward) as work goes on; numbers are never reused.

- SEO pass (3 Dec): titles, descriptions, focus keywords, sentence-case headings and taxonomy meta applied on test; report in `case-study-drafts/site-seo-pass-2026-12-03.md`. Still open:
  - Term names in British spelling: done (Data Visualisation, Data Centralisation, Personalisation, Uncategorised; Performance Optimisation renamed 6 Dec). Slugs unchanged; product names (Google Merchant Center, Optimizely, Uizard) kept.
  - Server `acf-json` differs from the repo in 19 files: SCF saves them there, so deploys leave them alone.
  - Done 3 Dec (ea9aef0 + page 22 content): Home intro names "UI/UX design agency"; Experience hero and capabilities heading name "UI/UX design services"; About "Why Wugweb?" cards cover all six services; FAQ sr-only H2 is "Questions and answers".
  - Keyphrase scores after the pass (wugweb-seo score-page, 3 Dec): Blog 81, Experience 74 (was 68), FAQ 73, Subscription 68, Home 67, About 65, Contact 63, Impact 34, Reviews 24. Impact and Reviews: focus keyword does not match the page wording; propose new ones if the owner asks. Rank Math's stored score only updates when a page is saved in the editor.
  - Skipped by the owner (3 Dec): Growth thin industries strip and work grid (owner adds content); unrelated related posts on Operations and Engineering; blog section B merges and 410s (proposals only).
- InsightWeb on test (3 Dec): three site notes dated 3 Dec; nine Done recommendations (one per changed page, checked by the plugin 28 days later); five "Not now" items for the skipped findings. Google Trends RSS connection on, daily 06:45 UTC; market India through `inc/insightweb-site.php` (0d8900e), site language unchanged. The topic filter stays, so most days keep nothing. Backup: `~/postfix-20261203/insightweb-before.json`.
- Trends lists live on test 6 Dec (`inc/insightweb-site.php`, picked from the keyword data on the owner's "up to you"): anchor "ux design", 12 interest terms, 10 related seeds (the plugin reads the first 5). Backup `~/aw-backups/test-insightweb-site.php.20261206`.
- InsightWeb check window: 14 days (owner: "you decide, 28 is too long", 6 Dec), filter insightweb_rec_check_days. Live on test 6 Dec (Kits e6d9914, two files); backup `~/aw-backups/test-insightweb-20261206/`.

- FAQs (owner, 6 Dec): pages with an FAQ: the six services, FAQ, Subscription, Refund. Their questions are copied word for word into RankWeb's FAQ box (backup and copy `~/aw-backups/test-rankweb-faq-sync-*-20261206.json`); the page shows only the theme's section; FAQPage goes into Rank Math's graph from the theme (`inc/seo-engine.php`, Subscription and Refund read RankWeb's rows). RankWeb's own accordion is off (`rankweb_faq_show_here` false); the plugin flaw is in Kits `plugins/rankweb/PENDING.md`. Text still lives in two places for the services, FAQ page (theme data, blocks) and RankWeb: edit both until the theme reads RankWeb's rows. Added 6 Dec (same `wugweb/faq-list` block and heading as the service pages, copied to RankWeb, FAQPage in Rank Math's graph): Contact 5, Industries 4, Impact 4 (before the closing call to action), Reviews 3, Privacy 5, Cookie 4, Terms 4. Drafts and sources: `docs/faq-drafts-2026-12-06.md`. Backups `~/aw-backups/test-pages-faq-20261206/`. About FAQ added 6 Dec (4, before "Why Wugweb?"). Home (owner, 6 Dec): 5 questions kept in RankWeb only, nothing on the page; FAQPage in Rank Math's graph from the RankWeb rows (owner's call; filter wugweb_faq_schema_only, default the front page). Cookie policy update waits until all integrations are in (owner, 6 Dec). Subscription and Refund still use core Details for their FAQ, not the service-page block. Industries: the FAQ follows the directory block's own closing call to action (the call to action is inside that block). Cookie policy lists only Google Tag Manager, Google Analytics and Razorpay; the site also loads Hotjar, Clarity, Meta, Amplitude, Pinterest and OpenAI: the policy needs updating.
- Legal dates (owner, 6 Dec): Privacy, Cookie and Terms show "Updated 30 November 2026". Refund keeps 3 December.
- Tracking (6 Dec):
  - GTM is not loading on test. Site Kit's Tag Manager module is off (active: pagespeed-insights, analytics-4, ads) and its container ID is empty; on 3 Dec it was on with GTM-KV9JWXZ, snippet on. Owner to reconnect it in Site Kit (Google sign-in). Until then none of the GTM tags run on test (Meta, Hotjar, Clarity, OpenAI, Pinterest, UX events, the generate_lead mapping); GA4 page views still come through Site Kit's GT-PZSC5C27.
  - RankWeb "Let trackers wait until the page has responded" turned off on test 6 Dec (it broke the Meta pixel). Backup `~/aw-backups/test-rankweb_seo_settings.20261206-1259.json`. The fbq wrap in `rankweb-yield.js` (lines 128-129) is still in the plugin code; fixing it in the repo is the owner's call.
  - After the reconnect: re-run the tracker check on test (consent and no-consent, thank-you lead) including Meta PageView and Lead.
  - GA4 key events: star generate_lead, contact_whatsapp and contact_email once they show in Recent events (owner).
  - The PHP error page on test (`wp-content/php-error.php`) carries the Animal Writes logo and contact@animalwrites.in. Owner to say: replace it with a Wugweb one, or remove it.
  - At go-live: OpenAI pixel debug true to false in GTM; Site Kit reconnect on the live domain; RankWeb yield stays off unless the fbq fix ships.

## Deferred by the owner

Services tree audit, offline page font (`system-ui`), admin bar font, contact form mail setup beyond Fluent Forms, work-block GSAP animation, social disc positions (code defaults), PWA offline page.

## Rules in force

- Global sections (blog teaser, industries/sectors, action block) are decided per page in `wugweb_global_sections_for_page()` in `inc/core/includes/global-sections.php`: no blog teaser on blog surfaces; no sectors on industry-led or utility pages; legal pages carry none.
- One taxonomy structure for every content type (see `docs/content-structure-master.md`).
- One font family: Inter Tight.
