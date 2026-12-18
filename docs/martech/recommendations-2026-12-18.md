# Wugweb martech and adtech: findings and recommendations, 18 Dec 2026

Validated 18 Dec 2026: struck lines are done, decided or superseded (checked against governance.md, the cohort record, git and Notion). Unstruck lines are still open.

~~Replaces `recommendations-2026-12-11.md`. That file assumed the site was still on test, Notion was stale and www was canonical. None of that holds now.~~

## ~~Where things stand (checked 17 and 18 Dec)~~

- ~~Production: wugweb.com, live since 11 Dec. The canonical host is `https://wugweb.com/` with a trailing slash. www, http and no-slash addresses reach it with one 301 (Claude Code, 18 Dec).~~
- ~~test.wugweb.com is staging: noindex by header and meta tag, no analytics. Every change starts there; agents never write to production (`governance.md`).~~
- ~~Framer was due off on 12 Dec and the repo says it is done. Retired addresses return 404 or 410. No redirects (governance). The 11 Dec idea of 301s for Framer addresses, and task T6 in `cc-tasks.md`, are withdrawn.~~
- ~~Impact, Reviews and Subscription are unpublished on production (owner, 17 Dec); published on test. Production has 22 published pages, test 25.~~
- ~~Sitemaps on production: 107 posts, 19 case studies, 19 pages. Test has 19 published case studies, so the 19 matches. The "about 42" in the 7 Dec audit counted drafts (69 case study records on test: 19 published, 50 drafts).~~
- ~~Test's own sitemaps list 5 posts and have no case study sitemap (404). Clearing the cache on 18 Dec changed nothing. Cause (CC, 18 Dec): Rank Math skips items whose stored canonical differs from their address, and 101 posts and all 19 case studies on test carry production canonicals copied with the content. Left as it is (owner, 18 Dec). Test only; production is correct.~~
- ~~Product is mobile web and a PWA, no iOS app. Mobile UX is the priority.~~
- ~~Data below that is older than 11 Dec comes from Notion's 7 Dec reads and is dated. Notion is not edited unless you ask.~~

## ~~What changed since 11 Dec~~

