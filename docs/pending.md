# test.wugweb.com: pending

Updated 18 Dec 2026. Open items first; parked items are in their sections at the bottom; done items are in git history, the governance DB-writes table and the Notion build record; standing rulings and rules are in `docs/rulings.md`. Work done on test counts as done on production (owner, 18 Dec).

## Open: work (Claude can do on the owner's go)

- Rank Math: `www.test` DNS record (owner, hPanel). Links ratio: the analyser warning is from its 8 Dec run (35 internal, 20 external links on Home); Home now has 42 internal and 9 external (18 Dec), so it clears when the analyser is run again in wp-admin.
- 17 of 19 published case studies have no tools: owner asked to add them (18 Dec). Checked each case study's own text and fields against the 245 tool names: none names a tool (only 481 OutSystems and 485 AWS, Serverless, already ticked; "Framer" appears only as the section label "Framer site copy"). Nothing ticked; a source listing each project's tools is needed.
- Block folders regrouped on test (owner, 18 Dec): `inc/core/blocks/<group>/<block>`, groups from each block's category (cards 10, components 6, marketing 4, page-parts 8, sections 25, unused 10); block names unchanged, 63 blocks register; paths fixed in bootstrap, block bindings, core heroes, case study post, service tags. Backup `theme-block-groups-test-20261218.tgz`. Test showed an error page for about a minute during the swap (one missed path, fixed).

## Parked and backlog

### Open: work (Claude can do on the owner's go)

- Block map (`wugweb-kits/docs/block-map.md`): owner, 18 Dec: keep all 63 blocks (the 8 Dec merge, pattern and retire proposal is dropped) and keep the map in sync with the theme.
