<?php
/**
 * SAMPLE package details (temporary data store), keyed by package id.
 *
 * Stands in for these database tables until Phase 8:
 *   'days'       -> itinerary_days  (day_number comes from the order: first = Day 1)
 *   'activities' -> activities      (name, description, start_time, location;
 *                                    sort_order comes from the order in the list)
 *
 * Not in the database yet (to be added in Phase 8):
 *   'overview', 'included', 'not_included' -> columns/tables for package content
 *   'gallery' -> extra photos from assets/images/destinations/ (main photo = package image)
 *
 * Itinerary customisation rules (Phase 6), also to become columns in Phase 8:
 *   day 'base'       -> where the traveller spends that day; movable activities can only
 *                       move to another day with the same base (no boating in Chitwan)
 *   day 'free_from'  -> on arrival days: moved activities must start at or after this time
 *   day 'free_until' -> on departure days: moved activities must start before this time
 *   activity 'fixed' -> true = set by the tour operator (transport, check-in, trek stages);
 *                       it cannot be moved. Becomes activities.is_movable = 0.
 */

return [

    // 1. Pokhara Lakeside Getaway (3 days)
    1 => [
        'overview' => 'Relax by the shores of Phewa Lake with the Annapurna range as your backdrop. Watch the sunrise from Sarangkot, paddle a traditional boat to Tal Barahi Temple and hike up to the World Peace Pagoda. Perfect for couples, families and first-time visitors to Nepal.',
        'gallery' => [
            ['file' => 'sarangkot.jpg', 'alt' => 'Sunrise over the Annapurna range from Sarangkot'],
        ],
        'included' => ['2 nights lakeside hotel', 'Tourist bus transport', 'English-speaking guide', 'Daily breakfast', 'Boating and entry fees'],
        'not_included' => ['Flights', 'Lunch and dinner', 'Personal expenses', 'Travel insurance'],
        'days' => [
            [
                'title' => 'Kathmandu to Pokhara',
                'base' => 'Pokhara',
                'free_from' => '15:00',
                'description' => 'Travel west to the lake city and settle in at Lakeside.',
                'activities' => [
                    ['fixed' => true, 'start_time' => '07:30', 'name' => 'Tourist bus to Pokhara', 'description' => 'Scenic 7-hour drive along the Trishuli River.', 'location' => 'Kathmandu'],
                    ['fixed' => true, 'start_time' => '15:00', 'name' => 'Hotel check-in', 'description' => 'Lakeside hotel with mountain views.', 'location' => 'Lakeside, Pokhara'],
                    ['start_time' => '17:00', 'name' => 'Phewa Lake boating', 'description' => 'Sunset boat ride to Tal Barahi Temple.', 'location' => 'Phewa Lake'],
                ],
            ],
            [
                'title' => 'Sarangkot Sunrise & Peace Pagoda',
                'base' => 'Pokhara',
                'description' => 'An early start for the mountains, then a hike above the lake.',
                'activities' => [
                    ['start_time' => '05:00', 'name' => 'Sarangkot sunrise', 'description' => 'Drive up to watch the sun rise over Annapurna and Machhapuchhre.', 'location' => 'Sarangkot'],
                    ['start_time' => '10:00', 'name' => 'World Peace Pagoda hike', 'description' => 'Short hike to the white stupa above Phewa Lake.', 'location' => 'Anadu Hill'],
                    ['start_time' => '15:00', 'name' => 'Free time in Lakeside', 'description' => 'Cafés, shops and the lakeside path.', 'location' => 'Lakeside, Pokhara'],
                ],
            ],
            [
                'title' => 'Davis Falls & Departure',
                'base' => 'Pokhara',
                'free_until' => '14:00',
                'description' => 'Waterfalls and caves in the morning before the drive back.',
                'activities' => [
                    ['start_time' => '08:30', 'name' => 'Davis Falls and Gupteshwor Cave', 'description' => 'A waterfall that disappears underground, and the cave beneath it.', 'location' => 'Chhorepatan'],
                    ['start_time' => '11:00', 'name' => 'International Mountain Museum', 'description' => 'The history of Himalayan climbing and mountain cultures.', 'location' => 'Ratopahiro, Pokhara'],
                    ['fixed' => true, 'start_time' => '14:00', 'name' => 'Tourist bus to Kathmandu', 'description' => 'Return drive, arriving in the evening.', 'location' => 'Pokhara'],
                ],
            ],
        ],
    ],

    // 2. Chitwan Jungle Safari (2 days)
    2 => [
        'overview' => 'Head into the lowland forests of Chitwan National Park, home to one-horned rhinos, crocodiles and hundreds of bird species. Explore by jeep and dugout canoe, and spend the evening with the Tharu community in Sauraha.',
        'gallery' => [],
        'included' => ['1 night jungle lodge', 'All meals', 'National park entry fees', 'Jeep safari and canoe ride', 'Naturalist guide', 'Tourist bus transport'],
        'not_included' => ['Flights', 'Drinks', 'Tips', 'Travel insurance'],
        'days' => [
            [
                'title' => 'Arrival & Tharu Culture',
                'base' => 'Chitwan',
                'free_from' => '13:00',
                'description' => 'Drive to Sauraha and meet the local Tharu community.',
                'activities' => [
                    ['fixed' => true, 'start_time' => '07:00', 'name' => 'Tourist bus to Sauraha', 'description' => 'About 5 hours from Kathmandu.', 'location' => 'Kathmandu'],
                    ['fixed' => true, 'start_time' => '13:00', 'name' => 'Lodge check-in and lunch', 'description' => 'Jungle lodge at the edge of the national park.', 'location' => 'Sauraha'],
                    ['start_time' => '16:00', 'name' => 'Tharu village walk', 'description' => 'Mud-walled houses and daily life in a Tharu village.', 'location' => 'Sauraha'],
                    ['start_time' => '19:00', 'name' => 'Tharu cultural dance', 'description' => 'Traditional stick dance performed by local youth.', 'location' => 'Sauraha'],
                ],
            ],
            [
                'title' => 'Jungle Safari & Departure',
                'base' => 'Chitwan',
                'free_until' => '13:30',
                'description' => 'River and jungle in the morning, then the drive back.',
                'activities' => [
                    ['start_time' => '06:30', 'name' => 'Canoe ride on the Rapti River', 'description' => 'Look for crocodiles and kingfishers from a dugout canoe.', 'location' => 'Rapti River'],
                    ['fixed' => true, 'start_time' => '08:30', 'name' => 'Jeep safari', 'description' => 'Four hours in the park looking for rhinos, deer and, with luck, a tiger.', 'location' => 'Chitwan National Park'],
                    ['fixed' => true, 'start_time' => '13:30', 'name' => 'Tourist bus to Kathmandu', 'description' => 'Return drive, arriving in the evening.', 'location' => 'Sauraha'],
                ],
            ],
        ],
    ],

    // 3. Kathmandu Heritage Tour (2 days)
    3 => [
        'overview' => 'Discover six UNESCO World Heritage monuments in two days with a licensed local guide: royal palaces, the Monkey Temple, Pashupatinath on the Bagmati River and the great stupa of Boudhanath.',
        'gallery' => [],
        'included' => ['1 night hotel in Thamel', 'Daily breakfast', 'Private car with driver', 'Licensed heritage guide', 'Monument entry fees'],
        'not_included' => ['Lunch and dinner', 'Flights', 'Personal expenses', 'Travel insurance'],
        'days' => [
            [
                'title' => 'Durbar Square & Swayambhunath',
                'base' => 'Kathmandu',
                'description' => 'The old royal palace and the hilltop Monkey Temple.',
                'activities' => [
                    ['start_time' => '09:00', 'name' => 'Kathmandu Durbar Square', 'description' => 'Palaces, temples and the house of the Kumari, the living goddess.', 'location' => 'Basantapur'],
                    ['start_time' => '13:00', 'name' => 'Swayambhunath (Monkey Temple)', 'description' => 'Climb the stone steps to the stupa with views over the valley.', 'location' => 'Swayambhu'],
                    ['start_time' => '16:30', 'name' => 'Evening walk in Thamel', 'description' => 'Guide-led walk through the old trading streets of Asan.', 'location' => 'Thamel'],
                ],
            ],
            [
                'title' => 'Pashupatinath, Boudhanath & Patan',
                'base' => 'Kathmandu',
                'description' => 'Hindu and Buddhist holy sites, then the city of fine arts.',
                'activities' => [
                    ['start_time' => '09:00', 'name' => 'Pashupatinath Temple', 'description' => 'Nepal\'s most sacred Hindu temple on the Bagmati River.', 'location' => 'Gaushala'],
                    ['start_time' => '11:30', 'name' => 'Boudhanath Stupa', 'description' => 'One of the largest stupas in the world, at the heart of Tibetan culture in Nepal.', 'location' => 'Boudha'],
                    ['start_time' => '14:30', 'name' => 'Patan Durbar Square', 'description' => 'Newari temples, courtyards and the Patan Museum.', 'location' => 'Lalitpur'],
                ],
            ],
        ],
    ],

    // 4. Everest Base Camp Trek (12 days)
    4 => [
        'overview' => 'The classic Himalayan trek: fly into Lukla, follow the Dudh Koshi valley to Namche Bazaar and climb steadily through Sherpa villages to Everest Base Camp and the viewpoint of Kala Patthar. Two acclimatisation days are built in for safety.',
        'gallery' => [],
        'included' => ['Return flights Kathmandu–Lukla', 'Teahouse accommodation', 'All meals on the trek', 'Licensed trekking guide and porter', 'Sagarmatha National Park and local permits'],
        'not_included' => ['International flights', 'Travel insurance with rescue cover', 'Drinks and hot showers', 'Tips for guide and porter'],
        'days' => [
            [
                'title' => 'Fly to Lukla, trek to Phakding',
                'base' => 'Phakding',
                'description' => 'A short mountain flight and an easy first walk.',
                'activities' => [
                    ['fixed' => true, 'start_time' => '06:30', 'name' => 'Flight to Lukla', 'description' => 'Thirty-minute flight to Tenzing-Hillary Airport.', 'location' => 'Kathmandu'],
                    ['fixed' => true, 'start_time' => '09:00', 'name' => 'Trek to Phakding', 'description' => 'About 3 hours downhill along the Dudh Koshi River.', 'location' => 'Phakding'],
                ],
            ],
            [
                'title' => 'Trek to Namche Bazaar',
                'base' => 'Namche Bazaar',
                'description' => 'Suspension bridges and the first view of Everest.',
                'activities' => [
                    ['fixed' => true, 'start_time' => '07:30', 'name' => 'Trek to Namche Bazaar', 'description' => 'Cross the Hillary Bridge and climb to the Sherpa capital (6 hours).', 'location' => 'Namche Bazaar'],
                ],
            ],
            [
                'title' => 'Acclimatisation in Namche',
                'base' => 'Namche Bazaar',
                'description' => 'A rest day with a short hike to help your body adjust.',
                'activities' => [
                    ['fixed' => true, 'start_time' => '08:00', 'name' => 'Hike to Everest View Hotel', 'description' => 'Climb high, sleep low: views of Everest, Lhotse and Ama Dablam.', 'location' => 'Syangboche'],
                    ['fixed' => true, 'start_time' => '14:00', 'name' => 'Sherpa Culture Museum', 'description' => 'Learn about Sherpa life and mountaineering history.', 'location' => 'Namche Bazaar'],
                ],
            ],
            [
                'title' => 'Trek to Tengboche',
                'base' => 'Tengboche',
                'description' => 'Up through rhododendron forest to the famous monastery.',
                'activities' => [
                    ['fixed' => true, 'start_time' => '07:30', 'name' => 'Trek to Tengboche', 'description' => 'About 5 hours with a steep final climb.', 'location' => 'Tengboche'],
                    ['fixed' => true, 'start_time' => '15:00', 'name' => 'Tengboche Monastery prayers', 'description' => 'Join the monks\' afternoon prayer ceremony.', 'location' => 'Tengboche'],
                ],
            ],
            [
                'title' => 'Trek to Dingboche',
                'base' => 'Dingboche',
                'description' => 'Above the tree line into the Imja valley.',
                'activities' => [
                    ['fixed' => true, 'start_time' => '07:30', 'name' => 'Trek to Dingboche', 'description' => 'About 5 hours past Pangboche village.', 'location' => 'Dingboche'],
                ],
            ],
            [
                'title' => 'Acclimatisation in Dingboche',
                'base' => 'Dingboche',
                'description' => 'A second rest day before the high section.',
                'activities' => [
                    ['fixed' => true, 'start_time' => '08:00', 'name' => 'Nangkartshang viewpoint hike', 'description' => 'Hike to about 5,000 m with views of Makalu, then return to rest.', 'location' => 'Dingboche'],
                ],
            ],
            [
                'title' => 'Trek to Lobuche',
                'base' => 'Lobuche',
                'description' => 'Past the climbers\' memorials at Thukla Pass.',
                'activities' => [
                    ['fixed' => true, 'start_time' => '07:30', 'name' => 'Trek to Lobuche', 'description' => 'About 5 hours along the Khumbu Glacier moraine.', 'location' => 'Lobuche'],
                ],
            ],
            [
                'title' => 'Everest Base Camp',
                'base' => 'Gorak Shep',
                'description' => 'The big day: reach the foot of the world\'s highest mountain.',
                'activities' => [
                    ['fixed' => true, 'start_time' => '06:30', 'name' => 'Trek to Gorak Shep', 'description' => 'Three hours to the last teahouse settlement.', 'location' => 'Gorak Shep'],
                    ['fixed' => true, 'start_time' => '12:30', 'name' => 'Everest Base Camp', 'description' => 'Walk along the glacier to base camp (5,364 m) and back.', 'location' => 'Everest Base Camp'],
                ],
            ],
            [
                'title' => 'Kala Patthar & descent to Pheriche',
                'base' => 'Pheriche',
                'description' => 'Sunrise on Everest, then down to thicker air.',
                'activities' => [
                    ['fixed' => true, 'start_time' => '04:30', 'name' => 'Kala Patthar sunrise', 'description' => 'Climb to 5,545 m for the best close-up view of Everest.', 'location' => 'Kala Patthar'],
                    ['fixed' => true, 'start_time' => '10:00', 'name' => 'Descend to Pheriche', 'description' => 'About 5 hours downhill.', 'location' => 'Pheriche'],
                ],
            ],
            [
                'title' => 'Trek to Namche Bazaar',
                'base' => 'Namche Bazaar',
                'description' => 'A long but easier day back down the valley.',
                'activities' => [
                    ['fixed' => true, 'start_time' => '07:30', 'name' => 'Trek to Namche Bazaar', 'description' => 'About 7 hours via Tengboche.', 'location' => 'Namche Bazaar'],
                ],
            ],
            [
                'title' => 'Trek to Lukla',
                'base' => 'Lukla',
                'description' => 'The last day on foot.',
                'activities' => [
                    ['fixed' => true, 'start_time' => '07:30', 'name' => 'Trek to Lukla', 'description' => 'About 7 hours back along the Dudh Koshi.', 'location' => 'Lukla'],
                    ['fixed' => true, 'start_time' => '19:00', 'name' => 'Farewell dinner with the crew', 'description' => 'Celebrate the trek with your guide and porter.', 'location' => 'Lukla'],
                ],
            ],
            [
                'title' => 'Fly back to Kathmandu',
                'base' => 'Lukla',
                'description' => 'Morning flight out of the mountains.',
                'activities' => [
                    ['fixed' => true, 'start_time' => '07:00', 'name' => 'Flight to Kathmandu', 'description' => 'Flights can be delayed by mountain weather; keep a spare day before flying home.', 'location' => 'Lukla'],
                ],
            ],
        ],
    ],

    // 5. Lumbini Peace Pilgrimage (2 days)
    5 => [
        'overview' => 'Visit Lumbini, the birthplace of Siddhartha Gautama, the Buddha. See the Maya Devi Temple and Ashoka Pillar, then cycle through the monastic zone where countries from around the world have built their own temples.',
        'gallery' => [],
        'included' => ['1 night hotel in Lumbini', 'Daily breakfast', 'Local guide', 'Bicycle hire', 'Entry fees'],
        'not_included' => ['Transport to Lumbini', 'Lunch and dinner', 'Personal expenses', 'Travel insurance'],
        'days' => [
            [
                'title' => 'Maya Devi Temple & Sacred Garden',
                'base' => 'Lumbini',
                'free_from' => '12:00',
                'description' => 'The exact place where the Buddha is believed to have been born.',
                'activities' => [
                    ['fixed' => true, 'start_time' => '12:00', 'name' => 'Hotel check-in', 'description' => 'Meet your guide in Lumbini.', 'location' => 'Lumbini'],
                    ['start_time' => '14:00', 'name' => 'Maya Devi Temple', 'description' => 'The marker stone of the Buddha\'s birthplace.', 'location' => 'Sacred Garden'],
                    ['start_time' => '15:30', 'name' => 'Ashoka Pillar and Puskarini Pond', 'description' => 'Emperor Ashoka\'s pillar from 249 BC and the sacred pond.', 'location' => 'Sacred Garden'],
                    ['start_time' => '18:00', 'name' => 'World Peace Flame', 'description' => 'Evening visit to the eternal flame for world peace.', 'location' => 'Lumbini'],
                ],
            ],
            [
                'title' => 'Monastic Zone by Bicycle',
                'base' => 'Lumbini',
                'free_until' => '14:00',
                'description' => 'Temples built by Buddhist communities from many countries.',
                'activities' => [
                    ['start_time' => '07:30', 'name' => 'Monastery cycling tour', 'description' => 'Chinese, Thai, Myanmar, German and Korean monasteries.', 'location' => 'Monastic Zone'],
                    ['start_time' => '11:30', 'name' => 'Lumbini Museum', 'description' => 'Ancient coins, sculptures and religious texts.', 'location' => 'Lumbini'],
                    ['fixed' => true, 'start_time' => '14:00', 'name' => 'Departure', 'description' => 'Tour ends after lunch.', 'location' => 'Lumbini'],
                ],
            ],
        ],
    ],

    // 6. Upper Mustang Adventure (10 days)
    6 => [
        'overview' => 'Trek into the former Kingdom of Lo, a high desert behind the Annapurnas that was closed to foreigners until 1992. Red cliffs, ancient cave dwellings and Tibetan-style villages lead to the walled city of Lo Manthang.',
        'gallery' => [],
        'included' => ['Return flights Pokhara–Jomsom', 'Upper Mustang restricted area permit', 'Teahouse accommodation', 'All meals on the trek', 'Licensed guide and porter', 'Jeep from Lo Manthang to Jomsom'],
        'not_included' => ['Hotel in Pokhara', 'Travel insurance with rescue cover', 'Drinks', 'Tips for guide and porter'],
        'days' => [
            [
                'title' => 'Fly to Jomsom, trek to Kagbeni',
                'base' => 'Kagbeni',
                'description' => 'Into the Kali Gandaki valley and the gateway to Mustang.',
                'activities' => [
                    ['fixed' => true, 'start_time' => '07:00', 'name' => 'Flight to Jomsom', 'description' => 'Twenty-minute flight between Dhaulagiri and Annapurna.', 'location' => 'Pokhara'],
                    ['fixed' => true, 'start_time' => '09:30', 'name' => 'Trek to Kagbeni', 'description' => 'About 3 hours along the windy riverbed.', 'location' => 'Kagbeni'],
                ],
            ],
            [
                'title' => 'Trek to Chele',
                'base' => 'Chele',
                'description' => 'Permit check and the start of the restricted area.',
                'activities' => [
                    ['fixed' => true, 'start_time' => '07:30', 'name' => 'Trek to Chele', 'description' => 'About 6 hours past Tangbe village and its whitewashed houses.', 'location' => 'Chele'],
                ],
            ],
            [
                'title' => 'Trek to Syangboche',
                'base' => 'Syangboche',
                'description' => 'Over two passes with wide desert views.',
                'activities' => [
                    ['fixed' => true, 'start_time' => '07:30', 'name' => 'Trek to Syangboche', 'description' => 'About 6 hours crossing the Taklam La and Dajori La.', 'location' => 'Syangboche, Mustang'],
                ],
            ],
            [
                'title' => 'Trek to Ghami',
                'base' => 'Ghami',
                'description' => 'Past long mani walls and red chortens.',
                'activities' => [
                    ['fixed' => true, 'start_time' => '07:30', 'name' => 'Trek to Ghami', 'description' => 'About 5 hours to one of the largest villages in Lo.', 'location' => 'Ghami'],
                ],
            ],
            [
                'title' => 'Trek to Tsarang',
                'base' => 'Tsarang',
                'description' => 'The longest mani wall in Nepal.',
                'activities' => [
                    ['fixed' => true, 'start_time' => '07:30', 'name' => 'Trek to Tsarang', 'description' => 'About 5 hours to the old palace and monastery of Tsarang.', 'location' => 'Tsarang'],
                ],
            ],
            [
                'title' => 'Trek to Lo Manthang',
                'base' => 'Lo Manthang',
                'free_from' => '12:00',
                'description' => 'Reach the walled capital of the old kingdom.',
                'activities' => [
                    ['fixed' => true, 'start_time' => '07:30', 'name' => 'Trek to Lo Manthang', 'description' => 'About 4 hours over the Lo La pass.', 'location' => 'Lo Manthang'],
                ],
            ],
            [
                'title' => 'Explore Lo Manthang',
                'base' => 'Lo Manthang',
                'description' => 'Monasteries and the royal palace inside the city walls.',
                'activities' => [
                    ['start_time' => '09:00', 'name' => 'Jampa and Thubchen monasteries', 'description' => '15th-century monasteries with famous wall paintings.', 'location' => 'Lo Manthang'],
                    ['start_time' => '14:00', 'name' => 'Royal Palace and city walk', 'description' => 'The four-storey palace and narrow lanes of the walled city.', 'location' => 'Lo Manthang'],
                ],
            ],
            [
                'title' => 'Chhoser cave day trip',
                'base' => 'Lo Manthang',
                'description' => 'Ancient cliff dwellings north of Lo Manthang.',
                'activities' => [
                    ['start_time' => '08:00', 'name' => 'Jhong Cave', 'description' => 'A five-storey cave complex carved into the cliff.', 'location' => 'Chhoser'],
                    ['start_time' => '13:00', 'name' => 'Garphu and Nyphu monasteries', 'description' => 'Monasteries built into the rock face.', 'location' => 'Chhoser'],
                ],
            ],
            [
                'title' => 'Drive to Jomsom',
                'base' => 'Jomsom',
                'description' => 'A long jeep ride back down the Kali Gandaki.',
                'activities' => [
                    ['fixed' => true, 'start_time' => '07:00', 'name' => 'Jeep to Jomsom', 'description' => 'About 8 hours on a rough mountain road.', 'location' => 'Lo Manthang'],
                ],
            ],
            [
                'title' => 'Fly to Pokhara',
                'base' => 'Jomsom',
                'description' => 'Morning flight back to the lakes.',
                'activities' => [
                    ['fixed' => true, 'start_time' => '07:00', 'name' => 'Flight to Pokhara', 'description' => 'Flights only run in the calm morning air.', 'location' => 'Jomsom'],
                ],
            ],
        ],
    ],

    // 7. Sarangkot Sunrise & Paragliding (1 day)
    7 => [
        'overview' => 'Two of Pokhara\'s highlights in one morning: watch the first light hit Annapurna and Machhapuchhre from Sarangkot, then fly a tandem paraglider over Phewa Lake with a licensed pilot. Flights depend on the weather on the day.',
        'gallery' => [
            ['file' => 'pokhara.jpg', 'alt' => 'Boats on Phewa Lake, where the paragliding flight lands'],
        ],
        'included' => ['Hotel pick-up and drop-off in Pokhara', 'Breakfast at the viewpoint', 'Tandem paragliding flight with a licensed pilot', 'Safety equipment'],
        'not_included' => ['Hotel stay', 'Lunch', 'Flight photos and video', 'Travel insurance'],
        'days' => [
            [
                'title' => 'Sunrise and paragliding',
                'base' => 'Pokhara',
                'description' => 'An early start and a flight over the lake.',
                'activities' => [
                    ['fixed' => true, 'start_time' => '04:45', 'name' => 'Hotel pick-up', 'description' => 'Drive up to Sarangkot in the dark.', 'location' => 'Lakeside, Pokhara'],
                    ['fixed' => true, 'start_time' => '05:45', 'name' => 'Sunrise viewpoint', 'description' => 'Watch the Annapurna range turn pink and gold.', 'location' => 'Sarangkot'],
                    ['fixed' => true, 'start_time' => '07:30', 'name' => 'Breakfast with a view', 'description' => 'Breakfast at a café on the ridge.', 'location' => 'Sarangkot'],
                    ['fixed' => true, 'start_time' => '10:00', 'name' => 'Tandem paragliding', 'description' => 'About 30 minutes in the air, landing beside Phewa Lake.', 'location' => 'Sarangkot take-off'],
                    ['fixed' => true, 'start_time' => '11:00', 'name' => 'Drop-off at your hotel', 'description' => 'Back in Lakeside by late morning.', 'location' => 'Lakeside, Pokhara'],
                ],
            ],
        ],
    ],

    // 8. Chitwan Tharu Village Homestay (3 days)
    8 => [
        'overview' => 'Live with a Tharu family in a community homestay at the edge of Chitwan. Cook traditional food together, help on the farm, walk the community forest with a local guide and learn about Tharu history and dance.',
        'gallery' => [],
        'included' => ['2 nights family homestay', 'All meals', 'Local guide', 'Community forest walk', 'Cooking and cultural activities'],
        'not_included' => ['Transport to Chitwan', 'Drinks', 'Personal expenses', 'Travel insurance'],
        'days' => [
            [
                'title' => 'Welcome to the village',
                'base' => 'Chitwan',
                'free_from' => '13:00',
                'description' => 'Meet your host family and settle in.',
                'activities' => [
                    ['fixed' => true, 'start_time' => '13:00', 'name' => 'Arrival and welcome', 'description' => 'Traditional welcome and lunch with your host family.', 'location' => 'Barauli'],
                    ['start_time' => '16:00', 'name' => 'Village walk', 'description' => 'See Tharu houses decorated with clay paintings.', 'location' => 'Barauli'],
                    ['start_time' => '18:30', 'name' => 'Cook dinner together', 'description' => 'Learn to make dhikri and fish curry.', 'location' => 'Host family home'],
                ],
            ],
            [
                'title' => 'Forest and farm life',
                'base' => 'Chitwan',
                'description' => 'A full day of village activities.',
                'activities' => [
                    ['start_time' => '07:00', 'name' => 'Community forest walk', 'description' => 'Bird-watching with a local guide.', 'location' => 'Barauli community forest'],
                    ['start_time' => '11:00', 'name' => 'Help on the farm', 'description' => 'Join the family in the fields, depending on the season.', 'location' => 'Barauli'],
                    ['start_time' => '15:00', 'name' => 'Tharu culture museum', 'description' => 'Tools, clothes and the history of the Tharu people.', 'location' => 'Barauli'],
                    ['start_time' => '19:00', 'name' => 'Stick dance evening', 'description' => 'Learn the steps of the traditional stick dance.', 'location' => 'Barauli'],
                ],
            ],
            [
                'title' => 'River morning & departure',
                'base' => 'Chitwan',
                'free_until' => '10:00',
                'description' => 'A last walk before saying goodbye.',
                'activities' => [
                    ['start_time' => '06:30', 'name' => 'Narayani River walk', 'description' => 'Morning mist and birdlife along the river.', 'location' => 'Narayani River'],
                    ['fixed' => true, 'start_time' => '10:00', 'name' => 'Farewell and departure', 'description' => 'Tour ends after breakfast.', 'location' => 'Barauli'],
                ],
            ],
        ],
    ],

    // 9. Kathmandu Valley Cultural Week (5 days)
    9 => [
        'overview' => 'Take your time with the three royal cities of the Kathmandu Valley. Explore Kathmandu, Patan and Bhaktapur, watch the Himalaya at sunrise from Nagarkot and finish with a hands-on Newari cooking class.',
        'gallery' => [],
        'included' => ['4 nights hotel accommodation', 'Daily breakfast', 'Private car with driver', 'Licensed guide', 'Monument entry fees', 'Newari cooking class with lunch'],
        'not_included' => ['Other lunches and dinners', 'Flights', 'Personal expenses', 'Travel insurance'],
        'days' => [
            [
                'title' => 'Kathmandu Durbar Square & Swayambhunath',
                'base' => 'Kathmandu',
                'description' => 'The heart of the old city.',
                'activities' => [
                    ['start_time' => '09:00', 'name' => 'Kathmandu Durbar Square', 'description' => 'Palaces, temples and the Kumari Ghar.', 'location' => 'Basantapur'],
                    ['start_time' => '14:00', 'name' => 'Swayambhunath', 'description' => 'The Monkey Temple on its hilltop.', 'location' => 'Swayambhu'],
                ],
            ],
            [
                'title' => 'Patan, city of fine arts',
                'base' => 'Kathmandu',
                'description' => 'Temples, courtyards and craft workshops.',
                'activities' => [
                    ['start_time' => '09:00', 'name' => 'Patan Durbar Square and Museum', 'description' => 'Some of the finest Newari architecture in Nepal.', 'location' => 'Lalitpur'],
                    ['start_time' => '13:00', 'name' => 'Golden Temple', 'description' => 'A 12th-century Buddhist monastery.', 'location' => 'Lalitpur'],
                    ['start_time' => '15:00', 'name' => 'Metal-casting workshop', 'description' => 'See how bronze statues are made by hand.', 'location' => 'Lalitpur'],
                ],
            ],
            [
                'title' => 'Bhaktapur',
                'base' => 'Kathmandu',
                'free_until' => '17:00',
                'description' => 'The best-preserved medieval city in the valley.',
                'activities' => [
                    ['start_time' => '09:00', 'name' => 'Bhaktapur Durbar Square', 'description' => 'The 55-window palace and Nyatapola Temple.', 'location' => 'Bhaktapur'],
                    ['start_time' => '13:00', 'name' => 'Pottery Square', 'description' => 'Try the potter\'s wheel and taste juju dhau (king curd).', 'location' => 'Bhaktapur'],
                    ['fixed' => true, 'start_time' => '17:00', 'name' => 'Drive to Nagarkot', 'description' => 'Overnight on the valley rim.', 'location' => 'Nagarkot'],
                ],
            ],
            [
                'title' => 'Nagarkot sunrise & Changu Narayan',
                'base' => 'Nagarkot',
                'description' => 'Mountain views and the oldest temple in the valley.',
                'activities' => [
                    ['start_time' => '05:30', 'name' => 'Nagarkot sunrise', 'description' => 'On a clear day, a view from Dhaulagiri to Everest.', 'location' => 'Nagarkot'],
                    ['start_time' => '09:00', 'name' => 'Hike to Changu Narayan', 'description' => 'About 3 hours downhill through villages.', 'location' => 'Changunarayan'],
                    ['fixed' => true, 'start_time' => '15:00', 'name' => 'Return to Kathmandu', 'description' => 'Drive back to your hotel.', 'location' => 'Kathmandu'],
                ],
            ],
            [
                'title' => 'Newari cooking class & departure',
                'base' => 'Kathmandu',
                'free_until' => '14:00',
                'description' => 'Cook and eat a traditional Newari feast.',
                'activities' => [
                    ['start_time' => '10:00', 'name' => 'Newari cooking class', 'description' => 'Make momo, bara and choila with a local family, then eat together.', 'location' => 'Kathmandu'],
                    ['fixed' => true, 'start_time' => '14:00', 'name' => 'Departure', 'description' => 'Tour ends after the class.', 'location' => 'Kathmandu'],
                ],
            ],
        ],
    ],

    // 10. Everest Panorama Trek (7 days)
    10 => [
        'overview' => 'A shorter trek for great Everest views without going to high altitude. Walk to Namche Bazaar and Tengboche Monastery, see Everest, Lhotse and Ama Dablam, and return through the Sherpa villages of Khumjung.',
        'gallery' => [],
        'included' => ['Return flights Kathmandu–Lukla', 'Teahouse accommodation', 'All meals on the trek', 'Licensed trekking guide and porter', 'Sagarmatha National Park and local permits'],
        'not_included' => ['Hotel in Kathmandu', 'Travel insurance with rescue cover', 'Drinks and hot showers', 'Tips for guide and porter'],
        'days' => [
            [
                'title' => 'Fly to Lukla, trek to Phakding',
                'base' => 'Phakding',
                'description' => 'Into the Khumbu region.',
                'activities' => [
                    ['fixed' => true, 'start_time' => '06:30', 'name' => 'Flight to Lukla', 'description' => 'Thirty-minute mountain flight.', 'location' => 'Kathmandu'],
                    ['fixed' => true, 'start_time' => '09:00', 'name' => 'Trek to Phakding', 'description' => 'About 3 hours along the river.', 'location' => 'Phakding'],
                ],
            ],
            [
                'title' => 'Trek to Namche Bazaar',
                'base' => 'Namche Bazaar',
                'description' => 'Up to the Sherpa capital.',
                'activities' => [
                    ['fixed' => true, 'start_time' => '07:30', 'name' => 'Trek to Namche Bazaar', 'description' => 'About 6 hours with the first view of Everest.', 'location' => 'Namche Bazaar'],
                ],
            ],
            [
                'title' => 'Everest View Hotel',
                'base' => 'Namche Bazaar',
                'description' => 'An acclimatisation hike with a famous view.',
                'activities' => [
                    ['fixed' => true, 'start_time' => '08:00', 'name' => 'Hike to Everest View Hotel', 'description' => 'Tea with a view of Everest and Ama Dablam.', 'location' => 'Syangboche'],
                    ['fixed' => true, 'start_time' => '14:00', 'name' => 'Namche market walk', 'description' => 'Shops, bakeries and the Sherpa Culture Museum.', 'location' => 'Namche Bazaar'],
                ],
            ],
            [
                'title' => 'Trek to Tengboche',
                'base' => 'Tengboche',
                'description' => 'The monastery with the best mountain backdrop in Nepal.',
                'activities' => [
                    ['fixed' => true, 'start_time' => '07:30', 'name' => 'Trek to Tengboche', 'description' => 'About 5 hours through rhododendron forest.', 'location' => 'Tengboche'],
                    ['fixed' => true, 'start_time' => '15:00', 'name' => 'Monastery prayers', 'description' => 'Afternoon prayer ceremony with the monks.', 'location' => 'Tengboche'],
                ],
            ],
            [
                'title' => 'Return via Khumjung',
                'base' => 'Namche Bazaar',
                'description' => 'Back to Namche through traditional villages.',
                'activities' => [
                    ['fixed' => true, 'start_time' => '07:30', 'name' => 'Trek to Khumjung', 'description' => 'Visit the school founded by Sir Edmund Hillary.', 'location' => 'Khumjung'],
                    ['fixed' => true, 'start_time' => '13:00', 'name' => 'Walk to Namche Bazaar', 'description' => 'About 2 hours downhill.', 'location' => 'Namche Bazaar'],
                ],
            ],
            [
                'title' => 'Trek to Lukla',
                'base' => 'Lukla',
                'description' => 'The last day of walking.',
                'activities' => [
                    ['fixed' => true, 'start_time' => '07:30', 'name' => 'Trek to Lukla', 'description' => 'About 7 hours back along the Dudh Koshi.', 'location' => 'Lukla'],
                ],
            ],
            [
                'title' => 'Fly back to Kathmandu',
                'base' => 'Lukla',
                'description' => 'Morning flight out of the mountains.',
                'activities' => [
                    ['fixed' => true, 'start_time' => '07:00', 'name' => 'Flight to Kathmandu', 'description' => 'Flights can be delayed by mountain weather.', 'location' => 'Lukla'],
                ],
            ],
        ],
    ],

    // 11. Pokhara & Chitwan Explorer (6 days)
    11 => [
        'overview' => 'Nepal\'s two most popular regions in one trip. Spend three days among the lakes and mountains of Pokhara, then travel south to the jungles of Chitwan National Park for wildlife safaris and Tharu culture.',
        'gallery' => [
            ['file' => 'sarangkot.jpg', 'alt' => 'Sunrise over the Annapurna range from Sarangkot'],
            ['file' => 'chitwan.jpg', 'alt' => 'A one-horned rhino in Chitwan National Park'],
        ],
        'included' => ['3 nights hotel in Pokhara', '2 nights jungle lodge in Chitwan', 'Tourist bus transport', 'Daily breakfast, all meals in Chitwan', 'Boating, safari and park entry fees', 'English-speaking guide'],
        'not_included' => ['Flights', 'Lunch and dinner in Pokhara', 'Personal expenses', 'Travel insurance'],
        'days' => [
            [
                'title' => 'Kathmandu to Pokhara',
                'base' => 'Pokhara',
                'free_from' => '15:00',
                'description' => 'Travel west to the lakes.',
                'activities' => [
                    ['fixed' => true, 'start_time' => '07:30', 'name' => 'Tourist bus to Pokhara', 'description' => 'Scenic 7-hour drive along the Trishuli River.', 'location' => 'Kathmandu'],
                    ['start_time' => '17:00', 'name' => 'Phewa Lake boating', 'description' => 'Sunset boat ride to Tal Barahi Temple.', 'location' => 'Phewa Lake'],
                ],
            ],
            [
                'title' => 'Sarangkot Sunrise & Peace Pagoda',
                'base' => 'Pokhara',
                'description' => 'Mountains at dawn and a hike above the lake.',
                'activities' => [
                    ['start_time' => '05:00', 'name' => 'Sarangkot sunrise', 'description' => 'Sunrise over Annapurna and Machhapuchhre.', 'location' => 'Sarangkot'],
                    ['start_time' => '10:00', 'name' => 'World Peace Pagoda hike', 'description' => 'Short hike to the white stupa.', 'location' => 'Anadu Hill'],
                ],
            ],
            [
                'title' => 'Waterfalls, caves & free time',
                'base' => 'Pokhara',
                'description' => 'An easy day in Pokhara.',
                'activities' => [
                    ['start_time' => '09:00', 'name' => 'Davis Falls and Gupteshwor Cave', 'description' => 'The waterfall that vanishes underground.', 'location' => 'Chhorepatan'],
                    ['start_time' => '13:00', 'name' => 'Free afternoon', 'description' => 'Optional paragliding or cycling (not included).', 'location' => 'Lakeside, Pokhara'],
                ],
            ],
            [
                'title' => 'Pokhara to Chitwan',
                'base' => 'Chitwan',
                'free_from' => '14:00',
                'description' => 'From the mountains to the jungle.',
                'activities' => [
                    ['fixed' => true, 'start_time' => '07:30', 'name' => 'Tourist bus to Sauraha', 'description' => 'About 5 hours south.', 'location' => 'Pokhara'],
                    ['start_time' => '16:00', 'name' => 'Tharu village walk', 'description' => 'Daily life in a Tharu village.', 'location' => 'Sauraha'],
                    ['start_time' => '19:00', 'name' => 'Tharu cultural dance', 'description' => 'Traditional stick dance.', 'location' => 'Sauraha'],
                ],
            ],
            [
                'title' => 'Jungle Safari',
                'base' => 'Chitwan',
                'description' => 'A full day in Chitwan National Park.',
                'activities' => [
                    ['start_time' => '06:30', 'name' => 'Canoe ride on the Rapti River', 'description' => 'Crocodiles and river birds from a dugout canoe.', 'location' => 'Rapti River'],
                    ['fixed' => true, 'start_time' => '08:30', 'name' => 'Jeep safari', 'description' => 'Look for rhinos, deer and wild elephants.', 'location' => 'Chitwan National Park'],
                    ['start_time' => '16:00', 'name' => 'Sunset by the river', 'description' => 'Watch the sun set over the Rapti.', 'location' => 'Sauraha'],
                ],
            ],
            [
                'title' => 'Return to Kathmandu',
                'base' => 'Chitwan',
                'free_until' => '07:00',
                'description' => 'End of the tour.',
                'activities' => [
                    ['fixed' => true, 'start_time' => '07:00', 'name' => 'Tourist bus to Kathmandu', 'description' => 'About 6 hours, arriving mid-afternoon.', 'location' => 'Sauraha'],
                ],
            ],
        ],
    ],

    // 12. Lumbini & Tansen Heritage Circuit (5 days)
    12 => [
        'overview' => 'Combine the peaceful birthplace of the Buddha with the old Newari hill town of Tansen. Cycle between monasteries in Lumbini, then climb into the hills for sunset over the Himalaya and the cobbled lanes of Palpa.',
        'gallery' => [],
        'included' => ['4 nights hotel accommodation', 'Daily breakfast', 'Private car with driver', 'Local guides', 'Bicycle hire and entry fees'],
        'not_included' => ['Transport to Lumbini', 'Lunch and dinner', 'Personal expenses', 'Travel insurance'],
        'days' => [
            [
                'title' => 'Arrive in Lumbini',
                'base' => 'Lumbini',
                'free_from' => '12:00',
                'description' => 'The Sacred Garden in the afternoon.',
                'activities' => [
                    ['fixed' => true, 'start_time' => '12:00', 'name' => 'Hotel check-in', 'description' => 'Meet your guide.', 'location' => 'Lumbini'],
                    ['start_time' => '14:30', 'name' => 'Maya Devi Temple', 'description' => 'The birthplace of the Buddha and the Ashoka Pillar.', 'location' => 'Sacred Garden'],
                ],
            ],
            [
                'title' => 'Monastic Zone by Bicycle',
                'base' => 'Lumbini',
                'description' => 'Temples from Buddhist communities around the world.',
                'activities' => [
                    ['start_time' => '07:30', 'name' => 'Monastery cycling tour', 'description' => 'Visit monasteries from more than ten countries.', 'location' => 'Monastic Zone'],
                    ['start_time' => '14:00', 'name' => 'Lumbini Museum', 'description' => 'Archaeological finds from the region.', 'location' => 'Lumbini'],
                ],
            ],
            [
                'title' => 'Drive to Tansen',
                'base' => 'Tansen',
                'free_from' => '14:00',
                'description' => 'Up into the Mahabharat hills.',
                'activities' => [
                    ['fixed' => true, 'start_time' => '09:00', 'name' => 'Drive to Tansen', 'description' => 'About 4 hours on winding hill roads.', 'location' => 'Lumbini'],
                    ['start_time' => '17:00', 'name' => 'Sunset at Srinagar Hill', 'description' => 'Views of the Annapurna and Dhaulagiri ranges.', 'location' => 'Srinagar Hill, Tansen'],
                ],
            ],
            [
                'title' => 'Tansen old town',
                'base' => 'Tansen',
                'description' => 'Newari heritage and local crafts.',
                'activities' => [
                    ['start_time' => '09:00', 'name' => 'Old town walk', 'description' => 'Amar Narayan Temple, Tansen Durbar and the bazaar.', 'location' => 'Tansen'],
                    ['start_time' => '13:00', 'name' => 'Dhaka weaving workshop', 'description' => 'See the famous Palpali dhaka cloth being woven.', 'location' => 'Tansen'],
                    ['start_time' => '15:00', 'name' => 'Rani Mahal', 'description' => 'The "Taj Mahal of Nepal" on the Kali Gandaki river.', 'location' => 'Rani Mahal'],
                ],
            ],
            [
                'title' => 'Departure',
                'base' => 'Tansen',
                'free_until' => '09:00',
                'description' => 'Tour ends in the morning.',
                'activities' => [
                    ['fixed' => true, 'start_time' => '09:00', 'name' => 'Departure from Tansen', 'description' => 'Drop-off at Butwal for onward buses.', 'location' => 'Tansen'],
                ],
            ],
        ],
    ],
];
