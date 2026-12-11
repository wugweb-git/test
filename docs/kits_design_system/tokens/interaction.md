# Interaction

> **Owner decision, 11 Dec 2026:** the hover tokens are applied through one part per CSS property, same values: `--hover-card-transform` translateY(-4px), `--hover-card-translate` 0 -4px, `--hover-card-shadow` `--shadow-md`, `--hover-button-transform` scale(1.02), `--hover-button-shadow` `--shadow-xs`, `--hover-image` scale(1.03), `--hover-image-scale` 1.03. Every card, button and image hover uses them; none are typed by hand.

> **Owner decision, 10 Dec 2026:** every focus ring is yellow (`--color-yellow`): primary, secondary, brand, input and button. Input borders also turn yellow on focus.

> **Owner confirmed, 10 Dec 2026:** `--hover-link` and `--selection-brand` are `#DFDFDF` (`--neutral-2`); `::selection` uses `--selection-brand` site-wide.

Hover, focus, selection, and cursor presets. Source of truth: `src/styles/global.css` `:root`.

## Hover Presets

| Token | Effect |
|---|---|
| `--hover-button` | scale 1.02 + `--shadow-xs` |
| `--hover-card` | translateY(-4px) + `--shadow-md` |
| `--hover-image` | scale 1.03 |
| `--hover-link` | color → `--color-accent-primary` |
| `--hover-icon` | opacity → 1 |
| `--hover-input` | border-color → `--fg` |

Apply in components:

```css
.card { transition: transform var(--duration-normal) var(--easing-smooth), box-shadow var(--duration-normal) var(--easing-smooth); }
.card:hover { transform: translateY(-4px); box-shadow: var(--shadow-md); }
```

## Focus

| Token | Value |
|---|---|
| `--focus-primary` | `2px solid var(--color-yellow)` |
| `--focus-secondary` | `2px solid var(--color-yellow)` |
| `--focus-brand` | `2px solid var(--color-yellow)` |
| `--focus-input` | `2px solid var(--color-yellow)` |
| `--focus-button` | `2px solid var(--color-yellow)` |

```css
.btn:focus-visible { outline: var(--focus-button); outline-offset: 3px; }
```

## Selection

| Token | Value |
|---|---|
| `--selection-brand` | `var(--color-accent-primary)` |
| `--selection-inverse` | `var(--neutral-10)` |
| `--selection-dark` | `var(--neutral-8)` |
| `--selection-light` | `var(--neutral-1)` |

```css
::selection { background: var(--selection-brand); color: var(--color-ash); }
```

## Cursor

| Token | Value |
|---|---|
| `--cursor-pointer` | `pointer` |
| `--cursor-grab` | `grab` |
| `--cursor-dragging` | `grabbing` |
| `--cursor-disabled` | `not-allowed` |
| `--cursor-loading` | `progress` |

## Accessibility

- Focus-visible rings on all interactive elements.
- `prefers-reduced-motion: reduce` — animations disabled, elements shown instantly (handled by `scroll-animations.ts` + global CSS).
- Touch targets ≥ 44px on mobile (mobile menu uses `--gap-4` padding).
