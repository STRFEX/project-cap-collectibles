-- E-Commerce Database Schema for Collectibles Shop
-- Compatible with MySQL 5.7+ and MariaDB

-- Create database
CREATE DATABASE IF NOT EXISTS collectibles_shop;
USE collectibles_shop;

-- ============================================
-- Table: products
-- Stores all collectible items
-- ============================================
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    category VARCHAR(100) NOT NULL,
    image_url VARCHAR(255) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_category (category),
    INDEX idx_price (price)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- Table: users
-- Stores registered user accounts
-- ============================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(255),
    is_admin TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- Table: orders
-- Tracks customer orders
-- ============================================
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    order_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    total DECIMAL(10, 2) NOT NULL,
    status VARCHAR(50) DEFAULT 'pending',
    shipping_name VARCHAR(255),
    shipping_address TEXT,
    shipping_city VARCHAR(100),
    shipping_postal_code VARCHAR(20),
    shipping_phone VARCHAR(20),
    payment_method VARCHAR(50) DEFAULT 'cod',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_status (status),
    INDEX idx_payment_method (payment_method)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- Table: payments
-- Tracks payment transactions and proof-of-payment
-- ============================================
CREATE TABLE IF NOT EXISTS payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    transaction_reference VARCHAR(100),
    proof_file VARCHAR(255),
    status ENUM('pending', 'paid', 'failed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    INDEX idx_order_id (order_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- Table: order_items
-- Links products to orders
-- ============================================
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    INDEX idx_order_id (order_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- Table: password_reset_otps
-- Stores OTP codes for password reset
-- ============================================
CREATE TABLE IF NOT EXISTS password_reset_otps (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    email VARCHAR(255) NOT NULL,
    otp_code VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    expires_at DATETIME NOT NULL,
    verified TINYINT(1) DEFAULT 0,
    attempts INT DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_email (email)
);

-- Migration for existing databases:
-- ALTER TABLE password_reset_otps MODIFY COLUMN otp_code VARCHAR(255) NOT NULL;
-- ALTER TABLE password_reset_otps ADD COLUMN attempts INT DEFAULT 0 AFTER verified;

-- ============================================
-- Table: user_items (NEW for Marketplace)
-- Stores items listed by registered users
-- ============================================
CREATE TABLE IF NOT EXISTS user_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    seller_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    item_condition VARCHAR(50) NOT NULL,
    category VARCHAR(100) NOT NULL,
    image_url VARCHAR(255) NOT NULL,
    status ENUM('active', 'sold', 'pending', 'hidden') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (seller_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_seller (seller_id),
    INDEX idx_category (category),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- NOTE: The following ALTER statements are added for existing databases
-- ============================================
-- ALTER TABLE orders ADD COLUMN seller_id INT DEFAULT 0;
-- ALTER TABLE orders ADD COLUMN order_type ENUM('store', 'marketplace') DEFAULT 'store';
-- ALTER TABLE order_items ADD COLUMN item_type ENUM('store', 'marketplace') DEFAULT 'store';
-- ALTER TABLE order_items ADD COLUMN user_item_id INT DEFAULT NULL;
-- ALTER TABLE order_items ADD FOREIGN KEY (user_item_id) REFERENCES user_items(id) ON DELETE SET NULL;

-- ============================================
-- Sample Data: Products
-- 15 collectible items across various categories
-- ============================================

INSERT INTO products (name, description, price, category, image_url, stock) VALUES
-- Pokemon Cards
('Charizard VMAX - Rainbow Rare', 'Ultra-rare Charizard VMAX from Champions Path. PSA 10 gem mint condition. Perfect centering and corners. A must-have for any serious collector.', 899.99, 'Pokemon Cards', 'uploads/charizard-vmax.jpg', 3),
('Pikachu Illustrator Card (Replica)', 'High-quality replica of the legendary Pikachu Illustrator card. Framed and authenticated. Original worth millions, this replica is perfect for display.', 149.99, 'Pokemon Cards', 'uploads/pikachu-illustrator.jpg', 8),
('Lugia Neo Genesis 1st Edition', 'First edition Lugia from Neo Genesis set. Near mint condition with slight edge wear. Holographic shine intact. Year 2000 vintage.', 349.99, 'Pokemon Cards', 'uploads/lugia-neo.jpg', 5),
('Shiny Mew GX', 'Hidden Fates Shiny Vault Mew GX. Mint condition, never played. Stunning artwork with golden borders. Complete with original sleeve.', 124.99, 'Pokemon Cards', 'uploads/mew-gx.jpg', 12),

-- Stamps
('1918 Inverted Jenny Stamp', 'Famous US aviation error stamp with upside-down airplane. Museum-quality reproduction mounted in display case. Historical significance preserved.', 279.99, 'Stamps', 'uploads/inverted-jenny.jpg', 6),
('British Penny Black Collection', 'Set of 5 Penny Black stamps from 1840 - the world\'s first adhesive postage stamp. Various cancellations. Includes authentication certificate.', 1299.99, 'Stamps', 'uploads/penny-black.jpg', 2),
('Chinese Dragon Stamp Series', 'Complete set of Chinese Year of the Dragon stamps (1988-2012). Mint condition in presentation album. Includes historical information booklet.', 189.99, 'Stamps', 'uploads/dragon-stamps.jpg', 7),

-- Coins
('1909-S VDB Lincoln Penny', 'Rare first-year Lincoln cent with designer initials. Very fine condition with clear details. Housed in protective acrylic case with COA.', 749.99, 'Coins', 'uploads/1909-penny.jpg', 4),
('Morgan Silver Dollar 1884-O', 'New Orleans mint Morgan dollar in brilliant uncirculated condition. Original mint luster with minimal bag marks. 90% silver content.', 129.99, 'Coins', 'uploads/morgan-dollar.jpg', 15),
('Roman Empire Denarius', 'Authentic silver denarius from reign of Emperor Hadrian (117-138 AD). Over 1,900 years old. Depicts Roman temple on reverse.', 449.99, 'Coins', 'uploads/roman-denarius.jpg', 3),

-- Vintage Toys
('1980s Transformers Optimus Prime', 'Original G1 Optimus Prime in original box. Complete with all accessories, trailer, and instructions. Box shows shelf wear but toy is excellent.', 599.99, 'Vintage Toys', 'uploads/optimus-prime.jpg', 2),
('Star Wars Millennium Falcon 1979', 'Vintage Kenner Millennium Falcon playset from original trilogy era. Complete with all panels and working electronics. Rare find in this condition.', 899.99, 'Vintage Toys', 'uploads/millennium-falcon.jpg', 1),
('Hot Wheels Redline Collection', 'Set of 12 original Redline Hot Wheels from 1968-1972. Includes rare twin mill, custom Camaro. All with original paint and redline tires.', 1499.99, 'Vintage Toys', 'uploads/hot-wheels.jpg', 1),

-- Trading Cards (Other)
('Mickey Mantle 1952 Topps (Reprint)', 'Museum-quality reprint of iconic Mickey Mantle rookie card. Professionally framed with UV protection glass and descriptive plaque.', 79.99, 'Trading Cards', 'uploads/mickey-mantle.jpg', 20),
('Magic: The Gathering Black Lotus', 'Alpha Black Lotus in played condition. One of the Power Nine. Verified authentic by Cardboard Authority. Minor edge wear and surface scratches.', 8999.99, 'Trading Cards', 'uploads/black-lotus.jpg', 1);

-- ============================================
-- Sample Data: Users
-- Default admin account (password: admin123)
-- Default test user (password: test123)
-- ============================================

INSERT IGNORE INTO users (email, password, full_name, is_admin) VALUES
-- Admin account: email=haruheou@gmail.com, password=admin123
('haruheou@gmail.com', '$2y$10$1wLC014pBeRSeLwmFGPKK.i9cwAMKtgPQrJIh6Ul8P242jg15PSJ./.og/at2.uheWG/igi', 'Admin User', 1),
-- Test user: email=ferndeces@gmail.com, password=test123
('ferndeces@gmail.com', '$2y$10$1wLC014pBeRSeLwmFGPKK.i9cwAMKtgPQrJIh6Ul8P242jg15PSJ.', 'Test User', 0);

-- Note: For production use, change these passwords immediately!
-- Password hashes generated with PHP password_hash() using PASSWORD_DEFAULT (bcrypt)
