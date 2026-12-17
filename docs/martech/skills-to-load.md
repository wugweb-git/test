# Skills to load for Wugweb martech and adtech work

Owner asked on 18 Dec 2026 for these to be used in every martech session. Rule: load the skill that matches the task before starting it, say which one, and follow it. Never all 18 at once. Where a skill disagrees with `governance.md`, `AGENTS.md` or the Wugweb skills, the Wugweb rules win.

## Always, for any page the visitor sees
| Skill | Use it for | Limit |
|---|---|---|
| `wugweb-seo` | titles, descriptions, schema, robots, canonical, reports | Returns constraints and findings, never copy. Its "60 or fewer" title rule is the older one: governance says 50 to 60 as rendered |
| `wugweb-voice` | any wording a visitor reads | Corpus is empty: every wording is a proposal, confidence low, owner approves |
| `wugweb-kits` | tokens, layout, 44px targets, one yellow action | Facts only |
| `ui-consistency:finding-patterns` | before any change to what visitors see: size the work, find how the project already does it | New page or refactor runs the whole phase; one region uses `adjusting` |

## By task
| Task | Skill | What it does here |
|---|---|---|
| Why a well-optimised page does not rank | `seo-skills:seo-sxo` | Reads the live results, finds the page type Google rewards, flags a page-type mismatch that on-page edits cannot fix. Costs SE Ranking credits; use lite mode first |
| Long-tail and question phrases | `seo-skills:seo-keyword-niche` | Mining and clustering. Programmatic gates apply if 50 or more pages are templated. Needs SE Ranking |
| Site-wide SEO review | `marketing:seo-audit` | Keyword, on-page, gap and technical sections. Title and description limits in it (50 to 60, 150 to 160) are looser than ours: use governance (140 to 160) |
| AI answer readiness | `aeotester:audit` | Read-only. Never run `aeotester:fix` here: it edits files |
| Internal links | `searchfit-seo:internal-linking` | Orphans, dead ends, anchors. Link rules in `wugweb-seo` win (one up, two or three across, case studies link up to their service only) |
| Content programme | `rampstack-seo:content-strategy`, `wugweb-strategy` | Pillars, formats, calendar, governance. `wugweb-strategy` decides what to publish |
| Campaigns | `marketing:campaign-plan` | Objective, audience, message, channel, measure. Needs a goal, audience, timeline and budget range from the owner |
| Channel and lead quality | `analytics-skills:channel-and-funnel-quality` | Volume, engagement, conversion matrix; vanity traffic fingerprints. Use after GA4 is pulled from production, not on the 7 Dec numbers alone |
| Analysis of exported data | `data:analyze` | CSV exports from GA4, Search Console and Fluent Forms |
| Research from interviews, tickets, reviews | `ux-superpowers:research-intake` | Qualitative only |
| Write-ups to keep | `anthropic-skills:docs` | Creates the doc first, then fills it |
| Copy drafting | `marketing:draft-content`, `searchfit-seo:create-content` | Drafts only, and only after `wugweb-voice`. Never publish |

## Not for this project
`aeotester:fix`, any skill that edits site files or Sanity, and any skill that publishes or posts. Changes go through CC on test under `governance.md`.

## Known mismatches to remember
- Title length: governance 50 to 60 rendered, with " | Wugweb" counted. The skills above say 60 or less, or 50 to 60 loosely.
- Description: governance 140 to 160. Generic skills say 150 to 160.
- FAQPage: `wugweb-seo` allows it only where the page shows the questions. Home breaks this by an owner decision of 6 Dec.
- Data needs credentials some skills assume (SE Ranking, Clamp): they are not connected here. Say so, do not invent numbers.
