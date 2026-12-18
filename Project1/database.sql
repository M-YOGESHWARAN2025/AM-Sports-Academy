-- AM Sports Academy database
-- Import this file once in phpMyAdmin (Import tab) or with:
--   mysql -u root -p < database.sql

CREATE DATABASE IF NOT EXISTS am_sports_academy
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE am_sports_academy;

DROP TABLE IF EXISTS contact_messages;
DROP TABLE IF EXISTS trial_bookings;
DROP TABLE IF EXISTS registrations;
DROP TABLE IF EXISTS time_slots;
DROP TABLE IF EXISTS sports;
DROP TABLE IF EXISTS admins;

CREATE TABLE sports (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(40) NOT NULL UNIQUE,
  name VARCHAR(60) NOT NULL,
  tagline VARCHAR(120) NOT NULL,
  summary VARCHAR(255) NOT NULL,
  description TEXT NOT NULL,
  focus TEXT NOT NULL COMMENT 'One training point per line'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE time_slots (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  sport_id INT UNSIGNED NOT NULL,
  days VARCHAR(40) NOT NULL,
  start_time TIME NOT NULL,
  end_time TIME NOT NULL,
  level VARCHAR(40) NOT NULL,
  capacity INT UNSIGNED NOT NULL,
  FOREIGN KEY (sport_id) REFERENCES sports(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE registrations (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  date_of_birth DATE NOT NULL,
  gender ENUM('Male','Female','Other') NOT NULL,
  guardian_name VARCHAR(100) DEFAULT NULL,
  phone VARCHAR(10) NOT NULL,
  email VARCHAR(150) DEFAULT NULL,
  address VARCHAR(255) NOT NULL,
  sport_id INT UNSIGNED NOT NULL,
  time_slot_id INT UNSIGNED NOT NULL,
  status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (sport_id) REFERENCES sports(id) ON DELETE CASCADE,
  FOREIGN KEY (time_slot_id) REFERENCES time_slots(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE trial_bookings (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  age TINYINT UNSIGNED NOT NULL,
  phone VARCHAR(10) NOT NULL,
  email VARCHAR(150) DEFAULT NULL,
  sport_id INT UNSIGNED NOT NULL,
  time_slot_id INT UNSIGNED NOT NULL,
  trial_date DATE NOT NULL,
  status ENUM('pending','confirmed','completed','cancelled') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (sport_id) REFERENCES sports(id) ON DELETE CASCADE,
  FOREIGN KEY (time_slot_id) REFERENCES time_slots(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE contact_messages (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  phone VARCHAR(10) NOT NULL,
  message TEXT NOT NULL,
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE admins (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO sports (id, slug, name, tagline, summary, description, focus) VALUES
(1, 'swimming', 'Swimming', 'Dive into excellence',
 'From first strokes to race pace, swimmers build stamina and confidence in the water.',
 'Sessions take place in the academy lane pool. Beginners start with water confidence, floating and breathing, then move on to the four strokes. Stronger swimmers work on turns, starts and pacing over longer sets.',
 'Stroke technique\nBreathing and endurance\nWater confidence'),
(2, 'kung-fu', 'Kung Fu', 'Discipline · Focus · Power',
 'Traditional forms and stances that sharpen balance, focus and self-control.',
 'Training happens in the matted kung fu hall. Each class moves from warm-up and stretching into stances, hand and leg techniques, and traditional forms. Students learn to stay calm, balanced and precise.',
 'Stances and forms\nBalance and flexibility\nFocus and discipline'),
(3, 'karate', 'Karate', 'Stronger together',
 'Strikes, blocks and kata practised step by step, with respect at the centre.',
 'Karate classes build from basics (kihon) to kata and controlled partner practice. Every session begins and ends with a bow, and students progress at a pace that suits them.',
 'Kicks, strikes and blocks\nKata practice\nRespect and self-defence'),
(4, 'boxing', 'Boxing', 'Fight for a better you',
 'Footwork, bag work and ring craft that build fitness and a fighter''s mindset.',
 'Boxers train around the academy ring. Sessions mix skipping, footwork drills, bag and pad work with strength and conditioning. Ring practice is introduced only once the basics are secure.',
 'Footwork and guard\nBag and pad work\nStrength and conditioning'),
(5, 'badminton', 'Badminton', 'Smash your limits',
 'Fast rallies, sharp reflexes and smart court movement for every level of player.',
 'Played on the indoor courts. Players learn grip, footwork and the main shots, then put them together in rallies and match play. Doubles and singles tactics are covered as players improve.',
 'Grip and footwork\nServes, drops and smashes\nMatch play');

-- Sample timings. Edit them from the admin panel (Time Slots).
INSERT INTO time_slots (sport_id, days, start_time, end_time, level, capacity) VALUES
(1, 'Mon – Fri', '06:00:00', '07:00:00', 'Beginner', 15),
(1, 'Mon – Fri', '17:00:00', '18:00:00', 'Intermediate', 15),
(1, 'Sat – Sun', '08:00:00', '09:30:00', 'All levels', 20),
(2, 'Mon – Fri', '06:30:00', '07:30:00', 'Beginner', 20),
(2, 'Mon – Fri', '18:00:00', '19:00:00', 'Intermediate', 20),
(2, 'Sat – Sun', '07:00:00', '08:30:00', 'All levels', 25),
(3, 'Mon – Fri', '06:30:00', '07:30:00', 'Beginner', 20),
(3, 'Mon – Fri', '17:00:00', '18:00:00', 'Intermediate', 20),
(3, 'Sat – Sun', '09:00:00', '10:30:00', 'All levels', 25),
(4, 'Mon – Fri', '06:00:00', '07:00:00', 'Beginner', 12),
(4, 'Mon – Fri', '18:30:00', '19:30:00', 'Intermediate', 12),
(4, 'Sat – Sun', '07:30:00', '09:00:00', 'All levels', 16),
(5, 'Mon – Fri', '06:00:00', '07:00:00', 'Beginner', 16),
(5, 'Mon – Fri', '17:30:00', '18:30:00', 'Intermediate', 16),
(5, 'Sat – Sun', '08:00:00', '09:30:00', 'All levels', 20);

-- Admin login: username "admin", password "admin123". Change it after first sign-in.
INSERT INTO admins (username, password_hash) VALUES ('admin', '$2y$12$LkFq3ojaCKdT5XOLbgpr5OUpR9IukkEa0gMYlm56RWkQwdrS/rsI2');
