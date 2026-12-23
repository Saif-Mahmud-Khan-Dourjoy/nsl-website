# Missing or to be confirmed

- Quarterly and Annually plan copy (only Monthly designed)
- FAQ answers 2 to 5
- "How did you hear about us?" options (suggest: Google, Facebook, LinkedIn, Referral, Other)
- "More" menu contents
- Facebook, LinkedIn, Careers, Book a Call URLs
- Contact email: `.com` in the contact section, `.io` in the footer
- Real testimonials, portraits and video links
- Images for products other than HRMS and the ERP mockup
- Colour logo with wordmark and favicon (see the "Style" page in Figma)
- Mobile and tablet designs
- Not exported as assets: layered plan-card illustration, play button, phone/mail icons (build with CSS/inline SVG from screenshots)

## Placeholders added during build
- Favicon: generated from the supplied white mark on navy (`public/favicon-32.png`, `favicon-192.png`, `apple-touch-icon.png`). Replace with the real favicon.
- Open Graph image `public/og-image.png` (1200x630): not designed. Generated in Phase 6 from the supplied white mark, the hero headline and the site fonts and colours. Replace with a designed one if available.
- "More" menu stub: Client Stories, FAQ, Careers, Contact.
- Local dev runs on XAMPP MariaDB 10.4; production should be MySQL 8.
- Quarterly / Annually plan bullets: placeholder copy in `config/home.php` (Phase 3).
- FAQ answers 2 to 5: placeholder answers written (seeded in Phase 4); please review.
- Testimonial video: the Ledgerline card uses a public sample YouTube link (Big Buck Bunny) to demo the modal. Replace with the real video URL.
- `tech-icons/java.svg` is a rocket, not the Java logo. It is used as supplied; please export the correct icon.
- `testimonials/portrait-1.png` is a Figma frame with blurred bands; `portrait-2.png` (same photo) is used instead.
- Layered plan-card illustration, play button and phone/mail/WhatsApp icons are built in CSS/inline SVG.
- Products section: changed on 2026-12-13 at the client's request, away from the Figma frame (big card with the next one peeking, caption below). Now one product at a time: image on the left (about 58% of the row), name, description and an "Explore" link (only when the product has a URL) on the right; stacked on phones. The "01 / 02" counter and prev/next arrows were removed on request. Instead, small dots under the image show the position (active = lime pill, as on the mobile testimonial dots) and scroll to a product when clicked; they are hidden when there is only one product.
- Admin panel: no design supplied; designed in the site's theme (navy, lime, Archivo, Instrument Serif).

## Accessibility notes (Phase 6)
- Colour contrast: the lime "your" in the Benefits heading (`#7BBC25` on `#EFF2F5`) is 2.1:1, below the 3:1 minimum for large text. Kept as in Figma; `#5A9214` would pass (3.4:1) if the design team agrees.
- Tech card numbers (`01`–`04`): Figma `#6B7380` was 3.7:1 on the card; lightened to `#7D8693` (4.8:1).
- Contact select placeholder text: raised from 50% to 60% navy to pass 4.5:1.
- Contact success message: "We will get back to you shortly." No reply time was given in the design; confirm the wording.

## Motion and layout changes (after Phase 6 review)
- Hero stars: changed on 2026-12-13 at the UI designer's request, replacing the 4-frame loop measured from `HeroAnimation.mp4`. Sixteen stars orbit the two outlines without end: the seven of the Figma frame (at their Figma start points) plus nine more in the same colours, 10 on the outer outline and 6 on the inner. About 60px a second at every screen size, the outer outline clockwise, the inner anticlockwise. Each star twinkles softly, and every 0.8 to 2.2s one (sometimes two) flares up with a halo and a four-point glint for 1.4s (`resources/js/components/starfield.js`, star styles in app.css). They stay on the line at every size and keep their place in the lap when the window is resized. Hero glows stay as matched to the recording (blue 80%, green 50%, light blue 50%, spread further left). Reduced motion: stars sit still and never flare. The stars are drawn by the script, so without JS there are none.
- Expertise and Products titles: every 4.8s each line slips out and drops back in from 14px above (second line 0.14s later). Requested by the client; not in the Figma.
- Products: the section pins as soon as its top reaches the viewport; scrolling brings the next product in from the right while the current one drifts left and fades, then the page moves on after the last one. The image shrinks on short screens so the heading and the product fit the pinned viewport.
- Scroll reveal (fade-up of headings and card groups) is our addition: the recording ends at Products and the Figma prototype could not be inspected. Remove `data-reveal` / `data-reveal-stagger` attributes to turn it off.
- Client stories on mobile: landscape photo above the quote, arrows beside the heading, position dots under the cards (no mobile design supplied).
- Timezone: the app runs on Asia/Dhaka (`APP_TIMEZONE`).

