# Contact page audit and refactor brief (test.wugweb.com/contact-us/, 18 Dec 2026)

**Status, checked 19 Dec 2026 on test and wugweb.com (read only):** Parts A to D are in place. Required fields (name, email, topic) come first and the rest sit in one closed "Add more detail (optional)" group; the pillar and step icons are the ones in the block settings; no blog teaser and no Request Quote band; one h1. At 1400px the form is 580px high and the page 2460px (was 1156 and 4598); at 375px the form is 726px and the page 2956px. The FAQ row is 60px and the answer starts 21px below the question text at 375 and 1400. No sideways scroll. Both sites match. Still the owner's: the label wording "Add more detail (optional)", the hero pill "Accepting select projects for Q3/Q4" (dated claim), names for tokenless values, and office imagery (`docs/pending.md`, contact line).

Written by the martech chat from measurements in Chrome and the built-in browser (desktop 1400px, mobile 375px) and a read of `wugweb-kits/inc/core/blocks/page-parts/contact-form/`. Nothing was changed. Claude Code does the work below, on test only. Governance applies: back up first, theme.json and Styles stay untouched, British English, sentence case, no dashes in visible text, no invented facts, purge Cloudflare by hostname only, record in `docs/pending.md`, commit and push.

## Findings (evidence)

1. **Pillar icons do not match their meaning.** `pillarIcons` default in `block.json`: strategy = briefcase, brand = users, experience (UI/UX) = cpu, engineering = zap, growth = chart-bar, operations = clock. Brand is not people, UI/UX is not a chip, engineering is not a lightning bolt, operations is not a clock. The shared sprite (`assets/icons/sprite.svg`) is a small subset: it has briefcase, users, cpu, zap, clock, chart-bar, message-circle but not compass, palette, layout-dashboard, code, workflow, trending-up, settings, rocket. Step icons: message-circle, wallet, zap (zap is used twice with two meanings).
2. **No imagery on the page itself.** The only images are the three blog covers in the teaser (384px wide). The hero is text only and its right half is empty at 1400px. The form card and sidebar have no image or illustration. No real photo of the office or team is referenced anywhere in the block.
3. **The form is long.** Page height 4598px at 1400px, form 1156px: 4 numbered sections, 6 text fields, 15 chips, 1 opt-in. Only name, email and scope are required (`render.php`, `$req`), but all of it is shown at once, with the optional pillar chips first, so the 3 fields that matter start below the fold. On mobile it is one long scroll.
4. **Hardcoded text and values in `render.php`** (not in block settings, not in Fluent Forms):
   - the whole `sentence` layout: "Hi, my name is", "I'm interested in", "on the topic", "My budget for this project is", "I can contact via", and its placeholders "Your name", "you@company.com", "Tell us what you're building";
   - honeypot label "Leave this empty";
   - the privacy link target `home_url( '/privacy-policy/' )`;
   - fallbacks inside `$fl(...)` for 12 labels and placeholders (name, company, email, phone, topic, budget, timeline) and for `formHeading`, `optinLinkLabel`, `submitLabel`, `contactEmail`;
   - icon markup: `$ico` closure prints a Lucide SVG with literal width 16, height 16, stroke-width 2; the pin and arrow icons repeat the same literals;
   - `style.css`: 131 `var(--` uses (good) but also literal 640px, 768px, 1024px, 800px, 98px, 44px, 48px, 24px, 8px, 2px and 1px values (breakpoints and sizes with no token).
   - the hero pill "Accepting select projects for Q3/Q4" (`patterns/saved/page-hero-contact.php`) is typed in the pattern and is a dated claim: today is 18 Dec, so Q3 is over.
5. **FAQ spacing is loose and the block is narrow.** `h3.faq-q > button.faq-trigger`: row 84px desktop, 76px mobile (24px padding plus a 36px round icon button). Gap from the question text to its answer is 32px desktop and 29px mobile, the same on all 3 questions. The FAQ uses about 60% of the width at 1400px, the right side is empty.
6. **Below the form, three more blocks (about 2000px)** before the footer: FAQ (3 items), blog teaser "Thoughts on design, product and strategy" (737px, 3 cards), and the global final CTA "We speak your industry's language." (560px) with a "Request Quote" button. A visitor who has just read the form is offered a second, different call to action and three articles. That competes with the form and says "Request Quote" on the contact page.
7. **Small polish.** Success panel (mobile): step titles start at slightly different left edges because "01" is narrower than "02" and "03" (use tabular numerals or a fixed width). Mobile email error wraps to two lines. Blog dates read "07 Dec, 26" (two digit year is ambiguous; the site rule is real, clear data).

