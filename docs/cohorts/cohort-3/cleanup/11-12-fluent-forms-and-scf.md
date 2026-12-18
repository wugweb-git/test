# Items 11 and 12: Fluent Forms entry 3, and SCF cleanup

**Closed, 18 Dec 2026.** Done: Fluent Forms entry 3 deleted 7 Dec; Design System options page 2857 removed 18 Dec (owner).

~~Read-only check on test, 7 Dec 2026.~~

## ~~Item 11: Fluent Forms entry 3~~

- ~~Table `wp_fluentform_submissions`: 1 row in total, and it is ID 3.~~
- ~~Form ID 3, "Contact enquiry" (published). Other forms: 1 "Contact Form Demo", 2 "Subscription Form".~~
- ~~Created 2026-12-06 21:55:52, status unread, source https://test.wugweb.com.~~
- ~~Response fields: name, company, email, phone (empty), topic, budget, timeline, interests. The name, company and email hold values, so the entry contains personal data. Values are not repeated here.~~
- ~~The "TEST" label comes from the pending doc. The stored values do not confirm it on their own.~~

~~Status: verified (exists, personal data present).~~

~~Exact one-step action (after a yes): delete the one row with id 3. Nothing else.~~

~~Owner question: Delete Fluent Forms entry 3 (form "Contact enquiry", 6 Dec, has name, company and email), yes or no?~~

## ~~Item 12: SCF FAQ group and Design System options page~~

- ~~FAQ field group (blog posts and case studies): not on test. No `acf-field-group` titled FAQ, and no FAQ `acf-field` rows (trashed rows excluded). The only FAQ data is the `rankweb_faq` post meta, which is a different thing.~~
- ~~Repo: `wugweb-kits/inc/faq-field.php` does not exist. `inc/seo-engine.php` (lines 181 to 183) calls `wugweb_faq_field_items()` only when the function exists, so that code is dormant.~~
- ~~Design System options page: present. `acf-ui-options-page` ID 2857, title "Design System", slug `wugweb-design-system`, status `acf-disabled` (Inactive). No stored option values (empty).~~
- ~~Extra: two empty `acf-ui-options-page` rows in auto-draft (IDs 2791 and 2875). Not in the brief; left alone.~~

~~Status: FAQ group changed-since-pending (absent on test). Design System page verified.~~

~~Exact one-step action (after a yes): delete the Design System options page (ID 2857) only. For the FAQ group, nothing to remove on test; the repo dormant code stays unless the owner asks.~~

~~Owner question: Remove the Design System options page (inactive, empty), yes or no? Confirm the FAQ group should stay absent (nothing to remove on test)?~~
