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
- Products section: scroll-driven showcase (pinned; scroll brings the next product in from the right) is a client request beyond the Figma. A small "01 / 02" counter with prev/next arrows was added for keyboard access.
- Admin panel: no design supplied; designed in the site's theme (navy, lime, Archivo, Instrument Serif).

## Accessibility notes (Phase 6)
- Colour contrast: the lime "your" in the Benefits heading (`#7BBC25` on `#EFF2F5`) is 2.1:1, below the 3:1 minimum for large text. Kept as in Figma; `#5A9214` would pass (3.4:1) if the design team agrees.
- Tech card numbers (`01`–`04`): Figma `#6B7380` was 3.7:1 on the card; lightened to `#7D8693` (4.8:1).
- Contact select placeholder text: raised from 50% to 60% navy to pass 4.5:1.
- Contact success message: "We will get back to you shortly." No reply time was given in the design; confirm the wording.

## Motion and layout changes (after Phase 6 review)
- Hero stars: changed on 2026-12-13 at the UI designer's request, replacing the 4-frame loop measured from `HeroAnimation.mp4`. Sixteen stars orbit the two outlines without end: the seven of the Figma frame (at their Figma start points) plus nine more in the same colours, 10 on the outer outline and 6 on the inner. About 60px a second at every screen size, the outer outline clockwise, the inner anticlockwise. Each star twinkles softly, and every 0.8 to 2.2s one (sometimes two) flares up with a halo and a four-point glint for 1.4s (`resources/js/components/starfield.js`, star styles in app.css). They stay on the line at every size and keep their place in the lap when the window is resized. Hero glows stay as matched to the recording (blue 80%, green 50%, light blue 50%, spread further left). Reduced motion: stars sit still and never flare. The stars are drawn by the script, so without JS there are none.
- Expertise and Products titles: every 4.8s each line slips out and drops back in from 14px above (second line 0.14s later). Requested by the client; not in the Figma.
- Products: the section pins as soon as its top reaches the viewport; products slide in from the right one by one, then the page moves on. To keep the heading visible while pinned, the main card scales with viewport height (design size 1000x565 on screens about 1060px tall or more; smaller on shorter screens, minimum 640px wide at 1280px+). The counter and arrows sit at the right edge.
- Scroll reveal (fade-up of headings and card groups) is our addition: the recording ends at Products and the Figma prototype could not be inspected. Remove `data-reveal` / `data-reveal-stagger` attributes to turn it off.
- Client stories on mobile: landscape photo above the quote, arrows beside the heading, position dots under the cards (no mobile design supplied).
- Timezone: the app runs on Asia/Dhaka (`APP_TIMEZONE`).

