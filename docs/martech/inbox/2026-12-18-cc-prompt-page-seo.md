# Prompt for Claude Code: page SEO titles on test.wugweb.com

Status, 19 Dec 2026: done. 18 of the 22 rendered titles equal the v2 file (checked 19 Dec); the other 4 were changed later on purpose: Home (owner, 19 Dec) and About, Contact and Reviews (owner, 18 Dec: title carries the focus keyphrase). Those writes are in the governance table. Everything below is struck.

~~**Status, checked 19 Dec 2026:** 22 pages compared with `2026-12-18-wugweb-page-seo-v2.csv` on test and wugweb.com. 17 match exactly on both. Different on both sites: About ("About Wugweb: the team behind a digital experience agency") and Contact ("Contact Wugweb to start a project or book a strategy call"), changed later the same day when the owner approved titles that contain the focus keyphrase (`governance.md`, page 56, 53, 18 row). Reviews differs on test only for the same reason; Impact, Reviews and Subscription are drafts on wugweb.com (404). The CSV is the earlier plan, not the live state.~~

~~Paste into Claude Code from the repo root.~~

```text
Read governance.md and AGENTS.md first. They are binding. Then read docs/martech/inbox/2026-12-18-wugweb-page-seo-v2.csv (22 pages).

Scope: SEO titles only, on test.wugweb.com only. Nothing else.
- Change only rows where title_changes = yes (19 rows). Leave every description, H1, slug, canonical, schema and share tag as it is.
- Never write to wugweb.com. Reading it to compare is fine.
- Anything else you notice is reported in one line at the end, never acted on.
- Titles are a proposal. Do not write anything until I approve the dry run.

Step 1: compare first (read only, WP-CLI over SSH, nothing written)
For each of the 22 pages read the stored Rank Math SEO title, the rendered <title> and its length. Find where the " | Wugweb" suffix is added (Rank Math template, RankWeb or theme) so the stored value renders exactly as final_title_rendered, counted as rendered characters, not entities. Write docs/martech/inbox/2026-12-18-seo-dry-run.csv with columns: path, stored_now, rendered_now, final_title_rendered, stored_value_to_write, rendered_length_after, where_set. Stop and show me the table.

Where each title is set
- Rank Math pages (home, about, contact-us, faq, blog, subscription, industries, impact, reviews, terms-of-use, privacy-policy, cookie-policy, refund-policy, sitemap): the rank_math_title field on the page.
- Service pages (services and the six pillars): the service SEO map read by wugweb-kits/inc/core/includes/service-seo-sync.php. Do not edit them in the page editor, the sync overwrites it. Change the map in the theme.
- /work: hard-coded in wugweb-kits/inc/seo-head.php (pre_get_document_title and rank_math/frontend/title). Change the title only, not the description.
Compare each file or row before editing. Do not overwrite or duplicate without looking.

Step 2: apply (only after my yes to the dry run)
1. Back up first, on the server, in the backup folder, named seo-titles-test-20261218 (rank_math_title rows, and the files you will edit). No server paths, user names or account IDs in the repo, it is public.
2. Write the titles. For theme files, stage by path, commit your own work and push to main (that deploys to test).
3. Check each touched page returns 200 and shows the new <title> on test.wugweb.com. Rendered length must be 50 to 60 characters.
4. Purge the site cache, then Cloudflare (Purge Everything), or wait up to 1 hour.
5. Record it in docs/pending.md: what changed, where, the backup name. Commit and push.
6. Write docs/martech/inbox/2026-12-18-seo-verify.csv (path, rendered_title, length, http_status). The owner has set docs/martech/inbox/ as the shared folder for the martech chat: write only there inside docs/martech.
7. Do not touch Notion. Give me the one-line entry for the Notion page "test.wugweb.com: WordPress build record and pending" in your final message instead.

Copy rules for titles: British English, sentence case, no dashes, "and" not "&", real data only, never overclaim. If a stored title would break a rule, report it, do not guess.

Report only (one line each, do not act):
- og:type is "article" on pages and og:locale is en_US (Rank Math output).
- Home FAQPage markup lists 5 questions that are not visible on the page.
- Service pages have 4 to 12 SVG <title> elements each.
- Share image alt text is the page name.
- Hosting account name appears in backup paths in committed docs in this public repo.
- docs/martech/framer/framer-archive-2026-12-11.tar.gz (full Framer pages) is committed in this public repo.
- Anything else you find.
```
