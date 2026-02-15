# Bug Fixes & Resolutions Log
2: 
3: ## 2026-02-11 - Seller Image Upload UI Fix
4: 
5: **Version:** v1.4.1  
6: **Module:** Marketplace / Seller Dashboard  
7: **Type:** Bug Fix / UI Improvement  
8: 
9: ### Problem Description
10: The seller image upload feature had several UI failures:
11: - File input was hidden using `d-none`, making it non-functional in some browsers or difficult to trigger programmatically.
12: - No visual fallback if JavaScript failed to trigger the click on the drop zone.
13: - Lack of feedback after successful submission (no preview of the uploaded item).
14: - Broken image paths in Marketplace and Dashboard after submission due to inconsistent relative path handling.
15: 
16: ### Root Cause Analysis
17: - **Interaction:** `d-none` removes the element from the accessibility tree and can block interaction.
18: - **UX:** Success page redirected without showing the result of the upload.
19: - **Pathing:** Image URLs were stored/displayed as `uploads/filename` but were being resolved relative to different directory depths without a base URL prefix.
20: 
21: ### Solution Implemented
22: - **Frontend:** Replaced `d-none` with `visually-hidden` and added a `<label>` wrapper for the drop zone to ensure reliable native click propagation.
23: - **Feedback:** Implemented a session-based "last uploaded image" preview on the success page.
24: - **Consistency:** Standardized all image rendering to use `SITE_URL` prefixing in `marketplace.php`, `seller_dashboard.php`, and `edit_user_item.php`.
25: - **Security:** Maintained all existing MIME and size validations in `includes/functions.php`.
26: 
27: ### Files Modified
28: - `sell_item.php`: UI and Success Feedback improvements.
29: - `edit_user_item.php`: UI and path standardization.
30: - `marketplace.php`: Image path standardization.
31: - `seller_dashboard.php`: Thumbnail path standardization.
32: 
33: ### Security Impact Assessment
34: - **Neutral:** No security controls were removed. CSRF and MIME validation remains intact.
35: 
36: ### Retesting Required
37: - Verify image upload triggers on click/drag in multiple browsers.
38: - Verify success page displays the uploaded image preview.
39: - Verify Marketplace and Dashboard render thumbnails correctly.
40: 
41: ### Deployment Impact
42: Standard deployment of PHP files. Clean up `diag_upload.php` before production.
43: 
44: ### Backward Compatibility
45: Fully compatible. All existing images in `uploads/` will continue to render correctly with the new `SITE_URL` prefixing.
46: 

## 2026-02-11 - Admin Panel Restoration

**Version:** v1.0.1  
**Module:** Admin Panel  
**Type:** Bug Fix / Critical Restoration  

### Problem Description
The Admin Panel was reported as broken, with key navigational pages (`login.php`, `index.php`, `orders.php`, `add_product.php`, `edit_product.php`) and stylesheets missing from the directory structure, rendering the administration interface inaccessible and non-functional.

### Root Cause Analysis
Files appear to have been deleted or were never deployed to the `admin/` directory. Only `delete_product.php` and `verify_payment.php` remained, which provided clues to the intended architecture but were insufficient for operation.

### Solution Implemented
Recreated the missing admin pages and stylesheets based on the existing architectural patterns found in surviving files (`verify_payment.php` and `includes/functions.php`).

**Files Restored/Created:**
- `admin/login.php`: Secure login page with CSRF protection and session handling.
- `admin/index.php`: Dashboard with key metrics and Product Inventory management.
- `admin/orders.php`: Order history listing with status filtering.
- `admin/add_product.php`: Interface for adding new products with image upload support.
- `admin/edit_product.php`: Interface for updating existing products.
- `assets/css/admin.css`: Stylesheet supporting the admin layout (sidebar, cards, etc.).

### Security Impact Assessment
- **Positive:** Re-established secure access control. All new pages implement `requireAdmin()` middleware.
- **Positive:** Added CSRF protection to all forms (`csrfField()` and `verifyCsrfToken()`).
- **Positive:** Output escaping applied to all user-generated content using `htmlspecialchars`.
- **Positive:** Session regeneration implemented on login to prevent session fixation.

### Retesting Required
- Verify Admin Login works with valid credentials.
- Verify Dashboard loads stats correctly.
- Verify Product adding, editing, and deleting works.
- Verify Order history displays correctly and filters work.
- Verify Security (accessing pages without login redirects to login).

### Deployment Impact
Requires deployment of the new PHP files and the CSS file. No database changes required (schema already supported `is_admin`).

### Backward Compatibility
Fully compatible. Restored files match the links and redirects expected by `delete_product.php` and `verify_payment.php`.
