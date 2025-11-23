# Slice and Sip

A simple PHP/MySQL web application for an online food and drinks ordering system.

## Requirements

- XAMPP (Apache + PHP + MySQL)
- PHP 7.4+ (or compatible with your XAMPP)
- MySQL / MariaDB

## Installation

1. **Clone / copy the project**
   - Place the folder in your XAMPP `htdocs` directory, e.g.:
     - `c:/xampp/htdocs/slice_and_sip`

2. **Create the database**
   - Open **phpMyAdmin** (usually at `http://localhost/phpmyadmin`).
   - Go to the **Import** tab.
   - Select `database.sql` from the project root.
   - Click **Go** to create the `slice_and_sip_db` database and its tables.

3. **Configure database connection**
   - Open `includes/db_connect.php`.
   - Make sure the credentials match your local MySQL setup:
     - `$servername = "localhost";`
     - `$username = "root";` (default for XAMPP)
     - `$password = "";` (empty by default)
     - `$dbname = "slice_and_sip_db";`

4. **Run the application**
   - Start **Apache** and **MySQL** in the XAMPP Control Panel.
   - In your browser, go to:
     - `http://localhost/slice_and_sip/`

## Admin Area

- Admin pages are under the `/admin` directory (e.g. menu management, orders, user management, reports).
- Make sure you have an admin user in the `admin_users` table to log in.

## Notes

- If any page shows a SQL error about missing columns or tables, double-check that `database.sql` was imported correctly.
- You can customize styles in `assets/css/style.css` and adjust PHP logic in the `admin` and root `.php` files.
