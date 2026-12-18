# test.wugweb.com — content structure master

Status: IMPLEMENTED (theme 0.9.237, 2026-11-28). SCF definitions audited and loaded on test 2026-12-01 (section 6). Replaces the earlier draft. Source of truth in code: `inc/core/includes/master-menu.php` and `acf-json/`.
Rule: one taxonomy structure for the whole site, shared by every content type.

## 1. Post types

| Type | Key | URL | Menu label |
|---|---|---|---|
| Blog post | `post` | `/blog/<slug>/` | Posts |
| Case study | `case_study` | `/work/<slug>/` | Case Studies |

Comments are unused: the menu and admin-bar bubble are hidden. Enquiries are not a post type any more; they live only in Fluent Forms (form 3 enquiry, form 2 newsletter).

## 2. Taxonomies: one structure, every content type

Every taxonomy below is attached to every public content type (posts, case studies and any later type), including Categories and Tags. They are managed in one sidebar group, **Taxonomy**, and not under Posts or Case Studies.

| Taxonomy | Slug | Means |
|---|---|---|
| Categories | `category` | Editorial grouping |
| Tags | `post_tag` | Free topics only |
| Clients | `client` | Who the work was for (logo, wall order) |
| Industry | `industry` | Industry the work serves |
| Sectors | `sector` | The seven sector cards |
| Countries | `country` | Where |
| Discipline | `discipline` | What kind of design or strategy work |
| Tool Stack | `tool` | What a project used (Figma, Shopify, WordPress, Webflow...) |
| Service Sub-Groups | `service_group` | Service pages |
| Platforms | `platform` | Where an article or case study appears (Medium, Behance, Dribbble, Substack, X, LinkedIn, the Wugweb blog) |
| Project Types | `project_type` | Kind of project |

Platform is about where an article or case study appears. Tools are never platforms. The word "published" is not used as a taxonomy label; the one exception is the "Also published on" strip after articles and case studies, worded by the owner (7 Dec 2026).

Also published on (7 Dec 2026): the link to the same piece elsewhere lives in URL fields, and the Platform term is ticked to match. Posts: `wugweb_pub_medium` (group `group_wugweb_published_post`). Case studies: `wugweb_pub_behance`, `wugweb_pub_dribbble`, `wugweb_pub_medium` (group `group_wugweb_published_case`). Block `wugweb/published-at` (B-58) shows one logo tile per filled link after the body; no link, no strip.

Case study body images (7 Dec 2026): an image's alt text in the body is written "Section label | description". The label before " | " (Solutions Image, Gallery, Styles Image and so on) places the image in its section; the description after it is what the page prints as alt. An alt with no " | " keeps the old behaviour: the page prints a generic alt built from the project name.

## 3. Admin menu

One top-level **Taxonomy** group (slug `wugweb-taxonomy`) lists every taxonomy once. Individual taxonomies have no entry under Posts or Case Studies.

## 4. Data decisions already applied (2026-11-28)

- Nine tool-named terms removed from Platform (Figma, Framer, GitHub, Hugging Face, Mailchimp, Shopify, Webflow, Wix, WordPress). Each already existed in Tool Stack. Nothing was tagged with them. Rollback: `platform-cleanup-rollback.json`.
- 38 tags moved to the taxonomy they belong to (industry, discipline, sector, tool, service group, country) or replaced by the same-name category, with posts reassigned and the tag deleted. 119 tags stay as tags. Rollback: `tag-moves-rollback.json`.
- Five term names that held raw markdown links were fixed (Dev.to, Sur.ly, Any.do, ASP.NET Core, Stockimg.ai).
- Notion Tool Stack gained WooCommerce, WordPress, Xano, Zapier, Zeroheight and Zoom, which existed only in WordPress.

## 5. Not done yet

See `docs/pending.md`.

## 6. SCF holds the structure (audited 2026-12-01)

- `acf-json/` defines the `case_study` type, ten taxonomies (Atomic services added 7 Dec: 23 service groups with 90 atomic services under them) and a field group per taxonomy plus FAQ and Page groups. Every type, taxonomy and field has a description or instruction text, and every taxonomy carries the full label set.
- Each custom taxonomy lists `post`, `case_study` and `page` in `object_type`, so SCF alone attaches them. `master-menu.php` no longer registers, labels or attaches custom taxonomies; it keeps only the grouped Taxonomy menu and attaches the two core taxonomies (`category`, `post_tag`) to case studies and pages. Each taxonomy JSON has `show_in_menu: false`.
- FAQ: field `wugweb_faq` (repeater, rows `q` and `a`, max 12) on posts and case studies. `inc/faq-field.php` renders it with the FAQ block after the content, and `wugweb_seo_faq_items()` feeds the same rows into FAQPage schema. Skipped when the content already holds an FAQ block. Pages keep using the FAQ block.
- Field groups also cover the meta the theme already reads (cover, disciplines, related cases, video posters, author, read time, hero path). Meta key names are unchanged.
- Loaded on test 2026-12-01: 1 post type, 9 taxonomies, 9 field groups (46 fields), 1 options page. Imported into the database with `acf_import_internal_post_type` over SSH (the import created duplicates; the older copies were removed, one of each key remains). Backups on the server in `~/backups-scf/`.
- ~~Still to check: one post with an FAQ in the Rich Results test.~~ Closed 18 Dec: no post carries an FAQ (the post FAQ field was removed 18 Dec; only 19 pages hold RankWeb FAQ rows), and Google ended FAQ rich results on 7 May 2026.
- Options page: Appearance > Design System (`ui_options_page_wugweb_design_system.json`, group `group_wugweb_design_system`). Fields `tenant_name`, `primary_color`, `secondary_color`, `accent_color`, `body_font`, `corner_radius` are read by `wugweb_kits_tenant_tokens()`. Defaults equal the code fallbacks, so an empty page changes nothing.
- Labels use real plurals (Industries, Disciplines, Tools) in headings and search text; the Taxonomy menu keeps Industry, Discipline, Tool Stack.
- Ownership: after the first copy, SCF owns post types, taxonomies, field groups and options pages. Edit and add them in the SCF screens (they save back to the server's `acf-json/`). Since 2026-12-07 the deploy sends `acf-json/` too: a repo file goes to the server unless the server copy has a newer `modified` (an SCF edit not yet in the repo), which is skipped with a warning. After editing in SCF, copy the changed files back into the repo so the next deploy carries them. On 2026-12-07 the repo was brought level with the server (27 files); later that day the 2 atomic service files and the 2 Also published on groups were added (31).

## 7. Deploy and server (2026-12-01)

- Workflow `.github/workflows/deploy-theme.yml` copies theme code and `acf-json/` on every push to `main` and daily, skipping any acf-json file the server has newer. It reports success but skips the copy when the `HOSTINGER_*` secrets are not set. On 2026-12-01 the server was still on 0.9.235 for that reason, and the theme was copied by rsync instead (backup `~/backups-scf/theme-wugweb-kits-pre-20261201.tgz`).
- Server: Hostinger account shared with the Animal Writes staging work, WordPress root `~/domains/test.wugweb.com/public_html`, wp-cli at `/usr/local/bin/wp` (full path; `wp db export` fails silently, use mysqldump). Host, port, user and key are held by the owner and the infrastructure session, not in this repo.
