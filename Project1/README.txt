AM SPORTS ACADEMY — PHP + MySQL WEBSITE
=======================================

HOW TO RUN IT WITH XAMPP
1. Install XAMPP and start "Apache" and "MySQL" in the XAMPP Control Panel.
2. Copy the whole "am-sports-academy" folder into:  C:\xampp\htdocs\
3. Open  http://localhost/phpmyadmin  -> click "Import" -> choose the file
   "database.sql" from this folder -> click "Import" (or "Go").
   This creates the database "am_sports_academy" with all tables.
4. Open  http://localhost/am-sports-academy/

If your MySQL has a password or another port, change it in "config.php".
The phone number and address shown on the site are also in "config.php".

HOW CUSTOMERS LEARN THEY ARE APPROVED
   1. Check Status page (works straight away):
      After sending a form the customer gets a reference number
      (AM-0001 for a registration, TR-0001 for a trial). On "Check Status"
      they type that number and their phone number and see Pending,
      Approved, Rejected, Confirmed, Completed or Cancelled.
   2. Email (off until you set it up):
      When staff choose Approved / Rejected (registrations) or
      Confirmed / Cancelled (trials) and press Save, the customer gets an
      email, if they typed an email address on the form.
      To turn it on, open "config.php" and fill in SMTP_USER (your Gmail
      address) and SMTP_PASS (a Gmail "App password", not your normal
      password). The steps are written in config.php. Your computer
      needs an internet connection to send email.

UPDATING FROM THE FIRST VERSION
   Starting fresh: import "database.sql" as in step 3.
   Already have real registrations you want to keep: do NOT import
   database.sql again (it empties the tables). Import "upgrade.sql"
   instead, and copy these new files over the old ones.

STAFF (ADMIN) PANEL
   http://localhost/am-sports-academy/admin/login.php
   Username: admin
   Password: admin123
   Change the password after the first sign-in (Admin -> Password).

FILES
   index.php          Home page with the image slider
   sports.php         Sports -> All Sports
   description.php    Sports -> Description
   timeslots.php      Sports -> Time Slots (shows seats left)
   trials.php         Sports -> Trials (trial booking form)
   register.php       Sports -> Registration (registration form)
   about.php          About Us
   contact.php        Contact (message form)
   status.php         Check Status (customer looks up their request)
   admin/             Staff panel: dashboard, registrations, trials,
                      time slots, messages, change password
   includes/          Shared header, footer, PHP functions and the email sender
   assets/            CSS, JavaScript and images
   database.sql       MySQL tables and starting data
   upgrade.sql        Only for updating an older copy of the database
   config.php         Database settings, academy contact details, email settings

DATABASE TABLES
   sports, time_slots, registrations, trial_bookings,
   contact_messages, admins

Needs PHP 8.0 or newer (XAMPP 8.x) with MySQL or MariaDB.
