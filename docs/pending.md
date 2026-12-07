# test.wugweb.com — pending

Owner, 7 Dec late: move at midday on 8 Dec; owner adds the R2 custom domain first; cohort-3 branch merged into main. Details in `docs/cohorts-2026-12-07.md`.

Updated 2026-12-07 (theme deployed to test over SSH file by file on 7 Dec; no version bump).
Re-checked late 7 Dec, and again after the InsightWeb work (caches purged, key pages 200): theme on test matches the repo (0 files differ, nothing to deploy); all 294 tool terms have an icon; Go-live items below still open (two blog 404s, r2.dev, 16 case studies with no media).
Struck out lines (~~like this~~) were done or closed on 7 Dec by the cohort sessions; the result follows each. US spelling fixed in four /work/ titles (456, 457, 459, 464); Fluent Forms entry 3 deleted; Philips post spelling and SEO fields fixed; case study passages narrowed in 474, 478, 480, 482, 488.
Everything open is grouped into three cohorts in `docs/cohorts-2026-12-07.md` (1 pending and enhancements, 2 content, 3 hygiene); one session per cohort, logs in `docs/cohorts/`.
Claude purges the LiteSpeed cache after each deploy (`wp litespeed-purge all`).

## 8 Dec 2026: five issues and dashboard items (done on test, checked)