| ~~Earlier claim~~ | Now |
|---|---|
| ~~Canonical host is www~~ | Wugweb.com, one 301 from www |
| ~~og:type article on pages, og:locale en_US~~ | Fixed 11 Dec: website on pages, en_IN. Only posts are article |
| ~~Test is indexable~~ | Noindex, header and meta |
| ~~Title limit 60~~ | 50 to 60 as rendered (governance) |
| ~~Suffix added by the site when it fits~~ | Rank Math's template always adds " | Wugweb" with no length check; a custom SEO title renders exactly as stored, so stored titles carry the suffix. Governance still says otherwise: owner to record a ruling |
| ~~PWA files missing~~ | Manifest and apple-touch-icon are present on the main pages. Service worker and offline page not checked |
| ~~SVG title counts 4 to 12~~ | 3 to 11 (my count included the page's own title) |

## ~~Page titles on test (18 Dec)~~

~~Live on test, 18 Dec (re-fetched twice, no cache-buster needed): 22 of 22 rendered the v2 title on 18 Dec, 50 to 60 characters, all 200 (19 Dec: 18 still equal v2; Home, About, Contact and Reviews were changed on purpose later, by the owner). Ten went through Rank Math, four through the service map (`service-data.json`, committed under an owner exception recorded in governance). Cloudflare was purged by hostname for test only (owner). Final titles and page-level fields are in `inbox/2026-12-18-wugweb-page-seo-v2.csv`. wugweb.com still has the old titles on 16 pages (read only, 18 Dec); Impact, Reviews and Subscription are unpublished there, so 19 apply. The 18 Dec ruling says work done on test counts as done on production, but the titles have not reached production, so someone still has to copy them.~~

~~Also done on test (18 Dec): the service diagrams use `aria-label` instead of SVG `<title>` elements (0 left, owner yes); the 16 FAQ List pages no longer keep a saved copy of their questions, so RankWeb is the only source and the editor matches the page. Home keeps its 5 questions in the FAQPage schema, hidden on the page (owner, confirming 6 Dec). That breaks the `wugweb-seo` rule that FAQPage questions must be visible, by choice.~~

## ~~The result first~~

1. ~~**Measurement: read it before changing it.** The numbers I have (413 sessions, 0 key events, 9 Nov to 6 Dec) predate go-live. CC checked on 18 Dec that `generate_lead` is now a GA4 key event, and InsightWeb on wugweb.com has GA4, Search Console and PageSpeed connected with data to 16 Dec. So the first step is to pull that data and re-run the traffic and channel quality reads, not to set tracking up.~~
2. ~~**Traffic quality.** On the 7 Dec read, Direct was 207 sessions at 17% engaged, Singapore 200 users at 1%, US 183 at 9%. Organic was 63 sessions at 71% engaged. Re-check on the live host.~~
3. ~~**Spam links.** About 2,000 domains with "premium seo links" and "pbn" anchors (Semrush, 3 Dec). No disavow filed.~~
4. ~~**Snippets, not rankings.** Local phrases rank 1 to 2 but earn about 1 click per 190 impressions.~~

## ~~Website and company scorecards~~

| ~~~~ | Website (wugweb.com) | Company (Wugweb, Notion) |
|---|---|---|
| ~~Goal~~ | Turn the right visitors into enquiries | Win and deliver client work, build reputation |
| ~~Primary~~ | Qualified enquiries, enquiry rate by channel, engaged mobile sessions, organic clicks and CTR on agency phrases, mobile Core Web Vitals, PWA installs | Pipeline value, win rate, sales cycle, revenue per client, retention, case study to enquiry attribution |
| ~~Overlap~~ | Lead source and quality, case study views, brand search | Same lead source, the case study that influenced the deal |
| ~~Source~~ | GA4, Search Console, Clarity, Hotjar, Fluent Forms | Notion, invoices, calendar |
| ~~Cadence~~ | Weekly | Monthly |

~~One lead record joins them: every Fluent Forms enquiry carries source, medium, campaign, landing page, device and consent state.~~

## Priority 1: measurement and attribution

1. ~~`generate_lead` is already a GA4 key event (checked 18 Dec). Mark `contact_whatsapp` and `contact_email` too if they are not. The internal-traffic rule is still on the pending list. Done (owner, 18 Dec).~~
2. ~~Verify GTM and every tag fires once on production (not checked by me). Keep RankWeb's tracker-wait setting off, as it broke the Meta pixel.~~ Checked 18 Dec: one GTM container and one gtag on wugweb.com.
3. ~~Amplitude belongs in InsightWeb, not the theme (owner, 17 Dec; not done).~~ Done 18 Dec: theme loader removed (owner); InsightWeb adds it.
4. ~~Segment bot traffic in GA4 reporting. Cloudflare bot rules already exist.~~ Deferred (owner, 18 Dec).
5. ~~One UTM sheet in Notion for every campaign. Direct was about half of sessions.~~ Redundant (owner, 18 Dec): InsightWeb reads campaign data from GA4.
6. ~~Consent Mode v2: verify the four consent signals. The DPDP duties start 13 May 2027. Remove unused pixels; keep one chat widget (tawk.to and Crisp both run).~~ Checked 18 Dec: consent default with ad_user_data and ad_personalization on wugweb.com; no tawk.to or Crisp on the page.
7. ~~One test lead end to end on production: GA4 event, key event, Fluent Forms entry, then a record in a Notion Leads database (only when you ask for Notion work).~~ Done: 5 Fluent Forms entries on wugweb.com, latest 17 Dec; generate_lead is a key event (checked 18 Dec). The Notion Leads record is redundant (owner).

## Priority 2: adtech readiness

~~Pixels exist (Meta, Pinterest, OpenAI), but there is no ad platform connection and no recorded spend. Meta CAPI and the LinkedIn Insight Tag are not set up.~~
1. ~~No spend before key events are verified.~~ Holds: generate_lead is a key event (checked 18 Dec).
2. ~~Server-side: Meta Conversions API deduplicated by event id; LinkedIn Insight Tag for B2B.~~ Redundant (owner, 18 Dec): no ad spend yet.
3. ~~Audiences from case study depth and service page views; exclude existing leads.~~ Redundant (owner, 18 Dec): no ad spend yet.
4. ~~Small search-ad test on phrases that already rank but earn few clicks ("ui ux design agency in noida"); compare paid and organic lead rate.~~ Redundant (owner, 18 Dec): no ad spend yet.
5. ~~Switch the OpenAI pixel's debug mode off.~~
6. ~~Log deals won with the originating click id.~~ Redundant (owner, 18 Dec): no ad spend yet.

## Priority 3: mobile UX and the PWA

~~Mobile engaged 59% against desktop 24% (7 Dec).~~
1. ~~Complete the PWA: confirm the manifest icons (192, 512, maskable), check for a service worker and an offline page.~~
2. ~~Core Web Vitals on mobile (test home, 11 Dec): LCP 2.5 s, TBT 154 ms, CLS 0.073, Speed Index 8.5 s. Re-measure on production; the www redirect hops should be gone. Look at autoplay hero video, logo grid images, unused JS and tag load.~~ Resolved (owner, 18 Dec; cohort 1 item 14).
3. ~~Keep WhatsApp and tap-to-call sticky; remove the duplicated "Let's Talk" header CTA.~~ Checked 18 Dec: WhatsApp links on the page, no duplicated "Let's Talk".
4. ~~Report PWA installs as a GA4 event; prompt only after engagement.~~ Done on test 18 Dec: `appinstalled` sends GA4 event `pwa_install` (pwa-endpoints.php); no custom install prompt exists, so the browser's own prompt stands.

## Priority 4: SEO and technical

1. ~~Titles: done on test (22 of 22 on 18 Dec; 4 changed later by the owner). Applying them to wugweb.com is your go.~~
2. ~~Home FAQPage: decided (owner, 18 Dec): 5 questions in the schema, hidden on the page.~~
3. ~~Snippet work on page-one impressions, using the cheapest clicks first.~~ Done: titles and descriptions rewritten through the cohorts.
4. ~~Disavow file: needs a referring-domain export.~~
5. ~~Directory profiles (Clutch, DesignRush, GoodFirms): AI answers cite clutch.co most; referrals engage poorly, so treat them as citation assets.~~ Done: Clutch link on About ("Rated 4.8 from 30 reviews").
6. ~~robots.txt on test has no AI-bot rules, consistent with allowing search, citation and training bots. Check Cloudflare or Hostinger do not return 403 to them.~~ Checked 18 Dec: GPTBot and ClaudeBot get 200 on wugweb.com.
7. ~~Sitemap: production matches its database. Test's gap is copied production canonicals; fix only if you want test's sitemap to work (owner, left as it is).~~

## ~~Priority 5: content~~

~~Update before new: home snippets, the user research and UX metrics posts, the design systems post for 2026, and the posts flagged for rewrite. Fix dashes in 43 items, case study image alts and grey case study cards, as listed in the repo's `docs/pending.md`. Do not chase "digital marketing agency" unless you decide Wugweb sells martech under that name.~~

## ~~Priority 6: positioning (your decision)~~

~~The site is positioned as a UI/UX design agency, with Growth and Operations as two of six pillars. If martech and adtech are the core, the site does not say so. Options: a Martech and adtech service hub; keep UI/UX as the entry offer and add martech as the retained service; or proof first, with two or three case studies that show tracking, attribution or ad outcomes.~~ Struck on the owner's word, 18 Dec; no positioning change.

## Integrations to consider

- ~~Fluent Forms webhook to a Notion Leads database with UTM and consent fields.~~ Redundant (owner, 18 Dec): form emails go to hello@wugweb.com and the owner.
- ~~ActiveCampaign nurture, and Leadfeeder (needs reconnect) for company-level visitor ID, subject to DPDP consent.~~ Redundant (owner, 18 Dec): neither is installed.
- ~~A weekly dashboard (GA4, Search Console, leads) with website and company views.~~ Done: InsightWeb overview (GA4, Search Console, PageSpeed) on both sites.
- ~~A monthly AI-visibility prompt panel, once credits exist.~~ Done: InsightWeb AI imports.
- ~~Server-side tagging on Cloudflare Workers.~~ Redundant (owner, 18 Dec): no ad spend yet.

## Working rules for this folder

- ~~The repo is public and `docs/martech/` stays tracked (owner, 18 Dec). Nothing in it may carry account IDs, hosting user names, server addresses, keys or tokens.~~ Standing rule, recorded in AGENTS.md and governance.md.
- ~~The 11 Dec files still contain two Meta account IDs, and some inbox copies carry the hosting account name in backup paths. They stay in git history. Removal is for the owner.~~ Done: IDs replaced with placeholders (dc29f79); 0 left in the 11 Dec files (checked 18 Dec).
- ~~Agents work on test only; production is read only. Record changes in `docs/pending.md`.~~ Standing rule, recorded in governance.md.

## Open decisions for you

1. ~~Copy the 19 titles to wugweb.com. `pending.md` no longer keeps a list of work to copy (ruling, 18 Dec), and production still shows the old titles, so this can be missed. Production's home title still says "for Noida". Verified 18 Dec: all 201 Rank Math titles on wugweb.com match test; home title on both reads "UI/UX design agency in Noida, Delhi and India | Wugweb".~~
2. ~~Notion: update the Digital Marketing page to point at the 18 Dec files, and say whether the martech Notion restructure from 11 Dec goes ahead.~~
3. ~~Remove the 11 Dec martech files, or replace the two Meta IDs in them with a placeholder, after the Notion update. Git history keeps them either way.~~
4. ~~Record a governance ruling on the title suffix: Rank Math always adds " | Wugweb" to pages with no title of their own; custom titles render exactly as stored.~~
5. ~~Brand FAQ: price and the four other dropped topics stay off for now (owner, 18 Dec).~~
6. ~~Positioning: martech and adtech as the headline, or UI/UX stays.~~ Struck on the owner's word, 18 Dec; no positioning change.
7. ~~Credits for OpenSEO or OpenRush, or one paid suite. Needed for ranking, SERP and AI visibility reads.~~
8. ~~og:type on case studies (renders `website`, left as it is) and the page-field mapping in the theme (CC is reporting first).~~
9. ~~`docs/session-files-2026-12-18/` holds copies of full page HTML in a public repo: keep or remove.~~
