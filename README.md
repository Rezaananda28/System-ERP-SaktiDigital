# ERP System - ReadMe

## Project Overview
This project is an **ERP (Enterprise Resource Planning) System** designed to manage customers, items, invoices, and reports. The system is built using **PHP (with PDO for database interaction), MySQL, Bootstrap, and FontAwesome** for the UI.

---

## Assumptions Made

1. **Database Structure**:
   - The provided database structure includes tables for customers, districts, invoices, invoice items, items, item categories, and item subcategories.
   - Each table is assumed to have relationships via **foreign keys**, ensuring data integrity.
   
2. **User Authentication**:
   - A `users` table exists, managing login credentials and user sessions.
   - `$_SESSION['user_id']` and `$_SESSION['user_name']` are used to store logged-in user details.
   
3. **Security Practices**:
   - SQL queries use **prepared statements** to prevent SQL injection.
   - Session handling ensures users are authenticated before accessing protected pages.
   
4. **User Interface Enhancements**:
   - Bootstrap is used for styling to ensure a responsive UI.
   - FontAwesome icons are integrated for better navigation experience.
   - JavaScript handles **sidebar toggling** for an improved UX.

---

## How to Set Up the Project Locally

### Prerequisites
Ensure you have the following installed on your system:
- **XAMPP / WAMP / LAMP** (For Apache, MySQL, PHP support)
- **PHP 7.4+** (Recommended)
- **MySQL 5.7+**
- **Composer** (For dependency management)
- **Git** (Optional but recommended)


### Step 1: Configure the Database
1. Open **phpMyAdmin** or MySQL CLI.
2. Create a database:
```sql
CREATE DATABASE erp_db;
```
3. Import the provided SQL file:
```sh
mysql -u root -p erp_system < database/erp_db.sql
```

### Step 2: Configure Environment Variables
1. Rename `.env.example` to `.env` and configure the database connection:
```ini
DB_HOST=localhost
DB_NAME=erp_system
DB_USER=root
DB_PASS=
```
2. If not using `.env`, update `config/db.php` with correct database credentials.

### Step 3: Start Local Server
Using XAMPP/WAMP:
- Start **Apache** and **MySQL** services.
- Place the project inside `htdocs` (for XAMPP) or `www` (for WAMP).
- Access it via `http://localhost/ERP-System/`.


### Step 4: Default Admin Login
Use these default credentials to log in:

Username: admin
Password: admin123

(Update credentials in the database if required.)
---

## Features
✅ **User Authentication** (Login/logout, session management)  
✅ **Manage Customers** (Add, Edit, View)  
✅ **Manage Items** (CRUD operations, Category & Subcategory support)  
✅ **Invoices & Reports** (View transactions, generate invoices)  
✅ **Responsive Dashboard** (Bootstrap-based UI)  

---

## Troubleshooting
1. **Database connection issues?**
   - Ensure MySQL is running and credentials are correct in `config/db.php`.
2. **Login not working?**
   - Check if the `users` table has the correct data.
3. **Blank page / Errors?**
   - Enable debugging in `php.ini` by setting:
   ```ini
   display_errors = On
   error_reporting = E_ALL
   ```
   - Or modify `config/db.php`:
   ```php
   ini_set('display_errors', 1);
   error_reporting(E_ALL);
   ```

---

## Future Enhancements
- Implement **role-based access control (RBAC)**
- Add **export features** (PDF/CSV)
- Integrate **AJAX for a better user experience**

