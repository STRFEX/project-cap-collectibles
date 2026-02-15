## [v1.5.0] - 2026-02-12
### Added
- **Seller UI Unification**: Completely rebuilt the `sell_item.php` interface to mirror the Admin Panel's `add_product.php`.
- **Standardized Form Architecture**: Unified layout grid, input styling (`form-control-lg`), and validation messages between Admin and Seller modules.

### Changed
- **Logic Synchronization**: Aligned server-side validation and image upload handling in `sell_item.php` with the robust patterns used in the Admin dashboard.
- **Improved Success Workflow**: Redesigned the success screen in `sell_item.php` to match the dashboard's premium aesthetic with a large icon and clear action buttons.

## [v1.4.1] - 2026-02-11
### Fixed
- **Seller Upload UI**: Fixed interaction failures by replacing `d-none` with `visually-hidden` on file inputs.
- **Improved Feedback**: Added post-upload image preview to the success screen in `sell_item.php`.
- **Path Standardization**: Unified image rendering across Marketplace and Seller Dashboard using `SITE_URL` prefixing to prevent broken images in subdirectories.

## [v1.4.0] - 2026-02-11
### Added
- **Official Catalog Referencing**: Introduced the ability for marketplace sellers to "template" their listings from official store products in both Creation and Editing workflows.
- **Auto-Fill Workflow**: Implemented JavaScript-driven data pre-filling (Title, Category, Description) when an admin listing is selected as a reference.

### Changed
- **Marketplace Detail UI**: Updated `marketplace_item.php` to display badges/links back to official shop items when a reference is present.
- **Enhanced Listing Controls**: Sellers can now re-link or change their official catalog reference while editing an existing item in `edit_user_item.php`.

### Fixed
- **Global Upload Stability**: Resolved a platform-wide issue where hidden file inputs caused form submission blocks. Improved granular error reporting for file size violations.

### Added
- **Standardized Asset Storage**: Migrated favicons to `/assets/images/` to align with organizational standards for public branding assets.

### Changed
- **Global Favicon Integration**: Standardized favicon implementation across all platform sections (User Frontend, Admin Panel, Auth Pages).
- **Consolidated Resource Links**: Replaced inconsistent relative paths and hardcoded links with absolute paths using `SITE_URL` in `admin/login.php`, `admin/orders.php`, and `admin/order_details.php`.
- **Cache-Busting Refresh**: Incremented favicon version to `?v=1.1` to ensure immediate propagation of the path change across all browsers.

### Fixed
- **Favicon Pathing Inconsistency**: Resolved 404 errors in specific admin sub-pages caused by incorrect relative path assumptions (e.g., `../assets` vs `/assets`).

### Removed
- **Redundant Admin Navigation**: Removed "Verify Payments" from the admin sidebar to reduce clutter, as transaction verification is integrated into the order details workflow.

## [v1.2.0] - 2026-02-11
### Removed
- **Password Generator**: Decommissioned and removed the `admin/generate_password.php` utility and its navigation links to streamline the admin console.

## [v1.1.1] - 2026-02-11
### Added
- **Hexagon Branding**: Redesigned `favicon.svg` with the system's signature hexagon geometry and premium blue palette (`#2563eb`).
- **Cache Refreshing**: Added `?v=2.0` cache-busting versioning to all favicon links in platform headers.

## [v1.1.0] - 2026-02-11
### Added
- **Admin Layout Engine**: Created centralized header and sidebar architecture in `admin/includes/` to remove code duplication across 6+ management pages.
- **Security Utility**: Ported `generate_password.php` to the admin environment with proper session protection.

### Changed
- **UI Unification**: Synchronized `admin.css` with the main site's design system, adopting high-contrast typography and standard design tokens.
- **Improved Navigation**: Refactored the management console sidebar for better accessibility and consistent branding.

### Removed
- **Decommissioned Dead Files**: Purged 10+ legacy/test files from the production environment (e.g., `orders_temp.php`, `orders_backup.php`, `test.php`) to reduce attack surface and codebase clutter.


## [v1.0.3] - 2026-02-11
### Fixed
- Fixed missing favicon in admin pages (`index.php`, `login.php`, `orders.php`, `order_details.php`, `add_product.php`, `edit_product.php`).
- Synchronized admin sidebar brand icon with main site branding (changed `bi-gear-fill` to `bi-hexagon-fill`).

## [v1.0.2] - 2026-02-11
### Fixed
- Restored and enhanced `admin/orders.php` (Order History) with modern UI, status filters, and pagination.
- Restored and enhanced `admin/order_details.php` (Order Details) with status management and buyer/payment info.
- Resolved file write persistence issues that caused 0-byte admin files.

### Feature
- Added Order Type filtering (Store vs Marketplace) in Administrative view.
- Improved Order Detail UI with dedicated sidebars for Buyer and Payment information.

## [v1.0.1] - 2026-02-11
### Fixed
- Restored missing Admin Panel core files (`login.php`, `index.php`, `orders.php`).
- Restored missing Product Management pages (`add_product.php`, `edit_product.php`).
- Restored missing Admin CSS (`assets/css/admin.css`).
- Fixed broken redirects in `delete_product.php` (now points to valid `index.php`).
- Fixed broken layout in `verify_payment.php` (now loads valid `admin.css`).

### Security
- Implemented CSRF protection across all new admin forms.
- Enforced `requireAdmin()` middleware on all restored pages.
