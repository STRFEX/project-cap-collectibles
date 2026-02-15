# Feature Updates Log

## 2026-02-12 - Seller UI/UX Unification (Admin Mirroring)

**Version:** v1.5.0  
**Module:** Marketplace / Seller Dashboard  
**Type:** Feature / Refactor  

### Description
Refactored the Seller's item listing page (`sell_item.php`) to achieve complete UI/UX consistency with the Admin Panel's product management interface. This update ensures that sellers experience the same premium, high-contrast design language used by administrators, while preserving essential marketplace features like item condition and catalog templates.

### Changes Implemented
1.  **UI Alignment**:
    -   Implemented the Admin dual-header system ("Marketplace Control" / "List New Collectible").
    -   Standardized all form inputs with `form-control-lg` and `form-select-lg` for better accessibility.
    -   Adopted the Admin grid layout (split category/price rows) and card shadow effects.
2.  **Logic & Security Synchronization**:
    -   Synced server-side validation to match Admin's `add_product.php` patterns.
    -   Hardened `seller_id` enforcement by strictly using session-based identification, ensuring no manual override via POST is possible.
    -   Aligned image upload error handling and feedback messages.
3.  **Enhanced Success Workflow**:
    -   Rebuilt the success confirmation screen with a modern, centered layout and intuitive navigation paths (Dashboard, Marketplace, or List Another).

### User Impact
-   **Consistent UX**: Sellers who also have admin privileges (or vice-versa) now enjoy a seamless transition between modules.
-   **Premium Aesthetics**: The marketplace listing process now feels as integrated and "official" as the core shop catalog.
-   **Higher Confidence**: Clearer error messages and a robust success preview improve the overall listing reliability.

## 2026-02-11 - Global Favicon Standardization & Path Migration

**Version:** v1.3.0  
**Module:** System Architecture / Branding  
**Type:** Feature / Refactor  

### Description
Standardized the favicon implementation across the entire e-commerce ecosystem. Previously, favicons were inconsistently linked, causing 404 errors or missing icons in certain administrative sub-pages and authentication flows. This update migrates branding assets to a centralized location and ensures every page loads the correct resources.

### Changes Implemented
1.  **Organizational Shift**:
    -   Migrated favicons from `assets/img/` to the standardized `assets/images/` directory.
    -   Consolidated favicon versioning to `v1.1` across the platform.
2.  **Breadth of Implementation**:
    -   **Frontend**: Updated `includes/header.php`.
    -   **Admin Core**: Updated `admin/includes/header.php`.
    -   **Admin Standalone**: Restructured head sections and fixed hardcoded links in `admin/login.php`, `admin/orders.php`, and `admin/order_details.php`.
3.  **Pathing Strategy**:
    -   Enforced use of `SITE_URL` global constant for all icon links to prevent relative path breakage in nested subdirectories.

### User Impact
-   **Consistent Branding**: The shop's hexagon logo now correctly appears in the browser tab regardless of the section being accessed (User, Admin, or Auth).
-   **Terminal Error Reduction**: Eliminates "404 Not Found" errors for `favicon.ico` in server logs and browser consoles.

## 2026-02-11 - Admin Sidebar Refinement (Navigation Cleanup)

**Version:** v1.3.0  
**Module:** Admin Panel  
**Type:** Refactor / UX optimization  

### Description
Streamlined the Admin Panel navigation by removing the redundant "Verify Payments" link from the sidebar. 

### Changes Implemented
1.  **Sidebar Update**:
    -   Modified `admin/includes/sidebar.php` to remove the navigation link to `verify_payment.php`.
2.  **Workflow Consolidation**:
    -   Access to manual transaction verification is now primary through the Order Details view, ensuring admins have full context before verifying a payment.

### User Impact
-   **Reduced Cognitive Load**: A cleaner sidebar allows administrators to focus on the most important high-level functions (Dashboard and Order History).
-   **Functional Integrity**: The verification utility remains accessible through the logical order fulfillment path.

## 2026-02-11 - Feature Decommission: Password Generator

**Version:** v1.2.0  
**Module:** Admin Panel  
**Type:** Refactor / Cleanup  

### Description
Successfully decommissioned and removed the legacy Password Generator utility from the Admin Panel. This tool was identified as redundant and its removal simplifies the administrative interface while reducing the potential attack surface.

### Changes Implemented
1.  **File Removal**: Deleted `admin/generate_password.php`.
2.  **Navigation Update**: Removed the "Pass Generator" link and associated styling from `admin/includes/sidebar.php`.

### User Impact
- **Streamlined Interface**: Cleaner sidebar navigation focused on core business functions (Orders, Payments, Catalog).
- **Security Hardening**: Removal of a utility script that could potentially be leveraged for brute-force analysis or unauthorized credential testing if misconfigured.


