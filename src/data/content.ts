// SAMPLE DATA — waongozaji, maeneo, maoni ya wageni, migration na makala.

export const guides = [
  {
    name: 'Guide Name One', // TODO
    role: 'Founder & Head Guide',
    years: 18,
    languages: ['English', 'Swahili', 'German'],
    favourite: 'Cheetah',
    quote: 'I was born at the edge of the park. I still get goosebumps at a river crossing.',
    image: 'Portrait of head guide beside the vehicle',
  },
  {
    name: 'Guide Name Two',
    role: 'Senior Guide · Birding specialist',
    years: 12,
    languages: ['English', 'Swahili'],
    favourite: 'Lilac-breasted roller',
    quote: 'Everyone comes for lions. I love showing them the 500 birds they did not know about.',
    image: 'Guide with binoculars on the crater rim',
  },
  {
    name: 'Guide Name Three',
    role: 'Senior Guide · Photography',
    years: 10,
    languages: ['English', 'Swahili', 'French'],
    favourite: 'Leopard',
    quote: 'Good photographs are about where you park the car, and when.',
    image: 'Guide laughing with guests at a picnic stop',
  },
];

export const destinations = [
  { slug: 'serengeti', name: 'Serengeti', size: '14,750 km²', best: 'All year', blurb: 'Endless plains, the Great Migration and the highest density of big cats in Africa.', image: 'Serengeti plains with a lone acacia' },
  { slug: 'ngorongoro', name: 'Ngorongoro Crater', size: '260 km²', best: 'All year', blurb: 'A collapsed volcano holding 25,000 animals — one of the best places on earth to see black rhino.', image: 'View down into the Ngorongoro Crater' },
  { slug: 'tarangire', name: 'Tarangire', size: '2,850 km²', best: 'June – October', blurb: 'Ancient baobabs and some of the biggest elephant herds in Tanzania.', image: 'Elephants under baobab trees' },
  { slug: 'lake-manyara', name: 'Lake Manyara', size: '330 km²', best: 'All year', blurb: 'Groundwater forest, flamingos and the famous tree-climbing lions.', image: 'Flamingos on Lake Manyara' },
  { slug: 'zanzibar', name: 'Zanzibar', size: 'Island', best: 'June – October, Dec – Feb', blurb: 'White sand, Stone Town and the perfect place to rest after the dust.', image: 'Dhow sailing off a Zanzibar beach' },
];

export const reviews = [
  { name: 'Sarah & Tom', from: 'United Kingdom', trip: 'The River Crossings', text: 'Our guide waited four hours by the river with us. When the crossing happened we were the only car there. Unforgettable.', source: 'TripAdvisor' },
  { name: 'Markus', from: 'Germany', trip: 'Photography Safari', text: 'He knew exactly where the light would be. I came home with the best images of my life.', source: 'Google' },
  { name: 'The Alvarez family', from: 'USA', trip: 'A Family Safari', text: 'Our kids still talk about him every day. Patient, funny and incredibly knowledgeable.', source: 'TripAdvisor' },
];

// Migration mwezi kwa mwezi — inatumika kwenye ramani ya /great-migration/
export const migration = [
  { m: 'Jan', area: 'Ndutu & Southern plains', note: 'Herds settle on the short-grass plains.', x: 55, y: 78 },
  { m: 'Feb', area: 'Ndutu', note: 'Calving season — around 8,000 births a day.', x: 52, y: 82 },
  { m: 'Mar', area: 'Southern plains', note: 'Calves strong enough to move; predators everywhere.', x: 56, y: 76 },
  { m: 'Apr', area: 'Central Serengeti', note: 'Long rains; herds start moving north-west.', x: 50, y: 62 },
  { m: 'May', area: 'Western Corridor', note: 'Rutting season, long columns of wildebeest.', x: 30, y: 55 },
  { m: 'Jun', area: 'Grumeti River', note: 'First river crossings — Grumeti crocodiles.', x: 24, y: 48 },
  { m: 'Jul', area: 'Northern Serengeti', note: 'Herds reach the Mara River.', x: 52, y: 22 },
  { m: 'Aug', area: 'Mara River', note: 'Peak river crossings.', x: 55, y: 15 },
  { m: 'Sep', area: 'Mara River', note: 'Crossings back and forth.', x: 58, y: 14 },
  { m: 'Oct', area: 'Northern Serengeti', note: 'Herds begin to drift south.', x: 62, y: 25 },
  { m: 'Nov', area: 'Eastern Serengeti', note: 'Short rains bring them south.', x: 70, y: 45 },
  { m: 'Dec', area: 'Southern plains', note: 'Back to the south — the circle closes.', x: 62, y: 70 },
];

export const posts = [
  { slug: 'best-time-to-visit-serengeti', title: 'The best time to visit the Serengeti (a guide’s honest answer)', date: '2026-11-20', excerpt: 'Short version: there is no bad month. Long version: it depends what you want to see.' },
  { slug: 'what-to-pack-for-safari', title: 'What to pack for a Tanzania safari', date: '2026-10-02', excerpt: 'Soft bags, neutral colours, and the one thing everyone forgets.' },
  { slug: 'mara-river-crossing-explained', title: 'How a Mara River crossing really happens', date: '2026-08-14', excerpt: 'Hours of waiting, three minutes of chaos. What we watch for.' },
];

export const faqs = [
  { q: 'Is the safari private?', a: 'Yes. Every safari is private — your own vehicle and your own guide. No shared group tours unless you ask for one.' },
  { q: 'When is the best time to see the Great Migration?', a: 'Calving in Ndutu: January–March. River crossings in the north: July–October. See our month-by-month map.' },
  { q: 'Do I need a visa?', a: 'Most visitors need a Tanzania visa, available online (e-visa) before travel. We will send you the link after booking.' },
  { q: 'How do I pay?', a: 'A 30% deposit secures your booking; the balance is due 60 days before arrival. Bank transfer or card.' },
  { q: 'Is it safe?', a: 'Northern Tanzania is one of the safest safari regions in Africa. Our vehicles carry first aid kits and are covered by Flying Doctors evacuation insurance.' },
  { q: 'Can you plan a custom itinerary?', a: 'That is most of what we do. Tell us your dates and what you dream of seeing.' },
];
