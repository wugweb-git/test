# InsightWeb research: test.wugweb.com, 7 Dec 2026

Skills used: wugweb-seo (report part, owns keywords and intent), data:analyze (validation checks), wugweb-strategy (Review mode), seo-manager-agent (weekly check brief), brainstorming (approaches below). Every number gives its source and date. Nothing here is a client result.

## Result first

The biggest problem is measurement, not content. InsightWeb on test reads Google through Site Kit, and Site Kit filters both Search Console and GA4 to its own address, test.wugweb.com. So InsightWeb sees only test traffic, while the live site's figures sit in the same Google accounts unread. Every score, quick win and priority in InsightWeb is built on that partial view.

## Sources and dates

| Source | Window | Read how |
|---|---|---|
| InsightWeb tables on test (`wp_insightweb_*`) | GSC days 17 Nov to 6 Dec 2026; monthly totals Jul 2025 to Sep 2026 | SSH, `wp eval-file` |
| Search Console, `sc-domain:wugweb.com` | last 28 days (data starts 2 Dec 2026) | Browser, 7 Dec |
| GA4 property 517403901 ("wugweb.com", G-W5WJ1PMTKD) | 9 Nov to 6 Dec 2026 | Browser, 7 Dec |
| Rank Math Analytics table (`https://wugweb.com/`) | 30 Aug to 3 Dec 2026 | SSH |
| PageSpeed (lab, not field) | 6 Dec 2026 | InsightWeb store |
| Ubersuggest connector | 7 Dec 2026 | 1 ranked keyword for wugweb.com (pos 110) |

Connectors that could not add data on 7 Dec: OpenSEO (no credits; its project has no Search Console link), OpenRush (no credits), Ahrefs (free plan, GSC reports need a paid plan).

## What was changed on test today

1. Search Console refreshed through InsightWeb for 17 Nov to 6 Dec; 20 to 25 Nov restored from Rank Math after the refresh emptied them. Nothing lost.
2. Site Kit Search Console property switched from `https://test.wugweb.com/` to `sc-domain:wugweb.com` (owner, 7 Dec). Backup: `~/aw-backups/insightweb-2026-12-07-sc-settings.json`. Days 2 to 6 Dec re-read.
3. Roles and scores recomputed.

Finding from step 2: the switch alone does not give "both". Site Kit still limits the read to test.wugweb.com pages. The stored 2 to 4 Dec totals are 231 impressions and 0 clicks; the same property in the browser shows 368 impressions and 9 clicks.

## Data audit (data:analyze checks)

| Check | Result |
|---|---|
| Search Console coverage | Mixed: up to 25 Nov is the live site (Rank Math), from 26 Nov is test only (Site Kit). 23 daily totals in the last 28 days; 14 Nov to 25 Nov partly empty. Windows cannot be compared. |
| GA4 | InsightWeb reads 0 organic sessions. Cause found: Site Kit filters GA4 to hostname test.wugweb.com, which had 60 sessions in 28 days and no organic ones. The property itself holds 413 sessions. |
| Bing | Fails "NotAuthorized" since about 1 Dec. |
| URL Inspection | Google quota; 147 pages not reached, 0 recorded indexed. Not a real index count. |
| Keyword table | 499 keywords. Intent and page type blank on all 499. P1 2, P2 1, P3 496: priority does not separate. 354 have no owner page. 4 flagged: product designer, design systems, product strategy (conflict), digital marketing agency (gap). |
| Rising terms | 129 unreviewed; top ones are noise ("nvidia share price", "best stroller travel systems", "google scholar"). |
| Backlinks | 3,252 rows; 2,800 from animalwrites.in (leftover from Animal Writes), so the link count is inflated. Next: goodfirms.co 208, revenuebase.ai 78, liza.ae 58, designrush.com 40. |
| Leftover tables | Seven `wp_aw_si_*` tables, 222 keywords, from Animal Writes. Must not go to production. Not changed. |
| AI answers | 0 of 15 prompts cited Wugweb (OpenSEO panel, 19 Nov). |

## GA4, read in the browser (9 Nov to 6 Dec 2026)

413 sessions, 379 active users, 696 views, engagement rate 25.67%, 0 key events.

| Channel | Sessions | Engagement rate |
|---|---|---|
| Direct | 207 | 17.39% |
| Referral | 124 | 14.52% |
| Organic Search | 63 | 71.43% |
| Organic Social | 9 | 33.33% |
| Unassigned | 7 | 14.29% |
| AI Assistant | 5 | 80% |
| Paid Search | 3 | 0% |

