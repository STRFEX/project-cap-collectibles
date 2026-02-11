<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Asset | Management Console</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="../assets/css/admin.css" rel="stylesheet">
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="../assets/img/favicon.ico">
    <link rel="icon" type="image/svg+xml" href="../assets/img/favicon.svg">
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="sidebar-header">
                <a href="index.php" class="sidebar-brand">
                    <i class="bi bi-gear-fill text-primary"></i>
                    <span>CONSOLE <small class="opacity-50 fw-light">v2.0</small></span>
                </a>
            </div>
            <nav class="sidebar-nav">
                <a href="index.php" class="sidebar-link active">
                    <i class="bi bi-grid-fill"></i>
                    <span>Dashboard</span>
                </a>
                <a href="orders.php" class="sidebar-link">
                    <i class="bi bi-receipt"></i>
                    <span>Order History</span>
                </a>
                <hr class="mx-3 opacity-10">
                <a href="<?php echo SITE_URL; ?>" class="sidebar-link">
                    <i class="bi bi-eye"></i>
                    <span>Live Site</span>
                </a>
                <a href="<?php echo SITE_URL; ?>/logout.php" class="sidebar-link text-danger">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Sign Out</span>
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
            <!-- Top Nav / Header Area -->
            <header class="d-flex justify-content-between align-items-center mb-5">
                <div>
                    <h6 class="text-primary fw-bold text-uppercase small letter-spacing-2 mb-1">Asset Modification</h6>
                    <h1 class="h2 fw-bold mb-0">Edit Asset: #<?php echo $productId; ?></h1>
                    <p class="text-muted small mt-1">Refining: <span class="fw-bold text-dark">"<?php echo htmlspecialchars($product['name']); ?>"</span></p>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <a href="index.php" class="btn btn-outline-secondary px-4 fw-bold">
                        <i class="bi bi-arrow-left me-2"></i> Exit Editor
                    </a>
                </div>
            </header>

        <?php if ($error): ?>
            <div class="alert alert-danger bg-danger bg-opacity-10 border-danger border-opacity-20 text-danger rounded-4 p-4 mb-4 d-flex align-items-center">
                <i class="bi bi-exclamation-square-fill fs-3 me-3"></i>
                <div class="fw-500"><?php echo htmlspecialchars($error); ?></div>
            </div>
        <?php
endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success bg-success bg-opacity-10 border-success border-opacity-20 text-success rounded-4 p-4 mb-5 d-flex align-items-center animate-up">
                <i class="bi bi-check-circle-fill fs-3 me-3"></i>
                <div class="fw-600"><?php echo htmlspecialchars($success); ?></div>
                <a href="index.php" class="btn btn-success btn-sm ms-auto rounded-pill px-3">Return to Dashboard</a>
            </div>
        <?php
endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <?php echo csrfField(); ?>
            <div class="row g-5">
                <div class="col-lg-8">
                    <div class="card form-card">
                        <div class="card-body p-4 p-lg-5">
                            <div class="mb-5">
                                <label class="form-label">Asset Nomenclature *</label>
                                <input type="text" name="name" class="form-control" required
                                       value="<?php echo htmlspecialchars($product['name']); ?>">
                            </div>

                            <div class="mb-5">
                                <label class="form-label">Technical Specification / Description *</label>
                                <textarea name="description" class="form-control" rows="10" required><?php echo htmlspecialchars($product['description']); ?></textarea>
                            </div>

                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="form-label">Market Valuation ($) *</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white border-end-0 text-slate-400 fw-bold">$</span>
                                        <input type="number" name="price" class="form-control border-start-0 ps-1" 
                                               step="0.01" min="0" required
                                               value="<?php echo htmlspecialchars($product['price']); ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Inventory Threshold *</label>
                                    <input type="number" name="stock" class="form-control" 
                                           min="0" required
                                           value="<?php echo htmlspecialchars($product['stock']); ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card form-card mb-4">
                        <div class="card-body p-4">
                            <div class="mb-5">
                                <label class="form-label">Classification Segment *</label>
                                <input type="text" name="category" class="form-control" 
                                       list="categoryList" required
                                       value="<?php echo htmlspecialchars($product['category']); ?>">
                                <datalist id="categoryList">
                                    <?php foreach ($existingCategories as $cat): ?>
                                        <option value="<?php echo htmlspecialchars($cat); ?>">
                                    <?php
endforeach; ?>
                                </datalist>
                            </div>

                            <div class="mb-0">
                                <label class="form-label">Active Visualization</label>
                                <div class="preview-pane mb-4" id="imagePreview">
                                    <img src="../<?php echo htmlspecialchars($product['image_url']); ?>" 
                                         alt="Current Image" class="img-fluid" id="currentImage">
                                </div>
                                <label for="imageInput" class="btn btn-outline-indigo w-100 rounded-pill py-2 fw-600 smallest text-uppercase">
                                    <i class="bi bi-cloud-arrow-up me-2"></i> Replace Rendering
                                </label>
                                <input type="file" name="image" id="imageInput" class="form-control d-none" 
                                       accept="image/*">
                                <p class="text-muted smallest text-center mt-3 mb-0">Unchanged if left empty. (Max 5MB)</p>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid gap-3 mt-4">
                        <button type="submit" class="btn btn-indigo btn-lg shadow-sm py-3">
                            <i class="bi bi-shield-check me-2"></i> Save Modifications
                        </button>
                        <a href="index.php" class="btn btn-link text-slate-600 smallest text-decoration-none fw-600 text-center">
                            Discard All Changes
                        </a>
                    </div>
                </div>
            </div>
        </form>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('imageInput').addEventListener('change', function(e) {
            const preview = document.getElementById('imagePreview');
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    preview.innerHTML = `<img src="${event.target.result}" class="img-fluid" alt="Preview">`;
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>
</html>

