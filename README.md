# Serengeti Guides Safari — serengetiguidessafari.com

Website ya Astro (static, ya haraka, nzuri kwa SEO).

## Kuendesha
```bash
npm install
npm run dev      # http://localhost:4321
npm run build    # output -> dist/
```

## Muundo
```
src/
  data/        <- CONTENT YOTE IKO HAPA (badilisha hapa kwanza)
    site.ts      jina, simu, WhatsApp, email, leseni, social links
    tours.ts     safaris, itinerary, bei
    content.ts   waongozaji, destinations, reviews, migration, blog, FAQ
  components/  Header, Footer, Photo (placeholder), TourCard, WhatsAppFab, PageHead
  layouts/     Base.astro (SEO meta, schema.org, fonts)
  styles/      global.css (rangi, fonts, design system)
  pages/       kila ukurasa = file moja
public/images/ <- weka picha halisi hapa
```

## Picha na video
Kila `<Photo alt="..." />` bila `src` inaonyesha placeholder yenye maelezo ya picha inayohitajika.
Picha ikifika: weka `public/images/jina.jpg`, kisha `<Photo src="/images/jina.jpg" alt="..." />`.
Video ya hero: angalia comment ya TODO ndani ya `src/pages/index.astro`.

## TODO kabla ya launch
- Tafuta `TODO` kwenye code: namba ya WhatsApp, email, leseni ya TALA, endpoint ya fomu (Formspree/Web3Forms), endpoint ya newsletter (Footer.astro)
- `src/data/site.ts`: ratings halisi za SafariBookings/TripAdvisor/Google (`platforms`), saa za ofisi (`hours`), rates za EUR/GBP (`currencies`)
- Picha na video halisi, logo
- Tours, bei, waongozaji na reviews halisi
- Maandishi ya destinations, blog, terms na privacy
