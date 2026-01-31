# ⚙️ Setup Instructions

Follow these steps to get the Food Delivery Management System running on your local machine.

## Prerequisites
- **PHP** (>= 7.4)
- **MySQL** (or MariaDB)
- **Web Server** (Apache, Nginx, or PHP built-in server)
- **Composer** (Optional, if we add dependencies later)

## 1. Database Setup

1.  **Create Database**:
    Open your MySQL client (phpMyAdmin, Workbench, CLI) and create a new database named `food_delivery_db`.
    ```sql
    CREATE DATABASE food_delivery_db;
    ```

2.  **Import Schema**:
    Import the provide SQL file located at `sql/schema.sql`.
    ```bash
    mysql -u root -p food_delivery_db < sql/schema.sql
    ```
    *Or just copy the contents of `sql/schema.sql` and run them in your SQL query window.*

## 2. Configuration

1.  Open `config/db.php`.
2.  Update the database credentials to match your local environment.
    ```php
    $host = 'localhost';
    $db_name = 'food_delivery_db';
    $username = 'root'; // Change if needed
    $password = 'your_password'; // Change if needed
    ```

## 3. Running the Application

### Option A: Using PHP Built-in Server (Recommended for Dev)
Open your terminal in the project root directory and run:
```bash
php -S localhost:8000
```
Then access the app at: [http://localhost:8000](http://localhost:8000)

### Option B: Using XAMPP / WAMP
1.  Move the project folder to your `htdocs` or `www` directory.
2.  Access via [http://localhost/food-delivery](http://localhost/food-delivery) (adjust path as needed).

## 4. Default Accounts (For Testing)
*You may need to register new accounts to test different roles properly, as the schema currently provides structure but not seed data.*

- **Login**: `/index.php?page=auth/login`
- **Register**: `/index.php?page=auth/register`

## Troubleshooting
- **404 Errors**: Ensure you are routing through `index.php`. If using Apache, ensure `.htaccess` (if present) is correct. This app is designed to work with simple query param routing (`?page=...`) out of the box.
- **Database Connection Error**: Double check your credentials in `config/db.php`.