Top pages by views: home 266, /contact-us 29, /work 29, /services 24, /about 23, /thank-you/ 18, Aditya Birla Capital case study 17. Paths without a trailing slash are the live Astro site; paths with one are test. Organic search is small but the most engaged channel. Zero key events means no conversion is tracked: a contact form submit is not set as a key event.

## Search demand (InsightWeb store, 28 days to 5 Dec, mixed properties, see audit)

- ~~Location searches have no page: "ui ux web development agency in noida and greater noida, india", "best ui ux agency noida", "ui ux design agencies in delhi". They rank 1 to 2 on the live home page with no clicks.~~ Closed (owner, 19 Dec): no location pages; local searches go through the Google Business Profile.
- Blog near page one: video commerce (most impressions, about position 22 to 29, 0 clicks), measuring UX success ("ux metrics" at 15), user research post (16).
- Page one with no clicks, so the title and description need work: "b2b user research" 3.2, "emotional design" 3.2, accessibility queries about 4, "nomad vs supabase" 6.6.
- ~~Design systems post: test slug still says 2023; it ranks 61 to 78 for "best design systems".~~ Closed: slugs are fixed, no redirects (governance.md); the address returns 200 on test and wugweb.com (19 Dec).
- Trend (Rank Math monthly totals, live site): about 750 to 1,470 impressions a month through 2026, peak 2,506 in Aug 2026; clicks 16 to 42 a month.

## Before the production move

- ~~Two ranked blog addresses return 404 on test: `/blog/future-proofing-your-designs-the-top-10-design-systems-for-ux-ui-designers-in-2023/` (the only blog click in the window) and `/blog/when-ux-meets-cx-creating-seamless-experiences-for-users-and-customers/`. The house rule says no redirects for old addresses; the owner decides if these two are an exception. Verified 7 Dec: test 404, www 308.~~ Closed (owner, 7 Dec): let both 404, no redirect. Checked 19 Dec: the design systems address now returns 200 on both sites; the when-ux-meets-cx address returns 404 on both.
- ~~test.wugweb.com is in Google on its own (blog posts with impressions). After the move, test must be noindexed or locked so it does not compete with www.~~ Done: test sends `X-Robots-Tag: noindex, nofollow` (checked 19 Dec).
- ~~InsightWeb's site address is test.wugweb.com; it needs pointing at the live site after the move.~~ Done: `insightweb_drv_domain` is wugweb.com on test and on wugweb.com (checked 19 Dec).
- ~~Animal Writes tables and backlinks stay out of production.~~ Done 19 Dec (owner): the 7 empty `wwl_aw_*` tables on wugweb.com were dropped (backup of their structure `aw-tables-wugweb-20261219.sql`); test dropped its copies on 18 Dec.
- ~~PageSpeed lab, 6 Dec: home mobile 78 (LCP 2.52 s at the limit, TBT 623 ms), home desktop CLS 0.15 (over 0.1), /work/ mobile LCP 2.57 s.~~ Rechecked 19 Dec on wugweb.com (lab): home desktop CLS 0 (was 0.15, fixed), TBT 116 ms, LCP 0.7 s; home mobile LCP 2.6 s (was 2.52 s, still at the 2.5 s limit), TBT 418 ms (was 623 ms), CLS 0. `/work/` not rechecked (the tool audits a domain, not a page); mobile LCP stays the one open number.

## Pasted research, checked

The research supplied by the owner on 7 Dec is included above. Checked against the store: the two 404s, the Animal Writes tables (222) and links (2,800 of 3,252), the conflicts and gap, 129 rising terms, the PageSpeed figures and 0 of 15 AI prompts all match. Not re-verified: "245 marked exclude" (the action column shows 487 blank; the figure may come from the roles column) and the 1,286 impressions and 6 clicks, which were before today's refresh; the store now reads 838 query impressions.

## Approaches (brainstorming)

