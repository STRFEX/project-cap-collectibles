<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Asset | Management Console</title>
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
        .form-card {
            border: none;
            border-radius: var(--radius-xl);
            background: white;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02), 0 2px 4px -2px rgba(0,0,0,0.02);
        }
        .form-label {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: #94a3b8;
            margin-bottom: 0.75rem;
        }
        .form-control, .form-select {
            border-radius: 0.75rem;
            border: 1px solid #e2e8f0;
            padding: 0.75rem 1rem;
            background-color: #f8fafc;
            color: var(--slate-800);
            font-weight: 500;
        }
        .form-control:focus {
            background-color: #fff;
            border-color: var(--accent-indigo);
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }
        .preview-pane {
            background-color: #f8fafc;
            border: 2px dashed #e2e8f0;
            border-radius: var(--radius-lg);
            height: 320px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
            transition: all 0.3s;
        }
        .preview-pane:hover {
            border-color: var(--accent-indigo);
            background-color: #eef2ff;
        }
        .preview-pane img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            padding: 1rem;
        }
        .btn-indigo {
            background: var(--accent-indigo);
            border: none;
            color: white;
            font-weight: 600;
            border-radius: 1rem;
            padding: 1rem;
            transition: all 0.3s;
        }
        .btn-indigo:hover {
            background: #4f46e5;
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(99, 102, 241, 0.3);
            color: white;
        }
        .bg-indigo-soft { background: #eef2ff; color: #6366f1; }
        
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
            <div class="ms-auto">
                <a href="index.php" class="btn btn-sm btn-outline-light rounded-pill px-3 fw-500">
                    <i class="bi bi-arrow-left me-1"></i> Exit Editor
                </a>
            </div>
        </div>
    </nav>

    <main class="container py-5 animate-up">
        <div class="mb-5">
            <h6 class="text-accent-indigo fw-bold text-uppercase smallest letter-spacing-2 mb-2">Asset Management</h6>
            <h1 class="display-6 fw-bold mb-0">Register New Item</h1>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger bg-danger bg-opacity-10 border-danger border-opacity-20 text-danger rounded-4 p-4 mb-4 d-flex align-items-center">
                <i class="bi bi-exclamation-square-fill fs-3 me-3"></i>
                <div class="fw-500"><?php echo htmlspecialchars($error); ?></div>
            </div>
        <?php
endif; ?>

        <?php if ($success): ?>
            <div class="card form-card border-0 shadow-lg text-center p-5 mb-5 animate-up">
                <div class="bg-success bg-opacity-10 d-inline-flex align-items-center justify-content-center rounded-circle mb-4 mx-auto" style="width: 80px; height: 80px;">
                    <i class="bi bi-check-lg display-5 text-success"></i>
                </div>
                <h2 class="fw-bold text-dark mb-2"><?php echo htmlspecialchars($success); ?></h2>
                <p class="text-muted mb-4 px-md-5">The asset has been successfully securely committed to the marketplace database.</p>
                <div class="d-flex justify-content-center gap-3">
                    <a href="index.php" class="btn btn-dark rounded-pill px-4 fw-600">Inventory Dashboard</a>
                    <a href="add_product.php" class="btn btn-indigo rounded-pill px-4 fw-600">Register Another</a>
                </div>
            </div>
        <?php
else: ?>
            <form method="POST" enctype="multipart/form-data">
                <?php echo csrfField(); ?>
                <div class="row g-5">
                    <div class="col-lg-8">
                        <div class="card form-card">
                            <div class="card-body p-4 p-lg-5">
                                <div class="mb-5">
                                    <label class="form-label">Asset Nomenclature *</label>
                                    <input type="text" name="name" class="form-control" required
                                           placeholder="e.g. Masterwork Grade #041"
                                           value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                                </div>

                                <div class="mb-5">
                                    <label class="form-label">Technical Specification / Description *</label>
                                    <textarea name="description" class="form-control" rows="8" required
                                              placeholder="Provide comprehensive details regarding rarity, condition, and origin..."><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                                </div>

                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <label class="form-label">Market Valuation ($) *</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white border-end-0 text-slate-400 fw-bold">$</span>
                                            <input type="number" name="price" class="form-control border-start-0 ps-1" 
                                                   step="0.01" min="0" required
                                                   value="<?php echo htmlspecialchars($_POST['price'] ?? ''); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Inventory Threshold *</label>
                                        <input type="number" name="stock" class="form-control" 
                                               min="0" required
                                               value="<?php echo htmlspecialchars($_POST['stock'] ?? ''); ?>">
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
                                           list="categoryList" required placeholder="Select Sector..."
                                           value="<?php echo htmlspecialchars($_POST['category'] ?? ''); ?>">
                                    <datalist id="categoryList">
                                        <?php foreach ($existingCategories as $cat): ?>
                                            <option value="<?php echo htmlspecialchars($cat); ?>">
                                        <?php
    endforeach; ?>
                                    </datalist>
                                </div>

                                <div class="mb-0">
                                    <label class="form-label">Asset Visualization *</label>
                                    <div class="preview-pane mb-4" id="imagePreview">
                                        <div class="text-center text-muted p-4">
                                            <i class="bi bi-cloud-arrow-up display-5 opacity-25 mb-3 d-block"></i>
                                            <p class="smallest fw-600 text-uppercase mb-0">Upload Asset Render</p>
                                        </div>
                                    </div>
                                    <input type="file" name="image" id="imageInput" class="form-control" 
                                           accept="image/*" required>
                                    <small class="text-muted smallest d-block mt-3 px-1 text-center">Optimized for high-resolution JPG or PNG (Max 5MB)</small>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-3 mt-4">
                            <button type="submit" class="btn btn-indigo btn-lg shadow-sm py-3">
                                <i class="bi bi-terminal-check me-2"></i> Commit to Repository
                            </button>
                            <a href="index.php" class="btn btn-link text-slate-600 smallest text-decoration-none fw-600 text-center">
                                Terminate Session
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        <?php
endif; ?>
    </main>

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

