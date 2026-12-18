# Item 17: Cookie policy against the integrations on test

**Closed, 18 Dec 2026.** Resolved (owner, 18 Dec 2026).

~~Read-only check, 7 Dec 2026. Home page HTML, the subscription page and the cookie policy page (ID 59, updated 6 Dec).~~

## ~~Integrations found on test~~

| ~~Integration~~ | Evidence | In the policy? |
|---|---|---|
| ~~Google Tag Manager~~ | container GTM-KV9JWXZ in the head | yes |
| ~~Google Analytics 4 (via Site Kit)~~ | gtag config GT-PZSC5C27 (`google-site-kit` plugin active); consent defaults set to denied | yes (GA, cookies _ga and _gid) |
| ~~Amplitude~~ | `amplitude.init` with autocapture on, session replay at sample rate 1 (`inc/amplitude.php`) | **no** |
| ~~Razorpay~~ | in the policy; not found on /subscription/ | yes (checkout page not checked) |
| ~~LinkedIn~~ | sameAs links only; no LinkedIn Insight tag found | no tag, no change |
| ~~Microsoft Clarity, Hotjar, Meta pixel, OpenAI pixel, TikTok, Snap, HubSpot, DoubleClick~~ | none found in home HTML | no |
| ~~Fluent Forms, LiteSpeed Cache, Rank Math, InsightWeb, Google Site Kit, GenerateBlocks~~ | active plugins (no cookies checked per plugin) | not listed |

## ~~Current policy text (registry, section 05)~~

- ~~Cookies listed: `wugweb_cookie_consent` (first party), `_ga` and `_gid` (Google Analytics), `rzp_device_id` (Razorpay).~~
- ~~Providers listed: Google Tag Manager, Google Analytics, Razorpay.~~

~~Mismatch to check: the site's consent code uses the localStorage key `cookie_consent_v1`. The registry says `wugweb_cookie_consent`. Confirm the real names.~~

## ~~Proposed changes (current to proposed)~~

1. ~~Provider list: "Google Tag Manager, Google Analytics, Razorpay" to add Amplitude (product analytics and session replay).~~
2. ~~Registry: add Amplitude identifiers (names to confirm on the live site, for example the `amplitude_` prefixed cookies and localStorage keys).~~
3. ~~Analytics row: "Google Analytics" to "Google Analytics 4, set up through Google Site Kit".~~
4. ~~Razorpay: keep only if the checkout is live; confirm on the checkout page.~~
5. ~~Consent cookie: "wugweb_cookie_consent" to the real name once confirmed (`cookie_consent_v1` in localStorage).~~
6. ~~Session replay: add a sentence that Amplitude session replay records page interaction (owner to approve the wording).~~

~~Status: changed-since-pending (Amplitude is on test but not in the policy).~~

~~Exact one-step action (after a yes): edit the cookie policy page (ID 59) with the approved text.~~

~~Owner question: Approve the policy update with Amplitude added and the wording above?~~
