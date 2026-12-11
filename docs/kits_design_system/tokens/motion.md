# Motion

> **Owner confirmed, 10 Dec 2026:** `--hover-link` and `--selection-brand` are `#DFDFDF` (`--neutral-2`); `::selection` uses `--selection-brand` site-wide.

Source of truth: `src/styles/global.css` `:root`. Motion should be purposeful, calm, and premium — not flashy. Animations go through GSAP (`src/lib/scroll-animations.ts`) for entrances/scroll; CSS tokens drive transitions/hovers.

## Duration (`--duration-*`)

| Token | Value |
|---|---|
| `--duration-instant` | `100ms` |
| `--duration-ms-150` | `150ms` |
| `--duration-fast` | `200ms` |
| `--duration-normal` | `300ms` |
| `--duration-slow` | `400ms` |
| `--duration-xslow` | `500ms` |
| `--duration-ms-500` | `500ms` |
| `--duration-ms-700` | `700ms` |
| `--duration-ms-1000` | `1000ms` |

## Easing (`--easing-*`)

| Token | Value |
|---|---|
| `--easing-in` | `cubic-bezier(0.4, 0, 1, 1)` |
| `--easing-out` | `cubic-bezier(0, 0, 0.2, 1)` |
| `--easing-in-out` | `cubic-bezier(0.4, 0, 0.2, 1)` |
| `--easing-linear` | `linear` |
| `--easing-standard` | `var(--easing-in-out)` |
| `--easing-accelerate` | `var(--easing-in)` |
| `--easing-decelerate` | `var(--easing-out)` |
| `--easing-spring` | `cubic-bezier(0.34, 1.56, 0.64, 1)` |
| `--easing-bounce` | `cubic-bezier(0.34, 1.56, 0.64, 1)` |
| `--easing-smooth` | `cubic-bezier(0.22, 1, 0.36, 1)` |
| `--easing-editorial` | `cubic-bezier(0.16, 1, 0.3, 1)` |

## Transitions (`--transition-*`)

| Token | Value |
|---|---|
| `--transition-page` | `opacity 300ms smooth, transform 300ms smooth` |
| `--transition-overlay` | `opacity 400ms smooth` |

## GSAP System (`src/lib/scroll-animations.ts`)

Single animation system. Attributes:

- `[data-reveal]`: fade + rise on scroll into view (600ms, `power2.out`, rise 16px, start top 88%).
  Owner decision, 11 Dec 2026: every entrance reverses when the element scrolls back out, past either edge, and plays again when it returns. Service tags and the bento reverse too; bento tiles also scale in from 0.95.
- `data-reveal-delay="0.1"`: stagger for card grids.
- `[data-scroll="rise"]`: rise 50px.
- `[data-scroll="scale"]`: scale 0.95 to 1.
- `[data-scroll="fade-up"]`: fade + 30px rise.
- `[data-scroll="parallax"]`: parallax scrub.

Reduced motion is respected (elements just appear).

## Hover Presets (CSS)

| Token | Effect |
|---|---|
| `--hover-button` | scale 1.02 + `--shadow-xs` |
| `--hover-card` | translateY(-4px) + `--shadow-md` |
| `--hover-image` | scale 1.03 |
| `--hover-link` | color → `--color-accent-primary` |
| `--hover-icon` | opacity → 1 |
| `--hover-input` | border-color → `--fg` |

## Focus (`--focus-*`)

| Token | Value |
|---|---|
| `--focus-primary` | `2px solid var(--color-accent-primary)` |
| `--focus-secondary` | `2px solid var(--color-accent-blue)` |
| `--focus-brand` | `2px solid var(--color-accent-primary)` |
| `--focus-input` | `2px solid var(--color-accent-blue)` |
| `--focus-button` | `2px solid var(--color-accent-primary)` |

## Selection

```css
::selection { background: var(--selection-brand); color: var(--color-ash); }
```

| Token | Value |
|---|---|
| `--selection-brand` | `var(--color-accent-primary)` |
| `--selection-inverse` | `var(--neutral-10)` |
| `--selection-dark` | `var(--neutral-8)` |
| `--selection-light` | `var(--neutral-1)` |

## Cursor

| Token | Value |
|---|---|
| `--cursor-pointer` | `pointer` |
| `--cursor-grab` | `grab` |
| `--cursor-dragging` | `grabbing` |
| `--cursor-disabled` | `not-allowed` |
| `--cursor-loading` | `progress` |

> **Owner decision, 11 Dec 2026:** tokens added so no timing or curve is typed by hand: `--easing-snap-open` `cubic-bezier(0, 1, 0, 1)` and `--easing-snap-close` `cubic-bezier(1, 0, 1, 0)` (accordion height), `--duration-ms-1500` `1500ms` (line draws and pulses, 1.5s and 1.6s), `--duration-marquee` `28s` (marquee loop). Durations between steps use the nearest step: 350ms and 450ms to 300 and 400, 550ms and 600ms to 500, 120ms to 100.
