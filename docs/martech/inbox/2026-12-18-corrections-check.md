# Corrections check, 18 Dec 2026

~~Read-only. Nothing was written to test.wugweb.com or wugweb.com. Checked by fetching pages signed out (with a cache-busting query), reading test with WP-CLI, and reading this repo.~~

## ~~Answers~~

1. ~~**Canonical host: confirmed.** The canonical is `https://wugweb.com/` on test and production (test pages point at production, for example test `/about/` gives `https://wugweb.com/about/`). `https://www.wugweb.com/` returns 301 to `https://wugweb.com/` in one hop; `http://wugweb.com/` and `/about` without the slash also return 301 to the slashed https address.~~
2. ~~**Test indexing: confirmed.** Test sends the header `X-Robots-Tag: noindex, nofollow` and the meta tag `nofollow, noindex`; production sends `follow, index`. Code: `wugweb-kits/inc/seo-engine.php` lines 141 to 152. Git: first set 26 Nov (f39c6f7), lifted 7 Dec (e72a85e), set again 11 Dec (caf38d2, "Test host noindex again now wugweb.com is live"). `docs/pending.md` has no entry for it; governance.md lines 9 and 76 state it. The header comment on line 5 of seo-engine.php still says "off since 7 Dec 2026" and is out of date.~~
3. ~~**Title suffix: governance's rule is wrong for posts, pages and case studies.** Rank Math's templates on test are `%title% %sep% %sitename%` for posts, pages and case studies, with separator `|`. That suffix is always added when the item has no SEO title of its own, with no 60-character check. An item with its own Rank Math title renders exactly what is stored, so " | Wugweb" appears only when it is typed into the field (all 21 pages in the SEO CSV have it typed in). The theme adds a conditional suffix only on term archives: `seo-head.php` line 56 adds " | Wugweb" when the total is 60 or fewer (no check for a title that already names Wugweb). The /work archive title is fixed in `seo-head.php` lines 41 and 42. No title suffix code was found in RankWeb (`Kits/plugins/rankweb`).~~
4. ~~**Production state: confirmed.** Impact, Reviews and Subscription return 404 on wugweb.com and are absent from its REST page list and page sitemap; all three return 200 on test. Production's REST API lists 22 published pages: about, blog, brand, contact-error, contact-us, cookie-policy, engineering, experience, faq, growth, home, industries, offline, operations, our-work, privacy-policy, refund-policy, services, sitemap, strategy, terms-of-use, thank-you. Test has 25.~~
5. ~~**Home FAQPage: confirmed, not visible.** On test the home `#webpage` node is typed `WebPage, FAQPage` with 5 questions: "What does Wugweb do?", "Which industries do you work with?", "Where is Wugweb based?", "How do I start a project?", "How do you charge for your work?". None of the 5 questions appears in the page's visible text; answers 2 to 5 do not appear either (the first 60 characters of answer 1 do). Source: `seo-engine.php` line 212, where `wugweb_faq_schema_only` defaults to the front page (owner decision of 6 Dec, per the code comment).~~
6. ~~**SVG `<title>` elements on test (inside `<svg>` only):** Services hub 0, Strategy 9, Experience 8, Brand 0, Engineering 11, Growth 11, Operations 3. All come from `wugweb-kits/inc/core/blocks/framework-loop/render.php` (one summary title per diagram, line 135, plus one per unlabelled dot, line 163). The 11 Dec CSV counts (10, 9, 12, 12, 4) are each one higher, most likely because they counted the page's own `<title>`; that CSV gives no Brand count.~~
7. ~~**og:type: confirmed, with a correction.** Rank Math itself outputs `website` on the front page and archives and `article` on every singular item, pages included (`seo-by-rank-math/includes/opengraph/class-facebook.php`, `get_type()`, line 159). The theme rewrites the tag afterwards in `seo-engine.php` line 102: `article` for blog posts only, `website` for everything else, and line 100 sets `og:locale` to `en_IN`. Rendered on test and production: pages and /work `website`, a blog post `article`, a case study `website`, locale `en_IN` throughout.~~
8. ~~**Sitemaps: wrong on both counts.** Production lists 107 posts, 19 case studies and 19 pages (not about 104 and 42). Test's sitemap index lists the production sitemap addresses (same counts). Test's own files list 5 posts (`post-sitemap.xml`), 0 case studies (`case_study-sitemap.xml`) and 22 pages; why test's post and case study sitemaps are near empty is unknown (not investigated, no writes allowed).~~
9. ~~**Outdated claims in docs/martech (not edited):**~~
   - ~~`recommendations-2026-12-11.md`~~
     - ~~Line 3: "to be promoted to wugweb.com". Production has been live since 11 Dec.~~
     - ~~Line 30: Site Kit "Owner decision pending". Site Kit on production was connected with Analytics and Tag Manager when checked on 17 Dec.~~
     - ~~Line 32: "Reconnect GTM". GTM-KV9JWXZ is on the production home page. Test has no tags on purpose (`wugweb-test-no-tracking.php`).~~
     - ~~Line 54: "no manifest link, apple-touch-icon". Both are present on the test and production home pages.~~
     - ~~Line 55: "www and non-www hops". It is now one 301 from www to the bare host. Timing was not measured.~~
     - ~~Line 62: "One canonical host (www)". Wrong: the canonical is the bare host, `https://wugweb.com/`.~~
     - ~~Line 63: home `og:type` is `article` and the title is 56 characters. og:type is `website` on both sites; the title is 54 characters on test and 55 on production.~~
     - ~~Line 64: canonical is www, and noindex was lifted on test. The canonical is the bare host, and test is noindex again since 11 Dec.~~
     - ~~Line 98: theme 0.9.237. The repo theme is now 0.9.272.~~
   - ~~`data/snapshot-2026-12-11.md`~~
     - ~~Line 3: "to be promoted" and "Canonical host is www.wugweb.com". Both are wrong now.~~
     - ~~Line 18: "No folder connected". The files are in this repo.~~
     - ~~Line 56: canonical www, robots index,follow, og:type article, no manifest or JSON-LD, title "for Noida". On test today: canonical `https://wugweb.com/`, robots noindex,nofollow, og:type `website`, manifest and JSON-LD present, title "UI/UX design agency in Noida, Delhi and India | Wugweb".~~
     - ~~Line 57: robots.txt sitemap line is `https://www.wugweb.com/...`. It is `https://wugweb.com/sitemap_index.xml` now.~~
     - ~~Line 60: "GTM not loading on test (Site Kit module dropped)". Test blocks tags on purpose; production loads GTM.~~
   - ~~`cc-tasks.md`~~
     - ~~Line 8: "add to .gitignore". Done: `.gitignore` line 3 ignores `docs/martech/data/private/`.~~
     - ~~Lines 38 and 39 (T6): add 301s for Framer addresses before 12 Dec. Governance (17 Dec) says no redirects for old or Framer addresses, and the date has passed.~~
