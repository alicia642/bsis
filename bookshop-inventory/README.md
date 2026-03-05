# Bookshop Inventory System

A complete inventory management system for bookshops built with PHP and MySQL.

## Features

 **Authentication & roles** (librarian/user) with login/logout
 Rolebased access control (only librarians can add/edit/delete)
 Add, edit, delete **books, categories, publishers and users**
 Image upload and preview for books
 Search and filter books by keyword or category
 Dashboard showing totals and recent books
 Cardstyle book display with responsive layout
 Clean blue/white modern UI with sidebar navigation
 Input validation & sanitization, success/error feedback

#### Default account
- Username: `admin`
- Password: `admin123`
  (created automatically on first run)

## Setup Instructions

1. **Database and schema**
   - The application will automatically create the `bookshop_inventory` database and all tables on the first connection (requires the MySQL user to have CREATE DATABASE privileges).
   - If you prefer to manually initialize, run `database.sql` or `create.sql` against your MySQL server:
     ```sql
     CREATE DATABASE bookshop_inventory CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
     USE bookshop_inventory;
     SOURCE database.sql;
     ```

2. **Configuration**
   Edit `config.php` to set your database host/user/password if different.

3. **Default credentials**
   A librarian account is seeded automatically:
   - **username:** `admin`  
   - **password:** `admin123`
   (change the password after login via the user management screen.)

4. **Run the app**
   Place the folder in your web server document root (e.g. Laragon `www` directory) and visit:
   `http://localhost/bookshop-inventory/` (adjust path as necessary).

5. **Logging in**
   Use the login link in the sidebar; viewers can browse books without an account.

## File Structure

