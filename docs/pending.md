# Wugweb test change record

## 29 Dec 2026: About title and Accordion sync

Test only. Production is untouched.

- Set `core/post-title` font weight to the theme extrabold token (800) in `wugweb-kits/theme.json` and the matching saved Styles record.
- Removed the About hero's local font family, size, weight, line height and tracking overrides so its H1 inherits the page-title theme style.
- Changed only the About hero eyebrow from yellow to the theme neutral 3 colour, with theme label size and semibold weight.
- Kept the existing Accordion "Lines" block style. Reduced its gap from `--gap-3` to `--gap-2` and prevented underlines on the toggle, title and hover title. Retained its existing subtle surface and icon hover.
- Backup: `~/backups/about-title-accordion-test-20261229T003131Z/`.
- Deployment verification and test-only cache purge: pending.
