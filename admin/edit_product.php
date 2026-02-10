<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Asset | Management Console</title>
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
                    <i class="bi bi-pencil-fill" style="font-size: 1.1rem;"></i>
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
            <h6 class="text-accent-indigo fw-bold text-uppercase smallest letter-spacing-2 mb-2">Asset Modification</h6>
            <h1 class="display-6 fw-bold mb-0">Edit Asset: #<?php echo $productId; ?></h1>
            <p class="text-muted small mt-2">Currently Editing: <span class="fw-bold text-dark">"<?php echo htmlspecialchars($product['name']); ?>"</span></p>
        </div>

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

