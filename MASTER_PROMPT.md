# Master prompt: Neural Soft website (home page + admin panel)

## 1. Role and goal
You are a senior Laravel engineer with a strong eye for pixel-accurate UI. Build the Neural Soft company website (software company in Dhaka, "AI Powered Enterprise Software Solution"). Phase one: the **home page** plus an **admin panel** for four dynamic content types. More public pages come later, so layout, components and routes must be reusable.

## 2. Stack (fixed)
- Laravel 13, PHP 8.4, classic MVC with Blade (no SPA, no Inertia, no React/Vue)
- MySQL 8, Vite, Tailwind CSS v4
- Alpine.js for interactions; CSS scroll-snap or Swiper for sliders; CSS keyframes for marquees
- Admin: custom Blade controllers and views (no admin package)
- Auth: built-in session auth, hand-written login/logout, rate limiting, one admin seeded from `.env`, no registration
- Check current official docs before using version-specific APIs. Do not add other packages without telling me why.

## 3. Design sources (priority order)
1. `design/tokens.md`: exact values read from the Figma file
2. `design/screenshots/`: per-section and full-page renders at 1440px (`expertise-hover/` holds card hover states)
3. `design/assets/`: brand, clients, expertise, products, testimonials, avatars, tech-icons, icons
4. `design/fonts/`: self-hosted woff2. Copy into `resources/fonts` and use `@font-face`. No Google Fonts CDN.
5. Optional, if a Figma MCP is connected: file key `EcRs0a9XFxANcaZDLUE5lV`, page "Screen", home frame `117:2239`. Calls may be rate limited, so use the local files first.

Build the frame the prototype uses (`117:2239`). `screenshots/variant-b/` is an alternative layout; **do not build it** unless I ask.
The design is desktop only. Create sensible layouts at 360, 768, 1024 and 1440px.
If something is missing, use a clearly named placeholder and add it to `design/MISSING.md`.

Ignore design-tool leftovers inside the Figma frames: "Press Esc to exit" tooltip, "Replace / Edit" buttons on the testimonial image.

## 4. Home page, top to bottom
Headings use a light sans with one or two words in Instrument Serif Italic. Make this a reusable Blade component.

**Floating nav:** pill fixed at bottom centre: Home, Product, **Start a Project →** (outlined, scrolls to contact), Services, More (small dropdown stub). Links to unbuilt pages scroll to the matching section.

1. **Hero:** logo mark; "AI Powered Enterprise Software Solution"; H1 "We *Build* Digital Products / That Drive *Results*"; "Book a Call" pill with white circular arrow. Blue glow top-left, green glow top-right, soft blue glow in the middle, two thin concentric rounded outlines, small dots that drift.
2. **Client logo marquee** (white, infinite, linear). **Dynamic: Clients.**
3. **Expertise:** "End-to-end digital *Expertise*" left, paragraph right. 3x2 image cards with hover state: User Experience Design; Mobile App Design & Development; Web Design & Development; SaaS Design & Development; AI/ML Applications; Enterprise Applications. Static. (The design says "AL/ML"; that is a typo, use "AI/ML".)
4. **Selected products** (dark, purple glow): "Our Selected / *Products*", "See all Products". Slider: one large image card (1000x565) with the next peeking in; name and short description below. Slide change eases over about 1.2s. **Dynamic: Products.**
5. **Benefits** (light): "Unmatched *benefits* for *your* success". Bento grid, static:
   - Flexible engagement plans, "Pay your way": Monthly / Quarterly / Annually tabs. Monthly bullets: "No commitment", "Billed monthly, cancel any time". Short placeholders for the other two (log in MISSING.md).
   - Unlimited revisions: chat panel `# landing-animation-feedback`.
   - Lifetime support (lime card): vertically scrolling checklist: Ongoing updates, Priority response, Quarterly health check.
   - Hand-picked team with avatar stack "9+".
   - "Diverse skill set" list: name, role, skill tags.
