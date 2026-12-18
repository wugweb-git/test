# Kits audit, 9 Dec 2026: test.wugweb.com against the owner's Kits docs

Status, 19 Dec 2026: superseded by `kits-audit-2026-12-11-full.md` (its own header says it replaces this summary). Everything below is struck; open findings are tracked in the 11 Dec audit.

~~Read-only audit; nothing was changed. Each value in the owner's docs (`docs/kits_design_system/`, imported 9 Dec from wugweb_site) was compared with theme.json, the theme CSS and the live site. Owner decisions honoured: whole-pixel type, header layer 40, timeleft blog post layout, radius maximum 24px, chips 4 to 8px, yellow input focus, industries 2/4/6, portfolio max 2 tags, services as full pills.~~

~~**Status, checked 19 Dec 2026 on test (rendered Home, computed styles; nothing changed).** This is a 9 Dec snapshot, so only what was measured today is marked. R1 is done (struck). Still as the audit says: `.btn-ghost` has no border (#14), the hero has no eyebrow (#11; the subcopy is back), the primary buttons read the grey accent `#DFDFDF` (#1), the Home h1 is weight 700 (#19). Not re-measured: the other 20 findings. #27 (skip link): the theme prints one on every page of both sites (`global-sections.php`, restored 11 Dec, commit 2d141f2), while `governance.md` says never re-add it. Owner to rule which wins; nothing changed.~~

## ~~Matches (no action)~~
- ~~Shell at 375 / 768 / 1200: gutter, column gap, header padding and height (100/108/108), nav bar 68, inset 12, buttons 44 with text 16 and padding 10 12, logo 40, nav max 1280, sticky header at layer 40, spring 400ms.~~
- ~~Mobile menu: full screen in dvh, inner scroll, scroll lock restores position, toggle holds its place.~~
- ~~Colours: all neutrals, brand, service colours, noise, surface hover.~~
- ~~Type: whole-pixel steps at every breakpoint, weights 400 to 800, heading weights H1 700 and H2 to H5 600, line heights.~~
- ~~Spacing ramp, section padding 48/70/96 tokens, shadows, elevation, blur and glass tokens, durations, easings, opacity ramp, z-index scale.~~

## ~~Regressions caused today (fix first)~~
| ~~#~~ | What | Cause | Fix |
|---|---|---|---|
| ~~R1~~ | ~~Panels, bento tiles, CTA band, hero panels and service stack show 20px corners instead of 24px~~ | ~~`--r-6` / `--radius-2xl` in site-shell.css read theme.json `radius.xl`; I set xl to 20 this morning~~ | ~~Point `--r-6` at `radius.2xl` (24px)~~ Verified 19 Dec on test: `--r-6` and `--radius-2xl` both compute to 24px. |

## ~~Top findings by visible impact~~
| ~~#~~ | Where | Doc says | Site does | Source |
|---|---|---|---|---|
| ~~1~~ | Every `.btn-solid` outside the hero, checked chips, input focus borders, ToC active, process-map lines | Brand yellow `#FFBE1A` (components.md:21, widgets.md:23) | Grey `#DFDFDF`: `--accent` and `--accent-warm` map to `--neutral-2` | site-shell.css:1 |
| ~~2~~ | Home: industries | 2 / 4 / 6 (owner) | 2 / 4 / 4 | industries-served/style.css:72 |
| ~~3~~ | Home: portfolio tags | Max 2 (owner) | Up to 5 (6 on /work/) | cards.php:108 |
| ~~4~~ | Home: services | Full pills (service-tag-field.md:89) | 8px corners on tag, echo, Learn more | service-tags/style.css:48,78,176 |
| ~~5~~ | Home: logo wall motion | Scatter in, assemble, hold, scatter out (client-assembly-grid.md:113-124) | Pinned grow and fade, no exit | appear.js:97-137 (8 Dec, 378d83f) |
| ~~6~~ | Home: logo wall on phones | 4 columns, 32 logos | 3 columns, all logos | clients-served/style.css:42 |
| ~~7~~ | Home: logo tiles | Border `--line` on neutral-8, logo 62% x 44%, idle opacity 0.7 | No border, 80% wide, 0.8 | clients-served/style.css:63-74 |
| ~~8~~ | Entrance motion sitewide | 16px rise, 0.6s, power2.out (motion.md:21) | appear.js: 40 to 150px rise, other timing, word-by-word headings | appear.js, appear.css |
| ~~9~~ | Exit motion | Tags and bento reverse on scroll-out | Never reverse | wugweb-motion.js |
| ~~10~~ | Input focus | Yellow (owner) | Blue; the yellow rule is overridden | wugweb-blocks.css:154, contact-form/style.css:170 |
| ~~11~~ | Home: hero | Eyebrow and subcopy | Missing since 25 Nov | hero-section/render.php |
| ~~12~~ | Header | Home link; nav CTA with 16px WhatsApp icon (components.md:93) | No Home (removed 8 Dec), "Let's Talk" with no icon, mobile CTA 12px | parts/header.html |
| ~~13~~ | Mobile menu | Links fade and rise with ~40ms stagger; one left edge | No stagger; edges at 28 and 32px | site-shell.css |
| ~~14~~ | `.btn-ghost` | Visible border | No border | site-shell.css:57 |
| ~~15~~ | `.btn-solid` hover | Lift 2px with shadow, lighter | Lift 1px, no shadow, same colour | site-shell.css:105-110 |
| ~~16~~ | Home: service tag labels | Up to 48px at 82% ink | Up to 64px, full ink | service-tags/style.css:119,126 |
| ~~17~~ | Home: sectors | 8 cards, lift on hover, doc order | 12 cards, no lift, by name | industries-served |
| ~~18~~ | Borders | `--color-border-subtle` #2B2B2B | 12% white, on 74 rules | site-shell.css |
| ~~19~~ | Display headings | Weight 800 | 700 | no display rule |
| ~~20~~ | Nav glass | `--glass-medium` (24px blur) | blur(16px), literal shadow | wugweb-blocks.css:35 |
| ~~21~~ | Links, selection | Hover #DFDFDF; selection #DFDFDF site-wide | Hover white; selection #BABABA, article only | site-shell.css |
| ~~22~~ | Contact form widgets | Inputs and pillar tiles 8px, radio chips and badge full | 4px and 8px | contact-form/style.css |
| ~~23~~ | Blog post (timeleft) | Hero and cover 860px, column 680, h1 56/60 w500, lede 20, h2 26/31 w500, body 17/27, author block, promo card | Full width, 720, 48px, 18, 36px w600, 24px gaps, no author, newsletter | article-post/style.css |
| ~~24~~ | Bento on Brand to Operations | Per-pillar layouts B to F, scale in, reverse out | One shared layout, no scale, no reverse | service-impact-bento |
| ~~25~~ | Process map | Experience only, max 3 steps per phase, yellow lines, scroll inside on narrow | Also on Strategy, extra unlabelled dots, grey, list below 1024 | framework-loop |
| ~~26~~ | Related posts | 1 / 2 / 3 columns, row cards on phones | 1 / 1 / 3 | post-cross-sell-rail |
| ~~27~~ | Skip link | Required (layout-shell.md:183) | Removed; an owner note of 25 Nov removed it | global-sections.php:107-116 |

~~Also: 47 hard-coded colours, 29 font sizes, 34 shadows, 47 durations and 3 large ad-hoc z-index values bypass tokens (list in the audit scratch files).~~

## ~~Doc conflicts for the owner~~
1. ~~Chips: radius.md:33 says pill; the owner says 4 to 8px.~~
2. ~~`--r-8` 32px exists; the owner's maximum is 24px.~~
3. ~~Focus colour: motion.md, interaction.md and tokens.md disagree with each other and with the owner's yellow inputs. Should all focus rings be yellow, or inputs only?~~
4. ~~Skip link: layout-shell.md requires it; an owner note of 25 Nov removed it.~~
5. ~~shadows.md:31 contradicts :13; typography.md:25 says H2 700 against the owner's 600.~~
6. ~~Mono font: typography.md:13 says Fragment Mono; :6 says Inter Tight only.~~

## ~~Not verified~~
~~Pages other than the homepage were checked from code and served CSS, not measured in a browser. Case study v2 could not be previewed (cache). The yellow 10% budget was not measured.~~
