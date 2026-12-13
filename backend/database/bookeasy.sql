-- =========================================================
-- Book Easy – Database schema
-- Creates the bookeasy database and all its tables.
-- Safe to re-run: existing tables are dropped and recreated
-- (WARNING: this deletes any data already in them).
-- =========================================================

CREATE DATABASE IF NOT EXISTS bookeasy
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE bookeasy;

-- Drop in reverse order of dependency (children first)
DROP TABLE IF EXISTS payments;
DROP TABLE IF EXISTS booking_activities;
DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS activities;
DROP TABLE IF EXISTS itinerary_days;
DROP TABLE IF EXISTS tour_packages;
DROP TABLE IF EXISTS users;

-- ---------------------------------------------------------
-- 1. users: customers and admins
-- ---------------------------------------------------------
CREATE TABLE users (
  user_id        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name      VARCHAR(100) NOT NULL,
  email          VARCHAR(150) NOT NULL UNIQUE,
  password_hash  VARCHAR(255) NOT NULL,          -- from PHP password_hash()
  phone          VARCHAR(20)  NULL,
  role           ENUM('customer','admin') NOT NULL DEFAULT 'customer',
  created_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- 2. tour_packages: tours that customers can book
-- ---------------------------------------------------------
CREATE TABLE tour_packages (
  package_id     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title          VARCHAR(150) NOT NULL,
  destination    VARCHAR(100) NOT NULL,
  description    TEXT NULL,
  duration_days  TINYINT UNSIGNED NOT NULL,
  price          DECIMAL(10,2) NOT NULL,          -- price per person
  max_people     SMALLINT UNSIGNED NOT NULL DEFAULT 20,
  image          VARCHAR(255) NULL,               -- file name inside uploads/
  status         ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_by     INT UNSIGNED NULL,
  created_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_packages_created_by FOREIGN KEY (created_by)
    REFERENCES users(user_id) ON DELETE SET NULL,
  CONSTRAINT chk_packages_price CHECK (price >= 0),
  CONSTRAINT chk_packages_duration CHECK (duration_days >= 1)
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- 3. itinerary_days: Day 1, Day 2... of a package
-- ---------------------------------------------------------
CREATE TABLE itinerary_days (
  day_id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  package_id     INT UNSIGNED NOT NULL,
  day_number     TINYINT UNSIGNED NOT NULL,
  title          VARCHAR(150) NOT NULL,
  description    TEXT NULL,
  CONSTRAINT fk_days_package FOREIGN KEY (package_id)
    REFERENCES tour_packages(package_id) ON DELETE CASCADE,
  CONSTRAINT uq_days_package_day UNIQUE (package_id, day_number)  -- no two "Day 1"s
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- 4. activities: what happens on each day (admin's master copy)
-- ---------------------------------------------------------
CREATE TABLE activities (
  activity_id    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  day_id         INT UNSIGNED NOT NULL,
  name           VARCHAR(150) NOT NULL,
  description    TEXT NULL,
  start_time     TIME NULL,
  location       VARCHAR(150) NULL,
  sort_order     SMALLINT UNSIGNED NOT NULL DEFAULT 0,  -- order within the day
  CONSTRAINT fk_activities_day FOREIGN KEY (day_id)
    REFERENCES itinerary_days(day_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- 5. bookings: a customer booking a package
-- ---------------------------------------------------------
CREATE TABLE bookings (
  booking_id     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  booking_ref    VARCHAR(20) NOT NULL UNIQUE,     -- e.g. BE-2026-00001, shown to customer
  user_id        INT UNSIGNED NOT NULL,
  package_id     INT UNSIGNED NOT NULL,
  travel_date    DATE NOT NULL,
  num_travellers SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  total_price    DECIMAL(10,2) NOT NULL,          -- price at time of booking
  status         ENUM('pending','confirmed','cancelled','completed') NOT NULL DEFAULT 'pending',
  created_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_bookings_user FOREIGN KEY (user_id)
    REFERENCES users(user_id) ON DELETE RESTRICT,
  CONSTRAINT fk_bookings_package FOREIGN KEY (package_id)
    REFERENCES tour_packages(package_id) ON DELETE RESTRICT,
  CONSTRAINT chk_bookings_travellers CHECK (num_travellers >= 1)
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- 6. booking_activities: customer's own drag-and-drop itinerary
-- ---------------------------------------------------------
CREATE TABLE booking_activities (
  booking_activity_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  booking_id     INT UNSIGNED NOT NULL,
  activity_id    INT UNSIGNED NOT NULL,
  day_number     TINYINT UNSIGNED NOT NULL,       -- which day the customer put it on
  sort_order     SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  CONSTRAINT fk_ba_booking FOREIGN KEY (booking_id)
    REFERENCES bookings(booking_id) ON DELETE CASCADE,
  CONSTRAINT fk_ba_activity FOREIGN KEY (activity_id)
    REFERENCES activities(activity_id) ON DELETE RESTRICT,
  CONSTRAINT uq_ba_booking_activity UNIQUE (booking_id, activity_id)  -- each activity once per booking
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- 7. payments: money paid for a booking
-- ---------------------------------------------------------
CREATE TABLE payments (
  payment_id     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  booking_id     INT UNSIGNED NOT NULL,
  amount         DECIMAL(10,2) NOT NULL,
  method         VARCHAR(30) NOT NULL,            -- e.g. 'card', 'khalti', 'esewa'
  transaction_id VARCHAR(100) NULL UNIQUE,        -- reference from the payment provider
  status         ENUM('pending','paid','failed','refunded') NOT NULL DEFAULT 'pending',
  paid_at        DATETIME NULL,
  created_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_payments_booking FOREIGN KEY (booking_id)
    REFERENCES bookings(booking_id) ON DELETE RESTRICT,
  CONSTRAINT chk_payments_amount CHECK (amount >= 0)
) ENGINE=InnoDB;
