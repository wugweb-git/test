# test.wugweb.com: pending

Updated 18 Dec 2026. Open items first; parked and done items are in their sections at the bottom; older done items are in git history, the governance DB-writes table and the Notion build record; standing rulings and rules are in `docs/rulings.md`. Work done on test counts as done on production (owner, 18 Dec).

## Open: owner, act first

- Form entries on wugweb.com (checked 18 Dec, read only): Fluent Forms holds 5 Contact enquiry entries (#4 to #8, from 10 days to 9 hours ago), all unread. Not opened, so they stay unread. Owner to read them and say which are tests.
- 11 client records with internal notes (326, 328, 329, 330, 331, 333, 334, 337, 338, 339, 370) set to private on test, 18 Dec (owner). They now return 404 to visitors. Backup clients-private-test-20261218.json. wugweb.com not touched: waits for the owner's go.
- Theme auto-deploy is off: the deploy workflow skips itself because the repository secrets (SSH key, host, port, user, theme path) are not set, so a push does not reach test; AGENTS.md says it does. Theme files reach test only when copied by hand. Add the secrets or correct AGENTS.md: owner.
- DMARC (checked 18 Dec): the record is still p=none; p=quarantine waits for clean reports (11 to 17 Dec: 2 pass, 8 fail; most from an unknown sender, 1 from Tech Futures Interactive). MTA-STS: the TXT record exists but mta-sts.wugweb.com does not answer, so there is no policy page.
- GA4 internal traffic (checked 18 Dec in GA4): the "Owner" rule is in the Google tag; the Internal Traffic data filter is still Testing. Google warns activating it cannot be undone. Owner to say activate. A changing home IP needs the rule updated.
- Public repo: the hosting account user name is in backup paths on 10 lines in 8 files (`docs/cohorts/` logs and their `docs/martech/inbox/` copies), and two Meta account IDs are in `docs/martech/recommendations-2026-12-11.md` (lines 40, 46). Also in git history. Remove or keep: owner.
- Media for the 16 case studies with none (drafted 8 Dec: 443, 445, 447, 448, 449, 450, 452, 453, 454, 455, 461, 464, 465, 466, 468, 469); Claude then fills Cover image URL, Thumbnail video URL and Thumbnail poster URL. To bring one back: `wp post update <ID> --post_status=publish` (old status in `~/wugweb-test-backups/cs-unpublish-20261208.txt`).
- Year against Timeline: 481 (2021, ends 2022), 482 (2023, ends 2024) and 484 (2019, ends 2021) use the start year; 486 says 2022 after a timeline ending September 2021. Owner to set one rule (recommend Year = last Timeline year).

## Open: owner (decisions and things only the owner can do)

Sites and accounts
- R2 dashed file names (checked 18 Dec): both the dashed originals and the new hyphen names are still in R2, for example `assets/unsorted/ar – 1.png` and `ar-1.png`. 73 dashed originals and the 24 old clip and poster names from 17 Dec: remove or keep, owner (no media deleted without a yes). Lists: `r2-dash-renames-test-20261218.tsv`, `r2-unused-dashed-originals-test-20261218.txt`.
- R2 unreferenced files: the owner views the remaining unsorted, personal, audit and old blog files on the R2 `_audit/` pages (`docs/r2-unreferenced-2026-12-07.txt`).

Case studies
- Context for 473 (Adneto Merchant Platform; linked from 490, 474, 472, 471, 488, 450 and client 335); rulings on 464, 466, 468 (no body).
- Career Health Assessment Platform (449): name the client and Claude ticks it.
- The 19 `-presync` draft copies (3724 to 3742) on both sites: keep or remove. Undo data in `~/wugweb-test-backups/framer-apply-20261208-before.json`.
- The 172 unused files imported from prod (attachments from 3743 up, meta `_wugweb_framer_src`) stay until the owner decides (media hold).
- Facts: source and date for the five Gratify figures (488); a newer Airtel figure (480), if any.
- RideEV social branding (Dribbble shot 21087917): add a social branding section to 487 and link the shot, or leave it unlinked.

Pages and copy
- Services hub Approach section: steps from the owner, if wanted.
- Page titles outside the 50 to 60 rule (test, 18 Dec): contact error 44, thank you 34, offline 24; offline has no description. The offline title is typed in theme code (`pwa-endpoints.php`). Owner to decide on any fix.
- Term data nobody has entered (empty on test and in Notion): client Website and Date, most icons, platform details on the 23 unlinked platforms, every SEO title, description and focus keyword; project types have no data. Owner to supply, or leave empty. Notion client logos still use the old r2.dev address.
- Term links left for the owner: the 49 tool and 20 platform `cat-*` group terms match rows in Notion's Categories database, not Tools or Platforms, so they are not linked. Near-miss names not linked: Airtel Xstream Play (Notion: Airtel Xstream), Hyatt Restaurants (Hyatt), LinkedIn Sales Navigator (LinkedIn), Stayweb PMS (Stayweb), Wugweb Kits (Kits by Wugweb), tag Data Visualisation (Data Visualization), atomic service Performance Optimisation (Performance Optimization). Japan, Taiwan and Switzerland and one industry are in Notion with no term on test, so Nipro, Koung Sheen and Philip Morris have no country and Philip Morris no industry. Sector persona is "TBD" in Notion.
- Client logo fields: "Logo for the home logo wall" (28 clients, the grey wall files) and "Logo" (320, full colour) hold different files, so they were not merged; turning them into Media Library images would mean uploading, which the media rules forbid. Keep both, or say which one wins.
- Brand FAQ, not on the page (from the old saved copy, backup `faq-list-copies-test-20261218.json`, page 21): topics RankWeb's 8 do not cover, to add later as RankWeb rows if wanted: price; who we partner with; brand consistency; unique branding needs; motion and sound. No answers written.
- impact-page and subscription-page blocks are used only by the drafts `impact-old` and `subscription-old` and one pattern; the published Impact and Subscription pages do not use them: convert or retire.
- Impact page (55) images: campaign banner, poster, social post; Animal Writes cover (the draft animal testing one); Nawabi Tails; Robin Hood Army.
- Brand page: wugweb.com's last FAQ answer is cut off ("We spearhead brand activation,"); ours reads "We spearhead brand activation." until the owner gives the full line.
- About partnership picture (media 3922) shows two people meeting, not the team. Owner said use "this image" on 18 Dec, but no image came with the message: send it, or name its R2 file.

SEO
- "wugweb": Home or About keeps it.
- One owner page per shared phrase across the six services (AI, research, accessibility, performance, optimisation, change; keyword map section 9.3), and the RankWeb change so pillar pages win shared phrases over blog posts.
- Growth capabilities against the Notion Sub Service table: Notion lists SEO, Performance marketing and campaigns, Content strategy, Social media marketing, none of which the page shows; the page's Growth operations and AI-powered growth are not in Notion. Align one to the other.
- Spam links: disavow file once the referring-domain list is exported.
- og:type `article` for case studies (`seo-engine.php` line 102): apply or leave (proposal, 18 Dec).
- Test sitemaps (owner said yes 18 Dec; cache cleared on test, backup `rankmath-sitemap-cache-test-20261218.tgz`): the rebuild gave the same 5 posts and no case study sitemap, so the cache was not the cause. Cause: Rank Math skips items whose stored canonical differs from their address; on test 101 posts and all 19 case studies carry production canonicals copied with the content. Not changed; owner to decide whether test should be fixed (`docs/martech/inbox/2026-12-18-sitemap-check.md`).
- Notion one-pass update (martech chat). The 11 Dec martech files stay in the repo until it is done; they carry outdated claims (listed in the corrections check).

Clean-up and repos
- Clean-up on test: drop the 7 empty `wp_aw_*` tables; remove the SCF Design System field group and options page 2857 (Inactive, empty), or keep it off (status not confirmed).
- `wugweb_site`: restore or commit the 145 deleted backups, including `backups/_unsorted-remaining.json` (status not confirmed).
- Voice samples S-001 to S-007 (`wugweb_site/.claude/skills/wugweb-voice/`, uncommitted): for each, unedited, edited by others, or AI-assisted? And commit the four files to wugweb_site? (status not confirmed)
- 22 files exist only on the test theme folder (macOS `._` files, `.bak` copies, `admin-columns.php`, `admin-icons.php`); the stray `parts/._header.html` shows in the editor as a template part. Delete after a backup on the owner's yes (status not confirmed).

## Open: work (Claude can do on the owner's go)

- Service pages: use the agreed discipline to sub service map as keywords (read the service page build first; shown to the owner before deploying) (status not confirmed).
- Rank Math: focus keyword against title on 10 pages, minify CSS and JS, `www.test` DNS record, links ratio.
- Taxonomy: tool source field (client terms and post tags done: every published case study has a client, every post has tags).
- Case study Services, Atomic services and Discipline ticks from reading each case study (left to the other session, 7 Dec) (status not confirmed).
- Case study Template 2: More from the project holds the tags, plus testimonial and Also published on where needed; reassign the published case studies to Template 2 and hide the rest (on the owner's word) (status not confirmed).
- Block folders not regrouped: regroup when the other session is idle (status not confirmed).
- Blog 3, 4 and 5 templates (`single-research`, `single-blog-4`, `single-blog-5`) render like Blog 1 until the article block gets layouts (status not confirmed).
- Spacing: 139 other uses of section spacing in 23 block stylesheets each need a value decision (status not confirmed).
- InsightWeb keyword data: conflicts on product designer, design systems and product strategy; 129 rising terms unreviewed (status not confirmed).

## Parked and backlog

### Open: owner (decisions and things only the owner can do)

SEO
- Keyword data: OpenSEO and OpenRush out of credits, Ahrefs plan too small, SE Ranking needs sign-in through /mcp. Any one unlocks volumes, Search Console by query and a keyword gap.

### Open: work (Claude can do on the owner's go)

- Block map (`wugweb-kits/docs/block-map.md`, written by a subagent): usage counts recounted in 46ca4de, the keep, merge, retire suggestions are still the 8 Dec proposal; 63 blocks, 26 keep, 8 merge, 19 to patterns, 10 retire (proposal).
- svw/svh: owner prefers them for viewport sizes (11 Dec); converting the 29 `vw` and 8 `vh` size values was done in e292fb6 (13 theme CSS and PHP files); the process map was left as it was.
- LiteSpeed loads 21 separate script files and about 144 KB of inline CSS per page: combining them could speed pages but needs a careful check.
- Repo copy on test is blocked by the root .htaccess rule; better long term: deploy the repo outside public_html.
- RankWeb CSS pruner: comments inside media blocks or before a rule drop rules; root fix belongs in RankWeb (`rankweb/PENDING.md` item 2).
- Data still to fetch for the collective SEO pass: OpenSEO exports (competitors, prompts, local, audit), Semrush reports (Domain Overview, backlinks, AI visibility), Google suggestions and Trends for the shared phrases.
- Weekly SEO check and monthly AI citation check, once OpenSEO has credits (Wugweb cited in 0 of 15 prompts, 19 Nov).
- Mobile speed check, once the PageSpeed quota is back.
- Notion, optional: link Capability Area to Table 20 Service Sub-Group.

## Deferred / parked by the owner

Deferred
- Services tree audit, offline page font (`system-ui`), admin bar font, contact form mail setup beyond Fluent Forms, work-block GSAP animation, social disc positions (code defaults), PWA offline page.

Parked (content and numbers)
- Case studies: 32 project types, tool source on most (`taxonomy-move-list-4_case_studies.csv`, `taxonomy-move-list-2_platform.csv`).
- Posts: missing taxonomy assignments (`taxonomy-move-list-3_posts.csv`).
- Cookie policy: lists only Google Tag Manager, Google Analytics and Razorpay; update after all integrations are in (owner, 6 Dec).
- Skipped 3 Dec: Growth thin industries strip and work grid; unrelated related posts on Operations and Engineering; blog section B merges and 410s.
- Location page (later): location searches ("best ui ux agency noida" and similar) rank 1 to 2 with no clicks.

## Done (moved out of the open lists on 18 Dec 2026)

Done items moved out of pending.md on 18 Dec 2026.

Linting later (owner, 8 Dec)
- Headings synced to Styles on test (18 Dec, owner "map and sync styles"): the theme CSS that overrode theme.json was removed (12 files; backup `theme-styles-sync-test-20261218.tgz`). Home hero headline, logo wall heading, About closing heading, Strategy eyebrow heading, showcase, approach and process map headings, Contact card titles, article body h2, "published on" title and case study section headings now take theme.json weight and line height. FAQ questions (theme.json Lines style) and blog card titles already followed theme.json; unchanged. Re-measured on 10 pages: all match at 1200; at 375 and 768 the sector names (`.sector-name` h3, line height 1.5) still differ: not changed, owner to say.
- Article text: 17px at 27px comes from theme.json `settings.custom.article`, so it follows theme.json; no change.
- Buttons synced on test (18 Dec): the service hero button now takes theme.json padding 12 by 20 and weight 600 (its padding, weight and line height overrides removed from `site-shell.css`).
- Not possible in Styles (checked 18 Dec): no image filter control for a dark-theme contrast filter, and no muted, loop or controls setting for video (only corner radius). These stay in code.
- 94c30ed (18 Dec): CC asked the owner "Add the 6 missing values to the locked theme.json, point the other tokens in site-shell.css at Styles (muted text becomes #BABABA), and delete the unused lime token?" and the owner replied "do i t".
