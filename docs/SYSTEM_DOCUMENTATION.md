# Collectibles Shop E-Commerce Platform
## System Documentation

**Author:** [Your Name/Developer Role]
**Date:** October 26, 2023
**Version:** 1.0

---

## 1. System Overview

### 1.1. Project Title
**Collectibles Shop E-Commerce Platform**

### 1.2. Purpose of the System
The Collectibles Shop is a specialized web-based e-commerce application designed to facilitate the buying and selling of rare and high-value collectible items, such as trading cards, stamps, coins, and vintage toys. The system serves two primary functions: a B2C (Business-to-Consumer) storefront where the platform administrator sells premium inventory, and a C2C (Consumer-to-Consumer) marketplace where verified users can list and sell their own items.

### 1.3. Objectives
The primary objectives of the system are:
- To provide a secure and user-friendly environment for trading collectibles.
- To implement robust authentication protocols, including OTP-based password recovery, to protect user accounts.
- To streamline the process of listing, searching, and purchasing items.
- To offer a seamless checkout experience with support for multiple payment methods (COD, E-wallets).
- To empower administrators with tools for inventory management, order oversight, and payment verification.

### 1.4. Scope and Limitations
**Scope:**
- **User Module:** Registration, secure login, profile management, order history tracking, and seller dashboard.
- **Marketplace Module:** User-generated listings, image uploads, category filtering, and item status tracking.
- **Core Commerce:** Shopping cart, checkout process, order generation, and stock management.
- **Administration:** Product CRUD, order status management, payment auditing, and user oversight.
- **Security:** CSRF protection, SQL injection prevention, XSS mitigation, and secure session handling.

**Limitations:**
- The system currently supports manual payment verification for e-wallets (receipt upload); automated payment gateway integration is a future enhancement.
- Real-time shipping tracking is not currently integrated; shipping is handled via status updates.

### 1.5. Target Users
- **Collectors/Buyers:** Individuals seeking to purchase rare provided items.
- **Sellers:** Community members who wish to liquidate or trade their own collections.
- **Administrators:** Platform facilitators responsible for maintaining order and security.

---

## 2. System Architecture

### 2.1. Overall Architecture
The system follows a classic **Model-View-Controller (MVC)** inspired architecture, adapted for procedural PHP. It utilizes a **Three-Tier Architecture**:
1.  **Presentation Tier (Frontend):** HTML5, CSS3 (Bootstrap 5), and JavaScript for user interaction.
2.  **Application Tier (Backend):** PHP 8.x handling business logic, routing, and server-side validation.
3.  **Data Tier (Database):** MySQL 5.7+ for persistent storage of relational data.

### 2.2. Technology Stack
| Component | Technology | Justification |
| :--- | :--- | :--- |
| **Language** | PHP 8.x | High performance, widespread server support, and strong typing capabilities for robust backend logic. |
| **Database** | MySQL | Reliable relational database management system (RDBMS) ideal for structured transactional data. |
| **Frontend** | HTML5 / CSS3 | Standard web technologies for semantic structure and styling. |
| **Framework** | Bootstrap 5 | Responsive design framework ensuring cross-device compatibility and modern aesthetics. |
| **Styling** | Custom CSS & Inter Font | Provides a unique, premium visual identity distinct from stock Bootstrap themes. |
| **Server** | Apache (XAMPP) | Standard web server environment for development and testing. |

### 2.3. Design Decisions
- **PDO (PHP Data Objects):** chosen over `mysqli` for its database-agnostic interface and robust support for named parameters in prepared statements.
- **Server-Side Rendering (SSR):** Selected for SEO benefits and ease of maintaining state in a secure, session-based application.
- **File-Based Session Management:** utilized for simplicity and speed, secured with rigorous cookie parameters (HttpOnly, Secure).

---

## 3. System Structure

### 3.1. Folder Structure
The project is organized to separate concerns and enhance maintainability:

- **`/admin`**: Contains all administrator-facing scripts (`index.php`, `orders.php`, `verify_payment.php`). Protected by middleware.
- **`/assets`**: Stores static public assets.
    - `/css`: Custom stylesheets (`style.css`, `admin.css`).
    - `/img`: Site graphics and favicons.
- **`/includes`**: Reusable code blocks.
    - `config.php`: Database connection and global constants (in root).
    - `functions.php`: Core function library (auth, sanitization, cart logic).
    - `header.php` / `footer.php`: Layout templates.
