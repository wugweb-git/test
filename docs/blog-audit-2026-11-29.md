# Blog audit: test.wugweb.com posts

~~Date: 29 November 2026. Site: test.wugweb.com, 103 published posts (IDs 110 to 214).~~
~~Method: every post read in full by Claude, plus a wording-overlap scan and a metadata scan.~~
~~Status (17 Dec 2026): **complete on test.** Every finding is fixed or answered by the owner; all items below are struck. wugweb.com not changed. On test: the 22 major posts rewritten or restructured, 22 minor posts fixed, 211 merged into 209 (draft), 159 back to its 2023 title and address, 186 retitled, excerpts written. 106 posts published on test (102 of this audit, plus 3375, 3587, 3588, 3589). Only open item: moving the work to wugweb.com done 18 Dec (owner push).~~
~~Original status (29 Nov): findings only. Nothing on the site was changed, and on 7 December all 103 posts were still published as audited.~~
~~Since then (7 December, evening): 104 posts are published; the extra one is 3375, the Philips tablet assisted selling app research post, which is not part of this audit. 27 posts in this audit also show en or em dashes in their text (list in `docs/pending.md`). Done on test 17 Dec: 0 dashes in published items.~~
~~Source: recovered on 7 December from the 29 November session reply; the report was never saved to a file at the time.~~
~~Metadata scores per post: the table at the end, from `GitHub/blog_audit.csv`.~~

~~Note: post 119 is listed under both Complete and Pending, minor in the original report. Treat it as minor (a leaked excerpt sentence in the body).~~

## ~~1. Complete or pending~~

| ~~Status~~ | Count | Meaning |
|---|---|---|
| ~~Complete~~ | 54 | Finished, on-topic, readable. |
| ~~Pending, minor~~ | 27 | Fixable with a short edit. ~~All 27~~ done or answered on test 17 Dec. |
| ~~Pending, major~~ | 22 | Rewrite, remove or decide. ~~All 22~~ done on test 17 Dec (section 3). |

~~**Complete (54):** 113, 117, 119, 120, 121, 125, 126, 129, 130, 131, 132, 133, 134, 136, 137, 138, 139, 142, 144, 145, 146, 147, 148, 150, 151, 152, 154, 155, 156, 157, 158, 165, 167, 170, 171, 173, 175 to 181, 183, 184, 187, 204 to 207, 209, 212 to 214~~

~~**Pending, minor (27):** all done on test 17 Dec.~~
- ~~110: the title has literal `A\*\*hole` backslashes. Fixed on test (checked 17 Dec).~~
- ~~123: the excerpt shows a literal `\$0`. Fixed on test (checked 17 Dec).~~
- ~~111, 112, 116, 119: a leaked excerpt sentence is pasted into the body. Fixed on test 17 Dec (owner: "do it"). Leaked line removed in 112 and 116; none found in 111 and 119, left unchanged.~~
- ~~116: a shortcut key is missing ("Cmd + " with nothing after it). Fixed on test (checked 17 Dec).~~
- ~~118: it has 15 items for a "10" title, an empty heading and no intro. (17 Dec: no empty heading left; item count and intro not checked.) Fixed on test 17 Dec (owner: "do it"). Intro added; list stays at 15 (only one pair overlaps), title unchanged.~~
- ~~127: it says XD is in maintenance mode, then predicts XD will thrive. It also has a dangling "And to address the burning question". (17 Dec: the dangling line is gone; the XD point not checked.) Fixed on test 17 Dec (owner: "do it"). Closing now matches the maintenance-mode point.~~
- ~~140: it has no outcome, and an image caption reads "SHÖRÜÜMMĖ (unverified)". (17 Dec: caption gone; outcome not checked.) Fixed on test 17 Dec (owner: "do it"). Closing summary of the work added, no results invented.~~
- ~~192: the intro says "an agency like can help", with the name missing. Fixed on test (checked 17 Dec).~~
- ~~128, 141, 149, 153, 163, 169, 172, 195, 201, 210, 211: these are generic filler. 210 is also wrong that HTML sitemaps tell search engines about a new site. Fixed on test 17 Dec (owner: "do it"). Filler cut, every point kept; 210 now says XML sitemaps tell search engines about a new site.~~
- ~~122: generic. Fixed on test 17 Dec (owner: "do it"). Filler cut.~~
- ~~161: looks lifted, with a "Pendo" caption. Fixed on test 17 Dec (owner: "do it"). Image alt is now plain and keeps the Pendo credit; passages that look lifted are listed in the notes, not rewritten.~~
- ~~174, 198, 199, 202, 203: case studies and notes with garbled or repeated sentences. 199 repeats its networking point twice. Fixed on test 17 Dec (owner: "do it"). Garbled sentences mended; 199 keeps one networking section (no page linked to the removed anchor).~~

~~**Pending, major (22):** see section 3 all done on test 17 Dec, see section 3.~~

## ~~2. Duplicates~~

~~**Strong overlap (merge or redirect):**~~
- ~~209 and 211 (UX vs CX): same thesis, silos, shared journey map and shared metrics. 209 is the better one, so keep it and redirect 211. Merged on test 17 Dec (owner): 211's two points not in 209 (inconsistent tone and messaging; optimising one touchpoint at the expense of the journey) added to 209; 211 set to draft (no redirect, per the slug rule); the link in 142 now points to 209. 211's Netflix, Nike and Apple examples left out: no source.~~
- ~~189 and 190: 190 repeats 189's "five AI capabilities" list, and both are the same marketing series. Owner, 17 Dec: different posts, both kept.~~
- ~~157 and 158 (design careers): the AI impact and skills material overlaps heavily. Owner, 17 Dec: different posts, both kept.~~

