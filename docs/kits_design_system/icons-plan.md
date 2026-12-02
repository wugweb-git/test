# Shared icons: plan (2026-12-03, not built yet)

## What is there today

- 48 inline `<svg>` icons in 25 files, which come to 37 different shapes.
- The same icon is drawn several ways:
  - check: 3 versions (`service-impact-bento`, `form-status`, `subscription-page`)
  - arrow up-right: 3 (`footer.html`, 2 in `cards.php`)
  - calendar: 3 versions in 4 files (`blog-cards`, `cards.php`, `article-post`, `legal-hub`)
  - search: 2 (`work-index`, `blog-index`)
  - plus: 2 (5 files, plus `subscription-page`)
- Lucide is used only for sector icons (`inc/core/includes/lucide-sector-icons.json`, 17 icons). The admin menu uses WordPress's own icons; leave that alone.
- Brand and client logos come from R2 (`wugweb_icon_url` in `tool-chips.php`). They are logos, not icons, so this plan leaves them out.
- Charts draw their own shapes (`chart`, `industries-directory` lines, `framework-loop` diagram). Those are drawings, not icons, so they stay as they are.
- An editor can't pick or swap any icon in the Site Editor.

## Target

One icon set, Lucide (ISC licence, already in use), kept in one place and used two ways.

1. **Files:** one SVG per icon in `assets/icons/<name>.svg`, in Lucide's own shape (24 grid, stroke `currentColor`, width 2). Only the icons the site uses go in. About 25 to start: arrow-right, arrow-up-right, check, x, plus, minus, menu, search, calendar, clock, mail, phone, message-circle (WhatsApp), map-pin, link, share-2, alert-circle, help-circle, play, pause, building-2, external-link, chevron-down, chevron-right, plus the 17 sector icons.
2. **Editable, in Styles (no PHP):** a CSS icon class that draws the file as a mask filled with `currentColor`, so it always takes the text colour.
   - `.wb-icon` and `--icon:url(...)`. Size comes from a `--icon-size` token (16, 20, 24).
   - Block styles on `core/button` and `core/paragraph`: "Icon: arrow", "Icon: external", "Icon: WhatsApp", "Icon: phone", "Icon: mail", "Icon: check".
   - Editors pick them from the Styles panel, and the icon follows the button's colours and hover state.
3. **Blocks and parts that print icons today:** they point to the same file through one sprite (`assets/icons/sprite.svg`, built from the files) with `<svg><use href="…/sprite.svg#name"/></svg>`. Each of the 48 inline copies is replaced by that one line. Decorative icons keep `aria-hidden="true"`; icon-only buttons keep their `aria-label`.
4. **Sector icons:** the JSON list moves to the same files, and the two blocks that read it (`industries-directory`, `industries-served`) plus `card-data.php` point to the sprite.

## Steps

1. Get the Lucide SVG files. This is one download, and I'll name the file, source and size and ask first.
2. Add the files, the sprite, the `.wb-icon` CSS and the icon tokens. Document them in `docs/kits_design_system/` next to `tokens/z-index.md`.
3. Register the button and paragraph icon block styles.
4. Replace the inline copies file by file, header and footer first, then cards, then the blocks. Each file is checked in the editor (blocks stay valid) and at 390 and 1440.
5. Switch the sector icons over.
6. Grep the whole repo to confirm no hand-drawn icon is left (charts and logos excepted), and list what remains.

## Not included

- Logos (R2).
- Chart drawings.
- The admin menu icons.
- Anything in `assets/js/wugweb-motion.js` (that file is not to be edited).
