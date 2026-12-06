# Announcement

**Status:** built (2026-12-06) · **Block:** `wugweb/announcement-bar` (B-57) · **Pattern:** `wugweb-kits/patterns/announcement-inline.php` (P-55), category Blog and Work
**Files:** `wugweb-kits/inc/core/blocks/announcement-bar/` (block.json, render.php, style.css, view.js) · colours from `theme.json` > styles > blocks > `wugweb/announcement-bar` (yellow, neutral-9 text)

One line of promo text with one link. Never a ribbon above the header (owner, 6 Dec 2026).

## Layouts

| Layout | Where | Behaviour |
|---|---|---|
| `strip` (default) | header template part, once per site | Fixed to the bottom, 36px tall, below 1200px only. Slides in after 400px of scroll. Message cuts with an ellipsis; link and close always visible. Not rendered on the page it links to (or below it), on posts, the blog index, categories or tags, or on any page with the sticky CTA bar. Hidden at 1200px and up. |
| `inline` | inside content, between blog sections or page blocks | In the flow, 44px minimum, radius `--radius-sm`, margin `--gap-6`. Wraps instead of cutting. Shows on every page it is placed on. |

## States

| State | Strip | Inline |
|---|---|---|
| Rest | off screen, `visibility:hidden` | visible |
| Shown | slid up after 400px scroll | n/a |
| Dismissed | hidden; remembered per message in localStorage | same, own key |
| Focus | 2px `--neutral-10` ring on link and close | same |
| Reduced motion | no slide | n/a |

## Rules

- One line, sentence case, British English, no dashes. The link label says where it goes.
- Desktop blog promo lives in the post sidebar, not here.