10. ~~**Committed but against governance (nothing removed):**~~
    - ~~Hosting account user name in backup paths: 10 lines in 8 tracked files.~~
      - ~~`docs/cohorts/cohort-1-log.md` line 153~~
      - ~~`docs/cohorts/cohort-2-log.md` lines 152 and 201~~
      - ~~`docs/cohorts/cohort-3-log.md` line 75~~
      - ~~`docs/cohorts/cohort-3/insightweb/README.md` line 8~~
      - ~~The same lines again in their copies in `docs/martech/inbox/` (`2026-12-07-cohorts-cohort-1-log.md`, `-cohort-2-log.md`, `-cohort-3-log.md`, `-cohort-3-insightweb-README.md`)~~
    - ~~Account IDs in `docs/martech/recommendations-2026-12-11.md`: line 40 (Meta dataset ID) and line 46 (Meta ad account ID). Governance says no account IDs in this repo.~~
    - ~~Framer archive: `docs/martech/framer/`, 6 tracked files, 4.2 MB, including `framer-archive-2026-12-11.tar.gz`, committed 11 Dec in 933dc16. Governance has no rule that names the Framer archive; it is listed because it was asked for. Its contents were not opened.~~
    - ~~All of these are also in the git history. Deleting the files would not remove them from the history.~~

## ~~Not covered~~

- ~~Cloudflare cache could not be purged from here; fetches used a query string instead.~~
- ~~Production was read only through its public pages and REST API, not WP-CLI.~~
