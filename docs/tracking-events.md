# Tracking events (Amplitude)

Code: `wugweb-kits/inc/amplitude.php`. Everything runs only after the visitor allows analytics in the cookie banner. Autocapture stays on, and these named events come on top of it. One click listener covers the whole site, so block markup doesn't change.

| Event | When | Properties |
|---|---|---|
| Page Viewed | every page load | (Amplitude page data) |
| CTA Clicked | a button is clicked (core button, `.btn`, `btn-*`) | label, href, page, section |
| WhatsApp Clicked | a link to wa.me or whatsapp.com | label, href, page, section |
| Phone Clicked | a `tel:` link | label, href, page, section |
| Email Clicked | a `mailto:` link | label, href, page, section |
| Outbound Link Clicked | a link to another site that isn't one of the above | label, href, page, section |
| Form Submitted | any form is submitted | form (id, Fluent Forms id or first class), page, section |

- **label:** the visible text or `aria-label`, up to 80 characters.
- **page:** the path, for example `/impact/`.
- **section:** the first heading in the section that holds the element, so you can tell "Request support" on Impact apart from the same label elsewhere.

When a link matches more than one row, the first matching row wins. For example, a WhatsApp button counts as WhatsApp Clicked, not CTA Clicked.