## 2026-02-11 - Logo & Favicon Redesign (Hexagon Brand)

**Version:** v1.1.1  
**Module:** Assets / UX  
**Type:** Feature Addition / Branding Update  

### Description
Redesigned the platform's favicon to move away from generic symbols and align with the modern "Hexagon Console" branding. The new favicon uses the premium Blue 600 (`#2563eb`) core color and the system's signature hexagon geometry.

### Changes Implemented
1.  **Asset Update**:
    -   Redesigned `assets/img/favicon.svg` using optimized SVG paths for a sharp, modern hexagon logo.
    -   Implemented white internal hexagon with 80% opacity for better visibility against dark browser tabs.
2.  **Force Cache Refresh**:
    -   Applied versioning (`?v=2.0`) to all favicon links in `includes/header.php`, `admin/includes/header.php`, and `admin/login.php` to bypass aggressive browser caching.

### User Impact
- **Brand Identity**: Strengthens the "Collectibles Shop" brand across the entire application interface.
- **Visual Quality**: The SVG format ensures the logo remains crisp on high-DPI displays and mobile home screens.


## 2026-02-11 - Admin Layout Centralization

**Version:** v1.1.0  
**Module:** Admin Panel  
**Type:** Refactor / UX Update  

### Description
Implemented a centralized layout engine for the Admin Panel using PHP includes. This migration eliminates redundant HTML scaffolding across all management pages, ensuring a single source of truth for the header, sidebar, and meta tags.

### Changes Implemented
1.  **Shared Components**:
    -   Created `admin/includes/header.php` for shared `<head>` assets and layout wrappers.
    -   Created `admin/includes/sidebar.php` for unified navigation and branding.
2.  **Page Refactoring**:
    -   Updated `index.php`, `orders.php`, `order_details.php`, `add_product.php`, `edit_product.php`, and `verify_payment.php` to use the new includes.
3.  **Design System Unification**:
    -   Updated `admin.css` to use modern CSS variables (tokens) aligned with the main storefront's branding.
    -   Integrated glassmorphism elements and improved responsive spacing.

### User Impact
- **Consistency**: Navigation and brand identity (icons, colors) are now identical across all administrative tools.
- **Maintainability**: Future navigation changes only require updating one file instead of six.
- **Performance**: Optimized asset loading by centralizing resource links.


## 2026-02-11 - Admin Branding Consistency (Favicon Fix)

**Version:** v1.0.3  
**Module:** Admin Panel  
**Type:** Bug Fix  

### Description
Fixed missing favicon logo in browser tabs across all admin dashboard pages to ensure consistent branding and improve tab navigation.

### Changes Implemented
1.  **Favicon Integration:**
    - Added `<link>` tags for `favicon.ico` and `favicon.svg` to the `<head>` section of `index.php`, `login.php`, `orders.php`, `order_details.php`, `add_product.php`, and `edit_product.php`.
    - Used relative paths to ensure assets load correctly from the `/admin/` subdirectory.

### User Impact
Consistent visual branding in the browser tab bar, making it easier for administrators to identify the shop management console among other open tabs.

## 2026-02-11 - Admin Order Management Enhancements

**Version:** v1.1.0  
**Module:** Admin Panel  
**Type:** Feature Update  

### Feature Description
Enhanced the Order Management capabilities within the Admin Panel to support proper order tracking, filtering, and detailed inspection. Previously, admins could only verify payments but lacked a comprehensive view of the order contents and fulfillment status.

### Changes Implemented
1.  **Enhanced Order History (`admin/orders.php`)**
    -   **Pagination:** Added support for paginated results (10 per page) to handle large datasets.
    -   **Filtering:** Added filters for Order Status (Pending, Paid, etc.) and Order Type (Store vs Marketplace).
    -   **Extended Columns:** Now displays Seller info (for Marketplace orders) and precise timestamps.

2.  **New Order Details View (`admin/order_details.php`)**
    -   **Item Breakdown:** Lists all items in an order, handling both Store Products and Marketplace Items with their respective images and details.
    -   **Status Management:** Allows admins to update order status (e.g., to 'Shipped' or 'Completed').
    -   **Customer & Shipping:** dedicated sections for Buyer details and Shipping Address/Phone.
    -   **Cross-Linking:** Links back to `verify_payment.php` for payment auditing when the order is in a pending state.

### Technical Details
-   **Database Queries:** Utilized `LEFT JOIN` strategies to fetch product details from either `products` or `user_items` tables based on the `item_type` discriminator in a single query.
-   **Security:** Enforced `requireAdmin()` and implemented CSRF protection on the status update form.

### User Impact
Admins can now effectively manage the fulfillment lifecycle of orders, not just the payment verification step.
