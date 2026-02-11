<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Asset | Management Console</title>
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
                <a href="index.php" class="sidebar-link">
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
        <main class="admin-main">
            <!-- Top Nav / Header Area -->
            <header class="d-flex justify-content-between align-items-center mb-5">
                <div>
                    <h6 class="text-primary fw-bold text-uppercase small letter-spacing-2 mb-1">Catalog Management</h6>
                    <h1 class="h2 fw-bold mb-0">Register New Item</h1>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <a href="index.php" class="btn btn-outline-secondary px-4 fw-bold">
                        <i class="bi bi-arrow-left me-2"></i> Back to Inventory
                    </a>
                </div>
            </header>

            <?php if ($error): ?>
                <div class="alert alert-danger border-0 shadow-sm rounded-4 p-4 mb-4 d-flex align-items-center">
                    <i class="bi bi-exclamation-circle-fill fs-4 me-3"></i>
                    <div class="fw-bold"><?php echo htmlspecialchars($error); ?></div>
                </div>
            <?php
endif; ?>

            <?php if ($success): ?>
                <div class="form-card text-center py-5 mb-5 shadow-sm">
                    <div class="bg-success bg-opacity-10 d-inline-flex align-items-center justify-content-center rounded-circle mb-4 mx-auto" style="width: 80px; height: 80px;">
                        <i class="bi bi-check-lg display-4 text-success"></i>
                    </div>
                    <h2 class="fw-bold mb-2"><?php echo htmlspecialchars($success); ?></h2>
                    <p class="text-muted mb-4">The new asset has been successfully added to the catalog.</p>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="index.php" class="btn btn-outline-secondary px-4">View Inventory</a>
                        <a href="add_product.php" class="btn btn-primary px-4">Add Another</a>
                    </div>
                </div>
            <?php
else: ?>
                <form method="POST" enctype="multipart/form-data">
                    <?php echo csrfField(); ?>
                    <div class="row g-4">
                        <div class="col-lg-8">
                            <div class="form-card shadow-sm">
                                <h5 class="fw-bold mb-4">Basic Information</h5>
                                <div class="mb-4">
                                    <label class="form-label">Product Name *</label>
                                    <input type="text" name="name" class="form-control" required
                                           placeholder="e.g. Rare Vintage Collectible"
                                           value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">Description *</label>
                                    <textarea name="description" class="form-control" rows="8" required
                                              placeholder="Provide detailed description..."><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                                </div>

                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <label class="form-label">Price ($) *</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white border-end-0">$</span>
                                            <input type="number" name="price" class="form-control border-start-0" 
                                                   step="0.01" min="0" required
                                                   value="<?php echo htmlspecialchars($_POST['price'] ?? ''); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Stock Quantity *</label>
                                        <input type="number" name="stock" class="form-control" 
                                               min="0" required
                                               value="<?php echo htmlspecialchars($_POST['stock'] ?? ''); ?>">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="form-card shadow-sm mb-4">
                                <h5 class="fw-bold mb-4">Organization</h5>
                                <div class="mb-4">
                                    <label class="form-label">Category *</label>
                                    <input type="text" name="category" class="form-control" 
                                           list="categoryList" required placeholder="Select or type..."
                                           value="<?php echo htmlspecialchars($_POST['category'] ?? ''); ?>">
                                    <datalist id="categoryList">
                                        <?php foreach ($existingCategories as $cat): ?>
                                            <option value="<?php echo htmlspecialchars($cat); ?>">
                                        <?php
    endforeach; ?>
                                    </datalist>
                                </div>

                                <div class="mb-0">
                                    <label class="form-label">Product Image *</label>
                                    <div class="bg-light rounded-4 p-4 text-center border-2 border-dashed mb-3" id="imagePreviewContainer">
                                        <div id="imagePreview" class="d-flex align-items-center justify-content-center" style="min-height: 200px;">
                                            <div class="text-muted">
                                                <i class="bi bi-cloud-arrow-up display-5 opacity-25 d-block mb-2"></i>
                                                <span class="small fw-bold">Preview Image</span>
                                            </div>
                                        </div>
                                    </div>
                                    <input type="file" name="image" id="imageInput" class="form-control" 
                                           accept="image/*" required>
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg shadow-sm">
                                    Save Product
                                </button>
                                <a href="index.php" class="btn btn-link text-muted small">Cancel and Return</a>
                            </div>
                        </div>
                    </div>
                </form>
            <?php
endif; ?>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('imageInput').addEventListener('change', function(e) {
            const preview = document.getElementById('imagePreview');
            const container = document.getElementById('imagePreviewContainer');
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    preview.innerHTML = `<img src="${event.target.result}" class="img-fluid rounded" style="max-height: 200px;" alt="Preview">`;
                    container.classList.remove('p-4');
                    container.classList.add('p-1');
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>
</html>

