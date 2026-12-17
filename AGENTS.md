# Instructions for agents working in this repo

This repo holds the Wugweb WordPress theme (`wugweb-kits/`), the must-use plugins and drop-ins (`dropins/`), and the working docs (`docs/`). It serves two sites: test.wugweb.com (staging) and wugweb.com (production).

**Read `governance.md` before changing anything.** It is binding. The short version:

1. Fix test only. Agents do not change wugweb.com; production is updated separately, when the owner decides.
2. Test is never behind production.
3. Back up before every write. Least destructive option. Never delete media.
4. Do only what was asked. Nothing beyond scope; report anything else in one line, do not act on it.
5. Record every change in `docs/pending.md`, then commit and push.

## Working in the repo

- Branch: `main`. A push that touches `wugweb-kits/**` deploys the theme to test automatically.
- Stage files by path. Docs go in `docs/`; SEO and related work (SEO, martech, tracking) goes in `docs/martech/` (owner, 18 Dec 2026).
- Commit your own work and push to `main` without asking. Do not touch other branches.
- After a merge, delete the merged branch locally and remove its worktree. Never delete an unmerged branch, a worktree with uncommitted changes, or a remote branch without asking.
- This repo is public: no passwords, keys, tokens, server addresses, user names or account IDs in any file or commit.

## Working on the sites

- Use WP-CLI over SSH. Connection details are kept outside the repo; ask the owner if you do not have them.
- Run scripts with a dry run first (`dropins/tools/`).
- After a change: check the touched pages return 200, purge the site cache and Cloudflare, record it.
- `wugweb-test-no-tracking.php` is for test only. Never copy it to production.
- Hostinger re-adds its own must-use plugins; remove them if they reappear.

## Do not

- Change wugweb.com. Reading it to compare or check is fine.
- Edit `assets/js/wugweb-motion.js` or re-add the skip link.
- Touch the Animal Writes production site, or treat wugweb_site and Sanity as writable.
- Enter passwords, accept terms or grant sign-ins for the owner.

## Visible copy

British English, sentence case, no dashes, real data only, never overclaim.

## SEO fields

SEO title 50 to 60 characters as rendered (Rank Math); page title no length limit, never empty; SEO description 140 to 160 characters; slugs fixed, no redirects, never reused; excerpts written, never empty. Full rules: "SEO fields, slugs and excerpts" in `governance.md`.

## Talking to the owner

Be brief. Act on clear instructions without asking again. Ask only when a choice is genuinely the owner's, and say plainly what is done, what is not and why.
