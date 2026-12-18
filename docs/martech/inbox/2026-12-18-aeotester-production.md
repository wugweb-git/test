# AEOTester read-only audit of production wugweb.com, 18 Dec 2026

**Status, checked 19 Dec 2026 on wugweb.com (read only):** ~~(1) `/cdn-cgi/l/email-protection`: 0 links in the HTML of 10 key pages; the address itself returns 404, as expected for a removed link. Done.~~ ~~(2) Empty alt: 0 images lack the attribute; 51 carry `alt=""` on the 10 pages (tool logos, service card covers, client logos).~~ Validated on test, 19 Dec: tool logos sit beside their visible names (Figma, Notion, Slack and so on), card covers sit beside their titles, and the showcase backgrounds are decorative; empty alt is correct for each group and matches the governance rule. Closed, nothing changed. (3) Markdown for Agents: `Accept: text/markdown` returns `text/markdown` on the home, services, strategy, blog and contact pages of wugweb.com, but HTML on `/work/` and `/about/` (and `/work/` on test). Cloudflare's "Markdown for Agents" produces it at the edge (the theme has no Accept handler), so it is a Cloudflare setting, not a theme fix; open. ~~(4) Content-Signal: owner decision, 19 Dec: allow all.~~ Added to the theme's robots.txt filter (`inc/seo-engine.php`, b91c75d): `Content-Signal: search=yes, ai-input=yes, ai-train=yes`. Live on test; wugweb.com gets it in the final sync. ~~(5) Author signals: posts carry a `Person` author; case studies and pages carry none by the owner's schema rule, so not changed.~~

Sample of 12 pages, one per template. Score 118 of 127 (93%). Run read only; nothing was changed.

# AEOTester report

