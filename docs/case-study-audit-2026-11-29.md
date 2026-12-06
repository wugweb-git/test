# Case study audit: test.wugweb.com

Date: 29 November 2026. Site: test.wugweb.com, 44 published case studies (IDs 442 to 490).
Method: every case study read in full by Claude on the rendered page (the REST body is empty or a short summary for all of them).
Status: findings only; nothing on the site was changed by this audit.
Source: recovered on 7 December from the 29 November session reply; the report was never saved to a file at the time.

Since then (7 December):
- 47 case studies are published now, up from 44.
- Eight have no body at all: 449, 450, 460, 464, 466, 468, 473, 475. Bodyshop (460) and PVR (450) are on template 5, Showcase, and show only the hero and related studies (left as it is, owner 7 December).
- Body drafts for TheBizGift, MusicLinkd, iKan and RAK SME wait on owner answers (`case-study-drafts/*-body-v2.md`, questions in `docs/pending.md`).
- Rechecked on the live pages, 7 December: 483 and 485 "Sensei": owner ruled it belongs to Valyu (485); removed from IndusNinja (483) body, excerpt, AI summary and SEO descriptions on 7 December, claims kept as "an AI co-pilot" (backup `post-483.20261207-pre-sensei.json`). Notion CS-041 still has it (owner: leave it). Fixed 7 December: 470 Timeline set to June 2024 (owner); covers of 444, 446, 458 and 473 pointed at R2 files that 404, now at the full-name folders (all 200; backups `post-<id>-meta.20261207-pre-cover.json`); 476 Cartier sentence now reads "The design was guided by one idea: the website is an extension of the TOT Bridal brand experience itself." (backup `post-476.20261207-pre-cartier.html`); 464 Team, Timeline and Partner cleared, as they held disciplines, tags and the client name (Notion CS-025 has the same values; backup `post-464-meta.20261207-pre-fields.json`). Fixed: 479 "learer" to "Clearer" (7 December, backup `~/postfix-20261203/post-479.20261207-pre-typo.html`); the stray markdown link in 485. TheBizGift (467) now has an About section (592 words).
- Owner rulings, 7 December:
  - Missing sections are not a finding. The skills decide sections, pointers and layout from each case study's content and type.
  - Outcomes without numbers are not a finding. The owner cannot publish client outcomes publicly.
- R2 media check, 7 December (map: `wugweb_site/scripts/data/case-study-media-map.json`, 345 R2 files across 21 case studies): 440 of 443 media links on test return 200. 56 Framer links on 18 case studies (470 to 490) were swapped to their R2 copies on 7 December (85 occurrences, all 48 targets 200, no Framer link left; backups `~/postfix-20261203/cs-framer-swap-20261207/`). The 35 mapped files that were not on test (16 card thumbnail videos, 7 Inkompass artboards, 9 Plufo screens, `metcred-landing.mp4`, `ntuc-solution.mp4`, one Gratify image) were added to the end of their case study bodies on 7 December, videos muted and looping (backups `~/postfix-20261203/cs-add-media-20261207/`). The 3 broken links were repointed to their R2 homes from `wugweb_site/backups/asset-reorg-plan-full.csv`; two of them are aliases, so `Group-56970.png` (486) and `02_Program-Details-copy.png` (479) now appear twice in their bodies. Recheck, 7 December: 427 of 427 media links return 200, no Framer link on any page, every mapped R2 file on test; 35 older body videos on 19 case studies got `muted` (478, 481 and 482 were playing them unmuted; backups `~/postfix-20261203/cs-mute-20261207/`). Many bodies on 470 to 490 also show media from other case studies' R2 folders (shared Framer images in the map); not changed. 17 published case studies read an empty cover field: 443, 445, 447, 448, 449, 450, 452 to 455, 461, 464 to 466, 468, 469 and 473 (473 also has a second cover row holding `adneto-about.mp4`).
- Fixed 7 December: media from other case studies' folders (85 items on 17 case studies, 470 to 490) replaced with grey frames: the image block keeps its place and alt, its address is blank, and the layout draws the theme's `wugweb-ph` grey box.
- Still true: no case study has a featured image set (0 of 47), and dates are import dates (2023-01-01, 2023-06-15, 2024-06-15).
- Not rechecked: tone and duplicated template text.

