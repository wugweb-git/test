# Task results, 19 Dec 2026 (read only)

Run by Claude Code with the owner's SSH and GitHub sign-in. Nothing was changed on either site. No names, emails, phone numbers or message text were read: counts only (T2). No server address, user name or path is recorded here.

## T1. Server and WordPress inventory (test and wugweb.com)

Both sites are the same on every line below except the must-use plugin `wugweb-test-no-tracking`, which only test has (by design).

- WordPress 7.2, PHP 8.3.38, PHP memory limit 1536M, object cache: default (none).
- Uploads folder: 421 MB on each.
- Theme: `wugweb-kits` 0.9.274 active, no update; `twentytwentyfive` 1.5 inactive.
- Plugins, all active and up to date except Secure Custom Fields 6.9.12 (an update is available): Fluent Forms 7.0.1, GenerateBlocks 2.5.2, InsightWeb 1.7.0, LiteSpeed Cache 7.9.5, MailWeb 3.9.0, MotionKit 2.1.6, R2 Cloud Storage 1.0.0, Rank Math 1.0.285, RankWeb 2.7.0, Site Kit 1.194.0, WPCode (Insert Headers and Footers) 2.4.3.
- Must-use plugins: test 6, wugweb.com 5. Drop-ins: `maintenance.php`, `php-error.php`.
- Cron events due within the hour: action scheduler, InsightWeb inspect and favicons, MailWeb flush, sync and dashboard, Fluent Forms scheduled tasks, LiteSpeed LQIP, RankWeb health and endpoint watchdog, privacy export clean-up.

## T2. Leads, aggregates only (Fluent Forms)

- test: 1 submission, form 3, status read, 18 Dec, country IN, source the test home address.
- wugweb.com: 6 submissions, all form 3, status read, 7 Dec to 18 Dec (7, 8, 11, 17 x2, 18 Dec), all country IN; source address wugweb.com 4, test.wugweb.com 2. Browser is "unknown" on all 7 rows, so there is no device split.
- Spam and real are not separated by a status column (all rows read).
- Entry IP: not read here.

## T3. InsightWeb (both sites run 1.7.0, data schema 10)

Row counts re-read exactly on 19 Dec (the first read used estimates and was off for obs, rec_issues, rec_observations and visits). Date ranges and settings come from the InsightWeb session's read-only report (18 Dec about 21:00 UTC); only the counts and the command list were re-checked here.

| Table | test rows | wugweb.com rows | Dates (first to last) |
|---|---|---|---|
| keywords | 835 | 876 | created 27 Nov to 18 Dec |
| kw_pages | 262 | 255 | updated 7 to 18 Dec |
| links | 452 | 452 | 1 Feb 2024 to 29 Nov 2026 (an import, nothing newer) |
| obs | 5,221 | 7,677 | fetched 29 Nov to 18 Dec; some rows carry the placeholder day 2000-01-01 |
| rec_attempts | 15 | 15 | 7 to 18 Dec |
| rec_history | 209 | 209 | 3 to 18 Dec |
| rec_issues | 299 | 299 | created 3 to 18 Dec; none has a follow-up check date yet |
| rec_observations | 2,400 | 2,400 | 7 to 18 Dec |
| rising | 192 | 192 | 29 Nov to 18 Dec |
| scores | 835 | 876 | all re-scored 18 Dec; input window 20 Nov to 17 Dec |
| visits | 2,794 | 3,087 | 29 Nov to 18 Dec |
| kw_map, psi_backup, rec_links | 0 | 0 | empty on both |

`wp insightweb` commands (14, re-checked): crawl, delete-data, dry-run, fetch, keyphrase-guard, keys, links, psi-repair, rec-run, rising, rollup, run, snapshot, status.

Settings (option names only, all start `insightweb_`; values not read): 404_last_write, 404_log, 404_log_on, backfill, brand_logos, brandfetch_on (test only), brandfetch_removed, cache_request_10, caps, checklist, checks, clarity_calls, clarity_retried, clarity_slot, clarity_window (test only), conn_adsense, conn_ga4, conn_gsc, conn_psi, conn_serpapi, conn_trends_rss, content_roles, crawl_inside, crawl_mailed, custom_backup_n, custom_integrations, db, driver_state, drv_country, drv_domain, ga4_rekey_after, ga4_rekey_done, geo_updated, gsc_coverage, held_logs_removed, icon_status, inspect_queue, installed, internal_searches, keys, keys_copied, kw_db, links_imports, live_seed_run, live_token, meta_state, migrated, openai_state, pinterest_state, psi_queue, psi_repair_current, psi_repair_cursor, psi_repair_cutoff, psi_repair_done, psi_repair_totals, readers, rec_attempt_rules, rec_history_fill, rec_log, rec_store, ref_icons, rising_since, runs, si_path_merge, srv_checks, srv_n, trends_state, vis_db, visitor_tracking, worker_compat. wugweb.com only: bing_kw_next, bing_kw_pass, report_brand, report_freq, report_on, report_sent.

## T5. GitHub

- Signed in as the repo owner account.
- Repo `test`: 0 open pull requests, 0 open issues labelled seo, tracking or martech. The last 8 Actions runs (18 Dec) are success, except one cancelled theme deploy.
- Repo `Kits` (not edited from here): 3 open pull requests (numbers 103 to 105); the last 8 runs on 18 Dec include 1 failure and 1 cancelled run of "Kits Suite CI/CD", both on the run titled "RankWeb SEO Score: one table check a request, a cheaper AI-log check, a translator note" (pull request 104, open); 0 open issues with those labels.
- Last 20 commits, 18 Dec UTC. `test`: all docs and record commits (SEO title and description for Home, rulings, brief for thin pages, cc-tasks results, audit strikes, contact page records). `Kits`: all InsightWeb work (Keyword Rank G6 eligibility rule, export nonce and capability checks, fallback estimate label, Clarity retry test, PENDING status), pull requests 75 to 82 merged, and one RankWeb install commit.

## T7. Tracking before and after consent (19 Dec, real browser, wugweb.com as a guest)

Run in the app's browser on wugweb.com as a signed-out visitor (no admin bar), with the site's cookies and storage cleared first. Test.wugweb.com carries no tracking by design and was not run. This one test visit counts in live analytics (Accept all was clicked once).

Before any click, at 1200 wide:
- Consent Mode default is set to denied for analytics storage, ad storage, ad user data and ad personalisation.
- Tag Manager loads. It injects the Clarity tag, so Clarity's script loads and a request to Clarity's collect address is sent, and Clarity's two cookies (`_clck`, `_clsk`) are set, before any choice. An earlier note here said "Clarity: 0 mentions in the HTML"; that was true of the HTML only, because Tag Manager adds it at run time.
- Not loaded before consent: Google Analytics collect calls, Pinterest, Hotjar, the OpenAI pixel.

After Accept all:
- Consent update to granted for all four; a `wugweb_consent_update` event is pushed.
- Then loaded: Google Analytics (collect, plus the Google ads and audiences calls), Pinterest, Hotjar and the OpenAI pixel; cookies `_ga`, GA4 stream cookie, `_pin_unauth`, `_hjSession*`, `__obref`.

At 375 wide (cleared again): banner shows with More options, Accept all and Reject all (buttons 44px high, within the screen), no horizontal overflow. Clarity again loaded before any click; a GA4 stream cookie was also present (not seen in the clean 1200 run, source not established).

Not done: the dataLayer events on one enquiry and one newsletter sign-up (would create a real lead or subscriber), Reject all behaviour, GA4 DebugView.

## Not run

T4 (Cloudflare analytics, needs a read token).
