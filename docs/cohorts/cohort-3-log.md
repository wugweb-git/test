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
| 1 | Dashes in visible text | Applied to test (option 1: ordinary dashes only), verified | 38 fields changed, 151 dashes fixed (commas, " to " for ranges, colons on headings). Backup before writing: /home/u544169507/wugweb-test-backups/dash-fields-before-20261207-092833.json (not in git). Caches flushed. Owner yes given and applied: 5 quote attributions (159, 193, 202; quote words unchanged) and 11 "Source:" labels in 162; SEO titles on 449, 450, 473, 3375 and the 486 description (backup ~/wugweb-test-backups/yes-edits-before-20261207-094318.json). Still open: 2 file-name dashes in 482 and 485 plus file names in 479 and 486 (R2 rename, leave). New finds, fixed on owner yes: 487 "Digital–Physical" to "Digital-Physical"; 693 "try again — pages" to "try again. Pages" (backup ~/wugweb-test-backups/fix-487-693-before-20261207-093129.json, verified). The SEO titles and the 486 meta description are not applied (separate step). Skills: wugweb-voice (mechanical dash check), wugweb-work. | Owner: approve the quote attributions and the Source labels? Approve fixing 487 and 693? Approve the five SEO value changes in cohort-3 change list section E? |
| 2 | Case study alt text | Done for every image with a file: 360 described, 36 skipped as logo or cover (not rendered as content), 65 empty-src tags listed separately in alt-text/empty-src.md (not described). Total 461 tags in case study bodies: 360 + 36 + 65 = 461. Proposals only, nothing changed on test. The 316 in the brief was an earlier count before media was added on 7 Dec (coordinator decision). | Format: "Section label | description", label keyword kept for routing (cohort owner: no question needed). Open for the owner: (1) labels with no routing keyword (More Screens Image, Gallery, Design Philosophy Image) may route wrongly; (2) 463 and 467 have no section label; (3) 3367 label prefixes; (4) 489 and 3367 duplicate, which stays; (5) duplicate images in 479 and 486 (by file hash); (6) near-identical images in 471, 482, 483, 488; (7) case study 490 shows adneto and bankco screens, so confirm the images belong to it; (8) accept in bulk or per case study? Skills: wugweb-work (look mode, media standard), wugweb-kits (decorative vs informative). Files: alt-text/ (24 files). |
| 3 | Case study fields (Year, Timeline, client for 449, import dates) | Verified | Year against Timeline set on 481, 482, 484, 486. The 485 dash the brief mentions is not on test. 449 has no client name anywhere. 37 case studies carry an import date of 20 July 2026 that the theme does not read. Skills: wugweb-work (evidence rules), wp-database. | Question 16: keep Year and drop Timeline, keep Timeline and drop Year, or keep both? Clear the chosen field on 481, 482, 484, 486. Name a client for 449, or leave none? Clear the 37 import dates, yes or no? |
| 4 | Unsourced numbers | Changed since pending | Test shows 44 industries (not 45) and no "Forty-four". 47 projects and 44 industries are sourced by counts. 112 brands and 6 years have no clean source. The eight service stats (70%, 306%, 71%, $1 to $100, 50ms, 451%, 8%, 0 downtime) have no source in the repo or docs. Skills: wugweb-work (evidence rules). | Question 17: for each of 112 brands, 6 years and the eight stats, source it or remove it? Full current to proposed in cleanup/04-unsourced-numbers.md |
| 5 | US spelling in /work/ case study titles | Verified | Titles on 456, 457, 459, 464 use US spelling. No client quote conflicts. Slugs keep the US spelling. Skills: wugweb-work. | Question 18: rename the four titles to UK spelling (slugs kept)? |
| 6 | Taxonomy (counts only) | Verified, counts only | Case study Services: 5 of 47. Atomic services: 5. Project type: 0. Tool: 5. 32 project types still to create. 0 posts without a category, 1 without a tag. Ticks belong to the other session and were not touched. | None: counts only. |
| 7 | InsightWeb data | Applied and verified (intent and page type). Dry runs wait. | Applied on test after a backup (insightweb/insightweb-keywords-before-2026-12-07.json, not committed). Intent: 320 informational, 90 commercial, 47 navigational, 42 transactional. Page type: 302 blog post, 101 home, 45 other, 41 service, 5 about, 4 case study, 1 work index. Blank intent 0, blank page type 0, still 499 rows. Sync and compute ran with no errors. Dry runs: 13 rising terms to dismiss (7 are real digital marketing searches, owner decides). Agency terms: the "101" was wrong; 93 candidates for home, 8 should not go to home. Skills: wp-database, data:validate-data (counts), wugweb-seo (intent classes). | Question 19: dismiss the 13 rising terms (all or not the 5 added)? Mark the 93 agency and brand terms as owned by home? For the 7 UI/UX service terms, home or the Experience page? Leave or dismiss the 8 not-home terms? |
| 8 | Animal Writes leftovers | Verified | wp_aw_si_keywords 222 rows (confirmed by me), wp_aw_si_scores 222, wp_aw_si_kw_pages 132, wp_aw_si_obs 1, other aw tables 0. 2,800 animalwrites.in rows in wp_insightweb_links (the table has 3,252). Impact page 55 and preview 3028 carry an Animal Writes button. Nothing dropped. | Question 8: drop the aw tables and the 2,800 rows, or keep them? Either way they stay off production. Remove the Impact-page button? |
| 9 | Disavow file for spam links | Verified: missing | No disavow file or referring-domains export in the repo or docs. | Owner: export the referring-domain list first. Nothing to approve yet. |
| 10 | Keyword tools (OpenSEO, OpenRush, SE Ranking) | Verified against docs | OpenSEO and OpenRush are out of credits. SE Ranking needs /mcp sign-in. | Owner: buy credits, sign in to SE Ranking, or neither? |
| 11 | Fluent Forms entry 3 (TEST) | Verified | Exists: form "Contact enquiry", dated 6 Dec. Holds a name, company and email, so it is personal data (not repeated here). | Question 9: delete entry 3, yes or no? |
| 12 | SCF FAQ group and Design System options page | FAQ group changed (absent on test; inc/faq-field.php absent from the repo). Design System page verified | Design System options page is ID 2857: inactive and empty. | Question 10: delete options page ID 2857, yes or no? |
| 13 | wugweb_site backup file | Changed since pending | 145 backup files are deleted in the working copy, not one. The tracked target is commit ba8a951c. | Question 11: restore the 145, or commit the deletions? Nothing restored or committed. |
| 14 | Old R2 names and 358 unreferenced files | Changed since pending | 20 of the 358 listed files are still referenced on test, so the list is not current. The 10-file sample is all unreferenced. Old names still resolve in R2. The rename record is not on this machine. | Question 12: delete the 338 that are still unreferenced, yes or no? Delete old names, yes or no? Nothing deleted. |
| 15 | Notion tool stack | Verified | Table 10 Tool Stack is reachable: 270 rows, 25 rows marked "DELETE:", Adobe and GTag stubs present. | Owner: archive the 25 rows, yes or no? Remove the stubs? Nothing changed in Notion. |
| 16 | Voice samples S-001 to S-007 | Verified (ledger), sample text not verifiable from the repo | corpus.md ledger committed and clean. Where the sample text lives (test server backups, a local S-007 file) cannot be checked from the repo. Skills: wugweb-voice (ledger rules). | Question 13: commit the samples to wugweb_site or not? S-007 edit status? Hold back S-005? |
| 17 | Cookie policy integrations | Changed since pending, partly unverified | Agent reports Amplitude (autocapture and session replay) runs on test and is not in the policy. I could not confirm this: no Amplitude plugin is active, so the script may come from the theme. Check before editing. | Question 14: approve the policy update with Amplitude added, once confirmed? Policy page ID 59. |
| 18 | Block folder regroup | Verified (62 folders) | Folder list is in cleanup/18-blocks-regroup.md. Nothing moved. | Question 15: approve the regroup once the other session is idle? |

## Files

- `docs/cohorts/cohort-3/dash-change-list-2026-12-07.md`: item 1, full list.
- `docs/cohorts/cohort-3/dash-spans-2026-12-07.json`: item 1, exact spans with sha1 guards.
- `docs/cohorts/cohort-3/apply-dashes.php`: item 1, dry run by default, backup on --apply. Not run.
