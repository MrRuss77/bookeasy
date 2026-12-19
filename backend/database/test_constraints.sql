-- =========================================================
-- Book Easy – Database constraint tests
-- Inserts test data, tries several INVALID actions that the
-- database must reject, then ROLLBACK so nothing is saved.
--
-- Run as root in phpMyAdmin (SQL tab) or:
--   C:\xampp\mysql\bin\mysql.exe -u root --force < backend\database\test_constraints.sql
-- Tests 1-7 SHOULD show an error: that means the rule works.
-- Works on a fresh or a seeded database (it uses its own new rows).
-- =========================================================
USE bookeasy;
START TRANSACTION;

-- Valid test data (ids are remembered in @variables)
INSERT INTO users (full_name, email, password_hash, role) VALUES ('Test Admin', 'admin@test.local', 'x', 'admin');
SET @admin = LAST_INSERT_ID();
INSERT INTO users (full_name, email, password_hash) VALUES ('Test Customer', 'cust@test.local', 'x');
SET @customer = LAST_INSERT_ID();
INSERT INTO tour_packages (title, destination, duration_days, price, created_by) VALUES ('Test Getaway', 'Pokhara', 2, 15000.00, @admin);
SET @pkg = LAST_INSERT_ID();
INSERT INTO tour_packages (title, destination, duration_days, price) VALUES ('Test Safari', 'Chitwan', 1, 12000.00);
SET @pkg2 = LAST_INSERT_ID();
INSERT INTO itinerary_days (package_id, day_number, title, base) VALUES (@pkg, 1, 'Arrival', 'Pokhara');
SET @day1 = LAST_INSERT_ID();
INSERT INTO itinerary_days (package_id, day_number, title, base) VALUES (@pkg2, 1, 'Jungle walk', 'Chitwan');
SET @day2 = LAST_INSERT_ID();
INSERT INTO activities (day_id, name, start_time, sort_order) VALUES (@day1, 'Hotel check-in', '14:00', 1);
SET @act = LAST_INSERT_ID();
INSERT INTO activities (day_id, name, start_time, sort_order) VALUES (@day2, 'Jungle walk', '07:00', 1);
INSERT INTO bookings (booking_ref, user_id, package_id, travel_date, num_travellers, total_price)
  VALUES ('BE-TEST-1', @customer, @pkg, '2027-01-10', 2, 30000.00);
SET @booking = LAST_INSERT_ID();
INSERT INTO booking_activities (booking_id, activity_id, day_number, sort_order) VALUES (@booking, @act, 1, 1);
INSERT INTO payments (booking_id, amount, method, transaction_id, status) VALUES (@booking, 30000.00, 'khalti', 'TEST-CONSTRAINTS', 'paid');
SELECT 'OK: valid data inserted' AS result;

SELECT 'TEST 1 duplicate email (expect ERROR 1062)' AS test;
INSERT INTO users (full_name, email, password_hash) VALUES ('Dup', 'cust@test.local', 'x');

SELECT 'TEST 2 booking for missing package (expect ERROR 1452)' AS test;
INSERT INTO bookings (booking_ref, user_id, package_id, travel_date, total_price) VALUES ('BE-TEST-2', @customer, 999999, '2027-01-10', 1);

SELECT 'TEST 3 two Day 1s in one package (expect ERROR 1062)' AS test;
INSERT INTO itinerary_days (package_id, day_number, title, base) VALUES (@pkg, 1, 'Duplicate day', 'Pokhara');

SELECT 'TEST 4 negative price (expect ERROR 4025)' AS test;
INSERT INTO tour_packages (title, destination, duration_days, price) VALUES ('Bad', 'X', 1, -5);

SELECT 'TEST 5 delete customer who has a booking (expect ERROR 1451)' AS test;
DELETE FROM users WHERE user_id = @customer;

SELECT 'TEST 6 same activity twice in one booking (expect ERROR 1062)' AS test;
INSERT INTO booking_activities (booking_id, activity_id, day_number) VALUES (@booking, @act, 1);

SELECT 'TEST 7 two saved itineraries for one user and package (expect ERROR 1062)' AS test;
INSERT INTO saved_itineraries (user_id, package_id) VALUES (@customer, @pkg);
INSERT INTO saved_itineraries (user_id, package_id) VALUES (@customer, @pkg);

SELECT 'TEST 8 delete package with no bookings: days and activities cascade (expect 0, 0)' AS test;
DELETE FROM tour_packages WHERE package_id = @pkg2;
SELECT (SELECT COUNT(*) FROM itinerary_days WHERE day_id = @day2) AS days_left,
       (SELECT COUNT(*) FROM activities WHERE day_id = @day2) AS activities_left;

SELECT 'TEST 9 booking history query joins 4 tables' AS test;
SELECT b.booking_ref, u.full_name, p.title, b.total_price, pay.status AS payment
FROM bookings b
JOIN users u USING (user_id)
JOIN tour_packages p USING (package_id)
LEFT JOIN payments pay USING (booking_id)
WHERE b.booking_id = @booking;

ROLLBACK;   -- undo everything above
