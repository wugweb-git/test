# Sitemap check, 18 Dec 2026

~~Read only. Nothing was changed on either site. Sitemaps were fetched signed out with a cache-busting query. Database counts and settings were read with WP-CLI.~~

## ~~Production: the sitemaps match the database~~

| ~~Type~~ | In the sitemap | Published in the database | Published with a noindex robots setting |
|---|---|---|---|
| ~~Posts~~ | 107 | 107 | 0 |
| ~~Case studies~~ | 19 | 19 | 0 |
| ~~Pages~~ | 19 | 22 | 3 |

~~The 3 pages left out are the noindex utility pages (thank-you, offline, contact-error), so the page count is correct too. The figures "about 104 posts and 42 case studies" do not match production: it has 107 published posts and 19 published case studies.~~

~~Rank Math's sitemap cache on production was written on 17 Dec, between 13:22 and 13:23 server time, and agrees with the database.~~

## ~~Test: the sitemaps are wrong, and the settings are not the cause~~

| ~~Type~~ | In test's own sitemap | Published in the database |
|---|---|---|
| ~~Posts~~ | 5 | 106 |
| ~~Case studies~~ | 0 (the address returns 404, an HTML page) | 19 |
| ~~Pages~~ | 22 | 25 (3 utility pages are noindex) |

~~Ruled out (identical on test and production):~~
- ~~Rank Math sitemap settings: posts, pages and case studies all on, nothing excluded, 200 items per sitemap, images on.~~
- ~~Rank Math robots defaults: index for posts, pages and case studies; no item has its own robots setting.~~
- ~~RankWeb's sitemap filter list: empty on both.~~
- ~~The theme: it only rewrites the host in sitemap output (`seo-engine.php` line 130). It excludes nothing.~~

~~What is known:~~
- ~~Test serves its sitemap index and its post sitemap from Rank Math's file cache.~~
  - ~~Both cache files were written on 17 Dec, the index at 20:21 and the post sitemap at 20:36 server time.~~
  - ~~The cached post sitemap holds exactly the 5 posts seen.~~
  - ~~The newest lastmod in it is 17 Dec 16:57.~~
- ~~Test has no cached case study sitemap, and the live request returns 404.~~
- ~~The cached index still lists a case study sitemap. On test it points at production addresses, because the theme rewrites the host.~~
- ~~Test's whole host is noindex (header and meta). That is by design and recorded in governance.~~

~~What is not known:~~
- ~~Why the post sitemap was built with 5 posts at 20:36 on 17 Dec.~~
- ~~Why the case study sitemap is empty now.~~

~~Finding out would mean running Rank Math's sitemap build, which writes new cache files, so it was not done.~~

~~Not tried (it needs a write and the owner's go): clear Rank Math's sitemap cache on test, then fetch the three sitemaps again. If the counts come back as 106, 19 and 22, the cause was a stale cache built during the 17 Dec work. If they do not, the cause is in the build itself.~~

~~Impact: low. Test is noindex, and its robots.txt and sitemap index point to production's sitemaps, not test's.~~

## ~~Follow-up, 18 Dec (owner said yes to clearing test's sitemap cache)~~

~~Done on test only. Rank Math's sitemap cache was backed up (`rankmath-sitemap-cache-test-20261218.tgz` and the cache list option) and cleared. The sitemaps were rebuilt fresh (new cache files; Cloudflare reported the response as not cached) and came back the same: 5 posts, 22 pages, and the case study sitemap still returns 404.~~

~~Cause found (read only on test): when Rank Math builds a sitemap it skips any item whose stored canonical URL is different from its own address. On test:~~

| ~~Type~~ | Published | With a stored canonical | Canonical points at |
|---|---|---|---|
| ~~Posts~~ | 106 | 102 | production for 101, test for 1 |
| ~~Case studies~~ | 19 | 19 | production |
| ~~Pages~~ | 25 | 0 | none |

~~The 5 posts listed are the 4 with no stored canonical and the 1 whose canonical points at test. The canonicals were copied from production with the content, so on production they match each item's address and nothing is skipped there; on test they do not match, so the items drop out. The cache was not the cause.~~

~~Not changed: the 121 stored canonicals. Changing them (or adding a test-only rule) is a separate decision for the owner. Impact stays low: test is noindex, and its robots.txt and sitemap index point to production's sitemaps.~~

~~Noticed: one test post (`future-proofing-your-designs-the-top-10-design-systems-for-ux-ui-designers-in-2023`) has a stored canonical on the test host.~~
