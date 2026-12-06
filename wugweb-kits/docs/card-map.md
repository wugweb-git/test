# Card map (editor labels and what each card is)

All cards sit in the inserter category **Wugweb Cards** and share the title prefix `Card ·`. Each clickable card uses the stretched-link pattern (the title is the one link; the whole card is clickable) and the shared states in `assets/css/card-states.css` (tokens: `theme.json` `custom.card`).

| Editor label | Block | Data | Variants (Styles) | Used on |
|---|---|---|---|---|
| Card · Blog post | `wugweb/blog-card` | post | Card, Row, Featured, Landscape, Landscape (image right) | `/blog/` grid, picks, featured, Query Loop patterns |
| Card · Blog post (alias) | `wugweb/editorial-card` | post | same as Blog post (renders through it) | older content |
| Card · Case study (work list) | `wugweb/portfolio-card` | case study | Card, Compact, Row (image left) | `/work/` list, home work grid |
| Card · Case study (related / grid) | `wugweb/case-study-card` | case study | none yet | related work, work grid section |
| Card · Media (image + text) | `wugweb/media-card` | manual | Card, Compact, Stacked, Wide | strips, feature teasers |
| Card · Team member | `wugweb/team-card` | team | Card | About |
| Card · Client logo | `wugweb/client-card` | client | Card | logo bands |
| Card · Industry | `wugweb/industry-card` | industry term | Card | Industries |
| Card · Testimonial | `wugweb/testimonial-card` | manual | Card | quotes |
| Card · Impact | `core/group` + style `card-impact` / `card-impact-expanded` (patterns `card-impact` P-53, `card-impact-expanded` P-54) | manual | Normal (text + one media slot), Expanded (text + large and two square media slots, figures inside the slots) | Impact page: Nawabi Tails and Robin Hood Army normal; community dogs campaign and Animal Writes expanded. Spec: `Notion, test.wugweb.com WordPress build record, "Impact card"` |
| Card · Stat | `wugweb/stat-card` | manual | Card, Dark | numbers |

Only variants that have CSS are listed in the editor. Compact and Row were removed from Team, Client, Industry and Testimonial (they had no styles behind them) and Value from Stat.

Open items: Case study (related / grid) has no variants yet; Media, Team, Client, Industry, Testimonial and Stat keep their own markup and are not yet routed through one shared helper.
