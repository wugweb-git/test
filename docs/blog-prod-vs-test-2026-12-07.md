# Blog: wugweb.com against test.wugweb.com, 7 Dec 2026

Source: https://www.wugweb.com/sitemap.xml lists 21 posts under /blog/. All 21 map to a published post on test. Production is read only; nothing was changed on either site.

Method: body text is taken between the title and "Some of our recent thoughts" on production, and from post_content on test. "Same" is the share of production text blocks found word for word on test. Images are compared by a 16 by 8 average hash (distance 20 or less counts as the same image), then checked by eye. The author photo on production is left out.

## Summary

- 11 production posts are a short summary only (22 to 241 words). Test has the full post for each (635 to 945 words). Test is the fuller copy. The summary lines are reworded or extended on test, not lost.
- 10 production posts are full posts. Test keeps 50 to 92% of their text word for word and adds headings and sections.
- 15 body images on production are not on test, in 5 posts. Each was checked by eye: none is a crop of a test image.
- 4 test images have no production twin: 02-ai-continuous-learning-cycle.png, 01-business-goals.png, 01-ui-ux-specialists.png, 05-moz-html-sitemap.png. Every test post also has og.png.
- The design systems post says 2026 on production and 2023 on test (slug and title).

## Post map

| Production /blog/ | Test post | Words prod / test | Same text | Headings prod / test | Body images prod / test | Images missing on test |
|---|---|---|---|---|---|---|
| 10-a-hole-design-patterns | 110 10-a-hole-design-patterns | 241 / 653 | 43% | 10 / 11 | 0 / 0 | 0 |
| 10-confessions-of-a-product-designer | 111 10-confessions-of-a-product-designer | 28 / 858 | 0% | 0 / 14 | 0 / 0 | 0 |
| 10-essential-skills-for-the-modern-ui-ux-designer | 112 10-essential-skills-for-the-modern-ui-ux-designer | 82 / 895 | 58% | 7 / 14 | 0 / 0 | 0 |
| 10-features-i-m-loving-in-framer-right-now | 113 10-features-i-m-loving-in-framer-right-now | 206 / 892 | 40% | 10 / 13 | 0 / 0 | 0 |
| 10-figma-tricks-i-wish-i-knew-earlier | 116 10-figma-tricks-i-wish-i-knew-earlier | 22 / 888 | 0% | 0 / 13 | 0 / 0 | 0 |
| 10-hacks-for-illustrating-and-drawing-in-figma | 117 10-hacks-for-illustrating-and-drawing-in-figma | 175 / 896 | 40% | 10 / 14 | 0 / 0 | 0 |
| 10-key-takeaways-from-google-s-material-design-guidelines | 118 10-key-takeaways-from-googles-material-design-guidelines | 89 / 635 | 67% | 10 / 16 | 0 / 0 | 0 |
| 10-principles-for-typography-in-ui-design | 119 10-principles-for-typography-in-ui-design | 29 / 933 | 0% | 0 / 15 | 0 / 0 | 0 |
| 10-rules-of-thumb-in-ui-design | 120 10-rules-of-thumb-in-ui-design | 176 / 945 | 44% | 10 / 13 | 0 / 0 | 0 |
| 10-ways-to-design-more-inclusive-products | 121 10-ways-to-design-more-inclusive-products | 218 / 870 | 40% | 10 / 13 | 0 / 0 | 0 |
| 6-strategies-that-got-my-side-project-its-first-1-000-users | 123 6-strategies-that-got-my-side-project-its-first-1-000-users | 118 / 853 | 38% | 6 / 11 | 0 / 0 | 0 |
| agile-working-in-ux | 128 agile-working-in-ux-unleashing-creativity-collaboration-and-flexibility | 812 / 809 | 91% | 6 / 15 | 4 / 2 | 2 |
| ai-in-ux-design | 195 the-future-of-ux-design-enhancing-user-experiences-with-ai | 790 / 806 | 82% | 8 / 8 | 6 / 2 | 5 |
| balancing-user-needs-and-business-goals | 163 how-to-strike-a-balance-between-user-needs-and-your-business-goals | 623 / 907 | 57% | 6 / 12 | 5 / 3 | 3 |
| design-work-concentration | 199 unlocking-the-design-puzzle-decoding-the-concentration-of-work-in-the-design-field | 621 / 658 | 89% | 7 / 7 | 4 / 2 | 3 |
| html-sitemaps-for-seo-ux | 210 when-and-how-to-use-html-sitemaps-for-seo-and-ux-unleashing-the-power-of-navigational-maps | 731 / 703 | 74% | 6 / 13 | 4 / 5 | 0 |
| is-augmented-reality-the-future-of-ux | 167 is-augmented-reality-the-future-of-ux | 117 / 873 | 33% | 3 / 7 | 0 / 0 | 0 |
| remote-design-work-pros-cons | 153 embracing-the-design-journey-remote-working-culture-the-challenges-and-perks | 493 / 968 | 90% | 6 / 11 | 5 / 3 | 2 |
| the-ai-powered-cx-singularity | 191 the-ai-powered-cx-singularity | 609 / 638 | 50% | 7 / 5 | 2 / 2 | 0 |
| top-10-design-systems-ux-ui-2026 | 159 future-proofing-your-designs-the-top-10-design-systems-for-ux-ui-designers-in-2023 | 1324 / 1352 | 90% | 3 / 11 | 10 / 10 | 0 |
| ux-meets-cx-seamless-experiences | 211 when-ux-meets-cx-creating-seamless-experiences-for-users-and-customers | 554 / 882 | 92% | 5 / 17 | 3 / 3 | 0 |