1. **Service account for Google (recommended).** InsightWeb already supports a Google service account (Settings, keys). It reads `sc-domain:wugweb.com` and GA4 517403901 with no Site Kit address filter, so it gets live and test together, which is "both". Cost: the owner creates a service account in Google Cloud and adds its email as a user in Search Console and GA4; the key is pasted into InsightWeb. About 15 minutes of owner work; no code.
2. **Keep Site Kit, move InsightWeb to production after go-live.** Once the WordPress site is the live wugweb.com, Site Kit's filter matches the live address. Cost: no test view, and nothing correct until after the move.
3. **Paid connector.** Add credits to OpenSEO and link its Search Console, then run the weekly check below. Cost: credits; data stays outside InsightWeb.

Recommendation: 1 now, then 3 only if a weekly report outside WordPress is wanted.

## Strategy verdicts (wugweb-strategy, Review mode)

| Piece | Verdict | Reason |
|---|---|---|
| Video commerce post | refresh | Most impressions, position 22 to 29, 0 clicks |
| Measuring UX success | refresh | "ux metrics" at 15, 153 impressions |
| Accessibility and emotional design posts | refresh (title and description only) | Page one, 0 clicks |
| Design systems post | refresh, owner picks slug | Dated title, ranks 61 to 78 |
| Location page (Noida, Delhi) | owner idea, parked "later" | 1 to 2 on home, no page |
| ~~Hiring terms owner page~~ | ~~owner to set~~ Done (owner, 18 Dec) | Home or a service page |

Rewrites go to wugweb-work as briefs; nothing written here.

## Weekly SEO check (seo-manager-agent)

Not set up. It needs OpenSEO's project linked to Search Console (link: app.openseo.so, project Wugweb, Search performance) and credits for rank tracking. When ready: every Monday 09:00 Asia/Kolkata, check wugweb.com (OpenSEO project `0f4a0053-2431-4ecb-a8fd-b7eebf0bdc29`).

## Owner questions

1. Create the Google service account (approach 1)?
2. Keep the two old blog addresses as an exception to "no redirects", or let them 404?
3. Which page owns the hiring terms: home or a service page?
4. Clear the noise rising terms and the Animal Writes tables and links on test?
5. Set the contact form submit as a GA4 key event?

## Demand by cluster (InsightWeb store, GSC query rows 17 Nov to 6 Dec 2026)

| Cluster | Keywords | Impressions | Share | Clicks | Avg position |
|---|---|---|---|---|---|
| Location (Noida, Delhi, India) | 25 | 190 | 22% | 1 | 2.2 |
| Video commerce | 27 | 192 | 22% | 0 | 29.3 |
| Other blog topics | 72 | 191 | 22% | 0 | 31.4 |
| UX metrics | 16 | 66 | 7% | 0 | 25.5 |
| Hiring (agency, company, firm) | 30 | 58 | 6% | 0 | 16.7 |
| Accessibility | 7 | 49 | 5% | 0 | 13.8 |
| User research | 12 | 43 | 5% | 0 | 14.0 |
| Design systems | 8 | 34 | 4% | 0 | 68.4 |
| Brand (Wugweb, Vedanshu) | 2 | 18 | 2% | 1 | 14.1 |

Position spread: 38 keywords at 1 to 3 (191 impressions), 53 at 4 to 10 (221), 13 at 11 to 20 (61), 95 at 21 or worse (368). Pages: blog 780 impressions and 1 click, site pages 315 and 2, case studies 10 and 0. Countries: United States 281, India 50, United Kingdom 45.

## Recommendations, in order

