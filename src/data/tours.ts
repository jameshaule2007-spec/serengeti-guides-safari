// SAMPLE DATA — badilisha kwa tours, bei na itinerary zenu halisi.
export type Day = { title: string; body: string; stay?: string; meals?: string };

export type Tour = {
  slug: string;
  title: string;
  kicker: string; // mstari mfupi juu ya title
  days: number;
  priceFrom: number; // USD kwa mtu, watu 2+
  style: 'Migration' | 'Classic' | 'Family' | 'Honeymoon' | 'Photography' | 'Beach';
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
];

export const styles = ['All', 'Migration', 'Classic', 'Family', 'Honeymoon', 'Photography'] as const;