- Cloudflare: SSL Full (strict); DNSSEC on (DS 2371, alg 13, on all .com servers, validating at 1.1.1.1, 8.8.8.8, 9.9.9.9); DMARC `p=none` with Cloudflare and dmarc-reports@ reports (first report in about 24 hours); visitor IP recorded by Fluent Forms (entry 4 on form 3, "IP test (please ignore)", left for you to delete).
- Blog: all 103 posts that exist on UAT now have the UAT cover as featured image (media library, `<slug>-cover.webp`, alt = title); 9 subtitles from UAT; Design Systems and Accessibility terms on 10 posts. Pixel check against UAT: 103 of 103 match (largest mean difference 0.79 of 255). Six test-only posts have no UAT cover. Media hold (owner, 8 Dec): no attachment is deleted until the owner decides; `mu-plugins/wugweb-media-hold.php` refuses every delete. Old thumbnails and trial attachments 3601 to 3603 stay (all still referenced).
- Case studies: 38 project type terms on 47 case studies (none for Career Health Assessment, PVR Cinemas Loyalty, SellSage). Kia: partner is Adneto in the body but EasyRewardz in the Sanity field; your call.
- Service pages and the Services stack: case studies come from data (ticked Services term, else Notion Services, else disciplines); no hardcoded galleries. Operations shows one: NTUC's ticked terms lack Operations; Spark, Stayweb, HRMS and RAK have no image.
- Schema: one node per @id on every page (Rank Math #schema-NNNN page nodes folded in); Services, Blog and Work are CollectionPage with an ItemList; Work breadcrumb id fixed; posts carry articleSection and tag keywords. Checked on all 130 sitemap pages.
- Field groups: "Case study data" (34 fields) and "Post data" (20 fields) show every synced Notion column in wp-admin; 3,738 stored values read back unchanged.
- Local note: this Mac's ISP DNS still has the old delegation (cdn.wugweb.com not found), so cdn images can look broken here until it expires; other resolvers are fine.

## Open now (consolidated 7 Dec late, all three cohorts; asked once)

Done today and live on test: Notion tool stack cleaned; SEO audit fixes (473 title and description, 162 description, Strategy topic archive title and description); real width and height on every R2 image, added at render from a stored size map (option `wugweb_remote_img_dims`, 112 images; verified on all 151 posts and case studies, 2,057 images, none missing); alt text on 360 case study images; 13 noise rising terms dismissed; refreshes of 201, 170 and 159; Experience H1, Approach section and home proof block. Theme on test matches the repo (718 files). Git: `main` at the latest commit, tree clean.

**Urgent**
- 11 client records are published with internal notes (326, 328, 329, 330, 331, 333, 334, 337, 338, 339, 370); 326 has a credentials-related note. Recommend: set to private after backup. Needs your yes.

**Only the owner can do**
1. R2 custom domain in Cloudflare before the move (midday 8 Dec); Claude then repoints media addresses.
2. Google service account for InsightWeb (about 15 minutes).
3. GTM: OpenAI pixel debug off; Site Kit reconnect on the live domain; `www.test` DNS record.
4. Media for the 16 grey-card case studies; the client name for 449.
5. Facts: AI tools list for post 159; source and date for the five Gratify figures (488); a newer Airtel figure (480), if any; what the subscription excludes (B1).
6. R2 write access, only if the 17 image files with dashes in their names should be renamed.

**Needs your yes (recommendation in the cohort logs)**
7. Blog verdicts: 22 posts, one yes each (`docs/cohorts/cohort-2/04`).
8. B1, B2, B3 (posts 3587, 3588, 3589): your read, then a publish date after go-live.
9. Case studies: Year against Timeline on 481, 482, 484, 486 (recommend Year = last Timeline year); unsourced numbers ("112+ brands", service stat tiles).
10. Cookie policy: add the Amplitude row.
11. Clean-up on test: drop the 7 empty `wp_aw_*` tables; remove Design System options page 2857; restore or commit the 145 deleted `wugweb_site` backups; voice samples S-001 to S-007.
12. Growth page: the sectors, industries and clients to tick (taxonomy write).
13. Blog grid: one column up to 1023px, or two from 768px. (Cohort 1's server-only card-loop rule was overwritten by the repo `site-shell.css` on 7 Dec.)

**Claude, after the move**
14. Site address exactly `https://www.wugweb.com`; post sitemap 104, case study sitemap 42; then noindex test and point InsightWeb at www.
15. R2: unreferenced files and old names.
16. Weekly SEO check and monthly AI citation check, once OpenSEO has credits.

Known gaps: the first theme deploy on 7 Dec ran without a server backup (files recoverable from git). 22 files exist only on the test theme folder (macOS `._` files, `.bak` copies, `admin-columns.php`, `admin-icons.php`); left alone.

## Needs the owner

Decisions
- ~~En and em dashes in visible text (crawl of all 176 published items on test, 7 Dec; your rule: none in visible copy). Fix each with words or a comma, " to " for ranges, backup first; or leave the blog posts until your per-post call from the blog audit:~~ Done 7 Dec (cohort 3): 151 dashes in 38 fields, quote attributions, Source labels and the 4 tab titles fixed on test; none left in published posts and pages. The post and case study lists below are closed with it.
  - ~~Posts (28, count in brackets): 113 (2), 118 (1), 121 (1), 122 (2), 135 (4), 140 (3), 143 (4), 153 (6), 159 (15), 160 (7), 161 (1), 162 (18), 166 (8), 168 (1), 174 (6), 182 (9), 189 (5), 190 (5), 193 (13), 194 (11), 196 (5), 197 (12), 198 (16), 202 (2), 203 (1), 208 (13), 210 (1), 3375 Philips (12; WordPress turns the doc's " - " into "–").~~ Done.
  - ~~Case studies (14): 444 (2), 448 (1), 452 (1), 456 (2), 461 (2), 463 (4), 465 (1), 470 (2), 471 (3), 476 (1), 482 (2), 484 (1), 485 (1), 489 (2).~~ Done.
  - ~~Pages (1): 61 (1).~~ Done.
  - ~~Separately, 4 browser tab titles use "–" as the Rank Math title separator.~~ Done.
- `wugweb_site` (live site repo): `backups/_unsorted-remaining.json` is deleted in the working copy, not committed (found 7 Dec; not by this session). Restore it or commit the deletion?
- ~~Philips post 3375 (published 7 Dec on test, https://test.wugweb.com/blog/phillips-tablet-assisted-selling-app/, imported exactly as the owner's doc): the brand is spelled "Phillips" in the title and text (brand: Philips); 15 of its 17 images are other studios' work (Nectar, KitchenAid, Closca, Cole Haan, Kvitka, Dribbble shots by Ali Zafar Iqbal, a demo by Oleg Frolov) and one is a univassist.com SEO audit, none credited; no cover, SEO title or description; category left at the default.~~ Done on test: spelling, SEO title and description fixed; the 17 images stay as they are (owner: "none"); cleared to stay published.
- ~~Contact-submit change (from `main`, on test since 1 Dec): keep or drop.~~ Kept (7 Dec).
- ~~Contact budget is in dollars only: add INR?~~ Closed: not yet (owner, 7 Dec).
- RideEV social branding (Dribbble shot 21087917, "Social Media Branding for RideEV"): the RideEV case study (487) does not cover it. Add a social branding section to the case study, then link the shot in its Dribbble URL field, or leave it unlinked.
- ~~SCF FAQ field group (blog posts and case studies, no FAQs there by owner's call): remove on a yes. `inc/faq-field.php` on the server is not loaded and not in the repo.~~ Closed 7 Dec: the group is already absent on test.
- Blog index and related-posts grids use the older one-column rule up to 1023px: bound them like the home teaser, or leave.
- SCF Design System options page (Inactive, empty, no longer printed since 6 Dec): remove its field group and options page, or keep it off.
- Career Health Assessment Platform (case study 449): no client is named in its title, text or fields. Name the client and Claude ticks it.

Impact page (55)
- Images: campaign banner, poster, social post; Animal Writes cover (the draft animal testing one); Nawabi Tails; Robin Hood Army.

SEO
- `www.test` DNS record in hPanel (Rank Math WWW canonicalisation).
- From the 3 Dec SEO drafts (site SEO pass and service keyword map; both applied on test and removed 7 Dec), still open:
  - "wugweb": Home or About keeps it.
  - ~~Growth phrases (you ruled out "digital marketing agency"): A, no copy change (marketing automation, martech consulting, ai-powered growth, crm) or B, Notion sub-services (marketing automation, martech, ai marketing, crm implementation; needs the words in the copy).~~ Option A, no copy change (owner, 7 Dec).
  - One owner page per shared phrase across the six services (AI, research, accessibility, performance, optimisation, change; list in the keyword map, section 9.3), and the RankWeb change so pillar pages win shared phrases over blog posts.
  - Spam links: disavow file once the referring-domain list is exported.
  - Keyword data: OpenSEO and OpenRush out of credits (OpenRush 402 again 6 Dec), Ahrefs plan too small, SE Ranking needs sign-in through /mcp. Any one unlocks volumes, Search Console by query and a keyword gap.
  - ~~/work/ case study titles in US spelling (Modernizing, Digitizing, Optimizing, Democratizing).~~ Done 7 Dec.
  - Growth capabilities against the Notion Sub Service table: Notion lists SEO, Performance marketing and campaigns, Content strategy, Social media marketing, none of which the page shows; the page's Growth operations and AI-powered growth are not in Notion. Align one to the other.
  - Data still to fetch for the collective pass: OpenSEO exports (competitors, prompts, local, audit), Semrush reports (Domain Overview, backlinks, AI visibility), Google suggestions and Trends for the shared phrases.
  - Location phrases ("best ui ux agency noida" and similar) sit at position 1 to 2 with no clicks: for a location page later, not the service pages.
- Rank Math analyser 6 Dec (74/100), left as they are: www canonicalisation (the DNS record above), plugin auto-updates off, links ratio on home (8 external links: the 7 social profiles and WhatsApp), 23 requests (20 scripts, each a block's own file), "12 page titles without the focus keyword" (Rank Math reads the WordPress title, e.g. "Strategy"; every rendered SEO title carries its keyphrase except Reviews).

Service pages (not case studies, blog or counters)
- Growth: industries strip shows one sector (Consumer & Retail, Fashion & Lifestyle), and the "Trusted by leading brands" logo strip is missing. Both read the Sectors, Industries and Clients ticked on the page, else Growth's case studies; only one case study maps to Growth (447, EekenLife, Consumer & Retail). Fix: tick them on the Growth page (needs the owner's list and a yes for the taxonomy ticks). Operations shows 11 sectors, Engineering 15.

Media, mapped from UAT and R2 (7 Dec)
- Deployed 7 Dec on the owner's "deploy" (backup first, md5 checked, cache purged): commits 7b96a56 and 96b8c64 (footer CTA laptop and phone images, Approach and bento defaults, service tag clips and UAT copy, case study cards play the thumbnail clip with its poster, case study field group JSON) and aa42b75 (/work/ index cards use the same card data). Live: 6 home tags with clips, 22 published case studies play their clip on home, service pages and /work/ (3367 is a draft).
- ~~Footer CTA laptop and phone art: the files are in `assets/brand/cta/` and in the markup, but hidden (`.cta-backdrop { display: none; }`), exactly as on UAT, where `FooterCTA.astro` hides them because on yellow they read as two dark slabs. The 7 Dec "CTA images on every page" note was wrong: nothing visible changed. Show them only on the owner's word.~~ Closed (owner, 7 Dec): kept hidden, as on UAT.
- 16 published case studies have no cover or clip (rechecked 7 Dec; 451 and 462 now have media): 443, 445, 447, 448, 449, 450, 452, 453, 454, 455, 461, 464, 465, 466, 468, 469. They show as grey cards wherever case study cards list, which puts placeholders on 107 of 134 sitemap pages (every industry and discipline page, the service pages, /work/). Owner to supply media; Claude then fills Cover image URL, Thumbnail video URL and Thumbnail poster URL.
- Tool icons, done 7 Dec: all 294 tool terms have an icon (116 before, 178 added). The 178 were imported into the media library on test as "Tool icon: <name>" (empty alt, the chip shows the name), and the R2 Cloud Storage plugin offloaded them (served as WebP from R2 `wp-content/uploads/2026/12/`); each term's `wugweb_icon_path` points at its file. Sources: Brandfetch official icons for 104 brands; Simple Icons (11) and Iconify logos (11) where Brandfetch had none or gave the parent company's mark (for example Google Ads, Cloud, Fonts, Microsoft Teams, Power BI, VS Code); 3 brand site icons (Microsoft Clarity, Power Automate, Screaming Frog); 49 category terms (AI, CMS, SEO and similar, not brands) take a grey Phosphor glyph. Checked: every chip in the tools section of the six service pages shows its icon (206 chips, none broken), 162 icon addresses all 200. Phone width not checked (the browser would not resize). Backup of the previous paths: `~/wugweb-test-backups/tool-icons-20261207-before-media.json`; source files in `~/tool-icons-20261207/` on the server.
- ~~Services parent page: no Approach section on test or UAT. Owner asked for one; which steps (Strategy's five, or its own)?~~ Done on test (7 Dec): Strategy's five steps with test's British wording; backup taken.
- ~~Approach step copy: test keeps its own per pillar (British, five steps); UAT uses one generic heading and US spelling. Switch only on the owner's word.~~ Closed (owner, 7 Dec): test keeps its own.

Voice samples (2 Dec, `wugweb_site/.claude/skills/wugweb-voice/`, uncommitted; found 7 Dec)
- Seven samples logged in `references/corpus.md`: S-001 to S-006 (the old service page copy, S-005 held back for the blind test) and S-007 (the "Wugweb_Services 2026" document). Rulings R-007 to R-009 recorded; the six service names added as proper nouns in `references/words.md`.
- For each sample: unedited, edited by others, or AI-assisted? Until you say, none can support a voice rule.
- Commit these four files to wugweb_site? That repo is the live Astro site, so nothing is committed there without your yes.

Blog posts (audit 29 Nov, all 103 read in full; nothing changed since; full report `docs/blog-audit-2026-11-29.md`)
- 54 complete, 27 minor fixes (for example 110 title backslashes, 123 literal `$0`, 192 missing agency name), 22 major: 15 to rewrite or remove (124, 200, 185, 168, 160, 162, 143, 159, 186, 164, 135, 166, 191, 182, 196; 166 is a reputational risk), 7 off-topic or stale to keep or cut (188, 189, 190, 194, 193, 197, 208). Topic overlaps: 198, 202 and 203 share template text.
- Your call: keep, merge, rewrite or delete for each; Claude can propose one per post on request. Metadata scores in the report table (source `GitHub/blog_audit.csv`).

Audit reports (findings only, recovered 7 Dec from the session replies)
- Case studies, 29 Nov, rechecked 7 Dec (report removed 7 Dec; in git). Open: Year against Timeline: 481 (2021, ends 2022), 482 (2023, ends 2024) and 484 (2019, ends 2021) use the start year, 486 says 2022 after a timeline ending September 2021 (owner to set one rule). Done 7 Dec: 479 typo, 476 Cartier sentence, 464 fields cleared, 56 Framer links to R2, 35 missing R2 files added to bodies, 3 broken links repointed, 470 Timeline June 2024, 4 broken cover videos fixed, 485 Year 2021 with Timeline May 2020 to January 2021, dashes in six Timeline values replaced with "to" (backup `cs-timeline-dash-20261207.json`), 85 media items from other case studies' folders on 17 case studies (470 to 490) replaced with grey frames (81 show; 4 were logos or covers the body never shows; backups `~/postfix-20261203/cs-crossfolder-20261207/`). Notion CS-041 Sensei and CS-011 "learer": owner said leave them, 7 Dec.
- ~~Case studies, also open from that report (owner, 7 Dec): image alt text is generic, fix it (renderer reads "Section label | description" from each body image since 7 Dec; descriptions not written yet, 316 images); 474 and 488 read like Adneto product marketing, fix it (not started). Dates are still import dates (2023-01-01, 2023-06-15, 2024-06-15): owner said "yes", meaning unclear. Tone and templated text (478 and 479, 480 and 482) not rechecked.~~ Alt text done on test: 360 descriptions written and applied (Cohort 3, backups). Other parts of this line (474 and 488 Adneto marketing wording) narrowed on test; 473 body and 468, 466, 464 bodies still open.
- Case studies with no body on test (none is on production): 473 Adneto Merchant Platform waits on your context (linked from 490, 474, 472, 471, 488, 450 and client 335); 468 Spark Logistics, 466 PharmaDropper and 464 Eastman Auto and Power have no ruling. 460, 450 and 475 stay (Behance).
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
- ~~Table 10 has 25 rows named "DELETE: …" and the stale Tool_tech stack database (Wugweb HQ / Services) to delete; Adobe and GTag stubs need a decision.~~ Done 7 Dec (owner: "do it"): the 25 rows, the Tool_tech stack database (172 rows, all present in Table 10; its TECH-156 Redis is TECH-025 there) and the Adobe and GTag stubs (no ID, slug or description; covered by TECH-004, 005, 138 and TECH-041, 042) are in Notion Trash, restorable. Table 10 now has 243 rows, each with a Technology ID. Left, optional: link Capability Area to Table 20 Service Sub-Group.
- SEO audit, 7 Dec: `docs/seo-audit-2026-12-07.md` (271 addresses; fix list by cohort; move-day check: post sitemap 104, case study sitemap 42).

## InsightWeb check (7 Dec)

Full write-up: `docs/insightweb-research-2026-12-07.md` (recommendations in order, rising and SERP data); also in Notion "Wugweb Digital Marketing", sections 14 and 15. Site Kit now reads `sc-domain:wugweb.com` (owner, 7 Dec; backup `~/aw-backups/insightweb-2026-12-07-sc-settings.json`; that property has data from 2 Dec only), but Site Kit filters Search Console and GA4 to test.wugweb.com, so InsightWeb sees only test traffic and GA4 reads 0. GA4 read in the browser instead (28 days: 413 sessions, 0 key events; India 59.55% engaged, Singapore and US mostly bots).

Measurement (step 1, before anything else can be judged)
- Owner creates a Google service account for InsightWeb (about 15 minutes: Google Cloud, add its email to Search Console and GA4, paste the key in InsightWeb Settings). Reads live and test together.
- On a yes: mark `generate_lead` (contact form submit) as a GA4 key event, and add an internal traffic filter (Delhi includes the team's own visits).

Decided 7 Dec
- ~~Agency searches stay on home (31 keywords, 82 impressions, position 12.2; "ui ux design agency" 880 a month, Semrush, position 3, OpenSEO 29 Nov). No hiring page, no careers page; Experience keeps its title. Proposed, not done: Experience H1 "Experience" to name UI/UX design services, and a proof block on home (case study links, client logos). Both through wugweb-work, on a yes.~~ Done 7 Dec: Experience H1 is now "UI/UX design services" on test; 85 agency terms owned by home and 6 by Experience in InsightWeb. The home proof block is drafted (cohort 1 log), not applied.
- Split of effort: about 50% technical SEO and measurement, 40% updating existing content, 10% new buyer posts. Do not chase "digital marketing agency" (40,500 a month).

Content steps (through wugweb-work, on a yes)
- ~~Home title and description to name Noida, Delhi or India (location searches 22% of impressions at position 2.2, 1 click).~~ Done 7 Dec on test: "UI/UX design agency for Noida, Delhi and India | Wugweb".
- ~~Title and description rewrites for page one posts with no clicks (accessibility, emotional design, b2b user research, nomad vs supabase).~~ Emotional design (154) done on test; b2b research waits on the post 201 refresh; nomad and accessibility closed (no matching post or query).
- ~~Refresh UX metrics and user research posts with links from Experience; design systems post refreshed for 2026, one address.~~ Applied on test 7 Dec (posts 201, 170, 159: titles and descriptions, body refreshes; backup `~/wugweb-test-backups/cohort2-20261207/`). Left: the AI tools list for post 159.
- ~~Video commerce post: keep, no investment.~~ Kept.

Buyer posts (`docs/briefs/buyer-posts-2026-12-07.md`; B1 cost, B2 choosing a UX agency, B3 redesign or rebuild)
- ~~Owner: author for each (pronoun follows the byline: "I" for a person, "we" for Wugweb).~~ Wugweb Design, "we".
- ~~Owner, B1: can the post state ₹95,000 a month, and what does the subscription exclude?~~ Yes, ₹95,000; exclusions taken from the Subscription page. Drafts on test, unpublished: B1 3587, B2 3588, B3 3589.
- ~~Owner: goal and date for each. Then wugweb-seo keyword notes and link targets, then drafts.~~ Drafts written (B1 3587, B2 3588, B3 3589); keyword notes ready. Left: your read and a publish date after go-live.

Cleanup (on a yes)
- ~~Dismiss noise rising terms and mark the 101 agency terms as home owned, not new guides.~~ Agency terms done (85 home, 6 Experience); intent and page type filled on all 499 keywords. The 13 noise rising terms are dismissed (7 Dec, Cohort 3; flag only, nothing deleted, backup taken).
- ~~Drop Animal Writes tables (222 keywords) and links (2,800 rows) on test.~~ Done 7 Dec (owner yes, backups): seven `wp_aw_si_*` tables and 2,800 link rows gone; links table 452 rows. Seven other empty `wp_aw_*` tables remain.
- After the move: noindex or lock test; point InsightWeb at the live site.

## Claude can do next (say go)

- InsightWeb analysis, 7 Dec (stored data on test; Search Console to 5 Dec 2026, 28 days: 1,286 impressions, 6 clicks):
  - Location searches are 36% of impressions (464; "ui ux web development agency in noida / delhi / ghaziabad", "best ui ux agency noida"), rank 1 to 2, 0 clicks, no page mapped: the parked location page.
  - ~~Hiring searches ("best ui ux agency", "ux redesign agency", "ui ux design company india"): settled 7 Dec, home keeps them (see InsightWeb check).~~ 
  - Blog near page one: video commerce post 380 impressions at 29, 0 clicks; measuring UX success 153 at 23 ("ux metrics" at 15); user research post at 16. Titles and descriptions (to wugweb-work): accessibility post's "design for disabilities" queries at about 4 and emotional design post at 7, both 0 clicks.
  - Keyword data: ~~intent and page type blank on all 499~~ (filled 7 Dec), 496 at P3, 245 marked exclude, 249 with no page; conflicts on product designer, design systems and product strategy; gap on digital marketing agency; 129 rising terms unreviewed, top ones noise (nvidia share price, strollers).
  - AI answers: Wugweb cited in 0 of 15 prompts (checked 19 Nov).
  - PageSpeed lab, 6 Dec: home mobile 78, LCP 2.5 s, TBT 623 ms; home desktop CLS 0.15 (limit 0.1); /work/ mobile LCP 2.57 s.

- ~~Dashes in visible text (validation 7 Dec): em dash on /terms-of-use/ ("carefully — it may"); en dash in the browser tab title of 481 Career Health Assessment, PVR Cinemas Loyalty, Adneto Merchant Platform and the Philips post ("… – Wugweb", the stored SEO title); search results title ("Search Results for “design” – Wugweb", the theme's title separator); body text of the Philips post (2) and the top 10 design systems post (3, from the source posts). Replace with commas or "to"; titles need the Rank Math separator or the stored titles changed.~~ Done 7 Dec (cohort 3).

- Fluent Forms test enquiry and one newsletter sign-up (form 3 notifies hello@wugweb.com; confirm the entry keeps the visitor's real IP, and that `wugweb_lead` reaches GA4 as generate_lead). Needs your yes: both submit forms.
- Share image alt text is the page name ("Home", "About", "Wugweb"): write real alt text after looking at each og image.
- Service pages: use the agreed discipline to sub service map as keywords (read the service page build first; shown to you before deploying).
- Mobile speed check, once the PageSpeed quota is back (still 429 on 6 Dec; Rank Math 6 Dec: good on all key metrics).
- ~~Blog section and portfolio (case study grid): the sidebar still shows the old "Count" field above the Content panel; hide it so only "Number of items" shows.~~ Closed: not found in the editor or the code; the only control is "limit" on Blog Index.

## Other session (case study reading)

- Case study Services, Atomic services and Discipline ticks need each case study read; the owner left them to the other session (7 Dec). Checked 7 Dec, published case studies: Services 5 of 47 (443, 445, 463, 467, 489, ticked this session), Atomic services 5, Project type 0, Tool 5, Country 26, Discipline 45. Sections follow the page's Services by default, so they show everything until Services are ticked.

## Parked by the owner (content and numbers)

- Case studies: 32 project types, tool source on most (`taxonomy-move-list-4_case_studies.csv`, `taxonomy-move-list-2_platform.csv`).
- Posts: missing taxonomy assignments (`taxonomy-move-list-3_posts.csv`).
- Service hero stats with no source: Strategy 70%; Brand 306% and 71%; Experience $1→$100; Engineering 50ms; Growth 451% and 8%; Operations "0 unplanned downtime".
- About and /services counts disagree: "112+ brands", "45+ industries", "Forty-four industries", "6+ years" (7 Dec: 47 published case studies on test, up from 44 on 3 Dec and 45 on 2 Dec; 12 sector groups on Industries).
- Cookie policy: lists only Google Tag Manager, Google Analytics and Razorpay; update after all integrations are in (owner, 6 Dec).
- Skipped 3 Dec: Growth thin industries strip and work grid; unrelated related posts on Operations and Engineering; blog section B merges and 410s.

## Done 7 Dec late: DNS on Cloudflare, media on cdn.wugweb.com

- wugweb.com nameservers moved to Cloudflare (owner). Records checked against the old Hostinger zone: root and www (Framer, DNS only), test (Hostinger, proxied), uat (added: CNAME wugweb.pages.dev, proxied; it was missing after the import), cdn (R2 custom domain on wugweb-assets), 5 Google MX, SPF, DKIM (2048-bit, unchanged), DMARC p=none, MS and Google verification TXT, MTA-STS and TLS-RPT TXT. Email unchanged.
- R2 CORS policy (GET, HEAD; wugweb.com, www, test, uat) and a cache rule "Cache R2 media on cdn.wugweb.com" (edge 7 days).
- Found: the R2 plugin signed every media address for 1 hour (`signed_urls` on), so cached pages showed broken images: 456 of 754 media files returned 403 on test before the fix, including the logo and blog thumbnails.
- Fixed: R2 plugin `custom_domain` https://cdn.wugweb.com, `signed_urls` off (backup `~/wugweb-test-backups/r2cs_settings-20261207-before-cdn.json`). Must-use plugin `wugweb-cdn-host.php` rewrites the r2.dev host to cdn.wugweb.com in page, feed and REST output (theme files and stored content keep r2.dev; remove the file to go back). Must-use plugin `wugweb-cloudflare-ip.php` sets the visitor IP from CF-Connecting-IP only for Cloudflare addresses. Sources in `dropins/mu-plugins/`.
- Checked: all 750 R2 files load from cdn before the switch; after it, 130 of 130 sitemap pages 200, 753 media files all 200 (749 on cdn), no r2.dev or signed address left. Only change: 108 pages now share the Rank Math default og.jpg instead of the 512px W icon (icon still the favicon); one post gained its thumbnail.
- Owner to do: SSL/TLS mode Full (Strict) (origin certificate valid to 23 Feb 2027; Claude's click was blocked); DNSSEC (enable in Cloudflare, then add the DS record in hPanel); DMARC Management on, then p=quarantine after clean reports; MTA-STS record has no policy page (same before the move).
- Not confirmed: real visitor IP on a form entry (needs one test enquiry).

## Go-live

- Date (owner, 7 Dec late): production move at midday on 8 Dec 2026. The owner adds the R2 custom domain first.
- ~~Two ranked blog addresses return 404 on test (new slugs; still 404 late 7 Dec): `/blog/future-proofing-your-designs-the-top-10-design-systems-for-ux-ui-designers-in-2023/` (70 impressions, the only blog click in 28 days) and `/blog/when-ux-meets-cx-creating-seamless-experiences-for-users-and-customers/` (8). The wugweb.com rule is no redirects for old addresses; owner to say whether these two are an exception. The other ranked addresses exist on test.~~ Decided (owner, 7 Dec): let both 404, no redirect.
- InsightWeb before the move: Bing fails "NotAuthorized" (since about 1 Dec); GA4 returns 0 rows (cause found 7 Dec: Site Kit's test.wugweb.com address filter; fix is the service account); Search Console 17 to 25 Nov restored from Rank Math's data (332 rows), 2 to 6 Dec from the domain property; its site address is test.wugweb.com and needs repointing after the move.
- ~~Animal Writes leftovers on test, not for production: seven `wp_aw_si_*` tables (222 keywords) and 2,800 of the 3,252 InsightWeb backlink rows from animalwrites.in. Nothing changed; owner to say drop or keep.~~ Done 7 Dec, see InsightWeb check.
- Before the move: R2 media serves from r2.dev, which Cloudflare rate-limits; put a custom domain on the bucket. 16 case studies still show grey cards (443, 445, 447, 448, 449, 450, 452, 453, 454, 455, 461, 464, 465, 466, 468, 469; media from the owner; re-checked late 7 Dec). Dashes list under "Claude can do next".
- Canonical stays www.wugweb.com (already); test.wugweb.com noindex was lifted 7 Dec (see Done).
- OpenAI pixel debug true to false in GTM.
- Site Kit reconnect on the live domain.
- RankWeb "Let trackers wait" stays off unless the fbq fix ships.

## Done 7 Dec (for reference)
- Validation of the last 10 hours (about 110 commits, 19:18 6 Dec to 05:12 7 Dec, both sessions), 7 Dec: theme on test matches the repo (0 files differ); 279 changed PHP files pass `php -l`, 67 JSON files parse; no recent PHP warnings or fatals; WordPress core checksums match (plugins: one added Freemius image in Scrollsequence). All 134 sitemap pages return 200 with one h1, one main, no skip link, no PHP notice, valid JSON-LD; all 449 media files they load return 200. Redirects `/our-work/`, `/blog/industry/<slug>/` and `/blog/discipline/<slug>/` work; noindex only on search, thank-you and contact-error. Brand page in the browser: Approach background brand-hero.jpg, 15 videos, tool icons on every chip, no sideways scroll. /work/: 47 cards, 22 clips with posters, 16 placeholders. Data: 23 case studies with a clip, all valid R2 addresses; 0 orphan SCF fields; adImage and mediaImage set on the six service pages and mediaImage on /services. Cron: a few overdue WordPress jobs, run on page visits (WP-Cron on), not a fault.
- Validation of the last 10 hours (7 Dec, about 05:15): 108 commits in `test`, all pushed; all 715 theme files on test match the repo (theme 0.9.272). All 176 published items (104 posts, 47 case studies, 25 pages) return 200, no PHP messages, no Framer links, one h1 each; all 1,144 media files load. Checked true on test: skip link gone, index on, canonical and sitemap to www.wugweb.com, twitter:image:alt, GTM with all four consent types denied by default, home global sections, /blog/industry/ 301 to /industry/, zz-error-preview 404, 404 page, Subscription 200, FAQPage on /faq/, announcement bar placed nowhere, post 182 Also published on, post 118 date 20 Feb 2021, Wugweb PHP error page, tobacco term gone, body-v2 drafts gone. Noindex by design: 460, 464, 466, 468, 475 (no body), Contact Error (63), Thank you (692), Offline (693). Fluent Forms entry 3 (TEST) still there, to delete after your check.
- 463 (MusicLinkd) and 467 (TheBizGift) now indexed (owner, 7 Dec): Rank Math robots noindex to index; pages send index, follow. Backup `~/aw-backups/cs-drafts-2026-12-07/robots-463-467-before.json`.
- Checked 7 Dec (end of day): all 715 theme files on test match the repo. Home and /work/ case study cards play their thumbnail clips. Pages 443, 445, 463, 467, 489 and 3375 return 200 with every media file 200 and no PHP errors. The nine new templates are committed (fdf88c6, 5941777).
- Case study image alt: renderer reads "Section label | description" (commit 78c5a7f, deployed, backup `~/aw-backups/cs-alt-2026-12-07/before.tgz`). No descriptions written yet, so pages still print the generic alt. Update: 360 descriptions written and applied on 7 Dec (Cohort 3, with backups).
- Philips post 3375: built from the owner's Google Doc (same as `GitHub/phillips-media/phillips.docx`) on the Research template, 17 images in R2 `blog/phillips-tablet-assisted-selling-app/` with alt text, published on the owner's word. The doc's 18th image (Wugweb logo, not in the body) left out. Temporary copies on the server (`~/tmp-phillips/`) deleted on the owner's yes.
- Docs removed 7 Dec (open items moved here, files in git): `case-studies-prod-vs-test-2026-12-07.md`, `blog-prod-vs-test-2026-12-07.md`, `case-study-audit-2026-11-29.md`. `blog-audit-2026-11-29.md` kept (49 posts still need your call).
- Owner rulings 7 Dec: blog post 118 keeps the test date (20 Feb 2021). The Credits Engagement field is filled on the client, not on the case study.
- Case study bodies: TheBizGift (467), MusicLinkd (463), iKan (445) and RAK SME (443) rebuilt on test from the owner's answers; NTUC duplicate 3367 (draft, noindex) built beside 489; taxonomy terms ticked on all six. The four body-v2 drafts deleted. Owner, 7 Dec: keep both; 3367 stays a draft with noindex beside 489.

- Industries and blog sections moved out of the footer part into `parts/global-sections.html`, placed before the footer part in every template; the footer part keeps the yellow CTA band and the footer (owner: anything below the yellow CTA is footer; CTA and footer stay together for mobile). Commit 20b3869.
- Which global section shows where stays per page (owner, 7 Dec: stick to the list): Home and most pages show industries, blog section and CTA; /work/, case studies, industry and discipline archives, contact, subscription and 404 show the blog section and CTA; the blog index, articles (they have "More insights"), categories, tags, authors, search and sitemap show the CTA only; legal pages and /industries/ show none. Home gained its blog section (b1395f5); an "every page" change (37c0e4d) was reverted.
- Content panel on the blog section, case study grid, industries and client logos (`inc/core/includes/section-query.php`, `assets/js/wugweb-query-panel.js`): per block, All (no filter), Picked terms or This page's terms, filtered by any taxonomy, with count and order for post sections. Industries and logos take sectors or clients directly, or from the case studies with the chosen terms. Nothing found: the section shows all (or the service page's own rule). Default: This page's terms (blog and portfolio by Services, industries by Sector, logos by Client). Commits fa8aea1, dc61172.
- Also published on strip (`wugweb/published-at`, B-58): logo-only tiles inside the container after the article or case study body; no link, no strip. SCF groups `group_wugweb_published_post` (Medium) and `group_wugweb_published_case` (Behance, Dribbble, Medium); marks from Simple Icons (CC0) in `assets/icons/publish/`. Links filled from the live profiles (medium.com/@vedanshu, behance.net/Wugweb and /vedanshu, dribbble.com/wugweb): 13 posts on Medium; 9 case studies on Behance (TOT Bridal, Metcred, Kia, Bankco, Axis Bank, Adneto website, Gratify, BodyShop, PVR); 4 on Dribbble (IndusNinja, Airtel Xsafe, Airtel Xstream Play, ad:tech and iMedia with the ad:tech 2022 Event Guide shot). Not linked: Lenskart Gold (no post on test), the iMedia Retail Event Guide shot (one link per case study), UI Explorations 2024 and an Instagram post (no case study), older Behance projects with no case study. Commits fe885e5, 15588cc.
- Platform terms ticked from those links (Medium 255, Behance 173, Dribbble 175) on the same 26 posts and case studies, added to existing terms. Backup `~/wugweb-test-backups/platform-terms-before-20261207.json`.
- Clients: already mapped on 46 of 47 case studies, grouped under parent companies (for example Airtel above Airtel Xstream Play and Airtel XSafe). 449 has no named client (Needs the owner).
- `wp-content/uploads/zz-error-preview.html` deleted from test over SSH (owner, 7 Dec); copy in `~/wugweb-test-backups/zz-error-preview.20261207.html`.
- Contact form on one source each (owner, 7 Dec): labels, placeholders, required fields and budget and timeline options come from Fluent Forms form 3 (`wugweb_ff_fields()` in `inc/core/includes/contact-submit.php`; edit them in Fluent Forms); the six pillars are the top-level Services terms, with their one-line text in the block's `pillarText` (falls back to the term description); section titles, opt-in, button, offices and collaboration steps are Contact Form block settings. The Organization schema address reads the first office (`wugweb_seo_org_address()` in `inc/seo-engine.php`). The form has a heading for screen readers ("Send an enquiry"). FF form 3 wording updated to match the page (backup `~/wugweb-test-backups/ff3-form_fields-20261207-before.json`, rebuilt from the known changes, 2 bytes off the original by JSON encoding).
- Contact duplicates removed: the "What happens after I send the form?" and "Where are your offices?" FAQs came out of RankWeb's FAQ rows and the block fallback on page 53, leaving 3 questions; offices and steps stay in the sidebar only. Backups `~/wugweb-test-backups/page53-rankweb_faq-20261207.json`, `page53-content-20261207.html`, theme files in `theme-contact-20261207/`.
- Contact form tested end to end on test (7 Dec): one enquiry marked TEST (Fluent Forms entry 3, test-enquiry@example.com) stored every field and went to /thank-you/; Fluent Forms logged the notification to hello@wugweb.com as initiated. Test has no mail log, so delivery is confirmed only by that inbox. Entry 3 deleted 7 Dec (owner yes).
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
