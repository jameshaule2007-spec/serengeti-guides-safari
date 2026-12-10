// Taarifa za kampuni — badilisha hapa, zinabadilika kila ukurasa.
export const site = {
  name: 'Serengeti Guides Safari',
  shortName: 'SGS',
  domain: 'serengetiguidessafari.com',
  tagline: 'Safari with the people who grew up here.',
  email: 'info@serengetiguidessafari.com', // TODO: thibitisha
  phone: '+255 700 000 000', // TODO: namba halisi
  whatsapp: '255700000000', // TODO: namba ya WhatsApp bila "+"
  address: 'Arusha, Tanzania', // TODO: anwani kamili ya ofisi
  license: 'TALA Licence No. ______', // TODO
  social: {
    instagram: 'https://instagram.com/',
    facebook: 'https://facebook.com/',
    tripadvisor: 'https://tripadvisor.com/',
  },
};

// Ratings kwenye platforms. TODO: weka alama halisi na links za profile zenu.
export const platforms = [
  { name: 'SafariBookings', score: 4.9, count: 112, url: 'https://www.safaribookings.com/' },
  { name: 'TripAdvisor', score: 5.0, count: 240, url: 'https://tripadvisor.com/' },
  { name: 'Google', score: 4.9, count: 86, url: 'https://google.com/maps' },
];

export const hours = [
  { days: 'Mon – Fri', time: '08:00 – 18:00' },
  { days: 'Sat', time: '09:00 – 14:00' },
  { days: 'Sun', time: 'WhatsApp only' },
];

// Sarafu: bei zote zimeandikwa kwa USD, hizi ni rates za kubadilisha (TODO: sasisha mara kwa mara)
export const currencies = { USD: { rate: 1, locale: 'en-US' }, EUR: { rate: 0.86, locale: 'en-IE' }, GBP: { rate: 0.75, locale: 'en-GB' } } as const;

export const nav = [
  { label: 'Safaris', href: '/safaris/' },
  { label: 'Great Migration', href: '/great-migration/' },
  { label: 'Destinations', href: '/destinations/' },
  { label: 'Our Guides', href: '/guides/' },
  { label: 'Journal', href: '/journal/' },
  { label: 'About', href: '/about/' },
];

export const whatsappLink = (text = 'Hello! I would like to plan a safari.') =>
  `https://wa.me/${site.whatsapp}?text=${encodeURIComponent(text)}`;
