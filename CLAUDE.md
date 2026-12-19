# CLAUDE.md: Project memory for Serengeti Guides Safari

This file is the memory of the whole project. Read it first in every new session.

## Client and language
- The client is the owner of the tour company **SERENGETI GUIDES SAFARI** (domain: serengetiguidessafari.com, not yet bought or connected).
- **The client writes in Swahili. Always reply in Swahili**, short and clear, with no technical jargon unless needed.
- The site's content (what visitors read) is in **English**. Code comments are in Swahili.
- Goal: a site that looks **strong, modern, and not AI-made**. No purple gradients, stock icons, or AI phrases like "Unlock your adventure".
- The client often sends a screenshot plus a short instruction ("toa hivi", "badilisha hii"). Change exactly what they pointed at, then report back in Swahili.

## Repo, hosting, workflow
- GitHub: https://github.com/jameshaule2007-spec/serengeti-guides-safari (branch `main`, pushes go straight to main).
- Hosting: Vercel, connected by the client to the repo. Every push to main updates the site by itself.
- Push with: `git -c push.negotiate=true push origin main`. A "push negotiation failed" warning is harmless.
- Cloud environment: "serengeti-guides-safari" (personal). Allowed hosts: serengetismile.com, suricatasafaris.com, www.safaribookings.com, safari.bestdev.store (button reference), www.brunoafricansafari.com + brunoafricansafari.com (colour and card reference, Wix site), unsplash.com, images.unsplash.com, api.unsplash.com, commons.wikimedia.org, upload.wikimedia.org.
- **Getting photos:** Unsplash's site refuses this cloud server (403); the Unsplash API needs a key in the header `Authorization: Client-ID <key>`, which the credential form cannot save, and the client could not find "Network secrets" in their app. Wikimedia Commons answers 429 (blocks this server). **What works: the client sends photos in the chat**; they are saved under `/tmp/claude-0/-home-user/<session>/images/N.jpg`; resize with PIL (max 1600px, JPEG q78) into `public/images/...`.
- After every push, check that Vercel really deployed it: `gh api repos/jameshaule2007-spec/serengeti-guides-safari/commits/<sha>/status` must say "Deployment has completed". Once a push was skipped by Vercel and the client still saw old lines; an empty commit fixed it. Only tell the client it is live after this check.
- Verify every change: `npm run build`, then `npx astro preview --port 4321` plus a Playwright script (screenshots, page errors, mobile 390px overflow), then `pkill -f "astro preview"`.
- If a Bash heredoc contains `${...}` and gets blocked, write a Python script in the scratchpad and run it.
- Do not run `npx astro check`: it tries to install a package and hangs.

## Laravel version (branch `laravel`)
- The whole site was rebuilt in **Laravel 13** on branch `laravel` (same look, plus server-side contact form and newsletter).
  Read `CLAUDE.md` on that branch for its structure. Do **not** merge it into main until the client has PHP hosting:
  Vercel cannot run Laravel, so merging would break the live site. Changes made on main (Astro) must also be made on `laravel`.

## Languages (main / Astro): English, French, Italian
- English has no prefix (`/safaris/`), French is `/fr/...`, Italian is `/it/...`. All pages live in `src/pages/[...lang]/` with `getStaticPaths`
  (`langPaths()` or `langs.flatMap(...)` for `[slug]` pages). 404 stays at `src/pages/404.astro`.
- `src/i18n/index.ts`: `getLang(Astro.params.lang)`, `useT(lang)` → `tr('English text')`, `fill(tr('{n} days'), { n })`, `fmtDate`, `pathFor`.
  Translations are `src/i18n/fr.json` and `it.json`: key = the English text, value = translation. A missing key shows English (nothing breaks).
- `src/middleware.ts` adds `/fr` or `/it` to every internal link at build time. Links with `hreflang` (the language switcher) are left alone.
- Language switcher (client asked for this look): a button with a round flag + code + chevron opens a white rounded menu with flags and names
  (English (UK), Français, Italiano), current one outlined. `src/components/Flag.astro`. On phones under 480px only the flag + chevron show. FR/IT header is a bit wider and switches to the burger below 1400px.
