# Item 4: Unsourced numbers

**Closed, 18 Dec 2026.** Resolved (owner, 18 Dec 2026).

~~Read-only check on test.wugweb.com, 7 Dec 2026.~~

## ~~About and Services counts (live pages, visible text)~~

| ~~Page~~ | Stat shown | Current text on test | Pending note said |
|---|---|---|---|
| ~~/about/ and /services/~~ | Years | "6 +" "Years of experience" | "6+ years" (matches) |
| ~~/about/ and /services/~~ | Projects | "47 +" "Projects delivered" | not in the pending note |
| ~~/about/ and /services/~~ | Industries | "44 +" "Industries served" | "45+ industries" (changed: 44 now) |
| ~~/about/ and /services/~~ | Brands | "112 +" "Brands transformed" | "112+ brands" (matches) |
| ~~anywhere on test~~ | "Forty-four" | not found in visible text | "Forty-four industries" (changed: not on test now) |

~~Stat cards are `wugweb/stat-card` blocks in the saved patterns `stats-counter-dark` (ID 662, draft) and `stats-counter-light-services` (ID 663, published) and `values-section` (ID 664, draft). The 6+ value is the `eyebrow` attribute.~~

~~Sources in the repo and site:~~
- ~~47 projects: 47 published case studies on test. Sourced by count.~~
- ~~44 industries: 44 industry terms on test, all used by case studies. Sourced by count.~~
- ~~112 brands: no source. The client taxonomy has 134 terms, 48 used by posts. Nothing gives 112. The 112 is not in the repo docs.~~
- ~~6 years: the About page says "shipping worldwide since 2020". 2026 minus 2020 is 6. No founding document in the repo, so it rests on the About claim.~~

~~Proposed narrowing edits (current to proposed):~~
- ~~"112 +" Brands transformed to remove the stat card (no source), or to the sourced count of 48 if the owner wants a count (48 client terms used). Owner decides.~~
- ~~"44 +" Industries served: keep (sourced). Pending said 45, so confirm the owner wants 44.~~
- ~~"47 +" Projects delivered: keep (sourced).~~
- ~~"6 +" Years: keep, cite "since 2020" in the copy.~~

~~Owner questions:~~
- ~~112 brands: remove, or replace with 48 (sourced), or give a source?~~
- ~~44 industries: keep 44 (current text)?~~
- ~~6 years: keep on the basis of "since 2020"?~~

## ~~Service hero stats (services pages)~~

~~Live URLs are under /services/ (the root paths return 404). Stats are in `wugweb-kits/inc/core/includes/service-data.json`, and the Experience figure is in its body text.~~

| ~~Page~~ | Stat on test | Repo source |
|---|---|---|
| ~~/services/strategy/~~ | 70% "of transformations fail without clear strategy" | none in repo or docs |
| ~~/services/brand/~~ | 306% "higher lifetime value for emotionally connected brands"; 71% "boost in customer advocacy" | none |
| ~~/services/experience/~~ | "$1 to $100" ROI "for every dollar invested in UX" (body text; service-data stats empty) | none |
| ~~/services/engineering/~~ | 50ms "to form an opinion about your website" | none |
| ~~/services/growth/~~ | 451% "more qualified leads with marketing automation"; 8% "boost in sales productivity" | none |
| ~~/services/operations/~~ | 0 "unplanned downtime with proactive monitoring" | none |

~~Non-sourced stats are the six figures above. The non-percentage stats (5 disciplines, 5 framework phases, 24/7) are descriptive counts of the framework, not market claims, and are not in the pending list.~~

~~Proposed narrowing edits (current to proposed):~~
- ~~Strategy: "70%" stat line to removed.~~
- ~~Brand: "306%" and "71%" stat lines to removed.~~
- ~~Experience: "Every $1 invested in UX can return up to $100" to removed (keep the copy without the figure).~~
- ~~Engineering: "50ms" stat line to removed.~~
- ~~Growth: "451%" and "8%" stat lines to removed.~~
- ~~Operations: "0 unplanned downtime" stat line to removed.~~

~~Exact one-step action (after a yes per number): edit the stat items in `service-data.json` and the Experience body text, shown to the owner first.~~

~~Owner questions (one per number):~~
1. ~~Strategy 70%: source it, or remove?~~
2. ~~Brand 306%: source it, or remove?~~
3. ~~Brand 71%: source it, or remove?~~
4. ~~Experience $1 to $100: source it, or remove?~~
5. ~~Engineering 50ms: source it, or remove?~~
6. ~~Growth 451%: source it, or remove?~~
7. ~~Growth 8%: source it, or remove?~~
8. ~~Operations 0 unplanned downtime: source it, or remove?~~

~~Status: verified (current text). Pending figures for "45+" and "Forty-four" are changed-since-pending.~~
