# Claude Code tasks for the martech work (read-only unless marked)

How this works: the martech chat (Claude app) cannot SSH or read your keys. Claude Code on this Mac can. The chat writes tasks here; Claude Code runs them with your own credentials and writes results to `docs/martech/data/`; the chat reads them and reports. Nothing here changes the server. Credentials are never pasted into chat or committed.

Rules for every task
- Read-only. A task that writes says WRITE and waits for the owner's yes.
- Personal data (names, emails, phone numbers, message text) never leaves the server. Export counts and aggregates only.
- Raw exports go to `docs/martech/data/private/` (add to .gitignore). Aggregates go to `docs/martech/data/`.
- Secrets are read from env vars or `~/.wugweb/` on this Mac, never printed.

## ~~T1. Server and WordPress inventory (Hostinger over SSH)~~
~~Save `docs/martech/data/server-inventory.md`: `wp core version`, `php -v`, `wp plugin list --fields=name,status,version,update --format=csv`, `wp theme list --format=csv`, object cache status, disk use of wp-content/uploads, PHP memory limit, active must-use plugins, cron events due (`wp cron event list`).~~

Verified 19 Dec: results in `data/task-results-2026-12-19.md` (both sites).

## ~~T2. Leads, aggregates only (Fluent Forms)~~
~~Table `wp_fluentform_submissions` (prefix may differ). Save counts only, to `docs/martech/data/leads-aggregate.csv`:~~
~~- by form_id and by day: count; by status~~
~~- by source_url (landing page), device, country, city~~
~~- spam vs real if a status column separates them~~
~~- first and last submission date per form~~
~~Do not select `response`, name, email or phone. Add a note on how entry IP is stored (real visitor IP through Cloudflare).~~

Verified 19 Dec: counts in `data/task-results-2026-12-19.md`.

## ~~T3. InsightWeb data (ad and search data via the plugin)~~
~~- `wp db query "SHOW TABLES LIKE '%insightweb%'"`, then row counts and date range per table.~~
~~- Export aggregates for: Search Console days and queries, GA4 pages, Meta, Pinterest and OpenAI ads insights, Clarity, keywords and recommendations tables. Date range and source on every file.~~
~~- `wp insightweb --help` (if it exists): list the commands and settings keys by name only, never values.~~
~~- Report which sources are empty or failing (Bing 400, GA4 0 rows, OpenRush 401).~~

Verified 19 Dec: exact row counts and the 14 `wp insightweb` commands re-checked on both sites; date ranges and setting names are the InsightWeb session's read (18 Dec), recorded in `data/task-results-2026-12-19.md`. Source status (Clarity, never-run sources, Bing, GA4, OpenRush) is not recorded here: the owner gave it to another session.

## T4. Cloudflare analytics (API token, read scopes)
For zones wugweb.com and test.wugweb.com, last 30 days, to `docs/martech/data/cloudflare-30d.md`:
- requests, cached share, bandwidth, status code mix, top 404 paths, top countries
- bot score split and verified bots (Googlebot, GPTBot, ClaudeBot, Bingbot)
- security events, firewall and rate-limit rules in force, cache rules, SSL mode, DNS records list (names and types)
- Worker and R2 list (names only)

## ~~T5. GitHub~~
~~`gh auth status`; for wugweb-git/test and wugweb-git/Kits: open PRs, last 20 commits, failing Actions runs, open issues labelled seo, tracking or martech.~~

Verified 19 Dec: sign-in, pull requests, the last 20 commits, runs and labelled issues for both repos are in `data/task-results-2026-12-19.md`.

## ~~T6. Framer shutdown (do before 12 Dec if possible)~~
~~Archive of the Framer pages and metadata is in `docs/martech/framer/`. Owner decision needed on redirects (see framer-404-redirect-candidates CSV). If approved: WRITE task to add 301s for the confident matches only, on test first.~~

Superseded 19 Dec: governance.md rules no redirects for old or Framer addresses (owner, 17 Dec); the archive in `docs/martech/framer/` is kept as a record. No redirect task is run.

## T7. Tracking verification (browser, signed out)
Run 19 Dec in a signed-out browser at 1200 and 375 (results in `data/task-results-2026-12-19.md`): Consent Mode defaults to denied, but Clarity loads and sets its cookies before any choice, and Accept all loads Google Analytics, Pinterest, Hotjar and the OpenAI pixel. Left open: dataLayer events on an enquiry and a newsletter sign-up (would create real records), Reject all, DebugView.
~~At 375 px and 1200 px on test: which of Amplitude, GTM, Clarity, Hotjar, Meta, Pinterest, OpenAI fire before and after consent;~~ Verified 19 Dec on wugweb.com (test has no tracking): before consent GTM and Clarity fire; after Accept all, Google Analytics, Pinterest, Hotjar and the OpenAI pixel also fire; no Amplitude or Meta request was seen in either state. Still open: dataLayer events on one enquiry and one newsletter signup; GA4 DebugView if the owner allows.
