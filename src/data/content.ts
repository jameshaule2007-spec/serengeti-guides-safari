// SAMPLE DATA — waongozaji, maeneo, maoni ya wageni, migration na makala.

// SAMPLE DATA — majina, picha na hadithi ni za mfano. Badilisha kwa waongozaji wenu halisi.
export type Speciality = 'Big cats' | 'Birding' | 'Photography' | 'Families' | 'Migration' | 'Kilimanjaro' | 'Culture';

export type Guide = {
  slug: string;
  name: string;
  role: string;
  since: number; // mwaka alioanza kuongoza
  home: string; // anakotoka
  languages: string[];
  specialities: Speciality[];
  favourite: string;
  quote: string;
  bio: string[];
  sighting: { title: string; text: string }; // tukio bora alilowahi kuona
  certs: string[];
  parks: string[]; // anazozijua zaidi
  tours: string[]; // slugs za tours anazoongoza mara nyingi
  image: string;
  tone: 'sand' | 'dusk' | 'grass' | 'night';
};

export const specialities: Speciality[] = ['Big cats', 'Migration', 'Birding', 'Photography', 'Families', 'Kilimanjaro', 'Culture'];

export const guides: Guide[] = [
  {
    slug: 'joseph',
    name: 'Joseph Mollel', // TODO: jina halisi
    role: 'Founder & Head Guide',
    since: 2007,
    home: 'Karatu, at the foot of Ngorongoro',
    languages: ['English', 'Swahili', 'German'],
    specialities: ['Big cats', 'Migration'],
    favourite: 'Cheetah',
    quote: 'I was born at the edge of the park. I still get goosebumps at a river crossing.',
    bio: [
      'Joseph grew up herding cattle on the slopes above Karatu, close enough to Ngorongoro to hear lions at night. He drove for three of the big Arusha operators before starting Serengeti Guides Safari with two friends from guiding college.',
      'He still guides more than half the year and personally plans every migration safari we run. Ask him about the Mara River and you will get an hour of stories and a hand-drawn map.',
    ],
    sighting: { title: 'Seven crossings in one afternoon', text: 'August 2019, Kogatende. We waited from 9 am. At 2 pm the first wildebeest jumped, and the herds crossed seven times before sunset. My guests cried. So did I.' },
    certs: ['Certificate in Wildlife Management, Mweka College', 'TANAPA Professional Guide Licence', 'Wilderness First Responder', 'Level 3 Driver Guide'],
    parks: ['Serengeti', 'Ngorongoro', 'Tarangire'],
    tours: ['great-migration-river-crossings', 'calving-season-ndutu', 'classic-northern-circuit', 'luxury-serengeti-fly-in'],
    image: 'Portrait of the head guide beside his Land Cruiser',
    tone: 'grass',
  },
  {
    slug: 'neema',
    name: 'Neema Lyimo',
    role: 'Senior Guide · Birding',
    since: 2012,
    home: 'Moshi, Kilimanjaro region',
    languages: ['English', 'Swahili', 'French'],
    specialities: ['Birding', 'Families'],
    favourite: 'Lilac-breasted roller',
    quote: 'Everyone comes for lions. I love showing them the 500 birds they did not know about.',
    bio: [
      'Neema was one of the first women to qualify as a driver-guide in her class. She learned her birds from her grandfather, who could name every call on his coffee farm on Kilimanjaro.',
      'Families ask for her by name. She carries a bag of field guides, colouring books and a pocket microscope, and kids come home as junior rangers.',
    ],
    sighting: { title: 'A shoebill nobody believed', text: 'A shoebill is almost never seen in the north. In 2021 we found one standing in a swamp in Serengeti West. I have the photo, otherwise nobody would believe me.' },
    certs: ['Diploma in Wildlife Tourism, Pasiansi Institute', 'TANAPA Professional Guide Licence', 'Paediatric First Aid', 'Tanzania Bird Atlas contributor'],
    parks: ['Lake Manyara', 'Tarangire', 'Arusha National Park'],
    tours: ['family-safari', 'ngorongoro-tarangire-2-days', 'arusha-national-park-day-trip', 'safari-and-zanzibar'],
    image: 'Guide with binoculars on the crater rim',
    tone: 'sand',
  },
  {
    slug: 'emmanuel',
    name: 'Emmanuel Saitoti',
    role: 'Senior Guide · Photography',
    since: 2014,
    home: 'Longido, Maasai plains',
    languages: ['English', 'Swahili', 'Maa', 'Italian'],
    specialities: ['Photography', 'Big cats'],
    favourite: 'Leopard',
    quote: 'Good photographs are about where you park the car, and when.',
    bio: [
      'Emmanuel is Maasai and grew up reading tracks before he could read books. He shoots on a long lens himself and knows exactly how the light falls in each valley at each hour.',
      'His vehicle has bean bags, a roof that opens fully and a rule: the engine is off when the shutter is clicking.',
    ],
    sighting: { title: 'Leopard with cubs at Moru Kopjes', text: 'Three mornings in a row we returned to the same rock. On the third, the mother brought both cubs out to play in the first light. Twenty minutes, nobody else there.' },
    certs: ['Certificate in Wildlife Management, Mweka College', 'TANAPA Professional Guide Licence', 'Wilderness First Aid', 'Wildlife photography course, Nairobi'],
    parks: ['Serengeti', 'Ngorongoro', 'Lake Ndutu'],
    tours: ['photography-safari', 'great-migration-river-crossings', 'calving-season-ndutu'],
    image: 'Guide laughing with guests at a picnic stop',
    tone: 'dusk',
  },
  {
    slug: 'baraka',
    name: 'Baraka Massawe',
    role: 'Guide · Camping safaris',
    since: 2016,
    home: 'Arusha',
    languages: ['English', 'Swahili', 'Spanish'],
    specialities: ['Migration', 'Families'],
    favourite: 'Elephant',
    quote: 'A tent in the Serengeti beats a five-star room. You hear everything.',
    bio: [
      'Baraka runs most of our camping safaris. He sets up camp faster than anyone and cooks a mean chapati on an open fire.',
      'He taught himself Spanish from guests and podcasts, and is now our go-to guide for travellers from Spain and Latin America.',
    ],
    sighting: { title: 'Elephants through the camp', text: 'At Tarangire public campsite a family of twelve elephants walked between our tents at midnight. Nobody slept. Everybody says it was the best night of the trip.' },
    certs: ['Diploma in Tour Guiding, Arusha Technical College', 'TANAPA Professional Guide Licence', 'Wilderness First Aid'],
    parks: ['Tarangire', 'Serengeti', 'Ngorongoro'],
    tours: ['camping-safari-3-days', 'camping-safari-5-days', 'ngorongoro-crater-day-trip'],
    image: 'Guide setting up a dome tent at sunset',
    tone: 'grass',
  },
  {
    slug: 'godfrey',
    name: 'Godfrey Swai',
    role: 'Lead Mountain Guide',
    since: 2010,
    home: 'Machame village, Kilimanjaro',
    languages: ['English', 'Swahili', 'Chagga', 'German'],
    specialities: ['Kilimanjaro', 'Culture'],
    favourite: 'Kilimanjaro at dawn',
    quote: 'Pole pole. Slowly, slowly. The mountain rewards patience, not speed.',
    bio: [
      'Godfrey has reached Uhuru Peak more than 300 times. He started as a porter at 17, carrying bags up the Machame route that starts in his own village.',
      'He leads our Kilimanjaro crews and the coffee and waterfall day trips around Moshi, where half the farmers are his relatives.',
    ],
    sighting: { title: 'Summit with a 71-year-old', text: 'Our oldest summiter, a grandmother from Bavaria. We went so slowly the stars disappeared, and she reached Uhuru Peak with the sunrise. Pole pole works.' },
    certs: ['KINAPA Mountain Guide Licence', 'Wilderness First Responder', 'Altitude sickness & oxygen training', 'Kilimanjaro Porters Assistance Project partner'],
    parks: ['Kilimanjaro', 'Arusha National Park', 'Mount Meru'],
    tours: ['kilimanjaro-machame-7-days', 'materuni-waterfalls-coffee-tour'],
    image: 'Mountain guide above the clouds on Kilimanjaro',
    tone: 'night',
  },
  {
    slug: 'elisha',
    name: 'Elisha Kimaro',
    role: 'Guide · Culture & day trips',
    since: 2018,
    home: 'Mto wa Mbu',
    languages: ['English', 'Swahili', 'Dutch'],
    specialities: ['Culture', 'Birding'],
    favourite: 'Flamingo',
    quote: 'Tanzania is 120 tribes, not just the Big Five. Let me introduce you.',
    bio: [
      'Elisha grew up in Mto wa Mbu, the market town where more than 100 tribes live side by side. He knows the Hadzabe hunters at Lake Eyasi by name.',
      'He is the youngest of our guides and the one with the most questions for guests. He learned Dutch from a family who has travelled with him three times.',
    ],
    sighting: { title: 'A million flamingos', text: 'Lake Manyara in a wet year turns pink. We counted the flamingos for fun and gave up after an hour.' },
    certs: ['Diploma in Tour Guiding, Pasiansi Institute', 'TANAPA Professional Guide Licence', 'First Aid at Work'],
    parks: ['Lake Manyara', 'Lake Eyasi', 'Ngorongoro'],
    tours: ['ngorongoro-tarangire-2-days', 'materuni-waterfalls-coffee-tour', 'arusha-national-park-day-trip'],
    image: 'Guide with Hadzabe hunters at Lake Eyasi',
    tone: 'sand',
  },
];