Verified fine: no horizontal overflow at 375, 768, 1200; one h1; error, success and failure states fit one screen on mobile with 45px buttons; focus, aria-invalid, aria-describedby and the live counter work.

## Claude Code brief

Read this file, then do Parts A, B and C on test. Part D and the image item are proposals: do not do them until the owner says so.

### Part A: refactor hardcoded text and values (behaviour must stay the same)
- Move every typed string in finding 4 into this block's settings (`block.json` attributes with today's wording as the default), including the `sentence` layout words and placeholders, the honeypot label and the privacy URL (setting, default the current page's permalink looked up by slug, not a typed path). Keep the Fluent Forms wording as the first source; the block defaults replace the PHP fallbacks.
- One icon helper in `inc/core/includes/icons.php` for the 16px and 18px icons; no repeated SVG attributes in `render.php`.
- In `style.css`, replace literal sizes with existing tokens where one exists. Where none exists, report the values and propose names; do not edit theme.json.
- Move the hero pill text into the hero pattern's block setting (do not change the wording).
- Check: render the page before and after as a visitor at 375, 768 and 1200px; markup and text must be byte for byte the same for both layouts. Show the diff summary.

### Part B: pillar and step icons (settings and sprite only)
- Set `pillarIcons` and the step icons to meaning-matched Lucide icons and add the missing ones to `assets/icons/sprite.svg` (back it up first, add only what is used, keep the sprite format). Suggested: strategy = compass, brand = palette, experience = layout-dashboard, engineering = code, growth = chart-bar (keep), operations = workflow; steps: message-circle, wallet, rocket. CC may swap a name if Lucide has a clearer one; report each choice with the pillar it stands for.
- Update the saved page's block settings on test to match; keep the default and the saved value the same.

### Part C: shorter form (same server rules, same fields)
- Show first: name, email, scope (the three required fields), then the submit row.
- Put pillar chips, company, phone, budget and timeline in one optional group below, as a native `details`-style disclosure "Add more detail (optional)", open if any of those fields holds a value or has a server error. Wording is a block setting; propose the label to the owner as new copy.
- Keep `contact-submit.php` unchanged. No required field changes. Keyboard, screen reader and no-JavaScript behaviour must work (the group is submitted whether open or closed).
- Measure and report: form height and page height at 375 and 1400px before and after (today 1156px form, 4598px page at 1400px), and that error focus still lands on the first invalid field below the header.

### Part D (proposal, owner decides, not for now)
- FAQ: trigger padding 16px and icon 32px so the gap from question to answer is 20px or less (desktop and mobile), and use the full content width. Block CSS only, not Styles.
- Below the form: remove the blog teaser and the "Request Quote" band from the contact page, or move them below the footer links; keep the FAQ.
- Imagery: only a real photo of the Noida office or team, supplied or approved by the owner; no stock images. CC should list any such images that already exist in the media library, without inserting one.

### Finish
Backups `contact-form-test-20261218.tgz`, `sprite-test-20261218.svg` and a settings export before each part. After each part: check the page returns 200, one h1, no overflow at 375, 768 and 1200px, the three states (field errors, success, failure) by revealing the panels in the page (never press Send), purge Cloudflare by hostname `test.wugweb.com` only, add one line to `docs/pending.md`, commit and push.

## Owner items, status 19 Dec 2026 (owner: fix)

- Hero pill: now "Accepting select projects" on test (the dated "for Q3/Q4" removed, nothing added). wugweb.com not changed; it follows at the final sync.
- Disclosure label "Add more detail (optional)": kept as written (sentence case, no dash, plain words).
- Names for the literal sizes in the form's `style.css` (640, 768, 1024, 800, 98, 44, 48, 24, 8, 2 and 1 px): not done. Naming them as tokens means editing `theme.json`, which is locked until the owner names the exact change. The viewport values already exist as `settings.viewport` (767 and 1199).
- Office imagery: no office or studio photo exists in the media library (only the 13 team headshots used on About). Nothing inserted; a real photo has to come from the owner.
