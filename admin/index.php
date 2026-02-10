<?php
/**
 * Admin Dashboard
 * Display statistics and product management
 */
require_once '../config.php';
require_once '../includes/functions.php';

// Require admin access
requireAdmin();

// Get statistics
$totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalOrders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalRevenue = $pdo->query("SELECT SUM(total) FROM orders")->fetchColumn() ?? 0;
$totalCategories = $pdo->query("SELECT COUNT(DISTINCT category) FROM products")->fetchColumn();

// Get all products
$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Management Console | CollectiblesShop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-body: #f8fafc;
            --primary-dark: #0f172a;
            --accent-indigo: #6366f1;
            --slate-600: #475569;
            --slate-800: #1e293b;
            --glass-bg: rgba(255, 255, 255, 0.8);
            --radius-xl: 1.25rem;
            --radius-lg: 0.875rem;
        }
        body { 
            font-family: 'Outfit', sans-serif; 
            background-color: var(--bg-body);
            color: var(--slate-800);
        }
        .navbar-admin {
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            padding: 1rem 1.5rem;
        }
        .nav-link {
            font-weight: 500;
            color: rgba(255, 255, 255, 0.7) !important;
            padding: 0.5rem 1rem !important;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }
        .nav-link:hover, .nav-link.active {
            color: white !important;
            background: rgba(255, 255, 255, 0.1);
        }
        .stats-card {
            border: none;
            border-radius: var(--radius-xl);
            background: white;
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.04);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .stats-card:hover { 
            transform: translateY(-5px); 
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.08);
        }
        .stats-icon-box {
            width: 56px;
            height: 56px;
            border-radius: var(--radius-lg);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
            margin-bottom: 1.5rem;
        }
        .bg-indigo-soft { background: #eef2ff; color: #6366f1; }
        .bg-emerald-soft { background: #ecfdf5; color: #10b981; }
        .bg-amber-soft { background: #fffbeb; color: #f59e0b; }
        .bg-cyan-soft { background: #ecfeff; color: #06b6d4; }

        .mgmt-card {
            border: none;
            border-radius: var(--radius-xl);
            background: white;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02), 0 2px 4px -2px rgba(0,0,0,0.02);
            overflow: hidden;
        }
        .table thead th {
            background-color: #f8fafc;
            text-transform: uppercase;
            font-size: 0.7rem;
            letter-spacing: 0.1em;
            font-weight: 700;
            color: #94a3b8;
            padding: 1.25rem 1rem;
            border-top: none;
        }
        .table tbody td {
            padding: 1.25rem 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
        }
        .product-thumb {
            width: 48px;
            height: 48px;
            object-fit: contain;
            background: #f8fafc;
            border: 1px solid #f1f5f9;
            border-radius: 0.75rem;
            padding: 4px;
        }
        .btn-mgmt {
            width: 38px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 0.75rem;
            transition: all 0.2s;
            border: 1px solid #f1f5f9;
            background: white;
            color: var(--slate-600);
        }
        .btn-mgmt:hover {
            background: var(--bg-body);
            color: var(--primary-dark);
            border-color: #e2e8f0;
        }
        .badge-status {
            font-weight: 600;
            padding: 0.4em 0.8em;
            border-radius: 2rem;
            font-size: 0.75rem;
        }
        .animate-up {
            animation: slideUp 0.5s ease-out forwards;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-admin sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="index.php">
                <div class="bg-indigo-soft p-2 rounded-3 me-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                    <i class="bi bi-gear-fill" style="font-size: 1.2rem;"></i>
                </div>
                <span>CONSOLE <span class="text-white-50 small fw-light">v2.0</span></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="adminNavbar">
                <ul class="navbar-nav ms-lg-4 me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Overview</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="orders.php">Order History</a>
                    </li>
                </ul>
                <div class="d-flex align-items-center gap-4">
                    <div class="d-none d-xl-flex flex-column text-end pe-3 border-end border-white-10">
                        <span class="text-white small fw-bold mb-0"><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                        <span class="text-white-50 smallest">System Administrator</span>
                    </div>
                    <a href="<?php echo SITE_URL; ?>" class="btn btn-sm btn-outline-light rounded-pill px-3 fw-500">
                        <i class="bi bi-eye me-1"></i> Live Site
                    </a>
                    <a href="<?php echo SITE_URL; ?>/logout.php" class="btn btn-sm btn-danger rounded-pill px-3 fw-500">
                        Sign Out
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <main class="container-fluid p-4 p-lg-5 animate-up">
        <div class="row align-items-end mb-5">
            <div class="col-md-6">
                <h6 class="text-accent-indigo fw-bold text-uppercase smallest letter-spacing-2 mb-2">Metrics Dashboard</h6>
                <h1 class="display-6 fw-bold mb-0">Marketplace Stats</h1>
            </div>
            <div class="col-md-6 text-md-end mt-4 mt-md-0">
                <a href="add_product.php" class="btn btn-primary btn-lg rounded-4 px-4 shadow-sm fw-600">
                    <i class="bi bi-plus-lg me-2"></i> Register New Item
                </a>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="card stats-card">
                    <div class="card-body p-4">
                        <div class="stats-icon-box bg-indigo-soft">
                            <i class="bi bi-archive-fill"></i>
                        </div>
                        <h6 class="text-muted fw-bold text-uppercase smallest mb-1">Active Catalog</h6>
                        <h2 class="fw-bold mb-0"><?php echo $totalProducts; ?> <span class="smallest text-muted fw-normal">Units</span></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card">
                    <div class="card-body p-4">
                        <div class="stats-icon-box bg-emerald-soft">
                            <i class="bi bi-lightning-charge-fill"></i>
                        </div>
                        <h6 class="text-muted fw-bold text-uppercase smallest mb-1">Total Conversions</h6>
                        <h2 class="fw-bold mb-0"><?php echo $totalOrders; ?> <span class="smallest text-muted fw-normal">Sales</span></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card">
                    <div class="card-body p-4">
                        <div class="stats-icon-box bg-amber-soft">
                            <i class="bi bi-piggy-bank-fill"></i>
                        </div>
                        <h6 class="text-muted fw-bold text-uppercase smallest mb-1">Store Revenue</h6>
                        <h2 class="fw-bold mb-0"><?php echo formatPrice($totalRevenue); ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card">
                    <div class="card-body p-4">
                        <div class="stats-icon-box bg-cyan-soft">
                            <i class="bi bi-grid-fill"></i>
                        </div>
                        <h6 class="text-muted fw-bold text-uppercase smallest mb-1">Market Sectors</h6>
                        <h2 class="fw-bold mb-0"><?php echo $totalCategories; ?> <span class="smallest text-muted fw-normal">Groups</span></h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="mgmt-card">
            <div class="bg-white border-bottom p-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Inventory Registry</h5>
                <div class="input-group w-auto">
                    <span class="input-group-text bg-light border-0"><i class="bi bi-search smallest"></i></span>
                    <input type="text" class="form-control form-control-sm bg-light border-0 px-3" placeholder="Filter inventory..." style="width: 200px;">
                </div>
            </div>
            <div class="card-body p-0">
                <?php if (count($products) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4">Product Descriptor</th>
                                    <th>Classification</th>
                                    <th>Valuation</th>
                                    <th>Logistics</th>
                                    <th class="text-end pe-4">Operations</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($products as $product): ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center">
                                                <img src="../<?php echo htmlspecialchars($product['image_url']); ?>" 
                                                     class="product-thumb me-3" 
                                                     onerror="this.src='https://via.placeholder.com/80x80?text=?'">
                                                <div>
                                                    <div class="fw-600 text-slate-800 small"><?php echo htmlspecialchars($product['name']); ?></div>
                                                    <div class="text-muted smallest">UUID: #<?php echo $product['id']; ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-slate-600 border px-3 py-2 fw-500 rounded-pill"><?php echo htmlspecialchars($product['category']); ?></span>
                                        </td>
                                        <td class="fw-bold text-dark"><?php echo formatPrice($product['price']); ?></td>
                                        <td>
                                            <?php if ($product['stock'] <= 5): ?>
                                                <span class="badge-status bg-danger bg-opacity-10 text-danger">
                                                    CRITICAL: <?php echo $product['stock']; ?>
                                                </span>
                                            <?php
        else: ?>
                                                <span class="badge-status bg-success bg-opacity-10 text-success">
                                                    OPTIMAL: <?php echo $product['stock']; ?>
                                                </span>
                                            <?php
        endif; ?>
                                        </td>
                                        <td class="text-end pe-4">
                                            <div class="d-flex justify-content-end gap-2">
                                                <a href="<?php echo SITE_URL; ?>/product.php?id=<?php echo $product['id']; ?>" 
                                                   class="btn-mgmt" target="_blank" title="View Public Page">
                                                    <i class="bi bi-box-arrow-up-right"></i>
                                                </a>
                                                <a href="edit_product.php?id=<?php echo $product['id']; ?>" 
                                                   class="btn-mgmt text-primary" title="Modify Record">
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>
                                                <form action="delete_product.php" method="POST" class="d-inline" onsubmit="return confirm('Archive record? This action is irreversible.');">
                                                    <?php echo csrfField(); ?>
                                                    <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                                                    <button type="submit" class="btn-mgmt text-danger" title="Purge Record">
                                                        <i class="bi bi-trash3-fill"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php
    endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php
else: ?>
                    <div class="text-center py-5">
                        <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                            <i class="bi bi-box-seam display-6 text-muted"></i>
                        </div>
                        <h5 class="fw-bold">Vault Empty</h5>
                        <p class="text-muted small">No collectibles found in the database registry.</p>
                        <a href="add_product.php" class="btn btn-primary rounded-pill px-4">Register First Item</a>
                    </div>
                <?php
endif; ?>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