~~**Partial overlap (consider consolidating):** Owner, 17 Dec: all kept as they are.~~
- ~~133, 195 and 130: "AI augments designers", with the same conclusion in 133 and 195. Owner, 17 Dec: kept as is.~~
- ~~121, 125 and 126: the accessibility trio, with 126 and 121 both using curb-cut and situational-disability points. Owner, 17 Dec: kept as is.~~
- ~~145 and 178: product thinking definitions. Owner, 17 Dec: kept as is.~~
- ~~168, 187 and 212: tech stack and APIs for designers. Owner, 17 Dec: kept as is.~~
- ~~119, 120 and 112: the same two-typefaces, 8px-spacing and type-scale advice. Owner, 17 Dec: kept as is.~~
- ~~124, 200 and 146: design handoff. (124 restructured on test 17 Dec, see below.) Owner, 17 Dec: kept as is.~~
- ~~122 and 172: generic branding. Owner, 17 Dec: kept as is.~~
- ~~198, 202 and 203: they share template text. 198 and 203 share two verbatim sentences, and 198 and 202 share the persona paragraph. Owner, 17 Dec: kept as is.~~

~~**Text repeated inside the same post:** 124, 200 and 185 paste their whole body twice, once as a wall of text and once as bullets. 168 repeats its opening paragraph, 182 repeats a sentence, and 185's Refero blurb appears four times. All removed on test 17 Dec (rewrites, section 3).~~

## ~~3. Content is bad (22)~~

~~All 22 below rewritten on test, 17 Dec (owner: "fix it"): 124 restructured earlier; the other 21 rewritten from their own material only. 166 and 188 are the owner's own posts (owner, 17 Dec): kept. Duplicates and garbled text removed, unsourced numbers cut (kept only where the post names the source, with its year), dated posts framed as of their year, British English, sentence case headings, no dashes, every image and link kept except 162 (two Android chart images and a StatCounter link, with the unrelated section), 182 (NN/g link, with the quote), 193 (Statista link, with the stale Alexa figures) and 208 (fmi.org link, with the dated forecast). New excerpts on all 21. All return 200. Backup `blog-rewrite-before-test-20261217.sql.gz`.~~

~~Still for the owner:~~
- ~~159: title says 2026, content is a 2023 list (images folder "in-2023"); SEO title and description promise an AI section the post does not have. Owner, 17 Dec: a 2023 post. Notion Blogs POST-0071: title "Future-Proofing Your Designs: The Top 10 Design Systems for UX/UI Designers in 2023", slug future-proofing-your-designs-the-top-10-design-systems-for-ux-ui-designers-in-2023, published 13 Mar 2023. On test (and wugweb.com) the title, slug and SEO fields were changed to 2026; date is still 13 Mar 2023. Done on test 17 Dec (owner: yes): title, slug and SEO fields back to the 2023 version; the 10 posts linking to it and its canonical now use the 2023 address; the 2026 address returns 404.~~
- ~~160: reads as another author's first-person piece (mentions Vitaly Friedman); check rights or add attribution. Owner, 17 Dec: ignore.~~
- ~~186: title says "from Config 2023" but many items shipped earlier; consider a new title. Done on test 17 Dec (owner): title now "15 Must-Know Figma Features in 2023", SEO title and description to match; slug unchanged.~~
- ~~188: owner's own post, kept (17 Dec). The text on test, UAT and wugweb.com credits "David Epstein" in three sentences; owner says Epstein was not in the original. Remove the Epstein attribution? (open) Owner, 17 Dec: no, the Epstein sentences stay.~~
- ~~194: the post puts Rogers' tipping point at 20% (most summaries say about 16%); the OpenAI 2025 report is named but not linked. Owner, 17 Dec: ignore.~~
- ~~197: title says "in 2023"; its publish date is 20 Jul 2026 on test, on UAT and in the Notion Blogs entry (POST-0099 Publish Date). No earlier date is recorded in any of them; the first publish date needs the owner. Owner, 17 Dec: so be it; date stays 20 Jul 2026.~~
- ~~208: meme image 13 may count as a lifted joke. Owner, 17 Dec: keep.~~
- ~~164: Don Norman book link is an amzn.to short link (possibly affiliate). Owner, 17 Dec: keep.~~
- ~~191: short (467 words; was 631) once the unsourced 49%, 51% and 36% were cut. No source on test, UAT or wugweb.com. Owner to give the source to put them back. Done on test 17 Dec (owner): the 49%, 51% and 36% figures are back in "AI is the new baseline for CX", without a source.~~
- ~~Changed heading anchors in 191 and 193; inbound links to old anchors not checked. Fixed 17 Dec: the old anchors are back on the new headings (5 in 191, 11 in 193); no published page on test links to any of them. Three 193 anchors have no heading now (intro, Wii video, Project Soli) and land at the top of the post.~~