6. **Tech stack** (deep black): "STACK COVERAGE" pill; "We serve every tech stack, *matched to the work*"; paragraph; two icon marquee rows in opposite directions; connector lines to four numbered cards with tool icons and "PRODUCES" tags.
7. **Client stories** (light): "Building with Neural Soft; / *Client Stories*", prev/next. Cards: company label (blue caps), quote, name, designation + company, location, optional portrait with play button (modal video). **Dynamic: Testimonials.**
8. **FAQ:** "Questions, / *answered*" left, accordion right, first open, +/−. **Dynamic: FAQs.**
9. **Contact** (`#contact`): "Talk Directly with Our *Experts*", avatar stack "5+", intro text, "Or directly connect with us" (phone/WhatsApp +880 1404-457867, email). Form with underline inputs: Full Name; Phone Number*; Company/Work Email*; Company Name; How did you hear about us? (select); Service Required* (the six services); Project Details*; "Let's Get Started"; "Not Interested to submit the form? Book A Call Directly".
10. **Footer** (dark): "Let's build the / *next one.*" (second line lime), email pill, divider, "© {current year} Neural Soft", Facebook / LinkedIn / Careers links, "Dhaka · Bangladesh".

Exact copy for chat messages, team list, tech cards, FAQ and testimonials is in `design/tokens.md`.

Put contact email, phone, "Book a Call" URL, Facebook, LinkedIn and Careers URLs in `config/site.php` backed by `.env`. Default email `hello@neuralsoft.com` (the footer in the design shows `.io`; confirm before launch).

## 5. Dynamic content and admin
All four tables have `sort_order`, `is_active`, timestamps.

| Model | Fields |
|---|---|
| Product | name, slug (unique), short_description, image, url (nullable), is_featured |
| Client | name, logo, website_url (nullable) |
| Testimonial | company_label, quote, person_name, designation, company, location (nullable), photo (nullable), video_url (nullable) |
| Faq | question, answer |

- Home shows only active records ordered by `sort_order`; products also need `is_featured`. Hide a section cleanly when empty.
- Admin at `/admin`: login, dashboard with counts, CRUD per model, active toggle, ordering, image preview, pagination, delete confirmation, flash messages.
- Uploads: `public` disk; jpg, png, webp, max 2 MB. SVG for client logos only if sanitised. Delete old files on replace or delete.
- Resource controllers, Form Requests, `active()` and `ordered()` scopes, factories and seeders. Seeders use the files in `design/assets/` and the copy in `design/tokens.md`. Mark testimonials as placeholder data.

## 6. Contact form
Server-side validation, CSRF, throttling, honeypot. Store in `contact_submissions` and queue an email to the site address. No admin screen for submissions in this phase. Inline errors, success message, keep old input.

## 7. Quality bar
- Semantic HTML, one H1, keyboard-accessible menu/accordion/slider/modal, alt text, visible focus
- Respect `prefers-reduced-motion` for dots, marquees, auto-scroll and sliders
- Convert large PNGs to WebP, lazy-load below the fold, no layout shift, Lighthouse 90+ on mobile
- Title, meta description, Open Graph per page
- One Blade partial/component per section; repeated static content in config or data arrays
- Feature tests: home renders, inactive records hidden, guests blocked from admin, CRUD validation, contact submit

## 8. Phases
After each: run tests and build, summarise, and **wait for my approval**.
1. Read `design/` fully; propose folder structure, routes, schema and questions. No code.
2. Project setup, layout, tokens, fonts, shared components.
3. Static home page, section by section, compared with screenshots at 1440px, then responsive.
4. Migrations, models, seeders; wire the four dynamic sections.
5. Admin panel and auth.
6. Contact form, tests, accessibility and performance, README with setup and deployment.

Out of scope: other public pages, blog, multi-language, roles and permissions.
