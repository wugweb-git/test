# Wugweb martech and adtech: findings and recommendations, 11 Dec 2026

~~Stack: WordPress (Hostinger, block theme wugweb-kits) on test.wugweb.com, to be promoted to wugweb.com. Notion runs the company. Product is mobile web and a PWA, no iOS app, so mobile UX is the priority.~~
~~Data: see data/snapshot-2026-12-11.md. Where today's connectors were blocked (OpenSEO and OpenRush out of credits, Ahrefs plan too low), numbers come from Notion's 7 Dec reads and are dated.~~

## ~~The result first~~

1. ~~**Measurement is the bottleneck, not content.** GA4 shows 0 key events in 28 days, 413 sessions, and Site Kit filters Search Console and GA4 to the test host. Until `generate_lead` is a key event on the live host, no ad, SEO or content decision can be tied to a lead.~~
2. ~~**Traffic quality is the second problem.** Of 413 sessions, 207 are Direct at 17% engaged and 124 are Referral at 15%. Singapore (200 users at 1%) and US (183 at 9%) look automated. Organic is 63 sessions at 71% engaged, AI assistants 5 at 80%. Real, engaged demand is small and mostly India, mostly mobile.~~
3. ~~**Authority is being eroded by spam links.** About 2,000 domains link with "premium seo links" and "pbn" anchors (Semrush 3 Dec). No disavow is filed. DR is 31 (Ahrefs), authority scores 2 to 4 elsewhere.~~
4. ~~**Search is winning the wrong way.** Local phrases rank 1 to 2 but earn about 1 click per 190 impressions. Snippet and mobile SERP appeal is the lever, not more rankings.~~

## ~~Two scorecards: website vs company~~

~~They overlap, but they answer different questions. Keep both in Notion, fed from different sources.~~

| ~~~~ | Website (wugweb.com, WordPress) | Company (Wugweb, Notion) |
|---|---|---|
| ~~Goal~~ | Turn the right visitors into enquiries | Win and deliver client work, build reputation |
| ~~Primary KPIs~~ | Qualified enquiries (`generate_lead`), enquiry rate by channel, engaged sessions (mobile first), organic clicks and CTR on agency phrases, Core Web Vitals on mobile, PWA installs | Pipeline value, win rate, sales cycle, revenue per client, retention, case study to enquiry attribution |
| ~~Secondary~~ | Scroll and content_read on case studies, WhatsApp and call taps, AI referral sessions, newsletter signups | Directory and review profiles (Clutch, DesignRush, GoodFirms), LinkedIn and Behance reach, subscription plan sales (Rs 95,000 a month plan), delivery timelines |
| ~~Overlap~~ | Lead source and lead quality, case study views, brand search volume | Same: lead source, case study that influenced the deal |
| ~~Source~~ | GA4, Search Console, Clarity, Hotjar, Fluent Forms | Notion CRM-style database, invoices, calendar |
| ~~Review cadence~~ | Weekly | Monthly |

~~The bridge is one lead record: every Fluent Forms enquiry should carry source, medium, campaign, landing page, device and consent state into a Notion Leads database. That single table makes both scorecards computable.~~

## ~~Priority 1: measurement and attribution (martech core)~~

1. ~~**Move InsightWeb and reporting to the live host.** Create the Google service account so reads are not filtered to test. Point Site Kit at the production property when the move happens. Owner decision pending.~~
2. ~~**Mark `generate_lead`, `contact_whatsapp`, `contact_email` as GA4 key events.** The tags exist in GTM v2; the events must be flagged. Add an internal traffic filter for team visits (Delhi/Noida skew).~~
3. ~~**Reconnect GTM on WordPress.** Notion 6 Dec: GTM-KV9JWXZ is not loading on test because the Site Kit Tag Manager module was dropped. Reconnect before go-live, then check every tag fires once. Keep RankWeb's "let trackers wait" off, since it breaks the Meta pixel.~~
4. ~~**Bot and spam filtering.** Block or segment Singapore and US low-engagement traffic in GA4 reporting (data filter or a bot-traffic exploration) so conversion rate is not diluted. Use Cloudflare bot rules, which you already run.~~
5. ~~**UTM governance.** One naming sheet (source, medium, campaign, content) in Notion, used for every ad, social post, directory profile and email. Today Direct is 50% of sessions, which usually means untagged campaigns.~~
6. ~~**Consent Mode v2.** The banner already offers Accept, Reject and Save. Verify Google consent signals (analytics_storage, ad_storage, ad_user_data, ad_personalization) are sent, so modelled conversions work. The DPDP duties start 13 May 2027, so also: one consent tool, remove unused pixels (you currently run Meta, Pinterest, OpenAI, Clarity, Hotjar, Amplitude, plus chat widgets tawk.to and Crisp). Keep one chat widget.~~
7. ~~**One test lead end to end.** Send an enquiry and a newsletter signup on the live host; confirm GA4 event, key event, Fluent Forms entry with real IP, and the Notion record.~~

