# E-Ticketing System — Module 5: Implementation

**Author:** Lance Otieno (SCNI/03008/2024)

This module implements the full working system designed in Modules 2–4:
the ERD/Class Diagram (Module 2), Use Cases (Module 3), and UI/UX wireframes
(Module 4) are now built as PHP + MySQL pages.

## 1. Requirements
- XAMPP (Apache + MySQL + PHP 8+)
- Visual Studio Code

## 2. Setup Steps

1. Copy the whole `ETS_Module5` folder into your XAMPP `htdocs` directory, e.g.
   `C:\xampp\htdocs\ETS_Module5`.
2. Start **Apache** and **MySQL** from the XAMPP Control Panel.
3. Open **phpMyAdmin** (`http://localhost/phpmyadmin`) → **Import** →
   select `sql/ets_database.sql` → **Go**. This creates the `ets_db`
   database and all tables (customers, events, ticket_categories,
   bookings, payments, verifications, administrators) plus sample events.
4. In your browser, visit:
   `http://localhost/ETS_Module5/create_admin.php`
   This safely hashes and sets the admin password (default: `Admin@123`,
   username: `admin`). **Delete `create_admin.php` after running it once.**
5. Visit `http://localhost/ETS_Module5/index.php` to use the system.

## 3. Folder Structure
```
ETS_Module5/
├── config/db.php          -> database connection
├── sql/ets_database.sql   -> full schema + seed data
├── index.php               -> landing page
├── register.php            -> customer registration
├── login.php                -> shared customer/admin login
├── logout.php
├── create_admin.php        -> one-time admin password setup
├── customer/
│   ├── dashboard.php        -> browse events
│   ├── select_event.php     -> choose category & book
│   ├── upload_payment.php   -> submit payment proof
│   ├── booking_status.php   -> track booking
│   └── eticket.php          -> view/print e-ticket
├── admin/
│   ├── dashboard.php         -> stats overview
│   ├── verify_bookings.php   -> approve/reject bookings
│   ├── manage_events.php     -> create events & categories
│   └── reports.php           -> generate reports
├── assets/style.css
└── uploads/                  -> stores payment proof files
```

## 4. Default Login
| Role     | Username/Email | Password  |
|----------|-----------------|-----------|
| Admin    | admin           | Admin@123 |
| Customer | (register your own account) | — |

## 5. Security Notes
- All passwords are hashed with PHP's `password_hash()`.
- All database queries use prepared statements (mysqli) to prevent SQL injection.
- Uploaded files are restricted by extension and blocked from execution via `.htaccess`.
