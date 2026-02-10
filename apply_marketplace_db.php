<?php
/**
 * Marketplace Database Migration Script
 * Run this script to update the database for User Marketplace features
 */
require_once 'config.php';
require_once 'includes/functions.php';

// Only allow admin or run via CLI
if (php_sapi_name() !== 'cli' && !isAdmin()) {
    die("Unauthorized access.");
}

try {
    echo "Starting migration...\n";

    // 1. Create user_items table
    $sql1 = "CREATE TABLE IF NOT EXISTS user_items (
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
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    $pdo->exec($sql1);
    echo "✓ Table 'user_items' created or already exists.\n";

    // 2. Add columns to orders table
    $checkOrders = $pdo->query("SHOW COLUMNS FROM orders LIKE 'seller_id'");
    if (!$checkOrders->fetch()) {
        $pdo->exec("ALTER TABLE orders ADD COLUMN seller_id INT DEFAULT 0 COMMENT '0 for store, >0 for user-to-user'");
        $pdo->exec("ALTER TABLE orders ADD COLUMN order_type ENUM('store', 'marketplace') DEFAULT 'store'");
        echo "✓ Columns 'seller_id' and 'order_type' added to 'orders' table.\n";
    }
    else {
        echo "- 'orders' table already updated.\n";
    }

    // 3. Add columns to order_items table
    $checkOrderItems = $pdo->query("SHOW COLUMNS FROM order_items LIKE 'item_type'");
    if (!$checkOrderItems->fetch()) {
        $pdo->exec("ALTER TABLE order_items ADD COLUMN item_type ENUM('store', 'marketplace') DEFAULT 'store'");
        $pdo->exec("ALTER TABLE order_items ADD COLUMN user_item_id INT DEFAULT NULL");
        $pdo->exec("ALTER TABLE order_items ADD FOREIGN KEY (user_item_id) REFERENCES user_items(id) ON DELETE SET NULL");
        echo "✓ Columns 'item_type' and 'user_item_id' added to 'order_items' table.\n";
    }
    else {
        echo "- 'order_items' table already updated.\n";
    }

    echo "Migration completed successfully!\n";

}
catch (Exception $e) {
    die("Migration failed: " . $e->getMessage() . "\n");
}
?>
