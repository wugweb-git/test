# Case studies: wugweb.com against test.wugweb.com, 7 Dec 2026

Source: the 37 case studies on https://www.wugweb.com/work, each mapped to its test post. Production is read only. Test changes were made on test only; every page was backed up first in aw-backups/cs-media-order-2026-12-07/ on the server.

Method: every production image in the body (above "More Case Studies") was matched by a 16 by 8 average hash against every image in the test post (distance 12 or less is the same image), then checked by eye. Images found on 3 or more production pages (the blog cards under "Some of our recent thoughts") are left out.

## Media source

All 47 published test case studies load media from R2 only. All 503 media addresses return 200. Nothing loads from wugweb.online.

## Content on production

- 19 production case studies are full pages (14 to 16 own images): 490, 482, 480, 474, 478, 472, 488, 483, 477, 489, 486, 479, 487, 484, 471, 470, 476, 485, 481.
- 18 are thin (3 images, no own media).
- Test wording differs from production on most case studies. Production text was not ingested; owner has not asked for it.

## Templates

- Template 2 (case-study-stacked): 490, 478, 482, 477, 481, 471, 474, 470, 483, 487, 472, 488.
- Template 3 (case-study-cover-first): 486, 479, 484, 489, 476, 485.
- Template 4 (case-study-centred): 480.
- Templates 1, 2 and 3 share the bento hero. Alternate layouts use the theme type scale: h1 48, h2 36, h3 19, body 17 at 1200 (commit fdf88c6).

## Media order on template 2, matched to production

Template 2 routes each image to a section by its label, in the order of the Media list. For all 12 template 2 posts the Media list now follows production section by section:

- About: the project's about video.
- Styles: two style cards.
- Challenges: one image.
- Solutions: solution 1, solution 3, solution 2, then the first filler image.
- Impact (Conclusion on test): the second filler image.
- Strategic Insights: design philosophy images and grey cards, then the project's dp video.
- Test images with no production match go to the bottom strip, as do the thumb videos (production uses those only as card thumbnails).

## Added or changed on test

- Styles cards added from production into R2 and the page: Adneto (490), Airtel Xsafe (482), Gratify (488).
- Gratify (488): 4 Solutions screens and 1 Impact screen added from production into R2 (solution-screen-1 to 4.jpg, impact-screen.jpg).
- Stock pictures (greyscale backgrounds used behind cards, "dummy" images) show as grey placeholders, never as images: every conclusion-image file on 10 case studies, and every stock Strategic Insights picture on production.
- Repeated images removed: the Gallery list held a second copy of each image on 17 case studies; each image now shows once. Existing grey placeholders for missing files were kept.
- Adneto (490): adneto-dp.mp4 removed from the page. The file is Touch of Trend footage, not Adneto. Production's Adneto dp video is a Google Drive link. The file stays in R2.

## Result of the final check

Every real production image is on its test page. The only production images with no test file are the stock Strategic Insights backgrounds, shown as grey cards. Every production video is on test.

## Case studies with no body on test

None of these is on production.

- Bodyshop (460), PVR Cinemas Loyalty (450), Hyatt Restaurants (475): mapped to Behance. Keep.
- Adneto Merchant Platform (473, CS-015): owner to supply context. Linked from the related lists of 490, 474, 472, 471, 488, 450 and client 335.
- Spark Logistics (468), PharmaDropper (466), Eastman Auto and Power (464), Career Health Assessment (449): no ruling yet.

## Open

- Site pages (home, about, services, work, blog, contact), checked against production and UAT (uat.wugweb.com). The first count (home 29, about 36, services 32, blog 10, work 3) was wrong: the check could not read SVG files and missed images test loads as backgrounds or lazily. Corrected:
  - Client logos: test shows the same brands as production, from the R2 logo set UAT also uses. Nothing missing.
  - Industry icons: 12 on production, 12 on test.
  - Blog cards: test uses its own covers. Work page: the 3 production images are the blog cards.
  - About: team photos, culture, Why Wugweb tool logos all on test, same files as UAT.
  - Home, "UI/UX design and brand systems" section: UAT does not play these videos. Its 6 video tags (digital-transformation-and-innovation, brand-strategy, experience-design, web-app-development, martech-genai, seo) have preload none and never load; visitors see only the coloured service pills. The same 6 files are already on test: in R2, in the media library, and in the service-tags block data (`service-tags-data.json`). The block shows the pills only, as UAT does. Nothing missing.
  - Case-study cards on home (checked in the browser, 7 Dec): UAT loads and plays each project's thumb video; test shows the still cover.
