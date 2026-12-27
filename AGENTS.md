# XBUFF Entertainment Website Guide

Read and follow this file before planning or changing the website. It captures the owner's requirements and the supplied `XBUFF_Website_Developer_Brief.pdf` (the PDF is outside this repository).

## Owner instructions

- Build with Laravel and PHP.
- Never expose `.php` or `.html` extensions in public URLs. Use Laravel routes and extensionless paths.
- Force the canonical website to the `www` host and HTTPS. Redirect the apex host to the matching `www` URL. The production `APP_URL` must be the final HTTPS `www` URL. Configure only the exact trusted proxy IPs supplied by the hosting provider.
- The owner supplied the full approved lockup at `public/images/xbuff-entertainment-logo.png` and a shorter lockup at `public/images/xbuff-entertainment-header-logo.png`. Use the shorter lockup in the header and footer, unaltered on dark surfaces. The owner will provide other images and videos. Do not source or invent substitute brand or event assets. Use clearly marked development placeholders and replace them when owner assets arrive.
- Do not publish the site or register domains/services unless separately instructed.

## Brand identity

- Brand: XBUFF Entertainment; established 2012.
- Tagline: `Culture Beyond Entertainment™`.
- Pillars: Music, Events, Talent, Lifestyle.
- Proposed palette: black `#030303`, vivid yellow `#FFF000`, white `#FFFFFF`.
- Use confident bold headings and a readable sans-serif body font.
- Preserve approved logo artwork. Do not add a crown, reshape, recolour or apply effects. The brief describes an embedded 1536 × 1024 PNG with a black background; use it on dark surfaces. Request a faithful vector SVG and transparent PNG for other backgrounds. Do not call an upscaled bitmap a vector master.
- Keep page copy as accessible, selectable HTML text, not baked into images.

## Company profile and publication guardrails

Website copy in the brief is proposed and must be treated as draft until the owner approves it.

Proposed profile: Established in 2012, XBUFF Entertainment is an entertainment and lifestyle brand connecting music, live events, talent and culture across borders. With a connection to Lagos and Doha, its vision is to create memorable experiences and build meaningful partnerships across the entertainment industry.

**Mission:** To connect audiences, artists and brands through memorable entertainment experiences, creative collaboration and a commitment to culture.

**Vision:** To grow into a globally recognised entertainment and lifestyle brand, bridging African culture and international audiences.

- Founder & CEO: Olumide Muyiwa Ishola.
- Business enquiries: +974 5536 6208 (phone / WhatsApp).
- Email: ritovibes@gmail.com.
- Brand locations: Doha, Qatar; Lagos, Nigeria.

The owner has expressly directed that the supplied phone, WhatsApp, email and city-level locations appear on the About and Contact pages. Do not expose additional contact or office details. Before launch, get confirmation of the legal entity name, registered offices and operation/licensing status. Do not claim registered trademark status, artist representation, historic events or Qatar operations beyond verified facts. A timeline may include only confirmed milestones.

The owner supplied historical event entries and media for the Events & Lifestyle archive: Burna Boy Blast (22 March 2013), DJ Jam Jam Live at Pulse Club (23 March 2013), Mega Glow (1 November 2013), Davido Live in Cyprus (29 October 2015), Dammy Krane & DJ Consequence - #CTID Cyprus Turnup Is Different (7 November; year not supplied), and R&B / Hip-Hop Night (2015-2017). Each event has its own extensionless detail route linked from the archive. Burna Boy Blast has an owner-supplied event promo video; preserve the attribution that Burna Boy's first international performance outside Nigeria is according to the founder, and label its attendance as an estimate. The Davido entry has two owner-supplied YouTube videos, event details, DJ lineup, hosts and ticket categories. The #CTID event has its own portfolio page, the supplied flyer, and three videos whose titles were read from their YouTube metadata. Use only owner-supplied facts for these event entries.

## Information architecture

