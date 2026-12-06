# Announcement bar

**Status:** built (2026-12-06) · **Block:** `wugweb/announcement-bar` (B-57)
**Files:** `wugweb-kits/inc/core/blocks/announcement-bar/` (block.json, render.php, style.css, view.js) · colours and type from `theme.json` > styles > blocks > `wugweb/announcement-bar` (yellow, neutral-9 text, body-sm)

The yellow bar: one line of text and one link, placed inside a post or case study. Never above the header (owner, 6 Dec 2026).

## Where it renders

Single entries only: posts, case studies and other post types. Never on pages or listing pages (blog, work, archives, search). Not in the header.

## Two variants of one block

| Width | Variant | Behaviour |
|---|---|---|
| 1200px and up | Desktop | Sits in its place in the content. Full content width, radius `--radius-sm`, margin `--gap-6`. |
| below 1200px | Mobile | Leaves the flow and rides the very bottom of the screen, full width, left aligned, 44px minimum, wraps. Slides up when its place reaches the bottom of the screen; slides away once its section (the block's parent) has scrolled out above. Hidden again when scrolling back above its place. |

When the sticky CTA bar is showing (posts on phones), the announcement sits directly on top of it. With more than one on a page, the last one reached shows.

## States

| State | What changes |
|---|---|
| Rest (mobile) | off screen |
| Shown (mobile) | slid up while the reader is in its section |
| Dismissed | hidden in both variants, remembered per message (localStorage) |
| Focus | 2px `--neutral-10` ring on link and close |
| Reduced motion | no slide |
