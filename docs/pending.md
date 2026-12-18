# test.wugweb.com: pending

Updated 18 Dec 2026. Open items first; parked items are in their sections at the bottom; done items are in git history, the governance DB-writes table and the Notion build record; standing rulings and rules are in `docs/rulings.md`. Work done on test counts as done on production (owner, 18 Dec).

## Open: owner
- DMARC (Cloudflare reports, 11 to 17 Dec: 2 pass, 8 fail): the 8 failures are the website's own mail (contact form notices, MailWeb test sends) leaving the Hostinger server (srv1326.main-hosting.eu) through its relay with the server's name, so neither SPF nor DKIM lines up with wugweb.com. Raising p=none to quarantine now would send site mail to spam. Fix first: send site mail through Google Workspace SMTP as hello@wugweb.com (needs an App Password, owner). MTA-STS: the `_mta-sts` TXT record exists but mta-sts.wugweb.com serves no policy; a Cloudflare Worker serving a testing-mode policy was prepared but not deployed (blocked by the agent's permission check, owner to allow or publish).

## Open: work (Claude can do on the owner's go)

- wugweb.com updated from test (owner, 18 Dec): theme copied whole (theme.json included, lock kept at 444), content tables (posts, terms and their meta) replaced with test's, 8 upload files copied, cached theme pattern list cleared. Kept from production: Impact, Reviews and Subscription as drafts, footer menu, favicon image 4079, users, comments, settings, form entries, the empty `aw_*` tables. Not copied: MailWeb plugin (active on test only) and the test no-tracking plugin. Backups: `~/wugweb-prod-backups/db-before-push-wugweb-20261218.sql.gz`, `theme-before-push-wugweb-20261218.tgz`; old tables kept as `wwl_*_old`. Cloudflare purge for wugweb.com not done (connector not signed in).
- Rank Math links ratio: still failing after the 18 Dec rerun (score 74): Home counted 35 internal and 19 external links. The earlier note that it would clear on a rerun was wrong. Owner to say whether to act.
- 17 of 19 published case studies have no tools: owner asked to add them (18 Dec). Checked each case study's own text and fields against the 245 tool names: none names a tool (only 481 OutSystems and 485 AWS, Serverless, already ticked; "Framer" appears only as the section label "Framer site copy"). Nothing ticked; a source listing each project's tools is needed.
