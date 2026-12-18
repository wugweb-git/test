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

## T3. InsightWeb tables (row counts only, approximate)

The rest of T3 (date ranges, plugin commands, failing sources) was sent to the InsightWeb session on 19 Dec; its answer is recorded here when it arrives.

| Table | test | wugweb.com |
|---|---|---|
| keywords | 835 | 876 |
| kw_map | 0 | 0 |
| kw_pages | 262 | 255 |
| links | 452 | 452 |
| obs | 5249 | 7844 |
| psi_backup | 0 | 0 |
| rec_attempts | 15 | 15 |
| rec_history | 209 | 209 |
| rec_issues | 242 | 220 |
| rec_links | 0 | 0 |
| rec_observations | 1589 | 1457 |
| rising | 192 | 192 |
| scores | 835 | 876 |
| visits | 2790 | 3087 |

Empty on both: `kw_map`, `psi_backup`, `rec_links`. Not done: date range per table, the `wp insightweb` command list, and which sources fail.

## T5. GitHub

- Signed in as the repo owner account.
- Repo `test`: 0 open pull requests, 0 open issues labelled seo, tracking or martech. The last 8 Actions runs (18 Dec) are success, except one cancelled theme deploy.
- Repo `Kits` (not edited from here): 3 open pull requests (numbers 103 to 105); the last 8 runs on 18 Dec include 1 failure and 1 cancelled run of "Kits Suite CI/CD", both on the run titled "RankWeb SEO Score: one table check a request, a cheaper AI-log check, a translator note" (pull request 104, open); 0 open issues with those labels.
- Last 20 commits, 18 Dec UTC. `test`: all docs and record commits (SEO title and description for Home, rulings, brief for thin pages, cc-tasks results, audit strikes, contact page records). `Kits`: all InsightWeb work (Keyword Rank G6 eligibility rule, export nonce and capability checks, fallback estimate label, Clarity retry test, PENDING status), pull requests 75 to 82 merged, and one RankWeb install commit.

## T7. Tracking before consent (guest HTML, 19 Dec; not a browser run)

Read from the HTML a signed-out visitor receives, on both sites.
- wugweb.com: one third-party script, Google's tag (`googletagmanager.com/gtag/js`), is printed as `type="text/plain"` with `data-wugweb-consent="analytics"`, so the browser does not run it until the visitor accepts analytics. A `gtag('consent','default',...)` call is in the page; its values were not read.
- test.wugweb.com: no third-party script at all (by design, `wugweb-test-no-tracking`).
- Clarity, Hotjar, Meta pixel, Pinterest and Amplitude: 0 mentions in the HTML of either site.
- Not done: what fires after consent is accepted, the dataLayer events on one enquiry and one newsletter signup, and GA4 DebugView. These need a signed-out browser run; the browser available here is signed in as admin.

## Not run

T4 (Cloudflare analytics, needs a read token).
