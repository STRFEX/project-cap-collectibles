<?php
/**
 * Migration Script: Fix Order Items Foreign Key Constraint
 * Allows product_id to be NULL to accommodate marketplace items.
 */
require_once 'config.php';

echo "<h2>Fixing order_items Schema...</h2>";

try {
    // 1. Drop old FK if necessary (depending on DB version it might need explicit dropping or just modify)
    // Most MySQL versions allow modifying nullability while keeping the FK as long as the parent exists.

    echo "Modifying 'product_id' column to allow NULL...<br>";
    $pdo->exec("ALTER TABLE order_items MODIFY COLUMN product_id INT NULL");
    echo "✓ Column modified to allow NULL.<br>";

    echo "<h3>Fix applied successfully!</h3>";
    echo "<p>Marketplace items can now be ordered without foreign key violations.</p>";

}
catch (PDOException $e) {
    echo "<h3 style='color:red'>Migration failed!</h3>";
    echo "Error: " . $e->getMessage();
}
?>
