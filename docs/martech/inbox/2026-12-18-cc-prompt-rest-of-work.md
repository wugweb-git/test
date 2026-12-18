# CC prompt: rest of the page SEO work, test only

Status, 18 Dec 2026: done. Every title write and the five earlier writes are in the governance table; `2026-12-18-sitemap-check.md` exists; 18 of the 22 rendered titles equal the v2 file (checked 19 Dec); the other 4 were changed later on purpose: Home (owner, 19 Dec) and About, Contact and Reviews (owner, 18 Dec: title carries the focus keyphrase). Those writes are in the governance table.

~~Read `governance.md`, `AGENTS.md` and `docs/pending.md` first. Work on test.wugweb.com only. Production is read only. Do only what is listed here. Anything else you notice, report in one line and do not act on it. Do not apply og:type, home FAQPage or SVG title changes (old steps 4, 5, 6). Do not edit Notion. Do not touch `docs/wugweb_site/` or the Framer files.~~

~~Source of truth: `docs/martech/inbox/2026-12-18-wugweb-page-seo-v2.csv` (column final_title_rendered). Each title already ends with " | Wugweb" and must render exactly as stored, 50 to 60 characters.~~

## ~~1. Titles still to apply (14)~~

~~Re-fetch each live page with a cache-buster first. Compare before writing. Skip any page already equal to v2.~~

~~Rank Math `rank_math_title`:~~
- ~~/faq: FAQs: UI/UX design services, timelines and pricing | Wugweb~~
- ~~/subscription: Digital design subscription with a senior team | Wugweb~~
- ~~/industries: Industries: finance, SaaS, ecommerce and logistics | Wugweb~~
- ~~/impact: Our work for society: design for social impact | Wugweb~~
- ~~/reviews: Client reviews on verified platforms and sites | Wugweb (replaces the 45 character interim title)~~
- ~~/terms-of-use: Terms of use: rules for our website and services | Wugweb~~
- ~~/privacy-policy: Privacy policy: how we handle your personal data | Wugweb~~
- ~~/cookie-policy: Cookie policy: how we use cookies on this website | Wugweb~~
- ~~/refund-policy: Refund and cancellation policy for our services | Wugweb~~
- ~~/sitemap: Sitemap: all pages, services and case studies | Wugweb~~

~~Service SEO map read by `wugweb-kits/inc/core/includes/service-seo-sync.php` (edit the map, not the page editor, which is overwritten):~~
- ~~/services: Strategy, design and technology services for brands | Wugweb~~
- ~~/services/strategy: Business and product strategy consulting services | Wugweb~~
- ~~/services/brand: Brand strategy, identity and visual design services | Wugweb~~
- ~~/services/growth: Growth, MarTech and marketing automation services | Wugweb~~

~~Before writing: back up the touched values on the server, named `seo-titles-test-20261218` (the same name pattern as governance). Use the least destructive method. If you write to the database directly, add a row for each write to the "Direct database writes by agents" table in `governance.md`.~~

## ~~2. Log the earlier writes~~

~~Add rows to that governance table for the five Rank Math title writes already made on 18 Dec (Home 17, About 18, Contact, Blog, Reviews). Use the existing backup name if one exists. If none exists, say so in the row and do not invent one.~~

## ~~3. Sitemap check (read only)~~

~~Compare the production sitemaps (107 posts, 19 case studies, 19 pages) with the production database counts, read only. Then find why test's sitemaps list 5 posts and 0 case studies. Do not change anything. Write findings to `docs/martech/inbox/2026-12-18-sitemap-check.md`. No server addresses, user names or IDs in it.~~

## ~~4. After the changes~~

1. ~~Fetch all 22 pages: each returns 200 and the rendered `<title>` equals v2 exactly (characters 50 to 60). List any mismatch.~~
2. ~~Purge the site cache, then Cloudflare (Purge Everything), or wait an hour. Record which.~~
3. ~~Record the change in `docs/pending.md`.~~
4. ~~Commit and push `docs/martech/recommendations-2026-12-18.md`, `docs/martech/data/snapshot-2026-12-18.md`, the inbox files and your changes, in separate commits. Leave the 11 Dec martech files alone. Repo is public: no passwords, keys, tokens, server addresses, user names or account IDs in anything you commit.~~

## ~~5. Report~~

~~Short: titles applied (with before and after), pages still not at v2, the sitemap finding, the commits, and anything noticed but not touched.~~
