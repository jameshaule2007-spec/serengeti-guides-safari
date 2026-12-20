<?php

/*
 * Blog: makundi, viungo vya "Travel guide" na makala 12 (mfano, hadi mteja atume maudhui).
 * author = slug ya guide (content.php). tours = slugs za safari (tours.php). more = kiungo cha /safaris?{q}.
 * body = sehemu: h (kichwa), p (aya), list (orodha). Muda wa kusoma unahesabiwa na Content::posts().
 */

return [
    'categories' => ['Planning & tips', 'Wildlife & parks', 'Great Migration', 'Kilimanjaro', 'Culture & Swahili', 'Day trips'],
    'guideTopics' => [
        [
            't' => 'Best time to visit',
            'href' => '/blog/best-time-to-visit-serengeti',
        ],
        [
            't' => 'How many days?',
            'href' => '/blog/how-many-days-on-safari',
        ],
        [
            't' => 'Safari costs',
            'href' => '/blog/tanzania-safari-cost',
        ],
        [
            't' => 'Packing list',
            'href' => '/blog/what-to-pack-for-safari',
        ],
        [
            't' => 'Visa & safety',
            'href' => '/blog/tanzania-visa-and-safety',
        ],
        [
            't' => 'The Big Five',
            'href' => '/blog/big-five-in-tanzania',
        ],
        [
            't' => 'Migration by month',
            'href' => '/great-migration',
        ],
        [
            't' => 'National parks',
            'href' => '/destinations',
        ],
        [
            't' => 'Kilimanjaro',
            'href' => '/blog/kilimanjaro-best-time-and-routes',
        ],
        [
            't' => 'Swahili know-how',
            'href' => '/blog/swahili-for-safari',
        ],
        [
            't' => 'Day trips from Arusha',
            'href' => '/blog/day-trips-from-arusha',
        ],
        [
            't' => 'Safari FAQs',
            'href' => '/faq',
        ],
    ],
    'posts' => [
        [
            'slug' => 'best-time-to-visit-serengeti',
            'title' => 'The best time to visit the Serengeti (a guide’s honest answer)',
            'date' => '2026-11-20',
            'category' => 'Planning & tips',
            'author' => 'joseph',
            'excerpt' => 'Short version: there is no bad month. Long version: it depends what you want to see.',
            'image' => 'Wildebeest herds under a stormy sky in the Serengeti',
            'tone' => 'dusk',
            'popular' => true,
            'more' => [
                'label' => 'Serengeti safaris',
                'q' => 'park=Serengeti',
            ],
            'tours' => ['great-migration-river-crossings', 'calving-season-ndutu', 'classic-northern-circuit'],
            'body' => [
                [
                    'h' => 'Is there a bad month?',
                    'p' => [
                        'Guests ask me this every week. The honest answer is no. The Serengeti is open all year, the resident lions, elephants and leopards do not migrate, and every month has something the others do not.',
                        'What changes is where the big herds are, how green the grass is and how many other cars you will meet. So the better question is: what do you most want to see?',
                    ],
                ],
                [
                    'h' => 'June to October: dry season and river crossings',
                    'p' => [
                        'The grass is short, animals gather near water and game viewing is easy. From July the herds reach the Mara River in the north, and that is when the famous crossings happen.',
                        'It is also the busiest and most expensive time. Book six to nine months ahead if you want a good camp in the north.',
                    ],
                ],
                [
                    'h' => 'January to March: calving season',
                    'p' => [
                        'The herds spread over the short-grass plains around Ndutu in the south and give birth within a few weeks of each other. Thousands of calves a day means lions, cheetahs and hyenas are always busy.',
                        'This is my personal favourite. Green plains, dramatic skies and fewer cars than July.',
                    ],
                ],
                [
                    'h' => 'April and May: the long rains',
                    'p' => [
                        'Some camps close and a few roads get muddy, but prices drop and the parks feel like your own. Rain usually comes in the afternoon, so mornings are often clear.',
                    ],
                ],
                [
                    'h' => 'Quick guide by what you want',
                    'list' => [
                        'River crossings: July to October, northern Serengeti.',
                        'Baby animals and big cats hunting: January to March, Ndutu.',
                        'Fewer people and lower prices: April, May and early November.',
                        'Safari plus Zanzibar beach: June to October or late December to February.',
                    ],
                ],
            ],
            'tip' => 'Do not chase the calendar too hard. Tell your guide what you love and let us move with the animals.',
        ],
        [
            'slug' => 'calving-season-ndutu',
            'title' => 'Calving season at Ndutu: half a million new lives in a few weeks',
            'date' => '2026-11-02',
            'category' => 'Great Migration',
            'author' => 'emmanuel',
            'excerpt' => 'Every year from late January the southern plains turn into a nursery. Here is what a day there really looks like.',
            'image' => 'Newborn wildebeest calf standing beside its mother on green plains',
            'tone' => 'grass',
            'popular' => false,
            'more' => [
                'label' => 'Serengeti safaris',
                'q' => 'park=Serengeti',
            ],
            'tours' => ['calving-season-ndutu', 'photography-safari'],
            'body' => [
                [
                    'h' => 'Why the herds come south',
                    'p' => [
                        'After the short rains in November and December, the volcanic soils around Ndutu grow grass full of minerals. Mothers need it for milk, so the herds walk south and stay there from about January to March.',
                    ],
                ],
                [
                    'h' => 'What you see in a day',
                    'p' => [
                        'We leave camp before sunrise. A calf can stand within minutes of birth and run with the herd soon after, and we often see this happen close to the car.',
                        'Where there are calves there are predators. Cheetahs hunt in the open, lion prides stay full, and hyenas patrol the edges of the herds. It is raw, and it is unforgettable.',
                    ],
                ],
                [
                    'h' => 'Tips for photographers',
                    'list' => [
                        'Bring a long lens (at least 400mm) and a bean bag for the window.',
                        'The best light is the first and last two hours of the day.',
                        'Off-road driving is allowed in parts of the Ndutu area, so we can position the car for the light.',
                    ],
                ],
                [
                    'h' => 'When to book',
                    'p' => ['February is the peak. Camps around Ndutu are small, so book at least six months ahead.'],
                ],
            ],
            'tip' => 'Look for the vultures. When they drop out of the sky, something has just happened.',
        ],
        [
            'slug' => 'how-many-days-on-safari',
            'title' => 'How long should you go on safari? 3, 5 or 7 days in Tanzania',
            'date' => '2026-10-18',
            'category' => 'Planning & tips',
            'author' => 'baraka',
            'excerpt' => 'The question every first-timer asks. What you can really see in three, five and seven days.',
            'image' => 'Land Cruiser on a dusty road between acacia trees',
            'tone' => 'sand',
            'popular' => true,
            'more' => null,
            'tours' => ['camping-safari-3-days', 'camping-safari-5-days', 'classic-northern-circuit'],
            'body' => [
                [
                    'h' => '3 days: a short taste',
                    'p' => [
                        'Three days is enough for Tarangire and the Ngorongoro Crater. You will see elephants, lions and, with luck, a black rhino in the crater. It is a good choice if you are short on time or adding a safari to a Kilimanjaro climb.',
                    ],
                ],
                [
                    'h' => '5 days: the sweet spot',
                    'p' => [
                        'Five days lets you reach the Serengeti. The drive from Arusha is long, so you need at least two nights there to make it worth it. Most of our guests choose five or six days.',
                    ],
                ],
                [
                    'h' => '7 days or more: time to slow down',
                    'p' => [
                        'With a week you can follow the migration, sit with a leopard for an hour and still have a quiet afternoon at camp. You will see more because you are not always on the move.',
                    ],
                ],
                [
                    'h' => 'What changes the answer',
                    'list' => [
                        'Budget: every extra day adds park fees, so camping safaris stretch further.',
                        'Age: small children are often happiest with shorter drives and a pool at the lodge.',
                        'Flights: flying into the Serengeti saves a full day of driving each way.',
                    ],
                ],
            ],
            'tip' => 'If you can only add one day, add it in the Serengeti, not on the road.',
        ],
        [
            'slug' => 'what-to-pack-for-safari',
            'title' => 'What to pack for a Tanzania safari',
            'date' => '2026-10-02',
            'category' => 'Planning & tips',
            'author' => 'baraka',
            'excerpt' => 'Soft bags, neutral colours, and the one thing everyone forgets.',
            'image' => 'Soft duffel bag, binoculars and a hat on a camp chair',
            'tone' => 'sand',
            'popular' => true,
            'more' => null,
            'tours' => ['camping-safari-5-days', 'family-safari'],
            'body' => [
                [
                    'h' => 'The bag',
                    'p' => [
                        'Use a soft duffel bag, not a hard suitcase. It fits in the back of the Land Cruiser and is required on small bush planes, which usually allow about 15kg per person.',
                    ],
                ],
                [
                    'h' => 'Clothes',
                    'list' => [
                        'Neutral colours: khaki, beige, olive. Avoid dark blue and black, which attract tsetse flies.',
                        'Layers: mornings on the crater rim can be cold, afternoons hot.',
                        'A warm fleece or light down jacket.',
                        'A wide-brim hat and sunglasses.',
                        'Comfortable closed shoes and sandals for camp.',
                    ],
                ],
                [
                    'h' => 'Gear',
                    'list' => [
                        'Binoculars, one pair per person if you can.',
                        'Camera with a zoom lens, spare batteries and memory cards.',
                        'A torch or head torch for camp at night.',
                        'Universal adapter: Tanzania uses the UK-style three-pin plug.',
                    ],
                ],
                [
                    'h' => 'Health',
                    'list' => [
                        'Sunscreen and insect repellent.',
                        'Your malaria tablets and any personal medicine.',
                        'A copy of your yellow fever certificate if you need one.',
                    ],
                ],
                [
                    'h' => 'The thing everyone forgets',
                    'p' => [
                        'A buff or light scarf. The roads are dusty, and when the roof is up you will be glad to have something over your nose and mouth.',
                    ],
                ],
            ],
            'tip' => 'Pack half the clothes you planned. Most lodges and camps can do your laundry.',
        ],
        [
            'slug' => 'big-five-in-tanzania',
            'title' => 'Where to see the Big Five in Tanzania',
            'date' => '2026-09-15',
            'category' => 'Wildlife & parks',
            'author' => 'emmanuel',
            'excerpt' => 'Lion, leopard, elephant, buffalo and rhino. Which parks give you the best chance, and how guides find them.',
            'image' => 'Leopard resting on a branch of a sausage tree',
            'tone' => 'dusk',
            'popular' => true,
            'more' => [
                'label' => 'Serengeti safaris',
                'q' => 'park=Serengeti',
            ],
            'tours' => ['classic-northern-circuit', 'photography-safari', 'ngorongoro-tarangire-2-days'],
            'body' => [
                [
                    'h' => 'What are the Big Five?',
                    'p' => [
                        'The name comes from old hunting days: lion, leopard, elephant, buffalo and rhino were the five most dangerous animals to track on foot. Today we only shoot them with cameras.',
                    ],
                ],
                [
                    'h' => 'Lion and buffalo: almost everywhere',
                    'p' => [
                        'The Serengeti has one of the largest lion populations in Africa, and buffalo herds are common in every park on the northern circuit.',
                    ],
                ],
                [
                    'h' => 'Elephant: Tarangire',
                    'p' => [
                        'In the dry season Tarangire is full of elephants, sometimes hundreds along the river under the baobab trees.',
                    ],
                ],
                [
                    'h' => 'Leopard: central Serengeti',
                    'p' => [
                        'Leopards are shy. Around Seronera we check the sausage and acacia trees along the rivers, where they rest during the day and hide their kills.',
                    ],
                ],
                [
                    'h' => 'Rhino: Ngorongoro Crater',
                    'p' => [
                        'The black rhino is the hardest. The Ngorongoro Crater is the best place in Tanzania to see one, usually from a distance, so bring binoculars.',
                    ],
                ],
                [
                    'h' => 'Best route for all five',
                    'list' => [
                        'Tarangire for elephants.',
                        'Serengeti (two or three nights) for lion, leopard and buffalo.',
                        'Ngorongoro Crater for rhino.',
                    ],
                ],
            ],
            'tip' => 'The Big Five is a fun list, but some of my best days were spent with a family of bat-eared foxes.',
        ],
        [
            'slug' => 'tanzania-safari-cost',
            'title' => 'How much does a Tanzania safari cost?',
            'date' => '2026-09-01',
            'category' => 'Planning & tips',
            'author' => 'joseph',
            'excerpt' => 'Camping, mid-range or luxury: what you pay per day, and where the money actually goes.',
            'image' => 'Dining tent set for dinner at a safari camp',
            'tone' => 'night',
            'popular' => true,
            'more' => null,
            'tours' => ['camping-safari-5-days', 'classic-northern-circuit', 'luxury-serengeti-fly-in'],
            'body' => [
                [
                    'h' => 'Rough prices per person per day',
                    'list' => [
                        'Camping: about $200 to $300.',
                        'Mid-range lodges and tented camps: about $350 to $550.',
                        'Luxury camps: $700 and up.',
                    ],
                    'p' => [
                        'These are for a private safari with two people sharing a car. Travel with more people and the cost per person goes down.',
                    ],
                ],
                [
                    'h' => 'Where the money goes',
                    'p' => [
                        'Park and conservation fees are a big part of every safari, and they are the same whether you camp or stay in luxury. They pay for rangers, roads and anti-poaching work.',
                        'The rest is your accommodation, the vehicle and fuel, your guide, meals and water.',
                    ],
                ],
                [
                    'h' => 'What is usually included',
                    'list' => [
                        'Park fees, vehicle, fuel and a private guide.',
                        'Accommodation and all meals on safari.',
                        'Drinking water in the car.',
                        'Airport transfers.',
                    ],
                ],
                [
                    'h' => 'What is usually not included',
                    'list' => [
                        'International flights and visa.',
                        'Tips for your guide and camp staff.',
                        'Drinks at the lodge and optional activities like the balloon flight.',
                    ],
                ],
            ],
            'tip' => 'The cheapest quote is often missing park fees. Always ask what is included.',
        ],
        [
            'slug' => 'mara-river-crossing-explained',
            'title' => 'How a Mara River crossing really happens',
            'date' => '2026-08-14',
            'category' => 'Great Migration',
            'author' => 'joseph',
            'excerpt' => 'Hours of waiting, three minutes of chaos. What we watch for.',
            'image' => 'Wildebeest jumping into the Mara River',
            'tone' => 'dusk',
            'popular' => true,
            'more' => [
                'label' => 'Serengeti safaris',
                'q' => 'park=Serengeti',
            ],
            'tours' => ['great-migration-river-crossings', 'luxury-serengeti-fly-in'],
            'body' => [
                [
                    'h' => 'The waiting',
                    'p' => [
                        'The herds gather on the bank, sometimes for hours, sometimes for days. They walk to the water, walk back, and walk to the water again. Nobody can promise you a crossing.',
                    ],
                ],
                [
                    'h' => 'What we watch for',
                    'list' => [
                        'Zebras at the front: they often lead.',
                        'A narrow line of animals moving to the edge, not a wide crowd.',
                        'Dust rising as the herd behind starts pushing.',
                    ],
                ],
                [
                    'h' => 'The three minutes',
                    'p' => [
                        'Then one animal jumps, and thousands follow. Crocodiles wait in the river, lions sometimes wait on the other side. It is loud, fast and over before you know it.',
                    ],
                ],
                [
                    'h' => 'How to give yourself the best chance',
                    'p' => [
                        'Stay at least three nights near the river between July and October, take a packed lunch so you do not have to leave, and choose a guide who will wait with you.',
                    ],
                ],
            ],
            'tip' => 'Switch off the engine and stay quiet. Animals at the edge turn back at the smallest noise.',
        ],
        [
            'slug' => 'ngorongoro-crater-guide',
            'title' => 'Ngorongoro Crater: everything you need to know',
            'date' => '2026-07-28',
            'category' => 'Wildlife & parks',
            'author' => 'elisha',
            'excerpt' => 'An old volcano full of animals. When to go down, where to stay and what you are likely to see.',
            'image' => 'View from the rim down into the Ngorongoro Crater',
            'tone' => 'grass',
            'popular' => false,
            'more' => [
                'label' => 'Ngorongoro safaris',
                'q' => 'park=Ngorongoro',
            ],
            'tours' => ['ngorongoro-crater-day-trip', 'ngorongoro-tarangire-2-days', 'camping-safari-3-days'],
            'body' => [
                [
                    'h' => 'What is the crater?',
                    'p' => [
                        'A volcano that collapsed millions of years ago and left a huge bowl about 20km across with walls around 600 metres high. Inside there is grassland, a soda lake, swamps and forest, and animals that live there all year.',
                    ],
                ],
                [
                    'h' => 'What you will see',
                    'p' => [
                        'Lions, hyenas, buffalo, zebras, wildebeest, hippos in the pools, flamingos on the lake and, if you are lucky, black rhino. It is one of the easiest places in Africa to see a lot in one day.',
                    ],
                ],
                [
                    'h' => 'How a crater day works',
                    'p' => [
                        'Vehicles can spend a limited number of hours on the crater floor, so we go down early, before the other cars, and have a picnic lunch by the hippo pool.',
                    ],
                ],
                [
                    'h' => 'Where to stay',
                    'list' => [
                        'On the crater rim: amazing views, cold nights, first in line in the morning.',
                        'In Karatu: cheaper, warmer, about 45 minutes from the gate.',
                    ],
                ],
            ],
            'tip' => 'Bring a warm jacket. At 6am on the rim it can feel like Europe in autumn.',
        ],
        [
            'slug' => 'kilimanjaro-best-time-and-routes',
            'title' => 'Climbing Kilimanjaro: best time, routes and how to reach the top',
            'date' => '2026-07-10',
            'category' => 'Kilimanjaro',
            'author' => 'godfrey',
            'excerpt' => 'Pole pole is not a slogan. It is how you reach 5,895 metres.',
            'image' => 'Climbers walking above the clouds toward Kilimanjaro summit',
            'tone' => 'night',
            'popular' => false,
            'more' => [
                'label' => 'Kilimanjaro climbs',
                'q' => 'style=Kilimanjaro',
            ],
            'tours' => ['kilimanjaro-machame-7-days', 'materuni-waterfalls-coffee-tour'],
            'body' => [
                [
                    'h' => 'When to climb',
                    'p' => [
                        'The best months are January to early March and June to October, when it is dry. You can climb in the rains, but the paths are muddy and the views often hidden.',
                    ],
                ],
                [
                    'h' => 'Which route?',
                    'list' => [
                        'Machame: beautiful and varied, our most popular route.',
                        'Lemosho: quieter, longer and excellent for acclimatisation.',
                        'Marangu: huts instead of tents, but fewer days to adjust.',
                        'Rongai: from the north, drier and quieter.',
                    ],
                ],
                [
                    'h' => 'Why more days means more success',
                    'p' => [
                        'Altitude, not fitness, is why people turn back. Seven or eight days gives your body time to adjust. Climb high, sleep low, drink a lot and walk slowly.',
                    ],
                ],
                [
                    'h' => 'How to train',
                    'p' => [
                        'Walk. Long days on hills with a small backpack, two or three times a week for two months, are better than running in a gym.',
                    ],
                ],
            ],
            'tip' => 'On summit night, look only at the boots in front of you. The top comes faster than you think.',
        ],
        [
            'slug' => 'swahili-for-safari',
            'title' => 'Swahili for safari: 20 words that make people smile',
            'date' => '2026-06-22',
            'category' => 'Culture & Swahili',
            'author' => 'neema',
            'excerpt' => 'You do not need much. A few words and our team will treat you like family.',
            'image' => 'Guide laughing with guests beside the car',
            'tone' => 'sand',
            'popular' => false,
            'more' => null,
            'tours' => ['family-safari', 'safari-and-zanzibar'],
            'body' => [
                [
                    'h' => 'Greetings',
                    'list' => [
                        'Jambo / Mambo: hello (Mambo is the casual one, answer “Poa”).',
                        'Habari za asubuhi?: good morning, how are you? Answer “Nzuri”.',
                        'Karibu: welcome. You will hear it everywhere.',
                        'Asante sana: thank you very much.',
                        'Kwaheri: goodbye. Lala salama: sleep well.',
                    ],
                ],
                [
                    'h' => 'On the road',
                    'list' => [
                        'Pole pole: slowly, slowly.',
                        'Twende: let’s go.',
                        'Ndiyo / Hapana: yes / no.',
                        'Maji: water. Chakula: food.',
                    ],
                ],
                [
                    'h' => 'The animals',
                    'list' => [
                        'Simba: lion. Chui: leopard. Duma: cheetah.',
                        'Tembo: elephant. Twiga: giraffe. Kiboko: hippo.',
                        'Nyati: buffalo. Kifaru: rhino. Pundamilia: zebra.',
                    ],
                ],
                [
                    'h' => 'A note on “Hakuna matata”',
                    'p' => [
                        'It really means “no problem”, and people do use it, but usually with a smile because they know where you heard it.',
                    ],
                ],
            ],
            'tip' => 'Try “Asante sana” at dinner. Our cooks will remember you for the rest of the trip.',
        ],
        [
            'slug' => 'tanzania-visa-and-safety',
            'title' => 'Tanzania visa, health and safety: a simple checklist',
            'date' => '2026-06-05',
            'category' => 'Planning & tips',
            'author' => 'neema',
            'excerpt' => 'Visa, vaccines, money and safety on safari, explained without the panic.',
            'image' => 'Passport and safari map on a lodge table',
            'tone' => 'sand',
            'popular' => false,
            'more' => null,
            'tours' => ['classic-northern-circuit', 'safari-and-zanzibar'],
            'body' => [
                [
                    'h' => 'Visa',
                    'p' => [
                        'Most visitors need a visa. Apply online on the official Tanzania immigration e-visa website a few weeks before you travel, and check the current rules for your passport there. Avoid agents that charge extra.',
                    ],
                ],
                [
                    'h' => 'Health',
                    'list' => [
                        'Talk to a travel clinic six to eight weeks before you go.',
                        'Malaria tablets are recommended for most of the country.',
                        'A yellow fever certificate is needed if you arrive from, or via, a country with yellow fever.',
                        'Get travel insurance that covers medical evacuation.',
                    ],
                ],
                [
                    'h' => 'Money',
                    'p' => [
                        'US dollars are widely accepted. Bring clean notes printed after 2009, as older ones are often refused. Cards work in larger lodges and in town.',
                    ],
                ],
                [
                    'h' => 'Safety on safari',
                    'p' => [
                        'Tanzania is a calm and friendly country. In the parks, the rules are simple: stay in the car unless your guide says it is safe, and never walk alone at camp after dark. Ask for an escort.',
                    ],
                ],
            ],
            'tip' => 'Keep a photo of your passport and insurance on your phone and in your email.',
        ],
        [
            'slug' => 'day-trips-from-arusha',
            'title' => 'The best day trips from Arusha',
            'date' => '2026-05-20',
            'category' => 'Day trips',
            'author' => 'godfrey',
            'excerpt' => 'One free day before or after your safari? Waterfalls, coffee, canoes and a crater.',
            'image' => 'Waterfall in the green hills of Materuni',
            'tone' => 'grass',
            'popular' => false,
            'more' => [
                'label' => 'Day trips',
                'q' => 'style=Day+trip',
            ],
            'tours' => ['arusha-national-park-day-trip', 'materuni-waterfalls-coffee-tour', 'ngorongoro-crater-day-trip'],
            'body' => [
                [
                    'h' => 'Arusha National Park',
                    'p' => [
                        'Only 40 minutes from town. Giraffes, buffalo, colobus monkeys and a walking safari with an armed ranger. On a clear day Mount Meru and Kilimanjaro are both in view.',
                    ],
                ],
                [
                    'h' => 'Materuni waterfalls and coffee',
                    'p' => [
                        'A walk through Chagga farms to a high waterfall, then a coffee tour where you roast, grind and drink your own cup.',
                    ],
                ],
                [
                    'h' => 'Ngorongoro Crater in one day',
                    'p' => [
                        'Long but possible. We leave very early and are back in Arusha in the evening, with a full game drive on the crater floor in between.',
                    ],
                ],
                [
                    'h' => 'Other ideas',
                    'list' => [
                        'Hot springs at Chemka (Kikuletwa): clear water under fig trees.',
                        'A walk around Arusha’s markets with a local guide.',
                        'Canoeing on the Momella lakes.',
                    ],
                ],
            ],
            'tip' => 'A day trip on your first day is the best cure for jet lag.',
        ],
    ],
];
