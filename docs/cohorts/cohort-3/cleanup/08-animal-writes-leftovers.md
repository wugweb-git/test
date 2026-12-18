# Item 8: Animal Writes leftovers on test

**Closed, 18 Dec 2026.** Done: the seven `wp_aw_si_*` tables and 2,800 rows dropped 7 Dec, the seven empty `wp_aw_*` tables dropped 18 Dec (owner).

~~Read-only check on test, 7 Dec 2026. Nothing dropped.~~

## ~~Tables (row counts)~~

| ~~Table~~ | Rows |
|---|---|
| ~~wp_aw_si_keywords~~ | 222 |
| ~~wp_aw_si_scores~~ | 222 |
| ~~wp_aw_si_kw_pages~~ | 132 |
| ~~wp_aw_si_obs~~ | 1 |
| ~~wp_aw_si_kw_map~~ | 0 |
| ~~wp_aw_si_links~~ | 0 |
| ~~wp_aw_si_rising~~ | 0 |
| ~~wp_aw_silos~~ | 0 |
| ~~wp_aw_silo_items~~ | 0 |
| ~~wp_aw_camp_letters, wp_aw_enrich, wp_aw_form_raw, wp_aw_link_audit, wp_aw_links~~ | 0 each |

~~Note: the table names are `wp_aw_silos` and `wp_aw_silo_items` (the brief said wp_aw_silo_*). The 222 keywords match the pending note.~~

## ~~Backlink rows from animalwrites.in~~

- ~~Table: `wp_insightweb_links` (3,252 rows in total).~~
- ~~Rows with `domain` or `from_url` at animalwrites.in: 2,800 (dry-run search-replace showed 2,800 in both columns).~~

## ~~Animal Writes links on test content~~

- ~~Impact page (ID 55, published): button "Visit Animal Writes" linking to https://animalwrites.in/.~~
- ~~Impact (new blocks preview) (ID 3028, private): the same button.~~
- ~~Attachment 2711 "Favicon: animalwrites.in": the alt or caption names animalwrites.in (not a link).~~
- ~~18 revisions contain animalwrites (not live).~~
- ~~Rank Math internal link rows: 4 (two for each of 55 and 3028).~~

~~Status: verified.~~

~~Exact one-step action (after a yes): drop the 222 keyword-related rows and the 2,800 backlink rows, or keep them. Either way they stay off production. The Impact button stays as is unless the owner asks.~~

~~Owner question: Drop the wp_aw_si_* tables and the 2,800 animalwrites.in rows in wp_insightweb_links on test, or keep them (both stay off production)? Should the Impact button to Animal Writes stay?~~