Generated 2026-12-17 by the [AEOTester](https://aeotester.com/?utm_source=plugin&utm_medium=report) plugin, rubric v1.2.0.

| | |
|---|---|
| Live site | https://wugweb.com |
| Audited | 10 page(s): a sample, one page per template, from 208 URLs found |

> Sampled 10 page(s), one per template (homepage, top-level pages, and a listing plus an item from each section), from 208 URLs found. Use --pages N to change the sample size or --all to audit every page.

> 1 URL(s) could not be fetched or returned an error.

> Fetched live from https://wugweb.com with the user agent "Mozilla/5.0 (compatible; AEOTester-Audit/0.2; +https://github.com/shapito27/aeotester-site-audit)".

<details><summary>Pages in the sample</summary>

| Page | Stands in for |
|---|---|
| https://wugweb.com/ | homepage |
| https://wugweb.com/services/ | section listing /services/ |
| https://wugweb.com/services/strategy/ | section item /services/ |
| https://wugweb.com/work/ | section listing /work/ |
| https://wugweb.com/work/inkompass-cultivating-global-talent-for-a-smoke-free-future/ | section item /work/ |
| https://wugweb.com/blog/ | section listing /blog/ |
| https://wugweb.com/blog/redesign-or-rebuild-how-to-choose-for-your-product/ | section item /blog/ |
| https://wugweb.com/about/ | static page |
| https://wugweb.com/contact-us/ | static page |
| https://wugweb.com/terms-of-use/ | static page |

</details>

## Summary

**Score: 118 / 127 (93%) - Ready for AI**

6 points do not apply to this site and are left out of the total (max 133).

| Category | Score |
|---|---:|
| AI crawler access | 18 / 18 |
| Crawlability and indexing | 17 / 18 |
| Structured data | 19.7 / 20 |
| Meta and social tags | 21.4 / 22 |
| Content structure and quality | 31.8 / 36 |
| Agent readiness | 10.6 / 13 (6 pts n/a) |

## Issues by points lost

### FAIL Markdown for Agents - 0.6 / 3 (-2.4)

`agent-readiness.markdown` | assisted

No Markdown representation for agents: "Accept: text/markdown" returns HTML

- A request with "Accept: text/markdown" got text/html; charset=utf-8 (HTTP 200) and no working markdown alternate is advertised - `https://wugweb.com/:3`, `https://wugweb.com/services/:3`, `https://wugweb.com/services/strategy/:3`, `https://wugweb.com/work/:3`, `https://wugweb.com/blog/:3` and 3 more
- Pages losing points: 8 of 10

Fix: Answer "Accept: text/markdown" with a Markdown version and Content-Type: text/markdown (Cloudflare offers this as "Markdown for Agents", or use edge middleware), and advertise it with <link rel="alternate" type="text/markdown" href="..."> or a Link header.

### WARN Author Signals - 2.8 / 5 (-2.2)

`content.author` | assisted

author link + 4/5 trust signals. Missing: author attribution

- No author attribution (JSON-LD author, meta name="author" or byline) - `https://wugweb.com/:3`, `https://wugweb.com/services/:3`, `https://wugweb.com/services/strategy/:3`, `https://wugweb.com/work/:3`, `https://wugweb.com/work/inkompass-cultivating-global-talent-for-a-smoke-free-future/:3` and 3 more
- No expertise signals (credentials, job title, years of experience) near the author or in the page text - `https://wugweb.com/services/:145`, `https://wugweb.com/services/strategy/:153`, `https://wugweb.com/blog/:140`, `https://wugweb.com/blog/redesign-or-rebuild-how-to-choose-for-your-product/:147`, `https://wugweb.com/contact-us/:140` and 1 more
- Pages losing points: 10 of 10

Fix: Add author attribution: a JSON-LD Person as the Article author, or <meta name="author">

### WARN Image Alt Text - 3.5 / 5 (-1.5)

`content.image-alt` | assisted

4/6 images have alt text

- <img src="https://cdn.wugweb.com/assets/brand/Laptop.png"> has empty alt text - `https://wugweb.com/:269`, `https://wugweb.com/services/:641`, `https://wugweb.com/services/strategy/:998`, `https://wugweb.com/work/:290`, `https://wugweb.com/work/inkompass-cultivating-global-talent-for-a-smoke-free-future/:265` and 4 more
- <img src="https://cdn.wugweb.com/assets/brand/Mobile.png"> has empty alt text - `https://wugweb.com/:269`, `https://wugweb.com/services/:641`, `https://wugweb.com/services/strategy/:998`, `https://wugweb.com/work/:290`, `https://wugweb.com/work/inkompass-cultivating-global-talent-for-a-smoke-free-future/:265` and 4 more
- <img src="https://cdn.wugweb.com/wp-content/uploads/2026/12/5Yxc9WrWCOTeL6aVSKkJDqpWdm0.webp"> has empty alt text - `https://wugweb.com/services/:189`
- <img src="https://cdn.wugweb.com/assets/tools/figma.svg"> has empty alt text - `https://wugweb.com/services/:226`, `https://wugweb.com/about/:332`
- <img src="https://cdn.wugweb.com/assets/tools/notion.svg"> has empty alt text - `https://wugweb.com/services/:227`, `https://wugweb.com/services/strategy/:905`, `https://wugweb.com/about/:333`
- <img src="https://cdn.wugweb.com/assets/logos/colour/collaboration-and-productivity/slack.png"> has empty alt text - `https://wugweb.com/services/:228`, `https://wugweb.com/about/:334`
- <img src="https://cdn.wugweb.com/assets/tools/x.svg"> has empty alt text - `https://wugweb.com/services/:229`
- <img src="https://cdn.wugweb.com/assets/tools/zapier.svg"> has empty alt text - `https://wugweb.com/services/:230`, `https://wugweb.com/about/:338`
- ...and 61 more finding(s)
- Pages losing points: 6 of 10

Fix: Add descriptive alt text to 30 image(s). For purely decorative images use alt="" together with role="presentation" (or aria-hidden="true").

### WARN HTTP Behavior - 2 / 3 (-1)

`crawlability.http-behavior` | assisted

1 page did not return HTTP 200 (https://wugweb.com/cdn-cgi/l/email-protection answers 404)

- Page is served with HTTP 404 instead of 200 - `https://wugweb.com/cdn-cgi/l/email-protection`

Fix: fix or remove links and sitemap entries that point at pages returning errors.

## Advice (no points)

Worth knowing, but not scored: these can be deliberate choices.

### Content Signals

`ai-access.content-signals`

- robots.txt has no Content-Signal line - `https://wugweb.com/robots.txt:1`

Suggestion: Add a line such as "Content-Signal: search=yes, ai-input=yes, ai-train=no" to robots.txt to state how AI may use your content (the yes/no values are your policy choice). See https://contentsignals.org/

### Markdown for Agents

`agent-readiness.markdown`

- Optional: also answer "Accept: text/markdown" requests with the Markdown copy (Cloudflare "Markdown for Agents", or edge middleware serving the .md file). Markdown copy https://wugweb.com/work/inkompass-cultivating-global-talent-for-a-smoke-free-future/md/ works; a request with "Accept: text/markdown" got text/html; charset=utf-8 (HTTP 200) - `https://wugweb.com/work/inkompass-cultivating-global-talent-for-a-smoke-free-future/:58`
- Optional: also answer "Accept: text/markdown" requests with the Markdown copy (Cloudflare "Markdown for Agents", or edge middleware serving the .md file). Markdown copy https://wugweb.com/blog/redesign-or-rebuild-how-to-choose-for-your-product/md/ works; a request with "Accept: text/markdown" got text/html; charset=utf-8 (HTTP 200) - `https://wugweb.com/blog/redesign-or-rebuild-how-to-choose-for-your-product/:66`

## All checks

| Check | Status | Score | Fix |
|---|---|---:|---|
| AI Bot Crawlability | PASS | 12 / 12 | auto-fix |
| llms.txt Detection | PASS | 6 / 6 | auto-fix |
| Content Signals | ADVICE | not scored | auto-fix |
| Indexability | PASS | 8 / 8 | auto-fix |
| Sitemap Detection | PASS | 5 / 5 | auto-fix |
| SSL / HTTPS | PASS | 2 / 2 | assisted |
| HTTP Behavior | WARN | 2 / 3 | assisted |
| Structured Data | PASS | 14.7 / 15 | auto-fix |
| Schema Validation | PASS | 5 / 5 | auto-fix |
| Meta Title | PASS | 4.4 / 5 | auto-fix |
| Meta Description | PASS | 5 / 5 | auto-fix |
| Open Graph | PASS | 3 / 3 | auto-fix |
| Twitter Cards | PASS | 3 / 3 | auto-fix |
| Language Tags | PASS | 3 / 3 | auto-fix |
| Mobile Friendly | PASS | 3 / 3 | auto-fix |
| Semantic Headings | PASS | 8 / 8 | auto-fix |
| Content Quality | PASS | 4.9 / 5 | assisted |
| Content Freshness | PASS | 4.8 / 5 | assisted |
| Author Signals | WARN | 2.8 / 5 | assisted |
| Image Alt Text | WARN | 3.5 / 5 | assisted |
| Internal Linking | PASS | 3.8 / 4 | assisted |
| Accessibility | PASS | 4 / 4 | auto-fix |
| Server-Rendered Content | PASS | 6 / 6 | assisted |
| Markdown for Agents | FAIL | 0.6 / 3 | assisted |
| Agent-Usable Controls | PASS | 4 / 4 | assisted |
| Agent Protocol Discovery | N/A | - | assisted |

## Notes

- Scores come from the live site as a crawler sees it: the HTML the server sends, before any JavaScript runs. Checks marked "inconclusive" could not be read (blocked, rate limited or timed out) and were not scored down.
- To fix issues, open the site's code in your coding agent (Claude Code, Codex) and run the AEOTester fix skill (`/aeotester:fix` in Claude Code) there. It shows a diff and asks before writing anything.

---

Check a live URL: https://aeotester.com/?utm_source=plugin&utm_medium=report
