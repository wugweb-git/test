# wugweb.com SEO and analytics report, 29 Nov 2026

Window: last 28 days (about 1 to 28 Nov). Sources: Google Search Console (both properties, read in the signed-in browser), GA4 Pages and screens (read in the browser), OpenSEO's web app (GSC Insights, Prompt Tracking, Rank Tracking, Saved Keywords, Backlinks).

## 1. What I could and could not collect

| Source | Result |
|---|---|
| Search Console, `https://wugweb.com/` | Read: 115 queries, 1 page |
| Search Console, `https://www.wugweb.com/` | Read: 25 queries, 25 pages |
| GA4 (property 517403901), Pages and screens | Read: 101 pages, 614 views |
| OpenSEO web app | GSC Insights read; Prompt Tracking has 5 prompts; Rank Tracking, Saved Keywords empty; Backlinks and Site Audit have nothing loaded |
| Ahrefs connector | Refused: "Insufficient plan" |
| OpenRush connector (analytics, backlinks, domain) | Refused: 402, insufficient credits |
| OpenSEO connector (my session) | The Wugweb project is not linked to Search Console or GA4, so those calls returned "not connected". No site audits, no AI-visibility tracker set up |

So there is no backlink, authority or competitor data in this report. I did not use credit-costing calls, because OpenSEO says credits are low.

## 2. Search Console, two properties

| Property | Clicks | Impressions | CTR | Avg position |
|---|---|---|---|---|
| wugweb.com (root) | 16 | 1,188 | 1.3% | 6.1 |
| www.wugweb.com | 13 | 317 | 4.1% | 16.6 |
| Combined | 29 | 1,505 | 1.9% | n/a |

The numbers are summed by hand; the two properties can overlap on a query, so treat the combined row as approximate.

**The site is indexed under both addresses.** The root property reports only the home page. The www property reports 25 pages (blog, about, services, work, contact). Search impressions are split across the two, which weakens both. This is the biggest structural finding.

## 3. Queries

Top by impressions, root property:

| Query | Clicks | Impr | Position |
|---|---|---|---|
| ui ux web development agency in noida and greater noida, india | 0 | 108 | 1.0 |
| ui ux web development agency in delhi, india | 0 | 104 | 1.0 |
| ui ux web development agency in ghaziabad, india | 0 | 69 | 1.0 |
| ui ux design agencies in delhi | 1 | 36 | 2.2 |
| ui ux designer | 0 | 30 | 5.8 |
| wugweb | 1 | 29 | 7.8 |
| web design agency | 0 | 29 | 82.4 |
| best ui ux agency noida | 1 | 28 | 1.5 |

- Three long location queries show position 1.0 with zero clicks and 281 impressions. That pattern is unusual. I have not found the cause; check what Google shows for them before relying on the position.
- Brand searches ("wugweb") total about 56 impressions across both properties, with 5 clicks. Brand demand is small.
- "web design agency" averages position 82: effectively not ranking.

Queries at positions 5 to 20 with at least 3 impressions: 19 across both properties. Strongest: "ui ux designer" (30 impr, pos 5.8), "best ui ux agency" (22, pos 5.1), "ui ux design" (18, pos 6.1), "ux designer" (16, pos 5.8), "ux redesign agency" (16, pos 8.9).

## 4. Pages (www property)

| Page | Clicks | Impr | CTR | Position |
|---|---|---|---|---|
| / | 10 | 129 | 7.8% | 18.3 |
| /blog/top-10-design-systems-ux-ui-2026 | 0 | 97 | 0% | 21.0 |
| /about | 0 | 40 | 0% | 4.0 |
| /work/wugweb-kits-the-full-stack-infrastructure-for-multi-platform-design | 1 | 38 | 2.6% | 3.9 |
| /contact-us | 2 | 36 | 5.6% | 5.9 |
| /services | 0 | 35 | 0% | 3.1 |
| /blog | 0 | 15 | 0% | 5.8 |
| /work/rak-sme-scaling-the-tech-infrastructure-for-ras-al-khaimah�s-business-ecosystem | 0 | 12 | 0% | 7.8 |
| /work | 0 | 11 | 0% | 6.0 |
| /work/eekenlife-redefining-footwear-e-commerce-for-the-next-generation | 0 | 11 | 0% | 8.9 |
| /faq | 0 | 10 | 0% | 4.7 |
| /blog/10-a-hole-design-patterns | 0 | 10 | 0% | 7.2 |

The blog post on top design systems 2026 has 97 impressions at position 21 and no clicks: the best page to improve.

## 5. GA4

- 101 page paths, 614 views in total.
- Home page: 230 views (37%), 161 active users, 9 seconds average engagement.
- Next: /about 25, /contact-us 24, /work 20, /blog/ 15, /services 13.
- Trailing-slash variants are counted as separate pages (for example /contact-us 24 views and /contact-us/ 12; /services 13 and /services/ 12). The site answers on both forms, which splits the data.
- Key events and revenue are zero in the export for every page I read.
- Engagement is short: most pages are under 20 seconds, though /contact-us/ and /services/ show about 40 seconds.

## 6. AI visibility and other OpenSEO areas

- Prompt Tracking: 5 prompts (topic: brand strategy), brand mentions 0 of 5, owned citations 0 of 5, last run 19 Nov, next 4 Dec. A manual run is blocked by low credits.
- Rank Tracking: no tracked keywords. Saved Keywords: none. Backlinks: one past search (19 Nov), nothing loaded. Site Audit: none.

## 7. What InsightWeb on test.wugweb.com holds

127 keyword records, 133 position rows and 123 impression rows imported from these queries. The Search Console page figures and GA4 pages are not in it, because InsightWeb has no import for them.

## 8. Recommended next steps

1. Pick one canonical address (www or root) and 301 the other; submit one sitemap. Fix the trailing-slash duplicates the same way.
2. Improve the design-systems blog post and the "ui ux designer", "best ui ux agency" and "ui ux design" targets, which sit at positions 5 to 6.
3. Check the three position-1.0 location queries in Google before building on them.
4. Link Search Console and GA4 to the OpenSEO project (Integrations) so the connector can read them without browser scraping.
5. Add credits or a plan where wanted (OpenRush, Ahrefs) to get backlinks and authority data; none was available today.