~~**Rewrite or remove (15):** owner, 17 Dec: fix all.~~
- ~~124, 200, 185: body pasted twice, empty headings and nonsense wording. 200 says "hangovers" for handovers (fixed on test 17 Dec), and 124 has two empty sections. 124 done on test 17 Dec: the body pasted twice is now one copy; intro, five H2 sections (Functionality, Feasibility, Familiarity, Flexibility, Finesse) each with its own paragraphs, a "What I look for" H3 and its checklist, an "Example: links" H3, and "Closing thoughts". Wording kept, except: the title repeated at the start removed; the sentence about an unlinked coding essay removed; broken sentences mended ("This is a vast arena…", "I’m neither an accessibility…", "Design patterns are mostly constant…", "stick close to existing conventions"). Owner, 17 Dec: fix it. Rewritten on test 17 Dec.~~
- ~~168: garbled, machine-reworded text with outdated tools. Owner, 17 Dec: fix it. Rewritten on test 17 Dec.~~
- ~~160: reads like a Smashing Magazine piece, with leftover "(Large preview)" captions and broken sentences. (17 Dec: the 4 "(Large preview)" links removed on test.) Owner, 17 Dec: fix it. Rewritten on test 17 Dec.~~
- ~~162: stats from 2014 to 2018, "Published initially on Goodvidio Blog", and unrelated paragraphs pasted in. Owner, 17 Dec: fix it. Rewritten on test 17 Dec.~~
- ~~143: looks copied from another glossary, with a nonsense "Game up bonuses" heading. (17 Dec: empty heading removed on test.) Owner, 17 Dec: fix it. Rewritten on test 17 Dec.~~
- ~~159: leftover promo line "Try Design System Manager", a 2023 title, and an empty "Languages:" field. (17 Dec: both removed on test; the 2023 title is unchanged.) Owner, 17 Dec: fix it. Rewritten on test 17 Dec.~~
- ~~186: mislabelled "Config 2023" updates. It contains a correction note that says most of the items shipped earlier. Owner, 17 Dec: fix it. Rewritten on test 17 Dec.~~
- ~~164: garbled grammar and 2015-era references. Owner, 17 Dec: fix it. Rewritten on test 17 Dec.~~
- ~~135: a database post with a collapsed table and leftover hashtags. (17 Dec: hashtag line removed on test.) Owner, 17 Dec: fix it. Rewritten on test 17 Dec.~~
- ~~166: a personal Netlify rant that names support staff and admits lying and blaming a junior. It's a reputational risk for an agency blog. Owner, 17 Dec: the owner's own post, keep it as written, Netlify named. Rewritten on test 17 Dec.~~
- ~~191: hype with no data. Its "Data Speaks" section has no numbers. Owner, 17 Dec: fix it. Rewritten on test 17 Dec.~~
- ~~182: lifted jokes, a repeated sentence and an unrelated NN/g quote. Owner, 17 Dec: fix it. Rewritten on test 17 Dec.~~
- ~~196: ASOB entry cut off mid-sentence, and vendor blurbs reading "our absurd illustrations". (17 Dec: now "these absurd illustrations" on test; the cut-off ASOB entry is unchanged.) Owner, 17 Dec: fix it. Rewritten on test 17 Dec.~~

~~**Off-topic or stale, decide keep or cut (7):** owner, 17 Dec: keep and fix all.~~
- ~~188: a Gandhi and Epstein summary. Owner, 17 Dec: the owner's own post, keep it. Rewritten on test 17 Dec. Epstein attribution still open (above).~~
- ~~189, 190, 194: marketing and AI-search pieces. 194 uses July 2025 stats, has no intro, and says "our research shows" with nothing behind it. Owner, 17 Dec: fix it; 189 and 190 are different posts. All three rewritten on test 17 Dec.~~
- ~~193: stale Zero-UI stats and a missing video. Owner, 17 Dec: fix it. Rewritten on test 17 Dec.~~
- ~~197: "trends for 2023". Owner, 17 Dec: fix it. Rewritten on test 17 Dec.~~
- ~~208: Milkbasket review with stale figures and invented acronyms. Owner, 17 Dec: fix it. Rewritten on test 17 Dec.~~

## ~~Metadata gaps (from the earlier scan)~~

- ~~**Average completion:** 94%. 33 posts are at 100%.~~
- ~~**Body and title:** none are missing.~~
- ~~**Taxonomies:** 34 posts have none of the 9 custom ones (client, industry and so on). (17 Dec: 0; every published post has at least one, discipline on all.)~~
- ~~**Tags:** 11 posts have none. (17 Dec: all 103 audited posts have tags. The 3 without tags, 3587, 3588 and 3589, were added on 7 Dec, after this audit; they have a category and services.)~~
- ~~**Excerpts:** 9 are under 40 characters. Done 17 Dec on test: 110, 3375, 3587, 3588, 3589 written; 0 published posts now under 40 characters. (17 Dec: 1 of the audited posts, 110 at 31 characters. Outside this audit, 3375, 3587, 3588 and 3589 have no excerpt.)~~
- ~~**SEO titles:** 38 lack the "Wugweb" suffix. Owner rule, 17 Dec: not a fault. (17 Dec: 41 of 107 published posts. Not a fault: the site adds " | Wugweb" only when the title fits in 60 characters with it.)~~
- ~~**Schema:** 2 posts (159, 163) have no BlogPosting schema. Both show BlogPosting on test (checked 17 Dec).~~
- ~~**Indexing:** all 103 are `noindex`, which is expected on a test site.~~

## ~~Metadata scores per post (29 November scan)~~

~~From `GitHub/blog_audit.csv` (103 rows). Completion is the share of expected fields filled. Characters are counted on the stored text. The full SEO description, excerpt and share image address for each post stay in the CSV.~~

