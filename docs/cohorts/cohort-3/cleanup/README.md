# Cohort 3 cleanup: read-only verification (items 3 to 6 and 8 to 18)

**Closed, 18 Dec 2026.** All cleanup items done or resolved (owner, 18 Dec 2026).

~~Checked 7 Dec 2026 on test.wugweb.com and the local repos. Nothing changed on the server, in the repo, in Notion or in R2. Status is verified, changed (since pending) or cannot verify.~~

~~Per-group detail: `03-case-study-fields.md`, `04-unsourced-numbers.md`, `05-us-spelling.md`, `06-taxonomy-counts.md`, `08-animal-writes-leftovers.md`, `09-10-disavow-and-keyword-tools.md`, `11-12-fluent-forms-and-scf.md`, `13-wugweb-site-backup.md`, `14-r2-files.md`, `15-notion-tool-stack.md`, `16-voice-samples.md`, `17-cookie-policy.md`, `18-blocks-regroup.md`.~~

| ~~Item~~ | Status | Owner question | Proposed exact action (after a yes) |
|---|---|---|---|
| ~~3a Year against Timeline~~ | verified (485 dash changed: not on test) | Keep Year and drop Timeline, keep Timeline and drop Year, or keep both? | Clear the chosen field on 481, 482, 484, 486 |
| ~~3b Client name, 449~~ | verified (none) | Name a client for 449, or leave none? | None unless a client is named |
| ~~3c Import dates~~ | verified (37 case studies at 2026-07-20) | What does "yes" mean for the import dates? | Clear or reset the stored date on the 37 |
| ~~4 Unsourced numbers~~ | changed (45 and Forty-four not on test; 44 now) | 112 brands, 44 industries, 6 years, and each of the 8 service stats: source or remove? | Remove or narrow each stat as in the file, shown current to proposed |
| ~~5 US spelling~~ | verified | Yes to each of the four titles, slugs kept? | Rename 456, 457, 459, 464 titles to UK spelling |
| ~~6 Taxonomy~~ | verified (counts only) | None (ticks belong to the other session) | None |
| ~~8 Animal Writes leftovers~~ | verified | Drop the aw tables and 2,800 animalwrites.in rows, or keep (off production either way)? Keep the Impact button? | Drop or keep; no action yet |
| ~~9 Disavow file~~ | verified (missing) | None yet; the referring-domains export is needed first | Produce the export |
| ~~10 Keyword tools~~ | verified (docs) | Buy OpenSEO and OpenRush credits, sign in to SE Ranking, or neither? | None |
| ~~11 Fluent Forms entry 3~~ | verified (exists, personal data) | Delete entry 3, yes or no? | Delete the one row with id 3 |
| ~~12 SCF FAQ group and Design System page~~ | changed (FAQ group absent); Design System verified | Remove the Design System options page (ID 2857), yes or no? | Delete ID 2857 only |
| ~~13 wugweb_site backup~~ | changed (145 deleted, not 1) | Restore the 145 files, or commit the deletions? | None; do not restore or commit |
| ~~14 Old R2 files~~ | changed (20 of 358 still referenced) | Delete the 338 unreferenced files, yes or no? Delete old names, yes or no? | None; R2 untouched |
| ~~15 Notion tool stack~~ | verified (25 DELETE rows, Adobe and GTag stubs) | Archive the 25 rows, yes or no? Remove stubs? | None; Notion untouched |
| ~~16 Voice samples~~ | verified (ledger committed); sample text location cannot verify | Commit the samples or not? S-007 edit status? S-005 held back? | None |
| ~~17 Cookie policy~~ | changed (Amplitude on test, not in policy) | Approve the policy update with Amplitude added? | Edit policy page ID 59 after approval |
| ~~18 Block regroup~~ | verified (folder list) | Approve the regroup once the other session is idle? | Move folders only after approval |

~~Surprises:~~
- ~~3a: the 485 dash the brief mentions is not on test. The only dash the template renders is the Client row when there is no client term (case 449).~~
- ~~13: 145 backup files are deleted in the working copy, not one.~~
- ~~14: 20 of the 358 "unreferenced" files are referenced on test. The list is not current.~~
- ~~17: Amplitude with autocapture and session replay runs on test and is missing from the cookie policy.~~
- ~~4: the /services/ and /about/ pages show 44 industries, not 45, and no "Forty-four" text.~~
- ~~Case study 464 has an empty body and case study 449 is published with an empty body.~~
- ~~Case studies 489 and 3367 share the same title (3367 is a draft).~~
- ~~Fluent Forms entry 3 holds personal data (name, company, email), so its contents are not repeated.~~
