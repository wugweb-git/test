# Announcement bar

**Status:** built (2026-12-06) · **Block:** `wugweb/announcement-bar` (B-57)
**Files:** `wugweb-kits/inc/core/blocks/announcement-bar/` (block.json, render.php, style.css, view.js) · colours and type from `theme.json` > styles > blocks > `wugweb/announcement-bar` (yellow, neutral-9 text, body-sm)

The yellow bar: one line of text and one link. Never above the header (owner, 6 Dec 2026).

## Mobile variant

| Width | Behaviour |
|---|---|
| below 1200px | Fixed to the very bottom, full width, text left aligned, 44px minimum, wraps (nothing cut). Slides in after 400px of scroll. |
| 1200px and up | Hidden. |

Shows on any page that carries it, blog posts and case studies included. When the sticky CTA bar is showing (posts), the announcement sits directly on top of it.

## States

| State | What changes |
|---|---|
| Rest | off screen |
| Shown | slid up after 400px scroll |
| Dismissed | hidden, remembered per message (localStorage) |
| Focus | 2px `--neutral-10` ring on link and close |
| Reduced motion | no slide |