## ~~Priority 2: adtech readiness~~

~~You have pixels (Meta dataset <meta-dataset-id>, Pinterest, OpenAI) but 0 recorded ad spend or ad platform connection in OpenRush, and Meta CAPI and the LinkedIn Insight Tag are not set up.~~

1. ~~**Do not spend before step 1 above is done.** There is no conversion signal to optimise on.~~
2. ~~**Server-side signal:** add Meta Conversions API (via GTM server container or a WordPress CAPI plugin) and deduplicate by event id with the pixel. Add the LinkedIn Insight Tag, since the buyer is B2B in India.~~
3. ~~**Audiences:** build retargeting pools from content_read (case studies at 75%+) and service-page viewers; exclude existing leads (Notion export or Fluent Forms list).~~
4. ~~**Search ads test:** small budget on exact agency phrases that already rank on organic and have snippets weak: "ui ux design agency in noida", "ui ux design agencies in delhi". Compare paid click to lead rate against organic to decide whether to fix snippets or buy the click. Create a Google Ads account (also unlocks Keyword Planner volumes).~~
5. ~~**Creative analytics:** Motion Creative Analytics is connected for Meta creative and competitor ad libraries. Use it for the first Meta creative brief once a Meta ad account is live (ad account <meta-ad-account-id>).~~
6. ~~**OpenAI ads pixel:** debug mode is on; switch it off at go-live.~~
7. ~~**Offline conversions:** log deals won in Notion with the originating click id so ad spend can be tied to revenue later.~~

## ~~Priority 3: mobile UX and the PWA~~

~~Mobile engages 59% vs desktop 24%, so mobile is where the lead is won.~~

1. ~~**Make the PWA real:** the fetched home shows Apple web-app meta tags but no manifest link, apple-touch-icon or service worker. Confirm in rendered source. Add manifest, 192/512 and maskable icons, apple-touch-icon, and a service worker with an offline page (the offline page is deferred in Notion; ship a minimal one).~~
2. ~~**Core Web Vitals on mobile:** LCP 2.5 s is at the limit, Speed Index 8.5 s is poor, Notion 6 Dec TBT 623 ms. Causes to attack: autoplay hero and per-service background videos (poster-first, load on interaction or Wi-Fi only), logo grid images, 601 ms of redirects (www and non-www hops, fix with one canonical host), unused JS 70 KB, and the third-party tag load (14 tags). Target LCP under 2.5 s, INP under 200 ms, CLS under 0.1 on 4G mid-range Android.~~
3. ~~**Thumb-first conversion:** keep WhatsApp and tap-to-call sticky; remove the duplicated "Let's Talk" header CTA; test a sticky "Get in touch" bar on case studies (the announcement bar and sticky CTA bar already stack, so test their collision).~~
4. ~~**PWA install funnel:** you already log PWA install prompt events; set installs as a GA4 event and report them. Prompt only after engagement, not on first view.~~
5. ~~**Data cost:** the 9.85 MB homepage video load noted in the September audit may still be a factor on test; measure signed-out at 375 px (your standing rule) and cap video per page.~~

## ~~Priority 4: SEO, technical and structured data~~

1. ~~**One canonical host (www)** with 301s: removes the redirect cost and the "root property sees only redirects" gap.~~
2. ~~**Home meta:** `og:type` is `article` on the home page; set to `website`. Title is 56 characters and passes the 60-character rule. Description should be 140 to 160 characters (it appears longer in the fetched view; verify the count).~~
3. ~~**Staging leak:** on test, nav links point to test.wugweb.com while canonical is www. Fine for staging, but after go-live noindex or password-protect test and confirm no links remain to it. Notion says noindex was lifted on test on 7 Dec; reinstate it after go-live to avoid duplicates.~~
4. ~~**Snippet work on page-one impressions:** accessibility, emotional design, b2b user research, Supabase posts and the local phrase landers (titles and descriptions) per Notion's recommendation 4. These are the cheapest clicks.~~
5. ~~**Disavow file** for the spam domains (needs a referring-domain export from Search Console Links, Semrush paid or Ahrefs). I can prepare it; you submit it.~~
6. ~~**Directory profiles:** Clutch, DesignRush and GoodFirms, since AI answers cite clutch.co most. Note directory referrals today engage at 0 to 4%, so treat them as trust and citation assets, not traffic.~~
7. ~~**Robots and AI crawlers:** the file has no AI-bot rules, which is consistent with your decision to allow search, citation and training bots. Check Cloudflare or Hostinger bot settings are not returning 403 to them.~~
8. ~~**Schema:** Notion reports one node per @id on 130 pages. Verify BlogPosting has a Person author and case studies have CreativeWork with Wugweb as creator, per your rules. No HowTo, no llms.txt.~~
9. ~~**Lead-gen content (buyer posts B1 to B3):** keep as briefed, publish after go-live; they convert interest rather than bring traffic.~~

