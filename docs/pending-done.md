Done items moved out of pending.md on 18 Dec 2026.

Linting later (owner, 8 Dec)
- Headings synced to Styles on test (18 Dec, owner "map and sync styles"): the theme CSS that overrode theme.json was removed (12 files; backup `theme-styles-sync-test-20261218.tgz`). Home hero headline, logo wall heading, About closing heading, Strategy eyebrow heading, showcase, approach and process map headings, Contact card titles, article body h2, "published on" title and case study section headings now take theme.json weight and line height. FAQ questions (theme.json Lines style) and blog card titles already followed theme.json; unchanged. Re-measured on 10 pages: all match at 1200; at 375 and 768 the sector names (`.sector-name` h3, line height 1.5) still differ: not changed, owner to say.
- Article text: 17px at 27px comes from theme.json `settings.custom.article`, so it follows theme.json; no change.
- Buttons synced on test (18 Dec): the service hero button now takes theme.json padding 12 by 20 and weight 600 (its padding, weight and line height overrides removed from `site-shell.css`).
- Not possible in Styles (checked 18 Dec): no image filter control for a dark-theme contrast filter, and no muted, loop or controls setting for video (only corner radius). These stay in code.
