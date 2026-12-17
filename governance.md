# Governance: how work on wugweb.com is done

Rules for anyone, person or agent, who changes the Wugweb WordPress sites. The owner sets these rules. When the owner says something different in the moment, the owner wins; record the new ruling here with its date.

## The two sites

| Site | Role | Indexed | Analytics |
|---|---|---|---|
| test.wugweb.com | Staging. Every change starts here. | No (noindex) | None: `dropins/mu-plugins/wugweb-test-no-tracking.php` blocks the Google tag, Tag Manager, Ads and Amplitude |
| wugweb.com | Production, live since 11 Dec 2026 | Yes | Site Kit (GA4, Tag Manager), Amplitude |

Both run the same theme (`wugweb-kits`) and the same plugins, on the same host and database, each with its own table prefix. Cloudflare sits in front of both and caches page HTML for logged-out visitors for 1 hour.

## The working order (owner, 17 Dec 2026)

1. **Agents fix test only.** All changes are made and checked on test.wugweb.com. Agents do not change wugweb.com.
2. **Production is updated separately**, when the owner decides, from what is finished on test.
3. **Test is never behind production.** If production ever gets a change, it is applied to test the same day.

Test may be ahead of production (work not yet released).

## Scope (owner, 17 Dec 2026)

- **Do only what was asked.** No extra fixes, clean-ups, checks or improvements beyond the request. Something else noticed is reported in one line, never acted on.
- **Never decide for the owner.** Deleting, unpublishing, merging or "deduplicating" content is done only when the owner names it.
- **No guesses presented as findings.** Say what is known; say plainly what is not.
- **Compare first.** Before writing a file or a value, check what is already there and compare. Never overwrite or duplicate without looking.

## Before any change

- **Back up first.** Database rows or tables before a database write, files before a file write. Backups go in the backup folder on the server, named `<what>-<site>-<yyyymmdd>`.
- **Least destructive option.** Unpublish or draft rather than delete; trash rather than delete for good. Permanent deletion needs the owner's yes for that item.
- **No media deletion.** The media hold (`wugweb-media-hold.php`) refuses every attachment delete until the owner decides.
- **Hands off production.** Agents read wugweb.com to compare or check, never write to it.

## After any change

- Check the pages it touches return 200 and show the change, on the site you changed.
- Purge caches: the site's own cache, then Cloudflare (Purge Everything), or wait up to 1 hour.
- Record it in `docs/pending.md` (what changed, where, the backup name), commit and push.
- Owner-facing open items also go on the Notion page "test.wugweb.com: WordPress build record and pending" (Wugweb HQ / Wugweb Website).

## Where things live

| Thing | Source of truth | How it reaches the sites |
|---|---|---|
| Theme `wugweb-kits/` | This repo | Push to `main` deploys to test automatically (`.github/workflows/deploy-theme.yml`). Production is copied by hand after the owner's go. |
| Must-use plugins | `dropins/mu-plugins/` | Copied by hand. `wugweb-test-no-tracking.php` goes to test only, never production. |
| Error and maintenance pages | `dropins/php-error.php`, `dropins/maintenance.php` | Copied by hand to `wp-content/` on both sites. |
| One-off scripts | `dropins/tools/` | Run with WP-CLI, dry run first. |
| Content (posts, pages, case studies) | The WordPress database of each site | Edited on test, then moved to production. |
| Running record | `docs/pending.md` | This repo. |
| Plugins (InsightWeb, RankWeb, MotionKit) | Repo `wugweb-git/Kits` | Installed by hand on both sites. |
| Sanity version of the site | Repo `wugweb-git/wugweb_site`, served at uat.wugweb.com | Separate site. Read-only for agents. |

## Must-use plugins by site

| Plugin | test | wugweb.com | Why |
|---|---|---|---|
| wugweb-cdn-host | yes | yes | Media served from cdn.wugweb.com (keep, owner 11 Dec) |
| wugweb-cloudflare-ip | yes | yes | Real visitor IP behind Cloudflare |
| wugweb-media-hold | yes | yes | No media deletion |
| wugweb-sitekit-no-adminbar | yes | yes | Logged-in pages were slow |
| wugweb-sitekit-setup-nocache | yes | yes | Site Kit sign-in works through the caches |
| wugweb-test-no-tracking | yes | **never** | Test visits stay out of live analytics |

Hostinger's own must-use plugins (`hostinger-auto-updates`, `hostinger-preview-domain`) are removed on both sites (owner, 11 Dec). Hostinger puts them back from time to time: check the folder and remove them again.

## Owner decisions on record

- Impact, Reviews and Subscription are unpublished on production; their links are hidden by the theme until they are published again (17 Dec).
- Contact form emails go to hello@wugweb.com and a copy to the owner (17 Dec).
- Editing code from the WordPress dashboard stays allowed (17 Dec).
- Site Kit "Sign in with Google" stays on for test (17 Dec); it is off on production.
- Amplitude belongs in InsightWeb, not the theme (17 Dec; not done yet).
- Test is noindex; production is indexed.
- `llms.txt` and AI files are kept, not regenerated by hand.
- Service page minimums (17 Dec): at least 4 posts, 3 case studies, 12 clients and 12 sectors. When a page's own mapped clients or sectors fall short, the home page set fills the rest (client wall in wall order, showcase sectors in Order).
- A number or quota from the owner is not permission to change the UI or theme code. Meet it with content first; change code or layout only when the owner says so (17 Dec: the shared blog went to 4 posts and the fill rule was added unasked, then undone).
- Clip files are named after their service item (17 Dec). Old files stay in R2 until the owner says they can go.

## Never

- Change production (agents work on test only), or leave test behind production.
- Delete media, or delete anything for good without the owner's yes.
- Put passwords, keys, tokens, server addresses or account IDs in this repo. It is public.
- Enter passwords, accept terms or grant sign-ins on the owner's behalf.
- Touch the Animal Writes production site.
- Re-add the skip link, or edit `assets/js/wugweb-motion.js`.

## SEO fields, slugs and excerpts (owner, 17 Dec 2026)

Every page, post, case study and archive on both sites.

| Field | Rule |
|---|---|
| SEO title (Rank Math title) | 60 characters or fewer **as rendered** in `<title>`, counting the suffix. The site adds " \| Wugweb" only when the title does not already name Wugweb and the total still fits in 60; a title without the suffix is not a fault. Count characters, not HTML entities. |
| SEO description (Rank Math description) | 140 to 160 characters. Ends on a whole word, never cut mid-word. |
| Slug | One address per page. Slugs are fixed: never change a published slug, add no redirects for old or Framer addresses, never reuse a retired slug. A retired page returns 410 or 404 and leaves the sitemap. Lower case, words joined by hyphens. Posts live at `/blog/<slug>/`, case studies at `/work/<slug>/`. |
| Excerpt | Written, never left empty or cut from the body. Blog cards do not show it (owner, 11 Dec). Share text falls back to it when a page has no SEO description. Length: not yet set by the owner. |

All four follow the copy rules below. Two pages never target the same phrase; the owner decides which keeps it.

## Copy rules for anything visitors read

British English, sentence case, no dashes in visible text, real data only, never overclaim.
