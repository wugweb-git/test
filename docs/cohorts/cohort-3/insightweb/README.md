# InsightWeb keyword data, cohort 3 item 7 (7 Dec 2026)

**Closed, 18 Dec 2026.** Applied on test 7 Dec 2026 (rising terms dismissed, agency terms owned by home, intent filled; cohort 3 log, item 7).

~~Server: test.wugweb.com only. Production and animalwrites were not touched. No `wp_aw_si_*` table and no row was deleted. Owner data (`page`, `kw_pages`, `rising`) was not changed.~~

## ~~Result first~~

- ~~**Applied (c):** intent and page type written to all 499 keywords. Nothing else in the keywords table changed.~~
- ~~**Backup (before any write):** `/home/<host-user>/wugweb-test-backups/insightweb-keywords-before-2026-12-07.json` on the test server. Local copy: `insightweb-keywords-before-2026-12-07.json` in this folder. It holds the keywords table, `kw_map` (empty) and `kw_pages` (151 rows).~~
- ~~**Dry run (a):** 13 rising terms proposed for dismissal. Nothing dismissed. Waits for the owner's yes.~~
- ~~**Dry run (b):** the real count is not 101. The 101 are OpenSEO rows marked `new-guide`; 76 are agency terms, 93 are candidates once UI/UX service, core, hiring and brand terms are added. 8 should not go to home. Nothing changed. Waits for the owner's yes.~~

## ~~(c) Intent and page type~~

| ~~Intent~~ | Keywords |
|---|---|
| ~~informational~~ | 320 |
| ~~commercial~~ | 90 |
| ~~transactional~~ | 42 |
| ~~navigational~~ | 47 |

| ~~Page type~~ | Keywords |
|---|---|
| ~~blog post~~ | 302 |
| ~~home~~ | 101 |
| ~~other~~ | 45 |
| ~~service~~ | 41 |
| ~~about~~ | 5 |
| ~~case study~~ | 4 |
| ~~work index~~ | 1 |

~~Full table: `keyword-intent-page-type-2026-12-07.csv` (id, keyword, intent, page type, owner page, where the owner came from, intent rule, page type rule, impressions, position).~~

### ~~Rules used~~

~~Intent (first rule that matches wins):~~
1. ~~Animal Welfare terms (cruelty, stray dog, rabies, awbi and similar, 21 rows) are informational and have no Wugweb target. They come from the Animal Writes import.~~
2. ~~Navigational: names a Wugweb page or section (home, about, contact, faq, privacy policy, and so on), Wugweb itself, or a named client or product (indiamart, parcelshop, framer, adobe xd).~~
3. ~~Transactional: explicit hire, cheap, affordable, subscription, price or near me, or a provider noun with a place (Delhi, Noida, Gurgaon, Ghaziabad, India, NCR).~~
4. ~~Commercial: a provider noun with no place (agency, company, firm, studio, consultant, services), best or top with a provider or a tool or design system, "X vs Y" tool comparisons, and service-category terms.~~
5. ~~Everything else is informational (questions and topics). Role terms (designer) are informational because the text shows no hiring.~~

~~Page type: from the owner page (keyword's `page` or the owner link in `kw_pages`). Where there is no owner, the type is the page that should own the term, from the research: UI/UX agency terms go to home, service terms to service, topics to blog post. The owner column in the CSV says "(none)" in that case, and no owner link was created.~~

### ~~Notes~~

- ~~`kw_pages` owner links are unchanged (151 rows before and after). Three keywords have an owner conflict (product designer, design system, product strategy); the `kw_pages` owner was used.~~
- ~~The plugin's `insightweb_si_compute()` counts 354 keywords with no owner page. That is the count of keywords with no Rank Math owner link. The keywords table's `page` column (set by the seed map) covers 190 more, so 187 keywords have neither. The two counts measure different things.~~

## ~~Verification (test server, wp)~~

~~Before: 499 keywords, 499 blank intent, 499 blank page type, 151 `kw_pages` rows (128 owner), 131 rising rows (129 `new`).~~

~~Applied (`apply`): `APPLIED ok=499 fail=0 bad=0 last_error=`~~

~~`insightweb_si_sync_roles()`:~~
- ~~focus_posts 128, focus_terms 0, focus_kw 144, entities 0, sourcing 20, brand 5, errors none.~~

~~`insightweb_si_compute()`:~~
- ~~P3 492, none 354, has-page 141, conflict 3, P1 3, P2 4, gap 1.~~

~~After:~~
- ~~Keywords 499 (unchanged). Blank intent 0. Blank page type 0. Blank either 0.~~
- ~~`kw_pages` 151 rows, 128 owner rows, identical to the backup (same ids, roles and paths).~~
- ~~Diff against the backup: only `intent` and `page_type` changed, on 499 rows each. Stored values match the payload for all 499.~~
- ~~Rising table: 131 rows, untouched.~~

## ~~(a) Rising terms to dismiss (dry run)~~

~~File: `rising-dismiss-candidates.md`. 13 candidates: 8 from the research list, 5 added by this review.~~

| ~~Group~~ | Count | Note |
|---|---|---|
| ~~G1 off-topic~~ | 6 | nvidia share price, best stroller travel systems, google scholar, operating systems, knowledge management systems, intrusion detection systems (added) |
| ~~G2 homonym~~ | 2 | cadence design systems noida and stock (Cadence Design Systems is a company) |
| ~~G3 off-positioning~~ | 1 | best seo tool |
| ~~G4 malformed~~ | 2 | a pasted sentence (added) and "ui ud" (added) |
| ~~G5 generic~~ | 2 | project management, modern website (both added, low confidence on the second) |

~~Kept on purpose: "design systems for claude design" (signal), and the Semrush service terms (brand strategy, web development, marketing automation, application support, ux design).~~

~~Also flagged: seven digital marketing terms (including "digital marketing agency", 40,500 a month) are real searches outside the positioning. They are not noise and are not in the 13.~~

## ~~(b) Agency terms owned by home (dry run)~~

~~File: `agency-terms-owned-by-home-candidates.md`.~~

~~The research figure of 101 is the count of OpenSEO rows marked `new-guide`. Split by term text:~~

| ~~Group~~ | Rows |
|---|---|
| ~~B1 agency, company, firm or studio~~ | 76 |
| ~~B2 UI/UX services~~ | 7 |
| ~~B3 UI/UX core or hiring term home already ranks for~~ | 9 |
| ~~B4 brand term ("wugweb")~~ | 1 |
| ~~B5 not home (generic, unrelated or not worth chasing)~~ | 8 |
| ~~Total~~ | 101 |

## ~~Owner questions~~

~~For (a):~~
1. ~~Dismiss the 13 candidates (status `dismissed`)? All 13, or skip some of the 5 added ones?~~
2. ~~Should the seven digital marketing terms stay as a visible gap, or be dismissed?~~

~~For (b):~~
1. ~~Mark B1 to B4 (93 terms) as owned by home?~~
2. ~~For B2 (UI/UX services, 7 terms): home, or the Experience service page?~~
3. ~~For B5 (8 terms, for example "project management", "web designers"): leave as they are, or dismiss the unrelated ones?~~

~~For the Animal Writes leftovers (not in this item, noted for the owner): the 21 animal rows here are classified as off-topic. Whether to drop them with the `wp_aw_si_*` tables is the owner's call.~~
