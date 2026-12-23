# Design values (read from Figma, home frame 117:2239, 1440 x 8546)

## Colours
| Use | Value |
|---|---|
| Dark navy: hero, products, footer, main text | `#0E1620` |
| Tech stack background | `#0A0F16` |
| Page background | `#EFF2F5` |
| Contact background | `#FAFAFA` |
| Logo strip, story cards | `#FFFFFF` |
| Lime (Book a Call, See all Products, lifetime card) | `#8CC63F` |
| Light lime (form button, footer) | `#98D942` |
| Tech heading accent | `#8DC63F` |
| "your" accent | `#7BBC25` |
| Blue | `#1B78BE` |
| Contact link / 5+ blue | `#1158E0` |
| Muted paragraph | `#6A6F75` |
| Button text on lime | `#1D1E25` |

## Section tops and heights at 1440 (y, h)
hero 0,806 · logos 806,134 · expertise 940,1321 · products 2261,1193 · benefits 3454,1193 · tech 4647,1269 · stories 5916,784 · faq 6700,582 · contact 7282,785 · footer 8067,479

## Type (size / line-height / letter-spacing in px)
| Element | Font |
|---|---|
| Hero kicker | Archivo 300 32 / auto / -0.28, `#EBEDF0` 82% |
| H1 | Inter 400 + Instrument Serif Italic, 106 / 130 / -5, `#EFF2F5`, centred, title case |
| Book a Call | Manrope 600 20 |
| Nav links / CTA | Archivo 400 15 / Archivo 600 15 |
| Expertise H2 | Archivo 300 + serif italic, 68 / 69 / -2 |
| Expertise paragraph | Inter 400 16, `#6A6F75` |
| Expertise card title | Archivo 600 27 / 40 / -0.32, `#0B0B0F`, inset 31,28 |
| Products H2 | Archivo 300 68 + serif italic 96 / 100 / -2, white |
| Product name (main / side) | Archivo 300 64 / 48, -2 |
| Product description | Inter 400 20, `#E0E0E0` |
| Benefits H2 | Archivo 300 + serif italic, 72, -3.02 |
| Benefit card title | Archivo 600 26 / -0.83 |
| Benefit card text | Archivo 400 16, `#0E1620` 62% |
| Tech H2 | Archivo 300 + serif italic, 95, -4.28 (italic -1.9), `#F2F4F7` |
| Tech paragraph | Inter Tight 400 23, `#A3ABB6` |
| Tech label | JetBrains Mono 17 / 3.4, `#8DC63F` |
| Stories H2 | Archivo 400 + serif italic, 64 |
| Story label / quote / name | Archivo 700 17 / 3.74 blue · Archivo 400 26 / -0.52 `#1E2A36` · Archivo 600 18 |
| FAQ H2 | Archivo 300 62 + serif italic 96 |
| FAQ question / answer | Archivo 500 26 · Archivo 400 16.5, 64% |
| Contact H2 / body | Archivo 300 + serif italic 52 · Archivo 400 16 |
| Form label / placeholder | DM Sans 14 · DM Sans 12 at 50% |
| Footer headline | Archivo 400 + serif italic, 121 |
| Footer links | Archivo 400 14, `#EFF2F5` 55% |

## Nav
570x60 pill, radius 999, `#0E1620` 86%, border `#EFF2F5` 16%, backdrop blur 10, padding 10/12, gap 8. Links padding 10/18. CTA border `#EFF2F5` 50%. Sits near the bottom (y 709 in the 806 hero).

## Hero
Height 806, top padding 76. Logo mark 87x71.
Glows (radial, blurred): blue `#1B78BE` 55% → 0 at 70%, 864x620 at -173,-181, blur 90 · green `#8CC63F` 40%, 749x560 at 835,-121, blur 100 · light blue `#7FC4EE` 30%, 828x525 at 295,281, blur 110.
Outlines: 1226x588 at 107,111, radius 450, white 7% · 892x460 at 274,179, radius 335, white 5%.
Dots 4-7px in `#8CC63F`, `#7FC4EE`, `#1B78BE`, `#EFF2F5`.
Book a Call: 190x56, padding left 26 right 10, gap 12, arrow circle 38.

## Logo marquee
Height 53, gap 70, linear loop (about 10s per cycle in prototype). Order: Shodesh Group, intelleXis, Moriom Enterprise, Media365, LAXFO, eco Threads & Yarns, EUDB Accessories, Chhaya (file `logo-08`).

## Expertise
Grid 1083 wide at x 175, gap 16, cards 350x470. Hover transition about 1.5s ease-out.

