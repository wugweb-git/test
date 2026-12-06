# Service pages audit: test.wugweb.com

Date: 2 December 2026. Pages: /services and the six service pages (Strategy, Brand, Experience, Engineering, Growth, Operations).
Method: the six older audit files re-read; each page re-fetched; the wugweb-seo page check and keyphrase score run on each.
Status: findings only; nothing on the site was changed by this audit.
Source: recovered on 7 December from the 2 December session reply; the report was never saved to a file at the time.

Since then (from `docs/pending.md`, 7 December):
- Done: all seven pages rewritten and scored 80 to 84 in Rank Math (3 December); `twitter:image:alt` on every page and image sizes on /work/ cards (6 December); Experience renamed UI/UX design on Home (3 December).
- Still open: stat tiles with no source (Strategy 70%; Brand 306% and 71%; Experience "$1→$100"; Engineering 50ms; Growth 451% and 8%; Operations "0 unplanned downtime"); About and /services counts disagree.
- Everything else below has not been rechecked.

## Items from the old audits that touch these pages

| Old item | Status now |
|---|---|
| Engineering toolkit copied onto Brand, Growth and Operations | **Fixed.** Each page has its own tool list. |
| Growth process steps 04 and 05 copied word for word from Engineering | **Fixed.** Growth has its own five steps. |
| Experience SEO draft (title, description, FAQ schema) | **Replaced** by the meta we set this week. FAQ schema matches the visible questions. |
| US spellings on the service pages | **Fixed in our copy.** "optimization" is left in the Experience stat tile (see below), and "Revolutionizing" in a case title, which is the post's own title. |
| Em dashes on the service pages | **Fixed in our copy.** What's left comes from templates you said to leave: the loop label ("Refine" followed by a dash) and the client and disciplines line, joined by a dash, on case cards. Also one blog title ("Navigating through branding fantasies", which has a dash). |
| Missing alt text | **Mostly fine now.** Every empty alt on the six pages is on a tool icon sitting next to its name, so empty is correct there. Each page also has one decorative bento image, and /services has seven client images with names. |
| **The call-to-action block shows twice in a row** | **Still open, on all six.** The process block has its own CTA, then the CTA aside repeats the same heading straight after it, e.g. "Ready to define your next move?" twice. |
| **Stat tiles with no source** | **Still open, on all six.** Strategy 70%, Brand 306% and 71%, Experience "$1→$100", Engineering 50ms, Growth 451% and 8%, Operations "0 unplanned downtime". Brand also has "4-8 weeks" with a hyphen, and Experience has "optimization". |
| **Growth shows 2 case studies; the others show 4** | **Still open.** |
| **/services: counts disagree** | **Still open.** "44+ projects", "45+ industries", "Forty-four industries" and "112+ brands transformed". |
| **/services: keyword-stuffed intro** | **Still open.** "UX design agency", "UI UX design agency", "UX design services". |
| **/services: dashes and US spelling** | **Still open.** 8 em dashes in the copy, "human-centered" twice. The title "Digital Experience Services", joined to "Wugweb" by a dash, has a dash and the old naming. |

## New findings

1. **Experience and Engineering tool headings** still read "Toolkit of industry-leading technologies" (hype, and the old block's wording). I'd propose "Tools we design with" and "Tools we build with".
2. **Blog teasers don't match their page.** Operations shows posts about Adobe XD, Figma Config 2023 and design tools. Strategy shows a branding post. They need picking by tag or by hand.
3. **/services itself:**
   - The cards run Strategy, Engineering, Brand, Growth, Operations, Experience, which is not the pillar order.
   - Each card's tagline differs from its page's headline.
   - The buttons "Learn More", "Get in Touch" and "Contact Us" are in title case.
   - The "Why Wugweb?" paragraph is the old hype copy ("clamoring", "architects compelling narratives").
4. **Internal links** to `/contact-us` and `/work` have no trailing slash, so each one costs a 301 redirect. Minor.
5. **Site-wide:** `twitter:image:alt` is missing on all seven pages. Many images have no width and height, so the layout can shift while the page loads. Both are theme-level fixes.
6. **Keyphrase scores:**
   - Growth 78, Brand 67, Experience 63, Operations 33, Strategy 28, Engineering 27, /services 27.
   - The low ones are low because the body text never uses the phrase in the page title. The phrases are my picks and nobody has checked them against search data yet, so read these as direction only.
   - I'm not proposing any keyword stuffing.

Some "blockers" from the check script are fine to ignore. Noindex and the www.wugweb.com canonical are right for staging. The "many title elements" warning comes from labels inside the framework diagram, not the page title.

## Options offered on 2 December

- **A.** Remove the duplicate CTA on all six pages (keep the aside, drop the copy inside the process block).
- **B.** Stat tiles: remove the numbers, or keep them if you can give a source and date for each. Either way, fix "4-8" and "optimization".
- **C.** Rename the Experience and Engineering tool headings.
- **D.** Give Growth 4 case studies. You'd pick the two extra cases.
- **E.** Pick relevant blog posts per page, by tag or by hand.
- **F.** Clean up /services:
  - a new title and intro
  - one set of counts: 44 case studies exist, the rest you'd confirm
  - no dashes, British spelling
  - pillar order
  - sentence-case buttons
  - taglines that match each page
- **G.** Theme fixes: twitter image alt, image sizes, trailing slashes on internal links.

Out of scope that day: the old audits also cover other pages: Subscription, Claim, Reviews, Contact, FAQ, the 404 pages, legal pages, and the title pattern. They were covered later by the 3 December pass (`case-study-drafts/site-seo-pass-2026-12-03.md`).
