# Item 3: Case study fields

**Closed, 18 Dec 2026.** Year set to the last Timeline year on 481, 482, 484, 486 (owner, 18 Dec); 449 is a draft; import dates resolved (owner, 18 Dec).

~~Read-only check on test.wugweb.com, 7 Dec 2026. Nothing changed.~~

## ~~(a) Year against Timeline~~

~~Fields (SCF, group `group_wugweb_case_study`): `wugweb_cs_year` (label "Year", defined as the year the project shipped) and `wugweb_cs_timeline` (label "Timeline", defined as how long the engagement took). Rendered on the page by `wugweb-kits/inc/core/blocks/case-study-post/render.php`.~~

~~Current values (both fields set):~~

| ~~ID~~ | Slug | Year | Timeline |
|---|---|---|---|
| ~~481~~ | visione-empowering-workforce-development-with-competency-based-assessments | 2021 | October 2021 to November 2022 |
| ~~482~~ | airtel-xsafe-securing-homes-with-intuitive-digital-experiences | 2023 | September 2023 to February 2024 |
| ~~484~~ | sadhan-streamlining-driver-onboarding-and-lead-management | 2019 | July 2019 to January 2021 |
| ~~485~~ | valyu-ai-empowering-indias-workforce-with-on-demand-earned-wages | 2021 | May 2020 to January 2021 |
| ~~486~~ | plufo-crafting-an-immersive-edtech-ecosystem-for-young-learners | 2022 | June 2021 to September 2021 |

~~Live pages (checked with curl) show the same values for 481, 482, 484, 485 and 486.~~

~~Other case studies with a value in either field (not affected by the rule, listed for the owner):~~
- ~~Both set: 445 (2026 and 2026), 470 (2024, June 2024), 471 (2024, 30 Days), 472 (2022, 2022), 478 (2020, June 2019 to October 2020), 479 (2021, June 2021), 480 (2023, June, 2023), 483 (2021, May 2021 to June 2021), 487 (2022, 6 Weeks), 489 (2022, 12 Weeks), 3367 (draft, 2022, 12 Weeks).~~
- ~~Timeline only: 442, 443, 444, 446, 447, 448, 474 (Ongoing), 476 (4 Weeks), 477 (1 Week), 488 (2023), 490 (2 Weeks).~~
- ~~Year only: 465 (2026).~~
- ~~Neither: the other 28 case studies (449, 450, 451, 452 to 464, 466 to 469, 473, 475).~~

~~Note on 485: the brief said it shows a dash. On test it does not. Its Year is 2021 and its Timeline is "May 2020 to January 2021". The only dash the template renders is the Client row when a case study has no client term (case 449 has none and renders "—").~~

~~Proposed rule and effect on the four affected values (current to proposed):~~

- ~~Option 1, keep Year, drop Timeline:~~
  - ~~481: Timeline "October 2021 to November 2022" to empty (row hidden); Year 2021 stays.~~
  - ~~482: Timeline "September 2023 to February 2024" to empty; Year 2023 stays.~~
  - ~~484: Timeline "July 2019 to January 2021" to empty; Year 2019 stays.~~
  - ~~486: Timeline "June 2021 to September 2021" to empty; Year 2022 stays (note: 2022 does not match the 2021 start year, so Year would need checking).~~
- ~~Option 2, keep Timeline, drop Year:~~
  - ~~481: Year 2021 to empty.~~
  - ~~482: Year 2023 to empty.~~
  - ~~484: Year 2019 to empty.~~
  - ~~486: Year 2022 to empty.~~
- ~~Option 3, keep both: no value changes. The 486 conflict (Year 2022, Timeline starts 2021) remains and should be fixed by hand if kept.~~

~~Exact one-step action (after the owner's yes only): choose one option, then clear the chosen field on the four IDs (SCF write, no deletion of the field definition).~~

~~Owner question: Which single rule do you want for Year against Timeline: keep Year and drop Timeline, keep Timeline and drop Year, or keep both?~~

~~Status: verified (values). 485 dash: changed-since-pending (not reproduced on test).~~

## ~~(b) Client name for case study 449 (Career Health Assessment Platform)~~

- ~~Title: "Career Health Assessment Platform". No client name.~~
- ~~Post content: empty (0 characters).~~
- ~~Client taxonomy: no term assigned (`client` terms: none).~~
- ~~Meta `wugweb_cs_client`: empty. `wugweb_cs_partner`: empty.~~
- ~~`wugweb_cs_owner`: "Wugweb, Vedanshu Srivastava" (this is the owner field, not a client).~~
- ~~AI summary, SEO title and SEO description: none names a client.~~
- ~~Live page renders only Industry (HRTech) and no Client row.~~

~~Status: verified (no client name anywhere).~~

~~Exact one-step action (after a yes): none, unless the owner names a client; then assign the client term and set `wugweb_cs_client` (SCF write).~~

~~Owner question: Is there a client to name on 449, or should it stay without one? (Also: 449 is published with an empty body; should it stay published?)~~

## ~~(c) Dates still import dates~~

~~Field: `wugweb_cs_date_last_updated_start`. Stored on 37 case studies with the value 2026-07-20: IDs 452 to 463, 465 to 487 (all of them except 464, 488 and 490), 489 and 3367. It has no SCF field definition in the repo group and the theme does not read it (grepped `wugweb-kits`).~~

~~What a "yes" would change: clear or reset the stored date on those 37 rows. No visible change expected on the page, because the theme does not read it. Verify before a write.~~

~~Status: verified.~~

~~Owner question: What did your "yes" mean for the import dates: clear the 2026-07-20 values on the 37 case studies, set real dates, or leave them?~~