- **Home:** Hero with approved logo and tagline; four service pillars; selected verified projects; founder introduction; contact call to action.
- **About us:** Company profile, mission, vision, founder bio and approved portrait. Use a timeline only with confirmed milestones.
- **Music & talent:** Proposed services include artist bookings, promotion, talent collaborations and touring opportunities. Publish artist names or rosters only with owner approval and rights.
- **Events & lifestyle:** Proposed services include concerts, event production, cultural experiences, nightlife collaborations and brand activations.
- **Portfolio & gallery:** Verified event photos, videos, project summaries and credits. Use only licensed/owner-provided media; hide empty sections at launch.
- **Contact:** Phone, WhatsApp, email, supported cities and a short enquiry form. Show contact details only after approval. Add social links only after the owner confirms official handles.

Build mobile-first layouts with premium, confident visual direction, simple navigation, clear enquiry paths and accessible interactions.

## Suggested homepage copy

Use only after owner approval; otherwise keep it in draft content or mark it for review.

- Hero: `Culture Beyond Entertainment™`
- Supporting line: `Music. Events. Talent. Lifestyle.`
- Description: `Connecting culture, creativity and unforgettable experiences across borders.`
- Primary CTA: `Work with us`; secondary CTA: `Explore our services`.
- Music: `Connecting artists, audiences and opportunities through music promotion, creative partnerships and live experiences.`
- Events: `Creating memorable experiences from intimate activations to ambitious live entertainment projects.`
- Talent: `Building meaningful connections between talent, brands and audiences through bookings and collaborations.`
- Lifestyle: `Bringing culture, nightlife, creativity and premium experiences together.`
- Contact: `Let’s create something memorable. Tell us about your project, booking, event or collaboration.`
- Contact actions: `Send an enquiry` and `Chat on WhatsApp`.

## Laravel implementation guidance

- Current foundation uses Laravel 13, controllers and Blade views. Keep future work inside Laravel conventions: named routes, controllers or invokable actions, Blade templates/components, validation, CSRF protection and Laravel configuration. Avoid business logic in route definitions and views.
- Define extensionless public routes. Production `APP_URL` must use the final HTTPS `www` host. `CanonicalUrl` redirects production requests to that configured host and scheme. Configure `TRUSTED_PROXIES` with only exact hosting proxy IPs. Configure the web server/platform to serve Laravel's `public/` directory and redirect the apex host too.
- Build a contact form with name, email, enquiry type and message; validate server-side, add spam protection, and deliver to an owner-approved inbox. Do not hardcode credentials or expose them in the repository; use environment configuration.
- Enable WhatsApp click-to-chat only after contact number approval.
- The editable CMS should support events, galleries and copy. Choose and document a maintainable Laravel-compatible approach when implementation begins; do not assume a CMS or paid service has been purchased.
- Keep media optimized (WebP where suitable), responsive, accessible and rights-cleared. Use descriptive alt text, keyboard support, readable contrast, meaningful links and semantic HTML.
- Include page titles and descriptions, sitemap, search-indexing controls, social sharing image and favicon. Keep indexing disabled for private/staging deployments.
- Address HTTPS, backups, owner-controlled hosting/domain and admin access in deployment planning. Domain suggestion: `xbuffentertainment.com`, subject to availability and owner decision. Branded email follows domain ownership.

## Launch and handover checklist

Before launch, obtain owner approval for the logo/vector variants and all assets; website copy, founder portrait, project details and rights-cleared media; official social handles; legal entity name, contact details, privacy notice and any registered office or operation/licensing facts stated; domain, hosting, analytics/privacy choices, inbox destination and paid services.

Check links and forms on mobile and desktop. Provide source files and CMS training, arrange account handover, and document agreed maintenance terms. Agree scope and price in writing. Domain/service suggestions in the brief are not evidence of purchases.

## Asset handling

When assets arrive, keep originals intact, record intended use and rights/credits, and create optimized derivatives without replacing source files. Do not crop or modify the logo in a way that violates its approved artwork. Do not fill the portfolio with fabricated work or stock media presented as XBUFF projects.
