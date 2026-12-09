> **Not from the owner's Kits set** (wugweb_site/kits_design_system/docs); added in this repo.

# Shared icons

Built 2026-12-03. One icon set, Lucide (ISC licence, `wugweb-kits/assets/icons/LICENSE-lucide.txt`), kept in one place.

## Where they live

- **Files:** `wugweb-kits/assets/icons/<name>.svg`, one per icon, in Lucide's own shape (24 grid, stroke `currentColor`, width 2).
- **Sprite:** `wugweb-kits/assets/icons/sprite.svg`, one `<symbol id="<name>">` per file. The `<svg>` that holds the `<use>` sets stroke, size and colour, so the icon follows the text.
- **42 icons:** arrow-left, arrow-right, arrow-up-right, check, x, plus, minus, menu, search, calendar, clock, mail, phone, message-circle, map-pin, link, share-2, circle-alert, circle-help, play, pause, external-link, chevron-down, chevron-right, chart-bar, plus the 17 sector icons (briefcase, building-2, car, clapperboard, cpu, graduation-cap, hand-heart, heart-pulse, house, landmark, plane, radio-tower, shopping-bag, truck, users, wallet, zap).

To add an icon: put the Lucide file in `assets/icons/`, add its `<symbol>` to the sprite, and add its `.wb-i-<name>` line at the end of `assets/css/content-blocks.css`.

## How to use them

| Where | How |
|---|---|
| PHP (blocks, cards) | `<svg …><?php echo wugweb_icon_use('check'); ?></svg>` (`inc/core/includes/icons.php`) |
| Sector icons | `wugweb_sector_icon($name)`, where the name is the term meta `wugweb_sector_icon` |
| Template parts (`parts/*.html`) | `<svg …><use href="/wp-content/themes/wugweb-kits/assets/icons/sprite.svg#mail"></use></svg>` |
| Editor, any block | Add the classes `wb-icon-before` or `wb-icon-after`, plus `wb-i-<name>`, in Advanced → Additional CSS classes |

The editor classes draw the file as a mask in the text colour. Size is `--icon-size` (default 1em) and the gap is `--icon-gap` (default .5em).

Decorative icons keep `aria-hidden="true"`. Icon-only buttons keep their `aria-label`.

## Replaced

29 hand-drawn copies in header, footer, cards and 15 blocks now point to the sprite. The three sector readers (`industries-directory`, `industries-served`, `card-data.php`) use `wugweb_sector_icon()`. `inc/core/includes/lucide-sector-icons.json` is no longer read; it stays in place.

## Left as they are, on purpose

- The WhatsApp glyph in the footer (not in Lucide).
- Social logos in `cta-band`.
- Icon paths that come from data: `framework-loop` and `process-timeline` approach icons.
- The pause and play controls in `capability-showcase`.
- The `↗` text arrow on the Notched card and the Pill with icon button.
- Brand and client logos (R2), chart drawings, admin menu icons, and `assets/js/wugweb-motion.js` (not to be edited).