// Watu wa ofisini wanaopanga safari (wazo kutoka Serengeti Smile "Our Team")
export const officeTeam = [
  { name: 'Rehema Mushi', role: 'Safari planner', note: 'Writes back to most first emails. Ask her anything.', image: 'Safari planner at the Arusha office', tone: 'sand' },
  { name: 'Daniel Laizer', role: 'Operations', note: 'Tracks every vehicle on the road, 24 hours a day.', image: 'Operations manager with radio and map', tone: 'grass' },
  { name: 'Agnes Temba', role: 'Reservations', note: 'Books lodges, flights and park permits.', image: 'Reservations desk with a wall calendar', tone: 'dusk' },
  { name: 'Peter Mrema', role: 'Workshop & vehicles', note: 'Checks every Land Cruiser before and after each trip.', image: 'Mechanic under a Land Cruiser', tone: 'night' },
] as const;

// Gari lako la safari (wazo kutoka Serengeti Smile "Our Vehicles")
export const vehicle = [
  { t: 'Pop-up roof', d: 'Stand up, 360° view, shade overhead.' },
  { t: 'Window seat guaranteed', d: 'Maximum 6 guests, often just you.' },
  { t: 'Fridge on board', d: 'Cold water, sodas and a sundowner beer.' },
  { t: 'Charging at every seat', d: 'USB and 220V for cameras and phones.' },
  { t: 'Binoculars & field guides', d: 'One pair per guest, plus bird and mammal books.' },
  { t: 'Wi-Fi & radio', d: 'Stay in touch with home and with other guides.' },
  { t: 'First-aid kit', d: 'Every guide is first-aid certified.' },
  { t: 'Bean bags', d: 'Steady rests for long lenses.' },
];