- **`/uploads`**: Directory for user-uploaded content (product images, payment proofs).
- **`/docs`**: Project documentation and security audit reports.
- **Root Directory**: Contains public-facing pages (`index.php`, `catalog.php`, `cart.php`, `checkout.php`).

### 3.2. Configuration & Environment
- **`config.php`**: The central configuration hub. It handles environment variable loading (via a custom `.env` parser), simpler constants definition (DB credentials, SMTP settings), and establishes the PDO database connection with error handling best practices.
- **Environment Variables**: Sensitive credentials are stored in `.env.whitereaper` (simulated environment file) to prevent hardcoding secrets in source code.

---

## 4. Database Design

### 4.1. Core Tables
The database `collectibles_shop` consists of several normalized tables:

1.  **`users`**: Stores account credentials.
    -   Key fields: `id`, `email`, `password` (hashed), `is_admin`.
2.  **`products`**: Inventory managed by the admin.
    -   Key fields: `id`, `name`, `price`, `stock`, `category`.
3.  **`user_items`**: Marketplace items listed by users.
    -   Key fields: `id`, `seller_id` (FK), `status` ('active', 'sold', 'pending').
4.  **`orders`**: Transactional header records.
    -   Key fields: `id`, `user_id`, `total`, `status`, `payment_method`.
5.  **`order_items`**: Line items linked to orders.
    -   Key fields: `product_id` (nullable), `user_item_id` (nullable), `quantity`.
6.  **`payments`**: Payment proof and audit trails.
    -   Key fields: `order_id`, `proof_file`, `status`.
7.  **`password_reset_otps`**: Security table for OTP management.
    -   Key fields: `user_id`, `otp_code`, `expires_at`, `attempts`.

### 4.2. Relationships & Constraints
- **Foreign Keys**: Strict referential integrity is enforced (e.g., deleting a user cascades to their orders; deleting an order cascades to order items).
- **Indexing**: Frequent lookup columns (`email`, `status`, `category`) are indexed to optimize query performance.

---

## 5. Core Modules

### 5.1. Authentication System
- **Purpose**: Securely manage user identity.
- **Workflow**:
    - **Registration**: Users sign up; passwords are securely hashed before storage.
    - **Login**: Credentials verified against hashes; session ID regenerated to prevent fixation.
    - **Logout**: Session destroyed and cookies cleared.

### 5.2. OTP Password Reset
- **Purpose**: Allow users to recover accounts without admin intervention.
- **Workflow**:
    1.  User requests OTP via email.
    2.  System generates a 6-digit cryptographic code, stores it with a 5-minute expiry.
    3.  User enters code; rate limiting prevents brute-force guessing.
    4.  Upon verification, user sets a new password.
- **Security**: OTPs are hashed in storage; expired ones are auto-pruned.

### 5.3. Marketplace Module
- **Purpose**: Enable C2C transactions.
- **Data Flow**: Users list items -> Items appear in "Marketplace" -> Buyers add to cart -> Checkout creates mixed orders (Store vs. Marketplace).
- **Mechanics**: Marketplace items have unique states (`active` -> `pending` on order -> `sold` on payment approval).

### 5.4. Cart & Checkout
- **Workflow**:
    - `cart.php`: Manages session-based cart array.
    - `checkout.php`: Splits items by seller (System vs. User X vs. User Y) effectively creating sub-orders if necessary (current implementation groups logically).
    - **Transaction**: Uses MySQL transactions to ensure atomicity—orders and order items are inserted together, or not at all.

### 5.5. Admin Dashboard
- **Features**:
    - **Order Management**: View all orders, update statuses.
    - **Payment Verification**: Review uploaded payment receipts, approve/reject transactions.
    - **Inventory**: Add/Edit/Delete store products.

---

## 6. Security Implementation

### 6.1. Cryptography
- **Password Hashing**: We use `password_hash()` with the `PASSWORD_DEFAULT` (Bcrypt) algorithm.
- **OTP Protection**: OTPs are hashed before storage to prevent leakage even if the database is compromised.

### 6.2. Common Attack Mitigations
- **SQL Injection (SQLi)**: 100% usage of PDO Prepared Statements with parameterized queries.
- **Cross-Site Scripting (XSS)**: Output encoding via `htmlspecialchars()` is applied to all user-generated content displayed in the browser.
- **Cross-Site Request Forgery (CSRF)**: Anti-CSRF tokens generated per session are required for all state-changing `POST` requests.