## Products
Background `#0E1620` + overlay `#18181A` 55% + radial `#A24BFF` 20% → 0 at 55%. Main card 1000x565 radius 25, left x 127. Side cards 473x474 radius 25.
Button 241x56, same style as Book a Call.
Products: "Tafuri HRMS": "A smarter way to manage people, payroll, attendance, and everyday HR operations—all in one place." · "Tafuri ERP": "Unify sales, inventory, procurement, and finance in one platform."

## Benefits (cards radius 22, padding 32, border `#0E1620` 8%)
Content width 1360. Sizes: plans 554x400 (gradient `#E7EFF7` → `#DDE9F3` 45% → `#D3E4C6`) · revisions 784x400 (`#E9F1F8` → `#D6E7F5`) · lifetime 439x380 (`#8CC63F`) · skills + team 899x380 (`#EAF1F7` → `#DCE9F4`).
Plan tabs: pill, padding 10/18, active `#0E1620`.
Revisions text: "Revise as often as the work needs it, with lifetime support after handoff."
Lifetime text: "We stay on after launch — fixes, updates, and a team that still knows your product."
Team text: "Every engagement gets specialists chosen for the problem, not whoever is free."
Chat: Abid Hasan 2:47 PM "Hey team — is the landing feedback finalized?" · Hafij Rahman 2:55 PM "Yep, all set. Handing the build over today." · Dana Whitcomb 3:03 PM "Excited to see this rolled out." · then the Hafij message again. Reply counter "3+".
Skills: Sourov Dhali, Product Designer (UX Specialist, Design System) · Tanvir Ahmed, Creative Director (Brand Design, Direction) · Azaz Ahamed, Sr Product Designer (UX Consultant, SaaS Design) · Tanvir Ahmed repeated.

## Tech stack
Subtitle: "Forty-two technologies in house, mapped to the phase they belong in. We build against the stack you already trust — never around it."
Marquee icons 42px, 134px pitch, rows about 132px apart.
Row 1: Java, Next.js, TypeScript, Go, Rust, Python, Java, PHP, Laravel, .NET, Kotlin
Row 2: Kafka, GraphQL, Kubernetes, Docker, Terraform, AWS, Azure, Google Cloud, Kafka, Spark, Snowflake
Cards 314x285, radius 30, `#131921`, border `#222A35`; connectors `#3A5A1E`; tool tiles 44px radius 11 `#1A222D`; tags pill border `#2A333F`, Inter 12 `#C9CFD7`.
Card title: Inter Tight 500 23. Number and "PRODUCES": JetBrains Mono, grey `#6B7380` / `#7A828E`.
| Card | Tool icons | Produces |
|---|---|---|
| 01 Discover & strategy | Figma, Grafana, dbt | Discovery report, User personas, Scoped plan |
| 02 Design | Figma, React, TypeScript, Next.js | Visual direction, UI screens, Design system |
| 03 Build | Go, Node.js, PostgreSQL, Kubernetes | Codebase, CMS integration, CI pipeline |
| 04 Optimise | Grafana, Snowflake, AWS | Experiment plan, Perf budget, Launch report |

## Client stories
Card 880x460, radius 24, padding 40, gap 36, portrait 320x380 radius 16, play button 118.
1. LEDGERLINE: "They cut our onboarding from nine screens to three, and support tickets dropped by a third in the first month." Dana Whitcomb, VP Product, Ledgerline, New York, USA
2. KESTREL: "We had eighteen months of clinical feedback and no way through it. Neural Soft turned it into a roadmap our engineers could actually build." Samir Osei, Founder, Kestrel Health, London, United Kingdom
These look like sample content. Replace before launch.

## FAQ
Left column 390, right 891, gap 60, rows 80px, dividers `#0E1620` 14%, +/− in blue.
Questions: How do engagements usually start? · Can you work alongside our in-house team? · Do you build as well as design? · What does a project cost? · How fast can you start?
Only answer designed (Q1): "With a paid two-week discovery: we audit the product, talk to your users and team, and come back with a scoped plan and a fixed price for the build phase."

## Contact
Padding 128 top, 104 bottom. Content 1083: left 410, form 442, gap 48. Inputs: bottom border `#CFCFCF`. Two columns of 215 for the first four fields, then full width. Button 442x54 pill `#98D942`, Archivo 600 16. Avatars 75px, overlapping, "5+" on `#1158E0`.
Intro: "You've scrolled this far, so we clearly have your attention. Now, let's help you grab your customers' attention with something they can't ignore."

## Footer
Padding 96 top, 40 sides and bottom, gap 88. Email pill `#98D942`, padding 20/32, Archivo 500 18. Divider `#EFF2F5` 16%. Check the screenshot for the rounded top corners.
