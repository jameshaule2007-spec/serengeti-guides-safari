# CLAUDE.md: Project memory for Serengeti Guides Safari

This file is the memory of the whole project. Read it first in every new session.

## Client and language
- The client is the owner of the tour company **SERENGETI GUIDES SAFARI** (domain: serengetiguidessafari.com, not yet bought or connected).
- **The client writes in Swahili. Always reply in Swahili**, short and clear, with no technical jargon unless needed.
- The site's content (what visitors read) is in **English**. Code comments are in Swahili.
- Goal: a site that looks **strong, modern, and not AI-made**. No purple gradients, stock icons, or AI phrases like "Unlock your adventure".
- The client often sends a screenshot plus a short instruction ("toa hivi", "badilisha hii"). Change exactly what they pointed at, then report back in Swahili.

## Repo, hosting, workflow
- GitHub: https://github.com/jameshaule2007-spec/serengeti-guides-safari. **Since 20 Dec 2026 `main` = Laravel** (the client asked to delete the Astro/HTML version; Astro code is gone from main,
  it only lives in git history). Branch `laravel` holds the same code. Vercel cannot run Laravel, so the Vercel site no longer updates
  until the client gets PHP hosting.
- Hosting: none working for Laravel yet (Vercel was for Astro). Laravel needs PHP 8.3 hosting (cPanel, Forge + VPS, Laravel Cloud, Railway/Render), document root `public/`.
- Push with: `git -c push.negotiate=true push origin main`. A "push negotiation failed" warning is harmless.
- Cloud environment: "serengeti-guides-safari" (personal). Allowed hosts include serengetismile.com, suricatasafaris.com, www.safaribookings.com and www.brunoafricansafari.com, so the reference sites can be fetched with curl.
- Verify every change (Laravel): `php artisan test`, then `php artisan serve --port=8000` plus a Playwright script (screenshots, page errors, mobile 390px overflow), then stop the server.
- `composer install` in the cloud: GitHub zip downloads are blocked, Composer falls back to git source (slow but works). Use `COMPOSER_ALLOW_SUPERUSER=1`.
- If a Bash heredoc contains `${...}` and gets blocked, write a Python script in the scratchpad and run it.

## Tech stack (Laravel, branch `laravel`)
- **Laravel 13** (PHP 8.3), Blade views, plain CSS in `public/css` (no Vite, no npm), plain JS in `public/js`.
- **No database (deliberate).** Content lives in PHP array files `resources/data/*.php`, read by `App\Support\Content`.
  Sessions/cache use files (`SESSION_DRIVER=file`). A real database only when we add bookings, payments or accounts.
- Forms are handled by Laravel itself (`ContactController`): "Plan my safari" (3 steps, validation, honeypot `_gotcha`,
  throttle 5/min) and newsletter. Both email the address in `site.php` via `MAIL_*` in `.env` (default `log` = written to storage/logs).
- CSS scoping: Astro scoped styles became `:where(main) .x` (page CSS, only inside `<main>`), `:where(.hdr) .x` (header), `:where(.ftr) .x` (footer).
  `:where()` adds no specificity, so the look is identical. Watch for page rules like `.x span` that also hit `<x-photo>` labels or `.money` prices.

