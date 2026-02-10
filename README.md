# Collectibles Shop - User Manual & Setup Guide

Welcome to the Collectibles Shop project! This manual provides step-by-step instructions on how to set up, configure, and run the application on your local machine.

## 📋 Prerequisites

Before you begin, ensure you have the following software installed:

1.  **XAMPP** (or any AMP stack like WAMP/MAMP)
    *   **PHP**: Version 7.2 or higher (Recommended: 8.0+)
    *   **MySQL/MariaDB**: For the database
    *   **Apache**: Web server
2.  **Composer**
    *   Required for managing PHP dependencies (PHPMailer, etc.)
    *   Download from: [getcomposer.org](https://getcomposer.org/)

---

## 🚀 Installation & Setup

### 1. Project Placement
1.  Navigate to your XAMPP installation directory (usually `C:\xampp`).
2.  Open the `htdocs` folder.
3.  Place the project folder named `shop` inside `htdocs`.
    *   Final path should look like: `C:\xampp\htdocs\shop`

### 2. Install Dependencies
1.  Open your terminal or command prompt.
2.  Navigate to the project directory:
    ```bash
    cd C:\xampp\htdocs\shop
    ```
3.  Run the following command to install required PHP libraries:
    ```bash
    composer install
    ```
    *This will create a `vendor` folder containing PHPMailer and other dependencies.*

### 3. Database Setup
1.  Start **Apache** and **MySQL** modules from the XAMPP Control Panel.
2.  Open your web browser and go to **phpMyAdmin**: [http://localhost/phpmyadmin](http://localhost/phpmyadmin)
3.  Click on **Databases** tab.
4.  Create a new database named: `collectibles_shop`
    *   Collation: `utf8mb4_general_ci` (optional but recommended)
5.  Select the newly created `collectibles_shop` database from the left sidebar.
6.  Click on the **Import** tab.
7.  Click **Choose File** and select the `database.sql` file located in your project folder (`C:\xampp\htdocs\shop\database.sql`).
8.  Click **Go** at the bottom to import the tables and sample data.

### 4. Configuration
The project is pre-configured for a standard XAMPP environment. However, if your setup differs, check `config.php`.

**Database Settings (`config.php`):**
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'collectibles_shop');
define('DB_USER', 'root');
define('DB_PASS', ''); // Default XAMPP has no password
```

**Email Settings:**
To enable features like "Forgot Password", configuring SMTP in `config.php` is necessary.
```php
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_USERNAME', 'your_email@gmail.com');
define('SMTP_PASSWORD', 'your_app_password');
```
*Note: For local testing without sending real emails, you can leave these as is, but email features will fail quietly or show an error.*

---

## 🏃 Running the Application

1.  Ensure **Apache** and **MySQL** are running in XAMPP.
2.  Open your web browser.
3.  Navigate to:
    👉 [http://localhost/shop](http://localhost/shop)

---

## 🔑 Default Accounts

The database comes with pre-created accounts for testing:

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@shop.com` | `admin123` |
| **User** | `test@example.com` | `test123` |

*Note: Passwords are hashed in the database using `password_hash()`.*

---

## 📂 Project Structure

*   **/admin**: Administrative backend files (dashboard, manage products).
*   **/includes**: Reusable components (header, footer, database functions).
*   **/uploads**: Directory for product images.
*   **/vendor**: Third-party libraries managed by Composer.
*   **/email_templates**: HTML templates for system emails.
*   **config.php**: Global configuration settings.
*   **database.sql**: Database schema and seed data.

## 🛠 Features

*   **User Authentication**: Register, Login, Logout, Password Reset.
*   **Product Catalog**: Browse and search products by category.
*   **Shopping Cart**: Add items, adjust quantities, remove items.
*   **Checkout Flow**: Shipping details, order summary, success page.
*   **Admin Panel**:
    *   Manage Products (Add, Edit, Delete, Upload Images).
    *   View Order Statistics.
*   **Security**: PDO prepared statements, password hashing, session management.

---

## ❓ Troubleshooting

*   **"Database connection failed"**:
    *   Check if MySQL is running in XAMPP.
    *   Verify credentials in `config.php`.
    *   Ensure you created the database `collectibles_shop`.
*   **Images not loading**:
    *   Ensure the `uploads` folder exists and has read permissions.
*   **404 Errors**:
    *   Ensure the project folder is named `shop` and is inside `htdocs`.
    *   URL should be `localhost/shop`.