## 1. Complete or pending

| Status | Count | IDs |
|---|---|---|
| Complete | 26 | 442 to 448, 452, 453, 456, 458, 459, 461, 465, 469, 471, 472, 477, 478, 480, 481, 484, 486, 487, 489, 490 |
| Complete, small fix needed | 8 | 470, 474, 476, 479, 482, 483, 485, 488 |
| Partial (missing sections) | 4 | 454, 455, 457, 463 |
| Stubs (pending) | 6 | 460, 464, 466, 467, 468, 475 |

**Stubs:** 460 Bodyshop, 464 Eastman, 466 PharmaDropper, 467 TheBizGift, 468 Spark Logistics and 475 Hyatt Restaurants have only a two or three sentence intro. They have no About, Challenges, Solutions or Impact, and no results. 464 also has garbled fields: Team is "UX Design, UI Design", Timeline is "Manufacturing, Enterprise, Corporate", and the Partner is the client itself.

**Partial:**
- 454, 455 and 457 have no "About" section.
- 455 has no Results and no Timeline.
- 463 MusicLinkd reads like a product pitch. It has no Impact section and no outcomes.

**Small fixes:**
- 476 TOT Bridal: the Design Philosophy says "career website… extension of the Cartier brand", which is Cartier text pasted into the wrong case study.
- 470: Timeline says "June 2021" but Year says 2024.
- 485: Year says 2023 but Timeline says 2020 to 21. It also has a stray markdown link in the intro.
- 479: typo "learer" ("clearer").
- 482: the first Solution has no heading.
- 483 and 485: both feature an AI called "Sensei".
- 474 and 488: these read like Adneto product marketing.

## 2. Duplicates

No two case studies share a title or the same project. There is overlap in templated text and in cases:
- **478 and 479:** these are the same template, both careers sites done with Publicis Sapient. The philosophy sentence about the career site as a brand extension recurs, and 476 inherited the Cartier version of it.
- **480 and 482:** both are Airtel work with Dentsu Webchutney. They share near-verbatim sentences ("in strategic collaboration with Dentsu Webchutney… unwavering focus on clarity…").
- **474, 488 and 490:** the Adneto product cluster. 474 and 488 share the same opening sentence pattern, "The development and deployment of X highlighted critical strategic insights…".
- **471 and 477:** both are loyalty projects with the same partner, EasyRewardz.
- **483 and 485:** the shared "Sensei" AI. Resolved 7 December: Sensei is Valyu's (485) and was removed from 483.
- **Short-format studies (442 to 469):** they all use the same About / Challenges / Solutions / Impact / Insights template, so their wording is formulaic but not duplicated.

## 3. Content is bad or weak

Nothing is copied or garbled like the worst blog posts. The problems are structural:
- **The 6 stubs above** are not publishable.
- **Outcomes are mostly unproven.** Only about 7 studies give any number: 443 (99.9% uptime), 444 (40%), 452 (70%), 453 (3× and 80%), 454 (50%), 469 and 488 (the only real client metrics). The rest say "significantly improved" or "increased DAU" with no figures. Long studies like 470 to 490 have "Conclusions" that describe intended effects, not measured results.
- **Metadata gaps:** the Engagement field in Credits is empty on almost all 44.
- **Placeholder dates:** the dates are bulk-import dates (2023-06-15 and 2024-06-15), not the real project dates (2019 to 2026).
- **Missing images and alt text:** none has a WordPress featured image set, even though the pages show covers. Image alt text is generic ("Metcred case study image").
- **Tone:** the long studies lean on filler words ("meticulously", "unwavering", "profound") and read like generated text.

## Next step

On request, Claude can give a per-study keep, merge, rewrite or fill-in list.