- New text in a template: wrap it in `tr("...")` and add the French and Italian translation to the JSON files.
  To list every translatable string: `I18N_COLLECT=/path/keys.json npm run build`.
- `notranslate` (meta + `translate="no"` on <html>) stops the Google Translate popup in Chrome: the client did not want it.
- Translations were written by Claude; a native speaker should review them before launch. The Laravel branch does not have languages yet.

## Tech stack
- **Astro 7.x** (static) + `@astrojs/sitemap`, plain CSS (design tokens in `src/styles/global.css`), TypeScript data files.
- No Tailwind, no CMS yet. A CMS (Decap/Sanity) is planned as a later stage.
- **No database (deliberate).** All content lives in TS data files and is built into static HTML (fast, secure, free on Vercel, good for SEO). The client asked about this and was told:
  1. next step for editing content themselves = a CMS (Decap or Sanity, recommended);
  2. forms = Formspree (email, no database);
  3. a real database (Supabase/PostgreSQL) only when we add bookings with dates, online payments or customer accounts.

## Structure
```
src/data/site.ts      site info (phone/WhatsApp/email/licence are TODO), nav, whatsappLink(),
                      platforms (SafariBookings/TripAdvisor/Google ratings, TODO real),
                      hours (office hours), currencies (USD/EUR/GBP rates)
src/data/tours.ts     Tour type, 14 sample tours, styles, levels, usd(), priceRange()
src/data/content.ts   guides (6 sample) + officeTeam/vehicle/guidePath, destinations (5), reviews, migration (12 months), posts, faqs
src/components/       Header (mega menu), Footer, TourCard, Photo (placeholder), Price,
                      CurrencySelect, WhatsAppFab, PageHead
src/layouts/Base.astro  SEO meta, JSON-LD, Plus Jakarta Sans font, reveal + currency scripts
src/pages/            index, safaris/index + [slug], great-migration, destinations/index + [slug],
                      guides, about, reviews, blog/index + [slug], contact (3-step form), faq,
                      terms, privacy, 404
```

