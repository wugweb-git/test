# Services decision sheet, 17 Dec 2026

Validated on test 18 Dec 2026: names fixed (Personalisation & AI, Product Optimisation); slugs stay as they are (governance: slugs are fixed); No-Code & Low-Code Development is no longer a service and the tag "Low-Code" exists. Everything below is struck.

Open (checked again 19 Dec on test): the no-code atomic service is still not on test. The tag "Low-Code" (post tag 516) exists with 0 posts, and "No-Code" exists only as a tool category (term 912, 0 posts). The owner decides whether to create the service.

~~Review artefact only. Nothing in Notion, UAT, WordPress admin, the test site or production has changed. No existing file or taxonomy record was modified.~~

~~**Sources, read 17 Dec 2026.** Notion Sub Service database (61 active records: IDs, names, slugs, descriptions). WordPress admin services taxonomy on test (slugs, post counts). Test service page lists (`wugweb-kits/inc/core/includes/service-data.json`). UAT service pages (same 61 names as Notion). Proposals come from the GPT review pasted by the owner on 17 Dec 2026. None is approved.~~

~~**Class.** Confirmed: a fact in the data that needs fixing whatever the structure (British spelling). Debatable: a judgement. Disputed: a move the owner named as disputed. Splits are marked SPLIT in the rationale.~~

~~**Owner to set:** every value in the Ruling column; the names and pillars of any split records.~~

## ~~Owner rulings, 17 Dec 2026~~

~~Every record keeps its current pillar. No splits, no moves. Two spelling fixes (GR-010, OP-011). No-Code & Low-Code Development (EN-018) stops being a service and is kept as a keyword and an atomic service. Open: slugs for the two spelling fixes; creating the no-code keyword and atomic service.~~

| ~~Pillar~~ | Before | After rulings |
|---|---|---|
| ~~Strategy~~ | 9 | 9 |
| ~~Brand~~ | 10 | 10 |
| ~~Experience~~ | 10 | 10 |
| ~~Engineering~~ | 12 | 11 |
| ~~Growth~~ | 10 | 10 |
| ~~Operations~~ | 10 | 10 |
| ~~**Total**~~ | **61** | **60** |

~~The scenario counts below are the proposals as reviewed, kept for the record.~~

## ~~Count summary by pillar~~

| ~~Pillar~~ | Current | A: splits and tag only, no moves | B: A plus all moves, Feature Evolution to Growth | C: A plus all moves, Feature Evolution to Engineering |
|---|---|---|---|---|
| ~~Strategy~~ | 9 | 9 | 10 | 10 |
| ~~Brand~~ | 10 | 10 | 9 | 9 |
| ~~Experience~~ | 10 | 10 | 10 | 10 |
| ~~Engineering~~ | 12 | 11 | 11 | 12 |
| ~~Growth~~ | 10 | 10 | 12 | 11 |
| ~~Operations~~ | 10 | 12 | 10 | 10 |
| ~~**Total**~~ | **61** | **62** | **62** | **62** |

~~How the counts move:~~

- ~~**Splits (+2).** OP-003 and OP-013 each become two records. GPT names no pillar for the four new records; columns A to C keep them in Operations until the owner rules.~~
- ~~**Tag (-1).** EN-018 No-Code & Low-Code Development leaves the service list and becomes a capability tag, so Engineering drops by one in every scenario.~~
- ~~**Moves (B and C).** BR-010 Brand to Growth; GR-016 Growth to Strategy; OP-011 Operations to Growth; OP-014 Operations to Growth (B) or Engineering (C).~~
- ~~**Renames** (ST-008, ST-014, GR-010, OP-011) change no count.~~

## ~~Structural inconsistencies the counts expose~~

