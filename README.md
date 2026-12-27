# XBUFF Entertainment

Laravel foundation for the XBUFF Entertainment website. Requirements and content guardrails are in [AGENTS.md](AGENTS.md).

## Local setup

Requirements: PHP 8.3 or newer, Composer, and Node.js/npm if you need to rebuild front-end assets.

```sh
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan serve
```

The current site uses plain CSS and JavaScript in `public/`, so no frontend build step is needed. Run `npm install` and `npm run build` if Vite-managed assets are introduced.

## Routes

- `/` home
- `/about`
- `/music-talent`
- `/events-lifestyle`
- `/portfolio`
- `/contact`

All public routes are extensionless.

## Production host

Set `APP_URL` to the final HTTPS `www` URL before deployment, for example `https://www.xbuffentertainment.com` after domain ownership and availability are confirmed. Laravel's canonical URL middleware redirects production requests to the configured host and scheme. Set `TRUSTED_PROXIES` to only the exact proxy/load-balancer IP addresses provided by the host. Configure the web server or platform to serve Laravel's `public/` directory and redirect the apex host to the matching `www` URL at the edge as well.

## Current content state

The owner supplied a shorter lockup at `public/images/xbuff-entertainment-header-logo.png`, used unaltered in the header and footer, plus a full lockup at `public/images/xbuff-entertainment-logo.png`. Profile/service copy remains draft until approved. Portfolio, official social links, a working enquiry form, favicon and CMS integration need owner-approved content/configuration before launch.

Owner-supplied past events and media are in the Events & Lifestyle archive: Burna Boy Blast and DJ Jam Jam Live at Pulse Club (March 2013), Mega Glow (November 2013), Davido Live in Cyprus (October 2015), Dammy Krane & DJ Consequence - #CTID Cyprus Turnup Is Different (7 November), and R&B / Hip-Hop Night (2015-2017). Each event has a dedicated extensionless detail page linked from the archive.