## Structure
```
resources/data/site.php     site info (phone/WhatsApp/email/licence TODO), platforms, hours, currencies
resources/data/tours.php    levels, styles, 27 sample tours (6 Migration, 9 day trips) (safaris, Kilimanjaro + Meru, day trips)
resources/data/content.php  17 destinations (region/featured/key), guides, specialities, officeTeam, vehicle, guidePath, destinations, reviews, migration, migrationGuide, faqs
resources/data/blog.php     blog: categories, guideTopics (travel guide links), 12 posts (author = guide slug, tours, more, body, tip)
resources/data/gallery.php  gallery: categories, photos
lang/fr.json, lang/it.json  translations (key = English text). t('...'), fill(t('{n} days'), ['n'=>5]), lang(), lang_url('/blog')
app/Support/Lang.php + app/Http/Middleware/SetLang.php  /fr and /it prefixes; middleware adds the prefix to href="/..." and action="/..." automatically
app/Support/TestPhotos.php  test photos (public/images/test) for <x-photo> without src, same picks as the Astro site
app/Support/Content.php     reads the data files (Content::tours(), Content::guide($slug), ...)
app/Support/Menu.php        mega menu items + isActive()
app/helpers.php             usd(), price_range(), whatsapp_link(), pad2(), park_key()
app/Http/Controllers/       PageController (all pages + sitemap.xml), ContactController (contact + newsletter)
routes/web.php              URLs without trailing slash (/safaris, /safaris/{slug}, /guides/{slug}, /contact?tour=&guide=)
resources/views/components/ layout (SEO, JSON-LD, `page` prop = page CSS file), photo, price, tour-card, post-card, page-head, currency-select
resources/views/partials/   header (mega menu), footer (newsletter form), whatsapp-fab
resources/views/pages/      home, safaris/{index,show}, migration, destinations/{index,show}, guides/{index,show},
                            day-trips, trekking, gallery, about, reviews, blog/{index,show}, contact, contact-us, faq, legal; errors/404
public/css/app.css + public/css/pages/*.css, public/js/{app,safaris,guides,contact,migration,blog,gallery}.js
tests/Feature/ExampleTest.php  every page in EN/FR/IT, every blog post, /journal redirects, 404, both forms
```

