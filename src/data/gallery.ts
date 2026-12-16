// Picha za Gallery. Picha halisi zikifika: ziweke kwenye /public/images/gallery/
// kisha jaza `src`, mfano src: '/images/gallery/lion-seronera.jpg'.
// Mpaka hapo, kila picha inaonyesha placeholder yenye maelezo (alt).
export type GalleryCat = 'Wildlife' | 'Great Migration' | 'Landscapes' | 'Camps & lodges' | 'People & culture' | 'Kilimanjaro';

export type GalleryPhoto = {
  alt: string;
  cat: GalleryCat;
  place: string;
  tone: 'sand' | 'dusk' | 'grass' | 'night';
  ratio: string; // '4/5' wima, '4/3' mlalo, '1/1' mraba
  src?: string;
};

export const galleryCats: GalleryCat[] = ['Wildlife', 'Great Migration', 'Landscapes', 'Camps & lodges', 'People & culture', 'Kilimanjaro'];

export const gallery: GalleryPhoto[] = [
  { alt: 'Male lion resting on a kopje at sunset', cat: 'Wildlife', place: 'Serengeti', tone: 'dusk', ratio: '4/5' },
  { alt: 'Wildebeest crossing the Mara River', cat: 'Great Migration', place: 'Northern Serengeti', tone: 'sand', ratio: '4/3' },
  { alt: 'Lone acacia on the Serengeti plains at golden hour', cat: 'Landscapes', place: 'Serengeti', tone: 'dusk', ratio: '4/3' },
  { alt: 'Elephant family walking past a giant baobab tree', cat: 'Wildlife', place: 'Tarangire', tone: 'grass', ratio: '1/1' },
  { alt: 'Leopard in a sausage tree', cat: 'Wildlife', place: 'Seronera', tone: 'grass', ratio: '4/5' },
  { alt: 'Tented camp lit by lanterns under the stars', cat: 'Camps & lodges', place: 'Central Serengeti', tone: 'night', ratio: '4/3' },
  { alt: 'Maasai warriors walking across the crater highlands', cat: 'People & culture', place: 'Ngorongoro', tone: 'sand', ratio: '4/5' },
  { alt: 'Climbers walking above the clouds at sunrise, Kibo glacier behind', cat: 'Kilimanjaro', place: 'Kilimanjaro', tone: 'dusk', ratio: '4/3' },
  { alt: 'Wildebeest calf standing for the first time', cat: 'Great Migration', place: 'Ndutu', tone: 'grass', ratio: '1/1' },
  { alt: 'Black rhino on the crater floor', cat: 'Wildlife', place: 'Ngorongoro Crater', tone: 'sand', ratio: '4/3' },
  { alt: 'Flamingos on Lake Manyara below the Rift Valley escarpment', cat: 'Landscapes', place: 'Lake Manyara', tone: 'dusk', ratio: '4/5' },
  { alt: 'Guide pointing out a lion to guests from the vehicle', cat: 'People & culture', place: 'Serengeti', tone: 'sand', ratio: '4/3' },
  { alt: 'Cheetah mother with cubs on a termite mound', cat: 'Wildlife', place: 'Ndutu', tone: 'sand', ratio: '4/5' },
  { alt: 'Luxury tent veranda overlooking the plains at sunrise', cat: 'Camps & lodges', place: 'Northern Serengeti', tone: 'dusk', ratio: '1/1' },
  { alt: 'Zebra herd in a dust storm', cat: 'Great Migration', place: 'Central Serengeti', tone: 'sand', ratio: '4/3' },
  { alt: 'Chagga family roasting coffee over a fire', cat: 'People & culture', place: 'Materuni', tone: 'grass', ratio: '4/5' },
  { alt: 'Tents on the Shira Plateau with Kibo peak behind', cat: 'Kilimanjaro', place: 'Shira Plateau', tone: 'night', ratio: '4/5' },
  { alt: 'Ngorongoro Crater rim at dawn with mist on the floor', cat: 'Landscapes', place: 'Ngorongoro', tone: 'grass', ratio: '4/3' },
  { alt: 'Giraffe in front of Mount Meru, morning light', cat: 'Wildlife', place: 'Arusha National Park', tone: 'sand', ratio: '4/5' },
  { alt: 'Hot-air balloon over the plains at sunrise', cat: 'Landscapes', place: 'Serengeti', tone: 'dusk', ratio: '1/1' },
  { alt: 'Dinner table set in the bush by firelight', cat: 'Camps & lodges', place: 'Tarangire', tone: 'night', ratio: '4/3' },
  { alt: 'Guests celebrating on Uhuru Peak', cat: 'Kilimanjaro', place: 'Uhuru Peak', tone: 'sand', ratio: '4/3' },
  { alt: 'Crocodile waiting at the river crossing', cat: 'Great Migration', place: 'Mara River', tone: 'grass', ratio: '4/5' },
  { alt: 'Children waving from a village by the road', cat: 'People & culture', place: 'Mto wa Mbu', tone: 'sand', ratio: '1/1' },
];
