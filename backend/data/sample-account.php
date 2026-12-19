<?php
/**
 * SAMPLE account data (temporary), shown on the account pages in PREVIEW mode.
 *
 * Login, bookings and payments do not exist until Phase 8, so this file lets the
 * dashboard, booking status and payment history be designed and reviewed.
 * Every account page clearly says it is sample data. Nothing here was booked or paid.
 *
 * The keys match the database tables, so Phase 8 replaces this file with queries:
 *   'user'     -> users     (user_id, full_name, email, phone, created_at)
 *   'bookings' -> bookings  (booking_ref, package_id, travel_date, num_travellers,
 *                            total_price, status, created_at)
 *   'payments' -> payments  (booking_ref is looked up through booking_id in the database;
 *                            amount, method, transaction_id, status, paid_at, created_at)
 *
 * total_price = package price × travellers at the time of booking.
 */
return [
    'user' => [
        'user_id'      => 1,
        'full_name'    => 'Russ Karki',
        'email'        => 'russ.karki@example.com',
        'country_code' => '+977',
        'phone'        => '9812345678',
        'created_at'   => '2026-09-02 10:15:00',
    ],

    'bookings' => [
        ['booking_ref' => 'BE-2026-00018', 'package_id' => 11, 'travel_date' => '2027-04-05', 'num_travellers' => 3, 'total_price' => 126000, 'status' => 'confirmed', 'created_at' => '2026-12-15 18:20:00'],
        ['booking_ref' => 'BE-2026-00015', 'package_id' => 2,  'travel_date' => '2027-02-13', 'num_travellers' => 4, 'total_price' => 48000,  'status' => 'pending',   'created_at' => '2026-12-05 09:40:00'],
        ['booking_ref' => 'BE-2026-00012', 'package_id' => 1,  'travel_date' => '2027-01-10', 'num_travellers' => 2, 'total_price' => 30000,  'status' => 'confirmed', 'created_at' => '2026-12-06 14:05:00'],
        ['booking_ref' => 'BE-2026-00009', 'package_id' => 3,  'travel_date' => '2026-11-02', 'num_travellers' => 2, 'total_price' => 19000,  'status' => 'completed', 'created_at' => '2026-10-28 11:30:00'],
        ['booking_ref' => 'BE-2026-00004', 'package_id' => 5,  'travel_date' => '2026-09-18', 'num_travellers' => 1, 'total_price' => 11000,  'status' => 'cancelled', 'created_at' => '2026-09-10 16:45:00'],
    ],

    'payments' => [
        ['booking_ref' => 'BE-2026-00018', 'amount' => 126000, 'method' => 'esewa',  'transaction_id' => 'ESW-7Q2K91', 'status' => 'paid',     'created_at' => '2026-12-15 18:21:00', 'paid_at' => '2026-12-15 18:22:00'],
        ['booking_ref' => 'BE-2026-00012', 'amount' => 30000,  'method' => 'card',   'transaction_id' => 'CRD-55810A', 'status' => 'paid',     'created_at' => '2026-12-06 14:06:00', 'paid_at' => '2026-12-06 14:06:00'],
        ['booking_ref' => 'BE-2026-00015', 'amount' => 48000,  'method' => 'khalti', 'transaction_id' => null,         'status' => 'failed',   'created_at' => '2026-12-05 09:41:00', 'paid_at' => null],
        ['booking_ref' => 'BE-2026-00009', 'amount' => 19000,  'method' => 'esewa',  'transaction_id' => 'ESW-3M8T40', 'status' => 'paid',     'created_at' => '2026-10-28 11:31:00', 'paid_at' => '2026-10-28 11:32:00'],
        ['booking_ref' => 'BE-2026-00004', 'amount' => 11000,  'method' => 'card',   'transaction_id' => 'CRD-41907C', 'status' => 'refunded', 'created_at' => '2026-09-10 16:46:00', 'paid_at' => '2026-09-10 16:46:00'],
    ],
];