1. ~~**Operations has no home for its audits and testing.** GPT says Operations should hold managed support, maintenance, monitoring, incident response, release management, QA, reliability and infrastructure operations. That excludes OP-005 Accessibility Audits and both halves of the OP-003 and OP-013 splits, yet GPT proposes no other pillar for them. Up to five records would have no agreed pillar.~~
2. ~~**GPT's Operations list names services with no record.** "Reliability" and "Infrastructure operations" are not among the 61. They exist only as test page wording ("Performance and reliability", "Cloud and infrastructure operations"). Adding them would add records, not move them.~~
3. ~~**Growth becomes the largest pillar.** In scenario B it holds 12 of 62, while Operations stays at 10 only because the split records are parked there.~~
4. ~~**Overlap is not resolved by moves alone.** Customer Insights (GR-016) moved to Strategy would sit beside Market & Competitive Research (ST-005), with UX Research (XD-001) also covering customer needs. Security Engineering (EN-015) and the security half of OP-003, and Performance Engineering (EN-014) and the performance half of OP-003, overlap whichever pillar the split records take.~~
5. ~~**The tag has nowhere to live.** EN-018 becoming a capability tag needs a tag field or taxonomy that does not exist in Notion or WordPress today.~~
6. ~~**The Notion Services page summary still says 85.** Only 61 records exist. The summary is separate from this sheet and is not changed by it.~~

## ~~Decision sheet (61 records)~~

