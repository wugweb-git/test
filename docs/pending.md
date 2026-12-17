# test.wugweb.com: pending

Updated 18 Dec 2026. Open items only; done items are removed (see git history, the governance DB-writes table and the Notion build record).

## Open: owner (decisions and things only the owner can do)

Sites and accounts
- GA4 internal traffic (18 Dec, owner is the team): rule "Owner" added in the Google tag (owner's current IPv4 and IPv6 /64, not recorded here as the repo is public). The Internal Traffic data filter is still Testing; Google warns activating it cannot be undone. Owner to say activate. A changing home IP needs the rule updated.
- DMARC: p=quarantine waits for clean reports (Cloudflare, 11 to 17 Dec: 2 pass, 8 fail; most from an unknown sender, 1 from Tech Futures Interactive). MTA-STS record has no policy page.
- R2 dashed file names: 73 dashed originals and the 24 old clip and poster names from 17 Dec stay in R2 because wugweb.com still uses them; they can go once production uses the new names (owner's go). Lists: `r2-dash-renames-test-20261218.tsv`, `r2-unused-dashed-originals-test-20261218.txt`.
- R2 old file names from the 7 Dec unsorted renames: no list of those renames is on record, so they are not identified; nothing removed.
- R2 unreferenced files: the owner views the remaining unsorted, personal, audit and old blog files on the R2 `_audit/` pages (`docs/r2-unreferenced-2026-12-07.txt`).

Case studies
- Media for the 16 case studies with none (drafted 8 Dec: 443, 445, 447, 448, 449, 450, 452, 453, 454, 455, 461, 464, 465, 466, 468, 469); Claude then fills Cover image URL, Thumbnail video URL and Thumbnail poster URL. To bring one back: `wp post update <ID> --post_status=publish` (old status in `~/wugweb-test-backups/cs-unpublish-20261208.txt`).
- Context for 473 (Adneto Merchant Platform; linked from 490, 474, 472, 471, 488, 450 and client 335); rulings on 464, 466, 468 (no body).
- Career Health Assessment Platform (449): name the client and Claude ticks it.
- The 19 `-presync` draft copies (3724 to 3742) on both sites: keep or remove. Undo data in `~/wugweb-test-backups/framer-apply-20261208-before.json`.
- The 172 unused files imported from prod (attachments from 3743 up, meta `_wugweb_framer_src`) stay until the owner decides (media hold).
- Year against Timeline: 481 (2021, ends 2022), 482 (2023, ends 2024) and 484 (2019, ends 2021) use the start year; 486 says 2022 after a timeline ending September 2021. Owner to set one rule (recommend Year = last Timeline year).
- Facts: source and date for the five Gratify figures (488); a newer Airtel figure (480), if any.
- RideEV social branding (Dribbble shot 21087917): add a social branding section to 487 and link the shot, or leave it unlinked.
- 11 client records published with internal notes (326, 328, 329, 330, 331, 333, 334, 337, 338, 339, 370); 326 has a credentials-related note. Recommend: set to private after backup. Needs your yes (status not confirmed).

Pages and copy
- Services hub Approach section: steps from the owner, if wanted.
- Page titles outside the 50 to 60 rule (test, 18 Dec): privacy policy 23, services 49, strategy 47, brand 45, growth 49, FAQ 46, industries 28, impact 29, reviews 45, subscription 47, sitemap 16, cookie policy 22, terms 21, refund 39, contact error 44, thank you 34, offline 24; offline has no description. `/our-work/` and `/offline/` titles are typed in theme code (`inc/seo-head.php`, `pwa-endpoints.php`). Owner to decide on any fix. Posts and case studies not checked.
- Term data Notion does not have (left empty): client Website and Date, most icons, platform details on the 23 unlinked platforms, every SEO title, description and focus keyword; project types have no data at all. Notion client logos use the old r2.dev address.
- Term links left for the owner: the 49 tool and 20 platform `cat-*` group terms match rows in Notion's Categories database, not Tools or Platforms, so they are not linked. Near-miss names not linked: Airtel Xstream Play (Notion: Airtel Xstream), Hyatt Restaurants (Hyatt), LinkedIn Sales Navigator (LinkedIn), Stayweb PMS (Stayweb), Wugweb Kits (Kits by Wugweb), tag Data Visualisation (Data Visualization), atomic service Performance Optimisation (Performance Optimization). Japan, Taiwan and Switzerland and one industry are in Notion with no term on test, so Nipro, Koung Sheen and Philip Morris have no country and Philip Morris no industry. Sector persona is "TBD" in Notion.
- Client twins Gratifi (705) and NTUC (736): now used by nothing (their data is on Gratify 786 and NTUC U Care Fund 792). Merge or keep: owner.
- 14 tools have no category: Appsheet, Bitbucket, C#, Cloudwatch, DigitalOcean, ES6, Heroku, Jitter, Keep, Redux, Serverless, SQL, UIPath, Wix (owner to place).
- Client fields (proposal, 18 Dec, no answer yet): delete the empty Logo alt text field (alt lives in the Media Library); hide Date, Notes and Order on the logo wall by default; merge "Logo for the home logo wall" and "Logo" into one Media Library image.
- Brand FAQ, not on the page (from the old saved copy, backup `faq-list-copies-test-20261218.json`, page 21): topics RankWeb's 8 do not cover, to add later as RankWeb rows if wanted: price; who we partner with; brand consistency; unique branding needs; motion and sound. No answers written.
- impact-page and subscription-page blocks are used only by the drafts `impact-old` and `subscription-old` and one pattern; the published Impact and Subscription pages do not use them: convert or retire.
- Impact page (55) images: campaign banner, poster, social post; Animal Writes cover (the draft animal testing one); Nawabi Tails; Robin Hood Army.
- Brand page: wugweb.com's last FAQ answer is cut off ("We spearhead brand activation,"); ours reads "We spearhead brand activation." until the owner gives the full line.
- About reviews band: give real ratings if you want numbers there.
- About partnership picture (media 3922) shows two people meeting, not the team: swap it for a real team photo if there is one.
- Industries page final panel (`.final-inner`) stays yellow: is it a footer CTA panel?
- Blog index and related-posts grids use the older one-column rule up to 1023px: bound them like the home teaser (two from 768px), or leave.

SEO
- "wugweb": Home or About keeps it.
- One owner page per shared phrase across the six services (AI, research, accessibility, performance, optimisation, change; keyword map section 9.3), and the RankWeb change so pillar pages win shared phrases over blog posts.
- Growth capabilities against the Notion Sub Service table: Notion lists SEO, Performance marketing and campaigns, Content strategy, Social media marketing, none of which the page shows; the page's Growth operations and AI-powered growth are not in Notion. Align one to the other.
- Spam links: disavow file once the referring-domain list is exported.
- Keyword data: OpenSEO and OpenRush out of credits, Ahrefs plan too small, SE Ranking needs sign-in through /mcp. Any one unlocks volumes, Search Console by query and a keyword gap.
- og:type `article` for case studies (`seo-engine.php` line 102): apply or leave (proposal, 18 Dec).
- Title suffix: governance says " | Wugweb" is added only when it fits in 60; in fact Rank Math always adds it when an item has no SEO title of its own, and stored SEO titles render as stored. Correct the rule or the behaviour.
- Test sitemaps (owner said yes 18 Dec; cache cleared on test, backup `rankmath-sitemap-cache-test-20261218.tgz`): the rebuild gave the same 5 posts and no case study sitemap, so the cache was not the cause. Cause: Rank Math skips items whose stored canonical differs from their address; on test 101 posts and all 19 case studies carry production canonicals copied with the content. Not changed; owner to decide whether test should be fixed (`docs/martech/inbox/2026-12-18-sitemap-check.md`).
- Notion one-pass update (martech chat). The 11 Dec martech files stay in the repo until it is done; they carry outdated claims (listed in the corrections check).

Clean-up and repos
- Clean-up on test: drop the 7 empty `wp_aw_*` tables; remove the SCF Design System field group and options page 2857 (Inactive, empty), or keep it off (status not confirmed).
- `wugweb_site`: restore or commit the 145 deleted backups, including `backups/_unsorted-remaining.json` (status not confirmed).
- Voice samples S-001 to S-007 (`wugweb_site/.claude/skills/wugweb-voice/`, uncommitted): for each, unedited, edited by others, or AI-assisted? And commit the four files to wugweb_site? (status not confirmed)
- 22 files exist only on the test theme folder (macOS `._` files, `.bak` copies, `admin-columns.php`, `admin-icons.php`); the stray `parts/._header.html` shows in the editor as a template part. Delete after a backup on the owner's yes (status not confirmed).
- Public repo: the hosting account user name is in backup paths on 10 lines in 8 files (`docs/cohorts/` logs and their `docs/martech/inbox/` copies), and two Meta account IDs are in `docs/martech/recommendations-2026-12-11.md` (lines 40, 46). Also in git history. Remove or keep: owner.
- Theme auto-deploy is off: the deploy workflow skips itself because the repository secrets (SSH key, host, port, user, theme path) are not set, so a push does not reach test; AGENTS.md says it does. Theme files reach test only when copied by hand. Add the secrets or correct AGENTS.md: owner.
- Platform icons: 5 in R2 `assets/platforms/` with no icon field on the 112 platform terms (SCF term field, needs a yes) (status not confirmed).
- `page-schema.php` registers page fields but the theme does not load it (dead code); remove or keep.

## Open: work (Claude can do on the owner's go)

- Service pages: body links to /services/ and sibling services.
- Service pages: use the agreed discipline to sub service map as keywords (read the service page build first; shown to the owner before deploying) (status not confirmed).
- Alt text: 9 published case studies still have generic image alt ("case study image", "Image N"); the rest are written.
- Post and blog share image alt is still the post title.
- Rank Math: focus keyword against title on 10 pages, minify CSS and JS, `www.test` DNS record, links ratio.
- Taxonomy: tool source field (client terms and post tags done: every published case study has a client, every post has tags).
- Case study Services, Atomic services and Discipline ticks from reading each case study (left to the other session, 7 Dec) (status not confirmed).
- Case study Template 2: More from the project holds the tags, plus testimonial and Also published on where needed; reassign the published case studies to Template 2 and hide the rest (on the owner's word) (status not confirmed).
- Block map (`wugweb-kits/docs/block-map.md`, written by a subagent): not yet checked by Claude; 63 blocks, 26 keep, 8 merge, 19 to patterns, 10 retire (proposal).
- Block folders not regrouped: regroup when the other session is idle (status not confirmed).
- Blog 3, 4 and 5 templates (`single-research`, `single-blog-4`, `single-blog-5`) render like Blog 1 until the article block gets layouts (status not confirmed).
- Spacing: 139 other uses of section spacing in 23 block stylesheets each need a value decision (status not confirmed).
- svw/svh: owner prefers them for viewport sizes (11 Dec); converting the 29 `vw` and 8 `vh` size values is not done yet.
- Drift: 12 CSS files on test differed from git on 8 Dec (blog-card-blocks, card-states, content-blocks, site-shell, wugweb-blocks, article-post, blog-index, cta-band, faq-list, framework-loop, legal-hub, service-mid-cta). Reconcile (status not confirmed).
- Contact form (PWA): answers are not saved if the app is closed mid-form (no draft storage).
- `wugweb_lead` reaching GA4 as generate_lead is not confirmed (status not confirmed).
- LiteSpeed loads 21 separate script files and about 144 KB of inline CSS per page: combining them could speed pages but needs a careful check.
- Repo copy on test is blocked by the root .htaccess rule; better long term: deploy the repo outside public_html.
- RankWeb CSS pruner: comments inside media blocks or before a rule drop rules; root fix belongs in RankWeb (`rankweb/PENDING.md` item 2).
- Data still to fetch for the collective SEO pass: OpenSEO exports (competitors, prompts, local, audit), Semrush reports (Domain Overview, backlinks, AI visibility), Google suggestions and Trends for the shared phrases.
- InsightWeb keyword data: conflicts on product designer, design systems and product strategy; 129 rising terms unreviewed (status not confirmed).
- Weekly SEO check and monthly AI citation check, once OpenSEO has credits (Wugweb cited in 0 of 15 prompts, 19 Nov).
- Mobile speed check, once the PageSpeed quota is back.
- The 4 service pages (Services, Strategy, Brand, Growth) lost their stored Rank Math score in the 18 Dec sync; check they are scored again after RankWeb's daily run.
- Notion, optional: link Capability Area to Table 20 Service Sub-Group.

## Waiting to copy to wugweb.com (owner's go)

- SEO titles (18 Dec): 22 pages at v2 on test (Rank Math titles on 15 pages, the /work title in `seo-head.php`, 4 service titles in `service-data.json`). Production still has the old titles (home says "for Noida").
- Blog work done on test: rewrites, small fixes, excerpts, 211 merged into 209, 124 restructured, 159 back to its 2023 address, 186 retitled, 191 figures back, tags and disciplines, dash fixes in posts 3375, 197, 122, 153, 127, 113, 196, 166.
- Philips post 3375 cover (attachment 3000).
- Theme fix 6e1d285 (case study hero leaves out an empty Client and a Partner stored as a dash).
- Test form entries on wugweb.com (not checked).
- Other 17 Dec test work (Kits design system sync, footer from core blocks, editor canvas colours, Reviews, Sitemap and About bands from core blocks, service numbering and mapping, service page minimums, clip renames) (status not confirmed).
- Trailing slash links and the HSTS header (done on test 17 Dec).
- Heroes as core blocks (done on test 17 Dec): blog post hero (5 post templates), case study hero (3 bento templates, all 19 published case studies), page hero (11 pages, 7 templates, 10 patterns). Same look measured at 375, 768 and 1200; every page, template and pattern opens in the editor with no recovery warning. Hero values come from the "Wugweb hero" binding source and render rules in `inc/core-heroes.php`; styles in `assets/css/core-sections.css`. The hero video now follows the site video rule (loads near the screen, pause button, never plays under reduced motion). Backups: `theme-heroes-test-20261217.tgz`, `theme-page-hero-test-20261217.tgz`, `pages-page-hero-content-test-20261217.json`. Production needs the theme files and the 11 page contents.
- Heroes recycled the WordPress way (done on test 18 Dec): each template hero is one hidden pattern file in `patterns/heroes/` (hero-post, hero-case-study, hero-archive-blog, hero-archive-work, hero-work, hero-404) and the 16 templates use it by slug, as Twenty Twenty-Five does. Saved hero patterns 642 to 647, 650 and 652 are core blocks with overrides (title, text, buttons) and published; pages 18, 19, 50, 51, 52, 53, 56, 58, 63, 692 and 693 use them with their own text as override values. 654 and 655 point at the post and case study hero patterns. 404 hero rebuilt from core blocks (the game board is printed by the theme: it needs real buttons). Measured at 375, 768 and 1200: same as before (404 included; game plays); 46 pages, templates and patterns open with no recovery warning. Backups: `theme-hero-patterns-test-20261218.tgz`, `hero-synced-before-test-20261218.json`, `theme-hero-404-test-20261218.tgz`, `theme-saved-hero-files-test-20261218.tgz`. After deploying a new pattern file, clear the theme pattern cache (`wp eval "wp_get_theme()->delete_pattern_cache();"`), or the template shows nothing where the pattern goes.
- Other 18 Dec test work (status on production not checked): hero recycle part 2 (saved patterns 653, 648, 649, 4102), Services FAQ and its FAQPage node, FAQ editor binding and no FAQ maximum, FAQ List saved copies and sample questions removed, framework-loop `aria-label`, term list columns and full-width layout, term data from Notion and the client merges (Gratify, NTUC U Care Fund, ABCD into Aditya Birla Capital), category parent field and tool and platform category flags removed, sourceweb and page meta removed, post 141 "Colour", 156 trailing slash links. Details in git history and the governance DB-writes table.

## Owner rulings in force

- 18 Dec: unused saved patterns (534, 654, 655, 663, 3012, 3013, about 85 drafts) and the 47 `patterns/saved/` files with no database copy stay on test as they are (no publish, no retire).
- 17 Dec: leave as is: Impact page closing block (20px corners, yellow, set in page content), process map, saved-pattern 20px corner, icon sprite in the theme.
- 17 Dec: blog posts 118, 159, 163, 191, 210 stay published on test and wugweb.com.
- 17 Dec: share images stay the post or case study cover (exact 1200 x 630 would need crops, which the media rules forbid).
- 17 Dec: Philips post spelling and image credits: ignore.
- Process map (11 Dec): do not touch it. Steps stay as they are (3 to 6 per phase, map on five pillars, vertical list below 1024). No change to data, layout or `process-map.md`. Line colour stays grey.
- Home FAQ (11 Dec): 5 questions stay in the schema and stay off the page.
- About and Services (11 Dec): hero to counters gap stays tighter (no to the full rhythm).
- The closing yellow CTA panel stays in the footer part; anything below the yellow CTA is footer.
- T57 `styles.spacing.blockGap` stays `clamp(16px, 2vw, 24px)` (11 Dec, "keep as is"); T58 `settings.viewport` stays 767/1199.
- Buttons an editor sets to yellow by hand keep their yellow.
- `wugweb-cdn-host.php` stays as a safety net (11 Dec).
- 11 Dec: contact form copy to Gmail is wanted; DISALLOW_FILE_EDIT not needed; keep Site Kit sign-in-with-google on test.
- Phrase split (11 Dec): home keeps "ui/ux design agency", Experience keeps "ui/ux design services".
- Growth phrases: option A, no copy change (7 Dec). Do not chase "digital marketing agency". Split of effort: about 50% technical SEO and measurement, 40% updating existing content, 10% new buyer posts.
- Media hold (8 Dec): no attachment is deleted until the owner decides; `wugweb-media-hold.php` refuses every delete.
- Old blog thumbnails (8 Dec): never used, no animal photos on the site; UAT covers stay as featured, social and schema image on every post.
- Video (8 Dec): every video muted, looping, no controls; never plays under reduced motion.
- Footer CTA laptop and phone art: kept hidden, as on UAT (7 Dec).
- Approach step copy: test keeps its own per pillar (7 Dec).
- Two old ranked blog addresses: let them 404, no redirect (7 Dec).
- Notion CS-041 Sensei and CS-011 "learer": leave them (7 Dec).
- 460, 450 and 475 stay (Behance). 3367 stays a draft with noindex beside 489. 463 and 467 indexed.
- Post 118 keeps the test date (20 Feb 2021). The Credits Engagement field is filled on the client, not on the case study.
- Which global section shows where stays per page (7 Dec: stick to the list).
- One 404 only, the one with the game (6 Dec). Skip link removed (PWA, never ask again).
- Subscription FAQ "client portal" line stays; FAQ page timelines kept; Sanity case study `platform` field skipped (6 Dec).
- RankWeb "Let trackers wait" stays off unless the fbq fix ships.

## Deferred / parked by the owner

Deferred
- Services tree audit, offline page font (`system-ui`), admin bar font, contact form mail setup beyond Fluent Forms, work-block GSAP animation, social disc positions (code defaults), PWA offline page.

Parked (content and numbers)
- Case studies: 32 project types, tool source on most (`taxonomy-move-list-4_case_studies.csv`, `taxonomy-move-list-2_platform.csv`).
- Posts: missing taxonomy assignments (`taxonomy-move-list-3_posts.csv`).
- Service hero stats with no source: Strategy 70%; Brand 306% and 71%; Experience $1→$100; Engineering 50ms; Growth 451% and 8%; Operations "0 unplanned downtime".
- About and /services counts disagree: "112+ brands", "45+ industries", "Forty-four industries", "6+ years".
- Cookie policy: lists only Google Tag Manager, Google Analytics and Razorpay; update after all integrations are in (owner, 6 Dec).
- Skipped 3 Dec: Growth thin industries strip and work grid; unrelated related posts on Operations and Engineering; blog section B merges and 410s.
- Location page (later): location searches ("best ui ux agency noida" and similar) rank 1 to 2 with no clicks.

Linting later (owner, 8 Dec)
- Headings still off the Styles line height or weight (measured 8 Dec at 1440 wide, 9 pages): page hero H1 `.page-title` (0.96, Styles 1.2) on About, Services, Work, Blog, FAQ; blog cards `.bc-title`; core Accordion headings on FAQ (weight 400, Styles 600); `.approach-card-body` h3; contact `.card-title`; `.case-related-head`; article body h2 (1.25); About team h2 (1.2); `.bento-body` h3; `.value-card` h3; article newsletter h2.
- Article text follows theme.json `settings.custom.article` (17px at 1.7 from 1200 wide), which differs from the Styles body (16px at 1.5): owner to say which one article text follows.
- Buttons: size 16, weight 500 and radius 8 match Styles; padding is 11.2 by 18.4 against Styles 12 by 20.
- Not done: dark-theme contrast filter on images (the Styles image block has no filter); video settings other than corner radius are code only (Styles has no muted, loop or controls setting).

## Rules in force

- Governance (`governance.md`) and `AGENTS.md` are binding: fix test only, test never behind production, back up first, do only what was asked.
- Claude purges the site cache after each deploy (`wp litespeed-purge all`); wugweb.com HTML is cached by Cloudflare for 1 hour, so purge Cloudflare too. Test pages are not cached by Cloudflare.
- theme.json and Site Editor Styles are the source; theme CSS follows them. Changing theme.json or Styles needs the owner's yes; theme.json stays 444 on the server.
- Global sections live in `parts/global-sections.html` (industries, blog section) above the footer part (yellow CTA band, footer). Which ones show is decided per page in `wugweb_global_sections_for_page()` (`inc/core/includes/global-sections.php`); a page with its own copy drops the global one. Each section's content follows its Content panel (`section-query.php`).
- One taxonomy structure for every content type (see `docs/content-structure-master.md`).
- One font family: Inter Tight.
- Every FAQ uses `wugweb/faq-list`; FAQ schema comes from the theme into Rank Math's graph. Edit questions in RankWeb, FAQ only.
- `acf-json`: repo and server level since 7 Dec. Deploys send it, skipping files SCF has edited more recently on the server.
- Yellow only on: nav CTA, hero CTA, footer CTA panel, focus rings.
- Borders use `--color-border-subtle` (#2B2B2B) at rest and `--color-border-strong` on hover and active.
- RankWeb CSS pruner: keep comments inside a rule's braces and outside media blocks.
- Wugweb Registry stays open: new blocks and patterns take the next number, never reused. Next free: B-59, P-66.
- The `wugweb-block-repo` rule at the top of test.wugweb.com's root .htaccess (test/, _import/, _review/ return 403) survives deploys; keep it.
