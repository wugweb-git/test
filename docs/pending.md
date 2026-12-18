# test.wugweb.com: pending

Updated 18 Dec 2026. Open items first; parked items are in their sections at the bottom; done items are in git history, the governance DB-writes table and the Notion build record; standing rulings and rules are in `docs/rulings.md`. Work done on test counts as done on production (owner, 18 Dec).

## Open: owner, act first

- Form entries on wugweb.com (checked 18 Dec, read only): Fluent Forms holds 5 Contact enquiry entries (#4 to #8, from 10 days to 9 hours ago), all unread. Not opened, so they stay unread. Owner to read them and say which are tests.
- Theme auto-deploy is off: the deploy workflow skips itself because the repository secrets (SSH key, host, port, user, theme path) are not set, so a push does not reach test; AGENTS.md says it does. Theme files reach test only when copied by hand. Add the secrets or correct AGENTS.md: owner.
- DMARC (checked 18 Dec): the record is still p=none; p=quarantine waits for clean reports (11 to 17 Dec: 2 pass, 8 fail; most from an unknown sender, 1 from Tech Futures Interactive). MTA-STS: the TXT record exists but mta-sts.wugweb.com does not answer, so there is no policy page.
- GA4 Internal Traffic filter is Active (exclude traffic_type internal). Owner to confirm the Owner rule's address is current.
- Media for the 16 case studies with none (drafted 8 Dec: 443, 445, 447, 448, 449, 450, 452, 453, 454, 455, 461, 464, 465, 466, 468, 469); Claude then fills Cover image URL, Thumbnail video URL and Thumbnail poster URL. To bring one back: `wp post update <ID> --post_status=publish` (old status in `~/wugweb-test-backups/cs-unpublish-20261208.txt`).
- Cloudflare cache purge for test.wugweb.com (Custom Purge by hostname) not done after the contact form change and the 18 Dec Year change on case studies 481, 482, 484 and 486; the Cloudflare connector is not signed in. The site cache is purged and the pages already serve the new markup.

## Open: owner (decisions and things only the owner can do)

Sites and accounts
- R2 dashed file names (checked 18 Dec): both the dashed originals and the new hyphen names are still in R2, for example `assets/unsorted/ar – 1.png` and `ar-1.png`. 73 dashed originals and the 24 old clip and poster names from 17 Dec: remove or keep, owner (no media deleted without a yes). Lists: `r2-dash-renames-test-20261218.tsv`, `r2-unused-dashed-originals-test-20261218.txt`.
- R2 unreferenced files: the owner views the remaining unsorted, personal, audit and old blog files on the R2 `_audit/` pages (`docs/r2-unreferenced-2026-12-07.txt`).
- R2: the old names from the 7 Dec unsorted renames cannot be identified (no list on record); nothing removed.
- Five R2 folders no case study claims: bodyshop, hyatt-restaurants, others, pvr-cinemas, tecnotree. R2 serves the live media through [cdn.wugweb.com](http://cdn.wugweb.com); under the owner's media hold of 8 Dec nothing is deleted until the owner decides. Folders not re-listed since 19 Nov. Moved here 17 Dec 2026 from the wugweb-web-engineering record (page since trashed).

Case studies
- Context for 473 (Adneto Merchant Platform; linked from 490, 474, 472, 471, 488, 450 and client 335); rulings on 464, 466, 468 (no body).
- Career Health Assessment Platform (449): name the client and Claude ticks it.
- The 19 `-presync` draft copies (3724 to 3742) on both sites: keep or remove. Undo data in `~/wugweb-test-backups/framer-apply-20261208-before.json`.
- The 172 unused files imported from prod (attachments from 3743 up, meta `_wugweb_framer_src`) stay until the owner decides (media hold).
- 488: PCI DSS and GDPR wording removed pending Adneto's confirmation; the five removed figures can return once sourced.
- Facts: source and date for the five Gratify figures (488); a newer Airtel figure (480), if any.
- RideEV social branding (Dribbble shot 21087917): add a social branding section to 487 and link the shot, or leave it unlinked.
- Sanity <code>platform</code> field (Website, Mobile App and so on) has no home in WordPress. Skip it, or add a delivery-format taxonomy.

Pages and copy
- Services hub Approach section: steps from the owner, if wanted.
- Brand FAQ, not on the page (from the old saved copy, backup `faq-list-copies-test-20261218.json`, page 21): topics RankWeb's 8 do not cover, to add later as RankWeb rows if wanted: price; who we partner with; brand consistency; unique branding needs; motion and sound. No answers written.
- Brand page: wugweb.com's last FAQ answer is cut off ("We spearhead brand activation,"); ours reads "We spearhead brand activation." until the owner gives the full line.
- Unpublished pages Impact, Reviews and Subscription (17 Dec 2026, owner: keep for now, fix later). On [wugweb.com](http://wugweb.com) their links are hidden, not fixed: the footer, the HTML sitemap and the About reviews band skip any page that is not published, and the links to /reviews/ and /subscription/ in posts 3587 and 3588 were removed (link text kept; backup posts-3587-3588-before-unlink-20261217.tsv). Links come back by themselves when a page is published again, except the two post links, which need re-adding. Fix the pages and decide which links return. Working order from now on: fix on test first, then update [wugweb.com](http://wugweb.com).
- Footer CTA laptop and phone art is hidden on purpose, as on UAT (it reads as dark slabs on yellow). Show it only on the owner's word.

SEO
- Notion one-pass update (martech chat). The 11 Dec martech files stay in the repo until it is done; they carry outdated claims (listed in the corrections check).

Clean-up and repos
- `wugweb_site`: restore or commit the 145 deleted backups, including `backups/_unsorted-remaining.json` (status not confirmed).
- Voice samples S-001 to S-007 (`wugweb_site/.claude/skills/wugweb-voice/`, uncommitted): for each, unedited, edited by others, or AI-assisted? And commit the four files to wugweb_site? (status not confirmed)
- Governance (17 Dec) now holds character limits, accessibility, design system sync (theme.json, Styles, blocks, patterns, templates, Site Editor) and the list of hardcoded blocks still in use. Owner to decide which hardcoded blocks move to editable data or retire.

## Open: work (Claude can do on the owner's go)

- Rank Math: `www.test` DNS record (owner, hPanel). Links ratio: the analyser warning is from its 8 Dec run (35 internal, 20 external links on Home); Home now has 42 internal and 9 external (18 Dec), so it clears when the analyser is run again in wp-admin.
- 17 of 19 published case studies have no tools; no source lists them (Notion case studies have no Tools column).
- Block folders not regrouped: regroup when the other session is idle (status not confirmed).

## Parked and backlog

### Open: owner (decisions and things only the owner can do)

SEO
- Keyword data: OpenSEO and OpenRush out of credits, Ahrefs plan too small, SE Ranking needs sign-in through /mcp. Any one unlocks volumes, Search Console by query and a keyword gap.

### Open: work (Claude can do on the owner's go)

- Block map (`wugweb-kits/docs/block-map.md`, written by a subagent): usage counts recounted in 46ca4de, the keep, merge, retire suggestions are still the 8 Dec proposal; 63 blocks, 26 keep, 8 merge, 19 to patterns, 10 retire (proposal).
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
- Posts: missing taxonomy assignments (`taxonomy-move-list-3_posts.csv`).
- Cookie policy: lists only Google Tag Manager, Google Analytics and Razorpay; update after all integrations are in (owner, 6 Dec).
- Skipped 3 Dec: Growth thin industries strip and work grid; unrelated related posts on Operations and Engineering; blog section B merges and 410s.
- Location page (later): location searches ("best ui ux agency noida" and similar) rank 1 to 2 with no clicks.
- Impact and Subscription blocks are only in the drafts impact-old and subscription-old: owner to say convert or retire. (owner: ignore for now, 18 Dec)
