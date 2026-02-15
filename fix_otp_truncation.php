<?php
/**
 * Migration Script: Fix OTP Hash Truncation
 * Increases the otp_code column length to VARCHAR(255) to accommodate password_hash().
 */
require_once 'config.php';

echo "<h2>Fixing OTP Schema Truncation...</h2>";

try {
    // 1. Expand otp_code column
    echo "Expanding 'otp_code' column to VARCHAR(255)...<br>";
    $pdo->exec("ALTER TABLE password_reset_otps MODIFY COLUMN otp_code VARCHAR(255) NOT NULL");
    echo "✓ Column expanded.<br>";

    echo "<h3>Fix applied successfully!</h3>";
    echo "<p>Existing unverified OTPs may still be truncated. Please request a NEW OTP to verify the fix.</p>";

}
catch (PDOException $e) {
    echo "<h3 style='color:red'>Migration failed!</h3>";
    echo "Error: " . $e->getMessage();
}
?>
