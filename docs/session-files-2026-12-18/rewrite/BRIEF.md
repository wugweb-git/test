# Brief: rewrite flagged Wugweb blog posts from their own material

~~Site: Wugweb (UX, product design and digital agency) blog. Readers: founders, product managers and designers.~~
~~Each post: `src/<ID>.html` (WordPress block markup, the current body) and `src/<ID>.meta.txt` (title, date, excerpt, SEO fields).~~
~~Write `out/<ID>.html` (the new body, WordPress block markup) and `out/<ID>.notes.md`.~~

## ~~The problem flagged for each post (audit, 29 Nov)~~
- ~~135: database post with a collapsed table.~~
- ~~143: looks copied from another glossary.~~
- ~~159: a 2023 title; design systems list.~~
- ~~160: reads like a Smashing Magazine piece with broken sentences.~~
- ~~162: stats from 2014 to 2018, "Published initially on Goodvidio Blog", unrelated paragraphs pasted in.~~
- ~~164: garbled grammar and 2015-era references.~~
- ~~166: personal Netlify rant that names support staff and admits lying and blaming a junior. Reputational risk.~~
- ~~168: garbled, machine-reworded text with outdated tools; repeats its opening paragraph.~~
- ~~182: lifted jokes, a repeated sentence and an unrelated NN/g quote.~~
- ~~185: body pasted twice (wall of text, then bullets), empty headings, nonsense wording.~~
- ~~186: mislabelled "Config 2023" updates; contains a correction note saying most items shipped earlier.~~
- ~~188: a Gandhi and Epstein summary (off-topic for the blog).~~
- ~~189, 190, 194: marketing and AI-search pieces. 194 uses July 2025 stats, has no intro, says "our research shows" with nothing behind it.~~
- ~~191: hype with no data; its "Data Speaks" section has no numbers.~~
- ~~193: stale Zero-UI stats and a missing video.~~
- ~~196: ASOB entry cut off mid-sentence.~~
- ~~197: "trends for 2023".~~
- ~~200: body pasted twice, empty headings, nonsense wording.~~
- ~~208: Milkbasket review with stale figures and invented acronyms.~~

## ~~Rules (binding, from the owner)~~
1. ~~**Rewrite from the post's own material only.** Keep its topic, title and argument. Never invent a fact, number, quote, client, study, name or source. Never write "our research shows" or similar without a source in the post.~~
2. ~~**Numbers**: keep a number only if the post gives its source; then state the year and source in the sentence ("In 2016, Animoto reported..."). A number with no source is cut, or turned into a qualitative statement. Do not update numbers from your own knowledge.~~
3. ~~**Dated posts** (a year in the title, like 2023): keep them framed as of that year; never claim they describe today.~~
4. ~~**Remove**: pasted duplicates, promo lines, "published initially on" lines that are not attribution of a quote, named private individuals (support staff etc.), admissions of lying or blaming staff, lifted jokes, unrelated quotes, garbled sentences that cannot be mended.~~
5. ~~**Keep attribution** where the post quotes or uses a named source's idea: credit it in the sentence.~~
6. ~~**Images**: keep every image block exactly as it is (same `src`, same alt), placed in the section it belongs to. Never add images. Remove an image only if its section is removed; list it in notes.~~
7. ~~**Links**: keep existing links that still fit. Never add links to sites outside the post. Never invent URLs.~~
8. ~~**Copy rules**: British English (organise, colour, optimise, behaviour), sentence case headings, **no en or em dashes anywhere** (use commas, colons or full stops; ranges as "3 to 5"), no exclamation hype, no "In today's fast-paced world", no filler. Plain, confident, specific.~~
9. ~~**Structure**: a 2 to 3 sentence intro that says what the reader gets (no H2 before it); 3 to 6 H2 sections with descriptive sentence-case headings, H3 where useful; short paragraphs (2 to 4 sentences); lists where the content is a list; a closing section with a clear takeaway. No H1 in the body (the theme prints the title). No FAQ section, no HowTo, no keyword stuffing.~~
10. ~~**Length**: as long as the real material supports, usually 700 to 1,200 words. Do not pad.~~
11. ~~**Markup**: WordPress blocks only, same style as the source, e.g.~~
   ~~`<!-- wp:paragraph --><p>Text</p><!-- /wp:paragraph -->`~~
   ~~`<!-- wp:heading {"anchor":"slug-of-heading"} --><h2 class="wp-block-heading" id="slug-of-heading">Heading</h2><!-- /wp:heading -->`~~
   ~~`<!-- wp:heading {"level":3,"anchor":"x"} --><h3 class="wp-block-heading" id="x">Heading</h3><!-- /wp:heading -->`~~
   ~~`<!-- wp:list --><ul class="wp-block-list"><!-- wp:list-item --><li>Item</li><!-- /wp:list-item --></ul><!-- /wp:list -->`~~
   ~~Tables: `<!-- wp:table --><figure class="wp-block-table"><table><thead><tr><th>A</th></tr></thead><tbody><tr><td>1</td></tr></tbody></table></figure><!-- /wp:table -->`~~
   ~~Quote: `<!-- wp:quote --><blockquote class="wp-block-quote"><!-- wp:paragraph --><p>..</p><!-- /wp:paragraph --></blockquote><!-- /wp:quote -->`~~
   ~~Use curly apostrophes (’) as the source does.~~
12. ~~**If a post cannot be fixed honestly** from its own material (for example almost all of it is unsourced numbers, or it is off-topic like 188), still produce the best honest version you can from what is there, and say so plainly at the top of the notes.~~

## ~~notes.md for each post~~
- ~~One line: what was wrong and what you did.~~
- ~~Removed: each removed item (numbers without source, named people, images, links), one line each.~~
- ~~Proposed excerpt: one or two sentences, 120 to 160 characters, British English, no dashes, from the post's own content.~~
- ~~Anything the owner must decide.~~

~~Do not run any command against a server. Work only in this folder.~~