## ~~Priority 5: content (updates before new)~~

- ~~Update: home title and description (Noida, Delhi, India with "ui ux design agency"), UX metrics and user research posts, design systems post for 2026, the 15 posts flagged for rewrite or removal.~~
- ~~New: buyer posts B1 to B3, a "design systems with AI" post, a location page only if home's location clicks stay low.~~
- ~~Fix: dashes in 43 items, 316 case-study image alts, 16 grey case-study cards. Grey cards on 107 of 134 pages hurt trust and likely engagement.~~
- ~~Do not chase "digital marketing agency" (40,500 searches a month, outside the UI/UX positioning) unless you decide Wugweb sells martech services under that name. Given martech and adtech are the core, this is an owner decision to revisit: your brand positioning may need a martech and adtech proposition page (see Priority 6).~~

## ~~Priority 6: positioning and pages (needs your decision)~~

~~The site is positioned as a UI/UX design agency, with Growth and Operations as two of six pillars. If martech and adtech are the core of the company, the site and its search targeting do not yet say so. Options:~~
- ~~Add a **Martech and adtech** service hub: tracking and analytics setup, consent and data governance, ad measurement and CAPI, lead pipeline automation, reporting dashboards.~~
- ~~Keep UI/UX as the entry offer and add martech as the retained service. Reuses the Growth pillar ("marketing automation", 2,400 searches, KD 77).~~
- ~~Proof first: you need two or three case studies that show tracking, attribution or ad outcomes. Today case studies are design-led.~~

## ~~New features and integrations to consider~~

- ~~Lead capture to Notion: Fluent Forms webhook to a Notion Leads database with UTM and consent fields.~~
- ~~Lead scoring and alerts: ActiveCampaign (connected plugin) for nurture and Leadfeeder (needs reconnect) for company-level visitor identification, subject to DPDP consent.~~
- ~~Quote or subscription calculator for the Rs 95,000 plan (page exists), with `begin_checkout`-style events.~~
- ~~A weekly dashboard (GA4 + Search Console + Notion leads) as an artifact, with website and company tabs.~~
- ~~AI visibility monitor: monthly fixed prompt panel, logged in InsightWeb. Needs credits on OpenSEO or Peec AI.~~
- ~~Server-side tagging on Cloudflare Workers (you have Cloudflare), to cut client JS and improve data recall.~~

## ~~WordPress theme, plugins and risks~~

~~From the build record (not a live wp-admin audit, which still needs doing):~~
- ~~Theme wugweb-kits 0.9.237 on test; Kits suite plugins InsightWeb 1.6.0, RankWeb 2.7.0, SourceWeb 0.8.0, Rank Math 1.0.283, Site Kit 1.193.0, Fluent Forms, an R2 offload plugin, and a must-use plugin that blocks all attachment deletes.~~
- ~~Risks: RankWeb ranks the first phrase and ignores the pillar flag (blog post wins shared phrases over service pages); RankWeb tracker-wait wrap breaks the Meta pixel; Site Kit property filtering; Animal Writes leftover data (2,800 backlink rows, 7 tables, 222 keywords) on test must not reach production; R2 `r2.dev` is throttled, so a custom domain (cdn.wugweb.com is in use for blog covers) must be confirmed for all media before go-live; 2,267 attachments with deletion blocked, so media bloat will grow.~~
- ~~To check live: plugin updates, PHP version, object cache, image formats, Rank Math Minify, and unused plugin JS on mobile.~~

## ~~Tone, quality and brand~~

- ~~Spelling: "Wugweb", never "WugWeb". British English, sentence case, no dashes, no hype words, no invented numbers (house rules). These rules are consistent in Notion but 43 items still carry dashes.~~
- ~~Voice skill has an empty corpus (Notion 10 Dec status): title and description rewrites are blocked until three unedited writing samples per mode are supplied. This blocks copy work more than any technical item.~~
- ~~Credibility: Kia partner conflict (Adneto vs EasyRewardz), Philips post spelled "Phillips" with uncredited images, claims on case studies need sources. Fix before pushing ads to those pages.~~

## ~~Notion reorganisation (proposal only, nothing changed)~~