## Images on production that test lacks

**agile-working-in-ux** (2): a "Design Thinking and Agile" diagram; a tribe, chapter and guild chart.  
Files: https://framerusercontent.com/images/H2ngZZ3GVBce5HI4hE4fUjRh3M.png, https://framerusercontent.com/images/fQLlSZ2CbEFZ5FI2c4EJv8P4oKQ.png

**ai-in-ux-design** (5): a robot and developer illustration; a hand on a laptop with floating icons; a photo of a girl with a service robot; an "AI UX" robot banner; a photo of a tablet with charts.  
Files: https://framerusercontent.com/images/GNSDhhZl94zld22rr0B9Adhjwk.png, https://framerusercontent.com/images/STi3ZjdV0hCqIeBPFhObp812GI.png, https://framerusercontent.com/images/LnwbuPeobNSpmnWMuIdV0D8iaA.png, https://framerusercontent.com/images/Z4TsTjU2IFxVbdcIjn9a7QqACPM.png, https://framerusercontent.com/images/i6nr6k4KRF42l29u8JN6KFiU6XQ.png

**balancing-user-needs-and-business-goals** (3): a network of profile cards illustration; a "How to balance business goals and user needs" banner; a design thinking infinity diagram.  
Files: https://framerusercontent.com/images/hudOgPAcrjI2NrRPPEXhhMQ8Y.png, https://framerusercontent.com/images/vRt49mtUdeO37tVlNTUIP5a5A.png, https://framerusercontent.com/images/c5NvC4xZgzCb0fj42E1QVeeYy8.png

**design-work-concentration** (3): a "reputation" word cloud; a crowd illustration in orange; a woman with a tablet and icons illustration.  
Files: https://framerusercontent.com/images/JdoibQCd0qh6WhdytOOFPYDI.png, https://framerusercontent.com/images/uWqm3ZJ38M4UNJSfHUyAf999s0.png, https://framerusercontent.com/images/wfyiwAe1it8cbW9udue2doOQUh4.png

**remote-design-work-pros-cons** (2): a woman in an armchair with a laptop illustration; a "Remote work problems" illustration.  
Files: https://framerusercontent.com/images/wGsUoEK2EudBVqwgKvf7AflDxEw.png, https://framerusercontent.com/images/teJO0rzyPpJjUch5lwYNjL9TpeY.png

Matched in full: top-10 design systems (10 of 10), ux meets cx (3 of 3), the AI powered CX singularity (2 of 2), html sitemaps (4 of 4).

## Production lines not on test word for word

Most are the same sentence reworded or extended on test. Listed for the 10 full posts only; the 11 summary posts are covered by the longer test bodies.

