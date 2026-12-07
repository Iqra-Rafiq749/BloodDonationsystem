BLOOD DONATION MANAGEMENT SYSTEM (PHP + MYSQL)
==============================================

FEATURES
- Admin login/logout with PHP sessions and password hashing.
- Dashboard with donor and blood-request counts.
- Donor registration, donor listing, edit and delete (CRUD).
- Public donor search by blood group and city.
- Blood request registration and request-status management.
- MySQL prepared statements and basic server-side validation.

REQUIREMENTS
- XAMPP (Apache + MySQL) and a web browser.

INSTALLATION
1. Extract the folder "Blood_Donation_Management_PHP" into:
   C:\xampp\htdocs\
2. Open XAMPP Control Panel and start Apache and MySQL.
3. Open http://localhost/phpmyadmin
4. Import database.sql (select the SQL file from this project).
   This creates blood_donation_db and its tables.
5. Open http://localhost/Blood_Donation_Management_PHP/setup_admin.php
   Create your first admin username and password (minimum 8 characters).
6. IMPORTANT: Delete setup_admin.php after creating the admin.
7. Open:
   http://localhost/Blood_Donation_Management_PHP/

ADMIN WORKFLOW
- Login: login.php
- Dashboard: dashboard.php
- Add donor: add_donor.php
- View/edit/delete donors: view_donors.php
- Add blood request: add_request.php
- View/update requests: view_requests.php

DATABASE CONFIGURATION
Default XAMPP settings are in includes/config.php:
DB user: root
DB password: (blank)
Database: blood_donation_db
If your MySQL password is different, update DBPass.

NOTE
This is an academic/demo project. Donor phone numbers are shown in search results.
For a real deployment, add hospital verification, role-based access, consent,
rate limiting, CSRF protection, audit logs, and stricter privacy controls.