## Design decisions the client has approved (do not change without being asked)
- **Font: Plus Jakarta Sans** (latest choice, on Astro and Laravel; earlier Montserrat). Headings are UPPERCASE, weight 400, and `em` inside h1/h2 is **bold laterite** (not italic). History: Fraunces, then Instrument Serif, then Yeseva One + Nunito, then Montserrat, then Plus Jakarta Sans (current).
- Width (20 Dec 2026, client: "usiibane sana website"): `--wrap` is 1480px (was 1240px), header 1640px, home About us block 1680px.
- Colours (Dec 2026, taken from brunoafricansafari.com at the client's request): bone `#fbf8f6` (cream), bone-2 `#f6ebe4`, ink `#282626`, ink-2 `#424242` (dark sections), laterite `#ae633f` (terracotta heading accents), ochre `#a59e82` (khaki: buttons, card CTAs), acacia `#695e49` (footer), sand `#e8d6c1` (accents on footer/dark). Buttons are khaki with dark text, hover olive-brown. Old palette: bone `#f3ede2`, ink `#1f1b16`, laterite `#b4502a`, ochre `#d9a441`, acacia `#4f5a32`.
- **No → arrows** on buttons or lists (the client removed them).
- **No decorative line** before kicker labels (removed).
- **No faint lines on dark backgrounds** (footer and trust bar lines removed). A few remain in the migration months grid and the filter bar; remove them only if asked.
- **TourCard (Dec 2026): Bruno African Safari style** at the client's request: photo on top (ratio 7/4), large regular-weight title (not uppercase), icon rows (clock: "N Nights / N Days", pin: route joined with " | ", tag: "From $X per person"), centred khaki "View more" button with white text. No days box, level pill, tags or stars any more. Earlier the client rejected rounded cards with a heart/overlay; do not bring those back.
- Navigation (20 Dec 2026, **beachsafari.com style** at the client's request): logo stacked (mark above name) on the left across two rows;
  top row = small links About, Reviews, FAQ, Contact + language menu; main row = Safaris (mega), Trekking, Day trips, Destinations (mega),
  Great Migration, Gallery, Blog as plain text links (ochre underline on hover/current, chevrons on dropdowns), a search icon
  (opens a search bar under the header, goes to `/search?q=`, searches tours, destinations and posts) and a square uppercase khaki
  "PLAN MY SAFARI" button. Below 1200px (FR/IT below 1360px) one row: logo, language, search, burger; the mobile menu keeps every item.
  **"Our Guides" was removed from the menu at the client's request** (the /guides pages still exist and are linked from the footer and blog authors). Do not put it back unless asked.
- Safari listing: comfort level tiles (Camping / Mid-range / Luxury) plus a sticky filter bar (level, days, park, style, sort) synced to the URL (`?level=`, `?days=1-3`, `?style=`, `?park=`).

## Ideas taken from the reference sites
- serengetismile.com: trip types (Wildlife/Beach/Kilimanjaro/Culture), "Why choose us", reviews from SafariBookings/TripAdvisor/Google, "Ready to start" with Call/Email/WhatsApp.
- suricatasafaris.com: comfort levels, day trips from Arusha, newsletter, office hours, migration packages by level.
- safaribookings.com: filters, safari cards with rating and price range, links by park and type.
- exploretravelafrica.com/contact-us: reference for the contact page.
- brunoafricansafari.com (Bruno African Safari, Arusha, Wix): the client's choice for **colours** and **tour cards** (Dec 2026). Style reference only, never copy its text or photos.
- Journal (stage 8): Suricata (topic categories, "Tanzania travel guide" hub of topic links), SafariBookings (author byline + bio,
  "Most read", headings as questions, "N Ngorongoro safaris" link to the listing), Serengeti Smile (date + title + excerpt, topics: packing, Big Five, family, costs).

## Stage history
1. Structure and all pages (sample content).
2. GitHub plus Vercel.
3. Client's fixes: arrows, fonts, kicker lines, footer lines.
4. Safari listing in the style of Suricata/SafariBookings, plus the mega menu.
5. **Stage 2:** experience tiles, day trips, Kilimanjaro + 3 day-trip tours, "Why travel with us", platform ratings, USD/EUR/GBP currency switcher (`<Price usd={n} />` + `[data-currency]` select, choice saved in localStorage), new footer (contact blocks, hours, link lists, newsletter, currency).

6. **Guides section (latest, pushed 205c793):** `/guides/` (stats, filter by speciality + language, sharp guide cards linking to `/guides/[slug]/`, "How a guide is made" path, vehicle features (from Serengeti Smile "Our Vehicles"), office team (from Serengeti Smile "Our Team"), reviews naming the guide, request-a-guide CTA). Each guide page: bio, licences, parks, best sighting, tours they lead, their reviews, other guides, `Travel with X` goes to `/contact/?guide=slug` (contact form has a "Preferred guide" select). Data: `guides`, `officeTeam`, `vehicle`, `guidePath`, `specialities` in content.ts; reviews have a `guide` slug. `.head-row` now lives in global.css.

7. **Laravel (branch `laravel`):** the whole Astro site rebuilt in Laravel with the same look (screenshots of all 15 pages compared pixel by pixel with the Astro build, desktop + 390px), plus working server-side forms. Astro files removed on that branch; main is untouched.

8. **Journal (branch `laravel` only, not on the Astro main):** `/journal` has a large featured card (latest post), topic chips + search (`?cat=` `?q=`, public/js/journal.js),
   sharp post cards (category label, date, read time, author guide), "Tanzania travel guide" topic links and "Most read". Each post `/journal/{slug}`:
   category, date, read time, byline with the guide, table of contents (sticky), share (WhatsApp/Facebook/email/copy), body sections, guide's tip box,
   "N … safaris" link to the filtered listing, author box (Travel with X), related safaris (TourCard), more posts, BlogPosting JSON-LD.
   12 sample posts written in English; home shows the 3 newest. Read time is computed in `Content::posts()`.

9. **Bruno African Safari look (17 Dec 2026):** palette (see Design decisions) and the Bruno-style TourCard, done on both `laravel` (3adfce9, e244595, 5b5e87c) and `main` (live). Open question to the client: keep the "From $X per person" row on the cards (Bruno has none)? "View more" is white on khaki like Bruno (weak contrast); dark text if the client agrees.

10. **Everything into Laravel + Beach Safari hero (20 Dec 2026):** all later Astro work ported to Laravel (EN/FR/IT, blog (old /journal links redirect),
   gallery, day trips, trekking, contact-us with a server form, richer destinations, Plus Jakarta Sans); screenshots match the Astro build.
   Home hero rebuilt in the style of **beachsafari.com** at the client's request: background photos that cross-fade every 6 s, text on the left
   (short line, big heading, lede), dark card on the right "Let's plan your safari together" (adults, children, Couple/Solo/Family/Friends)
   that opens `/contact?adults=&children=&group=` with the form pre-filled. Old quick search and "herds are in" badge removed from the hero.
   Then `main` was made Laravel and the Astro version deleted (client's request).

11. **Navigation + About us (20 Dec 2026):** header rebuilt in beachsafari.com style (see Design decisions), `/search` page.
   Home "Who we are" block replaced by an **About us section in the fondnessvacations.com layout**: tall photo on the left, bone-2 box
   overlapping it (heading, terracotta subtitle, drop-cap paragraph, square khaki "Who we are" button), and on the right **photos that
   scroll slowly upwards without stopping** (`.reel`, CSS animation 48s, list doubled for a seamless loop; the client did NOT want a video there)
   plus a checklist with round terracotta ticks. Stats row removed (client).
   "Ways to travel" heading changed to the Fondness style: centred subtitle "Made around you", title "TANZANIA EXPERIENCES", description (`.sechead`);
   cards unchanged; "Mix them together" line moved below the cards (`.exp__mix`). Same style for the next section (Popular safaris,
   "All safaris" link below the cards). Then (client: "sehemu zote") every home section got the same centred `.sechead`
   (subtitle, title, description) with its "All ..." link or button centred below (`.exp__mix`).
   Great Migration teaser (months row) removed from home at the client's request (/great-migration page still exists).
   Then (client: "badili muonekano ... userflow"): Destinations became photo cards (best season, N safaris + from price; client rejected the mosaic, so now 5 equal 3/4 cards in one row),
   and the order follows the visitor: hero, about, experiences, popular safaris, destinations, day trips, why us, guides, reviews,
   how it works (ends with "Plan my safari" button + WhatsApp link), blog.
   Reviews (client: "scroll ... motion nzuri"): platform scores as round badges, then all reviews as cards that scroll slowly
   sideways in 2 rows going opposite ways (`.rvx`, 70s/80s, pause on hover, faded edges; 1 row on mobile; no motion if reduced-motion). No avatar/initials on review cards (client: no guest photos).
   Blog on home: own equal cards `.bcard` (white, photo 4/3 with category tag, date · read time, title, 3-line excerpt, author + "Read more";
   hover lifts card, zooms photo, underlines Read more; no arrows). /blog page still uses x-post-card.
   Guides on home: 4 equal cards `.gcard` (photo 4/5 with "N years guiding" tag, name + role on the photo; below quote, speciality tags, languages).
   Why travel with us: photo on the left with a "100% private safaris" badge, 4 reasons as 2x2 cards (big number, title, text; hover lifts
   and draws a sand line on top), "Who we are" button below. Photos are test images (TODO real photos).

12. **Inner pages to match home (20 Dec 2026, client: "pitia page nyengine zote"):** every section heading on inner pages
   (trekking, day trips, migration, guides, destination, guide, blog post, safari pages) is now the centred `.sechead`
   (`.sechead`, `.exp__mix` moved to app.css); "All ..." links moved below the cards. Reviews page uses the home review cards
   (`.plat` badges + `.rv` cards in a 3-column grid; `.plat`/`.rv` CSS now in app.css). Blog cards `.jc` are white, lift on hover,
   category tag on cream. Destinations page "View more" buttons khaki (were green) and no arrow.

13. **Static preview artifact (21 Dec 2026):** a static HTML copy of the site (EN root, `fr/`, `it/`; 251 pages) lives as the private
   claude.ai artifact **"Serengeti Guides Safari – preview"** (slug `2fde3994-5476-4f29-adc9-6b999666ecd9`,
   https://claude.ai/artifact/6uqSqYuFBzj2sZcgfTetB2). It is edited directly (not built from Laravel); republish with
   `publish_files` (patch mode) from files inside the current session scratchpad, after `get_artifact` for the live version.
   Never say "published" to the client, say "updated the artifact". These changes are **only in the artifact, not yet in Laravel**:
   - Main nav has a **Home** item first (Accueil/Home, current on home pages).
   - Language switcher: the EN dropdown was removed; **three flags (UK, France, Italy) are always visible** in the header
     (rectangular, small shadow, underline under the current language; `.lang--flags` in app.css; smaller on phones,
     brand mark hidden below 360px). Client wants only these 3 countries.
   - Safari detail pages: the hero's empty space is filled (`.th__more`: highlights list, price, rating, "Day by day" link to `#days`);
     "All safaris" back link moved to the bottom of the hero text with a **hand-drawn brush arrow SVG** (client's image, no "←");
     mobile hero: photo first, boxed price/rating row.
   - Blog: "Kilimanjaro" category renamed **Mountains** (data-cat key stays "Kilimanjaro") and each category now has ~6-7 posts:
     Mountains (Meru, Ol Doinyo Lengai, Hanang, Usambara, Uluguru), Culture & Swahili (Maasai village, food, Hadzabe/Datoga,
     etiquette & tipping, Stone Town), Day trips (Materuni, Chemka, Arusha NP, Ngorongoro, Tarangire), Great Migration
     (month by month, Grumeti, predators, green season, photography), Wildlife & parks (Serengeti, Manyara, Ruaha, Nyerere,
     chimps Mahale/Gombe). All in EN/FR/IT. Photos are test images: the client has no real photos yet ("bado").
     Facts (tipping amounts, travel times, Momella canoeing) need checking with the client.
   - To port to Laravel later: add these posts to `resources/data/blog.php` + `lang/*.json`, the flags header, the Home nav item
     and the safari hero changes.

14. **Great Migration page richer (21 Dec 2026, client: "weka vitu vya uhakika vya migration"):** after the map: dark numbers strip
   (1.3 million wildebeest, 200,000 zebra, 8,000 calves a day in Feb, 2 rivers), "Where to find the herds" (5 white cards by months,
   each linking to its safari), "Follow the herds" now 6 safaris (new: western-corridor-grumeti, kogatende-fly-in,
   green-season-moru-kopjes, southbound-herds-lobo), "Travelling with the herds" (8 animals), dark "Good to know" tips + button.
   Data in `content.php` → `migrationGuide`; CSS `.mg-*` in pages/migration.css; FR/IT added. Accordion "+" markers are now a small
   golf-club SVG (`public/images/icons/golf-club.svg`, rotates when open) on FAQ, day trips, trekking, safari days, mobile menu.
   Facts are approximate, commonly cited figures; prices are samples. Also copied into the preview artifact (version 1797869702-3678):
   migration pages, safaris listing and the 12 new safari pages (EN/FR/IT) were rebuilt from Laravel's <main> inside the artifact's own
   header/footer (scratchpad build.py approach), plus the golf-club CSS.

15. **All Tanzania destinations (21 Dec 2026, client: "destinations weka kila kitu"):** 17 destinations now (12 new: Arusha NP,
   Kilimanjaro NP, Lake Natron, Lake Eyasi, Ruaha, Nyerere, Mikumi, Katavi, Mahale, Gombe, Pemba, Mafia), each with a full page in EN/FR/IT.
   Data fields `region` (north / south / west / coast), `featured` (the original 5: home cards + footer) and optional `key`
   (park filter word; `park_key($d)` uses it, so "Lake" no longer matches every lake). Mega menu: Northern circuit, South & west,
   Beach & islands, Plan around nature. /destinations is grouped in 3 sections with headings; cards without safaris say
   "Custom trip" / "Tailor-made trip on request". Safari park filter lists only destinations that have safaris.
   Mega menu photo no longer widens when columns are tall. Hero heading changed (client): "Wild Tanzania, guided by people who grew up here".
   Copied into the preview artifact (version 1797872463-4b8e): new Destinations mega + mobile menu on every page, 36 new
   destination pages, /destinations and /safaris mains (scratchpad build2.py). Also fixed broken safari links in 5 blog posts.

16. **Day trips mega menu (21 Dec 2026, client: "Day trips weka kila kitu"):** Day trips now opens a mega menu like Destinations:
   Wildlife in a day (kicker "1 day · Day trip": Arusha NP, Ngorongoro, Tarangire, Manyara), Culture & nature (Materuni + 4 new:
   chemka-hot-springs-day-trip, mto-wa-mbu-cultural-tour, lake-duluti-canoe-walk, arusha-city-coffee-tour; parks [] for 3 of them),
   Plan your day (/day-trips#how, #faq, blog, contact). Links show "From $X pp" via `'price'` key (x-price, currency switch works).
   Mega ids are index based: Safaris mega-1, Day trips mega-3, Destinations mega-4. Prices of new trips are samples.

## Working on the client's own computer (19 Dec 2026)
- The client wants to edit the project locally in **VS Code**, inside **XAMPP `htdocs`** (usually `C:\xampp\htdocs`, Windows).
- No computer was attached to the cloud session (list_computer_folders was empty), so I could not copy files there. I gave the client the steps:
  `git clone https://github.com/jameshaule2007-spec/serengeti-guides-safari.git` inside htdocs, then
  Laravel: `git checkout laravel`, `composer install`, `cp .env.example .env`, `php artisan key:generate`, `php artisan serve` (http://localhost:8000);
- main is now Laravel, so the old `npm run dev` steps no longer apply.
- To let Claude work on their computer directly: Claude desktop app, Settings, Claude Code, Remote Control, add the htdocs folder.
- **Because the client may now push from their own computer, always `git fetch` and `git pull` before editing in a new session**, and never force-push.

### Update (21–22 Dec 2026): Laravel Herd instead of XAMPP
- The client installed **Laravel Herd** (Windows) and the site **is running** on their PC at `C:\Users\<name>\Herd\serengeti-guides-safari`, opened at http://serengeti-guides-safari.test.
- Setup done: ZIP of `main` from GitHub, extracted into the Herd folder, then `composer install`, `copy .env.example .env`, `php artisan key:generate`.
- XAMPP and the old computer are no longer used; the client was told to delete the old folder.
- **Git for Windows** was installed. Given steps (run in cmd in the project folder): `git init`, `git remote add origin …`, `git fetch origin main`, `git checkout -f -B main origin/main`. Not yet confirmed that this worked; ask for a screenshot.
- From then on the client updates with `git pull` (branch main). **After each change, push to both `laravel` and `main`, and tell the client to run `git pull`.**
- Still no computer attached to the cloud session (list_computer_folders is empty).

## Next steps suggested to the client
- Stage 3: working forms (Formspree), domain on Vercel, SEO (Search Console, Google Business, share images), image compression.
- Then: CMS, online payments (deposit via card/Pesapal), German/French versions.
- The client still has to send real content (see TODO below) before launch.

## Still TODO (waiting on the client)
- Real photos, videos and logo. Every `<x-photo>` without `src` is a placeholder: put files in `public/images/` and pass `src`.
- WhatsApp number, phone, email and TALA licence (`resources/data/site.php`).
- Real tours and prices, guides (name, photo, start year, languages, specialities, best sighting per guide; office team too), reviews, and real ratings/links for the platforms. **All current content is sample data.**
- SMTP settings in `.env` so form emails reach the inbox; later connect the newsletter to Mailchimp/Brevo (TODO in ContactController).
- Buying the domain and PHP hosting for the Laravel version; then merge `laravel` into main.
- Later stages: CMS, online payments (Stripe/PayPal/Pesapal deposits), more languages, Google Analytics/Search Console.

## Privacy
- Do not put the client's email or personal details in code, commits or external requests.
