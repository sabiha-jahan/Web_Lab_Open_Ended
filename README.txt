CAMPUSEVENTS - STUDENT EVENT MANAGEMENT SYSTEM
CSE 3120 Web Programming | Open-ended Lab | University of Liberal Arts Bangladesh

STACK: PHP 8.1+, MySQL/MariaDB (PDO), HTML5, CSS3, vanilla JavaScript. No framework needed.

INSTALL (XAMPP)
1. Copy the folder "Student_Event_Management_System" to C:\xampp\htdocs\
2. Start Apache and MySQL in the XAMPP Control Panel.
3. Open http://localhost/phpmyadmin -> Import -> choose database/event_management.sql -> Go.
   (The file creates the database "event_management" and demo data automatically.)
4. Open http://localhost/Student_Event_Management_System/
   If your MySQL user/password differ from root/blank, edit config/config.php.

DEMO ACCOUNTS (password for all: admin123)
  Admin portal : http://localhost/Student_Event_Management_System/admin/login.php
                 Email: admin@ulab.edu.bd
                 Password: admin123
  Student      : nusrat@student.ulab.edu.bd  (or create your own on the Register page)

FEATURES
Public   : home page, search + category filter + upcoming/past, event cards and detail pages with locally stored category-related images
Student  : register account, log in, register for an event, cancel, re-register, dashboard, edit profile/password
Admin    : separate staff login (with lockout after 5 failed attempts), dashboard analytics,
           create/edit/delete events, publish/unpublish (draft), seat limits, attendee list,
           registrations search + filter + cancel, CSV export, add/edit/delete/search student accounts

FOLDERS
  config/     database settings
  includes/   bootstrap (DB, session, helpers), layouts, event card component
  student/    student pages and actions
  admin/      admin pages and actions (all protected by require_admin())
  assets/     css (style.css, admin.css), js (app.js), and local event images
  database/   event_management.sql (schema + seed)
  docs/       feature list, database design and ethics notes for the lab report

SECURITY / ETHICS
PDO prepared statements, bcrypt password hashing, output escaping, CSRF tokens on every POST,
role checks on every protected page, session ID regeneration at login, login throttling,
safe redirects, transaction + row lock on registration (no overbooking).
Change the demo passwords before any real deployment. Use sample data only.
