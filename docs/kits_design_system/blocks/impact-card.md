# Impact Card

**Status:** built, kept by the owner (2026-12-06) · **Live on:** test.wugweb.com `/impact/` (page 55), section "Where we've put our capabilities to work."
**Source:** core blocks only (Group, Columns, Cover, Paragraph, Heading, Buttons). No PHP block, no script.
**Styles:** `wugweb-kits/styles/cards/card-impact.json` ("Card: Impact"), `wugweb-kits/styles/cards/card-impact-expanded.json` ("Card: Impact, expanded")
**Patterns:** `wugweb-kits/patterns/card-impact.php` (P-53), `wugweb-kits/patterns/card-impact-expanded.php` (P-54), category Cards
**States and layout CSS:** `wugweb-kits/assets/css/card-states.css` (block "Impact card, two variants")
**Card map:** `wugweb-kits/docs/card-map.md`, row "Card · Impact"
**Last verified:** 2026-12-06, theme 0.9.259

One card per impact: a CSR campaign, a platform, a sponsorship or a partner.
Everything about the impact sits inside its card: label, heading, text, the
source line, the button, the images and the figures. Nothing about one impact
sits outside its card.

---

## 1. Classification

| Question | Answer |
|---|---|
| Tier | **Card pattern** built from core blocks, with a Group block style per variant |
| Variants | **Normal** and **Expanded** (below) |
| Animated? | No scroll animation of its own. Count-up on figures comes from the `is-style-counter` paragraph style |
| Siblings | [Bento Block](bento-block.md) · CTA split card (`is-style-cta-split`) |

---

## 2. Variants

| Variant | Style (class) | Pattern | Media | Figures | Use for |
|---|---|---|---|---|---|
| Normal | "Card: Impact" (`is-style-card-impact`) | P-53 | one 4:3 slot | none in media; bold in text | a partner or sponsorship told in one paragraph (Nawabi Tails, Robin Hood Army) |
| Expanded | "Card: Impact, expanded" (`is-style-card-impact-expanded`) | P-54 | one large slot (16:9 or 3:2) and two 1:1 slots | inside the media slots, bottom left | a campaign or platform with sourced figures (community dogs campaign, Animal Writes) |

Pick by content, not by importance: Expanded only when there are figures and
at least three images to show.

---

## 3. Anatomy

```
div.wp-block-group.is-style-card-impact[-expanded]      Group, style from styles/cards/*.json
└─ div.wp-block-columns (stacks on mobile)
   ├─ div.wp-block-column 55% / 60%   text
   │  ├─ p.is-style-chip               label, "Type · Role"
   │  ├─ h3                            impact name, a claim
   │  ├─ p                             what happened and Wugweb's part; figures in <strong>
   │  ├─ p.has-small-font-size         source line, "Figures: source, month year." (Expanded, when figures shown)
   │  └─ div.wp-block-buttons          one button, opens the partner's site or the coverage
   └─ div.wp-block-column 45% / 40%   media
      ├─ div.wp-block-cover.impact-slot[.impact-slot--stat]   large slot
      │  └─ p.is-style-counter (h4) + p.impact-stat-label (small)   when it carries a figure
      └─ div.wp-block-columns.is-not-stacked-on-mobile          Expanded only: two 1:1 slots side by side
```

Card order on a page alternates text and media sides: text first, media first,
text first, media first. Swap the two columns in the editor; do not add CSS.

---

## 4. Tokens

| Property | Token |
|---|---|
| Card surface | `--wp--preset--color--neutral-8` (style file) |
| Card radius | `--wp--custom--radius--lg` |
| Card padding | `--wp--preset--spacing--g-6` (Expanded also uses it as block gap) |
| Slot placeholder | Cover overlay `neutral-5`, dim 100 (lower the dim when an image is added) |
| Figure size | font size preset `h4`; line height `--core-line-height-tight` |
| Figure label | font size preset `small`; width `--measure-min`; opacity `--opacity-90` |
| Bold figures in text | `--font-weight-semibold`, `--color-text-primary` |
| Focus ring | `--color-accent-primary`, 2px, offset 3px (same as every card) |
| Motion | `--duration-normal`, `--easing-smooth`, `--card-media-dur`, `--card-ease`, `--card-zoom` |

No borders (house rule: borders only when translucent). No yellow surface.

---

## 5. States

The card is not a link, so it does not lift or press.

| State | What changes | Condition |
|---|---|---|
| Rest | surface `neutral-8` | |
| Hover | surface tints 8% towards `neutral-0`; slot images scale to `--card-zoom` | `(hover:hover) and (pointer:fine)` and motion allowed |
| Focus | 2px ring around the whole card | a link or button inside has `:focus-visible` |
| Reduced motion | no transition, no zoom | `prefers-reduced-motion: reduce` |
| Empty slot | grey placeholder with the slot's ratio as its label | no image set yet |

---

## 6. Content rules

- Figures appear in two places only: inside a media slot (Expanded) or bold in
  the body text. Never as a separate counter row or tile under the text, and
  never larger than the card heading.
- Every figure has a source line in the same card, with month and year.
- One button per card. Label says where it goes ("Visit Nawabi Tails", "Read about the campaign").
- British English, sentence case, no dashes. Client names only where permission is on record.
- Alt text for each image is written after looking at the image.

---

## 7. Responsive

| Width | Behaviour |
|---|---|
| < 782px | text and media columns stack; text first for text-first cards, media first for media-first cards; the two 1:1 slots stay side by side |
| ≥ 782px | columns side by side at 55/45 (Expanded) or 60/40 (Normal) |

Checked at 375px and 1280px: no horizontal overflow.

---

## 8. Editor

- Insert from Patterns > Cards: "Card: Impact" or "Card: Impact, expanded".
- To switch variant: select the outer Group, Styles panel, pick the other card style. Then add or remove the two square slots.
- To change colour, radius or padding for every impact card: Styles > Blocks > Group > the card style. Do not set them on one card.
- Image: select the slot (Cover), Replace, choose the image, then lower the overlay to keep any figure readable.