| ~~Record ID~~ | Current pillar | Current sub-service | Current description | Proposed action | Class | Proposed pillar | Proposed name | Rationale | Dependencies | Ruling |
|---|---|---|---|---|---|---|---|---|---|---|
| ~~ST-001~~ | Strategy | Business Strategy | Define long-term business direction and competitive advantage. | Keep | None |  |  | No change proposed. | Notion slug `business-strategy`; WP term `business-strategy` (0 posts on test); UAT /services/strategy; test page: Business strategy | Keep. |
| ~~ST-002~~ | Strategy | Business Model Design | Design sustainable business and revenue models. | Keep | None |  |  | No change proposed. | Notion slug `business-model-design`; WP term `business-model-design` (1 posts on test); UAT /services/strategy; test page: not listed | Keep. |
| ~~ST-003~~ | Strategy | Digital Transformation & Innovation | Modernize organizations through digital initiatives. Identify future opportunities and innovation pathways. | Keep | None |  |  | No change proposed. Note: the description uses US spelling ("Modernize", "organizations"). | Notion slug `digital-transformation-and-innovation`; WP term `digital-transformation-and-innovation` (1 posts on test); UAT /services/strategy; test page: Digital transformation; Innovation strategy (two items) | Keep. |
| ~~ST-005~~ | Strategy | Market & Competitive Research | Research customers, markets and competitors. Benchmark products and market positioning. | Keep | None |  |  | No change proposed. | Notion slug `market-and-competitive-research`; WP term `market-and-competitive-research` (0 posts on test); UAT /services/strategy; test page: Market research | Keep. |
| ~~ST-007~~ | Strategy | Product Strategy & Roadmapping | Define product vision and business objectives. Prioritize initiatives and releases. | Keep | None |  |  | No change proposed. Owner asked whether this is one service or two: one record here, two items on the test page. | Notion slug `product-strategy-and-roadmapping`; WP term `product-strategy-and-roadmapping` (1 posts on test); UAT /services/strategy; test page: Product strategy; Roadmapping (two items) | Keep. |
| ~~ST-008~~ | Strategy | Product Discovery & MVP Planning | Validate ideas before development. Define lean product scope for launch. | Rename | Debatable |  | Product Discovery & Validation | GPT: MVP planning is one possible outcome of discovery. Wording decision; slug change. | Notion slug `product-discovery-and-mvp-planning`; WP term `product-discovery-and-mvp-planning` (0 posts on test); UAT /services/strategy; test page: Product discovery | Keep. |
| ~~ST-011~~ | Strategy | AI Strategy | Plan enterprise AI adoption. Identify AI use cases across the business. | Keep | None |  |  | No change proposed. Two records here; one combined item on the test page. | Notion slug `ai-strategy`; WP term `ai-strategy` (0 posts on test); UAT /services/strategy; test page: AI strategy and readiness (one item shared with ST-012) | Keep. |
| ~~ST-012~~ | Strategy | AI Readiness Assessment | Assess AI maturity and readiness. | Keep | None |  |  | No change proposed. Two records here; one combined item on the test page. | Notion slug `ai-readiness-assessment`; WP term `ai-readiness-assessment` (0 posts on test); UAT /services/strategy; test page: AI strategy and readiness (one item shared with ST-011) | Keep. |
| ~~ST-014~~ | Strategy | Transformation Workshops | Facilitate executive strategy workshops. | Rename | Debatable |  | Transformation Strategy & Facilitation | GPT: a workshop is a format, not a capability. Wording decision; slug change. | Notion slug `transformation-workshops`; WP term `transformation-workshops` (0 posts on test); UAT /services/strategy; test page: not listed | Keep. |
| ~~BR-001~~ | Brand | Brand Strategy | Define brand purpose and vision. | Keep | None |  |  | No change proposed. | Notion slug `brand-strategy`; WP term `brand-strategy` (0 posts on test); UAT /services/brand; test page: Brand positioning and strategy (one item shared with BR-002) | Keep. |
| ~~BR-002~~ | Brand | Brand Positioning | Differentiate the brand in the market. | Keep | None |  |  | No change proposed. | Notion slug `brand-positioning`; WP term `brand-positioning` (0 posts on test); UAT /services/brand; test page: Brand positioning and strategy (one item shared with BR-001) | Keep. |
| ~~BR-003~~ | Brand | Brand Identity Systems | Create scalable visual identities. | Keep | None |  |  | No change proposed. | Notion slug `brand-identity-systems`; WP term `brand-identity-systems` (0 posts on test); UAT /services/brand; test page: Brand identity systems | Keep. |
| ~~BR-004~~ | Brand | Brand Narrative | Develop compelling storytelling frameworks. | Keep | None |  |  | No change proposed. | Notion slug `brand-narrative`; WP term `brand-narrative` (0 posts on test); UAT /services/brand; test page: Brand narrative architecture | Keep. |
| ~~BR-005~~ | Brand | Naming & Nomenclature | Create memorable brand and product names. | Keep | None |  |  | No change proposed. | Notion slug `naming`; WP term `naming` (0 posts on test); UAT /services/brand; test page: Naming and nomenclature | Keep. |
| ~~BR-006~~ | Brand | Messaging Framework | Develop clear messaging architecture. | Keep | None |  |  | No change proposed. | Notion slug `messaging-framework`; WP term `messaging-framework` (0 posts on test); UAT /services/brand; test page: not listed | Keep. |
| ~~BR-007~~ | Brand | Voice & Tone | Define verbal identity guidelines. | Keep | None |  |  | No change proposed. | Notion slug `voice-tone`; WP term `voice-tone` (0 posts on test); UAT /services/brand; test page: Voice and tone development | Keep. |
| ~~BR-008~~ | Brand | Employer Branding | Strengthen employer perception. | Keep | Debatable |  |  | GPT: keep, but limit the description to employer positioning and identity, not recruitment operations. | Notion slug `employer-branding`; WP term `employer-branding` (0 posts on test); UAT /services/brand; test page: not listed | Keep. |
| ~~BR-009~~ | Brand | Brand Guidelines | Create comprehensive brand standards. | Keep | None |  |  | No change proposed. | Notion slug `brand-guidelines`; WP term `brand-guidelines` (1 posts on test); UAT /services/brand; test page: not listed | Keep. |
| ~~BR-010~~ | Brand | Brand Activation | Launch brands across channels. | Move | Disputed | Growth |  | GPT: activation takes a brand to market rather than defining it. Disputed: the Brand page on test and UAT both sell activation as a Brand service. | Notion slug `brand-activation`; WP term `brand-activation` (0 posts on test); UAT /services/brand; test page: Brand activation and launch | Keep in Brand. |
| ~~XD-001~~ | Experience | UX Research | Understand user needs and behaviours. | Keep | None |  |  | No change proposed. | Notion slug `ux-research`; WP term `ux-research` (0 posts on test); UAT /services/experience; test page: User research | Keep. |
| ~~XD-002~~ | Experience | Service Design | Design end-to-end customer services. | Keep | None |  |  | No change proposed. | Notion slug `service-design`; WP term `service-design` (1 posts on test); UAT /services/experience; test page: not listed | Keep. |
| ~~XD-003~~ | Experience | Information Architecture | Structure content and navigation. | Keep | None |  |  | No change proposed. | Notion slug `information-architecture`; WP term `information-architecture` (1 posts on test); UAT /services/experience; test page: Information architecture | Keep. |
| ~~XD-004~~ | Experience | UX Design | Design intuitive user experiences. | Keep | None |  |  | No change proposed. | Notion slug `ux-design`; WP term `ux-design` (3 posts on test); UAT /services/experience; test page: UX design | Keep. |
| ~~XD-005~~ | Experience | UI Design | Design engaging user interfaces. | Keep | None |  |  | No change proposed. | Notion slug `ui-design`; WP term `ui-design` (3 posts on test); UAT /services/experience; test page: UI design | Keep. |
| ~~XD-006~~ | Experience | Design Systems | Build scalable design systems. | Keep | None |  |  | No change proposed. | Notion slug `design-systems`; WP term `design-systems` (2 posts on test); UAT /services/experience; test page: Design systems | Keep. |
| ~~XD-007~~ | Experience | Accessibility Design | Design inclusive digital experiences. | Keep | None |  |  | No change proposed. | Notion slug `accessibility-design`; WP term `accessibility-design` (0 posts on test); UAT /services/experience; test page: Accessibility | Keep. |
| ~~XD-008~~ | Experience | Interactive Prototyping | Validate ideas through prototypes. | Keep | None |  |  | No change proposed. | Notion slug `prototyping`; WP term `prototyping` (0 posts on test); UAT /services/experience; test page: Prototyping | Keep. |
| ~~XD-009~~ | Experience | User Testing | Validate products with users. | Keep | None |  |  | No change proposed. | Notion slug `user-testing`; WP term `user-testing` (0 posts on test); UAT /services/experience; test page: not listed | Keep. |
| ~~XD-010~~ | Experience | Journey Mapping | Map customer journeys and touchpoints. | Keep | None |  |  | No change proposed. | Notion slug `journey-mapping`; WP term `journey-mapping` (0 posts on test); UAT /services/experience; test page: Journey mapping | Keep. |
| ~~EN-001~~ | Engineering | Website & CMS Development | Build modern websites. Develop content management systems. | Keep | None |  |  | No change proposed. | Notion slug `website-and-cms-development`; WP term `website-and-cms-development` (1 posts on test); UAT /services/engineering; test page: not listed | Keep. |
| ~~EN-002~~ | Engineering | Web Application Development | Develop browser-based applications. Build internal business applications. | Keep | None |  |  | No change proposed. | Notion slug `web-application-development`; WP term `web-application-development` (2 posts on test); UAT /services/engineering; test page: not listed | Keep. |
| ~~EN-003~~ | Engineering | Mobile Application Development | Build mobile apps. | Keep | None |  |  | No change proposed. | Notion slug `mobile-application-development`; WP term `mobile-application-development` (1 posts on test); UAT /services/engineering; test page: Mobile applications | Keep. |
| ~~EN-004~~ | Engineering | SaaS Development | Develop SaaS platforms. | Keep | None |  |  | No change proposed. | Notion slug `saas-development`; WP term `saas-development` (0 posts on test); UAT /services/engineering; test page: not listed | Keep. |
| ~~EN-005~~ | Engineering | Ecommerce Development | Build ecommerce platforms. | Keep | None |  |  | No change proposed. | Notion slug `ecommerce-development`; WP term `ecommerce-development` (0 posts on test); UAT /services/engineering; test page: E-commerce solutions | Keep. |
| ~~EN-007~~ | Engineering | API & System Integrations | Build secure APIs. Integrate third-party platforms. | Keep | None |  |  | No change proposed. | Notion slug `api-and-system-integrations`; WP term `api-and-system-integrations` (1 posts on test); UAT /services/engineering; test page: APIs and systems integration | Keep. |
| ~~EN-009~~ | Engineering | Database Engineering | Design scalable databases. | Keep | None |  |  | No change proposed. | Notion slug `database-engineering`; WP term `database-engineering` (0 posts on test); UAT /services/engineering; test page: not listed | Keep. |
| ~~EN-011~~ | Engineering | Cloud & DevOps | Build scalable cloud infrastructure. Automate deployment pipelines. Implement continuous delivery pipelines. | Keep | None |  |  | No change proposed. | Notion slug `cloud-and-devops`; WP term `cloud-and-devops` (0 posts on test); UAT /services/engineering; test page: Cloud, DevOps and infrastructure | Keep. |
| ~~EN-014~~ | Engineering | Performance Engineering | Optimize application performance. Continuously improve application performance. | Keep | None |  |  | No change proposed. Note: the description uses US spelling ("Optimize"). | Notion slug `performance-engineering`; WP term `performance-engineering` (0 posts on test); UAT /services/engineering; test page: not listed | Keep. |
| ~~EN-015~~ | Engineering | Security Engineering | Build secure systems. Implement authentication and authorization. | Keep | None |  |  | No change proposed. | Notion slug `security-engineering`; WP term `security-engineering` (0 posts on test); UAT /services/engineering; test page: not listed | Keep. |
| ~~EN-016~~ | Engineering | AI Applications & Agents | Develop AI-powered software. Build autonomous AI agents. | Keep | None |  |  | No change proposed. | Notion slug `ai-applications-and-agents`; WP term `ai-applications-and-agents` (0 posts on test); UAT /services/engineering; test page: AI applications | Keep. |
| ~~EN-018~~ | Engineering | No-Code & Low-Code Development | Deliver solutions using visual platforms. Accelerate development using low-code platforms. | Tag | Debatable |  |  | GPT: a way of delivering, not a business outcome; would become a capability tag, not a public service. No tag field exists yet. | Notion slug `no-code-and-low-code-development`; WP term `no-code-and-low-code-development` (0 posts on test); UAT /services/engineering; test page: No-code and low-code solutions | Remove as a standalone service; keep as a keyword and an atomic service (neither exists yet). WP term used by 0 posts. |
| ~~GR-001~~ | Growth | SEO | Improve organic search visibility. | Keep | None |  |  | No change proposed. | Notion slug `seo`; WP term `seo` (0 posts on test); UAT /services/growth; test page: not listed | Keep. |
| ~~GR-002~~ | Growth | Performance Marketing & Campaigns | Execute measurable paid campaigns. Plan and execute marketing campaigns. | Keep | None |  |  | No change proposed. | Notion slug `performance-marketing-and-campaigns`; WP term `performance-marketing-and-campaigns` (0 posts on test); UAT /services/growth; test page: not listed | Keep. |
| ~~GR-003~~ | Growth | Content Strategy | Plan strategic content initiatives. | Keep | None |  |  | No change proposed. | Notion slug `content-strategy`; WP term `content-strategy` (0 posts on test); UAT /services/growth; test page: not listed | Keep. |
| ~~GR-004~~ | Growth | Social Media Marketing | Build and manage social presence. | Keep | None |  |  | No change proposed. | Notion slug `social-media-marketing`; WP term `social-media-marketing` (0 posts on test); UAT /services/growth; test page: not listed | Keep. |
| ~~GR-006~~ | Growth | CRM Implementation | Implement customer relationship systems. | Keep | Debatable |  |  | GPT: keep under Growth, but state where CRM work stops and Engineering integration starts. | Notion slug `crm-implementation`; WP term `crm-implementation` (0 posts on test); UAT /services/growth; test page: Customer lifecycle and CRM | Keep. |
| ~~GR-007~~ | Growth | Marketing Automation | Automate marketing workflows. Automate email journeys. Automate omnichannel journeys. | Keep | None |  |  | No change proposed. | Notion slug `marketing-automation`; WP term `marketing-automation` (0 posts on test); UAT /services/growth; test page: Marketing automation and AI | Keep. |
| ~~GR-010~~ | Growth | Personalization & AI Marketing | Deliver personalized customer experiences. Apply AI to marketing operations. | Rename | Confirmed |  | Personalisation & AI Marketing | British English. The description also uses US spelling ("personalized"). | Notion slug `personalization-and-ai-marketing`; WP term `personalization-and-ai-marketing` (0 posts on test); UAT /services/growth; test page: not listed | Keep in Growth; rename to Personalisation & AI Marketing (spelling). Slug change: owner to set. |
| ~~GR-011~~ | Growth | Analytics & Attribution | Measure business performance. Measure channel effectiveness. | Keep | None |  |  | No change proposed. | Notion slug `analytics-and-attribution`; WP term `analytics-and-attribution` (0 posts on test); UAT /services/growth; test page: Analytics and growth intelligence | Keep. |
| ~~GR-013~~ | Growth | CRO & Experimentation | Improve conversion performance. Validate growth hypotheses. | Keep | None |  |  | No change proposed. | Notion slug `cro-and-experimentation`; WP term `cro-and-experimentation` (0 posts on test); UAT /services/growth; test page: Conversion optimisation | Keep. |
| ~~GR-016~~ | Growth | Customer Insights | Generate actionable customer intelligence. | Move | Disputed | Strategy, or stay in Growth |  | GPT offered both. Overlaps ST-005 Market & Competitive Research and XD-001 UX Research if moved. | Notion slug `customer-insights`; WP term `customer-insights` (0 posts on test); UAT /services/growth; test page: not listed | Keep in Growth. |
| ~~OP-001~~ | Operations | QA & Test Automation | Validate application quality. Automate software testing. | Keep | None |  |  | No change proposed. | Notion slug `qa-and-test-automation`; WP term `qa-and-test-automation` (0 posts on test); UAT /services/operations; test page: Quality assurance and validation | Keep in Operations. |
| ~~OP-003~~ | Operations | Performance & Security Testing | Test application scalability. Identify security vulnerabilities. | Split | Debatable | Owner to set | Two records; names owner to set | SPLIT. The description holds two activities: scalability testing and security vulnerability testing. GPT: different expertise and deliverables. GPT gives no pillar for either new record. | Notion slug `performance-and-security-testing`; WP term `performance-and-security-testing` (0 posts on test); UAT /services/operations; test page: not listed | Keep in Operations as one record (no split). |
| ~~OP-005~~ | Operations | Accessibility Audits | Audit accessibility compliance. | Keep | None |  |  | No change proposed. | Notion slug `accessibility-audits`; WP term `accessibility-audits` (0 posts on test); UAT /services/operations; test page: not listed | Keep in Operations. |
| ~~OP-006~~ | Operations | Maintenance & SLA Support | Maintain production systems. Deliver ongoing managed support. | Keep | None |  |  | No change proposed. | Notion slug `maintenance-and-sla-support`; WP term `maintenance-and-sla-support` (0 posts on test); UAT /services/operations; test page: Managed application support | Keep. |
| ~~OP-007~~ | Operations | Monitoring & Observability | Monitor uptime and health. | Keep | None |  |  | No change proposed. | Notion slug `monitoring-and-observability`; WP term `monitoring-and-observability` (0 posts on test); UAT /services/operations; test page: Monitoring and incident response (one item shared with OP-010) | Keep. |
| ~~OP-008~~ | Operations | Release Management | Manage releases and deployments. | Keep | None |  |  | No change proposed. | Notion slug `release-management`; WP term `release-management` (0 posts on test); UAT /services/operations; test page: Release and environment management | Keep. |
| ~~OP-010~~ | Operations | Incident Response | Respond to production incidents. | Keep | None |  |  | No change proposed. | Notion slug `incident-response`; WP term `incident-response` (0 posts on test); UAT /services/operations; test page: Monitoring and incident response (one item shared with OP-007) | Keep. |
| ~~OP-011~~ | Operations | Product Optimization | Improve products using analytics. | Rename + Move | Confirmed (spelling); Debatable (move) | Growth | Product Optimisation | Spelling is British English. GPT: tie product improvement to measurable outcomes, so move to Growth. | Notion slug `product-optimization`; WP term `product-optimization` (0 posts on test); UAT /services/operations; test page: not listed | Keep in Operations; rename to Product Optimisation (spelling). Slug change: owner to set. |
| ~~OP-013~~ | Operations | Technical & UX Audits | Assess technical architecture and code quality. Review and improve user experience. | Split | Debatable | Owner to set | Two records; names owner to set | SPLIT. The description holds two disciplines: technical architecture and code quality, and user experience review. GPT gives no pillar for either new record. | Notion slug `technical-and-ux-audits`; WP term `technical-and-ux-audits` (0 posts on test); UAT /services/operations; test page: not listed | Keep in Operations as one record (no split). |
| ~~OP-014~~ | Operations | Feature Evolution | Continuously enhance products. | Move | Debatable | Growth or Engineering |  | GPT: feature development is not an operations function. GPT did not choose between Growth and Engineering. | Notion slug `feature-evolution`; WP term `feature-evolution` (0 posts on test); UAT /services/operations; test page: not listed | Keep in Operations. |

## ~~What a ruling would touch~~

- ~~**Rename:** the record name in Notion, the WordPress term name, the UAT page and the test page; a slug change also changes the Notion slug and the WordPress term slug.~~
- ~~**Move:** the parent in Notion and in WordPress admin, and the pillar page that lists it on UAT and test.~~
- ~~**Split:** one new record and term each, and the posts and case studies already tagged with the old term (post counts in Dependencies).~~
- ~~**Tag:** a new field or taxonomy, then removal of the service record from the public lists.~~