## Design decisions the client has approved (do not change without being asked)
- **Font: Plus Jakarta Sans only** (client's request, taken from a screenshot of freecapay.com; loaded from Google Fonts in Base.astro). Headings are UPPERCASE, weight 400, and `em` inside h1/h2 is **bold laterite** (not italic). History: Fraunces, then Instrument Serif, then Yeseva One + Nunito, then Montserrat, then Plus Jakarta Sans (current).
- Colours (Dec 2026, taken from brunoafricansafari.com at the client's request, live on main and laravel): bone `#fbf8f6` (cream), bone-2 `#f6ebe4`, ink `#282626`, ink-2 `#424242` (dark sections), laterite `#ae633f` (terracotta heading accents), ochre `#a59e82` (khaki: button pills, text dark), acacia `#695e49` (footer), sand `#e8d6c1` (accents on footer/dark/hero). Old palette: bone `#f3ede2`, ink `#1f1b16`, laterite `#b4502a` (old button pill), ochre `#d9a441`, acacia `#4f5a32`.
- **No → arrows** on lists (the client removed them). Exception: buttons (see below) and the destination cards.
- **Buttons (`.btn`, global.css)** copy the idea of safari.bestdev.store, at the client's request, but **with NO animation** (no transition/transform; hover only changes colour): an outer pale "track" pill, an inner coloured pill `<span class="bl">` (khaki `--ochre` with dark text, hover `--ochre-dark`, since the Bruno palette; white for `.btn--light`; outlined for `.btn--ghost`), and, with class `has-ar`, a white circle with an arrow `<span class="ar">` on the right. Normal case, not uppercase. Also used for "Meet X" (guide cards), the home search "Show N safaris" and the footer "Sign up" (`.btn--news`, sand pill). The TourCard no longer uses `.btn`: it has its own flat khaki "View more" (see TourCard). Every `.btn` must wrap its text in `.bl`; ghost buttons, the header CTA and "Back" have no arrow.
- **No decorative line** before kicker labels (removed).
- **No faint lines on dark backgrounds** (footer and trust bar lines removed). A few remain in the migration months grid and the filter bar; remove them only if asked.
- **TourCard (Dec 2026): Bruno African Safari style** at the client's request: photo on top (ratio 7/4), large regular-weight title (not uppercase), icon rows (clock: "N Nights / N Days", pin: route joined with " | ", tag: "From $X per person"), centred khaki "View more" button with white text. No days box, level pill, tags or stars any more. Earlier the client rejected rounded cards with a heart/overlay; do not bring those back.
- Navigation: **mega menu** (Safaris and Destinations panels, pill items, burger below 1260px).
  **Menu words are not in capitals** ("Home", "Great Migration"; client's request), desktop and mobile menu.
- **Page headings are centred on every page** (client's request): `PageHead` centres by default (`center={false}` to undo),
  the blog article header and the home hero are centred too. Headings beside a photo or form (safari detail, guide detail, contact) stay as they were.
  **Mega menu stays** (the client asked for it back): "Safaris" and "Destinations" open their panels on hover
  and go to their pages on click (on touch: first tap panel, second tap page).
  The same panel content is ALSO shown at the top of each page: `.spanel` on /safaris/ and `.dpanel` on /destinations/.
  /destinations/ cards copy the client's example exactly (client asked twice): photo fills the card, dark gradient, top-left pill tag, centred pale-yellow kicker, title in normal case (NOT uppercase), pin/clock meta line, "From $X per adult", small sub line, GREEN rounded button "View more" WITH arrow. These cards are the agreed exception to the uppercase-heading and no-arrow rules. Needs real photos.
- **Trekking** page at **/trekking/**: route comparison table, all tours with style 'Kilimanjaro' or 'Trekking' (Lemosho 8d, Machame 7d, Marangu 6d, Mount Meru 4d), crew steps, FAQ, CTA. "Kilimanjaro & trekking" links point here.
- **Gallery** at **/gallery/**: photos in `src/data/gallery.ts` (placeholders until the client sends real photos: put files in /public/images/gallery/ and fill `src`), category chips (`?cat=`), lightbox with arrows/keys.
- **Contact us** at **/contact-us/**: phone/WhatsApp/email/office cards, short message form (same TODO Formspree endpoint), hours, social links, Google map. /contact/ stays the multi-step "Plan my safari" form.
- **Day trips** page at **/day-trips/** (client request): all tours with style 'Day trip' (5: Arusha NP, Ngorongoro, Tarangire, Lake Manyara, Materuni), facts strip, how-it-works steps, day-trip FAQ, CTA. All "Day trips" links point here. Header is 1440px wide for all languages; EN burger below 1300px.
- **Blog** at **/blog/** (the client asked to remove "Journal" completely; old /journal/ URLs redirect to /blog/ in `vercel.json`).
  Ported from the laravel branch (where it is still called Journal):
  `src/data/blog.ts` (categories, guideTopics, 12 sample posts, read time computed), `PostCard.astro` (card CSS `.jgrid .jc` in global.css).
  /blog/: featured latest post, topic chips + search (`?cat=` `?q=`, data-cat stays English, search uses translated text),
  travel guide links, most read. Each post: meta, byline (guide), sticky contents, share, body, guide's tip, "N … safaris" link,
  author box, related safaris, more posts, BlogPosting JSON-LD. Home shows the 3 newest. All text translated in fr/it.json.
  French text uses non-breaking spaces before : ? ! ; and inside « ».
- Destination pages (/destinations/<slug>/): facts, why go, wildlife, seasons, where to stay, getting there, guide tip,
  related safaris, other places. The text lives in `src/data/content.ts` (destinations) and is translated in `src/i18n/*.json`.
- `[hidden]` is always `display:none` (global.css), so the safari filter really hides cards.
  Desktop menu: Home, Safaris, Trekking, Day trips, Destinations, Gallery, Blog, About, Contact (Home was put back at the client's request; Great Migration is off the top row, inside the Safaris/Destinations panels and in the mobile menu). Header max-width 1500px; burger below 1370px (EN) / 1480px (FR/IT). **"Our Guides" was removed from the menu at the client's request**
  (the /guides/ pages still exist, linked from the footer). Do not put it back unless asked. Same change is on branch `laravel`.
- Safari listing: comfort level tiles (Camping / Mid-range / Luxury) plus a sticky filter bar (level, days, park, style, sort) synced to the URL (`?level=`, `?days=1-3`, `?style=`, `?park=`).

## Ideas taken from the reference sites
- serengetismile.com: trip types (Wildlife/Beach/Kilimanjaro/Culture), "Why choose us", reviews from SafariBookings/TripAdvisor/Google, "Ready to start" with Call/Email/WhatsApp.
- suricatasafaris.com: comfort levels, day trips from Arusha, newsletter, office hours, migration packages by level.
- safaribookings.com: filters, safari cards with rating and price range, links by park and type.
- exploretravelafrica.com/contact-us: reference for the contact page.
- brunoafricansafari.com (Bruno African Safari, Arusha, Wix): the client's choice for **colours** (cream, khaki buttons, terracotta headings, olive-brown footer, charcoal bands) and **tour cards**. Use it as a style reference only, never copy its text or photos.

## Stage history
1. Structure and all pages (sample content).
2. GitHub plus Vercel.
3. Client's fixes: arrows, fonts, kicker lines, footer lines.
4. Safari listing in the style of Suricata/SafariBookings, plus the mega menu.
5. **Stage 2:** experience tiles, day trips, Kilimanjaro + 3 day-trip tours, "Why travel with us", platform ratings, USD/EUR/GBP currency switcher (`<Price usd={n} />` + `[data-currency]` select, choice saved in localStorage), new footer (contact blocks, hours, link lists, newsletter, currency).

6. **Guides section (pushed 205c793):** `/guides/` (stats, filter by speciality + language, sharp guide cards linking to `/guides/[slug]/`, "How a guide is made" path, vehicle features (from Serengeti Smile "Our Vehicles"), office team (from Serengeti Smile "Our Team"), reviews naming the guide, request-a-guide CTA). Each guide page: bio, licences, parks, best sighting, tours they lead, their reviews, other guides, `Travel with X` goes to `/contact/?guide=slug` (contact form has a "Preferred guide" select). Data: `guides`, `officeTeam`, `vehicle`, `guidePath`, `specialities` in content.ts; reviews have a `guide` slug. `.head-row` now lives in global.css.

7. **Languages, pages and redesigns (Dec 2026):** EN/FR/IT with flag dropdown; full destination pages; panels on /safaris/ and /destinations/; Blog at /blog/ (Journal removed); centred page headings; Plus Jakarta Sans; Day trips (/day-trips/); Trekking (/trekking/); Gallery (/gallery/); Contact us (/contact-us/); destination cards in the client's example style. Last pushed main commit: 54619af.

8. **Menu, buttons, test photos (17 Dec 2026):** Home back on the desktop menu (header 1500px; burger below 1370px EN / 1480px FR+IT); all buttons in the safari.bestdev.store style without animation (see Design rules), including View safari, Meet X, home search and newsletter; client-sent test animal photos in every photo spot (see TODO). Last pushed main commit: see `git log`.

9. **Bruno African Safari look (17 Dec 2026):** the client asked Claude to review brunoafricansafari.com, then to use its colours (palette in Design rules; footer olive-brown, dark sections charcoal, accents on dark/hero in sand, buttons khaki) and its tour-card style (TourCard rewritten; new i18n keys "1 Day", "{n} Night / {d} Days", "{n} Nights / {d} Days" in fr/it). Pushed to main (14e3c63 colours, 0130cdb cards; Vercel deployed both) and the same on `laravel` (3adfce9, e244595, 5b5e87c).

## Open questions / next steps (resume here)
- **Tour card price row (asked, not yet answered):** Bruno's cards show no price; we kept a third row "From $X per person (USD)". Ask the client if it stays or goes. The "View more" text is white on khaki like Bruno (weak contrast); switch to dark text if the client agrees.
- **ADMIN (waiting on the client's choice):** the client asked "tunaweza kuanza kuitengeneza admin". Two options were offered, not yet answered: (1) **Decap CMS** at `/admin` on the Astro site (recommended: free, no database, works on Vercel today; edits tours/prices, blog, photos, company info and commits to GitHub, so the site rebuilds in 1–2 min); (2) **Laravel + Filament** (database, enquiries, bookings) but only live once there is PHP hosting and after the Laravel branch catches up. Also ask what it should edit (tours & prices, blog, photos/gallery, company info).
- **Photos:** test photos are in place (8 from the client). More wanted: lion, elephant, wildebeest, Kilimanjaro, Zanzibar, camps. Never take photos from competitor sites.
- Not yet answered: should headings everywhere be normal case like the Freeca Pay example (they are UPPERCASE now, except the destination cards and buttons)? Should Great Migration go back on the desktop top menu? Should the destination cards have round corners? Should buttons keep the arrow (client had removed arrows earlier; it is there now because the reference had it)? Should the green destination-card "View more" also get the new button style?
- **Laravel branch is far behind main.** Everything from stages 7 and 8 (languages, new pages, blog rename, centred headings, font, menu incl. Home, cards, new buttons, test photos) still has to be ported before moving to PHP hosting. Done on `laravel` so far: removal of the lines above the steps (f78526d), the Bruno palette and the Bruno tour card (stage 9).
- Prices of the new tours (Tarangire and Lake Manyara day trips, Lemosho, Marangu, Mount Meru) are samples.

## Working on the client's own computer (19 Dec 2026)
- The client wants to edit the project locally in **VS Code**, inside **XAMPP `htdocs`** (usually `C:\xampp\htdocs`, Windows).
- No computer was attached to the cloud session (list_computer_folders was empty), so I could not copy files there. I gave the client the steps:
  `git clone https://github.com/jameshaule2007-spec/serengeti-guides-safari.git` inside htdocs, then
  Laravel: `git checkout laravel`, `composer install`, `cp .env.example .env`, `php artisan key:generate`, `php artisan serve` (http://localhost:8000);
  Astro (main): `npm install`, `npm run dev` (http://localhost:4321); open with `code .`.
- Warned the client: pushing to `main` from their computer goes live on Vercel automatically.
- To let Claude work on their computer directly: Claude desktop app, Settings, Claude Code, Remote Control, add the htdocs folder.
- **Because the client may now push from their own computer, always `git fetch` and `git pull` before editing in a new session**, and never force-push.

## Next steps suggested to the client
- Stage 3: working forms (Formspree), domain on Vercel, SEO (Search Console, Google Business, share images), image compression.
- Then: CMS, online payments (deposit via card/Pesapal), German/French versions.
- The client still has to send real content (see TODO below) before launch.

## Still TODO (waiting on the client)
- Real photos, videos and logo. **Test photos (Dec 2026):** the client sent 8 animal photos in the chat (leopard, 2 giraffe, 2 zebra, rhino, impala, meerkat) in `public/images/test/`. Every `<Photo>` without `src` now shows one of them, picked by keywords in its English alt (`src/data/testPhotos.ts`; FR/IT alts are mapped back to English). Kitten, raccoon, white tiger and deer photos were left out (not Tanzanian), and a watermarked impala too. When real photos come: pass `src` (it wins) and delete `public/images/test/`. The home hero overlay was darkened so text reads over a photo.
- WhatsApp number, phone, email and TALA licence (`site.ts`).
- Real tours and prices, guides (name, photo, start year, languages, specialities, best sighting per guide; office team too), reviews, and real ratings/links for the platforms. **All current content is sample data.**
- Formspree/Web3Forms endpoint for `contact.astro` (`FORM_ENDPOINT`) and the newsletter (`NEWSLETTER_ENDPOINT` in Footer.astro).
- Buying the domain and connecting it in Vercel (Settings, Domains).
- Later stages: CMS, online payments (Stripe/PayPal/Pesapal deposits), more languages, Google Analytics/Search Console.

## Privacy
- Do not put the client's email or personal details in code, commits or external requests.
