<?php
/**
 * SAMPLE tour packages (temporary data store).
 *
 * Until Phase 8 connects MySQL, this array stands in for the tour_packages table.
 * The keys use the same names as the table columns, so switching to the
 * database only changes backend/includes/packages.php, not the pages.
 *
 * Extra keys not in the table yet:
 *   'rating'   – will come from a reviews table later
 *   'featured' – shown on the homepage (a column we can add later)
 */
return [
    [
        'id' => 1, 'title' => 'Pokhara Lakeside Getaway', 'destination' => 'Pokhara', 'image' => 'pokhara.jpg',
        'description' => 'Boating on Phewa Lake, Sarangkot sunrise and the World Peace Pagoda.',
        'duration_days' => 3, 'max_people' => 20, 'price' => 15000, 'rating' => 4.8,
        'status' => 'active', 'featured' => true,
    ],
    [
        'id' => 2, 'title' => 'Chitwan Jungle Safari', 'destination' => 'Chitwan', 'image' => 'chitwan.jpg',
        'description' => 'Jeep safari, canoe ride on the Rapti River and Tharu cultural evening.',
        'duration_days' => 2, 'max_people' => 20, 'price' => 12000, 'rating' => 4.7,
        'status' => 'active', 'featured' => true,
    ],
    [
        'id' => 3, 'title' => 'Kathmandu Heritage Tour', 'destination' => 'Kathmandu', 'image' => 'kathmandu.jpg',
        'description' => 'Durbar Squares, Swayambhunath and Boudhanath with a local guide.',
        'duration_days' => 2, 'max_people' => 20, 'price' => 9500, 'rating' => 4.6,
        'status' => 'active', 'featured' => false,
    ],
    [
        'id' => 4, 'title' => 'Everest Base Camp Trek', 'destination' => 'Everest Region', 'image' => 'everest.jpg',
        'description' => 'The classic Himalayan trek through Namche Bazaar to the foot of Everest.',
        'duration_days' => 12, 'max_people' => 20, 'price' => 95000, 'rating' => 4.9,
        'status' => 'active', 'featured' => true,
    ],
    [
        'id' => 5, 'title' => 'Lumbini Peace Pilgrimage', 'destination' => 'Lumbini', 'image' => 'lumbini.jpg',
        'description' => 'Visit the birthplace of the Buddha and the monastic zone.',
        'duration_days' => 2, 'max_people' => 20, 'price' => 11000, 'rating' => 4.7,
        'status' => 'active', 'featured' => false,
    ],
    [
        'id' => 6, 'title' => 'Upper Mustang Adventure', 'destination' => 'Mustang', 'image' => 'mustang.jpg',
        'description' => 'Remote desert valleys, ancient caves and the walled city of Lo Manthang.',
        'duration_days' => 10, 'max_people' => 12, 'price' => 120000, 'rating' => 4.8,
        'status' => 'active', 'featured' => false,
    ],
    [
        'id' => 7, 'title' => 'Sarangkot Sunrise & Paragliding', 'destination' => 'Pokhara', 'image' => 'sarangkot.jpg',
        'description' => 'Watch the sun rise over the Annapurnas, then paraglide down to Phewa Lake.',
        'duration_days' => 1, 'max_people' => 10, 'price' => 8500, 'rating' => 4.9,
        'status' => 'active', 'featured' => false,
    ],
    [
        'id' => 8, 'title' => 'Chitwan Tharu Village Homestay', 'destination' => 'Chitwan', 'image' => 'chitwan.jpg',
        'description' => 'Stay with a Tharu family, cook local food and walk the community forest.',
        'duration_days' => 3, 'max_people' => 8, 'price' => 14500, 'rating' => 4.5,
        'status' => 'active', 'featured' => false,
    ],
    [
        'id' => 9, 'title' => 'Kathmandu Valley Cultural Week', 'destination' => 'Kathmandu', 'image' => 'kathmandu.jpg',
        'description' => 'Bhaktapur, Patan, Nagarkot sunrise and a Newari cooking class.',
        'duration_days' => 5, 'max_people' => 16, 'price' => 32000, 'rating' => 4.6,
        'status' => 'active', 'featured' => false,
    ],
    [
        'id' => 10, 'title' => 'Everest Panorama Trek', 'destination' => 'Everest Region', 'image' => 'everest.jpg',
        'description' => 'A shorter trek to Tengboche Monastery with views of Everest and Ama Dablam.',
        'duration_days' => 7, 'max_people' => 15, 'price' => 58000, 'rating' => 4.7,
        'status' => 'active', 'featured' => false,
    ],
    [
        'id' => 11, 'title' => 'Pokhara & Chitwan Explorer', 'destination' => 'Pokhara', 'image' => 'pokhara.jpg',
        'description' => 'Lakes and mountains in Pokhara, then wildlife in Chitwan National Park.',
        'duration_days' => 6, 'max_people' => 20, 'price' => 42000, 'rating' => 4.8,
        'status' => 'active', 'featured' => false,
    ],
    [
        'id' => 12, 'title' => 'Lumbini & Tansen Heritage Circuit', 'destination' => 'Lumbini', 'image' => 'lumbini.jpg',
        'description' => 'Sacred gardens in Lumbini and the old Newari hill town of Tansen.',
        'duration_days' => 5, 'max_people' => 16, 'price' => 36000, 'rating' => 4.5,
        'status' => 'active', 'featured' => false,
    ],
    [
        // Inactive packages must never appear on the site – kept here to test that rule
        'id' => 13, 'title' => 'Mustang Tiji Festival Tour (coming soon)', 'destination' => 'Mustang', 'image' => 'mustang.jpg',
        'description' => 'Not on sale yet.',
        'duration_days' => 9, 'max_people' => 12, 'price' => 70000, 'rating' => 0,
        'status' => 'inactive', 'featured' => false,
    ],
];
