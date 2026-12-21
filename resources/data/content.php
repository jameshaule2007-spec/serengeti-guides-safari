<?php

// SAMPLE DATA — waongozaji, timu ya ofisi, gari, maeneo, maoni ya wageni, migration na FAQ.

return [
    'destinations' => [
        [
            'slug' => 'serengeti',
            'name' => 'Serengeti',
            'size' => '14,750 km²',
            'best' => 'All year',
            'blurb' => 'Endless plains, the Great Migration and the highest density of big cats in Africa.',
            'image' => 'Serengeti plains with a lone acacia',
            'drive' => '5–8 h by road or 1 h by air',
            'known' => ['Great Migration', 'Big cats', 'Balloon safaris'],
            'intro' => [
                'The Serengeti is the reason most people come to Tanzania. Endless grass plains, granite kopjes and acacia woodland stretch north to the Kenyan border, and around two million wildebeest, zebra and gazelle move through them in a circle every year.',
                'It is also the best place in Africa for big cats. Lions rest on the kopjes, cheetahs hunt on the open plains and leopards sleep in the sausage trees along the Seronera river.',
            ],
            'wildlife' => [
                [
                    't' => 'Lions',
                    'd' => 'Large prides around Seronera and the southern kopjes.',
                ],
                [
                    't' => 'Cheetah',
                    'd' => 'Hunting in the open short-grass plains, especially near Ndutu.',
                ],
                [
                    't' => 'Leopard',
                    'd' => 'Best in the trees along the Seronera and Grumeti rivers.',
                ],
                [
                    't' => 'Wildebeest',
                    'd' => 'The Great Migration, here all year in different areas.',
                ],
            ],
            'seasons' => [
                [
                    't' => 'December – March',
                    'd' => 'Calving in the south around Ndutu. Green plains, baby animals and busy predators.',
                ],
                [
                    't' => 'April – May',
                    'd' => 'Long rains. Quiet parks, lower prices, lush landscapes.',
                ],
                [
                    't' => 'June – October',
                    'd' => 'Dry season. River crossings in the north from July.',
                ],
                [
                    't' => 'November',
                    'd' => 'Short rains. The herds move back south.',
                ],
            ],
            'stays' => [
                [
                    't' => 'Camping',
                    'd' => 'Public campsites inside the park, close to the action.',
                ],
                [
                    't' => 'Mid-range',
                    'd' => 'Tented camps in Seronera that follow the season.',
                ],
                [
                    't' => 'Luxury',
                    'd' => 'Small mobile camps that move with the herds.',
                ],
            ],
            'getting' => 'Most guests drive in from Arusha through the Ngorongoro highlands, a long but beautiful day. You can also fly from Arusha to one of the bush airstrips in about an hour.',
            'tip' => [
                'guide' => 'joseph',
                'text' => 'Give the Serengeti at least two nights. The first day you arrive, the second day the magic starts.',
            ],
        ],
        [
            'slug' => 'ngorongoro',
            'name' => 'Ngorongoro Crater',
            'size' => '260 km²',
            'best' => 'All year',
            'blurb' => 'A collapsed volcano holding 25,000 animals — one of the best places on earth to see black rhino.',
            'image' => 'View down into the Ngorongoro Crater',
            'drive' => '3–4 h from Arusha',
            'known' => ['Black rhino', 'Crater floor', 'Maasai culture'],
            'intro' => [
                'Ngorongoro is a huge volcanic crater, about 20 km across with walls 600 metres high. Inside, grassland, a soda lake, swamps and a small forest hold around 25,000 animals that stay all year.',
                'Because the animals live in such a small area, the crater is one of the easiest places in Africa to see a lot in one day, and one of the last places in Tanzania to see black rhino.',
            ],
            'wildlife' => [
                [
                    't' => 'Black rhino',
                    'd' => 'Shy and rare, usually seen at a distance on the open floor.',
                ],
                [
                    't' => 'Lions',
                    'd' => 'Big males with dark manes, often close to the road.',
                ],
                [
                    't' => 'Flamingos',
                    'd' => 'On Lake Magadi in the middle of the crater.',
                ],
                [
                    't' => 'Hippos',
                    'd' => 'At the Ngoitokitok spring, a classic picnic stop.',
                ],
            ],
            'seasons' => [
                [
                    't' => 'All year',
                    'd' => 'Animals live in the crater all year, so any month works.',
                ],
                [
                    't' => 'June – October',
                    'd' => 'Dry, clear views, more vehicles. Go down early.',
                ],
                [
                    't' => 'November – May',
                    'd' => 'Green and quieter, with flowers on the rim.',
                ],
            ],
            'stays' => [
                [
                    't' => 'Camping',
                    'd' => 'Simba campsite on the crater rim. Cold, simple, unforgettable.',
                ],
                [
                    't' => 'Mid-range',
                    'd' => 'Lodges in Karatu, 45 minutes from the gate.',
                ],
                [
                    't' => 'Luxury',
                    'd' => 'Lodges on the rim with a view down into the crater.',
                ],
            ],
            'getting' => 'A good road runs from Arusha past Lake Manyara and Karatu to the crater gate. Vehicles can spend a limited time on the crater floor, so we go down at sunrise.',
            'tip' => [
                'guide' => 'elisha',
                'text' => 'Bring a warm jacket. At six in the morning on the rim it feels like Europe in autumn.',
            ],
        ],
        [
            'slug' => 'tarangire',
            'name' => 'Tarangire',
            'size' => '2,850 km²',
            'best' => 'June – October',
            'blurb' => 'Ancient baobabs and some of the biggest elephant herds in Tanzania.',
            'image' => 'Elephants under baobab trees',
            'drive' => '2 h from Arusha',
            'known' => ['Elephants', 'Baobab trees', 'Quiet game drives'],
            'intro' => [
                'Tarangire is the park most people pass on the way to the Serengeti, and the one many guests remember most. Giant baobab trees, a river that never dries and, in the dry season, some of the biggest elephant herds in Tanzania.',
                'It is also much quieter than the Serengeti and Ngorongoro, which makes it a perfect first day on safari.',
            ],
            'wildlife' => [
                [
                    't' => 'Elephants',
                    'd' => 'Herds of hundreds along the river in the dry season.',
                ],
                [
                    't' => 'Tree-climbing pythons',
                    'd' => 'Sometimes seen resting in the branches.',
                ],
                [
                    't' => 'Birds',
                    'd' => 'More than 500 species, from hornbills to ostriches.',
                ],
                [
                    't' => 'Lions',
                    'd' => 'Often found resting in the shade near the river.',
                ],
            ],
            'seasons' => [
                [
                    't' => 'June – October',
                    'd' => 'Dry season. Animals gather at the Tarangire river. Best time.',
                ],
                [
                    't' => 'November – May',
                    'd' => 'Green season. Fewer animals, many birds and newborn animals.',
                ],
            ],
            'stays' => [
                [
                    't' => 'Camping',
                    'd' => 'Public campsite inside the park.',
                ],
                [
                    't' => 'Mid-range',
                    'd' => 'Tented camps on the edge of the park.',
                ],
                [
                    't' => 'Luxury',
                    'd' => 'Lodges with views over the river valley.',
                ],
            ],
            'getting' => 'Tarangire is about two hours from Arusha on a good tarmac road, so it is easy to add at the start or the end of any safari, or even as a day trip.',
            'tip' => [
                'guide' => 'baraka',
                'text' => 'Stop the engine near a baobab and just listen. Elephants are much louder than you think.',
            ],
        ],
        [
            'slug' => 'lake-manyara',
            'name' => 'Lake Manyara',
            'size' => '330 km²',
            'best' => 'All year',
            'blurb' => 'Groundwater forest, flamingos and the famous tree-climbing lions.',
            'image' => 'Flamingos on Lake Manyara',
            'drive' => '1.5 h from Arusha',
            'known' => ['Flamingos', 'Tree-climbing lions', 'Forest walks'],
            'intro' => [
                'Lake Manyara is a small park at the foot of the Rift Valley wall. It starts with a green groundwater forest full of baboons and blue monkeys, then opens onto a shallow soda lake that can turn pink with flamingos.',
                'It is a short drive from Arusha and fits easily into the first or last day of a safari.',
            ],
            'wildlife' => [
                [
                    't' => 'Flamingos',
                    'd' => 'Thousands on the lake in wet years.',
                ],
                [
                    't' => 'Tree-climbing lions',
                    'd' => 'Famous here, though not easy to find.',
                ],
                [
                    't' => 'Baboons',
                    'd' => 'Large troops in the forest near the gate.',
                ],
                [
                    't' => 'Hippos',
                    'd' => 'At the hippo pool near the lake shore.',
                ],
            ],
            'seasons' => [
                [
                    't' => 'All year',
                    'd' => 'The forest stays green and the park is good in any month.',
                ],
                [
                    't' => 'November – June',
                    'd' => 'Best for flamingos and migrating birds.',
                ],
            ],
            'stays' => [
                [
                    't' => 'Camping',
                    'd' => 'Campsites in Mto wa Mbu village just outside the gate.',
                ],
                [
                    't' => 'Mid-range',
                    'd' => 'Lodges on the Rift Valley escarpment.',
                ],
                [
                    't' => 'Luxury',
                    'd' => 'Lodges with views over the lake.',
                ],
            ],
            'getting' => 'Lake Manyara is about an hour and a half from Arusha, on the main road to Ngorongoro and the Serengeti.',
            'tip' => [
                'guide' => 'neema',
                'text' => 'Walk in Mto wa Mbu village before you leave. More than 100 tribes live there side by side.',
            ],
        ],
        [
            'slug' => 'zanzibar',
            'name' => 'Zanzibar',
            'size' => 'Island',
            'best' => 'June – October, Dec – Feb',
            'blurb' => 'White sand, Stone Town and the perfect place to rest after the dust.',
            'image' => 'Dhow sailing off a Zanzibar beach',
            'drive' => '1 h flight from Arusha',
            'known' => ['Beaches', 'Stone Town', 'Spice farms'],
            'intro' => [
                'After days of dust and early mornings, Zanzibar is where our guests slow down. White sand, warm Indian Ocean water and the old streets of Stone Town, a UNESCO World Heritage site.',
                'We arrange the flight from Arusha, the transfers and a beach hotel that fits your budget, so the island is part of the same trip.',
            ],
            'wildlife' => [
                [
                    't' => 'Red colobus monkeys',
                    'd' => 'Found only on Zanzibar, in Jozani forest.',
                ],
                [
                    't' => 'Dolphins',
                    'd' => 'Often seen off the south coast.',
                ],
                [
                    't' => 'Sea turtles',
                    'd' => 'At the turtle sanctuary in Nungwi.',
                ],
                [
                    't' => 'Coral reefs',
                    'd' => 'Snorkelling at Mnemba atoll.',
                ],
            ],
            'seasons' => [
                [
                    't' => 'June – October',
                    'd' => 'Dry and sunny, with a fresh breeze.',
                ],
                [
                    't' => 'December – February',
                    'd' => 'Hot and calm, perfect beach weather.',
                ],
                [
                    't' => 'March – May',
                    'd' => 'Long rains, some hotels close.',
                ],
            ],
            'stays' => [
                [
                    't' => 'Mid-range',
                    'd' => 'Small beach hotels on the north and east coast.',
                ],
                [
                    't' => 'Luxury',
                    'd' => 'Beach villas and boutique hotels.',
                ],
                [
                    't' => 'Stone Town',
                    'd' => 'A night or two in a restored old house.',
                ],
            ],
            'getting' => 'Daily flights from Arusha or Kilimanjaro take about an hour. Our driver meets you at the airport and takes you to your hotel.',
            'tip' => [
                'guide' => 'elisha',
                'text' => 'Walk through Stone Town at sunset and eat at the Forodhani night market.',
            ],
        ],
    ],
    'faqs' => [
        [
            'q' => 'Is the safari private?',
            'a' => 'Yes. Every safari is private — your own vehicle and your own guide. No shared group tours unless you ask for one.',
        ],
        [
            'q' => 'When is the best time to see the Great Migration?',
            'a' => 'Calving in Ndutu: January–March. River crossings in the north: July–October. See our month-by-month map.',
        ],
        [
            'q' => 'Do I need a visa?',
            'a' => 'Most visitors need a Tanzania visa, available online (e-visa) before travel. We will send you the link after booking.',
        ],
        [
            'q' => 'How do I pay?',
            'a' => 'A 30% deposit secures your booking; the balance is due 60 days before arrival. Bank transfer or card.',
        ],
        [
            'q' => 'Is it safe?',
            'a' => 'Northern Tanzania is one of the safest safari regions in Africa. Our vehicles carry first aid kits and are covered by Flying Doctors evacuation insurance.',
        ],
        [
            'q' => 'Can you plan a custom itinerary?',
            'a' => 'That is most of what we do. Tell us your dates and what you dream of seeing.',
        ],
    ],
    'guidePath' => [
        [
            't' => 'Grown up near the parks',
            'd' => 'Every guide is Tanzanian. Most grew up within sight of a national park.',
        ],
        [
            't' => 'Two to three years of college',
            'd' => 'Wildlife management or tour guiding at Mweka, Pasiansi or Arusha.',
        ],
        [
            't' => 'Licensed & first-aid certified',
            'd' => 'TANAPA or KINAPA licence, renewed every year, plus wilderness first aid.',
        ],
        [
            't' => 'Two seasons as an apprentice',
            'd' => 'They ride next to a senior guide before they ever lead a guest alone.',
        ],
    ],
    'guides' => [
        [
            'slug' => 'joseph',
            'name' => 'Joseph Mollel',
            'role' => 'Founder & Head Guide',
            'since' => 2007,
            'home' => 'Karatu, at the foot of Ngorongoro',
            'languages' => ['English', 'Swahili', 'German'],
            'specialities' => ['Big cats', 'Migration'],
            'favourite' => 'Cheetah',
            'quote' => 'I was born at the edge of the park. I still get goosebumps at a river crossing.',
            'bio' => [
                'Joseph grew up herding cattle on the slopes above Karatu, close enough to Ngorongoro to hear lions at night. He drove for three of the big Arusha operators before starting Serengeti Guides Safari with two friends from guiding college.',
                'He still guides more than half the year and personally plans every migration safari we run. Ask him about the Mara River and you will get an hour of stories and a hand-drawn map.',
            ],
            'sighting' => [
                'title' => 'Seven crossings in one afternoon',
                'text' => 'August 2019, Kogatende. We waited from 9 am. At 2 pm the first wildebeest jumped, and the herds crossed seven times before sunset. My guests cried. So did I.',
            ],
            'certs' => [
                'Certificate in Wildlife Management, Mweka College',
                'TANAPA Professional Guide Licence',
                'Wilderness First Responder',
                'Level 3 Driver Guide',
            ],
            'parks' => ['Serengeti', 'Ngorongoro', 'Tarangire'],
            'tours' => [
                'great-migration-river-crossings',
                'calving-season-ndutu',
                'classic-northern-circuit',
                'luxury-serengeti-fly-in',
            ],
            'image' => 'Portrait of the head guide beside his Land Cruiser',
            'tone' => 'grass',
        ],
        [
            'slug' => 'neema',
            'name' => 'Neema Lyimo',
            'role' => 'Senior Guide · Birding',
            'since' => 2012,
            'home' => 'Moshi, Kilimanjaro region',
            'languages' => ['English', 'Swahili', 'French'],
            'specialities' => ['Birding', 'Families'],
            'favourite' => 'Lilac-breasted roller',
            'quote' => 'Everyone comes for lions. I love showing them the 500 birds they did not know about.',
            'bio' => [
                'Neema was one of the first women to qualify as a driver-guide in her class. She learned her birds from her grandfather, who could name every call on his coffee farm on Kilimanjaro.',
                'Families ask for her by name. She carries a bag of field guides, colouring books and a pocket microscope, and kids come home as junior rangers.',
            ],
            'sighting' => [
                'title' => 'A shoebill nobody believed',
                'text' => 'A shoebill is almost never seen in the north. In 2021 we found one standing in a swamp in Serengeti West. I have the photo, otherwise nobody would believe me.',
            ],
            'certs' => [
                'Diploma in Wildlife Tourism, Pasiansi Institute',
                'TANAPA Professional Guide Licence',
                'Paediatric First Aid',
                'Tanzania Bird Atlas contributor',
            ],
            'parks' => ['Lake Manyara', 'Tarangire', 'Arusha National Park'],
            'tours' => [
                'family-safari',
                'ngorongoro-tarangire-2-days',
                'arusha-national-park-day-trip',
                'safari-and-zanzibar',
            ],
            'image' => 'Guide with binoculars on the crater rim',
            'tone' => 'sand',
        ],
        [
            'slug' => 'emmanuel',
            'name' => 'Emmanuel Saitoti',
            'role' => 'Senior Guide · Photography',
            'since' => 2014,
            'home' => 'Longido, Maasai plains',
            'languages' => ['English', 'Swahili', 'Maa', 'Italian'],
            'specialities' => ['Photography', 'Big cats'],
            'favourite' => 'Leopard',
            'quote' => 'Good photographs are about where you park the car, and when.',
            'bio' => [
                'Emmanuel is Maasai and grew up reading tracks before he could read books. He shoots on a long lens himself and knows exactly how the light falls in each valley at each hour.',
                'His vehicle has bean bags, a roof that opens fully and a rule: the engine is off when the shutter is clicking.',
            ],
            'sighting' => [
                'title' => 'Leopard with cubs at Moru Kopjes',
                'text' => 'Three mornings in a row we returned to the same rock. On the third, the mother brought both cubs out to play in the first light. Twenty minutes, nobody else there.',
            ],
            'certs' => [
                'Certificate in Wildlife Management, Mweka College',
                'TANAPA Professional Guide Licence',
                'Wilderness First Aid',
                'Wildlife photography course, Nairobi',
            ],
            'parks' => ['Serengeti', 'Ngorongoro', 'Lake Ndutu'],
            'tours' => ['photography-safari', 'great-migration-river-crossings', 'calving-season-ndutu'],
            'image' => 'Guide laughing with guests at a picnic stop',
            'tone' => 'dusk',
        ],
        [
            'slug' => 'baraka',
            'name' => 'Baraka Massawe',
            'role' => 'Guide · Camping safaris',
            'since' => 2016,
            'home' => 'Arusha',
            'languages' => ['English', 'Swahili', 'Spanish'],
            'specialities' => ['Migration', 'Families'],
            'favourite' => 'Elephant',
            'quote' => 'A tent in the Serengeti beats a five-star room. You hear everything.',
            'bio' => [
                'Baraka runs most of our camping safaris. He sets up camp faster than anyone and cooks a mean chapati on an open fire.',
                'He taught himself Spanish from guests and podcasts, and is now our go-to guide for travellers from Spain and Latin America.',
            ],
            'sighting' => [
                'title' => 'Elephants through the camp',
                'text' => 'At Tarangire public campsite a family of twelve elephants walked between our tents at midnight. Nobody slept. Everybody says it was the best night of the trip.',
            ],
            'certs' => [
                'Diploma in Tour Guiding, Arusha Technical College',
                'TANAPA Professional Guide Licence',
                'Wilderness First Aid',
            ],
            'parks' => ['Tarangire', 'Serengeti', 'Ngorongoro'],
            'tours' => ['camping-safari-3-days', 'camping-safari-5-days', 'ngorongoro-crater-day-trip'],
            'image' => 'Guide setting up a dome tent at sunset',
            'tone' => 'grass',
        ],
        [
            'slug' => 'godfrey',
            'name' => 'Godfrey Swai',
            'role' => 'Lead Mountain Guide',
            'since' => 2010,
            'home' => 'Machame village, Kilimanjaro',
            'languages' => ['English', 'Swahili', 'Chagga', 'German'],
            'specialities' => ['Kilimanjaro', 'Culture'],
            'favourite' => 'Kilimanjaro at dawn',
            'quote' => 'Pole pole. Slowly, slowly. The mountain rewards patience, not speed.',
            'bio' => [
                'Godfrey has reached Uhuru Peak more than 300 times. He started as a porter at 17, carrying bags up the Machame route that starts in his own village.',
                'He leads our Kilimanjaro crews and the coffee and waterfall day trips around Moshi, where half the farmers are his relatives.',
            ],
            'sighting' => [
                'title' => 'Summit with a 71-year-old',
                'text' => 'Our oldest summiter, a grandmother from Bavaria. We went so slowly the stars disappeared, and she reached Uhuru Peak with the sunrise. Pole pole works.',
            ],
            'certs' => [
                'KINAPA Mountain Guide Licence',
                'Wilderness First Responder',
                'Altitude sickness & oxygen training',
                'Kilimanjaro Porters Assistance Project partner',
            ],
            'parks' => ['Kilimanjaro', 'Arusha National Park', 'Mount Meru'],
            'tours' => ['kilimanjaro-machame-7-days', 'materuni-waterfalls-coffee-tour'],
            'image' => 'Mountain guide above the clouds on Kilimanjaro',
            'tone' => 'night',
        ],
        [
            'slug' => 'elisha',
            'name' => 'Elisha Kimaro',
            'role' => 'Guide · Culture & day trips',
            'since' => 2018,
            'home' => 'Mto wa Mbu',
            'languages' => ['English', 'Swahili', 'Dutch'],
            'specialities' => ['Culture', 'Birding'],
            'favourite' => 'Flamingo',
            'quote' => 'Tanzania is 120 tribes, not just the Big Five. Let me introduce you.',
            'bio' => [
                'Elisha grew up in Mto wa Mbu, the market town where more than 100 tribes live side by side. He knows the Hadzabe hunters at Lake Eyasi by name.',
                'He is the youngest of our guides and the one with the most questions for guests. He learned Dutch from a family who has travelled with him three times.',
            ],
            'sighting' => [
                'title' => 'A million flamingos',
                'text' => 'Lake Manyara in a wet year turns pink. We counted the flamingos for fun and gave up after an hour.',
            ],
            'certs' => [
                'Diploma in Tour Guiding, Pasiansi Institute',
                'TANAPA Professional Guide Licence',
                'First Aid at Work',
            ],
            'parks' => ['Lake Manyara', 'Lake Eyasi', 'Ngorongoro'],
            'tours' => ['ngorongoro-tarangire-2-days', 'materuni-waterfalls-coffee-tour', 'arusha-national-park-day-trip'],
            'image' => 'Guide with Hadzabe hunters at Lake Eyasi',
            'tone' => 'sand',
        ],
    ],
    'migration' => [
        [
            'm' => 'Jan',
            'area' => 'Ndutu & Southern plains',
            'note' => 'Herds settle on the short-grass plains.',
            'x' => 55,
            'y' => 78,
        ],
        [
            'm' => 'Feb',
            'area' => 'Ndutu',
            'note' => 'Calving season — around 8,000 births a day.',
            'x' => 52,
            'y' => 82,
        ],
        [
            'm' => 'Mar',
            'area' => 'Southern plains',
            'note' => 'Calves strong enough to move; predators everywhere.',
            'x' => 56,
            'y' => 76,
        ],
        [
            'm' => 'Apr',
            'area' => 'Central Serengeti',
            'note' => 'Long rains; herds start moving north-west.',
            'x' => 50,
            'y' => 62,
        ],
        [
            'm' => 'May',
            'area' => 'Western Corridor',
            'note' => 'Rutting season, long columns of wildebeest.',
            'x' => 30,
            'y' => 55,
        ],
        [
            'm' => 'Jun',
            'area' => 'Grumeti River',
            'note' => 'First river crossings — Grumeti crocodiles.',
            'x' => 24,
            'y' => 48,
        ],
        [
            'm' => 'Jul',
            'area' => 'Northern Serengeti',
            'note' => 'Herds reach the Mara River.',
            'x' => 52,
            'y' => 22,
        ],
        [
            'm' => 'Aug',
            'area' => 'Mara River',
            'note' => 'Peak river crossings.',
            'x' => 55,
            'y' => 15,
        ],
        [
            'm' => 'Sep',
            'area' => 'Mara River',
            'note' => 'Crossings back and forth.',
            'x' => 58,
            'y' => 14,
        ],
        [
            'm' => 'Oct',
            'area' => 'Northern Serengeti',
            'note' => 'Herds begin to drift south.',
            'x' => 62,
            'y' => 25,
        ],
        [
            'm' => 'Nov',
            'area' => 'Eastern Serengeti',
            'note' => 'Short rains bring them south.',
            'x' => 70,
            'y' => 45,
        ],
        [
            'm' => 'Dec',
            'area' => 'Southern plains',
            'note' => 'Back to the south — the circle closes.',
            'x' => 62,
            'y' => 70,
        ],
    ],

    // Ukurasa wa Great Migration: takwimu, maeneo kwa miezi, wanyama na ushauri (taarifa za kweli, takriban)
    'migrationGuide' => [
        'numbers' => [
            ['n' => '1.3 million', 'label' => 'Wildebeest on the move'],
            ['n' => '200,000', 'label' => 'Zebra travelling with them'],
            ['n' => '8,000', 'label' => 'Calves born a day in February'],
            ['n' => '2 rivers', 'label' => 'Grumeti and Mara, the big crossings'],
        ],
        'places' => [
            [
                'months' => 'Dec – Mar',
                'name' => 'Ndutu & the southern plains',
                'text' => 'Short, mineral-rich grass after the short rains. Calving peaks in February, with cheetah, lion and hyena close behind.',
                'tour' => 'calving-season-ndutu',
            ],
            [
                'months' => 'Apr – May',
                'name' => 'Seronera & Moru Kopjes',
                'text' => 'The long rains push the herds north-west through the centre of the park. Green season: fewer vehicles, lower prices.',
                'tour' => 'green-season-moru-kopjes',
            ],
            [
                'months' => 'May – Jul',
                'name' => 'Western Corridor & Grumeti River',
                'text' => 'The rut, long columns of wildebeest and the first river crossings, past some of the largest Nile crocodiles in Africa.',
                'tour' => 'western-corridor-grumeti',
            ],
            [
                'months' => 'Jul – Oct',
                'name' => 'Kogatende, Lamai & the Mara River',
                'text' => 'The famous crossings. The herds cross back and forth between the Serengeti and Kenya\'s Maasai Mara for weeks.',
                'tour' => 'great-migration-river-crossings',
            ],
            [
                'months' => 'Nov – Dec',
                'name' => 'Lobo & the eastern Serengeti',
                'text' => 'The short rains bring them home. Long lines of wildebeest walk south through the Lobo hills towards the calving plains.',
                'tour' => 'southbound-herds-lobo',
            ],
        ],
        'wildlife' => [
            ['name' => 'Wildebeest', 'text' => 'The heart of the migration. They follow the rain and the fresh grass it brings.'],
            ['name' => 'Plains zebra', 'text' => 'Often lead the way, eating the tall, tough grass and opening it up for the wildebeest.'],
            ['name' => 'Thomson\'s gazelle', 'text' => 'Come behind, eating the short new shoots the others leave.'],
            ['name' => 'Lion', 'text' => 'Prides keep their territories and hunt the herds as they pass through.'],
            ['name' => 'Spotted hyena', 'text' => 'Walk long distances from their dens to hunt in the herds, especially at calving time.'],
            ['name' => 'Cheetah', 'text' => 'Hunt gazelle and young calves on the open southern plains.'],
            ['name' => 'Nile crocodile', 'text' => 'Wait in the Grumeti and Mara rivers for the crossings.'],
            ['name' => 'Vultures', 'text' => 'Several species circle above the herds and clean up after the predators.'],
        ],
        'tips' => [
            ['title' => 'Book early', 'text' => 'Camps near the Mara River fill up 9 to 12 months ahead for July to September. Calving season in February is just as popular.'],
            ['title' => 'Crossings are never guaranteed', 'text' => 'The herds decide when to cross. It can happen several times in one day, or not for days. Plan at least two or three full days in the north.'],
            ['title' => 'The rain sets the calendar', 'text' => 'The months on this page are a guide, not a timetable. The herds follow the rain, so timing shifts a little every year. Our guides in the field tell us where they are before you travel.'],
            ['title' => 'Fly between north and south', 'text' => 'The Serengeti is almost 15,000 km². Driving from Ndutu to the Mara River takes most of a day; a light aircraft flight saves that time for game drives.'],
        ],
    ],
    'officeTeam' => [
        [
            'name' => 'Rehema Mushi',
            'role' => 'Safari planner',
            'note' => 'Writes back to most first emails. Ask her anything.',
            'image' => 'Safari planner at the Arusha office',
            'tone' => 'sand',
        ],
        [
            'name' => 'Daniel Laizer',
            'role' => 'Operations',
            'note' => 'Tracks every vehicle on the road, 24 hours a day.',
            'image' => 'Operations manager with radio and map',
            'tone' => 'grass',
        ],
        [
            'name' => 'Agnes Temba',
            'role' => 'Reservations',
            'note' => 'Books lodges, flights and park permits.',
            'image' => 'Reservations desk with a wall calendar',
            'tone' => 'dusk',
        ],
        [
            'name' => 'Peter Mrema',
            'role' => 'Workshop & vehicles',
            'note' => 'Checks every Land Cruiser before and after each trip.',
            'image' => 'Mechanic under a Land Cruiser',
            'tone' => 'night',
        ],
    ],
    'reviews' => [
        [
            'name' => 'Sarah & Tom',
            'from' => 'United Kingdom',
            'trip' => 'The River Crossings',
            'guide' => 'joseph',
            'text' => 'Joseph waited four hours by the river with us. When the crossing happened we were the only car there. Unforgettable.',
            'source' => 'TripAdvisor',
        ],
        [
            'name' => 'Markus',
            'from' => 'Germany',
            'trip' => 'Photography Safari',
            'guide' => 'emmanuel',
            'text' => 'Emmanuel knew exactly where the light would be. I came home with the best images of my life.',
            'source' => 'Google',
        ],
        [
            'name' => 'The Alvarez family',
            'from' => 'USA',
            'trip' => 'A Family Safari',
            'guide' => 'neema',
            'text' => 'Our kids still talk about Neema every day. Patient, funny and incredibly knowledgeable.',
            'source' => 'TripAdvisor',
        ],
        [
            'name' => 'Lucía',
            'from' => 'Spain',
            'trip' => 'Camping Safari, 5 days',
            'guide' => 'baraka',
            'text' => 'Baraka cooked, drove, found us a leopard and spoke Spanish the whole time. Best value safari we could imagine.',
            'source' => 'SafariBookings',
        ],
        [
            'name' => 'Hannah',
            'from' => 'Netherlands',
            'trip' => 'Kilimanjaro, Machame',
            'guide' => 'godfrey',
            'text' => 'Godfrey kept saying pole pole and he was right. Summit at sunrise. I would not have made it without him.',
            'source' => 'TripAdvisor',
        ],
        [
            'name' => 'Pieter & Anke',
            'from' => 'Belgium',
            'trip' => 'Materuni & Coffee Tour',
            'guide' => 'elisha',
            'text' => 'Elisha made a simple day trip feel like visiting family. We roasted our own coffee and swam under the waterfall.',
            'source' => 'Google',
        ],
    ],
    'specialities' => ['Big cats', 'Migration', 'Birding', 'Photography', 'Families', 'Kilimanjaro', 'Culture'],
    'vehicle' => [
        [
            't' => 'Pop-up roof',
            'd' => 'Stand up, 360° view, shade overhead.',
        ],
        [
            't' => 'Window seat guaranteed',
            'd' => 'Maximum 6 guests, often just you.',
        ],
        [
            't' => 'Fridge on board',
            'd' => 'Cold water, sodas and a sundowner beer.',
        ],
        [
            't' => 'Charging at every seat',
            'd' => 'USB and 220V for cameras and phones.',
        ],
        [
            't' => 'Binoculars & field guides',
            'd' => 'One pair per guest, plus bird and mammal books.',
        ],
        [
            't' => 'Wi-Fi & radio',
            'd' => 'Stay in touch with home and with other guides.',
        ],
        [
            't' => 'First-aid kit',
            'd' => 'Every guide is first-aid certified.',
        ],
        [
            't' => 'Bean bags',
            'd' => 'Steady rests for long lenses.',
        ],
    ],
];
