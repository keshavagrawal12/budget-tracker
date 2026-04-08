# Personal Budget Tracker

A simple and interactive Personal Budget Tracker web application built using PHP, MySQL, HTML, CSS, and Vanilla JavaScript.

## Features
- **User Authentication:** Login and registration system.
- **Dashboard:** Overview of your finances, including recent transactions.
- **Transaction Management:** Add income and expense records.
- **Categories:** Organize transactions by various categories.
- **Budgeting:** Set and manage expected monthly limits.

## Prerequisites
- Local Web Server (e.g. Laravel Herd, XAMPP, WAMP, MAMP)
- PHP (7.4 or higher recommended)
- MySQL Database Server

## Installation & Setup

1. **Place the project files** into your web server's root directory (e.g., `htdocs` for XAMPP, `www` for WAMP, or `webtech` for Laravel Herd).

2. **Database Setup:**
   - Open your MySQL management tool (e.g., phpMyAdmin, TablePlus, or MySQL CLI).
   - You need to import the database structure to create the tables (`users`, `categories`, `transactions`, `budgets`).
   - Locate the `db/budget_tracker.sql` file in the project folder.
   - Run/Import this SQL file into your local MySQL server.
   > **Note:** The SQL script automatically creates a database named `budget_tracker` and seeds it with default expense/income categories.

3. **Connect PHP to the MySQL Database:**
   - Open the database configuration file located at: `php/db.php`.
   - Update the variables to match your local MySQL server credentials:
     ```php
     <?php
     $host = '127.0.0.1'; // or 'localhost'
     $db   = 'budget_tracker';
     $user = '';      // Switch to your MySQL username
     $pass = ''; // Switch to your MySQL password (leave empty '' if none)
     $charset = 'utf8mb4';
     // ...
     ```

4. **Run the Application:**
   - Ensure your local web server and MySQL server are running.
   - Open your web browser and navigate to the project directory URL (e.g., `http://localhost/budget-tracker/` or your configured local domain).
   - Register a new account to start tracking your budget!

## Project Structure
- `/db/` - Contains the database initial SQL script
- `/php/` - Backend authentication, database connection (`db.php`), and PHP logic
- `/css/` - Stylesheets
- `/js/` - Frontend JavaScript logic
- `/img/` - Image assets
- `*.php` (root) - Main layout views (login, dashboard, transactions, reports, profile)
