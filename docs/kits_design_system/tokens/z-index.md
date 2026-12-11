# Z-Index / Layers

> **Owner confirmed, 10 Dec 2026:** `--layer-skip-link` is 9999; the skip link sits on it.

> **Owner decision, 11 Dec 2026:** `--layer-raised` (2) added so no z-index is typed by hand.

> **Owner decision, 9 Dec 2026:** `--layer-nav` is 40 and `--layer-sticky` 20 (below), not 10 as in the 19 Nov doc.


Source of truth: `src/styles/global.css` `:root`. Never hardcode z-index.

## Layer Tokens (`--layer-*`)

| Token | Value | Use |
|---|---|---|
| `--layer-behind` | `-1` | Behind its section (hero backgrounds), owner 11 Dec 2026 |
| `--layer-background` | `0` | Page background |
| `--layer-base` | `1` | Base content |
| `--layer-raised` | `2` | One element raised above a sibling on `--layer-base` (owner, 11 Dec 2026) |
| `--layer-card` | `10` | Cards |
| `--layer-sticky` | `20` | Sticky bars inside the page (blog filters and toolbar), above cards |
| `--layer-nav` | `40` | Site header and its mobile menu, above cards and sticky bars |
| `--layer-popover` | `50` | Popovers |
| `--layer-dropdown` | `60` | Dropdowns / mega menu |
| `--layer-modal` | `100` | Modals |
| `--layer-toast` | `120` | Toasts |
| `--layer-tooltip` | `130` | Tooltips |
| `--layer-overlay` | `140` | Overlays / scrims |
| `--layer-cursor` | `9999` | Custom cursor |
| `--layer-skip-link` | `9999` | Skip link — first thing a keyboard user reaches |

## Usage

```css
.site-header  { z-index: var(--layer-nav); }        /* 40 */
.hero-overlay { z-index: var(--layer-base); }
.modal        { z-index: var(--layer-modal); }
.skip-link    { z-index: var(--layer-skip-link); }
```

> **The `--z-*` scale was removed on 2026-09-29.** It had two uses against
> `--layer-*`'s 39, both `--z-overlay` (1), which is exactly `--layer-base`. A third
> reference, `var(--z-skip-link, 9999)`, pointed at a token that **was never defined
> anywhere** — the fallback was doing all the work. It is now `--layer-skip-link`.
>
> **Nine ad-hoc values remain outside this scale** and are deliberately not
> renumbered (`.site-header` was one of them; it now uses `--layer-nav`): `.explorer-drawer-overlay` 1000,
> `.preview-drawer-overlay` / `.checkout-modal-overlay` 2000,
> `.install-banner-wrap` 9998, `.cookie-banner-wrap` / `.reading-progress-bar` 9999,
> `.cookie-modal-overlay` 10000. This scale tops out at `--layer-overlay` 140, so
> pulling them onto it would reorder them against other hardcoded values. The one
> hazard — the two 9999s tying in different stylesheets — was measured: they do not
> overlap (0–3px vs 769–935px), so it is latent, not live.

> **2026-12-03.** `--layer-nav` was 10, the same as `--layer-card`, and was defined
> in two files. A card later in the page could paint over the sticky header. It is
> now 40 (one value in `site-shell.css` and `layout-shell.css`), with `--layer-sticky`
> 20 between them. Moved onto the scale: blog filters and toolbar `5` to
> `--layer-sticky`, the mobile sticky bar `900` to `--layer-toast`. Every element
> that stacks over another takes a `--layer-*` token; never a raw number.