| ~~ID~~ | Title | Date | Words | Completion % | Missing fields | SEO title | Description chars | Excerpt chars | Featured image alt |
|---|---|---|---|---|---|---|---|---|---|
| ~~110~~ | 10 A\*\*hole Design Patterns | 2020-04-06 | 653 | 82 | tags; seo_title; taxonomy(any of 9) | 10 Unethical UX Patterns That Put Profit Before People | 149 | 133 | 10 A**hole Design Patterns |
| ~~111~~ | 10 Confessions of a Product Designer | 2021-08-27 | 881 | 82 | tags; seo_title; no_placeholder | Product Designer Confessions: 10 Things We Rarely Admit | 148 | 128 | 10 Confessions of a Product Designer |
| ~~112~~ | 10 Essential Skills for the Modern UI & UX Designer | 2022-09-22 | 895 | 100 | none | 10 Essential UI/UX Designer Skills to Master \| Wugweb | 151 | 129 | 10 Essential Skills for the Modern UI & UX Designer |
| ~~113~~ | 10 Features I’m Loving in Framer Right Now | 2023-06-08 | 892 | 94 | tags | Framer Features: 10 I'm Loving for Web Design Now \| Wugweb | 155 | 128 | 10 Features I’m Loving in Framer Right Now |
| ~~116~~ | 10 Figma Tricks I Wish I Knew Earlier | 2022-03-15 | 902 | 94 | tags | Figma Tips and Tricks: 10 I Wish I Knew Earlier \| Wugweb | 149 | 125 | 10 Figma Tricks I Wish I Knew Earlier |
| ~~117~~ | 10 Hacks for Illustrating and Drawing in Figma | 2022-03-08 | 896 | 94 | tags | Illustrating in Figma: 10 Hacks for Faster Drawing \| Wugweb | 158 | 134 | 10 Hacks for Illustrating and Drawing in Figma |
| ~~118~~ | 10 Key Takeaways from Google’s Material Design Guidelines | 2021-02-20 | 635 | 88 | seo_title; taxonomy(any of 9) | 10 Key Takeaways from Google's Material Design Guidelines | 146 | 110 | 10 Key Takeaways from Google’s Material Design Guidelines |
| ~~119~~ | 10 Principles for Typography in UI Design | 2020-12-11 | 955 | 100 | none | 10 Principles for Typography in UI Design \| Wugweb | 142 | 124 | 10 Principles for Typography in UI Design |
| ~~120~~ | 10 Rules of Thumb in UI Design | 2019-02-02 | 945 | 88 | tags; seo_title | 10 UI Design Rules of Thumb Every Designer Should Know | 156 | 132 | 10 Rules of Thumb in UI Design |
| ~~121~~ | 10 Ways to Design More Inclusive Products | 2020-10-11 | 870 | 100 | none | 10 Ways to Practice Inclusive Product Design \| Wugweb | 152 | 132 | 10 Ways to Design More Inclusive Products |
| ~~122~~ | 5 Burning Questions You Need to Ask to Get Your Brand on Top | 2026-07-20 | 931 | 100 | none | 5 Brand Strategy Questions to Get Your Brand on Top \| Wugweb | 150 | 145 | 5 Burning Questions You Need to Ask to Get Your Brand on Top |
| ~~123~~ | 6 Strategies That Got My Side Project Its First 1,000 Users | 2020-03-04 | 853 | 88 | seo_title; taxonomy(any of 9) | How to Get Your First 1,000 Users: 6 Zero-Budget Strategies | 156 | 131 | 6 Strategies That Got My Side Project Its First 1,000 Users |
| ~~124~~ | A Guide to Evaluating Design Projects | 2020-02-06 | 1851 | 94 | taxonomy(any of 9) | Evaluating Design Projects: 5 Criteria That Matter \| Wugweb | 160 | 169 | A Guide to Evaluating Design Projects |
| ~~125~~ | Designing for Accessibility First | 2025-01-01 | 774 | 94 | excerpt | Accessibility First Design: A Stage-by-Stage Guide \| Wugweb | 152 | 34 | Designing for Accessibility First |
| ~~126~~ | Accessibility is Good Product Design | 2024-10-23 | 801 | 100 | none | Accessibility in Product Design: Why It Matters \| Wugweb | 152 | 57 | Accessibility is Good Product Design |
| ~~127~~ | Adobe XD: Pioneering Design, Evolving Trends, and the Future Amidst Figma’s Rise | 2023-07-10 | 648 | 100 | none | Adobe XD vs Figma: XD Evolution, Trends and Future \| Wugweb | 147 | 149 | Adobe XD: Pioneering Design, Evolving Trends, and the Future Amidst Figma’s Rise |
| ~~128~~ | Agile Working in UX: Unleashing Creativity, Collaboration, and Flexibility | 2023-07-10 | 817 | 94 | taxonomy(any of 9) | Agile UX: Creativity, Collaboration & Flexibility \| Wugweb | 145 | 149 | Agile Working in UX: Unleashing Creativity, Collaboration, and Flexibility |
| ~~129~~ | AI-Assisted Wireframing | 2025-01-29 | 755 | 94 | seo_title | AI Wireframing: How to Speed Up Early Design Concepts | 153 | 43 | AI-Assisted Wireframing |
| ~~130~~ | AI is Changing Product Design | 2024-07-10 | 803 | 94 | no_placeholder | How AI in Product Design Is Changing Team Workflows \| Wugweb | 149 | 66 | AI is Changing Product Design |
| ~~131~~ | AI Meets Design Systems | 2025-03-26 | 830 | 82 | excerpt; tags; seo_title | AI Design Systems: Faster Maintenance, Human Judgment | 150 | 37 | AI Meets Design Systems |
| ~~132~~ | AI-Powered UX Research | 2024-10-09 | 753 | 88 | seo_title; taxonomy(any of 9) | AI-Powered UX Research: Practical Workflows for Teams | 157 | 49 | AI-Powered UX Research |
| ~~133~~ | AI Will Not Replace Designers | 2024-12-11 | 758 | 82 | excerpt; seo_title; taxonomy(any of 9) | Will AI Replace Designers? Why AI Will Not Replace Designers | 154 | 37 | AI Will Not Replace Designers |
| ~~134~~ | Building Better Onboarding Experiences | 2024-12-25 | 803 | 94 | seo_title | User Onboarding Best Practices for Better Experiences | 149 | 51 | Building Better Onboarding Experiences |
| ~~135~~ | Beyond the Rows: Why My Next Project is Moving from Supabase to NoSQL | 2026-10-12 | 649 | 94 | taxonomy(any of 9) | Supabase vs NoSQL: When to Move Beyond Postgres \| Wugweb | 156 | 153 | Beyond the Rows: Why My Next Project is Moving from Supabase to NoSQL |
| ~~136~~ | Building Better Design Portfolios | 2024-09-18 | 792 | 88 | seo_title; taxonomy(any of 9) | Building Better Design Portfolios: UX Portfolio Tips | 153 | 57 | Building Better Design Portfolios |
| ~~137~~ | Building Better Product Teams | 2025-04-02 | 675 | 94 | taxonomy(any of 9) | Building Better, High-Performing Product Teams \| Wugweb | 143 | 44 | Building Better Product Teams |
| ~~138~~ | Building Products People Love | 2024-11-06 | 670 | 94 | seo_title | Product Design Principles for Building Products People Love | 154 | 65 | Building Products People Love |
| ~~139~~ | The Business Value of Good UX | 2024-10-16 | 728 | 88 | seo_title; taxonomy(any of 9) | UX Business Value: The Case for Investing in Good UX | 153 | 63 | The Business Value of Good UX |
| ~~140~~ | Case Study: Designing Dashboards | 2019-01-25 | 893 | 94 | seo_title | Dashboard Design Case Study: From Excel to Prototype | 160 | 153 | Case Study: Designing Dashboards |
| ~~141~~ | Color Symbolism in UX Design: Communicating Messages through Color | 2026-07-20 | 858 | 100 | none | Color Symbolism in UX: Communicating Through Color \| Wugweb | 149 | 137 | Color Symbolism in UX Design: Communicating Messages through Color |
| ~~142~~ | Customer Journey Mapping Explained | 2024-08-14 | 863 | 100 | none | Customer Journey Mapping: A Step-by-Step UX Guide \| Wugweb | 147 | 46 | Customer Journey Mapping Explained |
| ~~143~~ | Decoding UX Jargon: A Simplified Guide to Understanding UX Terms | 2023-07-10 | 1577 | 94 | taxonomy(any of 9) | Decoding UX Jargon: A Simple UX Terms Glossary \| Wugweb | 156 | 155 | Decoding UX Jargon: A Simplified Guide to Understanding UX Terms |
| ~~144~~ | Design Systems Beyond UI Kits | 2024-06-19 | 865 | 100 | none | Design System Governance: Going Beyond UI Kits \| Wugweb | 157 | 53 | Design Systems Beyond UI Kits |
| ~~145~~ | Design Thinking vs Product Thinking | 2024-12-18 | 803 | 88 | tags; seo_title | Design Thinking vs Product Thinking: Key Differences | 154 | 58 | Design Thinking vs Product Thinking |
| ~~146~~ | Collaboration Between Designers and Developers | 2024-07-31 | 863 | 88 | seo_title; taxonomy(any of 9) | Designer-Developer Collaboration: How to Get It Right | 159 | 65 | Collaboration Between Designers and Developers |
| ~~147~~ | Designing AI Workflows | 2025-04-16 | 786 | 100 | none | Designing AI Workflows: A Product Designer's Guide \| Wugweb | 153 | 44 | Designing AI Workflows |
| ~~148~~ | Designing Better SaaS Products | 2024-08-21 | 841 | 100 | none | SaaS UX Design: How to Design Better SaaS Products \| Wugweb | 143 | 47 | Designing Better SaaS Products |
| ~~149~~ | Designing Chatbot Personalities and Flows 101: Creating Engaging Conversational Experiences | 2026-07-20 | 857 | 88 | seo_title; taxonomy(any of 9) | Chatbot Design 101: Engaging Personalities and Flows | 153 | 135 | Designing Chatbot Personalities and Flows 101: Creating Engaging Conversational Experiences |
| ~~150~~ | Designing for Trust in Digital Products | 2024-11-13 | 787 | 100 | none | Designing for Trust in Digital Products: A Guide \| Wugweb | 150 | 56 | Designing for Trust in Digital Products |
| ~~151~~ | Designing Products That Scale | 2025-04-30 | 703 | 88 | tags; seo_title | Scalable Product Design: Designing Products That Scale | 153 | 54 | Designing Products That Scale |
| ~~152~~ | Designing with Data | 2025-03-12 | 755 | 88 | excerpt; taxonomy(any of 9) | Data-Driven Design: Designing with Data and Empathy \| Wugweb | 151 | 34 | Designing with Data |
| ~~153~~ | Embracing the Design Journey: Remote Working Culture – The Challenges and Perks | 2023-07-10 | 975 | 94 | taxonomy(any of 9) | Remote Work for Designers: Challenges and Perks \| Wugweb | 155 | 146 | Embracing the Design Journey: Remote Working Culture – The Challenges and Perks |
| ~~154~~ | Emotional Design in Digital Products | 2024-09-04 | 781 | 94 | excerpt | Emotional Design in Digital Products: A UX Guide \| Wugweb | 151 | 39 | Emotional Design in Digital Products |
| ~~155~~ | The Evolution of UX Strategy | 2024-10-30 | 765 | 88 | seo_title; taxonomy(any of 9) | The Evolution of UX Strategy: From Screens to Systems | 152 | 43 | The Evolution of UX Strategy |
| ~~156~~ | From Wireframes to Product Strategy | 2024-07-17 | 725 | 94 | tags | From Wireframes to Product Strategy for Designers \| Wugweb | 154 | 48 | From Wireframes to Product Strategy |
| ~~157~~ | The Future of Product Design Careers | 2024-09-25 | 712 | 100 | none | The Future of Product Design Careers: What Changes \| Wugweb | 151 | 41 | The Future of Product Design Careers |
| ~~158~~ | Future-Proofing Design Careers | 2025-03-19 | 755 | 94 | taxonomy(any of 9) | How to Build a Future-Proof Design Career \| Wugweb | 149 | 40 | Future-Proofing Design Careers |
| ~~159~~ | Future-Proofing Your Designs: The Top 10 Design Systems for UX/UI Designers in 2023 | 2023-03-13 | 1387 | 94 | schema | The 10 Best Design Systems for UX/UI Designers \| Wugweb | 154 | 116 | Future-Proofing Your Designs: The Top 10 Design Systems for UX/UI Designers in 2023 |
| ~~160~~ | Guarding Against Disposable Design | 2024-06-20 | 2875 | 94 | taxonomy(any of 9) | Disposable Web Design: How to Build Sites That Last \| Wugweb | 159 | 300 | Guarding Against Disposable Design |
| ~~161~~ | How exactly do product manager and UX designer collaborate? | 2023-02-20 | 814 | 94 | seo_title | Product Manager and UX Designer Collaboration: How It Works | 154 | 193 | How exactly do product manager and UX designer collaborate? |
| ~~162~~ | How is video commerce a powerful tool for shopping? | 2021-04-13 | 2161 | 100 | none | How is video commerce a powerful tool for shopping? \| Wugweb | 160 | 204 | How is video commerce a powerful tool for shopping? |
| ~~163~~ | How to strike a balance between User Needs and your Business Goals | 2023-07-10 | 913 | 88 | seo_title; schema | User Needs vs Business Goals: How to Strike a Balance | 150 | 151 | How to strike a balance between User Needs and your Business Goals |
| ~~164~~ | How Visual Design Makes for Great UX | 2020-02-18 | 1258 | 88 | headings(h2>=3); seo_title | Visual Design and UX: How Aesthetics Shape Usability | 149 | 89 | How Visual Design Makes for Great UX |
| ~~165~~ | Human-Centered AI Products | 2024-07-24 | 761 | 94 | seo_title | Human-Centered AI: Designing AI Products People Trust | 156 | 42 | Human-Centered AI Products |
| ~~166~~ | I Accidentally Took Down Every Website on My Netlify Account While Exploring RAG | 2026-10-12 | 1099 | 94 | taxonomy(any of 9) | Netlify Account Suspension While Exploring RAG \| Wugweb | 158 | 161 | I Accidentally Took Down Every Website on My Netlify Account While Exploring RAG |
| ~~167~~ | Is Augmented Reality the future of UX? | 2019-07-17 | 873 | 94 | taxonomy(any of 9) | Augmented Reality UX: Is AR the Future of UX? \| Wugweb | 147 | 131 | Is Augmented Reality the future of UX? |
| ~~168~~ | Is the ability to code essential to succeed as a designer? | 2023-03-17 | 2433 | 94 | seo_title | Coding Skills for Designers: Are They Essential to Succeed? | 154 | 262 | Is the ability to code essential to succeed as a designer? |
| ~~169~~ | Leveraging Data and Google Analytics for UX Design Success | 2026-07-20 | 663 | 94 | seo_title | Leveraging Data and Google Analytics for UX Design Success | 152 | 138 | Leveraging Data and Google Analytics for UX Design Success |
| ~~170~~ | Measuring UX Success | 2024-08-07 | 883 | 94 | taxonomy(any of 9) | Measuring UX Success: The UX Metrics That Matter \| Wugweb | 150 | 51 | Measuring UX Success |
| ~~171~~ | From MVP to Product-Market Fit | 2025-02-26 | 724 | 94 | excerpt | From MVP to Product-Market Fit: A Designer's Guide \| Wugweb | 147 | 24 | From MVP to Product-Market Fit |
| ~~172~~ | Navigating through branding fantasies – upcoming trends and tools to up your game | 2026-07-20 | 870 | 100 | none | Upcoming Branding Trends and Tools to Up Your Game \| Wugweb | 155 | 138 | Navigating through branding fantasies – upcoming trends and tools to up your game |
| ~~173~~ | The Next Generation of Product Designers | 2025-04-23 | 721 | 94 | seo_title | The Future of Product Designers: The Next Generation | 148 | 48 | The Next Generation of Product Designers |
| ~~174~~ | ParcelShop: UX Case Study | 2025-06-03 | 1120 | 100 | none | ParcelShop UX Case Study: Rethinking Local Delivery \| Wugweb | 151 | 154 | ParcelShop: UX Case Study |
| ~~175~~ | Product Discovery Done Right | 2024-12-04 | 753 | 100 | none | Product Discovery Done Right: A Practical Guide \| Wugweb | 152 | 41 | Product Discovery Done Right |
| ~~176~~ | Product Metrics Every Designer Should Track | 2025-01-08 | 865 | 94 | excerpt | Product Metrics for Designers: What to Track \| Wugweb | 148 | 33 | Product Metrics Every Designer Should Track |
| ~~177~~ | Product Roadmaps Designers Should Understand | 2025-02-19 | 719 | 100 | none | Product Roadmap for Designers: What to Understand \| Wugweb | 146 | 42 | Product Roadmaps Designers Should Understand |
| ~~178~~ | Product Thinking vs Feature Thinking | 2024-06-12 | 751 | 100 | none | Product Thinking vs Feature Thinking: What Differs \| Wugweb | 152 | 55 | Product Thinking vs Feature Thinking |
| ~~179~~ | The Psychology Behind Great Products | 2025-02-12 | 775 | 94 | seo_title | Product Psychology: The Psychology Behind Great Products | 153 | 52 | The Psychology Behind Great Products |
| ~~180~~ | Why Research Never Ends | 2025-03-05 | 778 | 100 | none | Why Research Never Ends: Continuous User Research \| Wugweb | 146 | 45 | Why Research Never Ends |
| ~~181~~ | Responsible AI Design Principles | 2024-10-02 | 728 | 100 | none | Responsible AI Design: Principles for Product Teams \| Wugweb | 144 | 48 | Responsible AI Design Principles |
| ~~182~~ | Restaurant Insights: UX Approach | 2019-01-21 | 1854 | 100 | none | Restaurant Sales Dashboard Design: A UX Approach \| Wugweb | 155 | 180 | Restaurant Insights: UX Approach |
| ~~183~~ | Scaling UX in Enterprise Organizations | 2024-09-11 | 802 | 88 | excerpt; taxonomy(any of 9) | Scaling Enterprise UX Across Large Organizations \| Wugweb | 151 | 38 | Scaling UX in Enterprise Organizations |
| ~~184~~ | Why Every Startup Needs a Design System | 2025-01-15 | 811 | 94 | seo_title | Design Systems for Startups: Why Every Startup Needs One | 156 | 41 | Why Every Startup Needs a Design System |
| ~~185~~ | Stop using Dribbble & Behance to find practical design inspiration | 2020-02-08 | 1022 | 94 | seo_title | Design Inspiration Sites Better Than Dribbble & Behance | 141 | 165 | Stop using Dribbble & Behance to find practical design inspiration |
| ~~186~~ | Supercharge Your Designs: 15 Must-Know Figma Updates from Config 2023 | 2023-07-10 | 1125 | 94 | tags | Figma Config 2023 Updates: 15 Must-Know Features \| Wugweb | 158 | 148 | Supercharge Your Designs: 15 Must-Know Figma Updates from Config 2023 |
| ~~187~~ | The Technology Stack Every Product Designer Should Know | 2024-07-03 | 824 | 94 | seo_title | Tech Stack for Product Designers: What You Should Know | 150 | 58 | The Technology Stack Every Product Designer Should Know |
| ~~188~~ | The 80/20 Path to Innovation: Lessons from Gandhi | 2024-10-28 | 887 | 100 | none | The 80/20 Rule and Innovation: Lessons from Gandhi \| Wugweb | 151 | 135 | The 80/20 Path to Innovation: Lessons from Gandhi |
| ~~189~~ | The AI-Native Marketing Team: Four New Roles That Will Define the Next Decade | 2026-06-25 | 692 | 100 | none | The AI-Native Marketing Team: 4 New Roles \| Wugweb | 155 | 227 | The AI-Native Marketing Team: Four New Roles That Will Define the Next Decade |
| ~~190~~ | The AI Paradox: Why Productivity Isn’t the Future of Marketing | 2026-06-25 | 717 | 94 | seo_title | AI in Marketing Strategy: Why Productivity Isn't the Future | 156 | 178 | The AI Paradox: Why Productivity Isn’t the Future of Marketing |
| ~~191~~ | The AI-Powered CX Singularity | 2025-07-17 | 638 | 100 | none | AI-Powered Customer Experience: The CX Singularity \| Wugweb | 157 | 133 | The AI-Powered CX Singularity |
| ~~192~~ | The Death of Discovery: Is AI Skipping the ‘Why’ in UX? | 2026-10-12 | 828 | 88 | no_placeholder; taxonomy(any of 9) | AI and UX Research: Is AI Skipping the ‘Why’ in UX? \| Wugweb | 151 | 151 | The Death of Discovery: Is AI Skipping the ‘Why’ in UX? |
| ~~193~~ | The End of Screen-Based Interfaces | 2024-03-15 | 1400 | 88 | headings(h2>=3); taxonomy(any of 9) | Zero UI and the End of Screen-Based Interfaces \| Wugweb | 153 | 121 | The End of Screen-Based Interfaces |
| ~~194~~ | The Future of AI Search: What OpenAI’s Research Tells Us | 2025-10-03 | 633 | 88 | seo_title; taxonomy(any of 9) | The Future of AI Search: What OpenAI’s Research Tells Us | 160 | 199 | The Future of AI Search: What OpenAI’s Research Tells Us |
| ~~195~~ | The Future of UX Design: Enhancing User Experiences with AI | 2023-07-10 | 813 | 94 | taxonomy(any of 9) | AI in UX Design: The Future of User Experiences \| Wugweb | 149 | 152 | The Future of UX Design: Enhancing User Experiences with AI |
| ~~196~~ | Top 10 Design Tools That Will Simplify Your Design Process | 2023-03-17 | 1053 | 94 | seo_title | 10 Best Design Tools to Simplify Your Design Process | 157 | 223 | Top 10 Design Tools That Will Simplify Your Design Process |
| ~~197~~ | UI Design Trends to Watch Out for in 2023 and Resurfacing Comeback Trend | 2026-07-20 | 960 | 94 | seo_title | UI Design Trends 2023: New Trends and Comeback Styles | 153 | 142 | UI Design Trends to Watch Out for in 2023 and Resurfacing Comeback Trend |
| ~~198~~ | UI/UX Case Study: E-commerce App | 2019-08-24 | 2282 | 100 | none | Fashion Ecommerce UX Case Study: Try Before You Buy \| Wugweb | 157 | 176 | UI/UX Case Study: E-commerce App |
| ~~199~~ | Unlocking the Design Puzzle: Decoding the Concentration of Work in the Design Field | 2023-07-10 | 664 | 88 | seo_title; taxonomy(any of 9) | Design Industry Competition and the Concentration of Work | 155 | 151 | Unlocking the Design Puzzle: Decoding the Concentration of Work in the Design Field |
| ~~200~~ | Use this easy checklist to ensure a smooth design handoff | 2021-03-07 | 2125 | 88 | seo_title; taxonomy(any of 9) | An Easy Design Handoff Checklist for Smooth Handoffs | 151 | 265 | Use this easy checklist to ensure a smooth design handoff |
| ~~201~~ | User-Centric Design: Why User Research Should Drive Your Product Strategy | 2026-07-20 | 879 | 94 | seo_title | User Research Product Strategy: A User-Centric Guide | 154 | 143 | User-Centric Design: Why User Research Should Drive Your Product Strategy |
| ~~202~~ | UX Case Study: IndiaMart | 2019-02-10 | 1142 | 100 | none | IndiaMart UX Case Study: Buyer Dashboard Redesign \| Wugweb | 152 | 119 | UX Case Study: IndiaMart |
| ~~203~~ | UX Case Study: Online Shopping | 2019-01-27 | 1502 | 100 | none | Grocery Ecommerce UX Case Study: Desi Atta Company \| Wugweb | 152 | 188 | UX Case Study: Online Shopping |
| ~~204~~ | UX Debt is Real | 2024-11-27 | 757 | 94 | taxonomy(any of 9) | UX Debt Is Real: How to Spot It and Pay It Down \| Wugweb | 144 | 45 | UX Debt is Real |
| ~~205~~ | The UX Maturity Model Explained | 2025-01-22 | 804 | 94 | taxonomy(any of 9) | UX Maturity Model Explained: Stages and How to Grow \| Wugweb | 149 | 45 | The UX Maturity Model Explained |
| ~~206~~ | UX Research Repository Essentials | 2025-04-09 | 734 | 94 | taxonomy(any of 9) | UX Research Repository: How to Build One That Works \| Wugweb | 149 | 41 | UX Research Repository Essentials |
| ~~207~~ | UX Research Without Large Budgets | 2024-08-28 | 759 | 94 | taxonomy(any of 9) | Lean UX Research: How to Do It Without a Big Budget \| Wugweb | 155 | 50 | UX Research Without Large Budgets |
| ~~208~~ | UX Review: Milkbasket | 2020-08-24 | 1843 | 100 | none | Milkbasket UX Review: A Grocery Delivery App \| Wugweb | 159 | 116 | UX Review: Milkbasket |
| ~~209~~ | UX vs CX: Why the Best Products Win at Both | 2024-05-23 | 784 | 100 | none | UX vs CX: Why the Best Products Win at Both \| Wugweb | 153 | 75 | UX vs CX: Why the Best Products Win at Both |
| ~~210~~ | When and How to Use HTML Sitemaps for SEO and UX: Unleashing the Power of Navigational Maps | 2023-07-10 | 745 | 88 | seo_title; taxonomy(any of 9) | HTML Sitemaps: When and How to Use Them for SEO and UX | 142 | 150 | When and How to Use HTML Sitemaps for SEO and UX: Unleashing the Power of Navigational Maps |
| ~~211~~ | When UX Meets CX: Creating Seamless Experiences for Users and Customers | 2023-07-10 | 896 | 100 | none | When UX and CX Meet: Creating Seamless Experiences \| Wugweb | 144 | 143 | When UX Meets CX: Creating Seamless Experiences for Users and Customers |
| ~~212~~ | Why Every Designer Should Understand APIs | 2024-06-26 | 878 | 100 | none | APIs for Designers: Why You Should Understand Them \| Wugweb | 157 | 56 | Why Every Designer Should Understand APIs |
| ~~213~~ | Why Simplicity Wins | 2024-11-20 | 784 | 100 | none | Why Simplicity in UX Design Wins Over Feature Bloat \| Wugweb | 153 | 51 | Why Simplicity Wins |
| ~~214~~ | Writing Better UX Copy | 2025-02-05 | 782 | 94 | excerpt | UX Writing Tips: How to Write Better UX Copy \| Wugweb | 146 | 33 | Writing Better UX Copy |

## ~~Next step~~

~~Your call per post: keep, merge, rewrite or delete. Claude can propose one for each of the 49 posts that are not complete, or only for the 22 major ones.~~

~~Left (17 Dec), all on test:~~
- ~~The minor list in section 1 done on test 17 Dec.~~
- ~~The owner points under section 3 all answered 17 Dec.~~
- ~~Moving the finished posts to wugweb.com: the owner's decision (governance: agents change test only). Done 18 Dec: wugweb.com content replaced with test's (owner; `docs/pending.md`). Nothing is open in this file.~~
