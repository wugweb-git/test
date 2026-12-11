# Borders / Stroke

Source of truth: `src/styles/global.css` `:root`. Never hardcode border widths or colors.

## Stroke Width Scale

> **Owner decision, 11 Dec 2026:** no outlines or strokes. `--stroke-card`, `--stroke-button`, `--stroke-divider` and `--stroke-hero` are 0; hover uses shadow, not a border. `--stroke-input` and `--stroke-focus` stay for form fields and focus rings.

| Token | Value |
|---|---|
| `--stroke-hairline` | `0.5px` |
| `--stroke-thin` | `1px` |
| `--stroke-regular` | `2px` |
| `--stroke-medium` | `3px` |
| `--stroke-thick` | `4px` |
| `--stroke-heavy` | `6px` |

## Semantic Stroke

| Token | Value |
|---|---|
| `--stroke-card` | `0` (no strokes, owner 11 Dec 2026) |
| `--stroke-button` | `0` (no strokes, owner 11 Dec 2026) |
| `--stroke-input` | `var(--stroke-thin)` |
| `--stroke-focus` | `var(--stroke-regular)` |
| `--stroke-divider` | `0` (no strokes, owner 11 Dec 2026) |
| `--stroke-hero` | `0` (no strokes, owner 11 Dec 2026) |

## Border Colors

| Token | Value |
|---|---|
| `--line` | `rgba(255, 255, 255, 0.05)` |
| `--line-strong` | `rgba(255, 255, 255, 0.12)` |
| `--color-border-subtle` | `#2B2B2B` |
| `--color-border-strong` | `var(--neutral-5)` |

## Usage

```css
border: var(--stroke-thin) solid var(--line);
outline: var(--focus-primary); /* = 2px solid var(--color-yellow) (owner, 10 Dec 2026) */
```
