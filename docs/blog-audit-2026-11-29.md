# Blog audit: test.wugweb.com posts

Date: 29 November 2026. Site: test.wugweb.com, 103 published posts (IDs 110 to 214).
Method: every post read in full by Claude, plus a wording-overlap scan and a metadata scan.
Status: findings only. Nothing on the site was changed, and on 7 December all 103 posts were still published as audited.
Source: recovered on 7 December from the 29 November session reply; the report was never saved to a file at the time.
Metadata scores per post: `GitHub/blog_audit.csv`.

Note: post 119 is listed under both Complete and Pending, minor in the original report. Treat it as minor (a leaked excerpt sentence in the body).

## 1. Complete or pending

| Status | Count | Meaning |
|---|---|---|
| Complete | 54 | Finished, on-topic, readable. |
| Pending, minor | 27 | Fixable with a short edit. |
| Pending, major | 22 | Rewrite, remove or decide. |

**Complete (54):** 113, 117, 119, 120, 121, 125, 126, 129, 130, 131, 132, 133, 134, 136, 137, 138, 139, 142, 144, 145, 146, 147, 148, 150, 151, 152, 154, 155, 156, 157, 158, 165, 167, 170, 171, 173, 175 to 181, 183, 184, 187, 204 to 207, 209, 212 to 214

**Pending, minor (27):**
- 110: the title has literal `A\*\*hole` backslashes.
- 123: the excerpt shows a literal `\$0`.
- 111, 112, 116, 119: a leaked excerpt sentence is pasted into the body.
- 116: a shortcut key is missing ("Cmd + " with nothing after it).
- 118: it has 15 items for a "10" title, an empty heading and no intro.
- 127: it says XD is in maintenance mode, then predicts XD will thrive. It also has a dangling "And to address the burning question".
- 140: it has no outcome, and an image caption reads "SHÖRÜÜMMĖ (unverified)".
- 192: the intro says "an agency like can help", with the name missing.
- 128, 141, 149, 153, 163, 169, 172, 195, 201, 210, 211: these are generic filler. 210 is also wrong that HTML sitemaps tell search engines about a new site.
- 122: generic.
- 161: looks lifted, with a "Pendo" caption.
- 174, 198, 199, 202, 203: case studies and notes with garbled or repeated sentences. 199 repeats its networking point twice.

**Pending, major (22):** see section 3.

## 2. Duplicates

**Strong overlap (merge or redirect):**
- 209 and 211 (UX vs CX): same thesis, silos, shared journey map and shared metrics. 209 is the better one, so keep it and redirect 211.
- 189 and 190: 190 repeats 189's "five AI capabilities" list, and both are the same marketing series.
- 157 and 158 (design careers): the AI impact and skills material overlaps heavily.

**Partial overlap (consider consolidating):**
- 133, 195 and 130: "AI augments designers", with the same conclusion in 133 and 195.
- 121, 125 and 126: the accessibility trio, with 126 and 121 both using curb-cut and situational-disability points.
- 145 and 178: product thinking definitions.
- 168, 187 and 212: tech stack and APIs for designers.
- 119, 120 and 112: the same two-typefaces, 8px-spacing and type-scale advice.
- 124, 200 and 146: design handoff.
- 122 and 172: generic branding.
- 198, 202 and 203: they share template text. 198 and 203 share two verbatim sentences, and 198 and 202 share the persona paragraph.

**Text repeated inside the same post:** 124, 200 and 185 paste their whole body twice, once as a wall of text and once as bullets. 168 repeats its opening paragraph, 182 repeats a sentence, and 185's Refero blurb appears four times.

## 3. Content is bad (22)

**Rewrite or remove (15):**
- 124, 200, 185: body pasted twice, empty headings and nonsense wording. 200 says "hangovers" for handovers, and 124 has two empty sections.
- 168: garbled, machine-reworded text with outdated tools.
- 160: reads like a Smashing Magazine piece, with leftover "(Large preview)" captions and broken sentences.
- 162: stats from 2014 to 2018, "Published initially on Goodvidio Blog", and unrelated paragraphs pasted in.
- 143: looks copied from another glossary, with a nonsense "Game up bonuses" heading.
- 159: leftover promo line "Try Design System Manager", a 2023 title, and an empty "Languages:" field.
- 186: mislabelled "Config 2023" updates. It contains a correction note that says most of the items shipped earlier.
- 164: garbled grammar and 2015-era references.
- 135: a database post with a collapsed table and leftover hashtags.
- 166: a personal Netlify rant that names support staff and admits lying and blaming a junior. It's a reputational risk for an agency blog.
- 191: hype with no data. Its "Data Speaks" section has no numbers.
- 182: lifted jokes, a repeated sentence and an unrelated NN/g quote.
- 196: ASOB entry cut off mid-sentence, and vendor blurbs reading "our absurd illustrations".

**Off-topic or stale, decide keep or cut (7):**
- 188: a Gandhi and Epstein summary.
- 189, 190, 194: marketing and AI-search pieces. 194 uses July 2025 stats, has no intro, and says "our research shows" with nothing behind it.
- 193: stale Zero-UI stats and a missing video.
- 197: "trends for 2023".
- 208: Milkbasket review with stale figures and invented acronyms.

## Metadata gaps (from the earlier scan)

- **Average completion:** 94%. 33 posts are at 100%.
- **Body and title:** none are missing.
- **Taxonomies:** 34 posts have none of the 9 custom ones (client, industry and so on).
- **Tags:** 11 posts have none.
- **Excerpts:** 9 are under 40 characters.
- **SEO titles:** 38 lack the "Wugweb" suffix.
- **Schema:** 2 posts (159, 163) have no BlogPosting schema.
- **Indexing:** all 103 are `noindex`, which is expected on a test site.

## Next step

Your call per post: keep, merge, rewrite or delete. Claude can propose one for each of the 49 posts that are not complete, or only for the 22 major ones.