1. ~~**Fix measurement first (this week).** Service account for InsightWeb (reads live and test without the Site Kit filter); contact form submit as a GA4 key event. Without both, no later change can be judged.~~ Checked 19 Dec (InsightWeb session, read only, both sites): the owner says the Google side is set up, but no service account is saved in InsightWeb on test or wugweb.com (no option, no constant, no property id); GA4 still reads through Site Kit (test 45 rows, wugweb.com 47, runs ok 18 Dec). Still open: the owner pastes the JSON key under InsightWeb, Settings, Connections (or sets the file constant) with the GA4 property id, on each site. Status 19 Dec (checked): the contact form submit is done. In GA4 (property wugweb.com) `generate_lead`, `contact_email` and `contact_whatsapp` are starred as key events and receive data from the site's data stream; the theme pushes `wugweb_lead` after a real send, mapped to `generate_lead` by Tag Manager. The service account is not done, but the plugin supports it (InsightWeb 1.7.0 reads GA4 and Search Console with a Google service account when a key and a property id are set; a wp-config constant or a key pasted under InsightWeb, Settings, Connections; read-only scopes; a Test button). Neither site has one configured today (checked: no option, no constant), so it reads through Site Kit. To finish, the owner arranges the Google side: a service account with a JSON key, the Analytics Data API enabled, and the account's email added as Viewer on the GA4 property; the owner pastes the key, no agent does. An earlier note here said the plugin has no such setting; that was wrong. GA4 rows do exist in InsightWeb on wugweb.com (47 rows: organic to 16 Dec, referrers to 11 Dec), so the old "0 rows" no longer holds. Struck here (owner, 19 Dec): the InsightWeb session follows this up, not this session.
2. ~~**Win the location searches you already rank for.** 22% of impressions at position 2.2 with 1 click. The home title and description do not name Noida, Delhi or India; wugweb-work proposes a home title and description that do, inside the 60 and 140 to 160 limits. The parked location page becomes the second step if clicks stay low.~~ Superseded 19 Dec (owner, `docs/rulings.md`): no location pages, and the Home title and description now say "Digital Experience agency" with no places.
3. **Agency searches stay on home (revised 7 Dec).** Google already sends them to home: 31 keywords, 82 impressions, position 12.2; home title and focus already say "ui/ux design agency". Moving them to Experience would split one intent across two pages. Instead: a proof block on home (two or three case study links, client logos), and the Experience H1 ("Experience") names UI/UX design services. No careers page: job seeker demand is about 30 impressions and existing posts cover it.
4. **Fix page one posts with no clicks.** 53 keywords at 4 to 10 earn nothing: accessibility (4), emotional design (3.2), b2b user research (3.2), nomad vs supabase (6.6). Title and description rewrites only, through wugweb-work.
5. **Push the near misses into the top 10.** UX metrics (15 to 25) and user research (14 to 16): refresh body and internal links from the Experience service page.
6. **Decide on video commerce.** 22% of impressions but off the agency audience and 0 clicks. Verdict: keep as is, no investment; it does not reach buyers.
7. **Design systems post.** Refresh for 2026 and pick one address; today it sits at 68.
8. **Clean before the move.** Animal Writes tables and links off test, noise rising terms dismissed, test noindexed after the move, InsightWeb pointed at the live site. Status 19 Dec: no Animal Writes tables on test or wugweb.com (checked); the other parts (noise rising terms, InsightWeb pointed at the live site) were not re-checked.

Blog impressions come mostly from the United States while buyers searching for an agency are in India; blog refreshes earn reach, location and hiring pages earn leads.

## Rising and SERP data (InsightWeb store)

Sources: OpenSEO SERP positions 29 Nov 2026 (market India), Semrush volume 1 Dec, Google Keyword Planner volume Nov, Google Trends via SerpApi 1 to 3 Dec, rising lists 29 Nov to 3 Dec.

- **"ui ux design agency": 880 searches a month (Semrush), position 3 (OpenSEO, 29 Nov).** The most valuable term Wugweb holds. Home owns it; the move must keep its title, H1 and focus phrase. Position 3 to 1 is the largest single win available.
- **Rising list is mostly mislabelled.** 101 of 129 come from one OpenSEO paste (29 Nov) of agency terms, each marked "new guide". They are buyer searches that home already ranks for (most at 1 to 5); writing guides for them would compete with home. Action: mark as home owned, not new guides.
- **Noise to dismiss:** nvidia share price, best stroller travel systems, google scholar, operating systems, knowledge management systems, best seo tool, cadence design systems noida and stock (a company name, not the topic).
- **Digital marketing agency (40,500 a month, Semrush; Trends 137 against design systems 100):** broad, outside the UI/UX positioning, flagged as a gap. Recommendation: do not chase; strategy decides if the Growth service ever targets it.
- **Design systems signal is real:** "best design systems 2026" at 18.7, rising "design systems for claude design". Supports refreshing the design systems post for 2026 with an AI tools angle; one new post on design systems with AI is the only new post with a signal.
- **Location:** many Delhi and Noida terms at position 1 to 2 with few clicks; the results page likely shows a map pack above. Google Business Profile not checked (unvalidated).
- **Video commerce: 320 a month (Keyword Planner).** Real demand, wrong audience; keep, no investment.
- **External tracker (30 Nov):** "emotional design" and "b2b user research" at 1, matching Search Console at 3.2 with 0 clicks: the snippet is the problem.
- **Not worth chasing:** "web design agency" (82), "web designers" (121), "ui/ux web design services" (99).
