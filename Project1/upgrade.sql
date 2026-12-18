-- Run this ONLY if you imported the first version of database.sql and want to keep
-- the registrations and trial requests you already have.
-- (phpMyAdmin -> choose database "am_sports_academy" -> Import -> this file.)
-- If you are starting fresh, import database.sql instead and skip this file.
USE am_sports_academy;
ALTER TABLE trial_bookings ADD COLUMN email VARCHAR(150) DEFAULT NULL AFTER phone;
