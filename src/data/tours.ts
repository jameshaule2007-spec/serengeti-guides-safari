// SAMPLE DATA — badilisha kwa tours, bei na itinerary zenu halisi.
export type Level = 'Camping' | 'Mid-range' | 'Luxury';

export type Day = { title: string; body: string; stay?: string; meals?: string };

export type Tour = {
  slug: string;
  title: string;
  kicker: string; // mstari mfupi juu ya title
  days: number;
  priceFrom: number; // USD kwa mtu, watu 2+
  priceTo?: number; // bei ya juu (msimu wa juu / malazi bora)
  style: 'Migration' | 'Classic' | 'Family' | 'Honeymoon' | 'Photography' | 'Beach';
  level: Level;
  tourType: 'Private' | 'Private or group';
  accommodation: 'Camping' | 'Lodge' | 'Lodge & tented camp' | 'Luxury tented camp' | 'Lodge & beach villa';
  route: string[]; // mfano ['Arusha', 'Tarangire', ..., 'Arusha']
  rating?: number; // TODO: rating halisi kutoka TripAdvisor/SafariBookings
  reviewCount?: number;
  parks: string[];
  bestMonths: string;
  summary: string;
  highlights: string[];
  itinerary: Day[];
  included: string[];
  excluded: string[];
  image: string; // maelezo ya picha inayohitajika (mpaka picha halisi zifike)
  featured?: boolean;
};

const standardIncluded = [
  'Private 4x4 Land Cruiser with pop-up roof',
  'Your own professional guide for the whole trip',
  'All park & conservation fees',
  'Accommodation and meals as listed',
  'Unlimited drinking water and binoculars on board',
  'Airport transfers in Arusha / Kilimanjaro',
];

const standardExcluded = [
  'International flights & Tanzania visa',
  'Travel insurance',
  'Tips for guide and lodge staff',
  'Alcoholic drinks & personal items',
];