- Benefits motion (client request 2026-12-13, not in the Figma): the heading is typed out letter by letter (no caret, on request) each time it scrolls into view, and is erased and retyped every 12s while it stays on screen (js/components/type-heading.js); the plan tabs have a dark pill that slides to the chosen tab, the list fades across with its bullets rising in one by one, and the card illustration lifts on each change; the "Unlimited revisions" thread plays like a live chat ("typing…" dots, then each message types out, then the next person; it rests, fades and starts again while on screen). Without JS or with reduced motion everything shows at once.
- Headline motion (client request 2026-12-13, not in the Figma), each heading different. Tech: "We serve every tech stack," wipes in word by word, then "matched to the work" is typed (retypes every 12s while on screen). Tech phase cards: when they come into view the connectors draw (since 2026-12-13 the connector tree has rounded bends instead of the design's square corners: the trunk forks in two curves and each line bends down into its card), then the four cards fly in from the left, below, above and right. Client Stories: each line rises from behind a mask. FAQ: "Questions," rises the same way, then "answered" gathers its letters out of a blur. Contact: words come out of a blur, then a lime highlighter is drawn under "Experts". Footer: "Let's build the next one." flips up letter by letter in 3D. These headings, the tech cards, the Products heading and the Expertise heading, paragraph and cards play again every time they scroll back into view (they reset once fully off screen). All of it is off with reduced motion or without JS.
- Tech stack is managed in the admin since 2026-12-13 (Technologies, Phase cards), seeded with the design's 26 technologies and 4 cards. Changes from the static version: each row lists every technology once (the marquee repeats the row to fill the screen, where the design repeated Java and Kafka by hand), and tools on a card follow the order of the Technologies list rather than a per-card order. The pill label and the paragraph "Forty-two technologies in house…" are edited at the top of the admin Technologies page (settings table; config/home.php holds the defaults). The number in the paragraph is typed by hand, so it has to be updated when technologies are added or removed.

## Content review (Google Doc "Website Content Review & Recommendations", applied 2026-12-20)
Done in code: hero CTA "Schedule a Call" (also the contact link), nav "Products", Expertise intro and card titles (Mobile App Development, Web Application Development, Enterprise Application & SaaS Development, Cloud & DevOps; the contact "Service Required" list follows), Benefits card titles and text, "All rights reserved." in the footer, and a less generic contact intro. Removed unapproved claims: unlimited revisions, lifetime support, cancel any time, lower/best rate, priority response, quarterly health check. The Multidisciplinary Expertise card now lists disciplines with icons instead of sample people and photos, and the Dedicated Project Team card shows role chips instead of stock avatars.

Still open (needs the client):
- Official sales email: the review says the footer and the official website differ. Both sections read `SITE_EMAIL` (currently `hello@neuralsoft.com`); set it in `.env` once confirmed.
- Contact section: sample employee photos (`avatars/contact-*.webp`, "5+") and the phone/WhatsApp number must be checked against the official website. Real team photos needed.
- Collaborative Development card: the chat mock still uses sample names and avatars (`avatars/chat-*.webp`).
- Cloud & DevOps expertise card reuses the old Enterprise image; a matching image is needed.
- Admin-managed, to be fixed in the admin panel (not in code): client logos (real clients only), testimonials (real clients only), FAQ answers (no paid discovery phase or fixed-price claims; collect real FAQs from the Support team), and the tech stack list plus the "Forty-two technologies…" paragraph.