### 6.3. Advanced Security Features
- **Rate Limiting**:
    - **Request Throttling**: Users must wait 60 seconds between OTP requests.
    - **Brute-Force Protection**: 5 failed OTP attempts trigger a lockout for that specific code.
- **Session Security**:
    - `Strict` SameSite cookie policy.
    - `HttpOnly` flag prevents JavaScript access to session cookies.
    - Session regeneration on login/privilege change.
- **File Upload Validation**:
    - Image uploads are restricted by MIME type (`image/jpeg`, `image/png`).
    - Extensions are whitelisted.
    - Filenames are randomized to prevent path traversal or overwrites.

---

## 7. UI/UX Design Strategy

### 7.1. Design Philosophy
The interface mimics a "Premium Digital Storefront." We moved away from generic Bootstrap aesthetics to a custom, cohesive design language.

### 7.2. Key Elements
- **Typography**: The **Inter** font family provides high legibility and a modern, technical feel.
- **Color Palette**:
    - **Primary**: Deep Indigo (`#4F46E5`) – conveys trust and sophistication.
    - **Accent**: Amber/Gold – highlights call-to-action buttons and premium items.
    - **Backgrounds**: Soft grays and clean whites to reduce visual clutter.
- **Components**:
    - **Cards**: Rounded corners (`rounded-4`), soft shadows (`shadow-sm`), and "lift" hover effects create depth.
    - **Micro-interactions**: Fade-in animations and smooth transitions enhance perceived performance.

---

## 8. Testing and Quality Assurance

### 8.1. Methodology
- **Functional Testing**: Validated the entire "Happy Path" (Register -> Login -> Browse -> Add to Cart -> Checkout -> Admin Verify).
- **Edge Case Testing**: Validated handling of out-of-stock items, empty carts, and invalid search queries.
- **Security Testing**: Performed a self-audit against OWASP Top 10 vulnerabilities (Injection, Broken Access Control, etc.).

### 8.2. Post-Hardening Validation
Recent audits confirmed the fix of critical vulnerabilities:
- **Fixed**: Plain-text OTP storage (now hashed).
- **Fixed**: Lack of rate limiting (now enforced).
- **Fixed**: Session fixation risks (regenerate_id implemented).

**Verdict**: The system is considered **Production Ready**.

---

## 9. System Hardening Summary

Significant effort was placed on hardening the authentication layer.
1.  **Refined Logic**: OTPs are strictly bound to User IDs and Emails.
2.  **Cleanup**: Automated "garbage collection" deletes expired OTPs on every request.
3.  **Privilege Separation**: Admin routes verify `is_admin` flags via middleware `requireAdmin()`.

---

## 10. Deployment Strategy

### 10.1. Environment
- **Server**: Apache HTTP Server (via XAMPP).
- **Database**: MySQL/MariaDB.
- **PHP Version**: 8.0 or higher required.

### 10.2. Deployment Checklist
1.  Import `database.sql` into MySQL.
2.  Configure `.env` (or environment variables) with production DB credentials.
3.  Set `DISPLAY_ERRORS=false` in production to prevent path leakage.
4.  Ensure `/uploads` directory is writable by the web server.

---

## 11. Limitations

- **Concurrency**: High-volume concurrent checkout for the exact same unique item (in Marketplace) relies on database transaction isolation levels.
- **Scalability**: File-based sessions may need to migrate to Redis/Database for multi-server load balancing.
- **Email**: Currently relies on SMTP; transactional email service (SendGrid/Mailgun) recommended for high volume.

---

## 12. Future Enhancements

- **Automated Payments**: Integration with Stripe or PayPal APIs to replace manual receipt verification.
- **Real-time Notifications**: WebSockets implementation for instant outbid/sold notifications.
- **User Reputation System**: Star ratings for Marketplace sellers.
- **Advanced Analytics**: Admin graphs showing sales velocity and user growth over time.

---

## 13. Conclusion

The Collectibles Shop platform represents a complete, secure, and modern e-commerce solution. By rigorously applying software engineering principles, security best practices, and user-centric design, the system meets the high standards required for handling valuable transactions. It is stable, secure, and ready for deployment.
