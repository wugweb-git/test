# Items 2i and voice check: proposals not drafted, and the mechanical voice check

**Closed (18 Dec 2026):** 1 is settled: 159 stays a 2023 post with no AI refresh. 3 was run on 7 Dec. 2, the location page: owner, 18 Dec: no location page; local searches go through the Google Business Profile "Wugweb - Creative UX Design Agency" (checked on Google 18 Dec: verified, 5.0 from 17 reviews; no phone on the profile, and its address writes the unit as "C, 001/A2" where the site has "C-001/A2"; both are edits in the owner's Google account).

~~Status: proposals only. Not drafted, as the owner asked.~~

## 1. Design systems with AI (new post)

Signal (InsightWeb store and research note, 7 Dec 2026):
- "design systems for claude design": rising (rising list, 29 Nov to 3 Dec). It is the only new post with a search signal in the research note.
- "best design systems 2026": 18.7 (research note; source and unit as given, unvalidated until a keyword tool confirms it).
- The store also shows "ai design system" (0 impressions in the 28-day window) and "ai design workflow" (6 impressions, position 20.3, post 147).

Proposal: write this as a new post only after file 03, part C is decided. The new post and the refreshed design systems post (159) would share the same topic. Options:
- A. Refresh 159 with the AI tools section, and do not write a new post. Simplest; one address.
- B. Write the new post on design systems with AI, and link it from 159. Two posts, two intents: a list (159) and a how-to (new).

Recommendation: A first. Revisit B after the refresh shows whether the AI query moves.

Owner question: A or B.

## 2. Location page

Signal (InsightWeb store, GSC rows 17 Nov to 6 Dec 2026):
- Location searches are 22% of impressions (190 impressions across 25 keywords), position 2.2, 1 click (research note).
- Examples on the home page: "ui ux web development agency in noida and greater noida, india" (41 impressions, position 1), "ui ux web development agency in delhi india" (35, position 1), "ui ux design agencies in delhi" (14, position 1.9), "ui ux design company in noida" (12, position 1).
- These queries have no page of their own; all land on home.

Proposal: do not draft yet. The cohort plan says the location page is needed only if home's location clicks stay low after the home title change (file 01). Measure 60 days after the change first.

If the owner wants it earlier: a page for "UI/UX design agency in Noida, Delhi and India" would split the home page's location queries across two pages. That is a conflict to resolve, not a win. The store's position 1 on home is the reason to keep them on home.

Owner question: none yet. Revisit on the 60-day read.

## 3. Mechanical voice check (wugweb-voice)

Run: `scripts/check.mjs` from the wugweb-voice skill, no mode given, no sources supplied. Confidence: low. The skill has no calibrated samples yet, so voice cannot be passed; only the mechanical part applies.

| File | Result | What it flagged | What it means |
|---|---|---|---|
| 10-buyer-post-B2-draft.md | fail (number or quote without a source) | 472, 489 (case study IDs), 60, 140, 160 (limits), 2026 | The numbers are limits, IDs or the two named case studies. The case studies are permitted by the owner on 7 Dec. Pass once the caller supplies the sources. |
| 11-buyer-post-B3-draft.md | fail (number without a source) | Timings in sprints and weeks, 478, 487, limits | The timings come from brief field 5 (owner, 7 Dec, approximate). Pass once the sources are supplied. |
| 09-buyer-post-B1-partial-draft.md | flag: V-02 sentence case (UI/UX, heading) | Heading "what UI/UX design costs" in the file header | False positive: the heuristic does not know "UI/UX". The draft title is "What UI/UX design costs, and what a quote should include". Proper noun to add to the word list (owner or wugweb-voice). |

Mechanical checks passed on all three: no em or en dashes in the draft text, British spelling, sentence case on headings after the flag above. The check does not judge voice: voice is "not calibrated" for every mode.

Dash scan across this folder: the only en dash is inside a quoted current title in file 05 (the Rank Math separator on the live Philips post). It is quoted, not written, so it stays.

## Owner questions

1. Design systems with AI: A (refresh only) or B (new post)?
2. Location page: no question yet; decide at the 60-day read.