**agile-working-in-ux** (2)
- GV, the venture capital arm of Alphabet Inc. (Google's parent company), utilizes Agile methodologies in their 
- Agile, UX, Collaboration

**ai-in-ux-design** (3)
- The talk of the hour on AI has got us all busy discussing its life changing possibilities, pros and cons and t
- The field of User Experience (UX) design is no such exception, where with the capabilities of AI has got all t
- AI, UX

**balancing-user-needs-and-business-goals** (9)
- In the vibrant realm of product design, a dynamic and sometimes funky dance takes place between fulfilling use
- In this blog, we'll explore the art of harmonizing user-centric design and business objectives to create produ
- Once you've understood your users and defined your business goals, it's time to choreograph a design that blen
- Encourage cross-functional collaboration between designers, developers, marketers, and stakeholders. By mainta
-  Automated Design Processes
- AI can automate repetitive and time-consuming design tasks, enabling UX designers to focus on higher-level cre
- Designing products that strike the perfect balance between user needs and business goals is a thrilling dance 
- So, put on your best moves, embrace the funky rhythm of design, and let your product design become a dancefloo
- UX, Business Goals, Product Design

**design-work-concentration** (1)
- Design Ops, Team Workflow, UX

**html-sitemaps-for-seo-ux** (6)
-  Large Websites HTML sitemaps are particularly useful for websites with a large number of pages, complex naviga
-  New Websites When launching a new website, HTML sitemaps provide a quick way to inform search engines about yo
-  Website Restructuring If you are making significant changes to your website's structure, such as merging or sp
- HTML sitemaps serve as valuable tools for both SEO and UX, offering benefits to search engines and users alike
- By utilizing HTML sitemaps strategically, particularly for large websites, new launches, or site restructuring
- SEO, Sitemaps, UX

**remote-design-work-pros-cons** (1)
- Remote Work, Design Teams, UX

**the-ai-powered-cx-singularity** (14)
- 3 mins read
- 17 Jul 2025
- The tectonic plates of customer experience are shifting, and the epicenter? Artificial Intelligence. This isn'
-  The Customer: A Digital Nomad with
-  Exquisite Demands.
-  Preemptive Service: They crave solutions before they even articulate the problem, demanding a level of anticip
-  Hyper-Personalization: They expect experiences tailored to their unique digital fingerprint, a symphony of per
-  Emotional Resonance: They seek brands that understand their unspoken emotions, forging connections that resona
-  Omnichannel Orchestration: They demand a consistent, fluid experience across every touchpoint, a seamless jour
-  Beyond the Algorithm: The Soul
-  of CX.
-  The Call to Action: Crafting Your
-  AI Legacy.
- AI, CX, UX

**top-10-design-systems-ux-ui-2026** (4)
- The scale and speed of interface design have grown tremendously over the past few years. There are millions of
- Many organizations have what they consider to be a design system, but these collections typically amount to no
- In conclusion, design systems have become a crucial tool for UX/UI designers in 2026. Companies like Airbnb, U
- Design Systems, UI, UX

**ux-meets-cx-seamless-experiences** (1)
- UX, CX, Product Strategy


## Synced to test, 7 Dec 2026

Images: all 15 production-only images are in R2 under each post's blog folder (md5 checked against the production files) and placed in the post. Backups of the six posts' content before the change: /home/u544169507/aw-backups/blog-2026-12-07/.

| Post | New R2 files | Placed under |
|---|---|---|
| 128 agile | 03-ibm-design-thinking-and-agile.png, 04-tribes-squads-chapters-guilds.png | IBM Design Thinking; Current Trends in Agile Working |
| 195 AI in UX | 03-personalised-experiences.png, 04-predictive-analytics.png, 05-emotion-and-sentiment.png, 06-ai-and-ux.png, 07-analytics-dashboard.png | Personalised, Predictive, Emotion, Automated design sections; end of Continuous Learning |
| 163 balancing | 04-business-goals-and-user-needs.png, 05-understanding-the-user.png, 06-design-thinking-cycle.png | end of intro; Understanding the User; b) User-Centric Design Thinking |
| 199 design work | 03-reputation-and-trust.png, 04-competition-and-oversaturation.png, 05-marketing-and-self-promotion.png | sections of the same names |
| 153 remote | 04-flexibility.png, 05-remote-work-problems.png | Flexibility; Distractions |

Placement follows production, except where test already had an image in that section; those went to the nearest free section that fits.

Text: of the production lines not on test word for word, three are real content gaps. The rest are page chrome (author, read time, date, category, tags) or the same sentence reworded on test.

- 210 html sitemaps: "b) New Websites" section added from production; the old b) is now "c) Website Restructuring". Done.
- 191 AI-powered CX: the only difference is three percentages (49%, 51%, 36%) with no source. Test removed them on purpose. Not imported.
- 163 balancing: production has an "Automated Design Processes" heading and paragraph. It is a word-for-word copy of the AI in UX post's section, pasted in by mistake. Not imported. Its design thinking image is placed under b) User-Centric Design Thinking.

