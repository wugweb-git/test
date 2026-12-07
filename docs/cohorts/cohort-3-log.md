# Cohort 3 log: other pending and hygiene work

Owner: Vedanshu. Session: cohort 3. Date: 7 Dec 2026. Test site only. Nothing has been changed on the live site or in the database except the item that is named below as applied.

## Owner questions (answer once)

1. **Dashes (item 1), comma rule:** 124 of the 167 post and page changes are ordinary dashes that become a comma. Approve the comma, or name another default?
2. **Dashes, quotes:** the dash before the quote attributions for Andy Goodman (193, twice), Sundar Pichai (193), Chris Messina (159) and "credited at IDEO" (202) is removed. The quote words stay. Yes?
3. **Dashes, "Source:":** 11 stat lines in post 162 gain "Source:" before the source name. Yes, or keep the name alone?
4. **Dashes, file names:** two gallery files (482 and 485) contain a dash in the file name. Renaming them is an R2 change. Leave, or rename on a yes?
5. **SEO titles and meta (item 1):** change " – Wugweb" to " | Wugweb" on 449, 450, 473 and 3375 (the four tab titles), and "6–14" to "6 to 14" in 486's meta description. Yes?
6. **Phase headings (174):** "Phase 1: Research: What Users Really Needed" has two colons. Choose the wording.
7. **Post 162 typo:** "YoutTube" should read "YouTube". Yes?
8. **Animal Writes leftovers (item 8):** drop the wp_aw_* tables and the 2,800 backlink rows on test, or keep them? Either way they stay off production.
9. **Fluent Forms entry 3 (item 11):** delete the TEST entry? Yes or no.
10. **SCF (item 12):** remove the FAQ field group and the Design System options page? Yes or no.
11. **wugweb_site backup (item 13):** restore backups/_unsorted-remaining.json or commit the deletion?
12. **Old R2 files (item 14):** delete the 358 unreferenced files? Yes or no. Old names too?
13. **Voice samples (item 16):** commit S-001 to S-007 to wugweb_site, or not?
14. **Cookie policy (item 17):** approve the update to match integrations on test?
15. **Blocks (item 18):** approve the folder regroup once the other session is idle?
16. **Case study years and dates (item 3):** which rule for Year against Timeline? Options are in the item 3 entry below.
17. **Unsourced numbers (item 4):** remove or keep each number? Options are in the item 4 entry below.
18. **US spelling (item 5):** approve Modernising, Digitising, Optimising, Democratising?
19. **InsightWeb (item 7):** the rising-term dismissals and the 101 agency-term ownership change wait for a yes (lists in insightweb/).

## Items

| # | Item | Status | What I found | Exact owner question |
|---|---|---|---|---|
| 1 | Dashes in visible text | Ready to apply, waits on yes | 167 changes across 37 fields (posts 14 + 9 for rewrite, case studies 13, page 61), plus 5 SEO fields. Raw post text has no dash in 113, 122, 153, 197, 3375 although pending counts them. Apply script written and not run. | Questions 1 to 7 above |
| 2 | Case study alt text | Partial: 10 of 396 images with a file have proposals (10 of 316 in the brief). Case study 472 is done, 10 of its 14 tags. The agent is still working on 485, 486 and 479. | Count: 461 image tags in case study post content across 50 case studies. 396 have a file. 65 have an empty src and are not described. The brief says 316, and the 396 does not square with it: owner to confirm which set counts. Format: "Section label | description", using the existing keyword labels (Styles, Challenges, Solutions, Conclusion), because body headings would break routing. Skills: wugweb-work (look mode), wugweb-kits (decorative vs informative). Files: alt-text/ | 1. Keep the labels as they are? 2. Accept in bulk or per case study? 3. Fill or remove the 65 empty-src tags? 4. 489 and 3367 share a title (3367 is a draft): are both needed? |
| 3 | Case study fields (Year, Timeline, client name for 449, dates) | In progress | See cleanup/ | Question 16 |
| 4 | Unsourced numbers | In progress | See cleanup/ | Question 17 |
| 5 | US spelling in /work/ case study titles | In progress | See cleanup/ | Question 18 |
| 6 | Taxonomy | In progress (counts only) | See cleanup/ | None: counts only, nothing ticked |
| 7 | InsightWeb data | Applied and verified (intent and page type). Dry runs wait. | Applied on test after a backup (insightweb/insightweb-keywords-before-2026-12-07.json, not committed). Intent: 320 informational, 90 commercial, 47 navigational, 42 transactional. Page type: 302 blog post, 101 home, 45 other, 41 service, 5 about, 4 case study, 1 work index. Blank intent 0, blank page type 0, still 499 rows. Sync and compute ran with no errors. Dry runs: 13 rising terms to dismiss (7 are real digital marketing searches, owner decides). Agency terms: the "101" was wrong; 93 candidates for home, 8 should not go to home. Skills: wp-database, data:validate-data (counts), wugweb-seo (intent classes). | Question 19: dismiss the 13 rising terms (all or not the 5 added)? Mark the 93 agency and brand terms as owned by home? For the 7 UI/UX service terms, home or the Experience page? Leave or dismiss the 8 not-home terms? |
| 8 | Animal Writes tables and backlink rows | In progress | See cleanup/ | Question 8 |
| 9 | Disavow file | Status only | Waits on the referring-domain export | Owner: export the list, then decide |
| 10 | Keyword tools (OpenSEO, OpenRush, SE Ranking) | Status only | Credits and /mcp sign-in are for the owner | Owner: credits or /mcp sign-in |
| 11 | Fluent Forms entry 3 (TEST) | In progress | See cleanup/ | Question 9 |
| 12 | SCF FAQ group and Design System options page | In progress | See cleanup/ | Question 10 |
| 13 | wugweb_site backups/_unsorted-remaining.json | In progress | Deleted in working copy, not committed | Question 11 |
| 14 | Old R2 names and 358 unreferenced files | In progress | See cleanup/ | Question 12 |
| 15 | Notion tool stack rows | In progress | See cleanup/ | Owner: delete the 25 DELETE rows, the stale database and the stubs? |
| 16 | Voice samples S-001 to S-007 | In progress | See cleanup/ | Question 13 |
| 17 | Cookie policy integrations | In progress | See cleanup/ | Question 14 |
| 18 | Block folder regroup | In progress | See cleanup/ | Question 15 |

## Files

- `docs/cohorts/cohort-3/dash-change-list-2026-12-07.md`: item 1, full list.
- `docs/cohorts/cohort-3/dash-spans-2026-12-07.json`: item 1, exact spans with sha1 guards.
- `docs/cohorts/cohort-3/apply-dashes.php`: item 1, dry run by default, backup on --apply. Not run.
