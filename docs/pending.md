# test.wugweb.com — pending

Updated 2026-12-01, theme 0.9.237 (deployed to test by rsync on 2026-12-01; the cache purge is the owner's).

## Open, needs the owner

- Set the GitHub repository secrets `HOSTINGER_SSH_KEY`, `HOSTINGER_HOST`, `HOSTINGER_PORT`, `HOSTINGER_USER`, `HOSTINGER_THEME_PATH`. Until then the deploy workflow passes without copying anything (found 2026-12-01: server was on 0.9.235).
- SCF (live on test 2026-12-01): add an FAQ to one post and one case study, then check FAQPage in the Rich Results test; open Appearance > Design System once; confirm taxonomy edit screens open from the Taxonomy menu. Post types, taxonomies and fields are now edited in SCF, not in the theme.
- Decide whether `inc/amplitude.php` and the contact-submit change (both from `main`, copied to test on 2026-12-01) should stay on test.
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

- From the 29 Nov page audit, owner decisions (3 Dec): Subscription FAQ says requests go "through your Wugweb workspace/client portal": does the portal exist? FAQ timelines "4 to 8 weeks" (brand) and "8 to 16 weeks" (web) need a yes. Contact budget is in dollars only: add INR? 404: three versions (pages 49, 64, theme 404.html); pick one. Industries: link each card to its tagged case studies; "Tobacco" under Consumer & Retail. Share image: Reviews, Contact error, 404s, Thank you, Cookie and Our work use the square icon; use the 1200 by 630 image. Terms: add a contents list.
- SEO check (wugweb-seo, 3 Dec): Home has two H1 "Where Vision Meets Velocity" (the hero block and a core-block "Hero: Vision and Velocity" group lower on page 17): keep one. Home description is 127 characters (house range 140 to 160). twitter:image:alt missing on every page. /work/ has 8 of 35 images without width and height. Canonical www.wugweb.com and noindex are expected on staging.

- Impact page (live with the approved 29 Nov draft): Animal Writes traffic numbers need a source and dates before they go on the page; say whether Wugweb hosts the Nawabi Tails website; the directory tile shows 10,000+ (owner's figure) while animalwrites.in shows 7,564.

- SEO pass (3 Dec): titles, descriptions, focus keywords, sentence-case headings and taxonomy meta applied on test; report in `case-study-drafts/site-seo-pass-2026-12-03.md`. Still open:
  - Home leftover block group (second H1 "Where Vision Meets Velocity", Strategy-default sections, six blog loops): owner decision.
  - Term names in British spelling (3 Dec): Data Visualisation, Data Centralisation, Personalisation, Uncategorised. Slugs unchanged; "Google Merchant Center" kept as a product name.
  - Server `acf-json` differs from the repo in 19 files: SCF saves them there, so deploys leave them alone.
  - Done 3 Dec (ea9aef0 + page 22 content): Home intro names "UI/UX design agency"; Experience hero and capabilities heading name "UI/UX design services"; About "Why Wugweb?" cards cover all six services; FAQ sr-only H2 is "Questions and answers".
  - Keyphrase scores after the pass (wugweb-seo score-page, 3 Dec): Blog 81, Experience 74 (was 68), FAQ 73, Subscription 68, Home 67, About 65, Contact 63, Impact 34, Reviews 24. Impact and Reviews: focus keyword does not match the page wording; propose new ones if the owner asks. Rank Math's stored score only updates when a page is saved in the editor.
  - Skipped by the owner (3 Dec): Growth thin industries strip and work grid (owner adds content); unrelated related posts on Operations and Engineering; blog section B merges and 410s (proposals only).
- InsightWeb on test (3 Dec): three site notes dated 3 Dec; nine Done recommendations (one per changed page, checked by the plugin 28 days later); five "Not now" items for the skipped findings. Google Trends RSS connection on, daily 06:45 UTC; market India through `inc/insightweb-site.php` (0d8900e), site language unchanged. The topic filter stays, so most days keep nothing. Backup: `~/postfix-20261203/insightweb-before.json`.
- To do (owner, 3 Dec): change the term lists for `trends_related` (weekly; no seeds of its own, falls back to the first 5 interest keywords; plugin cap 5, owner wants 10) and `trends_interest` (monthly; only "design systems" and "digital marketing agency" are P1/P2; no anchor, so "design systems" = 100). Both ran by hand 3 Dec 04:37 UTC: interest 1 search, related 18 rising terms. Owner has no words in mind: pick the anchor and seeds from Wugweb's keyword data, show them, then deploy on a yes.
- Open with the owner: InsightWeb's fixed 28-day check (owner questioned it, 3 Dec). Option: make the wait a setting (7, 14 or 28 days) with matching 7-day figures; a Kits change, not started.

## Deferred by the owner

Services tree audit, offline page font (`system-ui`), admin bar font, contact form mail setup beyond Fluent Forms, work-block GSAP animation, social disc positions (code defaults), PWA offline page.

## Rules in force

- Global sections (blog teaser, industries/sectors, action block) are decided per page in `wugweb_global_sections_for_page()` in `inc/core/includes/global-sections.php`: no blog teaser on blog surfaces; no sectors on industry-led or utility pages; legal pages carry none.
- One taxonomy structure for every content type (see `docs/content-structure-master.md`).
- One font family: Inter Tight.
