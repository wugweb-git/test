# Brief: small fixes to Wugweb blog posts (test.wugweb.com)

~~Each post: `src/<ID>.html` (current WordPress block markup) and `src/<ID>.meta.txt`. Write `out/<ID>.html` (the fixed body) and `out/<ID>.notes.md`.~~
~~These are SMALL FIXES, not rewrites. Change only what the fault below needs. Keep everything else byte for byte: structure, headings, heading anchors/ids, images (same src and alt), links, lists, tone.~~

## ~~Faults (owner said "do it")~~
- ~~111, 112, 116, 119: a sentence from the excerpt has leaked into the body (usually a stray line at the top or repeated summary). Remove the leaked sentence only.~~
- ~~118: title says 10 takeaways but the body has 15 items, and there is no intro. Add a 2 to 3 sentence intro from the post's own material. Bring the list to 10 only by merging items that genuinely overlap, keeping their content; if that is not honest, leave 15 and say so in notes.~~
- ~~127: says Adobe XD is in maintenance mode, then predicts XD will thrive. Make the closing consistent with the maintenance-mode point (the post is dated July 2023). Do not add facts.~~
- ~~140: dashboard case study with no outcome. Add a short closing section that sums up what the post itself shows was done. Never invent results or numbers.~~
- ~~122, 128, 141, 149, 153, 163, 169, 172, 195, 201, 210: generic filler. Cut empty filler sentences and clichés ("In today's fast-paced world", "revolutionise", "unleash", hype), tighten wording; keep every real point. 210: it wrongly says HTML sitemaps tell search engines about a new site (that is what XML sitemaps do); correct that sentence.~~
- ~~161: looks lifted from another source and has a "Pendo" caption. Fix the caption so it is plain and accurate (keep the image). Note in notes which passages look lifted; do not rewrite the whole post.~~
- ~~174, 198, 199, 202, 203: garbled or repeated sentences. Mend or remove them. 199 repeats its networking point: keep one.~~

## ~~Rules~~
- ~~Never invent a fact, number, quote, name, source or result. Keep numbers as they are.~~
- ~~British English spelling in sentences you touch (organise, colour, behaviour). No en or em dashes anywhere in the output (use commas, colons or full stops). Do not touch titles.~~
- ~~WordPress block markup only, same style as the source; every block comment opened is closed. No H1.~~
- ~~Keep curly apostrophes as the source has them.~~

## ~~notes.md~~
~~One line: the fault and what you changed. Then "Changes": each change as current → new (short quotes). Then anything the owner must decide.~~

~~Work only in this folder. Run no command against any server.~~