// Njia ya mwongozaji wetu mpaka anakuongoza wewe
export const guidePath = [
  { t: 'Grown up near the parks', d: 'Every guide is Tanzanian. Most grew up within sight of a national park.' },
  { t: 'Two to three years of college', d: 'Wildlife management or tour guiding at Mweka, Pasiansi or Arusha.' },
  { t: 'Licensed & first-aid certified', d: 'TANAPA or KINAPA licence, renewed every year, plus wilderness first aid.' },
  { t: 'Two seasons as an apprentice', d: 'They ride next to a senior guide before they ever lead a guest alone.' },
];

export const destinations = [
  { slug: 'serengeti', name: 'Serengeti', size: '14,750 km²', best: 'All year', blurb: 'Endless plains, the Great Migration and the highest density of big cats in Africa.', image: 'Serengeti plains with a lone acacia' },
  { slug: 'ngorongoro', name: 'Ngorongoro Crater', size: '260 km²', best: 'All year', blurb: 'A collapsed volcano holding 25,000 animals — one of the best places on earth to see black rhino.', image: 'View down into the Ngorongoro Crater' },
  { slug: 'tarangire', name: 'Tarangire', size: '2,850 km²', best: 'June – October', blurb: 'Ancient baobabs and some of the biggest elephant herds in Tanzania.', image: 'Elephants under baobab trees' },
  { slug: 'lake-manyara', name: 'Lake Manyara', size: '330 km²', best: 'All year', blurb: 'Groundwater forest, flamingos and the famous tree-climbing lions.', image: 'Flamingos on Lake Manyara' },
  { slug: 'zanzibar', name: 'Zanzibar', size: 'Island', best: 'June – October, Dec – Feb', blurb: 'White sand, Stone Town and the perfect place to rest after the dust.', image: 'Dhow sailing off a Zanzibar beach' },
];

export const reviews = [
  { name: 'Sarah & Tom', from: 'United Kingdom', trip: 'The River Crossings', guide: 'joseph', text: 'Joseph waited four hours by the river with us. When the crossing happened we were the only car there. Unforgettable.', source: 'TripAdvisor' },
  { name: 'Markus', from: 'Germany', trip: 'Photography Safari', guide: 'emmanuel', text: 'Emmanuel knew exactly where the light would be. I came home with the best images of my life.', source: 'Google' },
  { name: 'The Alvarez family', from: 'USA', trip: 'A Family Safari', guide: 'neema', text: 'Our kids still talk about Neema every day. Patient, funny and incredibly knowledgeable.', source: 'TripAdvisor' },
  { name: 'Lucía', from: 'Spain', trip: 'Camping Safari, 5 days', guide: 'baraka', text: 'Baraka cooked, drove, found us a leopard and spoke Spanish the whole time. Best value safari we could imagine.', source: 'SafariBookings' },
  { name: 'Hannah', from: 'Netherlands', trip: 'Kilimanjaro, Machame', guide: 'godfrey', text: 'Godfrey kept saying pole pole and he was right. Summit at sunrise. I would not have made it without him.', source: 'TripAdvisor' },
  { name: 'Pieter & Anke', from: 'Belgium', trip: 'Materuni & Coffee Tour', guide: 'elisha', text: 'Elisha made a simple day trip feel like visiting family. We roasted our own coffee and swam under the waterfall.', source: 'Google' },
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