## Post data, production against test (7 Dec 2026)

Production's /blog page shows 11 posts; the sitemap lists 21, and every /blog/ link on production points to one of those 21. All 21 are covered here.

Production page chrome is Framer template filler, not post data: every post shows the author "Anastasia Solovyova", most show the category "categoryFilter", nine show the same date 23 May 2024 and "5 mins read". None of it is imported.

Done on test:
- 211: title "When UX Meets CX: Designing Seamless Experiences", slug ux-meets-cx-seamless-experiences (production's).
- 159: title "Top 10 Design Systems for UX/UI in 2026", slug top-10-design-systems-ux-ui-2026, conclusion year 2026.
- Both: canonical fields updated, links in 12 posts and related-post fields in 3 records point to the new slugs. The old test addresses now return 404, with no redirect. The SEO title fields are unchanged. Backup: aw-backups/blog-2026-12-07/slugs-211-159.json.

Still different (owner to decide):
- Slugs: 7 test posts sit at a different address from production: 118 (googles vs google-s), 128 agile, 153 remote, 163 balancing, 195 AI in UX, 199 design work, 210 html sitemaps. Their production addresses are agile-working-in-ux, remote-design-work-pros-cons, balancing-user-needs-and-business-goals, ai-in-ux-design, design-work-concentration, html-sitemaps-for-seo-ux and 10-key-takeaways-from-google-s-material-design-guidelines.
- Tags: production tags are missing on test for 16 posts (for example Framer, Figma, Product Design, Career, Accessibility, Growth, CX, Product Strategy, Design Systems, Design Ops). Adding them needs term creation, which waits for a yes.
- Date: 118 is 21 Sept 2020 on production and 20 Feb 2021 on test. Other dates match, except the 9 posts that carry the template date on production.

## Second pass, sentence by sentence (7 Dec 2026)

Production pages were rendered in a browser and every sentence of the body, in any element, was checked against test. The rendered text matches the server HTML, so nothing loads later. No further body content is missing on test. The only production sentences not on test are the ones already ruled out above (the three unsourced percentages in 191, the pasted AI section in 163), the one-line summaries on the 11 short posts (test has the full posts), and page chrome.

Case study media, same day: all 47 published case studies load every image and video from R2 (503 files, all return 200). None loads from wugweb.online, and none holds a wugweb.online address in content or fields.

Subtitles that differ (production, then test). Test's were rewritten earlier; left as they are:
- 118: "UI & UX best practices from Google's design system documentation." / "Core principles behind Google's design language"
- 128: "Balancing speed, creativity, and collaboration in modern teams" / "How sprints and iteration help UX teams adapt and deliver"
- 195: "Opportunities, risks, and realities of AI-powered UX" / "How AI is changing the way designers shape experiences"
- 163: "Designing products that serve users without sabotaging the business" / "Designing products that serve people and the organization alike"
- 199: "A closer look at how design work is distributed across teams" / "Why a few designers end up with most of the work"
- 210: "Best practices for usability, crawlability, and discoverability" / "Helping search engines and visitors find their way around a site"
- 153: "What really works, what breaks, and what no one tells you" / "What remote work changes for designers, for better and worse"
- 159: "Boost Your Design Workflow with These Top 10 Design Systems for Improved User Experience" / "Learning better UX from the systems leading companies publish"
- 211: "How aligning product and customer journeys drives better outcomes" / "Where user experience and customer experience work best together"

## Ingested on owner's word, 7 Dec 2026

- 191: the three production figures are back in the list headings (49%, 51%, 36%).
- 163: "Automated Design Processes" section added from production, before "Spotting When the Balance Tips" ("colour" in British spelling).
- All 21 posts: the excerpt (the line under the title on test) and the subtitle field now hold production's short subtitle. Backups in aw-backups/blog-2026-12-07/.
- Slugs and tags: owner said no; left as they are.

## Image re-check, all 21 posts (7 Dec 2026, evening)

Every production body image was matched by hash (distance 12 or less) against all test media for the post, cover fields included.

- Body images: none missing. The 15 images synced earlier all match.
- Covers: 6 posts use a different cover on test from production's: agile-working-in-ux, design-work-concentration, 6-strategies-that-got-my-side-project-its-first-1-000-users, is-augmented-reality-the-future-of-ux, 10-features-i-m-loving-in-framer-right-now, top-10-design-systems-ux-ui-2026. Test keeps its own covers; test is the newer site.