~~Current state: Wugweb HQ holds Website, SEO, Digital Marketing, Skill Management System, Animal Writes, Kits product pages, Archive. Several pages describe the old Sanity/Astro/Cloudflare site (Health & Audits, SEO 14 Oct, Route inventory) and now conflict with the WordPress build.~~
~~Proposed structure:~~
1. ~~**Wugweb HQ > Website (WordPress)**: Overview, Build record, Pending, Release log, Health and audits (WordPress era only).~~
2. ~~**Martech and adtech**: Tracking plan, Consent and privacy, Ad accounts and pixels (names and IDs only, no keys), UTM sheet, Integrations map, Reports.~~
3. ~~**Leads (database)**: source, medium, campaign, landing page, device, consent, status, value, case study influenced.~~
4. ~~**KPIs (two views)**: Website and Company scorecards, weekly and monthly.~~
5. ~~**Content (database)**: topic, phrase, intent, owner page, status, refresh date.~~
6. ~~**Archive**: mark the Sanity/Astro-era pages as "superseded by WordPress" with the date, rather than deleting.~~
~~I will not edit Notion until you approve this structure.~~

## ~~Skills and plugins to use or add~~

~~Already installed and relevant: wugweb-seo, wugweb-strategy, wugweb-work, wugweb-voice, wugweb-brand-os, wugweb-kits, wugweb-engineer, wp-dev-skills (wp-plugin-audit, wp-structured-data, wp-admin-browser), analytics-skills (traffic-change-diagnosis, channel-and-funnel-quality, event-schema-author), marketing (campaign-plan, performance-report), searchfit-seo, rampstack-seo, seo-skills, leadfeeder, activecampaign, social-media-skills (pinterest, linkedin, reddit), aeotester, brand-voice.~~
~~Gaps worth adding: a GA4/GTM tracking-plan skill (event schema is covered by analytics-skills), a consent and privacy compliance check for DPDP (a compliance-check skill exists), ad creative and paid media skills for Meta, Google and LinkedIn, a server-side tagging skill, and a WordPress performance skill. Connectors to add or fix: Google Ads, Meta Ads, LinkedIn Ads, Bing Webmaster, Semrush loaded into this chat, Leadfeeder and PostHog reconnect, WordPress admin access (the WordPress.com connector is for WordPress.com sites only, so a self-hosted Hostinger site needs wp-admin through the browser).~~

## ~~How I can help next~~

1. ~~Build the tracking plan and Notion Leads schema, then a GA4 key-event and GTM verification checklist.~~
2. ~~Run a live signed-out mobile audit (375 px) of the top 10 pages via browser, including PWA and CWV.~~
3. ~~Draft the disavow file and directory-profile plan.~~
4. ~~Draft the martech and adtech service hub outline and proof needs.~~
5. ~~Create the weekly website dashboard and monthly company scorecard.~~
6. ~~Schedule a weekly check (Monday 09:00 IST) once OpenSEO or OpenRush credits and links are restored.~~
7. ~~Plan paid tests with budgets and stop rules, once conversion tracking is verified.~~

## ~~Connecting to Claude Code and other Claude features~~

- ~~**Claude Code (CC):** keep this work in the wugweb-git/test repo so skills, docs/pending.md and docs/briefs live with the code. Add a `docs/martech/` folder with these files, and a CLAUDE.md or AGENTS.md pointing to them. CC then handles theme and plugin changes, tests and git, while this chat handles research, Notion and reports.~~
- ~~**Scheduled tasks:** weekly SEO and tracking health check; monthly AI-answers prompt panel and company scorecard.~~
- ~~**Skills:** load the Wugweb skills each session; propose a new `wugweb-martech` skill that holds the tracking plan, UTM rules, consent rules and the two scorecards, so every session reads the same source.~~
- ~~**Notion connector:** Leads and KPI databases updated by agents after your approval.~~
- ~~**Chrome and computer use:** read wp-admin plugin lists, GA4 and Search Console UIs, Bing Webmaster and Pinterest/Meta ad managers where there is no connector.~~
- ~~**Artifacts:** a living dashboard and a one-page tracking plan to share with collaborators.~~

## ~~Open decisions for you~~

1. ~~Local repo path for the martech folder (no folder is connected to this session yet).~~
2. ~~Is "digital marketing agency / martech and adtech" now a positioning change for the site, or does UI/UX stay the headline?~~
3. ~~Live host and move date, and whether GA4 and Search Console should switch to the production property now.~~
4. ~~Credits: add OpenSEO or OpenRush credits, or pick one paid suite (Notion's own plan says free core plus at most one paid suite).~~
5. ~~Approve the Notion restructure above.~~
