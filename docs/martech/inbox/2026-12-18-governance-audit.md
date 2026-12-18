# governance.md audit, 18 Dec 2026

~~Read only. governance.md was read in full (239 lines) and checked against what was verified on test on 18 Dec. Nothing in governance.md was changed. Proposed wording is for the owner to approve, then CC applies it.~~

## ~~A. Wrong or stale (facts verified on 18 Dec)~~

| ~~#~~ | Where | What it says | What is true | Proposed fix |
|---|---|---|---|---|
| ~~A1~~ | After any change | Purge Cloudflare "Purge Everything" | Test and production share one Cloudflare zone, so Purge Everything also clears production's cache. The owner purged by hostname for test only on 18 Dec | "Purge by hostname for the site you changed. Never Purge Everything." |
| ~~A2~~ | Direct database writes: summary line | "48 writes in all, to 34 records: 19 pages, 14 saved patterns and 1 FAQ field", and a heading naming "heroes and Services FAQ" | The table now holds 33 rows covering titles, FAQ, term fields (75), R2 links (300 values), sourceweb and page meta removals, client merges and Screen Options | Recount from the table, and retitle the heading to "by agents, 17 and 18 Dec" |
| ~~A3~~ | Changes outside WordPress: "211 hooks in all" | The table rows add up to 81 (12 + 2 + 29 + 6 + 5 + 22 + 5) | 211 is not reconciled with the table (22 block styles are not hooks) | Recount, or say what the 211 includes |

## ~~B. Needs an owner ruling (governance and reality disagree)~~

| ~~#~~ | Topic | The gap | Options |
|---|---|---|---|
| ~~B1~~ | Title suffix (SEO fields table) | It says " \| Wugweb" is added only when the title does not name Wugweb and the total fits in 60. CC checked on 18 Dec: Rank Math's template always adds it to pages with no title of their own, with no length check. A custom SEO title renders exactly as stored, so stored titles carry their own suffix. The theme adds it only on term archives, and only if the total is 60 or fewer | (1) Correct the text to match. (2) Change the behaviour so the site never exceeds 60 |
| ~~B2~~ | Home FAQ vs the SEO skill | Governance keeps 5 questions in the Home FAQPage schema, hidden on the page. The `wugweb-seo` skill allows FAQPage only where the page shows the questions. Governance wins, but the conflict is not written down | Add one line saying the Home exception is deliberate |
| ~~B3~~ | Public repo rule vs the repo | "Never put passwords, keys, tokens, server addresses or account IDs in this repo. It is public." The repo holds the hosting account name in backup paths (8 files), two Meta account IDs in the 11 Dec recommendations, and `docs/session-files-2026-12-18/` with full page HTML copies | Owner said on 18 Dec the session files stay. Replace the IDs in the working tree after Notion; git history keeps them |
| ~~B4~~ | Notion step in "After any change" | Agents must also post owner-facing items on the Notion build record. The martech chat works under "Notion only when asked" | Add: "The martech chat edits Notion only when the owner asks" |

## ~~C. Missing rules worth adding~~

1. ~~**Scan before committing.** Before committing files to the public repo, scan them for keys, tokens, server addresses, user names, account IDs and personal email addresses. (The 18 Dec commit prompt already does this.)~~
2. ~~**Prompts to agents start with "do only what is listed".** CC removed the FAQ sample questions on 18 Dec when it was told only to report the risk.~~
3. ~~**Sitemap.** Record that test's sitemaps are short because 101 posts and all 19 case studies carry production canonicals copied with the content (owner, 18 Dec: left as it is).~~
4. ~~**Database-write log scope.** It now covers anything an agent writes outside the editor, not only heroes and FAQ.~~
5. ~~**`docs/session-files-2026-12-18/`.** Record the owner decision (keep) so the next audit does not flag it as a surprise.~~

## ~~D. Checked and fine~~
- ~~Test is noindex and has no tracking; production live since 11 Dec; production indexed.~~
- ~~50 to 60 title and 140 to 160 description rules match what is live (22 of 22 titles on 18 Dec; 4 changed later by the owner).~~
- ~~No redirects for old or Framer addresses; consistent with the 404 behaviour.~~
- ~~Skills section sits under Owner decisions and says governance wins.~~
- ~~Home FAQ, service-data.json exception and the docs folder rule are recorded with dates.~~
