# Rising terms: dismiss candidates (dry run, nothing dismissed)

**Closed, 18 Dec 2026.** Applied on test 7 Dec 2026 (rising terms dismissed, agency terms owned by home, intent filled; cohort 3 log, item 7).

~~Date: 7 Dec 2026. Source: `wp_insightweb_rising` on test (131 rows: 129 `new`, 2 `noted`). Nothing was written to the table. The owner decides each dismissal.~~

## ~~Counts~~

| ~~Group~~ | Terms | Rising ids | What they are |
|---|---|---|---|
| ~~G1 off-topic~~ | 6 | 115, 116, 118, 119, 123, 121 | Unrelated searches picked up from Trends related searches for "design systems" |
| ~~G2 homonym~~ | 2 | 120, 122 | Cadence Design Systems is a chip-design company, not the topic |
| ~~G3 off-positioning~~ | 1 | 117 | SEO software; Wugweb sells design work |
| ~~G4 malformed~~ | 2 | 127, 49 | A pasted sentence and a typo |
| ~~G5 generic~~ | 2 | 39, 3 | Generic or vague, no buyer intent for Wugweb |
| ~~**Total**~~ | **13** | | 8 from the research list (G1 5, G2 2, G3 1); 5 added by this review (G1 115, G4 2, G5 2) |

## ~~Candidate list~~

| ~~Rising id~~ | Term | Source | First seen | Action now | Reason | Group |
|---|---|---|---|---|---|---|
| ~~115~~ | intrusion detection systems | trends_related | 2026-12-03 | new-guide | Off-topic: cybersecurity; Trends related search for "design systems" | G1 off-topic |
| ~~116~~ | nvidia share price | trends_related | 2026-12-03 | new-guide | Off-topic: stock price; Trends related search for "design systems" | G1 off-topic |
| ~~118~~ | best stroller travel systems | trends_related | 2026-12-03 | new-guide | Off-topic: baby products; Trends related search for "design systems" | G1 off-topic |
| ~~119~~ | knowledge management systems | trends_related | 2026-12-03 | new-guide | Off-topic: enterprise software; Trends related search | G1 off-topic |
| ~~123~~ | operating systems | trends_related | 2026-12-03 | new-guide | Off-topic: computing; generic term, no UI/UX buyer intent | G1 off-topic |
| ~~121~~ | google scholar | trends_related | 2026-12-03 | new-guide | Off-topic: a search product; Trends related search | G1 off-topic |
| ~~120~~ | cadence design systems noida | trends_related | 2026-12-03 | fix-conflict | Homonym: "Cadence Design Systems" is a chip-design company, not the topic; the phrase matches a company name | G2 homonym |
| ~~122~~ | cadence design systems stock | trends_related | 2026-12-03 | fix-conflict | Homonym: stock of the company Cadence Design Systems | G2 homonym |
| ~~117~~ | best seo tool | trends_related | 2026-12-03 | new-guide | Off-positioning: SEO software, Wugweb sells design work; Trends breakout for "digital marketing" | G3 off-positioning |
| ~~127~~ | sneha is a content writer who wants to stay updated with new trends in digital marketing. what is the best way she can use ai for this purpose? | trends_related | 2026-12-03 | faq-answer | Malformed: a full sentence pasted as a search term; no keyword intent | G4 malformed |
| ~~49~~ | ui ud | openseo | 2026-11-29 | new-guide | Typo with no meaning; OpenSEO 1 search | G4 malformed |
| ~~39~~ | project management | openseo | 2026-11-29 | new-guide | Generic and unrelated to UI/UX; no Wugweb page could own it | G5 generic |
| ~~3~~ | modern website | openseo | 2026-11-29 | new-guide | Vague, one search, no clear service match; low confidence | G5 generic |

## ~~Kept on purpose (not noise, do not dismiss)~~

| ~~Rising id~~ | Term | Why kept |
|---|---|---|
| ~~124~~ | design systems for claude design | Real signal: research notes it as rising (Trends +50%), supports a 2026 design systems refresh |
| ~~109~~ | ux design | 5,400 searches a month (Semrush); about a post, keep and link |
| ~~110~~ | brand strategy | Wugweb service term (Brand service page); route to the page, not a new guide |
| ~~111~~ | web development | 135,000 a month (Semrush); Wugweb engineering service; route to the service page, owner decides scope |
| ~~112~~ | marketing automation | Wugweb growth service term; route to the service page |
| ~~113~~ | application support | Wugweb operations service term; route to the service page |

## ~~Off-positioning, owner decides (not noise)~~

~~These are real searches outside the UI/UX positioning. Research says do not chase "digital marketing agency"; the owner decides whether to dismiss or keep them as a gap.~~

| ~~Rising id~~ | Term | Source | Note (Trends or Semrush) |
|---|---|---|---|
| ~~114~~ | digital marketing agency | semrush | Semrush: 40,500 (Google searches a month), SD 58 |
| ~~125~~ | digital marketing agency in ghaziabad | trends_related | Trends: rising related search, Breakout, for "digital marketing agency" (SerpApi) |
| ~~126~~ | best digital marketing agency in surat | trends_related | Trends: rising related search, Breakout, for "digital marketing agency" (SerpApi) |
| ~~128~~ | digital marketing agency services | trends_related | Trends: rising related search, +100%, for "digital marketing agency" (SerpApi) |
| ~~129~~ | digital marketing services | trends_related | Trends: rising related search, +100%, for "digital marketing agency" (SerpApi) |
| ~~130~~ | digital marketing ad agency | trends_related | Trends: rising related search, +80%, for "digital marketing agency" (SerpApi) |
| ~~131~~ | seo services | trends_related | Trends: rising related search, +40%, for "digital marketing agency" (SerpApi) |

## ~~Owner question~~

~~Approve dismissing the 13 candidates above (status `dismissed`)? The 8 from the research list are the core; say which of the 5 added ones to skip. Nothing has been changed.~~

