# test.wugweb.com: owner rulings and working rules

Standing decisions and rules moved out of `pending.md` on 18 Dec 2026 (owner: pending.md holds pending items only). Binding together with `governance.md` and `AGENTS.md`.

## Owner rulings in force

- 18 Dec: the 17 published case studies with no tools stay without tools.
- 18 Dec: no size-matched fallback font: theme.json and Styles keep `Inter Tight, system-ui, sans-serif` ("never").
- 18 Dec: every item left open in `docs/cohorts-2026-12-07.md` and `docs/article-post.md` is resolved (owner).
- 18 Dec: the 18 platforms with no icon stay without one (no source found or no website on record).
- 18 Dec: the Industries page final panel (`.final-inner`) stays yellow, as it is.
- 18 Dec: work done on test counts as done on production too; pending.md keeps no list of work to copy to wugweb.com.
- 18 Dec: unused saved patterns (534, 654, 655, 663, 3012, 3013, about 85 drafts) and the 47 `patterns/saved/` files with no database copy stay on test as they are (no publish, no retire).
- 17 Dec: leave as is: Impact page closing block (20px corners, yellow, set in page content), process map, saved-pattern 20px corner, icon sprite in the theme.
- 17 Dec: blog posts 118, 159, 163, 191, 210 stay published on test and wugweb.com.
- 17 Dec: share images stay the post or case study cover (exact 1200 x 630 would need crops, which the media rules forbid).
- 17 Dec: Philips post spelling and image credits: ignore.
- Process map (11 Dec): do not touch it. Steps stay as they are (3 to 6 per phase, map on five pillars, vertical list below 1024). No change to data, layout or `process-map.md`. Line colour stays grey.
- Home FAQ (11 Dec): 5 questions stay in the schema and stay off the page.
- About and Services (11 Dec): hero to counters gap stays tighter (no to the full rhythm).
- The closing yellow CTA panel stays in the footer part; anything below the yellow CTA is footer.
- T57 `styles.spacing.blockGap` stays `clamp(16px, 2vw, 24px)` (11 Dec, "keep as is"); T58 `settings.viewport` stays 767/1199.
- Buttons an editor sets to yellow by hand keep their yellow.
- `wugweb-cdn-host.php` stays as a safety net (11 Dec).
- 11 Dec: contact form copy to Gmail is wanted; DISALLOW_FILE_EDIT not needed; keep Site Kit sign-in-with-google on test.
- Phrase split (11 Dec): home keeps "ui/ux design agency", Experience keeps "ui/ux design services". Changed 19 Dec (owner): the Home title and description now say "Digital Experience agency" (no places); the focus keywords on Home are unchanged.
- Growth phrases: option A, no copy change (7 Dec). Do not chase "digital marketing agency". Split of effort: about 50% technical SEO and measurement, 40% updating existing content, 10% new buyer posts.
- Media hold (8 Dec): no attachment is deleted until the owner decides; `wugweb-media-hold.php` refuses every delete.
- Old blog thumbnails (8 Dec): never used, no animal photos on the site; UAT covers stay as featured, social and schema image on every post.
- Video (8 Dec): every video muted, looping, no controls; never plays under reduced motion.
- Footer CTA laptop and phone art: kept hidden, as on UAT (7 Dec).
- Approach step copy: test keeps its own per pillar (7 Dec).
- Two old ranked blog addresses: let them 404, no redirect (7 Dec).
- Notion CS-041 Sensei and CS-011 "learer": leave them (7 Dec).
- 460, 450 and 475 stay (Behance). 3367 stays a draft with noindex beside 489. 463 and 467 indexed.
- Post 118 keeps the test date (20 Feb 2021). The Credits Engagement field is filled on the client, not on the case study.
- Which global section shows where stays per page (7 Dec: stick to the list).
- One 404 only, the one with the game (6 Dec). Skip link removed (PWA, never ask again). Checked 19 Dec: the theme prints a skip link on every page of both sites (restored 11 Dec, commit 2d141f2); owner to rule, see `docs/pending.md`.
- Subscription FAQ "client portal" line stays; FAQ page timelines kept; Sanity case study `platform` field skipped (6 Dec).
- RankWeb "Let trackers wait" stays off unless the fbq fix ships.

## Rules in force

- Governance (`governance.md`) and `AGENTS.md` are binding: fix test only, test never behind production, back up first, do only what was asked.
- Claude purges the site cache after each deploy (`wp litespeed-purge all`); wugweb.com HTML is cached by Cloudflare for 1 hour, so purge Cloudflare too. Test pages are not cached by Cloudflare.
- theme.json and Site Editor Styles are the source; theme CSS follows them. Changing theme.json or Styles needs the owner's yes; theme.json stays 444 on the server.
- Global sections live in `parts/global-sections.html` (industries, blog section) above the footer part (yellow CTA band, footer). Which ones show is decided per page in `wugweb_global_sections_for_page()` (`inc/core/includes/global-sections.php`); a page with its own copy drops the global one. Each section's content follows its Content panel (`section-query.php`).
- One taxonomy structure for every content type (see `docs/content-structure-master.md`).
- One font family: Inter Tight.
- Every FAQ uses `wugweb/faq-list`; FAQ schema comes from the theme into Rank Math's graph. Edit questions in RankWeb, FAQ only.
- `acf-json`: repo and server level since 7 Dec. Deploys send it, skipping files SCF has edited more recently on the server.
- Yellow only on: nav CTA, hero CTA, footer CTA panel, focus rings.
- Borders use `--color-border-subtle` (#2B2B2B) at rest and `--color-border-strong` on hover and active.
- RankWeb CSS pruner: keep comments inside a rule's braces and outside media blocks.
- After deploying a new pattern file, clear the theme pattern cache (`wp eval "wp_get_theme()->delete_pattern_cache();"`), or a template shows nothing where the pattern goes.
- Wugweb Registry stays open: new blocks and patterns take the next number, never reused. Next free: B-59, P-66.
- The `wugweb-block-repo` rule at the top of test.wugweb.com's root .htaccess (test/, _import/, _review/ return 403) survives deploys; keep it.
- 18 Dec: `site-shell.css` tokens read Styles first (`var(--wp--…, fallback)`), never their own value. Added to theme.json custom: `spacePage.head`, `chip.size`, `chip.glyph`, `typeGraphic.l`, `m`, `s`. Muted text is neutral-3 #BABABA. `--color-accent-lime` removed (unused).
- 18 Dec (owner): case studies 481, 474 and 488 stay without atomic services; their bodies name no deliverable. Services and Discipline are ticked on all 19 published.
- 18 Dec (owner): Blog 3, 4 and 5 templates keep the Blog 1 look; no separate layouts are built.
- 18 Dec (owner): keep all 63 blocks (the 8 Dec merge, pattern and retire proposal is dropped) and keep `wugweb-kits/docs/block-map.md` in sync with the theme.
- 19 Dec (owner): no location pages (Noida, Delhi, Ghaziabad or a Delhi NCR page). The agency line is "Digital Experience agency", not "UI/UX design agency". Nothing on the sites changed with this ruling; the Home title and description stay as set on 18 Dec until the owner names a change.
- 19 Dec (owner): the paid keyword and SERP read is on hold until there are more similar requests.
