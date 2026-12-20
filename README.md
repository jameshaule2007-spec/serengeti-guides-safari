# Serengeti Guides Safari — serengetiguidessafari.com

Website ya **Laravel** (PHP). Muonekano ni ule ule wa toleo la Astro, sasa ikiwa na
server inayopokea fomu ya "Plan my safari" na newsletter yenyewe.

## Kuendesha (kwenye kompyuta)
Unahitaji PHP 8.3+ na Composer.
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve          # http://localhost:8000
php artisan test           # hakikisha kurasa zote zinafunguka
```

## Muundo
```
resources/data/      <- CONTENT YOTE IKO HAPA (badilisha hapa kwanza)
  site.php             jina, simu, WhatsApp, email, leseni, social links, ratings, saa za ofisi, sarafu
  tours.php            safaris, itinerary, bei, viwango (Camping / Mid-range / Luxury)
  content.php          waongozaji, timu ya ofisi, gari, destinations, reviews, migration, blog, FAQ
resources/views/
  components/          layout, photo, price, tour-card, page-head, currency-select
  partials/            header (mega menu), footer, kitufe cha WhatsApp
  pages/               kila ukurasa = faili moja
  errors/404.blade.php
app/Http/Controllers/  PageController (kurasa), ContactController (fomu + newsletter)
app/Support/           Content (inasoma resources/data), Menu (mega menu)
routes/web.php         URLs zote
public/css/app.css     design system + components
public/css/pages/      CSS ya kila ukurasa
public/js/             app.js (menu, sarafu, reveal), safaris.js, guides.js, contact.js, migration.js
public/images/         <- weka picha halisi hapa
```

## Picha na video
Kila `<x-photo alt="..." />` bila `src` inaonyesha placeholder yenye maelezo ya picha inayohitajika.
Picha ikifika: weka `public/images/jina.jpg`, kisha `<x-photo src="/images/jina.jpg" alt="..." />`.

## Fomu
Maombi ya safari na newsletter yanatumwa kwa email iliyo kwenye `resources/data/site.php`.
Weka mipangilio ya email kwenye `.env` (`MAIL_MAILER=smtp`, `MAIL_HOST`, `MAIL_USERNAME`, `MAIL_PASSWORD`...).
Mpaka hapo (`MAIL_MAILER=log`) maombi yanaandikwa kwenye `storage/logs/laravel.log`.

## Hosting
Laravel inahitaji server ya PHP (si Vercel ya static). Chaguo: hosting ya cPanel yenye PHP 8.3,
Laravel Forge + VPS, Laravel Cloud, au Railway/Render. Document root iwe folder ya `public/`.
Kwenye server: `composer install --no-dev`, weka `.env` (`APP_ENV=production`, `APP_DEBUG=false`,
`APP_URL=https://serengetiguidessafari.com`), kisha `php artisan config:cache route:cache view:cache`.

## TODO kabla ya launch
- Tafuta `TODO` kwenye code: namba ya WhatsApp, email, leseni ya TALA (`resources/data/site.php`)
- Ratings halisi za SafariBookings/TripAdvisor/Google, saa za ofisi, rates za EUR/GBP (`site.php`)
- Mipangilio ya email (SMTP) kwenye `.env` ili fomu zifike kwenye inbox
- Picha na video halisi, logo
- Tours, bei, waongozaji na reviews halisi
- Maandishi ya destinations, blog, terms na privacy
