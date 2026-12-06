-- =========================================================
-- Book Easy – Database constraint tests
-- Inserts sample data, tries several INVALID actions that the
-- database must reject, then ROLLBACK so nothing is saved.
--
-- Run in phpMyAdmin (SQL tab) or:
--   C:\xampp\mysql\bin\mysql.exe -u root --force < database\test_constraints.sql
-- Tests 1-5 SHOULD show an error: that means the rule works.
-- Run on an empty database (fresh import of bookeasy.sql).
-- =========================================================
USE bookeasy;
START TRANSACTION;

-- Valid sample data
INSERT INTO users (full_name,email,password_hash,role) VALUES
  ('Test Admin','admin@test.local','x','admin'),
  ('Test Customer','cust@test.local','x','customer');
INSERT INTO tour_packages (title,destination,duration_days,price,created_by) VALUES
  ('Pokhara Getaway','Pokhara',3,15000.00,1),
  ('Chitwan Safari','Chitwan',2,12000.00,1);
INSERT INTO itinerary_days (package_id,day_number,title) VALUES
  (1,1,'Arrival'),(1,2,'Sarangkot sunrise'),(2,1,'Jungle walk');
INSERT INTO activities (day_id,name,sort_order) VALUES
  (1,'Hotel check-in',1),(1,'Phewa Lake boating',2),(2,'Sunrise hike',1),(3,'Elephant safari',1);
INSERT INTO bookings (booking_ref,user_id,package_id,travel_date,num_travellers,total_price) VALUES
  ('BE-TEST-1',2,1,'2027-01-10',2,30000.00);
INSERT INTO booking_activities (booking_id,activity_id,day_number,sort_order) VALUES
  (1,2,1,1),(1,1,1,2);   -- customer moved boating before check-in
INSERT INTO payments (booking_id,amount,method,status) VALUES
  (1,30000.00,'card','paid');
SELECT 'OK: valid data inserted' AS result;

SELECT 'TEST 1 duplicate email (expect ERROR 1062)' AS test;
INSERT INTO users (full_name,email,password_hash) VALUES ('Dup','cust@test.local','x');

SELECT 'TEST 2 booking for missing package (expect ERROR 1452)' AS test;
INSERT INTO bookings (booking_ref,user_id,package_id,travel_date,total_price) VALUES ('BE-TEST-2',2,999,'2027-01-10',1);

SELECT 'TEST 3 two Day 1s in one package (expect ERROR 1062)' AS test;
INSERT INTO itinerary_days (package_id,day_number,title) VALUES (1,1,'Duplicate day');

SELECT 'TEST 4 negative price (expect ERROR 4025)' AS test;
INSERT INTO tour_packages (title,destination,duration_days,price) VALUES ('Bad','X',1,-5);

SELECT 'TEST 5 delete customer who has a booking (expect ERROR 1451)' AS test;
DELETE FROM users WHERE user_id=2;

SELECT 'TEST 6 delete package with no bookings: days and activities cascade (expect 0, 0)' AS test;
DELETE FROM tour_packages WHERE package_id=2;
SELECT (SELECT COUNT(*) FROM itinerary_days WHERE package_id=2) AS days_left,
       (SELECT COUNT(*) FROM activities WHERE day_id=3) AS activities_left;

SELECT 'TEST 7 booking history query joins 4 tables' AS test;
SELECT b.booking_ref, u.full_name, p.title, b.total_price, pay.status AS payment
FROM bookings b
JOIN users u USING (user_id)
JOIN tour_packages p USING (package_id)
LEFT JOIN payments pay USING (booking_id);

ROLLBACK;   -- undo everything above
