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
