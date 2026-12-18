# test.wugweb.com: pending

Updated 18 Dec 2026. Open items first; parked items are in their sections at the bottom; done items are in git history, the governance DB-writes table and the Notion build record; standing rulings and rules are in `docs/rulings.md`. Work done on test counts as done on production (owner, 18 Dec).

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
- R2: the old names from the 7 Dec unsorted renames cannot be identified (no list on record); nothing removed.
- Five R2 folders no case study claims: bodyshop, hyatt-restaurants, others, pvr-cinemas, tecnotree. R2 serves the live media through [cdn.wugweb.com](http://cdn.wugweb.com); under the owner's media hold of 8 Dec nothing is deleted until the owner decides. Folders not re-listed since 19 Nov. Moved here 17 Dec 2026 from the wugweb-web-engineering record (page since trashed).

Case studies
- Context for 473 (Adneto Merchant Platform; linked from 490, 474, 472, 471, 488, 450 and client 335); rulings on 464, 466, 468 (no body).
- Career Health Assessment Platform (449): name the client and Claude ticks it.
- The 19 `-presync` draft copies (3724 to 3742) on both sites: keep or remove. Undo data in `~/wugweb-test-backups/framer-apply-20261208-before.json`.
- The 172 unused files imported from prod (attachments from 3743 up, meta `_wugweb_framer_src`) stay until the owner decides (media hold).
- Facts: source and date for the five Gratify figures (488); a newer Airtel figure (480), if any.
- RideEV social branding (Dribbble shot 21087917): add a social branding section to 487 and link the shot, or leave it unlinked.
- Sanity <code>platform</code> field (Website, Mobile App and so on) has no home in WordPress. Skip it, or add a delivery-format taxonomy.

Pages and copy
- Services hub Approach section: steps from the owner, if wanted.
- Page titles outside the 50 to 60 rule (test, 18 Dec): contact error 44, thank you 34, offline 24; offline has no description. The offline title is typed in theme code (`pwa-endpoints.php`). Owner to decide on any fix.
- Brand FAQ, not on the page (from the old saved copy, backup `faq-list-copies-test-20261218.json`, page 21): topics RankWeb's 8 do not cover, to add later as RankWeb rows if wanted: price; who we partner with; brand consistency; unique branding needs; motion and sound. No answers written.
- Brand page: wugweb.com's last FAQ answer is cut off ("We spearhead brand activation,"); ours reads "We spearhead brand activation." until the owner gives the full line.
- Unpublished pages Impact, Reviews and Subscription (17 Dec 2026, owner: keep for now, fix later). On [wugweb.com](http://wugweb.com) their links are hidden, not fixed: the footer, the HTML sitemap and the About reviews band skip any page that is not published, and the links to /reviews/ and /subscription/ in posts 3587 and 3588 were removed (link text kept; backup posts-3587-3588-before-unlink-20261217.tsv). Links come back by themselves when a page is published again, except the two post links, which need re-adding. Fix the pages and decide which links return. Working order from now on: fix on test first, then update [wugweb.com](http://wugweb.com).
- Footer CTA laptop and phone art is hidden on purpose, as on UAT (it reads as dark slabs on yellow). Show it only on the owner's word.

SEO
- og:type `article` for case studies (`seo-engine.php` line 102): apply or leave (proposal, 18 Dec).
- Test sitemaps (owner said yes 18 Dec; cache cleared on test, backup `rankmath-sitemap-cache-test-20261218.tgz`): the rebuild gave the same 5 posts and no case study sitemap, so the cache was not the cause. Cause: Rank Math skips items whose stored canonical differs from their address; on test 101 posts and all 19 case studies carry production canonicals copied with the content. Not changed; owner to decide whether test should be fixed (`docs/martech/inbox/2026-12-18-sitemap-check.md`).
- Notion one-pass update (martech chat). The 11 Dec martech files stay in the repo until it is done; they carry outdated claims (listed in the corrections check).

Clean-up and repos
- `wugweb_site`: restore or commit the 145 deleted backups, including `backups/_unsorted-remaining.json` (status not confirmed).
- Voice samples S-001 to S-007 (`wugweb_site/.claude/skills/wugweb-voice/`, uncommitted): for each, unedited, edited by others, or AI-assisted? And commit the four files to wugweb_site? (status not confirmed)
- Governance (17 Dec) now holds character limits, accessibility, design system sync (theme.json, Styles, blocks, patterns, templates, Site Editor) and the list of hardcoded blocks still in use. Owner to decide which hardcoded blocks move to editable data or retire.

## Open: work (Claude can do on the owner's go)

- Rank Math: `www.test` DNS record (owner, hPanel). Links ratio: the analyser warning is from its 8 Dec run (35 internal, 20 external links on Home); Home now has 42 internal and 9 external (18 Dec), so it clears when the analyser is run again in wp-admin.
- Case studies 474 (Bankco) and 488 (Gratify): rewrite the visible copy so it stops reading like Adneto product marketing (owner said fix, 7 Dec). Draft in `docs/case-study-474-488-rewrite-draft.md`, waiting for the owner's yes on the exact text (18 Dec).
- Taxonomy: tool source done where a source exists (18 Dec): 485 Valyu ticked AWS, Google Cloud and Serverless from its own text. The other 16 published case studies with no tools name none in their text, and Notion and Sanity list no tools for them.
- Block folders not regrouped: regroup when the other session is idle (status not confirmed).
- Spacing: done on test (18 Dec). All 138 uses of the section spacing sizes (xs, sm, md, lg, xl) in 28 block and section stylesheets now use the one section token `--section-y` (48, 70, 96 by width). Every size already resolved to the same value, so nothing moves on the page. theme.json and Styles not touched. Backup theme-section-spacing-test-20261218.tgz. wugweb.com not touched.
- Titles on test (18 Dec, owner): contact error (63) "Contact error: your message was not sent, try again | Wugweb" (60), thank you (692) "Thank you: your enquiry has reached our team | Wugweb" (53), both Rank Math titles; offline "You are offline: reconnect to load this page again | Wugweb" (59) with a 156 character description, typed in `pwa-endpoints.php`. All three 200. Backups page-titles-test-20261218b.tsv, pwa-endpoints-test-20261218.php. Cloudflare purge for test not done: the Cloudflare connector is not signed in. wugweb.com not touched.
- Presync drafts 3724 to 3742 (19 case studies, test, 18 Dec, owner): kept as drafts, retitled "Presync copy 8 Dec: <client>: <title>" so they group under one shared title prefix (the "(test version before prod sync, 8 Dec)" suffix dropped). Slugs, status and fields unchanged; none published or deleted. Backup presync-titles-test-20261218.tsv. Still to do: the production copy (wugweb.com not touched).
- og:type (test, 18 Dec, owner): case studies now share as `article`, like blog posts; every other page stays `website` (`inc/seo-engine.php`). Checked on a case study, a post and About. Backup seo-engine-test-20261218.php. wugweb.com not touched.
- Public repo (18 Dec, owner): the hosting account user name in 10 backup paths (8 files under docs/cohorts and docs/martech/inbox) is now `<host-user>`, and the two Meta IDs in docs/martech/recommendations-2026-12-11.md are `<meta-dataset-id>` and `<meta-ad-account-id>`. Working tree only: git history not rewritten, so the old values stay in past commits.
- wp_aw tables and SCF Design System (18 Dec, owner item 6, read only): both were already removed on test earlier on 18 Dec on the owner's "delete" (backups aw-tables-test-20261218.sql, scf-design-system-posts-test-20261218.tsv, scf-design-system-json-test-20261218.tgz). Findings sent to the owner; restore or leave as is waits for the owner. 5 `aw_*` options (Animal Writes SEO plugin settings) are still in wp_options on test, untouched.
- Contact form cleanup (test, 18 Dec, owner): the wording typed in code is now block settings with the same text. Contact form: every validation and status message (`messages`) and the contact email (`contactEmail`). Form Status: success and error titles, ledes, the three steps, note, button labels and links, email and WhatsApp link. Contact, its error states, Thank you and Contact error render byte for byte the same as before. Still in code: the sentence layout labels (not used on Contact) and the label fallbacks used only when Fluent Forms has none. Backup theme-contact-form-copy-test-20261218.tgz. wugweb.com not touched.
- Contact form after a send (test, 18 Dec, owner): the success or error panel now replaces the whole form. Before, the form's `display:flex` beat `hidden`, so the opt-in and the "Sending…" button stayed above the panel. One CSS rule in `contact-form/style.css`. Checked on Contact by switching the panel on the page (no enquiry sent). Backup contact-form-style-test-20261218.css. wugweb.com not touched.
- Form states, not pages (test, 18 Dec, owner): success and failure are states of the contact form. Without JavaScript the send now comes back to Contact (`?cf=sent` / `?cf=failed`) and the form shows the same panel it shows in place; Thank you (692) and Contact error (63) set to draft, not deleted (their URLs now 404). The panel inside the form is left aligned like the form, with the icon beside the title, a rule above each step and the buttons at the start; the error panel's Try again is a link, so it works without JavaScript. Checked at 1280, 768 and 375 with ?cf=sent and ?cf=failed (no enquiry sent). Their 18 Dec Rank Math title changes are left as they are (owner). Backups theme-form-states-test-20261218.tgz, form-state-pages-status-test-20261218.csv. wugweb.com not touched.
- Contact page (test, 18 Dec, owner): Lucide icons (aria-hidden, shared sprite) before the six pillar names (Strategy briefcase, Brand users, Experience cpu, Engineering zap, Growth chart-bar, Operations clock) and the three How we collaborate steps (message-circle, wallet, zap); both sets are block settings (`pillarIcons`, `steps[].icon`). Email and WhatsApp hero buttons 44px tall on touch screens (`@media (hover:none)`, as elsewhere). Form labels 14px (`--ts-body-sm-size`, was 13px). Field errors show circle-alert before the message (`wb-icon-before wb-i-circle-alert`), from the server and the script. Checked 200, at 375 (touch) and 1280. Cloudflare purge for test not done: the Cloudflare connector is not signed in. Backup theme-contact-icons-test-20261218.tgz. theme.json and Styles not touched; wugweb.com not touched.
- Contact form interaction (test, 18 Dec, owner): fields check on blur first, then re-check on every keystroke once they have shown an error (rules and wording unchanged); a failed send focuses the first invalid field and scrolls it below the sticky header (`scroll-margin-top` from `--header-height`, smooth only without reduced motion); scope field has a character counter with a polite live region that speaks only when the minimum is crossed. Counter wording approved by the owner, 18 Dec: "{count} of {min} characters" and "Enough to start" (block settings `messages.countBelow`, `messages.countMet`). Checked at 375, 768, 1200: no overflow, no layout shift, touch targets unchanged; no enquiry sent. Cloudflare purge for test not done: the Cloudflare connector is not signed in. Backup contact-form-interaction-test-20261218.tgz. theme.json, Styles and wugweb.com not touched.
- InsightWeb keyword data: the 3 owner conflicts settled on test (18 Dec): each phrase keeps one owner page (design system: post 159; product designer: post 111; product strategy: /services/strategy/). Focus keywords on 184, 131, 144, 187, 173 and 156 now lead with a phrase from their own title, the old phrase kept second. Backup focus-kw-conflicts-test-20261218.json. 129 rising terms still unreviewed.
- MailWeb (test, 18 Dec, owner): MailWeb 3.9.0 installed over SSH from the Kits repo (main fa191c3a, built with `tools/build/build-dist.py --track commercial --target mailweb`, zip sha256 98b78c8926a8c485). Installed only, not activated. Database backup first: `aw-backups/db-test.wugweb.com-20261218-mailweb.sql.gz` (62 tables). Home and wp-login answer 200.
- MailWeb set-up and email test files (test, 18 Dec, owner): MailWeb active; mail provider Generic IMAP with hello@wugweb.com (password typed by the owner). The USA emailer of each Mastercard set (images and fonts only) uploaded over SSH to `public_html/emailers/set1/usa/` and `set2/usa/` so a test send can load them. Test send of both to the owner failed: Site sending logs in to SMTP as noreply@wugweb.com and Hostinger refused it ("Could not authenticate"). Later the owner set Site sending to Gmail SMTP as hello@wugweb.com; Google refused the account password ("535 5.7.8", an App Password is needed). Both USA emails were then sent to the owner through the server's own mail (PHP mail, for that one send only; no settings changed). MailWeb alias added on the owner's request: `noreply@wugweb.com = vedanshu@wugweb.com` (option mailweb_aliases, was empty; backup `~/aw-backups/option-mailweb_aliases-test.wugweb.com-20261218.json`); the inbox is now vedanshu@wugweb.com on imap.gmail.com (set by the owner). Both USA emails sent again from noreply@wugweb.com the same way. Then sent, on the owner's request, to the three addresses the owner named (two at adneto.in, plus the owner) with the campaign subject lines and a plane emoji: Set 1 "Your great American road trip starts here", Set 2 "A free night at The Langham, on us".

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
- Case studies: 32 project types, tool source on most (`taxonomy-move-list-4_case_studies.csv`, `taxonomy-move-list-2_platform.csv`).
- Posts: missing taxonomy assignments (`taxonomy-move-list-3_posts.csv`).
- Cookie policy: lists only Google Tag Manager, Google Analytics and Razorpay; update after all integrations are in (owner, 6 Dec).
- Skipped 3 Dec: Growth thin industries strip and work grid; unrelated related posts on Operations and Engineering; blog section B merges and 410s.
- Location page (later): location searches ("best ui ux agency noida" and similar) rank 1 to 2 with no clicks.
- Impact and Subscription blocks are only in the drafts impact-old and subscription-old: owner to say convert or retire. (owner: ignore for now, 18 Dec)
