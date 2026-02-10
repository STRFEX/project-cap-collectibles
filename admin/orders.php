<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction Registry | Management Console</title>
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
        .badge-status {
            font-weight: 600;
            padding: 0.4em 0.8em;
            border-radius: 2rem;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .bg-indigo-soft { background: #eef2ff; color: #6366f1; }
        .bg-emerald-soft { background: #ecfdf5; color: #10b981; }
        .bg-amber-soft { background: #fffbeb; color: #f59e0b; }
        .bg-rose-soft { background: #fff1f2; color: #f43f5e; }
        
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
                        <a class="nav-link" href="index.php">Overview</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="orders.php">Order History</a>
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
                </div>
            </div>
        </div>
    </nav>

    <main class="container-fluid p-4 p-lg-5 animate-up">
        <div class="row align-items-end mb-5">
            <div class="col-md-6">
                <h6 class="text-accent-indigo fw-bold text-uppercase smallest letter-spacing-2 mb-2">Transaction History</h6>
                <h1 class="display-6 fw-bold mb-0">Order Registry</h1>
            </div>
            <div class="col-md-6 text-md-end mt-4 mt-md-0">
                <button class="btn btn-white border rounded-4 px-4 fw-600 shadow-sm">
                    <i class="bi bi-download me-2"></i> Export Report
                </button>
            </div>
        </div>

        <div class="mgmt-card">
            <div class="bg-white border-bottom p-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-slate-800">Complete Ledger</h5>
                <div class="d-flex gap-2">
                    <select class="form-select form-select-sm border-0 bg-light px-3 rounded-pill" style="width: 150px;">
                        <option>All Status</option>
                        <option>Pending</option>
                        <option>Verified</option>
                        <option>Shipped</option>
                    </select>
                </div>
            </div>
            <div class="card-body p-0">
                <?php if (count($orders) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4">Reference</th>
                                    <th>Account Affiliate</th>
                                    <th>Timestamp</th>
                                    <th>Valuation</th>
                                    <th>Settlement</th>
                                    <th>Lifecycle</th>
                                    <th class="text-end pe-4">Process</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orders as $order): ?>
                                    <tr>
                                        <td class="ps-4">
                                            <span class="fw-bold text-indigo fs-6">#<?php echo $order['id']; ?></span>
                                        </td>
                                        <td>
                                            <div class="fw-600 text-slate-800 small"><?php echo htmlspecialchars($order['full_name']); ?></div>
                                            <div class="text-muted smallest"><?php echo htmlspecialchars($order['email']); ?></div>
                                        </td>
                                        <td>
                                            <div class="small fw-500"><?php echo date('M d, Y', strtotime($order['order_date'])); ?></div>
                                            <div class="smallest text-muted"><?php echo date('h:i A', strtotime($order['order_date'])); ?></div>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark fs-6"><?php echo formatPrice($order['total']); ?></div>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-slate-600 border px-3 py-2 fw-500 rounded-pill smallest">
                                                <i class="bi bi-credit-card-2-front me-1"></i> <?php echo strtoupper($order['payment_method']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php
        $status = strtolower($order['status']);
        $badgeClass = 'bg-amber-soft';
        if ($status == 'paid' || $status == 'completed' || $status == 'delivered')
            $badgeClass = 'bg-emerald-soft';
        elseif ($status == 'failed' || $status == 'cancelled')
            $badgeClass = 'bg-rose-soft';
?>
                                            <span class="badge-status <?php echo $badgeClass; ?>">
                                                <i class="bi bi-dot fs-4 align-middle"></i> <?php echo $order['status']; ?>
                                            </span>
                                        </td>
                                        <td class="text-end pe-4">
                                            <a href="verify_payment.php?order_id=<?php echo $order['id']; ?>" 
                                               class="btn btn-sm btn-dark rounded-pill px-4 fw-600 shadow-sm">
                                                Review <i class="bi bi-chevron-right ms-1 smallest"></i>
                                            </a>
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
                            <i class="bi bi-receipt display-6 text-muted"></i>
                        </div>
                        <h5 class="fw-bold">No Transactions</h5>
                        <p class="text-muted small">The order registry is currently empty.</p>
                    </div>
                <?php
endif; ?>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

