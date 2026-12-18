# Item 13: wugweb_site backup file

**Closed, 18 Dec 2026.** Closed: `wugweb_site` is read-only for agents (governance); resolved (owner, 18 Dec).

~~Read-only check, 7 Dec 2026. Nothing restored or committed.~~

- ~~Repo: `/Users/abcom/Documents/GitHub/wugweb_site` (one match, at depth 1 under GitHub).~~
- ~~Target: `backups/_unsorted-remaining.json` is tracked in git (commit `ba8a951c`, "chore(backups): case-study SEO, Notion legacy-slug and asset reorg backups") and deleted in the working copy.~~

~~Surprise: the working copy deletes 145 files under `backups/`, not only the one target. Examples: `backups/airtel-logo-finish-2026-10-12.json`, `backups/asset-reorg-plan.csv`, `backups/asset-reorg-summary.md`, `backups/blog-fix-plan.json`.~~

~~Other working-copy changes: 2 modified (`src/lib/design-tokens.ts`, `src/pages/kits.astro`), 7 untracked (CSV and HTML reports, `iw-oneshot.php`).~~

~~Status: changed-since-pending (145 deleted, not 1). The target file is deleted as the pending said.~~

~~Owner question: Restore the 145 deleted backup files from git, or commit the deletions? (Restoring the one file alone would leave the other 144 deleted.)~~