export const tours: Tour[] = [
  {
    slug: 'great-migration-river-crossings',
    priceTo: 4100, level: 'Mid-range', tourType: 'Private', accommodation: 'Lodge & tented camp', route: ['Arusha', 'Tarangire', 'Ngorongoro', 'Northern Serengeti', 'Arusha (fly)'], rating: 5.0, reviewCount: 38,
    title: 'The River Crossings',
    kicker: '7 days · Northern Serengeti',
    days: 7,
    priceFrom: 3450,
    style: 'Migration',
    parks: ['Tarangire', 'Ngorongoro', 'Northern Serengeti'],
    bestMonths: 'July – October',
    summary:
      'We follow the herds to the Mara River and wait — patiently, with a packed lunch — for the moment they decide to cross.',
    highlights: [
      'Full days at the Mara River crossing points',
      'Ngorongoro Crater floor at first light',
      'Elephant herds of Tarangire',
    ],
    itinerary: [
      { title: 'Arrive Arusha', body: 'Your guide meets you at the airport. Quiet evening, safari briefing over dinner.', stay: 'Arusha Coffee Lodge (or similar)', meals: 'D' },
      { title: 'Tarangire National Park', body: 'Baobabs, big elephant families and a picnic lunch by the river.', stay: 'Tarangire Tented Camp', meals: 'B L D' },
      { title: 'Ngorongoro Crater', body: 'Down into the crater at sunrise before the crowds. Black rhino if luck is with us.', stay: 'Crater rim lodge', meals: 'B L D' },
      { title: 'Into the Serengeti', body: 'Long, beautiful drive north through the central Seronera valley.', stay: 'Northern Serengeti camp', meals: 'B L D' },
      { title: 'Mara River', body: 'A full day along the river. Crossings can happen any minute — or not at all. We wait.', stay: 'Northern Serengeti camp', meals: 'B L D' },
      { title: 'Mara River', body: 'Second full day following the herds, Kogatende and Lamai areas.', stay: 'Northern Serengeti camp', meals: 'B L D' },
      { title: 'Fly back to Arusha', body: 'Morning game drive, then a light aircraft flight back to Arusha.', meals: 'B L' },
    ],
    included: [...standardIncluded, 'Flight Kogatende – Arusha'],
    excluded: standardExcluded,
    image: 'Wildebeest crossing the Mara River',
    featured: true,
  },
  {
    slug: 'calving-season-ndutu',
    priceTo: 3400, level: 'Mid-range', tourType: 'Private', accommodation: 'Lodge & tented camp', route: ['Arusha', 'Lake Manyara', 'Ndutu', 'Ngorongoro', 'Arusha'], rating: 4.9, reviewCount: 24,
    title: 'Calving Season in Ndutu',
    kicker: '6 days · Southern Serengeti',
    days: 6,
    priceFrom: 2890,
    style: 'Migration',
    parks: ['Ngorongoro', 'Ndutu', 'Serengeti'],
    bestMonths: 'January – March',
    summary:
      'Half a million calves born in a few weeks — and every predator in the plains knows it. The most dramatic wildlife of the year.',
    highlights: ['Newborn wildebeest by the thousand', 'Cheetah and lion hunts on open plains', 'Off-road driving in the Ndutu area'],
    itinerary: [
      { title: 'Arrive Arusha', body: 'Airport pick-up and briefing.', stay: 'Arusha lodge', meals: 'D' },
      { title: 'Lake Manyara', body: 'Forest, flamingos and tree-climbing lions.', stay: 'Karatu lodge', meals: 'B L D' },
      { title: 'Ndutu', body: 'Into the short-grass plains where the herds give birth.', stay: 'Ndutu tented camp', meals: 'B L D' },
      { title: 'Ndutu', body: 'Full day with the herds and the predators that follow them.', stay: 'Ndutu tented camp', meals: 'B L D' },
      { title: 'Ngorongoro Crater', body: 'Crater floor game drive.', stay: 'Karatu lodge', meals: 'B L D' },
      { title: 'Departure', body: 'Drive back to Arusha for your flight.', meals: 'B L' },
    ],
    included: standardIncluded,
    excluded: standardExcluded,
    image: 'Wildebeest calf and mother on the Ndutu plains',
    featured: true,
  },
  {
    slug: 'classic-northern-circuit',
    priceTo: 2600, level: 'Mid-range', tourType: 'Private or group', accommodation: 'Lodge & tented camp', route: ['Arusha', 'Tarangire', 'Serengeti', 'Ngorongoro', 'Arusha'], rating: 5.0, reviewCount: 61,
    title: 'The Classic Northern Circuit',
    kicker: '5 days · Best first safari',
    days: 5,
    priceFrom: 2150,
    style: 'Classic',
    parks: ['Tarangire', 'Serengeti', 'Ngorongoro'],
    bestMonths: 'All year',
    summary: 'The safari most people dream of, done unhurried — three great parks, one guide, no fixed group.',
    highlights: ['Two full days in central Serengeti', 'Ngorongoro Crater', 'Tarangire elephants'],
    itinerary: [
      { title: 'Tarangire', body: 'Pick-up in Arusha, afternoon game drive.', stay: 'Tarangire lodge', meals: 'L D' },
      { title: 'To the Serengeti', body: 'Via the Ngorongoro highlands into the Serengeti.', stay: 'Central Serengeti camp', meals: 'B L D' },
      { title: 'Serengeti', body: 'Full day in the Seronera valley — big cats country.', stay: 'Central Serengeti camp', meals: 'B L D' },
      { title: 'Ngorongoro', body: 'Morning drive, then up to the crater rim.', stay: 'Karatu lodge', meals: 'B L D' },
      { title: 'Crater & home', body: 'Crater floor, then back to Arusha.', meals: 'B L' },
    ],
    included: standardIncluded,
    excluded: standardExcluded,
    image: 'Land Cruiser at sunset on the Serengeti plains',
    featured: true,
  },
  {
    slug: 'safari-and-zanzibar',
    priceTo: 6800, level: 'Luxury', tourType: 'Private', accommodation: 'Lodge & beach villa', route: ['Arusha', 'Tarangire', 'Serengeti', 'Ngorongoro', 'Zanzibar'], rating: 5.0, reviewCount: 17,
    title: 'Dust to Sand: Safari & Zanzibar',
    kicker: '10 days · Honeymoon favourite',
    days: 10,
    priceFrom: 4200,
    style: 'Honeymoon',
    parks: ['Serengeti', 'Ngorongoro', 'Zanzibar'],
    bestMonths: 'June – October, Dec – Feb',
    summary: 'Six days on the plains, four days doing nothing at all on the Indian Ocean.',
    highlights: ['Private bush dinner', 'Stone Town walking tour', 'Beach villa in the north-east'],
    itinerary: [
      { title: 'Arrive Arusha', body: 'Pick-up and rest.', meals: 'D' },
      { title: 'Tarangire', body: 'Game drive.', meals: 'B L D' },
      { title: 'Serengeti', body: 'Drive into the Serengeti.', meals: 'B L D' },
      { title: 'Serengeti', body: 'Full day — and a private dinner under the stars.', meals: 'B L D' },
      { title: 'Serengeti', body: 'Full day.', meals: 'B L D' },
      { title: 'Ngorongoro', body: 'Crater floor.', meals: 'B L D' },
      { title: 'Fly to Zanzibar', body: 'Short flight to the island.', meals: 'B D' },
      { title: 'Zanzibar', body: 'Free day.', meals: 'B D' },
      { title: 'Zanzibar', body: 'Stone Town walk or spice farm.', meals: 'B D' },
      { title: 'Departure', body: 'Transfer to the airport.', meals: 'B' },
    ],
    included: [...standardIncluded, 'Flight Arusha – Zanzibar'],
    excluded: standardExcluded,
    image: 'Couple at a bush dinner table, lanterns at dusk',
  },
  {
    slug: 'family-safari',
    priceTo: 2900, level: 'Mid-range', tourType: 'Private', accommodation: 'Lodge', route: ['Arusha', 'Tarangire', 'Serengeti', 'Ngorongoro', 'Arusha'], rating: 4.9, reviewCount: 12,
    title: 'A Family Safari',
    kicker: '6 days · Kids welcome',
    days: 6,
    priceFrom: 2400,
    style: 'Family',
    parks: ['Tarangire', 'Serengeti', 'Ngorongoro'],
    bestMonths: 'June – October, December',
    summary: 'Shorter drives, pools at the lodges and a guide who knows how to keep a 7-year-old fascinated by dung beetles.',
    highlights: ['Junior ranger activities', 'Family rooms throughout', 'Maasai village visit'],
    itinerary: [
      { title: 'Arrive', body: 'Pick-up and rest.', meals: 'D' },
      { title: 'Tarangire', body: 'Half-day drive, afternoon at the pool.', meals: 'B L D' },
      { title: 'Serengeti', body: 'Into the Serengeti.', meals: 'B L D' },
      { title: 'Serengeti', body: 'Full day.', meals: 'B L D' },
      { title: 'Ngorongoro', body: 'Crater and Maasai village.', meals: 'B L D' },
      { title: 'Departure', body: 'Back to Arusha.', meals: 'B L' },
    ],
    included: standardIncluded,
    excluded: standardExcluded,
    image: 'Children looking through binoculars from the safari vehicle roof',
  },
  {
    slug: 'photography-safari',
    priceTo: 5200, level: 'Luxury', tourType: 'Private', accommodation: 'Luxury tented camp', route: ['Arusha', 'Ngorongoro', 'Serengeti', 'Arusha (fly)'], rating: 5.0, reviewCount: 9,
    title: 'Light & Patience: Photography Safari',
    kicker: '8 days · For photographers',
    days: 8,
    priceFrom: 3900,
    style: 'Photography',
    parks: ['Serengeti', 'Ngorongoro'],
    bestMonths: 'All year',
    summary: 'Out before sunrise, back after sunset. A vehicle set up with bean bags, charging and only two photographers per row.',
    highlights: ['Golden-hour positioning', 'Bean bags and charging on board', 'Maximum 3 guests per vehicle'],
    itinerary: [
      { title: 'Arrive', body: 'Pick-up and kit check.', meals: 'D' },
      { title: 'Ngorongoro', body: 'Crater floor.', meals: 'B L D' },
      { title: 'Serengeti', body: 'Drive in.', meals: 'B L D' },
      { title: 'Serengeti', body: 'Full day.', meals: 'B L D' },
      { title: 'Serengeti', body: 'Full day.', meals: 'B L D' },
      { title: 'Serengeti', body: 'Full day.', meals: 'B L D' },
      { title: 'Serengeti', body: 'Full day.', meals: 'B L D' },
      { title: 'Fly out', body: 'Flight to Arusha.', meals: 'B L' },
    ],
    included: standardIncluded,
    excluded: standardExcluded,
    image: 'Leopard in an acacia tree, backlit at golden hour',
  },
  // ---------- Camping (bajeti) ----------
  {
    slug: 'camping-safari-3-days',
    title: 'Three Nights Under Canvas',
    kicker: '3 days · Camping',
    days: 3,
    priceFrom: 780,
    priceTo: 950,
    style: 'Classic',
    level: 'Camping',
    tourType: 'Private or group',
    accommodation: 'Camping',
    route: ['Arusha', 'Tarangire', 'Ngorongoro', 'Arusha'],
    rating: 4.9,
    reviewCount: 44,
    parks: ['Tarangire', 'Ngorongoro'],
    bestMonths: 'All year',
    summary: 'Real canvas, a camp cook, and hyenas calling at night. The most honest way to feel the bush on a small budget.',
    highlights: ['Public campsites inside the parks', 'Camp cook travels with you', 'Ngorongoro Crater floor'],
    itinerary: [
      { title: 'Tarangire', body: 'Pick-up in Arusha, full afternoon game drive.', stay: 'Tarangire public campsite', meals: 'L D' },
      { title: 'Ngorongoro', body: 'Drive up to the crater rim and camp at Simba campsite.', stay: 'Simba campsite', meals: 'B L D' },
      { title: 'Crater & back', body: 'Down onto the crater floor at sunrise, then back to Arusha.', meals: 'B L' },
    ],
    included: ['Tents, mattresses & camping gear', 'Camp cook', ...standardIncluded.slice(0, 3)],
    excluded: standardExcluded,
    image: 'Dome tents at a campsite at dusk, fire burning',
  },
  {
    slug: 'camping-safari-5-days',
    title: 'Serengeti on a Shoestring',
    kicker: '5 days · Camping',
    days: 5,
    priceFrom: 1290,
    priceTo: 1550,
    style: 'Classic',
    level: 'Camping',
    tourType: 'Private or group',
    accommodation: 'Camping',
    route: ['Arusha', 'Tarangire', 'Serengeti', 'Ngorongoro', 'Arusha'],
    rating: 4.8,
    reviewCount: 52,
    parks: ['Tarangire', 'Serengeti', 'Ngorongoro'],
    bestMonths: 'All year',
    summary: 'Two nights camping in the middle of the Serengeti, with nothing between you and the plains but a sheet of canvas.',
    highlights: ['Two nights inside the Serengeti', 'Join a group or go private', 'Big cats in Seronera'],
    itinerary: [
      { title: 'Tarangire', body: 'Pick-up and game drive.', stay: 'Campsite', meals: 'L D' },
      { title: 'Into the Serengeti', body: 'Through the highlands to Seronera.', stay: 'Serengeti public campsite', meals: 'B L D' },
      { title: 'Serengeti', body: 'Full day of game drives.', stay: 'Serengeti public campsite', meals: 'B L D' },
      { title: 'Ngorongoro', body: 'Morning drive, then up to the crater rim.', stay: 'Simba campsite', meals: 'B L D' },
      { title: 'Crater & back', body: 'Crater floor, then Arusha.', meals: 'B L' },
    ],
    included: ['Tents, mattresses & camping gear', 'Camp cook', ...standardIncluded.slice(0, 3)],
    excluded: standardExcluded,
    image: 'Safari vehicle beside a lone tent on the Serengeti plains',
  },
  // ---------- Mid-range & Luxury (fupi) ----------
  {
    slug: 'ngorongoro-tarangire-2-days',
    title: 'Crater & Baobabs',
    kicker: '2 days · Short safari',
    days: 2,
    priceFrom: 690,
    priceTo: 890,
    style: 'Classic',
    level: 'Mid-range',
    tourType: 'Private',
    accommodation: 'Lodge',
    route: ['Arusha', 'Tarangire', 'Ngorongoro', 'Arusha'],
    rating: 4.9,
    reviewCount: 31,
    parks: ['Tarangire', 'Ngorongoro'],
    bestMonths: 'All year',
    summary: 'Short on time? Two of Tanzania’s best parks in two days, with a comfortable lodge in between.',
    highlights: ['Tarangire elephants', 'Ngorongoro Crater', 'Ideal before Kilimanjaro or Zanzibar'],
    itinerary: [
      { title: 'Tarangire', body: 'Pick-up and full-day game drive.', stay: 'Karatu lodge', meals: 'L D' },
      { title: 'Ngorongoro', body: 'Crater floor, then back to Arusha.', meals: 'B L' },
    ],
    included: standardIncluded,
    excluded: standardExcluded,
    image: 'Elephant family crossing a dry riverbed in Tarangire',
  },
  {
    slug: 'luxury-serengeti-fly-in',
    title: 'The Quiet Serengeti',
    kicker: '7 days · Luxury fly-in',
    days: 7,
    priceFrom: 7400,
    priceTo: 9800,
    style: 'Honeymoon',
    level: 'Luxury',
    tourType: 'Private',
    accommodation: 'Luxury tented camp',
    route: ['Arusha', 'Central Serengeti (fly)', 'Northern Serengeti', 'Ngorongoro', 'Arusha'],
    rating: 5.0,
    reviewCount: 14,
    parks: ['Serengeti', 'Ngorongoro'],
    bestMonths: 'June – October',
    summary: 'Fly over the long drives, stay in the best small camps, and have the far corners of the Serengeti nearly to yourselves.',
    highlights: ['Light-aircraft flights', 'Small luxury camps (8–12 tents)', 'Optional hot-air balloon'],
    itinerary: [
      { title: 'Arrive Arusha', body: 'Private transfer to a garden lodge.', meals: 'D' },
      { title: 'Fly to the Serengeti', body: 'Morning flight, afternoon game drive with your guide.', stay: 'Luxury camp, central Serengeti', meals: 'B L D' },
      { title: 'Central Serengeti', body: 'Optional balloon flight at dawn.', stay: 'Luxury camp, central Serengeti', meals: 'B L D' },
      { title: 'Northern Serengeti', body: 'Drive north through empty country.', stay: 'Luxury camp, Kogatende', meals: 'B L D' },
      { title: 'Northern Serengeti', body: 'Full day at the Mara River.', stay: 'Luxury camp, Kogatende', meals: 'B L D' },
      { title: 'Ngorongoro', body: 'Fly to Manyara, drive to the crater rim.', stay: 'Crater rim lodge', meals: 'B L D' },
      { title: 'Crater & home', body: 'Crater floor, then Arusha.', meals: 'B L' },
    ],
    included: [...standardIncluded, 'All internal flights'],
    excluded: standardExcluded,
    image: 'Luxury tent veranda overlooking the plains at sunrise',
  },
];

export const styles = ['Migration', 'Classic', 'Family', 'Honeymoon', 'Photography'] as const;

// Viwango vya safari (kama Suricata): kila kimoja na maelezo yake
export const levels: { key: Level; title: string; tag: string; text: string }[] = [
  { key: 'Camping', title: 'Adventure camping', tag: 'Group or private', text: 'Tents inside the parks, a camp cook, and the sounds of the bush all night. The best value way to safari.' },
  { key: 'Mid-range', title: 'Mid-range lodges', tag: 'Private', text: 'Comfortable lodges and tented camps with hot showers and good food. The sweet spot for most travellers.' },
  { key: 'Luxury', title: 'Luxury & fly-in', tag: 'Private', text: 'Small exclusive camps, light-aircraft flights and every detail handled. For honeymoons and once-in-a-lifetime trips.' },
];

export const usd = (n: number) => '$' + n.toLocaleString('en-US');
export const priceRange = (t: Tour) => (t.priceTo ? `${usd(t.priceFrom)} – ${usd(t.priceTo)}` : usd(t.priceFrom));
