# test.wugweb.com — pending

Updated 2026-12-01, theme 0.9.237 (deployed to test by rsync on 2026-12-01; the cache purge is the owner's).

## Open, needs the owner

- Set the GitHub repository secrets `HOSTINGER_SSH_KEY`, `HOSTINGER_HOST`, `HOSTINGER_PORT`, `HOSTINGER_USER`, `HOSTINGER_THEME_PATH`. Until then the deploy workflow passes without copying anything (found 2026-12-01: server was on 0.9.235).
- SCF (live on test 2026-12-01): add an FAQ to one post and one case study, then check FAQPage in the Rich Results test; open Appearance > Design System once; confirm taxonomy edit screens open from the Taxonomy menu. Post types, taxonomies and fields are now edited in SCF, not in the theme.
- Decide whether `inc/amplitude.php` and the contact-submit change (both from `main`, copied to test on 2026-12-01) should stay on test.
- Optional: alt-text fields for icons and logos (master doc section 6 of the older draft) are not in SCF yet; the theme does not print them.

- Purge the LiteSpeed cache after each deploy (term names, teaser, forms markup). Claude cannot purge it.
- Fluent Forms: send one test enquiry and one newsletter signup after the purge. Form 3 notification to hello@wugweb.com is enabled. Confirm the entry shows the visitor's real IP.
- Case studies: assign clients (14 names in the old data have no client term: create or map), 32 project types to create, tool source missing on most. Drafts: `taxonomy-move-list-4_case_studies.csv`, `taxonomy-move-list-2_platform.csv`.
- Posts: fill the missing taxonomy assignments from `taxonomy-move-list-3_posts.csv`.
- Sanity `platform` field (Website, Mobile App and so on) is not in the WordPress model. Skip it, or add a delivery-format taxonomy.
- Rank Math analyzer (78): focus keyword vs page title on 10 pages; Minify CSS/JS and 29 requests (cache layer); WWW canonicalization needs the `www.test` DNS record in hPanel; Links ratio. Noindex is on for staging and is lifted at launch.
- Blog index and related-posts grids still use the older one-column rule up to 1023px. Bound them like the home teaser, or leave.
- Mobile speed check: needs the PageSpeed quota back (Site Kit).

- Tool stack (parked 2026-12-03): Notion Table 10 has 25 rows named "DELETE: …" and the stale Tool_tech stack database (Wugweb HQ / Services) for the owner to delete; Adobe and GTag stubs need a decision. Optional later: link each tool's Capability Area to Table 20 Service Sub-Group (one tool, many sub-services), and/or mirror Capability Areas as parent terms in the WordPress tool taxonomy. Pages group tools by Capability Area today; the service only decides which tools show.

- Service page hero stats with no source on the page (from the 2026 services doc): Strategy 70%; Brand 306% and 71%; Experience $1→$100; Engineering 50ms; Growth 451% and 8%; Operations "0 unplanned downtime". Give a source for each, or take the stat off the page. Hero copy tidy (sentence-case tags, no Oxford commas, no dashes in related work and framework loop) done 2026-12-03.

- About and /services counts disagree (deferred by the owner 2026-12-03): "112+ brands", "45+ industries", "Forty-four industries", "6+ years". Verified: 44 case studies; Industries page has 12 sector groups.
- Contact form (Fluent Forms form 3): budget and timeline options use en dashes ("$5K – $15K", "1 – 3 months"). Changing option labels may change stored entry values; owner to decide.
- FAQ answer "What makes your UI/UX design services stand out?" repeats "UI/UX design services" and uses US spellings (user-centered, personalize, optimize). Rewrite with the FAQ copy pass.

## Deferred by the owner

Services tree audit, offline page font (`system-ui`), admin bar font, contact form mail setup beyond Fluent Forms, work-block GSAP animation, social disc positions (code defaults), PWA offline page.

## Rules in force

- Global sections (blog teaser, industries/sectors, action block) are decided per page in `wugweb_global_sections_for_page()` in `inc/core/includes/global-sections.php`: no blog teaser on blog surfaces; no sectors on industry-led or utility pages; legal pages carry none.
- One taxonomy structure for every content type (see `docs/content-structure-master.md`).
- One font family: Inter Tight.
