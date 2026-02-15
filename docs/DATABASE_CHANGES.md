# Database Changes

## 2026-02-12 - Order Items FK Constraint Fix (Nullability)
- **Table affected**: `order_items`
- **Change type**: Schema Modification (Column Nullability)
- **Problem**: Order processing failed for marketplace items.
- **Root Cause**: `product_id` was `NOT NULL`, but marketplace items don't have a product ID in the `products` table.
- **Solution**: Modified `product_id` to be `NULL` in `order_items`.
- **Files modified**: [database.sql](file:///c:/xampp/htdocs/shop/database.sql), [checkout.php](file:///c:/xampp/htdocs/shop/checkout.php)
- **Security Impact**: None. Restores functional integrity for marketplace transactions.
- **Backward Compatibility**: N/A.

---

## 2026-02-12 - OTP Verification Fix (Hasing & Clock Synchronization)
- **Table affected**: `password_reset_otps`
- **Change type**: Security Hardening & Bug Fix
- **Problem**: Valid OTPs were consistently rejected or incorrectly marked as expired.
- **Root Cause**: 
    1. **Hash Truncation**: `otp_code` column was `VARCHAR(10)`, truncating 60-char hashes.
    2. **Clock Drift**: 7-hour timezone mismatch between PHP and DB caused immediate expiry.
- **Solution**: 
    - Expanded `otp_code` to `VARCHAR(255)`.
    - Synchronized all time calculations (`expires_at`, `cooldown`) to use MySQL `NOW()` instead of PHP `date()`.
- **Files modified**: [database.sql](file:///c:/xampp/htdocs/shop/database.sql), [functions.php](file:///c:/xampp/htdocs/shop/includes/functions.php)
- **Security Impact**: Vital. Restores the integrity of the hashed OTP verification system.
- **Backward Compatibility**: N/A (fixes a broken state).

---

## 2026-02-12 - Order Processing Schema Fix
- **Table affected**: `orders`, `order_items`
- **Change type**: Schema Modification (New Columns & Constraints)
- **Problem**: Order processing failed with `Unknown column 'payment_method'` error.
- **Root Cause**: The active database schema was missing columns required by the marketplace order logic.
- **Solution**: 
    - Added `payment_method`, `seller_id`, and `order_type` to the `orders` table.
    - Added `item_type` and `user_item_id` (with foreign key) to the `order_items` table.
- **Files modified**: [database.sql](file:///c:/xampp/htdocs/shop/database.sql), [checkout.php](file:///c:/xampp/htdocs/shop/checkout.php)
- **Security Impact**: Negligible. Improves data attribution for marketplace orders.
- **Backward Compatibility**: Fully backward compatible. Defaults set to 'store' and '0' for legacy orders.

---

## 2026-02-11 - Marketplace Catalog Integration
- **Table affected**: `user_items`
- **Change type**: Schema Modification (New Foreign Key)
- **Problem**: Community listings were disconnected from the official shop catalog.
- **Root Cause**: Lack of structural link between user-listed items and store products.
- **Solution**: Added `product_id` column to `user_items` table with a foreign key constraint to the `products` table.
- **Files modified**: [database.sql](file:///c:/xampp/htdocs/shop/database.sql), [sell_item.php](file:///c:/xampp/htdocs/shop/sell_item.php), [marketplace_item.php](file:///c:/xampp/htdocs/shop/marketplace_item.php)
- **Security Impact**: Negligible. Foreign key enforces referential integrity.
- **Backward Compatibility**: Fully backward compatible.
