# test.wugweb.com — pending

Updated 2026-12-07 (theme deployed to test over SSH file by file on 7 Dec; no version bump).
Claude purges the LiteSpeed cache after each deploy (`wp litespeed-purge all`).

## Needs the owner

Decisions
- Contact-submit change (from `main`, on test since 1 Dec): keep or drop.
- Contact budget is in dollars only: add INR? Owner, 7 Dec: not yet.
- RideEV social branding (Dribbble shot 21087917, "Social Media Branding for RideEV"): the RideEV case study (487) does not cover it. Add a social branding section to the case study, then link the shot in its Dribbble URL field, or leave it unlinked.
- SCF FAQ field group (blog posts and case studies, no FAQs there by owner's call): remove on a yes. `inc/faq-field.php` on the server is not loaded and not in the repo.
- Blog index and related-posts grids use the older one-column rule up to 1023px: bound them like the home teaser, or leave.
- SCF Design System options page (Inactive, empty, no longer printed since 6 Dec): remove its field group and options page, or keep it off.
- Career Health Assessment Platform (case study 449): no client is named in its title, text or fields. Name the client and Claude ticks it.

Impact page (55)
- Images: campaign banner, poster, social post; Animal Writes cover (the draft animal testing one); Nawabi Tails; Robin Hood Army.

SEO
- `www.test` DNS record in hPanel (Rank Math WWW canonicalisation).
- From the 3 Dec SEO drafts (site SEO pass and service keyword map; both applied on test and removed 7 Dec), still open:
  - "wugweb": Home or About keeps it.
  - Growth phrases (you ruled out "digital marketing agency"): A, no copy change (marketing automation, martech consulting, ai-powered growth, crm) or B, Notion sub-services (marketing automation, martech, ai marketing, crm implementation; needs the words in the copy).
  - One owner page per shared phrase across the six services (AI, research, accessibility, performance, optimisation, change; list in the keyword map, section 9.3), and the RankWeb change so pillar pages win shared phrases over blog posts.
  - Spam links: disavow file once the referring-domain list is exported.
  - Keyword data: OpenSEO and OpenRush out of credits (OpenRush 402 again 6 Dec), Ahrefs plan too small, SE Ranking needs sign-in through /mcp. Any one unlocks volumes, Search Console by query and a keyword gap.
  - /work/ case study titles in US spelling (Modernizing, Digitizing, Optimizing, Democratizing): case study data, for the case study step.
  - Growth capabilities against the Notion Sub Service table: Notion lists SEO, Performance marketing and campaigns, Content strategy, Social media marketing, none of which the page shows; the page's Growth operations and AI-powered growth are not in Notion. Align one to the other.
  - Data still to fetch for the collective pass: OpenSEO exports (competitors, prompts, local, audit), Semrush reports (Domain Overview, backlinks, AI visibility), Google suggestions and Trends for the shared phrases.
  - Location phrases ("best ui ux agency noida" and similar) sit at position 1 to 2 with no clicks: for a location page later, not the service pages.
- Rank Math analyser 6 Dec (74/100), left as they are: www canonicalisation (the DNS record above), plugin auto-updates off, links ratio on home (8 external links: the 7 social profiles and WhatsApp), 23 requests (20 scripts, each a block's own file), "12 page titles without the focus keyword" (Rank Math reads the WordPress title, e.g. "Strategy"; every rendered SEO title carries its keyphrase except Reviews).

Service pages (not case studies, blog or counters)
- Growth: industries strip shows one sector (Consumer & Retail, Fashion & Lifestyle), and the "Trusted by leading brands" logo strip is missing. Both read the Sectors, Industries and Clients ticked on the page, else Growth's case studies; only one case study maps to Growth (447, EekenLife, Consumer & Retail). Fix: tick them on the Growth page (needs the owner's list and a yes for the taxonomy ticks). Operations shows 11 sectors, Engineering 15.

Media, mapped from UAT and R2 (7 Dec)
- Deploy waits on the owner's "deploy": commits 7b96a56 (footer CTA laptop and phone images in `assets/brand/cta/`, Approach and bento defaults in code) and 96b8c64 (service tag clips and UAT copy, case study cards play the thumbnail clip, case study field group JSON). Until then test shows the CTA placeholders, tags without clips and still covers on cards.
- 18 case studies have no cover or clip on test, UAT, R2 (648 key guesses) or `wugweb_site/assets`: 443, 445, 447, 448, 449, 450, 451 (draft), 452, 453, 454, 455, 461, 462 (draft), 464, 465, 466, 468, 469. Owner to supply media; Claude then fills Cover image URL, Thumbnail video URL and Thumbnail poster URL.
- Tool icons: 77 of 156 tools on the service pages still show no icon. 46 built from Simple Icons (CC0, brand colour; light text colour where the brand colour is too dark) wait in the scratchpad for upload to R2 `assets/tools/`: the Cloudflare API token in `wugweb_site/.env` is invalid (401, code 9109). Owner: new token with R2 write, or `npx wrangler login`. Not in Simple Icons (29, owner to supply): Aha!, Google Workspace, Lucidchart, Productboard, Microsoft Clarity, OpenAI, FigJam, ActiveCampaign, Ahrefs, Convert, Klaviyo, LinkedIn Campaign Manager, Microsoft Ads, Screaming Frog, Surfer SEO, VWO, Amplitude, Jasper, Power BI, Tableau, Crisp, Salesforce, SonarQube, UptimeRobot, Power Automate, Microsoft Teams, BrowserStack, Playwright, Axe DevTools.
- Services parent page: no Approach section on test or UAT. Owner asked for one; which steps (Strategy's five, or its own)?
- Approach step copy: test keeps its own per pillar (British, five steps); UAT uses one generic heading and US spelling. Switch only on the owner's word.

Case study body proposals (29 Nov, `case-study-drafts/*-body-v2.md`; nothing written to Notion or the site)
- TheBizGift (CS-021): what "intelligent" in the title refers to (else may it change); is the restrained luxury direction live; who did what; media folder; permission to name the client; timeline stays empty.
- MusicLinkd (CS-024): confirm "37 persona types (26 talent roles, 11 business types)" or cut; which build the page describes and what Wugweb takes credit for; wait for the publish or describe only what is live; media folder; Android on the Play Store or not.
- iKan (CS-010): timeline 2024 or 2023; "second generation" wording; may the organisation portal be described; media folder.
- RAK SME (CS-048): Timeline meta key still 2024 in the row; yours to change to 2023.

Voice samples (2 Dec, `wugweb_site/.claude/skills/wugweb-voice/`, uncommitted; found 7 Dec)
- Seven samples logged in `references/corpus.md`: S-001 to S-006 (the old service page copy, S-005 held back for the blind test) and S-007 (the "Wugweb_Services 2026" document). Rulings R-007 to R-009 recorded; the six service names added as proper nouns in `references/words.md`.
- For each sample: unedited, edited by others, or AI-assisted? Until you say, none can support a voice rule.
- Commit these four files to wugweb_site? That repo is the live Astro site, so nothing is committed there without your yes.

Blog posts (audit 29 Nov, all 103 read in full; nothing changed since; full report `docs/blog-audit-2026-11-29.md`)
- 54 complete, 27 minor fixes (for example 110 title backslashes, 123 literal `$0`, 192 missing agency name), 22 major: 15 to rewrite or remove (124, 200, 185, 168, 160, 162, 143, 159, 186, 164, 135, 166, 191, 182, 196; 166 is a reputational risk), 7 off-topic or stale to keep or cut (188, 189, 190, 194, 193, 197, 208). Topic overlaps: 198, 202 and 203 share template text.
- Your call: keep, merge, rewrite or delete for each; Claude can propose one per post on request. Metadata scores in the report table (source `GitHub/blog_audit.csv`).

Audit reports (findings only, recovered 7 Dec from the session replies)
- Case studies, 29 Nov, rechecked 7 Dec: `docs/case-study-audit-2026-11-29.md`. Open: Year against Timeline: 481 (2021, ends 2022), 482 (2023, ends 2024) and 484 (2019, ends 2021) use the start year, 486 says 2022 after a timeline ending September 2021 (owner to set one rule). Done 7 Dec: 479 typo, 476 Cartier sentence, 464 fields cleared, 56 Framer links to R2, 35 missing R2 files added to bodies, 3 broken links repointed, 470 Timeline June 2024, 4 broken cover videos fixed, 485 Year 2021 with Timeline May 2020 to January 2021, dashes in six Timeline values replaced with "to" (backup `cs-timeline-dash-20261207.json`), 85 media items from other case studies' folders on 17 case studies (470 to 490) replaced with grey frames (81 show; 4 were logos or covers the body never shows; backups `~/postfix-20261203/cs-crossfolder-20261207/`). Notion CS-041 Sensei and CS-011 "learer": owner said leave them, 7 Dec.
- R2 renames, 7 Dec: 29 files in `assets/unsorted/` given clear names (owner named the photos, logo, design system and mockup; the rest named from a look at each). Copied to the new names in R2 (all 200); the 22 media library entries now point at the new names with new titles and alt text, and the 7 "assets used previously" files were added to the library (IDs 3351 to 3357). Vedanshu's four photos moved to `assets/vedanshu-personal/`. The old names are still in R2 until the owner says delete (production may link them). Before values: `~/postfix-20261203/r2-rename-20261207.json`.
- R2 unreferenced files, 7 Dec (`docs/r2-unreferenced-2026-12-07.txt`, 358 of 3,316): the 199 blog 640/960 WebP sizes were never missing (r2-variants.json maps them, shown by code); 5 case study files added to bodies (482 xSafe thumbnail loop with its poster, 487 RideEV.png, 474, 476 and 490 Scene images); 12 added to the media library with alt text, R2 only, no upload (7 service posters, 4 service bento files, IndusInd Bank logo; IDs 3339 to 3350). The 4 bento files have no free slot on Brand or Experience (one media tile per bento). Remaining unsorted, personal, audit and old blog files: owner views them on the R2 `_audit/` pages.
- Media and R2 across the site, 7 Dec: 179 published pages, posts and case studies render 1,383 media files, all 200, no Framer link, no unmuted video. Blog: 193 of 343 recorded R2 files were in use; the 39 unused OG images are now each post's share image (`wugweb_og_image`, Rank Math Facebook image; backups `~/postfix-20261203/blog-og-20261207/`); 3 recorded files are gone from R2 (handoff og.png, two unused alternates); the 107 old `assets/blog/` copies no longer exist. Not used on test, still in R2: 85 tool icons (`assets/tools/`) and 5 platform icons (`assets/platforms/`) with no icon field on the 294 tool and 112 platform terms (SCF term field, needs a yes); 4 `assets/vedanshu-personal/` files. Theme `inc/core/media-manifest.json` lists 6 old 404 addresses as a record (not rendered). Traced 7 Dec: the 698 retired R2 addresses (August site asset list and old `assets/blog/`) through the wugweb_site reorg, move and delete records: 490 moved and in use; 55 more match a used file byte for byte; about 40 blog images renamed (for example `antdesign` to `05-ant-design-system.png`) and shown on their posts; 2 unused case study screens added to 482 and 485. Exist but unused: about-image-1 and 2, avatar-generic.svg, team-wugweb-design.png, product-strategy-and-roadmapping.mp4, 3 tool icons; tool logos Shopify, WordPress, Webflow and Wix now live in `assets/platforms/`. Gone from R2, not client work: 13 theme placeholder copies, 11 service reference images, 2 Martech videos, a Design-Systems video. R2 Cloud Storage plugin (7 Dec): bucket wugweb-assets, prefix `wp-content/uploads/`, keys set, offload working (226 uploads on R2; 1,740 theme R2 items; 4 local only). Serves from r2.dev, which Cloudflare rate-limits; move to a custom domain before launch. AI summary row and Markdown twin (7 Dec): on all 47 case studies and the blog; template 3 (cover-first, bento hero: 476, 485) was missing the row, added in `case-study-post/layout-alt.php` (one line, other session's uncommitted file, deployed, not committed; backup `layout-alt.20261207-pre-airow.tgz`). 485 Timeline shows an en dash ("May 2020 – January 2021") and Year 2023, still open from the audit.
- Media mapping, 7 Dec (UAT as reference, R2 only):
  - Sub-service clips: all 56 caps in `service-data.json` carry R2 video and poster (41 the same clip UAT shows for that name, 15 the nearest UAT clip; list in the commit 5efa13d message and the session map). Live on test, all 112 URLs 200.
  - Approach CTA background (`adImage`) on the six service pages: `reference/brand-hero.jpg` on Brand, `reference/services-hero.jpg` on the rest, as UAT. Set in page content (pages 20 to 25), live. Backup `~/wugweb-test-backups/pages-r2map-20261207-before.json`.
  - Bento media tile (`mediaImage`): Strategy, Engineering, Growth, Operations show the poster of the clip the source assigns to that slot; /services shows `service_benefit_6.webp` as UAT; Brand and Experience keep their bento images. Live.
  - Tool icons: 5 found on R2 and set (ASP.NET Core, Any.do, Stockimg.ai, GitHub Actions and GitHub Advanced Security to github.svg). Backup `tool-icons-20261207-before.json`.
  - Case study fields: Thumbnail video URL and Thumbnail poster URL added (`acf-json/group_wugweb_case_study.json`); values set on the 22 case studies UAT shows with a clip. Backup `cs-thumb-meta-20261207-before.json`. Hero keeps the cover. The two field records first saved without a parent (3365, 3366) were attached to the DB group 2792; the JSON file is the source.
- Service pages, 2 Dec: rechecked 7 Dec and removed. Fixed: duplicate CTA, tool headings, dashes, US spelling, /services counts and title, trailing slashes, share image alt, image sizes. Still open: the unsourced stat tiles (Parked list) and, skipped by you on 3 Dec, Growth's case studies and the off-topic related posts. In git at 18e031c.

Tool stack (Notion, parked 3 Dec)
- Table 10 has 25 rows named "DELETE: …" and the stale Tool_tech stack database (Wugweb HQ / Services) to delete; Adobe and GTag stubs need a decision. Optional: link Capability Area to Table 20 Service Sub-Group.

## Claude can do next (say go)

- Fluent Forms test enquiry and one newsletter sign-up (form 3 notifies hello@wugweb.com; confirm the entry keeps the visitor's real IP, and that `wugweb_lead` reaches GA4 as generate_lead). Needs your yes: both submit forms.
- Share image alt text is the page name ("Home", "About", "Wugweb"): write real alt text after looking at each og image.
- Service pages: use the agreed discipline to sub service map as keywords (read the service page build first; shown to you before deploying).
- Mobile speed check, once the PageSpeed quota is back (still 429 on 6 Dec; Rank Math 6 Dec: good on all key metrics).
- Blog section and portfolio (case study grid): the sidebar still shows the old "Count" field above the Content panel; hide it so only "Number of items" shows.

## Other session (case study reading)

- Case study Services, Atomic services and Discipline ticks need each case study read; the owner left them to the other session (7 Dec). On 7 Dec: Services 0 of 47, Atomic services 0, Project type 0, Tool 2, Country 23, Discipline 45. Sections follow the page's Services by default, so they show everything until Services are ticked.
- Nine templates (five `case-study-*`, `single-blog-4`, `single-blog-5`, `single-research`, `single-resources`) are on test with the global-sections part and the Also published on strip, and are not committed yet (that session's files).

## Parked by the owner (content and numbers)

- Case studies: 32 project types, tool source on most (`taxonomy-move-list-4_case_studies.csv`, `taxonomy-move-list-2_platform.csv`).
- Posts: missing taxonomy assignments (`taxonomy-move-list-3_posts.csv`).
- Service hero stats with no source: Strategy 70%; Brand 306% and 71%; Experience $1→$100; Engineering 50ms; Growth 451% and 8%; Operations "0 unplanned downtime".
- About and /services counts disagree: "112+ brands", "45+ industries", "Forty-four industries", "6+ years" (7 Dec: 47 published case studies on test, up from 44 on 3 Dec and 45 on 2 Dec; 12 sector groups on Industries).
- Cookie policy: lists only Google Tag Manager, Google Analytics and Razorpay; update after all integrations are in (owner, 6 Dec).
- Skipped 3 Dec: Growth thin industries strip and work grid; unrelated related posts on Operations and Engineering; blog section B merges and 410s.

## Go-live

- Canonical stays www.wugweb.com (already); test.wugweb.com noindex was lifted 7 Dec (see Done).
- OpenAI pixel debug true to false in GTM.
- Site Kit reconnect on the live domain.
- RankWeb "Let trackers wait" stays off unless the fbq fix ships.

## Done 7 Dec (for reference)

- Industries and blog sections moved out of the footer part into `parts/global-sections.html`, placed before the footer part in every template; the footer part keeps the yellow CTA band and the footer (owner: anything below the yellow CTA is footer; CTA and footer stay together for mobile). Commit 20b3869.
- Which global section shows where stays per page (owner, 7 Dec: stick to the list): Home and most pages show industries, blog section and CTA; /work/, case studies, industry and discipline archives, contact, subscription and 404 show the blog section and CTA; the blog index, articles (they have "More insights"), categories, tags, authors, search and sitemap show the CTA only; legal pages and /industries/ show none. Home gained its blog section (b1395f5); an "every page" change (37c0e4d) was reverted.
- Content panel on the blog section, case study grid, industries and client logos (`inc/core/includes/section-query.php`, `assets/js/wugweb-query-panel.js`): per block, All (no filter), Picked terms or This page's terms, filtered by any taxonomy, with count and order for post sections. Industries and logos take sectors or clients directly, or from the case studies with the chosen terms. Nothing found: the section shows all (or the service page's own rule). Default: This page's terms (blog and portfolio by Services, industries by Sector, logos by Client). Commits fa8aea1, dc61172.
- Also published on strip (`wugweb/published-at`, B-58): logo-only tiles inside the container after the article or case study body; no link, no strip. SCF groups `group_wugweb_published_post` (Medium) and `group_wugweb_published_case` (Behance, Dribbble, Medium); marks from Simple Icons (CC0) in `assets/icons/publish/`. Links filled from the live profiles (medium.com/@vedanshu, behance.net/Wugweb and /vedanshu, dribbble.com/wugweb): 13 posts on Medium; 9 case studies on Behance (TOT Bridal, Metcred, Kia, Bankco, Axis Bank, Adneto website, Gratify, BodyShop, PVR); 4 on Dribbble (IndusNinja, Airtel Xsafe, Airtel Xstream Play, ad:tech and iMedia with the ad:tech 2022 Event Guide shot). Not linked: Lenskart Gold (no post on test), the iMedia Retail Event Guide shot (one link per case study), UI Explorations 2024 and an Instagram post (no case study), older Behance projects with no case study. Commits fe885e5, 15588cc.
- Platform terms ticked from those links (Medium 255, Behance 173, Dribbble 175) on the same 26 posts and case studies, added to existing terms. Backup `~/wugweb-test-backups/platform-terms-before-20261207.json`.
- Clients: already mapped on 46 of 47 case studies, grouped under parent companies (for example Airtel above Airtel Xstream Play and Airtel XSafe). 449 has no named client (Needs the owner).
- `wp-content/uploads/zz-error-preview.html` deleted from test over SSH (owner, 7 Dec); copy in `~/wugweb-test-backups/zz-error-preview.20261207.html`.
- Contact form on one source each (owner, 7 Dec): labels, placeholders, required fields and budget and timeline options come from Fluent Forms form 3 (`wugweb_ff_fields()` in `inc/core/includes/contact-submit.php`; edit them in Fluent Forms); the six pillars are the top-level Services terms, with their one-line text in the block's `pillarText` (falls back to the term description); section titles, opt-in, button, offices and collaboration steps are Contact Form block settings. The Organization schema address reads the first office (`wugweb_seo_org_address()` in `inc/seo-engine.php`). The form has a heading for screen readers ("Send an enquiry"). FF form 3 wording updated to match the page (backup `~/wugweb-test-backups/ff3-form_fields-20261207-before.json`, rebuilt from the known changes, 2 bytes off the original by JSON encoding).
- Contact duplicates removed: the "What happens after I send the form?" and "Where are your offices?" FAQs came out of RankWeb's FAQ rows and the block fallback on page 53, leaving 3 questions; offices and steps stay in the sidebar only. Backups `~/wugweb-test-backups/page53-rankweb_faq-20261207.json`, `page53-content-20261207.html`, theme files in `theme-contact-20261207/`.
- Contact form tested end to end on test (7 Dec): one enquiry marked TEST (Fluent Forms entry 3, test-enquiry@example.com) stored every field and went to /thank-you/; Fluent Forms logged the notification to hello@wugweb.com as initiated. Test has no mail log, so delivery is confirmed only by that inbox. Delete entry 3 after checking.
- Patterns grouped into folders (owner, 7 Dec): `patterns/` sections, cards, data, charts, pages, landing, post, overlays, saved; slugs unchanged; list in `docs/pattern-moves-20261207.tsv`. Blog mosaic back on GenerateBlocks grids (`patterns/pages/blog-mosaic.php`), theme CSS keeps the grid if the plugin is off. On test 7 Dec.
- GenerateBlocks free library imported (owner, 7 Dec: "import patterns and sync with our style and keep"): 37 patterns in `patterns/generateblocks/` (category "GenerateBlocks library"), still GenerateBlocks blocks so they stay editable; restyled to theme text and surface colours, theme buttons (neutral-6, surface hover, small radius), section padding 96/70/48 and a 1200px container; images use `assets/images/placeholder.svg`; placeholder copy kept (Lorem and labels). On test 7 Dec (242 theme patterns registered).
- Templates audited (7 Dec): all 23 have header, main, one h1, global sections per the list, footer. Archive, search, category, tag, industry and discipline pages now use the page hero (term name, no "Category:" prefix; term description as lede) and a results section with a hidden h2; the industry filter showed disciplines (block accepted only discipline) and is fixed. Blog 3, 4 and 5 (`single-research`, `single-blog-4`, `single-blog-5`) are kept and follow the rules but render like Blog 1 until the article block gets layouts.
- Skip link removed (owner: PWA, never ask again).
- Industry and discipline archives moved from /blog/industry/ and /blog/discipline/ to /industry/ and /discipline/ (SCF "with front" off; old addresses 301 from `inc/seo-engine.php`). Backups `~/wugweb-test-backups/scf-taxonomy_*-20261207.json`, theme `theme-full-20261207-predeploy.tgz`.
- Block folders not regrouped: the other session edits blocks in the same checkout; regroup when it is idle. Block names stay either way.
- Server backups this day: `~/wugweb-test-backups/` (templates-parts-20261207b.tgz, global-sections.php.20261207 and .20261207b, section-query-before-20261207.tgz, section-query-default-before-20261207.tgz, published-at-before-20261207.tgz).

## Done 6 Dec (for reference)

- FAQs on one block (`wugweb/faq-list`, the service pages' design) on: six services, FAQ, Subscription, Refund, Contact, Industries, Impact, Reviews, About, Privacy, Cookie, Terms. Every page's questions are in RankWeb's FAQ box; the page shows only the theme section (RankWeb's accordion off via `rankweb_faq_show_here`); FAQPage goes into Rank Math's graph from the theme (`inc/seo-engine.php`). Home: 5 questions in RankWeb and Rank Math's FAQPage, nothing on the page (owner's call; filter `wugweb_faq_schema_only`). No FAQs on blog posts or case studies. Drafts and sources were in `docs/faq-drafts-2026-12-06.md` (removed 7 Dec; in git at 90ac655); backups `~/aw-backups/test-pages-faq-20261206/`, `~/aw-backups/test-rankweb-faq-sync-*-20261206.json`. RankWeb flaw (no questions-only mode) noted in Kits `plugins/rankweb/PENDING.md`.
- Privacy, Cookie and Terms dated "Updated 30 November 2026"; Refund keeps 3 December.
- 404: the UAT 404 is the 404 (`templates/404.html`, theme 0.9.262 and 0.9.263); title "Page not found | Wugweb", noindex, HTTP 404. One 404 only, the one with the game (owner, 6 Dec 2026): pages 49 and 64 in the bin, saved block 651 deleted; copies in ~/postfix-20261203/post-*.20261206-pre-delete.html.
- Trends lists (`inc/insightweb-site.php`): anchor "ux design", 12 interest terms, 10 related seeds (plugin reads 5). InsightWeb check window 14 days (Kits e6d9914).
- Impact page rebuilt to the UAT order with impact cards (P-53, P-54; `styles/cards/card-impact*.json`, `assets/css/card-states.css`). The December 2025 community dogs campaign is NOT Animal Writes; directory 10,000+ settled.
- British spelling on term names (Performance Optimisation renamed 6 Dec; slugs unchanged). Tobacco industry term deleted (backup `~/postfix-20261203/term-140-tobacco.json`).
- Amplitude stays in the theme, not GTM: sends with consent, nothing without.
- Wugweb Registry stays open: new blocks and patterns take the next number, never reused. B-57 is the announcement bar; P-55 was used briefly and retired; landing patterns take P-56 to P-65 (Subscription, commit 09c5ae3). Next free: B-59, P-66 (B-58 is the Also published on strip, 7 Dec).
- Tracking: Tag Manager reconnected in Site Kit (account wugweb, container GTM-KV9JWXZ); gtm.js loads on test. GA4 (wugweb.com property) key events: generate_lead, contact_whatsapp, contact_email starred. RankWeb "Let trackers wait" stays off (`RANKWEB_YIELD_TRACKERS` 0); fbq fix logged in Kits `plugins/rankweb/PENDING.md`.
- PHP error page on test replaced with a Wugweb one (source `dropins/php-error.php`; old copy `~/postfix-20261203/php-error.20261206-pre-wugweb.php`).
- Subscription FAQ "client portal": it exists (a custom URL the team uses for subscription tickets); line stays as it is (owner, 6 Dec).
- Sanity case study `platform` field: skipped (owner, 6 Dec).
- FAQ page timelines kept: "4 to 8 weeks" (brand) and "8 to 16 weeks" (web) are the live wugweb.com FAQ wording (`wugweb_site` `src/pages/faq.astro`); Claude's call on the owner's word, 6 Dec.
- SEO: home description 146 characters; `twitter:image:alt` on every page (copied from `og:image:alt`, `inc/seo-engine.php`); /work/ cards all carry width and height (measured sizes in `inc/core/img-dims-extra.json`); LiteSpeed CSS and JS minify on (combine off).
- Phone messages on one screen (375 x 812): thank-you, contact error and 404 each end inside the screen (`form-status/style.css`, `page-hero/style.css`, 0.9.264).
- Announcement bar (B-57, 0.9.265 to 0.9.271): never above the header; out of the header part. Placed inside a single post or case study only, never on pages or listings. Desktop: in its place. Below 1200px: the same yellow bar, left aligned, rides the bottom while the reader is in its section, on top of the sticky CTA bar on posts. Spec in Notion: test.wugweb.com WordPress build record, "Announcement bar (B-57)" (the .md was removed 7 Dec; in git at 0db1daa). Not placed in any post yet.
- Contact: one page only. There is no Request quote design: UAT contact-v2 has redirected to contact-us since 11 Aug 2026, and test has one Contact page (53). Item closed 6 Dec.
- Subscription (57) rebuilt as a landing page to the UAT layout (theme 0.9.272, commit 09c5ae3). Ten section patterns `patterns/landing-*.php` (P-56 to P-65, category "Landing sections"); 13 block styles in `styles/landing/` (Styles > Blocks, states in each one's Additional CSS); capability tabs on core Tabs, scope list on core Accordion. Request queue, work pipeline, filter pills, request pop-up per card (copy approved by the owner 6 Dec), subscription controls preview (labelled preview only), timeline. No industries grid on Subscription (`global-sections.php`). Breakpoints and reduced motion sit in `assets/css/landing-ui.css` because WordPress drops @media from a variation's CSS; script-built selectors wrapped in :is() so RankWeb pruning keeps them. All 486 blocks valid in the editor. Backups `~/aw-backups/test-subscription-ui-20261206/`.

- Tracker check (test, 6 Dec, admin logged in): before consent only GTM loads, consent default all denied, no Meta, Clarity, Hotjar or Pinterest. After Accept all: analytics_storage granted, `wugweb_consent_update` sent; after a reload Meta (fbevents, `_fbp`), GA4 (`_ga`), Clarity, Hotjar and Pinterest all load. Thank-you page sends no lead on a direct visit (by design: only after a real send). Ad consent (owner, 6 Dec: Accept all grants ads): ad_storage, ad_user_data and ad_personalization now follow the analytics choice, in the head default and on every update (`cookie-consent/view.js`, `global-sections.php`). Checked: no choice and Reject all keep all four denied with no Meta or Pinterest; Accept all grants all four and Meta, GA4, Pinterest, Clarity and Hotjar load. Backup `~/postfix-20261203/theme-pre-adconsent-20261206.tgz`.
- SCF checks (read-only, 6 Dec): all 10 taxonomy screens and the SCF lists (8 field groups, 1 post type, 9 taxonomies, 1 options page) open with 200 and no PHP notices. "Appearance > Design System" is missing because that SCF options page is Inactive; left as it is (SCF write needs your yes).
- Speed (6 Dec): PageSpeed quota still 429; this connection too slow for timings. Facts only: LiteSpeed cache hit and gzip on (home 209 KB to 41 KB); logged in, home 81 requests (41 scripts), Experience 83, Work 73.
- FAQ single source: on a page, the FAQ List block and the FAQPage now read the page's RankWeb, FAQ rows (own, approved); the block's saved items are the fallback (`wugweb_faq_rankweb_pairs()` in `inc/seo-engine.php`, `faq-list/render.php`). Edit questions in RankWeb, FAQ only. 18 pages checked before and after: markup and schema identical. Backup `~/postfix-20261203/theme-pre-faqsource-20261206.tgz`.

- Design tokens, one source (6 Dec): the SCF Design System override used to print hard-coded fallbacks on every page and in the editor, beating Styles (blue #2167e9 against theme.json #2368D7, button corners fixed at 8px). It now prints only values actually saved on that page; the page is Inactive and empty, so theme.json and Appearance > Editor > Styles control colours, font and button corners. Blue on the site is now #2368D7. Backup `~/postfix-20261203/theme-pre-tenantcss-20261206.tgz`.

- Focus keyphrases (wugweb-seo, 6 Dec; Search Console unavailable, OpenRush 402): Impact "impact" → "our work for society" (page wording; Impact is a by-name page, not a search target; score 35 → 72); Reviews "wugweb reviews" → "reviews of wugweb" (by-name intent, already in the title; 24 → 68). InsightWeb synced (owner rows for pages 55 and 56). Old values `~/postfix-20261203/focus-kw-55-56.20261206-pre.txt`.
- Alt text for icons and logos (wugweb-kits, 6 Dec): audit found every image correct already (logo wall "Name logo"; client logo in the case study brief, tool and platform chips alt="" because the name sits beside; sector icons aria-hidden). Only the logo wall earns a field: Client details > "Logo alt text" (`wugweb_wall_logo_alt`), empty keeps "Name logo". Decorative icons get no field, so nothing is read twice. Backup `~/postfix-20261203/theme-pre-logoalt-20261206.tgz`.

- Impact "You can help too" cards (owner approved 6 Dec): headings "Support Animal Writes" and "Support Nawabi Tails"; text "Help the platform's animal welfare advocacy grow." and "Help with its rescue, rehabilitation and animal welfare work." On page 55 and in `patterns/impact-page.php`. Backups `~/postfix-20261203/post-55.20261206-pre-helpcards.html`, `theme-pre-helpcards-20261206.tgz`.

- Noindex lifted on test.wugweb.com (owner, 7 Dec, "Lift on test now"): `wugweb_test_noindex()` in `inc/seo-engine.php`, default off; pages send index, follow; canonical, og URLs and the robots.txt sitemap still point to www.wugweb.com. Utility pages stay noindex (thank-you, contact error, 404, and pages with their own Rank Math noindex). To hide the test host again: `add_filter('wugweb_test_noindex', '__return_true')`. Backup `~/postfix-20261203/theme-pre-index-20261207.tgz`.

## Deferred by the owner

Services tree audit, offline page font (`system-ui`), admin bar font, contact form mail setup beyond Fluent Forms, work-block GSAP animation, social disc positions (code defaults), PWA offline page.

## Rules in force

- Global sections live in `parts/global-sections.html` (industries, blog section) above the footer part (yellow CTA band, footer). Which ones show is decided per page in `wugweb_global_sections_for_page()` (`inc/core/includes/global-sections.php`; the list in Done 7 Dec); a page with its own copy drops the global one. Each section's content follows its Content panel (`section-query.php`).
- One taxonomy structure for every content type (see `docs/content-structure-master.md`).
- One font family: Inter Tight.
- Every FAQ uses `wugweb/faq-list`; FAQ schema comes from the theme into Rank Math's graph.
- `acf-json`: repo and server level since 7 Dec (31 files: 27, the 2 atomic service files, the 2 Also published on groups). Deploys send it, skipping files SCF has edited more recently on the server.
